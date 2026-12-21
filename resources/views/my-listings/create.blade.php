@extends('layouts.app')

@section('title', 'Sell an Item - Lawasan')

@section('content')

<section class="section-padding">

    <div class="container">

        {{-- Page Heading --}}
        <div class="mb-5">

            <a href="{{ route('my-listings.index') }}"
                class="text-law-muted">
                &larr; Back to My Listings
            </a>

            <h1 class="catalog-title mt-3">
                Sell an Item
            </h1>

            <p class="text-law-muted">
                Give your preloved item a new home.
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


        <form action="{{ route('my-listings.store') }}"
            method="POST"
            enctype="multipart/form-data">

            @csrf

            <div class="row g-4 g-lg-5">

                {{-- Left Column: Product Photo --}}
                <div class="col-lg-5">

                    <div class="listing-form-panel">

                        <h2 class="mb-4">
                            Product Photo
                        </h2>

                        {{-- Image Preview --}}
                        <div class="upload-preview">

                            <img id="image-preview"
                                class="upload-preview-image d-none"
                                alt="Product photo preview">

                            <div id="image-placeholder"
                                class="upload-placeholder">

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
                                    No photo selected
                                </p>

                            </div>

                        </div>


                        {{-- File Input --}}
                        <div class="mt-3">

                            <label for="image"
                                class="form-label">

                                Choose Product Photo

                            </label>

                            <input type="file"
                                id="image"
                                name="image"
                                class="form-control"
                                accept=".jpg,.jpeg,.png">

                            <p class="text-law-muted small mt-2 mb-0">
                                Supported formats: JPG, JPEG, PNG.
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
                                placeholder="Enter product name"
                                value="{{ old('name') }}"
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

                                    <option value="">
                                        Select Category
                                    </option>

                                    @foreach ($categories as $category)

                                        <option value="{{ $category->id }}"
                                            @selected(old('category_id') == $category->id)>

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
                                    placeholder="Enter brand"
                                    value="{{ old('brand') }}">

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
                                        placeholder="0"
                                        value="{{ old('price') }}"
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

                                    <option value="like_new"
                                        @selected(old('condition', 'like_new') === 'like_new')>
                                        Like New
                                    </option>

                                    <option value="excellent"
                                        @selected(old('condition') === 'excellent')>
                                        Excellent
                                    </option>

                                    <option value="good"
                                        @selected(old('condition') === 'good')>
                                        Good
                                    </option>

                                    <option value="fair"
                                        @selected(old('condition') === 'fair')>
                                        Fair
                                    </option>

                                    <option value="poor"
                                        @selected(old('condition') === 'poor')>
                                        Poor
                                    </option>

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
                                placeholder="Describe your product, its condition, and any important details..."
                                required>{{ old('description') }}</textarea>

                        </div>


                        {{-- Verification Information --}}
                        <div class="listing-review-note mb-4">

                            <h5>Listing Verification</h5>

                            <p class="text-law-muted small mb-0">
                                Your listing must be approved by an administrator
                                before it becomes available in the public catalog.
                                You can save it as a draft or submit it for review.
                            </p>

                        </div>


                        {{-- Action Buttons --}}
                        <div class="d-flex flex-column flex-sm-row gap-3">

                            <button type="submit"
                                name="action"
                                value="draft"
                                class="btn btn-law-outline flex-fill">

                                Save Draft

                            </button>

                            <button type="submit"
                                name="action"
                                value="submit"
                                class="btn btn-law-primary flex-fill">

                                Submit for Review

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

    let previewUrl = null;

    imageInput.addEventListener('change', function () {

        const file = this.files[0];

        // Melepaskan URL preview sebelumnya
        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
            previewUrl = null;
        }

        // Menampilkan foto yang dipilih
        if (file && file.type.startsWith('image/')) {

            previewUrl = URL.createObjectURL(file);

            imagePreview.src = previewUrl;
            imagePreview.classList.remove('d-none');

            imagePlaceholder.classList.add('d-none');

        } else {

            imagePreview.removeAttribute('src');
            imagePreview.classList.add('d-none');

            imagePlaceholder.classList.remove('d-none');

        }

    });
</script>

@endpush