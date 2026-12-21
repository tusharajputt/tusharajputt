<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class PriceCompareController extends Controller
{
    public function index()
    {
        return view('compare');
    }

    public function search(Request $request)
    {
        $validated = $request->validate([
            'q' => 'required|string|min:2|max:120',
        ]);

        $query = trim($validated['q']);
        $quickStores = $this->buildQuickStoreLinks($query);
        $apiKey = env('SERPAPI_KEY');

        if (empty($apiKey)) {
            return response()->json([
                'success'      => true,
                'live_prices'  => false,
                'notice'       => 'Live prices dekhne ke liye .env aur Render Environment mein SERPAPI_KEY add karein. Abhi neeche direct store links ready hain.',
                'query'        => $query,
                'products'     => [],
                'quick_stores' => $quickStores,
            ]);
        }

        $cacheKey = 'price_compare_' . md5(strtolower($query));
        $store = Cache::store('file');

        $cached = $store->get($cacheKey);
        if ($cached !== null) {
            return response()->json($cached);
        }

        try {
            $response = Http::timeout(20)->get('https://serpapi.com/search.json', [
                'engine'        => 'google_shopping',
                'q'             => $query,
                'gl'            => 'in',
                'hl'            => 'en',
                'google_domain' => 'google.co.in',
                'api_key'       => $apiKey,
            ]);

            if (!$response->successful()) {
                $errMsg = $response->json('error') ?? 'Live price API temporarily unavailable.';
                return response()->json([
                    'success'      => true,
                    'live_prices'  => false,
                    'notice'       => "Live prices fetch nahi ho paye ({$errMsg}). Aap neeche direct store links se price check kar sakte hain.",
                    'query'        => $query,
                    'products'     => [],
                    'quick_stores' => $quickStores,
                ]);
            }

            $rawItems = $response->json('shopping_results', []);
            $products = [];

            foreach ($rawItems as $item) {
                $title = $item['title'] ?? null;
                $source = $item['source'] ?? 'Online Store';
                $priceNum = isset($item['extracted_price']) ? (float) $item['extracted_price'] : null;
                $priceText = $item['price'] ?? ($priceNum ? '₹' . number_format($priceNum, 0) : null);
                $url = $item['link'] ?? $item['product_link'] ?? null;

                if (!$title || !$url) {
                    continue;
                }

                $products[] = [
                    'title'           => $title,
                    'source'          => $source,
                    'store_group'     => $this->detectStoreGroup($source),
                    'price'           => $priceText ?? 'Check on site',
                    'extracted_price' => $priceNum,
                    'old_price'       => $item['old_price'] ?? null,
                    'rating'          => $item['rating'] ?? null,
                    'reviews'         => $item['reviews'] ?? null,
                    'delivery'        => $item['delivery'] ?? null,
                    'thumbnail'       => $item['thumbnail'] ?? null,
                    'url'             => $url,
                ];
            }

            // Sort by lowest numeric price first by default
            usort($products, function ($a, $b) {
                $pa = $a['extracted_price'] ?? PHP_FLOAT_MAX;
                $pb = $b['extracted_price'] ?? PHP_FLOAT_MAX;
                return $pa <=> $pb;
            });

            $products = array_slice($products, 0, 24);

            $payload = [
                'success'      => true,
                'live_prices'  => true,
                'notice'       => empty($products) ? 'Is product ke liye exact shopping listings nahi mili. Neeche direct store links use karein.' : null,
                'query'        => $query,
                'products'     => $products,
                'quick_stores' => $quickStores,
                'updated_at'   => now('Asia/Kolkata')->format('d M Y, h:i A') . ' IST',
            ];

            // Cache for 30 minutes to save SerpApi credits
            if (!empty($products)) {
                $store->put($cacheKey, $payload, 1800);
            }

            return response()->json($payload);
        } catch (\Throwable $e) {
            return response()->json([
                'success'      => true,
                'live_prices'  => false,
                'notice'       => 'Network issue ki wajah se live prices load nahi hue. Neeche direct store links try karein.',
                'query'        => $query,
                'products'     => [],
                'quick_stores' => $quickStores,
            ]);
        }
    }

    private function detectStoreGroup(string $source): string
    {
        $s = strtolower($source);
        if (str_contains($s, 'amazon')) {
            return 'amazon';
        }
        if (str_contains($s, 'flipkart')) {
            return 'flipkart';
        }
        return 'other';
    }

    private function buildQuickStoreLinks(string $query): array
    {
        $q = urlencode($query);

        return [
            ['name' => 'Amazon.in',        'color' => '#ff9900', 'url' => "https://www.amazon.in/s?k={$q}"],
            ['name' => 'Flipkart',         'color' => '#2874f0', 'url' => "https://www.flipkart.com/search?q={$q}"],
            ['name' => 'Croma',            'color' => '#00a896', 'url' => "https://www.croma.com/searchB?q={$q}%3Arelevance"],
            ['name' => 'Reliance Digital', 'color' => '#e42529', 'url' => "https://www.reliancedigital.in/search?q={$q}"],
            ['name' => 'Myntra',           'color' => '#ff3f6c', 'url' => "https://www.myntra.com/" . rawurlencode(str_replace(' ', '-', strtolower($query)))],
            ['name' => 'JioMart',          'color' => '#0078ad', 'url' => "https://www.jiomart.com/search/{$q}"],
            ['name' => 'Tata CLiQ',        'color' => '#da1c5c', 'url' => "https://www.tatacliq.com/search/?searchCategory=all&text={$q}"],
        ];
    }
}