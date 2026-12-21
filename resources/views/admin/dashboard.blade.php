@extends('layouts.app')

@section('title', 'Admin Dashboard - Lawasan')

@section('content')

<section class="section-padding">

    <div class="container">

        {{-- Dashboard Heading --}}
        <div class="mb-5">

            <p class="admin-eyebrow">
                ADMINISTRATION
            </p>

            <h1 class="catalog-title mb-3">
                Admin Dashboard
            </h1>

            <p class="text-law-muted">

                Welcome back, {{ auth()->user()->name }}.
                Manage your marketplace from here.

            </p>

        </div>


        {{-- Administrator Profile --}}
        <div class="admin-profile mb-5">

            <div class="admin-avatar">

                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}

            </div>

            <div>

                <h3 class="mb-1">
                    {{ auth()->user()->name }}
                </h3>

                <p class="text-law-muted mb-0">
                    {{ auth()->user()->email }}
                </p>

            </div>

            <span class="admin-role-badge ms-md-auto">
                Administrator
            </span>

        </div>


        {{-- Management Menu --}}
        <h2 class="mb-4">
            Marketplace Management
        </h2>

        <div class="row g-4">

            {{-- Listing Verification --}}
            <div class="col-md-6">

                <div class="admin-menu-card">

                    <div class="admin-menu-icon">

                        <svg xmlns="http://www.w3.org/2000/svg"
                            width="32" height="32"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.5"
                            viewBox="0 0 24 24">

                            <rect x="5" y="4"
                                width="14" height="17" rx="2"/>

                            <rect x="9" y="2"
                                width="6" height="4" rx="1"/>

                            <path d="m9 14 2 2 4-5"/>

                        </svg>

                    </div>

                    <h2>Listing Verification</h2>

                    <p class="text-law-muted">

                        Review submitted products, approve eligible
                        listings, and reject listings that do not
                        meet marketplace requirements.

                    </p>

                    <a href="{{ route('admin.verifications.index') }}"
                        class="btn btn-law-primary">

                        Manage Listings &rarr;

                    </a>

                </div>

            </div>


            {{-- User Management --}}
            <div class="col-md-6">

                <div class="admin-menu-card">

                    <div class="admin-menu-icon">

                        <svg xmlns="http://www.w3.org/2000/svg"
                            width="32" height="32"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.5"
                            viewBox="0 0 24 24">

                            <circle cx="9" cy="7" r="4"/>

                            <path d="M2 21v-3a7 7 0 0 1 14 0v3"/>

                            <path d="M17 3a4 4 0 0 1 0 8"/>

                            <path d="M18 14a6 6 0 0 1 4 6v1"/>

                        </svg>

                    </div>

                    <h2>User Management</h2>

                    <p class="text-law-muted">

                        View registered users, account information,
                        and user roles within the Lawasan marketplace.

                    </p>

                    <a href="{{ route('admin.users.index') }}"
                        class="btn btn-law-primary">

                        View Users &rarr;

                    </a>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection