@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="container dashboard-wrap py-4 py-lg-5">

    {{-- Header Dashboard --}}
    <div class="mb-4">
        <div class="eyebrow mb-2">Dashboard</div>
        <h3 class="dashboard-title mb-2">Ringkasan data siswa</h3>
        <p class="text-muted mb-0">
            Pantau perkembangan data siswa dari satu tempat.
        </p>
    </div>

    {{-- Banner Sambutan --}}
    <div class="welcome-panel p-4 p-lg-5 mb-4">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <div class="welcome-kicker mb-2">Informasi sekolah</div>
                <h2 class="mb-2">Kelola data siswa dengan lebih mudah.</h2>
                <p class="mb-0">Gunakan ringkasan di bawah untuk memantau data siswa dan mengakses daftar lengkap.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="{{ route('siswa.create') }}" class="btn btn-light-soft"><i class="bi bi-plus-lg me-2"></i>Tambah siswa baru</a>
            </div>
        </div>
    </div>

    {{-- Ringkasan Data --}}
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h5 class="section-heading mb-0">Ikhtisar data</h5>
        <span class="text-muted small">Diperbarui otomatis</span>
    </div>

    <div class="row g-3">

        {{-- Total Siswa --}}
        <div class="col-md-3 col-sm-6">
            <div class="stat-card h-100 p-1">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="stat-label mb-2">Total siswa</p>
                            <h2 class="stat-value mb-0">{{ number_format($totalSiswa) }}</h2>
                        </div>
                        <div class="bg-primary bg-opacity-10 rounded-3 p-3">
                            <span class="stat-icon icon-purple"><i class="bi bi-people-fill"></i></span>
                        </div>
                    </div>
                    <small class="text-muted">Siswa terdaftar</small>
                </div>
            </div>
        </div>

        {{-- Siswa Laki-laki --}}
        <div class="col-md-3 col-sm-6">
            <div class="stat-card h-100 p-1">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="stat-label mb-2">Siswa laki-laki</p>
                            <h2 class="stat-value mb-0">{{ number_format($lakiLaki) }}</h2>
                        </div>
                        <div class="bg-success bg-opacity-10 rounded-3 p-3">
                            <span class="stat-icon icon-green"><i class="bi bi-person-fill"></i></span>
                        </div>
                    </div>
                    <small class="text-muted">Dari total siswa</small>
                </div>
            </div>
        </div>

        {{-- Siswa Perempuan --}}
        <div class="col-md-3 col-sm-6">
            <div class="stat-card h-100 p-1">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="stat-label mb-2">Siswa perempuan</p>
                            <h2 class="stat-value mb-0">{{ number_format($perempuan) }}</h2>
                        </div>
                        <div class="bg-danger bg-opacity-10 rounded-3 p-3">
                            <span class="stat-icon icon-pink"><i class="bi bi-person-hearts"></i></span>
                        </div>
                    </div>
                    <small class="text-muted">Dari total siswa</small>
                </div>
            </div>
        </div>

        {{-- Jumlah Kelas --}}
        <div class="col-md-3 col-sm-6">
            <div class="stat-card h-100 p-1">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="stat-label mb-2">Jumlah kelas</p>
                            <h2 class="stat-value mb-0">{{ number_format($totalKelas) }}</h2>
                        </div>
                        <div class="bg-warning bg-opacity-10 rounded-3 p-3">
                            <span class="stat-icon icon-orange"><i class="bi bi-building"></i></span>
                        </div>
                    </div>
                    <small class="text-muted">Kelas terdaftar</small>
                </div>
            </div>
        </div>

    </div>

    {{-- Grafik Data Siswa --}}
    <div class="row g-4 mt-1">
        <div class="col-lg-7">
            <section class="info-card chart-card h-100 p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div><h5 class="section-heading mb-1">Siswa per kelas</h5><p class="text-muted small mb-0">Jumlah siswa pada setiap kelas</p></div>
                    <span class="chart-icon"><i class="bi bi-bar-chart-fill"></i></span>
                </div>
                <div class="chart-area"><canvas id="classChart"></canvas></div>
            </section>
        </div>
        <div class="col-lg-5">
            <section class="info-card chart-card h-100 p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div><h5 class="section-heading mb-1">Komposisi siswa</h5><p class="text-muted small mb-0">Berdasarkan jenis kelamin</p></div>
                    <span class="chart-icon"><i class="bi bi-pie-chart-fill"></i></span>
                </div>
                <div class="chart-area chart-area-pie"><canvas id="genderChart"></canvas></div>
            </section>
        </div>
    </div>

    {{-- Tabel Data Siswa Read-only --}}
    <div class="info-card mt-4 overflow-hidden">
        <div class="card-body p-4 pb-3">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h5 class="fw-bold mb-1">Data Siswa</h5>
                    <p class="text-muted small mb-0">Daftar siswa terbaru · hanya untuk dilihat</p>
                </div>
                <a href="{{ route('siswa.index') }}" class="btn btn-outline-primary btn-sm rounded-3">
                    Lihat semua <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table dashboard-table align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">No</th>
                        <th>NIS</th>
                        <th>Nama Siswa</th>
                        <th>Jenis Kelamin</th>
                        <th>Kelas</th>
                        <th class="pe-4">Jurusan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($siswaTerbaru as $siswa)
                        <tr>
                            <td class="ps-4 text-muted">{{ $loop->iteration }}</td>
                            <td><span class="nis-badge">{{ $siswa->nis }}</span></td>
                            <td class="fw-semibold">{{ $siswa->nama }}</td>
                            <td>
                                <span class="gender-badge {{ $siswa->jenis_kelamin === 'Laki-laki' ? 'gender-male' : 'gender-female' }}">
                                    <i class="bi {{ $siswa->jenis_kelamin === 'Laki-laki' ? 'bi-gender-male' : 'bi-gender-female' }} me-1"></i>{{ $siswa->jenis_kelamin }}
                                </span>
                            </td>
                            <td>{{ $siswa->kelas }}</td>
                            <td class="pe-4">{{ $siswa->jurusan }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data siswa.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Informasi Tambahan --}}
    <div class="row g-3 mt-2">

        <div class="col-md-6">
            <div class="info-card h-100">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3">Tentang Aplikasi</h6>
                    <p class="text-secondary mb-0">
                        Sistem Manajemen Data Siswa digunakan
                        untuk membantu pengelolaan informasi
                        siswa dan kelas secara teratur.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="info-card h-100">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3">Panduan Penggunaan</h6>
                    <p class="text-secondary mb-0">
                        Gunakan menu Data Siswa untuk menambah,
                        melihat, mengedit, dan menghapus data siswa.
                    </p>
                </div>
            </div>
        </div>

    </div>

    {{-- Footer --}}
    <div class="text-center border-top mt-5 pt-3">
        <small class="text-secondary">
            &copy; {{ date('Y') }} Sistem Manajemen Data Siswa.
            All rights reserved.
        </small>
    </div>

