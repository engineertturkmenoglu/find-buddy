@extends('layouts.app', ['title' => 'HobiPartner – Hobi arkadaşı bul'])

@section('page_class', 'hp-page--landing')
@section('main_class', 'hp-main--landing')

@section('content')
    <div class="hp-landing">
        <header class="hp-landing-header">
            <div class="hp-landing-header-inner">
                <span class="hp-landing-logo">HobiPartner</span>
                <a href="{{ route('login') }}" class="hp-landing-link">Giriş yap</a>
            </div>
        </header>

        <section class="hp-landing-hero">
            <div class="hp-landing-hero-bg" aria-hidden="true"></div>
            <div class="hp-landing-hero-inner">
                <h1 class="hp-landing-title">Hobi arkadaşı bul.<br>Birlikte keşfet.</h1>
                <p class="hp-landing-lead">İl, tarih ve kategoriyle ilan aç. Eşleş, onayla, mesajlaş — spor, yürüyüş, müzik veya herhangi bir hobide yanındaki eşi bul.</p>
                <div class="hp-landing-ctas">
                    <a href="{{ route('register') }}" class="hp-btn hp-btn-primary hp-btn--landing">Ücretsiz başla</a>
                    <a href="{{ route('login') }}" class="hp-btn hp-btn-ghost hp-btn--landing">Zaten hesabım var</a>
                </div>
            </div>
        </section>

        <section class="hp-landing-features">
            <div class="hp-landing-features-inner">
                <div class="hp-landing-feature">
                    <span class="hp-landing-feature-icon" aria-hidden="true">📍</span>
                    <h3 class="hp-landing-feature-title">İl & tarih seç</h3>
                    <p class="hp-landing-feature-desc">Nerede ve ne zaman buluşmak istediğini belirle; ilan aç.</p>
                </div>
                <div class="hp-landing-feature">
                    <span class="hp-landing-feature-icon" aria-hidden="true">🤝</span>
                    <h3 class="hp-landing-feature-title">Eşleş</h3>
                    <p class="hp-landing-feature-desc">Gelen istekleri onayla veya ilanlara istek gönder.</p>
                </div>
                <div class="hp-landing-feature">
                    <span class="hp-landing-feature-icon" aria-hidden="true">💬</span>
                    <h3 class="hp-landing-feature-title">Mesajlaş</h3>
                    <p class="hp-landing-feature-desc">Kabul sonrası sohbet açılır; detayları birlikte netleştir.</p>
                </div>
            </div>
        </section>

        <footer class="hp-landing-footer">
            <p class="hp-landing-footer-text">HobiPartner ile aynı ilgi alanlarını paylaşan biriyle tanış.</p>
            <a href="{{ route('register') }}" class="hp-btn hp-btn-primary hp-btn--landing">Hemen kayıt ol</a>
        </footer>
    </div>
@endsection
