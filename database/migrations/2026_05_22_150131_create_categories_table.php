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
    Schema::create('categories', function (Blueprint $table) {
        $table->id();
        $table->string('name')->unique(); // Aynı isimde kategori mükerrer eklenemez
        $table->string('slug')->unique(); // URL güvenliği ve SQL Injection koruması için
        $table->timestamps();
        $table->softDeletes(); // Veriyi kalıcı silmez, 'deleted_at' damgası vurur (Güvenlik)
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
