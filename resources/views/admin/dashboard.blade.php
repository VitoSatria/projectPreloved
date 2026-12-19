<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Lawasan</title>
</head>

<body>

    <h1>Admin Dashboard</h1>

    <p>Welcome, {{ auth()->user()->name }}</p>
    <p>Role: {{ auth()->user()->role }}</p>
    <p>
        <a href="{{ route('admin.verifications.index') }}">
            Listing Verification
        </a>
    </p>

    <p>
        <a href="{{ route('admin.users.index') }}">
            User Management
        </a>
    </p>
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Logout</button>
    </form>

</body>

</html>