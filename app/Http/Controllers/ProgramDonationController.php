<?php

namespace App\Http\Controllers;

use App\Http\Requests\Program\ProgramDonationRequest;
use App\Http\Requests\DateRequest;
use App\Http\Requests\Pay_MethodRequest;
use App\Http\Responses\Response;
use App\Services\ProgramService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Throwable;

class ProgramDonationController extends Controller
{
    private ProgramService $programService ;

    public function __construct(ProgramService $programService)
    {
       $this->programService = $programService ;
    }

    public function program_donation(ProgramDonationRequest $request, $id): JsonResponse
     {
        $data = [];
        try{
            $data = $this->programService->program_donation($request, $id);
            return Response::Success($data['donation'],$data['message'] );

        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message );
        }
     }


     public function index_program_donation(): JsonResponse
     {
        $data = [];
        try{
            $data = $this->programService->index_program_donation();
            return Response::Success($data['donations'],$data['message'],$data['code']);
        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message );
        }
     }

     public function index_filter_date_program_donation(DateRequest $request): JsonResponse
     {
        $data = [];
        try{
            $data = $this->programService->index_filter_date_program_donation($request);
            return Response::Success($data['donations'],$data['message'],$data['code']);
        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message );
        }
     }
     public function index_filter_newest_program_donation(): JsonResponse
     {
        $data = [];
        try{
            $data = $this->programService->index_filter_newest_program_donation();
            return Response::Success($data['donations'],$data['message'],$data['code']);
        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message );
        }
     }
     public function index_filter_amount_program_donation(): JsonResponse
     {
        $data = [];
        try{
            $data = $this->programService->index_filter_amount_program_donation();
            return Response::Success($data['donations'],$data['message'],$data['code']);
        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message );
        }
     }
     public function index_filter_electronic_or_cash_payment_program_donation(Pay_MethodRequest $request): JsonResponse
     {
        $data = [];
        try{
            $data = $this->programService->index_filter_electronic_or_cash_payment_program_donation($request);
            return Response::Success($data['donations'],$data['message'],$data['code']);
        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message );
        }
     }
     public function show_program_donation($program_id): JsonResponse
     {
        $data = [];
        try{
            $data = $this->programService->show_program_donation($program_id);
            return Response::Success($data['donations'],$data['message'],$data['code']);
        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message );
        }
     }
     public function show_filter_date_program_donation(DateRequest $request ,$program_id): JsonResponse
     {
        $data = [];
        try{
            $data = $this->programService->show_filter_date_program_donation($request,$program_id);
            return Response::Success($data['donations'],$data['message'],$data['code']);
        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message );
        }
     }
     public function show_filter_newest_program_donation($program_id): JsonResponse
     {
        $data = [];
        try{
            $data = $this->programService->show_filter_newest_program_donation($program_id);
            return Response::Success($data['donations'],$data['message'],$data['code']);
        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message );
        }
     }
     public function show_filter_amount_program_donation($program_id): JsonResponse
     {
        $data = [];
        try{
            $data = $this->programService->show_filter_amount_program_donation($program_id);
            return Response::Success($data['donations'],$data['message'],$data['code']);
        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message );
        }
     }
     public function show_filter_electronic_or_cash_payment_program_donation(Pay_MethodRequest $request,$program_id): JsonResponse
     {
        $data = [];
        try{
            $data = $this->programService->show_filter_electronic_or_cash_payment_program_donation($request,$program_id);
            return Response::Success($data['donations'],$data['message'],$data['code']);
        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message );
        }
     }

}
