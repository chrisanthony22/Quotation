@extends('layouts.app')

@section('title', $project->project_code)

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <h3 class="mb-0">
            {{ $project->project_name }}
            <small class="text-muted">{{ $project->project_code }}</small>
            <span class="badge text-bg-secondary fs-6">{{ str_replace('_', ' ', $project->status) }}</span>
        </h3>
        <div class="d-flex gap-2">
            <a href="{{ route('projects.edit', $project) }}" class="btn btn-outline-primary">Edit</a>
            <form method="POST" action="{{ route('projects.destroy', $project) }}" onsubmit="return confirm('Delete this project?');">
                @csrf @method('DELETE')
                <button class="btn btn-outline-danger">Delete</button>
            </form>
        </div>
    </div>

    <div class="card shadow-sm mb-3"><div class="card-body">
        <dl class="row mb-0">
            <dt class="col-sm-3">Client</dt>
            <dd class="col-sm-9"><a href="{{ route('clients.show', $project->client) }}">{{ $project->client->company_name }}</a></dd>
            <dt class="col-sm-3">Quotation</dt>
            <dd class="col-sm-9"><a href="{{ route('quotations.show', $project->quotation) }}">{{ $project->quotation->quotation_number }}</a></dd>
            <dt class="col-sm-3">Contract amount</dt>
            <dd class="col-sm-9">{{ number_format($project->contract_amount, 2) }}</dd>
            <dt class="col-sm-3">Start date</dt>
            <dd class="col-sm-9">{{ optional($project->start_date)->format('M d, Y') ?: '-' }}</dd>
            <dt class="col-sm-3">Target end date</dt>
            <dd class="col-sm-9">{{ optional($project->target_end_date)->format('M d, Y') ?: '-' }}</dd>
            <dt class="col-sm-3">Description</dt>
            <dd class="col-sm-9" style="white-space: pre-line;">{{ $project->description ?: '-' }}</dd>
        </dl>
    </div></div>

    <div class="card shadow-sm">
        <div class="card-header">Activities ({{ $project->activities->count() }})</div>
        <div class="table-responsive">
            <table class="table table-sm mb-0">
                <thead class="table-light">
                <tr><th>#</th><th>Activity</th><th>Unit</th><th class="money">Contract qty</th><th class="money">Unit rate</th><th class="money">Amount</th><th>Status</th></tr>
                </thead>
                <tbody>
                @forelse ($project->activities as $i => $a)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $a->activity_name }}</td>
                        <td>{{ $a->unit }}</td>
                        <td class="money">{{ number_format($a->contract_quantity, 3) }}</td>
                        <td class="money">{{ number_format($a->unit_rate, 2) }}</td>
                        <td class="money">{{ number_format($a->contract_quantity * $a->unit_rate, 2) }}</td>
                        <td><span class="badge text-bg-secondary">{{ $a->status }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">No activities.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
