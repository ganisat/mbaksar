<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void
  {
    Schema::create('complaints', function (Blueprint $table) {
      $table->id();

      $table->string('case_id', 30)->unique()->index(); // contoh C-00021
      $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete();

      // kategori komplain
      $table->string('category', 30)->index();  // Produk, Pengiriman, Pelayanan CS, Harga, Ongkir
      $table->string('severity', 20)->index();  // ringan, sedang, berat
      $table->string('status', 20)->index();    // open, proses, selesai

      // detail
      $table->string('product')->nullable();    // nama produk terkait
      $table->string('title')->nullable();      // judul singkat
      $table->text('description')->nullable();  // detail komplain
      $table->text('analysis')->nullable();     // analisis data (catatan internal)

      // audit / penanganan
      $table->string('handled_by')->nullable(); // CS yang menangani
      $table->dateTime('opened_at')->index();
      $table->dateTime('closed_at')->nullable()->index();

      $table->timestamps();
    });
  }

  public function down(): void
  {
    Schema::dropIfExists('complaints');
  }
};
