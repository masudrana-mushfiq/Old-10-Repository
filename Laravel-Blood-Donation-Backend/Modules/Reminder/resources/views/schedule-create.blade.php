@extends('dashboard::components.layouts.dashboard')

@section('content')
<div class="container-fluid py-4">
	<div class="row mb-4">
		<div class="col-12">
			<div class="d-flex justify-content-between align-items-center">
				<div>
					<h2 class="h3 mb-1 fw-bold">Schedule Reminder</h2>
					<p class="text-muted mb-0">Schedule recurring or one-time notifications</p>
				</div>
				<a href="{{ route('reminders.scheduled.index') }}" class="btn btn-outline-secondary">
					<i class="bi bi-arrow-left me-2"></i>Back to List
				</a>
			</div>
		</div>
	</div>

	<div class="row">
		<div class="col-lg-8 mx-auto">
			<div class="card shadow-sm border-0">
				<div class="card-header bg-primary text-white">
					<h5 class="mb-0"><i class="bi bi-calendar-plus me-2"></i>Schedule Settings</h5>
				</div>
				<div class="card-body p-4">
					<form action="{{ route('reminders.schedule.store') }}" method="POST" id="scheduleForm">
						@csrf

						{{-- Schedule Details --}}
						<div class="row">
							<div class="col-md-6 mb-3">
								<label class="form-label fw-semibold">
									<i class="bi bi-calendar3 me-2"></i>Schedule Date & Time *
								</label>
								<input type="datetime-local" name="scheduled_at" class="form-control" required>
							</div>
							<div class="col-md-6 mb-3">
								<label class="form-label fw-semibold">
									<i class="bi bi-repeat me-2"></i>Frequency *
								</label>
								<select name="frequency" class="form-select" required id="frequencySelect">
									<option value="once">Once - Send only one time</option>
									<option value="daily">Daily - Send every day</option>
									<option value="weekly">Weekly - Send every week</option>
									<option value="monthly">Monthly - Send every month</option>
								</select>
								<small class="text-muted" id="frequencyHelp">
									<i class="bi bi-info-circle me-1"></i>Send reminder one time only
								</small>
							</div>
						</div>

						{{-- Category --}}
						<div class="mb-3">
							<label class="form-label fw-semibold">
								<i class="bi bi-tags me-2"></i>Reminder Category (Optional)
							</label>
							<select name="reminder_category_id" class="form-select">
								<option value="">No Category</option>
								@foreach($categories as $category)
									<option value="{{ $category->id }}">{{ $category->name }}</option>
								@endforeach
							</select>
						</div>

						{{-- Message Content --}}
						<div class="border-top pt-4 mb-3">
							<div class="mb-3">
								<label class="form-label fw-semibold">
									<i class="bi bi-card-heading me-2"></i>Title *
								</label>
								<input type="text" name="title" class="form-control" placeholder="Reminder title" required>
							</div>
							<div class="mb-3">
								<label class="form-label fw-semibold">
									<i class="bi bi-chat-dots me-2"></i>Message *
								</label>
								<textarea name="message" class="form-control" rows="4" placeholder="Reminder message" required></textarea>
							</div>
						</div>

						{{-- Filters --}}
						<div class="border-top pt-4 mb-3">
							<h6 class="fw-bold mb-3">Filters (Optional)</h6>
							<div class="row">
								<div class="col-md-6 mb-3">
									<label class="form-label">Gender</label>
									<select name="gender" class="form-select">
										<option value="">All</option>
										<option value="male">Male</option>
										<option value="female">Female</option>
									</select>
								</div>
								<div class="col-md-3 mb-3">
									<label class="form-label">Min Age</label>
									<input type="number" name="min_age" class="form-control" min="0" max="200">
								</div>
								<div class="col-md-3 mb-3">
									<label class="form-label">Max Age</label>
									<input type="number" name="max_age" class="form-control" min="0" max="200">
								</div>
							</div>
							<div class="row">
								<div class="col-md-6 mb-3">
									<label class="form-label">District</label>
									<select name="zila_id" id="zila_id" class="form-select">
										<option value="">All Districts</option>
										@foreach($zilas as $zila)
											<option value="{{ $zila->id }}">{{ $zila->name }}</option>
										@endforeach
									</select>
								</div>
								<div class="col-md-6 mb-3">
									<label class="form-label">Upazila</label>
									<select name="upazila_id" id="upazila_id" class="form-select">
										<option value="">All Upazilas</option>
									</select>
								</div>
							</div>
						</div>

						<div class="d-grid gap-2">
							<button type="submit" class="btn btn-primary btn-lg">
								<i class="bi bi-calendar-check me-2"></i>Schedule Reminder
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

	function filterUpazilas(zilaId) {
		const upazilaSelect = document.getElementById('upazila_id');
		upazilaSelect.innerHTML = '<option value="">All Upazilas</option>';

		allUpazilas.forEach(function(upazila) {
			if (upazila.zila_id == zilaId) {
				const option = document.createElement('option');
				option.value = upazila.id;
				option.textContent = upazila.name;
				upazilaSelect.appendChild(option);
			}
		});
	}

	// Frequency help text
	const frequencyMessages = {
		'once': '<i class="bi bi-info-circle me-1"></i>Send reminder one time only',
		'daily': '<i class="bi bi-info-circle me-1"></i>Send this reminder every day at the scheduled time',
		'weekly': '<i class="bi bi-info-circle me-1"></i>Send this reminder every week (7 days after last sent)',
		'monthly': '<i class="bi bi-info-circle me-1"></i>Send this reminder every month (30 days after last sent)'
	};

	document.getElementById('frequencySelect').addEventListener('change', function() {
		document.getElementById('frequencyHelp').innerHTML = frequencyMessages[this.value];
	});

	document.getElementById('zila_id').addEventListener('change', function() {
		filterUpazilas(this.value);
	});

	document.getElementById('scheduleForm').addEventListener('submit', function(e) {
		const minAge = parseInt(document.querySelector('[name="min_age"]').value);
		const maxAge = parseInt(document.querySelector('[name="max_age"]').value);

		if (minAge && maxAge && minAge > maxAge) {
			e.preventDefault();
			alert('Minimum age cannot be greater than maximum age');
			return false;
		}
	});
</script>
@endpush
@endsection

