@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4 py-3">

    <!-- Header & Back Button -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold text-dark mb-0">{{ __('messages.edit_product') }}: {{ $product->name }}</h4>
        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary btn-sm fw-semibold px-3 py-2">
            <i class="fa-solid fa-arrow-left me-1"></i> {{ __('messages.back_to_list') }}
        </a>
    </div>

    <!-- Validation Error Messages -->
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm py-2" role="alert">
            <i class="fa-solid fa-triangle-exclamation me-2"></i>{{ __('messages.fix_errors') }}
            <ul class="mb-0 mt-1 small">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Form Card -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    <!-- Image Preview Area -->
                    <div class="col-md-12 mb-3 text-center">
                        @if($product->image)
                            <img id="imagePreview" src="{{ asset('storage/' . $product->image) }}" alt="Preview" class="rounded shadow-sm border p-1 bg-white mx-auto" style="width: 300px; height: 300px; object-fit: cover;">
                        @else
                            <img id="imagePreview" src="#" alt="Preview" class="rounded shadow-sm d-none border p-1 bg-white mx-auto" style="width: 300px; height: 300px; object-fit: cover;">
                        @endif
                    </div>

                    <!-- Row 1: Product Name & Product Image -->
                    <div class="col-md-6 mb-3">
                        <label for="name" class="form-label fw-semibold text-secondary">{{ __('messages.product_name') }} <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $product->name) }}" placeholder="{{ __('messages.product_name_placeholder') }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="image" class="form-label fw-semibold text-secondary">{{ __('messages.product_image') }}</label>
                        <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image" accept="image/*" onchange="previewImage(event)">
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Row 2: Category & Gender -->
                    <div class="col-md-6 mb-3">
                        <label for="category_id" class="form-label fw-semibold text-secondary">{{ __('messages.category') }} <span class="text-danger">*</span></label>
                        <select class="form-select @error('category_id') is-invalid @enderror" id="category_id" name="category_id" required>
                            <option value="" disabled>{{ __('messages.select_category') }}</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="gender" class="form-label fw-semibold text-secondary">{{ __('messages.gender') }} <span class="text-danger">*</span></label>
                        <select class="form-select @error('gender') is-invalid @enderror" id="gender" name="gender" required>
                            <option value="" disabled>{{ __('messages.select_gender') }}</option>
                            <option value="unisex" {{ old('gender', $product->gender) == 'unisex' ? 'selected' : '' }}>{{ __('messages.unisex') }}</option>
                            <option value="men" {{ old('gender', $product->gender) == 'men' ? 'selected' : '' }}>{{ __('messages.men') }}</option>
                            <option value="women" {{ old('gender', $product->gender) == 'women' ? 'selected' : '' }}>{{ __('messages.women') }}</option>
                        </select>
                        @error('gender')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Row 3: Price & Stock Quantity -->
                    <div class="col-md-6 mb-3">
                        <label for="price" class="form-label fw-semibold text-secondary">{{ __('messages.price') }} ($) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" class="form-control @error('price') is-invalid @enderror" id="price" name="price" value="{{ old('price', $product->price) }}" placeholder="0.00" required>
                        @error('price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="stock_quantity" class="form-label fw-semibold text-secondary">{{ __('messages.stock_quantity') }} <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('stock_quantity') is-invalid @enderror" id="stock_quantity" name="stock_quantity" value="{{ old('stock_quantity', optional($product->inventory)->stock_quantity) }}" placeholder="0" required>
                        @error('stock_quantity')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Row 4: Description -->
                    <div class="col-md-12 mb-4">
                        <label for="description" class="form-label fw-semibold text-secondary">{{ __('messages.description') }}</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4" placeholder="{{ __('messages.product_desc_placeholder') }}">{{ old('description', $product->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Submit Buttons -->
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.products.index') }}" class="btn btn-light px-4">{{ __('messages.cancel') }}</a>
                    <button type="submit" class="btn btn-warning fw-semibold px-4">
                        <i class="fa-solid fa-save me-1"></i> {{ __('messages.update_product') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function previewImage(event){
        const reader = new FileReader();
        const imagePreview = document.getElementById('imagePreview');

        reader.onload = function(){
            imagePreview.src = reader.result;
            imagePreview.classList.remove('d-none');
        }
        if(event.target.files[0]){
            reader.readAsDataURL(event.target.files[0]);
        }
    }
</script>
@endsection
