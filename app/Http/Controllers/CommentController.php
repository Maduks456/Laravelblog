<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
          $validated = $request->validate([
            "author" => "required|max:255",
            "creation_time"=> 'required|date',
            "content" => "required|max:255",
            "post_id"=> 'required|numeric',
        ]);
        Comment::create([
            "author" => $validated["author"],
            "creation_time"=> $validated["creation_time"],
            "content" => $validated["content"],
            "post_id"=> $validated["post_id"]
        ]);
        return redirect("/posts/". $validated['post_id']);
    }
public function edit(Comment $comment)
    {
        return view('comment.edit', compact('comment'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Comment $comment)
    {
        $validated = $request->validate([
            "author" => "required|max:255",
            "creation_time"=> 'required|date',
            "content" => "required|max:255",
            "post_id"=> 'required|numeric',
        ]);
        $comment->author = $validated["author"];
        $comment->creation_time = $validated["creation_time"];
        $comment->content = $validated["content"];
        $comment->post_id = $validated["post_id"];
        $comment->save();
        return redirect("/posts/") . $comment->post_id;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Comment $comment)
    {
        $comment->delete();
        return redirect('/posts');
    }
}
