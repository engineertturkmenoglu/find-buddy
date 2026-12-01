<?php

namespace App\Http\Controllers;

use App\Http\Requests\RespondBuddyRequestRequest;
use App\Http\Requests\StoreBuddyRequestRequest;
use App\Models\ActivityPost;
use App\Models\BuddyRequest;
use Illuminate\Http\RedirectResponse;

class BuddyRequestController extends Controller
{
    public function store(StoreBuddyRequestRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $senderId = (int) $request->user()->id;
        $post = ActivityPost::query()->findOrFail($validated['activity_post_id']);

        abort_if((int) $post->user_id === $senderId, 403);

        $alreadyPending = BuddyRequest::query()
            ->where('sender_id', $senderId)
            ->where('activity_post_id', $post->id)
            ->where('status', 'pending')
            ->exists();

        if (!$alreadyPending) {
            BuddyRequest::query()->create([
                'sender_id' => $senderId,
                'receiver_id' => $post->user_id,
                'hobby_id' => $post->hobby_id,
                'activity_post_id' => $post->id,
                'message' => $validated['message'] ?? null,
                'status' => 'pending',
            ]);
        }

        return redirect()->route('home')->with('status', $alreadyPending ? 'Bu ilan icin zaten bekleyen bir istek var.' : 'Eslesme istegi gonderildi.');
    }

    public function respond(RespondBuddyRequestRequest $request, BuddyRequest $buddyRequest): RedirectResponse
    {
        $validated = $request->validated();

        $buddyRequest->update([
            'status' => $validated['action'],
        ]);

        if ($validated['action'] === 'accepted' && $buddyRequest->activityPost) {
            $buddyRequest->activityPost->update(['status' => 'closed']);
        }

        if ($validated['action'] === 'accepted') {
            return redirect(route('home').'#mesajlar/'.$buddyRequest->id);
        }

        return redirect()->route('home')->with('status', 'Istek guncellendi.');
    }
}
