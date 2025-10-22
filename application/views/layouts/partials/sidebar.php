<!-- Sidebar navigation-->
<nav class="sidebar-nav scroll-sidebar" data-simplebar="">
    <ul id="sidebarnav">
        <li class="nav-small-cap">
            <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
            <span class="hide-menu">Home</span>
        </li>
        <li class="sidebar-item">
            <a class="sidebar-link" href="<?= site_url('dashboard') ?>" aria-expanded="false">
                <span>
                    <i class="ti ti-layout-dashboard"></i>
                </span>
                <span class="hide-menu">Dashboard</span>
            </a>
        </li>
        <!-- <li class="sidebar-item">
            <a class="sidebar-link" href="<?= site_url('kriteria') ?>" aria-expanded="false">
                <span>
                    <i class="ti ti-article"></i>
                </span>
                <span class="hide-menu">Kriteria</span>
            </a>
        </li> -->
        <li class="sidebar-item">
            <a class="sidebar-link" href="<?= site_url('kecamatan') ?>" aria-expanded="false">
                <span>
                    <i class="ti ti-article"></i>
                </span>
                <span class="hide-menu">Kecamatan</span>
            </a>
        </li>
        <li class="sidebar-item">
            <a class="sidebar-link" href="<?= site_url('kelas') ?>" aria-expanded="false">
                <span>
                    <i class="ti ti-article"></i>
                </span>
                <span class="hide-menu">Kelas</span>
            </a>
        </li>
        <li class="sidebar-item">
            <a class="sidebar-link" href="<?= site_url('siswa') ?>" aria-expanded="false">
                <span>
                    <i class="ti ti-users"></i>
                </span>
                <span class="hide-menu">Siswa</span>
            </a>
        </li>

        <li class="nav-small-cap">
            <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
            <span class="hide-menu">Klasterisasi</span>
        </li>
        <!-- <li class="sidebar-item">
            <a class="sidebar-link" href="<?= site_url('klasterisasi') ?>" aria-expanded="false">
                <span>
                    <i class="ti ti-article"></i>
                </span>
                <span class="hide-menu">Hitung Klasterisasi</span>
            </a>
        </li> -->

        <li class="sidebar-item">
            <a class="sidebar-link" href="<?= site_url('klasterisasi/data_import') ?>" aria-expanded="false">
                <span>
                    <i class="ti ti-article"></i>
                </span>
                <span class="hide-menu">Hitung Klasterisasi</span>
            </a>
        </li>

        <li class="nav-small-cap">
            <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
            <span class="hide-menu">Hasil Klasterisasi</span>
        </li>
        <!-- <li class="sidebar-item">
            <a class="sidebar-link" href="<?= site_url('matriks/hasil') ?>" aria-expanded="false">
                <span>
                    <i class="ti ti-article"></i>
                </span>
                <span class="hide-menu">Hasil</span>
            </a>
        </li> -->
        <li class="sidebar-item">
            <a class="sidebar-link" href="<?= site_url('matriks/hasil2') ?>" aria-expanded="false">
                <span>
                    <i class="ti ti-article"></i>
                </span>
                <span class="hide-menu">Hasil Klasterisasi</span>
            </a>
        </li>

        <li class="nav-small-cap">
            <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
            <span class="hide-menu">User Management</span>
        </li>
        <li class="sidebar-item">
            <a class="sidebar-link" href="<?= site_url('user') ?>" aria-expanded="false">
                <span>
                    <i class="ti ti-users"></i>
                </span>
                <span class="hide-menu">User</span>
            </a>
        </li>

        <li class="nav-small-cap">
            <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
            <span class="hide-menu">Manajemen</span>
        </li>
        <li class="sidebar-item">
            <a class="sidebar-link" href="<?= site_url('biodata') ?>" aria-expanded="false">
                <span>
                    <i class="ti ti-user"></i>
                </span>
                <span class="hide-menu">Biodata</span>
            </a>
        </li>
        <li class="sidebar-item">
            <a class="sidebar-link" href="<?= site_url('bantuan') ?>" aria-expanded="false">
                <span>
                    <i class="ti ti-file"></i>
                </span>
                <span class="hide-menu">Bantuan</span>
            </a>
        </li>
        <li class="sidebar-item">
            <a class="sidebar-link" href="<?= site_url('tentang') ?>" aria-expanded="false">
                <span>
                    <i class="ti ti-file"></i>
                </span>
                <span class="hide-menu">Tentang</span>
            </a>
        </li>
        <li class="sidebar-item">
            <a class="sidebar-link" href="<?= site_url('setting') ?>" aria-expanded="false">
                <span>
                    <i class="ti ti-settings"></i>
                </span>
                <span class="hide-menu">Pengaturan Website</span>
            </a>
        </li>
        
    </ul>
    <a href="<?= site_url('auth/logout') ?>" class="btn btn-danger fs-2 fw-semibold d-block"><i class="ti ti-logout"></i> Sign Out</a>
</nav>
<!-- End Sidebar navigation -->
