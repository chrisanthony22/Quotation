@extends('layouts.app')

@section('title', 'Quotations')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <h3 class="mb-0">Quotations</h3>
        <a href="{{ route('quotations.create') }}" class="btn btn-primary">+ New Quotation</a>
    </div>

    <form method="GET" class="row g-2 mb-3">
        <div class="col-sm-6 col-md-4">
            <input type="text" name="q" value="{{ $q }}" class="form-control" placeholder="Search number or client...">
        </div>
        <div class="col-sm-4 col-md-3">
            <select name="status" class="form-select">
                <option value="">All statuses</option>
                @foreach ($statuses as $s)
                    <option value="{{ $s }}" @selected($status === $s)>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-auto">
            <button class="btn btn-outline-secondary">Filter</button>
            @if ($q !== '' || $status)
                <a href="{{ route('quotations.index') }}" class="btn btn-link">Clear</a>
            @endif
        </div>
    </form>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover table-sm mb-0">
                <thead class="table-light">
                <tr>
                    <th>Number</th><th>Client</th><th>Date</th><th>Valid until</th>
                    <th class="money">Total</th><th>Status</th><th></th>
                </tr>
                </thead>
                <tbody>
                @forelse ($quotations as $quotation)
                    <tr>
                        <td><a href="{{ route('quotations.show', $quotation) }}">{{ $quotation->quotation_number }}</a></td>
                        <td>{{ $quotation->client->company_name ?? '-' }}</td>
                        <td>{{ optional($quotation->quotation_date)->format('M d, Y') }}</td>
                        <td>{{ optional($quotation->valid_until)->format('M d, Y') }}</td>
                        <td class="money">{{ number_format($quotation->total_amount, 2) }}</td>
                        <td>
                            @php $map = ['draft' => 'secondary', 'sent' => 'info', 'approved' => 'success', 'rejected' => 'danger']; @endphp
                            <span class="badge text-bg-{{ $map[$quotation->status] ?? 'secondary' }}">{{ $quotation->status }}</span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('quotations.edit', $quotation) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">No quotations found.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $quotations->links('pagination::bootstrap-5') }}</div>
@endsection
