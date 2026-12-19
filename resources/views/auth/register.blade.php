<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Lawasan</title>
</head>

<body>

    <h1>Create Account</h1>

    {{-- Menampilkan pesan kesalahan validasi --}}
    @if ($errors->any())
    <ul>
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
    @endif

    <form action="{{ route('register.store') }}" method="POST">
        @csrf

        <div>
            <label>Full Name</label>
            <input type="text" name="name"
                value="{{ old('name') }}" required>
        </div>

        <div>
            <label>Username</label>
            <input type="text" name="username"
                value="{{ old('username') }}" required>
        </div>

        <div>
            <label>Email</label>
            <input type="email" name="email"
                value="{{ old('email') }}" required>
        </div>

        <div>
            <label>Password</label>
            <input type="password" name="password" required>
        </div>

        <div>
            <label>Confirm Password</label>
            <input type="password"
                name="password_confirmation" required>
        </div>

        <button type="submit">Register</button>
    </form>

    <p>
        Already have an account?
        <a href="{{ route('login') }}">Login</a>
    </p>

</body>

</html>