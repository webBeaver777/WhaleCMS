<?php

use App\Models\ACL;
use App\Models\UserRole;
use Illuminate\Database\Migrations\Migration;
use phpseclib3\File\ASN1\Maps\CountryName;

return new class extends Migration
{
    private const ACL_GROUP_NAME = 'user_statistic';
    private const ACL_NAME = 'user_statistic';
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $userSuperadmin = UserRole::query()
            ->whereName(UserRole::ROLE_SUPER_ADMIN)
            ->first();

        $acl = new ACL;
        $acl->userRole()->associate($userSuperadmin);
        $acl->group = self::ACL_GROUP_NAME;
        $acl->name = self::ACL_NAME;
        $acl->type = 'crud';
        $acl->action = 'view';
        $acl->is_enable = 1;
        $acl->save();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
