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
    Schema::create('assignments', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('staff_id');
        $table->unsignedBigInteger('inventory_id');
        $table->date('start_date');
        $table->date('end_date')->nullable();
        $table->timestamps();

        $table->foreign('staff_id')->references('id')->on('staff')->onDelete('cascade');
        $table->foreign('inventory_id')->references('id')->on('inventories')->onDelete('cascade');
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assignments');
    }
};
