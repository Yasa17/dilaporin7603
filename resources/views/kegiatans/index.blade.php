@extends('templates.app')

@section('content')
    <!--begin::Toolbar-->
    <div class="toolbar" id="kt_toolbar">
        <div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
            <div data-kt-swapper="true" data-kt-swapper-mode="prepend"
                data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}"
                class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
                <h1 class="d-flex text-dark fw-bolder fs-3 align-items-center my-1">
                    Manajemen Kegiatan
                    <span class="h-20px border-gray-300 border-start mx-4"></span>
                    <small class="text-muted fs-7 fw-normal my-1 ms-1">Kelola data kegiatan sistem</small>
                </h1>
            </div>
            <div class="d-flex align-items-center py-1">
                <button type="button" class="btn btn-sm btn-primary" id="kt_add_kegiatan_btn">
                    <span class="svg-icon svg-icon-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none">
                            <rect opacity="0.5" x="11.364" y="20.364" width="16" height="2" rx="1"
                                transform="rotate(-90 11.364 20.364)" fill="currentColor" />
                            <rect x="4.364" y="11.364" width="16" height="2" rx="1" fill="currentColor" />
                        </svg>
                    </span>
                    Tambah Kegiatan
                </button>
            </div>
        </div>
    </div>
    <!--end::Toolbar-->

    <!--begin::Content-->
    <div id="kt_content_container" class="container-fluid">
        <!--begin::Card-->
        <div class="card">
            <!--begin::Card header-->
            <div class="card-header border-0 pt-6">
                <!--begin::Card title-->
                <div class="card-title">
                    <!--begin::Search-->
                    <div class="d-flex align-items-center position-relative my-1">
                        <span class="svg-icon svg-icon-1 position-absolute ms-6">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none">
                                <rect opacity="0.5" x="17.0365" y="15.1223" width="8.15546" height="2" rx="1"
                                    transform="rotate(45 17.0365 15.1223)" fill="currentColor" />
                                <path
                                    d="M11 19C6.55556 19 3 15.4444 3 11C3 6.55556 6.55556 3 11 3C15.4444 3 19 6.55556 19 11C19 15.4444 15.4444 19 11 19ZM11 5C7.53333 5 5 7.53333 5 11C5 14.4667 7.53333 17 11 17C14.4667 17 17 14.4667 17 11C17 7.53333 14.4667 5 11 5Z"
                                    fill="currentColor" />
                            </svg>
                        </span>
                        <input type="text" data-kt-kegiatan-table-filter="search"
                            class="form-control form-control-solid w-250px ps-14" placeholder="Cari nama kegiatan..."
                            value="{{ $q ?? '' }}" name="q" />
                    </div>
                    <!--end::Search-->
                </div>
                <!--begin::Card title-->
            </div>
            <!--end::Card header-->

            <!--begin::Card body-->
            <div class="card-body py-4">
                <!--begin::Table-->
                <table class="table align-middle table-row-dashed fs-6 gy-5" id="kt_table_kegiatans">
                    <!--begin::Table head-->
                    <thead>
                        <tr class="text-start text-muted fw-bolder fs-7 text-uppercase gs-0">
                            <th class="min-w-125px">Nama Kegiatan</th>
                            <th class="min-w-125px">Tanggal Mulai</th>
                            <th class="min-w-125px">Tanggal Selesai</th>
                            <th class="text-end min-w-100px">Actions</th>
                        </tr>
                    </thead>
                    <!--end::Table head-->
                    <!--begin::Table body-->
                    <tbody class="text-gray-600 fw-bold">
                        @forelse ($kegiatans as $kegiatan)
                            <tr>
                                <td>
                                    <span class="text-dark fw-bolder d-block fs-6">{{ $kegiatan->name }}</span>
                                </td>
                                <td>
                                    <span class="text-dark fw-bolder d-block fs-6">{{ $kegiatan->start_date }}</span>
                                </td>
                                <td>
                                    <span class="text-dark fw-bolder d-block fs-6">{{ $kegiatan->end_date }}</span>
                                </td>
                                <td class="text-end">
                                    <a href="#" class="btn btn-light btn-active-light-primary btn-sm"
                                        data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                        Actions
                                        <span class="svg-icon svg-icon-5 m-0">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none">
                                                <path
                                                    d="M11.4343 12.7344L7.25 8.55005C6.83579 8.13583 6.16421 8.13584 5.75 8.55005C5.33579 8.96426 5.33579 9.63583 5.75 10.05L11.2929 15.5929C11.6834 15.9835 12.3166 15.9835 12.7071 15.5929L18.25 10.05C18.6642 9.63584 18.6642 8.96426 18.25 8.55005C17.8358 8.13584 17.1642 8.13584 16.75 8.55005L12.5657 12.7344C12.2533 13.0468 11.7467 13.0468 11.4343 12.7344Z"
                                                    fill="currentColor" />
                                            </svg>
                                        </span>
                                    </a>
                                    <!--begin::Menu-->
                                    <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-bold fs-7 w-125px py-4"
                                        data-kt-menu="true">
                                        <!--begin::Menu item-->
                                        <div class="menu-item px-3">
                                            <a href="#" class="menu-link px-3 btn-edit-kegiatan"
                                                data-kegiatan='@json($kegiatan)'>Edit</a>
                                        </div>
                                        <!--end::Menu item-->
                                        <!--begin::Menu item-->
                                        <div class="menu-item px-3">
                                            <a href="#" class="menu-link px-3 btn-delete-kegiatan"
                                                data-kt-kegiatans-table-filter="delete_row" data-id="{{ $kegiatan->id }}"
                                                data-name="{{ $kegiatan->name }}">Delete</a>
                                        </div>
                                        <!--end::Menu item-->
                                    </div>
                                    <!--end::Menu-->
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center">
                                    <div class="d-flex flex-column flex-center">
                                        <img src="/assets/media/illustrations/sketchy-1/5.png" class="mw-400px">
                                        <div class="fs-1 fw-bolder text-dark mb-4">No items found.</div>
                                        <div class="fs-6">Start creating new activities to see them here</div>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    <!--end::Table body-->
                </table>
                <!--end::Table-->
            </div>
            <!--end::Card body-->

            <!--begin::Card footer-->
            @if ($kegiatans->hasPages())
                <div class="card-footer">
                    <div class="d-flex flex-stack flex-wrap pt-10">
                        <div class="fs-6 fw-bold text-gray-700">
                            Showing {{ $kegiatans->firstItem() }} to {{ $kegiatans->lastItem() }} of
                            {{ $kegiatans->total() }} entries
                        </div>
                        <div class="d-flex align-items-center">
                            {{ $kegiatans->appends(request()->query())->links('pagination::bootstrap-4') }}
                        </div>
                    </div>
                </div>
            @endif
            <!--end::Card footer-->
        </div>
        <!--end::Card-->
    </div>
    <!--end::Content-->

    <!--begin::Modal - Add/Edit Kegiatan-->
    <div class="modal fade" id="kt_modal_add_kegiatan" tabindex="-1">
        <!--begin::Modal dialog-->
        <div class="modal-dialog modal-dialog-centered mw-650px">
            <!--begin::Modal content-->
            <div class="modal-content">
                <!--begin::Modal header-->
                <div class="modal-header" id="kt_modal_add_kegiatan_header">
                    <!--begin::Modal title-->
                    <h2 class="fw-bolder" id="kt_modal_kegiatan_title">Tambah Kegiatan</h2>
                    <!--end::Modal title-->
                    <!--begin::Close-->
                    <div class="btn btn-icon btn-sm btn-active-icon-primary" data-kt-kegiatans-modal-action="close">
                        <span class="svg-icon svg-icon-1">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none">
                                <rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1"
                                    transform="rotate(-45 6 17.3137)" fill="currentColor" />
                                <rect x="7.41422" y="6" width="16" height="2" rx="1"
                                    transform="rotate(45 7.41422 6)" fill="currentColor" />
                            </svg>
                        </span>
                    </div>
                    <!--end::Close-->
                </div>
                <!--end::Modal header-->
                <!--begin::Modal body-->
                <div class="modal-body scroll-y mx-5 mx-xl-15 my-7">
                    <!--begin::Form-->
                    <form id="kt_modal_add_kegiatan_form" class="form" method="POST">
                        @csrf
                        <div id="kt_kegiatan_form_method"></div>
                        <!--begin::Scroll-->
                        <div class="d-flex flex-column scroll-y me-n7 pe-7" id="kt_modal_add_kegiatan_scroll"
                            data-kt-scroll="true" data-kt-scroll-activate="{default: false, lg: true}"
                            data-kt-scroll-max-height="auto" data-kt-scroll-dependencies="#kt_modal_add_kegiatan_header"
                            data-kt-scroll-wrappers="#kt_modal_add_kegiatan_scroll" data-kt-scroll-offset="300px">

                            <!--begin::Input group-->
                            <div class="fv-row mb-7">
                                <!--begin::Label-->
                                <label class="required fw-bold fs-6 mb-2">Nama Kegiatan</label>
                                <!--end::Label-->
                                <!--begin::Input-->
                                <input type="text" name="name" class="form-control form-control-solid mb-3 mb-lg-0"
                                    placeholder="Nama kegiatan" required />
                                <!--end::Input-->
                            </div>
                            <!--end::Input group-->

                            <!--begin::Input group-->
                            <div class="fv-row mb-7">
                                <!--begin::Label-->
                                <label class="required fw-bold fs-6 mb-2">Tanggal Mulai</label>
                                <!--end::Label-->
                                <!--begin::Input-->
                                <input type="date" name="start_date"
                                    class="form-control form-control-solid mb-3 mb-lg-0" required />
                                <!--end::Input-->
                            </div>
                            <!--end::Input group-->

                            <!--begin::Input group-->
                            <div class="fv-row mb-7">
                                <!--begin::Label-->
                                <label class="required fw-bold fs-6 mb-2">Tanggal Selesai</label>
                                <!--end::Label-->
                                <!--begin::Input-->
                                <input type="date" name="end_date"
                                    class="form-control form-control-solid mb-3 mb-lg-0" required />
                                <!--end::Input-->
                            </div>
                            <!--end::Input group-->

                        </div>
                        <!--end::Scroll-->

                        <!--begin::Actions-->
                        <div class="text-center pt-15">
                            <button type="reset" class="btn btn-light me-3"
                                data-kt-kegiatans-modal-action="cancel">Batal</button>
                            <button type="submit" class="btn btn-primary" data-kt-kegiatans-modal-action="submit">
                                <span class="indicator-label">Simpan</span>
                                <span class="indicator-progress">Please wait...
                                    <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                            </button>
                        </div>
                        <!--end::Actions-->
                    </form>
                    <!--end::Form-->
                </div>
                <!--end::Modal body-->
            </div>
            <!--end::Modal content-->
        </div>
        <!--end::Modal dialog-->
    </div>
    <!--end::Modal - Add Kegiatan-->

    <!--begin::Hidden forms for delete-->
    @foreach ($kegiatans as $kegiatan)
        <form id="form-delete-{{ $kegiatan->id }}" action="{{ route('kegiatans.destroy', $kegiatan->id) }}"
            method="POST" class="d-none">
            @csrf
            @method('DELETE')
        </form>
    @endforeach
    <!--end::Hidden forms for delete-->
