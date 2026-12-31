<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PostResource;
use App\Models\User;
use App\Repositories\PostRepository;
use App\Services\PostService;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function __construct(
        private PostService $postService,
        private PostRepository $postRepository
    ) {
    }

    // 記事の一覧を、渡す物リストどおりに渡す
    public function index()
    {
        $posts = $this->postRepository->getAll();
        return PostResource::collection($posts);
    }

    // 記事を1件だけ渡す
    public function show(int $id)
    {
        $post = $this->postRepository->findById($id);
        return new PostResource($post);
    }

    // 新しい記事を受け取って、倉庫に入れる
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'   => 'required|max:200',
            'content' => 'required',
        ]);

        // 今週の API はログインなし。テスト用ユーザーの投稿として保存する
        $validated['user_id'] = User::where('email', 'test@example.com')->firstOrFail()->id;
        // 分類は受け取らないので、「未分類」にする
        $validated['category'] = '未分類';

        $post = $this->postService->createPost($validated);
        return new PostResource($post);
    }
}
