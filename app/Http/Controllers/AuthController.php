<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterP2PRequest;
use App\Http\Requests\Auth\RegisterVolunteerRequest;
use App\Http\Responses\Response;
use App\Services\UserServices;
use http\Env\Request;
use Illuminate\Http\JsonResponse;
use Throwable;

class AuthController extends Controller
{
    private UserServices $userService ;

     public function __construct(UserServices $userService)
     {
        $this->userService = $userService ;
     }
     public function register(RegisterVolunteerRequest $request): JsonResponse
     {
        $data = [];
        try{
            $data = $this->userService->register($request->validated());
            return Response::Success($data['user'],$data['message'] );

        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message );
        }
     }

     public function login(LoginRequest $request): JsonResponse
     {
         $data = [];
         try{
             $data = $this->userService->login($request);
             return Response::Success($data['user'],$data['message'],$data['code']);
         }catch(Throwable $th){
             $message = $th->getMessage();
             return Response::Error($data,$message );
         }
     }

    public function logout(): JsonResponse
    {
        $data = [];
        try{
            $data = $this->userService->logout();
            return Response::Success($data['user'],$data['message'],$data['code']);
        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message );
        }
    }


     // *************   P2P FUNCTIONS   **************

    public function p2p_register(RegisterP2PRequest $request): JsonResponse
    {
        $data = [];
        try{
            $data = $this->userService->p2p_register($request->validated());
            return Response::Success($data['user'],$data['message'] );

        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message );
        }
    }

    // **************   Admin Login   ****************
}
