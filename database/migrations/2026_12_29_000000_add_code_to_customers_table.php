<?php

use App\Models\Customer;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->string('code', 6)->nullable()->unique()->after('id');
        });

        foreach (DB::table('customers')->whereNull('code')->pluck('id') as $id) {
            DB::table('customers')->where('id', $id)->update(['code' => Customer::newCode()]);
        }
    }

    public function down(): void
    {
        Schema::table('customers', fn (Blueprint $t) => $t->dropColumn('code'));
    }
};
