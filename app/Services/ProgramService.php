<?php

namespace App\Services;

use App\Models\Programs;
use Illuminate\Support\Facades\Storage;
use App\Models\P_D_Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProgramService


{

    public function store_program(Request $request): array
    {

        $photo = '';
        if ($request->hasFile('photo')) {
            $photo  = $request->file('photo')->store('public/images');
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
                $photo  = $request->file('photo')->store('public/images');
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
}
