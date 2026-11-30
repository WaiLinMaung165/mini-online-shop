@extends('layouts.admin')

@section('content')
<div class="container-fluid py-2">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0 fw-bold text-dark">{{ __('messages.blogs') }}</h4>
        <a href="{{ route('admin.blogs.create') }}" class="btn btn-warning fw-semibold text-dark">
            <i class="fa-solid fa-plus me-1"></i> {{ __('messages.create_new_blog') }}
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-success">
                    <tr>
                        {{-- <th>#</th> --}}
                        <th>{{ __('messages.media') }}</th>
                        <th>{{ __('messages.title') }}</th>
                        <th>{{ __('messages.status') }}</th>
                        <th>{{ __('messages.publish_time') }}</th>
                        <th class="text-end">{{ __('messages.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($blogs as $blog)
                        <tr>
                            {{-- <td>{{ $blogs->firstItem() + $loop->index }}</td> --}}
                            <td style="width: 110px;">
                                @if ($blog->image)
                                    <img src="{{ asset('storage/' . $blog->image) }}" class="rounded"
                                        style="width: 80px; height: 50px; object-fit: cover;" alt="{{ $blog->title }}">
                                @elseif ($blog->video_path)
                                    <span class="badge bg-info text-dark">
                                        <i class="fa-solid fa-video me-1"></i>{{ __('messages.mp4_video') }}
                                    </span>
                                @else
                                    <span class="text-muted small">{{ __('messages.no_media') }}</span>
                                @endif
                            </td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $blog->title }}</div>
                                <small class="text-muted">{{ Str::limit($blog->excerpt, 60) }}</small>
                            </td>
                            <td>
                                @if (!$blog->is_published)
                                    <span class="badge bg-secondary">{{ __('messages.draft') }}</span>
                                @elseif ($blog->published_at && $blog->published_at->isFuture())
                                    <span class="badge bg-warning text-dark">{{ __('messages.scheduled') }}</span>
                                @else
                                    <span class="badge bg-success">{{ __('messages.published') }}</span>
                                @endif
                            </td>
                            <td>{{ $blog->published_at ? $blog->published_at->format('d M Y, h:i A') : '-' }}</td>
                            <td class="text-end">
                                <a href="{{ route('admin.blogs.edit', $blog) }}" class="btn btn-sm btn-outline-primary"
                                    title="{{ __('messages.edit') }}">
                                    <i class="fa-solid fa-pen"></i>
                                </a>
                                <button type="button"
                                    class="btn btn-sm btn-outline-danger delete-btn"
                                    data-bs-toggle="modal"
                                    data-bs-target="#deleteModal"
                                    data-url="{{ route('admin.blogs.destroy', $blog) }}"
                                    title="{{ __('messages.delete') }}">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">{{ __('messages.no_blogs_found') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $blogs->links() }}
    </div>
</div>
@endsection
