<!-- product hero (khusus halaman detail produk) -->
<?php
// ALIAS — JANGAN DIHAPUS
if (!isset($produk_detail) && isset($produk)) {
    $produk_detail = $produk;
}

// tentukan background berdasarkan kategori
$kategori = strtolower(trim($produk['kategori'] ?? ''));

// cek apakah termasuk kata kunci pinjaman atau pembiayaan
if (strpos($kategori, 'pinjaman') !== false || strpos($kategori, 'pembiayaan') !== false) {
    $bgImage = base_url('assets/home/img/banner/bgproduk3.jpeg');
} else {
    $bgImage = base_url('assets/home/img/banner/bgproduk2.jpg');
}
?>

<section id="nawasena-hero" style="
  background:
    linear-gradient(160deg, rgba(9,32,63,0.95) 0%, rgba(0,75,124,0.88) 10%, rgba(0,162,201,0.85) 60%),
    url('<?= $bgImage ?>');
  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
">

  <!-- dekor -->
  <span class="ph-blob a"></span>
  <span class="ph-blob b"></span>
  <span class="ph-dots"></span>

  <div class="container">
    <div class="row">
      <div class="col-xl-12">
        <div class="ph-wrap">
          <span class="ph-chip">
            <i class="fa <?= ($produk['kategori']==='Simpanan'?'fa-university':'fa-credit-card') ?>"></i>
            <?= htmlspecialchars($produk['kategori'] ?? 'Produk') ?>
          </span>

          <h1 class="ph-title"><?= htmlspecialchars($produk['nama']) ?></h1>
          <p class="ph-sub">Detail Produk</p>
        </div>
      </div>
    </div>
  </div>

  <!-- wave pemisah -->
  <div id="nawasena-wave" aria-hidden="true">
    <svg viewBox="0 0 1440 140" preserveAspectRatio="none">
      <path d="M0,60 C360,120 1080,0 1440,70 L1440,140 L0,140 Z" fill="#ffffff"></path>
    </svg>
  </div>

</section>


<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-lg-10">

      <div class="product-hero-card shadow-sm">
        <div class="phc-body">
          <h2 class="phc-title mb-1"><?= htmlspecialchars($produk['nama']) ?></h2>
          <p class="phc-sub mb-0">Detail Produk</p>
        </div>
        
       <div class="phc-cta">
  <a href="<?= base_url('login?role=anggota') ?>" class="btn btn-gradient">Ajukan Sekarang</a>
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
