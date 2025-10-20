<?php

namespace App\Http\Controllers;

use App\Http\Filters\PostFilter;
use App\Http\Requests\posts\FilterRequest;
use App\Http\Requests\posts\StoreRequest;
use App\Http\Requests\posts\UpdateRequest;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Http\Request;

class PostController extends BaseController
{
    public function index(FilterRequest $request)
    {   $categories = Category::all();
        $data = $request->validated();
        $filter = app()->make(PostFilter::class, ['queryParams' => array_filter($data)]);
        $posts = Post::filter($filter)->paginate(3);
        return view('post.index', [
            'posts' => $posts,
            'categories' => $categories,
        ]);
    }

    public function create()
    {
//        $this->authorize('create', Post::class);
        $posts = Post::all();
        $categories = Category::all();
        $tags = Tag::all();
        return view('post.create', [
            'posts' => $posts,
            'categories' => $categories,
            'tags' => $tags,
        ]);
    }

    public function store(StoreRequest $request)
    {
//        $this->authorize('create', Post::class);

        $data = $request->validated();

        $this->service->store($data);
//        return new PostResource($post);
        return redirect()->route('posts.index');
    }

    public function show(Post $post)
    {
        return view('post.show', [
            'post' => $post
        ]);
    }

    public function edit(Post $post)
    {
//        $this->authorize('update', $post);
        $categories = Category::all();
        $tags = Tag::all();

        return view('post.edit', [
            'post' => $post,
            'categories' => $categories,
            'tags' => $tags
        ]);
    }

    public function update(UpdateRequest $request, Post $post)
    {
//        $this->authorize('update', $post);
        $data = $request->validated();

        $this->service->update($post, $data);

        return redirect()->route('posts.show', $post->id);
//        return redirect()->route('post.index');
    }

    public function destroy(Post $post)
    {
        $post->delete();
        return redirect()->route('posts.index');
    }
}
