@extends('layouts.app')

@section('title', 'Edit Client')

@section('content')
    <h3 class="mb-3">Edit Client</h3>
    <div class="card shadow-sm"><div class="card-body">
        <form method="POST" action="{{ route('clients.update', $client) }}">
            @method('PUT')
            @include('clients._form')
        </form>
    </div></div>
@endsection
