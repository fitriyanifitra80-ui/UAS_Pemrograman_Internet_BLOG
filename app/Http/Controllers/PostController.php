<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $posts = Post::when($search, function ($query) use ($search) {
            $query->where('title', 'like', "%$search%")
                ->orWhere('content', 'like', "%$search%");
        })->latest()->get();

        return view('admin.post.index', compact('posts', 'search'));
    }

    public function create()
    {
        return view('admin.post.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'   => 'required',
            'content' => 'required',
        ]);

        Post::create([
            'title'   => $request->title,
            'content' => $request->content,
        ]);

        return redirect('/admin/post')
            ->with('success', 'Post berhasil ditambahkan');
    }

    public function show($id)
    {
        $post = Post::findOrFail($id);
        return view('admin.post.show', compact('post'));
    }

    public function edit($id)
    {
        $post = Post::findOrFail($id);
        return view('admin.post.edit', compact('post'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title'   => 'required',
            'content' => 'required',
        ]);

        $post = Post::findOrFail($id);
        $post->update([
            'title'   => $request->title,
            'content' => $request->content,
        ]);

        return redirect('/admin/post')
            ->with('success', 'Post berhasil diupdate');
    }

    public function destroy($id)
    {
        Post::destroy($id);

        return redirect('/admin/post')
            ->with('success', 'Post berhasil dihapus');
    }
}
