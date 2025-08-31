<div class="menu-item">
    <a class="menu-link" href="{{ route('dashboard') }}" title="Check out over 200 in-house components"
        data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-dismiss="click" data-bs-placement="right">
        <span class="menu-title">Dashboard</span>
    </a>
</div>

<div data-kt-menu-trigger="click" class="menu-item menu-accordion">
    @if (auth()->user()->role == 'admin' || auth()->user()->is_ketuatim)
        <span class="menu-link">
            <span class="menu-icon">
                <i class="ki-duotone ki-rescue fs-1">
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
            </span>
            <span class="menu-title">Data</span>
            <span class="menu-arrow"></span>
        </span>
    @endif

    @if (auth()->user()->role == 'admin')
        <div class="menu-sub menu-sub-accordion">
            <div class="menu-item">
                <a class="menu-link" href="{{ route('users.index') }}" title="Check out over 200 in-house components"
                    data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-dismiss="click" data-bs-placement="right">
                    <span class="menu-bullet">
                        <span class="bullet bullet-dot"></span>
                    </span>
                    <span class="menu-title">Data User</span>
                </a>
            </div>
        </div>
    @endif

    @if (auth()->user()->role == 'admin' || auth()->user()->is_ketuatim)
        <div class="menu-sub menu-sub-accordion">
            <div class="menu-item">
                <a class="menu-link" href="{{ route('kegiatans.index') }}"
                    title="Check out over 200 in-house components" data-bs-toggle="tooltip" data-bs-trigger="hover"
                    data-bs-dismiss="click" data-bs-placement="right">
                    <span class="menu-bullet">
                        <span class="bullet bullet-dot"></span>
                    </span>
                    <span class="menu-title">Data Kegiatan</span>
                </a>
            </div>
        </div>
    @endif
</div>


<div data-kt-menu-trigger="click" class="menu-item menu-accordion">
    <span class="menu-link">
        <span class="menu-icon">
            <i class="ki-duotone ki-rescue fs-1">
                <span class="path1"></span>
                <span class="path2"></span>
            </i>
        </span>
        <span class="menu-title">Applications</span>
        <span class="menu-arrow"></span>
    </span>
    <div class="menu-sub menu-sub-accordion">
        <div class="menu-item">
            <a class="menu-link" href="{{ route('application.index') }}" title="Check out over 200 in-house components"
                data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-dismiss="click" data-bs-placement="right">
                <span class="menu-bullet">
                    <span class="bullet bullet-dot"></span>
                </span>
                <span class="menu-title">Surat Perjalanan Dinas</span>
            </a>
        </div>
    </div>
</div>
