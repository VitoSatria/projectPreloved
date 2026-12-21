@extends('layouts.app')

@section('title', 'Edit Listing - Lawasan')

@section('content')

<section class="section-padding">

    <div class="container">

        {{-- Page Heading --}}
        <div class="mb-5">

            <a href="{{ route('my-listings.index') }}"
                class="text-law-muted">

                &larr; Back to My Listings

            </a>

            <div class="d-flex flex-wrap align-items-center gap-3 mt-3">

                <h1 class="catalog-title mb-0">
                    Edit Listing
                </h1>

                <span class="status-badge status-{{ $listing->status }}">
                    {{ ucfirst($listing->status) }}
                </span>

            </div>

            <p class="text-law-muted mt-2">
                Update your product information.
            </p>

        </div>


        {{-- Validation Errors --}}
        @if ($errors->any())

            <div class="alert alert-danger">

                <ul class="mb-0">

                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach

                </ul>

            </div>

        @endif


        {{-- Rejection Information --}}
        @if ($listing->status === 'rejected' && $listing->rejection_reason)

            <div class="alert alert-danger mb-4">

                <strong>Listing Rejected</strong>

                <p class="mb-0">
                    Reason: {{ $listing->rejection_reason }}
                </p>

            </div>

        @endif


        <form action="{{ route('my-listings.update', $listing) }}"
            method="POST"
            enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="row g-4 g-lg-5">

                {{-- Left Column: Product Photo --}}
                <div class="col-lg-5">

                    <div class="listing-form-panel">

                        <h2 class="mb-4">
                            Product Photo
                        </h2>

                        <div class="upload-preview">

                            {{-- Existing Photo --}}
                            @if ($listing->image)

                                <img id="image-preview"
                                    src="{{ asset('storage/' . $listing->image) }}"
                                    class="upload-preview-image"
                                    alt="{{ $listing->name }}">

                            @else

                                <img id="image-preview"
                                    class="upload-preview-image d-none"
                                    alt="Product photo preview">

                            @endif

                            {{-- Empty Photo Placeholder --}}
                            <div id="image-placeholder"
                                class="upload-placeholder {{ $listing->image ? 'd-none' : '' }}">

                                <svg xmlns="http://www.w3.org/2000/svg"
                                    width="48"
                                    height="48"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.2"
                                    viewBox="0 0 24 24">

                                    <rect x="3" y="3"
                                        width="18" height="18"
                                        rx="2"/>

                                    <circle cx="8.5"
                                        cy="8.5" r="1.5"/>

                                    <path d="m21 15-5-5L5 21"/>

                                </svg>

                                <p class="mt-3 mb-0">
                                    No photo available
                                </p>

                            </div>

                        </div>


                        {{-- Change Photo --}}
                        <div class="mt-3">

                            <label for="image" class="form-label">
                                Change Photo
                            </label>

                            <input type="file"
                                id="image"
                                name="image"
                                class="form-control"
                                accept=".jpg,.jpeg,.png">

                            <p class="text-law-muted small mt-2 mb-0">
                                Leave this empty to keep the current photo.
                            </p>

                        </div>

                    </div>

                </div>


                {{-- Right Column: Product Information --}}
                <div class="col-lg-7">

                    <div class="listing-form-panel">

                        <h2 class="mb-4">
                            Product Information
                        </h2>


                        {{-- Product Name --}}
                        <div class="mb-4">

                            <label for="name" class="form-label">
                                Product Name
                            </label>

                            <input type="text"
                                id="name"
                                name="name"
                                class="form-control"
                                value="{{ old('name', $listing->name) }}"
                                required>

                        </div>


                        <div class="row g-3 mb-4">

                            {{-- Category --}}
                            <div class="col-md-6">

                                <label for="category_id"
                                    class="form-label">
                                    Category
                                </label>

                                <select id="category_id"
                                    name="category_id"
                                    class="form-select"
                                    required>

                                    @foreach ($categories as $category)

                                        <option value="{{ $category->id }}"
                                            @selected(old('category_id', $listing->category_id) == $category->id)>

                                            {{ $category->name }}

                                        </option>

                                    @endforeach

                                </select>

                            </div>


                            {{-- Brand --}}
                            <div class="col-md-6">

                                <label for="brand"
                                    class="form-label">
                                    Brand (Optional)
                                </label>

                                <input type="text"
                                    id="brand"
                                    name="brand"
                                    class="form-control"
                                    value="{{ old('brand', $listing->brand) }}">

                            </div>

                        </div>


                        <div class="row g-3 mb-4">

                            {{-- Price --}}
                            <div class="col-md-6">

                                <label for="price"
                                    class="form-label">
                                    Price
                                </label>

                                <div class="input-group">

                                    <span class="input-group-text">
                                        Rp
                                    </span>

                                    <input type="number"
                                        id="price"
                                        name="price"
                                        class="form-control"
                                        min="1"
                                        step="1"
                                        value="{{ old('price', (int) $listing->price) }}"
                                        required>

                                </div>

                            </div>


                            {{-- Condition --}}
                            <div class="col-md-6">

                                <label for="condition"
                                    class="form-label">
                                    Condition
                                </label>

                                <select id="condition"
                                    name="condition"
                                    class="form-select"
                                    required>

                                    @foreach (['like_new', 'excellent', 'good', 'fair', 'poor'] as $condition)

                                        <option value="{{ $condition }}"
                                            @selected(old('condition', $listing->condition) == $condition)>

                                            {{ ucwords(str_replace('_', ' ', $condition)) }}

                                        </option>

                                    @endforeach

                                </select>

                            </div>

                        </div>


                        {{-- Description --}}
                        <div class="mb-4">

                            <label for="description"
                                class="form-label">
                                Description
                            </label>

                            <textarea id="description"
                                name="description"
                                class="form-control"
                                rows="6"
                                required>{{ old('description', $listing->description) }}</textarea>

                        </div>


                        {{-- Verification Information --}}
                        @if ($listing->status === 'active')

                            <div class="listing-review-note mb-4">

                                <h5>Verification Required</h5>

                                <p class="text-law-muted small mb-0">
                                    Changes to an active listing require
                                    administrator approval before the product
                                    becomes available in the catalog again.
                                </p>

                            </div>

                        @elseif ($listing->status === 'rejected')

                            <div class="listing-review-note mb-4">

                                <h5>Resubmit for Review</h5>

                                <p class="text-law-muted small mb-0">
                                    Update your listing according to the
                                    rejection reason, then submit it again
                                    from My Listings.
                                </p>

                            </div>

                        @endif


                        {{-- Actions --}}
                        <div class="d-flex flex-column flex-sm-row gap-3">

                            <a href="{{ route('my-listings.index') }}"
                                class="btn btn-law-outline flex-fill">

                                Cancel

                            </a>

                            <button type="submit"
                                class="btn btn-law-primary flex-fill">

                                Save Changes

                            </button>

                        </div>

                    </div>

                </div>

            </div>

        </form>

    </div>

</section>

@endsection


@push('scripts')

<script>
    const imageInput = document.getElementById('image');
    const imagePreview = document.getElementById('image-preview');
    const imagePlaceholder = document.getElementById('image-placeholder');

    // Menyimpan foto awal
    const originalImage = imagePreview.getAttribute('src');

    let previewUrl = null;

    imageInput.addEventListener('change', function () {

        const file = this.files[0];

        // Melepaskan URL preview sebelumnya
        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
            previewUrl = null;
        }

        if (file && file.type.startsWith('image/')) {

            // Menampilkan foto baru
            previewUrl = URL.createObjectURL(file);

            imagePreview.src = previewUrl;
            imagePreview.classList.remove('d-none');
            imagePlaceholder.classList.add('d-none');

        } else if (originalImage) {

            // Kembali menggunakan foto awal
            imagePreview.src = originalImage;
            imagePreview.classList.remove('d-none');
            imagePlaceholder.classList.add('d-none');

        } else {

            // Jika tidak ada foto
            imagePreview.removeAttribute('src');
            imagePreview.classList.add('d-none');
            imagePlaceholder.classList.remove('d-none');

        }

    });
</script>

@endpush