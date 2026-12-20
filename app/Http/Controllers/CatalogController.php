<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\Category;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        // Validasi parameter pencarian dan filter
        $request->validate([
            'search' => 'nullable|string|max:255',
            'category' => 'nullable|integer|exists:categories,id',
            'condition' => 'nullable|in:like_new,excellent,good,fair,poor',
            'sort' => 'nullable|in:latest,oldest,price_asc,price_desc',
        ]);

        // Query dasar: hanya barang aktif
        $query = Listing::with(['seller', 'category'])
            ->where('status', 'active');

        // Pencarian berdasarkan nama atau brand
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('brand', 'like', '%' . $search . '%');
            });
        }

        // Filter berdasarkan kategori
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Filter berdasarkan kondisi
        if ($request->filled('condition')) {
            $query->where('condition', $request->condition);
        }

        // Pengurutan barang
        switch ($request->sort) {
            case 'oldest':
                $query->oldest();
                break;

            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;

            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;

            default:
                $query->latest();
                break;
        }

        // Pagination dan mempertahankan parameter filter
        $listings = $query->orderBy('id')->paginate(12)->withQueryString();

        // Mengambil daftar kategori
        $categories = Category::orderBy('name')->get();

        return view('catalog.index', compact('listings', 'categories'));
    }
    // Menampilkan detail produk
    public function show(Listing $listing)
    {
        // Hanya barang aktif yang dapat dilihat
        abort_unless($listing->status === 'active', 404);

        // Mengambil informasi seller dan kategori
        $listing->load(['seller', 'category']);

        return view('catalog.show', compact('listing'));
    }
}
