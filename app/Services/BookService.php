<?php

namespace App\Services;

use App\Models\Book;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Mews\Purifier\Facades\Purifier;
use Illuminate\Support\Facades\Log;
use Exception;
use Illuminate\Support\Facades\Storage;

class BookService
{
    public function createBook(array $data): Book
    {
        try {
            // CKEditor XSS Temizliği
            $data['description'] = Purifier::clean($data['description']);
            
            // Benzersiz Slug Üretim Algoritması
            $baseSlug = Str::slug($data['title']);
            $slug = $baseSlug;
            $counter = 1;

            // Çöp kutusundaki (soft deleted) kitaplar dahil kontrol ediyoruz ki çakışma yaşanmasın
            while (Book::withTrashed()->where('slug', $slug)->exists()) {
                $slug = $baseSlug . '-' . $counter;
                $counter++;
            }
            
            $data['slug'] = $slug;

            return DB::transaction(function () use ($data) {
                // Görsel kontrolü ve yükleme süreçleri transaction içinde güvenle yapılır
                if (isset($data['image']) && $data['image']->isValid()) {
                    $extension = $data['image']->guessExtension() ?? $data['image']->getClientOriginalExtension();
                    
                    if (in_array(strtolower($extension), ['jpeg', 'png', 'jpg', 'webp'])) {
                        $fileName = Str::uuid() . '.' . $extension;
                        $data['image_path'] = $data['image']->storeAs('books', $fileName, 'public');
                    }
                }

                if (isset($data['image'])) {
                    unset($data['image']);
                }

                return Book::create($data);
            });
            
        } catch (Exception $e) {
            // Kitap yükleme sırasında oluşabilecek beklenmedik hataları kaydettim
            Log::error('Kitap yükleme servisinde hata oluştu: ' . $e->getMessage(), [
                'user_id' => auth()->id() ?? 'Misafir/Sistem',
                'title' => $data['title'] ?? 'Bilinmiyor'
            ]);

            throw $e;
        }
    }

    public function updateBook(Book $book, array $data): Book
    {
        try {
            // CKEditor XSS Temizliği
            $data['description'] = Purifier::clean($data['description']);
            
            // Eğer başlık değiştiyse yeni benzersiz slug üretilir
            if ($book->title !== $data['title']) {
                $baseSlug = Str::slug($data['title']);
                $slug = $baseSlug;
                $counter = 1;

                while (Book::withTrashed()->where('slug', $slug)->where('id', '!=', $book->id)->exists()) {
                    $slug = $baseSlug . '-' . $counter;
                    $counter++;
                }
                $data['slug'] = $slug;
            }

            return DB::transaction(function () use ($book, $data) {
                if (isset($data['image']) && $data['image']->isValid()) {
                    $extension = $data['image']->guessExtension() ?? $data['image']->getClientOriginalExtension();
                    
                    if (in_array(strtolower($extension), ['jpeg', 'png', 'jpg', 'webp'])) {
                        // Eski resmi diskten güvenle siliyoruz
                        if ($book->image_path && Storage::disk('public')->exists($book->image_path)) {
                            Storage::disk('public')->delete($book->image_path);
                        }

                        $fileName = Str::uuid() . '.' . $extension;
                        $data['image_path'] = $data['image']->storeAs('books', $fileName, 'public');
                    }
                }

                if (isset($data['image'])) {
                    unset($data['image']);
                }

                $book->update($data);
                return $book;
            });
            
        } catch (Exception $e) {
            Log::error('Kitap güncelleme servisinde hata oluştu: ' . $e->getMessage(), [
                'user_id' => auth()->id() ?? 'Misafir/Sistem',
                'book_id' => $book->id,
                'title'   => $data['title'] ?? 'Bilinmiyor'
            ]);

            throw $e;
        }
    }

    public function deleteBook(Book $book): bool
    {
        try {
            return $book->delete();
        } catch (Exception $e) {
            Log::error('Kitap silme servisinde hata oluştu: ' . $e->getMessage(), [
                'user_id' => auth()->id() ?? 'Misafir/Sistem',
                'book_id' => $book->id,
                'title'   => $book->title,
            ]);

            throw $e;
        }
    }

    public function restoreBook(Book $book): bool
    {
        if (! $book->trashed()) {
            return true;
        }

        return $book->restore();
    }

    public function forceDeleteBook(Book $book): bool
    {
        try {
            return DB::transaction(function () use ($book) {
                if ($book->image_path && Storage::disk('public')->exists($book->image_path)) {
                    Storage::disk('public')->delete($book->image_path);
                }

                return $book->forceDelete();
            });
        } catch (Exception $e) {
            Log::error('Kitap kalıcı silme hatası: ' . $e->getMessage(), [
                'user_id' => auth()->id() ?? 'Misafir/Sistem',
                'book_id' => $book->id,
                'title'   => $book->title,
            ]);

            throw $e;
        }
    }
}