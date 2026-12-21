<?php

namespace App\Http\Controllers;

use App\Models\DocumentScan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class DocumentScanController extends Controller
{
    public function index()
    {
        return view('scan');
    }

    public function analyze(Request $request)
    {
        $startTime = microtime(true);

        $request->validate([
            'document' => 'required|image|mimes:jpeg,png,jpg,webp|max:4096',
            'language' => 'required|in:hi,en',
        ]);

        // 1. Check API key
        $apiKey = env('GEMINI_API_KEY');
        if (empty($apiKey)) {
            return response()->json([
                'success' => false,
                'message' => 'GEMINI_API_KEY is missing in .env file. Add it and run php artisan config:clear.',
            ], 500);
        }

        // 2. Daily limit per IP
        $dailyCount = DocumentScan::where('ip_address', $request->ip())
            ->whereDate('created_at', today())
            ->count();

        if ($dailyCount >= 15) {
            return response()->json([
                'success' => false,
                'message' => 'Daily scan limit reached. Please try again tomorrow.',
            ], 429);
        }

        // 3. Read image directly into memory
        $file = $request->file('document');
        $mimeType = $file->getMimeType();
        $base64Image = base64_encode(file_get_contents($file->getRealPath()));

        $langMap = [
            'hi' => 'very simple everyday Hindi (Devanagari script) that an elderly person can easily understand when spoken aloud',
            'en' => 'very simple plain English with short sentences',
        ];
        $targetLang = $langMap[$request->language];

        $prompt = <<<PROMPT
You are a helpful assistant for non-technical Indian families.
Look at this document image (bank letter, electricity bill, medical/lab report, government notice, or medicine strip).
Respond strictly in valid JSON with these exact keys:
{
  "doc_type": "Short document category in 2-4 words (e.g. Electricity Bill, Blood Report, Bank Notice)",
  "summary": "Explain the key points in 3 to 4 short, clear sentences in {$targetLang}. Mention important numbers, amounts, due dates, or abnormal values clearly. Do not use markdown, bullet symbols, or asterisks because this text will be read aloud by text-to-speech. End with a 1-line polite disclaimer in the same language saying this is only for basic understanding and they should confirm with a doctor, bank, or official."
}
If the image is blurry or not a readable document, set doc_type to "Unclear Image" and politely ask in {$targetLang} to take a clearer photo in good light.
PROMPT;

        // 4. Primary + Fallback models
        // 4. Primary + Fallback models
        $modelsEnv = env('GEMINI_MODELS', 'gemini-3.5-flash-lite,gemini-3.8-flash,gemini-2.5-flash,gemini-2.5-flash-lite');
        $models = array_values(array_unique(array_filter(array_map('trim', explode(',', $modelsEnv)))));

        $payload = [
            'contents' => [
                [
                    'parts' => [
                        ['text' => $prompt],
                        [
                            'inline_data' => [
                                'mime_type' => $mimeType,
                                'data'      => $base64Image,
                            ],
                        ],
                    ],
                ],
            ],
            'generationConfig' => [
                'temperature'      => 0.2,
                'responseMimeType' => 'application/json',
            ],
        ];

        $lastStatus  = 500;
        $lastError   = 'Failed to read the document. Please try again in a moment.';
        $attemptLogs = [];

        try {
            foreach ($models as $model) {
                $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}";
                $response = Http::timeout(25)->post($url, $payload);

                if ($response->successful()) {
                    $rawText = data_get($response->json(), 'candidates.0.content.parts.0.text', '');
                    $parsed  = json_decode($rawText, true);

                    $docType = $parsed['doc_type'] ?? 'Document';
                    $summary = $parsed['summary'] ?? trim($rawText);

                    if (empty($summary)) {
                        $this->logScan($request, null, null, 'failed', $startTime);

                        return response()->json([
                            'success' => false,
                            'message' => 'Could not extract readable text from this image. Please try a clearer photo.',
                        ], 422);
                    }

                    $this->logScan($request, $docType, $summary, 'success', $startTime);

                    return response()->json([
                        'success'  => true,
                        'doc_type' => $docType,
                        'summary'  => $summary,
                    ]);
                }

                $lastStatus = $response->status();
                $lastError  = $response->json('error.message') ?? $response->body();
                $attemptLogs[] = "{$model} (HTTP {$lastStatus}): {$lastError}";

                Log::warning("Gemini model {$model} failed", [
                    'status' => $lastStatus,
                    'error'  => $lastError,
                ]);

                if (in_array($lastStatus, [404, 429, 500, 503], true)) {
                    usleep(400000);
                    continue;
                }

                break;
            }

            $this->logScan($request, null, null, 'failed', $startTime);

            $friendlyMessage = in_array($lastStatus, [429, 503], true)
                ? 'AI server is temporarily busy. Please try again in a few seconds.'
                : 'Failed to read the document. Please try again later.';

            $message = config('app.debug')
                ? implode(' | ', $attemptLogs)
                : $friendlyMessage;

            return response()->json([
                'success' => false,
                'message' => $message,
            ], $lastStatus ?: 500);
        } catch (\Throwable $e) {
            Log::error('Scan Exception: ' . $e->getMessage());
            $this->logScan($request, null, null, 'failed', $startTime);

            $message = config('app.debug')
                ? 'Server error: ' . $e->getMessage()
                : 'Network or server error. Please try again.';

            return response()->json([
                'success' => false,
                'message' => $message,
            ], 500);
        }
    }

    private function logScan(Request $request, ?string $docType, ?string $summary, string $status, float $startTime): void
    {
        DocumentScan::create([
            'ip_address'    => $request->ip(),
            'language'      => $request->language,
            'doc_type'      => $docType,
            'summary'       => $summary,
            'status'        => $status,
            'processing_ms' => (int) ((microtime(true) - $startTime) * 1000),
        ]);
    }
}
