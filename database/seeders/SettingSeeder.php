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
            'maps_url' => 'https://www.google.com/maps/place/Salon+cinta/@-7.6492846,112.8903835,17z/data=!3m1!4b1!4m6!3m5!1s0x2dd7c55e5ab4c21f:0xd5f597344083066f!8m2!3d-7.6492846!4d112.8903835!16s%2Fg%2F11jz_rm4_f?entry=ttu&g_ep=EgoyMDI2MTIxNi4wIKXMDSoASAFQAw%3D%3D',
            'opening_hours' => 'Senin - Sabtu, 08.00 - 20.00 WIB',
            'instagram_url' => 'https://www.instagram.com/quiin_salon',
            'facebook_url' => null,
            'tiktok_url' => 'https://www.tiktok.com/@yanti.lana64',
            'hero_title' => 'Tampil memukau di setiap momen.',
            'hero_subtitle' => 'Sewa pakaian adat, karnaval, pernikahan, aksesoris, dan jasa rias dalam satu tempat. Cek koleksi lalu hubungi admin melalui WhatsApp.',
            'about_text' => 'Quin Salon menyediakan persewaan pakaian adat, karnaval, pernikahan, aksesoris, serta layanan rias untuk berbagai acara. Setiap item dapat dicek ketersediaannya langsung melalui WhatsApp admin.',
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
