<!-- bradcam_area modern (produk) -->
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
        <li>Produk</li>
      </ol>
    </nav>
  </div>

  <!-- wave pemisah -->
  <div class="bp-wave" aria-hidden="true">
    <svg viewBox="0 0 1440 120" preserveAspectRatio="none">
      <path d="M0,80 C240,130 480,20 720,60 C960,100 1200,30 1440,70 L1440,120 L0,120 Z"></path>
    </svg>
  </div>
</section>
<!--/ bradcam_area modern (produk) -->


<!-- ====== PRODUK (Core Business) ====== -->
<section class="produk_area produk_teaser with-bubbles py-5">
  <!-- dekor background -->
  <span class="pt-beam"></span>
  <span class="pt-dot a"></span>
  <span class="pt-dot b"></span>

  <div class="container">
    <!-- heading gradient + subheading -->
    <div class="text-center mb-4">
      <h2 class="fw-bold mb-1">Core Business</h2>
      <p class="text-muted mb-0">Dua pilar usaha: Funding (Simpanan) & Lending (Pembiayaan)</p>
    </div>

    <?php
      // selected dari query string (tetap pakai key 'kategori' agar kompatibel)
      $sel = isset($selected_kategori) ? $selected_kategori : 'all';
      $activeAll      = ($sel === 'all');
      $activeFunding  = ($sel === 'Simpanan');
      $activeLending  = ($sel === 'Pembiayaan');
    ?>
    <div class="d-flex flex-wrap gap-2 justify-content-center mb-4" id="produkChips">
      <!-- Semua -->
      <a class="chip <?= ($activeAll ? 'active':'') ?>"
         href="<?= base_url('home/produk?kategori=all') ?>"
         data-filter="all">Semua</a>

      <!-- Funding -> Simpanan -->
      <a class="chip <?= ($activeFunding ? 'active':'') ?>"
         href="<?= base_url('home/produk?kategori=Simpanan') ?>"
         data-filter="Simpanan">Funding</a>

      <!-- Lending -> Pembiayaan -->
      <a class="chip <?= ($activeLending ? 'active':'') ?>"
         href="<?= base_url('home/produk?kategori=Pembiayaan') ?>"
         data-filter="Pembiayaan">Lending</a>
    </div>

   <?php
  // Pecah data
  $funding  = array_values(array_filter($produk, fn($x) => ($x['kategori'] ?? '') === 'Simpanan'));
  $lending  = array_values(array_filter($produk, fn($x) => ($x['kategori'] ?? '') === 'Pembiayaan'));
?>

<!-- ===== Funding (Simpanan) ===== -->
<div class="produk-section" id="sectionFunding" data-section="Simpanan">
  <h3 class="produk-section-title"><i class="fa fa-university me-2"></i>Funding (Simpanan)</h3>
  <div class="row g-4">
    <?php foreach ($funding as $pd): ?>
      <?php
        $plain   = strip_tags($pd['deskripsi'] ?? '');
        $excerpt = mb_strimwidth($plain, 0, 120, '…', 'UTF-8');
      ?>
      <div class="col-12 col-md-6 col-lg-4" data-kategori="Simpanan">
        <a href="<?= base_url('home/produk_detail/'.$pd['id']) ?>"
           class="produk-card teaser h-100 d-block text-decoration-none">
          <div class="produk-icon"><i class="fa fa-university"></i></div>
          <h4 class="produk-title text-center"><?= htmlspecialchars($pd['nama']) ?></h4>
          <p class="produk-desc text-center"><?= htmlspecialchars($excerpt) ?></p>
          <span class="produk-btn d-inline-flex justify-content-center">Cek Detail →</span>
          <div class="teaser-illus"><i class="fa fa-university"></i></div>
        </a>
      </div>
    <?php endforeach; ?>

    <?php if (empty($funding)): ?>
      <div class="col-12"><div class="alert alert-info border-0 shadow-sm">Belum ada produk Funding.</div></div>
    <?php endif; ?>
  </div>
</div>

<!-- ===== Lending (Pembiayaan) ===== -->
<div class="produk-section mt-4" id="sectionLending" data-section="Pembiayaan">
  <h3 class="produk-section-title"><i class="fa fa-credit-card me-2"></i>Lending (Pembiayaan)</h3>
  <div class="row g-4">
    <?php foreach ($lending as $pd): ?>
      <?php
        $plain   = strip_tags($pd['deskripsi'] ?? '');
        $excerpt = mb_strimwidth($plain, 0, 120, '…', 'UTF-8');
      ?>
      <div class="col-12 col-md-6 col-lg-4" data-kategori="Pembiayaan">
        <a href="<?= base_url('home/produk_detail/'.$pd['id']) ?>"
           class="produk-card teaser h-100 d-block text-decoration-none">
          <div class="produk-icon"><i class="fa fa-credit-card"></i></div>
          <h4 class="produk-title text-center"><?= htmlspecialchars($pd['nama']) ?></h4>
          <p class="produk-desc text-center"><?= htmlspecialchars($excerpt) ?></p>
          <span class="produk-btn d-inline-flex justify-content-center">Cek Detail →</span>
          <div class="teaser-illus"><i class="fa fa-credit-card"></i></div>
        </a>
      </div>
    <?php endforeach; ?>

    <?php if (empty($lending)): ?>
      <div class="col-12"><div class="alert alert-info border-0 shadow-sm">Belum ada produk Lending.</div></div>
    <?php endif; ?>
  </div>
