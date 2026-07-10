@extends('dashboard::components.layouts.dashboard')

@section('content')
<div class="container-fluid py-4">
	<!-- Header -->
	<div class="row mb-4">
		<div class="col-12">
			<div class="d-flex justify-content-between align-items-center">
				<div>
					<h2 class="h3 mb-1 fw-bold">Edit App Version</h2>
					<p class="text-muted mb-0">Update app version information</p>
				</div>
				<a href="{{ route('app-versions.index', ['platform' => $version->platform]) }}" class="btn btn-secondary">
					<i class="bi bi-arrow-left me-2"></i>Back to Versions
				</a>
			</div>
		</div>
	</div>

	<div class="row">
		<div class="col-lg-10 col-xl-8 mx-auto">
			<div class="card shadow-sm border-0">
				<div class="card-header bg-primary text-white">
					<h5 class="mb-0"><i class="bi bi-pencil me-2"></i>App Version Information</h5>
				</div>

				<div class="card-body p-4">
					<form action="{{ route('app-versions.update', $version->id) }}" method="POST" enctype="multipart/form-data">
						@csrf
						@method('PUT')

						<!-- Platform Display (Read-only) -->
						<div class="mb-4">
							<label class="form-label fw-semibold">Platform</label>
							<input type="text" class="form-control" value="{{ ucfirst($version->platform) }}" readonly>
							<small class="text-muted">Platform cannot be changed after creation</small>
						</div>

						<!-- Version Information -->
						<h6 class="fw-bold mb-3 border-bottom pb-2"><i class="bi bi-info-circle me-2 text-primary"></i>Version Information</h6>

						<div class="row mb-3">
							<div class="col-md-6">
								<label class="form-label fw-semibold">Version Name *</label>
								<input type="text" name="version" class="form-control @error('version') is-invalid @enderror"
									placeholder="e.g., 1.0.0, 1.1.0" required value="{{ old('version', $version->version) }}">
								@error('version')
									<small class="text-danger">{{ $message }}</small>
								@enderror
							</div>

							<div class="col-md-6">
								<label class="form-label fw-semibold">Version Code *</label>
								<input type="number" name="version_code" class="form-control @error('version_code') is-invalid @enderror"
									placeholder="e.g., 1, 2, 3" required min="1" value="{{ old('version_code', $version->version_code) }}">
								@error('version_code')
									<small class="text-danger">{{ $message }}</small>
								@enderror
							</div>
						</div>

						<!-- Current APK File -->
						<div class="mb-3">
							<label class="form-label fw-semibold">Current APK/IPA File</label>
							@if($version->download_url)
								<div class="alert alert-info">
									<i class="bi bi-file-earmark-arrow-down me-2"></i>
									<a href="{{ $version->download_url }}" target="_blank" class="text-decoration-none">
										Current file: {{ basename($version->download_url) }}
									</a>
									@if($version->file_size)
										<small class="d-block text-muted mt-1">
											Size: {{ number_format($version->file_size / 1048576, 2) }} MB
										</small>
									@endif
								</div>
							@else
								<div class="alert alert-warning">
									<i class="bi bi-exclamation-triangle me-2"></i>No file uploaded
								</div>
							@endif
						</div>

						<!-- Upload Type Selection -->
						<div class="mb-3">
							<label class="form-label fw-semibold">Update Method</label>
							<div class="btn-group w-100" role="group">
								<input type="radio" class="btn-check" name="upload_type" id="upload_type_file" value="file" {{ old('upload_type', 'file') == 'file' ? 'checked' : '' }} onchange="toggleUploadType()">
								<label class="btn btn-outline-primary" for="upload_type_file">
									<i class="bi bi-upload me-2"></i>Upload New File
								</label>
								<input type="radio" class="btn-check" name="upload_type" id="upload_type_url" value="url" {{ old('upload_type') == 'url' ? 'checked' : '' }} onchange="toggleUploadType()">
								<label class="btn btn-outline-primary" for="upload_type_url">
									<i class="bi bi-link-45deg me-2"></i>Update URL
								</label>
							</div>
							<small class="text-muted">Leave both empty to keep current file/URL</small>
						</div>

						<!-- New APK File Upload (Optional) -->
						<div class="mb-4" id="file_upload_section">
							<label class="form-label fw-semibold">Upload New APK/IPA File (Optional)</label>
							<div class="border rounded p-3 text-center" style="background-color: #f8f9fa;">
								<input type="file" name="apk_file" id="apk_file"
									class="form-control @error('apk_file') is-invalid @enderror"
									accept=".apk,.ipa">
								@error('apk_file')
									<small class="text-danger d-block mt-2">{{ $message }}</small>
								@enderror
								<div id="fileInfo" class="mt-2" style="display: none;">
									<small class="text-muted">
										<span id="fileName"></span> (<span id="fileSize"></span>)
									</small>
								</div>
							</div>
							<small class="text-muted">Leave empty to keep current file. Max size: 100MB</small>
						</div>

						<!-- Download URL Update (Optional) -->
						<div class="mb-4" id="url_upload_section" style="display: none;">
							<label class="form-label fw-semibold">Download URL</label>
							<input type="url" name="download_url" id="download_url"
								class="form-control @error('download_url') is-invalid @enderror"
								placeholder="https://drive.google.com/uc?export=download&id=FILE_ID"
								value="{{ old('download_url', $version->download_url) }}">
							@error('download_url')
								<small class="text-danger">{{ $message }}</small>
							@enderror
							<small class="text-muted">Enter new download URL or leave to keep current</small>
						</div>

						<!-- Location (Optional) -->
						<h6 class="fw-bold mb-3 mt-4 border-top pt-3"><i class="bi bi-geo-alt me-2 text-primary"></i>Location (Optional)</h6>
						<p class="text-muted small mb-3">Leave empty for global version. Select location to target specific area.</p>

						<div class="row mb-3">
							<div class="col-md-6">
								<label class="form-label fw-semibold">District (Zila)</label>
								<select name="zila_id" id="zila_id" class="form-select @error('zila_id') is-invalid @enderror">
									<option value="">-- Select District (Global) --</option>
									@foreach($zilas as $zila)
									<option value="{{ $zila->id }}" {{ old('zila_id', $version->zila_id) == $zila->id ? 'selected' : '' }}>
										{{ $zila->name }}
									</option>
									@endforeach
								</select>
								@error('zila_id')
									<small class="text-danger">{{ $message }}</small>
								@enderror
							</div>

							<div class="col-md-6">
								<label class="form-label fw-semibold">Upazila</label>
								<select name="upazila_id" id="upazila_id" class="form-select @error('upazila_id') is-invalid @enderror">
									<option value="">-- Select District First --</option>
								</select>
								@error('upazila_id')
									<small class="text-danger">{{ $message }}</small>
								@enderror
							</div>
						</div>

						<!-- Android Version Targeting (Only for Android) -->
						<div id="androidVersionSection" style="display: none;">
							<h6 class="fw-bold mb-3 mt-4 border-top pt-3"><i
									class="bi bi-phone me-2 text-info"></i>Android Version Targeting</h6>

							<div class="alert alert-info">
								<i class="bi bi-info-circle me-2"></i>
								<strong>Optional:</strong> Target specific Android OS versions. Leave empty for all Android versions.
							</div>

							<div class="row">
								<div class="col-md-4">
									<label class="form-label fw-semibold">Min Android Version</label>
									<select name="min_android_version" id="min_android_version"
										class="form-select @error('min_android_version') is-invalid @enderror">
										<option value="">-- All Versions --</option>
										<option value="5" {{ old('min_android_version', $version->min_android_version) == '5' ? 'selected' : '' }}>Android 5.0 (Lollipop)</option>
										<option value="6" {{ old('min_android_version', $version->min_android_version) == '6' ? 'selected' : '' }}>Android 6.0 (Marshmallow)</option>
										<option value="7" {{ old('min_android_version', $version->min_android_version) == '7' ? 'selected' : '' }}>Android 7.0 (Nougat)</option>
										<option value="8" {{ old('min_android_version', $version->min_android_version) == '8' ? 'selected' : '' }}>Android 8.0 (Oreo)</option>
										<option value="9" {{ old('min_android_version', $version->min_android_version) == '9' ? 'selected' : '' }}>Android 9.0 (Pie)</option>
										<option value="10" {{ old('min_android_version', $version->min_android_version) == '10' ? 'selected' : '' }}>Android 10</option>
										<option value="11" {{ old('min_android_version', $version->min_android_version) == '11' ? 'selected' : '' }}>Android 11</option>
										<option value="12" {{ old('min_android_version', $version->min_android_version) == '12' ? 'selected' : '' }}>Android 12</option>
										<option value="13" {{ old('min_android_version', $version->min_android_version) == '13' ? 'selected' : '' }}>Android 13</option>
										<option value="14" {{ old('min_android_version', $version->min_android_version) == '14' ? 'selected' : '' }}>Android 14</option>
										<option value="15" {{ old('min_android_version', $version->min_android_version) == '15' ? 'selected' : '' }}>Android 15</option>
									</select>
									@error('min_android_version')
										<small class="text-danger">{{ $message }}</small>
									@enderror
								</div>

								<div class="col-md-4">
									<label class="form-label fw-semibold">Max Android Version</label>
									<select name="max_android_version" id="max_android_version"
										class="form-select @error('max_android_version') is-invalid @enderror">
										<option value="">-- All Versions --</option>
										<option value="5" {{ old('max_android_version', $version->max_android_version) == '5' ? 'selected' : '' }}>Android 5.0 (Lollipop)</option>
										<option value="6" {{ old('max_android_version', $version->max_android_version) == '6' ? 'selected' : '' }}>Android 6.0 (Marshmallow)</option>
										<option value="7" {{ old('max_android_version', $version->max_android_version) == '7' ? 'selected' : '' }}>Android 7.0 (Nougat)</option>
										<option value="8" {{ old('max_android_version', $version->max_android_version) == '8' ? 'selected' : '' }}>Android 8.0 (Oreo)</option>
										<option value="9" {{ old('max_android_version', $version->max_android_version) == '9' ? 'selected' : '' }}>Android 9.0 (Pie)</option>
										<option value="10" {{ old('max_android_version', $version->max_android_version) == '10' ? 'selected' : '' }}>Android 10</option>
										<option value="11" {{ old('max_android_version', $version->max_android_version) == '11' ? 'selected' : '' }}>Android 11</option>
										<option value="12" {{ old('max_android_version', $version->max_android_version) == '12' ? 'selected' : '' }}>Android 12</option>
										<option value="13" {{ old('max_android_version', $version->max_android_version) == '13' ? 'selected' : '' }}>Android 13</option>
										<option value="14" {{ old('max_android_version', $version->max_android_version) == '14' ? 'selected' : '' }}>Android 14</option>
										<option value="15" {{ old('max_android_version', $version->max_android_version) == '15' ? 'selected' : '' }}>Android 15</option>
									</select>
									@error('max_android_version')
										<small class="text-danger">{{ $message }}</small>
									@enderror
								</div>

								<div class="col-md-4">
									<label class="form-label fw-semibold">Specific Versions (Optional)</label>
									<input type="text" name="supported_android_versions_input" id="supported_android_versions_input"
										class="form-control @error('supported_android_versions') is-invalid @enderror"
										placeholder="e.g., 8,9,11 (comma-separated)"
										value="{{ old('supported_android_versions_input', $version->supported_android_versions ? implode(',', $version->supported_android_versions) : '') }}">
									@error('supported_android_versions')
										<small class="text-danger">{{ $message }}</small>
									@enderror
									<small class="text-muted">Comma-separated list (e.g., 8,9,11). Overrides min/max if set.</small>
								</div>
							</div>
						</div>

						<!-- Device ABI Targeting (Only for Android) -->
						<div id="deviceAbiSection" style="display: {{ $version->platform === 'android' ? 'block' : 'none' }};">
							<h6 class="fw-bold mb-3 mt-4 border-top pt-3"><i class="bi bi-cpu me-2 text-warning"></i>Device ABI Targeting</h6>

							<div class="alert alert-warning">
								<i class="bi bi-info-circle me-2"></i>
								<strong>Optional:</strong> Target specific device architectures. Leave empty for global version (works on all architectures).
							</div>

							<div class="mb-3">
								<label class="form-label fw-semibold">Device ABI</label>
								<select name="device_abi" id="device_abi"
									class="form-select @error('device_abi') is-invalid @enderror">
									<option value="">-- Global (All Architectures) --</option>
									<option value="arm64-v8a" {{ old('device_abi', $version->device_abi) == 'arm64-v8a' ? 'selected' : '' }}>
										64-bit ARM (arm64-v8a) - Most modern devices
									</option>
									<option value="armeabi-v7a" {{ old('device_abi', $version->device_abi) == 'armeabi-v7a' ? 'selected' : '' }}>
										32-bit ARM (armeabi-v7a) - Older devices
									</option>
									<option value="x86" {{ old('device_abi', $version->device_abi) == 'x86' ? 'selected' : '' }}>
										x86 - Emulators and some tablets
									</option>
								</select>
								@error('device_abi')
									<small class="text-danger">{{ $message }}</small>
								@enderror
								<small class="text-muted">If user doesn't send device_abi, they will get global versions only.</small>
							</div>
						</div>

						<!-- Update Settings -->
						<h6 class="fw-bold mb-3 mt-4 border-top pt-3"><i class="bi bi-gear me-2 text-primary"></i>Update Settings</h6>

						<div class="mb-3">
							<label class="form-label fw-semibold">Update Type *</label>
							<select name="update_type" class="form-select @error('update_type') is-invalid @enderror" required>
								<option value="optional" {{ old('update_type', $version->update_type) == 'optional' ? 'selected' : '' }}>Optional (User can skip)</option>
								<option value="force" {{ old('update_type', $version->update_type) == 'force' ? 'selected' : '' }}>Force Update (User must update)</option>
							</select>
							@error('update_type')
								<small class="text-danger">{{ $message }}</small>
							@enderror
						</div>

						<!-- Changelog -->
						<div class="mb-3">
							<label class="form-label fw-semibold">Changelog</label>
							<textarea name="changelog" class="form-control @error('changelog') is-invalid @enderror" rows="3"
								placeholder="Brief summary of changes">{{ old('changelog', $version->changelog) }}</textarea>
							@error('changelog')
								<small class="text-danger">{{ $message }}</small>
							@enderror
						</div>

						<!-- Release Notes -->
						<div class="mb-3">
							<label class="form-label fw-semibold">Release Notes</label>
							<textarea name="release_notes" class="form-control @error('release_notes') is-invalid @enderror" rows="5"
								placeholder="Detailed release notes...">{{ old('release_notes', $version->release_notes) }}</textarea>
							@error('release_notes')
								<small class="text-danger">{{ $message }}</small>
							@enderror
						</div>

						<!-- Active Status -->
						<div class="mb-3">
							<div class="form-check form-switch">
								<input class="form-check-input" type="checkbox" name="is_active" id="is_active"
									value="1" {{ old('is_active', $version->is_active) ? 'checked' : '' }}>
								<label class="form-check-label" for="is_active">
									Active (Version will be available for updates)
								</label>
							</div>
						</div>

						<!-- Submit Button -->
						<div class="d-grid gap-2 mt-4">
							<button type="submit" class="btn btn-primary btn-lg">
								<i class="bi bi-check-circle me-2"></i>Update App Version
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
	const oldZilaId = @json(old('zila_id', $version->zila_id ?? ''));
	const oldUpazilaId = @json(old('upazila_id', $version->upazila_id ?? ''));

	function toggleUploadType() {
		const uploadType = document.querySelector('input[name="upload_type"]:checked').value;
		const fileSection = document.getElementById('file_upload_section');
		const urlSection = document.getElementById('url_upload_section');

		if (uploadType === 'file') {
			fileSection.style.display = 'block';
			urlSection.style.display = 'none';
		} else {
			fileSection.style.display = 'none';
			urlSection.style.display = 'block';
		}
	}


	// Initialize upload type based on current value
	document.addEventListener('DOMContentLoaded', function() {
		const uploadType = document.querySelector('input[name="upload_type"]:checked');
		if (uploadType) {
			toggleUploadType();
		}
	});

	document.getElementById('apk_file').addEventListener('change', function(e) {
		const file = e.target.files[0];
		if (file) {
			const fileInfo = document.getElementById('fileInfo');
			const fileName = document.getElementById('fileName');
			const fileSize = document.getElementById('fileSize');

			fileName.textContent = file.name;
			fileSize.textContent = (file.size / 1048576).toFixed(2) + ' MB';
			fileInfo.style.display = 'block';
		} else {
			document.getElementById('fileInfo').style.display = 'none';
		}
	});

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

	// Show/hide Android version section based on platform
	function toggleAndroidVersionSection() {
		const platform = document.getElementById('platform').value;
		const androidSection = document.getElementById('androidVersionSection');
		if (platform === 'android') {
			androidSection.style.display = 'block';
		} else {
			androidSection.style.display = 'none';
		}
	}

	document.getElementById('platform').addEventListener('change', toggleAndroidVersionSection);
	toggleAndroidVersionSection(); // Initial check

	// Convert supported_android_versions_input to JSON array before form submission
	document.querySelector('form').addEventListener('submit', function(e) {
		const supportedVersionsInput = document.getElementById('supported_android_versions_input');
		if (supportedVersionsInput && supportedVersionsInput.value.trim()) {
			const versions = supportedVersionsInput.value.split(',').map(v => parseInt(v.trim())).filter(v => !isNaN(v));
			// Create a hidden input with the JSON array
			const hiddenInput = document.createElement('input');
			hiddenInput.type = 'hidden';
			hiddenInput.name = 'supported_android_versions';
			hiddenInput.value = JSON.stringify(versions);
			this.appendChild(hiddenInput);
		}
	});
</script>
@endpush
@endsection

