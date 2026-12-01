<?php

namespace Database\Seeders;

use App\Models\Follow;
use App\Models\User;
use Illuminate\Database\Seeder;

class FollowSeeder extends Seeder
{
    /**
     * Her kullanıcı rastgele 4–12 kişiyi takip eder; %70 accepted, %30 pending.
     */
    public function run(): void
    {
        $userIds = User::query()->pluck('id')->all();
        if (count($userIds) < 2) {
            return;
        }

        foreach ($userIds as $followerId) {
            $numFollows = random_int(4, min(12, count($userIds) - 1));
            $candidates = array_values(array_filter($userIds, fn ($id) => $id !== $followerId));
            shuffle($candidates);
            $toFollow = array_slice($candidates, 0, $numFollows);

            foreach ($toFollow as $followingId) {
                if (Follow::query()->where('follower_id', $followerId)->where('following_id', $followingId)->exists()) {
                    continue;
                }
                Follow::query()->create([
                    'follower_id' => $followerId,
                    'following_id' => $followingId,
                    'status' => random_int(1, 10) <= 7 ? 'accepted' : 'pending',
                ]);
            }
        }
    }
}
