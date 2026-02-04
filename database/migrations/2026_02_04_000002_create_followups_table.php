<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void
  {
    Schema::create('followups', function (Blueprint $table) {
      $table->id();

      $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete();

      // Follow Up / Reminder / After Sales
      $table->string('type', 30)->default('Follow Up')->index();

      // followup | pending | done
      $table->string('status', 20)->default('pending')->index();

      $table->dateTime('scheduled_at')->index();
      $table->text('note')->nullable();

      // optional untuk audit
      $table->string('handled_by')->nullable();

      // selesai kapan
      $table->dateTime('done_at')->nullable()->index();

      $table->timestamps();
    });
  }

  public function down(): void
  {
    Schema::dropIfExists('followups');
  }
};
