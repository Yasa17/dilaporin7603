@extends('templates.app')

@section('content')
    <!-- Toolbar -->
    <div class="toolbar" id="kt_toolbar">
        <div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
            <div data-kt-swapper="true" data-kt-swapper-mode="prepend"
                data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}"
                class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
                <h1 class="d-flex text-dark fw-bolder fs-3 align-items-center my-1">
                    Profile
                    <span class="h-20px border-gray-300 border-start mx-4"></span>
                    <small class="text-muted fs-7 fw-normal my-1 ms-1">Kelola informasi personal Anda</small>
                </h1>
            </div>
        </div>
    </div>
    <div class="row g-5 g-xl-8">
        <!-- Profile Card -->
        <div class="col-xl-4">
            <div class="card mb-5 mb-xl-8">
                <div class="card-body pt-15">
                    <!-- Avatar -->
                    <div class="d-flex flex-center flex-column mb-5">
                        <div class="symbol symbol-100px symbol-circle mb-7">
                            @if ($user->avatar)
                                <img src="{{ Storage::url($user->avatar) }}" alt="{{ $user->name }}" />
                            @else
                                <div class="symbol-label fs-3 bg-light-primary text-primary">
                                    {{ strtoupper(substr($user->name, 0, 2)) }}
                                </div>
                            @endif
                        </div>
                        <a href="#"
                            class="fs-3 text-gray-800 text-hover-primary fw-bolder mb-1">{{ $user->name }}</a>
                        <div class="fs-5 fw-bold text-muted mb-6">{{ $user->jabatan }}</div>

                        <!-- Role Badge -->
                        @if ($user->role == 'admin')
                            <div class="badge badge-lg badge-light-primary d-inline">Administrator</div>
                        @else
                            <div class="badge badge-lg badge-light-success d-inline">User</div>
                        @endif

                        <!-- Ketua Tim Badge -->
                        @if ($user->is_ketuatim)
                            <div class="badge badge-lg badge-light-warning d-inline mt-2">Ketua Tim</div>
                        @endif
                    </div>

                    <!-- User Details -->
                    <div class="d-flex flex-stack fs-4 py-3">
                        <div class="fw-bolder rotate collapsible" data-bs-toggle="collapse" href="#kt_customer_view_details"
                            role="button" aria-expanded="false" aria-controls="kt_customer_view_details">
                            Detail Informasi
                            <span class="ms-2 rotate-180">
                                <span class="svg-icon svg-icon-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none">
                                        <path
                                            d="M11.4343 12.7344L7.25 8.55005C6.83579 8.13583 6.16421 8.13584 5.75 8.55005C5.33579 8.96426 5.33579 9.63583 5.75 10.05L11.2929 15.5929C11.6834 15.9835 12.3166 15.9835 12.7071 15.5929L18.25 10.05C18.6642 9.63584 18.6642 8.96426 18.25 8.55005C17.8358 8.13584 17.1642 8.13584 16.75 8.55005L12.5657 12.7344C12.2533 13.0468 11.7467 13.0468 11.4343 12.7344Z"
                                            fill="currentColor" />
                                    </svg>
                                </span>
                            </span>
                        </div>
                    </div>
                    <div class="separator separator-dashed my-3"></div>
                    <div id="kt_customer_view_details" class="collapse show">
                        <div class="py-5 fs-6">
                            <div class="fw-bolder mt-5">Email</div>
                            <div class="text-gray-600">{{ $user->email }}</div>

                            <div class="fw-bolder mt-5">NIP</div>
                            <div class="text-gray-600">{{ $user->nip }}</div>

                            <div class="fw-bolder mt-5">Pangkat</div>
                            <div class="text-gray-600">{{ $user->pangkat }}</div>

                            <div class="fw-bolder mt-5">Golongan</div>
                            <div class="text-gray-600">{{ $user->golongan }}</div>

                            <div class="fw-bolder mt-5">Jabatan</div>
                            <div class="text-gray-600">{{ $user->jabatan }}</div>

                            <div class="fw-bolder mt-5">Bergabung Sejak</div>
                            <div class="text-gray-600">{{ $userStats['member_since'] }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistics Card -->
            <div class="card mb-5 mb-xl-8">
                <div class="card-header border-0 pt-5">
                    <h3 class="card-title align-items-start flex-column">
                        <span class="card-label fw-bolder fs-3 mb-1">Statistik</span>
                        <span class="text-muted mt-1 fw-bold fs-7">Data aktivitas Anda</span>
                    </h3>
                </div>
                <div class="card-body pt-5">
                    <div class="d-flex align-items-center mb-7">
                        <span class="symbol symbol-50px me-5">
                            <span class="symbol-label bg-light-success">
                                <span class="svg-icon svg-icon-2x svg-icon-success">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none">
                                        <path opacity="0.3"
                                            d="M19 22H5C4.4 22 4 21.6 4 21V3C4 2.4 4.4 2 5 2H14L20 8V21C20 21.6 19.6 22 19 22Z"
                                            fill="currentColor" />
                                        <path d="M15 8H20L14 2V7C14 7.6 14.4 8 15 8Z" fill="currentColor" />
                                    </svg>
                                </span>
                            </span>
                        </span>
                        <div class="d-flex flex-column">
                            <a href="#"
                                class="text-dark text-hover-primary fs-6 fw-bolder">{{ $userStats['total_surat_pernyataan'] }}</a>
                            <span class="text-muted fw-bold">Total Surat Pernyataan</span>
                        </div>
                    </div>

                    <div class="d-flex align-items-center mb-7">
                        <span class="symbol symbol-50px me-5">
                            <span class="symbol-label bg-light-primary">
                                <span class="svg-icon svg-icon-2x svg-icon-primary">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none">
                                        <path opacity="0.3"
                                            d="M18.0624 15.3453L13.1624 20.7453C12.5624 21.4453 11.5624 21.4453 10.9624 20.7453L6.06242 15.3453C4.56242 13.6453 3.76242 11.4453 4.06242 8.94534C4.56242 5.34534 7.46242 2.44534 11.0624 2.04534C15.8624 1.54534 19.9624 5.24534 19.9624 9.94534C20.0624 12.0453 19.2624 13.9453 18.0624 15.3453Z"
                                            fill="currentColor" />
                                        <path
                                            d="M12.0624 13.0453C13.7193 13.0453 15.0624 11.7022 15.0624 10.0453C15.0624 8.38849 13.7193 7.04535 12.0624 7.04535C10.4056 7.04535 9.06241 8.38849 9.06241 10.0453C9.06241 11.7022 10.4056 13.0453 12.0624 13.0453Z"
                                            fill="currentColor" />
                                    </svg>
                                </span>
                            </span>
                        </span>
                        <div class="d-flex flex-column">
                            <a href="#"
                                class="text-dark text-hover-primary fs-6 fw-bolder">{{ $userStats['total_sppd'] }}</a>
                            <span class="text-muted fw-bold">Total LAPORAN PERJALANAN DINAS</span>
                        </div>
                    </div>

                    <div class="d-flex align-items-center">
                        <span class="symbol symbol-50px me-5">
                            <span class="symbol-label bg-light-warning">
                                <span class="svg-icon svg-icon-2x svg-icon-warning">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none">
                                        <path
                                            d="M10.0813 3.7242C10.8849 2.16438 13.1151 2.16438 13.9187 3.7242V3.7242C14.4016 4.66147 15.4909 5.1127 16.4951 4.79139V4.79139C18.1663 4.25668 19.7433 5.83365 19.2086 7.50485V7.50485C18.8873 8.50905 19.3385 9.59842 20.2758 10.0813V10.0813C21.8356 10.8849 21.8356 13.1151 20.2758 13.9187V13.9187C19.3385 14.4016 18.8873 15.491 19.2086 16.4951V16.4951C19.7433 18.1663 18.1663 19.7433 16.4951 19.2086V19.2086C15.491 18.8873 14.4016 19.3385 13.9187 20.2758V20.2758C13.1151 21.8356 10.8849 21.8356 10.0813 20.2758V20.2758C9.59842 19.3385 8.50905 18.8873 7.50485 19.2086V19.2086C5.83365 19.7433 4.25668 18.1663 4.79139 16.4951V16.4951C5.1127 15.491 4.66147 14.4016 3.7242 13.9187V13.9187C2.16438 13.1151 2.16438 10.8849 3.7242 10.0813V10.0813C4.66147 9.59842 5.1127 8.50905 4.79139 7.50485V7.50485C4.25668 5.83365 5.83365 4.25668 7.50485 4.79139V4.79139C8.50905 5.1127 9.59842 4.66147 10.0813 3.7242V3.7242Z"
                                            fill="currentColor" />
                                        <path
                                            d="M14.8563 9.1903C15.0606 8.94984 15.0606 8.56549 14.8563 8.32503C14.6521 8.08457 14.2677 8.08456 14.0635 8.32503L10.1635 12.225C9.95923 12.4655 9.95923 12.8498 10.1635 13.0903C10.3678 13.3307 10.7521 13.3307 10.9564 13.0903L14.8563 9.1903Z"
                                            fill="white" />
                                        <path
                                            d="M8.85634 14.8872C9.48953 14.8872 9.99634 14.3804 9.99634 13.7472C9.99634 13.114 9.48953 12.6072 8.85634 12.6072C8.22314 12.6072 7.71634 13.114 7.71634 13.7472C7.71634 14.3804 8.22314 14.8872 8.85634 14.8872Z"
                                            fill="white" />
                                        <path
                                            d="M15.1563 11.3928C15.7895 11.3928 16.2963 10.886 16.2963 10.2528C16.2963 9.61958 15.7895 9.11279 15.1563 9.11279C14.5231 9.11279 14.0163 9.61958 14.0163 10.2528C14.0163 10.886 14.5231 11.3928 15.1563 11.3928Z"
                                            fill="white" />
                                    </svg>
                                </span>
                            </span>
                        </span>
                        <div class="d-flex flex-column">
                            <a href="#"
                                class="text-dark text-hover-primary fs-6 fw-bolder">{{ $userStats['sppd_completed'] }}</a>
                            <span class="text-muted fw-bold">LAPORAN PERJALANAN DINAS Selesai</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Profile Edit Form -->
        <div class="col-xl-8">
            <!-- Profile Information -->
            <div class="card mb-5 mb-xl-10">
                <div class="card-header border-0 cursor-pointer" role="button" data-bs-toggle="collapse"
                    data-bs-target="#kt_account_profile_details" aria-expanded="true"
                    aria-controls="kt_account_profile_details">
                    <div class="card-title m-0">
                        <h3 class="fw-bolder m-0">Detail Profile</h3>
                    </div>
                </div>
                <div id="kt_account_profile_details" class="collapse show">
                    <form class="form" action="{{ route('profile.update') }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf

                        <div class="card-body border-top p-9">
                            <!-- Avatar -->
                            <div class="row mb-6">
                                <label class="col-lg-4 col-form-label fw-bold fs-6">Avatar</label>
                                <div class="col-lg-8">
                                    <div class="image-input image-input-outline" data-kt-image-input="true"
                                        style="background-image: url('{{ asset('assets/media/svg/avatars/blank.svg') }}')">
                                        <div class="image-input-wrapper w-125px h-125px"
                                            style="background-image: url('{{ $user->avatar ? Storage::url($user->avatar) : asset('assets/media/svg/avatars/blank.svg') }}')">
                                        </div>
                                        <label
                                            class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
                                            data-kt-image-input-action="change" data-bs-toggle="tooltip"
                                            title="Ganti avatar">
                                            <i class="bi bi-pencil-fill fs-7"></i>
                                            <input type="file" name="avatar" accept=".png, .jpg, .jpeg" />
                                            <input type="hidden" name="avatar_remove" />
                                        </label>
                                        <span
                                            class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
                                            data-kt-image-input-action="cancel" data-bs-toggle="tooltip"
                                            title="Batalkan avatar">
                                            <i class="bi bi-x fs-2"></i>
                                        </span>
                                        <span
                                            class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow"
                                            data-kt-image-input-action="remove" data-bs-toggle="tooltip"
                                            title="Hapus avatar">
                                            <i class="bi bi-x fs-2"></i>
                                        </span>
                                    </div>
                                    <div class="form-text">File yang diizinkan: png, jpg, jpeg.</div>
                                </div>
                            </div>

                            <!-- Name -->
                            <div class="row mb-6">
                                <label class="col-lg-4 col-form-label required fw-bold fs-6">Nama Lengkap</label>
                                <div class="col-lg-8 fv-row">
                                    <input type="text" name="name"
                                        class="form-control form-control-lg form-control-solid @error('name') is-invalid @enderror"
                                        placeholder="Nama lengkap" value="{{ old('name', $user->name) }}" />
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Email -->
                            <div class="row mb-6">
                                <label class="col-lg-4 col-form-label required fw-bold fs-6">Email</label>
                                <div class="col-lg-8 fv-row">
                                    <input type="email" name="email"
                                        class="form-control form-control-lg form-control-solid @error('email') is-invalid @enderror"
                                        placeholder="Email" value="{{ old('email', $user->email) }}" />
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- NIP -->
                            <div class="row mb-6">
                                <label class="col-lg-4 col-form-label required fw-bold fs-6">NIP</label>
                                <div class="col-lg-8 fv-row">
                                    <input type="text" name="nip"
                                        class="form-control form-control-lg form-control-solid @error('nip') is-invalid @enderror"
                                        placeholder="NIP" value="{{ old('nip', $user->nip) }}" />
                                    @error('nip')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Pangkat -->
                            <div class="row mb-6">
                                <label class="col-lg-4 col-form-label required fw-bold fs-6">Pangkat</label>
                                <div class="col-lg-8 fv-row">
                                    <input type="text" name="pangkat"
                                        class="form-control form-control-lg form-control-solid @error('pangkat') is-invalid @enderror"
                                        placeholder="Pangkat" value="{{ old('pangkat', $user->pangkat) }}" />
                                    @error('pangkat')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Golongan -->
                            <div class="row mb-6">
                                <label class="col-lg-4 col-form-label required fw-bold fs-6">Golongan</label>
                                <div class="col-lg-8 fv-row">
                                    <input type="text" name="golongan"
                                        class="form-control form-control-lg form-control-solid @error('golongan') is-invalid @enderror"
                                        placeholder="Golongan" value="{{ old('golongan', $user->golongan) }}" />
                                    @error('golongan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Jabatan -->
                            <div class="row mb-6">
                                <label class="col-lg-4 col-form-label required fw-bold fs-6">Jabatan</label>
                                <div class="col-lg-8 fv-row">
                                    <input type="text" name="jabatan"
                                        class="form-control form-control-lg form-control-solid @error('jabatan') is-invalid @enderror"
                                        placeholder="Jabatan" value="{{ old('jabatan', $user->jabatan) }}" />
                                    @error('jabatan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Role & Status (Read Only) -->
                            <div class="row mb-6">
                                <label class="col-lg-4 col-form-label fw-bold fs-6">Role</label>
                                <div class="col-lg-8">
                                    <div class="d-flex align-items-center mt-3">
                                        <div
                                            class="badge badge-{{ $user->role == 'admin' ? 'primary' : 'success' }} me-4">
                                            {{ ucfirst($user->role) }}
                                        </div>
                                        @if ($user->is_ketuatim)
                                            <div class="badge badge-warning">Ketua Tim</div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card-footer d-flex justify-content-end py-6 px-9">
                            <button type="reset" class="btn btn-light btn-active-light-primary me-2">Reset</button>
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Change Password -->
            <div class="card mb-5 mb-xl-10">
                <div class="card-header border-0 cursor-pointer" role="button" data-bs-toggle="collapse"
                    data-bs-target="#kt_account_signin_method" aria-expanded="true"
                    aria-controls="kt_account_signin_method">
                    <div class="card-title m-0">
                        <h3 class="fw-bolder m-0">Ubah Password</h3>
                    </div>
                </div>
                <div id="kt_account_signin_method" class="collapse show">
                    <form class="form" action="{{ route('profile.password.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="card-body border-top p-9">
                            <!-- Current Password -->
                            <div class="row mb-6">
                                <label class="col-lg-4 col-form-label required fw-bold fs-6">Password Saat Ini</label>
                                <div class="col-lg-8 fv-row">
                                    <input type="password" name="current_password"
                                        class="form-control form-control-lg form-control-solid @error('current_password') is-invalid @enderror"
                                        placeholder="Password saat ini" />
                                    @error('current_password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- New Password -->
                            <div class="row mb-6">
                                <label class="col-lg-4 col-form-label required fw-bold fs-6">Password Baru</label>
                                <div class="col-lg-8 fv-row">
                                    <input type="password" name="password"
                                        class="form-control form-control-lg form-control-solid @error('password') is-invalid @enderror"
                                        placeholder="Password baru" />
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Confirm Password -->
                            <div class="row mb-6">
                                <label class="col-lg-4 col-form-label required fw-bold fs-6">Konfirmasi Password</label>
                                <div class="col-lg-8 fv-row">
                                    <input type="password" name="password_confirmation"
                                        class="form-control form-control-lg form-control-solid"
                                        placeholder="Konfirmasi password baru" />
                                </div>
                            </div>
                        </div>

                        <div class="card-footer d-flex justify-content-end py-6 px-9">
                            <button type="reset" class="btn btn-light btn-active-light-primary me-2">Reset</button>
                            <button type="submit" class="btn btn-primary">Ubah Password</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('js')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const imageInput = document.querySelector('[data-kt-image-input="true"]');
                if (imageInput) {
                    const wrapper = imageInput.querySelector('.image-input-wrapper');
                    const input = imageInput.querySelector('input[type="file"]');
                    const cancel = imageInput.querySelector('[data-kt-image-input-action="cancel"]');
                    const remove = imageInput.querySelector('[data-kt-image-input-action="remove"]');

                    input.addEventListener('change', function(e) {
                        const file = e.target.files[0];
                        if (file) {
                            const reader = new FileReader();
                            reader.onload = function(e) {
                                wrapper.style.backgroundImage = `url(${e.target.result})`;
                            };
                            reader.readAsDataURL(file);
                        }
                    });

                    cancel.addEventListener('click', function() {
                        input.value = '';
                        wrapper.style.backgroundImage =
                            "url('{{ $user->avatar ? Storage::url($user->avatar) : asset('assets/media/svg/avatars/blank.svg') }}')";
                    });

                    remove.addEventListener('click', function() {
                        input.value = '';
                        wrapper.style.backgroundImage =
                            "url('{{ asset('assets/media/svg/avatars/blank.svg') }}')";
                    });
                }
            });

            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            });
        </script>
    @endpush
@endsection
