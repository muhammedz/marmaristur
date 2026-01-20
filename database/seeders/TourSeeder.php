<?php

namespace Database\Seeders;

use App\Models\Tour;
use App\Models\TourTranslation;
use App\Models\Slug;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;

class TourSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::all();
        
        if ($categories->isEmpty()) {
            $this->command->error('Önce kategorileri oluşturun!');
            return;
        }
        
        // Unsplash resim URL'leri - Marmaris/Deniz temalı
        $tourImages = [
            'https://images.unsplash.com/photo-1544551763-46a013bb70d5?w=800&q=80', // Jeep
            'https://images.unsplash.com/photo-1544551763-77932f247e33?w=800&q=80', // Boat
            'https://images.unsplash.com/photo-1559128010-7c1ad6e1b6a5?w=800&q=80', // Beach
            'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=800&q=80', // Sandy beach
            'https://images.unsplash.com/photo-1530538987395-032d1800fdd4?w=800&q=80', // Diving
            'https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?w=800&q=80', // Lake
            'https://images.unsplash.com/photo-1499793983690-e29da59ef1c2?w=800&q=80', // Beach house
            'https://images.unsplash.com/photo-1468413253725-0d5181091126?w=800&q=80', // Sunset
            'https://images.unsplash.com/photo-1583394293214-28d9898e3a54?w=800&q=80', // Scuba
            'https://images.unsplash.com/photo-1504681869696-d977211a5f4c?w=800&q=80', // Yacht
        ];
        
        $tours = [
            [
                'price' => 150.00,
                'duration' => 480,
                'start_time' => '09:00:00',
                'has_guide' => true,
                'has_transfer' => true,
                'has_meal' => true,
                'category_id' => $categories->first()->id,
                'is_active' => true,
                'featured' => true,
                'image' => $tourImages[0],
                'translations' => [
                    'tr' => [
                        'name' => 'Marmaris Jeep Safari Turu',
                        'slug' => 'marmaris-jeep-safari-turu',
                        'short_description' => 'Marmaris çevresindeki muhteşem doğayı keşfedin',
                        'description' => 'Marmaris Jeep Safari Turu ile dağlarda unutulmaz bir macera yaşayın. Muhteşem manzaralar, köy ziyaretleri ve eğlence dolu bir gün sizi bekliyor.',
                        'included_services' => "- Otel transfer hizmeti\n- Öğle yemeği\n- Profesyonel rehber\n- Sigorta",
                        'excluded_services' => "- İçecekler\n- Kişisel harcamalar",
                        'important_notes' => "- Rahat kıyafet ve ayakkabı giyiniz\n- Güneş kremi ve şapka almayı unutmayın",
                        'meta_title' => 'Marmaris Jeep Safari Turu - En İyi Fiyatlar',
                        'meta_description' => 'Marmaris Jeep Safari Turu ile dağlarda macera dolu bir gün geçirin.',
                    ],
                    'en' => [
                        'name' => 'Marmaris Jeep Safari Tour',
                        'slug' => 'marmaris-jeep-safari-tour',
                        'short_description' => 'Discover the magnificent nature around Marmaris',
                        'description' => 'Experience an unforgettable adventure in the mountains with Marmaris Jeep Safari Tour.',
                        'included_services' => "- Hotel transfer\n- Lunch\n- Professional guide\n- Insurance",
                        'excluded_services' => "- Drinks\n- Personal expenses",
                        'important_notes' => "- Wear comfortable clothes\n- Don't forget sunscreen",
                        'meta_title' => 'Marmaris Jeep Safari Tour - Best Prices',
                        'meta_description' => 'Spend an adventurous day in the mountains.',
                    ],
                ]
            ],
            [
                'price' => 200.00,
                'duration' => 360,
                'start_time' => '10:00:00',
                'has_guide' => true,
                'has_transfer' => true,
                'has_meal' => true,
                'category_id' => $categories->first()->id,
                'is_active' => true,
                'featured' => true,
                'image' => $tourImages[1],
                'translations' => [
                    'tr' => [
                        'name' => 'Dalyan Tekne Turu',
                        'slug' => 'dalyan-tekne-turu',
                        'short_description' => 'Dalyan kanallarında tekne turu ve Kaunos antik kenti',
                        'description' => 'Dalyan\'ın eşsiz güzelliklerini keşfedin. Kaunos antik kenti, çamur banyoları ve İztuzu plajı.',
                        'included_services' => "- Otel transfer\n- Tekne turu\n- Öğle yemeği\n- Rehber",
                        'excluded_services' => "- Müze giriş ücreti\n- İçecekler",
                        'important_notes' => "- Mayo ve havlu getirin\n- Rahat ayakkabı giyin",
                        'meta_title' => 'Dalyan Tekne Turu - Marmaris',
                        'meta_description' => 'Dalyan tekne turu ile Kaunos antik kentini keşfedin.',
                    ],
                    'en' => [
                        'name' => 'Dalyan Boat Tour',
                        'slug' => 'dalyan-boat-tour',
                        'short_description' => 'Boat tour in Dalyan channels and Kaunos ancient city',
                        'description' => 'Discover the unique beauties of Dalyan with mud baths and Iztuzu beach.',
                        'included_services' => "- Hotel transfer\n- Boat tour\n- Lunch\n- Guide",
                        'excluded_services' => "- Museum entrance\n- Drinks",
                        'important_notes' => "- Bring swimsuit and towel",
                        'meta_title' => 'Dalyan Boat Tour - Marmaris',
                        'meta_description' => 'Discover Kaunos ancient city with Dalyan boat tour.',
                    ],
                ]
            ],
            [
                'price' => 180.00,
                'duration' => 420,
                'start_time' => '09:30:00',
                'has_guide' => true,
                'has_transfer' => true,
                'has_meal' => true,
                'category_id' => $categories->first()->id,
                'is_active' => true,
                'featured' => true,
                'image' => $tourImages[2],
                'translations' => [
                    'tr' => [
                        'name' => 'Kleopatra Adası Turu',
                        'slug' => 'kleopatra-adasi-turu',
                        'short_description' => 'Eşsiz kumlarıyla ünlü Kleopatra Adasını keşfedin',
                        'description' => 'Mısır\'dan getirilen özel kumlarıyla ünlü Kleopatra Adası\'nda yüzün ve güneşlenin.',
                        'included_services' => "- Tekne turu\n- Otel transfer\n- Öğle yemeği\n- Rehber",
                        'excluded_services' => "- Ada giriş ücreti\n- İçecekler",
                        'important_notes' => "- Kumdan almak yasaktır\n- Deniz ayakkabısı önerilir",
                        'meta_title' => 'Kleopatra Adası Turu',
                        'meta_description' => 'Kleopatra Adası turu ile eşsiz plajda bir gün geçirin.',
                    ],
                    'en' => [
                        'name' => 'Cleopatra Island Tour',
                        'slug' => 'cleopatra-island-tour',
                        'short_description' => 'Discover Cleopatra Island with unique sand',
                        'description' => 'Swim and sunbathe at Cleopatra Island famous for sand brought from Egypt.',
                        'included_services' => "- Boat tour\n- Hotel transfer\n- Lunch\n- Guide",
                        'excluded_services' => "- Island entrance fee\n- Drinks",
                        'important_notes' => "- Taking sand is prohibited",
                        'meta_title' => 'Cleopatra Island Tour',
                        'meta_description' => 'Spend a day at the unique beach with Cleopatra Island tour.',
                    ],
                ]
            ],
            [
                'price' => 250.00,
                'duration' => 300,
                'start_time' => '08:00:00',
                'has_guide' => true,
                'has_transfer' => true,
                'has_meal' => false,
                'category_id' => $categories->first()->id,
                'is_active' => true,
                'featured' => false,
                'image' => $tourImages[3],
                'translations' => [
                    'tr' => [
                        'name' => 'Pamukkale Günübirlik Tur',
                        'slug' => 'pamukkale-gunubirlik-tur',
                        'short_description' => 'Beyaz travertenleri ve antik Hierapolis şehrini görün',
                        'description' => 'UNESCO Dünya Mirası Listesi\'ndeki Pamukkale travertenlerini ve Hierapolis antik kentini keşfedin.',
                        'included_services' => "- Klimalı araç transfer\n- Profesyonel rehber\n- Sigorta",
                        'excluded_services' => "- Yemekler\n- Giriş ücretleri\n- Kişisel harcamalar",
                        'important_notes' => "- Erken kalkış gerektirir\n- Rahat yürüyüş ayakkabısı şart",
                        'meta_title' => 'Pamukkale Günübirlik Tur',
                        'meta_description' => 'Marmaris\'ten Pamukkale günübirlik tur.',
                    ],
                    'en' => [
                        'name' => 'Pamukkale Day Trip',
                        'slug' => 'pamukkale-day-trip',
                        'short_description' => 'See white travertines and ancient Hierapolis city',
                        'description' => 'Discover Pamukkale travertines and Hierapolis ancient city on UNESCO World Heritage List.',
                        'included_services' => "- Air-conditioned transfer\n- Professional guide\n- Insurance",
                        'excluded_services' => "- Meals\n- Entrance fees\n- Personal expenses",
                        'important_notes' => "- Early wake up required",
                        'meta_title' => 'Pamukkale Day Trip',
                        'meta_description' => 'Day trip to Pamukkale from Marmaris.',
                    ],
                ]
            ],
            [
                'price' => 120.00,
                'duration' => 240,
                'start_time' => '09:00:00',
                'has_guide' => true,
                'has_transfer' => true,
                'has_meal' => false,
                'category_id' => $categories->first()->id,
                'is_active' => true,
                'featured' => true,
                'image' => $tourImages[4],
                'translations' => [
                    'tr' => [
                        'name' => 'Dalış Deneyimi',
                        'slug' => 'dalis-deneyimi',
                        'short_description' => 'Yeni başlayanlar için deniz altı keşfi',
                        'description' => 'Profesyonel eğitmenler eşliğinde ilk dalış deneyiminizi yaşayın. Ekipman ve eğitim dahil.',
                        'included_services' => "- Dalış ekipmanı\n- Eğitim\n- Transfer\n- Sigorta",
                        'excluded_services' => "- Fotoğraf ve video\n- İkinci dalış",
                        'important_notes' => "- Yüzme bilmeniz gerekli\n- Sağlık sorunu olmamalı",
                        'meta_title' => 'Marmaris Dalış Deneyimi',
                        'meta_description' => 'Marmaris\'te dalış deneyimi yaşayın.',
                    ],
                    'en' => [
                        'name' => 'Scuba Diving Experience',
                        'slug' => 'scuba-diving-experience',
                        'short_description' => 'Underwater discovery for beginners',
                        'description' => 'Experience your first dive with professional instructors. Equipment and training included.',
                        'included_services' => "- Diving equipment\n- Training\n- Transfer\n- Insurance",
                        'excluded_services' => "- Photos and videos\n- Second dive",
                        'important_notes' => "- Swimming required\n- No health issues",
                        'meta_title' => 'Marmaris Scuba Diving',
                        'meta_description' => 'Scuba diving experience in Marmaris.',
                    ],
                ]
            ],
            [
                'price' => 90.00,
                'duration' => 480,
                'start_time' => '10:30:00',
                'has_guide' => false,
                'has_transfer' => false,
                'has_meal' => true,
                'category_id' => $categories->first()->id,
                'is_active' => true,
                'featured' => false,
                'image' => $tourImages[5],
                'translations' => [
                    'tr' => [
                        'name' => 'Marmaris Tekne Turu',
                        'slug' => 'marmaris-tekne-turu',
                        'short_description' => 'Koylar ve adalar arasında yüzme molalı tekne gezisi',
                        'description' => 'Marmaris\'in en güzel koylarını tekne ile keşfedin. Yüzme molaları ve açık büfe öğle yemeği.',
                        'included_services' => "- Tekne turu\n- Açık büfe öğle yemeği\n- Yüzme molaları",
                        'excluded_services' => "- Transfer\n- İçecekler\n- Su sporları",
                        'important_notes' => "- Mayo ve havlu getirin\n- Güneş kremi kullanın",
                        'meta_title' => 'Marmaris Tekne Turu',
                        'meta_description' => 'Marmaris tekne turu ile koylarda yüzün.',
                    ],
                    'en' => [
                        'name' => 'Marmaris Boat Trip',
                        'slug' => 'marmaris-boat-trip',
                        'short_description' => 'Boat trip to bays and islands with swimming stops',
                        'description' => 'Discover the most beautiful bays of Marmaris by boat. Swimming stops and buffet lunch.',
                        'included_services' => "- Boat trip\n- Buffet lunch\n- Swimming stops",
                        'excluded_services' => "- Transfer\n- Drinks\n- Water sports",
                        'important_notes' => "- Bring swimsuit and towel",
                        'meta_title' => 'Marmaris Boat Trip',
                        'meta_description' => 'Swim in bays with Marmaris boat trip.',
                    ],
                ]
            ],
            [
                'price' => 160.00,
                'duration' => 540,
                'start_time' => '08:30:00',
                'has_guide' => true,
                'has_transfer' => true,
                'has_meal' => true,
                'category_id' => $categories->first()->id,
                'is_active' => true,
                'featured' => true,
                'image' => $tourImages[6],
                'translations' => [
                    'tr' => [
                        'name' => 'Ege Adaları Turu',
                        'slug' => 'ege-adalari-turu',
                        'short_description' => 'Yunan adalarına günübirlik gezi',
                        'description' => 'Rodos veya Simi adasına günübirlik gezi. Vize işlemleri dahil, benzersiz ada deneyimi.',
                        'included_services' => "- Feribot bileti\n- Vize işlemleri\n- Rehber hizmeti",
                        'excluded_services' => "- Yemekler\n- Alışveriş\n- Ada içi ulaşım",
                        'important_notes' => "- Pasaport zorunlu\n- En az 6 ay geçerli olmalı",
                        'meta_title' => 'Ege Adaları Turu - Rodos Simi',
                        'meta_description' => 'Marmaris\'ten Yunan adalarına günübirlik tur.',
                    ],
                    'en' => [
                        'name' => 'Greek Islands Tour',
                        'slug' => 'greek-islands-tour',
                        'short_description' => 'Day trip to Greek islands',
                        'description' => 'Day trip to Rhodes or Symi island. Visa procedures included, unique island experience.',
                        'included_services' => "- Ferry ticket\n- Visa procedures\n- Guide service",
                        'excluded_services' => "- Meals\n- Shopping\n- Island transportation",
                        'important_notes' => "- Passport required\n- Must be valid for 6 months",
                        'meta_title' => 'Greek Islands Tour - Rhodes Symi',
                        'meta_description' => 'Day trip to Greek islands from Marmaris.',
                    ],
                ]
            ],
            [
                'price' => 75.00,
                'duration' => 180,
                'start_time' => '17:00:00',
                'has_guide' => false,
                'has_transfer' => true,
                'has_meal' => false,
                'category_id' => $categories->first()->id,
                'is_active' => true,
                'featured' => false,
                'image' => $tourImages[7],
                'translations' => [
                    'tr' => [
                        'name' => 'Gün Batımı Turu',
                        'slug' => 'gun-batimi-turu',
                        'short_description' => 'Romantik gün batımı tekne gezisi',
                        'description' => 'Akdeniz\'in en güzel gün batımını denizden izleyin. Müzik ve içecek eşliğinde.',
                        'included_services' => "- Tekne turu\n- Karşılama içeceği\n- Müzik",
                        'excluded_services' => "- Yemek\n- Ek içecekler",
                        'important_notes' => "- Hava durumu değişebilir\n- Sıcak giyinin",
                        'meta_title' => 'Marmaris Gün Batımı Turu',
                        'meta_description' => 'Romantik gün batımı tekne turu.',
                    ],
                    'en' => [
                        'name' => 'Sunset Cruise',
                        'slug' => 'sunset-cruise',
                        'short_description' => 'Romantic sunset boat trip',
                        'description' => 'Watch the most beautiful sunset of Mediterranean from the sea with music and drinks.',
                        'included_services' => "- Boat cruise\n- Welcome drink\n- Music",
                        'excluded_services' => "- Food\n- Extra drinks",
                        'important_notes' => "- Weather may change\n- Dress warm",
                        'meta_title' => 'Marmaris Sunset Cruise',
                        'meta_description' => 'Romantic sunset boat cruise.',
                    ],
                ]
            ],
            [
                'price' => 220.00,
                'duration' => 600,
                'start_time' => '07:30:00',
                'has_guide' => true,
                'has_transfer' => true,
                'has_meal' => true,
                'category_id' => $categories->first()->id,
                'is_active' => true,
                'featured' => false,
                'image' => $tourImages[8],
                'translations' => [
                    'tr' => [
                        'name' => 'Efes Antik Kenti Turu',
                        'slug' => 'efes-antik-kenti-turu',
                        'short_description' => 'Dünyanın en iyi korunmuş antik kentini ziyaret edin',
                        'description' => 'Efes antik kentini profesyonel rehber eşliğinde keşfedin. Meryem Ana Evi dahil.',
                        'included_services' => "- Klimalı transfer\n- Rehber\n- Öğle yemeği\n- Sigorta",
                        'excluded_services' => "- Giriş ücretleri\n- Kişisel harcamalar",
                        'important_notes' => "- Uzun yürüyüş yapılacak\n- Rahat ayakkabı şart",
                        'meta_title' => 'Efes Antik Kenti Turu',
                        'meta_description' => 'Marmaris\'ten Efes antik kenti günübirlik tur.',
                    ],
                    'en' => [
                        'name' => 'Ephesus Ancient City Tour',
                        'slug' => 'ephesus-ancient-city-tour',
                        'short_description' => 'Visit the best preserved ancient city in the world',
                        'description' => 'Discover Ephesus ancient city with professional guide. House of Virgin Mary included.',
                        'included_services' => "- Air-conditioned transfer\n- Guide\n- Lunch\n- Insurance",
                        'excluded_services' => "- Entrance fees\n- Personal expenses",
                        'important_notes' => "- Long walking\n- Comfortable shoes required",
                        'meta_title' => 'Ephesus Ancient City Tour',
                        'meta_description' => 'Day trip to Ephesus from Marmaris.',
                    ],
                ]
            ],
            [
                'price' => 300.00,
                'duration' => 480,
                'start_time' => '09:00:00',
                'has_guide' => true,
                'has_transfer' => true,
                'has_meal' => true,
                'category_id' => $categories->first()->id,
                'is_active' => true,
                'featured' => true,
                'image' => $tourImages[9],
                'translations' => [
                    'tr' => [
                        'name' => 'Özel Yat Turu',
                        'slug' => 'ozel-yat-turu',
                        'short_description' => 'VIP lüks yat deneyimi',
                        'description' => 'Özel yatla Marmaris koylarını keşfedin. Kaptan ve mürettebat hizmeti, lüks bir deneyim.',
                        'included_services' => "- Özel yat\n- Kaptan\n- Yakıt\n- Öğle yemeği\n- İçecekler",
                        'excluded_services' => "- Su sporları ekipmanı\n- Bahşiş",
                        'important_notes' => "- Maksimum 8 kişi\n- Özel gruplara önerilir",
                        'meta_title' => 'Marmaris Özel Yat Turu',
                        'meta_description' => 'VIP lüks yat turu ile Marmaris koyları.',
                    ],
                    'en' => [
                        'name' => 'Private Yacht Tour',
                        'slug' => 'private-yacht-tour',
                        'short_description' => 'VIP luxury yacht experience',
                        'description' => 'Discover Marmaris bays with private yacht. Captain and crew service, luxury experience.',
                        'included_services' => "- Private yacht\n- Captain\n- Fuel\n- Lunch\n- Drinks",
                        'excluded_services' => "- Water sports equipment\n- Tips",
                        'important_notes' => "- Maximum 8 people\n- Recommended for private groups",
                        'meta_title' => 'Marmaris Private Yacht Tour',
                        'meta_description' => 'VIP luxury yacht tour to Marmaris bays.',
                    ],
                ]
            ],
        ];
        
        // Önce mevcut turları temizle
        Tour::query()->delete();
        Slug::where('sluggable_type', Tour::class)->delete();
        TourTranslation::query()->delete();
        
        foreach ($tours as $index => $tourData) {
            $translations = $tourData['translations'];
            $imageUrl = $tourData['image'];
            unset($tourData['translations'], $tourData['image']);
            
            // Resmi indir ve kaydet
            $imageName = 'tours/tour-' . ($index + 1) . '.jpg';
            try {
                $imageContent = file_get_contents($imageUrl);
                Storage::disk('public')->put($imageName, $imageContent);
                $tourData['image'] = $imageName;
            } catch (\Exception $e) {
                $tourData['image'] = null;
                $this->command->warn("Resim indirilemedi: $imageUrl");
            }
            
            $tour = Tour::create($tourData);
            
            foreach ($translations as $locale => $translation) {
                TourTranslation::create([
                    'tour_id' => $tour->id,
                    'locale' => $locale,
                    'name' => $translation['name'],
                    'short_description' => $translation['short_description'],
                    'description' => $translation['description'],
                    'included_services' => $translation['included_services'],
                    'excluded_services' => $translation['excluded_services'],
                    'important_notes' => $translation['important_notes'],
                    'meta_title' => $translation['meta_title'],
                    'meta_description' => $translation['meta_description'],
                ]);
                
                Slug::create([
                    'sluggable_type' => Tour::class,
                    'sluggable_id' => $tour->id,
                    'locale' => $locale,
                    'slug' => $translation['slug'],
                    'is_active' => true
                ]);
            }
            
            $this->command->info("Tur oluşturuldu: " . $translations['tr']['name']);
        }
        
        $this->command->info('10 örnek tur başarıyla oluşturuldu!');
    }
}
