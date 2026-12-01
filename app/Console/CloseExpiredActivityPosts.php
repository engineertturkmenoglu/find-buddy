<?php

namespace App\Console;

use App\Models\ActivityPost;
use Illuminate\Console\Command;

class CloseExpiredActivityPosts extends Command
{
    protected $signature = 'posts:close-expired';

    protected $description = 'Günü geçen açık ilanları otomatik kapatır (status=closed).';

    public function handle(): int
    {
        $today = now()->toDateString();
        $updated = ActivityPost::query()
            ->where('status', 'open')
            ->whereDate('play_date', '<', $today)
            ->update(['status' => 'closed']);

        $this->info("Günü geçen {$updated} ilan kapatıldı.");

        return self::SUCCESS;
    }
}
