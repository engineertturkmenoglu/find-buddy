@extends('layouts.admin', ['title' => 'Şikayet #' . $complaint->id])

@section('heading', 'Şikayet #' . $complaint->id)

@section('header_actions')
    <a href="{{ route('admin.complaints.index') }}" class="ad-btn ad-btn-ghost">← Liste</a>
@endsection

@section('content')
    <div class="ad-card">
        <div class="ad-card-header">Bilgiler</div>
        <div class="ad-card-body">
            <p><strong>Şikayet eden:</strong> <a href="{{ route('admin.users.show', $complaint->reporter) }}">{{ $complaint->reporter->name }}</a> ({{ $complaint->reporter->email }})</p>
            <p><strong>Şikayet edilen:</strong> <a href="{{ route('admin.users.show', $complaint->reportedUser) }}">{{ $complaint->reportedUser->name }}</a> ({{ $complaint->reportedUser->email }})</p>
            <p><strong>Durum:</strong> <span class="ad-badge ad-badge-{{ $complaint->status }}">{{ $complaint->status }}</span></p>
            <p><strong>Tarih:</strong> {{ $complaint->created_at->format('d.m.Y H:i') }}</p>
            @if($complaint->buddyRequest)
                <p><strong>İlgili eşleşme isteği:</strong> #{{ $complaint->buddyRequest->id }}
                    ({{ $complaint->buddyRequest->sender->name }} ↔ {{ $complaint->buddyRequest->receiver->name }})
                </p>
            @endif
        </div>
    </div>

    <div class="ad-card">
        <div class="ad-card-header">Açıklama</div>
        <div class="ad-card-body">
            <p style="white-space: pre-wrap;">{{ $complaint->description }}</p>
        </div>
    </div>

    @if($complaint->screenshotUrl())
        <div class="ad-card">
            <div class="ad-card-header">Ekran görüntüsü</div>
            <div class="ad-card-body">
                <a href="{{ $complaint->screenshotUrl() }}" target="_blank" rel="noopener">
                    <img src="{{ $complaint->screenshotUrl() }}" alt="Ekran görüntüsü" style="max-width:100%; max-height:400px; border-radius:0.5rem; border:1px solid #e2e8f0;">
                </a>
            </div>
        </div>
    @endif

    <div class="ad-card">
        <div class="ad-card-header">Durum güncelle</div>
        <div class="ad-card-body">
            <form method="POST" action="{{ route('admin.complaints.update', $complaint) }}" style="display:flex; gap:0.5rem; align-items:center; flex-wrap:wrap;">
                @csrf
                @method('PUT')
                <div class="ad-form-group" style="margin-bottom:0;">
                    <label for="status">Yeni durum</label>
                    <select name="status" id="status" class="ad-select" required>
                        <option value="pending" {{ $complaint->status === 'pending' ? 'selected' : '' }}>Beklemede</option>
                        <option value="reviewed" {{ $complaint->status === 'reviewed' ? 'selected' : '' }}>İncelendi</option>
                        <option value="resolved" {{ $complaint->status === 'resolved' ? 'selected' : '' }}>Çözüldü</option>
                        <option value="dismissed" {{ $complaint->status === 'dismissed' ? 'selected' : '' }}>Reddedildi</option>
                    </select>
                </div>
                <div style="align-self: flex-end;">
                    <button type="submit" class="ad-btn ad-btn-primary">Kaydet</button>
                </div>
            </form>
        </div>
    </div>
@endsection
