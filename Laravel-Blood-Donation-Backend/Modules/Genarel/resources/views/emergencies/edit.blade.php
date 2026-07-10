@extends('dashboard::components.layouts.dashboard')

@section('content')
<div class="container-fluid py-4">
	<!-- Header -->
	<div class="row mb-4">
		<div class="col-12">
			<div class="d-flex justify-content-between align-items-center">
				<div>
					<h2 class="h3 mb-1 fw-bold">Edit Emergency Contact</h2>
					<p class="text-muted mb-0">Update emergency contact numbers</p>
				</div>
				<a href="{{ route('emergencies.index') }}" class="btn btn-secondary">
					<i class="bi bi-arrow-left me-2"></i>Back to Emergency Contacts
				</a>
			</div>
		</div>
	</div>

	<div class="row">
		<div class="col-lg-8 col-xl-6 mx-auto">
			<div class="card shadow-sm border-0">
				<div class="card-header bg-primary text-white">
					<h5 class="mb-0"><i class="bi bi-pencil me-2"></i>Edit Emergency Contact</h5>
				</div>

				<div class="card-body p-4">
					<form action="{{ route('emergencies.update', $emergency->id) }}" method="POST">
						@csrf
						@method('PUT')

						<!-- Upazila Selection -->
						<div class="mb-4">
							<label class="form-label fw-semibold">Upazila *</label>
							<select name="upazila_id" class="form-select @error('upazila_id') is-invalid @enderror" required>
								<option value="">-- Select Upazila --</option>
								@foreach($upazilas as $upazila)
								<option value="{{ $upazila->id }}"
									{{ old('upazila_id', $emergency->upazila_id) == $upazila->id ? 'selected' : '' }}>
									{{ $upazila->name }}@if($upazila->bn_name) ({{ $upazila->bn_name }})@endif
								</option>
								@endforeach
							</select>
							@error('upazila_id')
								<small class="text-danger">{{ $message }}</small>
							@enderror
							<small class="text-muted">Select the upazila for these emergency contacts.</small>
						</div>

						<!-- Emergency Numbers -->
						<h6 class="fw-bold mb-3 mt-4 border-top pt-3">
							<i class="bi bi-telephone me-2 text-primary"></i>Emergency Contact Numbers
						</h6>
						<p class="text-muted small mb-3">Enter at least one emergency contact number.</p>

						<!-- Fire Service Number -->
						<div class="mb-3">
							<label class="form-label fw-semibold">
								<i class="bi bi-fire me-1 text-danger"></i>Fire Service Number
							</label>
							<input type="text" name="fire_service_number"
								class="form-control @error('fire_service_number') is-invalid @enderror"
								placeholder="e.g., 999 or 01712345678"
								value="{{ old('fire_service_number', $emergency->fire_service_number) }}" maxlength="20">
							@error('fire_service_number')
								<small class="text-danger">{{ $message }}</small>
							@enderror
						</div>

						<!-- Police Number -->
						<div class="mb-3">
							<label class="form-label fw-semibold">
								<i class="bi bi-shield-check me-1 text-primary"></i>Police Number
							</label>
							<input type="text" name="police_number"
								class="form-control @error('police_number') is-invalid @enderror"
								placeholder="e.g., 999 or 01712345678"
								value="{{ old('police_number', $emergency->police_number) }}" maxlength="20">
							@error('police_number')
								<small class="text-danger">{{ $message }}</small>
							@enderror
						</div>

						<!-- Hospital Number -->
						<div class="mb-3">
							<label class="form-label fw-semibold">
								<i class="bi bi-hospital me-1 text-success"></i>Hospital Number
							</label>
							<input type="text" name="hospital_number"
								class="form-control @error('hospital_number') is-invalid @enderror"
								placeholder="e.g., 999 or 01712345678"
								value="{{ old('hospital_number', $emergency->hospital_number) }}" maxlength="20">
							@error('hospital_number')
								<small class="text-danger">{{ $message }}</small>
							@enderror
						</div>

						<!-- Submit Button -->
						<div class="d-grid gap-2 mt-4">
							<button type="submit" class="btn btn-primary btn-lg">
								<i class="bi bi-check-circle me-2"></i>Update Emergency Contact
							</button>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
</div>
@endsection

