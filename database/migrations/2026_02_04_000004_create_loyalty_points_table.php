<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void
  {
    Schema::create('loyalty_points', function (Blueprint $table) {
      $table->id();
      $table->foreignId('customer_id')->unique()->constrained('customers')->cascadeOnDelete();

      $table->integer('points_balance')->default(0);
      $table->dateTime('last_earned_at')->nullable()->index();
      $table->dateTime('last_redeemed_at')->nullable()->index();

      // Kalau sudah lewat 6 bulan dari last_redeemed_at (atau last_earned_at), poin bisa hangus
      $table->dateTime('expires_at')->nullable()->index();

      $table->timestamps();
    });
  }

  public function down(): void
  {
    Schema::dropIfExists('loyalty_points');
  }
};
