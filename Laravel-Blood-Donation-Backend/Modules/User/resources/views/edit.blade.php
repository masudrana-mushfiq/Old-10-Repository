@extends('dashboard::components.layouts.dashboard')

@section('content')
<div class="container-fluid py-4">
	<h4 class="mb-4"><i class="bi bi-pencil me-2"></i>Edit User</h4>

	<div class="row">
		<div class="col-lg-8 mx-auto">
			<div class="card shadow-sm border-0">
				<div class="card-header bg-primary text-white">
					<h5 class="mb-0"><i class="bi bi-person-gear me-2"></i>User Information</h5>
				</div>
				<div class="card-body">
					<form action="{{ route('users.update', $user->id) }}" method="POST" enctype="multipart/form-data">
						@csrf
						@method('PUT')

						<div class="row g-3">
							<!-- Name -->
							<div class="col-md-6">
								<label for="name" class="form-label">Full Name <span class="text-danger">*</span></label>
								<input type="text" class="form-control" id="name" name="name" value="{{ old('name', $user->name) }}" required>
								@error('name')
								<div class="text-danger small">{{ $message }}</div>
								@enderror
							</div>

							<!-- Phone Number -->
							<div class="col-md-6">
								<label for="phone_number" class="form-label">Phone Number <span class="text-danger">*</span></label>
								<input type="text" class="form-control" id="phone_number" name="phone_number" value="{{ old('phone_number', $user->phone_number) }}" required>
								@error('phone_number')
								<div class="text-danger small">{{ $message }}</div>
								@enderror
							</div>

							<!-- Email -->
							<div class="col-md-6">
								<label for="email" class="form-label">Email Address</label>
								<input type="email" class="form-control" id="email" name="email" value="{{ old('email', $user->email) }}">
								@error('email')
								<div class="text-danger small">{{ $message }}</div>
								@enderror
							</div>

							<!-- Password -->
							<div class="col-md-6">
								<label for="password" class="form-label">Password (Leave blank to keep current)</label>
								<input type="password" class="form-control" id="password" name="password">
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
										@php
											$userRoleNames = $user->roles->pluck('name')->toArray();
											$oldRoles = old('roles', $userRoleNames);
										@endphp
										@foreach($roles as $role)
											<div class="form-check form-check-inline mb-2">
												<input class="form-check-input role-checkbox" type="checkbox" name="roles[]"
													   id="role_{{ $role->id }}" value="{{ $role->name }}"
													   {{ (is_array($oldRoles) && in_array($role->name, $oldRoles)) ? 'checked' : '' }}>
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
								<input type="hidden" name="role" value="{{ $user->roles->first()?->name ?? '' }}">
							@else
								<!-- Regular Admin: Single Role Dropdown -->
								<div class="col-md-6">
									<label for="role" class="form-label">Role <span class="text-danger">*</span></label>
									<select class="form-select" id="role" name="role" required>
										<option value="">Select Role</option>
										@foreach($roles as $role)
										<option value="{{ $role->name }}" {{ old('role', $user->roles->first()?->name) == $role->name ? 'selected' : '' }}>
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
								<label for="date_of_birth" class="form-label">Date of Birth <span class="text-danger">*</span></label>
								<input type="date" class="form-control" id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth', $user->date_of_birth) }}" required>
								@error('date_of_birth')
								<div class="text-danger small">{{ $message }}</div>
								@enderror
							</div>

							<!-- Gender -->
							<div class="col-md-6">
								<label for="gender" class="form-label">Gender <span class="text-danger">*</span></label>
								<select class="form-select" id="gender" name="gender" required>
									<option value="">Select Gender</option>
									<option value="male" {{ old('gender', $user->gender) == 'male' ? 'selected' : '' }}>Male</option>
									<option value="female" {{ old('gender', $user->gender) == 'female' ? 'selected' : '' }}>Female</option>
								</select>
							</div> <!-- End Gender col-md-6 -->

							<!-- Zila -->
							<div class="col-md-6">
								<label for="zila_id" class="form-label">District</label>
								<select class="form-select" id="zila_id" name="zila_id">
									<option value="">Select District</option>
									@foreach ($zilas as $zila)
										<option value="{{ $zila->id }}" {{ old('zila_id', $user->zila_id) == $zila->id ? 'selected' : '' }}>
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
									@if(old('zila_id', $user->zila_id))
										@foreach($upazilas->where('zila_id', old('zila_id', $user->zila_id)) as $upazila)
											<option value="{{ $upazila->id }}" {{ old('upazila_id', $user->upazila_id) == $upazila->id ? 'selected' : '' }}>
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
										<option value="{{ $organization->id }}" {{ old('organization_id', $user->organization_id) == $organization->id ? 'selected' : '' }}>
											{{ $organization->name }}
										</option>
									@endforeach
								</select>
								@error('organization_id')
									<div class="text-danger small">{{ $message }}</div>
								@enderror
							</div>

							<!-- Admin-specific fields -->
							<div id="adminFields" class="col-12" style="display: none;">
								<div class="row g-3">
									<div class="col-12">
										<hr>
										<h6 class="text-muted mb-3"><i class="bi bi-shield-check me-2"></i>Admin Profile Information</h6>
									</div>

									<!-- Blood Group -->
									<div class="col-md-6">
										<label for="blood_group" class="form-label">Blood Group</label>
										<select class="form-select" id="blood_group" name="blood_group">
											<option value="">Select Blood Group</option>
											<option value="A+" {{ old('blood_group', $user->admin->blood_group ?? '') == 'A+' ? 'selected' : '' }}>A+</option>
											<option value="A-" {{ old('blood_group', $user->admin->blood_group ?? '') == 'A-' ? 'selected' : '' }}>A-</option>
											<option value="B+" {{ old('blood_group', $user->admin->blood_group ?? '') == 'B+' ? 'selected' : '' }}>B+</option>
											<option value="B-" {{ old('blood_group', $user->admin->blood_group ?? '') == 'B-' ? 'selected' : '' }}>B-</option>
											<option value="AB+" {{ old('blood_group', $user->admin->blood_group ?? '') == 'AB+' ? 'selected' : '' }}>AB+</option>
											<option value="AB-" {{ old('blood_group', $user->admin->blood_group ?? '') == 'AB-' ? 'selected' : '' }}>AB-</option>
											<option value="O+" {{ old('blood_group', $user->admin->blood_group ?? '') == 'O+' ? 'selected' : '' }}>O+</option>
											<option value="O-" {{ old('blood_group', $user->admin->blood_group ?? '') == 'O-' ? 'selected' : '' }}>O-</option>
										</select>
										@error('blood_group')
											<div class="text-danger small">{{ $message }}</div>
										@enderror
									</div>

									<!-- Status -->
									<div class="col-md-6">
										<label for="status" class="form-label">Status</label>
										<select class="form-select" id="status" name="status">
											<option value="active" {{ old('status', $user->admin->status ?? 'active') == 'active' ? 'selected' : '' }}>Active</option>
											<option value="inactive" {{ old('status', $user->admin->status ?? '') == 'inactive' ? 'selected' : '' }}>Inactive</option>
										</select>
										@error('status')
											<div class="text-danger small">{{ $message }}</div>
										@enderror
									</div>

									<!-- Current Profile Image -->
									@if($user->admin && $user->admin->admin_profile_image)
									<div class="col-md-12">
										<label class="form-label">Current Profile Image</label>
										<div class="mb-2">
											<img src="{{ asset('storage/' . $user->admin->admin_profile_image) }}" alt="Profile Image" class="img-thumbnail" style="max-width: 200px; max-height: 200px;">
										</div>
									</div>
									@endif

									<!-- Admin Profile Image -->
									<div class="col-md-12">
										<label for="admin_profile_image" class="form-label">Admin Profile Image</label>
										<input type="file" class="form-control" id="admin_profile_image" name="admin_profile_image" accept="image/jpeg,image/jpg,image/png,image/webp">
										<small class="text-muted">Accepted formats: JPG, JPEG, PNG, WEBP (Max: 2MB). Leave blank to keep current image.</small>
										@error('admin_profile_image')
											<div class="text-danger small">{{ $message }}</div>
										@enderror
									</div>
								</div>
							</div>

							<!-- Action Buttons -->
							<div class="col-12">
								<div class="d-flex gap-2">
									<button type="submit" class="btn btn-primary">
										<i class="bi bi-save me-2"></i>Update User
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
	const currentZilaId = '{{ old('zila_id', $user->zila_id) }}';
	const currentRole = '{{ old('role', $user->roles->first()?->name) }}';

	// Dynamic upazila loading based on zila selection
	document.getElementById('zila_id').addEventListener('change', function() {
		const zilaId = this.value;
		const upazilaSelect = document.getElementById('upazila_id');

		upazilaSelect.innerHTML = '<option value="">Select Upazila</option>';

		allUpazilas.forEach(function(upazila) {
			if (upazila.zila_id == zilaId) {
				const option = document.createElement('option');
				option.value = upazila.id;
				option.textContent = upazila.name;
				upazilaSelect.appendChild(option);
			}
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
		document.getElementById('role').addEventListener('change', function() {
			const role = this.value;
			const adminFields = document.getElementById('adminFields');

			if (role === 'admin') {
				adminFields.style.display = 'block';
			} else {
				adminFields.style.display = 'none';
			}
		});

		// Show admin fields if role is admin on page load
		if (currentRole === 'admin') {
			document.getElementById('adminFields').style.display = 'block';
		}
	@endif
</script>
@endpush
@endsection

