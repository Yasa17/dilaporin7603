@extends('templates.app')

@section('content')
    <div class="card">
        <div class="card-body">
            <!-- Toolbar Header -->
            <div class="toolbar" id="kt_toolbar">
                <div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
                    <div data-kt-swapper="true" data-kt-swapper-mode="prepend"
                        data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}"
                        class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
                        <h1 class="d-flex text-dark fw-bolder fs-3 align-items-center my-1">
                            Application
                            <span class="h-20px border-gray-300 border-start mx-4"></span>
                            <small class="text-muted fs-7 fw-normal my-1 ms-1">Kelola data laporan Perjalanan Dinas</small>
                        </h1>
                    </div>
                    <div class="d-flex align-items-center py-1">
                        <a href="{{ route('application.create') }}" class="btn btn-sm btn-primary" id="kt_add_user_btn">
                            <span class="svg-icon svg-icon-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none">
                                    <rect opacity="0.5" x="11.364" y="20.364" width="16" height="2" rx="1"
                                        transform="rotate(-90 11.364 20.364)" fill="currentColor" />
                                    <rect x="4.364" y="11.364" width="16" height="2" rx="1"
                                        fill="currentColor" />
                                </svg>
                            </span>
                            Buat laporan Perjalanan Dinas
                        </a>
                    </div>
                </div>
            </div>

            <!-- Alert Messages -->
            @if (session('success'))
                <div class="alert alert-success d-flex align-items-center p-5 mb-10">
                    <span class="svg-icon svg-icon-2hx svg-icon-success me-4">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none">
                            <rect opacity="0.3" x="2" y="2" width="20" height="20" rx="10"
                                fill="currentColor" />
                            <path
                                d="M10.4343 12.4343L8.75 10.75C8.33579 10.3358 7.66421 10.3358 7.25 10.75C6.83579 11.1642 6.83579 11.8358 7.25 12.25L9.25 14.25C9.66421 14.6642 10.3358 14.6642 10.75 14.25L16.25 8.75C16.6642 8.33579 16.6642 7.66421 16.25 7.25C15.8358 6.83579 15.1642 6.83579 14.75 7.25L10.4343 12.4343Z"
                                fill="currentColor" />
                        </svg>
                    </span>
                    <div class="d-flex flex-column">
                        <span>{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger d-flex align-items-center p-5 mb-10">
                    <span class="svg-icon svg-icon-2hx svg-icon-danger me-4">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none">
                            <rect opacity="0.3" x="2" y="2" width="20" height="20" rx="10"
                                fill="currentColor" />
                            <rect x="7" y="15.3137" width="12" height="2" rx="1"
                                transform="rotate(-45 7 15.3137)" fill="currentColor" />
                            <rect x="8.41422" y="7" width="12" height="2" rx="1"
                                transform="rotate(45 8.41422 7)" fill="currentColor" />
                        </svg>
                    </span>
                    <div class="d-flex flex-column">
                        <span>{{ session('error') }}</span>
                    </div>
                </div>
            @endif

            <!-- Table Card -->
            <div class="card card-flush">
                <div class="card-header align-items-center py-5 gap-2 gap-md-5">
                    <div class="card-title">
                        <div class="d-flex align-items-center position-relative my-1">
                            <span class="svg-icon svg-icon-1 position-absolute ms-4">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none">
                                    <rect opacity="0.5" x="17.0365" y="15.1223" width="8.15546" height="2"
                                        rx="1" transform="rotate(45 17.0365 15.1223)" fill="currentColor" />
                                    <path
                                        d="M11 19C6.55556 19 3 15.4444 3 11C3 6.55556 6.55556 3 11 3C15.4444 3 19 6.55556 19 11C19 15.4444 15.4444 19 11 19ZM11 5C7.53333 5 5 7.53333 5 11C5 14.4667 7.53333 17 11 17C14.4667 17 17 14.4667 17 11C17 7.53333 14.4667 5 11 5Z"
                                        fill="currentColor" />
                                </svg>
                            </span>
                            <input type="text" data-kt-docs-table-filter="search"
                                class="form-control form-control-solid w-250px ps-14"
                                placeholder="Cari data laporan perjalanan dinas" />
                        </div>
                    </div>
                </div>

                <div class="card-body pt-0">
                    <div class="table-responsive">
                        <table class="table align-middle table-row-dashed fs-6 gy-5" id="kt_docs_datatable">
                            <thead>
                                <tr class="text-start text-gray-400 fw-bolder fs-7 text-uppercase gs-0">
                                    <th class="min-w-100px">No</th>
                                    <th class="min-w-150px">Nama Pemohon</th>
                                    <th class="min-w-150px">Unit Kerja</th>
                                    <th class="min-w-150px">Kegiatan</th>
                                    <th class="min-w-120px">Tanggal Mulai</th>
                                    <th class="min-w-120px">Tanggal Selesai</th>
                                    <th class="min-w-100px">Status LAPORAN PERJALANAN DINAS</th>
                                    <th class="text-end min-w-200px">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="fw-bold text-gray-600">
                                @forelse($paginated as $index => $item)
                                    <tr>
                                        <td>{{ $paginated->firstItem() + $index }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="symbol symbol-50px me-5">
                                                    <span
                                                        class="symbol-label bg-light-primary text-primary fs-8 fw-bolder">
                                                        {{ strtoupper(substr($item->user->name, 0, 2)) }}
                                                    </span>
                                                </div>
                                                <div class="d-flex justify-content-start flex-column">
                                                    <span
                                                        class="text-dark fw-bolder text-hover-primary mb-1 fs-6">{{ $item->user->name }}</span>
                                                    <span
                                                        class="text-muted fw-bold text-muted d-block fs-7">{{ $item->user->email }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $item->unit_kerja }}</td>
                                        <td>
                                            @if ($item->sppd && $item->sppd->kegiatan)
                                                {{ $item->sppd->kegiatan->name ?? 'Tidak ada kegiatan' }}
                                            @else
                                                <span class="text-muted">Belum ada SPPD</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($item->sppd)
                                                {{ \Carbon\Carbon::parse($item->sppd->start_date)->format('d/m/Y') }}
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($item->sppd)
                                                {{ \Carbon\Carbon::parse($item->sppd->end_date)->format('d/m/Y') }}
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($item->sppd && $item->sppd->sppd_path)
                                                <span class="badge badge-light-success">Selesai</span>
                                            @elseif($item->sppd)
                                                <span class="badge badge-light-warning">Menunggu LAPORAN PERJALANAN
                                                    DINAS</span>
                                            @else
                                                <span class="badge badge-light-info">Menunggu LAPORAN PERJALANAN
                                                    DINAS</span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <div class="d-flex justify-content-end flex-shrink-0">
                                                <!-- Download SP Button -->
                                                <form
                                                    action="{{ route('applications.download.surat-pernyataan', $item->id) }}"
                                                    method="POST" style="display: inline;">
                                                    @csrf
                                                    <button type="submit"
                                                        class="btn btn-icon btn-bg-light btn-active-color-primary btn-sm me-1"
                                                        data-bs-toggle="tooltip" data-bs-placement="top"
                                                        title="Download Surat Pernyataan">
                                                        <span class="svg-icon svg-icon-3 text-success">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                                height="24" viewBox="0 0 24 24" fill="none">
                                                                <path opacity="0.3"
                                                                    d="M19 22H5C4.4 22 4 21.6 4 21V3C4 2.4 4.4 2 5 2H14L20 8V21C20 21.6 19.6 22 19 22ZM15 17C15 16.4 14.6 16 14 16H8C7.4 16 7 16.4 7 17C7 17.6 7.4 18 8 18H14C14.6 18 15 17.6 15 17ZM17 12C17 11.4 16.6 11 16 11H8C7.4 11 7 11.4 7 12C7 12.6 7.4 13 8 13H16C16.6 13 17 12.6 17 12ZM17 7C17 6.4 16.6 6 16 6H8C7.4 6 7 6.4 7 7C7 7.6 7.4 8 8 8H16C16.6 8 17 7.6 17 7Z"
                                                                    fill="currentColor" />
                                                                <path d="M15 8H20L14 2V7C14 7.6 14.4 8 15 8Z"
                                                                    fill="currentColor" />
                                                            </svg>
                                                        </span>
                                                    </button>
                                                </form>

                                                <!-- Download SPPD Button -->
                                                @if ($item->sppd && $item->sppd->sppd_path)
                                                    <a href="{{ route('sppd.download', $item->sppd->id) }}"
                                                        class="btn btn-icon btn-bg-light btn-active-color-success btn-sm me-1"
                                                        data-bs-toggle="tooltip" data-bs-placement="top"
                                                        title="Download LAPORAN PERJALANAN DINAS">
                                                        <span class="svg-icon svg-icon-3 text-warning">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                                height="24" viewBox="0 0 24 24" fill="none">
                                                                <path
                                                                    d="M11.4343 12.7344L7.25 8.55005C6.83579 8.13583 6.16421 8.13584 5.75 8.55005C5.33579 8.96426 5.33579 9.63583 5.75 10.05L11.2929 15.5929C11.6834 15.9835 12.3166 15.9835 12.7071 15.5929L18.25 10.05C18.6642 9.63584 18.6642 8.96426 18.25 8.55005C17.8358 8.13584 17.1642 8.13584 16.75 8.55005L12.5657 12.7344C12.2533 13.0468 11.7467 13.0468 11.4343 12.7344Z"
                                                                    fill="currentColor" />
                                                            </svg>
                                                        </span>
                                                    </a>
                                                    <button type="button"
                                                        class="btn btn-icon btn-bg-light btn-active-color-primary btn-sm btn-send-email"
                                                        data-app-id="{{ $item->id }}"
                                                        data-default-user-id="{{ $item->user_id }}"
                                                        data-bs-toggle="modal" data-bs-target="#emailModal"
                                                        title="Kirim Email">
                                                        <span class="svg-icon svg-icon-3 text-primary">
                                                            <!-- icon email -->
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                                height="24" viewBox="0 0 24 24" fill="none">
                                                                <path opacity="0.3"
                                                                    d="M20 6H4C3.4 6 3 6.4 3 7V17C3 17.6 3.4 18 4 18H20C20.6 18 21 17.6 21 17V7C21 6.4 20.6 6 20 6Z"
                                                                    fill="currentColor" />
                                                                <path d="M20 6L12 13L4 6H20Z" fill="currentColor" />
                                                            </svg>
                                                        </span>
                                                    </button>
                                                @else
                                                    <button class="btn btn-icon btn-bg-light btn-sm me-1" disabled
                                                        data-bs-toggle="tooltip" data-bs-placement="top"
                                                        title="LAPORAN PERJALANAN DINAS belum tersedia">
                                                        <span class="svg-icon svg-icon-3 text-muted">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                                height="24" viewBox="0 0 24 24" fill="none">
                                                                <path
                                                                    d="M11.4343 12.7344L7.25 8.55005C6.83579 8.13583 6.16421 8.13584 5.75 8.55005C5.33579 8.96426 5.33579 9.63583 5.75 10.05L11.2929 15.5929C11.6834 15.9835 12.3166 15.9835 12.7071 15.5929L18.25 10.05C18.6642 9.63584 18.6642 8.96426 18.25 8.55005C17.8358 8.13584 17.1642 8.13584 16.75 8.55005L12.5657 12.7344C12.2533 13.0468 11.7467 13.0468 11.4343 12.7344Z"
                                                                    fill="currentColor" />
                                                            </svg>
                                                        </span>
                                                    </button>
                                                @endif

                                                <!-- Delete Button -->
                                                <button class="btn btn-icon btn-bg-light btn-active-color-danger btn-sm"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#delete_modal_{{ $item->id }}"
                                                    data-bs-toggle="tooltip" data-bs-placement="top" title="Hapus Data">
                                                    <span class="svg-icon svg-icon-3">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                            height="24" viewBox="0 0 24 24" fill="none">
                                                            <path
                                                                d="M5 9C5 8.44772 5.44772 8 6 8H18C18.5523 8 19 8.44772 19 9V18C19 19.6569 17.6569 21 16 21H8C6.34315 21 5 19.6569 5 18V9Z"
                                                                fill="currentColor" />
                                                            <path opacity="0.5"
                                                                d="M5 5C5 4.44772 5.44772 4 6 4H18C18.5523 4 19 4.44772 19 5V5C19 5.55228 18.5523 6 18 6H6C5.44772 6 5 5.55228 5 5V5Z"
                                                                fill="currentColor" />
                                                            <path opacity="0.5"
                                                                d="M9 4C9 3.44772 9.44772 3 10 3H14C14.5523 3 15 3.44772 15 4V4H9V4Z"
                                                                fill="currentColor" />
                                                        </svg>
                                                    </span>
                                                </button>
                                            </div>

                                            <!-- Delete Modal -->
                                            <div class="modal fade" id="delete_modal_{{ $item->id }}" tabindex="-1"
                                                aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered mw-650px">
                                                    <div class="modal-content">
                                                        <div class="modal-header" id="kt_modal_add_user_header">
                                                            <h2 class="fw-bolder">Konfirmasi Hapus</h2>
                                                            <div class="btn btn-icon btn-sm btn-active-icon-primary"
                                                                data-bs-dismiss="modal">
                                                                <span class="svg-icon svg-icon-1">
                                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                                        height="24" viewBox="0 0 24 24"
                                                                        fill="none">
                                                                        <rect opacity="0.5" x="6" y="17.3137"
                                                                            width="16" height="2" rx="1"
                                                                            transform="rotate(-45 6 17.3137)"
                                                                            fill="currentColor" />
                                                                        <rect x="7.41422" y="6" width="16"
                                                                            height="2" rx="1"
                                                                            transform="rotate(45 7.41422 6)"
                                                                            fill="currentColor" />
                                                                    </svg>
                                                                </span>
                                                            </div>
                                                        </div>
                                                        <div class="modal-body px-5 my-7">
                                                            <div class="fv-row mb-7">
                                                                <p>Apakah Anda yakin ingin menghapus data laporan perjalanan
                                                                    dinas untuk <strong>{{ $item->user->name }}</strong>?
                                                                </p>
                                                                <p class="text-muted">Data yang dihapus tidak dapat
                                                                    dikembalikan.</p>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-light"
                                                                data-bs-dismiss="modal">Batal</button>
                                                            <form action="{{ route('application.destroy', $item->id) }}"
                                                                method="POST" class="d-inline">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit"
                                                                    class="btn btn-danger">Hapus</button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-10">
                                            <div class="d-flex flex-column align-items-center">
                                                <span class="svg-icon svg-icon-5x svg-icon-muted mb-5">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                        viewBox="0 0 24 24" fill="none">
                                                        <rect opacity="0.3" x="2" y="2" width="20" height="20"
                                                            rx="5" fill="currentColor" />
                                                        <rect x="7" y="15.3137" width="12" height="2"
                                                            rx="1" transform="rotate(-45 7 15.3137)"
                                                            fill="currentColor" />
                                                        <rect x="8.41422" y="7" width="12" height="2"
                                                            rx="1" transform="rotate(45 8.41422 7)"
                                                            fill="currentColor" />
                                                    </svg>
                                                </span>
                                                <span class="fs-6 fw-bolder text-gray-500">Belum ada data laporan
                                                    perjalanan
                                                    dinas</span>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if ($paginated->hasPages())
                        <div class="d-flex flex-stack flex-wrap pt-10">
                            <div class="fs-6 fw-bold text-gray-700">
                                Menampilkan {{ $paginated->firstItem() }} sampai {{ $paginated->lastItem() }}
                                dari {{ $paginated->total() }} data
                            </div>
                            <ul class="pagination">
                                {{-- Previous Page Link --}}
                                @if ($paginated->onFirstPage())
                                    <li class="page-item previous disabled">
                                        <span class="page-link">
                                            <i class="previous"></i>
                                        </span>
                                    </li>
                                @else
                                    <li class="page-item previous">
                                        <a href="{{ $paginated->previousPageUrl() }}" class="page-link">
                                            <i class="previous"></i>
                                        </a>
                                    </li>
                                @endif

                                {{-- Pagination Elements --}}
                                @foreach ($paginated->getUrlRange(1, $paginated->lastPage()) as $page => $url)
                                    @if ($page == $paginated->currentPage())
                                        <li class="page-item active">
                                            <span class="page-link">{{ $page }}</span>
                                        </li>
                                    @else
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                        </li>
                                    @endif
                                @endforeach

                                {{-- Next Page Link --}}
                                @if ($paginated->hasMorePages())
                                    <li class="page-item next">
                                        <a href="{{ $paginated->nextPageUrl() }}" class="page-link">
                                            <i class="next"></i>
                                        </a>
                                    </li>
                                @else
                                    <li class="page-item next disabled">
                                        <span class="page-link">
                                            <i class="next"></i>
                                        </span>
                                    </li>
                                @endif
                            </ul>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>


    <div class="modal fade" id="emailModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-md"> {{-- lebih kecil --}}
            <div class="modal-content">
                <div class="modal-header py-3">
                    <h2 class="fw-bolder fs-4 mb-0">Kirim Email Laporan</h2>
                    <button type="button" class="btn btn-icon" data-bs-dismiss="modal" aria-label="Close">
                        <span class="svg-icon svg-icon-1">✕</span>
                    </button>
                </div>

                <form method="POST" action="{{ route('applications.send-email') }}">
                    @csrf
                    <input type="hidden" name="application_id" id="email_application_id">

                    <div class="modal-body py-4 px-4">
                        {{-- Penerima --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold mb-2">Penerima</label>
                            <select id="email_recipients" name="recipients[]" class="form-select js-recipients"
                                data-control="select2" multiple required>
                                @foreach ($users as $u)
                                    <option value="{{ $u->id }}" data-email="{{ $u->email }}">
                                        {{ $u->name }} — {{ $u->email }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Subjek --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold mb-2">Subjek</label>
                            <input type="text" class="form-control" name="subject" value="Laporan Perjalanan Dinas"
                                required>
                        </div>

                        <div>
                            <label class="form-label fw-semibold mb-2">Pesan</label>
                            <textarea class="form-control" name="message" rows="4"
                                placeholder="Halo, terlampir laporan perjalanan dinas. Terima kasih."></textarea>
                        </div>
                    </div>

                    <div class="modal-footer py-3 px-4">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Kirim</button>
                    </div>
                </form>
            </div>
        </div>
    </div>




    @push('js')
        <script>
            // Initialize tooltips
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            })

            // Simple search functionality
            document.querySelector('[data-kt-docs-table-filter="search"]').addEventListener('keyup', function(e) {
                const searchTerm = e.target.value.toLowerCase();
                const tableRows = document.querySelectorAll('#kt_docs_datatable tbody tr');

                tableRows.forEach(function(row) {
                    const text = row.textContent.toLowerCase();
                    row.style.display = text.includes(searchTerm) ? '' : 'none';
                });
            });

            const emailModalEl = document.getElementById('emailModal');
            const recipientsSelect = document.getElementById('email_recipients');
            const appIdInput = document.getElementById('email_application_id');

            // buka modal => set application_id + preselect default user
            document.querySelectorAll('.btn-send-email').forEach(btn => {
                btn.addEventListener('click', () => {
                    const appId = btn.getAttribute('data-app-id');
                    const defaultUserId = btn.getAttribute('data-default-user-id');


                    appIdInput.value = appId;

                    // clear selection
                    Array.from(recipientsSelect.options).forEach(o => o.selected = false);

                    // preselect pemohon (optional)
                    if (defaultUserId) {
                        const opt = Array.from(recipientsSelect.options).find(o => o.value === defaultUserId);
                        if (opt) opt.selected = true;
                    }
                });
            });

            emailModalEl.addEventListener('hidden.bs.modal', () => {
                appIdInput.value = '';
                Array.from(recipientsSelect.options).forEach(o => o.selected = false);
            });
        </script>
    @endpush
@endsection
