<?php

namespace Tests\Feature;

use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PostPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_published_post_is_shown_and_counts_the_view(): void
    {
        $post = Post::factory()->create([
            'title' => 'Judul Artikel Lucu',
            'content' => "## Subjudul\n\nIsi **tebal**.",
            'views_count' => 5,
        ]);
        $updatedAt = $post->updated_at;

        $this->get(route('posts.show', $post))
            ->assertOk()
            ->assertSee('Judul Artikel Lucu')
            ->assertSee('<h2>Subjudul</h2>', false)
            ->assertSee('<strong>tebal</strong>', false);

        $post->refresh();
        $this->assertSame(6, $post->views_count);
        $this->assertTrue($post->updated_at->equalTo($updatedAt));
    }

    public function test_draft_post_is_not_found(): void
    {
        $post = Post::factory()->draft()->create();

        $this->get(route('posts.show', $post))->assertNotFound();
        $this->assertSame(0, $post->refresh()->views_count);
    }

    public function test_raw_html_in_content_is_stripped(): void
    {
        $post = Post::factory()->create([
            'content' => "Halo <script>alert('xss')</script>\n\n[klik](javascript:alert(1))",
        ]);

        $this->get(route('posts.show', $post))
            ->assertOk()
            ->assertDontSee("<script>alert('xss')</script>", false)
            ->assertDontSee('href="javascript:', false);
    }
}
