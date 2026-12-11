<?php
$accountName = $this->session->userdata('nama_pegawai');
$accountEmail = $this->session->userdata('email');
$accountRole = (string) $this->session->userdata('kategori') === '1' ? 'Administrator' : 'Pegawai';
?>

<style>
    #header .menutoggle {
        display: flex;
        width: 40px;
        height: 40px;
        align-items: center;
        justify-content: center;
        margin: 0 0 0 12px;
        border: 1px solid #e2eaf2;
        border-radius: 12px;
        background: #f3f8fc;
        color: #0878d1 !important;
        font-size: 16px;
        line-height: 1;
        transition: background-color .18s ease, color .18s ease, border-color .18s ease;
    }

    #header .menutoggle:hover,
    #header .menutoggle:focus {
        border-color: #0878d1;
        background: #0878d1;
        color: #fff !important;
        text-decoration: none;
    }

    #header .account-toggle {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 8px 10px;
        border-radius: 12px;
        text-decoration: none;
    }

    #header .account-toggle:hover,
    #header .account-toggle:focus {
        background: rgba(8, 120, 209, .07);
        text-decoration: none;
    }

    #header .account-avatar {
        display: grid;
        width: 38px;
        height: 38px;
        place-items: center;
        border-radius: 12px;
        background: linear-gradient(135deg, #0878d1, #00a98f);
        color: #fff;
    }

    #header .account-copy {
        display: flex;
        flex-direction: column;
        line-height: 1.3;
        text-align: left;
    }

    #header .account-copy strong {
        max-width: 190px;
        overflow: hidden;
        color: #12263a;
        font-size: 12px;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    #header .account-copy small {
        color: #64748b;
        font-size: 10px;
    }

    @media (max-width: 575.99px) {
        #header .menutoggle {
            display: none;
        }
    }
</style>

<!-- Right Panel -->

<div id="right-panel" class="right-panel">

    <!-- Header-->
    <header id="header" class="header">

        <div class="header-menu">

            <div class="col-sm-7">
                <a id="menuToggle" class="menutoggle pull-left" href="#" aria-label="Buka atau tutup menu">
                    <i class="fa fa-bars" aria-hidden="true"></i>
                </a>
            </div>

            <div class="col-sm-5">
                <div class="user-area dropdown float-right">
                    <a href="#" class="dropdown-toggle account-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <span class="account-avatar" aria-hidden="true"><i class="fa fa-user"></i></span>
                        <span class="account-copy">
                            <strong><?= htmlspecialchars($accountName ?: $accountEmail, ENT_QUOTES, 'UTF-8') ?></strong>
                            <small><?= htmlspecialchars($accountRole, ENT_QUOTES, 'UTF-8') ?></small>
                        </span>
                        <i class="fa fa-chevron-down" aria-hidden="true"></i>
                    </a>

                    <div class="user-menu dropdown-menu">
                        <a class="nav-link" href="<?= base_url() ?>pegawai/ubahPassword"><i class="fa fa-key"></i> Ubah kata sandi</a>
                        <a class="nav-link" href="<?= base_url() ?>auth/logout"><i class="fa fa-power-off"></i> Keluar</a>
                    </div>
                </div>

            </div>
        </div>

    </header><!-- /header -->
    <!-- Header-->
    <div class="breadcrumbs">
        <div class="col-sm-4">
            <div class="page-header float-left">
                <div class="page-title">
                    <h1><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></h1>
                </div>
            </div>
        </div>
    </div>