@extends('layouts.admin')

@section('content')
    <div class="container-fluid px-4 py-3">
        <!-- Header & Add Category Button -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold text-dark mb-0">{{ __('messages.categories_management') }}</h4>
            @can('categories.create')
                <a href="{{ route('admin.categories.create') }}" class="btn btn-warning btn-sm fw-semibold px-3 py-2">
                    <i class="fa-solid fa-plus-circle me-1"></i>{{ __('messages.add_category') }}
                </a>
            @endcan
        </div>

        <!-- Success Alert Message -->
        {{-- @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm py-2" role="alert">
                <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- Fail Alert Message --}}
        {{-- @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm py-2" role="alert">
                <i class="fa-solid fa-triangle-exclamation me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif  --}}

        <!-- Categories Table Card -->
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light text-secondary fw-semibold">
                            <tr>
                                <th class="py-3 ps-4">{{ __('messages.category_name') }}</th>
                                <th class="py-3">{{ __('messages.url_slug') }}</th>
                                <th class="py-3">{{ __('messages.description') }}</th>
                                <th class="py-3">{{ __('messages.created_at') }}</th>
                                <th class="py-3 text-end pe-4">{{ __('messages.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($categories as $category)
                                <tr>
                                    <!-- Category Name -->
                                    <td class="ps-4 fw-bold text-dark">
                                        {{ $category->name }}
                                    </td>

                                    <!-- URL Slug -->
                                    <td>
                                        <code class="text-primary bg-light px-2 py-1 rounded">{{ $category->slug }}</code>
                                    </td>

                                    <!-- Description -->
                                    <td class="text-muted text-truncate" style="max-width: 250px;">
                                        {{ Str::limit($category->description, 35) ?? '-' }}
                                    </td>

                                    <!-- Created At -->
                                    <td class="text-muted small">
                                        {{ $category->created_at->format('M d, Y') }}
                                    </td>

                                    <!-- Action Icons (View, Edit, Delete) -->
                                    <td class="text-end pe-4">
                                        <div class="d-flex justify-content-end gap-2">
                                            <!-- View Detail Icon -->
                                            <a href="{{ route('admin.categories.show', $category) }}"
                                                class="btn btn-sm btn-outline-info" title="{{ __('messages.view_details') }}">
                                                <i class="fa-solid fa-eye"></i>
                                            </a>

                                            <!-- Edit Icon -->
                                            @can('categories.edit')
                                                <a href="{{ route('admin.categories.edit', $category) }}"
                                                    class="btn btn-sm btn-outline-warning" title="{{ __('messages.edit_category') }}">
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </a>
                                            @endcan

                                            <!-- Delete Form & Icon -->
                                            @can('categories.delete')
                                                <button type="button"
                                                    class="btn btn-sm btn-outline-danger px-2 py-1 delete-btn"
                                                    data-url="{{ route('admin.categories.destroy', $category) }}"
                                                    data-bs-toggle="modal" data-bs-target="#deleteModal" title="{{ __('messages.delete') }}">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        <i class="fa-solid fa-folder-open fa-3x mb-3 text-secondary opacity-50"></i>
                                        <p class="mb-1">{{ __('messages.no_categories_found') }}</p>
                                        <a href="{{ route('admin.categories.create') }}"
                                            class="btn btn-sm btn-warning mt-2">{{ __('messages.create_first_category') }}</a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pagination Footer -->
            @if ($categories->hasPages())
                <div class="card-footer bg-white py-3">
                    {{ $categories->appends(request()->query())->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>

    </div>
@endsection
