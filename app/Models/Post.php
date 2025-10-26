<?php

namespace App\Models;

use App\Models\Traits\Filterable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Laravel\Sanctum\HasApiTokens;

class Post extends Model
{
    protected $fillable = ['title', 'content', 'image', 'category_id'];// Инкапсуляция - какие поля можно массово заполнять
    use Filterable;
    use HasFactory;
//    use HasApiTokens;
    protected $table = 'posts';
    use SoftDeletes;

    public function category() {
        return $this->belongsTo(Category::class, 'category_id', 'id'); // Пост принадлежит категории
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'post_tags');
    }
}
