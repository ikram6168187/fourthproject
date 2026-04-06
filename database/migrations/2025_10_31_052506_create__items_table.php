<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->decimal('purchase_rate', 8, 2)->nullable();
            $table->decimal('sale_rate', 8, 2)->nullable();
            $table->decimal('tax', 8, 2)->nullable();
            $table->decimal('net_rate', 8, 2)->nullable();
            $table->string('category')->nullable();
            $table->integer('quantity')->nullable();
            $table->string('unit')->nullable();
            $table->string('barcode')->nullable();
            $table->string('pct_code')->nullable();
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
