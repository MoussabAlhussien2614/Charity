<?php

namespace App\Services;

use App\Models\Fundraisings;
use Illuminate\Support\Facades\Storage;
use App\Models\P_D_Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FundraisingService


{

    public function store_fundraising(Request $request): array
    {

        $photo = '';
        if ($request->hasFile('photo')) {
            $photo  = $request->file('photo')->store('public/images');
        }
        $fundraising = Fundraisings::query()->create([
            'name'=>$request['name'],
            'photo'=>$photo,
            'caption'=>$request['caption'],
            'start_date'=>$request['start_date'],
            'end_date'=>$request['end_date'],
            'goal'=>$request['goal'],
            'remaining_amount'=>$request['goal'],
            'current_percentage'=> 0
        ]);

        $fundraising->remaining_amount = $request['goal'];

        $message = "Fundraising created successfully";
        return [
            'fundraising' => $fundraising,
            'message' => $message,
            ];

    }

    public function index_fundraising(): array
    {
        $fundraisings = Fundraisings::query()->get()->all();

        if (!is_null($fundraisings) && !empty($fundraisings)) {
            $message = "All fundraisings";
            $code = 200;
        } else {
            $message = "no fundraisings";
            $code = 404;
        }

        return ['fundraisings' => $fundraisings, 'message' => $message, 'code' => $code];
    }

    public function show_fundraising($id): array
    {
        $fundraising = Fundraisings::query()->find($id);

        if (!is_null($fundraising) && !empty($fundraising)) {
            $message = "successfuly";
            $code = 200;
        } else {
            $message = "not found fundraising";
            $code = 404;
        }

        return ['fundraising' => $fundraising, 'message' => $message, 'code' => $code];
    }

    public function update_fundraising(Request $request ,$id): array
    {
        $fundraising = Fundraisings::find($id);


        if (!is_null($fundraising) && !empty($fundraising)) {

            if ($request->hasFile('photo')) {
                Storage::delete($fundraising->photo);
                $photo  = $request->file('photo')->store('public/images');
            }else {
                $photo = $fundraising->photo ;
            }

            $fundraising->update([

                'name'=>$request['name'],
                'photo'=>$photo,
                'caption'=>$request['caption'],
                'start_date'=>$request['start_date'],
                'end_date'=>$request['end_date'],
                'goal'=>$request['goal'],
            ]);

            // $fundraising->remaining_amount = $request['goal'];

            $message = "success update";
            $code = 200;
        } else {
            $message = "not found fundraising";
            $code = 404;
        }

        return ['fundraising' => $fundraising, 'message' => $message, 'code' => $code];
    }


    public function delete_fundraising($id): array
    {
        $fundraising = Fundraisings::find($id);

        if (!is_null($fundraising) && !empty($fundraising)) {
            $fundraising->delete();

            $message = "destroyed successfully";
            $code = 200;
        } else {
            $message = "not found fundraising";
            $code = 404;
        }

        return ['fundraising' => null, 'message' => $message, 'code' => $code];
    }
}
