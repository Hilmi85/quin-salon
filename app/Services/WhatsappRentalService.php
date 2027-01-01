<?php

namespace App\Services;

use App\Models\Bundle;
use App\Models\Item;
use App\Models\Setting;
use Illuminate\Support\Str;

class WhatsappRentalService
{
    public const DEFAULT_ITEM_TEMPLATE = <<<'TEXT'
Halo {contact_name}, apakah item ini tersedia untuk disewa?

Nama    : {item_name}
Harga   : {item_price}
Kategori: {item_category}
Link    : {item_link}
Foto    : {item_image}

Terima kasih.
TEXT;

    public const DEFAULT_BUNDLE_TEMPLATE = <<<'TEXT'
Halo {contact_name}, apakah paket ini tersedia untuk disewa?

Paket   : {bundle_name}
Harga   : {bundle_price}
Kategori: {bundle_category}
Link    : {bundle_link}
Foto    : {bundle_image}

Terima kasih.
TEXT;

    public const DEFAULT_CARE_TEMPLATE = <<<'TEXT'
Halo {contact_name}, saya ingin bertanya tentang {item_name}.

Nama    : {item_name}
Harga   : {item_price}
Kategori: {item_category}
Link    : {item_link}
Foto    : {item_image}

Terima kasih.
TEXT;

    public const DEFAULT_GENERAL_TEMPLATE = 'Halo {contact_name}, saya ingin bertanya mengenai layanan persewaan Quin Salon.';

    public function adminNumber(): ?string
    {
        return $this->normalizePhone(Setting::get('whatsapp_number'));
    }

    public function contactName(): string
    {
        return (string) (Setting::get('contact_name') ?: 'Admin Quin Salon');
    }

    public function link(?string $message = null): ?string
    {
        $phone = $this->adminNumber();

        if (! $phone) {
            return null;
        }

        $url = 'https://wa.me/'.$phone;

        if (filled($message)) {
            $url .= '?text='.rawurlencode($message);
        }

        return $url;
    }

    public function itemInquiry(Item $item): ?string
    {
        $item->loadMissing('category');

        $message = $this->renderTemplate(
            Setting::get('whatsapp_item_template') ?: self::DEFAULT_ITEM_TEMPLATE,
            [
                '{contact_name}' => $this->contactName(),
                '{item_name}' => $item->name,
                '{item_price}' => $this->formatPrice($item->price, $item->price_unit),
                '{item_category}' => $item->category?->cat_name ?? '-',
                '{item_link}' => route('catalog.item', $item),
                '{item_image}' => $item->image_url,
                '{item_description}' => Str::limit((string) $item->description, 180),
            ]
        );

        return $this->link($message);
    }

    public function skincareInquiry(Item $item): ?string
    {
        return $this->careInquiry($item);
    }

    public function treatmentInquiry(Item $item): ?string
    {
        return $this->careInquiry($item);
    }

    /**
     * Pertanyaan untuk produk L2 Skincare & layanan perawatan; tautan mengikuti
     * halaman detail masing-masing, bukan katalog umum.
     */
    private function careInquiry(Item $item): ?string
    {
        $item->loadMissing('category');

        $message = $this->renderTemplate(
            Setting::get('whatsapp_care_template') ?: self::DEFAULT_CARE_TEMPLATE,
            [
                '{contact_name}' => $this->contactName(),
                '{item_name}' => $item->name,
                '{item_price}' => $this->formatPrice($item->price, $item->price_unit),
                '{item_category}' => $item->category?->cat_name ?? '-',
                '{item_link}' => $item->publicUrl(),
                '{item_image}' => $item->image_url,
                '{item_description}' => Str::limit((string) $item->description, 180),
            ]
        );

        return $this->link($message);
    }

    public function bundleInquiry(Bundle $bundle): ?string
    {
        // Hanya komponen yang tampil di publik yang boleh disebut di pesan WA.
        // Gunakan relasi yang sudah di-eager-load agar daftar paket tidak N+1.
        $bundleItems = $bundle->relationLoaded('visibleBundleItems')
            ? $bundle->visibleBundleItems
            : $bundle->visibleBundleItems()->with('item')->get();

        $duration = $bundle->rental_duration_days
            ? ' / '.$bundle->rental_duration_days.' hari'
            : '';

        $message = $this->renderTemplate(
            Setting::get('whatsapp_bundle_template') ?: self::DEFAULT_BUNDLE_TEMPLATE,
            [
                '{contact_name}' => $this->contactName(),
                '{bundle_name}' => $bundle->bundle_name,
                '{bundle_price}' => $this->formatPrice($bundle->price).$duration,
                '{bundle_category}' => $bundle->package_category ?: '-',
                '{bundle_link}' => route('catalog.bundle', ['bundle' => $bundle->bundle_code]),
                '{bundle_image}' => $bundle->image_url,
                '{bundle_items}' => $bundleItems
                    ->map(fn ($bundleItem) => $bundleItem->item->name.($bundleItem->quantity > 1 ? ' x'.$bundleItem->quantity : ''))
                    ->implode(', '),
            ]
        );

        return $this->link($message);
    }

    public function generalInquiry(): ?string
    {
        $message = $this->renderTemplate(
            Setting::get('whatsapp_general_template') ?: self::DEFAULT_GENERAL_TEMPLATE,
            ['{contact_name}' => $this->contactName()]
        );

        return $this->link($message);
    }

    public function formatPrice(mixed $price, ?string $unit = null): string
    {
        $formatted = 'Rp'.number_format((float) $price, 0, ',', '.');

        if (filled($unit)) {
            $formatted .= ' '.$unit;
        }

        return $formatted;
    }

    public function normalizePhone(?string $phone): ?string
    {
        if (! $phone) {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $phone);

        if (! $digits) {
            return null;
        }

        if (str_starts_with($digits, '0')) {
            $digits = '62'.substr($digits, 1);
        }

        if (str_starts_with($digits, '620')) {
            $digits = '62'.substr($digits, 3);
        }

        return $digits;
    }

    private function renderTemplate(string $template, array $replacements): string
    {
        return strtr($template, $replacements);
    }
}
