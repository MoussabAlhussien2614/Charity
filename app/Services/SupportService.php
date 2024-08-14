<?php

namespace App\Services;

use App\Models\Support;
use Illuminate\Support\Facades\Storage;

use App\Models\Support_category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;

class SupportService


{
    public function store_S_category(Request $request): array
    {
        $imageName = time() .'.'. $request->photo->extension();
        $request->photo->move(public_path('images'),$imageName);
        $imageURL = URL::asset('images/' . $imageName);

        $category = Support_category::query()->create([
        'name'=>$request['name'],
        'photo'=>$imageURL
        ]);
        $message = "Category created successfully";
        return [
            'category' => $category,
            'message' => $message,
            ];

    }

    public function index_S_category(): array
    {
        $categories = Support_category::query()->get()->all();

        if (!is_null($categories) && !empty($categories)) {
            $message = "All categories";
            $code = 200;
        } else {
            $message = "no categories";
            $code = 404;
        }

        return ['categories' => $categories, 'message' => $message, 'code' => $code];
    }

    public function show_S_category($id): array
    {
        $category = Support_category::with('supports')->find($id);

        if (!is_null($category) && !empty($category)) {

            $message = "successfuly";
            $code = 200;
        } else {
            $message = "not found category";
            $code = 404;
        }

        return ['category' => $category, 'message' => $message, 'code' => $code];
    }

    public function update_S_category(Request $request ,$id): array
    {
        $category = Support_category::find($id);


        if (!is_null($category) && !empty($category)) {

            if ($request->hasFile('photo')) {
                $imageName = time() .'.'. $request->photo->extension();
                $request->photo->move(public_path('images'),$imageName);
                $imageURL = URL::asset('images/' . $imageName);
            }else{
                $imageURL  = $category->photo ;
            }

            $category->update([
                'name'=>$request['name'],
                'photo'=>$imageURL
            ]);

            $message = "success update";
            $code = 200;
        } else {
            $message = "not found category";
            $code = 404;
        }

        return ['category' => $category, 'message' => $message, 'code' => $code];
    }


    public function delete_S_category($id): array
    {
        $category = Support_category::find($id);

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

    public function store_support(Request $request): array
    {

        $category = Support_category::find($request['category_id']);

        if (!$category) {
            // Return an error message if the category does not exist

            $message = "Category not found";
            return [
                'donation' => null,
                'message' => $message,
            ];
        }
        $support = Support::query()->create([
            'category_id'=>$request['category_id'],
            'item'=>$request['item'],
            'item_description'=>$request['item_description'],
            'first_name'=>$request['first_name'],
            'last_name'=>$request['last_name'],
            'address'=>$request['address'],
            'date'=>$request['date'],
            'phone_num'=>$request['phone_num'],

        ]);
        $message = "support created successfully";
        return [
            'support' => $support,
            'message' => $message,
            ];

    }

    public function index_support(): array
    {
        $supports = Support::query()->get()->all();

        if (!is_null($supports) && !empty($supports)) {
            $message = "All supports";
            $code = 200;
        } else {
            $message = "no supports";
            $code = 404;
        }

        return ['supports' => $supports, 'message' => $message, 'code' => $code];
    }

    public function show_support($id): array
    {
        $support = Support::query()->find($id);

        if (!is_null($support) && !empty($support)) {
            $message = "successfuly";
            $code = 200;
        } else {
            $message = "not found support";
            $code = 404;
        }

        return ['support' => $support, 'message' => $message, 'code' => $code];
    }

    // public function store_P_donation_chairty(Request $request ): array
    // {
    //     $category = Support_category::find($request['category_id']);

    //     if (!$category) {
    //         // Return an error message if the category does not exist
    //         return [
    //             'message' => 'Category not found',
    //             'error' => true
    //         ];
    //     }
    //     $donation = Support::query()->create([
    //         'category_id'=>$request['category_id'],
    //         'item'=>$request['item'],
    //         'item_description'=>$request['item_description'],
    //         'first_name'=>$request['first_name'],
    //         'last_name'=>$request['last_name'],
    //         'address'=>$request['address'],
    //         'date'=>$request['date'],
    //         'phone_num'=>$request['phone_num'],

    //     ]);

    //     $donation->update([
    //         'status'=>'accept',
    //     ]);
    //     $message = "Donation created successfully";

    //         return ['donation' => $donation, 'message' => $message];
    // }

    public function accept($id): array
    {
        $support = Support::find($id);

        if (!is_null($support) && !empty($support) ) {

                if($support->status != 'accept'){

                    $support->update([
                        'status'=>'accept',
                    ]);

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

        return ['support' => $support, 'message' => $message, 'code' => $code];

    }

    public function refuse($id): array
    {
        $support = Support::find($id);

        if (!is_null($support) && !empty($support)) {

            if($support->status != 'refuse'){

                $support->update([
                    'status'=>'refuse',
                ]);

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

        return ['support' => $support, 'message' => $message, 'code' => $code];
    }


    public function show_supports_accept(): array
    {
        $supports = Support::query()->where('status', 'accept')->get()->all();

        if (!is_null($supports) && !empty($supports)) {

            $message = "All Accept the supports";
            $code = 200;
        } else {
            $message = "not found supports";
            $code = 404;
        }

        return ['supports' => $supports, 'message' => $message, 'code' => $code];
    }
    public function show_supports_wait(): array
    {
        $supports = Support::query()->where('status', 'wait')->get()->all();

        if (!is_null($supports) && !empty($supports)) {

            $message = "All Wait the supports";
            $code = 200;
        } else {
            $message = "not found supports";
            $code = 404;
        }

        return ['supports' => $supports, 'message' => $message, 'code' => $code];
    }
    public function show_supports_refuse(): array
    {
        $supports = Support::query()->where('status', 'refuse')->get()->all();

        if (!is_null($supports) && !empty($supports)) {

            $message = "All Refuse the supports";
            $code = 200;
        } else {
            $message = "not found supports";
            $code = 404;
        }

        return ['supports' => $supports, 'message' => $message, 'code' => $code];
    }
}
