<?php

namespace App\Http\Controllers;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class PostController extends Controller
{
    public function index()
    {
        $posts = Post::all();
        return view('welcome', compact('posts'));
    }

    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'posted_by' => 'required',
            'PostLink' => 'required',
        ]);

        Post::create([
            'title' => $request->title,
            'posted_by' => $request->posted_by,
            'PostLink' => $request->PostLink,
        ]);

        return redirect()->route('posts.index');
    }

    public function destroy(Post $post)
    {
        $post->delete();
        DB::statement('ALTER TABLE posts AUTO_INCREMENT = 1');
        return redirect()->route('posts.index')->with('success', 'Post deleted successfully!');
    }

    public function edit(Post $post)
    {
        return view('posts.edit', compact('post'));
    }
     public function update(Request $request,Post $post)
    {
        $request->validate([
            'title' => 'required',
            'posted_by' => 'required',
            'PostLink' => 'required',
        ]);

        $newPost = Post::create([
            'title' => $request->title,
            'posted_by' => $request->posted_by,
            'PostLink' => $request->PostLink,
        ]);

        $post->delete();

        return redirect()->route('posts.index')->with('success','Post updated successfully!');
    }
    public function truncate()
{
    DB::table('posts')->truncate(); // يمسح كل البيانات ويعيد الـ ID من 1
    return redirect()->route('posts.index')->with('success', 'All posts deleted and ID reset!');
}
}

