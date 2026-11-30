@if (request()->routeIs('shop.index'))
<section class="hero-section d-flex align-items-center min-vh-100 position-relative">
    <div class="container">
        <div class="row align-items-center gy-4">
            <div class="col-lg-6">
                {{-- <span class="hero-subtitle">Exclusive Offer - 20% Off This Week</span> --}}
                <h1 class="hero-title" style="font-family: 'Goudy Bookletter 1911', serif;">The New Standard of Bold
                    Luxury</h1>
                <p class="text-secondary mb-4" style="font-family: 'Comic Neue's, cursive;">Combining muscular mechanics
                    with sophisticated elegance for those who demand performance in every detail.</p>
                <div class="mb-4">
                    <span class="fs-4 text-dark me-2" style="font-family: 'Crimson Text', serif;">Starting At</span>
                    <span class="fs-2 text-danger fw-bold">$2,49.00</span>
                </div>
                <div>
                    <a href="#shop-products"
                        class="btn btn-dark px-5 py-3 text-uppercase tracking-wider fw-semibold shadow-sm custom-watch-btn"
                        style="font-family: 'Crimson Text', serif; letter-spacing: 2px; transition: all 0.3s ease;">
                        {{ __('messages.view_watches') }}
                    </a>
                </div>
            </div>
            <div class="col-lg-5 text-center">
                <video class="img-fluid shadow" autoplay muted loop playsinline
                    style="width: 100%; max-width: 450px; height: 480px; object-fit: cover; border-top-left-radius: 60px; border-bottom-right-radius: 60px;">
                    <source src="{{ asset('video/bg-video1.mp4') }}" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
            </div>
        </div>
    </div>
</section>
@endif
