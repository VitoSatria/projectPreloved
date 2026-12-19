<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Listing Verification - Lawasan</title>
</head>

<body>

    <h1>Listing Verification</h1>

    <a href="{{ route('admin.dashboard') }}">Back to Dashboard</a>
    @if (session('success'))
    <p style="color: green;">
        {{ session('success') }}
    </p>
    @endif
    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>Photo</th>
                <th>Product Name</th>
                <th>Seller</th>
                <th>Category</th>
                <th>Price</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($listings as $listing)
            <tr>
                <td>
                    @if ($listing->image)
                    <img src="{{ asset('storage/' . $listing->image) }}" width="100" alt="{{ $listing->name }}">
                    @else
                    No Photo
                    @endif
                </td>

                <td>{{ $listing->name }}</td>
                <td>{{ $listing->seller->username }}</td>
                <td>{{ $listing->category->name }}</td>
                <td>Rp {{ number_format($listing->price, 0, ',', '.') }}</td>
                <td>{{ $listing->status }}</td>

                <td>
                    <a href="{{ route('admin.verifications.show', $listing) }}">
                        Review
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7">No pending listings.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{ $listings->links() }}

</body>

</html>