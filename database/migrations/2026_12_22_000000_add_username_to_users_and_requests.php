<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->nullable()->unique()->after('name');
        });

        Schema::table('account_requests', function (Blueprint $table) {
            $table->string('username')->nullable()->after('last_name');
        });

        // Existing accounts: username = the part of the email before "@"
        $taken = [];
        foreach (DB::table('users')->orderBy('id')->get() as $user) {
            $base = strtolower(preg_replace('/[^A-Za-z0-9_.-]/', '', explode('@', $user->email)[0])) ?: 'user';
            $name = $base;
            $i = 2;
            while (isset($taken[$name])) {
                $name = $base . $i++;
            }
            $taken[$name] = true;
            DB::table('users')->where('id', $user->id)->update(['username' => $name]);
        }

        foreach (DB::table('account_requests')->get() as $req) {
            $base = strtolower(preg_replace('/[^A-Za-z0-9_.-]/', '', explode('@', $req->email)[0])) ?: 'user';
            DB::table('account_requests')->where('id', $req->id)->update(['username' => $base]);
        }
    }

    public function down(): void
    {
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('username'));
        Schema::table('account_requests', fn (Blueprint $t) => $t->dropColumn('username'));
    }
};
