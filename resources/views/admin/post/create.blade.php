@extends('layouts.app')

@section('title', 'Tambah Post')

@section('content')
<div class="card shadow">
    <div class="card-body">
        <h4 class="mb-3">Tambah Post</h4>

        <form method="POST" action="/admin/post">
            @csrf

            <div class="mb-3">
                <label class="form-label">Judul</label>
                <input type="text" name="title" class="form-control" placeholder="Judul Post" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Isi</label>
                <textarea name="content" class="form-control" rows="5" placeholder="Isi Post" required></textarea>
            </div>

            <button class="btn btn-primary">Simpan</button>
            <a href="/admin/post" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection
