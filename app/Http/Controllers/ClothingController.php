<?php

namespace App\Http\Controllers;

use App\Http\Requests\Warehouse\Clothes\AddClothesRequest;
use App\Http\Requests\WareHouse\Clothes\TakeClothesRequest;
use App\Services\WarehouseService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class ClothingController extends Controller
{
    private WarehouseService $clothesService;

    public function __construct(WarehouseService $clothesService)
    {
        $this->clothesService = $clothesService;
    }

    public function showAllClothes() : JsonResponse
    {
        try {

            $data = $this->clothesService->showAllClothes();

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

    public function showClothesArchive() : JsonResponse
    {
        try {

            $data = $this->clothesService->showClothesArchive();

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

    public function addClothes (AddClothesRequest $request) : JsonResponse
    {
        try {
            $validatedData = $request->validated();

            $data = $this->clothesService->addClothes($validatedData);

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


    public function takeClothes (TakeClothesRequest $request) : JsonResponse
    {
        try {
            $validatedData = $request->validated();

            $data = $this->clothesService->takeClothes($validatedData);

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
