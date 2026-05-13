<?php

namespace App\Services;

use App\Models\Post;
class PostService
{
    public function getAllPosts()
    {
        return Post::paginate(2);
    }

    public function getPostById($id)
    {
        return Post::findOrFail($id);
    }
    public function createPost(array $data)
    {
        try {
            $post = Post::create($data);
            return $post;
        } catch (\Exception $exception) {
            throw $exception;
        }
    }

    public function updatePost(Post $post, array $data)
    {
        $post->update($data);
        return $post;
    }
    public function deletePost(int $id)
    {
        $post = $this->getPostById($id);
        $post->delete();
    }
}
