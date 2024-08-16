<?php

namespace App\Services;

use App\Http\Requests\Beneficiary\UpdateBeneficiaryRequest;
use App\Models\B_Children;
use App\Models\B_EconomicSituation;
use App\Models\B_Family;
use App\Models\B_LivingSituation;
use App\Models\B_Report;
use App\Models\Beneficiary;
use Illuminate\Support\Facades\DB;
use Throwable;
use Illuminate\Validation\ValidationException;
use function PHPUnit\Framework\isNull;


class BeneficiaryService
{

    //ADD BENEFICIARY
    public function addBeneficiary($request) : array
    {

        DB::beginTransaction();
        try{

            $beneficiary = Beneficiary::query()->create([
                'first_name'=>$request['first_name'],
                'last_name'=>$request['last_name'],
                'father_name'=>$request['father_name'],
                'mother_name'=>$request['mother_name'],
                'living_status'=>$request['living_status'],
                'birth_date'=>$request['birth_date'],
                'birth_place'=>$request['birth_place'],
                'marital_status'=>$request['marital_status'],
                'educational_level'=>$request['educational_level'],
                'profession'=>$request['profession'],
                'previous_address'=>$request['previous_address'],
                'current_address'=>$request['current_address'],
                'mobile_number'=>$request['mobile_number'],
                'telephone_number'=>$request['telephone_number'],
            ]);

            $b_family = B_Family::query()->create([
                'beneficiary_id' => $beneficiary->id,
                'partner_name'=>$request['partner_name'],
                'partner_father_name'=>$request['partner_father_name'],
                'partner_mother_name'=>$request['partner_mother_name'],
                'partner_birth_date'=>$request['partner_birth_date'],
                'partner_birth_place'=>$request['partner_birth_place'],
                'family_members_number'=>$request['family_members_number'],
                'males_number'=>$request['males_number'],
                'female_number'=>$request['female_number'],
                'family_provider_name'=>$request['family_provider_name'],
                'family_provider_identity'=>$request['family_provider_identity'],
                'people_count_on_fp'=>$request['people_count_on_fp'],
                'under18'=>$request['under18'],
                'above18'=>$request['above18'],
                'above60'=>$request['above60'],
                'special_needs'=>$request['special_needs'],
                'special_needs_situation'=>$request['special_needs_situation'],
                'relatives_at_home'=>$request['relatives_at_home']
            ]);

            foreach ($request['children'] as $child) {
                B_Children::create([
                    'b_family_id' => $b_family->id,
                    'name' => $child['name'],
                    'c_birth_date' => $child['c_birth_date'],
                    'c_birth_place' => $child['c_birth_place'],
                    'educational_status' => $child['educational_status']
                ]);
            }

            $b_economicSituation = B_EconomicSituation::query()->create([
                'beneficiary_id' => $beneficiary->id,
                'income'=>$request['income'],
                'income_source'=>$request['income_source'],
                'additional_details'=>$request['additional_details']
            ]);

            $b_livingSituation = B_LivingSituation::query()->create([
                'beneficiary_id' => $beneficiary->id,
                'status'=>$request['status'],
                'rent'=>$request['rent'],
                'rooms_num'=>$request['rooms_num'],
                'house_situation'=>$request['house_situation']
            ]);

            $b_report = B_Report::query()->create([
                'b_id' => $beneficiary->id,
                'aid_suggested' => $request['aid_suggested'],
                'report_author' => $request['report_author'],
                'team' => $request['team'],
                'visit_starting_date' => $request['visit_starting_date'],
                'visit_ending_date' => $request['visit_ending_date'],
                'visit_period' => $request['visit_period'],
                'day' => $request['day'],
                'date' => $request['date'],
                'final_rate' => $request['final_rate']
            ]);
            DB::commit();

            $message = 'beneficiary created successfully!!';
            $code = 200;

            $beneficiaryData = [
                'beneficiary:' => $beneficiary,
                'beneficiary family:' => $b_family,
                'beneficiary children:' => $request['children'],
                'beneficiary living situation:' => $b_livingSituation,
                'beneficiary economic situation:' => $b_economicSituation,
                'report_data:' => $b_report
            ];

            return ['beneficiary' => $beneficiaryData,'message' => $message ,'code' => $code];

        } catch (\Exception $e) {
            DB::rollback();

            if ($e instanceof ValidationException) {
                $code = 422;
                $message = 'Validation failed! make sure you entered all the data in the right way!';
                return ['beneficiary' => null,'message' => $message ,'code' => $code];
            }
            $message = 'beneficiary was NOT created successfully!!';
            $code = 500;
            return ['beneficiary' => null,'message' => $message ,'code' => $code];
        }

    }


