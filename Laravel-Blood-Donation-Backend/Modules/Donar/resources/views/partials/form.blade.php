<div class="row g-3">
    <div class="col-md-6">
        <label for="name" class="form-label">Full Name</label>
        <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $donar->name ?? '') }}" placeholder="Enter full name" required>
        @error('name')<div class="text-danger small">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="phone_number" class="form-label">Phone Number</label>
        <input type="text" name="phone_number" id="phone_number" class="form-control" value="{{ old('phone_number', $donar->phone_number ?? '') }}" placeholder="01XXXXXXXXX" required>
        @error('phone_number')<div class="text-danger small">{{ $message }}</div>@enderror
    </div>

    @php($isEdit = isset($donar) && $donar)
    <div class="col-md-6">
        <label for="password" class="form-label">Password {{ $isEdit ? '(leave blank to keep unchanged)' : '' }}</label>
        <input type="password" name="password" id="password" class="form-control" {{ $isEdit ? '' : 'required' }} autocomplete="new-password">
        @error('password')<div class="text-danger small">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="password_confirmation" class="form-label">Confirm Password {{ $isEdit ? '' : '*' }}</label>
        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" {{ $isEdit ? '' : 'required' }} autocomplete="new-password">
    </div>

    <div class="col-md-4">
        <label for="blood_group" class="form-label">Blood Group</label>
        <select name="blood_group" id="blood_group" class="form-select" required>
            @php($groups = ['A+','A-','B+','B-','AB+','AB-','O+','O-'])
            <option value="">Select</option>
            @foreach($groups as $group)
                <option value="{{ $group }}" {{ old('blood_group', (isset($donar->donar) ? $donar->donar->blood_group : '')) === $group ? 'selected' : '' }}>{{ $group }}</option>
            @endforeach
        </select>
        @error('blood_group')<div class="text-danger small">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="gender" class="form-label">Gender</label>
        <select name="gender" id="gender" class="form-select" required>
            @php($genders = ['male' => 'Male', 'female' => 'Female', 'other' => 'Other'])
            <option value="">Select</option>
            @foreach($genders as $value => $label)
                <option value="{{ $value }}" {{ old('gender', $donar->gender ?? '') === $value ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        @error('gender')<div class="text-danger small">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="date_of_birth" class="form-label">Date of Birth</label>
        <input type="date" name="date_of_birth" id="date_of_birth" class="form-control" value="{{ old('date_of_birth', isset($donar->date_of_birth) ? \Illuminate\Support\Carbon::parse($donar->date_of_birth)->toDateString() : '') }}" required>
        @error('date_of_birth')<div class="text-danger small">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="zila_id" class="form-label">Zila</label>
        <select name="zila_id" id="zila_id" class="form-select" required>
            <option value="">Select Zila</option>
            @foreach(($zilas ?? []) as $zila)
                <option value="{{ $zila->id }}" {{ (string) old('zila_id', $donar->zila_id ?? '') === (string) $zila->id ? 'selected' : '' }}>{{ $zila->name }}</option>
            @endforeach
        </select>
        @error('zila_id')<div class="text-danger small">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="upazila_id" class="form-label">Upazila</label>
        <select name="upazila_id" id="upazila_id" class="form-select" required>
            <option value="">Select Upazila</option>
            @foreach(($upazilas ?? []) as $upazila)
                <option value="{{ $upazila->id }}" {{ (string) old('upazila_id', $donar->upazila_id ?? '') === (string) $upazila->id ? 'selected' : '' }}>{{ $upazila->name }}</option>
            @endforeach
        </select>
        @error('upazila_id')<div class="text-danger small">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="last_donated_at" class="form-label">Last Donated At</label>
        <input type="date" name="last_donated_at" id="last_donated_at" class="form-control" value="{{ old('last_donated_at', isset($donar->donar) && $donar->donar->last_donation_date ? \Illuminate\Support\Carbon::parse($donar->donar->last_donation_date)->toDateString() : '') }}">
        @error('last_donated_at')<div class="text-danger small">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6 d-flex align-items-center">
        <div class="form-check mt-4">
            <input class="form-check-input" type="checkbox" value="1" id="is_available" name="is_available" {{ old('is_available', (isset($donar->donar) ? $donar->donar->available : false)) ? 'checked' : '' }}>
            <label class="form-check-label" for="is_available">
                Available for Donation
            </label>
        </div>
    </div>

    @if($isEdit)
    <div class="col-md-6">
        <label for="status" class="form-label">Status</label>
        <select name="status" id="status" class="form-select">
            <option value="pending" {{ old('status', (isset($donar->donar) ? $donar->donar->status : 'pending')) == 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="approved" {{ old('status', (isset($donar->donar) ? $donar->donar->status : 'pending')) == 'approved' ? 'selected' : '' }}>Approved</option>
            <option value="rejected" {{ old('status', (isset($donar->donar) ? $donar->donar->status : 'pending')) == 'rejected' ? 'selected' : '' }}>Rejected</option>
        </select>
        @error('status')<div class="text-danger small">{{ $message }}</div>@enderror
    </div>
    @endif

</div>

