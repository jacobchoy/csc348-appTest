<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PostImageTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_post_can_be_created_with_an_image(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $this->actingAs($user)->post('/posts', [
            'content' => 'View from my window',
            'category' => 'general',
            'image' => UploadedFile::fake()->image('clouds.jpg'),
        ])->assertRedirect('/');

        $post = Post::first();
        $this->assertNotNull($post->image_path);
        Storage::disk('public')->assertExists($post->image_path);

        $this->actingAs($user)
            ->get('/')
            ->assertSee('storage/'.$post->image_path)
            ->assertSee('Image posted by '.$user->name);
    }

    public function test_an_image_can_be_added_when_editing(): void
    {
        Storage::fake('public');
        $post = Post::factory()->create();

        $this->actingAs($post->user)->put("/posts/{$post->id}", [
            'content' => 'Now with a photo',
            'category' => 'general',
            'image' => UploadedFile::fake()->image('meal.png'),
        ])->assertRedirect('/');

        Storage::disk('public')->assertExists($post->fresh()->image_path);
    }

    public function test_upload_must_be_an_image(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $this->actingAs($user)->post('/posts', [
            'content' => 'Not a picture',
            'category' => 'general',
            'image' => UploadedFile::fake()->create('notes.pdf', 100, 'application/pdf'),
        ])->assertSessionHasErrors('image');

        $this->assertDatabaseCount('posts', 0);
    }

    public function test_image_cannot_be_bigger_than_2mb(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $this->actingAs($user)->post('/posts', [
            'content' => 'Huge photo',
            'category' => 'general',
            'image' => UploadedFile::fake()->image('big.jpg')->size(3000),
        ])->assertSessionHasErrors('image');

        $this->assertDatabaseCount('posts', 0);
    }
}
