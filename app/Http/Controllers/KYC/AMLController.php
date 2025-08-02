<?php

namespace App\Http\Controllers\KYC;

use App\Http\Requests\KYC\IndexRequest;
use App\Services\KYC\AMLService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AMLController
{
    private int $errorStatus = 406;

    public function __construct(
        private readonly AMLService $service,
    ) {
    }

    public function form(IndexRequest $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors(),
            ], $this->errorStatus);
        }

        return $this->service->form($request->all());
    }

    public function callback(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'type' => 'required',
            'request_id' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
            ], $this->errorStatus);
        }

        return $this->service->callback($request->all());
    }

    public function applicant(IndexRequest $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'applicant_id' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
            ], $this->errorStatus);
        }

        return $this->service->applicant($request->all());
    }

    public function getVerification(IndexRequest $request): ?JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required',
        ]);

        $user_id = null;

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'send user_id',
            ]);
        } else {
            $user_id = $request->get('user_id');
        }

        return $this->service->getVerification($user_id);
    }
}
