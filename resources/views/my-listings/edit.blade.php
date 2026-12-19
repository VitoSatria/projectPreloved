<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Listing - Lawasan</title>
</head>

<body>

    <h1>Edit Listing</h1>

    <a href="{{ route('my-listings.index') }}">Back</a>

    @if ($errors->any())
    <ul>
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
    @endif

    <form action="{{ route('my-listings.update', $listing) }}"
        method="POST" enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div>
            <label>Product Name</label>
            <input type="text" name="name"
                value="{{ old('name', $listing->name) }}" required>
        </div>

        <div>
            <label>Category</label>
            <select name="category_id" required>

                @foreach ($categories as $category)
                <option value="{{ $category->id }}"
                    @selected(old('category_id', $listing->category_id) == $category->id)>
                    {{ $category->name }}
                </option>
                @endforeach

            </select>
        </div>

        <div>
            <label>Brand</label>
            <input type="text" name="brand"
                value="{{ old('brand', $listing->brand) }}">
        </div>

        <div>
            <label>Price (Rp)</label>
            <input type="number" name="price" min="1"
                value="{{ old('price', (int) $listing->price) }}" required>
        </div>

        <div>
            <label>Condition</label>

            <select name="condition" required>
                @foreach (['like_new', 'excellent', 'good', 'fair', 'poor'] as $condition)

                <option value="{{ $condition }}"
                    @selected(old('condition', $listing->condition) == $condition)>
                    {{ ucwords(str_replace('_', ' ', $condition)) }}
                </option>

                @endforeach
            </select>
        </div>

        <div>
            <label>Description</label>
            <textarea name="description" required>{{ old('description', $listing->description) }}</textarea>
        </div>

        <div>
            <label>Current Photo</label>

            @if ($listing->image)
            <img src="{{ asset('storage/' . $listing->image) }}"
                width="150" alt="Product photo">
            @else
            <p>No photo available.</p>
            @endif
        </div>

        <div>
            <label>Change Photo</label>
            <input type="file" name="image"
                accept=".jpg,.jpeg,.png">
        </div>

        <button type="submit">Save Changes</button>

    </form>

</body>

</html>