<?php

namespace App\Http\Controllers;

use App\Http\Requests\Fundraising\FundraisingDonationRequest;
use App\Http\Requests\DateRequest;
use App\Http\Requests\Pay_MethodRequest;
use App\Http\Responses\Response;
use App\Services\FundraisingService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Throwable;


class FundraisingDonationController extends Controller
{
    private FundraisingService $fundraisingService ;

    public function __construct(FundraisingService $fundraisingService)
    {
       $this->fundraisingService = $fundraisingService ;
    }

    public function fundraising_donation(FundraisingDonationRequest $request, $id): JsonResponse
     {
        $data = [];
        try{
            $data = $this->fundraisingService->fundraising_donation($request, $id);
            return Response::Success($data['donation'],$data['message'] );

        }catch(Throwable $th){
            $message = $th->getMessage();
            return Response::Error($data,$message );
        }
     }

     public function index_fundraising_donation(): JsonResponse
     {
         $data = [];
         try {
             $data = $this->fundraisingService->index_fundraising_donation();
             return Response::Success($data['donations'], $data['message'], $data['code']);
         } catch (Throwable $th) {
             $message = $th->getMessage();
             return Response::Error($data, $message);
         }
     }

     public function index_filter_date_fundraising_donation(DateRequest $request): JsonResponse
     {
         $data = [];
         try {
             $data = $this->fundraisingService->index_filter_date_fundraising_donation($request);
             return Response::Success($data['donations'], $data['message'], $data['code']);
         } catch (Throwable $th) {
             $message = $th->getMessage();
             return Response::Error($data, $message);
         }
     }

     public function index_filter_newest_fundraising_donation(): JsonResponse
     {
         $data = [];
         try {
             $data = $this->fundraisingService->index_filter_newest_fundraising_donation();
             return Response::Success($data['donations'], $data['message'], $data['code']);
         } catch (Throwable $th) {
             $message = $th->getMessage();
             return Response::Error($data, $message);
         }
     }

     public function index_filter_amount_fundraising_donation(): JsonResponse
     {
         $data = [];
         try {
             $data = $this->fundraisingService->index_filter_amount_fundraising_donation();
             return Response::Success($data['donations'], $data['message'], $data['code']);
         } catch (Throwable $th) {
             $message = $th->getMessage();
             return Response::Error($data, $message);
         }
     }

     public function index_filter_electronic_or_cash_payment_fundraising_donation(Pay_MethodRequest $request): JsonResponse
     {
         $data = [];
         try {
             $data = $this->fundraisingService->index_filter_electronic_or_cash_payment_fundraising_donation($request);
             return Response::Success($data['donations'], $data['message'], $data['code']);
         } catch (Throwable $th) {
             $message = $th->getMessage();
             return Response::Error($data, $message);
         }
     }

     public function show_fundraising_donation($fundraising_id): JsonResponse
     {
         $data = [];
         try {
             $data = $this->fundraisingService->show_fundraising_donation($fundraising_id);
             return Response::Success($data['donations'], $data['message'], $data['code']);
         } catch (Throwable $th) {
             $message = $th->getMessage();
             return Response::Error($data, $message);
         }
     }

     public function show_filter_date_fundraising_donation(DateRequest $request, $fundraising_id): JsonResponse
     {
         $data = [];
         try {
             $data = $this->fundraisingService->show_filter_date_fundraising_donation($request, $fundraising_id);
             return Response::Success($data['donations'], $data['message'], $data['code']);
         } catch (Throwable $th) {
             $message = $th->getMessage();
             return Response::Error($data, $message);
         }
     }

     public function show_filter_newest_fundraising_donation($fundraising_id): JsonResponse
     {
         $data = [];
         try {
             $data = $this->fundraisingService->show_filter_newest_fundraising_donation($fundraising_id);
             return Response::Success($data['donations'], $data['message'], $data['code']);
         } catch (Throwable $th) {
             $message = $th->getMessage();
             return Response::Error($data, $message);
         }
     }

     public function show_filter_amount_fundraising_donation($fundraising_id): JsonResponse
     {
         $data = [];
         try {
             $data = $this->fundraisingService->show_filter_amount_fundraising_donation($fundraising_id);
             return Response::Success($data['donations'], $data['message'], $data['code']);
         } catch (Throwable $th) {
             $message = $th->getMessage();
             return Response::Error($data, $message);
         }
     }

     public function show_filter_electronic_or_cash_payment_fundraising_donation(Pay_MethodRequest $request, $fundraising_id): JsonResponse
     {
         $data = [];
         try {
             $data = $this->fundraisingService->show_filter_electronic_or_cash_payment_fundraising_donation($request, $fundraising_id);
             return Response::Success($data['donations'], $data['message'], $data['code']);
         } catch (Throwable $th) {
             $message = $th->getMessage();
             return Response::Error($data, $message);
         }
     }

}
