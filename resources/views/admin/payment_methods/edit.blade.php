@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <h3 class="fw-bold mb-4">{{ __('messages.edit_payment_method') }}</h3>

    <div class="row justify-content-center">
        <div class="card border-0 shadow-sm rounded-4 col-md-8">
            <div class="card-body p-4">
                <form action="{{ route('admin.payment_methods.update', $paymentMethod->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- Payment Name -->
                    <div class="mb-3">
                        <label class="form-label">{{ __('messages.payment_name') }}</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $paymentMethod->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Account Name -->
                    <div class="mb-3">
                        <label class="form-label">{{ __('messages.account_name') }}</label>
                        <input type="text" name="account_name" class="form-control @error('account_name') is-invalid @enderror" value="{{ old('account_name', $paymentMethod->account_name) }}" required>
                        @error('account_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Account Number / Phone -->
                    <div class="mb-3">
                        <label class="form-label">{{ __('messages.account_number_phone') }}</label>
                        <input type="text" name="account_number" class="form-control @error('account_number') is-invalid @enderror" value="{{ old('account_number', $paymentMethod->account_number) }}" required>
                        @error('account_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- QR Code Image -->
                    <div class="mb-3">
                        <label class="form-label">{{ __('messages.qr_code_image') }}</label>
                        @if($paymentMethod->qr_image)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $paymentMethod->qr_image) }}" alt="QR" width="80" class="rounded shadow-sm">
                            </div>
                        @endif
                        <input type="file" name="qr_image" class="form-control @error('qr_image') is-invalid @enderror">
                        @error('qr_image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Is Active Checkbox -->
                    <div class="mb-3 form-check">
                        <input type="checkbox" name="is_active" class="form-check-input" id="isActive" value="1" {{ old('is_active', $paymentMethod->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label" for="isActive">{{ __('messages.is_active') }}</label>
                    </div>

                    <!-- Buttons -->
                    <button type="submit" class="btn btn-primary px-4">{{ __('messages.update_payment_method') }}</button>
                    <a href="{{ route('admin.payment_methods.index') }}" class="btn btn-secondary">{{ __('messages.cancel') }}</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
