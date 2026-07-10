@extends('dashboard::components.layouts.dashboard')

@section('content')
<div class="container-fluid py-4">
	<!-- Header -->
	<div class="row mb-4">
		<div class="col-12">
			<div class="d-flex justify-content-between align-items-center">
				<div>
					<h2 class="h3 mb-1 fw-bold">Scheduled Reminders</h2>
					<p class="text-muted mb-0">Manage your scheduled notification campaigns</p>
				</div>
				<div class="d-flex gap-2">
					<a href="{{ route('reminders.send') }}" class="btn btn-outline-success">
						<i class="bi bi-bell-fill me-2"></i>Send Instant
					</a>
					<a href="{{ route('reminders.schedule.create') }}" class="btn btn-success">
						<i class="bi bi-plus-circle me-2"></i>New Schedule
					</a>
				</div>
			</div>
		</div>
	</div>

	@if(session('success'))
		<div class="alert alert-success alert-dismissible fade show">
			<i class="bi bi-check-circle me-2"></i>{{ session('success') }}
			@if(session('schedule_info'))
				<br><small>{{ session('schedule_info') }}</small>
			@endif
			<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
		</div>
	@endif

	<div class="row">
		<div class="col-12">
			<div class="card shadow-sm border-0">
				<div class="card-header bg-primary text-white">
					<h5 class="mb-0"><i class="bi bi-calendar-check me-2"></i>All Scheduled Reminders</h5>
				</div>
				<div class="card-body p-0">
					<div class="table-responsive">
						<table class="table table-hover mb-0">
							<thead class="table-light">
								<tr>
									<th>Title</th>
									<th>Message</th>
									<th>Frequency</th>
									<th>Next Send</th>
									<th>Sent Count</th>
									<th>Status</th>
									<th>Actions</th>
								</tr>
							</thead>
							<tbody>
								@forelse($scheduledReminders as $reminder)
									<tr>
										<td>
											<strong>{{ $reminder->title }}</strong>
											@if($reminder->category)
												<br><small class="text-muted">Category: {{ $reminder->category->name }}</small>
											@endif
										</td>
										<td>
											<div class="text-truncate" style="max-width: 200px;">
												{{ Str::limit($reminder->message, 50) }}
											</div>
										</td>
										<td>
											<span class="badge bg-info">{{ ucfirst($reminder->frequency) }}</span>
										</td>
										<td>
											@if($reminder->next_send_at)
												@php
													// Convert from UTC (stored time) to Bangladesh timezone for display
													$local = $reminder->next_send_at->copy()->timezone('Asia/Dhaka');
												@endphp
												<div>{{ $local->format('M d, Y g:i A') }}</div>
												<small class="text-muted">{{ $local->diffForHumans() }}</small>
											@else
												<span class="text-muted">Not scheduled</span>
											@endif
										</td>
										<td>
											<span class="badge bg-secondary">{{ $reminder->total_sent_count }}</span>
										</td>
										<td>
											<span class="badge bg-{{ $reminder->status['class'] }}">
												{{ $reminder->status['text'] }}
											</span>
										</td>
										<td>
											<div class="btn-group btn-group-sm">
												<form action="{{ route('reminders.schedule.toggle', $reminder->id) }}" method="POST" class="d-inline">
													@csrf
													<button type="submit" class="btn btn-outline-{{ $reminder->is_active ? 'warning' : 'success' }}" title="{{ $reminder->is_active ? 'Deactivate' : 'Activate' }}">
														<i class="bi bi-toggle-{{ $reminder->is_active ? 'on' : 'off' }}"></i>
													</button>
												</form>
												<form action="{{ route('reminders.schedule.destroy', $reminder->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this scheduled reminder?');">
													@csrf
													@method('DELETE')
													<button type="submit" class="btn btn-outline-danger" title="Delete">
														<i class="bi bi-trash"></i>
													</button>
												</form>
											</div>
										</td>
									</tr>
								@empty
									<tr>
										<td colspan="7" class="text-center py-5 text-muted">
											<i class="bi bi-inbox fs-1"></i>
											<p class="mt-3">No scheduled reminders yet</p>
											<a href="{{ route('reminders.schedule.create') }}" class="btn btn-success btn-sm">
												<i class="bi bi-plus-circle me-2"></i>Create First Schedule
											</a>
										</td>
									</tr>
								@endforelse
							</tbody>
						</table>
					</div>
				</div>
				@if($scheduledReminders->hasPages())
					<div class="card-footer">
						{{ $scheduledReminders->links() }}
					</div>
				@endif
			</div>
		</div>
	</div>
</div>
@endsection

