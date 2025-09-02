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
        Schema::create('national_ids', function (Blueprint $table) {
            $table->id();
             $table->string('full_name', 255)->nullable(false);
            $table->string('phone', 20)->nullable();
            $table->string('image_path', 500)->nullable();
            $table->string('address', 50)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('national_ids');
    }
};
