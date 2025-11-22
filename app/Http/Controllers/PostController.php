<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class PostController extends Controller
{
    public function index(Request $request): JsonResponse {
        $order = $request->query('order', 'newer');

        $query = Post::with('author');

        //sort posts by creation date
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
        $post = Post::with('author')->findOrFail($id);

        return response()->json([
            'id' => $post->id,
            'title' => $post->title,
            'description' => $post->description,
            'content' => $post->content,
            'author_name' => $post->author->name,
            'author_email' => $post->author->email,
        ]);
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

        //notifications about a created post for all users
        $users = User::all();
        foreach ($users as $user) {
            Notification::create([
                'user_id' => $user->id,
                'post_id' => $post->id,
                'message' => "Пользователь {$post->author->name} публиковал новый пост '$post->title'"
            ]);
        }

        return response()->json([
            'message' => 'Post created successfully',
            'post' => $post
        ], 201);
    }
}
