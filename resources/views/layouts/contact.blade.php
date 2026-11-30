@if (request()->routeIs('shop.index'))
    <div id="contact-section" class="container py-5" style="font-family: 'Domine', serif; margin-top: 60px; scroll-margin-top: 90px;">

        <div class="text-center mb-4">
            <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-semibold mb-2" style="font-size: 11px;">
                {{ __('messages.contact_badge') }}
            </span>
            <h3 class="fw-bold text-dark mb-1" style="font-family: 'Crimson Text', serif;">
                {{ __('messages.contact_us') }}
            </h3>
            <p class="text-muted small mb-0">{{ __('messages.contact_subtitle') }}</p>
        </div>

        <div class="row g-4 bg-white p-4 p-lg-5 rounded-4 shadow-sm border-0">
            <!-- Contact Info -->
            <div class="col-lg-5">
                <div class="p-4 rounded-4 bg-light border h-100" style="font-family: 'Albert Sans', sans-serif;">
                    <h5 class="fw-bold text-dark mb-4" style="font-family: 'Crimson Text', serif;">
                        {{ __('messages.get_in_touch') }}
                    </h5>

                    <div class="d-flex align-items-start mb-4">
                        <div class="text-warning fs-5 me-3 mt-1">
                            <i class="fa-solid fa-clock"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark mb-1 small text-uppercase">{{ __('messages.store_hours') }}</h6>
                            <p class="text-muted small mb-0">Mon – Sat: 9:00 AM – 7:00 PM</p>
                            {{-- <p class="text-muted small mb-0">Sunday: Closed</p> --}}
                        </div>
                    </div>

                    <div class="d-flex align-items-start mb-4">
                        <div class="text-warning fs-5 me-3 mt-1">
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark mb-1 small text-uppercase">{{ __('messages.email_address') }}</h6>
                            <p class="text-muted small mb-0">support@ruizwatches.com</p>
                        </div>
                    </div>

                    <div class="d-flex align-items-start">
                        <div class="text-warning fs-5 me-3 mt-1">
                            <i class="fa-solid fa-phone"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark mb-1 small text-uppercase">{{ __('messages.phone') }}</h6>
                            <p class="text-muted small mb-0">+959 796 758 201</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="col-lg-7">
                <form action="{{ route('contact.store') }}" method="POST" style="font-family: 'Albert Sans', sans-serif;">
                    @csrf

                    <div class="mb-3">
                        <label for="contact_name" class="form-label small fw-semibold text-dark">
                            {{ __('messages.full_name') }} <span class="text-danger">*</span>
                        </label>
                        <input type="text" id="contact_name" name="name"
                            class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name') }}" placeholder="{{ __('messages.enter_name') }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="contact_email" class="form-label small fw-semibold text-dark">
                            {{ __('messages.email_address') }} <span class="text-danger">*</span>
                        </label>
                        <input type="email" id="contact_email" name="email"
                            class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email') }}" placeholder="you@example.com" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="contact_message" class="form-label small fw-semibold text-dark">
                            {{ __('messages.message') }} <span class="text-danger">*</span>
                        </label>
                        <textarea id="contact_message" name="message" rows="4"
                            class="form-control @error('message') is-invalid @enderror"
                            placeholder="{{ __('messages.contact_message_placeholder') }}" required>{{ old('message') }}</textarea>
                        @error('message')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-dark px-5 py-2.5 text-uppercase fw-semibold custom-watch-btn"
                        style="font-family: 'Crimson Text', serif; letter-spacing: 1.5px;">
                        {{ __('messages.send_message') }}
                    </button>
                </form>
            </div>
        </div>

    </div>
@endif

@if (session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Success',
            text: "{{ session('success') }}",
            confirmButtonColor: '#111'
        });
    </script>
@endif
