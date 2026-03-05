<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $csvPath = storage_path('app/links.csv');

        if (!file_exists($csvPath)) {
            return;
        }

        $handle = fopen($csvPath, 'r');
        if (!$handle) {
            return;
        }

        $header = fgetcsv($handle, 0, '|');

        while (($row = fgetcsv($handle, 0, '|')) !== false) {
            if (count($row) < 1) {
                continue;
            }

            $title = trim($row[0] ?? '');
            $url = trim($row[1] ?? '');

            if (empty($title)) {
                continue;
            }

            $slug = Str::slug($title);
            $base = $slug;
            $i = 1;
            while (Project::where('slug', $slug)->exists()) {
                $slug = $base . '-' . $i;
                $i++;
            }

            Project::updateOrCreate(
                ['title' => $title],
                [
                    'slug' => $slug,
                    'target_url' => $url ?: null,
                    'status' => $url ? 'Aktif' : 'Segera Hadir',
                ]
            );
        }

        fclose($handle);
    }
}
