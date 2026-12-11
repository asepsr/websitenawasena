<div class="container d-flex align-items-center justify-content-center" style="min-height:100vh;">
  <div class="row w-100 justify-content-center">
    <div class="col-sm-10 col-md-8 col-lg-5">
      <div class="nsb-card">
       <div class="text-center mb-2 nsb-head">
        <a href="<?= base_url() ?>">
            <img src="<?= base_url() ?>assets/home/img/nsblogo2.png" alt="Logo NSB" class="nsb-logo">
        </a>

        <h1 class="nsb-heading nsb-heading--main gradient-text">Login Admin</h1>
        <div class="nsb-underline" aria-hidden="true"></div>

        <p class="nsb-sub">Silakan masuk dengan akun internal Anda</p>
        </div>




        <?php if($this->session->flashdata('message')): ?>
          <div class="nsb-alert mb-3">
            <?= $this->session->flashdata('message'); ?>
          </div>
        <?php endif; ?>

        <form action="<?= base_url() ?>auth/prosesLoginPegawai" method="POST" autocomplete="off">
            <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
          <!-- Email/Username -->
          <div class="form-group mb-3">
            <label class="mb-1">Username</label>
            <div class="input-group">
              <span class="input-group-text"><i class="fa fa-user"></i></span>
              <input type="text" name="email" class="form-control" placeholder="Email atau Username" required autofocus>
            </div>
          </div>

          <!-- Password + toggle icon -->
          <div class="form-group mb-2">
            <label class="mb-1 d-flex justify-content-between align-items-center">
              <span>Password</span>
              <a href="#" class="small nsb-links" onclick="return false;" id="btnTogglePass"><i class="fa fa-eye"></i> Tampilkan</a>
            </label>
            <div class="input-group">
              <span class="input-group-text"><i class="fa fa-lock"></i></span>
              <input type="password" name="password" id="password" class="form-control" placeholder="Password" required>
            </div>
          </div>

          <!-- baris link bawah -->
          <div class="d-flex justify-content-between align-items-center nsb-links mb-3">
            <a href="#">Lupa Password?</a>
          </div>

          <button type="submit" class="btn btn-nsb w-100">
            <i class="fa fa-sign-in"></i> Login
          </button>

          <div class="text-center mt-3 stokcoding-credit">
            <small>Copyright  <a href="https:koperasinsb.com" target="_blank" rel="noopener">Koperasi Nawasena Sanggah Bersama</a></small>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
  // Toggle link di label (selain checkbox bawaanmu)
  (function(){
    var a = document.getElementById('btnTogglePass');
    if(!a) return;
    a.addEventListener('click', function(){
      var x = document.getElementById('password');
      if(!x) return;
      var isPw = x.type === 'password';
      x.type = isPw ? 'text' : 'password';
      a.innerHTML = (isPw ? '<i class="fa fa-eye-slash"></i> Sembunyikan' : '<i class="fa fa-eye"></i> Tampilkan');
    });
  })();
</script>


</body>

</html>
