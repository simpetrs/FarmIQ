@extends('layouts.app')

@section('title', 'Edit Supplier')

@section('content')

<div class="mb-4">

    <h2 class="text-2xl font-bold">
        ✏️ Edit Supplier
    </h2>

    <p class="text-sm text-gray-500">
        Update supplier information
    </p>

</div>

<div class="bg-white shadow rounded-lg p-5">

    <form method="POST"
          action="/suppliers/{{ $supplier->id }}"
          class="space-y-4">

        @csrf
        @method('PUT')

        <!-- NAME -->
        <div>

            <label class="text-sm font-medium">
                Supplier Name
            </label>

            <input type="text"
                   name="name"
                   value="{{ $supplier->name }}"
                   class="w-full border rounded p-2"
                   required>

        </div>

        <!-- CONTACT -->
        <div>

            <label class="text-sm font-medium">
                Contact
            </label>

            <input type="text"
                   name="contact"
                   value="{{ $supplier->contact }}"
                   class="w-full border rounded p-2">

        </div>

        <!-- EMAIL -->
        <div>

            <label class="text-sm font-medium">
                Email
            </label>

            <input type="email"
                   name="email"
                   value="{{ $supplier->email }}"
                   class="w-full border rounded p-2">

        </div>

        <!-- LOCATION -->
        <div>

            <label class="text-sm font-medium">
                Location
            </label>

            <input type="text"
                   name="location"
                   value="{{ $supplier->location }}"
                   class="w-full border rounded p-2">

        </div>

        <!-- STATUS -->
        <div>

            <label class="text-sm font-medium">
                Status
            </label>

            <select name="status"
                    class="w-full border rounded p-2">

                <option value="active"
                    @selected($supplier->status == 'active')>
                    Active
                </option>

                <option value="inactive"
                    @selected($supplier->status == 'inactive')>
                    Inactive
                </option>

            </select>

        </div>

        <!-- ACTION BUTTONS -->
        <div class="flex items-center space-x-3">

            <button type="submit"
                    class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">

                💾 Update Supplier

            </button>

            <a href="/suppliers"
               class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded">

                ↩ Cancel

            </a>

        </div>

    </form>

</div>

@endsection