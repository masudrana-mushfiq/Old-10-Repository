@extends('dashboard::components.layouts.dashboard')

@section('content')
<div class="container-fluid py-4">
	<!-- Header -->
	<div class="row mb-4">
		<div class="col-12">
			<div class="d-flex justify-content-between align-items-center">
				<div>
					<h2 class="h3 mb-1 fw-bold">Edit Blood Request</h2>
					<p class="text-muted mb-0">Update blood request information</p>
				</div>
				<a href="{{ route('blood-requests.index') }}" class="btn btn-secondary">
					<i class="bi bi-arrow-left me-2"></i>Back to Requests
				</a>
			</div>
		</div>
	</div>

	<div class="row">
		<div class="col-lg-10 col-xl-8 mx-auto">
			<div class="card shadow-sm border-0">
				<div class="card-header bg-primary text-white">
					<h5 class="mb-0"><i class="bi bi-pencil-square me-2"></i>Blood Request Information</h5>
				</div>

				<div class="card-body p-4">
					<form action="{{ route('blood-requests.update', $bloodRequest->id) }}" method="POST">
						@csrf
						@method('PUT')

						<!-- Patient Information -->
						<h6 class="fw-bold mb-3 border-bottom pb-2"><i class="bi bi-person me-2 text-primary"></i>Patient Information</h6>

						<div class="row mb-3">
							<div class="col-md-6">
								<label class="form-label fw-semibold">Patient Name *</label>
								<input type="text" name="patient_name" class="form-control @error('patient_name') is-invalid @enderror"
									placeholder="Enter patient name" required value="{{ old('patient_name', $bloodRequest->patient_name) }}">
								@error('patient_name')
									<small class="text-danger">{{ $message }}</small>
								@enderror
							</div>

							<div class="col-md-6">
								<label class="form-label fw-semibold">Blood Group Needed *</label>
								<select name="blood_group_needed" class="form-select @error('blood_group_needed') is-invalid @enderror" required>
									<option value="">-- Select Blood Group --</option>
									<option value="A+" {{ old('blood_group_needed', $bloodRequest->blood_group_needed) == 'A+' ? 'selected' : '' }}>A+</option>
									<option value="A-" {{ old('blood_group_needed', $bloodRequest->blood_group_needed) == 'A-' ? 'selected' : '' }}>A-</option>
									<option value="B+" {{ old('blood_group_needed', $bloodRequest->blood_group_needed) == 'B+' ? 'selected' : '' }}>B+</option>
									<option value="B-" {{ old('blood_group_needed', $bloodRequest->blood_group_needed) == 'B-' ? 'selected' : '' }}>B-</option>
									<option value="AB+" {{ old('blood_group_needed', $bloodRequest->blood_group_needed) == 'AB+' ? 'selected' : '' }}>AB+</option>
									<option value="AB-" {{ old('blood_group_needed', $bloodRequest->blood_group_needed) == 'AB-' ? 'selected' : '' }}>AB-</option>
									<option value="O+" {{ old('blood_group_needed', $bloodRequest->blood_group_needed) == 'O+' ? 'selected' : '' }}>O+</option>
									<option value="O-" {{ old('blood_group_needed', $bloodRequest->blood_group_needed) == 'O-' ? 'selected' : '' }}>O-</option>
								</select>
								@error('blood_group_needed')
									<small class="text-danger">{{ $message }}</small>
								@enderror
							</div>
						</div>

						<div class="row mb-3">
							<div class="col-md-6">
								<label class="form-label fw-semibold">Units Needed *</label>
								<input type="number" name="units_needed" class="form-control @error('units_needed') is-invalid @enderror"
									placeholder="e.g., 2" required min="1" value="{{ old('units_needed', $bloodRequest->units_needed) }}">
								@error('units_needed')
									<small class="text-danger">{{ $message }}</small>
								@enderror
							</div>

							<div class="col-md-6">
								<label class="form-label fw-semibold">Urgency *</label>
								<select name="urgency" class="form-select @error('urgency') is-invalid @enderror" required>
									<option value="">-- Select Urgency --</option>
									<option value="normal" {{ old('urgency', $bloodRequest->urgency) == 'normal' ? 'selected' : '' }}>Normal</option>
									<option value="urgent" {{ old('urgency', $bloodRequest->urgency) == 'urgent' ? 'selected' : '' }}>Urgent</option>
								</select>
								@error('urgency')
									<small class="text-danger">{{ $message }}</small>
								@enderror
							</div>
						</div>

						<!-- Hospital Information -->
						<h6 class="fw-bold mb-3 mt-4 border-top pt-3"><i class="bi bi-building me-2 text-primary"></i>Hospital Information</h6>

						<div class="row mb-3">
							<div class="col-md-6">
								<label class="form-label fw-semibold">Hospital Name</label>
								<input type="text" name="hospital_name" class="form-control @error('hospital_name') is-invalid @enderror"
									placeholder="Enter hospital name" value="{{ old('hospital_name', $bloodRequest->hospital_name) }}">
								@error('hospital_name')
									<small class="text-danger">{{ $message }}</small>
								@enderror
							</div>

							<div class="col-md-6">
								<label class="form-label fw-semibold">Hospital Address</label>
								<input type="text" name="hospital_address" class="form-control @error('hospital_address') is-invalid @enderror"
									placeholder="Enter hospital address" value="{{ old('hospital_address', $bloodRequest->hospital_address) }}">
								@error('hospital_address')
									<small class="text-danger">{{ $message }}</small>
								@enderror
							</div>
						</div>

						<!-- Contact Information -->
						<h6 class="fw-bold mb-3 mt-4 border-top pt-3"><i class="bi bi-telephone me-2 text-primary"></i>Contact Information</h6>

						<div class="row mb-3">
							<div class="col-md-6">
								<label class="form-label fw-semibold">Contact Name *</label>
								<input type="text" name="contact_name" class="form-control @error('contact_name') is-invalid @enderror"
									placeholder="Enter contact person name" required value="{{ old('contact_name', $bloodRequest->contact_name) }}">
								@error('contact_name')
									<small class="text-danger">{{ $message }}</small>
								@enderror
							</div>

							<div class="col-md-6">
								<label class="form-label fw-semibold">Contact Phone *</label>
								<input type="text" name="contact_phone" class="form-control @error('contact_phone') is-invalid @enderror"
									placeholder="e.g., 01234567890" required value="{{ old('contact_phone', $bloodRequest->contact_phone) }}">
								@error('contact_phone')
									<small class="text-danger">{{ $message }}</small>
								@enderror
							</div>
						</div>

						<div class="mb-3">
							<label class="form-label fw-semibold">Contact Email</label>
							<input type="email" name="contact_email" class="form-control @error('contact_email') is-invalid @enderror"
								placeholder="Enter email address" value="{{ old('contact_email', $bloodRequest->contact_email) }}">
							@error('contact_email')
								<small class="text-danger">{{ $message }}</small>
							@enderror
						</div>

						<!-- Location -->
						<h6 class="fw-bold mb-3 mt-4 border-top pt-3"><i class="bi bi-geo-alt me-2 text-primary"></i>Location</h6>

						<div class="row mb-3">
							<div class="col-md-6">
								<label class="form-label fw-semibold">District (Zila)</label>
								<select name="zila_id" id="zila_id" class="form-select">
									<option value="">-- Select District --</option>
									@foreach($zilas as $zila)
									<option value="{{ $zila->id }}" {{ old('zila_id', $bloodRequest->zila_id) == $zila->id ? 'selected' : '' }}>
										{{ $zila->name }}
									</option>
									@endforeach
								</select>
							</div>

							<div class="col-md-6">
								<label class="form-label fw-semibold">Upazila</label>
								<select name="upazila_id" id="upazila_id" class="form-select">
									<option value="">-- Select District First --</option>
								</select>
							</div>
						</div>

						<!-- Additional Information -->
						<h6 class="fw-bold mb-3 mt-4 border-top pt-3"><i class="bi bi-info-circle me-2 text-primary"></i>Additional Information</h6>

						<div class="mb-3">
							<label class="form-label fw-semibold">Medical Reason</label>
							<textarea name="medical_reason" class="form-control @error('medical_reason') is-invalid @enderror" rows="3"
								placeholder="Enter medical reason for blood requirement">{{ old('medical_reason', $bloodRequest->medical_reason) }}</textarea>
							@error('medical_reason')
								<small class="text-danger">{{ $message }}</small>
							@enderror
						</div>

						<div class="mb-3">
							<label class="form-label fw-semibold">Required By *</label>
							<input type="date" name="required_by" class="form-control @error('required_by') is-invalid @enderror"
								required value="{{ old('required_by', $bloodRequest->required_by ? $bloodRequest->required_by->format('Y-m-d') : '') }}">
							@error('required_by')
								<small class="text-danger">{{ $message }}</small>
							@enderror
						</div>

						<!-- Status -->
						<div class="mb-3">
							<label class="form-label fw-semibold">Status *</label>
							<select name="status" class="form-select @error('status') is-invalid @enderror" required>
								<option value="">-- Select Status --</option>
								<option value="pending" {{ old('status', $bloodRequest->status) == 'pending' ? 'selected' : '' }}>Pending</option>
								<option value="approved" {{ old('status', $bloodRequest->status) == 'approved' ? 'selected' : '' }}>Approved</option>
								<option value="fulfilled" {{ old('status', $bloodRequest->status) == 'fulfilled' ? 'selected' : '' }}>Fulfilled</option>
								<option value="cancelled" {{ old('status', $bloodRequest->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
							</select>
							@error('status')
								<small class="text-danger">{{ $message }}</small>
							@enderror
						</div>

						<!-- Submit Button -->
						<div class="d-grid gap-2 mt-4">
							<button type="submit" class="btn btn-primary btn-lg">
								<i class="bi bi-check-circle me-2"></i>Update Blood Request
							</button>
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
	const oldZilaId = @json(old('zila_id', $bloodRequest->zila_id ?? ''));
	const oldUpazilaId = @json(old('upazila_id', $bloodRequest->upazila_id ?? ''));

	function filterUpazilas(zilaId) {
		const upazilaSelect = document.getElementById('upazila_id');

		upazilaSelect.innerHTML = '<option value="">-- Select Upazila --</option>';

		if (zilaId) {
			allUpazilas.forEach(function(upazila) {
				if (upazila.zila_id == zilaId) {
					const option = document.createElement('option');
					option.value = upazila.id;
					option.textContent = upazila.name;
					if (oldUpazilaId && upazila.id == oldUpazilaId) {
						option.selected = true;
					}
					upazilaSelect.appendChild(option);
				}
			});
		}
	}

	document.getElementById('zila_id').addEventListener('change', function() {
		filterUpazilas(this.value);
	});

	if (oldZilaId) {
		filterUpazilas(oldZilaId);
	}
</script>
@endpush
@endsection

