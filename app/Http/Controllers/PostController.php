<?php

namespace App\Http\Controllers;

use App\Http\Requests\Posts\AddPostRequest;
use App\Http\Requests\Posts\UpdatePostRequest;
use App\Http\Responses\Response;
use App\Services\PostsService;
use Illuminate\Http\Request;
use Throwable;

class PostController extends Controller
{
    private PostsService $postsService;

    public function __construct(PostsService $postsService)
    {
        $this->postsService = $postsService ;
    }


    public function adminShowAll(){
        $data = [];
        try{
            $data = $this->postsService->adminShowAll();
            return Response::Success($data['posts'],$data['message'],$data['code']);
        }catch (Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message);
        }
    }


    public function visitorShowAll(){
        $data = [];
        try{
            $data = $this->postsService->visitorShowAll();
            return Response::Success($data['posts'],$data['message'],$data['code']);
        }catch (Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message);
        }
    }


    public function add(AddPostRequest $request){
        $data = [];
        try{
            $data = $this->postsService->add($request);
            return Response::Success($data['post'],$data['message'],$data['code']);
        }catch (Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message);
        }
    }

    public function update(UpdatePostRequest $request,$id){
        $data = [];
        try{
            $data = $this->postsService->update($request,$id);
            return Response::Success($data['post'],$data['message'],$data['code']);
        }catch (Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message);
        }
    }

    public function delete($id){
        $data = [];
        try{
            $data = $this->postsService->delete($id);
            return Response::Success($data['post'],$data['message'],$data['code']);
        }catch (Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message);
        }
    }
}
