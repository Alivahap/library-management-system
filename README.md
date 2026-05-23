# Kütüphane Yönetim Sistemi 
  
Projeyi geliştirirken hem kullanıcı tarafını hem de yönetim panelini ayrı düşünerek ilerledim. Ziyaretçiler kitap kataloğunu görüntüleyebilirken, yöneticiler admin paneli üzerinden kategori ve kitap yönetimi yapabilmektedir.

---

## Proje Gereksinimleri ve Uygulama Detayları

Bu projeyi geliştirirken temel gereksinimleri temiz kod prensiplerine uygun şekilde ele aldım.

* **Kategori ve Kitap CRUD:** `/admin/categories` ve `/admin/books` rotaları üzerinden kategori ve kitap yönetimini sağladım. İş mantığını controller’dan ayırarak `CategoryService` ve `BookService` katmanlarında yapılandırdım. Doğrulama işlemlerini Form Request yapısıyla yönettim.
* **Veri Bütünlüğü:** Kitapları `category_id` üzerinden kategorilere bağladım. Veri bütünlüğünü korumak için `onDelete('restrict')` kuralını kullandım ve içinde kitap bulunan kategorilerin silinmesini engelledim.
* **İçerik Yapısı:** Başlık alanlarını 3-255 karakter arasında sınırlandırdım. Özet için maksimum 500 karakterlik `summary` alanı tanımladım. Daha zengin içerik için CKEditor 5 entegre ederek `description` alanını kullandım.
* **Kapak Görseli:** JPEG, PNG ve WebP formatlarını destekledim. Backend tarafında maksimum 2 MB dosya boyutu ve minimum 100x100 px çözünürlük kontrolü ekledim.
---

## Ek Özellikler (İsteğin Ötesinde)

Projeyi geliştirirken sadece istenen CRUD işlemlerine odaklanmadım. Gerçek bir projede karşılaşılabilecek ihtiyaçları düşünerek aşağıdaki ek özellikleri de geliştirdim:

- **Herkese açık katalog** — `/` kitap listesi, `/kitaplar/{slug}` detay sayfası
- **SEO dostu URL yapısı** — Otomatik slug üretimi
- **Admin / Public alan ayrımı** — Yönetim `/admin/*`, katalog `/`
- **Rol tabanlı yetkilendirme** — `admin` / `user`
- **Çöp kutusu sistemi** — Soft delete + geri yükleme + kalıcı silme
- **Dashboard ekranı** — Toplam kitap, kategori, çöp kutusu gibi özet kartlar
- **SweetAlert2 bildirimleri**
- **Türkçe validasyon mesajları**
- **Rate limiting koruması**
- **301 eski URL yönlendirmeleri**
- **PHPUnit test paketi** — Katalog, admin CRUD, yetkilendirme, auth (55+ test)

---

## Teknoloji Yığını

| Katman | Teknoloji |
|--------|-----------|
| Backend | PHP 8.2+, Laravel 12 |
| Auth | Laravel Breeze |
| Veritabanı | MySQL / MariaDB (WAMP) veya SQLite |
| Frontend | Blade, Tailwind CSS, Alpine.js, Vite |
| Editör | CKEditor 5 (CDN) |
| XSS Koruması | `mews/purifier` |
| Bildirimler | SweetAlert2 |

---

## Kurulum

### Gereksinimler

- PHP >= 8.2
- Composer
- Node.js >= 18 ve npm
- MySQL/MariaDB veya SQLite

> Görsel doğrulama için `gd` veya `imagick` extension gereklidir.

---

### 1. Projeyi Klonlama

```bash
git clone git@github.com:Alivahap/library-management-system.git library-backend
cd library-backend
```

---

### 2. Paketleri Kurma

```bash
composer install
npm install
```

---

### 3. Ortam Dosyası

```bash
copy .env.example .env   # Windows
# cp .env.example .env   # Linux / macOS

php artisan key:generate
```

---

### 4. Veritabanı Ayarı

`.env` dosyası:

```env
APP_NAME="Kütüphane"
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=library
DB_USERNAME=root
DB_PASSWORD=

# Yerel geliştirmede kayıt sayfası için (production'da false veya tanımsız bırakın)
REGISTRATION_ENABLED=true
```

Ardından `library` isimli veritabanını oluşturun.

---

### 5. Migration ve Seeder

