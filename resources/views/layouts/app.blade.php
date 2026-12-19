<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Aplikasi RKAS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/rkas.css') }}" rel="stylesheet">
    <script>document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('rkas-theme') || 'light');</script>
    @stack('styles')
</head>
<body>
<div class="spinner-overlay" id="loading"><div class="spinner-border text-primary"></div></div>
<div class="app" id="app">
    @include('partials.sidebar')
    <div class="main">
        @include('partials.header')
        <main class="content">
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Beranda</a></li>
                    @yield('breadcrumb')
                </ol>
            </nav>
            @yield('content')
        </main>
        <footer class="footer-bar">
            <span>&copy; {{ date('Y') }} Aplikasi RKAS. Aplikasi mandiri sekolah, bukan aplikasi resmi pemerintah.</span>
            <span>Versi 1.0.0</span>
        </footer>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    const app = document.getElementById('app');
    const small = () => window.matchMedia('(max-width: 991px)').matches;
    document.getElementById('toggleSidebar')?.addEventListener('click', () => {
        app.classList.toggle(small() ? 'sidebar-open' : 'sidebar-collapsed');
    });
    document.getElementById('toggleTheme')?.addEventListener('click', () => {
        const next = document.documentElement.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
        document.documentElement.setAttribute('data-bs-theme', next);
        localStorage.setItem('rkas-theme', next);
    });
    document.querySelectorAll('form[data-loading]').forEach(f => f.addEventListener('submit', () => document.getElementById('loading').style.display = 'flex'));
    @if (session('success')) Swal.fire({icon: 'success', title: 'Berhasil', text: @json(session('success')), timer: 2500, showConfirmButton: false}); @endif
    @if (session('error')) Swal.fire({icon: 'error', title: 'Gagal', text: @json(session('error'))}); @endif
    // Konfirmasi hapus: <form data-confirm="Hapus data ini?">
    document.querySelectorAll('form[data-confirm]').forEach(f => f.addEventListener('submit', e => {
        e.preventDefault();
        Swal.fire({title: 'Yakin?', text: f.dataset.confirm, icon: 'warning', showCancelButton: true, confirmButtonText: 'Ya', cancelButtonText: 'Batal'})
            .then(r => r.isConfirmed && f.submit());
    }));
</script>
@stack('scripts')
</body>
</html>
