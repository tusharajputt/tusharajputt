<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Document Reader — Instant Voice Summary</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-start: #f8fafc;
            --bg-end: #eef2ff;
            --surface: #ffffff;
            --surface-soft: #f8fafc;
            --border: #e2e8f0;
            --text-main: #0f172a;
            --text-muted: #475569;
            --text-light: #64748b;
            --primary: #2563eb;
            --primary-hover: #1d4ed8;
            --primary-soft: #eff6ff;
            --success: #059669;
            --success-hover: #047857;
            --success-soft: #ecfdf5;
            --danger: #dc2626;
            --danger-soft: #fef2f2;
            --radius-lg: 22px;
            --radius-md: 14px;
            --shadow: 0 20px 45px -12px rgba(15, 23, 42, 0.10), 0 4px 12px -2px rgba(15, 23, 42, 0.04);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
            -webkit-tap-highlight-color: transparent;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(155deg, var(--bg-start) 0%, var(--bg-end) 100%);
            color: var(--text-main);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            padding: 24px 16px 40px;
        }

        .app-shell {
            width: 100%;
            max-width: 480px;
        }

        /* Brand Top Bar */
        .brand-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 18px;
            padding: 0 4px;
        }

        .brand-logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo-mark {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: linear-gradient(135deg, #2563eb 0%, #4f46e5 100%);
            color: #fff;
            display: grid;
            place-items: center;
            box-shadow: 0 6px 14px rgba(37, 99, 235, 0.28);
            flex-shrink: 0;
        }

        .brand-title {
            font-size: 19px;
            font-weight: 700;
            letter-spacing: -0.02em;
            color: var(--text-main);
        }

        .brand-tag {
            font-size: 12px;
            color: var(--text-light);
            font-weight: 500;
        }

        .privacy-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 11px;
            font-weight: 600;
            color: var(--success);
            background: var(--success-soft);
            border: 1px solid #a7f3d0;
            padding: 5px 10px;
            border-radius: 999px;
        }

        /* Main Card */
        .card {
            background: var(--surface);
            border: 1px solid rgba(226, 232, 240, 0.9);
            border-radius: var(--radius-lg);
            padding: 24px;
            box-shadow: var(--shadow);
        }

        .hero-copy {
            text-align: center;
            margin-bottom: 22px;
        }

        .hero-copy h1 {
            font-size: 21px;
            font-weight: 700;
            letter-spacing: -0.02em;
            color: var(--text-main);
            margin-bottom: 6px;
        }

        .hero-copy p {
            font-size: 14px;
            line-height: 1.5;
            color: var(--text-muted);
        }

        /* Language Switcher */
        .section-label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--text-light);
            margin-bottom: 8px;
        }

        .lang-group {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 6px;
            background: #f1f5f9;
            padding: 5px;
            border-radius: var(--radius-md);
            margin-bottom: 20px;
        }

        .lang-btn {
            border: none;
            background: transparent;
            color: var(--text-muted);
            font-size: 14px;
            font-weight: 600;
            padding: 10px 12px;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.18s ease;
        }

        .lang-btn.active {
            background: #ffffff;
            color: var(--primary);
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.08);
        }

        /* Action Buttons */
        .action-zone {
            display: flex;
            flex-direction: column;
            gap: 10px;
            transition: opacity 0.2s ease;
        }

        .action-zone.is-loading {
            pointer-events: none;
            opacity: 0.55;
        }

        .action-zone.drag-over {
            outline: 2px dashed var(--primary);
            outline-offset: 6px;
            border-radius: var(--radius-md);
        }

        .primary-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            border: none;
            padding: 18px 20px;
            border-radius: var(--radius-md);
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            color: #ffffff;
            font-size: 17px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 10px 22px -6px rgba(37, 99, 235, 0.45);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }

        .primary-btn:hover {
            box-shadow: 0 14px 26px -6px rgba(37, 99, 235, 0.55);
        }

        .primary-btn:active {
            transform: scale(0.985);
        }

        .secondary-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            padding: 13px 16px;
            border-radius: var(--radius-md);
            background: var(--surface-soft);
            border: 1px dashed #cbd5e1;
            color: var(--text-main);
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.18s ease;
        }

        .secondary-btn:hover {
            border-color: var(--primary);
            background: var(--primary-soft);
            color: var(--primary);
        }

        input[type="file"] {
            display: none;
        }

        .supported-strip {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 6px;
            margin-top: 14px;
        }

        .chip {
            font-size: 11px;
            font-weight: 500;
            color: var(--text-light);
            background: #f1f5f9;
            padding: 4px 9px;
            border-radius: 999px;
        }

        /* Live Camera Modal */
        .camera-modal {
            position: fixed;
            inset: 0;
            z-index: 1000;
            background: rgba(15, 23, 42, 0.88);
            backdrop-filter: blur(6px);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }

        .camera-modal.open {
            display: flex;
        }

        .camera-box {
            width: 100%;
            max-width: 460px;
            background: #0f172a;
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.12);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.45);
        }

        .camera-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 16px;
            color: #f8fafc;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .camera-top span {
            font-size: 15px;
            font-weight: 600;
        }

        .cam-close-btn {
            border: none;
            background: rgba(255, 255, 255, 0.12);
            color: #ffffff;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .camera-stage {
            position: relative;
            width: 100%;
            aspect-ratio: 3 / 4;
            max-height: 62vh;
            background: #000000;
            overflow: hidden;
        }

        #cameraVideo {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .doc-guide {
            position: absolute;
            inset: 18px;
            border: 2px dashed rgba(255, 255, 255, 0.55);
            border-radius: 14px;
            pointer-events: none;
        }

        .camera-controls {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 16px;
            background: #0f172a;
        }

        .switch-cam-btn {
            border: 1px solid rgba(255, 255, 255, 0.2);
            background: rgba(255, 255, 255, 0.08);
            color: #f8fafc;
            padding: 12px 14px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .capture-btn {
            flex: 1;
            border: none;
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            color: #ffffff;
            padding: 14px 18px;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.4);
        }

        .capture-btn:active {
            transform: scale(0.98);
        }

        /* Preview Box */
        .preview-card {
            display: none;
            margin-top: 18px;
            padding: 10px;
            background: var(--surface-soft);
            border: 1px solid var(--border);
            border-radius: var(--radius-md);
        }

        .preview-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 8px;
            padding: 0 4px;
        }

        .preview-label {
            font-size: 12px;
            font-weight: 600;
            color: var(--text-muted);
        }

        .clear-btn {
            border: none;
            background: transparent;
            color: var(--text-light);
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            padding: 2px 6px;
            border-radius: 6px;
        }

        .clear-btn:hover {
            color: var(--danger);
            background: var(--danger-soft);
        }

        #preview {
            width: 100%;
            max-height: 210px;
            object-fit: contain;
            border-radius: 10px;
            background: #e2e8f0;
            display: block;
        }

        /* Loader */
        #loader {
            display: none;
            margin-top: 18px;
            padding: 16px;
            border-radius: var(--radius-md);
            background: var(--primary-soft);
            border: 1px solid #bfdbfe;
            color: #1e40af;
        }

        .loader-inner {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .spinner {
            width: 22px;
            height: 22px;
            border: 3px solid #bfdbfe;
            border-top-color: var(--primary);
            border-radius: 50%;
            animation: spin 0.75s linear infinite;
            flex-shrink: 0;
        }

        .loader-text strong {
            display: block;
            font-size: 14px;
            font-weight: 600;
        }

        .loader-text span {
            font-size: 12px;
            color: #3b82f6;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Error Alert */
        #errorBox {
            display: none;
            margin-top: 18px;
            padding: 14px 16px;
            border-radius: var(--radius-md);
            background: var(--danger-soft);
            border: 1px solid #fecaca;
            color: #991b1b;
            font-size: 13.5px;
            line-height: 1.5;
            font-weight: 500;
            word-break: break-word;
        }

        /* Result Card */
        #resultBox {
            display: none;
            margin-top: 20px;
            border-radius: var(--radius-md);
            background: #ffffff;
            border: 1px solid #d1fae5;
            box-shadow: 0 10px 24px -10px rgba(5, 150, 105, 0.16);
            overflow: hidden;
        }

        .result-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 12px 16px;
            background: var(--success-soft);
            border-bottom: 1px solid #d1fae5;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: var(--success);
            color: #ffffff;
            font-size: 12px;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 999px;
        }

        .copy-btn {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            border: 1px solid #a7f3d0;
            background: #ffffff;
            color: #065f46;
            font-size: 12px;
            font-weight: 600;
            padding: 5px 10px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .copy-btn:hover {
            background: #f0fdf4;
        }

        .result-body {
            padding: 16px;
        }

        #summaryText {
            font-size: 16.5px;
            line-height: 1.7;
            color: var(--text-main);
            margin-bottom: 16px;
            white-space: pre-line;
        }

        /* Audio Controls */
        .audio-bar {
            display: flex;
            gap: 8px;
            align-items: stretch;
        }

        .speak-btn {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 13px 16px;
            border: none;
            border-radius: 12px;
            background: var(--success);
            color: #ffffff;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.18s ease, transform 0.15s ease;
        }

        .speak-btn:hover {
            background: var(--success-hover);
        }

        .speak-btn:active {
            transform: scale(0.985);
        }

        .speak-btn.stop {
            background: var(--danger);
        }

        .speed-btn {
            padding: 0 12px;
            border: 1px solid var(--border);
            background: var(--surface-soft);
            color: var(--text-muted);
            border-radius: 12px;
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
            min-width: 58px;
        }

        .wave {
            display: none;
            align-items: center;
            gap: 3px;
            height: 14px;
        }

        .speak-btn.stop .wave {
            display: inline-flex;
        }

        .wave span {
            width: 3px;
            height: 100%;
            background: #ffffff;
            border-radius: 2px;
            animation: bounce 0.8s ease-in-out infinite;
        }

        .wave span:nth-child(2) { animation-delay: 0.15s; }
        .wave span:nth-child(3) { animation-delay: 0.30s; }

        @keyframes bounce {
            0%, 100% { transform: scaleY(0.35); }
            50% { transform: scaleY(1); }
        }

        .footer-note {
            margin-top: 16px;
            text-align: center;
            font-size: 12px;
            color: var(--text-light);
            line-height: 1.5;
        }

        @media (max-width: 400px) {
            .card { padding: 18px; }
            .brand-header { flex-direction: column; align-items: flex-start; gap: 10px; }
        }
    </style>
