<?php
$profile = isset($pegawai[0]) ? $pegawai[0] : array();
$displayName = !empty($profile['nama_pegawai'])
    ? $profile['nama_pegawai']
    : $this->session->userdata('nama_pegawai');
$roleLabel = !empty($is_admin) ? 'Administrator' : 'Pegawai';
$escape = function ($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};
?>

<style>
    .staff-dashboard {
        --dashboard-ink: #12263a;
        --dashboard-muted: #64748b;
        --dashboard-blue: #0878d1;
        --dashboard-green: #00a98f;
        padding: 22px 22px 36px;
        color: var(--dashboard-ink);
    }

    .staff-dashboard .welcome-panel {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        overflow: hidden;
        padding: 30px 34px;
        border-radius: 20px;
        color: #fff;
        background: linear-gradient(118deg, #10243a 0%, #1267a5 58%, #00a98f 100%);
        box-shadow: 0 18px 42px rgba(18, 83, 132, .18);
    }

    .staff-dashboard .welcome-panel::after {
        position: absolute;
        top: -105px;
        right: 7%;
        width: 280px;
        height: 280px;
        border: 1px solid rgba(255,255,255,.16);
        border-radius: 50%;
        box-shadow: 0 0 0 35px rgba(255,255,255,.045), 0 0 0 70px rgba(255,255,255,.035);
        content: "";
        pointer-events: none;
    }

    .staff-dashboard .welcome-copy,
    .staff-dashboard .welcome-mark {
        position: relative;
        z-index: 1;
    }

    .staff-dashboard .welcome-eyebrow {
        margin-bottom: 8px;
        color: rgba(255,255,255,.76);
        font-size: 12px;
        font-weight: 800;
        letter-spacing: .13em;
        text-transform: uppercase;
    }

    .staff-dashboard .welcome-panel h2 {
        margin: 0 0 8px;
        color: #fff;
        font-size: clamp(24px, 3vw, 34px);
        font-weight: 800;
    }

    .staff-dashboard .welcome-panel p {
        max-width: 650px;
        margin: 0;
        color: rgba(255,255,255,.84);
        font-size: 14px;
        line-height: 1.7;
    }

    .staff-dashboard .role-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-top: 18px;
        padding: 7px 12px;
        border: 1px solid rgba(255,255,255,.24);
        border-radius: 999px;
        background: rgba(255,255,255,.12);
        color: #fff;
        font-size: 12px;
        font-weight: 700;
    }

    .staff-dashboard .welcome-mark {
        display: grid;
        width: 78px;
        height: 78px;
        flex: 0 0 78px;
        place-items: center;
        border: 1px solid rgba(255,255,255,.22);
        border-radius: 22px;
        background: rgba(255,255,255,.13);
        color: #fff;
        font-size: 32px;
    }

    .staff-dashboard .dashboard-panels {
        display: grid;
        grid-template-columns: minmax(0, 1.45fr) minmax(260px, .75fr);
        gap: 18px;
        margin-top: 20px;
    }

    .staff-dashboard .dashboard-panel {
        min-width: 0;
        padding: 22px;
        border: 1px solid #e8eef5;
        border-radius: 17px;
        background: #fff;
        box-shadow: 0 10px 28px rgba(18, 38, 58, .055);
    }

    .staff-dashboard .panel-heading {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 18px;
    }

    .staff-dashboard .panel-icon {
        display: grid;
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        place-items: center;
        border-radius: 13px;
        background: #eaf5ff;
        color: var(--dashboard-blue);
        font-size: 17px;
    }

    .staff-dashboard .panel-heading h3 {
        margin: 1px 0 4px;
        color: var(--dashboard-ink);
        font-size: 17px;
        font-weight: 800;
    }

    .staff-dashboard .panel-heading p {
        margin: 0;
        color: var(--dashboard-muted);
        font-size: 12px;
    }

    .staff-dashboard .profile-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }

    .staff-dashboard .profile-item {
        min-width: 0;
        padding: 13px 14px;
        border: 1px solid #edf1f6;
        border-radius: 12px;
        background: #fbfdff;
    }

    .staff-dashboard .profile-label {
        display: block;
        margin-bottom: 5px;
        color: var(--dashboard-muted);
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .04em;
        text-transform: uppercase;
    }

    .staff-dashboard .profile-value {
        display: block;
        overflow-wrap: anywhere;
        color: var(--dashboard-ink);
        font-size: 13px;
        font-weight: 700;
    }

    .staff-dashboard .account-panel {
        display: flex;
        flex-direction: column;
    }

    .staff-dashboard .account-role {
        margin: 3px 0 12px;
        color: var(--dashboard-ink);
        font-size: 22px;
        font-weight: 800;
    }

    .staff-dashboard .account-note {
        margin: 0 0 20px;
        color: var(--dashboard-muted);
        font-size: 13px;
        line-height: 1.7;
    }

    .staff-dashboard .account-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        margin-top: auto;
        padding: 11px 15px;
        border-radius: 11px;
        background: linear-gradient(120deg, var(--dashboard-blue), var(--dashboard-green));
        color: #fff;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        transition: transform .18s ease, box-shadow .18s ease;
    }

    .staff-dashboard .account-action:hover {
        transform: translateY(-1px);
        box-shadow: 0 8px 18px rgba(8, 120, 209, .2);
        color: #fff;
        text-decoration: none;
    }

    .staff-dashboard .quick-section {
        margin-top: 25px;
    }

    .staff-dashboard .quick-heading {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 14px;
    }

    .staff-dashboard .quick-heading h3 {
        margin: 0;
        color: var(--dashboard-ink);
        font-size: 19px;
        font-weight: 800;
    }

    .staff-dashboard .quick-heading p {
        margin: 4px 0 0;
        color: var(--dashboard-muted);
        font-size: 12px;
    }

    .staff-dashboard .quick-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
        gap: 13px;
    }

    .staff-dashboard .quick-link {
        display: flex;
        min-height: 105px;
        align-items: center;
        gap: 13px;
        padding: 17px;
        border: 1px solid #e8eef5;
        border-radius: 15px;
        background: #fff;
        box-shadow: 0 8px 22px rgba(18, 38, 58, .045);
        color: var(--dashboard-ink);
        text-decoration: none;
        transition: transform .18s ease, border-color .18s ease, box-shadow .18s ease;
    }

    .staff-dashboard .quick-link:hover {
        transform: translateY(-2px);
        border-color: #b8dbf5;
        box-shadow: 0 13px 26px rgba(18, 83, 132, .1);
        color: var(--dashboard-ink);
        text-decoration: none;
    }

    .staff-dashboard .quick-icon {
        display: grid;
        width: 43px;
        height: 43px;
        flex: 0 0 43px;
        place-items: center;
        border-radius: 13px;
        background: #eef8f7;
        color: #079b88;
        font-size: 17px;
    }

    .staff-dashboard .quick-link strong {
        display: block;
        margin-bottom: 4px;
        font-size: 13px;
        font-weight: 800;
    }

    .staff-dashboard .quick-link small {
        display: block;
        color: var(--dashboard-muted);
        font-size: 11px;
        line-height: 1.5;
    }

    @media (max-width: 991.98px) {
        .staff-dashboard .dashboard-panels {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 575.98px) {
        .staff-dashboard {
            padding: 14px 12px 26px;
        }

        .staff-dashboard .welcome-panel {
            padding: 23px 20px;
        }

        .staff-dashboard .welcome-mark {
            display: none;
        }

        .staff-dashboard .dashboard-panel {
            padding: 18px;
        }

        .staff-dashboard .profile-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<main class="content mt-3 staff-dashboard">
    <?= $this->session->flashdata('message'); ?>

    <section class="welcome-panel" aria-labelledby="dashboardGreeting">
        <div class="welcome-copy">
            <div class="welcome-eyebrow">Portal Koperasi NSB</div>
            <h2 id="dashboardGreeting">Selamat datang, <?= $escape($displayName) ?></h2>
            <p>Kelola website dan kebutuhan anggota koperasi dari satu tempat. Gunakan akses cepat di bawah untuk membuka pekerjaan Anda.</p>
            <span class="role-pill"><i class="fa fa-shield"></i> <?= $escape($roleLabel) ?></span>
        </div>
        <div class="welcome-mark" aria-hidden="true">
            <i class="fa fa-tachometer"></i>
        </div>
    </section>

    <div class="dashboard-panels">
        <section class="dashboard-panel" aria-labelledby="profileHeading">
            <div class="panel-heading">
                <span class="panel-icon"><i class="fa fa-user"></i></span>
                <div>
                    <h3 id="profileHeading">Profil akun</h3>
                    <p>Informasi akun pegawai yang sedang digunakan</p>
                </div>
            </div>

            <div class="profile-grid">
                <div class="profile-item">
                    <span class="profile-label">Nama lengkap</span>
                    <span class="profile-value"><?= $escape($displayName) ?></span>
                </div>
                <div class="profile-item">
                    <span class="profile-label">Jabatan</span>
                    <span class="profile-value"><?= $escape($roleLabel) ?></span>
                </div>
                <div class="profile-item">
                    <span class="profile-label">Username</span>
                    <span class="profile-value"><?= $escape(isset($profile['username']) ? $profile['username'] : '') ?></span>
                </div>
                <div class="profile-item">
                    <span class="profile-label">Email</span>
                    <span class="profile-value"><?= $escape(isset($profile['email']) ? $profile['email'] : '') ?></span>
                </div>
                <div class="profile-item">
                    <span class="profile-label">Nomor telepon</span>
                    <span class="profile-value"><?= $escape(isset($profile['no_telp_pegawai']) ? $profile['no_telp_pegawai'] : '') ?></span>
                </div>
                <div class="profile-item">
                    <span class="profile-label">Alamat</span>
                    <span class="profile-value"><?= $escape(isset($profile['alamat_pegawai']) ? $profile['alamat_pegawai'] : '') ?></span>
                </div>
            </div>
        </section>

        <section class="dashboard-panel account-panel" aria-labelledby="accountHeading">
            <div class="panel-heading">
                <span class="panel-icon"><i class="fa fa-lock"></i></span>
                <div>
                    <h3 id="accountHeading">Akun & keamanan</h3>
                    <p>Akses pribadi Anda</p>
                </div>
            </div>
            <div class="account-role"><?= $escape($roleLabel) ?></div>
            <p class="account-note">Jaga kerahasiaan kata sandi dan jangan tinggalkan akun dalam keadaan terbuka pada perangkat bersama.</p>
            <a class="account-action" href="<?= base_url('pegawai/ubahPassword') ?>">
                <i class="fa fa-key"></i> Ubah kata sandi
            </a>
        </section>
    </div>

    <section class="quick-section" aria-labelledby="quickHeading">
        <div class="quick-heading">
            <div>
                <h3 id="quickHeading">Akses cepat</h3>
                <p>Pintasan ke layanan yang sering digunakan</p>
            </div>
        </div>

        <div class="quick-grid">
            <a class="quick-link" href="<?= base_url('pegawai/daftarAnggota') ?>">
                <span class="quick-icon"><i class="fa fa-users"></i></span>
                <span><strong>Data anggota</strong><small>Profil dan verifikasi anggota</small></span>
            </a>
            <a class="quick-link" href="<?= base_url('pengumuman/index') ?>">
                <span class="quick-icon"><i class="fa fa-bullhorn"></i></span>
                <span><strong>Berita &amp; informasi</strong><small>Perbarui informasi koperasi</small></span>
            </a>
            <a class="quick-link" href="<?= base_url('admin/produk') ?>">
                <span class="quick-icon"><i class="fa fa-cubes"></i></span>
                <span><strong>Produk</strong><small>Kelola produk dan layanan</small></span>
            </a>
            <?php if (!empty($is_admin)): ?>
                <a class="quick-link" href="<?= base_url('pegawai/daftarPegawai') ?>">
                    <span class="quick-icon"><i class="fa fa-id-badge"></i></span>
                    <span><strong>Data pegawai</strong><small>Kelola akun pegawai</small></span>
                </a>
            <?php endif; ?>
        </div>
    </section>
</main>
