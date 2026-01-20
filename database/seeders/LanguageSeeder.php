<?php

namespace Database\Seeders;

use App\Models\Language;
use Illuminate\Database\Seeder;

class LanguageSeeder extends Seeder
{
    public function run(): void
    {
        $languages = [
            [
                'code' => 'tr',
                'name' => 'Türkçe',
                'flag_icon' => '🇹🇷',
                'is_active' => true,
                'is_default' => true,
                'sort_order' => 1
            ],
            [
                'code' => 'en',
                'name' => 'English',
                'flag_icon' => '🇬🇧',
                'is_active' => true,
                'is_default' => false,
                'sort_order' => 2
            ],
            [
                'code' => 'de',
                'name' => 'Deutsch',
                'flag_icon' => '🇩🇪',
                'is_active' => true,
                'is_default' => false,
                'sort_order' => 3
            ],
            [
                'code' => 'ru',
                'name' => 'Русский',
                'flag_icon' => '🇷🇺',
                'is_active' => true,
                'is_default' => false,
                'sort_order' => 4
            ],
        ];

        foreach ($languages as $language) {
            Language::create($language);
        }
    }
}
