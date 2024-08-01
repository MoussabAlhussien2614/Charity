<?php

namespace App\Services;

use App\Models\Post;

class PostsService
{
    public function add($request){
        $post = Post::query()->create([
            'title' => $request['title'],
            'body' => $request['body'],
            'image' => $request['image'],
            'date' => now()
        ]);

        $message = 'post posted successfully!!';
        return ['post:' => $post ,'message:' => $message ,'code:' => 200];
    }

    public function edit($request){
        $post = Post::query()->where('id',);

        $message = 'post posted successfully!!';
        return ['post:' => $post ,'message:' => $message ,'code:' => 200];
    }
}
