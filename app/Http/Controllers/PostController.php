<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Like;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PostController extends Controller
{

    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request) 
    {
        $formFields = $request->validate([
            'title' => ['required', Rule::unique('posts', 'title')],
            'description' => 'required|max:3000',
            'image' => 'file|mimes:png,jpg,jpeg|max:2048|dimensions:min_width=800,min_height=600'
            ],[
                'image.dimensions' => 'The image must be at least 800x600 pixels.',            
            ]
        );

        $formFields['user_id'] = auth()->id();

        if($request->hasFile('image')) {
            $formFields['image'] = basename($request->file('image')->store('posts/images', 'public'));
        }

        Post::create($formFields);

        return redirect('/')->with('message', 'Post created successfully');
    }
    
    public function index()
    {
        $posts = Post::latest()->take(5)->get();        
        return view('index')->with('posts', $posts);
    }

    public function show($id)
    {
        $post = Post::find($id);
        if(!$post) {
            return view('404');
        }
        $comments = Comment::where('post_id', $post->id)
            ->with('user:id,name,picture')
            ->orderBy('created_at', 'desc')
            ->get();
        $hasLiked = Like::where('user_id', auth()->id())
            ->where('post_id', $post->id)
            ->where('liked', true)
            ->exists();
        return view('posts.show', compact('post', 'comments', 'hasLiked'));
    }

    public function like(Request $request)
    {
        $id = $request->post_id;        
        $post = Post::select('id')->where('id', $id)->first();
        if($post) {
            $like = Like::where('user_id', auth()->id())->where('post_id', $id)->first();
            if($like) {
                $like->liked = !$like->liked;
                $like->save();
                return redirect('/posts/'.$post->id);
            }
            else {
                $like = new Like();
                $like->user_id = auth()->id();
                $like->post_id = $id;                
                $like->save();
                return redirect('/posts/'.$post->id);
            }
        }
        else {
            return view('404');
        }
    }

    public function edit($id)
    {
        $post = Post::find($id);        
        if(!$post) {
            return view('404');
        }
        if($post->user_id !== auth()->id()) {
            abort(403, 'You do not have permission to edit this post.');
        }
        return view('posts.edit', compact('post'));
    }

    public function update(Request $request) 
    {
        $post = Post::where('id', $request->input('post_id'))->first();
        
        $formFields = $request->validate([
            'title' => ['required', Rule::unique('posts', 'title')->ignore($post->id)],
            'description' => 'required|max:3000',
            'image' => 'file|mimes:png,jpg,jpeg|max:2048|dimensions:min_width=800,min_height=600'
                ],[
                    'image.dimensions' => 'The image must be at least 800x600 pixels.',            
                ]
        );

        $formFields['user_id'] = auth()->id();

        if($request->hasFile('image')) {
            if($post->image && $post->image !== 'no-image.jpg') {
                Storage::disk('public')->delete("posts/images/{$post->image}");
            }
            $formFields['image'] = basename($request->file('image')->store('posts/images', 'public'));
        }

        $post->update($formFields);

        return redirect('/')->with('message', 'Post updated successfully');
    }

    public function destroy(Request $request)
    {
        $post_id = $request->post_id_delete;
        $post = Post::find($post_id);
        if(!$post) {
            return view('404');
        }
        if($post->user_id !== auth()->id()) {
            abort(403, 'You do not have permission to delete this post.');
        }
        if($post->image && $post->image !== 'no-image.jpg') {
            Storage::disk('public')->delete("posts/images/{$post->image}");
        }
        $post->delete();
        return redirect('/')->with('message', 'Post deleted successfully');
    }

    public function search(Request $request)
    {
        $query = $request->input('query');
        $posts = Post::where('title', 'like', '%' . $query .'%')->take(5)->get();
        return view('index', compact('posts'));
    }

}
