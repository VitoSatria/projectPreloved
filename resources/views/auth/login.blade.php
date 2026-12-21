@extends('layouts.app')

@section('title', 'Login - Lawasan')

@section('content')

<section class="auth-section">

    <div class="row g-0">

        {{-- Editorial Image --}}
        <div class="col-lg-6 d-none d-lg-block">

            <div class="auth-visual">

                <img src="{{ asset('images/auth-lawasan.jpg') }}"
                    alt="Lawasan preloved collection"
                    class="auth-image">

                <div class="auth-visual-overlay"></div>

                <div class="auth-visual-content">

                    <h2>Every piece has a story.</h2>

                    <p>Find yours at Lawasan.</p>

                </div>

            </div>

        </div>


        {{-- Login Form --}}
        <div class="col-lg-6">

            <div class="auth-panel">

                <div class="auth-form-wrapper">

                    <div class="mb-4">

                        <h1 class="auth-title">
                            Welcome back.
                        </h1>

                        <p class="text-law-muted">
                            Sign in to your Lawasan account.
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

                    @if (session('success'))

                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>

                    @endif


                    <form action="{{ route('login.store') }}"
                        method="POST">

                        @csrf

                        {{-- Email --}}
                        <div class="mb-4">

                            <label for="email" class="form-label">
                                Email Address
                            </label>

                            <input type="email"
                                id="email"
                                name="email"
                                class="form-control"
                                placeholder="Enter your email"
                                value="{{ old('email') }}"
                                autocomplete="email"
                                required>

                        </div>

                        {{-- Password --}}
                        <div class="mb-4">

                            <label for="password" class="form-label">
                                Password
                            </label>

                            <input type="password"
                                id="password"
                                name="password"
                                class="form-control"
                                placeholder="Enter your password"
                                autocomplete="current-password"
                                required>

                        </div>

                        {{-- Submit --}}
                        <button type="submit"
                            class="btn btn-law-primary w-100">

                            Sign In

                        </button>

                    </form>


                    <p class="text-center text-law-muted mt-4 mb-0">

                        Don't have an account?

                        <a href="{{ route('register') }}"
                            class="fw-semibold text-decoration-underline">

                            Register

                        </a>

                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection