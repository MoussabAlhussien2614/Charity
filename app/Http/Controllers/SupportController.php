<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\Support\SupportRequest;
use App\Services\SupportService;
use App\Http\Responses\Response;
use Illuminate\Http\JsonResponse;
use Throwable;

class SupportController extends Controller
{
    private SupportService $SupportService ;

    public function __construct(SupportService $SupportService)
    {
       $this->SupportService = $SupportService ;
    }

    public function store_support(SupportRequest $request): JsonResponse
     {
        $data = [];
        try{
            $data = $this->SupportService->store_support($request);
            return Response::Success($data['support'],$data['message'] );

        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message );
        }
     }

     
     public function index_support(): JsonResponse
     {
        $data = [];
        try{
            $data = $this->SupportService->index_support();
            return Response::Success($data['supports'],$data['message'],$data['code']);
        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message );
        }
     }

     public function show_support($id): JsonResponse
     {
        $data = [];
        try{
            $data = $this->SupportService->show_support($id);
            return Response::Success($data['support'],$data['message'],$data['code']);
        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message );
        }
     }
    //  public function store_P_donation_chairty(StoreP_DonationRequest $request): JsonResponse
    //  {
    //     $data = [];
    //     try{
    //         $data = $this->SupportService->store_P_donation_chairty($request);
    //         return Response::Success($data['donation'],$data['message']);
    //     }catch(Throwable $th){
    //         $message = $th->getMessage();
    //         return Response::Error($data,$message );
    //     }
    //  }
     public function accept_support($id): JsonResponse
     {
        $data = [];
        try{
            $data = $this->SupportService->accept($id);
            return Response::Success($data['support'],$data['message'] );
        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message );
        }
     }
     public function refuse_support($id): JsonResponse
     {
        $data = [];
        try{
            $data = $this->SupportService->refuse($id);
            return Response::Success($data['support'],$data['message'] );
        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message );
        }
     }
     public function show_supports_accept(): JsonResponse
     {
        $data = [];
        try{
            $data = $this->SupportService->show_supports_accept();
            return Response::Success($data['supports'],$data['message'] );
        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message );
        }
     }
     public function show_supports_wait(): JsonResponse
     {
        $data = [];
        try{
            $data = $this->SupportService->show_supports_wait();
            return Response::Success($data['supports'],$data['message'] );
        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message );
        }
     }
     public function show_supports_refuse(): JsonResponse
     {
        $data = [];
        try{
            $data = $this->SupportService->show_supports_refuse();
            return Response::Success($data['supports'],$data['message'] );
        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message );
        }
     }
}
