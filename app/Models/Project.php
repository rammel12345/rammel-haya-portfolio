<?php

namespace App\Models;

use Database\Factories\ProjectFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

#[Fillable(['title', 'description', 'category', 'project_url', 'github_url', 'technologies', 'is_featured', 'is_published'])]
#[Hidden(['image_path'])]
class Project extends Model
{
    /** @use HasFactory<ProjectFactory> */
    use HasFactory;

    /** @var list<string> */
    protected $appends = ['image_url', 'image_caption'];

    protected static function booted(): void
    {
        static::creating(function (Project $project) {
            $project->slug ??= (substr(Str::slug($project->title), 0, 140) ?: 'project').'-'.Str::lower(Str::random(10));
        });
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['technologies' => 'array', 'is_published' => 'boolean', 'is_featured' => 'boolean'];
    }

    public function getImageCaptionAttribute(): ?string
    {
        return match ($this->image_path) {
            'screenshots/stream.png' => 'STREAM Tech landing page with a preview of camera-guided exercises.',
            'screenshots/disaster-connect.png' => 'Disaster Connect sign-in screen with a choice of user portals.',
            default => null,
        };
    }

    public function getImageUrlAttribute(): ?string
    {
        if ($this->image_path === 'original') {
            return '/portfolio-original.png';
        }

        return $this->image_path ? route('project.image', $this->slug, false) : null;
    }
}
