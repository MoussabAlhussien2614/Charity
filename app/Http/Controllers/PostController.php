<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddPostRequest;
use App\Http\Responses\Response;
use App\Services\PostsService;
use Illuminate\Http\Request;
use Throwable;

class PostController extends Controller
{
    private PostsService $postsService;

    public function __construct(PostsService $postsService)
    {
        $this->$postsService = $postsService ;
    }

    public function add(AddPostRequest $request){
        $data = [];
        try{
            $data = $this->postsService->add($request->validated());
            return Response::Success($data['post'],$data['message'] );
        }catch (Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message );
        }
    }

    public function edit(AddPostRequest $request){
        $data = [];
        try{
            $data = $this->postsService->add($request->validated());
            return Response::Success($data['post'],$data['message'] );
        }catch (Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message );
        }
    }
}
