<?php

namespace App\Http\Controllers;

use App\Models\ActivityPost;
use App\Models\BuddyRequest;
use App\Models\City;
use App\Models\Follow;
use App\Models\Hobby;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $activeUser = $request->user()->load(['profile', 'hobbies', 'photos']);
        $viewerGender = $activeUser->profile?->gender;

        $mutualFollowIds = $activeUser->mutualFollowIds();

        $openPostsQuery = ActivityPost::query()
            ->with(['user.photos', 'hobby'])
            ->where('status', 'open')
            ->whereDate('play_date', '>=', now()->toDateString())
            ->where('user_id', '!=', $activeUser->id)
            ->where(function ($q) use ($viewerGender) {
                $q->where('visible_to', 'all');
                if ($viewerGender) {
                    $q->orWhere('visible_to', $viewerGender);
                }
            })
            ->when($request->filled('city'), fn ($q) => $q->where('city', $request->input('city')))
            ->orderBy('play_date')
            ->latest('id');

        $openPosts = $openPostsQuery->get();

        $cities = City::query()->orderBy('sort_order')->orderBy('name')->get();

        $postsFromMutualFollows = $openPosts->filter(
            fn (ActivityPost $post) => in_array((int) $post->user_id, $mutualFollowIds, true)
        )->values();

        $incoming = BuddyRequest::query()
            ->with(['sender.photos', 'sender.profile', 'sender.hobbies', 'hobby', 'activityPost'])
            ->where('receiver_id', $activeUser->id)
            ->where('status', 'pending')
            ->latest()
            ->get();

        $outgoing = BuddyRequest::query()
            ->with(['receiver.photos', 'receiver.profile', 'receiver.hobbies', 'hobby', 'activityPost'])
            ->where('sender_id', $activeUser->id)
            ->where('status', 'pending')
            ->latest()
            ->get();

        $acceptedMatches = BuddyRequest::query()
            ->with(['sender', 'receiver', 'hobby', 'activityPost', 'messages.sender'])
            ->where(function ($query) use ($activeUser) {
                $query->where('sender_id', $activeUser->id)
                    ->orWhere('receiver_id', $activeUser->id);
            })
            ->where('status', 'accepted')
            ->latest()
            ->get();

        $incomingFollowRequests = Follow::query()
            ->with('follower')
            ->where('following_id', $activeUser->id)
            ->where('status', 'pending')
            ->latest()
            ->get();

        $outgoingFollowRequests = Follow::query()
            ->with('following')
            ->where('follower_id', $activeUser->id)
            ->where('status', 'pending')
            ->latest()
            ->get();

        $acceptedFollowsByMe = $activeUser->followings()
            ->where('status', 'accepted')
            ->pluck('following_id')
            ->all();

        $pendingFollowsByMe = $activeUser->followings()
            ->where('status', 'pending')
            ->pluck('following_id')
            ->all();

        $myOpenPosts = ActivityPost::query()
            ->with(['hobby'])
            ->where('user_id', $activeUser->id)
            ->where('status', 'open')
            ->orderBy('play_date')
            ->latest('id')
            ->get();

        $hobbiesByCategory = Hobby::query()->orderBy('category')->orderBy('name')->get()->groupBy('category');
        $digerHobbyId = Hobby::query()->where('slug', 'diger')->first()?->id;

        return view('welcome', [
            'activeUser' => $activeUser,
            'myOpenPosts' => $myOpenPosts,
            'hobbies' => Hobby::query()->orderBy('category')->orderBy('name')->get(),
            'hobbiesByCategory' => $hobbiesByCategory,
            'digerHobbyId' => $digerHobbyId,
            'cities' => $cities,
            'selectedCity' => $request->input('city'),
            'openPosts' => $openPosts,
            'postsFromMutualFollows' => $postsFromMutualFollows,
            'incoming' => $incoming,
            'outgoing' => $outgoing,
            'acceptedMatches' => $acceptedMatches,
            'incomingFollowRequests' => $incomingFollowRequests,
            'outgoingFollowRequests' => $outgoingFollowRequests,
            'acceptedFollowsByMe' => $acceptedFollowsByMe,
            'pendingFollowsByMe' => $pendingFollowsByMe,
            'mutualFollowIds' => $mutualFollowIds,
        ]);
    }
}
