@extends('layouts.app')

@section('title', 'Kelola Post')

@section('content')
<div class="card shadow">
    <div class="card-body">

        {{-- JUDUL + TOMBOL --}}
        <div class="d-flex justify-content-between mb-3">
            <h4>Data Blog</h4>
            <a href="/admin/post/create" class="btn btn-primary">
                + Tambah Blog
            </a>
        </div>

        {{-- FORM SEARCH --}}
        <form action="/admin/post" method="GET" class="mb-3">
            <div class="input-group">
                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Cari judul Blog / Isi Blog..."
                       value="{{ request('search') }}">
                <button class="btn btn-secondary">
                    Cari
                </button>
            </div>
        </form>

        {{-- TABEL POST --}}
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th width="50">No</th>
                    <th>Judul</th>
                    <th width="180">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($posts as $p)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $p->title }}</td>
                    <td>
                        <a href="/admin/post/{{ $p->id }}" class="btn btn-info btn-sm">
                            View
                        </a>

                        <a href="/admin/post/{{ $p->id }}/edit" class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <form action="/admin/post/{{ $p->id }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin hapus post ini?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="text-center">
                        Data post tidak ditemukan
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

    </div>
</div>
@endsection
