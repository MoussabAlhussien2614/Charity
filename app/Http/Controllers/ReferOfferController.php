<?php

namespace App\Http\Controllers;

use App\Http\Requests\Refer\ReferBeneficiaryReportRequest;
use App\Http\Requests\Refer\ReferOfferRequest;
use App\Services\ReferServices;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Throwable;

class ReferOfferController extends Controller
{
    private ReferServices $refer_service;

    public function __construct(ReferServices $refer_service)
    {
        $this->refer_service = $refer_service ;
    }

    public function addReferOffer (ReferOfferRequest $request):JsonResponse
    {
        try {
            $validatedData = $request->validated();

            $data = $this->refer_service->addReferOffer($validatedData);

            return response()->json([
                'data' => $data['offer_data'],
                'message' => $data['message']
            ], $data['code']);
        } catch (Throwable $th) {
            return response()->json([
                'error' => $th->getMessage(),
                'message' => 'An error occurred while adding the offer.'
            ], 500);
        }
    }

    public function showAll(): JsonResponse
    {
        try{

            $data = $this->refer_service->showAll();

            return response()->json([
                'data' => $data['data'],
                'message' => $data['message']
            ], $data['code']);
        }catch(Throwable $th) {
            return response()->json([
                'error' => $th->getMessage(),
                'message' => 'An error occurred while showing all the offers!'
            ], 500);
        }
    }

    public function showOne($id):JsonResponse
    {
        try{

            $data = $this->refer_service->showOne($id);

            return response()->json([
                'data' => $data['data'],
                'message' => $data['message']
            ], $data['code']);
        }catch(Throwable $th) {
            return response()->json([
                'error' => $th->getMessage(),
                'message' => 'An error occurred while showing all the offers!'
            ], 500);
        }
    }


    public function acceptReferOffer ($id,ReferBeneficiaryReportRequest $request){
        try{
            $validatedData = $request->validated();

            $data = $this->refer_service->acceptReferOffer($id,$validatedData);

            return response()->json([
                'data' => $data['data'],
                'message' => $data['message']
            ], $data['code']);
        }catch(Throwable $th) {
            return response()->json([
                'error' => $th->getMessage(),
                'message' => 'An error occurred while accepting the offer!'
            ], 500);
        }
    }


    public function rejectReferOffer($id){
        try{

            $data = $this->refer_service->rejectReferOffer($id);

            return response()->json([
                'data' => $data['data'],
                'message' => $data['message']
            ], $data['code']);
        }catch(Throwable $th) {
            return response()->json([
                'error' => $th->getMessage(),
                'message' => 'An error occurred while rejecting the offer!'
            ], 500);
        }
    }

}
