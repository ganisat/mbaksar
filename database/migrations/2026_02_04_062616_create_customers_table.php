<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    Schema::create('customers', function (Blueprint $table) {
      $table->id();
      $table->string('name');
      $table->string('whatsapp')->nullable()->index();

      // alamat bisa difilter
      $table->text('address_full')->nullable();
      $table->string('district')->nullable()->index();   // kecamatan
      $table->string('city')->nullable()->index();       // kabupaten/kota
      $table->string('province')->nullable()->index();

      // data personal
      $table->unsignedTinyInteger('age')->nullable();
      $table->unsignedSmallInteger('weight')->nullable(); // kg
      $table->enum('gender', ['M','F'])->nullable();
      $table->string('complaint')->nullable(); // keluhan singkat (boleh jadi json kalau mau multi)

      $table->timestamps();
    });
  }

  public function down(): void {
    Schema::dropIfExists('customers');
  }
};
