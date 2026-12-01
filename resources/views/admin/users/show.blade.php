@extends('layouts.admin', ['title' => 'Kullanıcı detayı'])

@section('heading', $user->name)

@section('header_actions')
    <a href="{{ route('admin.users.index') }}" class="ad-btn ad-btn-ghost">← Liste</a>
@endsection

@section('content')
    <div class="ad-card">
        <div class="ad-card-header">Profil</div>
        <div class="ad-card-body">
            <p><strong>ID:</strong> {{ $user->id }}</p>
            <p><strong>E-posta:</strong> {{ $user->email }}</p>
            <p><strong>Kayıt:</strong> {{ $user->created_at->format('d.m.Y H:i') }}</p>
            @if($user->profile)
                <p><strong>İl:</strong> {{ $user->profile->city ?? '—' }}</p>
                <p><strong>Seviye:</strong> {{ $user->profile->skill_level ?? '—' }}</p>
                <p><strong>Bio:</strong> {{ $user->profile->bio ?? '—' }}</p>
            @endif
            @if($user->photos->isNotEmpty())
                <p><strong>Fotoğraflar:</strong>
                    @foreach($user->photos as $ph)
                        <img src="{{ $ph->url() }}" alt="" style="width:48px; height:48px; object-fit:cover; border-radius:0.5rem; vertical-align:middle; margin-right:4px;">
                    @endforeach
                </p>
            @endif
            @if($user->hobbies->isNotEmpty())
                <p><strong>Hobiler:</strong> {{ $user->hobbies->pluck('name')->join(', ') }}</p>
            @endif
        </div>
    </div>

    <div class="ad-card">
        <div class="ad-card-header">İlanları ({{ $user->activityPosts->count() }})</div>
        <div class="ad-card-body" style="padding:0;">
            @forelse($user->activityPosts as $post)
                <div style="padding: 0.75rem 1.25rem; border-bottom: 1px solid #e2e8f0; font-size: 0.875rem;">
                    {{ $post->hobbyDisplayName() }} · {{ $post->city }} · {{ $post->play_date->format('d.m.Y') }}
                    <span class="ad-badge ad-badge-{{ $post->status }}">{{ $post->status }}</span>
                </div>
            @empty
                <p style="padding: 1.25rem; color:#64748b;">İlan yok.</p>
            @endforelse
        </div>
    </div>

    <div class="ad-card">
        <div class="ad-card-header">Bu kullanıcıya yapılan şikayetler ({{ $complaintsAgainst->count() }})</div>
        <div class="ad-card-body">
            @forelse($complaintsAgainst as $c)
                <div style="padding: 0.5rem 0; border-bottom: 1px solid #e2e8f0;">
                    <a href="{{ route('admin.complaints.show', $c) }}">#{{ $c->id }}</a>
                    {{ $c->reporter->name }} tarafından · <span class="ad-badge ad-badge-{{ $c->status }}">{{ $c->status }}</span>
                </div>
            @empty
                <p style="color:#64748b;">Şikayet yok.</p>
            @endforelse
        </div>
    </div>

    <div class="ad-card">
        <div class="ad-card-header">Bu kullanıcının yaptığı şikayetler ({{ $complaintsBy->count() }})</div>
        <div class="ad-card-body">
            @forelse($complaintsBy as $c)
                <div style="padding: 0.5rem 0; border-bottom: 1px solid #e2e8f0;">
                    <a href="{{ route('admin.complaints.show', $c) }}">#{{ $c->id }}</a>
                    {{ $c->reportedUser->name }} hakkında · <span class="ad-badge ad-badge-{{ $c->status }}">{{ $c->status }}</span>
                </div>
            @empty
                <p style="color:#64748b;">Şikayet yok.</p>
            @endforelse
        </div>
    </div>
@endsection
