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

    public function test_画像つきの記事を書いて、見て、消せる(): void
    {
        Storage::fake();
        $this->actingAs(User::factory()->create());

        $this->post('/posts', ['title' => 'a', 'category' => 'b', 'content' => 'c', 'image' => UploadedFile::fake()->image('x.png')])
            ->assertRedirect('/posts');
        $post = Post::firstOrFail();
        Storage::assertExists($post->image_path);
        $this->assertStringEndsWith('.webp', $post->image_path);
        $this->assertSame('image/webp', Storage::mimeType($post->image_path));
        $this->get('/posts/'.$post->id)->assertOk()->assertSee('<img', false);

        $this->post('/posts/'.$post->id.'/delete')->assertRedirect('/posts');
        Storage::assertMissing($post->image_path);
    }

    public function test_公開中のブログでは、CloudFrontの住所で写真を出す(): void
    {
        config(['filesystems.default' => 's3', 'filesystems.disks.s3.region' => 'ap-northeast-1', 'filesystems.disks.s3.bucket' => 'x', 'filesystems.disks.s3.url' => 'https://example.cloudfront.net']);
        $post = Post::factory()->create();
        $post->image_path = 'posts/a.webp';
        $post->save();

        $this->get('/posts')->assertOk()->assertSee('https://example.cloudfront.net/posts/a.webp');
    }

    public function test_画像なしでも書ける(): void
    {
        $this->actingAs(User::factory()->create());
        $this->post('/posts', ['title' => 'a', 'category' => 'b', 'content' => 'c'])->assertRedirect('/posts');
        $this->get('/posts/'.Post::firstOrFail()->id)->assertOk()->assertDontSee('<img', false);
    }

    public function test_画像でないファイルは断る(): void
    {
        $this->actingAs(User::factory()->create());
        $this->post('/posts', ['title' => 'a', 'category' => 'b', 'content' => 'c', 'image' => UploadedFile::fake()->create('x.pdf', 10)])
            ->assertSessionHasErrors('image');
        $this->assertSame(0, Post::count());
    }
}
