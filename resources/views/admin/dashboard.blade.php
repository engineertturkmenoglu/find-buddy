@extends('layouts.admin', ['title' => 'Özet'])

@section('heading', 'Özet')

@section('content')
    <div class="ad-stats">
        <div class="ad-stat">
            <div class="ad-stat-value">{{ $stats['users'] }}</div>
            <div class="ad-stat-label">Toplam kullanıcı</div>
        </div>
        <div class="ad-stat">
            <div class="ad-stat-value">{{ $stats['complaints_pending'] }}</div>
            <div class="ad-stat-label">Bekleyen şikayet</div>
        </div>
        <div class="ad-stat">
            <div class="ad-stat-value">{{ $stats['complaints_total'] }}</div>
            <div class="ad-stat-label">Toplam şikayet</div>
        </div>
        <div class="ad-stat">
            <div class="ad-stat-value">{{ $stats['posts_open'] }}</div>
            <div class="ad-stat-label">Açık ilan</div>
        </div>
        <div class="ad-stat">
            <div class="ad-stat-value">{{ $stats['posts_total'] }}</div>
            <div class="ad-stat-label">Toplam ilan</div>
        </div>
        <div class="ad-stat">
            <div class="ad-stat-value">{{ $stats['buddy_requests_pending'] }}</div>
            <div class="ad-stat-label">Bekleyen eşleşme isteği</div>
        </div>
        <div class="ad-stat">
            <div class="ad-stat-value">{{ $stats['buddy_requests_accepted'] }}</div>
            <div class="ad-stat-label">Kabul edilmiş eşleşme</div>
        </div>
        <div class="ad-stat">
            <div class="ad-stat-value">{{ $stats['messages_total'] }}</div>
            <div class="ad-stat-label">Toplam mesaj</div>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1fr; gap: 1.5rem;" class="ad-dashboard-grid">
        <div class="ad-card">
            <div class="ad-card-header">Son şikayetler</div>
            <div class="ad-card-body">
                @forelse($recentComplaints as $c)
                    <div style="padding: 0.5rem 0; border-bottom: 1px solid #e2e8f0; font-size: 0.875rem;">
                        <a href="{{ route('admin.complaints.show', $c) }}">#{{ $c->id }}</a>
                        {{ $c->reporter->name }} → {{ $c->reportedUser->name }}
                        <span class="ad-badge ad-badge-{{ $c->status }}">{{ $c->status }}</span>
                        <span style="color:#64748b; font-size:0.8125rem;">{{ $c->created_at->diffForHumans() }}</span>
                    </div>
                @empty
                    <p style="color:#64748b; font-size:0.875rem;">Şikayet yok.</p>
                @endforelse
                <p style="margin-top: 0.75rem;"><a href="{{ route('admin.complaints.index') }}" class="ad-btn ad-btn-ghost">Tümü →</a></p>
            </div>
        </div>
        <div class="ad-card">
            <div class="ad-card-header">Son kayıt olan kullanıcılar</div>
            <div class="ad-card-body">
                @forelse($recentUsers as $u)
                    <div style="padding: 0.5rem 0; border-bottom: 1px solid #e2e8f0; font-size: 0.875rem;">
                        <a href="{{ route('admin.users.show', $u) }}">{{ $u->name }}</a>
                        <span style="color:#64748b;">{{ $u->email }}</span>
                        <span style="font-size:0.75rem; color:#94a3b8;">{{ $u->created_at->diffForHumans() }}</span>
                    </div>
                @empty
                    <p style="color:#64748b; font-size:0.875rem;">Kullanıcı yok.</p>
                @endforelse
                <p style="margin-top: 0.75rem;"><a href="{{ route('admin.users.index') }}" class="ad-btn ad-btn-ghost">Tümü →</a></p>
            </div>
        </div>
    </div>
@endsection
