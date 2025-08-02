<?php

namespace App\Services\KYC;

use App\Facades\AML;
use App\Helpers\AMLBotHelper;
use App\Http\Integrations\AMLBot\Requests\ApplicantRequest;
use App\Http\Integrations\AMLBot\Requests\FormRequest;
use App\Http\Integrations\AMLBot\Requests\GetVerificationRequest;
use App\Models\User;
use App\Models\UserVerification;
use Illuminate\Http\JsonResponse;
// use Illuminate\Http\Exceptions\HttpResponseException;

class AMLService
{
    private int $errorStatus = 406;

    public function form(array $input): JsonResponse
    {
        $user_id = $input['user_id'];

        $request = AMLBotHelper::formRequest(User::find($user_id));

        if ($request->verification instanceof UserVerification) {
            return response()->json([
                'form_url' => $request->url,
            ]);
        }

        return response()->json([
            'status' => 'error',
            'message' => 'response failed',
        ], $this->errorStatus);
    }

    public function callback(array $input): JsonResponse
    {
        return match ($input['type']) {
            'VERIFICATION_STATUS_CHANGED' => $this->verificationStatusChanged($input),
            'VERIFICATION_COMPLETED' => $this->verificationCompleted($input),
            default => response()->json([
                'status' => 'error',
            ], $this->errorStatus),
        };
    }

    public function applicant(array $input): JsonResponse
    {
        $userVerification = UserVerification::whereApplicantId($input['applicant_id'])->first();

        if (empty($userVerification) || empty($userVerification->applicant_id)) {
            return response()->json([
                'status' => 'error',
                'message' => 'applicant failed',
            ], $this->errorStatus);
        }

        $response = AML::send(new ApplicantRequest($userVerification->applicant_id));

        if ($response->status() === 200) {
            return response()->json($response->array());
        }

        return response()->json([
            'status' => 'error',
        ], $this->errorStatus);
    }

    public function getVerification($user_id)
    {
        $userVerification = UserVerification::find($user_id);

        if (empty($userVerification) || empty($userVerification->verification_id)) {
            return response()->json([
                'status' => 'error',
                'message' => 'verification failed',
            ], $this->errorStatus);
        }

        $response = AML::send(new GetVerificationRequest($userVerification->verification_id));

        if ($response->status() === 200) {
            $userVerification->status = $response->object()->status;
            $userVerification->save();

            return response()->json($response->body());
        }
    }

    private function verificationStatusChanged($input): JsonResponse
    {
        $verification = $this->findByVerificationId($input['verification_id']);

        if (empty($verification)) {
            return response()->json([
                'status' => 'error',
            ], $this->errorStatus);
        }

        $verification->update([
            'applicant_id' => $input['applicant_id'],
            'status' => $input['verification_status'],
        ]);

        return response()->json(['status' => 'done']);
    }

    private function verificationCompleted($input): JsonResponse
    {
        $verification = $this->findByVerificationId($input['verification_id']);

        if (empty($verification)) {
            return response()->json([
                'status' => 'error',
            ], $this->errorStatus);
        }

        $verification->update([
            'status' => $input['status'],
            'verified' => $input['verified'],
        ]);

        return response()->json(['status' => 'done']);
    }

    private function findByVerificationId($verification_id)
    {
        return UserVerification::whereVerificationId($verification_id)->first();
    }
}
