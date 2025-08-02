<?php

namespace Tests\Unit;

use App\Helpers\AMLBotHelper;
use App\Models\Admin;
use Database\Seeders\ACLSeeder;
use Database\Seeders\RolesSeeder;
use Database\Seeders\UserRolesSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use App\Models\User;
use App\Models\UserVerification;
use Tests\TestCase;

class AMLBotTest extends TestCase
{
    use DatabaseTruncation;

    private string $applicant_id = 'e18c9a3d003bd24884288897a8a5c98c9ff1';

    protected function migrateFreshUsing()
    {
        return parent::migrateFreshUsing();
    }

    public function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesSeeder::class);
        $this->seed(UserRolesSeeder::class);
        $this->seed(ACLSeeder::class);
        $this->seed(UserSeeder::class);
    }

    public function test_form_url_user_not_accepted(): void
    {
        try {
            AMLBotHelper::formRequest(null);
        } catch (\Exception $e) {
            $this->assertEquals(422, $e->status);
        }

    }

    public function test_form_url_create_first(): void
    {
        $user = User::find(400);

        $request = AMLBotHelper::formRequest($user);
        $verification = $request->verification;

        $this->assertInstanceOf(UserVerification::class, $verification);
    }

    public function test_form_url_return_first(): void
    {
        $user = User::find(400);

        $request1 = AMLBotHelper::formRequest($user);
        $form_url1 = $request1->url;
        $verification1 = $request1->verification;

        $request2 = AMLBotHelper::formRequest($user);
        $form_url2 = $request2->url;
        $verification2 = $request2->verification;

        $this->assertTrue($verification1->is($verification2));
        $this->assertEquals($form_url1, $form_url2);
    }

    public function test_form_url_create_second(): void
    {
        $user = User::find(400);

        $request1 = AMLBotHelper::formRequest($user);
        $form_url1 = $request1->url;
        $verification1 = $request1->verification;
        $verification1->status = 'completed';
        $verification1->save();

        $request2 = AMLBotHelper::formRequest($user);
        $form_url2 = $request2->url;
        $verification2 = $request2->verification;

        $this->assertFalse($verification1->is($verification2));
        $this->assertNotEquals($form_url1, $form_url2);
    }

    public function test_amlbot_callback(): void
    {
        $user = User::find(400);

        $request = AMLBotHelper::formRequest($user);
        $verification = $request->verification;

        $verificationStatusChangedJson = $this->verificationStatusChangedJson(
            $verification
        );

        $this
            ->post('/aml-callback', $verificationStatusChangedJson);

        $verification = $verification->refresh();

        $this->assertEquals($verification->status, AMLBotHelper::$pendingStatus);

        $this
            ->post('/aml-callback', $this->verificationCompletedJson($verification));

        $verification = $verification->refresh();

        $this->assertEquals($verification->status, AMLBotHelper::$completedStatus);
        $this->assertEquals($verification->verified, 1);
        $this->assertEquals($verification->applicant_id, $this->applicant_id);
    }

    public function test_amlbot_get_applicant(): void
    {
        $admin = Admin::first();
        $user = User::find(400);

        $applicant_id = '1fb8465009965443bf1b40f1e1d38069d166';

        $user->verifications()->create([
            'applicant_id' => $applicant_id,
        ]);

        $this
            ->actingAs($admin)
            ->get('/aml-applicant?applicant_id=' . $applicant_id)
            ->assertJsonFragment([
                'applicant_id' => $applicant_id,
            ])
            ->assertStatus(200)
            ->assertOk();
    }

    private function verificationStatusChangedJson($verification): array
    {
        return [
            'type' => 'VERIFICATION_STATUS_CHANGED',
            'verification_status' => 'pending',
            'applicant_id' => $this->applicant_id,
            'external_applicant_id' => NULL,
            'form_id' => '7e98cfd5067b4243022ac297996872ca44e4',
            'form_token' => $verification->form_token,
            'verification_id' => $verification->verification_id,
            'verification_attempts_left' => 2,
            'request_id' => '8963c4d30b15924c212912a77f6adce355c3',
        ];
    }

    private function verificationCompletedJson($verification): array
    {
        return [
            'type' => 'VERIFICATION_COMPLETED',
            'request_id' => '5a086032094a624ea5288597e47c42d26634',
            'verification_id' => $verification->verification_id,
            'applicant_id' => $this->applicant_id,
            'form_id' => '7e98cfd5067b4243022ac297996872ca44e4',
            'form_token' => $verification->form_token,
            'status' => 'completed',
            'verified' => true,
        ];
    }
}
