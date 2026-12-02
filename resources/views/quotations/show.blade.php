@extends('layouts.app')

@section('title', $quotation->quotation_number)

@section('content')
    @php $map = ['draft' => 'secondary', 'sent' => 'info', 'approved' => 'success', 'rejected' => 'danger']; @endphp

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <h3 class="mb-0">
            {{ $quotation->quotation_number }}
            <span class="badge text-bg-{{ $map[$quotation->status] ?? 'secondary' }} fs-6">{{ $quotation->status }}</span>
        </h3>
        <div class="d-flex gap-2">
            @if ($project)
                <a href="{{ route('projects.show', $project) }}" class="btn btn-success">View project {{ $project->project_code }}</a>
            @elseif ($quotation->status === 'approved')
                <a href="{{ route('projects.create', ['quotation_id' => $quotation->id]) }}" class="btn btn-success">Create project</a>
            @endif
            <a href="{{ route('quotations.edit', $quotation) }}" class="btn btn-outline-primary">Edit</a>
            <button class="btn btn-outline-secondary" onclick="window.print()">Print</button>
            <form method="POST" action="{{ route('quotations.destroy', $quotation) }}" onsubmit="return confirm('Delete this quotation?');">
                @csrf @method('DELETE')
                <button class="btn btn-outline-danger">Delete</button>
            </form>
        </div>
    </div>

    <div class="card shadow-sm mb-3"><div class="card-body">
        <dl class="row mb-0">
            <dt class="col-sm-3">Client</dt>
            <dd class="col-sm-9"><a href="{{ route('clients.show', $quotation->client) }}">{{ $quotation->client->company_name }}</a></dd>
            <dt class="col-sm-3">Date</dt>
            <dd class="col-sm-9">{{ optional($quotation->quotation_date)->format('M d, Y') }}</dd>
            <dt class="col-sm-3">Valid until</dt>
            <dd class="col-sm-9">{{ optional($quotation->valid_until)->format('M d, Y') ?: '-' }}</dd>
        </dl>
    </div></div>

    <div class="card shadow-sm mb-3">
        <div class="table-responsive">
            <table class="table table-sm mb-0">
                <thead class="table-light">
                <tr><th>#</th><th>Type</th><th>Description</th><th>Unit</th><th class="money">Qty</th><th class="money">Unit price</th><th class="money">Amount</th></tr>
                </thead>
                <tbody>
                @foreach ($quotation->items as $i => $item)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ ucfirst($item->item_type) }}</td>
                        <td>{{ $item->description }}</td>
                        <td>{{ $item->unit }}</td>
                        <td class="money">{{ number_format($item->quantity, 3) }}</td>
                        <td class="money">{{ number_format($item->unit_price, 2) }}</td>
                        <td class="money">{{ number_format($item->amount, 2) }}</td>
                    </tr>
                @endforeach
                </tbody>
                <tfoot>
                <tr><td colspan="6" class="money">Subtotal</td><td class="money">{{ number_format($quotation->subtotal, 2) }}</td></tr>
                <tr><td colspan="6" class="money">Discount</td><td class="money">{{ number_format($quotation->discount, 2) }}</td></tr>
                <tr><td colspan="6" class="money">Tax</td><td class="money">{{ number_format($quotation->tax_amount, 2) }}</td></tr>
                <tr class="fw-bold"><td colspan="6" class="money">Total</td><td class="money">{{ number_format($quotation->total_amount, 2) }}</td></tr>
                </tfoot>
            </table>
        </div>
    </div>

    @if ($quotation->terms_conditions || $quotation->remarks)
        <div class="row g-3">
            @if ($quotation->terms_conditions)
                <div class="col-md-6"><div class="card shadow-sm"><div class="card-header">Terms &amp; conditions</div>
                    <div class="card-body" style="white-space: pre-line;">{{ $quotation->terms_conditions }}</div></div></div>
            @endif
            @if ($quotation->remarks)
                <div class="col-md-6"><div class="card shadow-sm"><div class="card-header">Remarks</div>
                    <div class="card-body" style="white-space: pre-line;">{{ $quotation->remarks }}</div></div></div>
            @endif
        </div>
    @endif
@endsection
