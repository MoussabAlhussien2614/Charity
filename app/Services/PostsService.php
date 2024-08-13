<?php

namespace App\Services;

use App\Models\Post;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\URL;

class PostsService
{
    // Show All Posts For Admins
    public function adminShowAll(){
        $posts = Post::query()->get()->all();

        if (!empty($posts)){
            $message = 'all posts!';
            return ['posts' => $posts ,'message' => $message , 'code' => 200];
        }
        $message = 'no posts found!';
        return ['posts' => null ,'message' => $message , 'code' => 404];

    }

    // Show All Posts For Visitors
    public function visitorShowAll(){
        $posts = Post::query()->get()->all();
        if (!empty($posts)){
            $message = 'all posts!';
            return ['posts' => $posts ,'message' => $message , 'code' => 200];
        }
        $message = 'no posts found!';
        return ['posts' => null ,'message' => $message , 'code' => 404];

    }

    public function add($request){

        $imageName = time() .'.'. $request->image->extension();
        $request->image->move(public_path('images'),$imageName);
        $imageURL = URL::asset('images/' . $imageName);

        $post = Post::create([
            'title' => $request['title'],
            'body' => $request['body'],
            'image' => $imageURL,
            'date' => now(),
        ]);

        $message = 'post posted successfully!!';
        return ['post' => $post ,'message' => $message ,'code' => 200];
    }

    public function update($request,$id){
        $post = Post::query()->where('id',$id)->first();

        try{
            if(!is_null($post)){
                

                if ($request->hasFile('image')) {
                    $imageName = time() .'.'. $request->image->extension();
                    $request->image->move(public_path('images'),$imageName);
                    $imageURL = URL::asset('images/' . $imageName);
                  }else{
                    $imageURL = $post->image;
                }

                $post->update([
                    'title' => $request['title'],
                    'body' => $request['body'],
                    'image' => $imageURL,
                ]);

                $message = 'post updated successfully!!';
                return ['post' => $post ,'message' => $message ,'code' => 200];
            }
            $message = 'post not found!!';
            return ['post' => $post ,'message' => $message ,'code' => 404];
        }catch (\Exception $e) {

            if ($e instanceof ValidationException) {
                $code = 422;
                $message = 'Validation failed! Make sure you entered all the data in the right way!';
                return ['post' => null, 'message' => $message, 'code' => $code];
            }

            $message = 'Post was NOT updated successfully!!';
            $code = 500;
            return ['post' => null, 'message' => $message, 'code' => $code];
        }

    }

    public function delete($id){
        $post = Post::query()->where('id',$id)->first();

        if(!is_null($post)){
            $post->delete();

            $message = 'post deleted successfully!!';
            return ['post' => $post ,'message' => $message ,'code' => 200];
        }else{
            $message = 'post not found!';
            return ['post' => null ,'message' => $message ,'code' => 404];
        }
    }
}
