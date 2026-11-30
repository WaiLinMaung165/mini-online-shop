@extends('layouts.admin')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0 fw-bold">{{ __('messages.edit_blog_post') }}</h4>
        <a href="{{ route('admin.blogs.index') }}" class="btn btn-outline-secondary btn-sm">
            {{ __('messages.back') }}
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.blogs.update', $blog) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold">{{ __('messages.title') }} <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                        value="{{ old('title', $blog->title) }}" required>
                    @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">{{ __('messages.cover_thumbnail_image') }}</label>
                        <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">
                        @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        @if ($blog->image)
                            <img src="{{ asset('storage/' . $blog->image) }}" class="mt-2 rounded" style="height: 80px;" alt="{{ $blog->title }}">
                        @endif
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">{{ __('messages.video_mp4_max_50mb') }}</label>
                        <input type="file" name="video" class="form-control @error('video') is-invalid @enderror" accept="video/mp4">
                        @error('video') <div class="invalid-feedback">{{ $message }}</div> @enderror

                        @if ($blog->video_path)
                            <div class="mt-2">
                                <video width="240" controls preload="metadata" class="rounded">
                                    <source src="{{ asset('storage/' . $blog->video_path) }}" type="video/mp4">
                                </video>
                                <div class="form-check mt-1">
                                    <input class="form-check-input" type="checkbox" name="remove_video" id="remove_video" value="1">
                                    <label class="form-check-label text-danger small" for="remove_video">
                                        {{ __('messages.remove_current_video') }}
                                    </label>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">{{ __('messages.excerpt') }}</label>
                    <textarea name="excerpt" rows="2" class="form-control @error('excerpt') is-invalid @enderror">{{ old('excerpt', $blog->excerpt) }}</textarea>
                    @error('excerpt') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">{{ __('messages.content') }} <span class="text-danger">*</span></label>
                    <textarea name="content" rows="7" class="form-control @error('content') is-invalid @enderror" required>{{ old('content', $blog->content) }}</textarea>
                    @error('content') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="row align-items-center">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">{{ __('messages.publish_datetime') }}</label>
                        <input type="datetime-local" name="published_at"
                            class="form-control @error('published_at') is-invalid @enderror"
                            value="{{ old('published_at', $blog->published_at ? $blog->published_at->format('Y-m-d\TH:i') : '') }}">
                        @error('published_at') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <div class="form-check form-switch mt-4">
                            <input class="form-check-input" type="checkbox" name="is_published" id="is_published" value="1"
                                {{ old('is_published', $blog->is_published) ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="is_published">{{ __('messages.publish_active') }}</label>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-warning fw-semibold px-4">{{ __('messages.update_blog') }}</button>
            </form>
        </div>
    </div>
</div>
@endsection
