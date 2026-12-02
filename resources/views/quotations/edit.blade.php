@extends('layouts.app')

@section('title', 'Edit ' . $quotation->quotation_number)

@section('content')
    <h3 class="mb-3">Edit Quotation <small class="text-muted">{{ $quotation->quotation_number }}</small></h3>
    <div class="card shadow-sm"><div class="card-body">
        <form method="POST" action="{{ route('quotations.update', $quotation) }}">
            @method('PUT')
            @include('quotations._form')
        </form>
    </div></div>
@endsection
