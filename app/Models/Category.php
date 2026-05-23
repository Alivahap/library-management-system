<?php

namespace App\Models;

use Database\Factories\CategoryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Exception;

class Category extends Model
{
    /** @use HasFactory<CategoryFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = ['name', 'slug'];

    // Model eventi ile soft delete işlemi sırasında alt kitap kontrolü yapılır
    protected static function booted()
    {
        static::deleting(function ($category) {
            // Kategori silinmeye çalışırken içinde aktif kitap var mı kontrolü
            if ($category->books()->exists()) {
                throw new Exception('İçinde kitap bulunan bir kategori silinemez.');
            }
        });
    }

    public function books(): HasMany
    {
        return $this->hasMany(Book::class);
    }
}