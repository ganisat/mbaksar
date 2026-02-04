<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void
  {
    Schema::create('loyalty_ledgers', function (Blueprint $table) {
      $table->id();

      $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete();

      // earn | redeem | expire | adjust
      $table->string('type', 20)->index();
      $table->integer('points'); // + untuk earn, - untuk redeem/expire

      // sumber data (opsional)
      $table->foreignId('order_id')->nullable()->constrained('orders')->nullOnDelete();

      // catatan internal
      $table->string('note')->nullable();

      // CS yang handle (opsional)
      $table->string('handled_by')->nullable();

      $table->timestamps();
    });
  }

  public function down(): void
  {
    Schema::dropIfExists('loyalty_ledgers');
  }
};
