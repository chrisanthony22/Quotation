@extends('layouts.app')

@section('title', 'Clients')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <h3 class="mb-0">Clients</h3>
        <a href="{{ route('clients.create') }}" class="btn btn-primary">+ New Client</a>
    </div>

    <form method="GET" class="row g-2 mb-3">
        <div class="col-sm-6 col-md-4">
            <input type="text" name="q" value="{{ $q }}" class="form-control" placeholder="Search code, company or contact...">
        </div>
        <div class="col-auto">
            <button class="btn btn-outline-secondary">Search</button>
            @if ($q !== '')
                <a href="{{ route('clients.index') }}" class="btn btn-link">Clear</a>
            @endif
        </div>
    </form>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover table-sm mb-0">
                <thead class="table-light">
                <tr>
                    <th>Code</th><th>Company</th><th>Contact</th><th>Email</th><th>Phone</th><th>Status</th><th></th>
                </tr>
                </thead>
                <tbody>
                @forelse ($clients as $client)
                    <tr>
                        <td>{{ $client->client_code }}</td>
                        <td><a href="{{ route('clients.show', $client) }}">{{ $client->company_name }}</a></td>
                        <td>{{ $client->contact_person }}</td>
                        <td>{{ $client->email }}</td>
                        <td>{{ $client->phone }}</td>
                        <td><span class="badge text-bg-{{ $client->status === 'active' ? 'success' : 'secondary' }}">{{ $client->status }}</span></td>
                        <td class="text-end">
                            <a href="{{ route('clients.edit', $client) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">No clients found.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $clients->links('pagination::bootstrap-5') }}</div>
@endsection
