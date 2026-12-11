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

  <section class="bradcam_prod bradcam_news">
    <span class="bp-blob a"></span>
    <span class="bp-blob b"></span>
    <span class="bp-dot a"></span>
    <span class="bp-dot b"></span>
    <span class="bp-beam"></span>

    <div class="container text-center">
      <nav class="bp-bc" aria-label="breadcrumb">
        <ol>
          <li><a href="<?= base_url() ?>">Beranda</a></li>
          <li><a href="<?= base_url('pengumuman') ?>">Berita &amp; Informasi</a></li>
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
    <h1 class="nd-article-title"><?= $judul ?></h1>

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

    <div class="row">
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
