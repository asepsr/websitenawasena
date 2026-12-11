<section class="bradcamX" style="--wave-bg:#f9fafc;">
  <span class="bx-blob a"></span>
  <span class="bx-blob b"></span>
  <span class="bx-dot a"></span>
  <span class="bx-dot b"></span>
  <span class="bx-beam"></span>

  <div class="container text-center">
    <nav class="bx-bc" aria-label="breadcrumb">
      <ol>
        <li><a href="<?= base_url() ?>">Beranda</a></li>
        <li>Tentang Kami</li>
      </ol>
    </nav>
  </div>

  <div class="bx-wave" aria-hidden="true">
    <svg viewBox="0 0 1440 120" preserveAspectRatio="none">
      <path d="M0,80 C240,130 480,20 720,60 C960,100 1200,30 1440,70 L1440,120 L0,120 Z"></path>
    </svg>
  </div>
</section>


<div class="works_area py-5" style="background-color:#f9fafc;">
  <div class="container">

  <!-- Profil (versi rapi & elegan) -->
<div class="row align-items-stretch mb-5">
  <div class="col-lg-5 mb-4 mb-lg-0">
  <div class="aboutX-hero">                 <!-- was: aboutX-hero h-100 -->
    <?php if (!empty($tentangkami['gambar_profil'])): ?>
      <img src="<?= base_url('assets/datakoperasi/tentangkami/' . $tentangkami['gambar_profil']) ?>"
           alt="Profil Koperasi" class="w-100 object-contain">  <!-- was: object-cover -->
    <?php endif; ?>
      <span class="aboutX-dot aboutX-dot-a"></span>
      <span class="aboutX-dot aboutX-dot-b"></span>
    </div>
  </div>

  <div class="col-lg-7">
    <div class="profile-card">
      <div class="profile-head">
        <div class="ph-icon"><i class="fa fa-users"></i></div>
        <div>
          <h3 class="ph-title mb-1">Profil Koperasi</h3>
          <p class="ph-sub mb-0">TentangNawasena Sanggah Bersama</p>
        </div>
      </div>

      <!-- readmore tanpa JS (checkbox hack) -->
      <input type="checkbox" id="readmoreProfil" class="rm-toggle">
      <div class="prose rm-content">
        <?= nl2br(htmlspecialchars($tentangkami['profil'], ENT_QUOTES, 'UTF-8')) ?>
      </div>

      <label for="readmoreProfil" class="rm-button">
        <span class="more"><i class="fa fa-angle-down me-1"></i> Lihat selengkapnya</span>
        <span class="less"><i class="fa fa-angle-up me-1"></i> Tampilkan lebih sedikit</span>
      </label>

    </div>
  </div>
</div>


   <!-- Visi & Misi (baru, serasi dengan profil) -->
<section class="vmSoft mb-5">
  <div class="container">
    <header class="vmHeadSoft text-center mb-3">
      <h2>Visi & Misi</h2>
      <p>Rumusan arah & langkah koperasi</p>
    </header>

    <div class="row g-4">
      <div class="col-md-6">
        <div class="vmBlock">
          <div class="vmLead"><i class="fa fa-eye"></i> Visi</div>
          <div class="vmText vmBullets"><?= nl2br(htmlspecialchars($tentangkami['visi'], ENT_QUOTES, 'UTF-8')) ?></div>
        </div>
      </div>

      <div class="col-md-6">
        <div class="vmBlock">
          <div class="vmLead"><i class="fa fa-bullseye"></i> Misi</div>
          <div class="vmText vmBullets"><?= nl2br(htmlspecialchars($tentangkami['misi'], ENT_QUOTES, 'UTF-8')) ?></div>
        </div>
      </div>
    </div>
  </div>
</section>
  </div>
</div>

