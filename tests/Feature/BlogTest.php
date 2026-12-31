<?php

namespace Tests\Feature;

use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlogTest extends TestCase
{
    use RefreshDatabase;

    public function test_blog_index_and_search_work(): void
    {
        Post::create([
            'title' => 'Laravel Queue Setup',
            'slug' => 'laravel-queue-setup',
            'category' => 'Laravel',
            'excerpt' => 'Cara setup queue worker.',
            'content' => 'Gunakan supervisor untuk menjaga queue worker tetap hidup.',
            'is_published' => true,
            'published_at' => now(),
        ]);

        Post::create([
            'title' => 'Draft Rahasia',
            'slug' => 'draft-rahasia',
            'category' => 'Notes',
            'content' => 'Belum dipublish.',
            'is_published' => false,
        ]);

        $this->get('/blog')
            ->assertStatus(200)
            ->assertSee('Laravel Queue Setup')
            ->assertDontSee('Draft Rahasia');

        $this->get('/blog?q=Queue')
            ->assertStatus(200)
            ->assertSee('Laravel Queue Setup');

        $this->get('/blog/laravel-queue-setup')
            ->assertStatus(200)
            ->assertSee('Gunakan supervisor');

        $this->get('/blog/draft-rahasia')
            ->assertStatus(404);
    }
}
