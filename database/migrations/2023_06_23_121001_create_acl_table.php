<?php

use Carbon\Carbon;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_roles', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->boolean('is_enable')->default(true);

            $table->timestampsTz();
        });

        $roleId = DB::table('user_roles')->insertGetId([
            'name' => 'SuperAdmin',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);

        Schema::table('admins', function (Blueprint $table) {
            $table->integer('user_role_id')->unsigned()->nullable();
        });

        DB::table('admins')->update(['user_role_id' => $roleId]);
        Schema::table('admins', function (Blueprint $table) {
            $table->integer('user_role_id')->nullable(false)->change();
        });

        Schema::create('acl', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_role_id')
                ->constrained('user_roles')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
            $table->string('group');
            $table->string('name');
            $table->string('type');
            $table->string('action');
            $table->boolean('is_enable');

            $table->timestampsTz();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('acl');
        Schema::table('admins', function (Blueprint $table) {
            $table->dropColumn('user_role_id');
        });
        Schema::dropIfExists('user_roles');
    }
};
