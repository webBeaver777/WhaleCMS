<?php

namespace App\Helpers;

use App\Facades\AML;
use App\Http\Integrations\AMLBot\Requests\FormRequest;
use Illuminate\Validation\ValidationException;

class AMLBotHelper
{
    private static $user;
    public static $pendingStatus = 'pending';
    public static $completedStatus = 'completed';
    /**
     * @throws ValidationException
     */
    public static function formRequest($user)
    {
        self::$user = $user;

        if (self::$user === null) {
            throw ValidationException::withMessages([
                'message' => 'User not accepted',
            ]);
        }

        // generate new form url if completed or get previous
        [$formUrl, $verification] = self::canCreateVerification()
                ? self::createVerification()
                : self::getVerification();

        return (object)[
            'url' => $formUrl,
            'verification' => $verification,
        ];
    }

    private static function createVerification()
    {
        $formUrl = null;
        $verification = null;

        $response = AML::send(new FormRequest());

        if ($response->status() === 200) {
            // store data in DB
            $verification = self::$user->verifications()->create([
                'verification_id' => $response->object()->verification_id,
                'form_token' => $response->object()->form_token,
            ]);

            $formUrl = self::getFormUrl($response->object()->form_token);
        }

        return [
            $formUrl,
            $verification,
        ];
    }

    private static function getVerification()
    {
        $verification = self::$user->verification;
        $formUrl = self::getFormUrl($verification->form_token);

        return [
            $formUrl,
            $verification,
        ];
    }

    private static function canCreateVerification(): bool
    {
        return
            empty(self::$user->verification)
            || self::$user->verification->status === self::$completedStatus;
    }

    private static function getFormUrl($form_token)
    {
        return sprintf('https://kyc-forms.amlbot.com/%s', $form_token);
    }
}
