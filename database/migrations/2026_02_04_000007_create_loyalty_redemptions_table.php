<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void
  {
    Schema::create('loyalty_redemptions', function (Blueprint $table) {
      $table->id();

      $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete();
      $table->foreignId('reward_id')->constrained('loyalty_rewards')->cascadeOnDelete();

      $table->integer('points_used')->default(0);
      $table->string('handled_by')->nullable();
      $table->string('note')->nullable();

      $table->timestamps();
    });
  }

  public function down(): void
  {
    Schema::dropIfExists('loyalty_redemptions');
  }
};
