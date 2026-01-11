@extends('layouts.app')

@section('title', 'Blog Publik')

@php
    use Illuminate\Support\Str;
@endphp

@section('content')

<h4 class="mb-3">Blog Publik</h4>

{{-- FORM SEARCH --}}
<form action="/" method="GET" class="mb-3">
    <div class="input-group input-group-sm">
        <input type="text"
               name="search"
               class="form-control"
               placeholder="Cari artikel..."
               value="{{ request('search') }}">
        <button class="btn btn-primary btn-sm">Cari</button>
    </div>
</form>

{{-- JIKA DATA KOSONG --}}
@if($posts->count() == 0)
    <div class="alert alert-warning py-2">
        Post tidak ditemukan.
    </div>
@endif

{{-- LIST POST --}}
<div class="row g-3">
@foreach($posts as $post)
    <div class="col-md-4 col-sm-6">
        <div class="card shadow-sm h-100">
            <div class="card-body p-3 d-flex flex-column">
                <h6 class="fw-bold mb-2">
                    {{ Str::limit($post->title, 50) }}
                </h6>

                <p class="small text-muted flex-grow-1">
                    {{ Str::limit($post->content, 80) }}
                </p>

                <a href="/post/{{ $post->id }}"
                   class="btn btn-outline-primary btn-sm mt-auto">
                    Baca
                </a>
            </div>
        </div>
    </div>
@endforeach
</div>

{{-- PAGINATION --}}
@if($posts->hasPages())
<div class="d-flex justify-content-center mt-3">
    {{ $posts->links('pagination::bootstrap-5') }}
</div>
@endif

@endsection
