<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0082_crew', function (Blueprint $table) {
            $table->id();
            $table->string('crew_name');
            $table->decimal('hourly_rate', 12, 2)->default(0);
            $table->string('phone_no');
            $table->unsignedInteger('hours_week')->default(0);
            $table->string('station_name');
            $table->date('review_on')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0082_crew');
    }
};
