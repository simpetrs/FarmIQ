@extends('layouts.app')

@section('title', 'Customer Details')

@section('content')

<div class="bg-white p-6 rounded shadow">

    <h2 class="text-2xl font-bold mb-4">{{ $customer->name }}</h2>

    <p><strong>Phone:</strong> {{ $customer->phone }}</p>
    <p><strong>Email:</strong> {{ $customer->email }}</p>
    <p><strong>Location:</strong> {{ $customer->location }}</p>
    <p><strong>Type:</strong> {{ $customer->customer_type }}</p>
    <p><strong>Status:</strong> {{ $customer->status }}</p>
    <p><strong>Notes:</strong> {{ $customer->notes }}</p>

    <a href="{{ route('customers.index') }}"
       class="text-blue-600 mt-4 inline-block">
        ← Back
    </a>

</div>

@endsection