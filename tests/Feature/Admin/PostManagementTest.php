<?php

namespace Tests\Feature\Admin;

use App\Enums\PostStatus;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PostManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('uploads');
    }

    public function test_admin_sees_every_post_and_users_only_their_own(): void
    {
        $user = User::factory()->create();
        Post::factory()->for($user)->create(['title' => 'Tulisan Milik Sendiri']);
        Post::factory()->create(['title' => 'Tulisan Orang Lain']);

        $this->actingAs(User::factory()->admin()->create())
            ->get(route('admin.posts.index'))
            ->assertOk()
            ->assertSee('Tulisan Milik Sendiri')
            ->assertSee('Tulisan Orang Lain');

        $this->actingAs($user)
            ->get(route('admin.posts.index'))
            ->assertOk()
            ->assertSee('Tulisan Milik Sendiri')
            ->assertDontSee('Tulisan Orang Lain');
    }

    public function test_user_can_create_a_post_with_a_featured_image(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('admin.posts.create'))->assertOk();

        $this->actingAs($user)
            ->post(route('admin.posts.store'), [
                'title' => 'Artikel Pertama Saya',
                'slug' => '',
                'excerpt' => 'Ringkas.',
                'content' => 'Isi artikel.',
                'status' => PostStatus::Published->value,
                'featured_image' => UploadedFile::fake()->image('sampul.jpg'),
            ])
            ->assertRedirect(route('admin.posts.index'))
            ->assertSessionHas('status', 'Artikel berhasil disimpan. Semoga ada yang baca.');

        $post = Post::query()->sole();
        $this->assertTrue($post->user()->is($user));
        $this->assertSame('artikel-pertama-saya', $post->slug);
        $this->assertSame(PostStatus::Published, $post->status);
        $this->assertStringStartsWith('posts/', $post->featured_image);
        Storage::disk('uploads')->assertExists($post->featured_image);
    }

    public function test_generated_slug_is_made_unique(): void
    {
        Post::factory()->create(['slug' => 'judul-kembar']);

        $this->actingAs(User::factory()->create())
            ->post(route('admin.posts.store'), [
                'title' => 'Judul Kembar',
                'content' => 'Isi.',
                'status' => PostStatus::Draft->value,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('posts', ['slug' => 'judul-kembar-2']);
    }

    public function test_post_validation_rejects_bad_input(): void
    {
        Post::factory()->create(['slug' => 'sudah-dipakai']);

        $this->actingAs(User::factory()->create())
            ->post(route('admin.posts.store'), [
                'title' => '',
                'slug' => 'sudah-dipakai',
                'content' => '',
                'status' => 'dihapus',
                'featured_image' => UploadedFile::fake()->create('virus.php', 10, 'application/x-php'),
            ])
            ->assertSessionHasErrors(['title', 'slug', 'content', 'status', 'featured_image']);

        $this->assertDatabaseCount('posts', 1);
    }

    public function test_updating_replaces_the_featured_image(): void
    {
        $user = User::factory()->create();
        $oldImage = UploadedFile::fake()->image('lama.jpg')->store('posts', 'uploads');
        $post = Post::factory()->for($user)->draft()->create(['featured_image' => $oldImage, 'slug' => 'slug-lama']);

        $this->actingAs($user)->get(route('admin.posts.edit', $post))->assertOk();

        $this->actingAs($user)
            ->put(route('admin.posts.update', $post), [
                'title' => 'Judul Baru',
                'slug' => 'slug-lama',
                'content' => 'Isi baru.',
                'status' => PostStatus::Published->value,
                'featured_image' => UploadedFile::fake()->image('baru.png'),
            ])
            ->assertRedirect(route('admin.posts.index'));

        $post->refresh();
        $this->assertSame('Judul Baru', $post->title);
        $this->assertSame('slug-lama', $post->slug);
        $this->assertSame(PostStatus::Published, $post->status);
        Storage::disk('uploads')->assertMissing($oldImage);
        Storage::disk('uploads')->assertExists($post->featured_image);
    }

    public function test_featured_image_can_be_removed(): void
    {
        $user = User::factory()->create();
        $image = UploadedFile::fake()->image('lama.jpg')->store('posts', 'uploads');
        $post = Post::factory()->for($user)->create(['featured_image' => $image]);

        $this->actingAs($user)
            ->put(route('admin.posts.update', $post), [
                'title' => $post->title,
                'content' => $post->content,
                'status' => PostStatus::Published->value,
                'remove_featured_image' => '1',
            ])
            ->assertRedirect();

        $this->assertNull($post->refresh()->featured_image);
        Storage::disk('uploads')->assertMissing($image);
    }

    public function test_deleting_a_post_removes_its_image(): void
    {
        $user = User::factory()->create();
        $image = UploadedFile::fake()->image('sampul.jpg')->store('posts', 'uploads');
        $post = Post::factory()->for($user)->create(['featured_image' => $image]);

        $this->actingAs($user)
            ->delete(route('admin.posts.destroy', $post))
            ->assertRedirect(route('admin.posts.index'))
            ->assertSessionHas('status');

        $this->assertModelMissing($post);
        Storage::disk('uploads')->assertMissing($image);
    }

    public function test_users_cannot_touch_posts_of_others(): void
    {
        $post = Post::factory()->create(['title' => 'Bukan Punyamu']);
        $intruder = User::factory()->create();

        $this->actingAs($intruder)->get(route('admin.posts.edit', $post))->assertForbidden();
        $this->actingAs($intruder)->put(route('admin.posts.update', $post), [
            'title' => 'Dibajak',
            'content' => 'Isi.',
            'status' => PostStatus::Draft->value,
        ])->assertForbidden();
        $this->actingAs($intruder)->delete(route('admin.posts.destroy', $post))->assertForbidden();

        $this->assertSame('Bukan Punyamu', $post->refresh()->title);
    }

    public function test_admin_can_edit_posts_of_others(): void
    {
        $post = Post::factory()->create();

        $this->actingAs(User::factory()->admin()->create())
            ->put(route('admin.posts.update', $post), [
                'title' => 'Diedit Admin',
                'content' => 'Isi.',
                'status' => PostStatus::Draft->value,
            ])
            ->assertRedirect(route('admin.posts.index'));

        $this->assertSame('Diedit Admin', $post->refresh()->title);
    }
}
