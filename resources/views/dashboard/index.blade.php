@extends('layouts.app')
@section('title', 'Dashboard')
@section('breadcrumb')<li class="breadcrumb-item active">Dashboard</li>@endsection

@php $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.'); $pc = fn ($n) => number_format($n, 2, ',', '.') . '%'; @endphp

@section('content')
<div class="welcome mb-4">
    <div>
        <h2>Selamat Datang di Aplikasi RKAS</h2>
        <p class="mb-0 fs-5">Mewujudkan Perencanaan dan Pengelolaan Anggaran Sekolah<br>yang Transparan, Akuntabel dan Efektif</p>
    </div>
    <i class="bi bi-building ill"></i>
</div>

@if ($empty)
    <div class="card-x text-center py-5">
        <i class="bi bi-inbox display-3 text-muted"></i>
        <h5 class="mt-3">Belum ada tahun anggaran</h5>
        <p class="text-muted mb-0">Tambahkan Tahun Anggaran pada menu Data Master untuk mulai menyusun RKAS.</p>
    </div>
@else
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3"><div class="stat bg-s-blue"><i class="bi bi-file-earmark-text ico"></i><span>Total Rencana Kegiatan</span><span class="val">{{ $totalActivities }} Kegiatan</span><a class="more" href="{{ route('modul.soon', 'kegiatan') }}">Lihat Detail <i class="bi bi-arrow-right"></i></a></div></div>
    <div class="col-6 col-xl-3"><div class="stat bg-s-green"><i class="bi bi-cash-stack ico"></i><span>Total Anggaran</span><span class="val">{{ $rp($totalBudget) }}</span><a class="more" href="{{ route('modul.soon', 'penyusunan-anggaran') }}">Lihat Detail <i class="bi bi-arrow-right"></i></a></div></div>
    <div class="col-6 col-xl-3"><div class="stat bg-s-orange"><i class="bi bi-check-circle ico"></i><span>Realisasi Anggaran</span><span class="val">{{ $rp($realized) }}</span><span class="pill">{{ $pc($pctReal) }}</span><a class="more" href="{{ route('modul.soon', 'realisasi') }}">Lihat Detail <i class="bi bi-arrow-right"></i></a></div></div>
    <div class="col-6 col-xl-3"><div class="stat bg-s-purple"><i class="bi bi-bar-chart-line ico"></i><span>Sisa Anggaran</span><span class="val">{{ $rp($remaining) }}</span><span class="pill">{{ $pc($pctRemain) }}</span><a class="more" href="{{ route('modul.soon', 'laporan-sisa') }}">Lihat Detail <i class="bi bi-arrow-right"></i></a></div></div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-5">
        <div class="card-x h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="mb-0"><i class="bi bi-bar-chart-fill text-primary me-2"></i>Grafik Realisasi Anggaran</h6>
                <form method="GET"><select name="tahun" class="form-select form-select-sm" onchange="this.form.submit()">
                    @foreach ($years as $y)<option value="{{ $y->year }}" @selected($y->id === $fy->id)>Tahun {{ $y->year }}</option>@endforeach
                </select></form>
            </div>
            <div class="row align-items-center">
                <div class="col-sm-6 position-relative"><canvas id="chartReal" height="210"></canvas>
                    <div class="position-absolute top-50 start-50 translate-middle text-center"><div class="fs-4 fw-bold">{{ number_format($pctReal, 2, ',', '.') }}%</div><small>Realisasi</small></div></div>
                <div class="col-sm-6">
                    <p class="mb-3"><span class="dot" style="background:#1a73e8"></span>Realisasi<br><strong class="fs-5">{{ $rp($realized) }}</strong></p>
                    <p class="mb-0"><span class="dot" style="background:#dfe6f3"></span>Sisa Anggaran<br><strong class="fs-5">{{ $rp($remaining) }}</strong></p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card-x h-100">
            <div class="d-flex justify-content-between mb-2"><h6 class="mb-0"><i class="bi bi-calendar-check text-primary me-2"></i>Kegiatan Terbaru</h6><a href="{{ route('modul.soon', 'kegiatan') }}" class="small text-decoration-none">Lihat Semua <i class="bi bi-arrow-right"></i></a></div>
            <div class="table-responsive"><table class="table table-sm align-middle mb-0">
                <thead><tr><th>Tanggal</th><th>Kegiatan</th><th class="text-end">Anggaran</th><th>Status</th></tr></thead>
                <tbody>
                @forelse ($recent as $a)
                    <tr><td>{{ $a->start_date?->translatedFormat('d M Y') }}</td><td>{{ $a->name }}</td><td class="text-end">{{ $rp($a->budget_sum) }}</td>
                        <td><span class="badge text-bg-{{ $a->status_label[1] }}">{{ $a->status_label[0] }}</span></td></tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted py-4">Belum ada kegiatan.</td></tr>
                @endforelse
                </tbody></table></div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6"><div class="card-x"><h6>Anggaran per Program</h6><canvas id="chartProgram" height="150"></canvas></div></div>
    <div class="col-md-6"><div class="card-x"><h6>Anggaran per Sumber Dana</h6><canvas id="chartSource" height="150"></canvas></div></div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card-x h-100"><h6><i class="bi bi-megaphone-fill text-primary me-2"></i>Informasi Penting</h6>
            @forelse ($notes as $n)
                <div class="d-flex justify-content-between border-bottom py-2"><span><span class="dot" style="background:{{ $n->type === 'danger' ? '#e53935' : '#f59e0b' }}"></span>{{ $n->title }}</span><small class="text-muted text-nowrap ms-2">{{ $n->created_at->translatedFormat('d M Y') }}</small></div>
            @empty<p class="text-muted mb-0">Tidak ada informasi.</p>@endforelse
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card-x h-100"><h6><i class="bi bi-lightning-charge-fill text-primary me-2"></i>Menu Cepat</h6>
            <div class="row g-2">
                <div class="col-6 col-md-3"><a class="quick q-blue" href="{{ route('modul.soon', 'kegiatan') }}"><i class="bi bi-file-earmark-plus"></i>Tambah Kegiatan</a></div>
                <div class="col-6 col-md-3"><a class="quick q-green" href="{{ route('modul.soon', 'penyusunan-anggaran') }}"><i class="bi bi-calculator"></i>Input Anggaran</a></div>
                <div class="col-6 col-md-3"><a class="quick q-orange" href="{{ route('modul.soon', 'laporan-rkas') }}"><i class="bi bi-bar-chart"></i>Lihat Laporan</a></div>
                <div class="col-6 col-md-3"><a class="quick q-purple" href="{{ route('modul.soon', 'pengguna') }}"><i class="bi bi-gear"></i>Pengaturan Pengguna</a></div>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
@unless ($empty)
<script>
const rupiah = v => 'Rp ' + Number(v).toLocaleString('id-ID');
const tip = {callbacks: {label: c => ' ' + rupiah(c.parsed.y ?? c.parsed)}};
new Chart(document.getElementById('chartReal'), {type: 'doughnut',
    data: {labels: ['Realisasi', 'Sisa Anggaran'], datasets: [{data: [{{ $realized }}, {{ max($remaining, 0) }}], backgroundColor: ['#1a73e8', '#dfe6f3'], borderWidth: 0}]},
    options: {cutout: '72%', plugins: {legend: {display: false}, tooltip: tip}}});
const bar = (id, d, colors) => new Chart(document.getElementById(id), {type: 'bar',
    data: {labels: d.labels, datasets: [{data: d.values, backgroundColor: colors, borderRadius: 6}]},
    options: {plugins: {legend: {display: false}, tooltip: tip}, scales: {y: {ticks: {callback: v => (v / 1e6) + ' jt'}}}}});
bar('chartProgram', @json($programChart), ['#1a73e8', '#12a77a', '#f59e0b', '#8b5cf6']);
bar('chartSource', @json($sourceChart), ['#12a77a', '#1a73e8', '#8b5cf6']);
</script>
@endunless
@endpush
