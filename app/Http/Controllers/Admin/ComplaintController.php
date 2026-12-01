<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ComplaintController extends Controller
{
    public function index(Request $request): View
    {
        $query = Complaint::query()->with(['reporter', 'reportedUser', 'buddyRequest']);

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $complaints = $query->latest()->paginate(15)->withQueryString();

        return view('admin.complaints.index', ['complaints' => $complaints]);
    }

    public function show(Complaint $complaint): View
    {
        $complaint->load(['reporter', 'reportedUser', 'buddyRequest.activityPost', 'buddyRequest.hobby']);

        return view('admin.complaints.show', ['complaint' => $complaint]);
    }

    public function update(Request $request, Complaint $complaint): RedirectResponse
    {
        $request->validate(['status' => ['required', 'in:pending,reviewed,resolved,dismissed']]);

        $complaint->update(['status' => $request->input('status')]);

        return redirect()->route('admin.complaints.show', $complaint)->with('status', 'Durum güncellendi.');
    }
}
