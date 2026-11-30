@if (request()->routeIs('shop.index'))
    <div id="about-section" class="container py-5" style="font-family: 'Domine', serif; margin-top: 60px; scroll-margin-top: 90px;">

        <!-- Hero / Story Section -->
        <div class="row align-items-center g-4 mb-5 bg-light p-4 p-lg-5 rounded-4 shadow-sm border-0">
            <div class="col-lg-7">
                <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-semibold mb-3" style="font-size: 11px;">
                    {{ __('messages.about_badge') }}
                </span>
                <h1 class="fw-bold text-dark mb-3" style="font-family: 'Crimson Text', serif;">
                    {{ __('messages.about_heading') }}
                </h1>
                <p class="text-muted mb-3" style="font-family: 'Albert Sans', sans-serif; line-height: 1.75;">
                    {{ __('messages.about_desc_1') }}
                </p>
                <p class="text-muted mb-0" style="font-family: 'Albert Sans', sans-serif; line-height: 1.75;">
                    {{ __('messages.about_desc_2') }}
                </p>
            </div>

            <div class="col-lg-5">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="p-4 rounded-4 bg-light border text-center h-100">
                            <h3 class="fw-bold text-dark mb-1">5+</h3>
                            <p class="text-muted small mb-0">{{ __('messages.years_experience') }}</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-4 rounded-4 bg-light border text-center h-100">
                            <h3 class="fw-bold text-warning mb-1">100+</h3>
                            <p class="text-muted small mb-0">{{ __('messages.curated_models') }}</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-4 rounded-4 bg-light border text-center h-100">
                            <h3 class="fw-bold text-success mb-1">2K+</h3>
                            <p class="text-muted small mb-0">{{ __('messages.happy_collectors') }}</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-4 rounded-4 bg-light border text-center h-100">
                            <h3 class="fw-bold text-primary mb-1">100%</h3>
                            <p class="text-muted small mb-0">{{ __('messages.quality_assured') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Why Choose Us -->
        <div class="text-center mb-4">
            <h3 class="fw-bold text-dark mb-1" style="font-family: 'Crimson Text', serif;">
                {{ __('messages.why_choose_ruiz') }}
            </h3>
            <p class="text-muted small mb-0">{{ __('messages.why_choose_subtitle') }}</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 h-100 bg-white">
                    <div class="text-warning fs-3 mb-3">
                        <i class="fa-solid fa-shield-check"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-2">{{ __('messages.feature_authenticity_title') }}</h5>
                    <p class="text-muted small mb-0" style="font-family: 'Albert Sans', sans-serif; line-height: 1.7;">
                        {{ __('messages.feature_authenticity_desc') }}
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 h-100 bg-white">
                    <div class="text-success fs-3 mb-3">
                        <i class="fa-solid fa-headset"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-2">{{ __('messages.feature_support_title') }}</h5>
                    <p class="text-muted small mb-0" style="font-family: 'Albert Sans', sans-serif; line-height: 1.7;">
                        {{ __('messages.feature_support_desc') }}
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 h-100 bg-white">
                    <div class="text-primary fs-3 mb-3">
                        <i class="fa-solid fa-lock"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-2">{{ __('messages.feature_secure_title') }}</h5>
                    <p class="text-muted small mb-0" style="font-family: 'Albert Sans', sans-serif; line-height: 1.7;">
                        {{ __('messages.feature_secure_desc') }}
                    </p>
                </div>
            </div>
        </div>

    </div>
@endif
