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
            ['disaster-connect', 'Disaster Connect', 'Disaster management', 'I developed Disaster Connect for incident reporting and evacuation monitoring in Butuan City. The web app combines AI-assisted hazard analysis, real-time evacuee tracking and GIS maps to help residents, barangay officials and disaster teams coordinate their response.', ['AI', 'GIS mapping']],
            ['stream', 'STREAM', 'Digital health', 'I co-founded STREAM Tech, the startup behind this AI-assisted stroke telerehabilitation platform. Patients follow guided exercises at home using an Android app. Therapists review their progress through a web dashboard.', ['AI', 'Android']],
        ];
        foreach ($records as [$slug,$title,$category,$description,$technologies]) {
            Project::firstOrCreate(['slug' => $slug], [
                ...compact('title', 'category', 'description', 'technologies'),
                'is_featured' => in_array($slug, ['stream', 'disaster-connect'], true),
                'image_path' => match ($slug) {
                    'personal-portfolio' => 'original',
                    'stream', 'disaster-connect' => 'screenshots/'.$slug.'.png',
                    default => null,
                },
            ]);
        }
    }
}
