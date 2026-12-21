<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Price Compare — Amazon, Flipkart & All Indian Stores</title>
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
            --green: #059669;
            --green-soft: #ecfdf5;
            --amber-soft: #fffbeb;
            --amber-border: #fde68a;
            --radius-lg: 20px;
            --radius-md: 14px;
            --shadow: 0 20px 45px -12px rgba(15, 23, 42, 0.08), 0 4px 12px -2px rgba(15, 23, 42, 0.04);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(155deg, var(--bg-start) 0%, var(--bg-end) 100%);
            color: var(--text-main);
            padding: 20px 16px 44px;
        }

        .compare-shell {
            width: 100%;
            max-width: 780px;
            margin: 0 auto;
        }

        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 20px;
            box-shadow: var(--shadow);
            margin-bottom: 16px;
        }

        .head-title {
            font-size: 21px;
            font-weight: 700;
            letter-spacing: -0.02em;
            margin-bottom: 4px;
        }

        .head-sub {
            font-size: 13.5px;
            color: var(--text-muted);
            margin-bottom: 16px;
        }

        /* Search Bar */
        .search-form {
            display: flex;
            gap: 8px;
        }

        .search-input {
            flex: 1;
            padding: 13px 16px;
            border: 1.5px solid var(--border);
            border-radius: 12px;
            font-size: 15px;
            color: var(--text-main);
            background: var(--surface-soft);
            outline: none;
            transition: border-color 0.15s ease, background 0.15s ease;
        }

        .search-input:focus {
            border-color: var(--primary);
            background: #ffffff;
        }

        .search-btn {
            border: none;
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            color: #ffffff;
            padding: 0 22px;
            border-radius: 12px;
            font-size: 14.5px;
            font-weight: 600;
            cursor: pointer;
            white-space: nowrap;
            box-shadow: 0 8px 18px -6px rgba(37, 99, 235, 0.45);
        }

        .search-btn:disabled {
            opacity: 0.65;
            cursor: wait;
        }

        .quick-chips {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-top: 12px;
        }

        .chip-btn {
            border: 1px solid var(--border);
            background: #f8fafc;
            color: var(--text-muted);
            padding: 5px 11px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
        }

        .chip-btn:hover {
            border-color: var(--primary);
            color: var(--primary);
            background: #eff6ff;
        }

        /* Quick Direct Store Redirects */
        .stores-section {
            display: none;
            margin-bottom: 16px;
        }

        .section-label {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: var(--text-light);
            margin-bottom: 10px;
        }

        .store-links-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .store-jump-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
            background: #ffffff;
            border: 1px solid var(--border);
            color: var(--text-main);
            padding: 8px 13px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            transition: transform 0.14s ease, border-color 0.14s ease;
        }

        .store-jump-btn:hover {
            transform: translateY(-1px);
            border-color: var(--primary);
            color: var(--primary);
        }

        .store-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        /* Notice Banner */
        .notice-box {
            display: none;
            padding: 12px 14px;
            border-radius: 12px;
            background: var(--amber-soft);
            border: 1px solid var(--amber-border);
            color: #92400e;
            font-size: 13px;
            line-height: 1.5;
            margin-bottom: 16px;
        }

        /* Toolbar */
        .toolbar {
            display: none;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 14px;
        }

        .filter-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .filter-btn {
            border: 1px solid var(--border);
            background: #ffffff;
            color: var(--text-muted);
            padding: 7px 12px;
            border-radius: 999px;
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
        }

        .filter-btn.active {
            background: var(--text-main);
            color: #ffffff;
            border-color: var(--text-main);
        }

        .sort-select {
            border: 1px solid var(--border);
            background: #ffffff;
            color: var(--text-main);
            padding: 7px 10px;
            border-radius: 10px;
            font-size: 12.5px;
            font-weight: 600;
        }

        /* Product Results */
        .results-grid {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .product-card {
            display: flex;
            gap: 14px;
            align-items: center;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-md);
            padding: 14px;
            box-shadow: 0 6px 18px -10px rgba(15, 23, 42, 0.08);
        }

        .product-card.is-best {
            border-color: #6ee7b7;
            background: linear-gradient(180deg, #ffffff 0%, #f0fdf4 100%);
        }

        .product-thumb {
            width: 78px;
            height: 78px;
            object-fit: contain;
            border-radius: 10px;
            background: #f8fafc;
            border: 1px solid #f1f5f9;
            padding: 6px;
            flex-shrink: 0;
        }

        .product-info {
            flex: 1;
            min-width: 0;
        }

        .badges-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 6px;
            margin-bottom: 5px;
        }

        .store-badge {
            font-size: 11px;
            font-weight: 700;
            padding: 3px 8px;
            border-radius: 999px;
            background: #f1f5f9;
            color: #334155;
        }

        .store-badge.amazon {
            background: #fff7ed;
            color: #c2410c;
        }

        .store-badge.flipkart {
            background: #eff6ff;
            color: #1d4ed8;
        }

        .best-badge {
            font-size: 11px;
            font-weight: 700;
            padding: 3px 8px;
            border-radius: 999px;
            background: var(--green);
            color: #ffffff;
        }

        .product-title {
            font-size: 14.5px;
            font-weight: 600;
            color: var(--text-main);
            line-height: 1.4;
            margin-bottom: 6px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .product-meta {
            font-size: 12px;
            color: var(--text-light);
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .product-action {
            text-align: right;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 6px;
        }

        .price-now {
            font-size: 18px;
            font-weight: 700;
            color: var(--text-main);
        }

        .price-old {
            font-size: 12px;
            color: var(--text-light);
            text-decoration: line-through;
        }

        .visit-btn {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            text-decoration: none;
            background: var(--primary);
            color: #ffffff;
            padding: 9px 14px;
            border-radius: 10px;
            font-size: 12.5px;
            font-weight: 600;
            white-space: nowrap;
        }

        .visit-btn:hover {
            background: var(--primary-hover);
        }

        .status-box {
            text-align: center;
            padding: 32px 16px;
            color: var(--text-muted);
            font-size: 14px;
        }

        .spinner {
            width: 26px;
            height: 26px;
            border: 3px solid #cbd5e1;
            border-top-color: var(--primary);
            border-radius: 50%;
            animation: spin 0.75s linear infinite;
            margin: 0 auto 10px;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        @media (max-width: 580px) {
            .search-form { flex-direction: column; }
            .search-btn { padding: 13px; }
            .product-card { flex-direction: column; align-items: stretch; }
            .product-thumb { width: 100%; height: 140px; }
            .product-action {
                flex-direction: row;
                align-items: center;
                justify-content: space-between;
                padding-top: 8px;
                border-top: 1px solid #f1f5f9;
            }
        }
    </style>
</head>
<body>
    @include('partials.navbar')

    <main class="compare-shell">
        <section class="card">
            <h1 class="head-title">Product Price Compare</h1>
            <p class="head-sub">Kisi bhi product ka naam likhein — Amazon, Flipkart aur baaki Indian sites ka price compare karke seedha website par jayein.</p>

            <form class="search-form" id="searchForm">
                <input
                    type="text"
                    id="queryInput"
                    class="search-input"
                    placeholder="e.g. iPhone 16 128GB, Boat Airdopes, LG 1.5 Ton AC..."
                    required
                    minlength="2"
                >
                <button type="submit" class="search-btn" id="searchBtn">Compare Price</button>
            </form>

            <div class="quick-chips">
                <button type="button" class="chip-btn" data-q="iPhone 16 128GB">iPhone 16</button>
                <button type="button" class="chip-btn" data-q="Samsung Galaxy S24">Samsung S24</button>
                <button type="button" class="chip-btn" data-q="Sony WH-1000XM5">Sony XM5</button>
                <button type="button" class="chip-btn" data-q="MacBook Air M2">MacBook Air M2</button>
                <button type="button" class="chip-btn" data-q="OnePlus Nord CE 4">OnePlus Nord</button>
            </div>
        </section>

        <section class="card stores-section" id="storesSection">
            <div class="section-label">Direct Store Search Links</div>
            <div class="store-links-grid" id="storeLinksGrid"></div>
        </section>

        <div class="notice-box" id="noticeBox"></div>

        <div class="toolbar" id="toolbar">
            <div class="filter-pills">
                <button type="button" class="filter-btn active" data-filter="all">All Stores</button>
                <button type="button" class="filter-btn" data-filter="amazon">Amazon</button>
                <button type="button" class="filter-btn" data-filter="flipkart">Flipkart</button>
                <button type="button" class="filter-btn" data-filter="other">Other Sites</button>
            </div>
            <select id="sortSelect" class="sort-select" aria-label="Sort results">
                <option value="low">Price: Low to High</option>
                <option value="high">Price: High to Low</option>
            </select>
        </div>

        <section id="resultsArea">
            <div class="card status-box">
                Upar kisi bhi product ka naam search karein price comparison dekhne ke liye.
            </div>
        </section>
    </main>

    <script>
        let allProducts = [];
        let activeFilter = 'all';

        const searchForm = document.getElementById('searchForm');
        const queryInput = document.getElementById('queryInput');
        const searchBtn = document.getElementById('searchBtn');
        const storesSection = document.getElementById('storesSection');
        const storeLinksGrid = document.getElementById('storeLinksGrid');
        const noticeBox = document.getElementById('noticeBox');
        const toolbar = document.getElementById('toolbar');
        const sortSelect = document.getElementById('sortSelect');
        const resultsArea = document.getElementById('resultsArea');

        function escapeHtml(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        function renderQuickStores(stores) {
            if (!stores || !stores.length) {
                storesSection.style.display = 'none';
                return;
            }
            storeLinksGrid.innerHTML = stores.map(s => `
                <a href="${escapeHtml(s.url)}" target="_blank" rel="noopener noreferrer" class="store-jump-btn">
                    <span class="store-dot" style="background:${escapeHtml(s.color)};"></span>
                    ${escapeHtml(s.name)} ↗
                </a>
            `).join('');
            storesSection.style.display = 'block';
        }

        function renderProducts() {
            if (!allProducts.length) {
                toolbar.style.display = 'none';
                resultsArea.innerHTML = '';
                return;
            }

            toolbar.style.display = 'flex';

            let list = allProducts.filter(item => {
                if (activeFilter === 'all') return true;
                return item.store_group === activeFilter;
            });

            const sortMode = sortSelect.value;
            list.sort((a, b) => {
                const pa = a.extracted_price ?? (sortMode === 'low' ? Number.MAX_SAFE_INTEGER : -1);
                const pb = b.extracted_price ?? (sortMode === 'low' ? Number.MAX_SAFE_INTEGER : -1);
                return sortMode === 'low' ? pa - pb : pb - pa;
            });

            if (!list.length) {
                resultsArea.innerHTML = `<div class="card status-box">Is store filter mein koi listing nahi mili. "All Stores" select karein ya upar Direct Store Link use karein.</div>`;
                return;
            }

            const validPrices = list.map(p => p.extracted_price).filter(p => typeof p === 'number' && p > 0);
            const lowestPrice = validPrices.length ? Math.min(...validPrices) : null;

            const html = list.map(p => {
                const isBest = lowestPrice !== null && p.extracted_price === lowestPrice;
                const badgeClass = p.store_group === 'amazon' ? 'amazon' : (p.store_group === 'flipkart' ? 'flipkart' : '');
                const ratingHtml = p.rating ? `<span>★ ${escapeHtml(p.rating)}${p.reviews ? ` (${escapeHtml(p.reviews)})` : ''}</span>` : '';
                const deliveryHtml = p.delivery ? `<span>${escapeHtml(p.delivery)}</span>` : '';
                const thumbHtml = p.thumbnail
                    ? `<img src="${escapeHtml(p.thumbnail)}" alt="${escapeHtml(p.title)}" class="product-thumb" loading="lazy">`
                    : `<div class="product-thumb" style="display:grid;place-items:center;font-size:11px;color:#94a3b8;">No Image</div>`;

                return `
                    <article class="product-card ${isBest ? 'is-best' : ''}">
                        ${thumbHtml}
                        <div class="product-info">
                            <div class="badges-row">
                                <span class="store-badge ${badgeClass}">${escapeHtml(p.source)}</span>
                                ${isBest ? '<span class="best-badge">Lowest Price</span>' : ''}
                            </div>
                            <div class="product-title">${escapeHtml(p.title)}</div>
                            <div class="product-meta">
                                ${ratingHtml}
                                ${deliveryHtml}
                            </div>
                        </div>
                        <div class="product-action">
                            <div>
                                <div class="price-now">${escapeHtml(p.price)}</div>
                                ${p.old_price ? `<div class="price-old">${escapeHtml(p.old_price)}</div>` : ''}
                            </div>
                            <a href="${escapeHtml(p.url)}" target="_blank" rel="noopener noreferrer" class="visit-btn">
                                Go to Store ↗
                            </a>
                        </div>
                    </article>
                `;
            }).join('');

            resultsArea.innerHTML = `<div class="results-grid">${html}</div>`;
        }

        async function runSearch(query) {
            const cleanQuery = query.trim();
            if (cleanQuery.length < 2) return;

            queryInput.value = cleanQuery;
            searchBtn.disabled = true;
            searchBtn.textContent = 'Searching...';
            noticeBox.style.display = 'none';
            toolbar.style.display = 'none';

            resultsArea.innerHTML = `
                <div class="card status-box">
                    <div class="spinner"></div>
                    Amazon, Flipkart aur baaki stores par prices check ho rahe hain...
                </div>
            `;

            try {
                const url = "{{ route('compare.search') }}?q=" + encodeURIComponent(cleanQuery);
                const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
                const json = await res.json();

                if (!res.ok || !json.success) {
                    throw new Error(json.message || 'Search failed. Please try again.');
                }

                renderQuickStores(json.quick_stores || []);
                allProducts = json.products || [];

                if (json.notice) {
                    noticeBox.textContent = json.notice;
                    noticeBox.style.display = 'block';
                }

                renderProducts();
            } catch (err) {
                resultsArea.innerHTML = `<div class="card status-box" style="color:#dc2626;">${escapeHtml(err.message)}</div>`;
            } finally {
                searchBtn.disabled = false;
                searchBtn.textContent = 'Compare Price';
            }
        }

        searchForm.addEventListener('submit', (e) => {
            e.preventDefault();
            runSearch(queryInput.value);
        });

        document.querySelectorAll('.chip-btn').forEach(btn => {
            btn.addEventListener('click', () => runSearch(btn.dataset.q));
        });

        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                activeFilter = btn.dataset.filter;
                renderProducts();
            });
        });

        sortSelect.addEventListener('change', renderProducts);
    </script>
</body>
</html>