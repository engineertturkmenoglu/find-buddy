<!doctype html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0f172a">
    <title>{{ $title ?? 'Admin' }} | HobiPartner</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --font-sans: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif; --ad-sidebar-w: 16rem; --ad-header-h: 3.5rem; }
        *, *::before, *::after { box-sizing: border-box; }
        html { -webkit-text-size-adjust: 100%; }
        body { margin: 0; min-height: 100vh; font-family: var(--font-sans); background: #f1f5f9; color: #0f172a; }
        .ad-wrap { display: flex; min-height: 100vh; }
        .ad-sidebar { width: var(--ad-sidebar-w); flex-shrink: 0; background: #0f172a; color: #e2e8f0; }
        .ad-sidebar-inner { padding: 1rem 0; position: sticky; top: 0; max-height: 100vh; overflow-y: auto; }
        .ad-sidebar a { display: flex; align-items: center; gap: 0.75rem; padding: 0.625rem 1.25rem; color: #94a3b8; text-decoration: none; font-size: 0.875rem; font-weight: 500; transition: color .15s, background .15s; }
        .ad-sidebar a:hover { color: #f1f5f9; background: rgba(255,255,255,.06); }
        .ad-sidebar a.active { color: #38bdf8; background: rgba(56,189,248,.1); }
        .ad-sidebar-title { padding: 0 1.25rem 0.75rem; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: .05em; color: #64748b; }
        .ad-brand { padding: 1rem 1.25rem; font-weight: 700; font-size: 1rem; color: #f1f5f9; border-bottom: 1px solid rgba(255,255,255,.08); margin-bottom: 0.5rem; }
        .ad-brand a { color: inherit; padding: 0; }
        .ad-brand a:hover { background: transparent; color: #38bdf8; }
        .ad-main { flex: 1; min-width: 0; display: flex; flex-direction: column; }
        .ad-header { height: var(--ad-header-h); flex-shrink: 0; background: #fff; border-bottom: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: space-between; padding: 0 1.5rem; }
        .ad-header h1 { margin: 0; font-size: 1.125rem; font-weight: 600; }
        .ad-header-actions { display: flex; align-items: center; gap: 0.75rem; }
        .ad-content { flex: 1; padding: 1.5rem; overflow-y: auto; }
        .ad-card { background: #fff; border-radius: 0.75rem; border: 1px solid #e2e8f0; box-shadow: 0 1px 3px rgba(0,0,0,.04); margin-bottom: 1.5rem; }
        .ad-card-header { padding: 1rem 1.25rem; border-bottom: 1px solid #e2e8f0; font-weight: 600; font-size: 0.9375rem; }
        .ad-card-body { padding: 1.25rem; }
        .ad-table { width: 100%; border-collapse: collapse; font-size: 0.875rem; }
        .ad-table th, .ad-table td { padding: 0.75rem 1rem; text-align: left; border-bottom: 1px solid #e2e8f0; }
        .ad-table th { font-weight: 600; color: #475569; background: #f8fafc; }
        .ad-table tr:last-child td { border-bottom: 0; }
        .ad-table a { color: #0ea5e9; text-decoration: none; font-weight: 500; }
        .ad-table a:hover { text-decoration: underline; }
        .ad-badge { display: inline-block; padding: 0.2rem 0.5rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 600; }
        .ad-badge-pending { background: #fef3c7; color: #92400e; }
        .ad-badge-reviewed { background: #dbeafe; color: #1e40af; }
        .ad-badge-resolved { background: #d1fae5; color: #065f46; }
        .ad-badge-dismissed { background: #f1f5f9; color: #475569; }
        .ad-badge-open { background: #d1fae5; color: #065f46; }
        .ad-badge-accepted { background: #d1fae5; color: #065f46; }
        .ad-badge-rejected { background: #fee2e2; color: #991b1b; }
        .ad-badge-closed { background: #f1f5f9; color: #475569; }
        .ad-stats { display: grid; grid-template-columns: repeat(auto-fill, minmax(10rem, 1fr)); gap: 1rem; }
        .ad-stat { background: #fff; border: 1px solid #e2e8f0; border-radius: 0.75rem; padding: 1rem; }
        .ad-stat-value { font-size: 1.5rem; font-weight: 700; color: #0f172a; }
        .ad-stat-label { font-size: 0.8125rem; color: #64748b; margin-top: 0.25rem; }
        .ad-btn { display: inline-flex; align-items: center; justify-content: center; padding: 0.5rem 1rem; font-size: 0.875rem; font-weight: 600; border-radius: 0.5rem; border: none; cursor: pointer; font-family: inherit; text-decoration: none; transition: background .15s, color .15s; }
        .ad-btn-primary { background: #0ea5e9; color: #fff; }
        .ad-btn-primary:hover { background: #0284c7; }
        .ad-btn-ghost { background: #f1f5f9; color: #475569; }
        .ad-btn-ghost:hover { background: #e2e8f0; }
        .ad-form-group { margin-bottom: 1rem; }
        .ad-form-group label { display: block; font-size: 0.875rem; font-weight: 500; margin-bottom: 0.375rem; color: #334155; }
        .ad-select { padding: 0.5rem 0.75rem; border: 1px solid #cbd5e1; border-radius: 0.5rem; font-size: 0.875rem; font-family: inherit; min-width: 10rem; }
        .ad-input { padding: 0.5rem 0.75rem; border: 1px solid #cbd5e1; border-radius: 0.5rem; font-size: 0.875rem; font-family: inherit; width: 100%; max-width: 20rem; }
        .ad-alert { padding: 0.75rem 1rem; border-radius: 0.5rem; margin-bottom: 1rem; font-size: 0.875rem; }
        .ad-alert-success { background: #d1fae5; color: #065f46; }
        .ad-alert-error { background: #fee2e2; color: #991b1b; }
        .ad-pagination { display: flex; flex-wrap: wrap; gap: 0.25rem; margin-top: 1rem; }
        .ad-pagination a, .ad-pagination span { display: inline-flex; align-items: center; justify-content: center; min-width: 2.25rem; height: 2.25rem; padding: 0 0.5rem; font-size: 0.875rem; border-radius: 0.375rem; text-decoration: none; color: #475569; background: #f1f5f9; }
        .ad-pagination a:hover { background: #e2e8f0; color: #0f172a; }
        .ad-pagination .current { background: #0ea5e9; color: #fff; }
        .ad-pagination .disabled { opacity: .6; pointer-events: none; }
        .ad-dashboard-grid { grid-template-columns: 1fr; }
        @media (min-width: 900px) { .ad-dashboard-grid { grid-template-columns: 1fr 1fr; } }
        @media (max-width: 768px) {
            .ad-wrap { flex-direction: column; }
            .ad-sidebar { width: 100%; }
            .ad-sidebar-inner { max-height: none; }
        }
    </style>
</head>
<body>
    <div class="ad-wrap">
        <aside class="ad-sidebar">
            <div class="ad-sidebar-inner">
                <div class="ad-brand"><a href="{{ route('admin.dashboard') }}">HobiPartner Admin</a></div>
                <nav>
                    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Özet</a>
                    <span class="ad-sidebar-title">Yönetim</span>
                    <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">Kullanıcılar</a>
                    <a href="{{ route('admin.complaints.index') }}" class="{{ request()->routeIs('admin.complaints.*') ? 'active' : '' }}">Şikayetler</a>
                    <a href="{{ route('admin.posts.index') }}" class="{{ request()->routeIs('admin.posts.*') ? 'active' : '' }}">İlanlar</a>
                    <a href="{{ route('admin.buddy-requests.index') }}" class="{{ request()->routeIs('admin.buddy-requests.*') ? 'active' : '' }}">Eşleşme İstekleri</a>
                </nav>
                <div style="margin-top: 2rem; padding: 0 1.25rem;">
                    <a href="{{ route('home') }}" style="font-size: 0.8125rem;">← Uygulamaya dön</a>
                </div>
                <div style="margin-top: 0.5rem; padding: 0 1.25rem;">
                    <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="ad-btn ad-btn-ghost" style="width:100%;">Çıkış</button></form>
                </div>
            </div>
        </aside>
        <div class="ad-main">
            <header class="ad-header">
                <h1>@yield('heading', 'Admin')</h1>
                <div class="ad-header-actions">@yield('header_actions')</div>
            </header>
            <main class="ad-content">
                @if (session('status'))
                    <div class="ad-alert ad-alert-success">{{ session('status') }}</div>
                @endif
                @if ($errors->any())
                    <div class="ad-alert ad-alert-error">{{ $errors->first() }}</div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
