<?php
namespace App\Models;
use Illuminate\Support\Arr;
class Post{
    public static function all(){
        return [
            [
                'id' => 1,
                'slug' => 'judul-post-pertama',
                'title' => 'Judul Post Pertama',
                'author' => 'Yuzu Villy',
                'body' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Repellat repudiandae
                laudantium aspernatur voluptatem dolores saepe ut nobis ad illum accusamus odit velit
                ratione expedita consectetur culpa laboriosam corrupti, sit delectus..'
            ],
            [
                'id' => 2,
                'slug' => 'judul-post-kedua',
                'title' => 'Judul Post Kedua',
                'author' => 'Yuzu Villy',
                'body' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Repellat repudiandae
                laudantium aspernatur voluptatem dolores saepe ut nobis ad illum accusamus odit velit
                ratione expedita consectetur culpa laboriosam corrupti, sit delectus..'
            ]
        ];
    }


    public static function find($slug): array
    {
       $post = Arr::first(static::all(),fn ($post) => $post['slug'] === $slug);
    
       if (!$post) {
        abort(404);
       }
       return $post;
    }
}