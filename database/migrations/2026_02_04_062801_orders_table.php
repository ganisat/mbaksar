<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// database/migrations/xxxx_xx_xx_create_orders_table.php
return new class extends Migration {
  public function up(): void {
    Schema::create('orders', function (Blueprint $table) {
      $table->id();
      $table->foreignId('customer_id')->constrained()->cascadeOnDelete();

      $table->dateTime('purchased_at')->index();
      $table->unsignedBigInteger('total_amount')->default(0);

      // channel pembelian pertama (nanti dihitung dari order pertama)
      $table->enum('channel', ['Meta','Snack','Shopee','Tiktok','Other'])->default('Other')->index();

      $table->timestamps();
    });
  }
  public function down(): void {
    Schema::dropIfExists('orders');
  }
};
