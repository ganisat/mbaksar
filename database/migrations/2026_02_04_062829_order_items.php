<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// database/migrations/xxxx_xx_xx_create_order_items_table.php
return new class extends Migration {
  public function up(): void {
    Schema::create('order_items', function (Blueprint $table) {
      $table->id();
      $table->foreignId('order_id')->constrained()->cascadeOnDelete();
      $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();

      $table->string('product_name'); // safe kalau product_id null
      $table->unsignedInteger('qty')->default(1);
      $table->unsignedBigInteger('price')->default(0);

      $table->timestamps();
    });
  }
  public function down(): void {
    Schema::dropIfExists('order_items');
  }
};
