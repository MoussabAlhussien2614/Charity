<?php

namespace App\Services;

use App\Models\Programs;
use Illuminate\Support\Facades\Storage;
use App\Models\Program_donation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProgramService


{

    public function store_program(Request $request): array
    {

        $photo = '';
        if ($request->hasFile('photo')) {
            $photoPath  = $request->file('photo')->store('public/images');
           $photo =  asset('storage/' . str_replace('public/', '',  $photoPath));
        }
        $program = Programs::query()->create([
            'name'=>$request['name'],
            'photo'=>$photo,
            'caption'=>$request['caption'],

        ]);

        $message = "Program created successfully";
        return [
            'program' => $program,
            'message' => $message,
            ];

    }

    public function index_program(): array
    {
        $programs = Programs::query()->get()->all();

        if (!is_null($programs) && !empty($programs)) {
            $message = "All programs";
            $code = 200;
        } else {
            $message = "no progrsam";
            $code = 404;
        }

        return ['programs' => $programs, 'message' => $message, 'code' => $code];
    }

    public function show_program($id): array
    {
        $program = Programs::query()->find($id);

        if (!is_null($program) && !empty($program)) {
            $message = "successfuly";
            $code = 200;
        } else {
            $message = "not found program";
            $code = 404;
        }

        return ['program' => $program, 'message' => $message, 'code' => $code];
    }

    public function update_program(Request $request ,$id): array
    {
        $program = Programs::find($id);

        if (!is_null($program) && !empty($program)) {

            if ($request->hasFile('photo')) {
                Storage::delete($program->photo);
                $photoPath  = $request->file('photo')->store('public/images');
                $photo =  asset('storage/' . str_replace('public/', '',  $photoPath));
            }else{
                $photo  = $program->photo ;
            }

            $program->update([

            'name'=>$request['name'],
            'photo'=>$photo,
            'caption'=>$request['caption'],

            ]);

            $message = "success update";
            $code = 200;
        } else {
            $message = "not found program";
            $code = 404;
        }

        return ['program' => $program, 'message' => $message, 'code' => $code];
    }


    public function delete_program($id): array
    {
        $program = Programs::find($id);

        if (!is_null($program) && !empty($program)) {
            $program->delete();

            $message = "destroyed successfully";
            $code = 200;
        } else {
            $message = "not found program";
            $code = 404;
        }

        return ['program' => null, 'message' => $message, 'code' => $code];
    }

    public function program_donation(Request $request, $id): array
    {

        $program = Programs::find($id);

        if (!is_null($program) && !empty($program)) {
            $donationData = [
                'program_id' => $id,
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

            $donation = Program_donation::create($donationData);

            $program->current_amount += $request['amount'];
            $program->save();

            $message = "donation created successfully";
            return [
                'donation' => $donation,
                'message' => $message,
            ];
        } else {
            $message = "not found program";
            return [
                'donation' => null,
                'message' => $message,
            ];
        }

    }

    public function index_program_donation(): array
    {
        $donations = Program_donation::all();

        $processedDonations = $donations->map(function ($donation) {
            if ($donation->pay_method === 'Electronic_payment') {
                unset($donation->region_id, $donation->street, $donation->details);
            } elseif ($donation->pay_method === 'cash_by_anybody') {
                unset($donation->Electronic_payment);
            }
            return $donation;
        });

        $message = " All donations on programs";
        $code = 200;
        return ['donations' => $processedDonations, 'message' => $message, 'code' => $code];

    }
    public function index_filter_date_program_donation(Request $request): array
    {

        $donations = Program_donation::whereBetween('pay_date', [$request->start_date, $request->end_date])->get();

        $processedDonations = $donations->map(function ($donation) {
            if ($donation->pay_method === 'Electronic_payment') {
                unset($donation->region_id, $donation->street, $donation->details);
            } elseif ($donation->pay_method === 'cash_by_anybody') {
                unset($donation->Electronic_payment);
            }
            return $donation;
        });

        $message = " All donations on programs with specific date";
        $code = 200;
        return ['donations' => $processedDonations, 'message' => $message, 'code' => $code];

    }

    public function index_filter_newest_program_donation(): array
    {
        $donations = Program_donation::orderBy('pay_date', 'desc')->get();

        $processedDonations = $donations->map(function ($donation) {
            if ($donation->pay_method === 'Electronic_payment') {
                unset($donation->region_id, $donation->street, $donation->details);
            } elseif ($donation->pay_method === 'cash_by_anybody') {
                unset($donation->Electronic_payment);
            }
            return $donation;
        });

        $message = " All donations on programs order by date ";
        $code = 200;
        return ['donations' => $processedDonations, 'message' => $message, 'code' => $code];

    }

    public function index_filter_amount_program_donation(): array
    {
        $donations = Program_donation::orderBy('amount', 'desc')->get();

        $processedDonations = $donations->map(function ($donation) {
            if ($donation->pay_method === 'Electronic_payment') {
                unset($donation->region_id, $donation->street, $donation->details);
            } elseif ($donation->pay_method === 'cash_by_anybody') {
                unset($donation->Electronic_payment);
            }
            return $donation;
        });

        $message = " All donations on programs order by amount ";
        $code = 200;
        return ['donations' => $processedDonations, 'message' => $message, 'code' => $code];

    }

    public function index_filter_electronic_or_cash_payment_program_donation(Request $request): array
    {

        $donations = Program_donation::where('pay_method', $request->pay_method)->get();

        $processedDonations = $donations->map(function ($donation) {
            if ($donation->pay_method === 'Electronic_payment') {
                unset($donation->region_id, $donation->street, $donation->details);
            } elseif ($donation->pay_method === 'cash_by_anybody') {
                unset($donation->Electronic_payment);
            }
            return $donation;
        });

        $message = " All donations on programs with specific pay_method ";
        $code = 200;
        return ['donations' => $processedDonations, 'message' => $message, 'code' => $code];

    }

    public function show_program_donation($id): array
    {
        $program = Programs::find($id);

        if (!is_null($program) && !empty($program)) {
            $donations = $program->Program_donations;

            $processedDonations = $donations->map(function ($donation) {
                if ($donation->pay_method === 'Electronic_payment') {
                    unset($donation->region_id, $donation->street, $donation->details);
                } elseif ($donation->pay_method === 'cash_by_anybody') {
                    unset($donation->Electronic_payment);
                }
                return $donation;
            });

            $message = " donations on specific program  ";
            $code = 200;
            return ['donations' => $processedDonations, 'message' => $message, 'code' => $code];

        } else {

            $message = "not found program";
            $code = 404;
            return ['donations' => null, 'message' => $message, 'code' => $code];

        }

    }

    public function show_filter_date_program_donation(Request $request, $id): array
    {

        $program = Programs::find($id);

        if (!is_null($program) && !empty($program)) {
            $donations = $program->Program_donations()->whereBetween('pay_date', [$request->start_date, $request->end_date])->get();

            $processedDonations = $donations->map(function ($donation) {
                if ($donation->pay_method === 'Electronic_payment') {
                    unset($donation->region_id, $donation->street, $donation->details);
                } elseif ($donation->pay_method === 'cash_by_anybody') {
                    unset($donation->Electronic_payment);
                }
                return $donation;
            });

            $message = "  donations on specific programs with specific date";
            $code = 200;
            return ['donations' => $processedDonations, 'message' => $message, 'code' => $code];

        } else {

            $message = "not found program";
            $code = 404;
            return ['donations' => null, 'message' => $message, 'code' => $code];

        }
    }

    public function show_filter_newest_program_donation($id): array
    {
        $program = Programs::find($id);

        if (!is_null($program) && !empty($program)) {
            $donations = $program->Program_donations()->orderBy('pay_date', 'desc')->get();

            $processedDonations = $donations->map(function ($donation) {
                if ($donation->pay_method === 'Electronic_payment') {
                    unset($donation->region_id, $donation->street, $donation->details);
                } elseif ($donation->pay_method === 'cash_by_anybody') {
                    unset($donation->Electronic_payment);
                }
                return $donation;
            });

            $message = "  donations on specific programs with order by date";
            $code = 200;
            return ['donations' => $processedDonations, 'message' => $message, 'code' => $code];

        } else {

            $message = "not found program";
            $code = 404;
            return ['donations' => null, 'message' => $message, 'code' => $code];

        }
    }
    public function show_filter_amount_program_donation($id): array
    {
        $program = Programs::find($id);

        if (!is_null($program) && !empty($program)) {
            $donations = $program->Program_donations()->orderBy('amount', 'desc')->get();

            $processedDonations = $donations->map(function ($donation) {
                if ($donation->pay_method === 'Electronic_payment') {
                    unset($donation->region_id, $donation->street, $donation->details);
                } elseif ($donation->pay_method === 'cash_by_anybody') {
                    unset($donation->Electronic_payment);
                }
                return $donation;
            });

             $message = "  donations on specific programs with order by amount ";
             $code = 200;
             return ['donations' => $processedDonations, 'message' => $message, 'code' => $code];

        } else {

            $message = "not found program";
            $code = 404;
            return ['donations' => null, 'message' => $message, 'code' => $code];

        }
    }

    public function show_filter_electronic_or_cash_payment_program_donation(Request $request, $id): array
    {

        $program = Programs::find($id);

        if (!is_null($program) && !empty($program)) {
            $donations = $program->Program_donations()->where('pay_method', $request->pay_method)->get();

            $processedDonations = $donations->map(function ($donation) {
                if ($donation->pay_method === 'Electronic_payment') {
                    unset($donation->region_id, $donation->street, $donation->details);
                } elseif ($donation->pay_method === 'cash_by_anybody') {
                    unset($donation->Electronic_payment);
                }
                return $donation;
            });

            $message = "  donations on specific programs with specific pay_method";
            $code = 200;
            return ['donations' => $processedDonations, 'message' => $message, 'code' => $code];

        } else {

            $message = "not found program";
            $code = 404;
            return ['donations' => null, 'message' => $message, 'code' => $code];

        }
    }
}
