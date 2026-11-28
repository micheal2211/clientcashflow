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
            $table->string('role')
                ->default('sales_staff')
                ->after('company_id');
        });

        // Make the first user in each existing workspace its owner.
        $companyIds = DB::table('users')
            ->whereNotNull('company_id')
            ->distinct()
            ->pluck('company_id');

        foreach ($companyIds as $companyId) {
            $ownerId = DB::table('users')
                ->where('company_id', $companyId)
                ->orderBy('id')
                ->value('id');

            if ($ownerId !== null) {
                DB::table('users')
                    ->where('id', $ownerId)
                    ->update(['role' => 'owner']);
            }
        }
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
