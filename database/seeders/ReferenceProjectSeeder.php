<?php

namespace Database\Seeders;

use App\Models\ReferenceProject;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class ReferenceProjectSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            [
                'title' => 'Acél kényelmi eszközök',
                'completed_at' => '2026-05-28',
                'image_path' => 'acel-kenyelmi-eszkozok.png',
            ],
            [
                'title' => 'Beltéri szerkezetek és térelválasztók',
                'completed_at' => '2026-05-14',
                'image_path' => 'belteri-szerkezetek-es-terelevalasztok.png',
            ],
            [
                'title' => 'Kültéri építészeti megoldások',
                'completed_at' => '2026-04-30',
                'image_path' => 'kulteri-epiteszeti-megoldasok.png',
            ],
            [
                'title' => 'Egyedi fémszerkezetek',
                'completed_at' => '2026-04-12',
                'image_path' => 'egyedi-femszerkezetek.png',
            ],
        ];

        foreach ($projects as $project) {
            $filename = $project['image_path'];
            $contents = file_get_contents(resource_path('assets/'.$filename));
            Storage::put($filename, $contents);
        }

        DB::transaction(function () use ($projects): void {
            foreach ($projects as $index => $project) {
                ReferenceProject::create([
                    'title' => $project['title'],
                    'image_path' => $project['image_path'],
                    'completed_at' => $project['completed_at'],
                    'is_active' => true,
                ]);
            }
        });
    }
}
