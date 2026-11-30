@extends('layouts.shop')

@section('content')
<div class="container py-5 mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <a href="{{ route('blogs.index') }}" class="text-dark text-decoration-none small d-inline-block mb-3 fw-semibold">
                <i class="fa-solid fa-arrow-left me-1 text-warning"></i> {{ __('messages.back_to_blogs') }}
            </a>

            <h1 class="fw-bold mb-2 text-dark">{{ $blog->title }}</h1>
            <div class="text-muted small mb-4">
                <i class="fa-regular fa-calendar me-1 text-warning"></i>
                {{ optional($blog->published_at)->format('d M Y, h:i A') }}
            </div>

            @if ($blog->video_path)
                <div class="mb-4 rounded overflow-hidden shadow-sm bg-black d-flex justify-content-center">
                    <video class="w-100 mx-auto"
                        style="max-height: 440px; object-fit: contain;"
                        controls preload="metadata"
                        poster="{{ $blog->image ? asset('storage/' . $blog->image) : '' }}">
                        <source src="{{ asset('storage/' . $blog->video_path) }}" type="video/mp4">
                        {{ __('messages.video_not_supported') }}
                    </video>
                </div>
            @elseif ($blog->image)
                <img src="{{ asset('storage/' . $blog->image) }}"
                    class="img-fluid rounded mb-4 w-100 shadow-sm"
                    style="max-height: 440px; object-fit: cover;"
                    alt="{{ $blog->title }}">
            @endif

            <div class="fs-6 lh-lg text-dark" style="white-space: pre-line;">
                {{ $blog->content }}
            </div>
        </div>
    </div>
</div>
@endsection