</head>
<body>
    <body>
    @include('partials.navbar')

    <main class="app-shell">
        <header class="brand-header">
            <div class="brand-logo">
                <div class="logo-mark" aria-hidden="true">
                    <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                        <polyline points="14 2 14 8 20 8"/>
                        <line x1="9" y1="13" x2="15" y2="13"/>
                        <line x1="9" y1="17" x2="13" y2="17"/>
                    </svg>
                </div>
                <div>
                    <div class="brand-title">Document Reader</div>
                    <div class="brand-tag">Smart Photo-to-Voice Assistant</div>
                </div>
            </div>
            <div class="privacy-pill">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                </svg>
                Private
            </div>
        </header>

        <section class="card">
            <div class="hero-copy">
                <h1>Understand Any Document Instantly</h1>
                <p>Capture a clear photo of a bill, lab report, or letter to get a simple spoken summary.</p>
            </div>

            <span class="section-label">Summary & Voice Language</span>
            <div class="lang-group" role="group" aria-label="Select Language">
                <button type="button" class="lang-btn active" data-lang="hi">Hindi</button>
                <button type="button" class="lang-btn" data-lang="en">English</button>
            </div>

            <div class="action-zone" id="actionZone">
                <!-- Real Live Camera Button -->
                <button type="button" id="openCameraBtn" class="primary-btn">
                    <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/>
                        <circle cx="12" cy="13" r="4"/>
                    </svg>
                    Take Photo
                </button>
                <!-- Fallback input only used if browser blocks live camera API -->
                <input type="file" id="cameraFallbackInput" accept="image/*" capture="environment">

                <!-- Separate Gallery Upload Button -->
                <label for="galleryInput" class="secondary-btn">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
                        <circle cx="8.5" cy="8.5" r="1.5"/>
                        <polyline points="21 15 16 10 5 21"/>
                    </svg>
                    Upload from Gallery
                </label>
                <input type="file" id="galleryInput" accept="image/*">
            </div>

            <div class="supported-strip">
                <span class="chip">Utility Bills</span>
                <span class="chip">Medical Reports</span>
                <span class="chip">Bank Letters</span>
                <span class="chip">Notices</span>
            </div>

            <div class="preview-card" id="previewCard">
                <div class="preview-top">
                    <span class="preview-label">Selected Document</span>
                    <button type="button" class="clear-btn" id="clearBtn">Clear</button>
                </div>
                <img id="preview" alt="Document preview">
            </div>

            <div id="loader" role="status" aria-live="polite">
                <div class="loader-inner">
                    <div class="spinner"></div>
                    <div class="loader-text">
                        <strong>Analyzing document...</strong>
                        <span>Extracting key details, this usually takes 5–10 seconds.</span>
                    </div>
                </div>
            </div>

            <div id="errorBox" role="alert"></div>

            <div id="resultBox">
                <div class="result-header">
                    <span class="badge" id="docTypeBadge">Document</span>
                    <button type="button" class="copy-btn" id="copyBtn">Copy Text</button>
                </div>
                <div class="result-body">
                    <p id="summaryText"></p>
                    <div class="audio-bar">
                        <button type="button" class="speak-btn" id="speakBtn">
                            <span class="wave" aria-hidden="true">
                                <span></span><span></span><span></span>
                            </span>
                            <span id="speakBtnLabel">Listen Summary</span>
                        </button>
                        <button type="button" class="speed-btn" id="speedBtn" title="Change speech speed">0.95x</button>
                    </div>
                </div>
            </div>
        </section>

        <p class="footer-note">
            Your document photos are processed securely in memory and are not stored on our server.
        </p>
    </main>

    <!-- Live Camera Modal -->
    <div class="camera-modal" id="cameraModal" role="dialog" aria-modal="true" aria-label="Camera Capture">
        <div class="camera-box">
            <div class="camera-top">
                <span>Position document inside frame</span>
                <button type="button" class="cam-close-btn" id="closeCameraBtn">Close</button>
            </div>
            <div class="camera-stage">
                <video id="cameraVideo" autoplay playsinline muted></video>
                <div class="doc-guide"></div>
            </div>
            <div class="camera-controls">
                <button type="button" class="switch-cam-btn" id="switchCamBtn">Flip Camera</button>
                <button type="button" class="capture-btn" id="capturePhotoBtn">Capture Photo</button>
            </div>
        </div>
    </div>

    <script>
        let selectedLang = 'hi';
        let currentSummary = '';
        let previewUrl = null;
        let mediaStream = null;
        let currentFacingMode = 'environment';

        const speedOptions = [0.85, 0.95, 1.1];
        let speedIndex = 1;

        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
        const langVoiceMap = { hi: 'hi-IN', en: 'en-IN' };

        const actionZone = document.getElementById('actionZone');
        const openCameraBtn = document.getElementById('openCameraBtn');
        const cameraFallbackInput = document.getElementById('cameraFallbackInput');
        const galleryInput = document.getElementById('galleryInput');

        const cameraModal = document.getElementById('cameraModal');
        const cameraVideo = document.getElementById('cameraVideo');
        const closeCameraBtn = document.getElementById('closeCameraBtn');
        const switchCamBtn = document.getElementById('switchCamBtn');
        const capturePhotoBtn = document.getElementById('capturePhotoBtn');

        const previewCard = document.getElementById('previewCard');
        const previewImg = document.getElementById('preview');
        const loader = document.getElementById('loader');
        const errorBox = document.getElementById('errorBox');
        const resultBox = document.getElementById('resultBox');
        const docTypeBadge = document.getElementById('docTypeBadge');
        const summaryText = document.getElementById('summaryText');
        const speakBtn = document.getElementById('speakBtn');
        const speakBtnLabel = document.getElementById('speakBtnLabel');
        const speedBtn = document.getElementById('speedBtn');
        const copyBtn = document.getElementById('copyBtn');
        const clearBtn = document.getElementById('clearBtn');

        // Language Toggle
        document.querySelectorAll('.lang-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.lang-btn').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                selectedLang = btn.dataset.lang;
            });
        });

        // 1. TAKE PHOTO -> Request Live Camera Permission
        openCameraBtn.addEventListener('click', () => {
            errorBox.style.display = 'none';
            startLiveCamera(currentFacingMode);
        });

        async function startLiveCamera(facingMode) {
            // Check if browser supports getUserMedia (requires HTTPS or localhost)
            if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                cameraFallbackInput.click();
                return;
            }

            stopCameraStream();

            try {
                try {
                    mediaStream = await navigator.mediaDevices.getUserMedia({
                        video: {
                            facingMode: { ideal: facingMode },
                            width: { ideal: 1920 },
                            height: { ideal: 1080 }
                        },
                        audio: false
                    });
                } catch (constraintErr) {
                    // Fallback to any available camera (e.g., laptop webcam)
                    mediaStream = await navigator.mediaDevices.getUserMedia({
                        video: true,
                        audio: false
                    });
                }

                cameraVideo.srcObject = mediaStream;
                cameraModal.classList.add('open');
                await cameraVideo.play();
            } catch (err) {
                stopCameraStream();
                if (err.name === 'NotAllowedError' || err.name === 'PermissionDeniedError') {
                    showError('Camera permission denied. Please allow camera access in your browser settings or use "Upload from Gallery".');
                } else if (err.name === 'NotFoundError' || err.name === 'DevicesNotFoundError') {
                    showError('No camera found on this device. Please use "Upload from Gallery".');
                } else {
                    showError('Unable to access camera (' + err.message + '). Please use "Upload from Gallery".');
                }
            }
        }

        function stopCameraStream() {
            if (mediaStream) {
                mediaStream.getTracks().forEach(track => track.stop());
                mediaStream = null;
            }
            cameraVideo.srcObject = null;
        }

        function closeCameraModal() {
            stopCameraStream();
            cameraModal.classList.remove('open');
        }

        closeCameraBtn.addEventListener('click', closeCameraModal);

        // Switch between Rear and Front camera
        switchCamBtn.addEventListener('click', () => {
            currentFacingMode = currentFacingMode === 'environment' ? 'user' : 'environment';
            startLiveCamera(currentFacingMode);
        });

        // Capture frame from live camera video
        capturePhotoBtn.addEventListener('click', () => {
            if (!cameraVideo.videoWidth || !cameraVideo.videoHeight) return;

            const maxWidth = 1200;
            let width = cameraVideo.videoWidth;
            let height = cameraVideo.videoHeight;

            if (width > maxWidth) {
                height = Math.round((height * maxWidth) / width);
                width = maxWidth;
            }

            const canvas = document.createElement('canvas');
            canvas.width = width;
            canvas.height = height;
            canvas.getContext('2d').drawImage(cameraVideo, 0, 0, width, height);

            closeCameraModal();

            canvas.toBlob((blob) => {
                if (!blob) {
                    showError('Failed to capture photo. Please try again.');
                    return;
                }
                showPreviewAndUploadBlob(blob);
            }, 'image/jpeg', 0.82);
        });

        // 2. UPLOAD FROM GALLERY -> Separate File Picker
        galleryInput.addEventListener('change', handleFileSelect);
        cameraFallbackInput.addEventListener('change', handleFileSelect);

        // Desktop Drag & Drop
        ['dragenter', 'dragover'].forEach(evt => {
            actionZone.addEventListener(evt, (e) => {
                e.preventDefault();
                actionZone.classList.add('drag-over');
            });
        });
        ['dragleave', 'drop'].forEach(evt => {
            actionZone.addEventListener(evt, (e) => {
                e.preventDefault();
                actionZone.classList.remove('drag-over');
            });
        });
        actionZone.addEventListener('drop', (e) => {
            const file = e.dataTransfer.files[0];
            if (file && file.type.startsWith('image/')) {
                processGalleryFile(file);
            } else {
                showError('Please drop a valid image file (JPG, PNG, or WEBP).');
            }
        });

        function handleFileSelect(e) {
            const file = e.target.files[0];
            if (!file) return;
            processGalleryFile(file);
            e.target.value = '';
        }

        function processGalleryFile(file) {
            stopSpeaking();
            errorBox.style.display = 'none';
            resultBox.style.display = 'none';

            if (previewUrl) URL.revokeObjectURL(previewUrl);
            previewUrl = URL.createObjectURL(file);
            previewImg.src = previewUrl;
            previewCard.style.display = 'block';

            loader.style.display = 'block';
            actionZone.classList.add('is-loading');

            const img = new Image();
            const tempUrl = URL.createObjectURL(file);
            img.src = tempUrl;

            img.onerror = () => {
                URL.revokeObjectURL(tempUrl);
                resetLoadingState();
                showError('Invalid image file. Please select a valid photo.');
            };

            img.onload = () => {
                URL.revokeObjectURL(tempUrl);
                const maxWidth = 1200;
                let width = img.width;
                let height = img.height;

                if (width > maxWidth) {
                    height = Math.round((height * maxWidth) / width);
                    width = maxWidth;
                }

                const canvas = document.createElement('canvas');
                canvas.width = width;
                canvas.height = height;
                canvas.getContext('2d').drawImage(img, 0, 0, width, height);

                canvas.toBlob((blob) => {
                    if (!blob) {
                        resetLoadingState();
                        showError('Failed to process image. Please try another photo.');
                        return;
                    }
                    uploadImageBlob(blob);
                }, 'image/jpeg', 0.78);
            };
        }

        function showPreviewAndUploadBlob(blob) {
            stopSpeaking();
            errorBox.style.display = 'none';
            resultBox.style.display = 'none';

            if (previewUrl) URL.revokeObjectURL(previewUrl);
            previewUrl = URL.createObjectURL(blob);
            previewImg.src = previewUrl;
            previewCard.style.display = 'block';

            loader.style.display = 'block';
            actionZone.classList.add('is-loading');
            uploadImageBlob(blob);
        }

        async function uploadImageBlob(blob) {
            const formData = new FormData();
            formData.append('document', blob, 'document.jpg');
            formData.append('language', selectedLang);

            try {
                const res = await fetch("{{ route('scan.analyze') }}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                const data = await res.json().catch(() => null);
                resetLoadingState();

                if (!res.ok || !data || !data.success) {
                    showError((data && data.message) || `Request failed with status ${res.status}. Please try again.`);
                    return;
                }

                currentSummary = data.summary;
                docTypeBadge.textContent = data.doc_type;
                summaryText.textContent = data.summary;
                resultBox.style.display = 'block';
                resultBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });

                speakText(currentSummary);
            } catch (err) {
                resetLoadingState();
                showError('Network error. Please check your internet connection and try again.');
            }
        }

        // Clear / Reset
        clearBtn.addEventListener('click', () => {
            stopSpeaking();
            if (previewUrl) URL.revokeObjectURL(previewUrl);
            previewUrl = null;
            currentSummary = '';
            previewCard.style.display = 'none';
            resultBox.style.display = 'none';
            errorBox.style.display = 'none';
        });

        // Copy Summary Text
        copyBtn.addEventListener('click', async () => {
            if (!currentSummary) return;
            try {
                await navigator.clipboard.writeText(currentSummary);
                copyBtn.textContent = 'Copied!';
                setTimeout(() => { copyBtn.textContent = 'Copy Text'; }, 1800);
            } catch {
                copyBtn.textContent = 'Copy Failed';
                setTimeout(() => { copyBtn.textContent = 'Copy Text'; }, 1800);
            }
        });

        // Speech Speed Toggle
        speedBtn.addEventListener('click', () => {
            speedIndex = (speedIndex + 1) % speedOptions.length;
            speedBtn.textContent = speedOptions[speedIndex].toFixed(2).replace(/0$/, '') + 'x';
            if (window.speechSynthesis && window.speechSynthesis.speaking) {
                speakText(currentSummary);
            }
        });

        function resetLoadingState() {
            loader.style.display = 'none';
            actionZone.classList.remove('is-loading');
        }

        function showError(msg) {
            errorBox.textContent = msg;
            errorBox.style.display = 'block';
        }

        speakBtn.addEventListener('click', () => {
            if (window.speechSynthesis && window.speechSynthesis.speaking) {
                stopSpeaking();
            } else {
                speakText(currentSummary);
            }
        });

        function speakText(text) {
            if (!('speechSynthesis' in window) || !text) return;
            window.speechSynthesis.cancel();

            const targetLang = langVoiceMap[selectedLang] || 'hi-IN';
            const utterance = new SpeechSynthesisUtterance(text);
            utterance.lang = targetLang;
            utterance.rate = speedOptions[speedIndex];

            const voices = window.speechSynthesis.getVoices();
            const matchedVoice = voices.find(v => v.lang.toLowerCase() === targetLang.toLowerCase())
                || voices.find(v => v.lang.toLowerCase().startsWith(selectedLang));
            if (matchedVoice) utterance.voice = matchedVoice;

            utterance.onstart = () => {
                speakBtnLabel.textContent = 'Stop Audio';
                speakBtn.classList.add('stop');
            };
            utterance.onend = utterance.onerror = () => {
                speakBtnLabel.textContent = 'Listen Summary';
                speakBtn.classList.remove('stop');
            };

            window.speechSynthesis.speak(utterance);
        }

        function stopSpeaking() {
            if ('speechSynthesis' in window) {
                window.speechSynthesis.cancel();
            }
            speakBtnLabel.textContent = 'Listen Summary';
            speakBtn.classList.remove('stop');
        }
    </script>
</body>
</html>