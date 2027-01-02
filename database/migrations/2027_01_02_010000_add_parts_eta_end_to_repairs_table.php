<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('repairs', function (Blueprint $table) {
            $table->date('parts_eta_end')->nullable()->after('parts_eta');
        });
    }

    public function down(): void
    {
        Schema::table('repairs', fn (Blueprint $t) => $t->dropColumn('parts_eta_end'));
    }
};
