<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0082_party', function (Blueprint $table) {
            $table->id();
            $table->string('guest_name');
            $table->string('favourite_dish');
            $table->unsignedInteger('cover_count')->default(0);
            $table->boolean('house_account')->default(false);
            $table->string('city_name');
            $table->date('opened_on')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0082_party');
    }
};
