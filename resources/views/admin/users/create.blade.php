@extends('layouts.admin')

@section('title', __('messages.add_new_user_title'))

@section('content')
    <div class="container-fluid px-4 py-3">

        <div class="mb-4 text-center">
            <h4 class="fw-bold text-dark mb-1">{{ __('messages.add_new_user') }}</h4>
            <p class="text-muted small mb-0">{{ __('messages.add_new_user_subtitle') }}</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <form action="{{ route('admin.users.store') }}" method="POST">
                            @csrf

                            <!-- Name Field -->
                            <div class="mb-3">
                                <label for="name" class="form-label fw-semibold text-secondary small">{{ __('messages.name') }} <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror"
                                    id="name" name="name" value="{{ old('name') }}" placeholder="{{ __('messages.name_placeholder') }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Email Field -->
                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold text-secondary small">{{ __('messages.email_address') }} <span class="text-danger">*</span></label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror"
                                    id="email" name="email" value="{{ old('email') }}" placeholder="{{ __('messages.email_placeholder') }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Password Field -->
                            <div class="mb-3">
                                <label for="password" class="form-label fw-semibold text-secondary small">{{ __('messages.password') }} <span class="text-danger">*</span></label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror"
                                    id="password" name="password" placeholder="{{ __('messages.password_min_placeholder') }}" required>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Confirm Password Field -->
                            <div class="mb-3">
                                <label for="password_confirmation" class="form-label fw-semibold text-secondary small">{{ __('messages.confirm_password') }} <span class="text-danger">*</span></label>
                                <input type="password" class="form-control"
                                    id="password_confirmation" name="password_confirmation" placeholder="{{ __('messages.confirm_password_placeholder') }}" required>
                            </div>

                            <!-- Role Select Box -->
                            <div class="mb-4">
                                <label for="role" class="form-label fw-semibold text-secondary small">{{ __('messages.assign_role') }} <span class="text-danger">*</span></label>
                                <select name="role" id="role" class="form-select @error('role') is-invalid @enderror" required>
                                    <option value="" disabled selected>{{ __('messages.choose_role') }}</option>
                                    @foreach($roles as $role)
                                        <option value="{{ $role->name }}" {{ old('role') == $role->name ? 'selected' : '' }}>
                                            {{ ucfirst($role->name) }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('role')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Action Buttons -->
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('admin.users.index') }}" class="btn btn-light px-4 py-2">{{ __('messages.cancel') }}</a>
                                <button type="submit" class="btn btn-warning fw-semibold text-dark px-4 py-2">
                                    <i class="fa-solid fa-save me-1"></i> {{ __('messages.save_user') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
