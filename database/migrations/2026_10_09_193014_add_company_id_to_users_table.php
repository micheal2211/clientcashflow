<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'company_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->foreignId('company_id')
                    ->nullable()
                    ->after('id')
                    ->constrained('companies')
                    ->nullOnDelete();
            });
        }

        // Preserve legacy accounts from an older single-workspace installation.
        // On a clean install there are no users yet, so no legacy workspace is made.
        $unassignedUserIds = DB::table('users')
            ->whereNull('company_id')
            ->pluck('id');

        if ($unassignedUserIds->isNotEmpty()) {
            $baseSlug = 'clientflow-legacy';
            $slug = $baseSlug;
            $suffix = 1;

            while (DB::table('companies')->where('slug', $slug)->exists()) {
                $slug = $baseSlug.'-'.$suffix;
                $suffix++;
            }

            $now = now();

            $companyId = DB::table('companies')->insertGetId([
                'name' => 'ClientFlow Legacy Workspace',
                'slug' => $slug,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            DB::table('users')
                ->whereIn('id', $unassignedUserIds)
                ->update(['company_id' => $companyId]);
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'company_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropForeign(['company_id']);
                $table->dropColumn('company_id');
            });
        }
    }
};
