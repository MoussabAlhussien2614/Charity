<?php

namespace App\Services;

use App\Http\Requests\Warehouse\Clothes\AddClothesRequest;
use App\Http\Requests\WareHouse\Clothes\TakeClothesRequest;
use App\Models\clothesWarehouse;
use App\Models\Clothing;
use App\Models\Food;
use App\Models\FoodWarehouse;

class WarehouseService
{
    ///
    /// ************** CLOTHES ****************
    ///

    //ALL CLOTHES
    public function showAllClothes() : array
    {
        $item = clothesWarehouse::query()->get()->all();

        if (!$item){
            $message = 'no items found';
            $code = 404;
            return ['data' => null , 'message' => $message , 'code' => $code];
        }
        $message = 'all items';
        $code = 200;
        return ['data' => $item , 'message' => $message , 'code' => $code];

    }

    //CLOTHES ARCHIVE
    public function showClothesArchive() : array
    {
        $item = Clothing::query()->get()->all();

        if (!$item){
            $message = 'no items found';
            $code = 404;
            return ['data' => null , 'message' => $message , 'code' => $code];
        }
        $message = 'all items';
        $code = 200;
        return ['data' => $item , 'message' => $message , 'code' => $code];

    }


    //ADD CLOTHES
    public function addClothes($request) : array
    {
        $archive = Clothing::create([
            'season' => $request['season'],
            'gender' => $request['gender'],
            'size' => $request['size'],
            'date' => now(),
            'quantity' => $request['quantity'],
            'operation' => 'add'
        ]);

        $item = clothesWarehouse::query()
            ->where('season' , $request['season'])
            ->where('gender' , $request['gender'])
            ->where('size' , $request['size'])
            ->first();


        if (!$item) {
            $item = clothesWarehouse::create([
                'season' => $request['season'],
                'gender' => $request['gender'],
                'size' => $request['size'],
                'quantity' => $request['quantity'],
            ]);


            $message = 'item created!';
            $code = 201;
            return ['data' => $archive , 'message' => $message , 'code' => $code];
        }else{
            $item->quantity += $request['quantity'];
            $item->save();

            $message = 'addition completed';
            $code = 200;
            return ['data' => $item , 'message' => $message , 'code' => $code];
        }
    }

    //TAKE CLOTHES
    public function takeClothes($request) : array
    {
        $item = clothesWarehouse::query()
            ->where('season' , $request['season'])
            ->where('gender' , $request['gender'])
            ->where('size' , $request['size'])
            ->first();

        if (!$item) {
            $message = 'Clothing item not found ... you never added to this category before!!!';
            $code = 404;

            return ['data' => null , 'message' => $message , 'code' => $code];
        }

        if ($item->quantity >= $request['quantity']) {
            $item->quantity -= $request['quantity'];
            $item->save();

            $message = 'taking completed';
            $code = 200;

            $archive = Clothing::create([
                'season' => $request['season'],
                'gender' => $request['gender'],
                'size' => $request['size'],
                'date' => now(),
                'quantity' => $request['quantity'],
                'operation' => 'take'
            ]);

            return ['data' => $archive , 'message' => $message , 'code' => $code];

        } else {
            $message = 'no enough items';
            $code = 400;
            return ['data' => $item , 'message' => $message , 'code' => $code];
        }
    }


    ///
    /// ************** FOOD **************
    ///

    //SHOW FOOD
    public function showAllFood() : array
    {
        $item = FoodWarehouse::query()->get()->all();

        if (!$item){
            $message = 'no items found';
            $code = 404;
            return ['data' => null , 'message' => $message , 'code' => $code];
        }
        $message = 'all items';
        $code = 200;
        return ['data' => $item , 'message' => $message , 'code' => $code];

    }


    //FOOD ARCHIVE
    public function showFoodArchive() : array
    {
        $item = Food::query()->get()->all();

        if (!$item){
            $message = 'no items found';
            $code = 404;
            return ['data' => null , 'message' => $message , 'code' => $code];
        }
        $message = 'all items';
        $code = 200;
        return ['data' => $item , 'message' => $message , 'code' => $code];

    }


    //ADD FOOD
    public function addFood($request) : array
    {
        $archive = Food::create([
            'type' => $request['type'],
            'date' => now(),
            'quantity' => $request['quantity'],
            'operation' => 'add'
        ]);

        $item = FoodWarehouse::query()
            ->where('type' , $request['type'])
            ->first();


        if (!$item) {
            $item = FoodWarehouse::create([
                'type' => $request['type'],
                'quantity' => $request['quantity'],
            ]);


            $message = 'item created!';
            $code = 201;
            return ['data' => $archive , 'message' => $message , 'code' => $code];
        }else{
            $item->quantity += $request['quantity'];
            $item->save();

            $message = 'addition completed';
            $code = 200;
            return ['data' => $item , 'message' => $message , 'code' => $code];
        }
    }


    //TAKE FOOD
    public function takeFood($request) : array
    {
        $item = FoodWarehouse::query()
            ->where('type' , $request['type'])
            ->first();

        if (!$item) {
            $message = 'item not found ... you never added to this category before!!!';
            $code = 404;

            return ['data' => null , 'message' => $message , 'code' => $code];
        }

        if ($item->quantity >= $request['quantity']) {
            $item->quantity -= $request['quantity'];
            $item->save();

            $message = 'taking completed';
            $code = 200;

            $archive = Food::create([
                'type' => $request['type'],
                'date' => now(),
                'quantity' => $request['quantity'],
                'operation' => 'take'
            ]);

            return ['data' => $archive , 'message' => $message , 'code' => $code];

        } else {
            $message = 'no enough items';
            $code = 400;
            return ['data' => $item , 'message' => $message , 'code' => $code];
        }
    }

}
