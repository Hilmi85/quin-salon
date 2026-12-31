<?php

namespace App\Http\Controllers;

use App\Models\Testimonial;
use App\Support\ItemImage;
use App\Support\Text;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Throwable;

class TestimonialSubmissionController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $successMessage = 'Terima kasih! Testimoni Anda sudah kami terima dan akan tampil setelah ditinjau admin.';

        // Honeypot: bot biasanya mengisi field tersembunyi. Diamkan saja
        // tanpa menyimpan data agar pengirim spam tidak tahu ia terdeteksi.
        if (filled($request->input('website'))) {
            return back()->withFragment('form-testimoni')->with('testimonial_success', $successMessage);
        }

        $request->merge([
            'name' => Text::singleLine($request->input('name')),
            'event_label' => Text::singleLine($request->input('event_label')),
            'quote' => Text::multiline($request->input('quote')),
            'rating' => $request->input('rating', 5),
        ]);

        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:80'],
            'event_label' => ['nullable', 'string', 'max:80'],
            'quote' => ['required', 'string', 'min:5', 'max:600'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
        ], [
            'name.required' => 'Nama singkat wajib diisi.',
            'name.max' => 'Nama singkat maksimal 80 karakter.',
            'event_label.max' => 'Nama acara maksimal 80 karakter.',
            'quote.required' => 'Tulis testimoni Anda terlebih dahulu.',
            'quote.min' => 'Tulis testimoni minimal 5 karakter.',
            'quote.max' => 'Isi testimoni maksimal 600 karakter.',
            'rating.required' => 'Rating wajib dipilih.',
            'rating.integer' => 'Rating harus berupa angka 1 sampai 5.',
            'rating.min' => 'Rating minimal 1.',
            'rating.max' => 'Rating maksimal 5.',
            'image.image' => 'Berkas gambar tidak valid.',
            'image.mimes' => 'Format gambar harus JPG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 5 MB.',
            'image.uploaded' => 'Gambar gagal diunggah. Pastikan ukuran maksimal 5 MB.',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput($request->except(['image', 'website']))
                ->withFragment('form-testimoni');
        }

        $validated = $validator->validated();
        $image = null;

        try {
            if ($request->hasFile('image')) {
                $image = ItemImage::store($request->file('image'));
            }

            DB::transaction(function () use ($validated, $image): void {
                Testimonial::create([
                    'name' => $validated['name'],
                    'event_label' => $validated['event_label'] ?? null,
                    'quote' => $validated['quote'],
                    'image_path' => $image,
                    'rating' => (int) $validated['rating'],
                    // Urutan 0 membuat kiriman terbaru langsung tampil paling
                    // awal di beranda setelah admin mengaktifkannya.
                    'sort_order' => 0,
                    // Kiriman pelanggan wajib ditinjau admin sebelum tampil.
                    'is_active' => false,
                ]);
            });
        } catch (Throwable $exception) {
            ItemImage::delete($image);
            report($exception);

            return back()
                ->withInput($request->except(['image', 'website']))
                ->withFragment('form-testimoni')
                ->with('error', 'Testimoni belum berhasil dikirim. Periksa data dan gambar lalu coba kembali.');
        }

        return back()->withFragment('form-testimoni')->with('testimonial_success', $successMessage);
    }
}
