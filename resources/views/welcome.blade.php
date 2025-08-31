@extends('templates.app')

@section('content')
    <!-- Toolbar -->
    <div class="toolbar" id="kt_toolbar">
        <div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
            <div data-kt-swapper="true" data-kt-swapper-mode="prepend"
                data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}"
                class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
                <h1 class="d-flex text-dark fw-bolder fs-3 align-items-center my-1">
                    Dashboard
                    <span class="h-20px border-gray-300 border-start mx-4"></span>
                    <small class="text-muted fs-7 fw-normal my-1 ms-1">Selamat datang, {{ $user->name }}!</small>
                </h1>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-5 g-xl-8">
        @if ($user->role == 'admin')
            <!-- Total Users Card -->
            <div class="col-xl-3">
                <div class="card bg-body hoverable card-xl-stretch mb-xl-8">
                    <div class="card-body">
                        <span class="svg-icon svg-icon-primary svg-icon-3x ms-n1">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none">
                                <path opacity="0.3"
                                    d="M22 12C22 17.5 17.5 22 12 22S2 17.5 2 12S6.5 2 12 2S22 6.5 22 12ZM12 7C10.3 7 9 8.3 9 10C9 11.7 10.3 13 12 13C13.7 13 15 11.7 15 10C15 8.3 13.7 7 12 7Z"
                                    fill="currentColor" />
                                <path
                                    d="M12 22C14.6 22 17 21 18.7 19.4C17.9 16.9 15.2 15 12 15C8.8 15 6.1 16.9 5.3 19.4C7 21 9.4 22 12 22Z"
                                    fill="currentColor" />
                            </svg>
                        </span>
                        <div class="text-dark fw-bolder fs-2 mb-2 mt-5">{{ number_format($totalUsers) }}</div>
                        <div class="fw-bold text-gray-400">Total Users</div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Total Surat Pernyataan Card -->
        <div class="col-xl-3">
            <div class="card bg-body hoverable card-xl-stretch mb-xl-8">
                <div class="card-body">
                    <span class="svg-icon svg-icon-success svg-icon-3x ms-n1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none">
                            <path opacity="0.3"
                                d="M19 22H5C4.4 22 4 21.6 4 21V3C4 2.4 4.4 2 5 2H14L20 8V21C20 21.6 19.6 22 19 22ZM15 17C15 16.4 14.6 16 14 16H8C7.4 16 7 16.4 7 17C7 17.6 7.4 18 8 18H14C14.6 18 15 17.6 15 17ZM17 12C17 11.4 16.6 11 16 11H8C7.4 11 7 11.4 7 12C7 12.6 7.4 13 8 13H16C16.6 13 17 12.6 17 12ZM17 7C17 6.4 16.6 6 16 6H8C7.4 6 7 6.4 7 7C7 7.6 7.4 8 8 8H16C16.6 8 17 7.6 17 7Z"
                                fill="currentColor" />
                            <path d="M15 8H20L14 2V7C14 7.6 14.4 8 15 8Z" fill="currentColor" />
                        </svg>
                    </span>
                    <div class="text-dark fw-bolder fs-2 mb-2 mt-5">{{ number_format($totalSuratPernyataan) }}</div>
                    <div class="fw-bold text-gray-400">
                        @if ($user->role == 'admin')
                            Total Surat Pernyataan
                        @else
                            Surat Pernyataan Saya
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Total SPPD Card -->
        <div class="col-xl-3">
            <div class="card bg-body hoverable card-xl-stretch mb-xl-8">
                <div class="card-body">
                    <span class="svg-icon svg-icon-info svg-icon-3x ms-n1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none">
                            <path opacity="0.3"
                                d="M18.0624 15.3453L13.1624 20.7453C12.5624 21.4453 11.5624 21.4453 10.9624 20.7453L6.06242 15.3453C4.56242 13.6453 3.76242 11.4453 4.06242 8.94534C4.56242 5.34534 7.46242 2.44534 11.0624 2.04534C15.8624 1.54534 19.9624 5.24534 19.9624 9.94534C20.0624 12.0453 19.2624 13.9453 18.0624 15.3453Z"
                                fill="currentColor" />
                            <path
                                d="M12.0624 13.0453C13.7193 13.0453 15.0624 11.7022 15.0624 10.0453C15.0624 8.38849 13.7193 7.04535 12.0624 7.04535C10.4056 7.04535 9.06241 8.38849 9.06241 10.0453C9.06241 11.7022 10.4056 13.0453 12.0624 13.0453Z"
                                fill="currentColor" />
                        </svg>
                    </span>
                    <div class="text-dark fw-bolder fs-2 mb-2 mt-5">{{ number_format($totalSppd) }}</div>
                    <div class="fw-bold text-gray-400">
                        @if ($user->role == 'admin')
                            Total LAPORAN PERJALANAN DINAS
                        @else
                            LAPORAN PERJALANAN DINAS Saya
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Kegiatan Card -->
        <div class="col-xl-3">
            <div class="card bg-body hoverable card-xl-stretch mb-xl-8">
                <div class="card-body">
                    <span class="svg-icon svg-icon-warning svg-icon-3x ms-n1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none">
                            <rect opacity="0.3" x="2" y="2" width="20" height="20" rx="4"
                                fill="currentColor" />
                            <rect x="11" y="11" width="2.6" height="2.6" rx="1.3" fill="currentColor" />
                            <rect x="11" y="7" width="2.6" height="2.6" rx="1.3" fill="currentColor" />
                            <rect x="7" y="11" width="2.6" height="2.6" rx="1.3" fill="currentColor" />
                            <rect x="15" y="11" width="2.6" height="2.6" rx="1.3" fill="currentColor" />
                            <rect x="11" y="15" width="2.6" height="2.6" rx="1.3" fill="currentColor" />
                        </svg>
                    </span>
                    <div class="text-dark fw-bolder fs-2 mb-2 mt-5">{{ number_format($totalKegiatan) }}</div>
                    <div class="fw-bold text-gray-400">Total Kegiatan</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-5 g-xl-8">
        <!-- Chart Card -->
        <div class="col-xl-8">
            <div class="card card-xl-stretch mb-xl-8">
                <div class="card-header border-0 pt-5">
                    <h3 class="card-title align-items-start flex-column">
                        <span class="card-label fw-bolder fs-3 mb-1">SPPD Per Bulan {{ date('Y') }}</span>
                        <span class="text-muted fw-bold fs-7">Statistik SPPD dalam tahun ini</span>
                    </h3>
                    <div class="card-toolbar">
                        <div class="btn-group" data-kt-buttons="true">
                            <label class="btn btn-sm btn-outline btn-outline-dashed btn-outline-primary active">
                                <input class="btn-check" type="radio" name="kt_chart_widget_5_radio" value="1"
                                    checked="checked" />
                                <span>Tahun Ini</span>
                            </label>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="sppdChart" width="400" height="200"></canvas>
                </div>
            </div>
        </div>

        <!-- Recent SPPD Card -->
        <div class="col-xl-4">
            <div class="card card-xl-stretch mb-xl-8">
                <div class="card-header align-items-center border-0 mt-4">
                    <h3 class="card-title align-items-start flex-column">
                        <span class="fw-bolder mb-2 text-dark">LAPORAN PERJALANAN DINAS Terbaru</span>
                        <span class="text-muted fw-bold fs-7">{{ $recentSppd->count() }} LAPORAN PERJALANAN DINAS
                            terakhir</span>
                    </h3>
                </div>
                <div class="card-body pt-5">
                    @forelse($recentSppd as $sppd)
                        <div class="d-flex align-items-sm-center mb-7">
                            <div class="symbol symbol-50px me-5">
                                <span class="symbol-label bg-light-success text-success fs-8 fw-bolder">
                                    {{ strtoupper(substr($sppd->suratPernyataan->user->name, 0, 2)) }}
                                </span>
                            </div>
                            <div class="d-flex align-items-center flex-row-fluid flex-wrap">
                                <div class="flex-grow-1 me-2">
                                    <a href="#" class="text-gray-800 text-hover-primary fs-6 fw-bolder">
                                        {{ $sppd->suratPernyataan->user->name }}
                                    </a>
                                    <span class="text-muted fw-bold d-block fs-7">
                                        {{ $sppd->kegiatan ? $sppd->kegiatan->nama_kegiatan : 'Kegiatan tidak ditemukan' }}
                                    </span>
                                    <span class="text-muted fw-bold d-block fs-8">
                                        {{ $sppd->tujuan_kecamatan }}, {{ $sppd->tujuan_desa }}
                                    </span>
                                </div>
                                <span class="badge badge-light fs-8">{{ $sppd->formatted_start_date }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-5">
                            <span class="text-gray-500">Belum ada data LAPORAN PERJALANAN DINAS</span>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>


    <div class="modal fade" tabindex="-1" id="kt_modal_1">
        <div class="modal-dialog">
            <form action="{{ route('send.reminder') }}" method="post">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h3 class="modal-title">Kirim Reminder</h3>

                        <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal"
                            aria-label="Close">
                            <i class="ki-duotone ki-cross fs-1"><span class="path1"></span><span
                                    class="path2"></span></i>
                        </div>
                    </div>

                    <div class="modal-body">
                        <div>
                            <label for="" class="form-label">Kegiatan</label>
                            <select name="kegiatan_id" class="form-select mb-3" data-control="select2"
                                data-placeholder="Pilih Kegiatan Yang Ingin Dikirim Sebagai Reminder">
                                <option value=""></option>
                                @foreach ($kegiatans as $kegiatan)
                                    <option value="{{ $kegiatan->id }}">{{ $kegiatan->name }} - Deadline
                                        {{ $kegiatan->end_date }} +5 hari</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="" class="form-label">List Pegawai</label>
                            <select name="users[]" class="form-select mb-3" data-control="select2"
                                data-placeholder="Pilih User yang ingin di kirim reminder" multiple>
                                <option value=""></option>
                                @foreach ($users as $useritem)
                                    <option value="{{ $useritem->id }}">{{ $useritem->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Kirim Reminder</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row g-5 g-xl-8">
        <div class="col-xl-12">
            <div class="card card-xl-stretch mb-xl-8">
                <div class="card-header align-items-center border-0 mt-4 d-flex justify-between">
                    <h3 class="card-title align-items-start flex-column">
                        <span class="fw-bolder mb-2 text-dark">Quick Actions</span>
                        <span class="text-muted fw-bold fs-7">Aksi cepat untuk memulai</span>
                    </h3>

                    @if ($user->role == 'admin' || $user->is_ketuatim)
                      <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#kt_modal_1">Kirim
                        Reminder</button>
                    @else

                    @endif

                </div>
                <div class="card-body pt-5">
                    <div class="row g-3">
                        <div class="col-md-3 col-sm-6">
                            <a href="{{ route('application.create') }}" class="card bg-light-primary hoverable">
                                <div class="card-body text-center py-8">
                                    <span class="svg-icon svg-icon-primary svg-icon-3x">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none">
                                            <rect opacity="0.5" x="11.364" y="20.364" width="16" height="2"
                                                rx="1" transform="rotate(-90 11.364 20.364)"
                                                fill="currentColor" />
                                            <rect x="4.364" y="11.364" width="16" height="2" rx="1"
                                                fill="currentColor" />
                                        </svg>
                                    </span>
                                    <div class="text-gray-800 fw-bolder fs-6 mt-3">Buat Laporan Perjalanan Dinas</div>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <a href="{{ route('application.index') }}" class="card bg-light-success hoverable">
                                <div class="card-body text-center py-8">
                                    <span class="svg-icon svg-icon-success svg-icon-3x">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none">
                                            <path
                                                d="M17.5 11H6.5C4 11 2 9 2 6.5C2 4 4 2 6.5 2H17.5C20 2 22 4 22 6.5C22 9 20 11 17.5 11ZM15 6.5C15 7.9 16.1 9 17.5 9C18.9 9 20 7.9 20 6.5C20 5.1 18.9 4 17.5 4C16.1 4 15 5.1 15 6.5Z"
                                                fill="currentColor" />
                                            <path opacity="0.3"
                                                d="M17.5 22H6.5C4 22 2 20 2 17.5C2 15 4 13 6.5 13H17.5C20 13 22 15 22 17.5C22 20 20 22 17.5 22ZM4 17.5C4 18.9 5.1 20 6.5 20C7.9 20 9 18.9 9 17.5C9 16.1 7.9 15 6.5 15C5.1 15 4 16.1 4 17.5Z"
                                                fill="currentColor" />
                                        </svg>
                                    </span>
                                    <div class="text-gray-800 fw-bolder fs-6 mt-3">Lihat Semua LAPORAN PERJALANAN DINAS
                                    </div>
                                </div>
                            </a>
                        </div>
                        @if ($user->role == 'admin')
                            <div class="col-md-3 col-sm-6">
                                <a href="{{ route('users.index') }}" class="card bg-light-info hoverable">
                                    <div class="card-body text-center py-8">
                                        <span class="svg-icon svg-icon-info svg-icon-3x">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none">
                                                <path opacity="0.3"
                                                    d="M22 12C22 17.5 17.5 22 12 22S2 17.5 2 12S6.5 2 12 2S22 6.5 22 12ZM12 7C10.3 7 9 8.3 9 10C9 11.7 10.3 13 12 13C13.7 13 15 11.7 15 10C15 8.3 13.7 7 12 7Z"
                                                    fill="currentColor" />
                                                <path
                                                    d="M12 22C14.6 22 17 21 18.7 19.4C17.9 16.9 15.2 15 12 15C8.8 15 6.1 16.9 5.3 19.4C7 21 9.4 22 12 22Z"
                                                    fill="currentColor" />
                                            </svg>
                                        </span>
                                        <div class="text-gray-800 fw-bolder fs-6 mt-3">Kelola Users</div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <a href="{{ route('kegiatans.index') }}" class="card bg-light-warning hoverable">
                                    <div class="card-body text-center py-8">
                                        <span class="svg-icon svg-icon-warning svg-icon-3x">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none">
                                                <rect opacity="0.3" x="2" y="2" width="20" height="20"
                                                    rx="4" fill="currentColor" />
                                                <rect x="11" y="11" width="2.6" height="2.6" rx="1.3"
                                                    fill="currentColor" />
                                                <rect x="11" y="7" width="2.6" height="2.6" rx="1.3"
                                                    fill="currentColor" />
                                                <rect x="7" y="11" width="2.6" height="2.6" rx="1.3"
                                                    fill="currentColor" />
                                                <rect x="15" y="11" width="2.6" height="2.6" rx="1.3"
                                                    fill="currentColor" />
                                                <rect x="11" y="15" width="2.6" height="2.6" rx="1.3"
                                                    fill="currentColor" />
                                            </svg>
                                        </span>
                                        <div class="text-gray-800 fw-bolder fs-6 mt-3">Kelola Kegiatan</div>
                                    </div>
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('js')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            // Chart configuration
            const ctx = document.getElementById('sppdChart').getContext('2d');
            const sppdChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'],
                    datasets: [{
                        label: 'LAPORAN PERJALANAN DINAS',
                        data: @json($chartData),
                        borderColor: '#1BC5BD',
                        backgroundColor: 'rgba(27, 197, 189, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#1BC5BD',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 6,
                        pointHoverRadius: 8,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1,
                                color: '#A1A5B7'
                            },
                            grid: {
                                color: '#EFF2F5',
                                drawBorder: false
                            }
                        },
                        x: {
                            ticks: {
                                color: '#A1A5B7'
                            },
                            grid: {
                                color: '#EFF2F5',
                                drawBorder: false
                            }
                        }
                    },
                    elements: {
                        point: {
                            hoverBackgroundColor: '#1BC5BD'
                        }
                    },
                    interaction: {
                        intersect: false,
                        mode: 'index'
                    }
                }
            });
        </script>
    @endpush
@endsection
