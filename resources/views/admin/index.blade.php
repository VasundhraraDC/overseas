@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto p-6 bg-white rounded shadow">
    <h2 class="text-xl font-bold mb-4">All Admins</h2>

    <a href="{{ route('admin.create') }}" class="bg-green-600 text-white px-4 py-2 rounded">+ Add Admin</a>

    <table class="w-full mt-4 border">
        <thead>
            <tr class="bg-gray-200">
                <th class="p-2 border">Name</th>
                <th class="p-2 border">Email</th>
                <th class="p-2 border">Mobile</th>
                <th class="p-2 border">Designation</th>
                <th class="p-2 border">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($admins as $admin)
            <tr>
                <td class="p-2 border">{{ $admin->first_name }} {{ $admin->last_name }}</td>
                <td class="p-2 border">{{ $admin->email }}</td>
                <td class="p-2 border">{{ $admin->mobile_number }}</td>
                <td class="p-2 border">{{ $admin->designation }}</td>
                <td class="p-2 border">
                    <a href="{{ route('admin.show', $admin->id) }}" class="text-blue-600">View</a> |
                    <a href="{{ route('admin.edit', $admin->id) }}" class="text-green-600">Edit</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
