<?php

namespace Database\Seeders;

use App\Models\HeroImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class HeroImageSeeder extends Seeder
{
    public function run(): void
    {
        $imagePaths = [
            'desktop_image_path' => 'hero-lg.webp',
            'mobile_image_path' => 'hero-xs.webp',
        ];

        foreach ($imagePaths as $filename) {
            $contents = file_get_contents(resource_path('assets/'.$filename));
            Storage::put($filename, $contents);
        }

        DB::transaction(function(): void {
            HeroImage::create([
                'display_name' => 'First hero image',
                'desktop_image_path' => 'hero-lg.webp',
                'mobile_image_path' => 'hero-xs.webp',
                'heading' => 'Tárgyak, amelyek kiállják az idő próbáját',
                'subheading' => 'Letisztult ipari formatervezés a koncepciótól a sorozatgyártásig — felesleges díszítés nélkül.',
                'cta_buttons' => [
                    ['url' => 'https://google.com', 'text' => 'Kezdjük a tervezést', 'style' => 'primary'],
                    ['url' => 'https://google.com', 'text' => 'A stúdióról', 'style' => 'secondary'],
                ],
                'is_active' => true,
            ]);
        });
    }
}
