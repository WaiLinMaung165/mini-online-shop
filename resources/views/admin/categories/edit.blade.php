@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4 py-3">

    <!-- Header & Back Button -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold text-dark mb-0">{{ __('messages.edit_category') }}</h4>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary btn-sm fw-semibold px-3 py-2">
            <i class="fa-solid fa-arrow-left me-1"></i> {{ __('messages.back_to_list') }}
        </a>
    </div>

    <!-- Validation Error Messages -->
    {{-- @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm py-2" role="alert">
            <i class="fa-solid fa-triangle-exclamation me-2"></i>{{ __('messages.fix_errors') }}
            <ul class="mb-0 mt-1 small">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif --}}

    <!-- Form Card -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('admin.categories.update', $category) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Category Name -->
                <div class="mb-3">
                    <label for="name" class="form-label fw-semibold text-secondary">{{ __('messages.category_name') }} <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $category->name) }}" placeholder="{{ __('messages.category_name_placeholder') }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Description -->
                <div class="mb-4">
                    <label for="description" class="form-label fw-semibold text-secondary">{{ __('messages.description') }}</label>
                    <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4" placeholder="{{ __('messages.description_placeholder') }}">{{ old('description', $category->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Submit Buttons -->
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-light px-4">{{ __('messages.cancel') }}</a>
                    <button type="submit" class="btn btn-warning fw-semibold px-4">
                        <i class="fa-solid fa-save me-1"></i> {{ __('messages.update_category') }}
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
