<?php

namespace App\Services;

use App\Models\B_Children;
use App\Models\B_EconomicSituation;
use App\Models\B_Family;
use App\Models\B_LivingSituation;
use App\Models\B_Report;
use App\Models\Beneficiary;
use App\Models\ReferBeneficiary;
use App\Models\ReferBeneficiarychildren;
use App\Models\ReferBeneficiaryEconomicSituation;
use App\Models\ReferBeneficiaryFamily;
use App\Models\ReferBeneficiaryLivingSituation;
use App\Models\ReferOffer;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReferServices
{
    public function addReferOffer($request): array
    {

        DB::beginTransaction();
        try {
            $offer = ReferOffer::query()->create([
                'r_first_name' => $request['r_first_name'],
                'r_last_name' => $request['r_last_name'],
                'r_phone' => $request['r_phone'],
                'r_additional_details' => $request['additional_details'],
                'r_email' => $request['r_email'],
                'relation_with_beneficiary' => $request['relation_with_beneficiary'],
                'offer_status' => $request['offer_status']
            ]);

            $beneficiary = ReferBeneficiary::query()->create([
                'offer_id' => $offer->id,
                'first_name' => $request['first_name'],
                'last_name' => $request['last_name'],
                'father_name' => $request['father_name'],
                'mother_name' => $request['mother_name'],
                'living_status' => $request['living_status'],
                'birth_date' => $request['birth_date'],
                'birth_place' => $request['birth_place'],
                'marital_status' => $request['marital_status'],
                'educational_level' => $request['educational_level'],
                'profession' => $request['profession'],
                'previous_address' => $request['previous_address'],
                'current_address' => $request['current_address'],
                'mobile_number' => $request['mobile_number'],
                'telephone_number' => $request['telephone_number'],
            ]);

            $b_family = ReferBeneficiaryFamily::query()->create([
                'beneficiary_id' => $beneficiary->id,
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

            foreach ($request['children'] as $child) {
                ReferBeneficiarychildren::create([
                    'b_family_id' => $b_family->id,
                    'name' => $child['name'],
                    'c_birth_date' => $child['c_birth_date'],
                    'c_birth_place' => $child['c_birth_place'],
                    'educational_status' => $child['educational_status']
                ]);
            }

            $b_economicSituation = ReferBeneficiaryEconomicSituation::query()->create([
                'beneficiary_id' => $beneficiary->id,
                'income' => $request['income'],
                'income_source' => $request['income_source'],
                'additional_details' => $request['additional_details']
            ]);

            $b_livingSituation = ReferBeneficiaryLivingSituation::query()->create([
                'beneficiary_id' => $beneficiary->id,
                'status' => $request['status'],
                'rent' => $request['rent'],
                'rooms_num' => $request['rooms_num'],
                'house_situation' => $request['house_situation']
            ]);
            DB::commit();

            $message = 'the refer offer is successful';
            $code = 200;
            $Data = [
                'offer data:' => $offer,
                'beneficiary:' => $beneficiary,
                'beneficiary family:' => $b_family,
                'beneficiary children:' => $request['children'],
                'beneficiary living situation:' => $b_livingSituation,
                'beneficiary economic situation:' => $b_economicSituation
            ];

            return ['offer_data' => $Data, 'message' => $message, 'code' => $code];
        }catch (\Exception $e) {
            DB::rollback();

            if ($e instanceof ValidationException) {
                $code = 422;
                $message = 'Validation failed! make sure you entered all the data in the right way!';
                return ['offer_data' => null,'message' => $message ,'code' => $code];
            }
            $message = 'was NOT created successfully!!';
            $code = 500;
            return ['offer_data' => null,'message' => $message ,'code' => $code];
        }
    }

    // Show all the pending refer offer requests

    public function showAll (){
        $offers = ReferOffer::select('refer_offers.*')->where('offer_status','pending')
            ->get()->all();

        if(!empty($offers)){
            $message = 'all the pending offers!';
            $code = 200;
            return ['data' => $offers, 'message' => $message, 'code' => $code];
        }else{
            $message = 'no pending offers found!';
            $code = 404;

            return ['data' => null, 'message' => $message, 'code' => $code];
        }
    }



    public function showOne ($id){
        $offer = ReferOffer::query()->where('id','=',$id)->get()->first();

        if($offer){
                $o_beneficiary = ReferBeneficiary::where('offer_id', $offer->id)->first();
                $o_b_family = ReferBeneficiaryFamily::where('beneficiary_id', $o_beneficiary->id)->first();
                $o_b_children = ReferBeneficiarychildren::where('b_family_id', $o_b_family->id)->get();
                $o_b_economicSituation = ReferBeneficiaryEconomicSituation::where('beneficiary_id', $o_beneficiary->id)->first();
                $o_b_livingSituation = ReferBeneficiaryLivingSituation::where('beneficiary_id', $o_beneficiary->id)->first();

                $Data = [
                    'The Offer' => $offer,
                    'Beneficiary' => $o_beneficiary,
                    'Beneficiary Family' => $o_b_family,
                    'Beneficiary Children' => $o_b_children,
                    'Beneficiary Economic Situation' => $o_b_economicSituation,
                    'Beneficiary Living Situation' => $o_b_livingSituation
                ];

                $pendingOffers[] = $Data;

            $message = 'pending offers details!';
            $code = 200;

            return ['data' => $pendingOffers, 'message' => $message, 'code' => $code];
        }else{
            $message = 'no pending offers found!';
            $code = 404;

            return ['data' => null, 'message' => $message, 'code' => $code];
        }
    }



    // Accept Refer Offer ... Add the records of the accepted offer to the beneficiary ...and they become a beneficiary

    public function acceptReferOffer($id,$request): array
    {

        $offer = ReferOffer::query()->where('id',$id)->first();

        DB::beginTransaction();
        try {
            if (!is_null($offer)) {
                if ($offer->offer_status != 'accepted') {
                    $offer->update([
                        'offer_status'=>'accepted'
                    ]);

                    $o_beneficiary = ReferBeneficiary::where('offer_id', $offer->id)->first();
                    $beneficiary = Beneficiary::query()->create([
                        'first_name' => $o_beneficiary->first_name,
                        'last_name' => $o_beneficiary->last_name,
                        'father_name' => $o_beneficiary->father_name,
                        'mother_name' => $o_beneficiary->mother_name,
                        'living_status' => $o_beneficiary->living_status,
                        'birth_date' => $o_beneficiary->birth_date,
                        'birth_place' => $o_beneficiary->birth_place,
                        'marital_status' => $o_beneficiary->marital_status,
                        'educational_level' => $o_beneficiary->educational_level,
                        'profession' => $o_beneficiary->profession,
                        'previous_address' => $o_beneficiary->previous_address,
                        'current_address' => $o_beneficiary->current_address,
                        'mobile_number' => $o_beneficiary->mobile_number,
                        'telephone_number' => $o_beneficiary->telephone_number,
                    ]);


                    $o_b_family = ReferBeneficiaryFamily::where('beneficiary_id', $o_beneficiary->id)->first();
                    $b_family = B_Family::query()->create([
                        'beneficiary_id' => $beneficiary->id,
                        'partner_name' => $o_b_family->partner_name,
                        'partner_father_name' => $o_b_family->partner_father_name,
                        'partner_mother_name' => $o_b_family->partner_mother_name,
                        'partner_birth_date' => $o_b_family->partner_birth_date,
                        'partner_birth_place' => $o_b_family->partner_birth_place,
                        'family_members_number' => $o_b_family->family_members_number,
                        'males_number' => $o_b_family->males_number,
                        'female_number' => $o_b_family->female_number,
                        'family_provider_name' => $o_b_family->family_provider_name,
                        'family_provider_identity' => $o_b_family->family_provider_identity,
                        'people_count_on_fp' => $o_b_family->people_count_on_fp,
                        'under18' => $o_b_family->under18,
                        'above18' => $o_b_family->above18,
                        'above60' => $o_b_family->above60,
                        'special_needs' => $o_b_family->special_needs,
                        'special_needs_situation' => $o_b_family->special_needs_situation,
                        'relatives_at_home' => $o_b_family->relatives_at_home,
                    ]);

                    $o_b_children = ReferBeneficiarychildren::where('b_family_id', $o_b_family->id)->get();
                    foreach ($o_b_children as $child) {
                        B_Children::create([
                            'b_family_id' => $b_family->id,
                            'name' => $child->name,
                            'c_birth_date' => $child->c_birth_date,
                            'c_birth_place' => $child->c_birth_place,
                            'educational_status' => $child->educational_status
                        ]);
                    }

                    $o_b_economicSituation = ReferBeneficiaryEconomicSituation::where('beneficiary_id', $o_beneficiary->id)->first();
                    $b_economicSituation = B_EconomicSituation::query()->create([
                        'beneficiary_id' => $beneficiary->id,
                        'income' => $o_b_economicSituation->income,
                        'income_source' => $o_b_economicSituation->income_source,
                        'additional_details' => $o_b_economicSituation->additional_details,
                    ]);

                    $o_b_livingSituation = ReferBeneficiaryLivingSituation::where('beneficiary_id', $o_beneficiary->id)->first();
                    $b_livingSituation = B_LivingSituation::query()->create([
                        'beneficiary_id' => $beneficiary->id,
                        'status' => $o_b_livingSituation->status,
                        'rent' => $o_b_livingSituation->rent,
                        'rooms_num' => $o_b_livingSituation->rooms_num,
                        'house_situation' => $o_b_livingSituation->house_situation,
                    ]);

                    $o_b_report = B_Report::query()->create([
                        'b_id' => $beneficiary->id,
                        'aid_suggested' => $request['aid_suggested'],
                        'report_author' => $request['report_author'],
                        'team' => $request['team'],
                        'visit_starting_date' => $request['visit_starting_date'],
                        'visit_ending_date' => $request['visit_ending_date'],
                        'visit_period' => $request['visit_period'],
                        'day' => $request['day'],
                        'date' => $request['date'],
                        'final_rate' => $request['final_rate'],
                    ]);

                    DB::commit();

                    $message = 'offer accepted';
                    $code = 200;

                    $beneficiaryData = [
                        'Beneficiary:' => $beneficiary,
                        'Beneficiary Family:' => $b_family,
                        'Beneficiary Children:' => $o_b_children,
                        'Beneficiary Living Situation:' => $b_livingSituation,
                        'Beneficiary Economic Situation:' => $b_economicSituation,
                        'Report_data:' => $o_b_report
                    ];

                    return ['data' => $beneficiaryData, 'message' => $message, 'code' => $code];
                } else {
                    $message = 'offer is already accepted';
                    $code = 200;
                }
            } else {
                $message = 'the offer is not found!!';
                $code = 404;
            }

            return ['data' => null, 'message' => $message, 'code' => $code];
        } catch (\Exception $e) {
            DB::rollback();

            if ($e instanceof ValidationException) {
                $code = 422;
                $message = 'Validation failed! make sure you entered all the data in the right way!';
                return ['data' => null, 'message' => $message, 'code' => $code];
            }
            $message = 'beneficiary was NOT created successfully!!';
            $code = 500;
            return ['data' => null, 'message' => $message, 'code' => $code];
        }


    }


    // Reject Refer Offer ... it deletes the data from the Refer tables also

    public function rejectReferOffer($id): array
    {

        $offer = ReferOffer::query()->where('id',$id)->first();


        if (!is_null($offer)) {
            if ($offer->offer_status != 'rejected') {
                $offer->update([
                    'offer_status'=>'rejected'
                ]);

                $o_beneficiary = ReferBeneficiary::where('offer_id', $offer->id)->first();

                $o_b_family = ReferBeneficiaryFamily::where('beneficiary_id', $o_beneficiary->id)->first();

                $o_b_children = ReferBeneficiarychildren::where('b_family_id', $o_b_family->id)->get();

                if (!$o_b_children->isEmpty()) {
                    foreach ($o_b_children as $child) {
                        $child->delete();
                    }
                }
                $o_b_family->delete();

                $o_b_economicSituation = ReferBeneficiaryEconomicSituation::where('beneficiary_id', $o_beneficiary->id)->first();

                $o_b_livingSituation = ReferBeneficiaryLivingSituation::where('beneficiary_id', $o_beneficiary->id)->first();

                $o_b_economicSituation -> delete();
                $o_b_livingSituation -> delete();
                $o_beneficiary->delete();

                $message = 'offer rejected';
                $code = 200;

                $beneficiaryData = [
                    'Beneficiary:' => $o_beneficiary,
                    'Beneficiary Family:' => $o_b_family,
                    'Beneficiary Children:' => $o_b_children,
                    'Beneficiary Living Situation:' => $o_b_economicSituation,
                    'Beneficiary Economic Situation:' => $o_b_livingSituation,
                ];

                return ['data' => $beneficiaryData, 'message' => $message, 'code' => $code];
                }else {
                $message = 'offer is already rejected';
                $code = 200;
                return ['data' => null, 'message' => $message, 'code' => $code];
                }

        } else {
            $message = 'the offer is not found!!';
            $code = 404;
        }

        return ['data' => null, 'message' => $message, 'code' => $code];


    }

}
