<?php

namespace App\Http\Controllers;

use App\Repositories\PostRepository;
use App\Services\PostService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    // 倉庫番と段取り係をください(DI)
    public function __construct(
        private PostRepository $postRepository,
        private PostService $postService
    ) {
    }

    public function index(Request $request)
    {
        // さがす言葉と並び順を、住所(?q=…&sort=…)から受け取る
        $search = is_string($request->query("q")) ? trim($request->query("q")) : "";
        $sort = $request->query("sort") === "popular" ? "popular" : "new";
        $category = is_string($request->query("category")) ? trim($request->query("category")) : "";

        $posts = $this->postRepository->getAll($search, $sort, $category);

        // 人気の記事と、それを出すのにかかった時間(ミリ秒)。さがしている間は出さない
        $showTop = $search === "" && $category === "" && $sort === "new";
        $start = microtime(true);
        $topPosts = $showTop ? $this->postRepository->getTopPosts() : [];
        $topTime = round((microtime(true) - $start) * 1000, 1);

        return view("posts.index", ["posts" => $posts, "search" => $search, "sort" => $sort, "category" => $category, "topPosts" => $topPosts, "topTime" => $topTime]);
    }

    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validatePost($request);
        $request->validate([
            'image' => 'nullable|image|max:5120',
        ], [
            'image.image' => '画像は JPG か PNG を選んでください',
            'image.max' => '画像は 5MB までにしてください',
            'image.uploaded' => '画像を受け取れませんでした。5MB までの画像を選んでください',
        ]);
        $validated['user_id'] = auth()->id();
        $post = $this->postService->createPost($validated, $request->file('image'));
        $redirect = redirect('/posts');
        if (! $post->image_path) {
            return $redirect;
        }
        // 写真が何 KB から何 KB になったかを、画面に出す
        $before = number_format($request->file('image')->getSize() / 1024);
        $after = number_format(Storage::size($post->image_path) / 1024);
        return $redirect->with('success', "📷 写真の重さ:{$before} KB → {$after} KB");
    }

    public function show($id)
    {
        $post = $this->postRepository->findById($id);
        $comments = $this->postRepository->getComments($post->id);
        return view('posts.show', ['post' => $post, 'comments' => $comments]);
    }

    public function edit($id)
    {
        $post = $this->postRepository->findById($id);
        Gate::authorize('update', $post);
        return view('posts.edit', ['post' => $post]);
    }

    public function update(Request $request, $id)
    {
        $post = $this->postRepository->findById($id);
        Gate::authorize('update', $post);
        $validated = $this->validatePost($request);
        $this->postService->updatePost($post, $validated);
        return redirect('/posts/' . $post->id);
    }

    public function destroy($id)
    {
        $post = $this->postRepository->findById($id);
        Gate::authorize('delete', $post);
        $this->postService->deletePost($post);
        return redirect('/posts');
    }

    // 入力チェック(store と update で同じなので1か所にまとめた)
    private function validatePost(Request $request)
    {
        return $request->validate([
            'title' => 'required|max:255',
            'category' => 'required|max:50',
            'content' => 'required',
        ], [
            'title.required' => 'タイトルを入れてください',
            'category.required' => 'カテゴリーを入れてください',
            'content.required' => '本文を入れてください',
        ]);
    }
}
