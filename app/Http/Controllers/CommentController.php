<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{

    public function store(Request $request) 
    {
        $formFields = $request->validate([
            'post_id' => 'required',
            'comment' => 'required|max:255']
        );
        $post_id = $formFields['post_id'];
        $formFields['user_id'] = auth()->id();
        Comment::create($formFields);
        return redirect('/posts/'.$post_id)->with('message', 'Comment created successfully');
    }

    public function destroy(Request $request)
    {
        $comment_id = $request->input('comment_id');        
        $isOwner = Comment::where('id', $comment_id)
                      ->where('user_id', auth()->id())
                      ->exists();
        if(!$isOwner) {
            abort(403, 'You do not have permission to delete this comment.');
        }
        Comment::find($comment_id)?->delete();
        return redirect()->back()->with('message', 'Comment deleted successfully');        
    }

}
