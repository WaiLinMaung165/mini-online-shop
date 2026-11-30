@extends('layouts.admin')

@section('title', __('messages.edit_user_title'))

@section('content')
    <div class="container-fluid px-4 py-3">

        <div class="mb-4 text-center">
            <h4 class="fw-bold text-dark mb-1">{{ __('messages.edit_user') }}</h4>
            <p class="text-muted small mb-0">{{ __('messages.edit_user_subtitle') }}</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <!-- Name -->
                            <div class="mb-3">
                                <label for="name" class="form-label fw-semibold text-secondary small">{{ __('messages.name') }} <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold text-secondary small">{{ __('messages.email_address') }} <span class="text-danger">*</span></label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Password (Optional) -->
                            <div class="mb-3">
                                <label for="password" class="form-label fw-semibold text-secondary small">{{ __('messages.password') }} <span class="text-muted small">{{ __('messages.password_leave_blank') }}</span></label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password">
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Role Select Box -->
                            <div class="mb-4">
                                <label for="role" class="form-label fw-semibold text-secondary small">{{ __('messages.assign_role') }} <span class="text-danger">*</span></label>
                                <select name="role" id="role" class="form-select @error('role') is-invalid @enderror" required>
                                    <option value="" disabled>{{ __('messages.choose_role') }}</option>
                                    @foreach($roles as $role)
                                        <option value="{{ $role->name }}" {{ $user->hasRole($role->name) || old('role') == $role->name ? 'selected' : '' }}>
                                            {{ ucfirst($role->name) }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('role')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Buttons -->
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('admin.users.index') }}" class="btn btn-light px-4 py-2">{{ __('messages.cancel') }}</a>
                                <button type="submit" class="btn btn-primary fw-semibold px-4 py-2">
                                    <i class="fa-solid fa-sync me-1"></i> {{ __('messages.update_user') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
