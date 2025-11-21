<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Psy\Util\Str;

class PostController extends Controller
{
    public function index(Request $request): JsonResponse {
        $order = $request->query('order', 'newer');

        $query = Post::with('author');

        if ($order === 'oldest') {
            $query->orderBy('created_at', 'asc');
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $posts = $query->paginate(15);

        $data = $posts->through(fn($post) => [
            'id' => $post->id,
            'title' => $post->title,
            'description' => $post->description,
            'author' => $post->author->name,
        ]);

        return response()->json($data);
    }

    public function show($id) : JsonResponse
    {

        try {
            $post = Post::with('author')->findOrFail($id);

            return response()->json([
                'id' => $post->id,
                'title' => $post->title,
                'description' => $post->description,
                'content' => $post->content,
                'author_name' => $post->author->name,
                'author_email' => $post->author->email,
            ]);
        } catch (ModelNotFoundException $e) {
            return response()->json(['error' => 'Post not found'], 404);
        }

    }

    public function store(Request $request) : JsonResponse
    {
        $validated = $request->validate([
            'author_id' => 'required|exists:users,id',
            'title' => 'required|max:100',
            'description' => 'required|max:255',
            'content' => 'required',
        ]);

        $post = Post::create($validated);

        return response()->json([
            'message' => 'Post created successfully',
            'post' => $post
        ], 201);
    }
}
