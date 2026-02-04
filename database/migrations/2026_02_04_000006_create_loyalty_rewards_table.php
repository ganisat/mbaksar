<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void
  {
    Schema::create('loyalty_rewards', function (Blueprint $table) {
      $table->id();

      $table->string('name');
      $table->string('category')->default('reguler'); // reguler/eksklusif/hampers/bonus
      $table->integer('points_cost')->default(0);
      $table->boolean('is_active')->default(true);

      $table->timestamps();
    });
  }

  public function down(): void
  {
    Schema::dropIfExists('loyalty_rewards');
  }
};
