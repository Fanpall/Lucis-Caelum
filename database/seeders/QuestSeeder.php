<?php

namespace Database\Seeders;

use App\Models\Quest;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class QuestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $quests = [
            [
                'title' => 'Kalahkan Goblin Hijau',
                'description' => 'Kunjungi gua di utara dan kalahkan 5 ekor Goblin Hijau. Mereka biasanya berkumpul di depan sarang mereka.',
                'reward' => '500 Gold + 100 Exp',
                'status' => 'active'
            ],
            [
                'title' => 'Cari Harta Karun Tersembunyi',
                'description' => 'Temukan harta karun yang terburai di hutan belantara. Gunakan peta yang diberikan untuk menemukan lokasinya.',
                'reward' => '1000 Gold + Equipment Langka',
                'status' => 'active'
            ],
            [
                'title' => 'Selamatkan NPC yang Hilang',
                'description' => 'Seorang penduduk desa hilang di danau biru. Cari dia dan bawa kembali dengan selamat.',
                'reward' => '750 Gold + Buff Bersahabat',
                'status' => 'active'
            ],
            [
                'title' => 'Kumpulkan Bunga Ajaib',
                'description' => 'Kumpulkan 10 bunga ajaib dari pohon-pohon tua di hutan. Bunga ini hanya tumbuh pada bulan purnama.',
                'reward' => '800 Gold + Potion Langka',
                'status' => 'active'
            ],
            [
                'title' => 'Bunuh Boss Naga Besar',
                'description' => 'Tantang dan kalahkan Naga Merah yang menjaga puncak gunung. Quest ini untuk pemain tingkat lanjut!',
                'reward' => '5000 Gold + Legendary Sword',
                'status' => 'active'
            ],
            [
                'title' => 'Bantu Petani Lokal',
                'description' => 'Petani membutuhkan bantuan untuk memanen padinya. Kerjakan pekerjaan ini dengan baik dan cepat!',
                'reward' => '300 Gold + Seed Pack',
                'status' => 'active'
            ],
        ];

        foreach ($quests as $quest) {
            Quest::create($quest);
        }
    }
}
