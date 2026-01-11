<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PublicController extends Controller
{

    public function home(Request $request)
    {
        $search = $request->search;

        $posts = Post::when($search, function ($query) use ($search) {
            $query->where('title', 'like', "%$search%")
                ->orWhere('content', 'like', "%$search%");
        })
        ->latest()
        ->paginate(10)
        ->withQueryString();

        return view('public.home', compact('posts'));
    }

    public function show($id)
    {
        $post = Post::findOrFail($id);
        return view('public.show', compact('post'));
    }

}
