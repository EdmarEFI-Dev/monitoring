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
        Schema::create('assign_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rec_item_id')->constrained('received_items')->onDelete('restrict')->onUpdate('cascade');
            $table->bigInteger('emp_id')->nullable();
            $table->date('assign_date')->nullable();
            $table->string('remarks')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assign_histories');
    }
};