@endsection

@push('js')
    <script>
        "use strict";

        /**
         * CATATAN PENTING:
         * - Hanya ada SATU instance modal: gunakan bootstrap.Modal.getOrCreateInstance(modalEl)
         * - SweetAlert2 gunakan result.isConfirmed
         * - Jangan buat instance modal lain di tempat berbeda
         */

        var KTKegiatans = (function() {
            // Elemen utama
            const modalEl = document.getElementById('kt_modal_add_kegiatan');
            const form = modalEl.querySelector('#kt_modal_add_kegiatan_form');
            const methodSlot = document.getElementById('kt_kegiatan_form_method');
            const titleEl = document.getElementById('kt_modal_kegiatan_title');
            const table = document.getElementById('kt_table_kegiatans');

            // Satu-satunya instance modal
            const kegiatanModal = bootstrap.Modal.getOrCreateInstance(modalEl);

            // Field form
            const fields = {
                name: form.querySelector('input[name="name"]'),
                start_date: form.querySelector('input[name="start_date"]'),
                end_date: form.querySelector('input[name="end_date"]'),
            };

            // =============== Modal: Close & Cancel ===============
            function initModalControls() {
                const closeButton = modalEl.querySelector('[data-kt-kegiatans-modal-action="close"]');
                const cancelButton = modalEl.querySelector('[data-kt-kegiatans-modal-action="cancel"]');
                const submitButton = modalEl.querySelector('[data-kt-kegiatans-modal-action="submit"]');

                // Close (icon X)
                closeButton.addEventListener('click', function(e) {
                    e.preventDefault();
                    Swal.fire({
                        text: "Are you sure you would like to cancel?",
                        icon: "warning",
                        showCancelButton: true,
                        buttonsStyling: false,
                        confirmButtonText: "Yes, cancel it!",
                        cancelButtonText: "No, return",
                        customClass: {
                            confirmButton: "btn btn-primary",
                            cancelButton: "btn btn-active-light"
                        }
                    }).then(function(result) {
                        if (result.isConfirmed) {
                            form.reset();
                            kegiatanModal.hide();
                        }
                    });
                });

                // Cancel (button di footer)
                cancelButton.addEventListener('click', function(e) {
                    e.preventDefault();
                    Swal.fire({
                        text: "Are you sure you would like to cancel?",
                        icon: "warning",
                        showCancelButton: true,
                        buttonsStyling: false,
                        confirmButtonText: "Yes, cancel it!",
                        cancelButtonText: "No, return",
                        customClass: {
                            confirmButton: "btn btn-primary",
                            cancelButton: "btn btn-active-light"
                        }
                    }).then(function(result) {
                        if (result.isConfirmed) {
                            form.reset();
                            kegiatanModal.hide();
                        }
                    });
                });

                // Submit
                submitButton.addEventListener('click', function(e) {
                    e.preventDefault();

                    // Validasi tanggal
                    if (!validateDates()) {
                        return;
                    }

                    submitButton.disabled = true;
                    submitButton.setAttribute('data-kt-indicator', 'on');
                    // biar responsif, cukup singkat
                    setTimeout(function() {
                        submitButton.removeAttribute('data-kt-indicator');
                        submitButton.disabled = false;
                        form.submit();
                    }, 150);
                });

                // Reset otomatis saat modal tertutup
                modalEl.addEventListener('hidden.bs.modal', () => form.reset());
            }

            // =============== Validasi Tanggal ===============
            function validateDates() {
                const startDate = new Date(fields.start_date.value);
                const endDate = new Date(fields.end_date.value);

                if (startDate > endDate) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Validasi Gagal',
                        text: 'Tanggal mulai tidak boleh lebih besar dari tanggal selesai.',
                        customClass: {
                            confirmButton: "btn btn-primary"
                        }
                    });
                    return false;
                }

                return true;
            }

            // =============== Tombol Tambah & Edit ===============
            function initAddEditButtons() {
                // Tambah Kegiatan
                document.getElementById('kt_add_kegiatan_btn').addEventListener('click', () => {
                    form.reset();
                    titleEl.textContent = 'Tambah Kegiatan';
                    methodSlot.innerHTML = ''; // POST
                    form.action = "{{ route('kegiatans.store') }}";
                    kegiatanModal.show();
                });

                // Edit Kegiatan
                document.querySelectorAll('.btn-edit-kegiatan').forEach((btn) => {
                    btn.addEventListener('click', (e) => {
                        e.preventDefault();
                        const k = JSON.parse(btn.getAttribute('data-kegiatan'));
                        titleEl.textContent = 'Edit Kegiatan';
                        methodSlot.innerHTML = '@method('PUT')';
                        form.action = "{{ url('kegiatans') }}/" + k.id;

                        // Isi field
                        fields.name.value = k.name ?? '';
                        fields.start_date.value = k.start_date ?? '';
                        fields.end_date.value = k.end_date ?? '';

                        kegiatanModal.show();
                    });
                });
            }

            // =============== Tabel, Search, Delete ===============
            function initTableAndActions() {
                if (!table) return;

                // DataTables
                const datatable = $(table).DataTable({
                    info: false,
                    order: [],
                    pageLength: 10,
                    columnDefs: [{
                        orderable: false,
                        targets: 3
                    }]
                });

                // Search
                const filterSearch = document.querySelector('[data-kt-kegiatan-table-filter="search"]');
                if (filterSearch) {
                    filterSearch.addEventListener('keyup', function(e) {
                        datatable.search(e.target.value).draw();
                    });
                }

                // Delete
                table.querySelectorAll('.btn-delete-kegiatan').forEach((d) => {
                    d.addEventListener('click', function(e) {
                        e.preventDefault();
                        const kegiatanId = d.getAttribute('data-id');
                        const kegiatanName = d.getAttribute('data-name');

                        Swal.fire({
                            text: "Kamu akan menghapus " + kegiatanName +
                                ". Tindakan ini tidak bisa dibatalkan.",
                            icon: "warning",
                            showCancelButton: true,
                            buttonsStyling: false,
                            confirmButtonText: "Ya, hapus!",
                            cancelButtonText: "Batal",
                            customClass: {
                                confirmButton: "btn fw-bold btn-danger",
                                cancelButton: "btn fw-bold btn-active-light-primary"
                            }
                        }).then(function(result) {
                            if (result.isConfirmed) {
                                document.getElementById('form-delete-' + kegiatanId)
                                    .submit();
                            }
                        });
                    });
                });
            }

            // =============== Flash & Validation Alerts ===============
            function initFlashAlerts() {
                @if ($errors->any())
                    Swal.fire({
                        icon: 'error',
                        title: 'Validasi Gagal',
                        html: `
                <div class="text-start">
                    <ul class="list-unstyled mb-0">
                        @foreach ($errors->all() as $error)
                            <li class="d-flex align-items-center py-2">
                                <span class="svg-icon svg-icon-4 svg-icon-danger me-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                         viewBox="0 0 24 24" fill="none">
                                        <rect opacity="0.3" x="2" y="2" width="20" height="20" rx="10" fill="currentColor"/>
                                        <rect x="7" y="15.3137" width="12" height="2" rx="1"
                                              transform="rotate(-45 7 15.3137)" fill="currentColor"/>
                                        <rect x="8.41422" y="7" width="12" height="2" rx="1"
                                              transform="rotate(45 8.41422 7)" fill="currentColor"/>
                                    </svg>
                                </span>
                                {{ $error }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            `,
                        customClass: {
                            confirmButton: "btn btn-primary"
                        }
                    });
                @endif

                @if (session('error'))
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: "{{ session('error') }}",
                        customClass: {
                            confirmButton: "btn btn-primary"
                        }
                    });
                @endif

                @if (session('success'))
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: "{{ session('success') }}",
                        customClass: {
                            confirmButton: "btn btn-primary"
                        }
                    });
                @endif
            }

            // =============== Init ===============
            function init() {
                initModalControls();
                initAddEditButtons();
                initTableAndActions();
                initFlashAlerts();
            }

            return {
                init
            };
        })();

        // Init saat DOM siap
        if (window.KTUtil && typeof KTUtil.onDOMContentLoaded === 'function') {
            KTUtil.onDOMContentLoaded(function() {
                KTKegiatans.init();
            });
        } else {
            document.addEventListener('DOMContentLoaded', function() {
                KTKegiatans.init();
            });
        }
    </script>
@endpush
