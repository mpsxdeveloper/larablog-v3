<div class="row mt-1 border rounded text-bg-light shadow p-3">
    <div class="col-6 d-flex flex-column align-items-center">
        <div class="fs-1">
            <a href="/"><i class="bi bi-controller"></i></a>
            <span class="fw-bold">LaraBlog</span>
        </div>        
        <div>
            <p class="fs-6 fst-italic">Reviews about games</p>
        </div>
    </div>
    <div class="col-6">
        @auth
            <div class="col-12 d-flex flex-column align-items-end gap-1">
                <div class="d-flex align-items-center gap-1">
                    <img src="{{Storage::url('users/images/'.auth()->user()->picture)}}" width="50" height="50" alt="{{\Illuminate\Support\Str::limit(auth()->user()->name, 20, '...')}} picture" class="rounded-circle">
                    <span class="fw-bold pe-5">
                        Welcome, {{\Illuminate\Support\Str::limit(auth()->user()->name, 25, '...')}}
                    </span>
                </div>
                <div class="d-flex align-items-center gap-5">
                    @if(auth()->user()->id == 1)
                        <a type="button" class="btn btn-sm btn-success" href="/posts/create">
                            <i class="bi bi-file-post-fill"></i> New post
                        </a>
                    @endif
                    <a type="button" href="/users/edit/{{auth()->user()->id}}" class="btn btn-sm btn-primary">
                        <i class="bi bi-gear-fill"></i> Settings
                    </a>
                    <form method="post" method="POST" action="/users/logout">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-danger">
                            <i class="bi bi-door-open-fill"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        @else
            <div class="col-12">
                <span class="fw-bold pe-5">Welcome, visitor</span>
                <a type="button" href="/users/login" class="btn btn-sm btn-primary w-25">
                    <i class="bi bi-lock-fill"></i> Login
                </a>
                <a button type="button" href="/users/register" class="btn btn-sm btn-success w-25">
                    <i class="bi bi-person-plus-fill"></i> Register
                </a>
            </div>
        @endauth
    </div>
</div>