<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\MalaSit::query()->updateOrCreate(
            ['mantra_name' => 'Mantra 1'],
            [
                'mantra_name' => 'Mantra 1',
                'sat_on' => '2026-12-02',
                'bead_count' => 3,
                'minutes' => 3,
                'broken' => true,
                'place_name' => 'Place 1',
                'note' => 'Notes for what broke it on record 1.'
            ]
        );
        \App\Models\MalaSit::query()->updateOrCreate(
            ['mantra_name' => 'Mantra 2'],
            [
                'mantra_name' => 'Mantra 2',
                'sat_on' => '2026-12-03',
                'bead_count' => 7,
                'minutes' => 7,
                'broken' => false,
                'place_name' => 'Place 2',
                'note' => 'Notes for what broke it on record 2.'
            ]
        );
        \App\Models\MalaSit::query()->updateOrCreate(
            ['mantra_name' => 'Mantra 3'],
            [
                'mantra_name' => 'Mantra 3',
                'sat_on' => '2026-12-04',
                'bead_count' => 11,
                'minutes' => 11,
                'broken' => true,
                'place_name' => 'Place 3',
                'note' => 'Notes for what broke it on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'family',
                'place_name' => 'Malabead Temple',
                'reach' => 'desk1@mantra-timer.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'priest',
                'place_name' => 'Malabead Temple',
                'reach' => 'desk2@mantra-timer.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'volunteer',
                'place_name' => 'Malabead Temple',
                'reach' => 'desk3@mantra-timer.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
    }
}
