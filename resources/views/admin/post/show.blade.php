@extends('layouts.app')

@section('title', 'Detail Post')

@section('content')
<div class="card shadow">
    <div class="card-body">
        <h3>{{ $post->title }}</h3>
        <hr>
        <p>{{ $post->content }}</p>

        <a href="/admin/post" class="btn btn-secondary mt-3">
            Kembali
        </a>
    </div>
</div>
@endsection
