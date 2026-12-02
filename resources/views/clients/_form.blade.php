@csrf
<div class="row g-3">
    <div class="col-md-4">
        <label class="form-label">Client code</label>
        <input type="text" name="client_code" class="form-control" value="{{ old('client_code', $client->client_code) }}" placeholder="Auto-generated if blank">
    </div>
    <div class="col-md-8">
        <label class="form-label">Company name <span class="text-danger">*</span></label>
        <input type="text" name="company_name" class="form-control" value="{{ old('company_name', $client->company_name) }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Contact person</label>
        <input type="text" name="contact_person" class="form-control" value="{{ old('contact_person', $client->contact_person) }}">
    </div>
    <div class="col-md-6">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email', $client->email) }}">
    </div>
    <div class="col-md-4">
        <label class="form-label">Phone</label>
        <input type="text" name="phone" class="form-control" value="{{ old('phone', $client->phone) }}">
    </div>
    <div class="col-md-4">
        <label class="form-label">Tax number</label>
        <input type="text" name="tax_number" class="form-control" value="{{ old('tax_number', $client->tax_number) }}">
    </div>
    <div class="col-md-4">
        <label class="form-label">Status</label>
        <select name="status" class="form-select">
            @foreach (['active', 'inactive'] as $s)
                <option value="{{ $s }}" @selected(old('status', $client->status) === $s)>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-12">
        <label class="form-label">Address</label>
        <textarea name="address" rows="2" class="form-control">{{ old('address', $client->address) }}</textarea>
    </div>
</div>
<div class="mt-4 d-flex gap-2">
    <button class="btn btn-primary">Save</button>
    <a href="{{ route('clients.index') }}" class="btn btn-outline-secondary">Cancel</a>
</div>
