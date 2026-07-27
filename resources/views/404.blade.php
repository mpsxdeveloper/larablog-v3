@extends('layouts.base')
@section('content')
    @include('components.header')
    <x-flash-message />
    <div class="row mt-3">
        <div class="12">
            <div class="border rounded bg-info-subtle p-3 d-flex flex-column align-items-center">
                <i class="bi bi-question-circle-fill fs-1"></i>
                <p class="fs-3">
                    The requested page or resource could not be found.
                </p>                
            </div>
        </div>
    </div>
@endsection