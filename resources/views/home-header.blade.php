<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HP Overseas Job Portal - {{ ucfirst(Auth::user()->role ?? 'User') }}</title>
    @vite('resources/css/app.css') {{-- Tailwind --}}
</head>
<body class="bg-gray-100 font-sans antialiased">

    {{-- Common Role Header --}}
    <header class="bg-white shadow px-16 py-5 flex justify-between items-center">
    {{-- Left: Logo + Title --}}
    <div class="flex items-center gap-8">
        <img src="{{ asset('images/hp-gov-logo.png') }}" alt="HP Logo" class="h-20 rounded">
        <div>
            <h1 class="text-3xl font-bold text-blue-800 tracking-wide">HP Overseas Job Portal</h1>
            <p class="text-lg text-gray-700 font-medium">Government of Himachal Pradesh</p>
        </div>
    </div>

    {{-- Right: Role Dropdown + Logout --}}
    <div class="flex items-center gap-10 pr-6">
        <div class="flex items-center gap-3">
            <label for="role" class="text-lg text-gray-800 font-semibold">Role:</label>
            <select id="role" 
                class="px-5 py-2.5 border rounded-full text-lg text-gray-700 shadow-sm focus:outline-none focus:ring focus:ring-blue-300">
                <option value="candidate" {{ (Auth::user()->role ?? '') == 'candidate' ? 'selected' : '' }}>Candidate</option>
                <option value="admin" {{ (Auth::user()->role ?? '') == 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="partner" {{ (Auth::user()->role ?? '') == 'partner' ? 'selected' : '' }}>Partner</option>
            </select>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" 
                class="flex items-center gap-2 bg-blue-600 text-white px-8 py-3 rounded-full shadow hover:bg-blue-700 transition text-lg font-medium">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H7a2 2 0 01-2-2v-1m0-10V5a2 2 0 012-2h4a2 2 0 012 2v1" />
                </svg>
                Logout
            </button>
        </form>
    </div>
</header>


    {{-- Main Content --}}
    <main class="min-h-screen px-10 py-6">
        @yield('content')
    </main>

</body>
</html>
