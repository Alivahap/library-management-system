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
    Schema::create('books', function (Blueprint $table) {
        $table->id();
        
        // Kategori silindiğinde kitaplar db de kalmasın diye 'onDelete(restrict)' kullandım
        // İçinde kitap olan bir kategori doğrudan silinemez, önce veritabanı bütünlüğü korunur.
        $table->foreignId('category_id')->constrained('categories')->onDelete('restrict');
        
        $table->string('title');
        $table->string('slug')->unique();
        $table->string('summary'); 
        $table->longText('description'); 
        $table->string('image_path')->nullable(); 
        
        $table->timestamps();
        $table->softDeletes(); // Kitap silinmelerine karşı Soft Delete koruması
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
