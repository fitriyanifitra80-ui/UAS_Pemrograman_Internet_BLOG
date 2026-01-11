@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card shadow">
            <div class="card-body">
                <h6>Total Post</h6>
                <h2>{{ \App\Models\Post::count() }}</h2>
            </div>
        </div>
    </div>
</div>
@endsection
