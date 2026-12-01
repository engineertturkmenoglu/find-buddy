<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserProfileController extends Controller
{
    /**
     * Kullanıcı profil sayfası — sadece takipleşen kullanıcılar görebilir.
     */
    public function show(Request $request, User $user): View|RedirectResponse
    {
        $viewer = $request->user();

        if ((int) $viewer->id === (int) $user->id) {
            return redirect()->route('home');
        }

        $mutualFollowIds = $viewer->mutualFollowIds();
        if (! in_array((int) $user->id, $mutualFollowIds, true)) {
            abort(403, 'Bu profili yalnızca takipleştiğiniz kullanıcılar görebilir.');
        }

        $user->load(['profile', 'hobbies', 'photos']);
        $openPosts = $user->activityPosts()
            ->with('hobby')
            ->where('status', 'open')
            ->whereDate('play_date', '>=', now()->toDateString())
            ->orderBy('play_date')
            ->latest('id')
            ->get();

        return view('profile.show', [
            'profileUser' => $user,
            'openPosts' => $openPosts,
        ]);
    }
}
