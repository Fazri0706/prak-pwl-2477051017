<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body {
            background-color: #f5f5f5;
        }

        .page-item.active .page-link {
            background-color: red !important;
            border-color: red !important;
            color: white !important;
        }

        .page-link {
            color: black !important;
            border-radius: 6px;
            margin: 0 3px;
        }

        .page-link:hover {
            background-color: black !important;
            color: white !important;
            border-color: black !important;
        }

        .page-item.disabled .page-link {
            color: #999 !important;
        }

        table {
            border-radius: 10px;
            overflow: hidden;
        }

        th {
            background-color: black !important;
            color: white !important;
        }

        .btn {
            transition: all 0.2s ease;
        }

        .btn:hover {
            transform: scale(1.05);
        }

        .btn-custom-red {
            background-color: red;
            color: white;
            border: none;
        }

        .btn-custom-red:hover {
            background-color: black;
            color: white;
        }

        tbody tr {
    transition: all 0.3s ease;
}

tbody tr:hover {
    background-color: #ffe5e5; /* merah soft */
    transform: scale(1.01);
    cursor: pointer;
}

    </style>
</head>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@if(session('success'))
<script>
Swal.fire({
    icon: 'success',
    title: 'Berhasil!',
    text: "{{ session('success') }}",
    showConfirmButton: false,
    timer: 2000
});
</script>
@endif

<body>

<div class="container mt-4">
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>