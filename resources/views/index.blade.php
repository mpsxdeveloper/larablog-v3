@extends('layouts.base')
@section('content')
    @include('components.header')
    <x-flash-message />
    <div class="row mt-3">
        <div class="col-12">            
            <form method="get" action="{{url('/posts/search')}}">                
                <div class="input-group mb-3">
                    <input type="text" class="form-control" name="query" 
                        placeholder="Search for game reviews" aria-label="Search for game reviews">
                        <button class="btn btn-primary" type="submit">
                            <i class="bi bi-search"></i> Search
                        </button>
                </div>
            </form>
        </div>
        @if($posts->count() > 0)
            <div class="col-8">
                @if($posts->isNotEmpty())
                    <x-card :post="$posts[0]" />
                @endif
                @if($posts->isNotEmpty() && $posts->count() > 1)
                    <x-card :post="$posts[1]" />
                @endif
            </div>
            <div class="col-4 d-flex flex-column">
                @if($posts->isNotEmpty() && $posts->count() > 2)
                    <x-card :post="$posts[2]" />
                @endif
                @if($posts->isNotEmpty() && $posts->count() > 3)
                    <x-card :post="$posts[3]" />
                @endif
                @if($posts->isNotEmpty() && $posts->count() > 4)
                    <x-card :post="$posts[4]" />
                @endif
            </div>
        @else
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle-fill"></i> There are no published posts yet, or your search returned no results.
            </div>
        @endif
    </div>
@endsection