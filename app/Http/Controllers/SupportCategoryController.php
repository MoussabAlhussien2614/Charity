<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\Support\StoreS_categoryRequest;
use App\Http\Requests\Support\UpdateS_categoryRequest;
use App\Services\SupportService;
use App\Http\Responses\Response;
use Illuminate\Http\JsonResponse;
use Throwable;


class SupportCategoryController extends Controller
{
    private SupportService $SupportService ;

    public function __construct(SupportService $SupportService)
    {
       $this->SupportService = $SupportService ;
    }


    public function store_S_category(StoreS_categoryRequest $request): JsonResponse
     {
        $data = [];
        try{
            $data = $this->SupportService->store_S_category($request);
            return Response::Success($data['category'],$data['message'] );

        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message );
        }
     }


     public function index_S_category(): JsonResponse
     {
        $data = [];
        try{
            $data = $this->SupportService->index_S_category();
            return Response::Success($data['categories'],$data['message'],$data['code']);
        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message );
        }
     }

     public function show_S_category($id): JsonResponse
     {
        $data = [];
        try{
            $data = $this->SupportService->show_S_category($id);
            return Response::Success($data['category'],$data['message'],$data['code']);
        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message );
        }
     }
     public function update_S_category(UpdateS_categoryRequest $request,$id): JsonResponse
     {
        $data = [];
        try{
            $data = $this->SupportService->update_S_category($request,$id);
            return Response::Success($data['category'],$data['message'],$data['code']);
        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message );
        }
     }
     public function delete_S_category($campaing_id): JsonResponse
     {
        $data = [];
        try{
            $data = $this->SupportService->delete_S_category($campaing_id);
            return Response::Success($data['category'],$data['message'] );
        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message );
        }
     }
}
