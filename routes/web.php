<?php
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home', ['title' => 'Home Page']);
});

Route::get('/about', function () {
    return view('about', array('name' => 'Yuzu'), ['title' => 'About Page']);
});


Route::get('/posts', function () {
    return view('posts', ['title' => 'Blog Page', 'posts' => [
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
    ]]);
});

Route::get('/posts/{slug}', function ($slug) {
    $posts = [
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

  $post = Arr::first($posts, function($post) use ($slug) {
    return $post['slug'] == $slug;
  });
  return view('post', [
    'title' => 'Single Post Page',
    'post' => $post
  ]);
});

Route::get('/contact', function () {
    return view('contact', ['title' => 'Contact Page']);
});
