@extends('layouts.admin', ['title' => 'İlanlar'])

@section('heading', 'İlanlar')

@section('header_actions')
    <form method="GET" action="{{ route('admin.posts.index') }}" style="display:flex; gap:0.5rem; align-items:center; flex-wrap:wrap;">
        <select name="status" class="ad-select">
            <option value="">Tüm durumlar</option>
            <option value="open" {{ request('status') === 'open' ? 'selected' : '' }}>Açık</option>
            <option value="closed" {{ request('status') === 'closed' ? 'selected' : '' }}>Kapalı</option>
        </select>
        <input type="text" name="city" value="{{ request('city') }}" placeholder="İl" class="ad-input" style="max-width:8rem;">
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
                        <th>Kullanıcı</th>
                        <th>Kategori / Hobi</th>
                        <th>İl</th>
                        <th>Tarih</th>
                        <th>Durum</th>
                        <th>Not</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($posts as $p)
                        <tr>
                            <td>{{ $p->id }}</td>
                            <td><a href="{{ route('admin.users.show', $p->user) }}">{{ $p->user->name }}</a></td>
                            <td>{{ $p->hobbyDisplayName() }}</td>
                            <td>{{ $p->city }}</td>
                            <td>{{ $p->play_date->format('d.m.Y') }}</td>
                            <td><span class="ad-badge ad-badge-{{ $p->status }}">{{ $p->status }}</span></td>
                            <td style="max-width:12rem;">{{ Str::limit($p->note, 40) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($posts->hasPages())
            <div class="ad-card-body" style="border-top:1px solid #e2e8f0;">
                <div class="ad-pagination">
                    @if($posts->onFirstPage())
                        <span class="disabled">«</span>
                    @else
                        <a href="{{ $posts->previousPageUrl() }}">«</a>
                    @endif
                    @foreach($posts->getUrlRange(max(1, $posts->currentPage()-2), min($posts->lastPage(), $posts->currentPage()+2)) as $page => $url)
                        @if($page == $posts->currentPage())
                            <span class="current">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}">{{ $page }}</a>
                        @endif
                    @endforeach
                    @if($posts->hasMorePages())
                        <a href="{{ $posts->nextPageUrl() }}">»</a>
                    @else
                        <span class="disabled">»</span>
                    @endif
                </div>
            </div>
        @endif
    </div>
@endsection
