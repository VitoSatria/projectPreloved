<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>My Listings - Lawasan</title>
</head>

<body>

    <h1>My Listings</h1>

    <a href="{{ route('home') }}">Back to Home</a>
    <a href="{{ route('my-listings.create') }}">Sell an Item</a>

    @if (session('success'))
    <p>{{ session('success') }}</p>
    @endif

    @if ($errors->any())
    <ul>
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
    @endif

    {{-- Menampilkan daftar listing --}}
    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Condition</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($listings as $listing)
            <tr>
                <td>{{ $listing->name }}</td>
                <td>{{ $listing->category->name }}</td>
                <td>
                    Rp{{ number_format($listing->price, 0, ',', '.') }}
                </td>
                <td>{{ $listing->condition }}</td>
                <td>
                    {{ $listing->status }}

                    @if ($listing->status === 'rejected' && $listing->rejection_reason)
                    <p style="color: red;">
                        Reason: {{ $listing->rejection_reason }}
                    </p>
                    @endif
                </td>
                <td>
                    {{-- Tombol edit --}}
                    @if (in_array($listing->status, ['draft', 'active', 'rejected']))
                    <a href="{{ route('my-listings.edit', $listing) }}">
                        Edit
                    </a>
                    @endif

                    {{-- Tombol pengajuan verifikasi --}}
                    @if (in_array($listing->status, ['draft', 'rejected']))

                    <form action="{{ route('my-listings.submit', $listing) }}"
                        method="POST">

                        @csrf
                        @method('PATCH')

                        <button type="submit">
                            Submit
                        </button>

                    </form>
                    @endif

                    {{-- Tombol archive --}}
                    @if (in_array($listing->status, ['draft', 'active', 'rejected']))

                    <form action="{{ route('my-listings.archive', $listing) }}"
                        method="POST"
                        onsubmit="return confirm('Are you sure you want to archive this listing?')">

                        @csrf
                        @method('PATCH')

                        <button type="submit">Archive</button>

                    </form>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6">You have no listings yet.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{ $listings->links() }}

</body>

</html>