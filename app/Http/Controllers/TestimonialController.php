<?php

namespace App\Http\Controllers;

use App\Models\Testimonial;
use App\Support\AdminTable;
use App\Support\ItemImage;
use App\Support\QueryString;
use App\Support\Text;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class TestimonialController extends Controller
{
    public function index(Request $request): View
    {
        AdminTable::remember($request, 'testimonials');

        $search = AdminTable::search($request);
        $status = $request->query('is_active');

        $testimonials = Testimonial::query()
            ->when($search, function ($query, string $search): void {
                $query->where(function ($sub) use ($search): void {
                    QueryString::whereLike($sub, 'name', $search);
                    QueryString::whereLike($sub, 'event_label', $search, 'or');
                    QueryString::whereLike($sub, 'quote', $search, 'or');
                });
            })
            ->when(in_array($status, ['0', '1'], true), fn ($query) => $query->where('is_active', (bool) (int) $status))
            ->ordered()
            ->paginate(AdminTable::perPage($request))
            ->withQueryString();

        return view('admin.testimonial.index', compact('testimonials'));
    }

    public function create(): View
    {
        $testimonial = new Testimonial([
            'is_active' => true,
            'rating' => 5,
            'sort_order' => (int) (Testimonial::max('sort_order') + 1),
        ]);

        return $this->form($testimonial);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validated($request);
        $payload = $this->payload($request, $validated);
        $image = null;

        try {
            if ($request->hasFile('image')) {
                $image = ItemImage::store($request->file('image'));
                $payload['image_path'] = $image;
            }

            DB::transaction(function () use ($payload): void {
                Testimonial::create($payload);
            });
        } catch (Throwable $exception) {
            ItemImage::delete($image);
            report($exception);

            return back()->withInput()->with('error', 'Testimoni belum berhasil disimpan. Periksa data dan gambar lalu coba kembali.');
        }

        return AdminTable::redirect($request, 'testimonials.index', [], 'testimonials')->with('success', 'Testimoni berhasil ditambahkan.');
    }

    public function edit(Testimonial $testimonial): View
    {
        return $this->form($testimonial);
    }

    public function update(Request $request, Testimonial $testimonial): RedirectResponse
    {
        $validated = $this->validated($request, $testimonial);
        $payload = $this->payload($request, $validated);
        $oldImage = $testimonial->image_path;
        $newImage = null;

        try {
            if ($request->hasFile('image')) {
                $newImage = ItemImage::store($request->file('image'));
                $payload['image_path'] = $newImage;
            }

            DB::transaction(function () use ($testimonial, $payload): void {
                $testimonial->update($payload);
            });
        } catch (Throwable $exception) {
            ItemImage::delete($newImage);
            report($exception);

            return back()->withInput()->with('error', 'Testimoni belum berhasil diperbarui. Periksa data dan gambar lalu coba kembali.');
        }

        if ($newImage && $oldImage && $oldImage !== $newImage) {
            ItemImage::deleteIfUnreferenced($oldImage);
        }

        return AdminTable::redirect($request, 'testimonials.index', [], 'testimonials')->with('success', 'Testimoni berhasil diperbarui.');
    }

    public function destroy(Request $request, Testimonial $testimonial): RedirectResponse
    {
        $image = $testimonial->image_path;

        DB::transaction(function () use ($testimonial): void {
            $testimonial->delete();

            if ($testimonial->image_path !== null) {
                $testimonial->forceFill(['image_path' => null])->saveQuietly();
            }
        });

        // Testimoni di-soft-delete tanpa fitur restore, jadi gambar ikut
        // dibersihkan bila tidak dipakai data lain.
        ItemImage::deleteIfUnreferenced($image);

        return AdminTable::redirect($request, 'testimonials.index', [], 'testimonials')->with('success', 'Testimoni berhasil dihapus.');
    }

    private function form(Testimonial $testimonial): View
    {
        return view('admin.testimonial.form', [
            'testimonial' => $testimonial,
        ]);
    }

    private function validated(Request $request, ?Testimonial $testimonial = null): array
    {
        $request->merge([
            'name' => Text::singleLine($request->input('name')),
            'event_label' => Text::singleLine($request->input('event_label')),
            'quote' => Text::multiline($request->input('quote')),
            'rating' => $request->input('rating', 5),
            'sort_order' => $request->input('sort_order', 0),
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'event_label' => ['nullable', 'string', 'max:80'],
            'quote' => ['nullable', 'string', 'max:600'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'name.required' => 'Nama singkat pelanggan wajib diisi.',
            'name.max' => 'Nama singkat maksimal 80 karakter.',
            'event_label.max' => 'Nama acara maksimal 80 karakter.',
            'quote.max' => 'Isi testimoni maksimal 600 karakter.',
            'rating.required' => 'Rating wajib dipilih.',
            'rating.integer' => 'Rating harus berupa angka 1 sampai 5.',
            'rating.min' => 'Rating minimal 1.',
            'rating.max' => 'Rating maksimal 5.',
            'image.image' => 'Berkas gambar tidak valid.',
            'image.mimes' => 'Format gambar harus JPG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 5 MB.',
        ]);

        $hasExistingImage = filled($testimonial?->image_path);

        if (blank($validated['quote'] ?? null) && ! $hasExistingImage && ! $request->hasFile('image')) {
            throw ValidationException::withMessages([
                'quote' => 'Tulis ulang testimoni atau unggah foto pelanggan.',
            ]);
        }

        return $validated;
    }

    private function payload(Request $request, array $validated): array
    {
        return [
            'name' => $validated['name'],
            'event_label' => $validated['event_label'] ?? null,
            'quote' => $validated['quote'] ?? null,
            'rating' => (int) $validated['rating'],
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ];
    }
}
