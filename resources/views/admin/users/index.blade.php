@extends('layouts.admin', ['title' => 'Kullanıcılar'])

@section('heading', 'Kullanıcılar')

@section('header_actions')
    <form method="GET" action="{{ route('admin.users.index') }}" style="display:flex; gap:0.5rem;">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="İsim veya e-posta..." class="ad-input" style="max-width:12rem;">
        <button type="submit" class="ad-btn ad-btn-primary">Ara</button>
    </form>
@endsection

@section('content')
    <div class="ad-card">
        <div class="ad-card-body" style="padding:0;">
            <table class="ad-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Ad</th>
                        <th>E-posta</th>
                        <th>İlan</th>
                        <th>İstek (gönderilen)</th>
                        <th>Kayıt</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $u)
                        <tr>
                            <td>{{ $u->id }}</td>
                            <td><a href="{{ route('admin.users.show', $u) }}">{{ $u->name }}</a></td>
                            <td>{{ $u->email }}</td>
                            <td>{{ $u->activity_posts_count }}</td>
                            <td>{{ $u->sent_requests_count }}</td>
                            <td>{{ $u->created_at->format('d.m.Y') }}</td>
                            <td>@if($u->is_admin) <span class="ad-badge ad-badge-resolved">Admin</span> @endif</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($users->hasPages())
            <div class="ad-card-body" style="border-top:1px solid #e2e8f0;">
                <div class="ad-pagination">
                    @if($users->onFirstPage())
                        <span class="disabled">«</span>
                    @else
                        <a href="{{ $users->previousPageUrl() }}">«</a>
                    @endif
                    @foreach($users->getUrlRange(max(1, $users->currentPage()-2), min($users->lastPage(), $users->currentPage()+2)) as $page => $url)
                        @if($page == $users->currentPage())
                            <span class="current">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}">{{ $page }}</a>
                        @endif
                    @endforeach
                    @if($users->hasMorePages())
                        <a href="{{ $users->nextPageUrl() }}">»</a>
                    @else
                        <span class="disabled">»</span>
                    @endif
                </div>
            </div>
        @endif
    </div>
@endsection
