<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\SilaCheck::query()->updateOrCreate(
            ['training_name' => 'Training 1'],
            [
                'training_name' => 'Training 1',
                'checked_on' => '2026-12-02',
                'kept' => true,
                'precept' => 'harm',
                'streak' => 3,
                'broke' => true,
                'note' => 'Notes for note on record 1.'
            ]
        );
        \App\Models\SilaCheck::query()->updateOrCreate(
            ['training_name' => 'Training 2'],
            [
                'training_name' => 'Training 2',
                'checked_on' => '2026-12-03',
                'kept' => false,
                'precept' => 'taking',
                'streak' => 7,
                'broke' => false,
                'note' => 'Notes for note on record 2.'
            ]
        );
        \App\Models\SilaCheck::query()->updateOrCreate(
            ['training_name' => 'Training 3'],
            [
                'training_name' => 'Training 3',
                'checked_on' => '2026-12-04',
                'kept' => true,
                'precept' => 'speech',
                'streak' => 11,
                'broke' => true,
                'note' => 'Notes for note on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'sitter',
                'place_name' => 'Silahabit Center',
                'reach' => 'desk1@buddhist-habit-tracker.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Buddhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'teacher',
                'place_name' => 'Silahabit Center',
                'reach' => 'desk2@buddhist-habit-tracker.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Buddhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'novice',
                'place_name' => 'Silahabit Center',
                'reach' => 'desk3@buddhist-habit-tracker.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Buddhism desk.',
            ]
        );
    }
}
