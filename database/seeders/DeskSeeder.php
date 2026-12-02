<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\DharmaClass::query()->updateOrCreate(
            ['class_name' => 'Class 1'],
            [
                'class_name' => 'Class 1',
                'text_name' => 'Text 1',
                'teacher_name' => 'Teacher 1',
                'taught_on' => '2026-12-02',
                'overnight_question' => 'Overnight question 1',
                'ready' => true,
                'plan' => 'Notes for plan on record 1.'
            ]
        );
        \App\Models\DharmaClass::query()->updateOrCreate(
            ['class_name' => 'Class 2'],
            [
                'class_name' => 'Class 2',
                'text_name' => 'Text 2',
                'teacher_name' => 'Teacher 2',
                'taught_on' => '2026-12-03',
                'overnight_question' => 'Overnight question 2',
                'ready' => false,
                'plan' => 'Notes for plan on record 2.'
            ]
        );
        \App\Models\DharmaClass::query()->updateOrCreate(
            ['class_name' => 'Class 3'],
            [
                'class_name' => 'Class 3',
                'text_name' => 'Text 3',
                'teacher_name' => 'Teacher 3',
                'taught_on' => '2026-12-04',
                'overnight_question' => 'Overnight question 3',
                'ready' => true,
                'plan' => 'Notes for plan on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'sitter',
                'place_name' => 'Dharmalesson Center',
                'reach' => 'desk1@buddhist-education.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Buddhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'teacher',
                'place_name' => 'Dharmalesson Center',
                'reach' => 'desk2@buddhist-education.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Buddhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'novice',
                'place_name' => 'Dharmalesson Center',
                'reach' => 'desk3@buddhist-education.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Buddhism desk.',
            ]
        );
    }
}
