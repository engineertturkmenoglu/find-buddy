<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreActivityPostRequest;
use App\Models\ActivityPost;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ActivityPostController extends Controller
{
    public function store(StoreActivityPostRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $payload = [
            'user_id' => $request->user()->id,
            'status' => 'open',
            'visible_to' => $validated['visible_to'],
            'city' => $validated['city'],
            'play_date' => $validated['play_date'],
            'note' => $validated['note'] ?? null,
            'hobby_id' => $validated['hobby_id'],
            'custom_hobby_name' => $validated['custom_hobby_name'] ?? null,
        ];
        ActivityPost::query()->create($payload);

        return redirect()->route('home')->with('status', 'Aktivite ilani yayinlandi.');
    }

    public function close(Request $request, ActivityPost $activityPost): RedirectResponse
    {
        if ((int) $activityPost->user_id !== (int) $request->user()->id) {
            abort(403, 'Bu ilanı kapatma yetkiniz yok.');
        }

        if ($activityPost->status !== 'open') {
            return redirect()->route('home')->with('status', 'İlan zaten kapalı.');
        }

        $activityPost->update(['status' => 'closed']);

        return redirect()->route('home')->with('status', 'İlan kapatıldı.');
    }
}
