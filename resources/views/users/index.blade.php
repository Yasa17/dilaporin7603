@extends('templates.app')

@section('content')
    <!--begin::Toolbar-->
    <div class="toolbar" id="kt_toolbar">
        <div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
            <div data-kt-swapper="true" data-kt-swapper-mode="prepend"
                data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}"
                class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
                <h1 class="d-flex text-dark fw-bolder fs-3 align-items-center my-1">
                    Manajemen Users
                    <span class="h-20px border-gray-300 border-start mx-4"></span>
                    <small class="text-muted fs-7 fw-normal my-1 ms-1">Kelola data pengguna sistem</small>
                </h1>
            </div>
            <div class="d-flex align-items-center py-1">
                <button type="button" class="btn btn-sm btn-primary" id="kt_add_user_btn">
                    <span class="svg-icon svg-icon-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none">
                            <rect opacity="0.5" x="11.364" y="20.364" width="16" height="2" rx="1"
                                transform="rotate(-90 11.364 20.364)" fill="currentColor" />
                            <rect x="4.364" y="11.364" width="16" height="2" rx="1" fill="currentColor" />
                        </svg>
                    </span>
                    Tambah User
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
                        <input type="text" data-kt-user-table-filter="search"
                            class="form-control form-control-solid w-250px ps-14" placeholder="Cari nama, email, NIP..."
                            value="{{ $q ?? '' }}" name="q" />
                    </div>
                    <!--end::Search-->
                </div>
                <!--begin::Card title-->

                <!--begin::Card toolbar-->
                <div class="card-toolbar">
                    <!--begin::Toolbar-->
                    <div class="d-flex justify-content-end" data-kt-user-table-toolbar="base">
                        <!--begin::Filter-->
                        <button type="button" class="btn btn-light-primary me-3" data-kt-menu-trigger="click"
                            data-kt-menu-placement="bottom-end">
                            <span class="svg-icon svg-icon-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none">
                                    <path
                                        d="M19.0759 3H4.72777C3.95892 3 3.47768 3.83148 3.86067 4.49814L8.56967 12.6949C9.17923 13.7559 9.5 14.9582 9.5 16.1819V19.5072C9.5 20.2189 10.2223 20.7028 10.8805 20.432L13.8805 19.1977C14.2553 19.0435 14.5 18.6783 14.5 18.273V13.8372C14.5 12.8089 14.8171 11.8056 15.408 10.964L19.8943 4.57465C20.3596 3.912 19.8856 3 19.0759 3Z"
                                        fill="currentColor" />
                                </svg>
                            </span>
                            Filter
                        </button>
                        <!--begin::Menu 1-->
                        <div class="menu menu-sub menu-sub-dropdown w-300px w-md-325px" data-kt-menu="true">
                            <!--begin::Header-->
                            <div class="px-7 py-5">
                                <div class="fs-5 text-dark fw-bolder">Filter Options</div>
                            </div>
                            <!--end::Header-->
                            <!--begin::Separator-->
                            <div class="separator border-gray-200"></div>
                            <!--end::Separator-->
                            <!--begin::Content-->
                            <div class="px-7 py-5" data-kt-user-table-filter="form">
                                <!--begin::Input group-->
                                <div class="mb-10">
                                    <label class="form-label fs-6 fw-bold">Role:</label>
                                    <select class="form-select form-select-solid fw-bolder" data-kt-select2="true"
                                        data-placeholder="Pilih Role" data-allow-clear="true"
                                        data-kt-user-table-filter="role" data-hide-search="true">
                                        <option></option>
                                        <option value="admin">Administrator</option>
                                        <option value="user">User</option>
                                    </select>
                                </div>
                                <!--end::Input group-->
                                <!--begin::Input group-->
                                <div class="mb-10">
                                    <label class="form-label fs-6 fw-bold">Ketua Tim:</label>
                                    <select class="form-select form-select-solid fw-bolder" data-kt-select2="true"
                                        data-placeholder="Pilih Status" data-allow-clear="true"
                                        data-kt-user-table-filter="ketua_tim" data-hide-search="true">
                                        <option></option>
                                        <option value="1">Ya</option>
                                        <option value="0">Tidak</option>
                                    </select>
                                </div>
                                <!--end::Input group-->
                                <!--begin::Actions-->
                                <div class="d-flex justify-content-end">
                                    <button type="reset" class="btn btn-light btn-active-light-primary fw-bold me-2 px-6"
                                        data-kt-menu-dismiss="true" data-kt-user-table-filter="reset">Reset</button>
                                    <button type="submit" class="btn btn-primary fw-bold px-6"
                                        data-kt-menu-dismiss="true" data-kt-user-table-filter="filter">Apply</button>
                                </div>
                                <!--end::Actions-->
                            </div>
                        </div>

                    </div>

                    <div class="d-flex justify-content-end align-items-center d-none"
                        data-kt-user-table-toolbar="selected">
                        <div class="fw-bolder me-5">
                            <span class="me-2" data-kt-user-table-select="selected_count"></span>Selected
                        </div>
                        <button type="button" class="btn btn-danger" data-kt-user-table-select="delete_selected">Delete
                            Selected</button>
                    </div>
                    <!--end::Group actions-->
                </div>
                <!--end::Card toolbar-->
            </div>
            <!--end::Card header-->

            <!--begin::Card body-->
            <div class="card-body py-4">
                <!--begin::Table-->
                <table class="table align-middle table-row-dashed fs-6 gy-5" id="kt_table_users">
                    <!--begin::Table head-->
                    <thead>
                        <tr class="text-start text-muted fw-bolder fs-7 text-uppercase gs-0">
                            <th class="min-w-125px">User</th>
                            <th class="min-w-125px">NIP</th>
                            <th class="min-w-125px">Pangkat / Golongan</th>
                            <th class="min-w-125px">Jabatan</th>
                            <th class="min-w-100px">Ketua Tim</th>
                            <th class="min-w-100px">Role</th>
                            <th class="text-end min-w-100px">Actions</th>
                        </tr>
                    </thead>
                    <!--end::Table head-->
                    <!--begin::Table body-->
                    <tbody class="text-gray-600 fw-bold">
                        @forelse ($users as $i => $user)
                            <tr>
                                <td class="d-flex align-items-center">
                                    <!--begin::Avatar-->
                                    <div class="symbol symbol-circle symbol-50px overflow-hidden me-3">
                                        <a href="#">
                                            <div class="symbol-label">
                                                <div class="symbol-label fs-3 bg-light-primary text-primary">
                                                    {{ substr($user->name, 0, 1) }}</div>
                                            </div>
                                        </a>
                                    </div>
                                    <!--end::Avatar-->
                                    <!--begin::User details-->
                                    <div class="d-flex flex-column">
                                        <a href="#"
                                            class="text-gray-800 text-hover-primary mb-1">{{ $user->name }}</a>
                                        <span class="text-muted">{{ $user->email }}</span>
                                    </div>
                                    <!--end::User details-->
                                </td>
                                <td>
                                    <span class="text-dark fw-bolder d-block fs-6">{{ $user->nip }}</span>
                                </td>
                                <td>
                                    <span class="text-dark fw-bolder d-block fs-6">{{ $user->pangkat }}</span>
                                    <span class="text-muted fw-bold text-muted d-block fs-7">{{ $user->golongan }}</span>
                                </td>
                                <td>
                                    <span class="text-dark fw-bolder d-block fs-6">{{ $user->jabatan }}</span>
                                </td>
                                <td>
                                    @if ($user->is_ketuatim)
                                        <div class="badge badge-light-success fw-bolder">Ya</div>
                                    @else
                                        <div class="badge badge-light-secondary fw-bolder">Tidak</div>
                                    @endif
                                </td>
                                <td>
                                    @if ($user->role === 'admin')
                                        <div class="badge badge-light-primary fw-bolder">Administrator</div>
                                    @else
                                        <div class="badge badge-light-info fw-bolder">User</div>
                                    @endif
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
                                            <a href="#" class="menu-link px-3 btn-edit-user"
                                                data-user='@json($user)'>Edit</a>
                                        </div>
                                        <!--end::Menu item-->
                                        <!--begin::Menu item-->
                                        <div class="menu-item px-3">
                                            <a href="#" class="menu-link px-3 btn-delete-user"
                                                data-kt-users-table-filter="delete_row" data-id="{{ $user->id }}"
                                                data-name="{{ $user->name }}">Delete</a>
                                        </div>
                                        <!--end::Menu item-->
                                    </div>
                                    <!--end::Menu-->
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">
                                    <div class="d-flex flex-column flex-center">
                                        <img src="/assets/media/illustrations/sketchy-1/5.png" class="mw-400px">
                                        <div class="fs-1 fw-bolder text-dark mb-4">No items found.</div>
                                        <div class="fs-6">Start creating new users to see them here</div>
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
            @if ($users->hasPages())
                <div class="card-footer">
                    <div class="d-flex flex-stack flex-wrap pt-10">
                        <div class="fs-6 fw-bold text-gray-700">
                            Showing {{ $users->firstItem() }} to {{ $users->lastItem() }} of {{ $users->total() }}
                            entries
                        </div>
                        <div class="d-flex align-items-center">
                            {{ $users->appends(request()->query())->links('pagination::bootstrap-4') }}
                        </div>
                    </div>
                </div>
            @endif
            <!--end::Card footer-->
        </div>
        <!--end::Card-->
    </div>
    <!--end::Content-->

    <!--begin::Modal - Add/Edit User-->
    <div class="modal fade" id="kt_modal_add_user" tabindex="-1" aria-hidden="true">
        <!--begin::Modal dialog-->
        <div class="modal-dialog modal-dialog-centered mw-650px">
            <!--begin::Modal content-->
            <div class="modal-content">
                <!--begin::Modal header-->
                <div class="modal-header" id="kt_modal_add_user_header">
                    <!--begin::Modal title-->
                    <h2 class="fw-bolder" id="kt_modal_user_title">Tambah User</h2>
                    <!--end::Modal title-->
                    <!--begin::Close-->
                    <div class="btn btn-icon btn-sm btn-active-icon-primary" data-kt-users-modal-action="close">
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
                    <form id="kt_modal_add_user_form" class="form" method="POST">
                        @csrf
                        <div id="kt_user_form_method"></div>
                        <!--begin::Scroll-->
                        <div class="d-flex flex-column scroll-y me-n7 pe-7" id="kt_modal_add_user_scroll"
                            data-kt-scroll="true" data-kt-scroll-activate="{default: false, lg: true}"
                            data-kt-scroll-max-height="auto" data-kt-scroll-dependencies="#kt_modal_add_user_header"
                            data-kt-scroll-wrappers="#kt_modal_add_user_scroll" data-kt-scroll-offset="300px">

                            <!--begin::Input group-->
                            <div class="fv-row mb-7">
                                <!--begin::Label-->
                                <label class="required fw-bold fs-6 mb-2">Nama Lengkap</label>
                                <!--end::Label-->
                                <!--begin::Input-->
                                <input type="text" name="name" class="form-control form-control-solid mb-3 mb-lg-0"
                                    placeholder="Nama lengkap pengguna" required />
                                <!--end::Input-->
                            </div>
                            <!--end::Input group-->

                            <!--begin::Input group-->
                            <div class="fv-row mb-7">
                                <!--begin::Label-->
                                <label class="required fw-bold fs-6 mb-2">Email</label>
                                <!--end::Label-->
                                <!--begin::Input-->
                                <input type="email" name="email" class="form-control form-control-solid mb-3 mb-lg-0"
                                    placeholder="contoh@email.com" required />
                                <!--end::Input-->
                            </div>
                            <!--end::Input group-->

                            <!--begin::Input group-->
                            <div class="fv-row mb-7">
                                <!--begin::Label-->
                                <label class="fw-bold fs-6 mb-2">
                                    Password
                                    <small class="text-muted d-block">Kosongkan saat edit jika tidak ingin mengubah</small>
                                </label>
                                <!--end::Label-->
                                <!--begin::Input-->
                                <input type="password" name="password"
                                    class="form-control form-control-solid mb-3 mb-lg-0"
                                    placeholder="Masukkan password" />
                                <!--end::Input-->
                            </div>
                            <!--end::Input group-->

                            <!--begin::Input group-->
                            <div class="fv-row mb-7">
                                <!--begin::Label-->
                                <label class="required fw-bold fs-6 mb-2">NIP</label>
                                <!--end::Label-->
                                <!--begin::Input-->
                                <input type="text" name="nip" class="form-control form-control-solid mb-3 mb-lg-0"
                                    placeholder="Nomor Induk Pegawai" required />
                                <!--end::Input-->
                            </div>
                            <!--end::Input group-->

                            <!--begin::Row-->
                            <div class="row g-9 mb-7">
                                <!--begin::Col-->
                                <div class="col-md-6 fv-row">
                                    <!--begin::Label-->
                                    <label class="required fw-bold fs-6 mb-2">Pangkat</label>
                                    <!--end::Label-->
                                    <!--begin::Input-->
                                    <input type="text" name="pangkat" class="form-control form-control-solid"
                                        placeholder="Pangkat" required />
                                    <!--end::Input-->
                                </div>
                                <!--end::Col-->
                                <!--begin::Col-->
                                <div class="col-md-6 fv-row">
                                    <!--begin::Label-->
                                    <label class="required fw-bold fs-6 mb-2">Golongan</label>
                                    <!--end::Label-->
                                    <!--begin::Input-->
                                    <input type="text" name="golongan" class="form-control form-control-solid"
                                        placeholder="Golongan" required />
                                    <!--end::Input-->
                                </div>
                                <!--end::Col-->
                            </div>
                            <!--end::Row-->

                            <div class="fv-row mb-7">
                                <label class="required fw-bold fs-6 mb-2">Jabatan</label>
                                <input type="text" name="jabatan" class="form-control form-control-solid mb-3 mb-lg-0"
                                    placeholder="Jabatan" required />
                            </div>

                            <div class="mb-7">
                                <label class="required fw-bold fs-6 mb-5">Role</label>
                                <div class="d-flex fv-row">
                                    <div class="form-check form-check-custom form-check-solid">
                                        <input class="form-check-input me-3" name="role" type="radio"
                                            value="user" id="kt_modal_update_role_option_0" checked="checked" />
                                        <!--end::Input-->
                                        <!--begin::Label-->
                                        <label class="form-check-label" for="kt_modal_update_role_option_0">
                                            <div class="fw-bolder text-gray-800">User</div>
                                            <div class="text-gray-600">Pengguna biasa dengan akses terbatas</div>
                                        </label>
                                        <!--end::Label-->
                                    </div>
                                    <!--end::Radio-->
                                </div>
                                <!--end::Roles-->
                                <!--begin::Roles-->
                                <div class="d-flex fv-row">
                                    <!--begin::Radio-->
                                    <div class="form-check form-check-custom form-check-solid">
                                        <!--begin::Input-->
                                        <input class="form-check-input me-3" name="role" type="radio"
                                            value="admin" id="kt_modal_update_role_option_1" />
                                        <!--end::Input-->
                                        <!--begin::Label-->
                                        <label class="form-check-label" for="kt_modal_update_role_option_1">
                                            <div class="fw-bolder text-gray-800">Administrator</div>
                                            <div class="text-gray-600">Pengguna dengan akses penuh ke sistem</div>
                                        </label>
                                        <!--end::Label-->
                                    </div>
                                    <!--end::Radio-->
                                </div>
                                <!--end::Roles-->
                            </div>
                            <!--end::Input group-->

                            <!--begin::Input group-->
                            <div class="fv-row mb-7">
                                <!--begin::Wrapper-->
                                <div class="d-flex flex-stack">
                                    <!--begin::Label-->
                                    <div class="me-5">
                                        <label class="fs-6 fw-bold">Ketua Tim</label>
                                        <div class="fs-7 fw-bold text-muted">Apakah pengguna ini merupakan ketua tim?</div>
                                    </div>
                                    <!--end::Label-->
                                    <!--begin::Switch-->
                                    <label class="form-check form-switch form-check-custom form-check-solid">
                                        <input class="form-check-input" name="is_ketuatim" type="checkbox"
                                            value="1" id="kt_modal_add_user_ketua_tim" />
                                        <span class="form-check-label fw-bold text-muted"
                                            for="kt_modal_add_user_ketua_tim">Ya</span>
                                    </label>
                                    <!--end::Switch-->
                                </div>
                                <!--end::Wrapper-->
                            </div>
                            <!--end::Input group-->

                        </div>
                        <!--end::Scroll-->

                        <!--begin::Actions-->
                        <div class="text-center pt-15">
                            <button type="reset" class="btn btn-light me-3"
                                data-kt-users-modal-action="cancel">Batal</button>
                            <button type="submit" class="btn btn-primary" data-kt-users-modal-action="submit">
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
    <!--end::Modal - Add User-->

    <!--begin::Hidden forms for delete-->
    @foreach ($users as $user)
        <form id="form-delete-{{ $user->id }}" action="{{ route('users.destroy', $user->id) }}" method="POST"
            class="d-none">
            @csrf
            @method('DELETE')
        </form>
    @endforeach
    <!--end::Hidden forms for delete-->
