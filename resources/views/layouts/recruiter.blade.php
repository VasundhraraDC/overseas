<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Recruiter Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-white">
    {{-- Recruiter Navbar --}}
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Recruiter Portal</a>
            <div>
               <button type="submit" form="logoutForm" class="btn btn-sm btn-light">Logout</button>  
            </div>
        </div>
    </nav>

    {{-- Content --}}
    <main class="container my-4">
        @yield('content')
    </main>
</body>
</html>