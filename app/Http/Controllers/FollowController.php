<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFollowRequest;
use App\Models\Follow;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FollowController extends Controller
{
    public function store(StoreFollowRequest $request): RedirectResponse
    {
        $followerId = (int) $request->user()->id;
        $followingId = (int) $request->validated()['following_id'];

        $exists = Follow::query()
            ->where('follower_id', $followerId)
            ->where('following_id', $followingId)
            ->exists();

        if (! $exists) {
            Follow::query()->create([
                'follower_id' => $followerId,
                'following_id' => $followingId,
                'status' => 'pending',
            ]);
        }

        return redirect()->route('home')->with('status', $exists ? 'Zaten takip isteği gönderilmiş.' : 'Takip isteği gönderildi.');
    }

    public function accept(Request $request, Follow $follow): RedirectResponse
    {
        if ((int) $follow->following_id !== (int) $request->user()->id) {
            abort(403);
        }
        $follow->update(['status' => 'accepted']);

        return redirect()->route('home')->with('status', 'Takip isteği kabul edildi.');
    }

    public function reject(Request $request, Follow $follow): RedirectResponse
    {
        if ((int) $follow->following_id !== (int) $request->user()->id) {
            abort(403);
        }
        $follow->delete();

        return redirect()->route('home')->with('status', 'Takip isteği reddedildi.');
    }
}
