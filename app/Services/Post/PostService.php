<?php

namespace App\Services\Post;

use App\Models\Post;

class PostService
{
    public function store($data)
    {
        // 2. Извлекаем теги (безопасно, с проверкой на существование)
        $tags = $data['tags'] ?? [];
        // 3. Удаляем теги из основного массива данных
        unset($data['tags']);
        // 4. Создаем пост БЕЗ данных о тегах
        $post = Post::create($data);
        // 5. Связываем пост с тегами через отношение
        $post->tags()->sync($tags);
    }

    public function update($post, $data)
    {
        $tags = $data['tags'];
        unset($data['tags']);
        $post->update($data);
        $post->tags()->sync($tags);
    }
}
