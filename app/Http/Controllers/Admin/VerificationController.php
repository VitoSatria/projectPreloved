<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class VerificationController extends Controller
{
    // Menampilkan daftar listing pending
    public function index()
    {
        $listings = Listing::with(['seller', 'category'])
            ->where('status', 'pending')
            ->latest()
            ->paginate(10);

        return view('admin.verifications.index', compact('listings'));
    }

    // Menampilkan detail listing
    public function show(Listing $listing)
    {
        abort_unless($listing->status === 'pending', 404);

        $listing->load(['seller', 'category']);

        return view('admin.verifications.show', compact('listing'));
    }

    // Menyetujui listing
    public function approve(Request $request, Listing $listing)
    {
        DB::transaction(function () use ($request, $listing) {

            // Mengunci data selama verifikasi
            $listing = Listing::lockForUpdate()
                ->findOrFail($listing->id);

            abort_unless($listing->status === 'pending', 409);

            // Memastikan listing memiliki foto
            abort_unless(
                $listing->image &&
                    Storage::disk('public')->exists($listing->image),
                422,
                'Listing must have a valid photo.'
            );

            // Memperbarui informasi verifikasi
            $listing->status = 'active';
            $listing->verified_by = $request->user()->id;
            $listing->verified_at = now();
            $listing->rejection_reason = null;

            $listing->save();
        });

        return redirect()
            ->route('admin.verifications.index')
            ->with('success', 'Listing approved successfully.');
    }
    // Menolak listing
    public function reject(Request $request, Listing $listing)
    {
        // Validasi alasan penolakan
        $validated = $request->validate([
            'rejection_reason' => 'required|string|max:1000',
        ]);

        DB::transaction(function () use ($request, $listing, $validated) {

            // Mengunci data selama verifikasi
            $listing = Listing::lockForUpdate()
                ->findOrFail($listing->id);

            abort_unless($listing->status === 'pending', 409);

            // Memperbarui status dan alasan penolakan
            $listing->status = 'rejected';
            $listing->rejection_reason = $validated['rejection_reason'];
            $listing->verified_by = $request->user()->id;
            $listing->verified_at = now();

            $listing->save();
        });

        return redirect()
            ->route('admin.verifications.index')
            ->with('success', 'Listing rejected successfully.');
    }
}
