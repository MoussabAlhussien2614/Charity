<?php

namespace App\Services;

use App\Models\Participation;
use App\Models\P_Donation;
use Illuminate\Support\Facades\Storage;
use App\Models\P_D_Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class P_DonationService


{
    public function store_P_D_category(Request $request): array
    {
        $category = P_D_Category::query()->create([
        'name'=>$request['name'],
        ]);
        $message = "Category created successfully";
        return [
            'category' => $category,
            'message' => $message,
            ];

    }

    public function index_P_D_category(): array
    {
        $categories = P_D_Category::query()->get()->all();

        if (!is_null($categories) && !empty($categories)) {
            $message = "All categories";
            $code = 200;
        } else {
            $message = "no categories";
            $code = 404;
        }

        return ['categories' => $categories, 'message' => $message, 'code' => $code];
    }

    public function show_P_D_category($id): array
    {
        $category = P_D_Category::query()->find($id);

        if (!is_null($category) && !empty($category)) {
            $message = "successfuly";
            $code = 200;
        } else {
            $message = "not found category";
            $code = 404;
        }

        return ['category' => $category, 'message' => $message, 'code' => $code];
    }

    public function update_P_D_category(Request $request ,$id): array
    {
        $category = P_D_Category::find($id);

        if (!is_null($category) && !empty($category)) {
            $category->update([
                'name'=>$request['name'],
            ]);

            $message = "success update";
            $code = 200;
        } else {
            $message = "not found category";
            $code = 404;
        }

        return ['category' => $category, 'message' => $message, 'code' => $code];
    }


    public function delete_P_D_category($id): array
    {
        $category = P_D_Category::find($id);

        if (!is_null($category) && !empty($category)) {
            $category->delete();

            $message = "destroyed successfully";
            $code = 200;
        } else {
            $message = "not found category";
            $code = 404;
        }

        return ['category' => null, 'message' => $message, 'code' => $code];
    }


    //  P_donation ///

    public function store_P_donation(Request $request): array
    {

        $category = P_D_Category::find($request['category_id']);

        if (!$category) {
            // Return an error message if the category does not exist

            $message = "Category not found";
            return [
                'donation' => null,
                'message' => $message,
            ];
        }
        $donation = P_Donation::query()->create([
            'category_id'=>$request['category_id'],
            'item'=>$request['item'],
            'item_description'=>$request['item_description'],
            'first_name'=>$request['first_name'],
            'last_name'=>$request['last_name'],
            'address'=>$request['address'],
            'date'=>$request['date'],
            'phone_num'=>$request['phone_num'],

        ]);
        $message = "Donation created successfully";
        return [
            'donation' => $donation,
            'message' => $message,
            ];

    }

    public function index_P_Donation(): array
    {
        $donations = P_Donation::query()->get()->all();

        if (!is_null($donations) && !empty($donations)) {
            $message = "All Donations";
            $code = 200;
        } else {
            $message = "no donations";
            $code = 404;
        }

        return ['donations' => $donations, 'message' => $message, 'code' => $code];
    }

    public function show_P_Donation($id): array
    {
        $donation = P_Donation::query()->find($id);

        if (!is_null($donation) && !empty($donation)) {
            $message = "successfuly";
            $code = 200;
        } else {
            $message = "not found donation";
            $code = 404;
        }

        return ['donation' => $donation, 'message' => $message, 'code' => $code];
    }

    public function store_P_donation_chairty(Request $request ): array
    {
        $category = P_D_Category::find($request['category_id']);

        if (!$category) {
            // Return an error message if the category does not exist
            return [
                'message' => 'Category not found',
                'error' => true
            ];
        }
        $donation = P_Donation::query()->create([
            'category_id'=>$request['category_id'],
            'item'=>$request['item'],
            'item_description'=>$request['item_description'],
            'first_name'=>$request['first_name'],
            'last_name'=>$request['last_name'],
            'address'=>$request['address'],
            'date'=>$request['date'],
            'phone_num'=>$request['phone_num'],

        ]);

        $donation->update([
            'status'=>'accept',
        ]);
        $message = "Donation created successfully";
        return [
            'donation' => $donation,
            'message' => $message,
            ];

            return ['donation' => $donation, 'message' => $message];
    }

    public function accept($id): array
    {
        $donation = P_Donation::find($id);

        if (!is_null($donation) && !empty($donation) ) {

                if($donation->status != 'accept'){

                    $donation->update([
                        'status'=>'accept',
                    ]);;

                    $message = "success update";
                    $code = 200;

                }else{
                    $message = "its already accept";
                    $code = 200;
                }

        } else {
            $message = "not found category";
            $code = 404;
        }

        return ['donation' => $donation, 'message' => $message, 'code' => $code];

    }

    public function refuse($id): array
    {
        $donation = P_Donation::find($id);

        if (!is_null($donation) && !empty($donation)) {

            if($donation->status != 'refuse'){

                $donation->update([
                    'status'=>'refuse',
                ]);;

                $message = "success update";
                $code = 200;

            }else{
                $message = "its already refuse";
                $code = 200;
            }

        } else {
            $message = "not found category";
            $code = 404;
        }

        return ['donation' => $donation, 'message' => $message, 'code' => $code];
    }


    public function show_P_Donations_accept(): array
    {
        $donations = P_Donation::query()->where('status', 'accept')->get()->all();

        if (!is_null($donations) && !empty($donations)) {

            $message = "All Accept the donations";
            $code = 200;
        } else {
            $message = "not found donations";
            $code = 404;
        }

        return ['donations' => $donations, 'message' => $message, 'code' => $code];
    }
    public function show_P_Donations_wait(): array
    {
        $donations = P_Donation::query()->where('status', 'wait')->get()->all();

        if (!is_null($donations) && !empty($donations)) {

            $message = "All Wait the donations";
            $code = 200;
        } else {
            $message = "not found donations";
            $code = 404;
        }

        return ['donations' => $donations, 'message' => $message, 'code' => $code];
    }
    public function show_P_Donations_refuse(): array
    {
        $donations = P_Donation::query()->where('status', 'refuse')->get()->all();

        if (!is_null($donations) && !empty($donations)) {

            $message = "All Refuse the donations";
            $code = 200;
        } else {
            $message = "not found donations";
            $code = 404;
        }

        return ['donations' => $donations, 'message' => $message, 'code' => $code];
    }
    // public function show_suitable_beneficiaries(): array
    // {
    //     $category = P_Donation::find($id);

    //     if (!is_null($category) && !empty($category)) {
    //         $category->delete();

    //         $message = "destroyed successfully";
    //         $code = 200;
    //     } else {
    //         $message = "not found category";
    //         $code = 404;
    //     }

    //     return ['category' => null, 'message' => $message, 'code' => $code];
    // }

}
