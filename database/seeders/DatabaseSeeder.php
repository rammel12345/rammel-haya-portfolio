<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $records = [
            ['database-design', 'Database Management Project', 'Academic concept', 'A database design concept for storing and organizing information with SQL.', ['SQL', 'Database design']],
            ['student-information', 'Student Information System', 'Academic concept', 'A concept for organizing student information and academic records in one place.', ['HTML', 'CSS', 'Java']],
            ['personal-portfolio', 'Personal Portfolio Website', 'Web development', 'My original portfolio brought my profile, skills and class projects together in a responsive, single-page site.', ['HTML', 'CSS']],
            ['disaster-connect', 'Disaster Connect', 'Disaster management', 'An AI-assisted disaster management system.', ['AI']],
            ['stream', 'STREAM', 'Digital health', 'AI-assisted telerehabilitation for people recovering from a stroke.', ['AI']],
        ];
        foreach ($records as [$slug,$title,$category,$description,$technologies]) {
            Project::firstOrCreate(['slug' => $slug], [
                ...compact('title', 'category', 'description', 'technologies'),
                'is_featured' => in_array($slug, ['stream', 'disaster-connect'], true),
                'image_path' => $slug === 'personal-portfolio' ? 'original' : null,
            ]);
        }
    }
}
