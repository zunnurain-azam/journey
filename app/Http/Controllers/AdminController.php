<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Services\PostService;
use App\Http\Requests\Post\StorePostRequest;
use App\Http\Requests\Post\UpdatePostRequest;

class AdminController extends Controller
{
    protected $postService;

    public function __construct(PostService $postService)
    {
        $this->postService = $postService;
    }
    public function dashboard()
{
    return view('admin.dashboard');
}

    public function addpost()
    {
        return view('admin.blogs.add_post');
    }

    public function createpost(StorePostRequest $request)
    {
        $this->postService->create(
            $request->validated(),
            $request->file('image')
        );

        return redirect()->route('admin.posts.create')
                         ->with('status', 'Post created successfully!');
    }

    public function allpost()
    {
        $posts = Post::orderBy('created_at', 'desc')->get();
        return view('admin.blogs.allpost', compact('posts'));
    }

    public function edit(Post $post)
    {
        return view('admin.blogs.updatepost', compact('post'));
    }

    public function update(UpdatePostRequest $request, Post $post)
    {
        $this->postService->update(
            $post,
            $request->validated(),
            $request->file('image')
        );

        return redirect()->route('admin.posts.index')
                         ->with('status', 'Post updated successfully!');
    }

    public function destroy(Post $post)
    {
        $this->postService->delete($post);

        return redirect()->route('admin.posts.index')
                         ->with('status', 'Post deleted successfully!');
    }

    public function destination()
{
    return view('destination'); // ya jo bhi view aap dikhana chahte ho
}
}