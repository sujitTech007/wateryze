
@php($site = $site ?? null)

<div class="row g-3">

    <div class="col-md-6">
        <label for="site-name" class="form-label">Site name <span class="text-danger">*</span></label>
        <input id="site-name" class="form-control @error('name') is-invalid @enderror" name="name"
            value="{{ old('name', $site?->name) }}" maxlength="255" required
            data-site-name-url="{{ route('user.site-locations.check-name') }}"
            data-site-id="{{ $site?->id }}" aria-describedby="site-name-feedback">
        <div id="site-name-feedback" class="invalid-feedback" role="status" aria-live="polite">
            @error('name')
                {{ $message }}
            @enderror
        </div>
    </div>

    <div class="col-md-6">
        <label class="form-label">Facility type</label>
        <input class="form-control @error('facility_type') is-invalid @enderror" name="facility_type"
            value="{{ old('facility_type', $site?->facility_type) }}" maxlength="120" placeholder="e.g. Brewery, spa, or treatment plant">
        @error('facility_type')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label class="form-label">Street address <span class="text-danger">*</span></label>
        <input class="form-control @error('address') is-invalid @enderror" name="address"
            value="{{ old('address', $site?->address) }}" maxlength="255" autocomplete="street-address" data-google-address-autocomplete required>
        @error('address')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        <div class="form-text">Enter an address and select a Google suggestion to fill in its location details. You can also enter the details manually.</div>
    </div>

    <div class="col-md-4">
        <label class="form-label">City <span class="text-danger">*</span></label>
        <input class="form-control @error('city') is-invalid @enderror" name="city"
            value="{{ old('city', $site?->city) }}" maxlength="120" autocomplete="address-level2" data-google-address-component="city" required>
        @error('city')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label">Province/state <span class="text-danger">*</span></label>
        <input class="form-control @error('province') is-invalid @enderror" name="province"
            value="{{ old('province', $site?->province) }}" maxlength="100" autocomplete="address-level1" data-google-address-component="province" required>
        @error('province')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label">Postal/ZIP code</label>
        <input class="form-control @error('postal_code') is-invalid @enderror" name="postal_code"
            value="{{ old('postal_code', $site?->postal_code) }}" maxlength="20" autocomplete="postal-code" data-google-address-component="postal_code">
        @error('postal_code')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label">Country <span class="text-danger">*</span></label>
        <input class="form-control @error('country') is-invalid @enderror" name="country"
            value="{{ old('country', $site?->country ?? 'Canada') }}" maxlength="100" autocomplete="country-name" data-google-address-component="country" required>
        @error('country')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label">Treatment capacity (m³/day)</label>
        <input class="form-control @error('capacity') is-invalid @enderror" type="number" step="0.01" min="0.01"
            name="capacity" value="{{ old('capacity', $site?->capacity) }}">
        @error('capacity')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label">Treatment type</label>
        <input class="form-control @error('treatment_type') is-invalid @enderror" name="treatment_type"
            value="{{ old('treatment_type', $site?->treatment_type) }}" maxlength="120">
        @error('treatment_type')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Latitude</label>
        <input class="form-control @error('latitude') is-invalid @enderror" type="number" step="0.0000001" min="-90" max="90"
            name="latitude" value="{{ old('latitude', $site?->latitude) }}">
        @error('latitude')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">Longitude</label>
        <input class="form-control @error('longitude') is-invalid @enderror" type="number" step="0.0000001" min="-180" max="180"
            name="longitude" value="{{ old('longitude', $site?->longitude) }}">
        @error('longitude')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

</div>
