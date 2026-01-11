@extends('layouts.app')

@section('title', 'Edit Post')

@section('content')
<div class="card shadow">
    <div class="card-body">
        <h4 class="mb-3">Edit Post</h4>

        <form method="POST" action="/admin/post/{{ $post->id }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Judul</label>
                <input type="text" name="title" class="form-control"
                       value="{{ $post->title }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Isi</label>
                <textarea name="content" class="form-control" rows="5" required>{{ $post->content }}</textarea>
            </div>

            <button class="btn btn-warning">Update</button>
            <a href="/admin/post" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection
