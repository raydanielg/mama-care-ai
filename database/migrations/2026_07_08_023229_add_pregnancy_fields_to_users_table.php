<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->integer('pregnancy_week')->nullable()->after('password');
            $table->date('due_date')->nullable()->after('pregnancy_week');
            $table->string('phone')->nullable()->after('due_date');
            $table->string('location')->nullable()->after('phone');
            $table->text('emergency_contact')->nullable()->after('location');
            $table->text('health_notes')->nullable()->after('emergency_contact');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'pregnancy_week',
                'due_date',
                'phone',
                'location',
                'emergency_contact',
                'health_notes',
            ]);
        });
    }
};
