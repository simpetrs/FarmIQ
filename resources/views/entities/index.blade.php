@extends('layouts.app')

@section('title', 'Entities')

@section('content')

<!-- HEADER -->
<div class="flex justify-between items-center mb-4">

    <div>
        <h2 class="text-2xl font-bold">🐄 Agricultural Entities</h2>
        <p class="text-sm text-gray-500">Animals, birds, plants management</p>
    </div>

    <div class="flex gap-2">

        <a href="/entities/create"
           class="px-3 py-2 text-sm bg-green-600 text-white rounded-md hover:bg-green-700">
            + Add Entity
        </a>

    </div>

</div>

@if(session('success'))
    <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
        {{ session('success') }}
    </div>
@endif


<!-- ENTITY CARDS -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-3 mb-4">

    <div class="bg-green-50 p-3 rounded-lg shadow">
        <p class="text-xs text-gray-500">Total Entities</p>
        <h2 class="text-lg font-bold text-green-700">
            {{ $entities->count() }}
        </h2>
    </div>

    <div class="bg-blue-50 p-3 rounded-lg shadow">
        <p class="text-xs text-gray-500">Animals</p>
        <h2 class="text-lg font-bold text-blue-700">
            {{ $entities->where('type','animal')->count() }}
        </h2>
    </div>

    <div class="bg-yellow-50 p-3 rounded-lg shadow">
        <p class="text-xs text-gray-500">Birds</p>
        <h2 class="text-lg font-bold text-yellow-700">
            {{ $entities->where('type','bird')->count() }}
        </h2>
    </div>

    <div class="bg-gray-50 p-3 rounded-lg shadow">
        <p class="text-xs text-gray-500">Plants</p>
        <h2 class="text-lg font-bold text-gray-700">
            {{ $entities->where('type','plant')->count() }}
        </h2>
    </div>

</div>


<!-- TABLE -->
<div class="bg-white shadow-lg rounded-lg overflow-x-auto">

<table class="w-full text-sm">

<thead class="bg-gray-100 text-gray-700 uppercase text-xs">
<tr>

    <th class="p-3 text-left">Name</th>
    <th class="p-3 text-left">Type</th>
    <th class="p-3 text-left">Farm</th>
    <th class="p-3 text-left">Species</th>
    <th class="p-3 text-left">Status</th>
    <th class="p-3 text-center">Actions</th>

</tr>
</thead>

<tbody>

@forelse($entities as $entity)

<tr class="border-t hover:bg-gray-50">

    <td class="p-3 font-semibold text-green-700">
        {{ $entity->name }}
    </td>

    <td class="p-3 capitalize">{{ $entity->type }}</td>

    <td class="p-3">{{ $entity->farm->name ?? 'No Farm' }}</td>

    <td class="p-3">{{ $entity->species ?? '-' }}</td>

    <td class="p-3">
        <span class="px-2 py-1 text-xs rounded
            {{ $entity->status === 'healthy'
                ? 'bg-green-200 text-green-800'
                : ($entity->status === 'sick'
                ? 'bg-yellow-200 text-yellow-800'
                : 'bg-red-200 text-red-800') }}">
            {{ $entity->status }}
        </span>
    </td>

    <td class="p-3 text-center space-x-2">

        <a href="/entities/{{ $entity->id }}"
           class="text-green-600 font-semibold">
            👁 View
        </a>

        <a href="/entities/{{ $entity->id }}/edit"
           class="text-blue-600 font-semibold">
            ✏️ Edit
        </a>

        <form action="/entities/{{ $entity->id }}" method="POST" class="inline">
            @csrf
            @method('DELETE')

            <button type="submit"
                    onclick="return confirm('Archive this entity?')"
                    class="text-red-600 font-semibold">
                🗑 Archive
            </button>
        </form>

    </td>

</tr>

@empty
<tr>
    <td colspan="6" class="p-4 text-center text-gray-500">
        No entities found
    </td>
</tr>
@endforelse

</tbody>

</table>

</div>

@endsection