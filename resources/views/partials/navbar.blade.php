<style>
    .top-feature-nav {
        width: 100%;
        max-width: 780px;
        margin: 0 auto 20px;
        background: rgba(255, 255, 255, 0.92);
        backdrop-filter: blur(10px);
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 8px;
        display: flex;
        align-items: center;
        gap: 6px;
        overflow-x: auto;
        box-shadow: 0 8px 24px -10px rgba(15, 23, 42, 0.08);
        scrollbar-width: none;
    }

    .top-feature-nav::-webkit-scrollbar {
        display: none;
    }

    .nav-pill-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 10px 15px;
        border-radius: 11px;
        text-decoration: none;
        font-size: 13.5px;
        font-weight: 600;
        color: #475569;
        white-space: nowrap;
        transition: all 0.18s ease;
        flex-shrink: 0;
    }

    .nav-pill-btn:hover {
        background: #f1f5f9;
        color: #0f172a;
    }

    .nav-pill-btn.active {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        color: #ffffff;
        box-shadow: 0 6px 14px -4px rgba(37, 99, 235, 0.45);
    }
</style>

<nav class="top-feature-nav" aria-label="App Features">
    <a href="{{ route('scan.index') }}" class="nav-pill-btn {{ request()->routeIs('scan.*') ? 'active' : '' }}">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
            <polyline points="14 2 14 8 20 8"/>
            <line x1="9" y1="13" x2="15" y2="13"/>
            <line x1="9" y1="17" x2="13" y2="17"/>
        </svg>
        DocReader
    </a>

    <a href="{{ route('market.index') }}" class="nav-pill-btn {{ request()->routeIs('market.*') ? 'active' : '' }}">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/>
            <polyline points="17 6 23 6 23 12"/>
        </svg>
        Market Movers
    </a>

    <a href="{{ route('compare.index') }}" class="nav-pill-btn {{ request()->routeIs('compare.*') ? 'active' : '' }}">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="9" cy="21" r="1"/>
            <circle cx="20" cy="21" r="1"/>
            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
        </svg>
        Price Compare
    </a>

    {{-- Future features yahan isi tarah add kar sakte hain --}}
</nav>