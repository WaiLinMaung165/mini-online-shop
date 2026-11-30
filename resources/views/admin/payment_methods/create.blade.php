@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <h3 class="fw-bold mb-4">{{ __('messages.add_payment_method') }}</h3>

    <div class="row justify-content-center">
        <div class="card border-0 shadow-sm rounded-4 col-md-8">
            <div class="card-body p-4">
                <form action="{{ route('admin.payment_methods.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Payment Name -->
                    <div class="mb-3">
                        <label class="form-label">{{ __('messages.payment_name_label') }}</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Account Name -->
                    <div class="mb-3">
                        <label class="form-label">{{ __('messages.account_name') }}</label>
                        <input type="text" name="account_name" class="form-control @error('account_name') is-invalid @enderror" value="{{ old('account_name') }}" required>
                        @error('account_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Account Number / Phone -->
                    <div class="mb-3">
                        <label class="form-label">{{ __('messages.account_number_phone') }}</label>
                        <input type="text" name="account_number" class="form-control @error('account_number') is-invalid @enderror" value="{{ old('account_number') }}" required>
                        @error('account_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- QR Code Image -->
                    <div class="mb-3">
                        <label class="form-label">{{ __('messages.qr_code_image_optional') }}</label>
                        <input type="file" name="qr_image" class="form-control @error('qr_image') is-invalid @enderror">
                        @error('qr_image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Is Active Checkbox -->
                    <div class="mb-3 form-check">
                        <input type="checkbox" name="is_active" class="form-check-input" id="isActive" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                        <label class="form-check-label" for="isActive">{{ __('messages.is_active') }}</label>
                    </div>

                    <!-- Buttons -->
                    <button type="submit" class="btn btn-success px-4">{{ __('messages.save_payment_method') }}</button>
                    <a href="{{ route('admin.payment_methods.index') }}" class="btn btn-secondary">{{ __('messages.cancel') }}</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
