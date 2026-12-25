<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class HostedTest extends TestCase
{
    use RefreshDatabase;

    public function test_setup_runs_only_once(): void
    {
        config(['hosting.email' => 'demo@example.test', 'hosting.hash' => bcrypt(bin2hex(random_bytes(24)))]);
        $this->artisan('portfolio:initialize')->assertSuccessful();
        Project::firstOrFail()->delete();
        $this->artisan('portfolio:initialize')->assertSuccessful();
        $this->assertDatabaseCount('projects', 4);
        $this->assertTrue(User::sole()->is_owner);
    }

    public function test_database_image_lifecycle(): void
    {
        config(['filesystems.database_images' => true]);
        $owner = User::factory()->create(['is_owner' => true]);
        $file = new UploadedFile(public_path('portfolio-original.png'), 'cover.png', 'image/png', null, true);
        $this->actingAs($owner)->post('/admin/projects', [
            'title' => 'Demo', 'category' => 'Web', 'description' => 'Example', 'image' => $file,
        ])->assertRedirect('/admin/projects');
        $project = Project::sole();
        $this->assertDatabaseCount('project_images', 1);
        auth()->logout();
        $this->assertSame($file->getContent(), $this->get($project->image_url)->assertOk()->streamedContent());
        $project->update(['is_published' => false]);
        $this->get($project->image_url)->assertNotFound();
        $this->actingAs($owner)->delete('/admin/projects/'.$project->id)->assertRedirect();
        $this->assertDatabaseCount('project_images', 0);
    }
}
