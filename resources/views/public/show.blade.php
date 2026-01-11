@extends('layouts.app')

@section('title', $post->title)

@section('content')
<div class="card shadow">
    <div class="card-body">
        <h2>{{ $post->title }}</h2>
        <hr>
        <p>{{ $post->content }}</p>

        <a href="/" class="btn btn-secondary mt-3">
            ← Kembali
        </a>
    </div>
</div>
@endsection
