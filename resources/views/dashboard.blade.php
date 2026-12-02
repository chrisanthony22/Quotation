@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h3 class="mb-4">Dashboard</h3>

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <a href="{{ route('clients.index') }}" class="text-decoration-none">
                <div class="card shadow-sm h-100"><div class="card-body">
                    <div class="text-muted small">Clients</div>
                    <div class="fs-2 fw-bold">{{ $clientCount }}</div>
                </div></div>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="{{ route('quotations.index') }}" class="text-decoration-none">
                <div class="card shadow-sm h-100"><div class="card-body">
                    <div class="text-muted small">Quotations</div>
                    <div class="fs-2 fw-bold">{{ $quotationCount }}</div>
                </div></div>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="{{ route('projects.index') }}" class="text-decoration-none">
                <div class="card shadow-sm h-100"><div class="card-body">
                    <div class="text-muted small">Projects</div>
                    <div class="fs-2 fw-bold">{{ $projectCount }}</div>
                </div></div>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <div class="card shadow-sm h-100"><div class="card-body">
                <div class="text-muted small">Approved quotations total</div>
                <div class="fs-4 fw-bold">{{ number_format($approvedTotal, 2) }}</div>
            </div></div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Recent quotations</span>
                    <a class="btn btn-sm btn-primary" href="{{ route('quotations.create') }}">New</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <tbody>
                        @forelse ($recentQuotations as $q)
                            <tr>
                                <td><a href="{{ route('quotations.show', $q) }}">{{ $q->quotation_number }}</a></td>
                                <td>{{ $q->client->company_name ?? '-' }}</td>
                                <td class="money">{{ number_format($q->total_amount, 2) }}</td>
                                <td><span class="badge text-bg-secondary">{{ $q->status }}</span></td>
                            </tr>
                        @empty
                            <tr><td class="text-muted p-3">No quotations yet.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Recent projects</span>
                    <a class="btn btn-sm btn-primary" href="{{ route('projects.create') }}">New</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <tbody>
                        @forelse ($recentProjects as $p)
                            <tr>
                                <td><a href="{{ route('projects.show', $p) }}">{{ $p->project_code }}</a></td>
                                <td>{{ $p->project_name }}</td>
                                <td class="money">{{ number_format($p->contract_amount, 2) }}</td>
                                <td><span class="badge text-bg-secondary">{{ $p->status }}</span></td>
                            </tr>
                        @empty
                            <tr><td class="text-muted p-3">No projects yet.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
