<?php

namespace App\Http\Controllers;

use App\Http\Requests\DashboardVolunteer\VolunteerCampagingsRequest;
use App\Http\Requests\DashboardVolunteer\UpdateVolunteerCampagingsRequest;
use App\Http\Responses\Response;
use App\Services\VolunteerCampaingsService;
use App\Models\Volunteer;
use App\Models\VolunteerCampaings;
use App\Models\Participation;
use App\Services\UserServices;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Throwable;

class VolunteerCampaingsController extends Controller
{
    private VolunteerCampaingsService $campaingsService ;

    public function __construct(VolunteerCampaingsService $campaingsService)
    {
       $this->campaingsService = $campaingsService ;
    }

    public function store_campaing(VolunteerCampagingsRequest $request): JsonResponse
     {
        $data = [];
        try{
            $data = $this->campaingsService->store_campaing($request);
            return Response::Success($data['campaing'],$data['message'] );

        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message );
        }
     }


     public function index_campaing(): JsonResponse
     {
        $data = [];
        try{
            $data = $this->campaingsService->index_campaing();
            return Response::Success($data['campaings'],$data['message'],$data['code']);
        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message );
        }
     }

     public function show_campaing($id): JsonResponse
     {
        $data = [];
        try{
            $data = $this->campaingsService->show_campaing($id);
            return Response::Success($data['campaing'],$data['message'],$data['code']);
        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message );
        }
     }
     public function update_campaing(UpdateVolunteerCampagingsRequest $request,$id): JsonResponse
     {
        $data = [];
        try{
            $data = $this->campaingsService->update_campaing($request,$id);
            return Response::Success($data['campaing'],$data['message'],$data['code']);
        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message );
        }
     }
     public function participation($campaing_id): JsonResponse
     {
        $data = [];
        try{
            $data = $this->campaingsService->participation($campaing_id);
            return Response::Success($data['participation'],$data['message'] );
        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message );
        }
     }

     public function show_Volunteer_participation($campaing_id){
        $data = [];
        try{
            $data = $this->campaingsService->show_Volunteer_participation($campaing_id);
            return Response::Success($data['volunteers'],$data['message'],$data['code']);
        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message );
        }
    }



}
