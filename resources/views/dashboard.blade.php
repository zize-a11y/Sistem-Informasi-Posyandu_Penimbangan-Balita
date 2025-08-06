@extends('layouts.admin')

@section('content')
    <style>
        .border-left-primary { border-left: 0.25rem solid #4ba3f1 !important; }
        .border-left-secondary { border-left: 0.25rem solid #858796 !important; }
        .border-left-success { border-left: 0.25rem solid #1cc88a !important; }
        .border-left-info { border-left: 0.25rem solid #36b9cc !important; }
        .border-left-warning { border-left: 0.25rem solid #f6c23e !important; }
        .border-left-danger { border-left: 0.25rem solid #e74a3b !important; }
        .border-left-light { border-left: 0.25rem solid #f8f9fc !important; }
        .border-left-dark { border-left: 0.25rem solid #5a5c69 !important; }
    </style>

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
        </ol>
    </nav>

    {{-- TAMPILKAN INI HANYA UNTUK ADMIN --}}
    @if(Auth::user()->role == 'admin')
    <div class="row">
        <!-- Balita -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: #007bff">
                                Balita yang Terdata</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $jumlahBalita }} Balita</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
                <div class="d-flex justify-content-center">
                    <a href="/balita" class="justify-content-center text-decoration-none">
                        Info lebih lanjut <i class="fa fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Kas Masuk -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Kas Masuk</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                Rp.{{ number_format($jumlahMasuk, 0, ',', '.') }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-plus fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
                <div class="d-flex justify-content-center">
                    <a href="/kasmasuk" class="justify-content-center text-decoration-none">
                        Info lebih lanjut <i class="fa fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Kas Keluar -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Kas Keluar</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                Rp.{{ number_format($jumlahKeluar, 0, ',', '.') }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-minus fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
                <div class="d-flex justify-content-center">
                    <a href="/kaskeluar" class="justify-content-center text-decoration-none">
                        Info lebih lanjut <i class="fa fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Saldo -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Saldo Akhir</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                Rp.{{ number_format($saldo, 0, ',', '.') }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
                <div class="d-flex justify-content-center">
                    <a href="/keuangan" class="justify-content-center text-decoration-none">
                        Info lebih lanjut <i class="fa fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- TAMPILKAN UNTUK SEMUA USER --}}
    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-primary text-white">
            <h6 class="m-0 font-weight-bold">Jadwal Pelayanan Posyandu</h6>
        </div>
        <div class="card-body">
            @if($jadwals->isEmpty())
                <p class="text-muted">Belum ada jadwal pelayanan yang terdaftar.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="bg-light">
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Nama Kegiatan</th>
                                <th>Waktu</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($jadwals as $i => $jadwal)
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td>{{ \Carbon\Carbon::parse($jadwal->tanggal_kegiatan)->format('d M Y') }}</td>
                                    <td>{{ $jadwal->nama_kegiatan }}</td>
                                    <td>{{ $jadwal->waktu }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection
