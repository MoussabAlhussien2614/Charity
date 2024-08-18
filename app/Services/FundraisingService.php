<?php

namespace App\Services;

use App\Models\Fundraisings;
use Illuminate\Support\Facades\Storage;
use App\Models\Fundraising_donation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;


class FundraisingService


{

    public function store_fundraising(Request $request): array
    {

        $imageName = time() .'.'. $request->photo->extension();
        $request->photo->move(public_path('images'),$imageName);
        $imageURL = URL::asset('images/' . $imageName);

        $fundraising = Fundraisings::query()->create([
            'name'=>$request['name'],
            'photo'=>$imageURL,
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
                $imageName = time() .'.'. $request->photo->extension();
                $request->photo->move(public_path('images'),$imageName);
                $imageURL = URL::asset('images/' . $imageName);
            }else {
                $imageURL = $fundraising->photo ;
            }

            $fundraising->update([

                'name'=>$request['name'],
                'photo'=>$imageURL,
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


    public function fundraising_donation(Request $request, $id): array
    {
        $fundraising = Fundraisings::find($id);

    if (!is_null($fundraising) && !empty($fundraising)) {
        $donationData = [
            'fundraising_id' => $id,
            'first_name' => $request['first_name'],
            'last_name' => $request['last_name'],
            'phone_num' => $request['phone_num'],
            'pay_date' => now(),
            'pay_method' => $request['pay_method'],
            'amount' => $request['amount'],
        ];

        if ($request['pay_method'] == 'electronic_payment') {
            $donationData['Electronic_payment'] = $request['Electronic_payment'];
        } else if ($request['pay_method'] == 'cash_by_anybody') {
            $donationData['region_id'] = $request['region_id'];
            $donationData['street'] = $request['street'];
            $donationData['details'] = $request['details'];
        }
        if( $fundraising->status == 1){
            if($request['amount'] <= $fundraising->remaining_amount ){
                $donation = Fundraising_donation::create($donationData);
                $newRemainingAmount = $fundraising->remaining_amount - $request['amount'];
                $fundraising->remaining_amount = $newRemainingAmount;
                $fundraising->current_percentage = (($fundraising->goal - $newRemainingAmount) / $fundraising->goal) * 100;

                    if($fundraising->remaining_amount == 0){
                        $fundraising->status = 0;
                        $fundraising->save();
                    }


                $message = "donation created successfully";
            }else{
                $donation = null;
                $message = "the amount bigger than the remaining amount  ";
            }
        }else{
            $donation = null;
            $message = "the fundraising amount is completed  ";
        }


        return [
            'donation' => $donation,
            'message' => $message,
        ];
    } else {
        $message = "not found fundraising";
        return [
            'donation' => null,
            'message' => $message,
        ];
    }

    }

    public function index_fundraising_donation(): array
    {
        $donations = Fundraising_donation::all();

        $processedDonations = $donations->map(function ($donation) {
            if ($donation->pay_method === 'Electronic_payment') {
                unset($donation->region_id, $donation->street, $donation->details);
            } elseif ($donation->pay_method === 'cash_by_anybody') {
                unset($donation->Electronic_payment);
            }
            return $donation;
        });

        return [
            'donations' => $processedDonations,
            'message' => 'All fundraising donations',
            'code' => 200
        ];
    }

    public function index_filter_date_fundraising_donation(Request $request): array
    {

        $donations = Fundraising_donation::whereBetween('pay_date', [$request->start_date, $request->end_date])->get();

        $processedDonations = $donations->map(function ($donation) {
            if ($donation->pay_method === 'Electronic_payment') {
                unset($donation->region_id, $donation->street, $donation->details);
            } elseif ($donation->pay_method === 'cash_by_anybody') {
                unset($donation->Electronic_payment);
            }
            return $donation;
        });

        return [
            'donations' => $processedDonations,
            'message' => 'Fundraising donations filtered by date',
            'code' => 200
        ];
    }

    public function index_filter_newest_fundraising_donation(): array
    {
        $donations = Fundraising_donation::orderBy('created_at', 'desc')->get();

        $processedDonations = $donations->map(function ($donation) {
            if ($donation->pay_method === 'Electronic_payment') {
                unset($donation->region_id, $donation->street, $donation->details);
            } elseif ($donation->pay_method === 'cash_by_anybody') {
                unset($donation->Electronic_payment);
            }
            return $donation;
        });

        return [
            'donations' => $processedDonations,
            'message' => 'Newest fundraising donations',
            'code' => 200
        ];
    }

    public function index_filter_amount_fundraising_donation(): array
    {
        $donations = Fundraising_donation::orderBy('amount', 'desc')->get();

        $processedDonations = $donations->map(function ($donation) {
            if ($donation->pay_method === 'Electronic_payment') {
                unset($donation->region_id, $donation->street, $donation->details);
            } elseif ($donation->pay_method === 'cash_by_anybody') {
                unset($donation->Electronic_payment);
            }
            return $donation;
        });

        return [
            'donations' => $processedDonations,
            'message' => 'Fundraising donations filtered by amount',
            'code' => 200
        ];
    }

    public function index_filter_electronic_or_cash_payment_fundraising_donation(Request $request): array
    {

        $donations = Fundraising_donation::where('pay_method', $request->pay_method)->get();

        $processedDonations = $donations->map(function ($donation) {
            if ($donation->pay_method === 'Electronic_payment') {
                unset($donation->region_id, $donation->street, $donation->details);
            } elseif ($donation->pay_method === 'cash_by_anybody') {
                unset($donation->Electronic_payment);
            }
            return $donation;
        });

        return [
            'donations' => $processedDonations,
            'message' => 'Fundraising donations filtered by payment method',
            'code' => 200
        ];
    }

    public function show_fundraising_donation($id): array
    {
        $fundraising = Fundraisings::find($id);

        if (!is_null($fundraising) && !empty($fundraising)) {

            $donations = $fundraising->Fundraising_donations;

            $processedDonations = $donations->map(function ($donation) {
                if ($donation->pay_method === 'Electronic_payment') {
                    unset($donation->region_id, $donation->street, $donation->details);
                } elseif ($donation->pay_method === 'cash_by_anybody') {
                    unset($donation->Electronic_payment);
                }
                return $donation;
            });

            return [
                'donations' => $processedDonations,
                'message' => 'Donations for specific fundraising',
                'code' => 200
            ];

        }else{
            return [
                'donations' => null,
                'message' => 'Fundraising not found',
                'code' => 404
            ];
        }


    }

    public function show_filter_date_fundraising_donation(Request $request, $id): array
    {

        $fundraising = Fundraisings::find($id);

        if (!is_null($fundraising) && !empty($fundraising)) {

            $donations = $fundraising->Fundraising_donations()->whereBetween('pay_date', [$request->start_date, $request->end_date])->get();

            $processedDonations = $donations->map(function ($donation) {
                if ($donation->pay_method === 'Electronic_payment') {
                    unset($donation->region_id, $donation->street, $donation->details);
                } elseif ($donation->pay_method === 'cash_by_anybody') {
                    unset($donation->Electronic_payment);
                }
                return $donation;
            });

            return [
                'donations' => $processedDonations,
                'message' => 'Fundraising donations filtered by date',
                'code' => 200
            ];

        }else{
            return [
                'donations' => null,
                'message' => 'Fundraising not found',
                'code' => 404
            ];
        }


    }

    public function show_filter_newest_fundraising_donation($id): array
    {
        $fundraising = Fundraisings::find($id);

        if (!is_null($fundraising) && !empty($fundraising)) {

            $donations = $fundraising->Fundraising_donations()->orderBy('created_at', 'desc')->get();

            $processedDonations = $donations->map(function ($donation) {
                if ($donation->pay_method === 'Electronic_payment') {
                    unset($donation->region_id, $donation->street, $donation->details);
                } elseif ($donation->pay_method === 'cash_by_anybody') {
                    unset($donation->Electronic_payment);
                }
                return $donation;
            });

            return [
                'donations' => $processedDonations,
                'message' => 'Newest fundraising donations',
                'code' => 200
            ];

        }else{
            return [
                'donations' => null,
                'message' => 'Fundraising not found',
                'code' => 404
            ];
        }


    }

    public function show_filter_amount_fundraising_donation($id): array
    {
        $fundraising = Fundraisings::find($id);

        if (!is_null($fundraising) && !empty($fundraising)) {

            $donations = $fundraising->Fundraising_donations()->orderBy('amount', 'desc')->get();

            $processedDonations = $donations->map(function ($donation) {
                if ($donation->pay_method === 'Electronic_payment') {
                    unset($donation->region_id, $donation->street, $donation->details);
                } elseif ($donation->pay_method === 'cash_by_anybody') {
                    unset($donation->Electronic_payment);
                }
                return $donation;
            });

            return [
                'donations' => $processedDonations,
                'message' => 'Fundraising donations filtered by amount',
                'code' => 200
            ];

        }else{
            return [
                'donations' => null,
                'message' => 'Fundraising not found',
                'code' => 404
            ];
        }


    }

    public function show_filter_electronic_or_cash_payment_fundraising_donation(Request $request, $id): array
    {

        $fundraising = Fundraisings::find($id);

        if (!is_null($fundraising) && !empty($fundraising)) {

            $donations = $fundraising->Fundraising_donations()->where('pay_method', $request->pay_method)->get();

            $processedDonations = $donations->map(function ($donation) {
                if ($donation->pay_method === 'Electronic_payment') {
                    unset($donation->region_id, $donation->street, $donation->details);
                } elseif ($donation->pay_method === 'cash_by_anybody') {
                    unset($donation->Electronic_payment);
                }
                return $donation;
            });

            return [
                'donations' => $processedDonations,
                'message' => 'Fundraising donations filtered by payment method',
                'code' => 200
            ];

        }else{

            return [
                'donations' => null,
                'message' => 'Fundraising not found',
                'code' => 404
            ];
        }


    }
}
