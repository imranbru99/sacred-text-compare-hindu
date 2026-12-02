<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\ShastraPair::query()->updateOrCreate(
            ['shloka_ref' => 'Shloka 1'],
            [
                'shloka_ref' => 'Shloka 1',
                'first_by' => 'First rendering 1',
                'second_by' => 'Second rendering 1',
                'compared_on' => '2026-12-02',
                'difference' => 'Difference 1',
                'teach' => true,
                'note' => 'Notes for note on record 1.'
            ]
        );
        \App\Models\ShastraPair::query()->updateOrCreate(
            ['shloka_ref' => 'Shloka 2'],
            [
                'shloka_ref' => 'Shloka 2',
                'first_by' => 'First rendering 2',
                'second_by' => 'Second rendering 2',
                'compared_on' => '2026-12-03',
                'difference' => 'Difference 2',
                'teach' => false,
                'note' => 'Notes for note on record 2.'
            ]
        );
        \App\Models\ShastraPair::query()->updateOrCreate(
            ['shloka_ref' => 'Shloka 3'],
            [
                'shloka_ref' => 'Shloka 3',
                'first_by' => 'First rendering 3',
                'second_by' => 'Second rendering 3',
                'compared_on' => '2026-12-04',
                'difference' => 'Difference 3',
                'teach' => true,
                'note' => 'Notes for note on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'family',
                'place_name' => 'Shastrapage Temple',
                'reach' => 'desk1@sacred-text-compare-hindu.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'priest',
                'place_name' => 'Shastrapage Temple',
                'reach' => 'desk2@sacred-text-compare-hindu.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'volunteer',
                'place_name' => 'Shastrapage Temple',
                'reach' => 'desk3@sacred-text-compare-hindu.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
    }
}
