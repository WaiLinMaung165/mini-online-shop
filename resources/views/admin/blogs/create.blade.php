@extends('layouts.admin')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0 fw-bold">{{ __('messages.create_blog_post') }}</h4>
        <a href="{{ route('admin.blogs.index') }}" class="btn btn-outline-secondary btn-sm">
            {{ __('messages.back') }}
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.blogs.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">{{ __('messages.title') }} <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                        value="{{ old('title') }}" required>
                    @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">{{ __('messages.cover_thumbnail_image') }}</label>
                        <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">
                        @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">{{ __('messages.video_mp4_max_50mb') }}</label>
                        <input type="file" name="video" class="form-control @error('video') is-invalid @enderror" accept="video/mp4">
                        @error('video') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">{{ __('messages.excerpt_short_summary') }}</label>
                    <textarea name="excerpt" rows="2" class="form-control @error('excerpt') is-invalid @enderror">{{ old('excerpt') }}</textarea>
                    @error('excerpt') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">{{ __('messages.content') }} <span class="text-danger">*</span></label>
                    <textarea name="content" rows="7" class="form-control @error('content') is-invalid @enderror" required>{{ old('content') }}</textarea>
                    @error('content') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="row align-items-center">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">{{ __('messages.publish_datetime_hint') }}</label>
                        <input type="datetime-local" name="published_at"
                            class="form-control @error('published_at') is-invalid @enderror"
                            value="{{ old('published_at') }}">
                        @error('published_at') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <div class="form-check form-switch mt-4">
                            <input class="form-check-input" type="checkbox" name="is_published" id="is_published" value="1"
                                {{ old('is_published', true) ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="is_published">{{ __('messages.publish_active') }}</label>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-warning fw-semibold px-4">{{ __('messages.save_blog') }}</button>
            </form>
        </div>
    </div>
</div>
@endsection
