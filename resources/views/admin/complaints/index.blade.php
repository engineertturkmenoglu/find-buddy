@extends('layouts.admin', ['title' => 'Şikayetler'])

@section('heading', 'Şikayetler')

@section('header_actions')
    <form method="GET" action="{{ route('admin.complaints.index') }}" style="display:flex; gap:0.5rem; align-items:center;">
        <select name="status" class="ad-select">
            <option value="">Tüm durumlar</option>
            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Beklemede</option>
            <option value="reviewed" {{ request('status') === 'reviewed' ? 'selected' : '' }}>İncelendi</option>
            <option value="resolved" {{ request('status') === 'resolved' ? 'selected' : '' }}>Çözüldü</option>
            <option value="dismissed" {{ request('status') === 'dismissed' ? 'selected' : '' }}>Reddedildi</option>
        </select>
        <button type="submit" class="ad-btn ad-btn-primary">Filtrele</button>
    </form>
@endsection

@section('content')
    <div class="ad-card">
        <div class="ad-card-body" style="padding:0;">
            <table class="ad-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Şikayet eden</th>
                        <th>Şikayet edilen</th>
                        <th>Durum</th>
                        <th>Tarih</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($complaints as $c)
                        <tr>
                            <td>{{ $c->id }}</td>
                            <td><a href="{{ route('admin.users.show', $c->reporter) }}">{{ $c->reporter->name }}</a></td>
                            <td><a href="{{ route('admin.users.show', $c->reportedUser) }}">{{ $c->reportedUser->name }}</a></td>
                            <td><span class="ad-badge ad-badge-{{ $c->status }}">{{ $c->status }}</span></td>
                            <td>{{ $c->created_at->format('d.m.Y H:i') }}</td>
                            <td><a href="{{ route('admin.complaints.show', $c) }}" class="ad-btn ad-btn-ghost" style="padding:0.25rem 0.5rem; font-size:0.8125rem;">Detay</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($complaints->hasPages())
            <div class="ad-card-body" style="border-top:1px solid #e2e8f0;">
                <div class="ad-pagination">
                    @if($complaints->onFirstPage())
                        <span class="disabled">«</span>
                    @else
                        <a href="{{ $complaints->previousPageUrl() }}">«</a>
                    @endif
                    @foreach($complaints->getUrlRange(max(1, $complaints->currentPage()-2), min($complaints->lastPage(), $complaints->currentPage()+2)) as $page => $url)
                        @if($page == $complaints->currentPage())
                            <span class="current">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}">{{ $page }}</a>
                        @endif
                    @endforeach
                    @if($complaints->hasMorePages())
                        <a href="{{ $complaints->nextPageUrl() }}">»</a>
                    @else
                        <span class="disabled">»</span>
                    @endif
                </div>
            </div>
        @endif
    </div>
@endsection
