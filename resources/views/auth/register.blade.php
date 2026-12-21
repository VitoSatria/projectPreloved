@extends('layouts.app')

@section('title', 'Register - Lawasan')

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

                    <h2>A new chapter awaits.</h2>

                    <p>Give timeless pieces a second life.</p>

                </div>

            </div>

        </div>


        {{-- Register Form --}}
        <div class="col-lg-6">

            <div class="auth-panel">

                <div class="auth-form-wrapper">

                    <div class="mb-4">

                        <h1 class="auth-title">
                            Create an account.
                        </h1>

                        <p class="text-law-muted">
                            Join the Lawasan community.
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


                    <form action="{{ route('register.store') }}"
                        method="POST">

                        @csrf

                        {{-- Full Name --}}
                        <div class="mb-3">

                            <label for="name" class="form-label">
                                Full Name
                            </label>

                            <input type="text"
                                id="name"
                                name="name"
                                class="form-control"
                                placeholder="Enter your full name"
                                value="{{ old('name') }}"
                                autocomplete="name"
                                required>

                        </div>

                        {{-- Username --}}
                        <div class="mb-3">

                            <label for="username" class="form-label">
                                Username
                            </label>

                            <input type="text"
                                id="username"
                                name="username"
                                class="form-control"
                                placeholder="Choose your username"
                                value="{{ old('username') }}"
                                autocomplete="username"
                                required>

                        </div>

                        {{-- Email --}}
                        <div class="mb-3">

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
                        <div class="mb-3">

                            <label for="password" class="form-label">
                                Password
                            </label>

                            <input type="password"
                                id="password"
                                name="password"
                                class="form-control"
                                placeholder="Create a password"
                                autocomplete="new-password"
                                required>

                        </div>

                        {{-- Confirm Password --}}
                        <div class="mb-4">

                            <label for="password_confirmation"
                                class="form-label">

                                Confirm Password

                            </label>

                            <input type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                class="form-control"
                                placeholder="Confirm your password"
                                autocomplete="new-password"
                                required>

                        </div>

                        {{-- Submit --}}
                        <button type="submit"
                            class="btn btn-law-primary w-100">

                            Create Account

                        </button>

                    </form>


                    <p class="text-center text-law-muted mt-4 mb-0">

                        Already have an account?

                        <a href="{{ route('login') }}"
                            class="fw-semibold text-decoration-underline">

                            Login

                        </a>

                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection