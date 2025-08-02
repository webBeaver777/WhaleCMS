<?php

namespace App\Http\Requests;

use App\Models\Admin;
use App\Services\ACL\CheckServices\ACLCheckService;
use Illuminate\Foundation\Http\FormRequest;

class AbstractAdminRequest extends FormRequest
{

    public function rules(): array
    {
        return [];
    }
    public function getACL(): ACLCheckService
    {
        return app(ACLCheckService::class);
    }

    public function getCurrentUser(): Admin
    {
        return $this->user();
    }

}
