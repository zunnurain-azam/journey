<?php

namespace App\Services;

use App\Models\Post;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;

class PostService
{
    /**
     * Create a new post
     */
    public function create(array $data, UploadedFile $image = null): Post
    {
        $post = Post::create($data);

        if ($image) {
            $this->uploadImage($post, $image);
        }

        return $post;
    }

    /**
     * Update an existing post
     */
    public function update(Post $post, array $data, UploadedFile $image = null): Post
    {
        $post->update($data);

        if ($image) {
            $this->uploadImage($post, $image);
        }

        return $post;
    }

    /**
     * Delete a post and its image
     */
    public function delete(Post $post): bool
    {
        // Optional ownership check
        // if ($post->user_id !== Auth::id()) {
        //     throw new \Exception('Unauthorized');
        // }

        if ($post->image && file_exists(public_path('img/' . $post->image))) {
            unlink(public_path('img/' . $post->image));
        }

        return $post->delete();
    }

    /**
     * Handle image upload and name generation
     */
    protected function uploadImage(Post $post, UploadedFile $image): void
    {
        $imageName = time() . '.' . $image->getClientOriginalExtension();
        $image->move(public_path('img'), $imageName);

        // If replacing old image, delete it
        if ($post->image && file_exists(public_path('img/' . $post->image))) {
            unlink(public_path('img/' . $post->image));
        }

        $post->image = $imageName;
        $post->saveQuietly(); // save without firing events again
    }
}