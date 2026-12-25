<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class PortfolioTest extends TestCase
{
    use RefreshDatabase;

    public function test_bundled_screenshots_follow_publication_status(): void
    {
        $this->seed();
        foreach (['stream', 'disaster-connect'] as $slug) {
            $project = Project::where('slug', $slug)->sole();
            $this->get($project->image_url)->assertOk()->assertHeader('Content-Type', 'image/png');
            $project->update(['is_published' => false]);
            $this->get($project->image_url)->assertNotFound();
        }
    }

    public function test_latest_saved_published_records_and_details_are_public(): void
    {
        $older = Project::factory()->create();
        $recent = Project::factory()->create();
        $draft = Project::factory()->create(['is_published' => false]);
        $this->get('/')->assertOk()->assertInertia(fn (Assert $page) => $page->component('Welcome')->has('projects', 2)->where('projects.0.title', $recent->title)->where('projects.1.id', $older->id)->missing('projects.0.image_path'));
        $this->get('/projects/'.$recent->slug)->assertOk();
        $this->get('/projects/'.$draft->slug)->assertNotFound();
        $this->get('/projects/'.$draft->slug.'/image')->assertNotFound();
    }

    public function test_management_lists_drafts_for_the_owner_only(): void
    {
        $draft = Project::factory()->create(['is_published' => false]);
        $this->get('/admin/projects')->assertRedirect('/login');
        $this->actingAs(User::factory()->create())->get('/admin/projects')->assertForbidden();
        $this->actingAs(User::factory()->create(['is_owner' => true]))->get('/admin/projects')->assertInertia(fn (Assert $page) => $page->component('ManageProjects')->where('projects.0.id', $draft->id));
    }
}
