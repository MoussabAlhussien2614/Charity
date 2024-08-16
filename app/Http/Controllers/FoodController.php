<?php

namespace App\Http\Controllers;

use App\Http\Requests\Warehouse\Food\AddFoodRequest;
use App\Http\Requests\Warehouse\Food\TakeFoodRequest;
use App\Services\WarehouseService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class FoodController extends Controller
{
    private WarehouseService $foodService;

    public function __construct(WarehouseService $foodService)
    {
        $this->foodService = $foodService;
    }

    public function showAllFood() : JsonResponse
    {
        try {

            $data = $this->foodService->showAllFood();

            return response()->json([
                'data' => $data['data'],
                'message' => $data['message']
            ], $data['code']);
        } catch (Throwable $th) {
            return response()->json([
                'error' => $th->getMessage(),
                'message' => 'An error occurred !!'
            ], 500);
        }
    }


    public function showFoodArchive() : JsonResponse
    {
        try {

            $data = $this->foodService->showFoodArchive();

            return response()->json([
                'data' => $data['data'],
                'message' => $data['message']
            ], $data['code']);
        } catch (Throwable $th) {
            return response()->json([
                'error' => $th->getMessage(),
                'message' => 'An error occurred !!'
            ], 500);
        }
    }

    public function addFood (AddFoodRequest $request) : JsonResponse
    {
        try {
            $validatedData = $request->validated();

            $data = $this->foodService->addFood($validatedData);

            return response()->json([
                'data' => $data['data'],
                'message' => $data['message']
            ], $data['code']);
        } catch (Throwable $th) {
            return response()->json([
                'error' => $th->getMessage(),
                'message' => 'An error occurred while adding the items.'
            ], 500);
        }
    }


    public function takeFood (TakeFoodRequest $request) : JsonResponse
    {
        try {
            $validatedData = $request->validated();

            $data = $this->foodService->takeFood($validatedData);

            return response()->json([
                'data' => $data['data'],
                'message' => $data['message']
            ], $data['code']);
        } catch (Throwable $th) {
            return response()->json([
                'error' => $th->getMessage(),
                'message' => 'An error occurred while taking the items.'
            ], 500);
        }
    }



}