@endsection
@push('js')
    <script>
        "use strict";

        // ================= Modal Tambah/Edit User =================
        var KTUsersAddUser = (function() {
            const element = document.getElementById('kt_modal_add_user');
            const form = element.querySelector('#kt_modal_add_user_form');
            const userModal = bootstrap.Modal.getOrCreateInstance(element); // hanya 1 instance

            function initAddUser() {
                // Tombol Close (icon X)
                const closeButton = element.querySelector('[data-kt-users-modal-action="close"]');
                closeButton.addEventListener('click', e => {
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
                            userModal.hide();
                        }
                    });
                });

                // Tombol Cancel (button bawah)
                const cancelButton = element.querySelector('[data-kt-users-modal-action="cancel"]');
                cancelButton.addEventListener('click', e => {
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
                            userModal.hide();
                        }
                    });
                });

                // Submit
                const submitButton = element.querySelector('[data-kt-users-modal-action="submit"]');
                submitButton.addEventListener('click', e => {
                    e.preventDefault();
                    submitButton.disabled = true;
                    submitButton.setAttribute('data-kt-indicator', 'on');
                    setTimeout(function() {
                        submitButton.removeAttribute('data-kt-indicator');
                        submitButton.disabled = false;
                        form.submit();
                    }, 500);
                });

                // Reset otomatis setelah modal ditutup
                element.addEventListener('hidden.bs.modal', () => form.reset());
            }

            return {
                init: function() {
                    initAddUser();
                }
            };
        })();

        // ================= List Users (DataTable) =================
        var KTUsersList = (function() {
            var table = document.getElementById('kt_table_users');
            var datatable;

            function initUserTable() {
                datatable = $(table).DataTable({
                    info: false,
                    order: [],
                    pageLength: 10,
                    columnDefs: [{
                        orderable: false,
                        targets: 6
                    }]
                });
            }

            function handleSearchDatatable() {
                const filterSearch = document.querySelector('[data-kt-user-table-filter="search"]');
                if (filterSearch) {
                    filterSearch.addEventListener('keyup', function(e) {
                        datatable.search(e.target.value).draw();
                    });
                }
            }

            function handleFilterDatatable() {
                const filterForm = document.querySelector('[data-kt-user-table-filter="form"]');
                const filterButton = filterForm.querySelector('[data-kt-user-table-filter="filter"]');
                const selectOptions = filterForm.querySelectorAll('select');

                filterButton.addEventListener('click', function() {
                    var filterString = '';
                    selectOptions.forEach((item, index) => {
                        if (item.value) {
                            if (index !== 0) filterString += ' ';
                            filterString += item.value;
                        }
                    });
                    datatable.search(filterString).draw();
                });
            }

            function handleResetForm() {
                const resetButton = document.querySelector('[data-kt-user-table-filter="reset"]');
                resetButton.addEventListener('click', function() {
                    const filterForm = document.querySelector('[data-kt-user-table-filter="form"]');
                    const selectOptions = filterForm.querySelectorAll('select');
                    selectOptions.forEach(select => {
                        $(select).val('').trigger('change');
                    });
                    datatable.search('').draw();
                });
            }

            function handleDeleteRows() {
                const deleteButtons = table.querySelectorAll('.btn-delete-user');
                deleteButtons.forEach(d => {
                    d.addEventListener('click', function(e) {
                        e.preventDefault();
                        const userId = d.getAttribute('data-id');
                        const userName = d.getAttribute('data-name');
                        Swal.fire({
                            text: "Kamu akan menghapus " + userName +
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
                                document.getElementById('form-delete-' + userId).submit();
                            }
                        });
                    });
                });
            }

            return {
                init: function() {
                    if (!table) return;
                    initUserTable();
                    handleSearchDatatable();
                    handleResetForm();
                    handleDeleteRows();
                    handleFilterDatatable();
                }
            };
        })();

        KTUtil.onDOMContentLoaded(function() {
            KTUsersAddUser.init();
            KTUsersList.init();

            const modalEl = document.getElementById('kt_modal_add_user');
            const userModal = bootstrap.Modal.getOrCreateInstance(modalEl);
            const form = document.getElementById('kt_modal_add_user_form');
            const methodSlot = document.getElementById('kt_user_form_method');
            const titleEl = document.getElementById('kt_modal_user_title');

            const fields = {
                name: form.querySelector('input[name="name"]'),
                email: form.querySelector('input[name="email"]'),
                password: form.querySelector('input[name="password"]'),
                nip: form.querySelector('input[name="nip"]'),
                pangkat: form.querySelector('input[name="pangkat"]'),
                golongan: form.querySelector('input[name="golongan"]'),
                jabatan: form.querySelector('input[name="jabatan"]'),
                is_ketuatim: form.querySelector('input[name="is_ketuatim"]'),
                role_user: form.querySelector('input[value="user"]'),
                role_admin: form.querySelector('input[value="admin"]'),
            };

            document.getElementById('kt_add_user_btn').addEventListener('click', () => {
                form.reset();
                fields.is_ketuatim.checked = false;
                fields.role_user.checked = true;
                titleEl.textContent = 'Tambah User';
                methodSlot.innerHTML = '';
                form.action = "{{ route('users.store') }}";
                userModal.show();
            });

            document.querySelectorAll('.btn-edit-user').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    e.preventDefault();
                    const u = JSON.parse(btn.getAttribute('data-user'));
                    titleEl.textContent = 'Edit User';
                    methodSlot.innerHTML = '@method('PUT')';
                    form.action = "{{ url('users') }}/" + u.id;

                    fields.name.value = u.name ?? '';
                    fields.email.value = u.email ?? '';
                    fields.password.value = '';
                    fields.nip.value = u.nip ?? '';
                    fields.pangkat.value = u.pangkat ?? '';
                    fields.golongan.value = u.golongan ?? '';
                    fields.jabatan.value = u.jabatan ?? '';
                    fields.is_ketuatim.checked = !!u.is_ketuatim;
                    if (u.role === 'admin') {
                        fields.role_admin.checked = true;
                    } else {
                        fields.role_user.checked = true;
                    }
                    userModal.show();
                });
            });
        });
    </script>
@endpush
