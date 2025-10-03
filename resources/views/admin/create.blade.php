@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto p-6 bg-white rounded shadow">
    <h2 class="text-xl font-bold mb-4">Admin Registration</h2>

    <form action="{{ route('admin.store') }}" method="POST">
        @csrf

        <label>First Name</label>
        <input type="text" name="first_name" class="w-full border p-2 mb-2" required>

        <label>Middle Name</label>
        <input type="text" name="middle_name" class="w-full border p-2 mb-2">

        <label>Last Name</label>
        <input type="text" name="last_name" class="w-full border p-2 mb-2" required>

        <label>Email</label>
        <input type="email" name="email" class="w-full border p-2 mb-2" required>

        <label>Mobile Number</label>
        <input type="text" name="mobile_number" class="w-full border p-2 mb-2" required>

        <label>Corresponding Address</label>
        <textarea name="detail_address" class="w-full border p-2 mb-2" required></textarea>

        <label>Permanent Address</label>
        <textarea name="permanent_address" class="w-full border p-2 mb-2" required></textarea>

        <!-- <label>Designation</label>
        <input type="text" name="designation" class="w-full border p-2 mb-2" required> -->

        <label>Date of Birth</label>
        <input type="date" name="date_of_birth" class="w-full border p-2 mb-2" required>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Register</button>
    </form>
</div>
@endsection
