@extends('layouts.shop')

@section('content')
<div class="container py-5 mt-5">
    <div class="text-center mb-5">
        <span class="text-warning text-uppercase small fw-semibold">{{ __('messages.ruiz_journal') }}</span>
        <h2 class="fw-bold text-dark">{{ __('messages.blog') }}</h2>
    </div>

    <div class="row g-4">
        @forelse ($blogs as $blog)
            <div class="col-md-4">
                <div class="card bg-dark text-white border-secondary border-opacity-25 h-100 shadow-sm">
                    <div class="position-relative">
                        @if ($blog->image)
                            <img src="{{ asset('storage/' . $blog->image) }}" class="card-img-top"
                                style="height: 220px; object-fit: cover;" alt="{{ $blog->title }}">
                        @elseif ($blog->video_path)
                            <video class="w-100" style="height: 220px; object-fit: cover;" muted preload="metadata">
                                <source src="{{ asset('storage/' . $blog->video_path) }}" type="video/mp4">
                            </video>
                        @else
                            <div class="bg-secondary bg-opacity-25 d-flex align-items-center justify-content-center" style="height: 220px;">
                                <i class="fa-regular fa-clock fa-3x text-warning opacity-50"></i>
                            </div>
                        @endif

                        @if ($blog->video_path)
                            <span class="badge bg-warning text-dark position-absolute top-0 end-0 m-2">
                                <i class="fa-solid fa-play me-1"></i> {{ __('messages.video') }}
                            </span>
                        @endif
                    </div>

                    <div class="card-body d-flex flex-column">
                        <small class="text-secondary mb-1">
                            <i class="fa-regular fa-calendar me-1 text-warning"></i>
                            {{ optional($blog->published_at)->format('d M Y') }}
                        </small>
                        <h5 class="fw-bold">{{ $blog->title }}</h5>
                        <p class="text-light opacity-75 small flex-grow-1">
                            {{ $blog->excerpt ?: Str::limit(strip_tags($blog->content), 120) }}
                        </p>
                        <a href="{{ route('blogs.show', $blog->slug) }}" class="btn btn-outline-warning btn-sm mt-2 align-self-start">
                            {{ __('messages.read_more') }}
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center text-secondary py-5">{{ __('messages.no_blogs_found') }}</div>
        @endforelse
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $blogs->links() }}
    </div>
</div>
@endsection
