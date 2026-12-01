<?php

namespace Database\Seeders;

use App\Models\ActivityPost;
use App\Models\BuddyRequest;
use App\Models\Follow;
use App\Models\Hobby;
use App\Models\Message;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(HobbySeeder::class);
        $this->call(CitySeeder::class);

        $hobbySlugs = Hobby::query()->where('slug', '!=', 'diger')->pluck('slug')->all();
        $hobbyMap = collect($hobbySlugs)->mapWithKeys(fn ($slug) => [$slug => Hobby::query()->where('slug', $slug)->first()?->id])
            ->filter(fn ($id) => $id !== null)
            ->all();

        $cityNames = \App\Models\City::query()->orderBy('sort_order')->pluck('name')->all();
        $cities = $cityNames ?: ['Ankara', 'İstanbul', 'İzmir'];
        $skillLevels = ['beginner', 'intermediate', 'advanced'];
        $bios = [
            'Hafta içi akşam tenis ya da yürüyüş.',
            'Sabah yüzme, akşam satranç.',
            'Masa oyunu geceleri için ekip arıyorum.',
            'Hafta sonu hiking ve koşu.',
            'Yeni başlayanlara açığım, birlikte öğrenelim.',
            'Düzenli devam etmek isteyen partner arıyorum.',
            'Şehir içi buluşmalar, kahve + sohbet.',
            'Spor ve doğa aktiviteleri için.',
            'Konser ve sergi gezmeyi severim.',
            'Dil pratiği veya kitap kulübü.',
            'Hafta sonu sabah erken saatte müsaitim.',
            'Acemi kabul, keyifli vakit geçirelim.',
        ];

        $users = [
            ['name' => 'Ayşe', 'email' => 'ayse@hobipartner.local'],
            ['name' => 'Mert', 'email' => 'mert@hobipartner.local'],
            ['name' => 'Derya', 'email' => 'derya@hobipartner.local'],
            ['name' => 'Can', 'email' => 'can@hobipartner.local'],
            ['name' => 'Elif', 'email' => 'elif@hobipartner.local'],
            ['name' => 'Burak', 'email' => 'burak@hobipartner.local'],
            ['name' => 'Zeynep', 'email' => 'zeynep@hobipartner.local'],
            ['name' => 'Emre', 'email' => 'emre@hobipartner.local'],
            ['name' => 'Selin', 'email' => 'selin@hobipartner.local'],
            ['name' => 'Kerem', 'email' => 'kerem@hobipartner.local'],
            ['name' => 'Deniz', 'email' => 'deniz@hobipartner.local'],
            ['name' => 'Cem', 'email' => 'cem@hobipartner.local'],
            ['name' => 'Ece', 'email' => 'ece@hobipartner.local'],
            ['name' => 'Onur', 'email' => 'onur@hobipartner.local'],
            ['name' => 'Melis', 'email' => 'melis@hobipartner.local'],
            ['name' => 'Barış', 'email' => 'baris@hobipartner.local'],
            ['name' => 'Defne', 'email' => 'defne@hobipartner.local'],
            ['name' => 'Kaan', 'email' => 'kaan@hobipartner.local'],
            ['name' => 'İrem', 'email' => 'irem@hobipartner.local'],
            ['name' => 'Alp', 'email' => 'alp@hobipartner.local'],
            ['name' => 'Sude', 'email' => 'sude@hobipartner.local'],
            ['name' => 'Berk', 'email' => 'berk@hobipartner.local'],
            ['name' => 'Ela', 'email' => 'ela@hobipartner.local'],
            ['name' => 'Tolga', 'email' => 'tolga@hobipartner.local'],
            ['name' => 'Ebru', 'email' => 'ebru@hobipartner.local'],
            ['name' => 'Oğuz', 'email' => 'oguz@hobipartner.local'],
            ['name' => 'Naz', 'email' => 'naz@hobipartner.local'],
            ['name' => 'Murat', 'email' => 'murat@hobipartner.local'],
            ['name' => 'Pınar', 'email' => 'pinar@hobipartner.local'],
            ['name' => 'Test Kullanıcı', 'email' => 'test@example.com'],
        ];

        $userMap = [];

        foreach ($users as $index => $u) {
            $isAdmin = $u['email'] === 'derya@hobipartner.local';
            $user = User::query()->updateOrCreate(
                ['email' => $u['email']],
                [
                    'name' => $u['name'],
                    'password' => Hash::make('password'),
                    'is_admin' => $isAdmin,
                ],
            );
            $userMap[$u['email']] = $user;

            $city = $cityNames[array_rand($cityNames)];
            $skillLevel = $skillLevels[array_rand($skillLevels)];
            $bio = $bios[array_rand($bios)];
            $numHobbies = random_int(2, 5);
            $chosenSlugs = (array) array_rand(array_flip($hobbySlugs), min($numHobbies, count($hobbySlugs)));
            if (! is_array($chosenSlugs)) {
                $chosenSlugs = [$chosenSlugs];
            }

            $gender = random_int(0, 2) === 0 ? null : (random_int(0, 1) ? 'male' : 'female');
            Profile::query()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'city' => $city,
                    'skill_level' => $skillLevel,
                    'gender' => $gender,
                    'bio' => $bio,
                    'is_premium' => false,
                    'availability' => ['note' => 'Hafta sonu müsaitim'],
                ],
            );

            $user->hobbies()->sync(
                array_values(array_filter(Arr::map($chosenSlugs, fn ($slug) => $hobbyMap[$slug] ?? null))),
            );
        }

        $this->call(ActivityPostSeeder::class);
        $this->call(FollowSeeder::class);
        $this->call(BuddyRequestSeeder::class);
        $this->call(UserPhotoSeeder::class);
    }
}
