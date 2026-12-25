<style>
    .navbar-brand {
        font-family: "Bricolage Grotesque", Georgia, serif;
        font-weight: 800;
    }

    .dropdown-menu .dropdown-item {
        font-size: .9rem;
        padding: 0.4rem 1.2rem;
    }

    .navbar .navbar-nav .dropdown-menu {
        position: absolute;
        top: 100%;
        right: 0;
        left: auto;
        z-index: 1050;
        margin-top: .5rem;
    }

    .dropdown-item:active {
        background-color: #D7E8FF;
        color: black;
    }



    /* 4. Navbar */
    /*
    .navbar .nav-link {
        border-radius: 999px;
        padding: .45rem .9rem;
        font-weight: 600;
        color: #DDE3FF;
    }

    .navbar .nav-link:hover {
        background: rgba(255, 255, 255, .12);
        color: #fff;
    }

    .navbar .nav-link.active {
        background: #fff;
        color: var(--navy);
    }
    */
</style>

<nav class="navbar navbar-expand-lg shadow-sm px-3 px-lg-4">
    <div class="container-fluid">

        <!-- Hamburger -->
        <button class="navbar-toggler border-0 p-0 me-3" type="button" data-bs-toggle="collapse"
            data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false"
            aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Brand -->
        <a class="navbar-brand fw-bold mb-0 text-nowrap" href="{{ route('home') }}">
            UTHM MerchHub
        </a>

        <!-- Icons -->
        <ul class="navbar-nav flex-row align-items-center gap-3 gap-lg-0 ms-auto order-2 order-lg-3">

            <!-- Admin Dashboard (admins only) -->
            @auth
                @if (auth()->user()->role === 'admin')
                    <li class="nav-item">
                        <a class="nav-link text-dark" href="{{ route('admin.dashboard') }}" title="Admin Dashboard"
                            aria-label="Admin Dashboard">
                            <i class="fa-solid fa-gauge fa-lg"></i>
                            <span class="ms-1">Admin Dashboard</span>
                        </a>
                    </li>
                @endif
            @endauth

            <!-- Shopping Cart -->
            <li class="nav-item">
                <a class="nav-link text-dark d-flex align-items-center justify-content-center"
                href="{{ route('cart.index') }}">

                    <span class="position-relative d-inline-flex align-items-center justify-content-center"
                        style="width: 30px; height: 30px;">

                        <i class="fa-solid fa-bag-shopping fa-xl"></i>

                        @if ($cartCount > 0)
                            <span class="position-absolute badge rounded-pill bg-danger"
                                style="font-size: 9px; padding: 3px 5px; top: 2px; right: -5px;">
                                {{ $cartCount }}
                            </span>
                        @endif

                    </span>
                </a>
            </li>


            <!-- User Account -->
            <li class="nav-item">

                @auth

                    <!-- Logged-in User: Dropdown -->
                    <div class="dropdown">

                        <a class="nav-link text-dark" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">

                            <i class="fa-solid fa-circle-user fa-lg" style="color: #A2BCDE"></i>
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end">

                            <li>
                                <a class="dropdown-item" href="{{ route('profile') }}">
                                    <i class="fa-solid fa-user me-2"></i>
                                    My Profile
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item" href="{{ route('orders.index') }}">
                                    <i class="fa-solid fa-box me-2"></i>
                                    My Orders
                                </a>
                            </li>

                            <li>
                                <hr class="dropdown-divider">
                            </li>

                            <li>
                                <form action="/logout" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="fa-solid fa-right-from-bracket me-2"></i>
                                        Logout
                                    </button>
                                </form>
                            </li>

                        </ul>

                    </div>

                @else

                    <!-- Guest User: Redirect to Login -->
                    <a class="nav-link text-dark" href="{{ route('login') }}">
                        <i class="fa-solid fa-circle-user fa-lg"></i>
                    </a>

                @endauth

            </li>


        </ul>

        <!-- Navigation Links -->
        <div class="collapse navbar-collapse order-3 order-lg-2" id="mainNavbar">

            <ul class="navbar-nav mb-2 mb-lg-0">

                <li class="nav-item">
                    <a class="nav-link text-dark" href="{{ route('home') }}">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link text-dark" href="{{ route('product.catalogue')}}">Products</a>
                </li>

            </ul>

        </div>

    </div>
</nav>