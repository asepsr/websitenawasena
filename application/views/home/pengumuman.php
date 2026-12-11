<div class="newsX">
<!-- bradcam_area modern (BERITA) -->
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
        <li>Berita & Informasi</li>
      </ol>
    </nav>
  </div>

  <!-- wave pemisah (HARUS SAMA warna dgn section berikutnya) -->
  <div class="bp-wave" aria-hidden="true">
    <svg viewBox="0 0 1440 120" preserveAspectRatio="none">
      <path d="M0,80 C240,130 480,20 720,60 C960,100 1200,30 1440,70 L1440,120 L0,120 Z"></path>
    </svg>
  </div>
</section>
<!--/ bradcam_area modern (BERITA) -->


<!-- about_area_end  -->
<div class="works_area">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section_title text-center mb-90">
                    <span class="wow lightSpeedIn" data-wow-duration="1s" data-wow-delay=".1s"></span>
                    <h3 class="wow fadeInUp" data-wow-duration="1s" data-wow-delay=".2s">Berita & Informasi</h3>
                    <p class="wow fadeInUp" data-wow-duration="1s" data-wow-delay=".3s">Koperasi Nawasena Sanggah Bersama</p>
                 <?php $sel = isset($selected_urut) ? $selected_urut : 'terbaru'; ?>
                    <div id="urutChips" class="mt-2">
                      <a class="chip <?= ($sel==='terlama' ? 'active' : '') ?>"
                        href="<?= base_url('pengumuman?urut=terlama') ?>" data-sort="terlama">Terlama</a>
                      <a class="chip <?= ($sel==='terbaru' ? 'active' : '') ?>"
                        href="<?= base_url('pengumuman?urut=terbaru') ?>" data-sort="terbaru">Terbaru</a>
                    </div>
                </div>
            </div>
        </div>
       <div class="row" id="pengumumanGrid">
    <?php foreach ($pengumuman as $pg) { 
        // pastikan format ISO biar gampang dibandingkan
        $iso = date('Y-m-d H:i:s', strtotime($pg['tanggal_post']));
    ?>
        <div class="col-md-6 col-lg-4" data-date="<?= $iso ?>">
                    <article class="blog_item">
                        <div class="blog_item_img">

                            <?php
                            if ($pg['header_gambar'] != 'Tidak Ada Gambar') { ?>
                                <img style="width: 100%;height:20vw;object-fit: cover;" src="<?= htmlspecialchars(base_url('assets/datakoperasi/pengumuman/' . $pg['header_gambar']), ENT_QUOTES, 'UTF-8') ?>" />
                            <?php
                            } else {
                            ?>
                                <img style="width: 100%;height:20vw;object-fit: cover" src="<?php echo base_url('assets/datakoperasi/pengumuman/imgnotav.png') ?>" />
                            <?php
                            }
                            ?>

                        </div>

                        <div class="blog_details">
                          <?php $href = base_url('pengumuman/'.$pg['id_pengumuman']); ?>
                            <a class="d-inline-block" href="<?= $href ?>"><h3><?= htmlspecialchars($pg['judul'], ENT_QUOTES, 'UTF-8') ?></h3></a>
                            <p class="excerpt"><?= htmlspecialchars(substr($pg['isi'], 0, 120), ENT_QUOTES, 'UTF-8') ?>...</p>
                            <a href="<?= $href ?>" class="btn-small">Read More</a>


                            <ul class="blog-info-link">
                                <li><i class="fa fa-calendar"></i><?= htmlspecialchars($pg['tanggal_post'], ENT_QUOTES, 'UTF-8') ?></li>
                            </ul>
                        </div>
                    </article>
                </div>
            <?php } ?>
        </div>
    </div>
</div>

<script>
(function(){
  const chips = document.querySelectorAll('#urutChips .chip');
  const grid  = document.querySelector('#pengumumanGrid');
  if (!chips.length || !grid) return;

  const items = Array.from(grid.children); // semua .col-*

  function applySort(dir){
    const sorted = items.slice().sort((a,b) => {
      const da = a.getAttribute('data-date') || '';
      const db = b.getAttribute('data-date') || '';
      // gunakan string ISO agar localeCompare stabil
      return (dir === 'terlama') ? da.localeCompare(db) : db.localeCompare(da);
    });
    // re-append (DOM move, tidak reload)
    sorted.forEach(el => grid.appendChild(el));
  }

  // set default dari URL (?urut=...) atau dari server ($selected_urut)
  const params = new URL(location.href).searchParams;
  const initial = (params.get('urut') === 'terlama') ? 'terlama' : 'terbaru';
  applySort(initial);
  chips.forEach(ch => {
    ch.classList.toggle('active', ch.dataset.sort === initial);
    ch.setAttribute('aria-pressed', ch.dataset.sort === initial ? 'true':'false');
  });

  chips.forEach(ch => ch.addEventListener('click', function(e){
    // biarkan open in new tab
    if (e.metaKey || e.ctrlKey || e.shiftKey) return;
    e.preventDefault();

    chips.forEach(x => { x.classList.remove('active'); x.setAttribute('aria-pressed','false'); });
    this.classList.add('active');
    this.setAttribute('aria-pressed','true');

    const dir = this.dataset.sort || 'terbaru';
    applySort(dir);

    // update URL agar bisa di-refresh/copy
    const url = new URL(location.href);
    url.searchParams.set('urut', dir);
    history.replaceState({}, '', url);
  }));
})();
</script>
</div>
