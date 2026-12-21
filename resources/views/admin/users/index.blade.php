@extends('layouts.app')

@section('title', 'User Management - Lawasan')

@section('content')

<section class="section-padding">

    <div class="container">

        {{-- Back Navigation --}}
        <div class="mb-4">

            <a href="{{ route('admin.dashboard') }}">

                &larr; Back to Dashboard

            </a>

        </div>


        {{-- Page Heading --}}
        <div class="mb-5">

            <h1 class="catalog-title">
                User Management
            </h1>

            <p class="text-law-muted">

                View registered accounts and user information
                within the Lawasan marketplace.

            </p>

        </div>


        {{-- User Table Panel --}}
        <div class="admin-table-panel">

            <div class="admin-table-header">

                <h2 class="mb-0">
                    Registered Users
                </h2>

                <span class="admin-user-count">

                    {{ $users->total() }} Users

                </span>

            </div>


            {{-- User Table --}}
            <div class="table-responsive">

                <table class="table admin-table mb-0">

                    <thead>

                        <tr>

                            <th>ID</th>
                            <th>Full Name</th>
                            <th>Username</th>
                            <th>Email Address</th>
                            <th>Role</th>
                            <th>Registered At</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse ($users as $user)

                            <tr>

                                {{-- User ID --}}
                                <td class="text-law-muted">

                                    #{{ $user->id }}

                                </td>


                                {{-- User Profile --}}
                                <td>

                                    <div class="admin-user-profile">

                                        <div class="admin-user-avatar">

                                            {{ strtoupper(substr($user->name, 0, 1)) }}

                                        </div>

                                        <div>

                                            <p class="admin-user-name mb-0">

                                                {{ $user->name }}

                                            </p>

                                            @if (auth()->id() == $user->id)

                                                <small class="text-law-muted">

                                                    Your account

                                                </small>

                                            @endif

                                        </div>

                                    </div>

                                </td>


                                {{-- Username --}}
                                <td>

                                    {{ $user->username }}

                                </td>


                                {{-- Email --}}
                                <td>

                                    {{ $user->email }}

                                </td>


                                {{-- Role --}}
                                <td>

                                    <span class="user-role-badge user-role-{{ $user->role }}">

                                        {{ ucfirst($user->role) }}

                                    </span>

                                </td>


                                {{-- Registration Date --}}
                                <td class="text-nowrap">

                                    {{ $user->created_at?->format('d M Y') ?? '-' }}

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="6">

                                    <div class="admin-empty-state">

                                        <h2>No users found.</h2>

                                        <p class="text-law-muted">

                                            There are no registered users
                                            to display.

                                        </p>

                                    </div>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>


        {{-- Pagination --}}
        <div class="catalog-pagination mt-4">

            {{ $users->links('pagination::bootstrap-5') }}

        </div>

    </div>

</section>

@endsection