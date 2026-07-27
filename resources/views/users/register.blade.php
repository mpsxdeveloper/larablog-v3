@extends('layouts.base')
@section('content')   
    @include('components.header')
    <div class="container text-bg-light w-50 mt-3 p-3 rounded">
        <form method="post" action="/users/store" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <x-title>Register</x-title>
            <div class="mb-3">
                <input type="text" class="form-control" name="name" placeholder="Name" maxlength="50" value="{{old('name')}}">
                @error('name')
                    <div class="text-danger ms-3">{{$message}}</div>              
                @enderror
            </div>
            <div class="mb-3">
                <input type="text" class="form-control" name="email" placeholder="E-mail" maxlength="100" value="{{old('email')}}">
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
            <div class="mb-3">
                <input type="password" class="form-control" name="password" placeholder="Password" maxlength="100" value="{{old('password')}}">
                @error('password')
                    <div class="text-danger ms-3">{{$message}}</div>
                @enderror
            </div>
            <div class="mb-3">
                <input type="password" class="form-control" name="password_confirmation" placeholder="Confirm password" maxlength="100" value="{{old('password_confirmation')}}">
                @error('confirm_password')
                    <div class="text-danger ms-3">{{$message}}</div>
                @enderror
            </div>
            <div class="mb-3 text-end">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-person-plus-fill"></i> Register
                </button>
            </div>
        </form>        
    </div>
@endsection