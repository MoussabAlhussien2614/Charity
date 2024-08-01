<?php

namespace App\Http\Controllers;


use App\Http\Requests\Program\StoreProgramRequest;
use App\Http\Requests\Program\UpdateProgramRequest;
use App\Http\Responses\Response;
use App\Services\ProgramService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Throwable;

class ProgramsController extends Controller
{
    private ProgramService $programService ;

    public function __construct(ProgramService $programService)
    {
       $this->programService = $programService ;
    }

    public function store_program(StoreProgramRequest $request): JsonResponse
     {
        $data = [];
        try{
            $data = $this->programService->store_program($request);
            return Response::Success($data['program'],$data['message'] );

        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message );
        }
     }


     public function index_program(): JsonResponse
     {
        $data = [];
        try{
            $data = $this->programService->index_program();
            return Response::Success($data['programs'],$data['message'],$data['code']);
        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message );
        }
     }

     public function show_program($id): JsonResponse
     {
        $data = [];
        try{
            $data = $this->programService->show_program($id);
            return Response::Success($data['program'],$data['message'],$data['code']);
        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message );
        }
     }
     public function update_program(UpdateProgramRequest $request,$id): JsonResponse
     {
        $data = [];
        try{
            $data = $this->programService->update_program($request,$id);
            return Response::Success($data['program'],$data['message'],$data['code']);
        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message );
        }
     }
     public function delete_program($campaing_id): JsonResponse
     {
        $data = [];
        try{
            $data = $this->programService->delete_program($campaing_id);
            return Response::Success($data['program'],$data['message'] );
        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message );
        }
     }
}
