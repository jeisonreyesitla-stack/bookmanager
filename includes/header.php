<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>BookManager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #fff5f5;
        }
        .navbar-bookmanager {
            background: linear-gradient(90deg, #7a0019, #c9184a, #ff6b81);
        }
        .navbar-bookmanager .nav-link {
            color: #ffe3e3 !important;
        }
        .navbar-bookmanager .nav-link:hover {
            color: #ffffff !important;
        }
        .navbar-bookmanager .navbar-brand {
            color: #ffffff !important;
            font-weight: bold;
        }
        .btn-primary {
            background-color: #c9184a;
            border-color: #c9184a;
        }
        .btn-primary:hover {
            background-color: #a4133c;
            border-color: #a4133c;
        }
        .btn-warning {
            background-color: #ff8fa3;
            border-color: #ff8fa3;
            color: #3a0000;
        }
        .btn-warning:hover {
            background-color: #ff6b81;
            border-color: #ff6b81;
        }
        .btn-danger {
            background-color: #800f2f;
            border-color: #800f2f;
        }
        .btn-danger:hover {
            background-color: #590d22;
            border-color: #590d22;
        }
        .table thead {
            background-color: #ffccd5;
        }
        h2 {
            color: #800f2f;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-bookmanager px-4">
    <a class="navbar-brand" href="/index.php">BookManager</a>
    <div class="navbar-nav flex-row gap-3">
        <a href="/index.php" class="nav-link">Inicio</a>
        <a href="/views/tiendas/index.php" class="nav-link">Tiendas</a>
        <a href="/views/titulos/index.php" class="nav-link">Titulos</a>
    </div>
</nav>
<div class="container-fluid p-4">
