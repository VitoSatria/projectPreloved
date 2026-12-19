<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Create Listing - Lawasan</title>
</head>

<body>

    <h1>Sell an Item</h1>

    <a href="{{ route('my-listings.index') }}">Back</a>

    {{-- Pesan kesalahan validasi --}}
    @if ($errors->any())
    <ul>
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
    @endif

    <form action="{{ route('my-listings.store') }}"
        method="POST" enctype="multipart/form-data">

        @csrf

        <div>
            <label>Product Name</label>
            <input type="text" name="name"
                value="{{ old('name') }}" required>
        </div>

        <div>
            <label>Category</label>
            <select name="category_id" required>
                <option value="">Select Category</option>

                @foreach ($categories as $category)
                <option value="{{ $category->id }}"
                    @selected(old('category_id')==$category->id)>
                    {{ $category->name }}
                </option>
                @endforeach
            </select>
        </div>

        <div>
            <label>Brand</label>
            <input type="text" name="brand"
                value="{{ old('brand') }}">
        </div>

        <div>
            <label>Price (Rp)</label>
            <input type="number" name="price" min="1"
                value="{{ old('price') }}" required>
        </div>

        <div>
            <label>Condition</label>
            <select name="condition" required>
                <option value="like_new">Like New</option>
                <option value="excellent">Excellent</option>
                <option value="good">Good</option>
                <option value="fair">Fair</option>
                <option value="poor">Poor</option>
            </select>
        </div>

        <div>
            <label>Description</label>
            <textarea name="description" required>{{ old('description') }}</textarea>
        </div>

        <div>
            <label>Product Photo</label>
            <input type="file" name="image"
                accept=".jpg,.jpeg,.png">
        </div>

        <button type="submit" name="action" value="draft">
            Save Draft
        </button>

        <button type="submit" name="action" value="submit">
            Submit Listing
        </button>

    </form>

</body>

</html>