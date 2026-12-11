<!-- product hero (khusus halaman detail produk) -->
<?php
// ALIAS — JANGAN DIHAPUS
if (!isset($produk_detail) && isset($produk)) {
    $produk_detail = $produk;
}

?>

<section class="bradcam_prod">
  <span class="bp-blob a"></span>
  <span class="bp-blob b"></span>
  <span class="bp-dot a"></span>
  <span class="bp-dot b"></span>
  <span class="bp-beam"></span>

  <div class="container text-center">
    <nav class="bp-bc" aria-label="breadcrumb">
      <ol>
        <li><a href="<?= base_url() ?>">Beranda</a></li>
        <li><a href="<?= base_url('produk') ?>">Produk</a></li>
      </ol>
    </nav>
  </div>

  <div class="bp-wave" aria-hidden="true">
    <svg viewBox="0 0 1440 120" preserveAspectRatio="none">
      <path d="M0,80 C240,130 480,20 720,60 C960,100 1200,30 1440,70 L1440,120 L0,120 Z"></path>
    </svg>
  </div>
</section>


<div class="container py-4">
  <div class="row justify-content-center">
    <div class="col-lg-10">

      <div class="product-hero-card shadow-sm">
        <div class="phc-body">
          <h2 class="phc-title mb-1"><?= htmlspecialchars($produk['nama']) ?></h2>
          <p class="phc-sub mb-0">Detail Produk</p>
        </div>
        
       <div class="phc-cta">
  <a href="<?= base_url('login') ?>" class="btn btn-gradient">Ajukan Sekarang</a>
  <a href="https://wa.me/6281234567890" target="_blank" rel="noopener" class="btn btn-outline-gradient">
    <i class="fa fa-whatsapp"></i> Tanya CS
  </a>
</div>

      </div>

      <?php if (!empty($produk_detail['definisi'])): ?>
      <div class="section-block">
        <div class="section-head"><span class="sh-icon"><i class="fa fa-info-circle"></i></span><h3 class="sh-title">Definisi Produk</h3></div>
        <div class="section-body"><p class="mb-0"><?= nl2br(htmlspecialchars($produk_detail['definisi'])) ?></p></div>
      </div>
      <?php endif; ?>

      <?php if (!empty($produk_detail['gambar1']) || !empty($produk_detail['gambar2'])): ?>
      <div class="section-block">
        <div class="section-head"><span class="sh-icon"><i class="fa fa-image"></i></span><h3 class="sh-title">Dokumentasi</h3></div>
        <div class="section-body">
          <div class="row g-3">
            <?php if (!empty($produk_detail['gambar1'])): ?>
              <div class="col-12 col-md-6"><div class="img-card">
                <img class="img-fluid" src="<?= base_url('assets/datakoperasi/produk/'.$produk_detail['gambar1']) ?>" alt="">
              </div></div>
            <?php endif; ?>
            <?php if (!empty($produk_detail['gambar2'])): ?>
              <div class="col-12 col-md-6"><div class="img-card">
                <img class="img-fluid" src="<?= base_url('assets/datakoperasi/produk/'.$produk_detail['gambar2']) ?>" alt="">
              </div></div>
            <?php endif; ?>
          </div>
        </div>
      </div>
      <?php endif; ?>

      <?php
  // helper kecil: ubah teks multiline jadi array poin
  function to_points($text){
    $rows = preg_split("/\r\n|\n|\r/", trim($text ?? ''));
    // buang baris kosong
    return array_values(array_filter(array_map('trim', $rows), fn($r) => $r !== ''));
  }

  $syarat  = !empty($produk_detail['syarat'])  ? to_points($produk_detail['syarat'])  : [];
  $benefit = !empty($produk_detail['benefit']) ? to_points($produk_detail['benefit']) : [];
?>

      <?php if ($syarat || $benefit): ?>
        <div class="row g-3 g-md-4">
          <!-- Syarat & Ketentuan -->
          <?php if ($syarat): ?>
          <div class="col-12 col-md-6">
            <div class="section-block section-soft">
              <div class="section-head">
                <span class="sh-icon"><i class="fa fa-file-text-o"></i></span>
                <h3 class="sh-title">Syarat & Ketentuan</h3>
              </div>
              <div class="section-body pt-2">
                <ul class="list-points rules">
                  <?php foreach ($syarat as $item): ?>
                    <li>
                      <span class="point-ic"><i class="fa fa-check"></i></span>
                      <span class="point-txt"><?= htmlspecialchars($item) ?></span>
                    </li>
                  <?php endforeach; ?>
                </ul>
              </div>
            </div>
          </div>
          <?php endif; ?>

          <!-- Benefit -->
          <?php if ($benefit): ?>
          <div class="col-12 col-md-6">
            <div class="section-block section-soft">
              <div class="section-head">
                <span class="sh-icon"><i class="fa fa-star"></i></span>
                <h3 class="sh-title">Benefit</h3>
              </div>
              <div class="section-body pt-2">
                <ul class="list-points benefits">
                  <?php foreach ($benefit as $item): ?>
                    <li>
                      <span class="point-ic"><i class="fa fa-check-circle"></i></span>
                      <span class="point-txt"><?= htmlspecialchars($item) ?></span>
                    </li>
                  <?php endforeach; ?>
                </ul>
              </div>
            </div>
          </div>
          <?php endif; ?>
        </div>
      <?php endif; ?>


      <div class="trust-strip mt-4">
        <div class="trust-item"><i class="fa fa-shield"></i> Data aman</div>
        <div class="trust-item"><i class="fa fa-check-circle"></i> Proses transparan</div>
        <div class="trust-item"><i class="fa fa-file-text"></i> Legalitas lengkap</div>
      </div>

    </div>
  </div>
</div>
<script>
  (function () {
    var back = document.getElementById('btnBack');
    if (!back) return;
    back.addEventListener('click', function (e) {
      // kalau ada riwayat, pakai back biar kembali ke halaman sebelumnya
      if (window.history.length > 1) {
        e.preventDefault();
        window.history.back();
      }
    });
  })();
</script>