```bash
php artisan migrate
php artisan db:seed --class=AdminUserSeeder
```

---

### 6. Storage Link

```bash
php artisan storage:link
```

Kapak görselleri `storage/app/public/books/` altında saklanır.

---

### 7. Frontend Derleme

```bash
npm run build
```

Geliştirme sırasında:

```bash
npm run dev
```

---

### 8. Projeyi Çalıştırma

```bash
php artisan serve
```

Tarayıcı:

```txt
http://127.0.0.1:8000
```

---


## Varsayılan Kullanıcılar (Sadece Geliştirme)

| Rol | E-posta | Şifre |
|-----|---------|--------|
| Admin | `admin@yonetici.com` | `Admin123*` |
| Kullanıcı | `user@standart.com` | `User123*` |

> Production ortamında bu kullanıcılar eklemiyorum tabi.

---

## URL Yapısı

| URL | Erişim | Açıklama |
|-----|--------|----------|
| `/` | Herkes | Kitap kataloğu |
| `/kitaplar/{slug}` | Herkes | Kitap detay sayfası |
| `/login` | Misafir | Giriş |
| `/register` | Misafir (kapalıysa 404) | Kayıt — `REGISTRATION_ENABLED=true` gerekir |
| `/dashboard` | Giriş yapan kullanıcı | Dashboard |
| `/admin/books` | Admin | Kitap yönetimi |
| `/admin/books/trash` | Admin | Çöp kutusu |
| `/admin/books/create` | Admin | Yeni kitap |
| `/admin/books/{id}/edit` | Admin | Kitap düzenleme |
| `/admin/categories` | Admin | Kategori yönetimi |

---

## Proje Yapısı (Özet)

```txt
app/
├── Http/
│   ├── Controllers/
│   │   ├── BookController.php
│   │   ├── CategoryController.php
│   │   ├── DashboardController.php
│   │   └── PublicBookController.php
│   └── Requests/
│       ├── Book/
│       └── Category/
├── Models/
├── Services/
└── Providers/

resources/views/
├── catalog/
├── books/
├── categories/
└── dashboard.blade.php
```

---

## Güvenlik Önlemleri

Projeyi geliştirirken güvenlik tarafına özellikle dikkat ettim.

### Kimlik Doğrulama ve Yetkilendirme

- Admin rotalarını `auth` + `can:manage-library` middleware ile korudum.
- Kullanıcı kayıt ekranından admin atanmasını engelledim.
- Form Request sınıflarında ekstra authorization kontrolleri kullandım.
- Açık kayıt varsayılan olarak kapalı (`REGISTRATION_ENABLED=false`); `/register` istekleri 404 döner.

### XSS Koruması

- CKEditor içeriklerini `HTMLPurifier` ile sanitize ettim.
- Gösterim sırasında tekrar temizleme işlemi uyguladım.
- Admin formlarında `old('description')` değerleri kaydetmeden önce Purifier ile temizlenir.
- SweetAlert doğrulama mesajları `text` ile gösterilir (HTML enjeksiyonu yok).
- Purifier yapılandırmasında `<img>` etiketine izin verilmez (harici kaynak / tracking riski).

### CSRF Koruması

- Laravel Breeze’in varsayılan CSRF korumasını kullandım.

### Dosya Güvenliği

- MIME type ve image validasyonu
- Max 2 MB sınırı
- Minimum 100×100 px kontrolü
- UUID dosya isimlendirmesi
- Frontend tarafında ek JavaScript kontrolleri

### Veritabanı Güvenliği

- Foreign key + `onDelete(restrict)`
- Slug benzersizlik kontrolü
- Soft delete desteği
- Mass assignment koruması

### Ek Güvenlikler

- Admin panelinde rate limiting
- Kullanıcıya exception detaylarının gösterilmemesi
- Log kayıtları ile hata takibi

---

## Edge Case’ler ve Çözümler

| Senaryo | Davranış |
|---------|----------|
| Aynı slug oluşması | Otomatik `-1`, `-2` soneki eklenir |
| Silinmiş kategoriye kitap ekleme | Engellenir |
| Kitap bulunan kategori silme | Exception + FK koruması |
| Soft delete sonrası geri yükleme | Desteklenir |
| Kalıcı silme | Görsel dosyası diskten silinir |
| Başlık değişince slug | Yeniden üretilir |
| CKEditor boş gönderim | Backend + frontend kontrol |
| SweetAlert tekrar tetiklenmesi | `pageshow` kontrolü |
| Admin olmayan kullanıcı `/admin/*` erişimi | 403 Forbidden |
| Eski `/books/{slug}` URL’leri | 301 redirect |

