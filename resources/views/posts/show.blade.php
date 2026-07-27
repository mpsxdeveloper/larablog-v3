@extends('layouts.base')
@section('content')
    @include('components.header')
    <x-flash-message />
    <div class="row mt-3 mb-3">
        <div class="col-12">
            @if ($post)
            <div class="card">
                <img src="{{Storage::url('posts/images/'.$post->image)}}" class="card-img-top" alt="{{$post->title}} image">
                <div class="card-body">
                  <h5 class="card-title fw-bold" id="text">
                      <i class="bi bi-controller"></i> {{$post->title}}
                  </h5>
                  <p class="card-text">{{$post->description}}</p>
                </div>                
                <div class="card-body d-flex align-items-center">
                    <form action="/posts/like" method="post">
                        @csrf
                        <input type="hidden" name="post_id" value="{{$post->id}}">
                        <button type="submit" class="fs-2 btn text-danger">
                            @if($hasLiked)
                                <i class="bi bi-heart-fill"></i>
                            @else
                                <i class="bi bi-heart"></i>
                            @endif
                            {{$post->totalLikes}}
                        </button>
                    </form>                    
                    <a href="#comments" class="fs-2 text-decoration-none">
                        <i class="bi bi-chat-right-text-fill"></i> {{$post->totalComments}}
                    </a>
                    @if(optional(auth()->user())->id === $post->user_id)
                        <a class="btn btn-primary btn-sm ms-5" href="/posts/{{$post->id}}/edit" data-bs-toggle="tooltip" data-bs-title="Edit post">
                            <i class="bi bi-pencil-square"></i>
                        </a>
                    @endif
                    @if(optional(auth()->user())->id === $post->user_id)                        
                        <form action="/posts/delete" method="POST">
                            @csrf
                            @method('DELETE')
                            <input type="hidden" name="post_id_delete" value="{{$post->id}}">
                            <button type="submit" class="btn btn-danger btn-sm ms-5" data-bs-toggle="tooltip" data-bs-title="Delete post">
                                <i class="bi bi-trash3-fill"></i>
                            </button>
                        </form>
                    @endif
                </div>
              </div>
            @endif
        </div>
        <div class="col-12 mt-3 mb-3">
            <form method="post" action="/comments/store" class="d-flex flex-column align-items-end">
                @csrf
                @method("PUT")
                <input type="hidden" name="post_id" value="{{$post->id}}">
                <textarea name="comment" class="form-control mb-2" rows="3" maxlength="200" required 
                    placeholder="Type your comment here"></textarea>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-sd-card-fill"></i> Save comment
                </button>
            </form>
        </div>
        @if($comments->count() > 0)
            <div class="col-12 mt-3 mb-3 p-3 bg-primary-subtle rounded" id="comments">
                <div class="fw-bold text-end mb-1 me-1">
                    {{$comments->count() }} {{$comments->count() === 1 ? 'comment' : 'comments'}}
                </div>
                @foreach($comments as $comment)
                    <div class="alert alert-info shadow">
                        <div class="d-flex gap-5">
                            <div class="d-flex flex-column align-items-center flex-shrink-0">
                                <small class="text-muted fst-italic">{{$comment->created_at->format('d/m/Y H:i')}}</small>
                                <img width="50" class="rounded-5" src="{{Storage::url('users/images/' . $comment->user->picture)}}" alt="{{\Illuminate\Support\Str::limit($comment->user->name, 15, '...')}} picture">
                                <strong>{{\Illuminate\Support\Str::limit($comment->user->name, 20, '...')}}</strong>
                            </div>
                            <div class="bg-warning-subtle flex-grow-1 p-3 rounded fw-bold text-break">
                                {{$comment->comment}}
                            </div>
                            @if(optional(auth()->user())->id === $comment->user->id)
                                <form method="POST" action="/comments/delete">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="comment_id" value="{{$comment->id}}">
                                    <button type="submit" class="btn btn-danger align-self-start" data-bs-toggle="tooltip" data-bs-title="Delete comment">
                                        <i class="bi bi-trash3-fill"></i>
                                    </button>
                                </form>
                            @endif
                        </div>                
                    </div>
                @endforeach
                <div class="col-12 d-flex justify-content-center">
                    <a href="#text">
                        <i class="bi bi-arrow-up-circle-fill fs-1 link" data-bs-toggle="tooltip" data-bs-title="Return to post"></i>    
                    </a>
                </div>
            </div>
        @else
            <div class="col-12">
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle-fill"></i> There are no comments yet
                </div>
            </div>
        @endif
    </div>
@endsection