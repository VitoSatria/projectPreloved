<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Review Listing - Lawasan</title>
</head>
<hr>

<body>

    <h1>Review Listing</h1>

    <a href="{{ route('admin.verifications.index') }}">
        Back to Verifications
    </a>

    <hr>

    @if ($listing->image)
    <img src="{{ asset('storage/' . $listing->image) }}"
        width="300" alt="{{ $listing->name }}">
    @else
    <p>No Photo</p>
    @endif

    <h2>{{ $listing->name }}</h2>

    <p>Seller: {{ $listing->seller->username }}</p>
    <p>Category: {{ $listing->category->name }}</p>
    <p>Brand: {{ $listing->brand ?? '-' }}</p>
    <p>Price: Rp {{ number_format($listing->price, 0, ',', '.') }}</p>
    <p>Condition: {{ $listing->condition }}</p>
    <p>Status: {{ $listing->status }}</p>

    <h3>Description</h3>
    <p>{{ $listing->description }}</p>

    <hr>

    <hr>

    <h3>Reject Listing</h3>

    <form action="{{ route('admin.verifications.reject', $listing) }}"
        method="POST"
        onsubmit="return confirm('Reject this listing?')">

        @csrf
        @method('PATCH')

        <label for="rejection_reason">Rejection Reason</label>

        <br>

        <textarea id="rejection_reason"
            name="rejection_reason"
            rows="4"
            required
            maxlength="1000">{{ old('rejection_reason') }}</textarea>

        @error('rejection_reason')
        <p style="color: red;">{{ $message }}</p>
        @enderror

        <br>

        <button type="submit">Reject</button>

    </form>

    <form action="{{ route('admin.verifications.approve', $listing) }}"
        method="POST"
        onsubmit="return confirm('Approve this listing?')">

        @csrf
        @method('PATCH')

        <button type="submit">Approve</button>

    </form>

</body>

</body>

</html>