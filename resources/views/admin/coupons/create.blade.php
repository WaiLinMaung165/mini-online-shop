@extends('layouts.admin')
@section('title', __('messages.create_coupon_title'))

@section('content')
    <div class="container-fluid py-4">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <!-- Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="fw-bold text-dark mb-0">
                        <i class="fa-solid fa-gift me-2 text-primary"></i> {{ __('messages.create_new_coupon') }}
                    </h2>
                    <a href="{{ route('admin.coupons.index') }}" class="btn btn-outline-secondary rounded-pill px-3">
                        <i class="fa-solid fa-arrow-left me-1"></i> {{ __('messages.back') }}
                    </a>
                </div>

                <!-- Form Card -->
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                    <form action="{{ route('admin.coupons.store') }}" method="POST">
                        @csrf

                        <!-- Coupon Code -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">{{ __('messages.coupon_code') }}</label>
                            <input type="text" name="code" value="{{ old('code') }}" class="form-control @error('code') is-invalid @enderror" placeholder="{{ __('messages.coupon_code_placeholder') }}" required>
                            @error('code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Discount Type -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">{{ __('messages.discount_type') }}</label>
                            <select name="type" class="form-select">
                                <option value="percent" {{ old('type') == 'percent' ? 'selected' : '' }}>{{ __('messages.percentage') }}</option>
                                <option value="fixed" {{ old('type') == 'fixed' ? 'selected' : '' }}>{{ __('messages.fixed_amount') }}</option>
                            </select>
                        </div>

                        <!-- Value -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">{{ __('messages.value_label') }}</label>
                            <input type="number" step="0.01" name="value" value="{{ old('value') }}" class="form-control @error('value') is-invalid @enderror" placeholder="{{ __('messages.value_placeholder') }}" required>
                            @error('value')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Minimum Spend -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">{{ __('messages.min_spend_optional') }}</label>
                            <input type="number" step="0.01" name="min_spend" value="{{ old('min_spend') }}" class="form-control" placeholder="{{ __('messages.min_spend_placeholder') }}">
                        </div>

                        <!-- Expiry Date -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold">{{ __('messages.expiry_date_optional') }}</label>
                            <input type="datetime-local" name="expires_at" value="{{ old('expires_at') }}" class="form-control">
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.coupons.index') }}" class="btn btn-light px-4 rounded-pill">{{ __('messages.cancel') }}</a>
                            <button type="submit" class="btn btn-primary px-4 rounded-pill shadow-sm">
                                <i class="fa-solid fa-save me-1"></i> {{ __('messages.save_coupon') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
