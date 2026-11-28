<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('meetings', function (Blueprint $table) {
            $table->string('title')->after('customer_id');

            $table->dateTime('start_at')->after('title');

            $table->dateTime('end_at')->nullable()->after('start_at');

            $table->enum('type', [
                'call',
                'online',
                'in_person',
            ])->default('online')->after('end_at');

            $table->enum('status', [
                'scheduled',
                'completed',
                'cancelled',
            ])->default('scheduled')->after('type');

            $table->string('location')->nullable()->after('status');

            $table->string('assigned_to')->nullable()->after('location');

            $table->text('notes')->nullable()->after('assigned_to');
        });
    }

    public function down(): void
    {
        Schema::table('meetings', function (Blueprint $table) {
            $table->dropColumn([
                'title',
                'start_at',
                'end_at',
                'type',
                'status',
                'location',
                'assigned_to',
                'notes',
            ]);
        });
    }
};
