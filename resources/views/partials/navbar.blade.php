<nav class="navbar navbar-expand-lg border-bottom py-3"
    style="background-color: var(--law-background);">

    <div class="container">

        {{-- Brand --}}
        <a class="navbar-brand law-brand" href="{{ route('home') }}">
            LAWASAN
        </a>

        {{-- Mobile Navigation --}}
        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse"
            data-bs-target="#mainNavbar"
            aria-controls="mainNavbar"
            aria-expanded="false"
            aria-label="Toggle navigation">

            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">

            {{-- Main Navigation --}}
            <ul class="navbar-nav mx-auto gap-lg-4">

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                        href="{{ route('home') }}">
                        Home
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('catalog.*') ? 'active' : '' }}"
                        href="{{ route('catalog.index') }}">
                        Catalog
                    </a>
                </li>

                @auth
                    @if (auth()->user()->role === 'user')
                        <li class="nav-item">
                            <a class="nav-link"
                                href="{{ route('my-listings.create') }}">
                                Sell an Item
                            </a>
                        </li>
                    @endif
                @endauth

            </ul>

            {{-- Account Navigation --}}
            <ul class="navbar-nav align-items-lg-center gap-lg-3">

                @guest

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">
                            Login
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="btn btn-law-primary"
                            href="{{ route('register') }}">
                            Register
                        </a>
                    </li>

                @else

                    @if (auth()->user()->role === 'user')

                        <li class="nav-item">
                            <a class="nav-link"
                                href="{{ route('cart.index') }}">
                                Cart
                            </a>
                        </li>

                    @endif

                    <li class="nav-item dropdown">

                        <button class="nav-link dropdown-toggle"
                            type="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false">

                            {{ auth()->user()->username }}

                        </button>

                        <ul class="dropdown-menu dropdown-menu-end">

                            @if (auth()->user()->role === 'user')

                                <li>
                                    <a class="dropdown-item"
                                        href="{{ route('my-listings.index') }}">
                                        My Listings
                                    </a>
                                </li>

                                <li>
                                    <a class="dropdown-item"
                                        href="{{ route('orders.purchases') }}">
                                        My Purchases
                                    </a>
                                </li>

                                <li>
                                    <a class="dropdown-item"
                                        href="{{ route('orders.sales') }}">
                                        My Sales
                                    </a>
                                </li>

                            @elseif (auth()->user()->role === 'admin')

                                <li>
                                    <a class="dropdown-item"
                                        href="{{ route('admin.dashboard') }}">
                                        Admin Dashboard
                                    </a>
                                </li>

                            @endif

                            <li><hr class="dropdown-divider"></li>

                            <li>
                                <form action="{{ route('logout') }}"
                                    method="POST">

                                    @csrf

                                    <button type="submit"
                                        class="dropdown-item">
                                        Logout
                                    </button>

                                </form>
                            </li>

                        </ul>

                    </li>

                @endguest

            </ul>

        </div>

    </div>

</nav>