</div>

</section>
<script>
document.addEventListener('DOMContentLoaded', function(){
  const chips = Array.from(document.querySelectorAll('#produkChips .chip'));
  const sections = {
    'Simpanan': document.getElementById('sectionFunding'),
    'Pembiayaan': document.getElementById('sectionLending')
  };
  const activeClass = 'active';

  function applyFilter(filter){
    chips.forEach(c => c.classList.toggle(activeClass, c.dataset.filter === filter));

    if (filter === 'all') {
      sections['Simpanan'].style.display = '';
      sections['Pembiayaan'].style.display = '';
    } else if (sections[filter]) {
      sections['Simpanan'].style.display = (filter === 'Simpanan') ? '' : 'none';
      sections['Pembiayaan'].style.display = (filter === 'Pembiayaan') ? '' : 'none';
    }
  }

  function getFilterFromURL(){
    const q = new URLSearchParams(location.search).get('kategori');
    return (q === 'Simpanan' || q === 'Pembiayaan' || q === 'all') ? q : 'all';
  }

  // init
  applyFilter(getFilterFromURL());

  // click chips (no reload)
  chips.forEach(ch => ch.addEventListener('click', function(e){
    if (e.metaKey || e.ctrlKey || e.shiftKey) return;
    e.preventDefault();
    const f = this.dataset.filter;
    applyFilter(f);
    const url = new URL(location.href);
    url.searchParams.set('kategori', f);
    history.pushState({kategori:f}, '', url.toString());
  }));

  // back/forward
  window.addEventListener('popstate', () => applyFilter(getFilterFromURL()));
});


document.addEventListener('DOMContentLoaded', function(){
  /* Page enter */
  document.body.classList.add('page-enter');
  requestAnimationFrame(() => document.body.classList.add('page-enter-ready'));

  /* Tag elemen untuk fade */
  function tagReveals(){
    // Title/sub/chip
    const title = document.querySelector('.bp-title');
    const sub   = document.querySelector('.bp-sub');
    const bc    = document.querySelector('.bp-bc');
    const chips = document.getElementById('produkChips');

    [title, sub, bc, chips].forEach((el, i) => {
      if(!el) return;
      el.classList.add('fade-reveal');
      if (el===title) el.classList.add('reveal-title');
      if (el===sub)   el.classList.add('reveal-sub');
      if (el===chips) el.classList.add('reveal-chip');
    });

    // Section headings
    document.querySelectorAll('.produk-section-title').forEach(el => el.classList.add('fade-reveal'));

    // Cards
    document.querySelectorAll('#sectionFunding .produk-card.teaser, #sectionLending .produk-card.teaser')
      .forEach(el => el.classList.add('reveal-card','fade-reveal'));
  }
  tagReveals();

  /* Stagger cards */
  function setStagger(containerSel){
    const cards = document.querySelectorAll(containerSel + ' .produk-card.teaser.reveal-card');
    cards.forEach((card, i) => card.style.setProperty('--card-delay', (i * 140) + 'ms'));
  }
  setStagger('#sectionFunding');
  setStagger('#sectionLending');

  /* Intersection reveal */
  const io = new IntersectionObserver((entries)=>{
    entries.forEach(entry=>{
      if(entry.isIntersecting){
        entry.target.classList.add('is-visible');
        io.unobserve(entry.target);
      }
    });
  }, { threshold: 0.12, rootMargin: '0px 0px -8% 0px' });

  document.querySelectorAll('.fade-reveal').forEach(el => io.observe(el));

  /* Re-arm ketika user ganti chip (tanpa reload) */
  function rearmSection(sectionSel){
    const sec = document.querySelector(sectionSel);
    if(!sec || sec.style.display === 'none') return;
    sec.querySelectorAll('.fade-reveal:not(.is-visible)').forEach(el => io.observe(el));
    if (sectionSel.includes('Funding')) setStagger('#sectionFunding');
    if (sectionSel.includes('Lending')) setStagger('#sectionLending');
  }

  document.querySelectorAll('#produkChips .chip').forEach(ch => {
    ch.addEventListener('click', (e)=>{
      if (e.metaKey || e.ctrlKey || e.shiftKey) return;
      setTimeout(()=>{
        rearmSection('#sectionFunding');
        rearmSection('#sectionLending');
      }, 30);
    });
  });

  window.addEventListener('popstate', ()=>{
    rearmSection('#sectionFunding');
    rearmSection('#sectionLending');
  });
});
</script>
