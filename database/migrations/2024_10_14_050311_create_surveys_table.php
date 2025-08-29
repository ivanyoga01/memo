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
    Schema::create('surveys', function (Blueprint $table) {
      $table->id();
      $table->foreignId('ao_id')->constrained('aos')->onDelete('cascade'); // Relasi ke tabel Ao
      $table->string('file')->nullable(); // Kolom file yang nullable
      $table->timestamps(); // Kolom created_at dan updated_at
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('surveys');
  }
};
