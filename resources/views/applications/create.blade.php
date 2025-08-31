@extends('templates.app')

@section('content')
    <div class="card my-2">
        <div class="card-body">
            <div class="toolbar" id="kt_toolbar">
                <div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
                    <div data-kt-swapper="true" data-kt-swapper-mode="prepend"
                        data-kt-swapper-parent="{default: '#kt_content_container', 'lg': '#kt_toolbar_container'}"
                        class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
                        <h1 class="d-flex text-dark fw-bolder fs-3 align-items-center my-1">
                            Application
                            <span class="h-20px border-gray-300 border-start mx-4"></span>
                            <small class="fs-7 fw-normal my-1 ms-1">Kelola data Surat Perjalanan Dinas</small>
                            <span class="h-20px border-gray-300 border-start mx-4"></span>
                            <small class="text-muted fs-7 fw-normal my-1 ms-1">Buat Surat Perjalanan Dinas</small>
                        </h1>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="stepper stepper-pills stepper-column d-flex flex-column flex-lg-row" id="kt_stepper_example_vertical">
                <!--begin::Aside-->
                <div class="d-flex flex-row-auto w-100 w-lg-350px">
                    <!--begin::Nav-->
                    <div class="stepper-nav flex-cente">
                        <!-- Step 1 -->
                        <div class="stepper-item me-5 current" data-kt-stepper-element="nav">
                            <div class="stepper-wrapper d-flex align-items-center">
                                <div class="stepper-icon w-40px h-40px">
                                    <i class="stepper-check fas fa-check"></i>
                                    <span class="stepper-number">1</span>
                                </div>
                                <div class="stepper-label">
                                    <h3 class="stepper-title">Informasi Data Diri</h3>
                                    <div class="stepper-desc">Isi identitas pegawai</div>
                                </div>
                            </div>
                            <div class="stepper-line h-40px"></div>
                        </div>

                        <!-- Step 2 - Data Kegiatan (dipindahkan dari step 3) -->
                        <div class="stepper-item me-5" data-kt-stepper-element="nav">
                            <div class="stepper-wrapper d-flex align-items-center">
                                <div class="stepper-icon w-40px h-40px">
                                    <i class="stepper-check fas fa-check"></i>
                                    <span class="stepper-number">2</span>
                                </div>
                                <div class="stepper-label">
                                    <h3 class="stepper-title">Data Kegiatan</h3>
                                    <div class="stepper-desc">Isi detail Laporan Perjalanan Dinas</div>
                                </div>
                            </div>
                            <div class="stepper-line h-40px"></div>
                        </div>

                        <!-- Step 3 - Laporan Harian (dipindahkan dari step 4) -->
                        <div class="stepper-item me-5" data-kt-stepper-element="nav">
                            <div class="stepper-wrapper d-flex align-items-center">
                                <div class="stepper-icon w-40px h-40px">
                                    <i class="stepper-check fas fa-check"></i>
                                    <span class="stepper-number">3</span>
                                </div>
                                <div class="stepper-label">
                                    <h3 class="stepper-title">Laporan Harian</h3>
                                    <div class="stepper-desc">Isi kegiatan per hari</div>
                                </div>
                            </div>
                            <div class="stepper-line h-40px"></div>
                        </div>

                        <!-- Step 4 - Hasil Temuan (dipindahkan dari step 5) -->
                        <div class="stepper-item me-5" data-kt-stepper-element="nav">
                            <div class="stepper-wrapper d-flex align-items-center">
                                <div class="stepper-icon w-40px h-40px">
                                    <i class="stepper-check fas fa-check"></i>
                                    <span class="stepper-number">4</span>
                                </div>
                                <div class="stepper-label">
                                    <h3 class="stepper-title">Hasil Temuan</h3>
                                    <div class="stepper-desc">Minimal 3 temuan</div>
                                </div>
                            </div>
                            <div class="stepper-line h-40px"></div>
                        </div>

                        <!-- Step 5 - Dokumentasi (dipindahkan dari step 6) -->
                        <div class="stepper-item me-5" data-kt-stepper-element="nav">
                            <div class="stepper-wrapper d-flex align-items-center">
                                <div class="stepper-icon w-40px h-40px">
                                    <i class="stepper-check fas fa-check"></i>
                                    <span class="stepper-number">5</span>
                                </div>
                                <div class="stepper-label">
                                    <h3 class="stepper-title">Dokumentasi</h3>
                                    <div class="stepper-desc">Upload foto (min 2)</div>
                                </div>
                            </div>
                            <div class="stepper-line h-40px"></div>
                        </div>

                        <!-- Step 6 - Surat Pernyataan (dipindahkan dari step 2) -->
                        <div class="stepper-item me-5" data-kt-stepper-element="nav">
                            <div class="stepper-wrapper d-flex align-items-center">
                                <div class="stepper-icon w-40px h-40px">
                                    <i class="stepper-check fas fa-check"></i>
                                    <span class="stepper-number">6</span>
                                </div>
                                <div class="stepper-label">
                                    <h3 class="stepper-title">Surat Pernyataan</h3>
                                    <div class="stepper-desc">Generate surat pernyataan</div>
                                </div>
                            </div>
                            <div class="stepper-line h-40px"></div>
                        </div>

                        <!-- Step 7 - Generate LAPORAN PERJALANAN DINAS (dipindahkan dari step 7) -->
                        <div class="stepper-item me-5" data-kt-stepper-element="nav">
                            <div class="stepper-wrapper d-flex align-items-center">
                                <div class="stepper-icon w-40px h-40px">
                                    <i class="stepper-check fas fa-check"></i>
                                    <span class="stepper-number">7</span>
                                </div>
                                <div class="stepper-label">
                                    <h3 class="stepper-title">Generate LAPORAN PERJALANAN DINAS</h3>
                                    <div class="stepper-desc">Unduh LAPORAN PERJALANAN DINAS final</div>
                                </div>
                            </div>
                        </div>

                    </div>
                    <!--end::Nav-->
                </div>

                <!--begin::Content-->
                <div class="flex-row-fluid">
                    <!--begin::Form-->
                    <form class="form w-lg-800px mx-auto" method="POST" action="{{ route('applications.store') }}" id="form-spd"
                        enctype="multipart/form-data">
                        @csrf

                        <div class="mb-5">
                            <!-- ========== STEP 1: DATA DIRI ========== -->
                            <div class="flex-column current" data-kt-stepper-element="content">
                                <div class="w-100">
                                    <h3 class="mb-5">Informasi Data Diri</h3>
                                    <div class="row g-5">
                                        <div class="col-md-6">
                                            <label class="form-label required">NIK/NIP</label>
                                            <input type="text" readonly value="{{ auth()->user()->nip }}" class="form-control form-control-solid"
                                                name="nik" data-kt-required />
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label required">Nama Lengkap</label>
                                            <input type="text" readonly value="{{ auth()->user()->name }}" class="form-control form-control-solid"
                                                name="nama" data-kt-required />
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label required">Jabatan</label>
                                            <input type="text" readonly value="{{ auth()->user()->jabatan }}"
                                                class="form-control form-control-solid" name="jabatan" data-kt-required />
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Email</label>
                                            <input type="email" value="{{ auth()->user()->email }}" readonly class="form-control form-control-solid"
                                                name="email" />
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- ========== STEP 2: DATA KEGIATAN (dipindahkan dari step 3) ========== -->
                            <div class="flex-column" data-kt-stepper-element="content">
                                <div class="w-100">
                                    <h3 class="mb-5">Data Kegiatan Perjalanan Dinas</h3>

                                    <div class="row g-5">
                                        <div class="col-md-12">
                                            <label class="form-label required">Pilih Kegiatan</label>
                                            <select name="kegiatan_id" class="form-select" data-kt-required id="kegiatan-select">
                                                <option value="">-- Pilih Kegiatan --</option>
                                                @foreach ($kegiatans as $k)
                                                    <option value="{{ $k->id }}" data-name="{{ $k->name }}">
                                                        {{ $k->name }} â€" Deadline:
                                                        {{ \Carbon\Carbon::parse($k->end_date)->format('d M Y') }} +5 Hari
                                                    </option>
                                                @endforeach
                                            </select>
                                            @if (empty($kegiatans) || (isset($kegiatans) && $kegiatans->isEmpty()))
                                                <small class="text-danger">Tidak ada kegiatan aktif (deadline telah
                                                    lewat).</small>
                                            @endif
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label required">Tanggal Berangkat</label>
                                            <input type="date" class="form-control form-control-solid" name="tgl_berangkat" data-kt-required
                                                id="tgl-berangkat" />
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label required">Tanggal Pulang</label>
                                            <input type="date" class="form-control form-control-solid" name="tgl_pulang" data-kt-required
                                                id="tgl-pulang" />
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label required">Tujuan Kecamatan</label>
                                            <select name="tujuan_kecamatan" class="form-select" data-control="select2"
                                                data-placeholder="Select an option">
                                                <option></option>
                                                @foreach (config('data.tujuan') as $item)
                                                    <option value="{{ $item['name'] }}">{{ $item['name'] }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label required">Tujuan Desa</label>
                                            <input type="text" class="form-control form-control-solid" name="tujuan_desa" data-kt-required
                                                placeholder="Contoh: Jakarta, Bandung" />
                                        </div>

                                        <div class="col-md-12">
                                            <div class="alert alert-primary">
                                                <i class="fas fa-info-circle me-2"></i>
                                                <strong>Info:</strong> Durasi perjalanan akan dihitung otomatis untuk
                                                mengisi laporan harian pada step berikutnya.
                                            </div>
                                        </div>
                                    </div>

                                    <div id="petugas-container">

                                    </div>

                                </div>
                            </div>

                            <!-- ========== STEP 3: LAPORAN HARIAN (dipindahkan dari step 4) ========== -->
                            <div class="flex-column" data-kt-stepper-element="content">
                                <div class="w-100">
                                    <h3 class="mb-5">Laporan Kegiatan Harian</h3>

                                    <div class="alert alert-info mb-6">
                                        <i class="fas fa-calendar-alt me-2"></i>
                                        <strong>Petunjuk:</strong> Isi kegiatan untuk setiap hari selama perjalanan dinas.
                                        Form akan muncul otomatis berdasarkan durasi perjalanan.
                                    </div>

                                    <div id="laporan-container">
                                        <div class="text-muted text-center py-8">
                                            <i class="fas fa-calendar-check fs-2x mb-3"></i>
                                            <p>Silakan isi tanggal keberangkatan dan kepulangan pada step sebelumnya.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- ========== STEP 4: HASIL TEMUAN (dipindahkan dari step 5) ========== -->
                            <div class="flex-column" data-kt-stepper-element="content">
                                <div class="w-100">
                                    <h3 class="mb-5">Hasil Temuan Perjalanan Dinas</h3>

                                    <div class="alert alert-warning mb-6">
                                        <i class="fas fa-search me-2"></i>
                                        <strong>Wajib:</strong> Minimal 3 hasil temuan harus diisi untuk melengkapi laporan
                                        perjalanan dinas.
                                    </div>

                                    <div id="hasil-temuan-container">
                                        <!-- Template akan di-generate oleh JavaScript -->
                                    </div>

                                    <button type="button" class="btn btn-light-primary" id="add-temuan">
                                        <i class="fas fa-plus me-2"></i> Tambah Hasil Temuan
                                    </button>
                                </div>
                            </div>

                            <!-- ========== STEP 5: DOKUMENTASI (dipindahkan dari step 6) ========== -->
                            <div class="flex-column" data-kt-stepper-element="content">
                                <div class="w-100">
                                    <h3 class="mb-5">Upload Dokumentasi Perjalanan Dinas</h3>

                                    <div class="alert alert-info mb-6">
                                        <i class="fas fa-image me-2"></i>
                                        <strong>Wajib:</strong> Upload minimal <strong>2 foto</strong>. Kamu bisa pilih
                                        banyak file sekaligus.
                                    </div>

                                    <div class="mb-5">
                                        <label class="form-label required">Pilih Foto (boleh lebih dari 1)</label>
                                        <input id="input-dokumentasi" type="file" name="dokumentasi[]" accept="image/*" class="form-control"
                                            multiple>
                                        <div class="form-text">Format: JPG/PNG. Unggah minimal 2 foto.</div>
                                    </div>

                                    <div id="preview-dokumentasi" class="row g-3"></div>

                                    <div class="mt-4">
                                        <span id="count-dokumentasi" class="badge badge-light">0 foto dipilih</span>
                                    </div>
                                </div>
                            </div>

                            <!-- ========== STEP 6: SURAT PERNYATAAN (dipindahkan dari step 2, tanpa tanggal) ========== -->
                            <div class="flex-column" data-kt-stepper-element="content">
                                <div class="w-100">
                                    <h3 class="mb-5">Generate Surat Pernyataan</h3>

                                    <div class="alert alert-info mb-6">
                                        <i class="fas fa-info-circle me-2"></i>
                                        Klik "Generate" untuk membuat surat pernyataan. File .docx akan dibuat dan bisa diunduh.
                                        <br><strong>Catatan:</strong> Tanggal surat akan menggunakan tanggal pulang dari data kegiatan.
                                    </div>

                                    <div class="text-center mb-6">
                                        <button type="button" class="btn btn-primary btn-lg" id="btn-generate-surat">
                                            <span class="indicator-label"><i class="fas fa-file-word me-2"></i>Generate
                                                Surat Pernyataan</span>
                                            <span class="indicator-progress" style="display:none">
                                                Generating... <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                                            </span>
                                        </button>
                                    </div>

                                    <!-- Result Section (muncul setelah sukses) -->
                                    <div id="surat-result" style="display:none;">
                                        <div class="alert alert-success">
                                            <i class="fas fa-check-circle me-2"></i>
                                            Surat pernyataan berhasil dibuat. Silakan unduh file di bawah ini.
                                        </div>
                                        <a href="#" class="btn btn-light-primary" id="download-surat">
                                            <i class="fas fa-download me-2"></i> Download Surat (.docx)
                                        </a>
                                        <input type="hidden" name="surat_pernyataan_id" id="surat_pernyataan_id">
                                    </div>
                                </div>
                            </div>

                            <!-- ========== STEP 7: GENERATE SPPD (tetap di posisi terakhir) ========== -->
                            <div class="flex-column" data-kt-stepper-element="content">
                                <div class="w-100">
                                    <h3 class="mb-5">Generate & Download LAPORAN PERJALANAN DINAS</h3>

                                    <div class="alert alert-success mb-6">
                                        <i class="fas fa-check-circle me-2"></i>
                                        <strong>Selesai!</strong> Semua data telah lengkap. Klik tombol di bawah untuk
                                        menyimpan dan mengunduh LAPORAN PERJALANAN DINAS.
                                    </div>

                                    <button type="submit" class="btn btn-primary btn-lg me-3" id="btn-submit-final">
                                        <span class="indicator-label">
                                            <i class="fas fa-save me-2"></i>Simpan & Generate LAPORAN PERJALANAN DINAS
                                        </span>
                                        <span class="indicator-progress">
                                            Memproses... <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                                        </span>
                                    </button>

                                    <!-- SPPD Result Section (muncul setelah sukses generate) -->
                                    <div id="sppd-result" style="display:none;">
                                        <div class="alert alert-success">
                                            <i class="fas fa-check-circle me-2"></i>
                                            LAPORAN PERJALANAN DINAS berhasil dibuat. Silakan unduh file di bawah ini.
                                        </div>
                                        <a href="#" class="btn btn-light-success btn-lg" id="download-sppd">
                                            <i class="fas fa-download me-2"></i> Download LAPORAN PERJALANAN DINAS (.docx)
                                        </a>
                                    </div>

                                    @isset($application)
                                        <a href="{{ route('sppd.download', $application->id) }}" class="btn btn-light-success btn-lg">
                                            <i class="fas fa-download me-2"></i> Download LAPORAN PERJALANAN DINAS
                                        </a>
                                    @endisset
                                </div>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="d-flex flex-wrap pt-10">
                            <div class="me-2">
                                <button type="button" class="btn btn-light btn-active-light-primary" data-kt-stepper-action="previous">
                                    <i class="fas fa-arrow-left me-2"></i>Kembali
                                </button>

                                <!-- Tombol kembali ke riwayat (disembunyikan, muncul di step terakhir) -->
                                <a href="{{ route('application.index') }}" id="btn-back-riwayat" class="btn btn-light d-none">
                                    <i class="fas fa-rotate-left me-2"></i>Kembali ke Riwayat Perjalanan Dinas
                                </a>
                            </div>
                            <div>
                                <button type="button" class="btn btn-primary" data-kt-stepper-action="next">
                                    Lanjutkan <i class="fas fa-arrow-right ms-2"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @php
        $kegiatanData = $kegiatans
            ->keyBy('id')
            ->map(function ($k) {
                return [
                    'id' => $k->id,
                    'name' => $k->name,
                    'start_date' => $k->start_date,
                    'end_date' => $k->end_date,
                    'deadline_date' => \Carbon\Carbon::parse($k->end_date)->addDays(5)->format('Y-m-d'),
                ];
            })
            ->toArray();
    @endphp
@endsection

@push('js')
    <script>
        // Pass tujuan data from PHP to JavaScript
        const tujuanData = @json(config('data.tujuan'));

        // Global variables
        const element = document.querySelector("#kt_stepper_example_vertical");
        const stepper = new KTStepper(element);
        const form = document.getElementById('form-spd');
        let currentSppdId = null;

        let petugasCount = 0;

        function initializePetugas() {
            const container = document.getElementById('petugas-container');
            if (!container) return;

            container.innerHTML = '';
            petugasCount = 0;

            // Add initial 2 petugas
            addPetugas();
            addPetugas();
        }

        function addPetugas() {
            const container = document.getElementById('petugas-container');
            if (!container) return;

            petugasCount++;

            const petugasHtml = `
        <div class="card mb-4" id="petugas-${petugasCount}">
            <div class="card-header d-flex justify-content-between align-items-center bg-light-primary">
                <h6 class="card-title mb-0">
                    <i class="fas fa-user me-2 text-primary"></i>
                    Petugas ${petugasCount} (Petugas 1 adalah Camat atau Kepala Desa dan Petugas 2 adalah PCL yang ditemui)
                </h6>
                ${petugasCount > 2 ? `
                                                                                                                <button type="button" class="btn btn-sm btn-light-danger" onclick="removePetugas(${petugasCount})">
                                                                                                                    <i class="fas fa-trash"></i>
                                                                                                                </button>
                                                                                                            ` : ''}
            </div>
            <div class="card-body">
                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="form-label required">Nama Petugas</label>
                        <input type="text"
                               name="petugas[${petugasCount}][nama]"
                               class="form-control petugas-nama"
                               placeholder="Masukkan nama lengkap petugas"
                               data-kt-required />
                        <div class="form-text">
                            <i class="fas fa-info-circle me-1"></i>
                            Nama lengkap petugas yang ditemui
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label required">Jabatan</label>
                        <input type="text"
                               name="petugas[${petugasCount}][jabatan]"
                               class="form-control petugas-jabatan"
                               placeholder="Contoh: Camat, Kepala Desa, Staff BPS"
                               data-kt-required />
                        <div class="form-text">
                            <i class="fas fa-info-circle me-1"></i>
                            Jabatan atau posisi petugas
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;

            container.insertAdjacentHTML('beforeend', petugasHtml);
            updatePetugasCounter();

        }

        function removePetugas(id) {
            const petugasElement = document.getElementById(`petugas-${id}`);
            if (petugasElement) {
                petugasElement.remove();
                renumberPetugas();
                updatePetugasCounter();
            }
        }

        function renumberPetugas() {
            const container = document.getElementById('petugas-container');
            if (!container) return;

            const petugasCards = container.querySelectorAll('.card');

            petugasCards.forEach((card, index) => {
                const newNumber = index + 1;

                // Update card ID
                card.id = `petugas-${newNumber}`;

                // Update title
                const title = card.querySelector('.card-title');
                if (title) {
                    title.innerHTML = `<i class="fas fa-user me-2 text-primary"></i>Petugas ${newNumber}`;
                }

                // Update form field names
                const namaInput = card.querySelector('.petugas-nama');
                const jabatanInput = card.querySelector('.petugas-jabatan');

                if (namaInput) {
                    namaInput.name = `petugas[${newNumber}][nama]`;
                }
                if (jabatanInput) {
                    jabatanInput.name = `petugas[${newNumber}][jabatan]`;
                }

                // Update remove button if exists
                const removeBtn = card.querySelector('button[onclick^="removePetugas"]');
                if (removeBtn) {
                    removeBtn.setAttribute('onclick', `removePetugas(${newNumber})`);
                }
            });

            petugasCount = petugasCards.length;
        }

        function updatePetugasCounter() {
            const countElement = document.getElementById('count-petugas');
            const addBtn = document.getElementById('add-petugas');

            if (!countElement || !addBtn) return;

            const currentCount = document.querySelectorAll('#petugas-container .card').length;

            countElement.textContent = `${currentCount} petugas ditambahkan`;

            if (currentCount >= 2) {
                countElement.className = 'badge bg-success';
                addBtn.innerHTML = '<i class="fas fa-plus me-2"></i> Tambah Petugas (Opsional)';
                addBtn.className = 'btn btn-light-secondary';
            } else {
                countElement.className = 'badge bg-warning';
                addBtn.innerHTML = `<i class="fas fa-plus me-2"></i> Tambah Petugas (${currentCount}/2 minimal)`;
                addBtn.className = 'btn btn-light-primary';
            }
        }

        // Validate Petugas Data
        function validatePetugas(showAlert = true) {
            const container = document.getElementById('petugas-container');
            if (!container) return false;

            const petugasCards = container.querySelectorAll('.card');
            let validCount = 0;
            let errors = [];

            petugasCards.forEach((card, index) => {
                const namaInput = card.querySelector('.petugas-nama');
                const jabatanInput = card.querySelector('.petugas-jabatan');

                const nama = namaInput?.value?.trim();
                const jabatan = jabatanInput?.value?.trim();

                if (nama && jabatan) {
                    validCount++;
                } else {
                    if (!nama) errors.push(`Petugas ${index + 1}: Nama petugas harus diisi`);
                    if (!jabatan) errors.push(`Petugas ${index + 1}: Jabatan petugas harus diisi`);
                }
            });

            if (validCount < 2) {
                if (showAlert && typeof Swal !== 'undefined') {
                    let errorMessage =
                        `Minimal 2 petugas harus diisi lengkap. Saat ini baru ${validCount} petugas yang valid.`;
                    if (errors.length > 0) {
                        errorMessage += '\n\nKesalahan:\n' + errors.join('\n');
                    }

                    Swal.fire({
                        icon: 'warning',
                        title: 'Data Petugas Tidak Lengkap',
                        text: errorMessage,
                        confirmButtonText: 'OK',
                        buttonsStyling: false,
                        customClass: {
                            confirmButton: 'btn btn-primary'
                        }
                    });
                }
                return false;
            }

            return true;
        }

        function collectPetugasData() {
            const container = document.getElementById('petugas-container');
            if (!container) return [];

            const petugasData = [];
            const petugasCards = container.querySelectorAll('.card');

            petugasCards.forEach(card => {
                const namaInput = card.querySelector('.petugas-nama');
                const jabatanInput = card.querySelector('.petugas-jabatan');

                const nama = namaInput?.value?.trim();
                const jabatan = jabatanInput?.value?.trim();

                if (nama && jabatan) {
                    petugasData.push({
                        nama: nama,
                        jabatan: jabatan
                    });
                }
            });

            return petugasData;
        }

        // Stepper navigation
        stepper.on("kt.stepper.next", (ev) => ev.goNext());
        stepper.on("kt.stepper.previous", (ev) => ev.goPrevious());

        const kegiatanData = @json($kegiatanData);

        function updateDateRange() {
            const kegiatanSelect = document.getElementById('kegiatan-select');
            const tglBerangkat = document.getElementById('tgl-berangkat');
            const tglPulang = document.getElementById('tgl-pulang');

            if (!kegiatanSelect || !tglBerangkat || !tglPulang) return;

            const selectedKegiatanId = kegiatanSelect.value;

            if (!selectedKegiatanId) {
                // Reset jika tidak ada kegiatan yang dipilih
                tglBerangkat.removeAttribute('min');
                tglBerangkat.removeAttribute('max');
                tglPulang.removeAttribute('min');
                tglPulang.removeAttribute('max');
                tglBerangkat.value = '';
                tglPulang.value = '';
                return;
            }

            const selectedKegiatan = kegiatanData[selectedKegiatanId];
            if (!selectedKegiatan) return;

            // Set min dan max untuk tanggal berangkat
            tglBerangkat.setAttribute('min', selectedKegiatan.start_date);
            tglBerangkat.setAttribute('max', selectedKegiatan.deadline_date);

            // Set min untuk tanggal pulang (minimal sama dengan tanggal berangkat)
            tglPulang.setAttribute('min', selectedKegiatan.start_date);
            tglPulang.setAttribute('max', selectedKegiatan.deadline_date);

            // Reset nilai jika tanggal saat ini di luar range
            const currentBerangkat = tglBerangkat.value;
            const currentPulang = tglPulang.value;

            if (currentBerangkat && (currentBerangkat < selectedKegiatan.start_date || currentBerangkat > selectedKegiatan
                    .deadline_date)) {
                tglBerangkat.value = '';
                generateLaporanHarian(); // Regenerate laporan jika tanggal direset
            }

            if (currentPulang && (currentPulang < selectedKegiatan.start_date || currentPulang > selectedKegiatan
                    .deadline_date)) {
                tglPulang.value = '';
                generateLaporanHarian(); // Regenerate laporan jika tanggal direset
            }

            // Show info tentang range tanggal yang tersedia
            if (typeof Swal !== 'undefined') {
                const startDate = new Date(selectedKegiatan.start_date);
                const endDate = new Date(selectedKegiatan.deadline_date);

                const startDateStr = startDate.toLocaleDateString('id-ID', {
                    weekday: 'long',
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric'
                });

                const endDateStr = endDate.toLocaleDateString('id-ID', {
                    weekday: 'long',
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric'
                });

                Swal.fire({
                    icon: 'info',
                    title: 'Range Tanggal Kegiatan',
                    html: `
                <div class="text-start">
                    <p><strong>Kegiatan:</strong> ${selectedKegiatan.name}</p>
                    <p><strong>Periode yang tersedia:</strong></p>
                    <ul>
                        <li>Mulai: ${startDateStr}</li>
                        <li>Deadline: ${endDateStr}</li>
                    </ul>
                    <p class="text-muted">Anda hanya dapat memilih tanggal perjalanan dalam rentang waktu ini.</p>
                </div>
            `,
                    timer: 4000,
                    showConfirmButton: false
                });
            }
        }

        function updateTanggalPulangMin() {
            const tglPulang = document.getElementById('tgl-pulang');
            const tglBerangkat = document.getElementById('tgl-berangkat');

            if (!tglBerangkat || !tglPulang) return;

            const tanggalBerangkat = tglBerangkat.value;
            if (tanggalBerangkat) {
                tglPulang.setAttribute('min', tanggalBerangkat);

                if (tglPulang.value && tglPulang.value < tanggalBerangkat) {
                    tglPulang.value = tanggalBerangkat;
                }
            }
        }

        // Utility functions for travel duration validation
        function getTravelDuration(kecamatan) {
            const tujuan = tujuanData.find(t => t.name === kecamatan);
            return tujuan && tujuan.duration ? parseInt(tujuan.duration) : 0;
        }

        function timeToMinutes(timeStr) {
            if (!timeStr) return 0;
            const [hours, minutes] = timeStr.split(':').map(Number);
            return hours * 60 + minutes;
        }

        function minutesToTime(minutes) {
            const hours = Math.floor(minutes / 60);
            const mins = minutes % 60;
            return `${hours.toString().padStart(2, '0')}:${mins.toString().padStart(2, '0')}`;
        }

        function validateTravelTime(kecamatan, startTime, actualTravelMinutes) {
            const expectedTravelMinutes = getTravelDuration(kecamatan);
            if (!expectedTravelMinutes) return {
                valid: true,
                message: ''
            };

            const tolerance = 30; // 30 minutes tolerance
            const minAllowedTime = expectedTravelMinutes - tolerance;
            const maxAllowedTime = expectedTravelMinutes + tolerance;

            console.log(actualTravelMinutes)

            if (actualTravelMinutes < minAllowedTime) {
                return {
                    valid: false,
                    message: `Waktu perjalanan ke ${kecamatan} terlalu cepat. Minimal ${minAllowedTime} menit (toleransi -30 menit dari SK: ${expectedTravelMinutes} menit)`
                };
            }

            if (actualTravelMinutes > maxAllowedTime) {
                return {
                    valid: false,
                    message: `Waktu perjalanan ke ${kecamatan} terlalu lama. Maksimal ${maxAllowedTime} menit (toleransi +30 menit dari SK: ${expectedTravelMinutes} menit)`
                };
            }

            return {
                valid: true,
                message: ''
            };
        }

        function getRecommendedTimes(kecamatan, isFirstDay = true, isLastDay = false) {
            const travelMinutes = getTravelDuration(kecamatan);
            if (!travelMinutes) {
                return {
                    departureStart: '07:00',
                    departureEnd: '08:00',
                    workStart: '08:30',
                    workEnd: '15:30',
                    returnStart: '16:00',
                    returnEnd: '17:00'
                };
            }

            // Calculate recommended times based on travel duration
            const baseStart = 7 * 60; // 07:00 in minutes
            const departureEnd = baseStart + travelMinutes;
            const workStart = departureEnd + 30; // 30 minutes break after arrival
            const workEnd = workStart + (6 * 60); // 6 hours of work
            const returnStart = workEnd + 30; // 30 minutes break before return
            const returnEnd = returnStart + travelMinutes;

            return {
                departureStart: minutesToTime(baseStart),
                departureEnd: minutesToTime(departureEnd),
                workStart: minutesToTime(workStart),
                workEnd: minutesToTime(workEnd),
                returnStart: minutesToTime(returnStart),
                returnEnd: minutesToTime(returnEnd),
                totalMinutes: returnEnd - baseStart
            };
        }

        // Surat Pernyataan Generation Logic (MODIFIED - menggunakan tanggal pulang)
        const btnGenerate = document.getElementById('btn-generate-surat');
        const resultBox = document.getElementById('surat-result');
        const downloadBtn = document.getElementById('download-surat');
        const hiddenSuratId = document.getElementById('surat_pernyataan_id');

        // Auto Generate Surat Pernyataan (silent generation in background)
        async function autoGenerateSuratPernyataan() {
            const token = form.querySelector('input[name="_token"]').value;
            const tanggal_surat = document.getElementById('tgl-pulang').value;

            if (!tanggal_surat) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        text: "Tanggal pulang harus diisi terlebih dahulu",
                        timer: 2000,
                        showConfirmButton: false
                    });
                }
                return false;
            }

            try {
                const url = '/application/generate/sp';
                const resp = await postJSON(url, {
                    tanggal_surat
                }, token);

                if (resp.success) {
                    if (hiddenSuratId) hiddenSuratId.value = resp.surat_id;
                    if (downloadBtn && resp.download_url) {
                        downloadBtn.setAttribute('href', resp.download_url);
                        downloadBtn.setAttribute('download', resp.file_name || 'surat_pernyataan.docx');
                    }

                    // Update step 6 UI to show generated status
                    updateSuratPernyataanUI(true, resp.download_url, resp.file_name);

                    console.log('Surat pernyataan generated automatically');
                    return true;
                }
            } catch (err) {
                const msg = err?.payload?.message || err.message || 'Gagal generate surat.';
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal Generate Surat Pernyataan',
                        text: msg
                    });
                }
                return false;
            }
        }

        // Update Surat Pernyataan UI
        function updateSuratPernyataanUI(isGenerated, downloadUrl = null, fileName = null) {
            const btnGenerate = document.getElementById('btn-generate-surat');
            const resultBox = document.getElementById('surat-result');
            const downloadBtn = document.getElementById('download-surat');

            if (isGenerated) {
                if (btnGenerate) {
                    btnGenerate.style.display = 'none';
                }
                if (resultBox) {
                    resultBox.style.display = 'block';
                }
                if (downloadBtn && downloadUrl) {
                    downloadBtn.setAttribute('href', downloadUrl);
                    downloadBtn.setAttribute('download', fileName || 'surat_pernyataan.docx');
                }
            } else {
                if (btnGenerate) {
                    btnGenerate.style.display = 'block';
                }
                if (resultBox) {
                    resultBox.style.display = 'none';
                }
            }
        }

        async function postJSON(url, data, token) {
            const res = await fetch(url, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token,
                },
                body: JSON.stringify(data)
            });
            const json = await res.json();
            if (!res.ok) {
                const msg = (json && json.message) ? json.message : ('HTTP ' + res.status);
                const err = new Error(msg);
                err.payload = json;
                throw err;
            }
            return json;
        }

        // Add hidden input for SPPD ID to the form
        function addSppdIdToForm(sppdId) {
            const existingInput = form.querySelector('input[name="sppd_id"]');
            if (existingInput) {
                existingInput.remove();
            }

            const hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = 'sppd_id';
            hiddenInput.value = sppdId;
            form.appendChild(hiddenInput);
        }

        // Surat Pernyataan Generation (MODIFIED - menggunakan tanggal pulang)
        if (btnGenerate) {
            btnGenerate.addEventListener('click', async () => {
                const token = form.querySelector('input[name="_token"]').value;
                // CHANGED: Get date from tgl_pulang instead of tanggal_surat input
                const tanggal_surat = document.getElementById('tgl-pulang').value;

                toggleLoading(btnGenerate, true);

                if (!tanggal_surat) {
                    toggleLoading(btnGenerate, false);
                    Swal.fire({
                        icon: 'error',
                        text: "Silahkan isi tanggal pulang pada step Data Kegiatan terlebih dahulu",
                        timer: 2000,
                        showConfirmButton: false
                    });
                    return;
                }

                try {
                    const url = '/application/generate/sp';
                    const resp = await postJSON(url, {
                        tanggal_surat
                    }, token);

                    if (resp.success) {
                        if (hiddenSuratId) hiddenSuratId.value = resp.surat_id;
                        if (downloadBtn && resp.download_url) {
                            downloadBtn.setAttribute('href', resp.download_url);
                            downloadBtn.setAttribute('download', resp.file_name || 'surat_pernyataan.docx');
                        }
                        if (resultBox) resultBox.style.display = 'block';

                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                icon: 'success',
                                text: resp.message || 'Surat berhasil dibuat.',
                                timer: 1500,
                                showConfirmButton: false
                            });
                        }
                    }
                } catch (err) {
                    const msg = err?.payload?.message || err.message || 'Gagal generate surat.';
                    if (typeof Swal !== 'undefined') {
                        let htmlErr = msg;
                        if (err?.payload?.errors) {
                            htmlErr += '<ul class="mt-3 text-start">';
                            Object.entries(err.payload.errors).forEach(([field, messages]) => {
                                messages.forEach(m => {
                                    htmlErr += `<li><strong>${field}</strong>: ${m}</li>`;
                                });
                            });
                            htmlErr += '</ul>';
                        }
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal',
                            html: htmlErr
                        });
                    } else {
                        alert(msg);
                    }
                } finally {
                    toggleLoading(btnGenerate, false);
                }
            });
        }

        // SPPD Data Generation - Updated (step index changed from 4 to 3)
        async function generateSppdData() {
            const token = form.querySelector('input[name="_token"]').value;
            const suratPernyataanId = document.getElementById('surat_pernyataan_id')?.value;
            const kegiatanId = document.querySelector('select[name="kegiatan_id"]')?.value;
            const tglBerangkat = document.getElementById('tgl-berangkat')?.value;
            const tglPulang = document.getElementById('tgl-pulang')?.value;
            const tujuanKecamatan = document.querySelector('select[name="tujuan_kecamatan"]')?.value;
            const tujuanDesa = document.querySelector('input[name="tujuan_desa"]')?.value;

            const dateValidation = validateDateRange();
            if (!dateValidation.valid) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'warning',
                        text: dateValidation.message,
                        confirmButtonText: 'OK',
                        buttonsStyling: false,
                        customClass: {
                            confirmButton: 'btn btn-primary'
                        }
                    });
                }
                return false;
            }

            if (!suratPernyataanId || !kegiatanId || !tglBerangkat || !tglPulang || !tujuanKecamatan || !tujuanDesa) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'warning',
                        text: 'Mohon lengkapi semua data pada step sebelumnya.',
                        confirmButtonText: 'OK',
                        buttonsStyling: false,
                        customClass: {
                            confirmButton: 'btn btn-primary'
                        }
                    });
                }
                return false;
            }

            const petugasData = collectPetugasData();

            if (petugasData.length == 0) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'warning',
                        text: 'Mohon Isi data petugas terlebih dahulu',
                        confirmButtonText: 'OK',
                        buttonsStyling: false,
                        customClass: {
                            confirmButton: 'btn btn-primary'
                        }
                    });
                }
                return false;
            }

            try {
                const url = '/application/sppd/generate';
                const resp = await postJSON(url, {
                    surat_pernyataan_id: suratPernyataanId,
                    kegiatan_id: kegiatanId,
                    tgl_berangkat: tglBerangkat,
                    tgl_pulang: tglPulang,
                    tujuan_kecamatan: tujuanKecamatan,
                    tujuan_desa: tujuanDesa,
                    petugas: petugasData // Add petugas data to the payload
                }, token);

                if (resp.success) {
                    currentSppdId = resp.data.sppd_id;
                    addSppdIdToForm(currentSppdId);
                    generateLaporanHarian(resp.data.laporan_templates, tujuanKecamatan);

                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'success',
                            text: 'Data LAPORAN PERJALANAN DINAS berhasil dibuat. Silakan lanjutkan mengisi laporan harian.',
                            timer: 2000,
                            showConfirmButton: false
                        });
                    }

                    return true;
                }
            } catch (err) {
                const msg = err?.payload?.message || err.message || 'Gagal membuat LAPORAN PERJALANAN DINAS.';
                if (typeof Swal !== 'undefined') {
                    let htmlErr = msg;
                    if (err?.payload?.errors) {
                        htmlErr += '<ul class="mt-3 text-start">';
                        Object.entries(err.payload.errors).forEach(([field, messages]) => {
                            messages.forEach(m => {
                                htmlErr += `<li><strong>${field}</strong>: ${m}</li>`;
                            });
                        });
                        htmlErr += '</ul>';
                    }
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        html: htmlErr
                    });
                } else {
                    alert(msg);
                }
                return false;
            }
        }

        // Enhanced Laporan Harian Generation with Travel Duration Validation
        function generateLaporanHarian(templates = null, kecamatan = null) {
            const laporanContainer = document.getElementById('laporan-container');
            const tglBerangkat = document.getElementById('tgl-berangkat');
            const tglPulang = document.getElementById('tgl-pulang');
            const selectedKecamatan = kecamatan || document.querySelector('select[name="tujuan_kecamatan"]')?.value;

            if (!templates && (!tglBerangkat?.value || !tglPulang?.value)) {
                laporanContainer.innerHTML = `
            <div class="text-muted text-center py-8">
                <i class="fas fa-calendar-check fs-2x mb-3"></i>
                <p>Silakan isi tanggal keberangkatan dan kepulangan pada step sebelumnya.</p>
            </div>
        `;
                return;
            }

            // If templates not provided, generate basic structure
            if (!templates) {
                const startDate = new Date(tglBerangkat.value);
                const endDate = new Date(tglPulang.value);
                const days = Math.ceil((endDate - startDate) / (1000 * 60 * 60 * 24)) + 1;

                templates = [];
                for (let i = 0; i < days; i++) {
                    const currentDate = new Date(startDate);
                    currentDate.setDate(startDate.getDate() + i);

                    templates.push({
                        day: i + 1,
                        tanggal: currentDate.toISOString().split('T')[0],
                        formatted_date: currentDate.toLocaleDateString('id-ID', {
                            weekday: 'long',
                            year: 'numeric',
                            month: 'long',
                            day: 'numeric'
                        }),
                        tips: getLaporanTips(i, days)
                    });
                }
            }

            const travelMinutes = getTravelDuration(selectedKecamatan);

            let html = `
        <div class="alert alert-info mb-6">
            <h5><i class="fas fa-info-circle me-2"></i>Ketentuan Penyusunan Laporan Perjalanan Dinas:</h5>
            <ol class="mb-0 mt-3">
                <li>Lama perjalanan minimal 8 jam total per hari (bisa dibagi dalam beberapa kegiatan)</li>
                <li>Durasi perjalanan ke <strong>${selectedKecamatan}</strong>: <span class="badge bg-primary">${travelMinutes} menit</span> (toleransi Â±30 menit)</li>
                <li>Jika stempel kecamatan, sebutkan melapor ke kantor camat terlebih dahulu</li>
                <li>Perjalanan 2+ hari: tidak perlu menyebutkan 'kembali ke Mamasa' di hari pertama dan 'berangkat ke kecamatan' di hari kedua</li>
                <li>Setiap hari bisa memiliki beberapa kegiatan dengan waktu yang berbeda-beda</li>
            </ol>
        </div>
    `;

            templates.forEach((template, dayIndex) => {
                html += `
            <div class="card mb-5" id="day-${dayIndex}">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-calendar-day me-2 text-primary"></i>
                        Hari ${template.day} - ${template.formatted_date}
                    </h4>
                    <span class="badge badge-warning" id="total-hours-${dayIndex}">Total: 0 jam</span>
                </div>
                <div class="card-body">
                    <input type="hidden" name="laporan[${dayIndex}][tanggal]" value="${template.tanggal}">

                    <div class="activities-container" id="activities-${dayIndex}">
                        <!-- Activities will be added here -->
                    </div>

                    <div class="d-flex justify-content-center mb-4">
                        <button type="button" class="btn btn-light-primary" onclick="addActivity(${dayIndex})">
                            <i class="fas fa-plus me-1"></i> Tambah Kegiatan
                        </button>
                    </div>

                    ${template.tips ? `
                                                                    <div class="alert alert-warning">
                                                                        <i class="fas fa-lightbulb me-2"></i>
                                                                        <strong>${template.tips}</strong>
                                                                    </div>
                                                                ` : ''}
                </div>
            </div>
        `;
            });

            laporanContainer.innerHTML = html;

            // Initialize activities for each day with smart defaults
            templates.forEach((template, dayIndex) => {
                const isFirstDay = dayIndex === 0;
                const isLastDay = dayIndex === templates.length - 1;
                initializeDayActivities(dayIndex, selectedKecamatan, isFirstDay, isLastDay, templates.length > 1);
            });
        }

        function initializeDayActivities(dayIndex, kecamatan, isFirstDay, isLastDay, isMultiDay) {
            const recommendedTimes = getRecommendedTimes(kecamatan, isFirstDay, isLastDay);
            const travelMinutes = getTravelDuration(kecamatan);

            if (isFirstDay) {
                if (!isMultiDay) {
                    // Single day trip - 4 kegiatan
                    // Kegiatan 1: Berangkat
                    addActivity(dayIndex, true, {
                        start: recommendedTimes.departureStart,
                        end: recommendedTimes.departureEnd,
                        description: `Berangkat dari Mamasa menuju Kecamatan ${kecamatan}${travelMinutes ? `, perjalanan sekitar ${travelMinutes} menit` : ''}`
                    });

                    // Kegiatan 2: Melapor ke Camat
                    addActivity(dayIndex, false, {
                        start: recommendedTimes.workStart,
                        end: timeToMinutes(recommendedTimes.workStart) + 30 < 12 * 60 ? minutesToTime(timeToMinutes(
                            recommendedTimes.workStart) + 30) : '09:30',
                        description: `Melapor kepada Camat ${kecamatan} dan koordinasi kegiatan pencacahan/pengawasan`
                    });

                    // Kegiatan 3: Kegiatan utama pagi
                    const startKegiatan3 = timeToMinutes(recommendedTimes.workStart) + 30 < 12 * 60 ? minutesToTime(
                        timeToMinutes(recommendedTimes.workStart) + 30) : '09:30';
                    addActivity(dayIndex, false, {
                        start: startKegiatan3,
                        end: '12:00',
                        description: `Melaksanakan kegiatan pencacahan/pengawasan di ${kecamatan} (sesi pagi)`
                    });

                    // Kegiatan 4: Kegiatan utama siang
                    addActivity(dayIndex, false, {
                        start: '13:00',
                        end: recommendedTimes.workEnd,
                        description: `Melanjutkan kegiatan pencacahan/pengawasan di ${kecamatan} (sesi siang)`
                    });

                    // Kegiatan 5: Kembali (tambahan untuk melengkapi)
                    addActivity(dayIndex, false, {
                        start: recommendedTimes.returnStart,
                        end: recommendedTimes.returnEnd,
                        description: `Perjalanan kembali dari ${kecamatan} ke Mamasa`
                    });
                } else {
                    // Multi-day trip - first day (4 kegiatan)
                    // Kegiatan 1: Berangkat
                    addActivity(dayIndex, true, {
                        start: recommendedTimes.departureStart,
                        end: recommendedTimes.departureEnd,
                        description: `Berangkat dari Mamasa menuju Kecamatan ${kecamatan}${travelMinutes ? `, perjalanan sekitar ${travelMinutes} menit` : ''}`
                    });

                    // Kegiatan 2: Melapor ke Camat
                    addActivity(dayIndex, false, {
                        start: recommendedTimes.workStart,
                        end: timeToMinutes(recommendedTimes.workStart) + 30 < 12 * 60 ? minutesToTime(timeToMinutes(
                            recommendedTimes.workStart) + 30) : '09:30',
                        description: `Melapor kepada Camat ${kecamatan} dan koordinasi kegiatan pencacahan/pengawasan`
                    });

                    // Kegiatan 3: Kegiatan utama pagi
                    const startKegiatan3 = timeToMinutes(recommendedTimes.workStart) + 30 < 12 * 60 ? minutesToTime(
                        timeToMinutes(recommendedTimes.workStart) + 30) : '09:30';
                    addActivity(dayIndex, false, {
                        start: startKegiatan3,
                        end: '12:00',
                        description: `Melaksanakan kegiatan pencacahan/pengawasan di ${kecamatan} (sesi pagi)`
                    });

                    // Kegiatan 4: Kegiatan utama siang
                    addActivity(dayIndex, false, {
                        start: '13:00',
                        end: '16:00',
                        description: `Melanjutkan kegiatan pencacahan/pengawasan di ${kecamatan} (sesi siang)`
                    });
                }
            } else if (isLastDay) {
                // Last day: 4 kegiatan
                // Kegiatan 1: Kegiatan pagi
                addActivity(dayIndex, true, {
                    start: '08:00',
                    end: '10:00',
                    description: `Melanjutkan kegiatan pencacahan/pengawasan di ${kecamatan} (sesi pagi)`
                });

                // Kegiatan 2: Kegiatan tengah pagi
                addActivity(dayIndex, false, {
                    start: '10:00',
                    end: '12:00',
                    description: `Menyelesaikan kegiatan pencacahan/pengawasan di ${kecamatan} (penyelesaian)`
                });

                // Kegiatan 3: Koordinasi penutupan
                addActivity(dayIndex, false, {
                    start: '13:00',
                    end: '14:30',
                    description: `Koordinasi penutupan kegiatan dan pelaporan kepada Camat ${kecamatan}`
                });

                // Kegiatan 4: Perjalanan kembali
                addActivity(dayIndex, false, {
                    start: recommendedTimes.returnStart,
                    end: recommendedTimes.returnEnd,
                    description: `Perjalanan kembali dari ${kecamatan} ke Mamasa`
                });
            } else {
                // Middle days: 4 kegiatan kerja
                // Kegiatan 1: Pagi awal
                addActivity(dayIndex, true, {
                    start: '08:00',
                    end: '10:00',
                    description: `Melaksanakan kegiatan pencacahan/pengawasan di ${kecamatan} (sesi pagi awal)`
                });

                // Kegiatan 2: Pagi akhir
                addActivity(dayIndex, false, {
                    start: '10:00',
                    end: '12:00',
                    description: `Melanjutkan kegiatan pencacahan/pengawasan di ${kecamatan} (sesi pagi akhir)`
                });

                // Kegiatan 3: Siang awal
                addActivity(dayIndex, false, {
                    start: '13:00',
                    end: '15:00',
                    description: `Melaksanakan kegiatan pencacahan/pengawasan di ${kecamatan} (sesi siang awal)`
                });

                // Kegiatan 4: Siang akhir
                addActivity(dayIndex, false, {
                    start: '15:00',
                    end: '16:00',
                    description: `Menyelesaikan kegiatan pencacahan/pengawasan di ${kecamatan} (sesi siang akhir)`
                });
            }
        }

        // Enhanced add activity function with travel validation
        function addActivity(dayIndex, isInitial = false, predefinedData = null) {
            const container = document.getElementById(`activities-${dayIndex}`);
            const activityCount = container.children.length;
            const activityId = `${dayIndex}-${activityCount}`;

            const defaultTime = predefinedData || {
                start: '08:00',
                end: '12:00',
                description: ''
            };

            const activityHtml = `
                <div class="activity-item border rounded p-4 mb-3" id="activity-${activityId}">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="mb-0">
                            <i class="fas fa-tasks me-2 text-secondary"></i>
                            Kegiatan ${activityCount + 1}
                        </h6>
                        ${!isInitial && activityCount > 0 ? `
                                                                                                                                                                                                                                    <button type="button" class="btn btn-sm btn-light-danger" onclick="removeActivity('${activityId}', ${dayIndex})">
                                                                                                                                                                                                                                        <i class="fas fa-trash"></i>
                                                                                                                                                                                                                                    </button>
                                                                                                                                                                                                                                ` : ''}
                    </div>

                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label required">Keterangan Kegiatan</label>
                            <textarea name="laporan[${dayIndex}][activities][${activityCount}][keterangan]"
                                     class="form-control"
                                     rows="2"
                                     placeholder="Contoh: Berangkat dari Mamasa menuju Kecamatan Aralle, melapor kepada Camat..."
                                     data-kt-required>${defaultTime.description}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required">Waktu Mulai</label>
                            <input type="time"
                                   step="60"
                                   lang="id"
                                   name="laporan[${dayIndex}][activities][${activityCount}][start_time]"
                                   class="form-control activity-time-start"
                                   value="${defaultTime.start}"
                                   data-day="${dayIndex}"
                                   data-activity="${activityCount}"
                                   data-kt-required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required">Waktu Selesai</label>
                            <input type="time"
                                   step="60"
                                   lang="id"
                                   name="laporan[${dayIndex}][activities][${activityCount}][end_time]"
                                   class="form-control activity-time-end"
                                   value="${defaultTime.end}"
                                   data-day="${dayIndex}"
                                   data-activity="${activityCount}"
                                   data-kt-required>
                            <div class="travel-validation-info mt-1" style="display: none;">
                                <small class="text-muted">
                                    <i class="fas fa-info-circle me-1"></i>
                                    <span class="validation-message"></span>
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            `;

            container.insertAdjacentHTML('beforeend', activityHtml);
            attachTimeEventListeners(dayIndex, activityCount);
            calculateTotalHours(dayIndex);
        }

        function attachTimeEventListeners(dayIndex, activityCount) {
            const startTimeInput = document.querySelector(
                `input[name="laporan[${dayIndex}][activities][${activityCount}][start_time]"]`);
            const endTimeInput = document.querySelector(
                `input[name="laporan[${dayIndex}][activities][${activityCount}][end_time]"]`);

            if (startTimeInput) {
                startTimeInput.addEventListener('change', function() {
                    validateActivityTime(dayIndex, this.closest('.activity-item'));
                    calculateTotalHours(dayIndex);
                });

                startTimeInput.addEventListener('blur', function() {
                    validateActivityTime(dayIndex, this.closest('.activity-item'));
                    calculateTotalHours(dayIndex);
                });
            }

            if (endTimeInput) {
                endTimeInput.addEventListener('change', function() {
                    validateActivityTime(dayIndex, this.closest('.activity-item'));
                    calculateTotalHours(dayIndex);
                });

                endTimeInput.addEventListener('blur', function() {
                    validateActivityTime(dayIndex, this.closest('.activity-item'));
                    calculateTotalHours(dayIndex);
                });
            }
        }

        // Enhanced activity time validation with travel duration check
        function validateActivityTime(dayIndex, activityElement) {
            if (!activityElement) return;

            const startTimeInput = activityElement.querySelector('.activity-time-start');
            const endTimeInput = activityElement.querySelector('.activity-time-end');
            const keteranganTextarea = activityElement.querySelector('textarea');
            const validationInfo = activityElement.querySelector('.travel-validation-info');
            const validationMessage = activityElement.querySelector('.validation-message');

            if (!startTimeInput || !endTimeInput || !startTimeInput.value || !endTimeInput.value) {
                return;
            }

            const startMinutes = timeToMinutes(startTimeInput.value);
            const endMinutes = timeToMinutes(endTimeInput.value);
            const actualDuration = endMinutes - startMinutes;

            // Basic time validation
            if (actualDuration <= 0) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Waktu Tidak Valid!',
                        text: 'Waktu selesai harus lebih besar dari waktu mulai.',
                        confirmButtonText: 'OK',
                        buttonsStyling: false,
                        customClass: {
                            confirmButton: 'btn btn-primary'
                        }
                    });
                }

                const newEndMinutes = startMinutes + 60;
                endTimeInput.value = minutesToTime(newEndMinutes);
                return;
            }

            // Travel duration validation for travel activities
            const keterangan = keteranganTextarea?.value?.toLowerCase() || '';
            const selectedKecamatan = document.querySelector('select[name="tujuan_kecamatan"]')?.value;

            if (selectedKecamatan && (
                    keterangan.includes('berangkat') && keterangan.includes('menuju') ||
                    keterangan.includes('perjalanan') && (keterangan.includes('ke') || keterangan.includes('dari')) ||
                    keterangan.includes('kembali') && keterangan.includes('mamasa')
                )) {
                const validation = validateTravelTime(selectedKecamatan, startTimeInput.value, actualDuration);

                if (validationInfo && validationMessage) {
                    if (!validation.valid) {
                        validationInfo.style.display = 'block';
                        validationMessage.textContent = validation.message;
                        validationMessage.className = 'validation-message text-warning';

                        // Auto-correct if possible
                        const expectedDuration = getTravelDuration(selectedKecamatan);
                        if (expectedDuration && actualDuration < (expectedDuration - 30)) {
                            const correctedEndMinutes = startMinutes + expectedDuration;
                            endTimeInput.value = minutesToTime(correctedEndMinutes);

                            if (typeof Swal !== 'undefined') {
                                Swal.fire({
                                    icon: 'info',
                                    title: 'Waktu Disesuaikan',
                                    text: `Waktu perjalanan disesuaikan dengan SK: ${expectedDuration} menit`,
                                    timer: 2000,
                                    showConfirmButton: false
                                });
                            }
                        }
                    } else {
                        validationInfo.style.display = 'none';
                    }
                }
            } else if (validationInfo) {
                validationInfo.style.display = 'none';
            }
        }

        function toggleLoading(btn, isLoading) {
            if (!btn) return;
            btn.disabled = isLoading;
            const label = btn.querySelector('.indicator-label');
            const prog = btn.querySelector('.indicator-progress');
            if (label && prog) {
                label.style.display = isLoading ? 'none' : 'inline-block';
                prog.style.display = isLoading ? 'inline-block' : 'none';
            }
        }

        // Remove activity function
        function removeActivity(activityId, dayIndex) {
            const activityElement = document.getElementById(`activity-${activityId}`);
            if (activityElement) {
                activityElement.remove();
                renumberActivities(dayIndex);
                calculateTotalHours(dayIndex);
            }
        }

        // Enhanced renumber activities function
        function renumberActivities(dayIndex) {
            const container = document.getElementById(`activities-${dayIndex}`);
            const activities = container.querySelectorAll('.activity-item');

            activities.forEach((activity, newIndex) => {
                // Update activity title
                const title = activity.querySelector('h6');
                if (title) {
                    title.innerHTML = `<i class="fas fa-tasks me-2 text-secondary"></i>Kegiatan ${newIndex + 1}`;
                }

                // Update form field names
                const textarea = activity.querySelector('textarea');
                const startTimeInput = activity.querySelector('.activity-time-start');
                const endTimeInput = activity.querySelector('.activity-time-end');

                if (textarea) {
                    textarea.name = `laporan[${dayIndex}][activities][${newIndex}][keterangan]`;
                }
                if (startTimeInput) {
                    startTimeInput.name = `laporan[${dayIndex}][activities][${newIndex}][start_time]`;
                    startTimeInput.setAttribute('data-activity', newIndex);
                }
                if (endTimeInput) {
                    endTimeInput.name = `laporan[${dayIndex}][activities][${newIndex}][end_time]`;
                    endTimeInput.setAttribute('data-activity', newIndex);
                }

                // Update activity ID
                activity.id = `activity-${dayIndex}-${newIndex}`;

                // Update remove button onclick if exists
                const removeBtn = activity.querySelector('button[onclick^="removeActivity"]');
                if (removeBtn) {
                    removeBtn.setAttribute('onclick', `removeActivity('${dayIndex}-${newIndex}', ${dayIndex})`);
                }

                // Re-attach event listeners
                attachTimeEventListeners(dayIndex, newIndex);
            });
        }

        function calculateTotalHours(dayIndex) {
            const container = document.getElementById(`activities-${dayIndex}`);
            const totalBadge = document.getElementById(`total-hours-${dayIndex}`);

            if (!container || !totalBadge) return;

            let totalMinutes = 0;
            container.querySelectorAll('.activity-item').forEach(activity => {
                const startTimeInput = activity.querySelector('.activity-time-start');
                const endTimeInput = activity.querySelector('.activity-time-end');

                if (startTimeInput && endTimeInput && startTimeInput.value && endTimeInput.value) {
                    const startTotalMinutes = timeToMinutes(startTimeInput.value);
                    const endTotalMinutes = timeToMinutes(endTimeInput.value);

                    if (endTotalMinutes > startTotalMinutes) {
                        totalMinutes += (endTotalMinutes - startTotalMinutes);
                    }
                }
            });

            const hours = Math.floor(totalMinutes / 60);
            const minutes = totalMinutes % 60;

            let timeText;
            if (hours > 0 && minutes > 0) {
                timeText = `${hours} jam ${minutes} menit`;
            } else if (hours > 0) {
                timeText = `${hours} jam`;
            } else if (minutes > 0) {
                timeText = `${minutes} menit`;
            } else {
                timeText = '0 jam';
            }

            totalBadge.textContent = `Total: ${timeText}`;

            const isValid = totalMinutes >= 480;
            totalBadge.className = `badge me-2 ${isValid ? 'bg-success' : 'bg-warning'}`;

            if (!isValid && totalMinutes > 0) {
                const needed = 480 - totalMinutes;
                const neededHours = Math.floor(needed / 60);
                const neededMins = needed % 60;
                let neededText = '';
                if (neededHours > 0 && neededMins > 0) {
                    neededText = `${neededHours} jam ${neededMins} menit`;
                } else if (neededHours > 0) {
                    neededText = `${neededHours} jam`;
                } else {
                    neededText = `${neededMins} menit`;
                }
                totalBadge.title = `Kurang ${neededText} lagi untuk mencapai minimal 8 jam`;
            } else {
                totalBadge.title = '';
            }
        }

        function getLaporanTips(dayIndex, totalDays) {
            if (dayIndex === 0) {
                return 'Tips Hari Pertama: Mulai dengan keberangkatan dari Mamasa, perjalanan ke kecamatan, melapor ke kantor camat (jika diperlukan), dan kegiatan pencacahan.';
            }

            if (dayIndex === totalDays - 1 && totalDays > 1) {
                return 'Tips Hari Terakhir: Selesaikan kegiatan pencacahan/pengawasan dan perjalanan kembali ke Mamasa.';
            }

            if (totalDays > 2 && dayIndex > 0 && dayIndex < totalDays - 1) {
                return 'Tips Hari Tengah: Fokus pada kegiatan pencacahan/pengawasan di lokasi target.';
            }

            return null;
        }

        // Enhanced save laporan harian function with travel validation
        async function saveLaporanHarian() {
            console.log("Validating and saving laporan harian");

            if (!currentSppdId) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'warning',
                        text: 'Data LAPORAN PERJALANAN DINAS belum tersedia. Silakan kembali ke step sebelumnya.',
                        confirmButtonText: 'OK',
                        buttonsStyling: false,
                        customClass: {
                            confirmButton: 'btn btn-primary'
                        }
                    });
                }
                return false;
            }

            const token = form.querySelector('input[name="_token"]').value;
            const selectedKecamatan = document.querySelector('select[name="tujuan_kecamatan"]')?.value;
            const laporanData = [];

            const laporanContainer = document.getElementById('laporan-container');
            const dayCards = laporanContainer.querySelectorAll('.card');

            let hasValidationError = false;
            let errorMessages = [];

            dayCards.forEach((card, dayIndex) => {
                const tanggal = card.querySelector(`input[name="laporan[${dayIndex}][tanggal]"]`)?.value;
                const activitiesContainer = card.querySelector(`#activities-${dayIndex}`);

                if (!tanggal || !activitiesContainer) return;

                const activities = activitiesContainer.querySelectorAll('.activity-item');
                const dayActivities = [];
                let totalDayMinutes = 0;

                activities.forEach((activity, activityIndex) => {
                    const keteranganTextarea = activity.querySelector(
                        `textarea[name="laporan[${dayIndex}][activities][${activityIndex}][keterangan]"]`
                    );
                    const startTimeInput = activity.querySelector(
                        `input[name="laporan[${dayIndex}][activities][${activityIndex}][start_time]"]`
                    );
                    const endTimeInput = activity.querySelector(
                        `input[name="laporan[${dayIndex}][activities][${activityIndex}][end_time]"]`
                    );

                    const keterangan = keteranganTextarea?.value?.trim();
                    const startTime = startTimeInput?.value;
                    const endTime = endTimeInput?.value;

                    if (keterangan && startTime && endTime) {
                        const startMinutes = timeToMinutes(startTime);
                        const endMinutes = timeToMinutes(endTime);
                        const durationMinutes = endMinutes - startMinutes;

                        if (durationMinutes > 0) {
                            // Validate travel activities against SK duration
                            const isTravel = keterangan.toLowerCase().includes('berangkat') ||
                                keterangan.toLowerCase().includes('perjalanan') ||
                                keterangan.toLowerCase().includes('kembali');

                            if (isTravel && selectedKecamatan) {
                                const validation = validateTravelTime(selectedKecamatan, startTime,
                                    durationMinutes);
                                if (!validation.valid) {
                                    hasValidationError = true;
                                    errorMessages.push(
                                        `Hari ${dayIndex + 1}, Kegiatan ${activityIndex + 1}: ${validation.message}`
                                    );
                                }
                            }

                            totalDayMinutes += durationMinutes;
                            dayActivities.push({
                                keterangan,
                                start_time: startTime,
                                end_time: endTime
                            });
                        }
                    }
                });

                // Validate minimum 8 hours per day
                if (totalDayMinutes < 480) {
                    hasValidationError = true;
                    const totalHours = Math.floor(totalDayMinutes / 60);
                    const remainingMinutes = totalDayMinutes % 60;

                    const timeText = totalHours > 0 && remainingMinutes > 0 ?
                        `${totalHours} jam ${remainingMinutes} menit` :
                        totalHours > 0 ?
                        `${totalHours} jam` :
                        `${remainingMinutes} menit`;

                    errorMessages.push(
                        `Hari ${dayIndex + 1}: Total durasi ${timeText}. Minimal 8 jam per hari.`);
                }

                if (dayActivities.length > 0) {
                    laporanData.push({
                        tanggal,
                        activities: dayActivities
                    });
                }
            });

            // Show validation errors if any
            if (hasValidationError) {
                if (typeof Swal !== 'undefined') {
                    const errorText = errorMessages.join('\n');
                    Swal.fire({
                        icon: 'warning',
                        title: 'Validasi Gagal!',
                        text: errorText,
                        confirmButtonText: 'OK',
                        buttonsStyling: false,
                        customClass: {
                            confirmButton: 'btn btn-primary'
                        }
                    });
                }
                return false;
            }

            if (laporanData.length === 0) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'warning',
                        text: 'Mohon lengkapi semua data laporan harian.',
                        confirmButtonText: 'OK',
                        buttonsStyling: false,
                        customClass: {
                            confirmButton: 'btn btn-primary'
                        }
                    });
                }
                return false;
            }

            try {
                const url = '/application/sppd/save-laporan';
                const resp = await postJSON(url, {
                    sppd_id: currentSppdId,
                    laporan: laporanData
                }, token);

                if (resp.success) {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'success',
                            text: 'Laporan harian berhasil disimpan.',
                            timer: 1500,
                            showConfirmButton: false
                        });
                    }
                    return true;
                }
            } catch (err) {
                const msg = err?.payload?.message || err.message || 'Gagal menyimpan laporan harian.';
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: msg
                    });
                }
                return false;
            }
        }

        // Hasil Temuan Management
        let temuanCount = 0;

        // 2. Modify addTemuan function to include solution input
        function addTemuan() {
            const container = document.getElementById('hasil-temuan-container');
            temuanCount++;

            const temuanHtml = `
        <div class="card mb-5" id="temuan-${temuanCount}">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="fas fa-search me-2 text-primary"></i>
                    Hasil Temuan ${temuanCount}
                </h5>
                ${temuanCount > 3 ? `
                                                        <button type="button" class="btn btn-sm btn-light-danger" onclick="removeTemuan(${temuanCount})">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    ` : ''}
            </div>
            <div class="card-body">
                <div class="row g-5">
                    <div class="col-md-12">
                        <label class="form-label required">Keterangan Hasil Temuan</label>
                        <textarea name="temuan[${temuanCount}][keterangan]"
                                  class="form-control temuan-keterangan"
                                  rows="4"
                                  placeholder="Jelaskan hasil temuan secara detail dan lengkap (minimal 50 karakter)..."
                                  data-kt-required></textarea>
                        <div class="form-text">
                            <i class="fas fa-info-circle me-1"></i>
                            Tuliskan temuan dengan jelas dan spesifik, termasuk kondisi yang ditemukan dan dampaknya.
                            <span class="text-muted">Minimal 50 karakter</span>
                        </div>
                        <div class="invalid-feedback" id="error-keterangan-${temuanCount}"></div>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label required">Solusi</label>
                        <textarea name="temuan[${temuanCount}][solusi]"
                                  class="form-control temuan-solusi"
                                  rows="3"
                                  placeholder="Berikan solusi atau tindak lanjut untuk temuan ini (minimal 30 karakter)..."
                                  data-kt-required></textarea>
                        <div class="form-text">
                            <i class="fas fa-lightbulb me-1"></i>
                            Jelaskan solusi, rekomendasi, atau langkah tindak lanjut yang diperlukan.
                            <span class="text-muted">Minimal 30 karakter</span>
                        </div>
                        <div class="invalid-feedback" id="error-solusi-${temuanCount}"></div>
                    </div>
                </div>
            </div>
        </div>
    `;

            container.insertAdjacentHTML('beforeend', temuanHtml);

            // Add real-time validation
            addTemuanValidation(temuanCount);
            updateTemuanCounter();
        }

        function addTemuanValidation(temuanId) {
            const keteranganTextarea = document.querySelector(`textarea[name="temuan[${temuanId}][keterangan]"]`);
            const solusiTextarea = document.querySelector(`textarea[name="temuan[${temuanId}][solusi]"]`);
            const keteranganError = document.getElementById(`error-keterangan-${temuanId}`);
            const solusiError = document.getElementById(`error-solusi-${temuanId}`);

            if (keteranganTextarea) {
                keteranganTextarea.addEventListener('input', function() {
                    const value = this.value.trim();
                    if (value.length < 50 && value.length > 0) {
                        this.classList.add('is-invalid');
                        keteranganError.textContent =
                            `Keterangan terlalu pendek (${value.length}/50 karakter minimum)`;
                    } else {
                        this.classList.remove('is-invalid');
                        keteranganError.textContent = '';
                    }
                });

                keteranganTextarea.addEventListener('blur', function() {
                    const value = this.value.trim();
                    if (value.length < 50 && value.length > 0) {
                        this.classList.add('is-invalid');
                        keteranganError.textContent =
                            `Keterangan harus minimal 50 karakter (saat ini: ${value.length})`;
                    }
                });
            }

            if (solusiTextarea) {
                solusiTextarea.addEventListener('input', function() {
                    const value = this.value.trim();
                    if (value.length < 30 && value.length > 0) {
                        this.classList.add('is-invalid');
                        solusiError.textContent = `Solusi terlalu pendek (${value.length}/30 karakter minimum)`;
                    } else {
                        this.classList.remove('is-invalid');
                        solusiError.textContent = '';
                    }
                });

                solusiTextarea.addEventListener('blur', function() {
                    const value = this.value.trim();
                    if (value.length < 30 && value.length > 0) {
                        this.classList.add('is-invalid');
                        solusiError.textContent = `Solusi harus minimal 30 karakter (saat ini: ${value.length})`;
                    }
                });
            }
        }

        function removeTemuan(id) {
            const temuanElement = document.getElementById(`temuan-${id}`);
            if (temuanElement) {
                temuanElement.remove();
                updateTemuanCounter();
            }
        }

        function updateTemuanCounter() {
            const container = document.getElementById('hasil-temuan-container');
            const temuanCards = container.querySelectorAll('.card');
            const addBtn = document.getElementById('add-temuan');

            if (temuanCards.length >= 3) {
                addBtn.innerHTML = '<i class="fas fa-plus me-2"></i> Tambah Hasil Temuan (Opsional)';
                addBtn.classList.remove('btn-light-primary');
                addBtn.classList.add('btn-light-secondary');
            } else {
                addBtn.innerHTML = `<i class="fas fa-plus me-2"></i> Tambah Hasil Temuan (${temuanCards.length}/3 minimal)`;
                addBtn.classList.remove('btn-light-secondary');
                addBtn.classList.add('btn-light-primary');
            }
        }

        function initializeTemuan() {
            const container = document.getElementById('hasil-temuan-container');
            container.innerHTML = '';
            temuanCount = 0;

            for (let i = 0; i < 3; i++) {
                addTemuan();
            }
        }

        async function saveHasilTemuan() {
            if (!currentSppdId) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'warning',
                        text: 'Data LAPORAN PERJALANAN DINAS belum tersedia. Silakan kembali ke step sebelumnya.',
                        confirmButtonText: 'OK',
                        buttonsStyling: false,
                        customClass: {
                            confirmButton: 'btn btn-primary'
                        }
                    });
                }
                return false;
            }

            const token = form.querySelector('input[name="_token"]').value;
            const temuanData = [];
            const validationErrors = [];

            const container = document.getElementById('hasil-temuan-container');
            const temuanCards = container.querySelectorAll('.card');

            temuanCards.forEach((card, index) => {
                const keteranganTextarea = card.querySelector(
                    'textarea[name^="temuan["][name$="][keterangan]"]');
                const solusiTextarea = card.querySelector('textarea[name^="temuan["][name$="][solusi]"]');

                const keterangan = keteranganTextarea?.value?.trim();
                const solusi = solusiTextarea?.value?.trim();

                if (keterangan || solusi) {
                    // Validate keterangan
                    if (!keterangan || keterangan.length < 50) {
                        validationErrors.push(
                            `Temuan ${index + 1}: Keterangan harus minimal 50 karakter (saat ini: ${keterangan ? keterangan.length : 0})`
                        );
                    }

                    // Validate solusi
                    if (!solusi || solusi.length < 30) {
                        validationErrors.push(
                            `Temuan ${index + 1}: Solusi harus minimal 30 karakter (saat ini: ${solusi ? solusi.length : 0})`
                        );
                    }

                    // Only add if both fields are present
                    if (keterangan && solusi) {
                        temuanData.push({
                            keterangan: keterangan,
                            solusi: solusi
                        });
                    }
                }
            });

            // Check validation errors
            if (validationErrors.length > 0) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Validasi Gagal!',
                        html: validationErrors.join('<br>'),
                        confirmButtonText: 'OK',
                        buttonsStyling: false,
                        customClass: {
                            confirmButton: 'btn btn-primary'
                        }
                    });
                }
                return false;
            }

            // Check minimum count
            if (temuanData.length < 3) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'warning',
                        text: 'Minimal 3 hasil temuan lengkap harus diisi.',
                        confirmButtonText: 'OK',
                        buttonsStyling: false,
                        customClass: {
                            confirmButton: 'btn btn-primary'
                        }
                    });
                }
                return false;
            }

            try {
                const url = '/application/sppd/save-temuan';
                const resp = await postJSON(url, {
                    sppd_id: currentSppdId,
                    temuan: temuanData
                }, token);

                if (resp.success) {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'success',
                            text: 'Hasil temuan berhasil disimpan.',
                            timer: 1500,
                            showConfirmButton: false
                        });
                    }
                    return true;
                }
            } catch (err) {
                const msg = err?.payload?.message || err.message || 'Gagal menyimpan hasil temuan.';
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: msg
                    });
                }
                return false;
            }
        }

        // Documentation Management
        const inputDokumentasi = document.getElementById('input-dokumentasi');
        const previewDokumentasi = document.getElementById('preview-dokumentasi');
        const countDokumentasi = document.getElementById('count-dokumentasi');

        function renderPreviewDokumentasi(files) {
            if (!previewDokumentasi) return;
            previewDokumentasi.innerHTML = '';
            Array.from(files).forEach(file => {
                const col = document.createElement('div');
                col.className = 'col-6 col-md-3';
                const url = URL.createObjectURL(file);
                col.innerHTML = `
                    <div class="border rounded p-2 h-100 d-flex align-items-center justify-content-center">
                        <img src="${url}" alt="${file.name}" class="img-fluid" style="max-height:140px; object-fit:cover;">
                    </div>
                `;
                previewDokumentasi.appendChild(col);
            });
        }

        function updateCountDokumentasi() {
            if (!countDokumentasi || !inputDokumentasi) return;
            const n = inputDokumentasi.files?.length || 0;
            countDokumentasi.textContent = `${n} foto dipilih`;
        }

        function validateDokumentasi(showAlert = true) {
            const n = inputDokumentasi?.files?.length || 0;
            if (n < 2) {
                if (showAlert && typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Minimal 2 Foto',
                        text: 'Silakan unggah minimal 2 foto dokumentasi.',
                        confirmButtonText: 'OK',
                        buttonsStyling: false,
                        customClass: {
                            confirmButton: 'btn btn-primary'
                        }
                    });
                }
                return false;
            }
            return true;
        }

        if (inputDokumentasi) {
            inputDokumentasi.addEventListener('change', () => {
                renderPreviewDokumentasi(inputDokumentasi.files || []);
                updateCountDokumentasi();
            });
        }

        // Enhanced stepper event handlers (UPDATED step indices due to reordering)
        let lastStepIndex = 1;
        let isStepProcessing = false;

        stepper.on("kt.stepper.changed", async function() {
            if (isStepProcessing) return;

            const currentStepIndex = stepper.getCurrentStepIndex();
            const stepDirection = currentStepIndex > lastStepIndex ? 'forward' : 'backward';

            console.log(`Step transition: ${lastStepIndex} -> ${currentStepIndex} (${stepDirection})`);

            isStepProcessing = true;

            try {
                if (stepDirection === 'forward') {
                    let success = true;

                    // Step 3: Generate surat pernyataan + SPPD data when moving to laporan harian
                    if (currentStepIndex === 3) {
                        console.log('Generating surat pernyataan and SPPD data...');

                        // First generate surat pernyataan
                        success = await autoGenerateSuratPernyataan();
                        if (!success) {
                            console.log('Failed to generate surat pernyataan, going back...');
                            stepper.goPrevious();
                            return;
                        }

                        // Then generate SPPD data
                        success = await generateSppdData();
                        if (!success) {
                            console.log('Failed to generate SPPD data, going back...');
                            stepper.goPrevious();
                            return;
                        }
                    }

                    // Step 4: Save laporan harian when moving to hasil temuan
                    if (currentStepIndex === 4) {
                        console.log('Saving laporan harian...');
                        success = await saveLaporanHarian();
                        if (!success) {
                            console.log('Failed to save laporan harian, going back...');
                            stepper.goPrevious();
                            return;
                        }
                    }

                    // Step 5: Save hasil temuan when moving to dokumentasi
                    if (currentStepIndex === 5) {
                        console.log('Saving hasil temuan...');
                        success = await saveHasilTemuan();
                        if (!success) {
                            console.log('Failed to save hasil temuan, going back...');
                            stepper.goPrevious();
                            return;
                        }
                    }
                }

                updateNavigationButtons(currentStepIndex);
                lastStepIndex = currentStepIndex;

            } catch (error) {
                console.error('Error in step processing:', error);
                stepper.goPrevious();
            } finally {
                isStepProcessing = false;
            }
        });

        function updateNavigationButtons(currentStepIndex) {
            const prevBtn = document.querySelector('[data-kt-stepper-action="previous"]');
            const backRiwayatBtn = document.getElementById('btn-back-riwayat');

            if (currentStepIndex === 7) {
                if (prevBtn) prevBtn.classList.add('d-none');
                if (backRiwayatBtn) backRiwayatBtn.classList.remove('d-none');
            } else {
                if (prevBtn) prevBtn.classList.remove('d-none');
                if (backRiwayatBtn) backRiwayatBtn.classList.add('d-none');
            }
        }

        function resetStepperState() {
            lastStepIndex = stepper.getCurrentStepIndex();
            isStepProcessing = false;
            console.log('Stepper state reset to step:', lastStepIndex);
        }

        stepper.on("kt.stepper.next", function(stepperCtx) {
            const currentStepIndex = stepperCtx.getCurrentStepIndex();

            if (currentStepIndex === 7 && currentSppdId) {
                addSppdIdToForm(currentSppdId);
            }

            // Step 5 (was 6): Validate dokumentasi
            if (currentStepIndex === 5) {
                if (!validateDokumentasi(true)) {
                    return false;
                }
            }

            // Step 4 (was 5): Validate hasil temuan
            if (currentStepIndex === 4) {
                const container = document.getElementById('hasil-temuan-container');
                const temuanCards = container.querySelectorAll('.card');
                let filledCount = 0;
                temuanCards.forEach((card) => {
                    const keteranganTextarea = card.querySelector(
                        'textarea[name^="temuan["][name$="][keterangan]"]'
                    );
                    const keterangan = keteranganTextarea?.value;
                    if (keterangan && keterangan.trim() !== '') filledCount++;
                });
                if (filledCount < 3) {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'warning',
                            text: `Minimal 3 hasil temuan harus diisi. Saat ini baru ${filledCount} temuan yang terisi.`,
                            confirmButtonText: 'OK',
                            buttonsStyling: false,
                            customClass: {
                                confirmButton: 'btn btn-primary'
                            }
                        });
                    }
                    return false;
                }
            }

            return true;
        });

        function validateDateRange() {
            const kegiatanSelect = document.getElementById('kegiatan-select');
            const tglBerangkat = document.getElementById('tgl-berangkat');
            const tglPulang = document.getElementById('tgl-pulang');

            if (!kegiatanSelect?.value || !tglBerangkat?.value || !tglPulang?.value) {
                return {
                    valid: false,
                    message: 'Mohon lengkapi semua data kegiatan dan tanggal.'
                };
            }

            const selectedKegiatan = kegiatanData[kegiatanSelect.value];
            if (!selectedKegiatan) {
                return {
                    valid: false,
                    message: 'Data kegiatan tidak ditemukan.'
                };
            }

            const tanggalBerangkat = tglBerangkat.value;
            const tanggalPulang = tglPulang.value;

            // Validasi range tanggal berangkat
            if (tanggalBerangkat < selectedKegiatan.start_date || tanggalBerangkat > selectedKegiatan.deadline_date) {
                return {
                    valid: false,
                    message: `Tanggal berangkat harus dalam rentang ${selectedKegiatan.start_date} sampai ${selectedKegiatan.deadline_date}`
                };
            }

            // Validasi range tanggal pulang
            if (tanggalPulang < selectedKegiatan.start_date || tanggalPulang > selectedKegiatan.deadline_date) {
                return {
                    valid: false,
                    message: `Tanggal pulang harus dalam rentang ${selectedKegiatan.start_date} sampai ${selectedKegiatan.deadline_date}`
                };
            }

            // Validasi tanggal pulang >= tanggal berangkat
            if (tanggalPulang < tanggalBerangkat) {
                return {
                    valid: false,
                    message: 'Tanggal pulang tidak boleh lebih awal dari tanggal berangkat.'
                };
            }

            return {
                valid: true,
                message: ''
            };
        }

        // Enhanced form initialization and submission
        document.addEventListener('DOMContentLoaded', function() {
            initializeTemuan();
            initializePetugas();

            const addPetugasBtn = document.getElementById('add-petugas');
            if (addPetugasBtn) {
                addPetugasBtn.addEventListener('click', addPetugas);
            }

            const addTemuanBtn = document.getElementById('add-temuan');
            if (addTemuanBtn) {
                addTemuanBtn.addEventListener('click', addTemuan);
            }

            const tglBerangkat = document.getElementById('tgl-berangkat');
            const tglPulang = document.getElementById('tgl-pulang');

            if (tglBerangkat && tglPulang) {
                tglBerangkat.addEventListener('change', function() {
                    updateTanggalPulangMin();
                    if (tglPulang.value && this.value) {
                        generateLaporanHarian();
                    }
                });

                tglPulang.addEventListener('change', function() {
                    if (tglBerangkat.value && this.value) {
                        generateLaporanHarian();
                    }
                });
            }

            // Add event listener for kecamatan change to regenerate laporan with correct travel times
            const kecamatanSelect = document.querySelector('select[name="tujuan_kecamatan"]');
            if (kecamatanSelect) {
                kecamatanSelect.addEventListener('change', function() {
                    const tglBerangkatVal = tglBerangkat?.value;
                    const tglPulangVal = tglPulang?.value;
                    if (tglBerangkatVal && tglPulangVal && this.value) {
                        generateLaporanHarian(null, this.value);

                        // Show travel duration info
                        const duration = getTravelDuration(this.value);
                        if (duration) {
                            const hours = Math.floor(duration / 60);
                            const minutes = duration % 60;
                            let durationText = '';
                            if (hours > 0 && minutes > 0) {
                                durationText = `${hours} jam ${minutes} menit`;
                            } else if (hours > 0) {
                                durationText = `${hours} jam`;
                            } else {
                                durationText = `${minutes} menit`;
                            }

                            if (typeof Swal !== 'undefined') {
                                Swal.fire({
                                    icon: 'info',
                                    title: 'Durasi Perjalanan',
                                    text: `Perjalanan ke ${this.value}: ${durationText} (sesuai SK)`,
                                    timer: 3000,
                                    showConfirmButton: false
                                });
                            }
                        }
                    }
                });
            }

            // Enhanced final submission
            const finalSubmitBtn = document.getElementById('btn-submit-final');
            if (finalSubmitBtn) {
                finalSubmitBtn.addEventListener('click', async function(e) {
                    e.preventDefault();

                    if (!currentSppdId) {
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                icon: 'warning',
                                text: 'Data LAPORAN PERJALANAN DINAS belum tersedia. Silakan lengkapi semua step terlebih dahulu.',
                                confirmButtonText: 'OK',
                                buttonsStyling: false,
                                customClass: {
                                    confirmButton: 'btn btn-primary'
                                }
                            });
                        }
                        return;
                    }

                    toggleLoading(finalSubmitBtn, true);

                    try {
                        const formData = new FormData(form);
                        formData.set('sppd_id', currentSppdId);

                        const response = await fetch(form.action, {
                            method: 'POST',
                            body: formData
                        });

                        const result = await response.json();

                        if (result.success) {
                            const sppdResult = document.getElementById('sppd-result');
                            const downloadSppdBtn = document.getElementById('download-sppd');

                            if (sppdResult) sppdResult.style.display = 'block';
                            if (downloadSppdBtn && result.download_url) {
                                downloadSppdBtn.setAttribute('href', result.download_url);
                                downloadSppdBtn.setAttribute('download', result.file_name ||
                                    'sppd.docx');
                            }

                            finalSubmitBtn.style.display = 'none';

                            if (typeof Swal !== 'undefined') {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'LAPORAN PERJALANAN DINAS Berhasil Dibuat!',
                                    text: result.message ||
                                        'LAPORAN PERJALANAN DINAS berhasil dibuat dan siap diunduh.',
                                    showCancelButton: true,
                                    confirmButtonText: 'Download LAPORAN PERJALANAN DINAS',
                                    cancelButtonText: 'Kembali ke Daftar',
                                    confirmButtonColor: '#3085d6',
                                    cancelButtonColor: '#28a745',
                                    buttonsStyling: false,
                                    customClass: {
                                        confirmButton: 'btn btn-primary me-2',
                                        cancelButton: 'btn btn-success'
                                    }
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        if (downloadSppdBtn) {
                                            downloadSppdBtn.click();
                                        }
                                        setTimeout(() => {
                                            window.location.href =
                                                "{{ route('application.index') }}";
                                        }, 1000);
                                    } else if (result.dismiss === Swal.DismissReason.cancel) {
                                        window.location.href =
                                            "{{ route('application.index') }}";
                                    }
                                });
                            }
                        } else {
                            throw new Error(result.message || 'Gagal membuat LAPORAN PERJALANAN DINAS');
                        }

                    } catch (error) {
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal',
                                text: error.message ||
                                    'Terjadi kesalahan saat membuat LAPORAN PERJALANAN DINAS'
                            });
                        }
                    } finally {
                        toggleLoading(finalSubmitBtn, false);
                    }
                });
            }

            form.addEventListener('submit', function(e) {
                if (currentSppdId) {
                    addSppdIdToForm(currentSppdId);
                }
            });

            const kegiatanSelect = document.getElementById('kegiatan-select');
            if (kegiatanSelect) {
                kegiatanSelect.addEventListener('change', function() {
                    updateDateRange();

                    // Existing code untuk kecamatan dan duration
                    const tglBerangkatVal = tglBerangkat?.value;
                    const tglPulangVal = tglPulang?.value;
                    const selectedKecamatan = document.querySelector('select[name="tujuan_kecamatan"]')
                        ?.value;

                    if (tglBerangkatVal && tglPulangVal && selectedKecamatan) {
                        generateLaporanHarian(null, selectedKecamatan);

                        const duration = getTravelDuration(selectedKecamatan);
                        if (duration) {
                            const hours = Math.floor(duration / 60);
                            const minutes = duration % 60;
                            let durationText = '';
                            if (hours > 0 && minutes > 0) {
                                durationText = `${hours} jam ${minutes} menit`;
                            } else if (hours > 0) {
                                durationText = `${hours} jam`;
                            } else {
                                durationText = `${minutes} menit`;
                            }

                            if (typeof Swal !== 'undefined') {
                                Swal.fire({
                                    icon: 'info',
                                    title: 'Durasi Perjalanan',
                                    text: `Perjalanan ke ${selectedKecamatan}: ${durationText} (sesuai SK)`,
                                    timer: 3000,
                                    showConfirmButton: false
                                });
                            }
                        }
                    }
                });
            }
        });
    </script>
@endpush
