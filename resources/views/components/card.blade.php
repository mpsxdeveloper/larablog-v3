<div class="card mb-3">
    <img src="{{Storage::url('posts/images/'.$post->image)}}" height="200" class="card-img-top" alt="{{$post->title}} image">
    <div class="card-body">
      <h5 class="card-title">
          <i class="bi bi-controller"></i> {{$post->title}}
      </h5>
      <p class="card-text">
          {{\Illuminate\Support\Str::limit($post->description, 300, '...')}}
      </p>
    </div>
    <a href="/posts/{{$post->id}}" class="card-link text-light text-decoration-none fs-5">    
        <div class="card-footer d-flex align-items-center justify-content-center gap-1 text-bg-primary">
            <i class="bi bi-book-half"></i> Read more
        </div>
    </a>
</div>