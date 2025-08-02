<?php

namespace Tests;

use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Exception;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;

    protected function migrateFreshUsing()
    {
        return [
            '--path' => 'tests/migrations',
        ];
    }

    protected function authUserId(int $user_id)
    {
        $user = User::find($user_id);

        if (!$user instanceof User) {
            throw new Exception('undefined user_id: ' . $user_id);
        }

        return $this->withToken($user->remember_token);
    }
}
