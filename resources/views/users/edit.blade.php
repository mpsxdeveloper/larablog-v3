@extends('layouts.base')
@section('content')   
    @include('components.header')
    <div class="container text-bg-light w-50 mt-3 p-3 rounded">
        <form method="post" action="/users/update" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <x-title>Edit User</x-title>            
            <div class="mb-3">
                <input type="hidden" name="id" value="{{$user->id}}">
                <input type="text" class="form-control" name="name" placeholder="Name" maxlength="50" value="{{$user->name}}">
                @error('name')
                    <div class="text-danger ms-3">{{$message}}</div>
                @enderror
            </div>
            <div class="mb-3">
                <input type="text" class="form-control" name="email" placeholder="E-mail" maxlength="100" value="{{$user->email}}">
                @error('email')
                    <div class="text-danger ms-3">{{$message}}</div>
                @enderror
            </div>
            <div class="mb-3">                
                <input class="form-control" type="file" name="picture">
                @error('picture')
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