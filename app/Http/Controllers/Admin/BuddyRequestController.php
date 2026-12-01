<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BuddyRequest;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BuddyRequestController extends Controller
{
    public function index(Request $request): View
    {
        $query = BuddyRequest::query()->with(['sender', 'receiver', 'hobby', 'activityPost']);

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $buddyRequests = $query->latest()->paginate(20)->withQueryString();

        return view('admin.buddy-requests.index', ['buddyRequests' => $buddyRequests]);
    }
}
