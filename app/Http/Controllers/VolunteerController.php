<?php

namespace App\Http\Controllers;

use App\Http\Responses\Response;
use App\Services\DashBoardVolunteerService;
use App\Services\UserServices;
use Illuminate\Http\Request;
use Throwable;

class VolunteerController extends Controller
{
    private DashBoardVolunteerService $adminVolunteerService ;

    public function __construct(DashBoardVolunteerService $adminVolunteerService)
    {
        $this->adminVolunteerService = $adminVolunteerService ;
    }

    public function show_Volunteer_Active(){
        $data = [];
        try{
            $data = $this->adminVolunteerService->show_Volunteer_Active();
            return Response::Success($data['volunteers'],$data['message'],$data['code']);
        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message );
        }
    }

    public function show_Volunteer_No_Active(){
        $data = [];
        try{
            $data = $this->adminVolunteerService->show_Volunteer_No_Active();
            return Response::Success($data['volunteers'],$data['message'],$data['code']);
        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message );
        }
    }

    public function active( $id)
    {
        $data = [];
        try{
            $data = $this->adminVolunteerService->active($id);
            return Response::Success($data['volunteer'],$data['message'],$data['code']);
        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message );
        }
    }

    public function showSpecializationFilter(Request $request){
        $data = [];
        try{
            $data = $this->adminVolunteerService->showSpecializationFilter($request);
            return Response::Success($data['volunteers'],$data['message'],$data['code']);
        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message);
        }
    }

    public function showSkillsFilter(Request $request){
        $data = [];
        try{
            $data = $this->adminVolunteerService->showSkillsFilter($request);
            return Response::Success($data['volunteers'],$data['message'],$data['code']);
        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message);
        }
    }

    public function showAddressFilter(Request $request){
        $data = [];
        try{
            $data = $this->adminVolunteerService->showAddressFilter($request);
            return Response::Success($data['volunteers'],$data['message'],$data['code']);
        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message);
        }
    }
}
