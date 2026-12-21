<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class ListingController extends Controller
{
    // Menampilkan daftar barang milik pengguna
    public function index(Request $request)
    {
        $listings = $request->user()
            ->listings()
            ->with('category')
            ->latest()
            ->paginate(10);

        return view('my-listings.index', compact('listings'));
    }

    // Menampilkan form tambah listing
    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('my-listings.create', compact('categories'));
    }

    // Menyimpan listing baru
    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'brand' => 'nullable|string|max:255',
            'price' => 'required|integer|min:1|max:9999999999',
            'description' => 'required|string',
            'condition' => 'required|in:like_new,excellent,good,fair,poor',
            'image' => 'required_if:action,submit|nullable|image|mimes:jpg,jpeg,png|max:5120',
            'action' => 'required|in:draft,submit'
        ]);

        // Menentukan status listing
        $status = $validated['action'] === 'submit'
            ? 'pending'
            : 'draft';

        unset($validated['action']);

        // Menyimpan foto barang
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('listings', 'public');
        }

        // Menghubungkan listing dengan seller
        $listing = $request->user()
            ->listings()
            ->make($validated);

        $listing->status = $status;
        $listing->save();

        return redirect()
            ->route('my-listings.index')
            ->with('success', 'Listing created successfully.');
    }
    // Menampilkan form edit listing
    public function edit(Request $request, Listing $listing)
    {
        // Memastikan pengguna adalah pemilik barang
        abort_unless(
            $listing->seller_id == $request->user()->id,
            403
        );

        // Memeriksa apakah listing boleh diedit
        abort_unless(
            in_array($listing->status, [
                'draft',
                'active',
                'rejected'
            ]),
            403
        );

        $categories = Category::orderBy('name')->get();

        return view('my-listings.edit', compact('listing', 'categories'));
    }
    // Memperbarui informasi listing
    public function update(Request $request, Listing $listing)
    {
        // Memastikan pengguna adalah pemilik listing
        abort_unless(
            $listing->seller_id == $request->user()->id,
            403
        );

        // Validasi input
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'brand' => 'nullable|string|max:255',
            'price' => 'required|integer|min:1|max:9999999999',
            'description' => 'required|string',
            'condition' => 'required|in:like_new,excellent,good,fair,poor',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
        ]);

        // Mempertahankan foto lama jika tidak diganti
        unset($validated['image']);

        $newImage = null;

        if ($request->hasFile('image')) {
            $newImage = $request->file('image')
                ->store('listings', 'public');

            abort_if(!$newImage, 500, 'Failed to upload photo.');
        }

        try {
            $oldImage = DB::transaction(function () use (
                $request,
                $listing,
                $validated,
                $newImage
            ) {
                // Memeriksa status terbaru dan mencegah perubahan bersamaan
                $listing = Listing::lockForUpdate()
                    ->findOrFail($listing->id);

                abort_unless(
                    $listing->seller_id == $request->user()->id,
                    403
                );

                abort_unless(
                    in_array($listing->status, [
                        'draft',
                        'active',
                        'rejected'
                    ]),
                    403
                );

                $oldImage = $listing->image;

                // Memperbarui informasi barang
                $listing->fill($validated);

                if ($newImage) {
                    $listing->image = $newImage;
                }

                // Listing aktif harus diverifikasi ulang
                if ($listing->status === 'active') {
                    if (!$listing->image) {
                        throw ValidationException::withMessages([
                            'image' => 'Product photo is required.'
                        ]);
                    }

                    $listing->status = 'pending';
                    $listing->verified_by = null;
                    $listing->verified_at = null;
                    $listing->rejection_reason = null;
                }

                $listing->save();

                return $oldImage;
            });
        } catch (\Throwable $e) {
            // Menghapus foto baru apabila update gagal
            if ($newImage) {
                Storage::disk('public')->delete($newImage);
            }

            throw $e;
        }

        // Menghapus foto lama setelah update berhasil
        if ($newImage && $oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()
            ->route('my-listings.index')
            ->with('success', 'Listing updated successfully.');
    }
    // Mengajukan listing untuk verifikasi admin
    public function submit(Request $request, Listing $listing)
    {
        DB::transaction(function () use ($request, $listing) {

            $listing = Listing::lockForUpdate()
                ->findOrFail($listing->id);

            // Memastikan pengguna adalah pemilik barang
            abort_unless(
                $listing->seller_id == $request->user()->id,
                403
            );

            // Memeriksa status listing
            abort_unless(
                in_array($listing->status, ['draft', 'rejected']),
                403
            );

            // Memastikan foto barang tersedia
            if (!$listing->image || !Storage::disk('public')->exists($listing->image)) {
                throw ValidationException::withMessages([
                    'image' => 'Please upload a product photo before submitting.'
                ])->redirectTo(route('my-listings.index'));
            }

            // Mengajukan verifikasi
            $listing->status = 'pending';
            $listing->verified_by = null;
            $listing->verified_at = null;
            $listing->rejection_reason = null;

            $listing->save();
        });

        return redirect()
            ->route('my-listings.index')
            ->with('success', 'Listing submitted for verification.');
    }
    // Mengarsipkan listing
    public function archive(Request $request, Listing $listing)
    {
        DB::transaction(function () use ($request, $listing) {

            $listing = Listing::lockForUpdate()
                ->findOrFail($listing->id);

            // Memastikan pengguna adalah pemilik barang
            abort_unless(
                $listing->seller_id == $request->user()->id,
                403
            );

            // Memeriksa status listing
            abort_unless(
                in_array($listing->status, [
                    'draft',
                    'active',
                    'rejected'
                ]),
                403
            );

            // Mengubah status listing
            $listing->status = 'archived';
            $listing->save();
        });

        return redirect()
            ->route('my-listings.index')
            ->with('success', 'Listing archived successfully.');
    }
}
