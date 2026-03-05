<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class CommentAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_post_comment_without_auth_returns_401(): void
    {
        $project = Project::factory()->create();

        $response = $this->postJson("/api/projects/{$project->id}/comments", [
            'body' => 'Test comment',
        ]);

        $response->assertStatus(401);
    }
}