    //SHOW THE BENEFICIARIES ORDERED BY THEIR RATE
    public function rateFilter() : array
    {
        $beneficiaries = Beneficiary::select('beneficiaries.*', 'b_reports.final_rate')
            ->join('b_reports', 'beneficiaries.id', '=', 'b_reports.b_id')
            ->orderBy('b_reports.final_rate', 'desc')
            ->get();

        if($beneficiaries != null){
            $message = 'beneficiaries ordered by their rate!';
            return ['beneficiaries' => $beneficiaries,'message' => $message ,'code' => 200];
        }else {
            $message = 'no beneficiaries found!';
            return ['beneficiaries' => null,'message' => $message ,'code' => 404];
        }

    }


    //SHOW BENEFICIARIES BY THERE AID SUGGESTION
    public function aidSuggestedFilter($aid) : array
    {

        $beneficiaries = Beneficiary::select('beneficiaries.*')
            ->join('b_reports', 'beneficiaries.id', '=' , 'b_reports.b_id')
            ->whereJsonContains('b_reports.aid_suggested', $aid['aid'])
            ->get();

        if(!$beneficiaries->isEmpty()){
            $message = 'beneficiaries by suggested aid!';
            return ['beneficiaries' => $beneficiaries,'message' => $message ,'code' => 200];
        }else {
            $message = 'no beneficiaries found! either the aid type you entered is not legit or their is no beneficiaries with this type of need!!';
            return ['beneficiaries' => null,'message' => $message ,'code' => 404];
        }
    }


    //SHOW ALL BENEFICIARIES
    public function allBeneficiaries() : array
    {

        $beneficiaries = Beneficiary::select('beneficiaries.first_name', 'beneficiaries.father_name', 'beneficiaries.last_name', 'b_reports.aid_suggested', 'b_reports.final_rate')
            ->join('b_reports', 'b_reports.b_id', '=', 'beneficiaries.id')
            ->get();


        if(!$beneficiaries->isEmpty()){
            $message = 'all beneficiaries!';
            return ['beneficiaries' => $beneficiaries,'message' => $message ,'code' => 200];
        }else {
            $message = 'no beneficiaries found!!';
            return ['beneficiaries' => null,'message' => $message ,'code' => 404];
        }
    }


    //REMOVE BENEFICIARY
    public function removeBeneficiaries($id) : array
    {

        DB::beginTransaction();

        try {
            $beneficiary = Beneficiary::find($id);

            if (!is_null($beneficiary)) {
                $b_family = B_Family::where('beneficiary_id', $id)->first();

                if ($b_family) {
                    $b_children = B_Children::where('b_family_id', $b_family->id)->first();
                    $b_children->delete();
                    $b_family->delete();
                }

                $b_livingSituation = B_LivingSituation::where('beneficiary_id', $id)->first();
                $b_economicSituation = B_EconomicSituation::where('beneficiary_id', $id)->first();
                $b_report = B_Report::where('b_id', $id)->first();

                $b_livingSituation -> delete();
                $b_economicSituation -> delete();
                $b_report -> delete();

                $beneficiary->delete();

                $beneficiaryData = [
                    'beneficiary:' => $beneficiary,
                    'beneficiary family:' => $b_family,
                    'beneficiary children:' => $b_children,
                    'beneficiary living situation:' => $b_livingSituation,
                    'beneficiary economic situation:' => $b_economicSituation,
                    'report_data:' => $b_report
                ];

                DB::commit();

                $message = 'Beneficiary deleted!';
                return ['beneficiary' => $beneficiaryData, 'message' => $message, 'code' => 200];
            } else {
                DB::rollBack();
                $message = 'Beneficiary does not exist!';
                return ['beneficiary' => null, 'message' => $message, 'code' => 404];
            }
        } catch (Throwable $e) {
            DB::rollBack();
            return ['beneficiary' => null, 'message' => 'Error occurred: ' . $e->getMessage(), 'code' => 500];
        }
    }


