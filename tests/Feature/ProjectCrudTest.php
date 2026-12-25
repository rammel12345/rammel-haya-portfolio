<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ProjectCrudTest extends TestCase
{
    use RefreshDatabase;

    private const DATA = [
        'title' => 'Field Notes',
        'category' => 'Academic',
        'description' => 'A small example.',
    ];

    private function owner(): User
    {
        return User::factory()->create(['is_owner' => true]);
    }

    public function test_owner_crud_persists_and_is_reflected_after_public_refresh(): void
    {
        $this->actingAs($this->owner());
        $this->post('/admin/projects', self::DATA + ['slug' => 'forged', 'image_path' => 'private', 'technologies' => ['Vue']])->assertRedirect('/admin/projects');
        $project = Project::sole();
        $this->assertTrue($project->is_published);
        $this->assertNotSame('forged', $project->slug);
        $this->assertNull($project->image_path);
        $this->assertSame(['Vue'], $project->technologies);
        $this->get('/')->assertInertia(fn (Assert $page) => $page->where('projects.0.title', 'Field Notes'));
        $uri = '/admin/projects/'.$project->id;
        $this->put($uri, ['title' => "An owner's notes", 'is_featured' => true, 'is_published' => true, 'project_url' => 'https://example.org'] + self::DATA)->assertRedirect('/admin/projects');
        $this->assertSame($project->slug, $project->fresh()->slug);
        $this->get('/')->assertInertia(fn (Assert $page) => $page->where('projects.0.title', "An owner's notes")->where('projects.0.is_featured', true));
        $this->delete($uri)->assertRedirect('/admin/projects');
        $this->assertDatabaseCount('projects', 0);
        $this->get('/')->assertInertia(fn (Assert $page) => $page->has('projects', 0));
        $this->get('/projects/'.$project->slug)->assertNotFound();
    }

    public function test_guest_and_member_cannot_write_directly(): void
    {
        $project = Project::factory()->create();
        $path = '/admin/projects/'.$project->id;
        $this->post('/admin/projects', self::DATA)->assertRedirect('/login');
        $this->put($path, self::DATA)->assertRedirect('/login');
        $this->delete($path)->assertRedirect('/login');
        $this->actingAs(User::factory()->create());
        $this->post('/admin/projects', self::DATA)->assertForbidden();
        $this->put($path, self::DATA)->assertForbidden();
        $this->delete($path)->assertForbidden();
        $this->assertSame($project->title, Project::sole()->title);
    }

    public function test_invalid_creates_and_updates_make_no_changes(): void
    {
        $this->actingAs($this->owner());
        $this->post('/admin/projects', ['title' => ' '] + self::DATA)->assertSessionHasErrors('title');
        $this->post('/admin/projects', [
            'title' => str_repeat('x', 121), 'description' => '', 'category' => '', 'technologies' => ['', str_repeat('x', 41)],
            'project_url' => 'javascript:alert(1)', 'github_url' => 'https://a:b@example.org', 'is_published' => 'no', 'is_featured' => 2,
        ])->assertSessionHasErrors(['title', 'description', 'category', 'technologies.0', 'technologies.1', 'project_url', 'github_url', 'is_published', 'is_featured']);
        $this->post('/admin/projects', ['technologies' => 'Vue'] + self::DATA)->assertSessionHasErrors('technologies');
        $this->assertDatabaseCount('projects', 0);
        $project = Project::factory()->create(['is_published' => false]);
        $this->put('/admin/projects/'.$project->id, ['title' => null] + self::DATA)->assertSessionHasErrors(['title', 'is_published']);
        $this->assertSame($project->title, $project->fresh()->title);
        $this->assertFalse($project->fresh()->is_published);
    }

    public function test_private_image_validation_draft_authorization_replacement_and_cleanup(): void
    {
        Storage::fake('local');
        $this->actingAs($this->owner());
        foreach ([UploadedFile::fake()->create('bad.txt', 1, 'text/plain'), UploadedFile::fake()->image('large.jpg')->size(2049)] as $invalid) {
            $this->post('/admin/projects', ['image' => $invalid] + self::DATA)->assertSessionHasErrors('image');
        }
        $this->assertDatabaseCount('projects', 0);
        $this->post('/admin/projects', ['image' => UploadedFile::fake()->image('first.png'), 'is_published' => false] + self::DATA)->assertRedirect('/admin/projects');
        $project = Project::sole();
        $old = $project->image_path;
        Storage::disk('local')->assertExists($old);
        $this->get($project->image_url)->assertOk()->assertHeader('X-Content-Type-Options', 'nosniff');
        $owner = auth()->user();
        auth()->logout();
        $this->get($project->image_url)->assertNotFound();
        $this->get('/storage/'.$old)->assertNotFound();
        $this->actingAs(User::factory()->create())->get($project->image_url)->assertNotFound();
        $uri = '/admin/projects/'.$project->id;
        $this->actingAs($owner)->put($uri, ['image' => UploadedFile::fake()->image('second.jpg'), 'is_published' => true, 'is_featured' => false] + self::DATA)->assertRedirect('/admin/projects');
        Storage::disk('local')->assertMissing($old);
        $new = $project->fresh()->image_path;
        Storage::disk('local')->assertExists($new);
        auth()->logout();
        $this->get($project->image_url)->assertOk();
        $this->actingAs($owner)->delete($uri)->assertRedirect();
        Storage::disk('local')->assertMissing($new);
    }
}
