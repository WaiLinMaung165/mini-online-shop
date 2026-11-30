<!-- Header Start -->
<header class="header-main fixed-top bg-dark border-bottom border-secondary border-opacity-25 shadow-sm">
    <div class="container-fluid px-lg-4">
        <div class="row align-items-center gy-2 py-2">

            <!-- 1. Brand Logo -->
            <div class="col-lg-1 col-3">
                <a href="{{ route('shop.index') }}"
                    class="brand-logo text-decoration-none d-inline-flex align-items-center"
                    style="font-size: clamp(19px, 2.5vw, 23px); white-space: nowrap;">
                    <i class="fa-regular fa-clock me-1 text-warning"></i>
                    <span class="text-white fw-bold">ruiz</span><span class="text-warning fw-bold">.</span>
                </a>
            </div>

            <!-- 2. Navigation Links -->
            <div class="col-lg-4 col-12 order-3 order-lg-2">
                <ul
                    class="nav justify-content-center main-nav-menu flex-nowrap gap-1 {{ app()->getLocale() == 'my' ? 'lang-my-nav' : 'lang-en-nav' }}">
                    <li class="nav-item">
                        <a id="nav-home"
                            class="nav-link py-1 px-2 {{ request()->routeIs('shop.index') ? 'active text-warning fw-semibold' : 'text-light' }}"
                            href="{{ route('shop.index') }}">
                            @auth
                                {{ __('messages.shop') }}
                            @else
                                {{ __('messages.home') }}
                            @endauth
                        </a>
                    </li>

                    @guest
                        <li class="nav-item">
                            <a id="nav-blog"
                                class="nav-link py-1 px-2 {{ request()->routeIs('blogs.*') ? 'active text-warning fw-semibold' : 'text-light' }}"
                                href="{{ request()->routeIs('shop.index') ? '#blog-section' : route('blogs.index') }}">
                                {{ __('messages.blog') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a id="nav-about" class="nav-link py-1 px-2 text-light"
                                href="{{ request()->routeIs('shop.index') ? '#about-section' : route('shop.index') . '#about-section' }}">
                                {{ __('messages.about') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a id="nav-contact" class="nav-link py-1 px-2 text-light"
                                href="{{ request()->routeIs('shop.index') ? '#contact-section' : route('shop.index') . '#contact-section' }}">
                                {{ __('messages.contact_us') }}
                            </a>
                        </li>
                    @endguest
                </ul>
            </div>

            <!-- 3. Search Bar -->
            <div class="col-lg-3 col-12 order-4 order-lg-3 my-1 my-lg-0">
                <form action="{{ route('shop.index') }}#shop-products" method="GET" class="d-flex">
                    <div class="input-group input-group-sm">
                        <input type="text" name="search"
                            class="form-control bg-black text-white border-secondary header-search-input rounded-start-pill ps-3"
                            placeholder="{{ __('messages.search_watches') }}" value="{{ request('search') }}"
                            style="font-family: 'Crimson Text', serif;">
                        <button class="btn btn-warning text-dark rounded-end-pill px-3 fw-semibold" type="submit"
                            aria-label="Search">
                            <i class="fa-solid fa-search"></i>
                        </button>
                    </div>
                </form>
            </div>

            <!-- 4. Currency, Language, Icons & Auth Buttons -->
            <div class="col-lg-4 col-9 order-2 order-lg-4 text-end">
                <div class="header-icons d-flex align-items-center justify-content-end gap-2">

                    <!-- 1. Currency Switcher Dropdown (Guest + Auth) -->
                    <div class="dropdown">
                        <button
                            class="btn btn-sm btn-outline-secondary dropdown-toggle text-white py-0 px-2 rounded-pill header-switch-btn"
                            type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa-solid fa-coins me-1 text-warning" style="font-size: 10px;"></i>
                            <span>{{ session('currency', 'USD') === 'MMK' ? 'MMK' : 'USD' }}</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end shadow"
                            style="font-family: 'Crimson Text', serif; font-size: 13px; min-width: 120px;">
                            <li>
                                <form action="{{ route('currency.switch', 'USD') }}" method="POST" class="m-0">
                                    @csrf
                                    <button type="submit"
                                        class="dropdown-item py-1 {{ session('currency', 'USD') === 'USD' ? 'active text-warning' : '' }}"
                                        style="font-size: 14px !important;">
                                        USD ($)
                                    </button>
                                </form>
                            </li>
                            <li>
                                <form action="{{ route('currency.switch', 'MMK') }}" method="POST" class="m-0">
                                    @csrf
                                    <button type="submit"
                                        class="dropdown-item py-1 {{ session('currency', 'USD') === 'MMK' ? 'active text-warning' : '' }}"
                                        style="font-size: 14px !important;">
                                        MMK (ကျပ်)
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>

                    <!-- 2. Language Switcher Dropdown (Guest + Auth) -->
                    <div class="dropdown">
                        <button
                            class="btn btn-sm btn-outline-secondary dropdown-toggle text-white py-0 px-2 rounded-pill header-switch-btn"
                            type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa-solid fa-globe me-1 text-warning" style="font-size: 10px;"></i>
                            <span class="d-none d-sm-inline">{{ app()->getLocale() == 'my' ? 'မြန်မာ' : 'ENG' }}</span>
                            <span class="d-inline d-sm-none">{{ app()->getLocale() == 'my' ? 'MY' : 'EN' }}</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end shadow"
                            style="font-family: 'Crimson Text', serif; font-size: 13px; min-width: 110px;">
                            <li>
                                <a class="dropdown-item py-1 {{ app()->getLocale() == 'en' ? 'active text-warning' : '' }}"
                                    style="font-size: 14px !important;"
                                    href="{{ route('locale.change', 'en') }}">English</a>
                            </li>
                            <li>
                                <a class="dropdown-item py-1 {{ app()->getLocale() == 'my' ? 'active text-warning' : '' }}"
                                    style="font-size: 14px !important;"
                                    href="{{ route('locale.change', 'my') }}">မြန်မာ</a>
                            </li>
                        </ul>
                    </div>

                    <!-- 3. Action Icons Group (Wishlist, Cart, Notification) -->
                    <div class="d-flex align-items-center gap-2 px-1">
                        <!-- Wishlist Icon -->
                        <a href="{{ route('wishlist.index') }}" title="{{ __('messages.wishlist') }}"
                            class="text-decoration-none header-icon-link {{ Request::routeIs('wishlist.index') ? 'text-warning' : 'text-white' }} position-relative">
                            <i class="fa-solid fa-heart" style="font-size: 15px;"></i>
                            <span class="badge-count bg-danger" id="wishlist-count">
                                @auth
                                    {{ Auth::user()->wishlists()->count() }}
                                @else
                                    {{ session('wishlist') ? count(session('wishlist')) : 0 }}
                                @endauth
                            </span>
                        </a>

                        <!-- Shopping Cart Icon -->
                        <a href="{{ route('cart.index') }}" title="{{ __('messages.shopping_cart') }}"
                            class="text-decoration-none header-icon-link {{ Request::routeIs('cart.index') ? 'text-warning' : 'text-white' }} position-relative">
                            <i class="fa-solid fa-cart-shopping" style="font-size: 15px;"></i>
                            <span class="badge-count bg-success" id="cart-count">
                                {{ session('cart') ? collect(session('cart'))->sum('quantity') : 0 }}
                            </span>
                        </a>

                        <!-- Notification Icon -->
                        @auth
                            <a href="{{ route('orders.index') }}"
                                class="text-white text-decoration-none header-icon-link position-relative"
                                title="{{ __('messages.notifications') }}">
                                <i class="fa-solid fa-bell" style="font-size: 15px;"></i>
                                @if (Auth::user()->unreadNotifications->count() > 0)
                                    <span class="badge-count bg-danger" id="notification-count">
                                        {{ Auth::user()->unreadNotifications->count() }}
                                    </span>
                                @endif
                            </a>
                        @endauth
                    </div>

                    <div class="vr bg-secondary d-none d-sm-block mx-0" style="height: 18px; opacity: 0.35;"></div>

                    <!-- 4. Guest Login / Register -->
                    @php
                        $authFontClass = app()->getLocale() == 'my' ? 'auth-btn-my' : 'auth-btn-en';
                    @endphp
                    @guest
                        <div
                            class="d-inline-flex align-items-center justify-content-center gap-0 {{ app()->getLocale() == 'my' ? 'auth-wrap-my' : 'auth-wrap-en' }}">
                            <button type="button"
                                class="btn btn-link text-white text-decoration-none p-0 m-0 header-auth-btn {{ $authFontClass }}"
                                data-bs-toggle="modal" data-bs-target="#loginModal">
                                {{ __('messages.login') }}
                            </button>
                            <span class="text-secondary small mx-1">|</span>
                            <button type="button"
                                class="btn btn-link text-white text-decoration-none p-0 m-0 header-auth-btn {{ $authFontClass }}"
                                data-bs-toggle="modal" data-bs-target="#registerModal">
                                {{ __('messages.register') }}
                            </button>
                        </div>
                    @endguest

                    <!-- 5. Auth User Dropdown -->
                    @auth
                        <div class="dropdown">
                            <a href="#"
                                class="d-flex align-items-center text-decoration-none text-white dropdown-toggle"
                                id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                <div class="rounded-circle d-flex align-items-center justify-content-center text-warning"
                                    style="width: 28px; height: 28px; background-color: rgba(255, 193, 7, 0.12); border: 1px solid rgba(255, 193, 7, 0.35);">
                                    <i class="fa-solid fa-user" style="font-size: 11px;"></i>
                                </div>
                                <span class="text-white fw-semibold d-none d-xxl-inline ms-2"
                                    style="font-size: 14px; font-family: 'Crimson Text', serif;">{{ Auth::user()->name }}</span>
                            </a>

                            <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end shadow"
                                aria-labelledby="userDropdown" style="font-family: 'Crimson Text', serif;">
                                <li class="d-xxl-none px-3 py-1 text-warning small fw-semibold">
                                    {{ Auth::user()->name }}
                                </li>
                                <li class="d-xxl-none">
                                    <hr class="dropdown-divider border-secondary my-1">
                                </li>
                                <li>
                                    <a class="dropdown-item py-2 text-white" href="{{ route('orders.index') }}"
                                        style="font-size: 15px;">
                                        <i
                                            class="fa-solid fa-box-archive me-2 text-warning"></i>{{ __('messages.my_orders') }}
                                    </a>
                                </li>
                                <li>
                                    <hr class="dropdown-divider border-secondary">
                                </li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item py-2 text-white">
                                            <i
                                                class="fa-solid fa-right-from-bracket me-2 text-danger"></i>{{ __('messages.logout') }}
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @endauth

                </div>
            </div>

        </div>
    </div>
</header>
<!-- Header End -->

<style>
    .header-search-input::placeholder {
        color: rgba(255, 255, 255, 0.6);
    }

    .header-search-input:focus {
        box-shadow: none;
        border-color: #ffc107;
    }

    .header-switch-btn {
        font-size: 11px;
        height: 28px;
        min-width: 74px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        white-space: nowrap;
    }

    .header-icon-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 26px;
        height: 26px;
        transition: transform 0.15s ease, color 0.15s ease;
    }

    .header-icon-link:hover {
        transform: translateY(-1px);
        color: #ffc107 !important;
    }

    .header-auth-btn {
        max-width: 60px;
        line-height: 1.25 !important;
        text-align: center;
        white-space: normal;
    }

    .header-auth-btn:hover {
        color: #ffc107 !important;
    }

    .badge-count {
        position: absolute;
        top: -5px;
        right: -7px;
        min-width: 16px;
        height: 16px;
        padding: 0 4px;
        border-radius: 999px;
        color: #fff;
        font-size: 10px;
        font-weight: 700;
        line-height: 16px;
        text-align: center;
    }

    .main-nav-menu.lang-en-nav .nav-link {
        font-family: 'Crimson Text', serif;
        font-size: 16px;
        white-space: nowrap;
    }

    .main-nav-menu.lang-my-nav .nav-link {
        font-family: 'Pyidaungsu', sans-serif;
        font-size: 12.5px;
        line-height: 1.4;
        white-space: nowrap;
    }

    .auth-wrap-en {
        font-family: 'Crimson Text', serif;
    }

    .auth-wrap-my {
        font-family: 'Pyidaungsu', sans-serif;
    }

    .header-auth-btn.auth-btn-en {
        font-size: 15px;
    }

    .header-auth-btn.auth-btn-my {
        font-size: 13px;
        line-height: 1.5;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const isShopHome = {{ request()->routeIs('shop.index') ? 'true' : 'false' }};
        const homeLink = document.getElementById('nav-home');
        const blogLink = document.getElementById('nav-blog');
        const aboutLink = document.getElementById('nav-about');
        const contactLink = document.getElementById('nav-contact');

        const allLinks = [homeLink, blogLink, aboutLink, contactLink].filter(Boolean);

        const sections = [{
                id: 'blog-section',
                link: blogLink
            },
            {
                id: 'about-section',
                link: aboutLink
            },
            {
                id: 'contact-section',
                link: contactLink
            }
        ];

        let manualLockUntil = 0;

        function setActiveNav(targetLink) {
            allLinks.forEach(link => {
                link.classList.remove('active', 'text-warning', 'fw-semibold');
                link.classList.add('text-light');
            });

            if (targetLink) {
                targetLink.classList.remove('text-light');
                targetLink.classList.add('active', 'text-warning', 'fw-semibold');
            }
        }

        function onScrollSpy() {
            if (!isShopHome) return;
            if (Date.now() < manualLockUntil) return;

            const scrollPosition = window.scrollY + 180;
            let currentActiveLink = homeLink;

            sections.forEach(item => {
                if (!item.link) return;
                const sectionEl = document.getElementById(item.id);
                if (sectionEl) {
                    const sectionTop = sectionEl.getBoundingClientRect().top + window.scrollY;
                    if (scrollPosition >= sectionTop) {
                        currentActiveLink = item.link;
                    }
                }
            });

            const nearBottom = (window.innerHeight + window.scrollY) >= (document.documentElement.scrollHeight -
                120);
            if (nearBottom) {
                const lastValid = [...sections].reverse().find(s => s.link && document.getElementById(s.id));
                if (lastValid) {
                    currentActiveLink = lastValid.link;
                }
            }

            setActiveNav(currentActiveLink);
        }

        window.addEventListener('scroll', onScrollSpy, {
            passive: true
        });
        onScrollSpy();

        allLinks.forEach(link => {
            link.addEventListener('click', function() {
                manualLockUntil = Date.now() + 800;
                setActiveNav(this);
            });
        });
    });
</script>