</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
    const classLabels = @json($siswaPerKelas->keys()->values());
    const classValues = @json($siswaPerKelas->values()->values());
    const genderValues = @json([$lakiLaki, $perempuan]);
    const chartInstances = [];

    function chartTheme() {
        const dark = document.documentElement.dataset.theme === 'dark';
        return {
            text: dark ? '#a2abc0' : '#748094',
            grid: dark ? '#30394e' : '#e8edf4',
            surface: dark ? '#1d2433' : '#ffffff',
        };
    }

    function createCharts() {
        const theme = chartTheme();
        chartInstances.forEach((chart) => chart.destroy());
        chartInstances.length = 0;

        chartInstances.push(new Chart(document.getElementById('classChart'), {
            type: 'bar',
            data: { labels: classLabels, datasets: [{ label: 'Jumlah siswa', data: classValues, backgroundColor: '#4658d9', borderRadius: 5, maxBarThickness: 38 }] },
            options: { maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { x: { ticks: { color: theme.text }, grid: { display: false } }, y: { beginAtZero: true, ticks: { precision: 0, color: theme.text }, grid: { color: theme.grid } } } }
        }));

        chartInstances.push(new Chart(document.getElementById('genderChart'), {
            type: 'doughnut',
            data: { labels: ['Laki-laki', 'Perempuan'], datasets: [{ data: genderValues, backgroundColor: ['#1da874', '#df5a83'], borderColor: theme.surface, borderWidth: 4 }] },
            options: { maintainAspectRatio: false, cutout: '64%', plugins: { legend: { position: 'bottom', labels: { color: theme.text, usePointStyle: true, padding: 18 } } } }
        }));
    }

    createCharts();
    document.addEventListener('themechange', createCharts);
</script>
@endpush
