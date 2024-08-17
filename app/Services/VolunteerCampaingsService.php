<?php

namespace App\Services;

use App\Models\Participation;
use App\Models\Volunteer;
use Illuminate\Support\Facades\Storage;
use App\Models\VolunteerCampaings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;

class VolunteerCampaingsService
{
    public function store_campaing(Request $request): array
    {

        $imageName = time() .'.'. $request->photo->extension();
        $request->photo->move(public_path('images'),$imageName);
        $imageURL = URL::asset('images/' . $imageName);

        $campaings = VolunteerCampaings::query()->create([
        'photo'=>$imageURL,
        'name'=>$request['name'],
        'start_date'=>$request['start_date'],
        'volunteer_needed'=>$request['volunteer_needed'],
        'volunteer_number'=>$request['volunteer_number'],
        'caption'=>$request['caption'],
        ]);

        $message = "Campaing created successfully";

        return [
            'campaing' => $campaings,
            'message' => $message,
            ];
    }

    public function index_campaing(): array
    {
        $campaings = VolunteerCampaings::query()->get()->all();

        if (!is_null($campaings) && !empty($campaings)) {
            $message = "all the campaings";
            $code = 200;
        } else {
            $message = "no campaings";
            $code = 404;
        }

        return ['campaings' => $campaings, 'message' => $message, 'code' => $code];
    }

    public function show_campaing($id): array
    {
        $campaing = VolunteerCampaings::query()->find($id);

        if (!is_null($campaing) && !empty($campaing)) {
            $message = "successfuly";
            $code = 200;
        } else {
            $message = "no campaings";
            $code = 404;
        }

        return ['campaing' => $campaing, 'message' => $message, 'code' => $code];
    }


    public function update_campaing(Request $request ,$id): array
    {
        $campaing = VolunteerCampaings::find($id);

        if (!is_null($campaing) && !empty($campaing)) {

            if ($request->hasFile('photo')) {
                $imageName = time() .'.'. $request->photo->extension();
                $request->photo->move(public_path('images'),$imageName);
                $imageURL = URL::asset('images/' . $imageName);
            }else{
                $imageURL = $campaing->photo ;
            }

            $campaing->update([
                'photo'=>$imageURL,
                'name'=>$request['name'],
                'start_date'=>$request['start_date'],
                'volunteer_needed'=>$request['volunteer_needed'],
                'volunteer_number'=>$request['volunteer_number'],
                'caption'=>$request['caption'],
            ]);

            $message = "success update";
            $code = 200;
        } else {
            $message = "no campaing";
            $code = 404;
        }

        return ['campaing' => $campaing, 'message' => $message, 'code' => $code];
    }


    public function participation($campaing_id): array
    {
        $user_id = auth()->user()->id;
        if (!$user_id) {
            return [
                'participation' => null,
                'message' => 'User not authenticated',
            ];
        }
        $volunteer = Volunteer::where('user_id',$user_id)->first();
        if (!$volunteer) {
            return [
                'participation' => null,
                'message' => 'Volunteer not found for the authenticated user',
            ];
        }
        $campaing = VolunteerCampaings::find($campaing_id);
        if(!is_null($campaing)){

        $participation = Participation::where('v_id', $volunteer->id)->where('campaing_id', $campaing->id)->first();
        if (!$participation ) {

            if($volunteer->active == 1 ){

        if($campaing->volunteer_number < $campaing->volunteer_needed){

            $participation = Participation::query()->create([
                'v_id' => $volunteer->id,
                'campaing_id' => $campaing->id,
            ]);
            $campaing->volunteer_number += 1;
            $campaing->save();
            $message = "successfuly participation";
        }else{
            $participation = null;
            $message = "the number of volunteer is complete";
        }



        }else{
            $participation = null;
            $message = " you are not active ";
        }
            }else {
                $participation = null;
                $message = " you are already participation in this campaing ";
            }
    }else{
        $participation = null;
        $message = "this campaing not exists";
    }

        return [
            'participation' => $participation,
            'message' => $message,
            ];


    }

    public function show_Volunteer_participation($campaing_id): array
    {
        $campaing = VolunteerCampaings::find($campaing_id);

        $volunteers = [];

    if(!is_null($campaing)){


        $participations = $campaing->participations;

        foreach ($participations as $participation) {
            $volunteer = Volunteer::find($participation->v_id);
            if ($volunteer) {
                $volunteers[] = $volunteer;
            }
        }
            if(!empty($volunteers)){
                    $message = " successfully ";
                    $code = 200;
                }else{
                    $message = " no volunteers ";
                    $code = 200;
                }

        }else {
            $message = "this campaing not exists";
            $code = 404;
        }

        return ['volunteers' => $volunteers, 'message' => $message, 'code' => $code];
    }


}
