@extends('layouts.app')

@section('title', 'Edit ' . $project->project_code)

@section('content')
    <h3 class="mb-3">Edit Project <small class="text-muted">{{ $project->project_code }}</small></h3>

    <div class="card shadow-sm"><div class="card-body">
        <form method="POST" action="{{ route('projects.update', $project) }}">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label">Project name <span class="text-danger">*</span></label>
                    <input type="text" name="project_name" class="form-control" value="{{ old('project_name', $project->project_name) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        @foreach ($statuses as $s)
                            <option value="{{ $s }}" @selected(old('status', $project->status) === $s)>{{ ucfirst(str_replace('_', ' ', $s)) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Start date</label>
                    <input type="date" name="start_date" class="form-control" value="{{ old('start_date', optional($project->start_date)->format('Y-m-d')) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Target end date</label>
                    <input type="date" name="target_end_date" class="form-control" value="{{ old('target_end_date', optional($project->target_end_date)->format('Y-m-d')) }}">
                </div>
                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" rows="3" class="form-control">{{ old('description', $project->description) }}</textarea>
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button class="btn btn-primary">Save</button>
                <a href="{{ route('projects.show', $project) }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div></div>
@endsection
