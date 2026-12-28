<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Services\WhatsappRentalService;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            'site_name' => 'Quin Salon',
            'contact_name' => 'Admin Quin Salon',
            'whatsapp_number' => '089662103060',
            'email' => null,
            'address' => 'Sebani, Gadingrejo, Kota Pasuruan',
            'opening_hours' => 'Senin - Sabtu, 08.00 - 20.00 WIB',
            'instagram_url' => 'https://www.instagram.com/quiin_salon',
            'facebook_url' => null,
            'tiktok_url' => 'https://www.tiktok.com/@yanti.lana64',
            'hero_title' => 'Tampil memukau di setiap momen.',
            'hero_subtitle' => 'Sewa pakaian adat, karnaval, aksesoris, dan jasa rias dalam satu tempat. Cek koleksi lalu hubungi admin melalui WhatsApp.',
            'about_text' => 'Quin Salon menyediakan persewaan pakaian adat dan karnaval, aksesoris, serta layanan rias untuk berbagai acara. Setiap item dapat dicek ketersediaannya langsung melalui WhatsApp admin.',
            'whatsapp_item_template' => WhatsappRentalService::DEFAULT_ITEM_TEMPLATE,
            'whatsapp_bundle_template' => WhatsappRentalService::DEFAULT_BUNDLE_TEMPLATE,
            'whatsapp_general_template' => WhatsappRentalService::DEFAULT_GENERAL_TEMPLATE,
        ];

        foreach ($settings as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        Setting::flushCache();
    }
}
