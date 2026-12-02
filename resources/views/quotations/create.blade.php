@extends('layouts.app')

@section('title', 'New Quotation')

@section('content')
    <h3 class="mb-3">New Quotation</h3>
    <div class="card shadow-sm"><div class="card-body">
        <form method="POST" action="{{ route('quotations.store') }}">
            @include('quotations._form')
        </form>
    </div></div>
@endsection
