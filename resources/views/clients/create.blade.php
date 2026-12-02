@extends('layouts.app')

@section('title', 'New Client')

@section('content')
    <h3 class="mb-3">New Client</h3>
    <div class="card shadow-sm"><div class="card-body">
        <form method="POST" action="{{ route('clients.store') }}">
            @include('clients._form')
        </form>
    </div></div>
@endsection