    //SHOW ONE BENEFICIARY WITH DETAILS
    public function oneBeneficiaryDetails($id) : array {
        $b = Beneficiary::query()->where('id',$id)->get()->first();

        if($b){
            $b_family = B_Family::query()->where('beneficiary_id' ,$id)->get()->first();
            $b_children = B_Children::query()->where('b_family_id' ,$b_family->id)->get()->first();
            $b_economic_s = B_EconomicSituation::query()->where('beneficiary_id' ,$id)->get()->first();
            $b_living_s = B_LivingSituation::query()->where('beneficiary_id' ,$id)->get()->first();

            $beneficiary = [
                'beneficiary' => $b,
                'family' => $b_family,
                'children' => $b_children,
                'economic' => $b_economic_s,
                'living' => $b_living_s
                ];

            $message = 'beneficiary found';
            $code = 200;
            return ['beneficiary' => $beneficiary , 'message' => $message , 'code' => $code];
        }else{
            $message = 'beneficiary NOT found';
            $code = 404;
            return ['beneficiary' => null , 'message' => $message , 'code' => $code];
        }

    }

    //UPDATE BENEFICIARY
    public function updateBeneficiaries(UpdateBeneficiaryRequest $request,$id) : array
    {

        $beneficiary = Beneficiary::find($id);

        if (!$beneficiary) {
            return [
                'beneficiary' => null,
                'message' => 'Beneficiary not found!',
                'code' => 404
            ];
        }


        DB::beginTransaction();
        try{

            $beneficiary->update([
                'first_name'=>$request['first_name'],
                'last_name'=>$request['last_name'],
                'father_name'=>$request['father_name'],
                'mother_name'=>$request['mother_name'],
                'living_status'=>$request['living_status'],
                'birth_date'=>$request['birth_date'],
                'birth_place'=>$request['birth_place'],
                'marital_status'=>$request['marital_status'],
                'educational_level'=>$request['educational_level'],
                'profession'=>$request['profession'],
                'previous_address'=>$request['previous_address'],
                'current_address'=>$request['current_address'],
                'mobile_number'=>$request['mobile_number'],
                'telephone_number'=>$request['telephone_number'],
            ]);


            $b_family = B_Family::where('beneficiary_id', $id)->first();

            if ($b_family) {
                $b_family->update([
                    'partner_name' => $request['partner_name'],
                    'partner_father_name' => $request['partner_father_name'],
                    'partner_mother_name' => $request['partner_mother_name'],
                    'partner_birth_date' => $request['partner_birth_date'],
                    'partner_birth_place' => $request['partner_birth_place'],
                    'family_members_number' => $request['family_members_number'],
                    'males_number' => $request['males_number'],
                    'female_number' => $request['female_number'],
                    'family_provider_name' => $request['family_provider_name'],
                    'family_provider_identity' => $request['family_provider_identity'],
                    'people_count_on_fp' => $request['people_count_on_fp'],
                    'under18' => $request['under18'],
                    'above18' => $request['above18'],
                    'above60' => $request['above60'],
                    'special_needs' => $request['special_needs'],
                    'special_needs_situation' => $request['special_needs_situation'],
                    'relatives_at_home' => $request['relatives_at_home']
                ]);
            }


            foreach ($request['children'] as $child) {
                if (isset($child['id'])) {
                    $b_child = B_Children::find($child['id']);
                    if ($b_child) {
                        $b_child->update([
                            'name' => $child['name'],
                            'c_birth_date' => $child['c_birth_date'],
                            'c_birth_place' => $child['c_birth_place'],
                            'educational_status' => $child['educational_status']
                        ]);
                    }
                } else {
                    B_Children::create([
                        'b_family_id' => $b_family->id,
                        'name' => $child['name'],
                        'c_birth_date' => $child['c_birth_date'],
                        'c_birth_place' => $child['c_birth_place'],
                        'educational_status' => $child['educational_status']
                    ]);
                }
            }

            $b_economicSituation = B_EconomicSituation::where('beneficiary_id', $id)->first();

            $b_economicSituation -> update([
                'beneficiary_id' => $beneficiary->id,
                'income'=>$request['income'],
                'income_source'=>$request['income_source'],
                'additional_details'=>$request['additional_details']
            ]);

            $b_livingSituation = B_LivingSituation::where('beneficiary_id', $id)->first();

            $b_livingSituation -> update([
                'beneficiary_id' => $beneficiary->id,
                'status'=>$request['status'],
                'rent'=>$request['rent'],
                'rooms_num'=>$request['rooms_num'],
                'house_situation'=>$request['house_situation']
            ]);

            $b_report = B_Report::where('b_id', $id)->first();

            $b_report -> update([
                'b_id' => $beneficiary->id,
                'aid_suggested' => $request['aid_suggested'],
                'report_author' => $request['report_author'],
                'team' => $request['team'],
                'visit_starting_date' => $request['visit_starting_date'],
                'visit_ending_date' => $request['visit_ending_date'],
                'visit_period' => $request['visit_period'],
                'day' => $request['day'],
                'date' => $request['date'],
                'final_rate' => $request['final_rate']
            ]);
            DB::commit();

            $message = 'Beneficiary updated successfully!!';
            $code = 200;

            $beneficiaryData = [
                'beneficiary' => $beneficiary,
                'beneficiary_family' => $b_family,
                'beneficiary_children' => $request['children'],
                'beneficiary_living_situation' => $b_livingSituation,
                'beneficiary_economic_situation' => $b_economicSituation,
                'report_data' => $b_report
            ];

            return ['beneficiary' => $beneficiaryData, 'message' => $message, 'code' => $code];

        } catch (\Exception $e) {
            DB::rollback();

            if ($e instanceof ValidationException) {
                $code = 422;
                $message = 'Validation failed! Make sure you entered all the data in the right way!';
                return ['beneficiary' => null, 'message' => $message, 'code' => $code];
            }

            $message = 'Beneficiary was NOT updated successfully!!';
            $code = 500;
            return ['beneficiary' => null, 'message' => $message, 'code' => $code];
        }
    }