---

## Validasyon Kuralları

### Kategori

- `name`
  - zorunlu
  - max 255 karakter
  - benzersiz

### Kitap (Ekleme)

- `category_id`
  - zorunlu
  - aktif kategori

- `title`
  - zorunlu
  - min 3 / max 255 karakter

- `summary`
  - zorunlu
  - max 500 karakter

- `description`
  - zorunlu

- `image`
  - jpeg/png/webp
  - max 2 MB
  - minimum 100×100 px

### Kitap (Güncelleme)

Aynı validasyonlar geçerlidir.  
`image` alanı opsiyoneldir.

---

## Çöp Kutusu Akışı

1. Admin kitap listesinden kitap silinir
2. Kayıt soft delete ile çöp kutusuna taşınır
3. Çöp kutusunda geri yükleme yapılabilir
4. Kalıcı silme işleminde veritabanı + görsel tamamen kaldırılır

---

## Testler

Projede PHPUnit feature ve unit testleri bulunur. Testler `phpunit.xml` içinde **SQLite bellek içi** veritabanı kullanır; çalıştırmak için ayrı MySQL kurulumu gerekmez.

### Tüm testleri çalıştırma

```bash
php artisan test
```

Belirli bir dosya veya filtre:

```bash
php artisan test tests/Feature/CatalogTest.php
php artisan test --filter=BookManagementTest
```

### Test kapsamı (özet)

| Alan | Dosya(lar) | Ne test edilir |
|------|------------|----------------|
| Katalog | `tests/Feature/CatalogTest.php` | Herkese açık liste/detay, soft delete gizleme, `/books` → 301 yönlendirme |
| Dashboard | `tests/Feature/DashboardTest.php` | Misafir / giriş yapmış kullanıcı erişimi |
| Admin yetki | `tests/Feature/Admin/AuthorizationTest.php` | Misafir, `user`, `admin` erişim kuralları |
| Kategoriler | `tests/Feature/Admin/CategoryManagementTest.php` | CRUD, kitaplı kategori silinemez, benzersiz isim |
| Kitaplar | `tests/Feature/Admin/BookManagementTest.php` | CRUD, kapak görseli, çöp kutusu, geri yükleme, kalıcı silme |
| Roller | `tests/Unit/UserRoleTest.php` | `isAdmin()`, `manage-library` gate |
| Kategori servisi | `tests/Unit/CategoryServiceTest.php` | Slug çakışması, silme kuralları |
| Auth (Breeze) | `tests/Feature/Auth/*` | Giriş, kayıt, şifre, e-posta doğrulama |
| Profil | `tests/Feature/ProfileTest.php` | Profil güncelleme / hesap silme |

Kayıt testleri `setUp` içinde `registration_enabled` açılır; kapalı kayıt senaryosu `test_registration_is_disabled_when_config_is_off` ile doğrulanır.

### Factory ve yardımcılar

- `database/factories/UserFactory.php` — `admin()` state ile test yöneticisi
- `database/factories/CategoryFactory.php`, `BookFactory.php`
- `tests/TestCase.php` — `adminUser()`, `regularUser()` yardımcı metotları

---

## Geliştirme Notları

- CKEditor CDN üzerinden çalışmaktadır
- `routes/api.php` şu an boştur
- Sanctum kurulumu yapılmadı
- Production ortamında:
  - `APP_DEBUG=false`
  - HTTPS
  - güçlü şifre politikası
  - cache/queue optimizasyonları önerilir

---

## Genel Yaklaşımım

Bu projeyi geliştirirken amacım sadece CRUD işlemleri yapmak değildi.  
Daha okunabilir, sürdürülebilir ve güvenli bir Laravel mimarisi oluşturmaya çalıştım.

Bu nedenle:

- Service katmanı kullandım
- Form Request yapısını tercih ettim
- Yetkilendirmeyi merkezi hale getirdim
- Güvenlik tarafına ekstra önem verdim
- Kullanıcı deneyimini geliştirmek için dashboard ve SweetAlert2 entegrasyonu yaptım
- Gerçek hayattaki edge-case senaryolarını düşünerek geliştirme yaptım