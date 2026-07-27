@extends('layouts.base')
@section('content')   
    @include('components.header')
    <div class="container text-bg-light w-50 mt-3 p-3 rounded">
        <form method="post" action="/users/authenticate">
            @csrf
            <x-title>Login</x-title>
            <div class="mb-3">
                <input type="text" class="form-control" name="email" placeholder="E-mail" value="{{old('email')}}">
                @error('email')
                    <div class="text-danger ms-3">{{$message}}</div>              
                @enderror
            </div>
            <div class="mb-3">
                <input type="password" class="form-control" name="password" placeholder="Password">
                @error('password')
                    <div class="text-danger ms-3">{{$message}}</div>              
                @enderror
            </div>
            <div class="mb-3 text-end">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-shield-fill-check"></i> Login
                </button>
            </div>
        </form>
    </div>
@endsection