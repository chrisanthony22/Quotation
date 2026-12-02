@extends('layouts.app')

@section('title', 'Projects')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <h3 class="mb-0">Projects</h3>
        <a href="{{ route('projects.create') }}" class="btn btn-primary">+ New Project</a>
    </div>

    <form method="GET" class="row g-2 mb-3">
        <div class="col-sm-6 col-md-4">
            <input type="text" name="q" value="{{ $q }}" class="form-control" placeholder="Search code, name or client...">
        </div>
        <div class="col-sm-4 col-md-3">
            <select name="status" class="form-select">
                <option value="">All statuses</option>
                @foreach ($statuses as $s)
                    <option value="{{ $s }}" @selected($status === $s)>{{ ucfirst(str_replace('_', ' ', $s)) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-auto">
            <button class="btn btn-outline-secondary">Filter</button>
            @if ($q !== '' || $status)
                <a href="{{ route('projects.index') }}" class="btn btn-link">Clear</a>
            @endif
        </div>
    </form>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover table-sm mb-0">
                <thead class="table-light">
                <tr>
                    <th>Code</th><th>Project</th><th>Client</th><th>Start</th><th>Target end</th>
                    <th class="money">Contract</th><th>Status</th><th></th>
                </tr>
                </thead>
                <tbody>
                @forelse ($projects as $project)
                    <tr>
                        <td><a href="{{ route('projects.show', $project) }}">{{ $project->project_code }}</a></td>
                        <td>{{ $project->project_name }}</td>
                        <td>{{ $project->client->company_name ?? '-' }}</td>
                        <td>{{ optional($project->start_date)->format('M d, Y') }}</td>
                        <td>{{ optional($project->target_end_date)->format('M d, Y') }}</td>
                        <td class="money">{{ number_format($project->contract_amount, 2) }}</td>
                        <td><span class="badge text-bg-secondary">{{ str_replace('_', ' ', $project->status) }}</span></td>
                        <td class="text-end">
                            <a href="{{ route('projects.edit', $project) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">No projects found.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $projects->links('pagination::bootstrap-5') }}</div>
@endsection
