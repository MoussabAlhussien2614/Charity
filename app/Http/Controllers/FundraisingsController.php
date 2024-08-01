<?php

namespace App\Http\Controllers;

use App\Http\Requests\Fundraising\StoreFundraisingRequest;
use App\Http\Requests\Fundraising\UpdateFundraisingRequest;
use App\Http\Responses\Response;
use App\Services\FundraisingService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Throwable;

class FundraisingsController extends Controller
{

    private FundraisingService $fundraisingService ;

    public function __construct(FundraisingService $fundraisingService)
    {
       $this->fundraisingService = $fundraisingService ;
    }

    public function store_fundraising(StoreFundraisingRequest $request): JsonResponse
     {
        $data = [];
        try{
            $data = $this->fundraisingService->store_fundraising($request);
            return Response::Success($data['fundraising'],$data['message'] );

        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message );
        }
     }


     public function index_fundraising(): JsonResponse
     {
        $data = [];
        try{
            $data = $this->fundraisingService->index_fundraising();
            return Response::Success($data['fundraisings'],$data['message'],$data['code']);
        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message );
        }
     }

     public function show_fundraising($id): JsonResponse
     {
        $data = [];
        try{
            $data = $this->fundraisingService->show_fundraising($id);
            return Response::Success($data['fundraising'],$data['message'],$data['code']);
        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message );
        }
     }
     public function update_fundraising(UpdateFundraisingRequest $request,$id): JsonResponse
     {
        $data = [];
        try{
            $data = $this->fundraisingService->update_fundraising($request,$id);
            return Response::Success($data['fundraising'],$data['message'],$data['code']);
        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message );
        }
     }
     public function delete_fundraising($campaing_id): JsonResponse
     {
        $data = [];
        try{
            $data = $this->fundraisingService->delete_fundraising($campaing_id);
            return Response::Success($data['fundraising'],$data['message'] );
        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message );
        }
     }

}
