<?php

namespace App\Http\Controllers;

use App\Http\Requests\Beneficiary\addBeneficiaryRequest;
use App\Http\Requests\Beneficiary\UpdateBeneficiaryRequest;
use App\Http\Responses\Response;
use App\Services\BeneficiaryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;


class BeneficiaryController extends Controller
{
    private $beneficiaryService;

    public function __construct(BeneficiaryService $beneficiaryService)
    {
        $this->beneficiaryService = $beneficiaryService;
    }

    public function addBeneficiary(addBeneficiaryRequest $request): JsonResponse
    {
        try {
            $validatedData = $request->validated();

            $data = $this->beneficiaryService->addBeneficiary($validatedData);

            return response()->json([
                'data' => $data['beneficiary'],
                'message' => $data['message']
            ], $data['code']);
        } catch (Throwable $th) {
            return response()->json([
                'error' => $th->getMessage(),
                'message' => 'An error occurred while adding the beneficiary.'
            ], 500);
        }
    }

    public function rateFilter(): JsonResponse
    {
        $data = [];
        try{
            $data = $this->beneficiaryService->rateFilter();
            return Response::Success($data['beneficiaries'],$data['message'],$data['code']);
        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message);
        }
    }

    public function aidSuggestedFilter(Request $aid): JsonResponse
    {
        $data = [];
        try{
            $data = $this->beneficiaryService->aidSuggestedFilter($aid);
            return Response::Success($data['beneficiaries'],$data['message'],$data['code']);
        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message);
        }
    }

    public function allBeneficiaries(): JsonResponse
    {
        $data = [];
        try{
            $data = $this->beneficiaryService->allBeneficiaries();
            return Response::Success($data['beneficiaries'],$data['message'],$data['code']);
        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message);
        }
    }


    public function oneBeneficiaryDetails($id): JsonResponse
    {
        $data = [];
        try{
            $data = $this->beneficiaryService->oneBeneficiaryDetails($id);
            return Response::Success($data['beneficiary'],$data['message'],$data['code']);
        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message);
        }
    }

    public function removeBeneficiaries($id): JsonResponse
    {
        $data = [];
        try{
            $data = $this->beneficiaryService->removeBeneficiaries($id);
            return Response::Success($data['beneficiary'],$data['message'],$data['code']);
        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message);
        }
    }

    public function updateBeneficiaries(UpdateBeneficiaryRequest $request,$id): JsonResponse
    {
        try {
            //$validatedData = $request->validated();

            $data = $this->beneficiaryService->updateBeneficiaries($request, $id);

            return response()->json([
                'data' => $data['beneficiary'],
                'message' => $data['message']
            ], $data['code']);
        } catch (Throwable $th) {
            return response()->json([
                'error' => $th->getMessage(),
                'message' => 'An error occurred while updating the beneficiary.'
            ], 500);
        }
    }

    public function searchBeneficiaryByName(Request $request): JsonResponse
    {
        $name = $request->query('name'); // For query parameter

        $data = [];
        try {
            $data = $this->beneficiaryService->searchBeneficiaryByName($name);
            return Response::Success($data['beneficiary'], $data['message'], $data['code']);
        } catch (Throwable $th) {
            $message = $th->getMessage();
            return Response::Error($data, $message);
        }
    }

}
