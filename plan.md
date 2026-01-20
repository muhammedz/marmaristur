# 🏖️ MARMARIS TUR SİTESİ - DETAYLI PROJE PLANI

## 📌 Proje Özeti

**Framework:** Laravel 10  
**Frontend:** Tailwind CSS (CDN)  
**Veritabanı:** MySQL  
**Tasarım:** Kurumsal, temiz, profesyonel (gradient yok)  
**Çok Dilli:** Evet (TR, EN, DE, RU vb.)  
**Referans:** https://www.happytoursturkey.com/tr/gunluk-turlar/?bolge=marmaris

### 🔧 MySQL Bağlantı Bilgileri
```
Host: localhost
Port: 3308
Database: marmaristur
Username: root
Password: (boş)
```

---

## 🌍 ÇOK DİLLİ YAPI VE SLUG YÖNETİMİ

### Mimari Kurallar (KESİN ve ZORUNLU)

**⚠️ ÖNEMLİ KURALLAR:**
1. ❌ **spatie/laravel-translatable KULLANILMAYACAK**
2. ✅ **Manuel translation tabloları** (tour_translations, category_translations, page_translations)
3. ✅ **Merkezi `slugs` tablosu** (polymorphic ilişki)
4. ❌ **Ana tablolarda (tours, pages, categories) slug alanı OLMAYACAK**
5. ✅ **Sabit metinler** resources/lang/{locale}/*.php dosyalarında
6. ✅ **SEO zorunlu:** meta_title, meta_description, hreflang
7. ✅ **Admin panelde TAB bazlı çeviri düzenleme**
8. ✅ **Slug değişikliğinde 301 redirect**

**Desteklenecek Diller (Başlangıç):**
- 🇹🇷 Türkçe (tr) - Varsayılan
- 🇬🇧 İngilizce (en)
- 🇩🇪 Almanca (de)
- 🇷🇺 Rusça (ru)

**URL Yapısı:**
- `example.com/tr/turlar` (Türkçe)
- `example.com/en/tours` (İngilizce)
- `example.com/de/touren` (Almanca)
- `example.com/ru/tury` (Rusça)
- `example.com/tr/tur/{slug}` (Tur detay - slug merkezi tablodan)

**Çeviri ve Slug Mantığı:**
- **İçerik (DB):** Turlar, kategoriler, sayfalar → translation tabloları
- **Slug (DB):** Merkezi `slugs` tablosu → polymorphic ilişki
- **Sabit Metinler (Lang Files):** Butonlar, formlar, validation, email → resources/lang/

### Merkezi Slug Sistemi

**Polymorphic İlişki:**
```
Tour (id: 1) → morphMany → Slugs
  - slug: "marmaris-jeep-safari" (locale: tr)
  - slug: "marmaris-jeep-safari-tour" (locale: en)
  - slug: "marmaris-jeep-safari-tour" (locale: de)

Page (id: 1) → morphMany → Slugs
  - slug: "hakkimizda" (locale: tr)
  - slug: "about-us" (locale: en)
  - slug: "uber-uns" (locale: de)
```

**Route Model Binding:**
```php
Route::get('/{locale}/tur/{slug}', [TourController::class, 'show'])
    ->name('tour.show');

// Controller'da:
public function show($locale, $slug) {
    $slugRecord = Slug::where('locale', $locale)
                      ->where('slug', $slug)
                      ->where('sluggable_type', Tour::class)
                      ->firstOrFail();
    
    $tour = $slugRecord->sluggable;
}
```

---

## 📊 VERİTABANI YAPISI

### 1. languages (Diller)
```sql
- id
- code (tr, en, de, ru)
- name (Türkçe, English, Deutsch, Русский)
- flag_icon
- is_active
- is_default
- sort_order
- timestamps
```

### 2. slugs (Merkezi Slug Tablosu - Polymorphic)
```sql
- id
- sluggable_type (varchar: App\Models\Tour, App\Models\Page, App\Models\Category)
- sluggable_id (integer)
- locale (varchar(5): tr, en, de, ru)
- slug (varchar(255))
- is_active (boolean, default: 1)
- timestamps
- UNIQUE KEY (locale, slug) ← Aynı dilde aynı slug olamaz
- INDEX (sluggable_type, sluggable_id)
- INDEX (locale, slug, is_active)
```

### 3. slug_redirects (301 Redirect için)
```sql
- id
- old_slug (varchar(255))
- new_slug (varchar(255))
- locale (varchar(5))
- sluggable_type
- sluggable_id
- redirect_type (301, 302)
- timestamps
- INDEX (locale, old_slug)
```

### 4. tours (Turlar - Ana Tablo)
```sql
- id
- price (decimal)
- duration (integer, dakika)
- start_time (time)
- end_time (time)
- has_guide (boolean)
- has_transfer (boolean)
- has_meal (boolean)
- transfer_note (varchar)
- image (varchar, ana görsel)
- gallery (json, çoklu görseller)
- category_id (foreign key)
- is_active (boolean)
- featured (boolean)
- view_count (integer)
- sort_order (integer)
- timestamps
- soft_deletes
- ❌ SLUG ALANI YOK!
```

### 5. tour_translations (Tur Çevirileri)
```sql
- id
- tour_id (foreign key)
- locale (varchar(5): tr, en, de, ru)
- name (varchar(255))
- short_description (text)
- description (longtext HTML)
- included_services (text)
- excluded_services (text)
- important_notes (text)
- meta_title (varchar(255)) ← SEO zorunlu
- meta_description (text) ← SEO zorunlu
- meta_keywords (varchar(255))
- timestamps
- UNIQUE KEY (tour_id, locale) ← Bir tur için her dil bir kez
- ❌ SLUG ALANI YOK! (slugs tablosunda)
```

### 6. categories (Kategoriler)
```sql
- id
- icon (varchar)
- is_active (boolean)
- sort_order (integer)
- timestamps
- ❌ SLUG ALANI YOK!
```

### 7. category_translations (Kategori Çevirileri)
```sql
- id
- category_id (foreign key)
- locale (varchar(5): tr, en, de, ru)
- name (varchar(255))
- description (text)
- meta_title (varchar(255))
- meta_description (text)
- timestamps
- UNIQUE KEY (category_id, locale)
- ❌ SLUG ALANI YOK!
```

### 8. tour_prices (Esnek Fiyatlandırma)
```sql
- id
- tour_id (foreign key)
- type (enum: adult, child, infant)
- price (decimal)
- currency (varchar: TRY, USD, EUR)
- valid_from (date, nullable)
- valid_to (date, nullable)
- is_active (boolean)
- timestamps
```

**Not:** Sezonluk ve kişi tipine göre fiyatlandırma için kullanılır.

### 9. tour_days (Tur Günleri)
```sql
- id
- tour_id (foreign key)
- day_code (varchar: monday, tuesday, wednesday...)
- is_available (boolean)
- timestamps
```

**Alternatif:** Günlere özel saat/fiyat farkı yoksa, `tours` tablosuna `available_days JSON DEFAULT '["monday","tuesday",...]'` şeklinde eklenebilir. Bu daha basit bir yapı sağlar.

### 10. bookings (Rezervasyonlar)
```sql
- id
- tour_id (foreign key)
- language_id (hangi dilde rezervasyon yapıldı)
- customer_name (varchar)
- customer_email (varchar)
- customer_phone (varchar)
- customer_country (varchar)
- hotel_name (varchar)
- room_number (varchar)
- booking_date (date, tur tarihi)
- number_of_adults (integer)
- number_of_children (integer)
- total_price (decimal)
- currency (varchar: TRY, USD, EUR)
- payment_method (enum: online, cash)
- payment_status (enum: pending, paid, cancelled)
- booking_status (enum: pending, confirmed, completed, cancelled)
- notes (text)
- admin_notes (text)
- timestamps
```

### 11. settings (Site Ayarları)
```sql
- id
- key (varchar)
- value (json)
- group (varchar: general, contact, social, seo)
- timestamps
```

### 12. pages (Sayfalar - Hakkımızda, İletişim vb.)
```sql
- id
- is_active (boolean)
- timestamps
- ❌ SLUG ALANI YOK!
```

### 13. page_translations (Sayfa Çevirileri)
```sql
- id
- page_id (foreign key)
- locale (varchar(5): tr, en, de, ru)
- title (varchar(255))
- content (longtext HTML)
- meta_title (varchar(255))
- meta_description (text)
- timestamps
- UNIQUE KEY (page_id, locale)
- ❌ SLUG ALANI YOK!
```

### 14. tour_reviews (Tur Yorumları)
```sql
- id
- tour_id (foreign key)
- customer_name (varchar(255))
- customer_email (varchar(255), nullable)
- rating (tinyint, 1-5)
- comment (text)
- is_approved (boolean, default: 0)
- locale (varchar(5): tr, en, de, ru)
- timestamps
- INDEX (tour_id, is_approved)
```

**Not:** Admin onayı ile yayınlanır. Frontend'de gösterilmeden önce `is_approved = 1` kontrolü yapılır.

### 15. activity_logs (Admin Aktivite Logları)
```sql
- id
- user_id (foreign key, nullable)
- action (varchar: create, update, delete, login, logout)
- model_type (varchar: Tour, Category, Booking vb.)
- model_id (integer, nullable)
- old_values (json, nullable)
- new_values (json, nullable)
- ip_address (varchar(45))
- user_agent (text)
- timestamps
- INDEX (user_id)
- INDEX (model_type, model_id)
- INDEX (created_at)
```

**Not:** Admin panelde "kim, ne zaman, ne yaptı?" takibi için kullanılır.

---

## 🎨 SAYFA YAPISI

### Frontend (Ziyaretçi Tarafı)

#### 1. Anasayfa (`/{locale}`)
**Bölümler:**
- Hero Section
  - Büyük başlık + slogan
  - Arama kutusu (tur adı, kategori)
  - Dil seçici (bayraklar)
- Öne Çıkan Turlar (6 adet, slider)
- Kategoriler (grid, ikonlu kartlar)
- Popüler Turlar (8 adet, grid)
- Neden Biz? (özellikler)
- İstatistikler (mutlu müşteri, tur sayısı vb.)
- Son Yorumlar (opsiyonel)
- İletişim Bilgileri

#### 2. Turlar Listesi (`/{locale}/turlar`)
**Özellikler:**
- Filtreleme sidebar
  - Kategori
  - Fiyat aralığı
  - Özellikler (rehber, transfer, yemek)
  - Süre
- Sıralama (fiyat, popülerlik, yeni)
- Grid layout (3 sütun)
- Sayfalama (12 tur/sayfa)
- Breadcrumb

#### 3. Tur Detay (`/{locale}/tur/{slug}`)
**Bölümler:**
- Tur başlığı + fiyat
- Galeri (lightbox)
- Özellikler (ikonlu)
  - Süre
  - Başlangıç saati
  - Rehber
  - Transfer
  - Yemek
- Müsait günler (takvim görünümü)
- Detaylı açıklama
- Dahil olanlar / olmayanlar
- Önemli notlar
- Rezervasyon formu (sticky sidebar)
- Benzer turlar (4 adet)
- Breadcrumb

#### 4. Rezervasyon Formu (Modal veya Sidebar)
**Alanlar:**
- Tur tarihi seçimi
- Yetişkin sayısı
- Çocuk sayısı (varsa)
- Ad Soyad
- Email
- Telefon
- Ülke
- Otel adı
- Oda numarası
- Özel notlar
- Toplam fiyat (dinamik)
- KVKK onayı
- Rezervasyon butonu

#### 5. Rezervasyon Onay (`/{locale}/rezervasyon-onay/{booking_id}`)
- Teşekkür mesajı
- Rezervasyon detayları
- Ödeme bilgileri
- İletişim bilgileri

#### 6. Hakkımızda (`/{locale}/hakkimizda`)
- Şirket hikayesi
- Misyon & Vizyon
- Ekip (opsiyonel)
- Sertifikalar

#### 7. İletişim (`/{locale}/iletisim`)
- İletişim formu
- Adres, telefon, email
- Harita (Google Maps)
- Sosyal medya linkleri
- WhatsApp butonu

#### 8. Diğer Sayfalar
- Gizlilik Politikası
- Kullanım Koşulları
- SSS (opsiyonel)

---

### Backend (Admin Panel)

**URL:** `/admin`

#### 1. Dashboard (`/admin/dashboard`)
- Toplam tur sayısı
- Toplam rezervasyon
- Bekleyen rezervasyonlar
- Bu ay gelir
- Popüler turlar grafiği
- Son rezervasyonlar listesi

#### 2. Tur Yönetimi (`/admin/tours`)
- Liste (tablo, arama, filtreleme)
- Yeni Tur Ekle
  - Genel bilgiler (fiyat, süre, özellikler)
  - Her dil için çeviriler (tabs)
  - Görsel yükleme (ana + galeri)
  - Müsait günler seçimi
  - Kategori seçimi
- Düzenle
- Sil (soft delete)
- Toplu işlemler (aktif/pasif)

#### 3. Kategori Yönetimi (`/admin/categories`)
- Liste
- Ekle/Düzenle (çok dilli)
- Sıralama (drag & drop)
- Sil

#### 4. Rezervasyon Yönetimi (`/admin/bookings`)
- Liste (filtreleme: tarih, durum, tur)
- Detay görüntüleme
- Durum güncelleme (onaylama, iptal)
- Notlar ekleme
- Excel export
- Email gönderme

#### 5. Dil Yönetimi (`/admin/languages`)
- Dil listesi
- Aktif/Pasif
- Varsayılan dil seçimi
- Sıralama

#### 6. Sayfa Yönetimi (`/admin/pages`)
- Hakkımızda, İletişim vb. sayfalar
- WYSIWYG editör
- Çok dilli içerik

#### 7. Site Ayarları (`/admin/settings`)
**Sekmeler:**
- Genel (site adı, logo, favicon)
- İletişim (telefon, email, adres)
- Sosyal Medya (Facebook, Instagram, WhatsApp)
- SEO (varsayılan meta)
- Email (SMTP ayarları)
- Para Birimi

#### 8. Kullanıcı Yönetimi (`/admin/users`)
- Admin kullanıcıları
- Rol yönetimi (opsiyonel)

---

## 🛠️ TEKNİK ÖZELLİKLER

### Laravel Paketleri

```json
{
  "intervention/image": "Resim işleme ve optimizasyon",
  "laravel/breeze": "Admin authentication",
  "barryvdh/laravel-debugbar": "Development (dev only)",
  "cviebrock/eloquent-sluggable": "SEO friendly URLs (opsiyonel)"
}
```

**NOT:** spatie/laravel-translatable ve mcamara/laravel-localization KULLANILMAYACAK!

### Middleware
- `SetLocale`: Route prefix'ten dil algılama ve session'a kaydetme
- `RedirectOldSlug`: Eski slug'ları yeni slug'lara 301 redirect
- `AdminMiddleware`: Admin panel erişim kontrolü

### Helpers (app/Helpers/helpers.php)
```php
// Aktif dil
function current_locale() { 
    return app()->getLocale(); 
}

// Model için slug getir
function get_slug($model, $locale = null) {
    $locale = $locale ?? current_locale();
    return $model->slugs()->where('locale', $locale)->where('is_active', 1)->first()?->slug;
}

// Slug'dan model bul
function find_by_slug($modelClass, $slug, $locale = null) {
    $locale = $locale ?? current_locale();
    $slugRecord = \App\Models\Slug::where('sluggable_type', $modelClass)
        ->where('locale', $locale)
        ->where('slug', $slug)
        ->where('is_active', 1)
        ->firstOrFail();
    
    return $slugRecord->sluggable;
}

// Çeviri varsa getir
function translate($model, $field, $locale = null) {
    $locale = $locale ?? current_locale();
    return $model->translations->where('locale', $locale)->first()?->$field ?? '';
}

// Dil değiştirme URL'i
function locale_route($locale, $model = null) {
    if ($model && method_exists($model, 'slugs')) {
        $slug = get_slug($model, $locale);
        $type = class_basename($model);
        $routeName = strtolower($type) . '.show';
        return route($routeName, ['locale' => $locale, 'slug' => $slug]);
    }
    return url("/{$locale}");
}

// Hreflang linkleri üret
function hreflang_tags($model) {
    $tags = [];
    foreach (config('app.locales') as $locale) {
        $slug = get_slug($model, $locale);
        if ($slug) {
            $type = strtolower(class_basename($model));
            $tags[] = [
                'locale' => $locale,
                'url' => url("/{$locale}/{$type}/{$slug}")
            ];
        }
    }
    return $tags;
}

// Fiyat formatlama
function format_price($price, $currency = 'TRY') {
    return number_format($price, 2) . ' ' . $currency;
}
```

### Services (app/Services/SlugService.php)
```php
class SlugService {
    // Slug oluştur
    public function generate($model, $title, $locale) {
        $baseSlug = Str::slug($title);
        $slug = $baseSlug;
        $counter = 1;
        
        // Aynı locale'de slug var mı kontrol et
        while ($this->slugExists($slug, $locale, $model)) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }
        
        return $slug;
    }
    
    // Slug var mı kontrol et
    public function slugExists($slug, $locale, $excludeModel = null) {
        $query = Slug::where('locale', $locale)->where('slug', $slug);
        
        if ($excludeModel) {
            $query->where(function($q) use ($excludeModel) {
                $q->where('sluggable_type', '!=', get_class($excludeModel))
                  ->orWhere('sluggable_id', '!=', $excludeModel->id);
            });
        }
        
        return $query->exists();
    }
    
    // Slug güncelle (eski slug için redirect oluştur)
    public function update($model, $newSlug, $locale) {
        $oldSlugRecord = $model->slugs()->where('locale', $locale)->first();
        
        if ($oldSlugRecord && $oldSlugRecord->slug !== $newSlug) {
            // 301 redirect kaydı oluştur
            SlugRedirect::create([
                'old_slug' => $oldSlugRecord->slug,
                'new_slug' => $newSlug,
                'locale' => $locale,
                'sluggable_type' => get_class($model),
                'sluggable_id' => $model->id,
                'redirect_type' => 301
            ]);
            
            // Eski slug'ı pasif yap
            $oldSlugRecord->update(['is_active' => 0]);
            
            // Cache temizle
            $this->clearCache($oldSlugRecord->slug, $locale);
        }
        
        // Yeni slug oluştur veya güncelle
        $slugRecord = $model->slugs()->updateOrCreate(
            ['locale' => $locale, 'is_active' => 1],
            ['slug' => $newSlug]
        );
        
        // Yeni slug'u cache'e ekle
        $this->cacheSlug($slugRecord);
        
        return $slugRecord;
    }
    
    // Slug'dan model bul (cache ile)
    public function findBySlug($modelClass, $slug, $locale) {
        $cacheKey = "slug:{$locale}:{$slug}";
        
        return Cache::remember($cacheKey, 3600, function() use ($modelClass, $slug, $locale) {
            $slugRecord = Slug::where('sluggable_type', $modelClass)
                ->where('locale', $locale)
                ->where('slug', $slug)
                ->where('is_active', 1)
                ->first();
            
            return $slugRecord ? $slugRecord->sluggable : null;
        });
    }
    
    // Slug'u cache'e ekle
    public function cacheSlug($slugRecord) {
        $cacheKey = "slug:{$slugRecord->locale}:{$slugRecord->slug}";
        Cache::put($cacheKey, $slugRecord->sluggable, 3600);
    }
    
    // Cache temizle
    public function clearCache($slug, $locale) {
        $cacheKey = "slug:{$locale}:{$slug}";
        Cache::forget($cacheKey);
    }
}
```

**Performans Notu:** Slug lookup işlemleri cache üzerinden yapılır (1 saat). Model güncellendiğinde veya slug değiştiğinde cache otomatik temizlenir.

### Trait (app/Traits/HasSlug.php)
```php
trait HasSlug {
    public function slugs() {
        return $this->morphMany(Slug::class, 'sluggable');
    }
    
    public function getSlugAttribute($locale = null) {
        $locale = $locale ?? app()->getLocale();
        return $this->slugs()->where('locale', $locale)->where('is_active', 1)->first()?->slug;
    }
    
    public function getUrlAttribute($locale = null) {
        $locale = $locale ?? app()->getLocale();
        $slug = $this->getSlugAttribute($locale);
        $type = strtolower(class_basename($this));
        return url("/{$locale}/{$type}/{$slug}");
    }
    
    // Model kaydedildiğinde cache temizle
    protected static function bootHasSlug() {
        static::saved(function ($model) {
            $model->slugs->each(function ($slugRecord) {
                app(SlugService::class)->clearCache($slugRecord->slug, $slugRecord->locale);
            });
        });
        
        static::deleted(function ($model) {
            $model->slugs->each(function ($slugRecord) {
                app(SlugService::class)->clearCache($slugRecord->slug, $slugRecord->locale);
            });
        });
    }
}
```

### Özellikler
- ✅ SEO dostu URL'ler (her dilde ayrı slug)
- ✅ Hreflang tags (her sayfa için)
- ✅ Meta title/description (zorunlu)
- ✅ Responsive tasarım (mobile-first)
- ✅ Image optimization (WebP)
- ✅ Lazy loading (görseller)
- ✅ Form validation (client + server)
- ✅ Email bildirimleri (çok dilli)
- ✅ Sitemap.xml (çok dilli)
- ✅ robots.txt
- ✅ Open Graph tags (çok dilli)
- ✅ Schema.org markup
- ✅ Google Analytics hazır
- ✅ WhatsApp entegrasyonu
- ✅ Breadcrumb navigation
- ✅ 404 sayfası (çok dilli)

---

## 🎨 TASARIM ÖZELLİKLERİ

### Renk Paleti (Kurumsal)

```css
/* Ana Renkler */
--primary: #0066CC (Mavi - deniz)
--primary-dark: #004C99
--primary-light: #3385D6

