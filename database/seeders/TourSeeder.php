<?php

namespace Database\Seeders;

use App\Models\Tour;
use App\Models\TourTranslation;
use App\Models\Slug;
use App\Models\Category;
use Illuminate\Database\Seeder;

class TourSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::first();
        
        if (!$category) {
            $this->command->error('Önce kategorileri oluşturun!');
            return;
        }
        
        $tours = [
            [
                'price' => 150.00,
                'duration' => 480,
                'start_time' => '09:00:00',
                'has_guide' => true,
                'has_transfer' => true,
                'has_meal' => true,
                'category_id' => $category->id,
                'is_active' => true,
                'featured' => true,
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
                        'meta_description' => 'Marmaris Jeep Safari Turu ile dağlarda macera dolu bir gün geçirin. Transfer, yemek ve rehber dahil.',
                    ],
                    'en' => [
                        'name' => 'Marmaris Jeep Safari Tour',
                        'slug' => 'marmaris-jeep-safari-tour',
                        'short_description' => 'Discover the magnificent nature around Marmaris',
                        'description' => 'Experience an unforgettable adventure in the mountains with Marmaris Jeep Safari Tour. Amazing views, village visits and a fun-filled day await you.',
                        'included_services' => "- Hotel transfer service\n- Lunch\n- Professional guide\n- Insurance",
                        'excluded_services' => "- Drinks\n- Personal expenses",
                        'important_notes' => "- Wear comfortable clothes and shoes\n- Don't forget sunscreen and hat",
                        'meta_title' => 'Marmaris Jeep Safari Tour - Best Prices',
                        'meta_description' => 'Spend an adventurous day in the mountains with Marmaris Jeep Safari Tour. Transfer, meal and guide included.',
                    ],
                    'de' => [
                        'name' => 'Marmaris Jeep Safari Tour',
                        'slug' => 'marmaris-jeep-safari-tour',
                        'short_description' => 'Entdecken Sie die herrliche Natur rund um Marmaris',
                        'description' => 'Erleben Sie ein unvergessliches Abenteuer in den Bergen mit der Marmaris Jeep Safari Tour. Atemberaubende Aussichten, Dorfbesuche und ein unterhaltsamer Tag erwarten Sie.',
                        'included_services' => "- Hoteltransfer\n- Mittagessen\n- Professioneller Reiseführer\n- Versicherung",
                        'excluded_services' => "- Getränke\n- Persönliche Ausgaben",
                        'important_notes' => "- Tragen Sie bequeme Kleidung und Schuhe\n- Vergessen Sie nicht Sonnencreme und Hut",
                        'meta_title' => 'Marmaris Jeep Safari Tour - Beste Preise',
                        'meta_description' => 'Verbringen Sie einen abenteuerlichen Tag in den Bergen mit der Marmaris Jeep Safari Tour. Transfer, Mahlzeit und Reiseführer inklusive.',
                    ],
                    'ru' => [
                        'name' => 'Тур на джипах по Мармарису',
                        'slug' => 'tur-na-dzhipah-po-marmarisu',
                        'short_description' => 'Откройте для себя великолепную природу вокруг Мармариса',
                        'description' => 'Испытайте незабываемое приключение в горах с туром на джипах по Мармарису. Потрясающие виды, посещение деревень и веселый день ждут вас.',
                        'included_services' => "- Трансфер из отеля\n- Обед\n- Профессиональный гид\n- Страховка",
                        'excluded_services' => "- Напитки\n- Личные расходы",
                        'important_notes' => "- Носите удобную одежду и обувь\n- Не забудьте солнцезащитный крем и шляпу",
                        'meta_title' => 'Тур на джипах по Мармарису - Лучшие цены',
                        'meta_description' => 'Проведите приключенческий день в горах с туром на джипах по Мармарису. Трансфер, питание и гид включены.',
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
                'category_id' => $category->id,
                'is_active' => true,
                'featured' => true,
                'translations' => [
                    'tr' => [
                        'name' => 'Dalyan Tekne Turu',
                        'slug' => 'dalyan-tekne-turu',
                        'short_description' => 'Dalyan kanallarında tekne turu ve Kaunos antik kenti',
                        'description' => 'Dalyan\'ın eşsiz güzelliklerini keşfedin. Kaunos antik kenti, çamur banyoları ve İztuzu plajı ile unutulmaz bir gün.',
                        'included_services' => "- Otel transfer\n- Tekne turu\n- Öğle yemeği\n- Rehber",
                        'excluded_services' => "- Müze giriş ücreti\n- İçecekler",
                        'important_notes' => "- Mayo ve havlu getirin\n- Rahat ayakkabı giyin",
                        'meta_title' => 'Dalyan Tekne Turu - Marmaris',
                        'meta_description' => 'Dalyan tekne turu ile Kaunos antik kenti ve İztuzu plajını keşfedin.',
                    ],
                    'en' => [
                        'name' => 'Dalyan Boat Tour',
                        'slug' => 'dalyan-boat-tour',
                        'short_description' => 'Boat tour in Dalyan channels and Kaunos ancient city',
                        'description' => 'Discover the unique beauties of Dalyan. An unforgettable day with Kaunos ancient city, mud baths and Iztuzu beach.',
                        'included_services' => "- Hotel transfer\n- Boat tour\n- Lunch\n- Guide",
                        'excluded_services' => "- Museum entrance fee\n- Drinks",
                        'important_notes' => "- Bring swimsuit and towel\n- Wear comfortable shoes",
                        'meta_title' => 'Dalyan Boat Tour - Marmaris',
                        'meta_description' => 'Discover Kaunos ancient city and Iztuzu beach with Dalyan boat tour.',
                    ],
                    'de' => [
                        'name' => 'Dalyan Bootstour',
                        'slug' => 'dalyan-bootstour',
                        'short_description' => 'Bootstour in Dalyan-Kanälen und antike Stadt Kaunos',
                        'description' => 'Entdecken Sie die einzigartigen Schönheiten von Dalyan. Ein unvergesslicher Tag mit der antiken Stadt Kaunos, Schlammbädern und dem Iztuzu-Strand.',
                        'included_services' => "- Hoteltransfer\n- Bootstour\n- Mittagessen\n- Reiseführer",
                        'excluded_services' => "- Museumseintritt\n- Getränke",
                        'important_notes' => "- Bringen Sie Badeanzug und Handtuch mit\n- Tragen Sie bequeme Schuhe",
                        'meta_title' => 'Dalyan Bootstour - Marmaris',
                        'meta_description' => 'Entdecken Sie die antike Stadt Kaunos und den Iztuzu-Strand mit der Dalyan Bootstour.',
                    ],
                    'ru' => [
                        'name' => 'Лодочный тур по Дальяну',
                        'slug' => 'lodochnyy-tur-po-dalyanu',
                        'short_description' => 'Лодочный тур по каналам Дальяна и древний город Каунос',
                        'description' => 'Откройте для себя уникальные красоты Дальяна. Незабываемый день с древним городом Каунос, грязевыми ваннами и пляжем Изтузу.',
                        'included_services' => "- Трансфер из отеля\n- Лодочный тур\n- Обед\n- Гид",
                        'excluded_services' => "- Входной билет в музей\n- Напитки",
                        'important_notes' => "- Возьмите купальник и полотенце\n- Носите удобную обувь",
                        'meta_title' => 'Лодочный тур по Дальяну - Мармарис',
                        'meta_description' => 'Откройте для себя древний город Каунос и пляж Изтузу с лодочным туром по Дальяну.',
                    ],
                ]
            ],
        ];
        
        foreach ($tours as $tourData) {
            $translations = $tourData['translations'];
            unset($tourData['translations']);
            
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
        }
        
        $this->command->info('Örnek turlar başarıyla oluşturuldu!');
    }
}
