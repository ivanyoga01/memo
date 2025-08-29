<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  /**
   * Run the migrations.
   */
  public function up(): void
  {
    Schema::create('aos', function (Blueprint $table) {
      $table->id(); // Kolom id otomatis dengan tipe BigInt
      $table->string('nik'); // Kolom nik dengan tipe string
      $table->string('nama'); // Kolom nama dengan tipe string
      $table->decimal('pembiayaan', 15, 2); // Kolom pembiayaan dengan tipe decimal (15 digit, 2 desimal)
      $table->text('alamat'); // Kolom alamat dengan tipe text
      $table->string('file'); // Kolom file dengan tipe string
      $table->timestamps(); // Kolom created_at dan updated_at otomatis
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('aos');
  }
};
