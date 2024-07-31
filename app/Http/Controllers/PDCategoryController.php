<?php

namespace App\Http\Controllers;

use App\Http\Requests\P_Donation\StoreP_D_categoryRequest;
use App\Http\Requests\P_Donation\UpdateP_D_categoryRequest;
use App\Http\Responses\Response;
use App\Services\P_DonationService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Throwable;

class PDCategoryController extends Controller
{
    private P_DonationService $P_donationService ;

    public function __construct(P_DonationService $P_donationService)
    {
       $this->P_donationService = $P_donationService ;
    }


    public function store_P_D_category(StoreP_D_categoryRequest $request): JsonResponse
     {
        $data = [];
        try{
            $data = $this->P_donationService->store_P_D_category($request);
            return Response::Success($data['category'],$data['message'] );

        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message );
        }
     }


     public function index_P_D_category(): JsonResponse
     {
        $data = [];
        try{
            $data = $this->P_donationService->index_P_D_category();
            return Response::Success($data['categories'],$data['message'],$data['code']);
        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message );
        }
     }

     public function show_P_D_category($id): JsonResponse
     {
        $data = [];
        try{
            $data = $this->P_donationService->show_P_D_category($id);
            return Response::Success($data['category'],$data['message'],$data['code']);
        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message );
        }
     }
     public function update_P_D_category(UpdateP_D_categoryRequest $request,$id): JsonResponse
     {
        $data = [];
        try{
            $data = $this->P_donationService->update_P_D_category($request,$id);
            return Response::Success($data['category'],$data['message'],$data['code']);
        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message );
        }
     }
     public function delete_P_D_category($campaing_id): JsonResponse
     {
        $data = [];
        try{
            $data = $this->P_donationService->delete_P_D_category($campaing_id);
            return Response::Success($data['category'],$data['message'] );
        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message );
        }
     }

}