/* İkincil Renkler */
--secondary: #F59E0B (Turuncu - güneş)
--secondary-dark: #D97706

/* Nötr Renkler */
--gray-50: #F9FAFB
--gray-100: #F3F4F6
--gray-200: #E5E7EB
--gray-300: #D1D5DB
--gray-600: #4B5563
--gray-900: #111827

/* Durum Renkleri */
--success: #10B981
--warning: #F59E0B
--danger: #EF4444
--info: #3B82F6
```

### Tipografi

```css
/* Font Family */
font-family: 'Inter', system-ui, sans-serif;

/* Font Sizes */
--text-xs: 0.75rem
--text-sm: 0.875rem
--text-base: 1rem
--text-lg: 1.125rem
--text-xl: 1.25rem
--text-2xl: 1.5rem
--text-3xl: 1.875rem
--text-4xl: 2.25rem
```

### Bileşenler

**Kartlar:**
- Beyaz arka plan
- Hafif gölge (shadow-md)
- Border radius (rounded-lg)
- Hover efekti (shadow-lg, scale)

**Butonlar:**
- Primary: Mavi, beyaz text
- Secondary: Turuncu, beyaz text
- Outline: Border, transparent bg
- Rounded (rounded-lg)
- Hover: Koyu ton

**İkonlar:**
- Heroicons (Tailwind)
- 24x24px standart
- Stroke width: 1.5

**Formlar:**
- Temiz input'lar
- Label üstte
- Validation mesajları
- Focus state (ring)

---

## 📁 PROJE YAPISI

```
marmaris-tours/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Frontend/
│   │   │   │   ├── HomeController.php
│   │   │   │   ├── TourController.php ← Slug çözümleme
│   │   │   │   ├── BookingController.php
│   │   │   │   └── PageController.php ← Slug çözümleme
│   │   │   └── Admin/
│   │   │       ├── DashboardController.php
│   │   │       ├── TourController.php ← Slug yönetimi
│   │   │       ├── CategoryController.php ← Slug yönetimi
│   │   │       ├── BookingController.php
│   │   │       ├── LanguageController.php
│   │   │       ├── PageController.php ← Slug yönetimi
│   │   │       └── SettingController.php
│   │   └── Middleware/
│   │       ├── SetLocale.php ← Dil middleware
│   │       ├── RedirectOldSlug.php ← 301 redirect
│   │       └── AdminMiddleware.php
│   ├── Models/
│   │   ├── Tour.php ← morphMany(Slug::class, 'sluggable')
│   │   ├── TourTranslation.php ← belongsTo(Tour)
│   │   ├── Category.php ← morphMany(Slug::class, 'sluggable')
│   │   ├── CategoryTranslation.php ← belongsTo(Category)
│   │   ├── Page.php ← morphMany(Slug::class, 'sluggable')
│   │   ├── PageTranslation.php ← belongsTo(Page)
│   │   ├── Slug.php ← morphTo('sluggable')
│   │   ├── SlugRedirect.php
│   │   ├── Booking.php
│   │   ├── Language.php
│   │   └── Setting.php
│   ├── Services/
│   │   └── SlugService.php ← Slug oluşturma ve yönetim
│   ├── Traits/
│   │   └── HasSlug.php ← Slug trait (Tour, Page, Category için)
│   ├── Mail/
│   │   ├── BookingConfirmation.php
│   │   └── NewBookingNotification.php
│   └── Helpers/
│       └── helpers.php
├── database/
│   ├── migrations/
│   ├── seeders/
│   │   ├── LanguageSeeder.php
│   │   ├── CategorySeeder.php
│   │   └── SettingSeeder.php
│   └── factories/
├── resources/
│   ├── views/
│   │   ├── frontend/
│   │   │   ├── layouts/
│   │   │   │   ├── app.blade.php
│   │   │   │   ├── header.blade.php
│   │   │   │   └── footer.blade.php
│   │   │   ├── home/
│   │   │   │   └── index.blade.php
│   │   │   ├── tours/
│   │   │   │   ├── index.blade.php
│   │   │   │   └── show.blade.php
│   │   │   ├── bookings/
│   │   │   │   └── confirmation.blade.php
│   │   │   ├── pages/
│   │   │   │   ├── about.blade.php
│   │   │   │   └── contact.blade.php
│   │   │   └── components/
│   │   │       ├── tour-card.blade.php
│   │   │       ├── category-card.blade.php
│   │   │       ├── booking-form.blade.php
│   │   │       └── language-switcher.blade.php
│   │   └── admin/
│   │       ├── layouts/
│   │       │   ├── app.blade.php
│   │       │   ├── sidebar.blade.php
│   │       │   └── header.blade.php
│   │       ├── dashboard/
│   │       │   └── index.blade.php
│   │       ├── tours/
│   │       │   ├── index.blade.php
│   │       │   ├── create.blade.php
│   │       │   └── edit.blade.php
│   │       ├── categories/
│   │       ├── bookings/
│   │       ├── languages/
│   │       ├── pages/
│   │       └── settings/
│   ├── lang/
│   │   ├── tr/
│   │   │   ├── messages.php
│   │   │   ├── validation.php
│   │   │   └── auth.php
│   │   ├── en/
│   │   ├── de/
│   │   └── ru/
│   └── css/
│       └── app.css
├── routes/
│   ├── web.php
│   └── admin.php
└── public/
    ├── images/
    │   ├── tours/
    │   ├── categories/
    │   └── general/
    └── uploads/
