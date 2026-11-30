@if (request()->routeIs('shop.index'))
@php
    $blogs = $blogs ?? \App\Models\Blog::published()->latest('published_at')->take(3)->get();
@endphp

<section id="blog-section" class="py-5 bg-black text-white">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <span class="text-warning text-uppercase small fw-semibold">{{ __('messages.watch_journal') }}</span>
                <h2 class="fw-bold mb-0">{{ __('messages.blog') }}</h2>
            </div>
            <a href="{{ route('blogs.index') }}" class="btn btn-outline-warning btn-sm rounded-pill px-3">
                {{ __('messages.view_all') }} <i class="fa-solid fa-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-4">
            @forelse ($blogs as $blog)
                <div class="col-md-4">
                    <div class="card bg-dark text-white border-secondary border-opacity-25 h-100 shadow-sm">
                        <div class="position-relative">
                            @if ($blog->image)
                                <img src="{{ asset('storage/' . $blog->image) }}" class="card-img-top"
                                    style="height: 210px; object-fit: cover;" alt="{{ $blog->title }}">
                            @elseif ($blog->video_path)
                                <video class="w-100" style="height: 210px; object-fit: cover;" muted preload="metadata">
                                    <source src="{{ asset('storage/' . $blog->video_path) }}" type="video/mp4">
                                </video>
                            @else
                                <div class="bg-secondary bg-opacity-25 d-flex align-items-center justify-content-center" style="height: 210px;">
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
                            <h5 class="card-title fw-bold">{{ $blog->title }}</h5>
                            <p class="card-text text-light opacity-75 small flex-grow-1">
                                {{ $blog->excerpt ?: Str::limit(strip_tags($blog->content), 110) }}
                            </p>
                            <a href="{{ route('blogs.show', $blog->slug) }}"
                                class="text-warning text-decoration-none fw-semibold small mt-2">
                                {{ __('messages.read_more') }} <i class="fa-solid fa-angle-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-secondary py-4">
                    {{ __('messages.no_blog_posts_available') }}
                </div>
            @endforelse
        </div>
    </div>
</section>
@endif
