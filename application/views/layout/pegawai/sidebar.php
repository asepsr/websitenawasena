<?php $isAdmin = (string) $this->session->userdata('kategori') === '1'; ?>

<style>
    #left-panel.left-panel {
        width: 280px;
        overflow-x: hidden;
        background: linear-gradient(180deg, #10243a 0%, #142d49 55%, #10243a 100%);
    }

    #left-panel .navbar {
        margin: 0;
        background: transparent;
    }

    #left-panel .navbar-header {
        padding: 18px 14px 16px;
        border-bottom: 1px solid rgba(255, 255, 255, .1);
    }

    #left-panel .navbar-brand {
        display: flex;
        min-height: 56px;
        align-items: center;
        justify-content: flex-start;
        gap: 12px;
        padding: 0;
        border: 0;
        text-align: left;
    }

    #left-panel .navbar-brand.hidden {
        display: none;
    }

    body.open #left-panel .navbar-header {
        padding-right: 0;
        padding-left: 0;
    }

    body.open #left-panel.left-panel {
        padding-right: 6px;
        padding-left: 6px;
    }

    body.open #left-panel .navbar-brand.hidden {
        display: flex !important;
        justify-content: center;
    }

    body.open #left-panel .navbar-brand:not(.hidden) {
        display: none !important;
    }

    #left-panel .sidebar-brand-mark {
        display: grid;
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        place-items: center;
        border: 1px solid rgba(255, 255, 255, .2);
        border-radius: 13px;
        background: linear-gradient(135deg, #0878d1, #00a98f);
        color: #fff;
        font-size: 17px;
    }

    #left-panel .sidebar-brand-copy {
        display: flex;
        flex-direction: column;
        gap: 3px;
        line-height: 1.2;
    }

    #left-panel .sidebar-brand-copy strong {
        color: #f8fbff;
        font-size: 16px;
        font-weight: 800;
        letter-spacing: .01em;
    }

    #left-panel .sidebar-brand-copy small {
        color: #a9bad0;
        font-size: 11px;
    }

    #left-panel .navbar-nav {
        float: none;
        margin: 0;
        padding: 14px 12px 24px;
    }

    #left-panel .navbar-nav > li {
        float: none;
        width: 100%;
    }

    #left-panel .navbar-nav > li > a.sidebar-link,
    #left-panel .navbar-nav > li > a.sidebar-toggle {
        display: flex;
        width: 100%;
        min-height: 46px;
        box-sizing: border-box;
        align-items: center;
        gap: 11px;
        margin: 3px 0;
        padding: 8px 11px;
        border: 1px solid transparent;
        border-radius: 11px;
        color: #d7e2ef !important;
        font-size: 13px;
        font-weight: 600;
        line-height: 1.35;
        text-decoration: none;
        white-space: normal;
        transition: background-color .18s ease, border-color .18s ease, color .18s ease;
    }

    #left-panel .navbar-nav > li > a.sidebar-link:hover,
    #left-panel .navbar-nav > li > a.sidebar-toggle:hover,
    #left-panel .navbar-nav > li > a.sidebar-link.active,
    #left-panel .sidebar-group.open > a.sidebar-toggle {
        border-color: rgba(130, 190, 245, .16);
        background: rgba(72, 145, 210, .16) !important;
        color: #fff !important;
    }

    #left-panel .sidebar-link:focus,
    #left-panel .sidebar-toggle:focus {
        outline: 2px solid rgba(91, 190, 226, .7);
        outline-offset: 2px;
    }

    #left-panel .navbar-nav > li > a .menu-icon {
        display: grid;
        width: 32px;
        height: 32px;
        flex: 0 0 32px;
        float: none;
        place-items: center;
        margin: 0;
        border-radius: 9px;
        background: rgba(255, 255, 255, .08);
        color: #b7d9f5;
        font-size: 14px;
        text-align: center;
    }

    #left-panel .navbar-nav > li > a.sidebar-link.active .menu-icon,
    #left-panel .sidebar-group.open > a.sidebar-toggle .menu-icon {
        background: linear-gradient(135deg, #0878d1, #00a98f);
        color: #fff;
    }

    #left-panel .sidebar-section-label {
        margin: 16px 0 7px;
        padding: 8px 11px 6px;
        color: #91a6be;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .14em;
        line-height: 1.3;
        list-style: none;
        text-transform: uppercase;
    }

    #left-panel .sidebar-group {
        position: relative;
    }

    #left-panel .sidebar-group > a.sidebar-toggle:before {
        display: none !important;
        content: none !important;
    }

    #left-panel .sidebar-chevron {
        display: grid;
        width: 20px;
        height: 20px;
        flex: 0 0 20px;
        place-items: center;
        margin-left: auto;
        color: #8fa7c0;
        font-size: 11px;
        transition: transform .18s ease, color .18s ease;
    }

    #left-panel .sidebar-group.open > .sidebar-toggle .sidebar-chevron {
        transform: rotate(180deg);
        color: #fff;
    }

    #left-panel .sidebar-submenu {
        position: static !important;
        float: none !important;
        display: none !important;
        width: 100%;
        min-width: 0;
        box-sizing: border-box;
        overflow-x: hidden !important;
        margin: 2px 0 7px !important;
        padding: 4px 0 4px 17px !important;
        border: 0 !important;
        border-left: 1px solid rgba(164, 190, 219, .28) !important;
        border-radius: 0 !important;
        background: transparent !important;
        box-shadow: none !important;
        list-style: none;
    }

    #left-panel .sidebar-group.open > .sidebar-submenu,
    #left-panel .sidebar-submenu.show {
        display: block !important;
    }

    #left-panel .sidebar-submenu > li {
        width: 100%;
        margin: 1px 0;
    }

    #left-panel .navbar-nav > .sidebar-group > .sidebar-submenu > li > a.sidebar-link {
        display: flex;
        min-height: 38px;
        align-items: center;
        gap: 9px;
        margin: 1px 0;
        padding: 6px 8px;
        border-radius: 8px;
        color: #b9c9da !important;
        font-size: 12px;
        font-weight: 500;
    }

    #left-panel .navbar-nav > .sidebar-group > .sidebar-submenu > li > a.sidebar-link:hover,
    #left-panel .navbar-nav > .sidebar-group > .sidebar-submenu > li > a.sidebar-link.active {
        background: rgba(255, 255, 255, .08) !important;
        color: #fff !important;
    }

    #left-panel .sidebar-submenu .menu-icon {
        display: grid !important;
        width: 18px !important;
        height: 18px !important;
        flex-basis: 18px !important;
        flex-shrink: 0;
        float: none !important;
        position: static !important;
        margin: 0 !important;
        padding: 0 !important;
        background: transparent !important;
        color: #8fa7c0 !important;
        font-size: 11px !important;
        line-height: 1 !important;
        text-align: center;
    }

    body.open #left-panel .sidebar-section-label,
    body.open #left-panel .sidebar-chevron {
        display: none;
    }

    body.open #left-panel .navbar-nav {
        padding-right: 4px;
        padding-left: 4px;
    }

    body.open #left-panel .navbar-nav > li > a.sidebar-link,
    body.open #left-panel .navbar-nav > li > a.sidebar-toggle {
        width: 46px;
        min-height: 44px;
        justify-content: center;
        margin: 4px auto;
        padding: 6px;
        overflow: hidden;
        font-size: 0;
    }

    body.open #left-panel .navbar-nav > li > a .menu-icon {
        z-index: auto;
    }

    body.open #left-panel .sidebar-group {
        overflow: visible;
    }

    body.open #left-panel .sidebar-group > .sidebar-submenu {
        display: none !important;
    }

    body.open #left-panel .sidebar-group:hover > .sidebar-submenu,
    body.open #left-panel .sidebar-group:focus-within > .sidebar-submenu {
        position: absolute !important;
        top: 0;
        left: 54px;
        z-index: 2000;
        display: block !important;
        width: 220px;
        margin: 0 !important;
        padding: 8px !important;
        border: 1px solid rgba(164, 190, 219, .2) !important;
        border-radius: 12px !important;
        background: #142d49 !important;
        box-shadow: 0 12px 30px rgba(0, 0, 0, .24) !important;
    }

    body.open #left-panel .sidebar-submenu > li > a.sidebar-link {
        width: 100%;
        max-width: none;
        justify-content: flex-start;
        margin: 1px 0;
        padding: 7px 8px;
        font-size: 12px;
    }

    @media (max-width: 575.99px) {
        #left-panel.left-panel {
            width: 100%;
        }

        #left-panel .navbar-header {
            padding: 7px 10px;
            border: 0;
        }
    }