```

---

## 🗺️ GELİŞTİRME YOL HARİTASI

### FAZA 1: Proje Kurulumu (1 gün)
- [x] Laravel 10 kurulumu
- [x] .env yapılandırması
  ```
  DB_CONNECTION=mysql
  DB_HOST=127.0.0.1
  DB_PORT=3308
  DB_DATABASE=marmaristur
  DB_USERNAME=root
  DB_PASSWORD=
  
  APP_LOCALE=tr
  APP_FALLBACK_LOCALE=tr
  ```
- [x] config/app.php güncelleme (locales array)
- [x] Tailwind CSS CDN entegrasyonu
- [x] MySQL veritabanı oluşturma (marmaristur)
- [ ] Git repository kurulumu
- [x] Gerekli paketlerin yüklenmesi (intervention/image, laravel/breeze)

### FAZA 2: Veritabanı (1.5 gün)
- [x] Migration dosyalarının oluşturulması
  - [x] **languages** (diller)
  - [x] **slugs** (merkezi slug tablosu - polymorphic)
  - [x] **slug_redirects** (301 redirect)
  - [x] **tours** (❌ slug alanı yok)
  - [x] **tour_translations** (❌ slug alanı yok)
  - [x] **tour_prices** (🆕 esnek fiyatlandırma)
  - [x] **tour_days**
  - [x] **tour_reviews** (🆕 tur yorumları)
  - [x] **categories** (❌ slug alanı yok)
  - [x] **category_translations** (❌ slug alanı yok)
  - [x] **pages** (❌ slug alanı yok)
  - [x] **page_translations** (❌ slug alanı yok)
  - [x] **bookings**
  - [x] **settings**
  - [x] **activity_logs** (🆕 admin aktivite takibi)
- [x] Seeder'ların yazılması
  - [x] LanguageSeeder (TR, EN, DE, RU)
  - [x] CategorySeeder (örnek kategoriler + slugs)
  - [x] SettingSeeder (varsayılan ayarlar)
- [x] Migration'ların çalıştırılması

### FAZA 3: Model ve İlişkiler (1.5 gün)
- [x] Model dosyalarının oluşturulması
  - [x] **Slug** model (morphTo)
  - [x] **SlugRedirect** model
  - [x] **Tour** model (morphMany slugs)
  - [x] **TourTranslation** model
  - [x] **TourPrice** model (🆕)
  - [x] **TourReview** model (🆕)
  - [x] **Category** model (morphMany slugs)
  - [x] **CategoryTranslation** model
  - [x] **Page** model (morphMany slugs)
  - [x] **PageTranslation** model
  - [x] **ActivityLog** model (🆕)
- [x] **HasSlug** trait oluşturma
  - slugs() ilişkisi
  - getSlugAttribute()
  - getUrlAttribute()
  - bootHasSlug() - cache temizleme
- [x] Model ilişkilerinin tanımlanması
  - [x] Tour -> morphMany(Slug) + hasMany(TourTranslation)
  - [x] Tour -> hasMany(TourPrice)
  - [x] Tour -> hasMany(TourReview)
  - [x] Tour -> Category (belongsTo)
  - [x] Tour -> TourDays (hasMany)
  - [x] Tour -> Bookings (hasMany)
  - [x] Slug -> morphTo(sluggable)
  - [x] Category -> morphMany(Slug) + hasMany(CategoryTranslation)
  - [x] Page -> morphMany(Slug) + hasMany(PageTranslation)
- [x] Accessor ve Mutator'lar
- [x] Model scope'ları (active, featured vb.)

### FAZA 4: Çok Dilli Yapı ve Slug Sistemi (1.5 gün)
- [x] **SetLocale** middleware oluşturma
  - Route prefix'ten locale algılama
  - Session'a kaydetme
  - app()->setLocale()
- [x] **RedirectOldSlug** middleware oluşturma
  - Eski slug kontrolü
  - 301 redirect
- [x] **SlugService** oluşturma
  - generate() - Slug oluşturma
  - slugExists() - Slug kontrolü
  - update() - Slug güncelleme + redirect kaydı
- [x] Route yapılandırması
  ```php
  Route::prefix('{locale}')
      ->middleware(['setlocale', 'redirect.old.slug'])
      ->group(function() {
          Route::get('/tur/{slug}', [TourController::class, 'show']);
          Route::get('/sayfa/{slug}', [PageController::class, 'show']);
      });
  ```
- [x] config/app.php'ye locales array ekleme
- [x] Helper fonksiyonları (app/Helpers/helpers.php)
  - current_locale()
  - get_slug()
  - find_by_slug()
  - translate()
  - locale_route()
  - hreflang_tags()
- [x] Dil dosyalarının hazırlanması
  - resources/lang/tr/messages.php
  - resources/lang/en/messages.php
  - resources/lang/de/messages.php
  - resources/lang/ru/messages.php
  - validation.php (her dil için)
  - auth.php (her dil için)
- [x] Dil değiştirici component (Blade)

### FAZA 5: Admin Panel - Temel Kurulum (1.5 gün)
**Not:** Önceki FAZA 5-8 birleştirildi.
- [x] Laravel Breeze kurulumu
- [x] Admin middleware
- [x] Admin route grubu
- [x] Login/Logout işlemleri
- [x] Admin layout tasarımı
- [x] Sidebar navigation
- [x] Header (kullanıcı menüsü)
- [x] Responsive sidebar
- [x] İstatistik kartları (Dashboard)
- [ ] Grafik entegrasyonu (Chart.js)
- [x] Son rezervasyonlar widget'ı
- [ ] Dil yönetimi (liste, aktif/pasif, varsayılan, sıralama)
- [x] **ActivityLog entegrasyonu** - Admin işlemlerini logla

### FAZA 6: Admin Panel - Kategori Yönetimi (1 gün)
- [x] Kategori listesi
- [x] Kategori ekleme
  - [x] Genel bilgiler (icon, aktif/pasif)
  - [x] **Çeviri tab'ları (TR, EN, DE, RU)** - `<x-translation-tabs>` component kullan
    - name, slug, description
    - meta_title, meta_description
- [ ] Kategori düzenleme
- [x] Kategori silme
- [ ] Sıralama (drag & drop - opsiyonel)

### FAZA 7: Admin Panel - Tur Yönetimi (2.5 gün)
- [x] Tur listesi (tablo, arama, filtreleme)
- [x] Tur ekleme formu
  - [ ] **Genel bilgiler tab'ı** (süre, özellikler, görsel)
  - [ ] **Fiyat yönetimi** (tour_prices tablosu ile)
    - Yetişkin/çocuk/bebek fiyatları
    - Döviz seçimi (TRY, USD, EUR)
    - Sezonluk fiyatlandırma (valid_from, valid_to)
  - [ ] **Çeviri tab'ları (TR, EN, DE, RU)** - `<x-translation-tabs>` component kullan
    - Her dil için ayrı tab
    - name
    - **slug (otomatik üretilecek, manuel düzenlenebilir)**
    - **Slug çakışma kontrolü (AJAX validation)**
    - short_description
    - description (WYSIWYG)
    - included_services, excluded_services
    - important_notes
    - **meta_title (zorunlu)**
    - **meta_description (zorunlu)**
    - meta_keywords
  - [ ] Görsel yükleme (ana + galeri)
  - [ ] Müsait günler seçimi (checkbox: Pzt, Sal, Çar...)
  - [ ] Kategori seçimi
- [ ] Tur düzenleme (aynı tab yapısı)
  - [ ] **Slug değişikliğinde uyarı göster**
  - [ ] **Eski slug için 301 redirect oluştur**
- [ ] Tur silme (soft delete)
- [ ] Toplu işlemler (aktif/pasif)
- [ ] Image upload ve resize (intervention/image)
- [ ] **SlugService entegrasyonu**
  - Otomatik slug üretimi
  - Slug validasyonu
  - Slug güncelleme + redirect

**🆕 Blade Component Önerisi:**
```blade
{{-- resources/views/components/translation-tabs.blade.php --}}
<x-translation-tabs :model="$tour" :fields="['name', 'description', 'meta_title', 'meta_description']" />
```
Bu component, Tur, Kategori ve Sayfa formlarında tekrar eden çeviri tab'larını merkezi bir yerden yönetir.

### FAZA 8: Admin Panel - Rezervasyon Yönetimi (1 gün)
- [x] Rezervasyon listesi
- [x] Filtreleme (tarih, durum, tur)
- [x] Rezervasyon detay modal
- [x] Durum güncelleme
- [x] Admin notları
- [ ] Excel export

### FAZA 9: Admin Panel - Sayfa Yönetimi (1 gün)
- [ ] Sayfa listesi
- [ ] Sayfa ekleme/düzenleme
  - [ ] Genel bilgiler (aktif/pasif)
  - [ ] **Çeviri tab'ları (TR, EN, DE, RU)** - `<x-translation-tabs>` component kullan
    - title, slug
    - content (WYSIWYG - TinyMCE)
    - meta_title, meta_description
- [ ] WYSIWYG editör entegrasyonu (TinyMCE veya CKEditor)

### FAZA 10: Admin Panel - Site Ayarları (1 gün)
- [ ] Genel ayarlar
- [ ] İletişim bilgileri
- [ ] Sosyal medya linkleri
- [ ] SEO ayarları
- [ ] Email ayarları
- [ ] Logo/Favicon yükleme
- [ ] **WhatsApp ayarları**
  - WhatsApp numara yapılandırması
  - WhatsApp Business API entegrasyonu (opsiyonel)

### FAZA 11: Frontend - Layout (1 gün)
- [x] Ana layout (header, footer)
- [x] Header navigation
- [x] Dil değiştirici
- [x] Footer (linkler, iletişim, sosyal medya)
- [x] Responsive menü
- [x] Breadcrumb component

### FAZA 12: Frontend - Anasayfa (2 gün)
- [x] Hero section
- [x] Arama kutusu
- [x] Öne çıkan turlar slider
- [x] Kategoriler grid
- [x] Popüler turlar grid
- [ ] Neden biz? bölümü
- [ ] İstatistikler
- [ ] İletişim bilgileri

### FAZA 13: Frontend - Turlar Listesi (1.5 gün)
- [x] Filtreleme sidebar
  - [x] Kategori filtresi
  - [x] Fiyat aralığı
  - [x] Özellikler (checkbox)
- [x] Sıralama dropdown
- [x] Tur kartları (grid)
  - [x] **Slug'dan URL oluşturma**
  - [x] Çeviri gösterimi
- [x] Sayfalama
- [x] Responsive tasarım

### FAZA 14: Frontend - Tur Detay (2 gün)
- [x] Tur başlığı ve fiyat (🆕 tour_prices'dan dinamik)
- [x] Galeri (lightbox)
- [x] Özellikler (ikonlu)
- [x] Müsait günler gösterimi
- [x] Detaylı açıklama
- [x] Dahil/Hariç listeler
- [x] Önemli notlar
- [x] Benzer turlar
- [x] **Tur Yorumları** (🆕 tour_reviews tablosundan)
  - Onaylı yorumları göster
  - Ortalama puan hesaplama
- [x] **SEO Implementation:**
  - [x] Meta title/description (DB'den)
  - [x] Hreflang tags (tüm diller için)
  - [ ] Open Graph tags (çok dilli)
  - [ ] Schema.org markup (Tour, Product, AggregateRating)
  - [x] Canonical URL

### FAZA 15: Frontend - Rezervasyon Sistemi (2 gün)
- [x] Rezervasyon formu (sticky sidebar)
- [x] Tarih seçici (datepicker)
- [x] Kişi sayısı seçimi (yetişkin/çocuk/bebek)
- [x] **Dinamik fiyat hesaplama** (tour_prices tablosundan)
- [x] Form validation (client-side)
- [x] Form gönderimi (AJAX)
- [x] Rezervasyon controller
- [ ] Email bildirimleri
  - [ ] Müşteriye onay maili
  - [ ] Admin'e bildirim maili
- [ ] **WhatsApp bildirimi** (opsiyonel - Business API ile)
- [x] Rezervasyon onay sayfası

### FAZA 16: Frontend - Diğer Sayfalar (1 gün)
- [ ] Hakkımızda sayfası
- [ ] İletişim sayfası
  - [ ] İletişim formu
  - [ ] Google Maps entegrasyonu
  - [ ] WhatsApp butonu (wa.me link)
- [ ] Gizlilik Politikası
- [ ] Kullanım Koşulları
- [ ] 404 sayfası (çok dilli)

### FAZA 17: SEO ve Optimizasyon (1 gün)
- [ ] Meta tag'ler (her sayfa)
- [ ] Sitemap.xml (çok dilli)
- [ ] robots.txt
- [ ] Image optimization (WebP)
- [ ] Lazy loading
- [ ] Page speed optimization
- [ ] Google Analytics entegrasyonu
- [ ] **Tailwind CSS Production Build**
  ```bash
  npx tailwindcss -i input.css -o output.css --minify
  ```
  **Not:** Development'ta CDN kullanılır, production öncesi minified CSS build alınır.

### FAZA 18: Test ve Hata Düzeltme (4 gün)
**Not:** Test süresi artırıldı (çok dilli yapı, slug redirect, email ve form validation için).
- [ ] Tüm formların test edilmesi
- [ ] Çok dilli yapının test edilmesi
  - [ ] Tüm dillerde içerik görüntüleme
  - [ ] Dil değiştirme
  - [ ] Hreflang tag doğrulama
- [ ] Slug sistemi testleri
  - [ ] 301 redirect testleri
  - [ ] Slug çakışma kontrolü
  - [ ] Cache doğrulama
- [ ] Responsive tasarım kontrolü
- [ ] Browser uyumluluğu (Chrome, Firefox, Safari, Edge)
- [ ] Email gönderimlerinin testi
- [ ] Admin panel tüm özelliklerin testi
- [ ] Güvenlik kontrolleri
- [ ] Performance testleri
- [ ] **ActivityLog doğrulama**

### FAZA 19: Deployment Hazırlığı (0.5 gün)
- [ ] Production .env ayarları
- [ ] Database backup
- [ ] **Tailwind CSS production build**
- [ ] Deployment dokümantasyonu
- [ ] Server gereksinimleri listesi

---

## 📦 DEPLOYMENT GEREKSİNİMLERİ

### Server Gereksinimleri
- PHP 8.1+
- MySQL 5.7+ / MariaDB 10.3+
- Composer
- Node.js & NPM (build için)
- SSL sertifikası

### PHP Extensions
- BCMath
- Ctype
- Fileinfo
- JSON
- Mbstring
- OpenSSL
- PDO
- Tokenizer
- XML
- GD / Imagick

### Önerilen Hosting
- Shared Hosting: Hostinger, Turhost
- VPS: DigitalOcean, Linode
- Cloud: AWS, Google Cloud

---

## 📝 NOTLAR

### Güvenlik
- CSRF koruması (Laravel default)
- XSS koruması
- SQL Injection koruması (Eloquent)
- File upload validation
- Rate limiting (API ve formlar)
- Admin panel IP kısıtlaması (opsiyonel)

### Performance
- Query optimization (eager loading)
- Cache kullanımı (turlar, kategoriler)
- Image lazy loading
- CDN kullanımı (görseller için)
- Database indexing

### Bakım
- Log monitoring
- Database backup (günlük)
- Regular updates (Laravel, packages)
- Security patches

---

## 🎯 TOPLAM SÜRE TAHMİNİ

**Geliştirme:** 19 faza x ortalama = ~21 gün  
**Test:** 4 gün  
**Deployment:** 0.5 gün  

**TOPLAM:** ~25.5 gün (yaklaşık 1 ay)

**Not:** FAZA 5-8 birleştirildi (1.5 gün), test süresi 2'den 4 güne çıkarıldı.

---

## ✅ ONAY SONRASI

Plan onaylandıktan sonra:
1. Laravel projesini oluşturacağım
2. Veritabanı yapısını kuracağım
3. Adım adım geliştirmeye başlayacağım
4. Her fazda size bilgi vereceğim

**Hazır mısınız? 🚀**
