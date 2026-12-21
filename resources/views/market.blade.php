<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Indian Market Movers — Top Gainers & Losers Today</title>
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
            --green: #059669;
            --green-soft: #ecfdf5;
            --red: #dc2626;
            --red-soft: #fef2f2;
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
            padding: 20px 16px 40px;
        }

        .market-shell {
            width: 100%;
            max-width: 780px;
            margin: 0 auto;
        }

        .page-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 16px;
            flex-wrap: wrap;
        }

        .page-head h1 {
            font-size: 21px;
            font-weight: 700;
            letter-spacing: -0.02em;
        }

        .page-head p {
            font-size: 13px;
            color: var(--text-light);
            margin-top: 2px;
        }

        .refresh-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border: 1px solid var(--border);
            background: #ffffff;
            color: var(--text-main);
            padding: 9px 14px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .refresh-btn:hover {
            border-color: var(--primary);
            color: var(--primary);
        }

        .refresh-btn:disabled {
            opacity: 0.6;
            cursor: wait;
        }

        /* Index Cards */
        .index-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            margin-bottom: 18px;
        }

        .index-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-md);
            padding: 14px 16px;
            box-shadow: 0 6px 18px -8px rgba(15, 23, 42, 0.06);
        }

        .index-label {
            font-size: 12px;
            font-weight: 700;
            color: var(--text-light);
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .index-price {
            font-size: 20px;
            font-weight: 700;
            margin: 4px 0;
        }

        .index-change {
            font-size: 13px;
            font-weight: 600;
        }

        .up { color: var(--green); }
        .down { color: var(--red); }

        /* Main Movers Card */
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 18px;
            box-shadow: var(--shadow);
        }

        .tabs {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 6px;
            background: #f1f5f9;
            padding: 5px;
            border-radius: 12px;
            margin-bottom: 16px;
        }

        .tab-btn {
            border: none;
            background: transparent;
            padding: 10px 12px;
            border-radius: 9px;
            font-size: 14px;
            font-weight: 700;
            color: var(--text-muted);
            cursor: pointer;
            transition: all 0.18s ease;
        }

        .tab-btn.active.gainers-tab {
            background: #ffffff;
            color: var(--green);
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.08);
        }

        .tab-btn.active.losers-tab {
            background: #ffffff;
            color: var(--red);
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.08);
        }

        /* Stock List */
        .stock-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .stock-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 12px 14px;
            border: 1px solid #f1f5f9;
            background: var(--surface-soft);
            border-radius: 12px;
        }

        .stock-left {
            min-width: 0;
        }

        .stock-symbol {
            font-size: 15px;
            font-weight: 700;
            color: var(--text-main);
        }

        .stock-name {
            font-size: 12.5px;
            color: var(--text-light);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 240px;
        }

        .stock-right {
            text-align: right;
            flex-shrink: 0;
        }

        .stock-price {
            font-size: 15px;
            font-weight: 700;
            color: var(--text-main);
        }

        .pct-badge {
            display: inline-block;
            margin-top: 3px;
            padding: 3px 8px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
        }

        .pct-badge.up {
            background: var(--green-soft);
            color: var(--green);
        }

        .pct-badge.down {
            background: var(--red-soft);
            color: var(--red);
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

        .meta-footer {
            margin-top: 14px;
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
            font-size: 12px;
            color: var(--text-light);
        }

        @media (max-width: 520px) {
            .index-grid { grid-template-columns: 1fr; }
            .stock-name { max-width: 170px; }
        }
    </style>
</head>
<body>
    @include('partials.navbar')

    <main class="market-shell">
        <div class="page-head">
            <div>
                <h1>Indian Market Movers</h1>
                <p>NSE Top Gainers & Top Losers (NIFTY 50 Heavyweights)</p>
            </div>
            <button type="button" class="refresh-btn" id="refreshBtn">Refresh Data</button>
        </div>

        <section class="index-grid">
            <div class="index-card">
                <div class="index-label">NIFTY 50</div>
                <div class="index-price" id="niftyPrice">--</div>
                <div class="index-change" id="niftyChange">Loading...</div>
            </div>
            <div class="index-card">
                <div class="index-label">SENSEX</div>
                <div class="index-price" id="sensexPrice">--</div>
                <div class="index-change" id="sensexChange">Loading...</div>
            </div>
        </section>

        <section class="card">
            <div class="tabs" role="tablist">
                <button type="button" class="tab-btn gainers-tab active" id="tabGainers">Top Gainers</button>
                <button type="button" class="tab-btn losers-tab" id="tabLosers">Top Losers</button>
            </div>

            <div id="marketContent">
                <div class="status-box">
                    <div class="spinner"></div>
                    Loading live NSE market movers...
                </div>
            </div>

            <div class="meta-footer">
                <span id="updatedAtText">Last updated: --</span>
                <span>Data cached for 5 min • For informational use only</span>
            </div>
        </section>
    </main>

    <script>
        let marketData = { gainers: [], losers: [] };
        let activeTab = 'gainers';

        const refreshBtn = document.getElementById('refreshBtn');
        const tabGainers = document.getElementById('tabGainers');
        const tabLosers = document.getElementById('tabLosers');
        const marketContent = document.getElementById('marketContent');
        const updatedAtText = document.getElementById('updatedAtText');

        const inrFormatter = new Intl.NumberFormat('en-IN', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });

        function escapeHtml(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        function formatPrice(val) {
            return '₹' + inrFormatter.format(val);
        }

        function formatIndex(priceElId, changeElId, idx) {
            const priceEl = document.getElementById(priceElId);
            const changeEl = document.getElementById(changeElId);
            if (!idx) {
                priceEl.textContent = '--';
                changeEl.textContent = 'Unavailable';
                changeEl.className = 'index-change';
                return;
            }
            const isUp = idx.change >= 0;
            const sign = isUp ? '+' : '';
            priceEl.textContent = inrFormatter.format(idx.price);
            changeEl.textContent = `${sign}${inrFormatter.format(idx.change)} (${sign}${idx.change_percent}%)`;
            changeEl.className = 'index-change ' + (isUp ? 'up' : 'down');
        }

        function renderStocks() {
            const list = activeTab === 'gainers' ? marketData.gainers : marketData.losers;

            if (!list || list.length === 0) {
                marketContent.innerHTML = `<div class="status-box">No ${activeTab === 'gainers' ? 'gainer' : 'loser'} stocks are available right now.</div>`;
                return;
            }

            const html = list.map(stock => {
                const isUp = stock.change >= 0;
                const sign = isUp ? '+' : '';
                const cls = isUp ? 'up' : 'down';

                return `
                    <div class="stock-row">
                        <div class="stock-left">
                            <div class="stock-symbol">${escapeHtml(stock.symbol)}</div>
                            <div class="stock-name">${escapeHtml(stock.name)}</div>
                        </div>
                        <div class="stock-right">
                            <div class="stock-price">${formatPrice(stock.price)}</div>
                            <span class="pct-badge ${cls}">
                                ${sign}${stock.change_percent}% (${sign}₹${inrFormatter.format(Math.abs(stock.change))})
                            </span>
                        </div>
                    </div>
                `;
            }).join('');

            marketContent.innerHTML = `<div class="stock-list">${html}</div>`;
        }

        async function loadMarketData(forceRefresh = false) {
            refreshBtn.disabled = true;
            refreshBtn.textContent = 'Refreshing...';

            if (!marketData.gainers.length && !marketData.losers.length) {
                marketContent.innerHTML = `
                    <div class="status-box">
                        <div class="spinner"></div>
                        Loading live NSE market movers...
                    </div>
                `;
            }

            try {
                const url = "{{ route('market.data') }}" + (forceRefresh ? '?refresh=1' : '');
                const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
                const json = await res.json();

                if (!res.ok || !json.success) {
                    throw new Error(json.message || 'Failed to load market data. Please try again.');
                }

                marketData = json.data;
                formatIndex('niftyPrice', 'niftyChange', marketData.indices?.nifty);
                formatIndex('sensexPrice', 'sensexChange', marketData.indices?.sensex);
                updatedAtText.textContent = 'Last updated: ' + (marketData.updated_at || '--');
                renderStocks();
            } catch (err) {
                marketContent.innerHTML = `<div class="status-box" style="color:#dc2626;">${escapeHtml(err.message)}</div>`;
            } finally {
                refreshBtn.disabled = false;
                refreshBtn.textContent = 'Refresh Data';
            }
        }

        tabGainers.addEventListener('click', () => {
            activeTab = 'gainers';
            tabGainers.classList.add('active');
            tabLosers.classList.remove('active');
            renderStocks();
        });

        tabLosers.addEventListener('click', () => {
            activeTab = 'losers';
            tabLosers.classList.add('active');
            tabGainers.classList.remove('active');
            renderStocks();
        });

        refreshBtn.addEventListener('click', () => loadMarketData(true));

        loadMarketData(false);
    </script>
</body>
</html>