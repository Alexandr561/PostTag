<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Log;
use App\Http\Requests\posts\StoreRequest;
use App\Http\Requests\posts\UpdateRequest;
use App\Http\Resources\Post\PostResource;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Services\Post\PostService;
use Illuminate\Support\Facades\DB;

class PostControllerAPI extends Controller
{
//    private PostService $postService;
//
//    public function __construct(PostService $postService)
//    {
//        $this->postService = $postService;
//    }

    public function index()
    {
        $posts = Post::all();
        return PostResource::collection($posts);
//           если добавить resolve уберется вывод data
//        return PostResource::collection($posts)->resolve();
    }

    public function show(Post $post)
    {
        return PostResource::make($post);
//           или (одно и тоже)
//        return new PostResource($post);
    }

    public function store(StoreRequest $request)

    {   DB::beginTransaction();

        try {
            $data = $request->validated();
            // Извлекаем теги или пустой массив
            $tags = $data['tags'] ?? [];
            // Удаляем теги из основного массива данных
            unset($data['tags']);

            // Создаем пост Привязываем теги
            $post = Post::create($data);
            if (!empty($tags)) {
                $post->tags()->attach($tags);
            }
            // Загружаем отношения
            $post->load('tags', 'category');

            //  ВСЕ операции подтверждаются в БД
            DB::commit();

            // Вернуть ресурс созданного поста
            return PostResource::make($post);

        } catch (\Exception $e) {
            DB::rollBack();
            // Логируем ошибку
            Log::error('Post creation failed: ' . $e->getMessage());

            // Возвращаем ошибку клиенту
            return response()->json([
                'message' => 'Failed to create post',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }


    public function update(UpdateRequest $request, Post $post)
    {
        $data = $request->validated();

        // Извлекаем теги
        $tags = $data['tags'] ?? [];
        unset($data['tags']);

        // Обновляем пост
        $post->update($data);

        // Синхронизируем теги (даже если массив пустой)
        $post->tags()->sync($tags);

        // Загружаем отношения
        $post->load('tags', 'category');

        return PostResource::make($post);
    }

    public function destroy(Post $post)
    {
        $post->delete();
        return response()->json([
            'message' => 'good job'
        ]);
    }
}
