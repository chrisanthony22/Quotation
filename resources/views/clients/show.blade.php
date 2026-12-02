@extends('layouts.app')

@section('title', $client->company_name)

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <h3 class="mb-0">{{ $client->company_name }} <small class="text-muted">{{ $client->client_code }}</small></h3>
        <div class="d-flex gap-2">
            <a href="{{ route('quotations.create', ['client_id' => $client->id]) }}" class="btn btn-primary">New Quotation</a>
            <a href="{{ route('clients.edit', $client) }}" class="btn btn-outline-primary">Edit</a>
            <form method="POST" action="{{ route('clients.destroy', $client) }}" onsubmit="return confirm('Delete this client?');">
                @csrf @method('DELETE')
                <button class="btn btn-outline-danger">Delete</button>
            </form>
        </div>
    </div>

    <div class="card shadow-sm mb-3"><div class="card-body">
        <dl class="row mb-0">
            <dt class="col-sm-3">Contact person</dt><dd class="col-sm-9">{{ $client->contact_person ?: '-' }}</dd>
            <dt class="col-sm-3">Email</dt><dd class="col-sm-9">{{ $client->email ?: '-' }}</dd>
            <dt class="col-sm-3">Phone</dt><dd class="col-sm-9">{{ $client->phone ?: '-' }}</dd>
            <dt class="col-sm-3">Tax number</dt><dd class="col-sm-9">{{ $client->tax_number ?: '-' }}</dd>
            <dt class="col-sm-3">Address</dt><dd class="col-sm-9">{{ $client->address ?: '-' }}</dd>
            <dt class="col-sm-3">Status</dt><dd class="col-sm-9"><span class="badge text-bg-{{ $client->status === 'active' ? 'success' : 'secondary' }}">{{ $client->status }}</span></dd>
        </dl>
    </div></div>

    <div class="row g-3">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header">Quotations ({{ $client->quotations->count() }})</div>
                <table class="table table-sm mb-0">
                    @forelse ($client->quotations as $q)
                        <tr>
                            <td><a href="{{ route('quotations.show', $q) }}">{{ $q->quotation_number }}</a></td>
                            <td class="money">{{ number_format($q->total_amount, 2) }}</td>
                            <td><span class="badge text-bg-secondary">{{ $q->status }}</span></td>
                        </tr>
                    @empty
                        <tr><td class="text-muted p-3">None.</td></tr>
                    @endforelse
                </table>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header">Projects ({{ $client->projects->count() }})</div>
                <table class="table table-sm mb-0">
                    @forelse ($client->projects as $p)
                        <tr>
                            <td><a href="{{ route('projects.show', $p) }}">{{ $p->project_code }}</a></td>
                            <td>{{ $p->project_name }}</td>
                            <td><span class="badge text-bg-secondary">{{ $p->status }}</span></td>
                        </tr>
                    @empty
                        <tr><td class="text-muted p-3">None.</td></tr>
                    @endforelse
                </table>
            </div>
        </div>
    </div>
@endsection
