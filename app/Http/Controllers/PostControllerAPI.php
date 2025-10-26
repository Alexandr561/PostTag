<?php

namespace App\Http\Controllers;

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
            // Извлекаем теги
            $tags = $data['tags'] ?? [];
            $category = $data['category'] ?? [];

            // 3. ОЧИСТКА ДАННЫХ: Удаляем отношения из основного массива
            unset($data['tags'], $data['category']);

            // 4. ПОДГОТОВКА ОТНОШЕНИЙ: Преобразуем в ID для БД
            $data['category_id'] = $this->getCategoryId($category); // Создает или находит категорию
            $tagIds = $this->getTagIds($tags);                     // Создает или находит теги

            // Создаем пост
            $post = Post::create($data);
            $post->tags()->attach($tagIds);

            // Загружаем отношения
            $post->load('tags', 'category');

            DB::commit();

            // Вернуть ресурс созданного поста
            return PostResource::make($post);

        } catch (\Exception $e) {
            DB::rollBack();
           dd($e->getMessage());
        }

    }

    private function getCategoryId($item)
    {
        $category = !isset($item['id']) ? Category::create($item) : Category::find($item['id']);
        return $category->id;
    }

    private function getTagIds($tags)
    {
        $tagIds = [];
        foreach ($tags as $tag) {
            $tag = !isset($tag['id']) ? Tag::create($tag) : Tag::find($tag['id']);
            $tagIds[] = $tag->id;
        }
        return $tagIds;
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