</style>

<aside id="left-panel" class="left-panel">
    <nav class="navbar navbar-expand-sm navbar-default" aria-label="Navigasi utama">
        <div class="navbar-header">
            <button class="navbar-toggler" type="button" data-toggle="collapse"
                    data-target="#main-menu" aria-controls="main-menu"
                    aria-expanded="false" aria-label="Buka atau tutup menu navigasi">
                <i class="fa fa-bars" aria-hidden="true"></i>
            </button>
            <h4 class="navbar-brand">
                <a class="sidebar-brand-link" href="<?= base_url() ?>">
                    <span class="sidebar-brand-mark" aria-hidden="true"><i class="fa fa-university"></i></span>
                    <span class="sidebar-brand-copy">
                        <strong>Koperasi NSB</strong>
                        <small>Panel pengelolaan</small>
                    </span>
                </a>
            </h4>
            <h4 class="navbar-brand hidden" aria-hidden="true">
                <span class="sidebar-brand-mark"><i class="fa fa-university"></i></span>
            </h4>
        </div>

        <div id="main-menu" class="main-menu collapse navbar-collapse">
            <ul class="nav navbar-nav">
                <li>
                    <a class="sidebar-link" href="<?= base_url('pegawai') ?>">
                        <i class="menu-icon fa fa-dashboard" aria-hidden="true"></i>
                        <span>Dashboard <?= $isAdmin ? 'Admin' : 'Pegawai' ?></span>
                    </a>
                </li>

                <li class="sidebar-section-label" aria-hidden="true">Menu utama</li>

                <li class="menu-item-has-children dropdown sidebar-group">
                    <a href="#" class="dropdown-toggle sidebar-toggle" aria-haspopup="true" aria-expanded="false">
                        <i class="menu-icon fa fa-users" aria-hidden="true"></i>
                        <span>Keanggotaan</span>
                        <span class="sidebar-chevron" aria-hidden="true"><i class="fa fa-chevron-down"></i></span>
                    </a>
                    <ul class="sub-menu children dropdown-menu sidebar-submenu">
                        <li><a class="sidebar-link" href="<?= base_url('pegawai/daftarAnggota') ?>"><i class="menu-icon fa fa-list" aria-hidden="true"></i><span>Daftar Anggota</span></a></li>
                        <?php if ($isAdmin): ?>
                            <li><a class="sidebar-link" href="<?= base_url('pegawai/daftarAksiPenonaktifanAnggota') ?>"><i class="menu-icon fa fa-exclamation-circle" aria-hidden="true"></i><span>Aksi Penonaktifan</span></a></li>
                        <?php endif; ?>
                    </ul>
                </li>

                <li class="menu-item-has-children dropdown sidebar-group">
                    <a href="#" class="dropdown-toggle sidebar-toggle" aria-haspopup="true" aria-expanded="false">
                        <i class="menu-icon fa fa-cubes" aria-hidden="true"></i>
                        <span>Produk</span>
                        <span class="sidebar-chevron" aria-hidden="true"><i class="fa fa-chevron-down"></i></span>
                    </a>
                    <ul class="sub-menu children dropdown-menu sidebar-submenu">
                        <li><a class="sidebar-link" href="<?= base_url('admin/produk') ?>"><i class="menu-icon fa fa-list" aria-hidden="true"></i><span>Daftar Produk</span></a></li>
                        <li><a class="sidebar-link" href="<?= base_url('admin/produk/add') ?>"><i class="menu-icon fa fa-plus" aria-hidden="true"></i><span>Tambah Produk</span></a></li>
                    </ul>
                </li>

                <li class="menu-item-has-children dropdown sidebar-group">
                    <a href="#" class="dropdown-toggle sidebar-toggle" aria-haspopup="true" aria-expanded="false">
                        <i class="menu-icon fa fa-newspaper-o" aria-hidden="true"></i>
                        <span>Berita &amp; Informasi</span>
                        <span class="sidebar-chevron" aria-hidden="true"><i class="fa fa-chevron-down"></i></span>
                    </a>
                    <ul class="sub-menu children dropdown-menu sidebar-submenu">
                        <li><a class="sidebar-link" href="<?= base_url('pengumuman/index') ?>"><i class="menu-icon fa fa-list" aria-hidden="true"></i><span>Daftar Berita</span></a></li>
                        <li><a class="sidebar-link" href="<?= base_url('pengumuman/add') ?>"><i class="menu-icon fa fa-plus" aria-hidden="true"></i><span>Tambah Berita</span></a></li>
                    </ul>
                </li>

                <li class="menu-item-has-children dropdown sidebar-group">
                    <a href="#" class="dropdown-toggle sidebar-toggle" aria-haspopup="true" aria-expanded="false">
                        <i class="menu-icon fa fa-info-circle" aria-hidden="true"></i>
                        <span>Tentang Kami</span>
                        <span class="sidebar-chevron" aria-hidden="true"><i class="fa fa-chevron-down"></i></span>
                    </a>
                    <ul class="sub-menu children dropdown-menu sidebar-submenu">
                        <li><a class="sidebar-link" href="<?= base_url('tentangkami/edit') ?>"><i class="menu-icon fa fa-pencil" aria-hidden="true"></i><span>Edit Tentang Kami</span></a></li>
                    </ul>
                </li>

                <?php if ($isAdmin): ?>
                    <li class="menu-item-has-children dropdown sidebar-group">
                        <a href="#" class="dropdown-toggle sidebar-toggle" aria-haspopup="true" aria-expanded="false">
                            <i class="menu-icon fa fa-user" aria-hidden="true"></i>
                            <span>Pegawai</span>
                            <span class="sidebar-chevron" aria-hidden="true"><i class="fa fa-chevron-down"></i></span>
                        </a>
                        <ul class="sub-menu children dropdown-menu sidebar-submenu">
                            <li><a class="sidebar-link" href="<?= base_url('pegawai/daftarPegawai') ?>"><i class="menu-icon fa fa-list" aria-hidden="true"></i><span>Daftar Pegawai</span></a></li>
                            <li><a class="sidebar-link" href="<?= base_url('pegawai/tambahPegawaiBaru') ?>"><i class="menu-icon fa fa-plus" aria-hidden="true"></i><span>Tambah Pegawai</span></a></li>
                        </ul>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>
</aside>
