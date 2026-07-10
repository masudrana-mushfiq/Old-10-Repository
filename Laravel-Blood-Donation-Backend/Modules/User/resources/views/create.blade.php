@extends('dashboard::components.layouts.dashboard')

@section('content')
    <div class="container-fluid py-4">
        <h4 class="mb-4"><i class="bi bi-plus-circle me-2"></i>Add New User</h4>

        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="bi bi-person-plus me-2"></i>User Information</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('users.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="row g-3">
                                <!-- Name -->
                                <div class="col-md-6">
                                    <label for="name" class="form-label">Full Name <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="name" name="name"
                                        value="{{ old('name') }}" required>
                                    @error('name')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Phone Number -->
                                <div class="col-md-6">
                                    <label for="phone_number" class="form-label">Phone Number <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="phone_number" name="phone_number"
                                        value="{{ old('phone_number') }}" required>
                                    @error('phone_number')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Email -->
                                <div class="col-md-6">
                                    <label for="email" class="form-label">Email Address</label>
                                    <input type="email" class="form-control" id="email" name="email"
                                        value="{{ old('email') }}">
                                    @error('email')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Password -->
                                <div class="col-md-6">
                                    <label for="password" class="form-label">Password <span
                                            class="text-danger">*</span></label>
                                    <input type="password" class="form-control" id="password" name="password" required>
                                    @error('password')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Role Selection -->
                                @if(auth()->user()->hasRole('super-admin'))
                                    <!-- Super Admin: Multiple Roles (Checkboxes) -->
                                    <div class="col-md-12">
                                        <label class="form-label">Roles <span class="text-danger">*</span></label>
                                        <div class="border rounded p-3">
                                            @foreach($roles as $role)
                                                <div class="form-check form-check-inline mb-2">
                                                    <input class="form-check-input role-checkbox" type="checkbox" name="roles[]"
                                                           id="role_{{ $role->id }}" value="{{ $role->name }}"
                                                           {{ (is_array(old('roles')) && in_array($role->name, old('roles'))) ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="role_{{ $role->id }}">
                                                        {{ ucfirst(str_replace('-', ' ', $role->name)) }}
                                                    </label>
                                                </div>
                                            @endforeach
                                        </div>
                                        <small class="text-muted">Select one or more roles for this user</small>
                                        @error('roles')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                        @error('roles.*')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <!-- Hidden single role field for non-super-admin validation (will be ignored) -->
                                    <input type="hidden" name="role" value="">
                                @else
                                    <!-- Regular Admin: Single Role Dropdown -->
                                    <div class="col-md-6">
                                        <label for="role" class="form-label">Role <span class="text-danger">*</span></label>
                                        <select class="form-select" id="role" name="role" required>
                                            <option value="">Select Role</option>
                                            @foreach($roles as $role)
                                                <option value="{{ $role->name }}" {{ old('role') == $role->name ? 'selected' : '' }}>
                                                    {{ ucfirst(str_replace('-', ' ', $role->name)) }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('role')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                @endif

                                <!-- Date of Birth -->
                                <div class="col-md-6">
                                    <label for="date_of_birth" class="form-label">Date of Birth <span
                                            class="text-danger">*</span></label>
                                    <input type="date" class="form-control" id="date_of_birth" name="date_of_birth"
                                        value="{{ old('date_of_birth') }}" required>
                                    @error('date_of_birth')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Gender -->
                                <div class="col-md-6">
                                    <label for="gender" class="form-label">Gender <span
                                            class="text-danger">*</span></label>
                                    <select class="form-select" id="gender" name="gender" required>
                                        <option value="">Select Gender</option>
                                        <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male
                                        </option>
                                        <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female
                                        </option>
                                    </select>
                                    @error('gender')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Zila -->
                                <div class="col-md-6">
                                    <label for="zila_id" class="form-label">District</label>
                                    <select class="form-select" id="zila_id" name="zila_id">
                                        <option value="">Select District</option>
                                        @foreach ($zilas as $zila)
                                            <option value="{{ $zila->id }}"
                                                {{ old('zila_id') == $zila->id ? 'selected' : '' }}>
                                                {{ $zila->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('zila_id')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Upazila -->
                                <div class="col-md-6">
                                    <label for="upazila_id" class="form-label">Upazila</label>
                                    <select class="form-select" id="upazila_id" name="upazila_id">
                                        <option value="">Select Upazila</option>
                                        @if (old('zila_id'))
                                            @foreach ($upazilas->where('zila_id', old('zila_id')) as $upazila)
                                                <option value="{{ $upazila->id }}"
                                                    {{ old('upazila_id') == $upazila->id ? 'selected' : '' }}>
                                                    {{ $upazila->name }}
                                                </option>
                                            @endforeach
                                        @endif
                                    </select>
                                    @error('upazila_id')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Organization -->
                                <div class="col-md-6">
                                    <label for="organization_id" class="form-label">Organization</label>
                                    <select class="form-select" id="organization_id" name="organization_id">
                                        <option value="">Select Organization</option>
                                        @foreach ($organizations as $organization)
                                            <option value="{{ $organization->id }}"
                                                {{ old('organization_id') == $organization->id ? 'selected' : '' }}>
                                                {{ $organization->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('organization_id')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Admin-specific fields (shown only when admin role is selected) -->
                                <div id="adminFields" class="row g-3" style="display: none;">
                                    <div class="col-12">
                                        <hr>
                                        <h6 class="text-muted mb-3"><i class="bi bi-shield-check me-2"></i>Admin Profile Information</h6>
                                    </div>

                                    <!-- Blood Group -->
                                    <div class="col-md-6">
                                        <label for="blood_group" class="form-label">Blood Group</label>
                                        <select class="form-select" id="blood_group" name="blood_group">
                                            <option value="">Select Blood Group</option>
                                            <option value="A+" {{ old('blood_group') == 'A+' ? 'selected' : '' }}>A+</option>
                                            <option value="A-" {{ old('blood_group') == 'A-' ? 'selected' : '' }}>A-</option>
                                            <option value="B+" {{ old('blood_group') == 'B+' ? 'selected' : '' }}>B+</option>
                                            <option value="B-" {{ old('blood_group') == 'B-' ? 'selected' : '' }}>B-</option>
                                            <option value="AB+" {{ old('blood_group') == 'AB+' ? 'selected' : '' }}>AB+</option>
                                            <option value="AB-" {{ old('blood_group') == 'AB-' ? 'selected' : '' }}>AB-</option>
                                            <option value="O+" {{ old('blood_group') == 'O+' ? 'selected' : '' }}>O+</option>
                                            <option value="O-" {{ old('blood_group') == 'O-' ? 'selected' : '' }}>O-</option>
                                        </select>
                                        @error('blood_group')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Status -->
                                    <div class="col-md-6">
                                        <label for="status" class="form-label">Status</label>
                                        <select class="form-select" id="status" name="status">
                                            <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>Active</option>
                                            <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                        </select>
                                        @error('status')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Admin Profile Image -->
                                    <div class="col-md-12">
                                        <label for="admin_profile_image" class="form-label">Admin Profile Image</label>
                                        <input type="file" class="form-control" id="admin_profile_image" name="admin_profile_image" accept="image/jpeg,image/jpg,image/png,image/webp">
                                        <small class="text-muted">Accepted formats: JPG, JPEG, PNG, WEBP (Max: 2MB)</small>
                                        @error('admin_profile_image')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Action Buttons -->
                                <div class="col-12">
                                    <div class="d-flex gap-2">
                                        <button type="submit" class="btn btn-success">
                                            <i class="bi bi-save me-2"></i>Create User
                                        </button>
                                        <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">
                                            <i class="bi bi-arrow-left me-2"></i>Cancel
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            const allUpazilas = @json($upazilas);

            // Initialize Select2 for searchable dropdowns
            $(document).ready(function() {
                // Initialize all select2 dropdowns
                $('#zila_id, #upazila_id, #organization_id, #gender, #blood_group, #status').select2({
                    theme: 'bootstrap-5',
                    placeholder: function() {
                        return $(this).data('placeholder') || 'Select an option';
                    },
                    allowClear: true,
                    width: '100%'
                });

                @if(!auth()->user()->hasRole('super-admin'))
                $('#role').select2({
                    theme: 'bootstrap-5',
                    placeholder: 'Select Role',
                    allowClear: true,
                    width: '100%'
                });
                @endif

                // Dynamic upazila loading based on zila selection
                $('#zila_id').on('change', function() {
                    const zilaId = $(this).val();
                    const upazilaSelect = $('#upazila_id');

                    upazilaSelect.empty().append('<option value="">Select Upazila</option>');

                    allUpazilas.forEach(function(upazila) {
                        if (upazila.zila_id == zilaId) {
                            upazilaSelect.append(new Option(upazila.name, upazila.id, false, false));
                        }
                    });

                    upazilaSelect.trigger('change');
                });
            });

            // Show/hide admin fields based on role selection
            @if(auth()->user()->hasRole('super-admin'))
                // For super admin: check if any checkbox with admin role is checked
                const roleCheckboxes = document.querySelectorAll('.role-checkbox');
                const adminFields = document.getElementById('adminFields');

                function toggleAdminFields() {
                    const adminChecked = Array.from(roleCheckboxes).some(cb => cb.value === 'admin' && cb.checked);
                    adminFields.style.display = adminChecked ? 'block' : 'none';
                }

                roleCheckboxes.forEach(checkbox => {
                    checkbox.addEventListener('change', toggleAdminFields);
                });

                // Check on page load
                toggleAdminFields();
            @else
                // For regular admin: single role dropdown
                $('#role').on('change', function() {
                    const role = $(this).val();
                    const adminFields = document.getElementById('adminFields');

                    if (role === 'admin') {
                        adminFields.style.display = 'block';
                    } else {
                        adminFields.style.display = 'none';
                    }
                });

                // Check if admin role is selected on page load (for validation errors)
                @if(old('role') == 'admin')
                    document.getElementById('adminFields').style.display = 'block';
                @endif
            @endif
        </script>
    @endpush
@endsection

