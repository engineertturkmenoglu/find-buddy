@extends('layouts.app', ['title' => 'Giriş | HobiPartner'])

@section('content')
    <div class="hp-auth-wrap">
        <div class="hp-card">
            <h2 class="hp-card-title">Hoş geldin</h2>
            <p class="hp-card-desc">İl, tarih ve kategoriyle ilan aç; eşleşme isteği al, onayla ve mesajlaş.</p>

            <form method="POST" action="{{ route('login.store') }}" class="hp-form-stack">
                @csrf
                <div>
                    <label for="email" class="hp-label">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required
                        class="hp-input" placeholder="ornek@email.com"
                        autocomplete="email" inputmode="email">
                </div>
                <div>
                    <label for="password" class="hp-label">Şifre</label>
                    <input id="password" type="password" name="password" required
                        class="hp-input" autocomplete="current-password">
                </div>
                <label class="hp-flex hp-cursor-pointer hp-items-center hp-gap-2 hp-touch-target">
                    <input type="checkbox" name="remember" value="1" class="hp-checkbox">
                    <span class="hp-text-sm hp-text-slate-600">Beni hatırla</span>
                </label>
                <button type="submit" class="hp-btn hp-btn-primary hp-w-full">
                    Giriş yap
                </button>
            </form>

            <p class="hp-mt-4 hp-text-sm hp-text-slate-500" style="text-align:center;margin-top:1.5rem;">
                Hesabın yok mu?
                <a href="{{ route('register') }}">Kayıt ol</a>
            </p>
        </div>
    </div>
@endsection
