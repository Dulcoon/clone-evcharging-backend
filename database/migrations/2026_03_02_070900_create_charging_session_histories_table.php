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
        Schema::create('charging_session_histories', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('member_id')->constrained('members')->cascadeOnDelete();
            $table->foreignId('charging_station_id')->constrained('charging_stations')->cascadeOnDelete();
            $table->decimal('kwh_amount', 10, 3)->nullable();
            $table->foreignId('ref_charging_session_status')->constrained('ref_charging_session_statuses');
            $table->text('description')->nullable();
            $table->longText('attr')->nullable();
            $table->dateTime('start_date')->nullable();
            $table->foreignId('start_by')->nullable()->constrained('members')->nullOnDelete();
            $table->dateTime('end_date')->nullable();
            $table->foreignId('end_by')->nullable()->constrained('members')->nullOnDelete();
            $table->timestamps();
            $table->foreignId('created_by')->nullable()->constrained('members')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('members')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('charging_session_histories');
    }
};

