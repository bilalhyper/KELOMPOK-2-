<?php

namespace Database\Seeders;

use App\Models\Video;
use Illuminate\Database\Seeder;

class VideoSeeder extends Seeder
{
    public function run(): void
    {
        $videos = [
            [
                'title' => 'Bromo Midnight Expedition 2024',
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'description' => 'Penjelajahan ekstrem menembus kabut Bromo di tengah malam.',
                'is_featured' => true,
                'is_highlight' => true,
                'order' => 1,
            ],
            [
                'title' => 'Tumpak Sewu Waterfall Jump',
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'description' => 'Keseruan melompat di air terjun terindah di Jawa Timur.',
                'is_featured' => false,
                'is_highlight' => true,
                'order' => 2,
            ],
            [
                'title' => 'Jeep Offroad Experience',
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'description' => 'Adrenalin memuncak dengan Jeep di medan berlumpur.',
                'is_featured' => false,
                'is_highlight' => true,
                'order' => 3,
            ],
        ];

        foreach ($videos as $video) {
            Video::updateOrCreate(['title' => $video['title']], $video);
        }
    }
}
