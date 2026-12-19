<header class="topbar">
    <button class="btn btn-link text-reset fs-3 p-0" id="toggleSidebar" aria-label="Menu"><i class="bi bi-list"></i></button>
    <div class="app-title me-auto">
        <strong>Aplikasi RKAS</strong><br><small class="text-muted">Rencana Kegiatan dan Anggaran Sekolah</small>
    </div>
    <div class="d-none d-md-flex align-items-center gap-2">
        <i class="bi bi-bank2 fs-3 text-primary"></i>
        <span class="fw-semibold">{{ auth()->user()->school?->name ?? 'Semua Sekolah' }}</span>
    </div>
    <button class="btn btn-sm btn-outline-secondary" id="toggleTheme" title="Mode gelap"><i class="bi bi-moon-stars"></i></button>
    <div class="dropdown">
        <a href="#" class="d-flex align-items-center gap-2 text-reset text-decoration-none" data-bs-toggle="dropdown">
            <span class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center" style="width:40px;height:40px">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </span>
            <span class="d-none d-sm-block lh-sm">
                <span class="fw-semibold">{{ auth()->user()->username }}</span><br>
                <small class="text-muted">{{ auth()->user()->role?->name }}</small>
            </span>
            <i class="bi bi-chevron-down small"></i>
        </a>
        <ul class="dropdown-menu dropdown-menu-end">
            <li class="dropdown-header">{{ auth()->user()->name }}</li>
            <li>
                <form method="POST" action="{{ route('logout') }}">@csrf
                    <button class="dropdown-item"><i class="bi bi-box-arrow-left me-2"></i>Keluar</button>
                </form>
            </li>
        </ul>
    </div>
</header>
