<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- ✅ Title dan Meta dinamis --}}
    <title>@yield('title', 'Aplikasi Laravel')</title>
    <meta name="description" content="@yield('meta_description', 'Website Laravel default description')">
    <meta name="keywords" content="@yield('meta_keywords', 'laravel, website, php')">
    <meta name="author" content="Unit Mahasiswa Sistem Informasi">

    {{-- OpenGraph / SEO Sosial Media --}}
    <meta property="og:title" content="@yield('og_title', 'Aplikasi Laravel')">
    <meta property="og:description" content="@yield('og_description', 'Website Laravel default OG description')">
    <meta property="og:image" content="@yield('og_image', asset('images/LogoUnitasSistemInformasi.png'))">

    {{-- Bootstrap Lokal --}}
    <link rel="stylesheet" href="{{ asset('bootstrap-5.3.8-dist/css/bootstrap.min.css') }}">

    {{-- Bisa tambah custom style manual --}}
    <link rel="stylesheet" href="{{ asset('css/main-beranda.css') }}">

    {{-- link bootstrap icon --}}
    <link rel="stylesheet" href="{{ asset('icons/bootstrap-icons.css') }}">

</head>
<body>
    {{-- Include komponen navbar --}}
    @include('components.navbar')

    <main>
        @yield('content')
    </main>

    {{-- Include footer --}}
    @include('components.footer')

    {{-- Script bawaan Bootstrap --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Custom script kalau perlu --}}
    <script src="{{ asset('js/custom.js') }}"></script>
</body>
</html>
