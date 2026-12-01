@extends('layouts.app', ['title' => $profileUser->name . ' | HobiPartner'])

@section('page_class', '')
@section('main_class', '')

@section('content')
<div class="hp-profile-page">
    <div class="hp-card hp-mb-3">
        <div class="hp-flex hp-gap-3 hp-flex-wrap hp-items-start">
            @if ($profileUser->firstPhotoUrl())
                <img src="{{ $profileUser->firstPhotoUrl() }}" alt="" class="hp-user-avatar hp-user-avatar--lg" width="96" height="96">
            @else
                <span class="hp-user-avatar hp-user-avatar--lg hp-user-avatar--initial" aria-hidden="true">{{ strtoupper(mb_substr($profileUser->name, 0, 1)) }}</span>
            @endif
            <div class="hp-min-w-0 hp-flex-1">
                <h1 class="hp-profile-name">{{ $profileUser->name }}</h1>
                @if ($profileUser->profile?->city)
                    <p class="hp-text-sm hp-text-slate-600 hp-mt-1">{{ $profileUser->profile->city }}</p>
                @endif
                @if ($profileUser->profile?->skill_level)
                    <span class="hp-tag hp-tag-default hp-mt-2">{{ ucfirst($profileUser->profile->skill_level) }}</span>
                @endif
                @if ($profileUser->hobbies->isNotEmpty())
                    <div class="hp-flex hp-flex-wrap hp-gap-2 hp-mt-2">
                        @foreach ($profileUser->hobbies as $hobby)
                            <span class="hp-tag hp-tag-default">{{ $hobby->name }}</span>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
        @if ($profileUser->profile?->bio)
            <p class="hp-profile-bio hp-mt-3">{{ $profileUser->profile->bio }}</p>
        @endif
    </div>

    @if ($profileUser->photos->isNotEmpty())
        <section class="hp-card hp-mb-3">
            <h2 class="hp-section-title">Fotoğraflar</h2>
            <div class="hp-profile-photos">
                @foreach ($profileUser->photos as $photo)
                    <a href="{{ $photo->url() }}" target="_blank" rel="noopener" class="hp-profile-photo-link">
                        <img src="{{ $photo->url() }}" alt="" class="hp-profile-photo" loading="lazy">
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    @if ($openPosts->isNotEmpty())
        <section class="hp-card">
            <h2 class="hp-section-title">Açık ilanları</h2>
            <ul class="hp-list-none">
                @foreach ($openPosts as $post)
                    <li class="hp-inner-card hp-mb-2">
                        <span class="hp-text-sm hp-font-medium">{{ $post->hobbyDisplayName() }}</span>
                        <span class="hp-text-sm hp-text-slate-600"> · {{ $post->city }} · {{ $post->play_date->format('d.m.Y') }}</span>
                        @if ($post->note)
                            <p class="hp-text-sm hp-text-slate-600 hp-mt-1">{{ $post->note }}</p>
                        @endif
                    </li>
                @endforeach
            </ul>
        </section>
    @endif

    <p class="hp-mt-4">
        <a href="{{ route('home') }}" class="hp-btn hp-btn-ghost">← Ana sayfaya dön</a>
    </p>
</div>
@endsection
