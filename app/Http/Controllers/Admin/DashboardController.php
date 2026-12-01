<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityPost;
use App\Models\BuddyRequest;
use App\Models\Complaint;
use App\Models\Message;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'users' => User::query()->count(),
            'complaints_pending' => Complaint::query()->where('status', 'pending')->count(),
            'complaints_total' => Complaint::query()->count(),
            'posts_open' => ActivityPost::query()->where('status', 'open')->count(),
            'posts_total' => ActivityPost::query()->count(),
            'buddy_requests_pending' => BuddyRequest::query()->where('status', 'pending')->count(),
            'buddy_requests_accepted' => BuddyRequest::query()->where('status', 'accepted')->count(),
            'messages_total' => Message::query()->count(),
        ];

        $recentComplaints = Complaint::query()
            ->with(['reporter', 'reportedUser'])
            ->latest()
            ->limit(5)
            ->get();

        $recentUsers = User::query()
            ->withCount(['activityPosts', 'sentRequests'])
            ->latest()
            ->limit(8)
            ->get();

        return view('admin.dashboard', [
            'stats' => $stats,
            'recentComplaints' => $recentComplaints,
            'recentUsers' => $recentUsers,
        ]);
    }
}
