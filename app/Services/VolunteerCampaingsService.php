<?php

namespace App\Services;

use App\Models\Participation;
use App\Models\Volunteer;
use Illuminate\Support\Facades\Storage;
use App\Models\VolunteerCampaings;
use Illuminate\Http\Request;

class VolunteerCampaingsService
{
    public function store_campaing(Request $request): array
    {

        $photo = '';
        if ($request->hasFile('photo')) {
            $photo  = $request->file('photo')->store('public/images');
        }
        $campaings = VolunteerCampaings::query()->create([
        'photo'=>$photo,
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
                Storage::delete($campaing->photo);
                $photo  = $request->file('photo')->store('public/images');
            }

            $campaing->update([
                'photo'=>$photo,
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


    // public function showSkillsFilter($request): array
    // {
    //     $skill = $request->skill;

    //     $v = VolunteerSkill::query()->get()->where('skill', '=',$skill)->all();
    //     $message = "filtered volunteers";
    //     $code = 200;

    //     return ['volunteers' => $skill,'message' => $message ,'code' => $code];

    // }

}
