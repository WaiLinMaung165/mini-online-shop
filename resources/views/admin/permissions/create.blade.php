@extends('layouts.admin')

@section('title', __('messages.assign_permissions_title'))

@section('content')
    <div class="container-fluid px-4 py-3">

        <div class="mb-4 text-center">
            <h4 class="fw-bold text-dark mb-1">{{ __('messages.assign_permissions_to_role') }}</h4>
            <p class="text-muted small mb-0">{{ __('messages.assign_permissions_subtitle') }}</p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <!-- Form action: Select  -->
                        <form action="{{ route('admin.permissions.store') }}" method="POST" id="permissionForm">
                            @csrf

                            <!-- Select Role Dropdown -->
                            <div class="mb-4">
                                <label for="role_select" class="form-label fw-semibold text-secondary small">{{ __('messages.select_role') }} <span class="text-danger">*</span></label>
                                <select name="role_id" id="role_select" class="form-select @error('role_id') is-invalid @enderror" required>
                                    <option value="" disabled {{ !isset($selectedRole) ? 'selected' : '' }}>{{ __('messages.choose_role') }}</option>
                                    @foreach($roles as $role)
                                        @if($role->name !== 'admin')
                                            <option value="{{ $role->id }}" {{ (isset($selectedRole) && $selectedRole->id == $role->id) || old('role_id') == $role->id ? 'selected' : '' }}>
                                                {{ ucfirst($role->name) }}
                                            </option>
                                        @endif
                                    @endforeach
                                </select>
                                @error('role_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Module Cards with "Select All" Checkboxes -->
                            <div class="mb-4">
                                <label class="form-label fw-semibold text-secondary small mb-3">{{ __('messages.module_permissions') }}</label>

                                <div class="row g-3">

                                    <!-- 1. Category Module -->
                                    <div class="col-md-6">
                                        <div class="card border shadow-sm h-100">
                                            <div class="card-header bg-light py-2 d-flex justify-content-between align-items-center fw-bold text-dark">
                                                <span><i class="fa-solid fa-folder-open me-1 text-warning"></i> {{ __('messages.category_module') }}</span>
                                                <div class="form-check m-0">
                                                    <input class="form-check-input select-all-module" type="checkbox" id="selectAllCategory" data-target="category-perms">
                                                    <label class="form-check-label small text-muted fw-normal" for="selectAllCategory">{{ __('messages.select_all') }}</label>
                                                </div>
                                            </div>
                                            <div class="card-body">
                                                @foreach($permissions->filter(fn($p) => str_contains($p->name, 'category') || str_contains($p->name, 'categories')) as $permission)
                                                    <div class="form-check mb-2">
                                                        <input class="form-check-input category-perms permission-checkbox" type="checkbox" name="permissions[]"
                                                            value="{{ $permission->name }}" id="perm_{{ $permission->id }}"
                                                            {{ (isset($selectedRole) && $selectedRole->hasPermissionTo($permission->name)) || (is_array(old('permissions')) && in_array($permission->name, old('permissions'))) ? 'checked' : '' }}>
                                                        <label class="form-check-label small text-dark" for="perm_{{ $permission->id }}">
                                                            {{ $permission->name }}
                                                        </label>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>

                                    <!-- 2. Watch / Product Module -->
                                    <div class="col-md-6">
                                        <div class="card border shadow-sm h-100">
                                            <div class="card-header bg-light py-2 d-flex justify-content-between align-items-center fw-bold text-dark">
                                                <span><i class="fa-solid fa-clock me-1 text-primary"></i> {{ __('messages.watch_product_module') }}</span>
                                                <div class="form-check m-0">
                                                    <input class="form-check-input select-all-module" type="checkbox" id="selectAllProduct" data-target="product-perms">
                                                    <label class="form-check-label small text-muted fw-normal" for="selectAllProduct">{{ __('messages.select_all') }}</label>
                                                </div>
                                            </div>
                                            <div class="card-body">
                                                @foreach($permissions->filter(fn($p) => str_contains($p->name, 'product') || str_contains($p->name, 'watch')) as $permission)
                                                    <div class="form-check mb-2">
                                                        <input class="form-check-input product-perms permission-checkbox" type="checkbox" name="permissions[]"
                                                            value="{{ $permission->name }}" id="perm_{{ $permission->id }}"
                                                            {{ (isset($selectedRole) && $selectedRole->hasPermissionTo($permission->name)) || (is_array(old('permissions')) && in_array($permission->name, old('permissions'))) ? 'checked' : '' }}>
                                                        <label class="form-check-label small text-dark" for="perm_{{ $permission->id }}">
                                                            {{ $permission->name }}
                                                        </label>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>

                                    <!-- 3. Order Module -->
                                    <div class="col-md-6">
                                        <div class="card border shadow-sm h-100">
                                            <div class="card-header bg-light py-2 d-flex justify-content-between align-items-center fw-bold text-dark">
                                                <span><i class="fa-solid fa-bag-shopping me-1 text-success"></i> {{ __('messages.order_module') }}</span>
                                                <div class="form-check m-0">
                                                    <input class="form-check-input select-all-module" type="checkbox" id="selectAllOrder" data-target="order-perms">
                                                    <label class="form-check-label small text-muted fw-normal" for="selectAllOrder">{{ __('messages.select_all') }}</label>
                                                </div>
                                            </div>
                                            <div class="card-body">
                                                @foreach($permissions->filter(fn($p) => str_contains($p->name, 'order')) as $permission)
                                                    <div class="form-check mb-2">
                                                        <input class="form-check-input order-perms permission-checkbox" type="checkbox" name="permissions[]"
                                                            value="{{ $permission->name }}" id="perm_{{ $permission->id }}"
                                                            {{ (isset($selectedRole) && $selectedRole->hasPermissionTo($permission->name)) || (is_array(old('permissions')) && in_array($permission->name, old('permissions'))) ? 'checked' : '' }}>
                                                        <label class="form-check-label small text-dark" for="perm_{{ $permission->id }}">
                                                            {{ $permission->name }}
                                                        </label>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>

                                    <!-- 4. User Module -->
                                    <div class="col-md-6">
                                        <div class="card border shadow-sm h-100">
                                            <div class="card-header bg-light py-2 d-flex justify-content-between align-items-center fw-bold text-dark">
                                                <span><i class="fa-solid fa-users me-1 text-info"></i> {{ __('messages.user_module') }}</span>
                                                <div class="form-check m-0">
                                                    <input class="form-check-input select-all-module" type="checkbox" id="selectAllUser" data-target="user-perms">
                                                    <label class="form-check-label small text-muted fw-normal" for="selectAllUser">{{ __('messages.select_all') }}</label>
                                                </div>
                                            </div>
                                            <div class="card-body">
                                                @foreach($permissions->filter(fn($p) => str_contains($p->name, 'user')) as $permission)
                                                    <div class="form-check mb-2">
                                                        <input class="form-check-input user-perms permission-checkbox" type="checkbox" name="permissions[]"
                                                            value="{{ $permission->name }}" id="perm_{{ $permission->id }}"
                                                            {{ (isset($selectedRole) && $selectedRole->hasPermissionTo($permission->name)) || (is_array(old('permissions')) && in_array($permission->name, old('permissions'))) ? 'checked' : '' }}>
                                                        <label class="form-check-label small text-dark" for="perm_{{ $permission->id }}">
                                                            {{ $permission->name }}
                                                        </label>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>

                                    <!-- 5. Support Module -->
                                    <div class="col-md-6">
                                        <div class="card border shadow-sm h-100">
                                            <div class="card-header bg-light py-2 d-flex justify-content-between align-items-center fw-bold text-dark">
                                                <span><i class="fa-solid fa-headset me-1 text-danger"></i> {{ __('messages.support_module') }}</span>
                                                <div class="form-check m-0">
                                                    <input class="form-check-input select-all-module" type="checkbox" id="selectAllSupport" data-target="support-perms">
                                                    <label class="form-check-label small text-muted fw-normal" for="selectAllSupport">{{ __('messages.select_all') }}</label>
                                                </div>
                                            </div>
                                            <div class="card-body">
                                                @foreach($permissions->filter(fn($p) => str_contains($p->name, 'support')) as $permission)
                                                    <div class="form-check mb-2">
                                                        <input class="form-check-input support-perms permission-checkbox" type="checkbox" name="permissions[]"
                                                            value="{{ $permission->name }}" id="perm_{{ $permission->id }}"
                                                            {{ (isset($selectedRole) && $selectedRole->hasPermissionTo($permission->name)) || (is_array(old('permissions')) && in_array($permission->name, old('permissions'))) ? 'checked' : '' }}>
                                                        <label class="form-check-label small text-dark" for="perm_{{ $permission->id }}">
                                                            {{ $permission->name }}
                                                        </label>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>

                                    <!-- 6. General Permissions -->
                                    <div class="col-md-6">
                                        <div class="card border shadow-sm h-100">
                                            <div class="card-header bg-light py-2 d-flex justify-content-between align-items-center fw-bold text-dark">
                                                <span><i class="fa-solid fa-shield-halved me-1 text-secondary"></i> {{ __('messages.general_permissions') }}</span>
                                                <div class="form-check m-0">
                                                    <input class="form-check-input select-all-module" type="checkbox" id="selectAllGeneral" data-target="general-perms">
                                                    <label class="form-check-label small text-muted fw-normal" for="selectAllGeneral">{{ __('messages.select_all') }}</label>
                                                </div>
                                            </div>
                                            <div class="card-body">
                                                @foreach($permissions->filter(fn($p) => !str_contains($p->name, 'category') && !str_contains($p->name, 'categories') && !str_contains($p->name, 'product') && !str_contains($p->name, 'watch') && !str_contains($p->name, 'order') && !str_contains($p->name, 'user') && !str_contains($p->name, 'support')) as $permission)
                                                    <div class="form-check mb-2">
                                                        <input class="form-check-input general-perms permission-checkbox" type="checkbox" name="permissions[]"
                                                            value="{{ $permission->name }}" id="perm_{{ $permission->id }}"
                                                            {{ (isset($selectedRole) && $selectedRole->hasPermissionTo($permission->name)) || (is_array(old('permissions')) && in_array($permission->name, old('permissions'))) ? 'checked' : '' }}>
                                                        <label class="form-check-label small text-dark" for="perm_{{ $permission->id }}">
                                                            {{ $permission->name }}
                                                        </label>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('admin.permissions.index') }}" class="btn btn-light px-4 py-2">{{ __('messages.cancel') }}</a>
                                <button type="submit" class="btn btn-warning fw-semibold text-dark px-4 py-2">
                                    <i class="fa-solid fa-save me-1"></i> {{ __('messages.save_assignment') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- JavaScript for Select All & Auto Role Loading -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // 1. Role Select
            const roleSelect = document.getElementById('role_select');
            roleSelect.addEventListener('change', function () {
                const roleId = this.value;
                if (roleId) {
                    window.location.href = "{{ route('admin.permissions.create') }}?role_id=" + roleId;
                }
            });

            // 2. Select All Checkbox functionality for each card
            const selectAllBoxes = document.querySelectorAll('.select-all-module');

            selectAllBoxes.forEach(function (selectAllBox) {
                const targetClass = selectAllBox.getAttribute('data-target');
                const checkboxes = document.querySelectorAll('.' + targetClass);

                // Initial state check
                checkSelectAllState(selectAllBox, checkboxes);

                // When Select All changes
                selectAllBox.addEventListener('change', function () {
                    checkboxes.forEach(function (checkbox) {
                        checkbox.checked = selectAllBox.checked;
                    });
                });

                // When individual checkbox changes
                checkboxes.forEach(function (checkbox) {
                    checkbox.addEventListener('change', function () {
                        checkSelectAllState(selectAllBox, checkboxes);
                    });
                });
            });

            function checkSelectAllState(selectAllBox, checkboxes) {
                let allChecked = true;
                checkboxes.forEach(function (checkbox) {
                    if (!checkbox.checked) {
                        allChecked = false;
                    }
                });
                selectAllBox.checked = allChecked && checkboxes.length > 0;
            }
        });
    </script>
@endsection
