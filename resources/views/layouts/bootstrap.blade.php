<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'My Laravel Notes App') }}</title>

    {{-- Bootstrap 5 CDN --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Optional: Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    {{-- CSRF Token for forms --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link href="/css/fixes.css" rel="stylesheet">


<style>
/* Center pagination container */
.pagination-container {
    display: flex;
    justify-content: center;
    margin-top: 15px;
}

/* Pagination list */
.pagination {
    display: inline-flex !important;
    gap: 4px;          /* space between numbers */
    padding: 0;        /* remove extra padding */
    margin: 0;
}

/* Pagination items */
.pagination .page-item {
    margin: 0;
}

/* Pagination links */
.pagination .page-link {
    padding: 4px 8px !important;   /* uniform padding for numbers & arrows */
    font-size: 0.85rem !important; /* compact size */
    color: #333;
    background-color: #f8f8f8;
    border: 1px solid #b6b6b6;
    border-radius: 4px !important;
    transition: 0.15s ease-in-out;
    min-width: 32px;               /* consistent width for arrows */
    text-align: center;
}

/* Hover effect */
.pagination .page-link:hover {
    background-color: #d0d0d0;
    color: #000;
    border-color: #a0a0a0;
}

/* Active page */
.pagination .page-item.active .page-link {
    background-color: #007bff;
    color: white;
    border-color: #007bff;
    font-weight: bold;
}

/* Disabled page */
.pagination .page-item.disabled .page-link {
    background-color: #e6e6e6;
    border-color: #cfcfcf;
    color: #999;
}

/* Optional: slightly smaller padding for previous/next arrows */
.pagination .page-item:first-child .page-link,
.pagination .page-item:last-child .page-link {
    padding-left: 6px !important;
    padding-right: 6px !important;
}

</style>


</head>
<body>
    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ url('/') }}">{{ config('app.name', 'Notes') }}</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    @auth
    <li class="nav-item">
        <a class="nav-link" href="{{ route('folders.index') }}">
            <i class="bi bi-journal-text"></i> My Notes
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="{{ route('profile.edit') }}">
            <i class="bi bi-mortarboard"></i> Profile
        </a>
    </li>

    <li class="nav-item">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-link nav-link" type="submit">
                <i class="bi bi-box-arrow-right"></i> Logout
            </button>
        </form>
    </li>
@endauth

                </ul>
            </div>
        </div>
    </nav>

    {{-- Main content --}}
    <div class="container mt-4">
        @yield('content')
    </div>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
