<?php

namespace Database\Seeders;

use App\Models\Hobby;
use Illuminate\Database\Seeder;

class HobbySeeder extends Seeder
{
    /** Kategori grupları: slug => [name, category] */
    public function run(): void
    {
        $list = [
            // Spor & Fitness
            'tennis' => ['Tenis', 'Spor & Fitness'],
            'football' => ['Futbol', 'Spor & Fitness'],
            'basketball' => ['Basketbol', 'Spor & Fitness'],
            'volleyball' => ['Voleybol', 'Spor & Fitness'],
            'swimming' => ['Yüzme', 'Spor & Fitness'],
            'running' => ['Koşu', 'Spor & Fitness'],
            'cycling' => ['Bisiklet', 'Spor & Fitness'],
            'hiking' => ['Doğa yürüyüşü', 'Spor & Fitness'],
            'climbing' => ['Tırmanış', 'Spor & Fitness'],
            'yoga' => ['Yoga', 'Spor & Fitness'],
            'fitness' => ['Fitness', 'Spor & Fitness'],
            'pilates' => ['Pilates', 'Spor & Fitness'],
            'badminton' => ['Badminton', 'Spor & Fitness'],
            'table-tennis' => ['Masa tenisi', 'Spor & Fitness'],
            'squash' => ['Squash', 'Spor & Fitness'],
            'golf' => ['Golf', 'Spor & Fitness'],
            'skiing' => ['Kayak', 'Spor & Fitness'],
            'surfing' => ['Sörf', 'Spor & Fitness'],

            // Sohbet & Sosyal
            'sohbet' => ['Sohbet', 'Sohbet & Sosyal'],
            'kahve' => ['Kahve buluşması', 'Sohbet & Sosyal'],
            'yemek-bulusmasi' => ['Yemek buluşması', 'Sohbet & Sosyal'],
            'brunch' => ['Brunch', 'Sohbet & Sosyal'],
            'networking' => ['Networking', 'Sohbet & Sosyal'],
            'saglikli-yasam' => ['Sağlıklı yaşam sohbeti', 'Sohbet & Sosyal'],

            // Oyun
            'chess' => ['Satranç', 'Oyun'],
            'board-games' => ['Masa oyunu', 'Oyun'],
            'dnd' => ['D&D / Rol yapma', 'Oyun'],
            'kart-oyunlari' => ['Kart oyunları', 'Oyun'],
            'video-games' => ['Video oyunu', 'Oyun'],
            'puzzle' => ['Puzzle', 'Oyun'],
            'bilardo' => ['Bilardo', 'Oyun'],
            'bowling' => ['Bowling', 'Oyun'],
            'escape-room' => ['Escape room', 'Oyun'],

            // Kültür & Sanat
            'sinema' => ['Sinema', 'Kültür & Sanat'],
            'tiyatro' => ['Tiyatro', 'Kültür & Sanat'],
            'konser' => ['Konser', 'Kültür & Sanat'],
            'sergi' => ['Sergi / Müze', 'Kültür & Sanat'],
            'fotografcilik' => ['Fotoğrafçılık', 'Kültür & Sanat'],
            'resim' => ['Resim / Çizim', 'Kültür & Sanat'],
            'el-sanatlari' => ['El sanatları', 'Kültür & Sanat'],
            'kitap-kulubu' => ['Kitap kulübü', 'Kültür & Sanat'],

            // Müzik
            'muzik' => ['Müzik dinlemek', 'Müzik'],
            'enstruman' => ['Enstrüman çalmak', 'Müzik'],
            'sarki-sozleri' => ['Şarkı sözü yazmak', 'Müzik'],
            'koroda-sarki' => ['Koroda şarkı', 'Müzik'],

            // Dil & Öğrenme
            'dil-pratigi' => ['Dil pratiği', 'Dil & Öğrenme'],
            'ingilizce-konusma' => ['İngilizce konuşma', 'Dil & Öğrenme'],
            'kodlama' => ['Kodlama', 'Dil & Öğrenme'],
            'kurs-arkadasi' => ['Kurs arkadaşı', 'Dil & Öğrenme'],

            // Yemek & İçecek
            'yemek-yapmak' => ['Yemek yapmak', 'Yemek & İçecek'],
            'tatli-pasta' => ['Tatlı / Pasta', 'Yemek & İçecek'],
            'sarap-tadimi' => ['Şarap tadımı', 'Yemek & İçecek'],
            'kahve-roasting' => ['Kahve / Roasting', 'Yemek & İçecek'],

            // Seyahat & Gezi
            'sehir-turu' => ['Şehir turu', 'Seyahat & Gezi'],
            'kamp' => ['Kamp', 'Seyahat & Gezi'],
            'gezi' => ['Gezi / Trekking', 'Seyahat & Gezi'],
            'gece-yuruyusu' => ['Gece yürüyüşü', 'Seyahat & Gezi'],

            // Diğer (kullanıcı özel isim yazacak)
            'diger' => ['Diğer', 'Diğer'],
        ];

        foreach ($list as $slug => [$name, $category]) {
            Hobby::query()->updateOrCreate(
                ['slug' => $slug],
                ['name' => $name, 'category' => $category],
            );
        }
    }
}
