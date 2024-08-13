<?php

namespace App\Services;

use App\Http\Requests\History\AddHistoryRequest;
use App\Models\History;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\URL;

class HistoryService
{
    // SHOW ALL THE HISTORY TO THE ADMIN
    public function adminShowAll() : array
    {
        $posts = History::query()->get()->all();

        if (!empty($posts)){
            $message = 'all history items!';
            return ['history' => $posts ,'message' => $message , 'code' => 200];
        }
        $message = 'no history items found!';
        return ['history' => null ,'message' => $message , 'code' => 404];

    }

    // SHOW ALL THE HISTORY TO THE VISITOR
    public function showByYear($year): array
    {
        $posts = History::query()->get()->where('date',$year['date'])->all();
        if (!empty($posts)){
            $message = 'all history items!';
            return ['history' => $posts ,'message' => $message , 'code' => 200];
        }
        $message = 'no history items found!';
        return ['history' => null ,'message' => $message , 'code' => 404];

    }

    // ADD HISTORY ITEM
    public function add($request): array
    {
        $imageName = time() .'.'. $request->image->extension();
        $request->image->move(public_path('images'),$imageName);
        $imageURL = URL::asset('images/' . $imageName);

        $year = date('Y', strtotime($request['date']));
        $post = History::create([
            'body' => $request['body'],
            'image' => $imageURL,
            'date' => $year,
        ]);

        $message = 'history item added successfully!!';
        return ['history' => $post ,'message' => $message ,'code' => 200];
    }


    // UPDATE HISTORY ITEM
    public function update($request,$id): array
    {
        $history = History::query()->where('id',$id)->first();

        try{
            if(!is_null($history)){

                if ($request->hasFile('image')) {
                    $imageName = time() .'.'. $request->image->extension();
                    $request->image->move(public_path('images'),$imageName);
                    $imageURL = URL::asset('images/' . $imageName);
                }else{
                    $imageURL = $history->image;
                }

                $history->update([
                    'body' => $request['body'],
                    'image' => $imageURL,
                ]);

                $message = 'history item updated successfully!!';
                return ['history' => $history ,'message' => $message ,'code' => 200];
            }
            $message = 'history item not found!!';
            return ['history' => $history ,'message' => $message ,'code' => 404];
        }catch (\Exception $e) {

            if ($e instanceof ValidationException) {
                $code = 422;
                $message = 'Validation failed! Make sure you entered all the data in the right way!';
                return ['history' => null, 'message' => $message, 'code' => $code];
            }

            $message = 'history item was NOT updated successfully!!';
            $code = 500;
            return ['history' => null, 'message' => $message, 'code' => $code];
        }

    }


    //DELETE HISTORY ITEM
    public function delete($id) : array
    {
        $history = History::query()->where('id',$id)->first();

        if(!is_null($history)){
            $history->delete();

            $message = 'history item deleted successfully!!';
            return ['history' => $history ,'message' => $message ,'code' => 200];
        }else{
            $message = 'history item not found!';
            return ['history' => null ,'message' => $message ,'code' => 404];
        }
    }


}
