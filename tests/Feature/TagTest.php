<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TagTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_create_a_tag(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/tags', [
            'name' => 'Testing Tag',
        ]);

        $response->assertRedirect('/tags');

        $this->assertDatabaseHas('tags', [
            'name' => 'Testing Tag',
        ]);
    }

    public function test_duplicate_tag_names_are_rejected(): void
    {
        $user = User::factory()->create();

        Tag::create([
            'name' => 'Development',
        ]);

        $response = $this->actingAs($user)->post('/tags', [
            'name' => 'Development',
        ]);

        $response->assertSessionHasErrors('name');
    }
}