@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-8 rounded-lg shadow-md">
    <h2 class="text-2xl font-bold text-center text-blue-800 mb-6">Admin Registration</h2>

    <form method="POST" action="{{ route('admin.register') }}" class="space-y-5">
        @csrf

        {{-- First, Middle, Last Names --}}
        <div class="grid grid-cols-3 gap-4">
            <div>
                <label class="block font-semibold">First Name</label>
                <input type="text" name="first_name" value="{{ old('first_name') }}" 
                    class="w-full border rounded-lg px-3 py-2" required>
            </div>
            <div>
                <label class="block font-semibold">Middle Name</label>
                <input type="text" name="middle_name" value="{{ old('middle_name') }}" 
                    class="w-full border rounded-lg px-3 py-2">
            </div>
            <div>
                <label class="block font-semibold">Last Name</label>
                <input type="text" name="last_name" value="{{ old('last_name') }}" 
                    class="w-full border rounded-lg px-3 py-2" required>
            </div>
        </div>

        {{-- Email & Mobile --}}
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block font-semibold">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" 
                    class="w-full border rounded-lg px-3 py-2" required>
            </div>
            <div>
                <label class="block font-semibold">Mobile Number</label>
                <input type="text" name="mobile_number" value="{{ old('mobile_number') }}" 
                    class="w-full border rounded-lg px-3 py-2" required>
            </div>
        </div>

        {{-- Addresses --}}
        <div>
            <label class="block font-semibold">Correspondence Address</label>
            <textarea name="correspondence_address" rows="2" 
                class="w-full border rounded-lg px-3 py-2" required>{{ old('correspondence_address') }}</textarea>
        </div>
        <div>
            <label class="block font-semibold">Permanent Address</label>
            <textarea name="permanent_address" rows="2" 
                class="w-full border rounded-lg px-3 py-2" required>{{ old('permanent_address') }}</textarea>
        </div>

        {{-- DOB --}}
        <div>
            <label class="block font-semibold">Date of Birth</label>
            <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}" 
                class="w-full border rounded-lg px-3 py-2" required>
        </div>

        {{-- Password --}}
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block font-semibold">Password</label>
                <input type="password" name="password" class="w-full border rounded-lg px-3 py-2" required>
            </div>
            <div>
                <label class="block font-semibold">Confirm Password</label>
                <input type="password" name="password_confirmation" class="w-full border rounded-lg px-3 py-2" required>
            </div>
        </div>

        {{-- Submit --}}
        <button type="submit" 
            class="w-full bg-blue-700 text-white py-2 px-4 rounded-lg hover:bg-blue-800 transition">
            Register Admin
        </button>
    </form>
</div>
@endsection
