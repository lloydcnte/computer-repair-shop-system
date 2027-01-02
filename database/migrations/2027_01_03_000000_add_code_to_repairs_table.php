<?php

use App\Models\Repair;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('repairs', function (Blueprint $table) {
            $table->string('code', 6)->nullable()->unique()->after('id');
        });

        foreach (DB::table('repairs')->whereNull('code')->pluck('id') as $id) {
            DB::table('repairs')->where('id', $id)->update(['code' => Repair::newCode()]);
        }
    }

    public function down(): void
    {
        Schema::table('repairs', fn (Blueprint $t) => $t->dropColumn('code'));
    }
};
