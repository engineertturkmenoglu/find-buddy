<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::query()->with(['profile', 'photos'])->withCount(['activityPosts', 'sentRequests', 'receivedRequests']);

        if ($request->filled('q')) {
            $q = $request->input('q');
            $query->where(function ($qry) use ($q) {
                $qry->where('name', 'like', '%'.$q.'%')
                    ->orWhere('email', 'like', '%'.$q.'%');
            });
        }

        $users = $query->latest()->paginate(20)->withQueryString();

        return view('admin.users.index', ['users' => $users]);
    }

    public function show(User $user): View
    {
        $user->load(['profile', 'photos', 'hobbies', 'activityPosts.hobby', 'sentRequests', 'receivedRequests']);

        $complaintsAgainst = \App\Models\Complaint::query()->where('reported_user_id', $user->id)->with('reporter')->latest()->get();
        $complaintsBy = \App\Models\Complaint::query()->where('reporter_id', $user->id)->with('reportedUser')->latest()->get();

        return view('admin.users.show', [
            'user' => $user,
            'complaintsAgainst' => $complaintsAgainst,
            'complaintsBy' => $complaintsBy,
        ]);
    }
}
