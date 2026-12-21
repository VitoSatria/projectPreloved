<footer class="border-top mt-auto py-5"
    style="background-color: #F0EBE3;">

    <div class="container">

        <div class="row gy-4">

            {{-- Brand --}}
            <div class="col-md-6">

                <a href="{{ route('home') }}" class="law-brand">
                    LAWASAN
                </a>

                <p class="fst-italic text-law-muted mt-2">
                    Every piece has a story.
                </p>

                <p class="text-law-muted">
                    A marketplace for timeless preloved pieces.
                    Discover something meaningful and give it
                    a second life.
                </p>

            </div>

            {{-- Explore --}}
            <div class="col-6 col-md-3">

                <h5>Explore</h5>

                <ul class="list-unstyled">

                    <li class="mb-2">
                        <a href="{{ route('home') }}">Home</a>
                    </li>

                    <li class="mb-2">
                        <a href="{{ route('catalog.index') }}">Catalog</a>
                    </li>

                </ul>

            </div>

            {{-- Account --}}
            <div class="col-6 col-md-3">

                <h5>Account</h5>

                <ul class="list-unstyled">

                    @guest

                        <li class="mb-2">
                            <a href="{{ route('login') }}">Login</a>
                        </li>

                        <li class="mb-2">
                            <a href="{{ route('register') }}">Register</a>
                        </li>

                    @else

                        @if (auth()->user()->role === 'user')

                            <li class="mb-2">
                                <a href="{{ route('my-listings.index') }}">
                                    My Listings
                                </a>
                            </li>

                            <li class="mb-2">
                                <a href="{{ route('orders.purchases') }}">
                                    My Purchases
                                </a>
                            </li>

                            <li class="mb-2">
                                <a href="{{ route('orders.sales') }}">
                                    My Sales
                                </a>
                            </li>

                        @else

                            <li class="mb-2">
                                <a href="{{ route('admin.dashboard') }}">
                                    Admin Dashboard
                                </a>
                            </li>

                        @endif

                    @endguest

                </ul>

            </div>

        </div>

        <hr class="my-4">

        <p class="text-center text-law-muted small mb-0">
            &copy; {{ date('Y') }} Lawasan. All rights reserved.
        </p>

    </div>

</footer>