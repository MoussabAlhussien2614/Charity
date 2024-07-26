<?php

namespace App\Services;

use App\Models\Address;
use App\Models\EducationalDetail;
use App\Models\EducationalLevel;
use App\Models\Volunteer;
use App\Models\VolunteerSkill;


class DashBoardVolunteerService
{
    public function show_Volunteer_Active(): array
    {
        $volunteer = Volunteer::query()->where('active', '1')->get()->all();

        if (!is_null($volunteer) && !empty($volunteer)) {
            $message = "all the volunteers";
            $code = 200;
        } else {
            $message = "no volunteers";
            $code = 404;
        }

        return ['volunteers' => $volunteer, 'message' => $message, 'code' => $code];
    }

    public function show_Volunteer_No_Active(): array
    {
        $volunteer = Volunteer::query()->where('active', '0')->get()->all();

        if (!is_null($volunteer) && !empty($volunteer)) {
            $message = "all the volunteers";
            $code = 200;
        } else {
            $message = "no volunteers";
            $code = 404;
        }

        return ['volunteers' => $volunteer, 'message' => $message, 'code' => $code];
    }

    public function active($id): array
    {
        $volunteer = Volunteer::find($id);
        if (!is_null($volunteer) && !empty($volunteer)) {
            $volunteer->update([
                'active' => 1,
            ]);

            $message = "success active";
            $code = 200;
        } else {
            $message = "no volunteer";
            $code = 404;
        }

        return ['volunteer' => $volunteer, 'message' => $message, 'code' => $code];
    }


    public function showSpecializationFilter($request): array
    {
        $specialization = $request->input('specialization');

        if (!is_null($specialization)) {
            $volunteers = Volunteer::query()
                ->whereHas('educationalLevels', function ($query) use ($specialization) {
                    $query->whereHas('educationalDetails', function ($query) use ($specialization) {
                        $query->where('specialization', $specialization);
                    });
                })
                ->get();

            if ($volunteers->isEmpty()) {
                return ['volunteers' => [], 'message' => 'No volunteers found', 'code' => 404];
            }

            return ['volunteers' => $volunteers, 'message' => 'Filtered volunteers', 'code' => 200];
        } else {
            return ['volunteers' => [], 'message' => 'Specialization not provided', 'code' => 400];
        }
    }


    public function showSkillsFilter($request): array
    {
        $skill = $request->input('skill');

        if(!is_null($skill)){
            $volunteers = Volunteer::query()
                ->whereHas('skills',function ($query) use ($skill) {
                    $query->where('skill_id',$skill);
                }) -> get();

            if ($volunteers->isEmpty()) {
                return ['volunteers' => [], 'message' => 'No volunteers found', 'code' => 404];
            }

            return ['volunteers' => $volunteers, 'message' => 'Filtered volunteers', 'code' => 200];
        } else {
            return ['volunteers' => [], 'message' => 'Specialization not provided', 'code' => 400];
        }
    }

    public function showAddressFilter($request): array
    {
        $addresses = $request->input('addresses');

        if (is_array($addresses) && !empty($addresses)) {
            $volunteers = Volunteer::query()
                ->whereIn('address_id', $addresses)
                ->get();

            if ($volunteers->isEmpty()) {
                return ['volunteers' => [], 'message' => 'No volunteers found', 'code' => 404];
            }

            return ['volunteers' => $volunteers, 'message' => 'Filtered volunteers', 'code' => 200];
        } else {
            return ['volunteers' => [], 'message' => 'Addresses not provided or invalid', 'code' => 400];
        }
    }


}
