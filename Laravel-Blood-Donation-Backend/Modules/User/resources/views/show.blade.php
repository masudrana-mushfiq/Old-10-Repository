@extends('dashboard::components.layouts.dashboard')

@section('content')
<div class="container-fluid py-4">
	<h4 class="mb-4"><i class="bi bi-person me-2"></i>User Details</h4>

	<div class="row">
		<div class="col-lg-8 mx-auto">
			<div class="card shadow-sm border-0">
				<div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
					<h5 class="mb-0"><i class="bi bi-info-circle me-2"></i>User Information</h5>
					<div class="btn-group">
						<a href="{{ route('users.edit', $user->id) }}" class="btn btn-light btn-sm">
							<i class="bi bi-pencil me-1"></i>Edit
						</a>
						<a href="{{ route('users.index') }}" class="btn btn-light btn-sm">
							<i class="bi bi-arrow-left me-1"></i>Back
						</a>
					</div>
				</div>
				<div class="card-body">
					<div class="row g-3">
						<div class="col-md-4">
							<div class="avatar-lg mx-auto mb-3">
								<div class="avatar-initial rounded-circle bg-success text-white d-flex align-items-center justify-content-center mx-auto" style="width: 120px; height: 120px; font-size: 3rem;">
									{{ strtoupper(substr($user->name, 0, 2)) }}
								</div>
							</div>
						</div>

						<div class="col-md-8">
							<h3 class="mb-3">{{ $user->name }}</h3>

							<div class="row g-3">
								<div class="col-12">
									<label class="text-muted small">Phone Number</label>
									<div class="fw-semibold">
										<i class="bi bi-telephone me-2"></i>{{ $user->phone_number }}
									</div>
								</div>

								<div class="col-12">
									<label class="text-muted small">Email</label>
									<div class="fw-semibold">
										<i class="bi bi-envelope me-2"></i>{{ $user->email ?? 'N/A' }}
									</div>
								</div>

								<div class="col-md-6">
									<label class="text-muted small">Gender</label>
									<div>
										@if($user->gender == 'male')
										<span class="badge bg-primary"><i class="bi bi-gender-male"></i> Male</span>
										@elseif($user->gender == 'female')
										<span class="badge bg-danger"><i class="bi bi-gender-female"></i> Female</span>
										@else
										<span class="badge bg-secondary">N/A</span>
										@endif
									</div>
								</div>

								<div class="col-md-6">
									<label class="text-muted small">Date of Birth</label>
									<div class="fw-semibold">
										<i class="bi bi-calendar me-2"></i>
										{{ $user->date_of_birth ? \Carbon\Carbon::parse($user->date_of_birth)->format('M d, Y') : 'N/A' }}
									</div>
								</div>

								<div class="col-md-6">
									<label class="text-muted small">Age</label>
									<div class="fw-semibold">
										{{ $user->date_of_birth ? \Carbon\Carbon::parse($user->date_of_birth)->age . ' years' : 'N/A' }}
									</div>
								</div>

								<div class="col-md-6">
									<label class="text-muted small">Role</label>
									<div>
										@foreach($user->roles as $role)
											@if($role->name == 'super-admin')
												<span class="badge bg-danger">Super Admin</span>
											@elseif($role->name == 'admin')
												<span class="badge bg-warning">Admin</span>
											@elseif($role->name == 'donor')
												<span class="badge bg-info">Donor</span>
											@else
												<span class="badge bg-secondary">{{ ucfirst($role->name) }}</span>
											@endif
										@endforeach
									</div>
								</div>

								<div class="col-md-6">
									<label class="text-muted small">District</label>
									<div class="fw-semibold">
										<i class="bi bi-geo-alt me-2"></i>{{ $user->zila->name ?? 'N/A' }}
									</div>
								</div>

								<div class="col-md-6">
									<label class="text-muted small">Upazila</label>
									<div class="fw-semibold">
										<i class="bi bi-geo me-2"></i>{{ $user->upazila->name ?? 'N/A' }}
									</div>
								</div>

								<div class="col-md-6">
									<label class="text-muted small">Registered</label>
									<div class="fw-semibold">
										<i class="bi bi-clock me-2"></i>{{ $user->created_at->format('M d, Y') }}
									</div>
								</div>

								<div class="col-md-6">
									<label class="text-muted small">Last Updated</label>
									<div class="fw-semibold">
										<i class="bi bi-clock-history me-2"></i>{{ $user->updated_at->format('M d, Y') }}
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>

			<!-- Admin Profile Section -->
			@if($user->hasRole('admin') && $user->admin)
			<div class="card shadow-sm border-0 mt-4">
				<div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
					<h5 class="mb-0"><i class="bi bi-shield-check me-2"></i>Admin Profile</h5>
				</div>
				<div class="card-body">
					<div class="row g-3">
						@if($user->admin->admin_profile_image)
						<div class="col-md-4">
							<label class="text-muted small">Profile Image</label>
							<div>
								<img src="{{ asset('storage/' . $user->admin->admin_profile_image) }}" alt="Admin Image"
									class="rounded-circle border" style="width: 120px; height: 120px; object-fit: cover;">
							</div>
						</div>
						@endif

						<div class="{{ $user->admin->admin_profile_image ? 'col-md-8' : 'col-md-12' }}">
							<div class="row g-3">
								<div class="col-md-6">
									<label class="text-muted small">Blood Group</label>
									<div class="fw-semibold">
										@if($user->admin->blood_group)
											<span class="badge bg-danger fs-6">{{ $user->admin->blood_group }}</span>
										@else
											<span class="text-muted">N/A</span>
										@endif
									</div>
								</div>

								<div class="col-md-6">
									<label class="text-muted small">Status</label>
									<div>
										@if($user->admin->status == 'active')
											<span class="badge bg-success">Active</span>
										@elseif($user->admin->status == 'inactive')
											<span class="badge bg-secondary">Inactive</span>
										@else
											<span class="badge bg-secondary">{{ ucfirst($user->admin->status ?? 'N/A') }}</span>
										@endif
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			@endif

			<!-- Donor Profile Section -->
			@if($user->hasRole('donor') && $user->donar)
			<div class="card shadow-sm border-0 mt-4">
				<div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
					<h5 class="mb-0"><i class="bi bi-heart-pulse me-2"></i>Donor Profile</h5>
				</div>
				<div class="card-body">
					<div class="row g-3">
						@if($user->donar->donar_profile_image)
						<div class="col-md-4">
							<label class="text-muted small">Profile Image</label>
							<div>
								<img src="{{ asset('storage/' . $user->donar->donar_profile_image) }}" alt="Donor Image"
									class="rounded-circle border" style="width: 120px; height: 120px; object-fit: cover;">
							</div>
						</div>
						@endif

						<div class="{{ $user->donar->donar_profile_image ? 'col-md-8' : 'col-md-12' }}">
							<div class="row g-3">
								<div class="col-md-6">
									<label class="text-muted small">Blood Group</label>
									<div class="fw-semibold">
										<span class="badge bg-danger fs-6">{{ $user->donar->blood_group }}</span>
									</div>
								</div>

								<div class="col-md-6">
									<label class="text-muted small">Status</label>
									<div>
										@php($status = $user->donar->status ?? 'pending')
										@if($status == 'approved')
											<span class="badge bg-success">Approved</span>
										@elseif($status == 'pending')
											<span class="badge bg-warning">Pending</span>
										@elseif($status == 'rejected')
											<span class="badge bg-danger">Rejected</span>
										@else
											<span class="badge bg-secondary">{{ ucfirst($status) }}</span>
										@endif
									</div>
								</div>

								<div class="col-md-6">
									<label class="text-muted small">Available</label>
									<div>
										@if($user->donar->available)
											<span class="badge bg-success">Yes</span>
										@else
											<span class="badge bg-secondary">No</span>
										@endif
									</div>
								</div>

								<div class="col-md-6">
									<label class="text-muted small">Last Donation Date</label>
									<div class="fw-semibold">
										{{ $user->donar->last_donation_date ? \Carbon\Carbon::parse($user->donar->last_donation_date)->format('M d, Y') : 'N/A' }}
									</div>
								</div>

								<div class="col-md-6">
									<label class="text-muted small">Total Donations</label>
									<div class="fw-semibold">
										<span class="badge bg-primary">{{ $user->donar->total_donations ?? 0 }}</span>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			@endif
		</div>
	</div>
</div>
@endsection

