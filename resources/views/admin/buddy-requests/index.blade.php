@extends('layouts.admin', ['title' => 'Eşleşme İstekleri'])

@section('heading', 'Eşleşme İstekleri')

@section('header_actions')
    <form method="GET" action="{{ route('admin.buddy-requests.index') }}" style="display:flex; gap:0.5rem; align-items:center;">
        <select name="status" class="ad-select">
            <option value="">Tüm durumlar</option>
            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Beklemede</option>
            <option value="accepted" {{ request('status') === 'accepted' ? 'selected' : '' }}>Kabul</option>
            <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Red</option>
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
                        <th>Gönderen</th>
                        <th>Alıcı</th>
                        <th>Hobi</th>
                        <th>Durum</th>
                        <th>Tarih</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($buddyRequests as $r)
                        <tr>
                            <td>{{ $r->id }}</td>
                            <td><a href="{{ route('admin.users.show', $r->sender) }}">{{ $r->sender->name }}</a></td>
                            <td><a href="{{ route('admin.users.show', $r->receiver) }}">{{ $r->receiver->name }}</a></td>
                            <td>{{ $r->hobby?->name ?? '—' }}</td>
                            <td><span class="ad-badge ad-badge-{{ $r->status }}">{{ $r->status }}</span></td>
                            <td>{{ $r->created_at->format('d.m.Y H:i') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($buddyRequests->hasPages())
            <div class="ad-card-body" style="border-top:1px solid #e2e8f0;">
                <div class="ad-pagination">
                    @if($buddyRequests->onFirstPage())
                        <span class="disabled">«</span>
                    @else
                        <a href="{{ $buddyRequests->previousPageUrl() }}">«</a>
                    @endif
                    @foreach($buddyRequests->getUrlRange(max(1, $buddyRequests->currentPage()-2), min($buddyRequests->lastPage(), $buddyRequests->currentPage()+2)) as $page => $url)
                        @if($page == $buddyRequests->currentPage())
                            <span class="current">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}">{{ $page }}</a>
                        @endif
                    @endforeach
                    @if($buddyRequests->hasMorePages())
                        <a href="{{ $buddyRequests->nextPageUrl() }}">»</a>
                    @else
                        <span class="disabled">»</span>
                    @endif
                </div>
            </div>
        @endif
    </div>
@endsection
