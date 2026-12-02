@extends('layouts.app')

@section('title', 'New Project')

@section('content')
    <h3 class="mb-3">New Project</h3>

    @if ($quotations->isEmpty())
        <div class="alert alert-warning">
            There are no approved quotations without a project. Approve a quotation first
            (<a href="{{ route('quotations.index') }}">go to quotations</a>).
        </div>
    @else
        <div class="card shadow-sm"><div class="card-body">
            <form method="POST" action="{{ route('projects.store') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-12">
                        <label class="form-label">Approved quotation <span class="text-danger">*</span></label>
                        <select name="quotation_id" class="form-select" required>
                            <option value="">Select quotation...</option>
                            @foreach ($quotations as $q)
                                <option value="{{ $q->id }}" @selected((string) old('quotation_id', $selectedQuotationId) === (string) $q->id)>
                                    {{ $q->quotation_number }} - {{ $q->client->company_name }} - {{ number_format($q->total_amount, 2) }}
                                </option>
                            @endforeach
                        </select>
                        <div class="form-text">The client and contract amount are taken from the quotation.</div>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label">Project name <span class="text-danger">*</span></label>
                        <input type="text" name="project_name" class="form-control" value="{{ old('project_name') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            @foreach ($statuses as $s)
                                <option value="{{ $s }}" @selected(old('status', 'planning') === $s)>{{ ucfirst(str_replace('_', ' ', $s)) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Start date</label>
                        <input type="date" name="start_date" class="form-control" value="{{ old('start_date') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Target end date</label>
                        <input type="date" name="target_end_date" class="form-control" value="{{ old('target_end_date') }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Description</label>
                        <textarea name="description" rows="3" class="form-control">{{ old('description') }}</textarea>
                    </div>
                    <div class="col-12">
                        <input type="hidden" name="copy_items" value="0">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="copy_items" value="1" id="copy_items" checked>
                            <label class="form-check-label" for="copy_items">Copy the quotation items as project activities</label>
                        </div>
                    </div>
                </div>
                <div class="mt-4 d-flex gap-2">
                    <button class="btn btn-primary">Create project</button>
                    <a href="{{ route('projects.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div></div>
    @endif
@endsection
