<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityPost;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityPostController extends Controller
{
    public function index(Request $request): View
    {
        $query = ActivityPost::query()->with(['user', 'hobby']);

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('city')) {
            $query->where('city', 'like', '%'.$request->input('city').'%');
        }

        $posts = $query->latest()->paginate(20)->withQueryString();

        return view('admin.posts.index', ['posts' => $posts]);
    }
}
