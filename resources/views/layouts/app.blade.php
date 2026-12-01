<!doctype html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#059669">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <title>{{ $title ?? 'HobiPartner' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">
    @php
        $hotFile = public_path('hot');
        $manifestPaths = [
            public_path('build/manifest.json'),
            base_path('public/build/manifest.json'),
        ];
        $manifestPath = null;
        foreach ($manifestPaths as $p) {
            if ($p && is_file($p)) {
                $manifestPath = $p;
                break;
            }
        }
        $useBuild = !is_file($hotFile) && $manifestPath;
        $buildCss = null;
        $buildJs = null;
        if ($useBuild) {
            $manifest = json_decode(file_get_contents($manifestPath), true);
            if (!empty($manifest['resources/css/app.css']['file'])) {
                $buildCss = 'build/' . $manifest['resources/css/app.css']['file'];
            }
            if (!empty($manifest['resources/js/app.js']['file'])) {
                $buildJs = 'build/' . $manifest['resources/js/app.js']['file'];
            }
        }
    @endphp
    @if ($buildCss)
        <link rel="stylesheet" href="{{ asset($buildCss) }}">
    @endif
    @if ($buildJs)
        <script type="module" src="{{ asset($buildJs) }}"></script>
    @endif
    @unless ($buildCss)
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endunless
    @php
        $inlineCssPath = resource_path('css/hp-inline.css');
    @endphp
    @if (is_file($inlineCssPath))
    <style>{!! file_get_contents($inlineCssPath) !!}</style>
    @endif
</head>
<body class="hp-body">
    <div class="hp-page @yield('page_class')">
        @auth
            <header class="hp-navbar" role="banner">
                <div class="hp-navbar-inner">
                    <a href="{{ route('home') }}" class="hp-navbar-brand">
                        <span class="hp-navbar-title">HobiPartner</span>
                        <span class="hp-navbar-tagline">İl · Tarih · Kategori ile ilan aç, eşleş ve mesajlaş</span>
                    </a>
                    <nav class="hp-navbar-nav" aria-label="Ana menü">
                        <a href="{{ route('home') }}#ozet" class="hp-navbar-link" data-panel="ozet">Özet</a>
                        <a href="{{ route('home') }}#ilanlar" class="hp-navbar-link" data-panel="ilanlar">İlanlar</a>
                        <a href="{{ route('home') }}#takip" class="hp-navbar-link" data-panel="takip">Takip</a>
                        <a href="{{ route('home') }}#istekler" class="hp-navbar-link" data-panel="istekler">İstekler</a>
                        <a href="{{ route('home') }}#mesajlar" class="hp-navbar-link" data-panel="mesajlar">Mesajlar</a>
                    </nav>
                    <div class="hp-navbar-actions">
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="hp-btn hp-btn-ghost hp-btn-sm">Admin</a>
                        @endif
                        <span class="hp-navbar-user">{{ auth()->user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}" class="hp-navbar-form">
                            @csrf
                            <button type="submit" class="hp-btn hp-btn-ghost hp-btn-sm">Çıkış</button>
                        </form>
                    </div>
                </div>
            </header>
        @endauth

        <main class="hp-main @yield('main_class')">
            @if (session('status'))
                <div id="hp-status-alert" class="hp-alert hp-alert-success hp-alert-dismissible" role="alert">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="hp-alert hp-alert-error">{{ $errors->first() }}</div>
            @endif

            @yield('content')
        </main>
    </div>

    {{-- Başarı bildirimi: birkaç saniye sonra otomatik kalkar --}}
    <script>
    (function() {
        var el = document.getElementById('hp-status-alert');
        if (el) {
            var hideAfter = 4000;
            var t = setTimeout(function() {
                el.style.transition = 'opacity 0.3s ease';
                el.style.opacity = '0';
                setTimeout(function() { el.remove(); }, 300);
            }, hideAfter);
        }
    })();
    </script>
    {{-- Fotoğraf büyütme (mobil): tıklanınca tam ekran --}}
    <div id="hp-photo-lightbox" class="hp-photo-lightbox" hidden aria-hidden="true">
        <button type="button" class="hp-photo-lightbox-close" aria-label="Kapat">×</button>
        <img src="" alt="" class="hp-photo-lightbox-img">
    </div>
    <script>
    (function() {
        var lb = document.getElementById('hp-photo-lightbox');
        if (!lb) return;
        var img = lb.querySelector('.hp-photo-lightbox-img');
        var closeBtn = lb.querySelector('.hp-photo-lightbox-close');
        function open(src) {
            img.src = src;
            lb.removeAttribute('hidden');
            lb.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
        }
        function close() {
            lb.setAttribute('hidden', '');
            lb.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
        }
        document.addEventListener('click', function(e) {
            if (e.target && e.target.classList && e.target.classList.contains('hp-photo-lightbox-trigger')) {
                e.preventDefault();
                open(e.target.currentSrc || e.target.src);
            }
        });
        if (closeBtn) closeBtn.addEventListener('click', close);
        lb.addEventListener('click', function(e) { if (e.target === lb) close(); });
        document.addEventListener('keydown', function(e) { if (e.key === 'Escape') close(); });
    })();
    </script>
</body>
</html>
