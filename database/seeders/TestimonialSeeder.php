<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $definitions = [
            [
                'name' => 'Rina',
                'event_label' => 'Pernikahan Adat Jawa',
                'quote' => 'Kebaya dan siger-nya pas banget, riasannya juga natural dan tahan lama sampai acara selesai. Adminnya sabar banget bantu pilih paket.',
                'image_path' => 'adat.jpg',
                'rating' => 5,
                'sort_order' => 1,
            ],
            [
                'name' => 'Dewi',
                'event_label' => 'Wisuda',
                'quote' => 'Sewa baju adat dan rias wisuda jadi satu paket, praktis dan hasilnya rapi. Terima kasih Quin Salon!',
                'image_path' => 'keragaman.jpg',
                'rating' => 5,
                'sort_order' => 2,
            ],
            [
                'name' => 'Siti',
                'event_label' => 'Karnaval Nusantara',
                'quote' => 'Kostum karnavalnya lengkap dengan aksesoris, jadi tinggal pakai. Komunikasi via WhatsApp cepat dibalas.',
                'image_path' => 'indo.jpg',
                'rating' => 5,
                'sort_order' => 3,
            ],
            [
                'name' => 'Nurul',
                'event_label' => 'Lamaran',
                'quote' => 'Baju dan aksesorisnya bersih, wangi, dan sesuai foto di katalog. Proses ambil dan kembalinya juga mudah.',
                'image_path' => 'adat.jpg',
                'rating' => 4,
                'sort_order' => 4,
            ],
            [
                'name' => 'Lestari',
                'event_label' => 'Acara Keluarga',
                'quote' => 'Daftar pilihan dari website sangat membantu, jadi bisa langsung kirim semua kebutuhan sekaligus ke admin.',
                'image_path' => 'keragaman.jpg',
                'rating' => 5,
                'sort_order' => 5,
            ],
            [
                'name' => 'Ayu',
                'event_label' => 'Foto Studio',
                'quote' => 'Hasil riasnya halus dan sesuai request. Recommended untuk yang ingin tampil beda di momen spesial.',
                'image_path' => 'indo.jpg',
                'rating' => 5,
                'sort_order' => 6,
            ],
        ];

        foreach ($definitions as $definition) {
            Testimonial::withTrashed()->updateOrCreate(
                [
                    'name' => $definition['name'],
                    'event_label' => $definition['event_label'],
                ],
                array_merge($definition, [
                    'is_active' => true,
                ])
            );
        }
    }
}
