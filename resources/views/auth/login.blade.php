@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-4">
        <div class="card shadow">
            <div class="card-body">

                <h4 class="text-center mb-4">Login Admin</h4>

                <form method="POST" action="/login">
                    @csrf

                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <button class="btn btn-primary w-100">Login</button>
                </form>

                {{-- TOMBOL UNDO --}}
                <div class="text-center mt-3">
                    <a href="/" class="btn btn-outline-secondary btn-sm">
                        ← Kembali ke Home
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
