<style>
  body.nsb-login {
    background:
      linear-gradient(135deg, rgba(12, 31, 53, .88), rgba(0, 111, 131, .72)),
      url("<?= base_url('assets/home/img/KoperasiDepan.jpeg') ?>") center / cover no-repeat;
  }

  .login-page {
    display: flex;
    min-height: 100vh;
    align-items: center;
    justify-content: center;
    padding: 20px 16px;
  }

  .login-card {
    display: grid;
    width: min(940px, 100%);
    grid-template-columns: minmax(0, .92fr) minmax(0, 1.08fr);
    overflow: hidden;
    border: 1px solid rgba(255, 255, 255, .35);
    border-radius: 24px;
    background: #fff;
    box-shadow: 0 28px 90px rgba(8, 24, 42, .3);
  }

  .login-story {
    position: relative;
    display: flex;
    min-height: 530px;
    flex-direction: column;
    justify-content: space-between;
    overflow: hidden;
    padding: 38px;
    background:
      linear-gradient(155deg, rgba(11, 42, 72, .94), rgba(0, 104, 127, .84)),
      url("<?= base_url('assets/home/img/KoperasiDepan.jpeg') ?>") center / cover no-repeat;
    color: #fff;
  }

  .login-story::after {
    position: absolute;
    right: -120px;
    bottom: -180px;
    width: 390px;
    height: 390px;
    border: 1px solid rgba(255, 255, 255, .14);
    border-radius: 50%;
    box-shadow: 0 0 0 32px rgba(255, 255, 255, .04), 0 0 0 68px rgba(255, 255, 255, .035);
    content: "";
    pointer-events: none;
  }

  .login-story-brand,
  .login-story-copy,
  .login-trust {
    position: relative;
    z-index: 1;
  }

  .login-story-brand {
    display: inline-flex;
    width: fit-content;
    align-items: center;
    padding: 9px 13px;
    border: 1px solid rgba(255, 255, 255, .55);
    border-radius: 13px;
    background: rgba(255, 255, 255, .96);
  }

  .login-story-brand img {
    display: block;
    width: 190px;
    height: auto;
  }

  .login-story-copy {
    margin: 34px 0;
  }

  .login-eyebrow {
    display: inline-block;
    margin-bottom: 12px;
    color: #0a9cbd;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: .14em;
    text-transform: uppercase;
  }

  .login-story .login-eyebrow {
    color: #8de5e2;
  }

  .login-story-copy h2 {
    max-width: 340px;
    margin: 0 0 14px;
    color: #fff;
    font-size: clamp(27px, 3vw, 36px);
    font-weight: 800;
    line-height: 1.18;
  }

  .login-story-copy p {
    max-width: 340px;
    margin: 0;
    color: rgba(255, 255, 255, .8);
    font-size: 14px;
    line-height: 1.8;
  }

  .login-trust {
    display: flex;
    align-items: center;
    gap: 11px;
    color: rgba(255, 255, 255, .86);
    font-size: 12px;
  }

  .login-trust-icon {
    display: grid;
    width: 34px;
    height: 34px;
    flex: 0 0 34px;
    place-items: center;
    border: 1px solid rgba(255, 255, 255, .22);
    border-radius: 10px;
    background: rgba(255, 255, 255, .1);
    color: #a5f2e7;
  }

  .login-form-panel {
    display: flex;
    flex-direction: column;
    justify-content: center;
    padding: 30px clamp(28px, 5vw, 54px);
  }

  .login-form-heading {
    margin-bottom: 18px;
  }

  .login-form-heading h1 {
    margin: 0 0 8px;
    color: #132b43;
    font-size: clamp(25px, 3vw, 32px);
    font-weight: 800;
    letter-spacing: -.035em;
  }

  .login-form-heading p {
    margin: 0;
    color: #718096;
    font-size: 13px;
    line-height: 1.6;
  }

  .login-alert {
    margin-bottom: 18px;
  }

  .login-alert .alert {
    margin-bottom: 0;
    border-radius: 11px;
    font-size: 13px;
  }

  .login-field {
    margin-bottom: 13px;
  }

  .login-field label {
    display: block;
    margin-bottom: 7px;
    color: #253b51;
    font-size: 12px;
    font-weight: 700;
  }

  .login-control {
    position: relative;
    display: flex;
    min-height: 50px;
    align-items: center;
    border: 1px solid #dce5ed;
    border-radius: 11px;
    background: #f9fbfd;
    transition: border-color .18s ease, box-shadow .18s ease, background-color .18s ease;
  }

  .login-control:focus-within {
    border-color: #168fc4;
    background: #fff;
    box-shadow: 0 0 0 3px rgba(22, 143, 196, .12);
  }

  .login-control-icon {
    position: absolute;
    left: 15px;
    z-index: 1;
    color: #8a9bad;
    font-size: 14px;
    pointer-events: none;
  }

  .login-control .form-control {
    width: 100%;
    height: 48px;
    padding: 0 42px 0 42px !important;
    border: 0 !important;
    border-radius: 11px;
    background: transparent !important;
    box-shadow: none !important;
    color: #24394e;
    font-size: 13px;
  }

  .login-control select.form-control {
    appearance: none;
    cursor: pointer;
  }

  .login-select-arrow {
    position: absolute;
    right: 15px;
    color: #74879a;
    font-size: 12px;
    pointer-events: none;
  }

  .login-password .form-control {
    padding-right: 104px !important;
  }

  .login-password-toggle {
    position: absolute;
    right: 7px;
    padding: 7px 9px;
    border: 0;
    border-radius: 7px;
    background: transparent;
    color: #0878b5;
    font-size: 11px;
    font-weight: 700;
  }

  .login-password-toggle:hover,
  .login-password-toggle:focus {
    outline: 0;
    background: #eaf5fb;
    color: #075f90;
  }

  .login-links {
    display: flex;
    min-height: 20px;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin: 2px 0 14px;
    font-size: 12px;
  }

  .login-links a {
    color: #0878b5;
    font-weight: 700;
    text-decoration: none;
  }

  .login-links a:hover {
    color: #075f90;
    text-decoration: underline;
  }

  .login-turnstile {
    margin: 0 0 15px;
  }

  .login-submit {
    display: flex;
    min-height: 50px;
    align-items: center;
    justify-content: center;
    gap: 9px;
    border: 0;
    border-radius: 11px;
    background: linear-gradient(110deg, #0878d1, #00a98f);
    box-shadow: 0 10px 20px rgba(8, 120, 209, .2);
    color: #fff;
    font-size: 14px;
    font-weight: 800;
    transition: transform .18s ease, box-shadow .18s ease;
  }

  .login-submit:hover,
  .login-submit:focus {
    transform: translateY(-1px);
    box-shadow: 0 13px 24px rgba(8, 120, 209, .27);
    color: #fff;
  }

  .login-form-footer {
    margin-top: 18px;
    padding-top: 12px;
    border-top: 1px solid #edf1f5;
    color: #8795a3;
    font-size: 11px;
    text-align: center;
  }

  @media (max-width: 767.98px) {
    .login-page {
      padding: 12px;
    }

    .login-card {
      max-width: 520px;
      grid-template-columns: 1fr;
    }

    .login-story {
      min-height: 200px;
      padding: 18px 22px;
    }

    .login-story-brand img {
      width: 148px;
    }

    .login-story-copy {
      margin: 14px 0 0;
    }

    .login-story-copy h2 {
      margin-bottom: 8px;
      font-size: 22px;
    }

    .login-story-copy p {
      font-size: 11px;
      line-height: 1.5;
    }

    .login-trust {
      display: none;
    }

    .login-form-panel {
      padding: 22px;
    }

    .login-form-heading {
      margin-bottom: 15px;
    }

    .login-field {
      margin-bottom: 10px;
    }

    .login-control {
      min-height: 46px;
    }

    .login-control .form-control {
      height: 44px;
    }

    .login-links {
      margin-bottom: 12px;
    }

    .login-form-footer {
      margin-top: 14px;
      padding-top: 10px;
    }
  }

  @media (max-width: 380px) {
    .login-page {
      padding: 8px;
    }

    .login-card {
      border-radius: 18px;
    }

    .login-form-panel {
      padding: 25px 20px;
    }
  }
</style>

<main class="login-page">
  <div class="login-card">
    <aside class="login-story">
      <a class="login-story-brand" href="<?= base_url() ?>" aria-label="Kembali ke beranda Koperasi NSB">
        <img src="<?= base_url() ?>assets/home/img/nsblogo2.png" alt="Koperasi Nawasena Sanggah Bersama">
      </a>

      <div class="login-story-copy">
        <span class="login-eyebrow">Portal Koperasi NSB</span>
        <h2>Selamat datang di layanan digital kami</h2>
        <p>Masuk untuk mengakses layanan koperasi dan informasi keanggotaan Anda.</p>
      </div>

      <div class="login-trust">
        <span class="login-trust-icon" aria-hidden="true"><i class="fa fa-shield"></i></span>
        <span>Akses akun yang aman dan mudah</span>
      </div>
    </aside>

    <section class="login-form-panel" aria-labelledby="loginHeading">
      <div class="login-form-heading">
        <span class="login-eyebrow">Anggota &amp; Pegawai</span>
        <h1 id="loginHeading">Masuk ke akun</h1>
        <p>Pilih jenis akun, lalu masukkan email atau username dan password.</p>
      </div>

      <?php if ($this->session->flashdata('message')): ?>
        <div class="login-alert" role="status">
          <?= $this->session->flashdata('message'); ?>
        </div>
      <?php endif; ?>

      <form action="<?= base_url('auth/prosesLogin') ?>" method="POST" autocomplete="on">
        <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">

        <div class="login-field">
          <label for="loginRole">Masuk sebagai</label>
          <div class="login-control">
            <i class="login-control-icon fa fa-users" aria-hidden="true"></i>
            <select id="loginRole" name="role" class="form-control" required>
              <option value="anggota" <?= $role === 'anggota' ? 'selected' : '' ?>>Anggota</option>
              <option value="pegawai" <?= $role === 'pegawai' ? 'selected' : '' ?>>Pegawai</option>
            </select>
            <i class="login-select-arrow fa fa-chevron-down" aria-hidden="true"></i>
          </div>
        </div>

        <div class="login-field">
          <label for="loginEmail">Email / Username</label>
          <div class="login-control">
            <i class="login-control-icon fa fa-user" aria-hidden="true"></i>
            <input type="text" id="loginEmail" name="email" class="form-control"
                   placeholder="Email atau Username" autocomplete="username" required autofocus>
          </div>
        </div>

        <div class="login-field">
          <label for="password">Password</label>
          <div class="login-control login-password">
            <i class="login-control-icon fa fa-lock" aria-hidden="true"></i>
            <input type="password" id="password" name="password" class="form-control"
                   placeholder="Masukkan password" autocomplete="current-password" required>
            <button type="button" class="login-password-toggle" id="togglePassword"
                    aria-label="Tampilkan password">Tampilkan</button>
          </div>
        </div>

        <div class="login-links">
          <a id="forgotPasswordLink" href="<?= base_url('lupapassword/reset') ?>">Lupa password?</a>
          <a id="registerLink" href="<?= base_url('auth/registerAnggota') ?>">Daftar anggota</a>
        </div>

        <?php if ($turnstileConfigured): ?>
          <div class="login-turnstile">
            <div class="cf-turnstile"
                 data-sitekey="<?= html_escape($turnstileSiteKey) ?>"
                 data-action="login"
                 data-theme="light"></div>
          </div>
        <?php else: ?>
          <div class="alert alert-warning" role="alert">
            Verifikasi Cloudflare belum dikonfigurasi. Hubungi administrator untuk mengaktifkan login.
          </div>
        <?php endif; ?>

        <button type="submit" class="btn login-submit w-100" <?= $turnstileConfigured ? '' : 'disabled' ?>>
          <span>Masuk</span>
          <i class="fa fa-arrow-right" aria-hidden="true"></i>
        </button>
      </form>

      <div class="login-form-footer">Koperasi Nawasena Sanggah Bersama</div>
    </section>
  </div>
</main>

<script>
  (function () {
    var role = document.getElementById('loginRole');
    var password = document.getElementById('password');
    var toggle = document.getElementById('togglePassword');
    var forgot = document.getElementById('forgotPasswordLink');
    var register = document.getElementById('registerLink');

    function updateRoleLinks() {
      var isMember = role.value === 'anggota';
      forgot.style.display = isMember ? '' : 'none';
      register.style.display = isMember ? '' : 'none';
    }

    role.addEventListener('change', updateRoleLinks);
    toggle.addEventListener('click', function () {
      var isHidden = password.type === 'password';
      password.type = isHidden ? 'text' : 'password';
      toggle.textContent = isHidden ? 'Sembunyikan' : 'Tampilkan';
      toggle.setAttribute('aria-label', isHidden ? 'Sembunyikan password' : 'Tampilkan password');
    });

    updateRoleLinks();
  })();
</script>

<?php if ($turnstileConfigured): ?>
  <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
<?php endif; ?>

</body>
</html>
