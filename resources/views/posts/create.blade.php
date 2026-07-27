@extends('layouts.base')
@section('content')
@include('components.header')
    <div class="container mt-3 mb-3 d-flex align-items-center justify-content-center">
        <form method="post" class="w-75 text-bg-light mt-3 p-3 rounded" action="/posts/store" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <x-title>Create Post</x-title>
            <div class="mb-3">
                <input type="text" class="form-control" name="title" placeholder="Title" maxlength="50" value="{{old('title')}}">
                @error('title')
                    <div class="text-danger ms-3">{{$message}}</div>
                @enderror
            </div>
            <div class="mb-3">
                <textarea class="form-control" name="description" placeholder="Description" 
                    rows="5" maxlength="3000">{{old('description')}}</textarea>
                @error('description')
                    <div class="text-danger ms-3">{{$message}}</div>              
                @enderror
            </div>
            <div class="mb-3">
                <input class="form-control" type="file" name="image">
                @error('image')
                    <div class="text-danger ms-3">{{$message}}</div>              
                @enderror
            </div>
            <div class="mb-3 text-end">                
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-sd-card-fill"></i> Save
                </button>
            </div>
        </form>
    </div>
@endsection