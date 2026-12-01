<?php

namespace Database\Seeders;

use App\Models\ActivityPost;
use App\Models\City;
use App\Models\Hobby;
use App\Models\User;
use Illuminate\Database\Seeder;

class ActivityPostSeeder extends Seeder
{
    /**
     * Her kullanıcıya 3–4 ilan ekler; çoğu açık ve gelecek tarihli.
     */
    public function run(): void
    {
        $hobbyIds = Hobby::query()->where('slug', '!=', 'diger')->pluck('id')->all();
        if (empty($hobbyIds)) {
            return;
        }

        $cities = City::query()->orderBy('sort_order')->pluck('name')->all();
        if (empty($cities)) {
            $cities = ['Ankara', 'İstanbul', 'İzmir'];
        }
        $notes = [
            'Hafta sonu partner arıyorum.',
            'Sabah erken saatte birlikte yapalım.',
            'Acemi kabul, keyifli vakit geçirelim.',
            'Deneyimli biri tercih.',
            'Şehir içi bir yer önerebilirim.',
            'Parkta buluşalım.',
            'Hafta içi akşam müsaitim.',
            'Yeni başlayanlara açığım.',
            'Düzenli devam etmek isteyen.',
            'Sadece bu hafta sonu için.',
            'Hafta sonu sabah müsaitim.',
            'İstediğin yerde buluşabiliriz.',
        ];

        $users = User::query()->get();

        foreach ($users as $user) {
            $existing = ActivityPost::query()->where('user_id', $user->id)->count();
            $toCreate = max(0, random_int(3, 4) - $existing);
            if ($toCreate <= 0) {
                continue;
            }

            $usedCombos = [];

            for ($i = 0; $i < $toCreate; $i++) {
                $hobbyId = $hobbyIds[array_rand($hobbyIds)];
                $city = $cities[array_rand($cities)];
                $playDate = now()->addDays(random_int(1, 35))->toDateString();
                $key = "{$user->id}-{$hobbyId}-{$city}-{$playDate}";
                $attempts = 0;
                while (isset($usedCombos[$key]) && $attempts < 15) {
                    $playDate = now()->addDays(random_int(1, 42))->toDateString();
                    $key = "{$user->id}-{$hobbyId}-{$city}-{$playDate}";
                    $attempts++;
                }
                $usedCombos[$key] = true;

                $visibleTo = ['all', 'all', 'all', 'male', 'female'][array_rand(['all', 'all', 'all', 'male', 'female'])];
                ActivityPost::query()->create([
                    'user_id' => $user->id,
                    'hobby_id' => $hobbyId,
                    'city' => $city,
                    'play_date' => $playDate,
                    'status' => random_int(1, 10) <= 8 ? 'open' : 'closed',
                    'visible_to' => $visibleTo,
                    'note' => $notes[array_rand($notes)],
                ]);
            }
        }
    }
}
