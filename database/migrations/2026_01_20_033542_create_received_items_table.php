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
        Schema::create('received_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->onUpdate('cascade')->onDelete('restrict');
            $table->foreignId('procurement_id')->constrained('procurements')->onUpdate('cascade')->onDelete('restrict');
            $table->foreignId('product_status_id')->constrained('product_statuses')->onUpdate('cascade')->onDelete('restrict');
            $table->string('asset_code')->nullable();
            $table->string('serial_no')->nullable();
            $table->integer('qty')->nullable();
            $table->date('date_received');
            $table->foreignId('received_by')->constrained('users')->onUpdate('cascade')->onDelete('restrict');
            $table->bigInteger('assign_to')->nullable();
            $table->foreignId('assigned_by')->nullable()->constrained('users')->onUpdate('cascade')->onDelete('restrict');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('received_items');
    }
};
