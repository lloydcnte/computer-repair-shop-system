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
        Schema::table('account_requests', function (Blueprint $table) {
            $table->string('first_name')->nullable()->after('id');
            $table->string('last_name')->nullable()->after('first_name');
            $table->string('phone', 20)->nullable()->after('email');
        });

        // Customers that were already verified before this change get a customer record too
        $approved = DB::table('account_requests')
            ->where('status', 'Approved')
            ->whereNotNull('user_id')
            ->get();

        foreach ($approved as $row) {
            $exists = Customer::whereRaw('LOWER(email) = ?', [strtolower($row->email)])->exists();

            if (! $exists) {
                $parts = explode(' ', trim($row->name), 2);

                Customer::create([
                    'first_name' => $parts[0],
                    'last_name' => $parts[1] ?? '-',
                    'phone' => '',
                    'email' => $row->email,
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('account_requests', function (Blueprint $table) {
            $table->dropColumn(['first_name', 'last_name', 'phone']);
        });
    }
};
