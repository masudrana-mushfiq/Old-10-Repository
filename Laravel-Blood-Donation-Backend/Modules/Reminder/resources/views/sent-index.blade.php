@extends('dashboard::components.layouts.dashboard')

@section('content')
<div class="container-fluid py-4">
	<div class="row mb-4">
		<div class="col-12">
			<div class="d-flex justify-content-between align-items-center">
				<div>
					<h2 class="h3 mb-1 fw-bold">Sent Reminders</h2>
					<p class="text-muted mb-0">View all reminder notification history</p>
				</div>
				<div class="d-flex gap-2">
					<a href="{{ route('reminders.send') }}" class="btn btn-success">
						<i class="bi bi-send-fill me-2"></i>Send New
					</a>
					<a href="{{ route('reminders.scheduled.index') }}" class="btn btn-outline-primary">
						<i class="bi bi-calendar me-2"></i>Scheduled
					</a>
				</div>
			</div>
		</div>
	</div>

	<div class="row">
		<div class="col-12">
			<div class="card shadow-sm border-0">
				<div class="card-header bg-secondary text-white">
					<h5 class="mb-0"><i class="bi bi-clock-history me-2"></i>Sent Reminders History</h5>
				</div>
				<div class="card-body p-0">
					<div class="table-responsive">
						<table class="table table-hover mb-0">
							<thead class="table-light">
								<tr>
									<th>Title</th>
									<th>Message</th>
									<th>Category</th>
									<th>Sent To</th>
									<th>Target Users</th>
									<th>Type</th>
									<th>Sent At</th>
								</tr>
							</thead>
							<tbody>
								@forelse($sentReminders as $reminder)
									<tr>
										<td><strong>{{ $reminder->title }}</strong></td>
										<td>
											<div class="text-truncate" style="max-width: 250px;">
												{{ Str::limit($reminder->message, 60) }}
											</div>
										</td>
										<td>
											@if($reminder->category_name)
												<span class="badge bg-primary">{{ $reminder->category_name }}</span>
											@else
												<span class="text-muted">All Categories</span>
											@endif
										</td>
										<td>
											<span class="badge bg-success">
												{{ number_format($reminder->total_sent) }} notifications
											</span>
										</td>
										<td>
											<span class="badge bg-info">
												{{ number_format($reminder->target_user_count) }} users
											</span>
										</td>
										<td>
											<span class="badge bg-{{ $reminder->send_type == 'instant' ? 'success' : 'warning' }}">
												{{ ucfirst($reminder->send_type) }}
											</span>
										</td>
										<td>
											<div>{{ $reminder->created_at->format('M d, Y') }}</div>
											<small class="text-muted">{{ $reminder->created_at->format('h:i A') }}</small>
										</td>
									</tr>
								@empty
									<tr>
										<td colspan="7" class="text-center py-5 text-muted">
											<i class="bi bi-inbox fs-1"></i>
											<p class="mt-3">No reminders sent yet</p>
											<a href="{{ route('reminders.send') }}" class="btn btn-success btn-sm">
												<i class="bi bi-bell me-2"></i>Send Your First Reminder
											</a>
										</td>
									</tr>
								@endforelse
							</tbody>
						</table>
					</div>
				</div>
				@if($sentReminders->hasPages())
					<div class="card-footer">
						{{ $sentReminders->links() }}
					</div>
				@endif
			</div>
		</div>
	</div>
</div>
@endsection

