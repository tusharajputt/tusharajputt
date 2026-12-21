<style>
    .hub-nav-wrapper {
        width: 100%;
        max-width: 780px;
        margin: 0 auto 22px;
        background: rgba(255, 255, 255, 0.94);
        backdrop-filter: blur(10px);
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        padding: 12px;
        box-shadow: 0 10px 28px -12px rgba(15, 23, 42, 0.10);
    }

    .hub-nav-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 0 4px 10px;
        margin-bottom: 10px;
        border-bottom: 1px solid #f1f5f9;
    }

    .hub-brand {
        display: flex;
        align-items: center;
        gap: 8px;
        min-width: 0;
    }

    .hub-brand-icon {
        width: 26px;
        height: 26px;
        border-radius: 8px;
        background: #0f172a;
        color: #ffffff;
        display: grid;
        place-items: center;
        flex-shrink: 0;
    }

    .hub-brand-text {
        font-size: 13px;
        font-weight: 700;
        color: #0f172a;
        letter-spacing: -0.01em;
    }

    .hub-brand-sub {
        font-size: 11.5px;
        color: #64748b;
        font-weight: 500;
        margin-left: 6px;
    }

    .hub-count-badge {
        font-size: 11px;
        font-weight: 600;
        color: #475569;
        background: #f1f5f9;
        padding: 4px 9px;
        border-radius: 999px;
        white-space: nowrap;
    }

    .hub-tools-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 8px;
    }

    .hub-tool-card {
        --accent: #2563eb;
        --accent-soft: #eff6ff;
        --accent-border: #bfdbfe;

        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 12px;
        border-radius: 13px;
        border: 1.5px solid #f1f5f9;
        background: #f8fafc;
        text-decoration: none;
        color: #0f172a;
        transition: all 0.18s ease;
        position: relative;
        min-width: 0;
    }

    .hub-tool-card:hover {
        background: #ffffff;
        border-color: #cbd5e1;
        transform: translateY(-1px);
    }

    /* Per-topic color themes */
    .hub-tool-card.theme-docs {
        --accent: #2563eb;
        --accent-soft: #eff6ff;
        --accent-border: #93c5fd;
    }

    .hub-tool-card.theme-market {
        --accent: #059669;
        --accent-soft: #ecfdf5;
        --accent-border: #6ee7b7;
    }

    .hub-tool-card.theme-shopping {
        --accent: #ea580c;
        --accent-soft: #fff7ed;
        --accent-border: #fdba74;
    }

    .hub-tool-card.active {
        background: var(--accent-soft);
        border-color: var(--accent-border);
        box-shadow: 0 6px 16px -8px rgba(15, 23, 42, 0.16);
    }

    .hub-tool-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        color: var(--accent);
        display: grid;
        place-items: center;
        flex-shrink: 0;
        transition: all 0.18s ease;
    }

    .hub-tool-card.active .hub-tool-icon {
        background: var(--accent);
        border-color: var(--accent);
        color: #ffffff;
    }

    .hub-tool-meta {
        min-width: 0;
        display: flex;
        flex-direction: column;
        gap: 2px;
    }

    .hub-topic-tag {
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--accent);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .hub-tool-name {
        font-size: 13.5px;
        font-weight: 700;
        color: #0f172a;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .hub-active-dot {
        display: none;
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: var(--accent);
        position: absolute;
        top: 9px;
        right: 9px;
    }

    .hub-tool-card.active .hub-active-dot {
        display: block;
    }

    @media (max-width: 640px) {
        .hub-brand-sub {
            display: none;
        }

        .hub-tools-grid {
            display: flex;
            overflow-x: auto;
            gap: 8px;
            padding-bottom: 2px;
            scrollbar-width: none;
        }

        .hub-tools-grid::-webkit-scrollbar {
            display: none;
        }

        .hub-tool-card {
            flex: 0 0 auto;
            min-width: 170px;
        }
    }
</style>

<nav class="hub-nav-wrapper" aria-label="Utility Hub Navigation">
    <div class="hub-nav-header">
        <div class="hub-brand">
            <span class="hub-brand-icon" aria-hidden="true">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="7" height="7" rx="1"/>
                    <rect x="14" y="3" width="7" height="7" rx="1"/>
                    <rect x="3" y="14" width="7" height="7" rx="1"/>
                    <rect x="14" y="14" width="7" height="7" rx="1"/>
                </svg>
            </span>
            <span class="hub-brand-text">Utility Hub</span>
            <span class="hub-brand-sub">Explore independent tools by category</span>
        </div>
        <span class="hub-count-badge">3 Categories</span>
    </div>

    <div class="hub-tools-grid">
        <a href="{{ route('scan.index') }}" class="hub-tool-card theme-docs {{ request()->routeIs('scan.*') ? 'active' : '' }}">
            <span class="hub-tool-icon" aria-hidden="true">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/>
                    <line x1="9" y1="13" x2="15" y2="13"/>
                    <line x1="9" y1="17" x2="13" y2="17"/>
                </svg>
            </span>
            <span class="hub-tool-meta">
                <span class="hub-topic-tag">AI &amp; Documents</span>
                <span class="hub-tool-name">DocReader</span>
            </span>
            <span class="hub-active-dot" aria-hidden="true"></span>
        </a>

        <a href="{{ route('market.index') }}" class="hub-tool-card theme-market {{ request()->routeIs('market.*') ? 'active' : '' }}">
            <span class="hub-tool-icon" aria-hidden="true">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/>
                    <polyline points="17 6 23 6 23 12"/>
                </svg>
            </span>
            <span class="hub-tool-meta">
                <span class="hub-topic-tag">Indian Stocks</span>
                <span class="hub-tool-name">Market Movers</span>
            </span>
            <span class="hub-active-dot" aria-hidden="true"></span>
        </a>

        <a href="{{ route('compare.index') }}" class="hub-tool-card theme-shopping {{ request()->routeIs('compare.*') ? 'active' : '' }}">
            <span class="hub-tool-icon" aria-hidden="true">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="9" cy="21" r="1"/>
                    <circle cx="20" cy="21" r="1"/>
                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                </svg>
            </span>
            <span class="hub-tool-meta">
                <span class="hub-topic-tag">Online Shopping</span>
                <span class="hub-tool-name">Price Compare</span>
            </span>
            <span class="hub-active-dot" aria-hidden="true"></span>
        </a>

        {{-- Add future topic-based tools here with their own theme class --}}
    </div>
</nav>