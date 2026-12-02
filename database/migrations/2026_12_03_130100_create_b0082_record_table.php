<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0082_record', function (Blueprint $table) {
            $table->id();
            $table->string('dish_name');
            $table->string('course_name');
            $table->decimal('menu_price', 12, 2)->default(0);
            $table->unsignedInteger('prep_minutes')->default(0);
            $table->string('table_code');
            $table->decimal('balance_due', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0082_record');
    }
};
