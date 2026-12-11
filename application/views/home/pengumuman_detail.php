<?php
$judul   = htmlspecialchars($detail['judul'] ?? 'Pengumuman');
$tglRaw  = !empty($detail['tanggal_post']) ? strtotime($detail['tanggal_post']) : time();
$tanggal = date('d M Y H:i', $tglRaw);
$author  = htmlspecialchars($detail['nama_pegawai'] ?? 'Admin');

$rawImg  = $detail['header_gambar'] ?? '';
$tiada   = strtolower(trim($rawImg)) === 'tidak ada gambar';
$img     = (!$tiada && !empty($rawImg))
           ? base_url('assets/datakoperasi/pengumuman/'.$rawImg)
           : base_url('assets/datakoperasi/pengumuman/imgnotav.png');

$isiSafe = htmlspecialchars($detail['isi'] ?? '');
$current = function_exists('current_url') ? current_url() : ($_SERVER['REQUEST_URI'] ?? '');
$waShare = 'https://wa.me/?text='.rawurlencode($judul.' - '.$current);
$twShare = 'https://twitter.com/intent/tweet?text='.rawurlencode($judul).'&url='.rawurlencode($current);
$fbShare = 'https://www.facebook.com/sharer/sharer.php?u='.rawurlencode($current);
?>
<section class="newsDetail">

  <!-- progress bar baca -->
  <div class="read-progress"><div class="bar" id="readBar"></div></div>

  <!-- HERO RINGKAS -->
  <div class="nd-hero">
    <div class="container">
      <span class="nd-chip"><i class="fa fa-bullhorn"></i> Pengumuman</span>
      <h1 class="nd-title"><?= $judul ?></h1>
      <p class="nd-sub">Diposting: <?= $tanggal ?> • Oleh: <?= $author ?></p>
    </div>
  </div>

  <div class="container py-4">
    <!-- META BAR -->
    <div class="nd-meta mb-14">
      <div class="left">
        <span class="meta-item">
          <span class="ic"><i class="fa fa-calendar-o"></i></span>
          <span><?= $tanggal ?></span>
        </span>
        <span class="meta-item">
          <span class="ic"><i class="fa fa-user-o"></i></span>
          <span><?= $author ?></span>
        </span>
      </div>
      <div class="actions">
        <a href="<?= base_url('pengumuman') ?>" class="btn-s">
          <i class="fa fa-arrow-left"></i> Kembali
        </a>
        <button type="button" class="btn-s" onclick="window.print()">
          <i class="fa fa-print"></i> Cetak
        </button>
        <a class="btn-s primary" href="<?= $waShare ?>" target="_blank" rel="noopener">
          <i class="fa fa-whatsapp"></i> Bagikan
        </a>
      </div>
    </div>

    <div class="row gap-14">
      <!-- KONTEN UTAMA -->
      <div class="col-lg-8 nd-main">
        <?php if (!$tiada): ?>
          <figure class="nd-cover mb-14">
            <img src="<?= $img ?>" alt="Header Pengumuman">
            <figcaption>Dokumentasi terkait pengumuman</figcaption>
          </figure>
        <?php endif; ?>

        <article class="nd-content">
          <div class="section-head">
            <span class="sh-icon"><i class="fa fa-file-text-o"></i></span>
            <h3 class="sh-title">Isi Pengumuman</h3>
          </div>
          <div class="section-body">
            <p style="white-space: pre-line;"><?= $isiSafe ?></p>
          </div>
        </article>
      </div>

      <!-- SIDEBAR -->
      <aside class="col-lg-4 nd-side">
        <div class="card">
          <div class="card-head">
            <span class="sh-icon"><i class="fa fa-info-circle"></i></span>
            <strong>Info Pengumuman</strong>
          </div>
          <div class="card-body">
            <ul class="info-list">
              <li>
                <span class="ic"><i class="fa fa-tag"></i></span>
                <div>
                  <b style="color:#172b4d">Kategori</b>
                  <div>Berita & Pengumuman</div>
                </div>
              </li>
              <li>
                <span class="ic"><i class="fa fa-user-o"></i></span>
                <div>
                  <b style="color:#172b4d">Penulis</b>
                  <div><?= $author ?></div>
                </div>
              </li>
              <li>
                <span class="ic"><i class="fa fa-calendar-o"></i></span>
                <div>
                  <b style="color:#172b4d">Tanggal</b>
                  <div><?= $tanggal ?></div>
                </div>
              </li>
            </ul>
          </div>
        </div>

        <div class="card">
          <div class="card-head">
            <span class="sh-icon"><i class="fa fa-share-alt"></i></span>
            <strong>Bagikan</strong>
          </div>
          <div class="card-body" style="display:flex;gap:8px;flex-wrap:wrap">
            <a class="btn-s" href="<?= $fbShare ?>" target="_blank" rel="noopener"><i class="fa fa-facebook"></i> Facebook</a>
            <a class="btn-s" href="<?= $twShare ?>" target="_blank" rel="noopener"><i class="fa fa-twitter"></i> X/Twitter</a>
            <a class="btn-s primary" href="<?= $waShare ?>" target="_blank" rel="noopener"><i class="fa fa-whatsapp"></i> WhatsApp</a>
            <button class="btn-s" type="button" onclick="copyLink('<?= $current ?>')"><i class="fa fa-link"></i> Salin Link</button>
          </div>
        </div>

        <div class="card">
          <div class="card-head">
            <span class="sh-icon"><i class="fa fa-question-circle"></i></span>
            <strong>Butuh Bantuan?</strong>
          </div>
          <div class="card-body">
            Jika ada pertanyaan terkait pengumuman ini, silakan hubungi admin.
          </div>
        </div>
      </aside>
    </div>
  </div>
</section>

<script>
  // progress membaca
  (function(){
    var bar = document.getElementById('readBar');
    if(!bar) return;
    var doc = document.documentElement, body = document.body;
    var onScroll = function(){
      var scrollTop = doc.scrollTop || body.scrollTop;
      var height = (doc.scrollHeight - doc.clientHeight);
      var p = height > 0 ? (scrollTop / height) * 100 : 0;
      bar.style.width = p.toFixed(2) + '%';
    };
    window.addEventListener('scroll', onScroll, {passive:true});
    onScroll();
  })();

  // salin link cepat
  function copyLink(url){
    navigator.clipboard.writeText(url).then(function(){
      alert('Link disalin.');
    });
  }
</script>
