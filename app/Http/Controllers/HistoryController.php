<?php

namespace App\Http\Controllers;

use App\Http\Requests\History\AddHistoryRequest;
use App\Http\Requests\History\ShowByYearRequest;
use App\Http\Requests\History\UpdateHistoryRequest;
use App\Http\Requests\Posts\AddPostRequest;
use App\Http\Responses\Response;
use App\Services\HistoryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class HistoryController extends Controller
{
    private HistoryService $historyService;

    public function __construct(HistoryService $historyService)
    {
        $this->historyService = $historyService;
    }


    public function adminShowAll() : JsonResponse
    {
        $data = [];
        try{
            $data = $this->historyService->adminShowAll();
            return Response::Success($data['history'],$data['message'],$data['code']);
        }catch (Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message);
        }
    }


    public function showByYear(ShowByYearRequest $year) : JsonResponse
    {
        $data = [];
        try{
            $data = $this->historyService->showByYear($year);
            return Response::Success($data['history'],$data['message'],$data['code']);
        }catch (Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message);
        }
    }


    public function add(AddHistoryRequest $request) : JsonResponse
    {
        $data = [];
        try{
            $data = $this->historyService->add($request);
            return Response::Success($data['history'],$data['message'],$data['code']);
        }catch (Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message);
        }
    }

    public function update(UpdateHistoryRequest $request, $id) : JsonResponse
    {
        $data = [];
        try{
            $data = $this->historyService->update($request,$id);
            return Response::Success($data['history'],$data['message'],$data['code']);
        }catch (Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message);
        }
    }

    public function delete($id) : JsonResponse
    {
        $data = [];
        try{
            $data = $this->historyService->delete($id);
            return Response::Success($data['history'],$data['message'],$data['code']);
        }catch (Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message);
        }
    }
}
