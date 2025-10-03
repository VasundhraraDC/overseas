<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Candidate Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    {{-- Candidate Navbar --}}
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Candidate Portal</a>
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