    // Search Beneficiary By Name
    public function searchBeneficiaryByName($name): array
    {

        $nameParts = explode(' ', $name);

        $query = Beneficiary::query();

        if (count($nameParts) === 2) {
            $firstName = $nameParts[0];
            $lastName = $nameParts[1];

            $query->where('first_name', 'like', '%' . $firstName . '%')
                ->where('last_name', 'like', '%' . $lastName . '%');
        } else {
            $query->where(function ($q) use ($name) {
                $q->where('first_name', 'like', '%' . $name . '%')
                    ->orWhere('last_name', 'like', '%' . $name . '%');
            });
        }

        $b = $query->first();

        if ($b) {
            $b_family = B_Family::query()->where('beneficiary_id', $b->id)->first();
            $b_children = B_Children::query()->where('b_family_id', $b_family->id)->first();
            $b_economic_s = B_EconomicSituation::query()->where('beneficiary_id', $b->id)->first();
            $b_living_s = B_LivingSituation::query()->where('beneficiary_id', $b->id)->first();

            $beneficiary = [
                'beneficiary' => $b,
                'family' => $b_family,
                'children' => $b_children,
                'economic' => $b_economic_s,
                'living' => $b_living_s
            ];

            return [
                'beneficiary' => $beneficiary,
                'message' => 'Beneficiary found',
                'code' => 200
            ];
        } else {
            return [
                'beneficiary' => null,
                'message' => 'Beneficiary NOT found',
                'code' => 404
            ];
        }
    }





}
