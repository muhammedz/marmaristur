<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['key' => 'site_name', 'value' => ['tr' => 'Marmaris Tours', 'en' => 'Marmaris Tours'], 'group' => 'general'],
            ['key' => 'site_description', 'value' => ['tr' => 'Marmaris\'te en iyi tur deneyimi', 'en' => 'Best tour experience in Marmaris'], 'group' => 'general'],
            ['key' => 'contact_email', 'value' => 'info@marmaristours.com', 'group' => 'contact'],
            ['key' => 'contact_phone', 'value' => '+90 252 XXX XX XX', 'group' => 'contact'],
            ['key' => 'contact_address', 'value' => ['tr' => 'Marmaris, Muğla, Türkiye', 'en' => 'Marmaris, Mugla, Turkey'], 'group' => 'contact'],
            ['key' => 'whatsapp_number', 'value' => '+905XXXXXXXXX', 'group' => 'contact'],
            ['key' => 'facebook_url', 'value' => 'https://facebook.com/marmaristours', 'group' => 'social'],
            ['key' => 'instagram_url', 'value' => 'https://instagram.com/marmaristours', 'group' => 'social'],
            ['key' => 'default_currency', 'value' => 'TRY', 'group' => 'general'],
        ];

        foreach ($settings as $setting) {
            Setting::create($setting);
        }
    }
}
