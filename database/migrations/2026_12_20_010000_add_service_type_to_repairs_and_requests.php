<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('repair_requests', function (Blueprint $table) {
            $table->string('service_type')->nullable()->after('model');
        });

        Schema::table('repairs', function (Blueprint $table) {
            $table->string('service_type')->nullable()->after('model');
        });
    }

    public function down(): void
    {
        Schema::table('repair_requests', function (Blueprint $table) {
            $table->dropColumn('service_type');
        });

        Schema::table('repairs', function (Blueprint $table) {
            $table->dropColumn('service_type');
        });
    }
};
