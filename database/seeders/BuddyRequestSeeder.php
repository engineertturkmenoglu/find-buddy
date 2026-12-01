<?php

namespace Database\Seeders;

use App\Models\ActivityPost;
use App\Models\BuddyRequest;
use App\Models\Message;
use App\Models\User;
use Illuminate\Database\Seeder;

class BuddyRequestSeeder extends Seeder
{
    /**
     * Açık ilanlara rastgele eşleşme istekleri oluşturur; bir kısmı accepted + mesajlar.
     */
    public function run(): void
    {
        $openPosts = ActivityPost::query()
            ->with('user')
            ->where('status', 'open')
            ->whereDate('play_date', '>=', now()->toDateString())
            ->get();

        if ($openPosts->isEmpty()) {
            return;
        }

        $messagesPending = [
            'Katılmak isterim.',
            'Ben de gelmek isterim.',
            'Cumartesi için partner olabilirim.',
            'Aynı seviyedeyiz, uygun olur.',
            'Bu tarih bana uyar.',
        ];
        $messagesAccepted = [
            'Harika, buluşma yerinde görüşürüz.',
            'Tamam, saat kaçta olalım?',
            'Görüşürüz o zaman.',
            'Anlaştık.',
        ];

        $created = 0;
        $targetRequests = min(80, $openPosts->count() * 4);

        while ($created < $targetRequests) {
            $post = $openPosts->random();
            $sender = User::query()->where('id', '!=', $post->user_id)->inRandomOrder()->first();
            if (! $sender) {
                break;
            }
            if (BuddyRequest::query()
                ->where('activity_post_id', $post->id)
                ->where('sender_id', $sender->id)
                ->exists()) {
                continue;
            }

            $status = random_int(1, 10) <= 5 ? 'accepted' : 'pending';
            $req = BuddyRequest::query()->create([
                'sender_id' => $sender->id,
                'receiver_id' => $post->user_id,
                'hobby_id' => $post->hobby_id,
                'activity_post_id' => $post->id,
                'status' => $status,
                'message' => $messagesPending[array_rand($messagesPending)],
            ]);
            $created++;

            if ($status === 'accepted') {
                $receiver = $post->user;
                Message::query()->create([
                    'buddy_request_id' => $req->id,
                    'sender_id' => $receiver->id,
                    'body' => 'Merhaba, kabul ettim. Nerede buluşalım?',
                ]);
                Message::query()->create([
                    'buddy_request_id' => $req->id,
                    'sender_id' => $sender->id,
                    'body' => $messagesAccepted[array_rand($messagesAccepted)],
                ]);
                if (random_int(1, 2) === 1) {
                    Message::query()->create([
                        'buddy_request_id' => $req->id,
                        'sender_id' => $receiver->id,
                        'body' => 'Sağol, cumartesi görüşürüz.',
                    ]);
                }
            }
        }
    }
}
