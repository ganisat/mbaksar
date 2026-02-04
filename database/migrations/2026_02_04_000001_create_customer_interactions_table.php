<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('customer_interactions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete();

            // Timeline utama
            $table->dateTime('interaction_at')->index();        // waktu interaksi
            $table->string('channel', 30)->index();              // WhatsApp, Call, Chat, dll

            // Data order terkait (opsional)
            $table->date('order_date')->nullable();
            $table->string('order_products')->nullable();        // "Gamamilk x1, Etacefit x2"

            // Komplain / followup
            $table->string('complaint')->nullable();             // keluhan
            $table->text('solution')->nullable();                // solusi CS / follow up
            $table->string('handled_by')->nullable();            // nama CS (simple dulu)

            // Catatan internal
            $table->text('internal_note')->nullable();

            // Reminder follow up
            $table->dateTime('reminder_at')->nullable()->index();
            $table->boolean('reminder_done')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customer_interactions');
    }
};
