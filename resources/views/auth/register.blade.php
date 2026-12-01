@extends('layouts.app', ['title' => 'Kayıt | HobiPartner'])

@section('content')
    <div class="hp-auth-wrap">
        <div class="hp-card">
            <h2 class="hp-card-title">Yeni hesap oluştur</h2>
            <p class="hp-card-desc">İl, tarih ve kategori seçerek ilan açacaksın (örn. Ankara Cumartesi yürüyüş). Gelen eşleşme isteklerini onaylayınca sohbet açılır.</p>

            <form method="POST" action="{{ route('register.store') }}" class="hp-form-stack" enctype="multipart/form-data">
                @csrf
                <div>
                    <label for="photos" class="hp-label">Profil fotoğrafları (en az 1, en fazla 5) <span class="hp-text-slate-500">*</span></label>
                    <p class="hp-text-sm hp-text-slate-500 hp-mb-2">JPEG, PNG veya WebP. Her biri en fazla 2 MB. İlanlarda görünecek.</p>
                    <input id="photos" type="file" name="photos[]" accept="image/jpeg,image/png,image/webp" multiple required class="hp-input">
                    @error('photos')
                        <p class="hp-text-sm hp-mt-1" style="color:#b91c1c;">{{ $message }}</p>
                    @enderror
                    @error('photos.*')
                        <p class="hp-text-sm hp-mt-1" style="color:#b91c1c;">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="name" class="hp-label">Ad soyad</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required
                        class="hp-input" placeholder="Adın Soyadın" autocomplete="name">
                </div>
                <div>
                    <label for="email" class="hp-label">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required
                        class="hp-input" placeholder="ornek@email.com"
                        autocomplete="email" inputmode="email">
                </div>
                <div>
                    <label for="password" class="hp-label">Şifre</label>
                    <input id="password" type="password" name="password" required
                        class="hp-input" placeholder="En az 8 karakter"
                        autocomplete="new-password">
                </div>
                <div>
                    <label for="password_confirmation" class="hp-label">Şifre (tekrar)</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required
                        class="hp-input" placeholder="Şifreni tekrar gir"
                        autocomplete="new-password">
                </div>
                <button type="submit" class="hp-btn hp-btn-primary hp-w-full">
                    Kayıt ol
                </button>
            </form>

            <p class="hp-text-sm hp-text-slate-500" style="text-align:center;margin-top:1.5rem;">
                Hesabın var mı?
                <a href="{{ route('login') }}">Giriş yap</a>
            </p>
        </div>
    </div>
@endsection
