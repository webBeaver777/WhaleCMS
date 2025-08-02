<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\UserSetting;
use App\Models\UserVerificationHistory;
use Illuminate\Support\Facades\Log;

class UserSettingObserver
{
    private $user_setting;
    private int $admin_id;

    public function created(UserSetting $user_setting): void
    {
        $this->user_setting = $user_setting;
        $changes = $this->getChanges();

        $this->insertHistory($this->user_setting->user->id, $this->admin_id, $changes);
    }

    public function updated(UserSetting $user_setting): void
    {
        $this->user_setting = $user_setting;
        $changes = $this->getChanges();

        $this->insertHistory($this->user_setting->user->id, $this->admin_id, $changes);
    }

    private function getDirtyArray()
    {
        $dirty = $this->user_setting->getDirty();
        $dirty_array = json_decode($dirty['verification'], true);

        $this->admin_id = (int) $dirty_array['admin_id'];
        unset($dirty_array['admin_id']);

        return $dirty_array;
    }

    private function getOriginalArray()
    {
        return $this->user_setting->getOriginal('verification');
    }

    private function getChanges()
    {
        $result = [];
        $original_array = $this->getOriginalArray();
        foreach($this->getDirtyArray() as $key => $value) {
            if($key === 'img') {
                $value = ltrim($value, 'do/');
            }

            if(
                isset($original_array[$key]) && $original_array[$key] !== $value
                || empty($original_array[$key])
            ) {
                $result[$key] = $value;
            }
        }

        return $result;
    }

    private function insertHistory($user_id, $admin_id, $changes)
    {
        $history = new UserVerificationHistory;
        $history->user_id   = $user_id;
        $history->admin_id  = $admin_id;
        $history->changes   = $changes;
        $history->save();
    }
}
