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
        Schema::create('nurse_shift_mapping', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('nurse_id')->nullable();
            $table->unsignedBigInteger('shift_id')->nullable();

            $table->foreign('nurse_id')
                ->references('id')
                ->on('nurses')
                ->nullOnDelete();

            $table->foreign('shift_id')
                ->references('id')
                ->on('shifts')
                ->nullOnDelete();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nurse_shift_mapping');
    }
};
