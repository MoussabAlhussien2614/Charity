<?php

namespace App\Http\Controllers;

use App\Http\Requests\P_Donation\StoreP_DonationRequest;
use App\Http\Requests\P_Donation\UpdateP_DonationRequest;
use App\Http\Responses\Response;
use App\Services\P_DonationService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Throwable;

class PDonationController extends Controller
{
    private P_DonationService $P_donationService ;

    public function __construct(P_DonationService $P_donationService)
    {
       $this->P_donationService = $P_donationService ;
    }

    public function store_P_donation(StoreP_DonationRequest $request): JsonResponse
     {
        $data = [];
        try{
            $data = $this->P_donationService->store_P_donation($request);
            return Response::Success($data['donation'],$data['message'] );

        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message );
        }
     }


     public function index_P_Donation(): JsonResponse
     {
        $data = [];
        try{
            $data = $this->P_donationService->index_P_Donation();
            return Response::Success($data['donations'],$data['message'],$data['code']);
        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message );
        }
     }

     public function show_P_Donation($id): JsonResponse
     {
        $data = [];
        try{
            $data = $this->P_donationService->show_P_Donation($id);
            return Response::Success($data['donation'],$data['message'],$data['code']);
        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message );
        }
     }
     public function store_P_donation_chairty(StoreP_DonationRequest $request): JsonResponse
     {
        $data = [];
        try{
            $data = $this->P_donationService->store_P_donation_chairty($request);
            return Response::Success($data['donation'],$data['message']);
        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message );
        }
     }
     public function accept($id): JsonResponse
     {
        $data = [];
        try{
            $data = $this->P_donationService->accept($id);
            return Response::Success($data['donation'],$data['message'] );
        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message );
        }
     }
     public function refuse($id): JsonResponse
     {
        $data = [];
        try{
            $data = $this->P_donationService->refuse($id);
            return Response::Success($data['donation'],$data['message'] );
        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message );
        }
     }
     public function show_P_Donations_accept(): JsonResponse
     {
        $data = [];
        try{
            $data = $this->P_donationService->show_P_Donations_accept();
            return Response::Success($data['donations'],$data['message'] );
        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message );
        }
     }
     public function show_P_Donations_wait(): JsonResponse
     {
        $data = [];
        try{
            $data = $this->P_donationService->show_P_Donations_wait();
            return Response::Success($data['donations'],$data['message'] );
        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message );
        }
     }
     public function show_P_Donations_refuse(): JsonResponse
     {
        $data = [];
        try{
            $data = $this->P_donationService->show_P_Donations_refuse();
            return Response::Success($data['donations'],$data['message'] );
        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message );
        }
     }
    //  public function show_suitable_beneficiaries(): JsonResponse
    //  {
    //     $data = [];
    //     try{
    //         $data = $this->P_donationService->show_suitable_beneficiaries();
    //         return Response::Success($data['category'],$data['message'] );
    //     }catch(Throwable $th){
    //         $message = $th->getMessage();
    //         return Response::Error($data,$message );
    //     }
    //  }
}
