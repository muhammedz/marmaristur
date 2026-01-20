<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\CategoryTranslation;
use App\Models\Slug;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'icon' => 'jeep',
                'translations' => [
                    'tr' => ['name' => 'Jeep Safari', 'slug' => 'jeep-safari', 'description' => 'Macera dolu jeep safari turları'],
                    'en' => ['name' => 'Jeep Safari', 'slug' => 'jeep-safari', 'description' => 'Adventurous jeep safari tours'],
                    'de' => ['name' => 'Jeep Safari', 'slug' => 'jeep-safari', 'description' => 'Abenteuerliche Jeep-Safari-Touren'],
                    'ru' => ['name' => 'Джип Сафари', 'slug' => 'dzhip-safari', 'description' => 'Приключенческие туры на джипах'],
                ]
            ],
            [
                'icon' => 'boat',
                'translations' => [
                    'tr' => ['name' => 'Tekne Turları', 'slug' => 'tekne-turlari', 'description' => 'Deniz ve koy turları'],
                    'en' => ['name' => 'Boat Tours', 'slug' => 'boat-tours', 'description' => 'Sea and bay tours'],
                    'de' => ['name' => 'Bootstouren', 'slug' => 'bootstouren', 'description' => 'Meer- und Buchtentouren'],
                    'ru' => ['name' => 'Лодочные Туры', 'slug' => 'lodochnye-tury', 'description' => 'Морские и бухтовые туры'],
                ]
            ],
            [
                'icon' => 'diving',
                'translations' => [
                    'tr' => ['name' => 'Dalış', 'slug' => 'dalis', 'description' => 'Su altı dalış turları'],
                    'en' => ['name' => 'Diving', 'slug' => 'diving', 'description' => 'Underwater diving tours'],
                    'de' => ['name' => 'Tauchen', 'slug' => 'tauchen', 'description' => 'Unterwasser-Tauchtouren'],
                    'ru' => ['name' => 'Дайвинг', 'slug' => 'dayving', 'description' => 'Подводные дайвинг-туры'],
                ]
            ],
        ];

        foreach ($categories as $index => $categoryData) {
            $category = Category::create([
                'icon' => $categoryData['icon'],
                'is_active' => true,
                'sort_order' => $index + 1
            ]);

            foreach ($categoryData['translations'] as $locale => $translation) {
                CategoryTranslation::create([
                    'category_id' => $category->id,
                    'locale' => $locale,
                    'name' => $translation['name'],
                    'description' => $translation['description'],
                    'meta_title' => $translation['name'],
                    'meta_description' => $translation['description']
                ]);

                Slug::create([
                    'sluggable_type' => Category::class,
                    'sluggable_id' => $category->id,
                    'locale' => $locale,
                    'slug' => $translation['slug'],
                    'is_active' => true
                ]);
            }
        }
    }
}
