@extends('layouts.app', ['title' => 'Dashboard | HobiPartner'])

@section('page_class', 'hp-page--dashboard')
@section('main_class', 'hp-main--dashboard')

@section('content')
<div class="hp-dashboard-wrap">
    <div class="hp-panels-container">
        {{-- Panel: Özet --}}
        <div class="hp-panel hp-panel--active" id="panel-ozet" data-panel="ozet">
            <div class="hp-panel-inner">
                <section class="hp-card hp-greeting-card hp-mb-3">
                    <h1 class="hp-greeting-title">Merhaba, {{ $activeUser->name }}</h1>
                    <p class="hp-greeting-desc">İl, tarih ve kategori seçerek ilan aç; gelen eşleşme isteklerini onayla, sohbet açılsın. Eşleştiğin kişilere takip isteği gönderebilirsin — takipleşince ilanlarını otomatik görürsün ve eşleşme isteği gönderip mesajlaşırsın.</p>
                    <div class="hp-flex hp-flex-wrap hp-gap-2 hp-mt-4">
                        @foreach ($activeUser->hobbies as $hobby)
                            <span class="hp-tag hp-tag-default">{{ $hobby->name }}</span>
                        @endforeach
                        @if ($activeUser->profile?->city)
                            <span class="hp-tag hp-tag-success">{{ $activeUser->profile?->city }}</span>
                        @endif
                        <span class="hp-tag hp-tag-default">{{ strtoupper($activeUser->profile?->skill_level ?? 'BEGINNER') }}</span>
                    </div>
                </section>

                <section class="hp-grid-2 hp-mt-3">
                    <article class="hp-card">
                        <h2 class="hp-card-title">Profil ayarları</h2>
                        <form method="POST" action="{{ route('profile.update') }}" class="hp-form-stack" enctype="multipart/form-data">
                            @csrf
                            <div>
                                <span class="hp-label">Profil fotoğrafları (en fazla 5)</span>
                                <p class="hp-text-sm hp-text-slate-500 hp-mb-2">İlanlarda ve mesajlarda görünsün. JPEG, PNG veya WebP, en fazla 2 MB.</p>
                                @if ($activeUser->photos->isNotEmpty())
                                    <div class="hp-flex hp-flex-wrap hp-gap-2 hp-mb-2">
                                        @foreach ($activeUser->photos as $photo)
                                            <label class="hp-photo-thumb-wrap">
                                                <img src="{{ $photo->url() }}" alt="" class="hp-photo-thumb" width="80" height="80">
                                                <input type="checkbox" name="remove_photos[]" value="{{ $photo->id }}" class="hp-photo-remove"> Kaldır
                                            </label>
                                        @endforeach
                                    </div>
                                @endif
                                @if ($activeUser->photos->count() < 5)
                                    <input type="file" name="photos[]" accept="image/jpeg,image/png,image/webp" multiple class="hp-input">
                                @endif
                            </div>
                            <div>
                                <label for="city" class="hp-label">İl / Şehir</label>
                                <select id="city" name="city" required class="hp-select">
                                    <option value="">Seçiniz</option>
                                    @foreach ($cities ?? [] as $city)
                                        <option value="{{ $city->name }}" @selected(old('city', $activeUser->profile?->city) === $city->name)>{{ $city->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="skill_level" class="hp-label">Seviye</label>
                                <p class="hp-text-sm hp-text-slate-500 hp-mb-1">Hobi deneyim seviyen (Başlangıç / Orta / İleri) — profilde ve eşleşmelerde görünür.</p>
                                <select id="skill_level" name="skill_level" required class="hp-select">
                                    @foreach (['beginner' => 'Başlangıç', 'intermediate' => 'Orta', 'advanced' => 'İleri'] as $value => $label)
                                        <option value="{{ $value }}" @selected(old('skill_level', $activeUser->profile?->skill_level) === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="gender" class="hp-label">Cinsiyet</label>
                                <p class="hp-text-sm hp-text-slate-500 hp-mb-1">İlanlarda "sadece erkekler/kadınlar görebilir" seçenekleri için kullanılır.</p>
                                <select id="gender" name="gender" class="hp-select">
                                    <option value="">Belirtmek istemiyorum</option>
                                    <option value="male" @selected(old('gender', $activeUser->profile?->gender) === 'male')>Erkek</option>
                                    <option value="female" @selected(old('gender', $activeUser->profile?->gender) === 'female')>Kadın</option>
                                </select>
                            </div>
                            <div>
                                <label for="bio" class="hp-label">Kısa bio</label>
                                <textarea id="bio" name="bio" rows="2" class="hp-textarea">{{ old('bio', $activeUser->profile?->bio) }}</textarea>
                            </div>
                            <div>
                                <label for="availability" class="hp-label">Müsaitlik notu</label>
                                <input id="availability" type="text" name="availability" value="{{ old('availability', $activeUser->profile?->availability['note'] ?? '') }}"
                                    placeholder="Örn: Hafta içi 19:00 sonrası" class="hp-input">
                            </div>
                            <div>
                                <span class="hp-label">Hobiler</span>
                                <div class="hp-grid hp-grid-cols-1 hp-gap-y-4 hp-mt-2 hp-sm:grid-cols-2 hp-sm:gap-x-6 hp-sm:gap-y-3">
                                    @foreach ($hobbiesByCategory as $category => $categoryHobbies)
                                        <div class="hp-hobby-category">
                                            <p class="hp-hobby-category-title">{{ $category }}</p>
                                            <div class="hp-flex hp-flex-wrap hp-gap-2">
                                                @foreach ($categoryHobbies as $hobby)
                                                    <label class="hp-hobby-label">
                                                        <input type="checkbox" name="hobbies[]" value="{{ $hobby->id }}" @checked(in_array($hobby->id, old('hobbies', $activeUser->hobbies->pluck('id')->all())))>
                                                        {{ $hobby->name }}
                                                    </label>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <button type="submit" class="hp-btn hp-btn-primary hp-w-full">Profili kaydet</button>
                        </form>
                    </article>

                    <article class="hp-card">
                        <h2 class="hp-card-title">Yeni ilan yayınla</h2>
                        <p class="hp-card-desc">İl, tarih ve kategori seç (örn. Ankara, Cumartesi, Yürüyüş). İlanın açık kaldığı sürece eşleşme istekleri gelir; kabul ettiğinde sohbet açılır.</p>
                        <form method="POST" action="{{ route('posts.store') }}" class="hp-form-stack">
                            @csrf
                            <div>
                                <label for="post_city" class="hp-label">İl / Şehir</label>
                                <select id="post_city" name="city" required class="hp-select">
                                    <option value="">Seçiniz</option>
                                    @foreach ($cities ?? [] as $city)
                                        <option value="{{ $city->name }}" @selected(old('city', $activeUser->profile?->city) === $city->name)>{{ $city->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="play_date" class="hp-label">Tarih</label>
                                <input id="play_date" type="date" name="play_date" value="{{ old('play_date') }}" required class="hp-input">
                            </div>
                            <div>
                                <label for="hobby_id" class="hp-label">Kategori (hobi)</label>
                                <select id="hobby_id" name="hobby_id" required class="hp-select">
                                    <option value="">Seçiniz</option>
                                    @foreach ($hobbiesByCategory as $category => $categoryHobbies)
                                        <optgroup label="{{ $category }}">
                                            @foreach ($categoryHobbies as $hobby)
                                                <option value="{{ $hobby->id }}" @selected((int) old('hobby_id') === (int) $hobby->id)>{{ $hobby->name }}</option>
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                </select>
                            </div>
                            <div id="custom_hobby_wrap" class="{{ (int) old('hobby_id') === (int) $digerHobbyId ? '' : 'hidden' }}">
                                <label for="custom_hobby_name" class="hp-label">Özel kategori adı</label>
                                <input id="custom_hobby_name" type="text" name="custom_hobby_name" value="{{ old('custom_hobby_name') }}"
                                    placeholder="Örn: Maket, Bulmaca, Koleksiyon..." class="hp-input">
                            </div>
                            <div>
                                <label for="visible_to" class="hp-label">Kim görebilir?</label>
                                <select id="visible_to" name="visible_to" class="hp-select">
                                    <option value="all" @selected(old('visible_to', 'all') === 'all')>Herkes</option>
                                    <option value="male" @selected(old('visible_to') === 'male')>Sadece erkekler</option>
                                    <option value="female" @selected(old('visible_to') === 'female')>Sadece kadınlar</option>
                                </select>
                            </div>
                                <div>
                                    <label for="note" class="hp-label">Kısa not</label>
                                    <textarea id="note" name="note" rows="3" placeholder="Örn: Ankara Cumartesi yürüyüş veya tenis için partner arıyorum." class="hp-textarea">{{ old('note') }}</textarea>
                                </div>
                                <button type="submit" class="hp-btn hp-btn-primary hp-w-full">İlanı yayınla</button>
                        </form>
                    </article>

                    @if ($myOpenPosts->isNotEmpty())
                        <article class="hp-card hp-mt-3">
                            <h2 class="hp-card-title">Açık ilanlarım</h2>
                            <p class="hp-card-desc">Aşağıdaki ilanları istediğin zaman kapatabilirsin; kapatınca listeden düşer.</p>
                            <ul class="hp-list-none hp-mt-2">
                                @foreach ($myOpenPosts as $post)
                                    <li class="hp-inner-card hp-mb-2">
                                        <div class="hp-flex hp-flex-wrap hp-gap-2 hp-items-center hp-justify-between">
                                            <span class="hp-text-sm">{{ $post->hobbyDisplayName() }} · {{ $post->city }} · {{ $post->play_date->format('d.m.Y') }}</span>
                                            <form method="POST" action="{{ route('posts.close', $post) }}" class="hp-inline">
                                                @csrf
                                                <button type="submit" class="hp-btn hp-btn-ghost hp-btn-sm">Kapat</button>
                                            </form>
                                        </div>
                                        @if ($post->note)
                                            <p class="hp-text-xs hp-text-slate-500 hp-mt-1">{{ $post->note }}</p>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </article>
                    @endif
                </section>
            </div>
        </div>

        {{-- Panel: İlanlar (sadece bu panel aşağı kayar) --}}
        <div class="hp-panel" id="panel-ilanlar" data-panel="ilanlar">
            <div class="hp-panel-scroll">
                <div class="hp-panel-inner">
                    <section class="hp-card hp-card--filter hp-mb-3">
                        <h2 class="hp-section-title hp-section-title--filter">Filtre</h2>
                        <form method="GET" action="{{ route('home') }}" class="hp-filter-form">
                            <input type="hidden" name="panel" value="ilanlar">
                            <div class="hp-filter-form-field">
                                <label for="filter-city" class="hp-label">Şehir</label>
                                <select id="filter-city" name="city" class="hp-select" onchange="this.form.submit()">
                                    <option value="">Tümü</option>
                                    @foreach ($cities ?? [] as $city)
                                        <option value="{{ $city->name }}" {{ (request('city') ?? $selectedCity ?? '') === $city->name ? 'selected' : '' }}>{{ $city->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="hp-filter-form-actions">
                                <button type="submit" class="hp-btn hp-btn-primary">Uygula</button>
                                @if(request('city') || ($selectedCity ?? null))
                                    <a href="{{ route('home') }}#ilanlar" class="hp-btn hp-btn-ghost">Temizle</a>
                                @endif
                            </div>
                        </form>
                    </section>
                    <section class="hp-card">
                        <h2 class="hp-section-title">Takipleşenlerin ilanları</h2>
                        <p class="hp-section-desc">Takipleştiğin kişilerin ilanları burada otomatik görünür. Eşleşme isteği gönder; kabul edilince sohbet açılır ve mesajlaşabilirsiniz.</p>
                        @forelse ($postsFromMutualFollows as $post)
                            <div class="hp-inner-card hp-highlight">
                                <div class="hp-min-w-0 hp-flex hp-gap-3">
                                    @if ($post->user->firstPhotoUrl())
                                        <img src="{{ $post->user->firstPhotoUrl() }}" alt="" class="hp-user-avatar" width="48" height="48">
                                    @else
                                        <span class="hp-user-avatar hp-user-avatar--initial" aria-hidden="true">{{ strtoupper(mb_substr($post->user->name, 0, 1)) }}</span>
                                    @endif
                                    <div class="hp-min-w-0">
                                        <span class="hp-text-xs hp-font-medium hp-text-success">Takipleştiğin</span>
                                        <h3 class="hp-font-medium hp-text-slate-900 hp-mt-1">{{ $post->hobbyDisplayName() }} · {{ $post->city }} · {{ $post->play_date->format('d.m.Y') }}</h3>
                                        <p class="hp-text-sm hp-text-slate-600 hp-mt-1"><strong>{{ $post->user->name }}</strong> <a href="{{ route('profile.show', $post->user) }}" class="hp-text-sm">Profili gör</a> — {{ $post->note }}</p>
                                    </div>
                                </div>
                                <div class="hp-post-user-photos hp-mt-2">
                                    <p class="hp-text-xs hp-font-semibold hp-text-slate-500 hp-mb-1">İlanı açanın fotoğrafları</p>
                                    <div class="hp-post-user-photos-stack">
                                        @forelse ($post->user->photos as $photo)
                                            <div class="hp-post-user-photo-wrap"><img src="{{ $photo->url() }}" alt="" class="hp-post-user-photo-v" loading="lazy"></div>
                                        @empty
                                            <div class="hp-post-user-photo-wrap hp-post-user-photo-placeholder">
                                                <span class="hp-post-user-photo-initial">{{ strtoupper(mb_substr($post->user->name, 0, 1)) }}</span>
                                                <span class="hp-post-user-photo-empty">Fotoğraf yok</span>
                                            </div>
                                        @endforelse
                                    </div>
                                </div>
                                <form method="POST" action="{{ route('requests.store') }}" class="hp-row-block hp-mt-3">
                                    @csrf
                                    <input type="hidden" name="activity_post_id" value="{{ $post->id }}">
                                    <input type="text" name="message" placeholder="Kısa mesaj (opsiyonel)" class="hp-input hp-input-flex" style="min-height:2.5rem;">
                                    <button type="submit" class="hp-btn hp-btn-primary hp-btn-wrap">Eşleşme isteği gönder</button>
                                </form>
                            </div>
                        @empty
                            <p class="hp-mt-4 hp-text-sm hp-text-slate-500">Takipleştiğin kimsenin açık ilanı yok.</p>
                        @endforelse
                    </section>

                    <section class="hp-card hp-section">
                        <h2 class="hp-section-title">Tüm açık ilanlar</h2>
                        @forelse ($openPosts as $post)
                            <div class="hp-inner-card">
                                <div class="hp-min-w-0 hp-flex hp-gap-3">
                                    @if ($post->user->firstPhotoUrl())
                                        <img src="{{ $post->user->firstPhotoUrl() }}" alt="" class="hp-user-avatar" width="48" height="48">
                                    @else
                                        <span class="hp-user-avatar hp-user-avatar--initial" aria-hidden="true">{{ strtoupper(mb_substr($post->user->name, 0, 1)) }}</span>
                                    @endif
                                    <div class="hp-min-w-0">
                                        <h3 class="hp-font-medium hp-text-slate-900">{{ $post->hobbyDisplayName() }} · {{ $post->city }} · {{ $post->play_date->format('d.m.Y') }}</h3>
                                        <p class="hp-text-sm hp-text-slate-600 hp-mt-1"><strong>{{ $post->user->name }}</strong>@if(in_array($post->user->id, $mutualFollowIds ?? [])) <a href="{{ route('profile.show', $post->user) }}" class="hp-text-sm">Profili gör</a>@endif — {{ $post->note }}</p>
                                    </div>
                                </div>
                                <div class="hp-post-user-photos hp-mt-2">
                                    <p class="hp-text-xs hp-font-semibold hp-text-slate-500 hp-mb-1">İlanı açanın fotoğrafları</p>
                                    <div class="hp-post-user-photos-stack">
                                        @forelse ($post->user->photos as $photo)
                                            <div class="hp-post-user-photo-wrap"><img src="{{ $photo->url() }}" alt="" class="hp-post-user-photo-v" loading="lazy"></div>
                                        @empty
                                            <div class="hp-post-user-photo-wrap hp-post-user-photo-placeholder">
                                                <span class="hp-post-user-photo-initial">{{ strtoupper(mb_substr($post->user->name, 0, 1)) }}</span>
                                                <span class="hp-post-user-photo-empty">Fotoğraf yok</span>
                                            </div>
                                        @endforelse
                                    </div>
                                </div>
                                <form method="POST" action="{{ route('requests.store') }}" class="hp-row-block hp-mt-3">
                                    @csrf
                                    <input type="hidden" name="activity_post_id" value="{{ $post->id }}">
                                    <input type="text" name="message" placeholder="Kısa mesaj (opsiyonel)" class="hp-input hp-input-flex" style="min-height:2.5rem;">
                                    <button type="submit" class="hp-btn hp-btn-primary hp-btn-wrap">Eşleşme isteği gönder</button>
                                </form>
                            </div>
                        @empty
                            <p class="hp-mt-4 hp-text-sm hp-text-slate-500">Şu an açık ilan bulunmuyor.</p>
                        @endforelse
                    </section>
                </div>
            </div>
        </div>

        {{-- Panel: Takip --}}
        <div class="hp-panel" id="panel-takip" data-panel="takip">
            <div class="hp-panel-inner hp-panel-inner--scroll">
                <p class="hp-text-sm hp-text-slate-600 hp-mb-3">Takipleştiğin kişilerin ilanlarını İlanlar sekmesinde otomatik görürsün; onlara eşleşme isteği gönderip mesajlaşabilirsin.</p>
                <section class="hp-grid-2">
                    <article class="hp-card">
                        <h2 class="hp-section-title">Gelen takip istekleri</h2>
                        @forelse ($incomingFollowRequests as $follow)
                            <div class="hp-inner-card">
                                <p class="hp-font-medium hp-text-slate-900">{{ $follow->follower->name }} seni takip etmek istiyor.</p>
                                <div class="hp-row hp-mt-3">
                                    <form method="POST" action="{{ route('follow.accept', $follow) }}">
                                        @csrf
                                        <button type="submit" class="hp-btn hp-btn-primary">Kabul et</button>
                                    </form>
                                    <form method="POST" action="{{ route('follow.reject', $follow) }}">
                                        @csrf
                                        <button type="submit" class="hp-btn hp-btn-ghost">Reddet</button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <p class="hp-mt-4 hp-text-sm hp-text-slate-500">Bekleyen takip isteği yok.</p>
                        @endforelse
                    </article>
                    <article class="hp-card">
                        <h2 class="hp-section-title">Gönderdiğim takip istekleri</h2>
                        @forelse ($outgoingFollowRequests as $follow)
                            <div class="hp-inner-card">
                                <p class="hp-font-medium hp-text-slate-900">{{ $follow->following->name }}</p>
                                <p class="hp-mt-1 hp-text-sm hp-text-slate-500">Beklemede</p>
                            </div>
                        @empty
                            <p class="hp-mt-4 hp-text-sm hp-text-slate-500">Gönderilen takip isteği yok.</p>
                        @endforelse
                    </article>
                </section>
            </div>
        </div>

        {{-- Panel: İstekler --}}
        <div class="hp-panel" id="panel-istekler" data-panel="istekler">
            <div class="hp-panel-inner hp-panel-inner--scroll">
                <section class="hp-grid-2">
                    <article class="hp-card">
                        <h2 class="hp-section-title">Gelen eşleşme istekleri</h2>
                        <p class="hp-section-desc">İlanına başvuranları onayla; onayladığında sohbet açılır.</p>
                        @forelse ($incoming as $request)
                            @php $sender = $request->sender; @endphp
                            <div class="hp-inner-card">
                                <div class="hp-req-sender">
                                    <div class="hp-req-sender-photos">
                                @if ($sender->photos->isNotEmpty())
                                    <img src="{{ $sender->photos->first()->url() }}" alt="" class="hp-req-main-photo hp-photo-lightbox-trigger" width="56" height="56" loading="lazy" role="button" tabindex="0">
                                        @else
                                            <span class="hp-req-avatar hp-req-avatar--initial">{{ strtoupper(mb_substr($sender->name, 0, 1)) }}</span>
                                        @endif
                                    </div>
                                    <div class="hp-req-sender-info">
                                        <p class="hp-font-medium hp-text-slate-900">{{ $sender->name }} senin ilanına başvurdu. @if(in_array($sender->id, $mutualFollowIds ?? []))<a href="{{ route('profile.show', $sender) }}" class="hp-text-sm hp-ml-1">Profili gör</a>@endif</p>
                                        @if ($sender->profile?->city || $sender->hobbies->isNotEmpty())
                                            <p class="hp-mt-1 hp-text-sm hp-text-slate-600">
                                                @if ($sender->profile?->city)<span>{{ $sender->profile->city }}</span>@endif
                                                @if ($sender->hobbies->isNotEmpty())
                                                    <span class="hp-req-hobbies"> · {{ $sender->hobbies->pluck('name')->take(3)->join(', ') }}</span>
                                                @endif
                                            </p>
                                        @endif
                                    </div>
                                </div>
                                @if ($sender->photos->isNotEmpty())
                                    <details class="hp-req-photos-details hp-mt-2">
                                        <summary class="hp-req-photos-summary">{{ $sender->name }} – fotoğraflar</summary>
                                        <div class="hp-req-all-photos">
                                            @foreach ($sender->photos as $photo)
                                                <img src="{{ $photo->url() }}" alt="" class="hp-req-photo hp-photo-lightbox-trigger" width="80" height="80" loading="lazy" role="button" tabindex="0">
                                            @endforeach
                                        </div>
                                    </details>
                                @endif
                                <p class="hp-mt-1 hp-text-sm hp-text-slate-600">{{ $request->activityPost?->city }} · {{ $request->activityPost?->play_date?->format('d.m.Y') }} · {{ $request->activityPost?->hobbyDisplayName() ?? $request->hobby?->name }}</p>
                                @if ($request->message)
                                    <p class="hp-mt-2 hp-text-sm hp-text-slate-600">"{{ $request->message }}"</p>
                                @endif
                                <form method="POST" action="{{ route('requests.respond', $request) }}" class="hp-row hp-mt-3">
                                    @csrf
                                    <button type="submit" name="action" value="accepted" class="hp-btn hp-btn-primary">Onayla</button>
                                    <button type="submit" name="action" value="rejected" class="hp-btn hp-btn-ghost">Reddet</button>
                                </form>
                            </div>
                        @empty
                            <p class="hp-mt-4 hp-text-sm hp-text-slate-500">Bekleyen gelen istek yok.</p>
                        @endforelse
                    </article>
                    <article class="hp-card">
                        <h2 class="hp-section-title">Gönderdiğim istekler</h2>
                        @forelse ($outgoing as $request)
                            @php $receiver = $request->receiver; @endphp
                            <div class="hp-inner-card">
                                <div class="hp-req-sender">
                                    <div class="hp-req-sender-photos">
                                        @if ($receiver->photos->isNotEmpty())
                                            <img src="{{ $receiver->photos->first()->url() }}" alt="" class="hp-req-main-photo hp-photo-lightbox-trigger" width="56" height="56" loading="lazy" role="button" tabindex="0">
                                        @else
                                            <span class="hp-req-avatar hp-req-avatar--initial">{{ strtoupper(mb_substr($receiver->name, 0, 1)) }}</span>
                                        @endif
                                    </div>
                                    <div class="hp-req-sender-info">
                                        <p class="hp-font-medium hp-text-slate-900">{{ $receiver->name }} @if(in_array($receiver->id, $mutualFollowIds ?? []))<a href="{{ route('profile.show', $receiver) }}" class="hp-text-sm hp-ml-1">Profili gör</a>@endif</p>
                                        @if ($receiver->profile?->city || $receiver->hobbies->isNotEmpty())
                                            <p class="hp-mt-1 hp-text-sm hp-text-slate-600">
                                                @if ($receiver->profile?->city)<span>{{ $receiver->profile->city }}</span>@endif
                                                @if ($receiver->hobbies->isNotEmpty())
                                                    <span class="hp-req-hobbies"> · {{ $receiver->hobbies->pluck('name')->take(3)->join(', ') }}</span>
                                                @endif
                                            </p>
                                        @endif
                                    </div>
                                </div>
                                @if ($receiver->photos->isNotEmpty())
                                    <details class="hp-req-photos-details hp-mt-2">
                                        <summary class="hp-req-photos-summary">{{ $receiver->name }} – fotoğraflar</summary>
                                        <div class="hp-req-all-photos">
                                            @foreach ($receiver->photos as $photo)
                                                <img src="{{ $photo->url() }}" alt="" class="hp-req-photo hp-photo-lightbox-trigger" width="80" height="80" loading="lazy" role="button" tabindex="0">
                                            @endforeach
                                        </div>
                                    </details>
                                @endif
                                <p class="hp-mt-1 hp-text-sm hp-text-slate-600">{{ $request->activityPost?->hobbyDisplayName() ?? $request->hobby?->name }} · {{ $request->activityPost?->city }} · {{ $request->activityPost?->play_date?->format('d.m.Y') }}</p>
                                @if ($request->message)
                                    <p class="hp-mt-2 hp-text-sm hp-text-slate-600">"{{ $request->message }}"</p>
                                @endif
                            </div>
                        @empty
                            <p class="hp-mt-4 hp-text-sm hp-text-slate-500">Bekleyen giden istek yok.</p>
                        @endforelse
                    </article>
                </section>
            </div>
        </div>

        {{-- Panel: Mesajlar (Instagram DM tarzı: liste → tıklayınca sohbet) --}}
        <div class="hp-panel" id="panel-mesajlar" data-panel="mesajlar">
            <div class="hp-panel-inner hp-panel-inner--scroll hp-msg-panel">
                {{-- Inbox: sohbet listesi --}}
                <div class="hp-msg-inbox" id="hp-msg-inbox">
                    <div class="hp-msg-inbox-header">
                        <h2 class="hp-msg-inbox-title">Mesajlar</h2>
                    </div>
                    @forelse ($acceptedMatches as $match)
                        @php
                            $other = $match->sender_id === $activeUser->id ? $match->receiver : $match->sender;
                            $lastMsg = $match->messages->last();
                        @endphp
                        <a href="#" class="hp-msg-conv" data-buddy-request-id="{{ $match->id }}" data-other-name="{{ $other->name }}">
                            @if ($other->firstPhotoUrl())
                                <img src="{{ $other->firstPhotoUrl() }}" alt="" class="hp-msg-conv-avatar" width="56" height="56">
                            @else
                                <span class="hp-msg-conv-avatar hp-msg-conv-avatar--initial">{{ strtoupper(mb_substr($other->name, 0, 1)) }}</span>
                            @endif
                            <div class="hp-msg-conv-body">
                                <span class="hp-msg-conv-name">{{ $other->name }}</span>
                                <span class="hp-msg-conv-preview">{{ $lastMsg ? Str::limit($lastMsg->body, 40) : 'Sohbeti başlat' }}</span>
                            </div>
                            <span class="hp-msg-conv-chevron" aria-hidden="true">›</span>
                        </a>
                    @empty
                        <div class="hp-msg-inbox-empty">
                            <p class="hp-text-slate-500">Onaylı eşleşme yok.</p>
                            <p class="hp-text-sm hp-text-slate-400 hp-mt-1">Eşleşme isteği kabul edilince burada sohbet açılır.</p>
                        </div>
                    @endforelse
                </div>

                {{-- Thread: tek sohbet (gizli, tıklanınca gösterilir) --}}
                @foreach ($acceptedMatches as $match)
                    @php
                        $other = $match->sender_id === $activeUser->id ? $match->receiver : $match->sender;
                    @endphp
                    <div class="hp-msg-thread" id="hp-msg-thread-{{ $match->id }}" data-buddy-request-id="{{ $match->id }}" hidden>
                        <div class="hp-msg-thread-header">
                            <button type="button" class="hp-msg-back" aria-label="Geri">‹</button>
                            @if ($other->firstPhotoUrl())
                                <img src="{{ $other->firstPhotoUrl() }}" alt="" class="hp-msg-thread-avatar" width="32" height="32">
                            @else
                                <span class="hp-msg-thread-avatar hp-msg-thread-avatar--initial">{{ strtoupper(mb_substr($other->name, 0, 1)) }}</span>
                            @endif
                            <span class="hp-msg-thread-name">{{ $other->name }}</span>
                            @if(in_array($other->id, $mutualFollowIds ?? []))
                                <a href="{{ route('profile.show', $other) }}" class="hp-text-sm hp-ml-2">Profili gör</a>
                            @endif
                        </div>
                        <div class="hp-msg-thread-scroll">
                            <div class="hp-chat-thread">
                                @forelse ($match->messages->reverse() as $message)
                                    @php $isMe = (int) $message->sender_id === (int) $activeUser->id; @endphp
                                    <div class="hp-msg-bubble hp-msg-bubble--{{ $isMe ? 'mine' : 'theirs' }}">
                                        @if (!$isMe)<span class="hp-msg-sender">{{ $message->sender->name }}</span>@endif
                                        <span class="hp-msg-body">{{ $message->body }}</span>
                                        <span class="hp-msg-time">{{ $message->created_at->isToday() ? $message->created_at->format('H:i') : $message->created_at->format('d.m. H:i') }}</span>
                                    </div>
                                @empty
                                    <p class="hp-text-slate-500 hp-text-center hp-py-4">Henüz mesaj yok. Merhaba yazarak başla.</p>
                                @endforelse
                            </div>
                        </div>
                        <div class="hp-msg-thread-footer">
                            <form method="POST" action="{{ route('messages.store') }}" class="hp-msg-form">
                                @csrf
                                <input type="hidden" name="buddy_request_id" value="{{ $match->id }}">
                                <input type="text" name="body" placeholder="Mesaj..." required class="hp-msg-input" autocomplete="off">
                                <button type="submit" class="hp-msg-send" aria-label="Gönder">Gönder</button>
                            </form>
                            <div class="hp-msg-thread-actions">
                                @php
                                    $canSendFollow = !in_array((int) $other->id, $acceptedFollowsByMe ?? [], true)
                                        && !in_array((int) $other->id, $pendingFollowsByMe ?? [], true);
                                @endphp
                                @if ($canSendFollow)
                                    <form method="POST" action="{{ route('follow.store') }}" class="hp-inline">
                                        @csrf
                                        <input type="hidden" name="following_id" value="{{ $other->id }}">
                                        <button type="submit" class="hp-btn hp-btn-ghost hp-btn-sm">Takip isteği</button>
                                    </form>
                                @elseif (in_array((int) $other->id, $pendingFollowsByMe ?? [], true))
                                    <span class="hp-text-xs hp-text-slate-500">Takip isteği beklemede.</span>
                                @else
                                    <span class="hp-text-xs hp-text-success">Takipleşiyorsunuz</span>
                                @endif
                                <details class="hp-complaint-details hp-inline">
                                    <summary class="hp-complaint-summary">Şikayet</summary>
                                    <form method="POST" action="{{ route('complaints.store') }}" class="hp-complaint-form hp-mt-2" enctype="multipart/form-data">
                                        @csrf
                                        <input type="hidden" name="reported_user_id" value="{{ $other->id }}">
                                        <input type="hidden" name="buddy_request_id" value="{{ $match->id }}">
                                        <textarea name="description" rows="2" required maxlength="2000" class="hp-textarea" placeholder="Açıklama..."></textarea>
                                        <input type="file" name="screenshot" accept="image/jpeg,image/png,image/webp" class="hp-input hp-mt-1">
                                        <button type="submit" class="hp-btn hp-btn-ghost hp-mt-1">Gönder</button>
                                    </form>
                                </details>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Mobil: Instagram tarzı alt navigasyon --}}
    <nav class="hp-bottom-nav" aria-label="Mobil menü">
        <a href="{{ route('home') }}#ozet" class="hp-bottom-nav-link" data-panel="ozet">
            <span class="hp-bottom-nav-icon">{{-- home --}}<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg></span>
            <span class="hp-bottom-nav-label">Ana Sayfa</span>
        </a>
        <a href="{{ route('home') }}#ilanlar" class="hp-bottom-nav-link" data-panel="ilanlar">
            <span class="hp-bottom-nav-icon">{{-- grid --}}<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg></span>
            <span class="hp-bottom-nav-label">İlanlar</span>
        </a>
        <a href="{{ route('home') }}#takip" class="hp-bottom-nav-link" data-panel="takip">
            <span class="hp-bottom-nav-icon">{{-- user-plus --}}<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/></svg></span>
            <span class="hp-bottom-nav-label">Takip</span>
        </a>
        <a href="{{ route('home') }}#istekler" class="hp-bottom-nav-link" data-panel="istekler">
            <span class="hp-bottom-nav-icon">{{-- inbox --}}<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 16 12 14 15 10 15 8 12 2 12"/><path d="M5.45 5.11L2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"/></svg></span>
            <span class="hp-bottom-nav-label">İstekler</span>
        </a>
        <a href="{{ route('home') }}#mesajlar" class="hp-bottom-nav-link" data-panel="mesajlar">
            <span class="hp-bottom-nav-icon">{{-- message-circle --}}<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg></span>
            <span class="hp-bottom-nav-label">Mesajlar</span>
        </a>
    </nav>
</div>

<script>
(function() {
    var digerId = {{ json_encode($digerHobbyId) }};
    var sel = document.getElementById('hobby_id');
    var wrap = document.getElementById('custom_hobby_wrap');
    if (sel && wrap) {
        function toggle() { wrap.classList.toggle('hidden', !digerId || String(sel.value) !== String(digerId)); }
        sel.addEventListener('change', toggle);
        toggle();
    }

    var links = document.querySelectorAll('.hp-navbar-link[data-panel], .hp-bottom-nav-link[data-panel]');
    var panels = document.querySelectorAll('.hp-panel');
    var getPanel = function(id) { return document.getElementById('panel-' + id); };

    function setPanel(panelId) {
        panelId = panelId || 'ozet';
        links.forEach(function(a) {
            var isActive = a.getAttribute('data-panel') === panelId;
            a.classList.toggle('hp-navbar-link--active', isActive);
            a.classList.toggle('hp-bottom-nav-link--active', isActive);
        });
        panels.forEach(function(p) {
            p.classList.toggle('hp-panel--active', p.getAttribute('data-panel') === panelId);
        });
        if (history.replaceState) history.replaceState(null, '', location.pathname + location.search + '#' + panelId);
    }

    links.forEach(function(a) {
        a.addEventListener('click', function(e) {
            e.preventDefault();
            setPanel(a.getAttribute('data-panel'));
        });
    });

    var hash = (location.hash || '').replace(/^#/, '');

    /* Mesajlar: Instagram DM tarzı liste → sohbet */
    var inbox = document.getElementById('hp-msg-inbox');
    var convLinks = document.querySelectorAll('.hp-msg-conv[data-buddy-request-id]');
    var threads = document.querySelectorAll('.hp-msg-thread');
    var backBtns = document.querySelectorAll('.hp-msg-back');

    function openThread(id) {
        if (!id) return;
        if (inbox) inbox.setAttribute('hidden', '');
        threads.forEach(function(t) {
            if (String(t.getAttribute('data-buddy-request-id')) === String(id)) {
                t.removeAttribute('hidden');
            } else {
                t.setAttribute('hidden', '');
            }
        });
        if (history.replaceState) history.replaceState(null, '', '#mesajlar/' + id);
    }

    function closeThread() {
        if (inbox) inbox.removeAttribute('hidden');
        threads.forEach(function(t) { t.setAttribute('hidden', ''); });
        if (history.replaceState) history.replaceState(null, '', '#mesajlar');
    }

    convLinks.forEach(function(a) {
        a.addEventListener('click', function(e) {
            e.preventDefault();
            openThread(a.getAttribute('data-buddy-request-id'));
        });
    });
    backBtns.forEach(function(btn) {
        btn.addEventListener('click', closeThread);
    });

    var search = location.search || '';
    if (hash && hash.indexOf('mesajlar/') === 0) {
        var threadId = hash.split('/')[1];
        if (threadId && document.getElementById('hp-msg-thread-' + threadId)) {
            setPanel('mesajlar');
            openThread(threadId);
        } else {
            setPanel('ozet');
        }
    } else if (search.indexOf('city=') !== -1 || search.indexOf('panel=ilanlar') !== -1) {
        setPanel('ilanlar');
    } else if (hash && getPanel(hash)) {
        setPanel(hash);
    } else {
        setPanel('ozet');
    }

    window.addEventListener('hashchange', function() {
        var h = (location.hash || '').replace(/^#/, '');
        if (h && h.indexOf('mesajlar/') === 0) {
            setPanel('mesajlar');
            openThread(h.split('/')[1]);
        } else if (h === 'mesajlar') {
            setPanel('mesajlar');
            closeThread();
        } else if (h && getPanel(h)) {
            setPanel(h);
        }
    });
})();
</script>
@endsection
