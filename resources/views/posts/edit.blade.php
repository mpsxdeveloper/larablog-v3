@extends('layouts.base')
@section('content')
@include('components.header')
    <div class="container mt-3 mb-3 d-flex align-items-center justify-content-center">
        <form method="post" class="w-75 text-bg-light mt-3 p-3 rounded" action="/posts/update" enctype="multipart/form-data">
            @csrf
            @method('PATCH')
            <x-title>Edit Post</x-title>
            <div class="mb-3">
                <input type="hidden" name="post_id" value="{{$post->id}}">
                <input type="text" class="form-control" name="title" placeholder="Title" maxlength="50" value="{{$post->title}}">
                @error('title')
                    <div class="text-danger ms-3">{{$message}}</div>
                @enderror
            </div>
            <div class="mb-3">
                <textarea class="form-control" name="description" placeholder="Description" 
                    rows="5" maxlength="3000">{{$post->description}}</textarea>
                @error('description')
                    <div class="text-danger ms-3">{{$message}}</div>
                @enderror
            </div>
            <div class="mb-3">
                <img height="100" src="{{Storage::url('posts/images/'.$post->image)}}" alt="{{$post->title}} image">
            </div>
            <div class="mb-3">
                <input class="form-control" type="file" name="image">
                @error('image')
                    <div class="text-danger ms-3">{{$message}}</div>
                @enderror
            </div>
            <div class="mb-3 text-end">                
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-pencil-square"></i> Edit
                </button>
            </div>
        </form>
    </div>
@endsection