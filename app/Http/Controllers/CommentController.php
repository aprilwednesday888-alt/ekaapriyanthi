<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function index()
    {
        return response()->json(Comment::latest()->get());
    }

    public function store(Request $request)
    {
        $comment = Comment::create([
            'name' => $request->input('name'),
            'text' => $request->input('text'),
        ]);

        return response()->json($comment, 201);
    }

    public function destroy($id)
    {
        $comment = Comment::find($id);
        if ($comment) {
            $comment->delete();
            return response()->json(['message' => 'Berhasil dihapus']);
        }
        return response()->json(['message' => 'Tidak ditemukan'], 404);
    }
}