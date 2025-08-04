<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todo List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    @if (session('success'))
        <div class="alert alert-success fw-bold shadow-sm border border-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="container py-4">
        @yield('content')
    </div>

</body>
</html>
