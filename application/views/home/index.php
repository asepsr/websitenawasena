   <!-- bradcam_area (Home Hero) -->
<section class="bradcamX homeHero heroPro"
  style="
    --wave-bg:#ffffff;
    background:
      linear-gradient(135deg, rgba(0,123,255,.72), rgba(0,200,150,.72)),
      url('<?= base_url("assets/home/img/KoperasiDepan.jpeg") ?>') center/cover no-repeat;
  ">
  <!-- dekor lembut -->
  <span class="hp-blob a" aria-hidden="true"></span>
  <span class="hp-blob b" aria-hidden="true"></span>
  <span class="hp-dot a"  aria-hidden="true"></span>
  <span class="hp-dot b"  aria-hidden="true"></span>
  <span class="hp-beam"   aria-hidden="true"></span>

  <div class="container">
    <div class="row justify-content-center text-center">
      <div class="col-xl-10">
        <!-- chip -->
        <!-- Fallback SEO/aksesibilitas -->
        <span class="sr-only">Nawasena Sanggah Bersama</span>

        <!-- Wordmark -->
      <!-- Wordmark -->
      <img class="hero-wordmark"
          src="<?= base_url('assets/home/img/nsb-wordmark.png') ?>"
          alt="Nawasena Sanggah Bersama"
          loading="eager" decoding="async">
        <!-- judul & sub tanpa glass -->
        <h1 class="bx-title hp-title">Nawasena Sanggah Bersama</h1>
        <p class="bx-sub hp-sub mb-3"></p>

        <!-- CTA -->
        <div class="header-cta hp-cta">
          <a href="tel:02189088634" class="cta-circle" aria-label="Telepon"><i class="fa fa-phone"></i></a>
          <a href="mailto:nawasenasanggahbersama19@gmail.com" class="cta-circle" aria-label="Email"><i class="fa fa-envelope"></i></a>
          <a href="https://maps.google.com/?q=Koperasi Nawasena Sanggah Bersama" target="_blank" rel="noopener" class="cta-circle" aria-label="Lokasi"><i class="fa fa-map-marker"></i></a>
        </div>
      </div>
    </div>
  </div>

  <!-- wave berlapis -->
  <div class="hp-wave" aria-hidden="true">
    <svg viewBox="0 0 1440 120" preserveAspectRatio="none">
      <path class="w1" d="M0,80 C240,130 480,20 720,60 C960,100 1200,30 1440,70 L1440,120 L0,120 Z"></path>
      <path class="w2" d="M0,92 C220,132 520,40 760,66 C980,88 1200,42 1440,74 L1440,120 L0,120 Z"></path>
    </svg>
  </div>

  <!-- ribbon info (mengisi area kosong di bawah wave) -->
  
</section>
<!--/ bradcam_area -->


<!-- Legalitas (plain) -->
<section class="legalitas_area legalX-plain">
  <div class="container position-relative">
    <div class="legal-head text-center">
      <h2 class="mb-1">KOPERASI PRIMER NASIONAL</h2>
      <p>Legalitas lengkap dan jelas</p>
    </div>

    <div class="row justify-content-center">
      <div class="col-12 col-md-6 col-lg-3 ">
        <ul class="legal-list">
          <li class="legal-item">
            <div class="legal-icon"><i class="fa fa-certificate"></i></div>
            <div class="legal-body">
              <h6>Nomor Badan Hukum</h6>
              <span class="value">AHU-0003092.AH.01.39.TAHUN 2025.</span>
            </div>
          </li>
        </ul>
      </div>

      <div class="col-12 col-md-6 col-lg-3">
        <ul class="legal-list">
          <li class="legal-item">
            <div class="legal-icon"><i class="fa fa-briefcase"></i></div>
            <div class="legal-body">
              <h6>Nomor Induk Berusaha (NIB)</h6>
              <span class="value">1255000312343</span>
            </div>
          </li>
        </ul>
      </div>

      <div class="col-12 col-md-6 col-lg-3">
        <ul class="legal-list">
          <li class="legal-item">
            <div class="legal-icon"><i class="fa fa-id-card-o"></i></div>
            <div class="legal-body">
              <h6>Nomor Induk Koperasi (NIK)</h6>
              <span class="value">3603018001109</span>
            </div>
          </li>
        </ul>
      </div>

      <div class="col-12 col-md-6 col-lg-3">
        <ul class="legal-list">
          <li class="legal-item">
            <div class="legal-icon"><i class="fa fa-file-text-o"></i></div>
            <div class="legal-body">
              <h6>NPWP Koperasi</h6>
              <span class="value">0419 1018 7845 2 000</span>
            </div>
          </li>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- legalitas_area end -->

  <!-- about_area_start (sinkron dengan Company Profile) -->
<!-- About (Lite) -->
<section class="about_area aboutX aboutX--lite py-5">
  <div class="container">
    <div class="row align-items-center gx-5">
      <!-- Teks -->
      <div class="col-lg-6">
        <header class="aboutX-head mb-3">
          <span class="aboutX-chip">
            <i class="fa fa-sitemap"></i> Koperasi Nawasena Sanggah Bersama
          </span>
          <p class="aboutX-sub mb-0">
            Koperasi konsumen yang berfokus pada layanan <b>Funding</b> (simpanan) dan <b>Lending</b> (pembiayaan) untuk anggota dan UMKM—proses mudah, biaya transparan.
          </p>
        </header>

        <!-- 3 poin kunci saja -->
        <ul class="aboutX-list aboutX-list--compact">
          <li>
            <i class="fa fa-university"></i>
            <div>
              <strong>Funding Mudah</strong>
              <span>Tabungan mulai Rp20.000, buku tabungan, jemput setoran.</span>
            </div>
          </li>
          <li>
            <i class="fa fa-handshake-o"></i>
            <div>
              <strong>Lending Terjangkau</strong>
              <span>Payroll/SI & kelompok mikro dengan tenor fleksibel.</span>
            </div>
          </li>
          <li>
            <i class="fa fa-shield"></i>
            <div>
              <strong>Legal & Transparan</strong>
              <span>Legalitas lengkap, informasi biaya jelas di tiap produk.</span>
            </div>
          </li>
        </ul>

        <!-- CTA -->
        <div class="d-flex flex-wrap gap-2 mt-3">
          <a href="<?= base_url('home/tentangkami') ?>" class="aboutX-btn">Hubungi Kami !</a>
        </div>
      </div>

      <!-- Gambar -->
      <div class="col-lg-6">
        <figure class="aboutX-hero aboutX-hero--right">
          <img src="<?= base_url() ?>assets/home/img/about/about.png" alt="Tentang Koperasi">
          <span class="aboutX-badge"><i class="fa fa-shield"></i> Aman & Transparan</span>
          <span class="aboutX-dot aboutX-dot-a"></span>
          <span class="aboutX-dot aboutX-dot-b"></span>
        </figure>

        <!-- Stats ringkas -->
        <div class="about_stats mt-3">
          <div class="stat"><i class="fa fa-user-circle"></i><div><b>800+</b><span>Anggota</span></div></div>
          <div class="stat"><i class="fa fa-briefcase"></i><div><b>17</b><span>Karyawan</span></div></div>
          <div class="stat"><i class="fa fa-sitemap"></i><div><b>3</b><span>Bidang Usaha</span></div></div>
        </div>
      </div>
    </div>
  </div>
</section>




    <!-- Core Business (Funding & Lending) -->
<section class="produk_teaser">
  <div class="container">
    <div class="text-center mb-4">
      <h2 class="fw-bold mb-1">Produk & Layanan</h2>
      <p class="text-muted">Dua pilar usaha utama Koperasi Nawasena Sanggah Bersama</p>
    </div>

    <div class="row g-4 justify-content-center">
      <!-- Funding (map ke: Simpanan) -->
      <div class="col-12 col-md-6 col-lg-5">
        <a href="<?= base_url('home/produk?kategori=Simpanan') ?>" class="produk-card teaser h-100 d-block text-decoration-none">
          <div class="produk-icon"><i class="fa fa-university"></i></div>
          <h4 class="produk-title text-center">Funding</h4>
          <p class="produk-desc text-center">
            Penghimpunan dana anggota: simpanan pokok, wajib, sukarela, hingga berjangka.
          </p>
          <span class="produk-btn d-inline-flex justify-content-center">Lihat Produk Funding →</span>
          <div class="teaser-illus"><i class="fa fa-university"></i></div>
        </a>
      </div>

      <!-- Lending (map ke: Pembiayaan) -->
      <div class="col-12 col-md-6 col-lg-5">
        <a href="<?= base_url('home/produk?kategori=Pembiayaan') ?>" class="produk-card teaser h-100 d-block text-decoration-none">
          <div class="produk-icon"><i class="fa fa-credit-card"></i></div>
          <h4 class="produk-title text-center">Lending</h4>
          <p class="produk-desc text-center">
            Penyaluran dana untuk anggota/UKM: pinjaman karyawan, mikro/UMKM, dan konsumtif.
          </p>
          <span class="produk-btn d-inline-flex justify-content-center">Lihat Produk Lending →</span>
          <div class="teaser-illus"><i class="fa fa-money"></i></div>
        </a>
      </div>
    </div>
  </div>
</section>

   <!-- works area -->
<section class="works_area steps">
  <div class="container">
    <!-- Judul -->
    <div class="row">
      <div class="col-lg-12">
        <div class="section_title text-center">
          <h3 class="wow fadeInUp" data-wow-duration="1s" data-wow-delay=".2s">
            Tahap Pengajuan Pinjaman
          </h3>
          <p class="wow fadeInUp text-muted" data-wow-duration="1s" data-wow-delay=".3s">
            Kami menyediakan proses pengajuan pinjaman secara online, mudah dan cepat
          </p>
        </div>
      </div>
    </div>

    <!-- Cards -->
    <div class="row g-4 steps-timeline">
      <!-- 01: KYC -->
<div class="col-md-6 col-lg-4">
  <article class="work_card step-card wow fadeInUp" data-wow-delay=".2s">
    <div class="step-badge"><i class="fa fa-user"></i></div>
    <div class="step-index">01</div>
    <h5 class="mt-3">Mendaftar Member Terverifikasi</h5>
    <p class="text-muted mb-0">Anda mendaftar lalu memverifikasi profil anda dengan melakukan KYC.</p>

    <!-- ikon kecil di dalam card -->
    <ul class="step-bullets mt-3">
       <li><i class="fa fa-shield"></i><span>Validasi Data</span></li>
    </ul>

    <!-- watermark pojok -->
    <div class="step-illus"><i class="fa fa-id-card-o"></i></div>
  </article>
</div>

<!-- 02: Ajukan -->
<div class="col-md-6 col-lg-4">
  <article class="work_card step-card wow fadeInUp" data-wow-delay=".3s">
    <div class="step-badge"><i class="fa fa-pencil-square-o"></i></div>
    <div class="step-index">02</div>
    <h5 class="mt-3">Mengajukan Pinjaman</h5>
    <p class="text-muted mb-0">Setelah menjadi member terverifikasi anda dapat mengajukan pinjaman melalui dashboard dengan data yang jelas dan valid.</p>

    <ul class="step-bullets mt-3">
      <li><i class="fa fa-refresh"></i><span>Proses</span></li>
    </ul>

    <div class="step-illus"><i class="fa fa-file-text-o"></i></div>
  </article>
</div>

<!-- 03: Cair -->
    <div class="col-md-6 col-lg-4">
    <article class="work_card step-card wow fadeInUp" data-wow-delay=".4s">
        <div class="step-badge"><i class="fa fa-money"></i></div>
        <div class="step-index">03</div>
        <h5 class="mt-3">Mendapatkan Pinjaman</h5>
        <p class="text-muted mb-0">Setelah pengajuan berhasil diverifikasi, anda bisa datang ke koperasi untuk mencairkan pinjaman sesuai kesepakatan.</p>
        <ul class="step-bullets mt-3">
        <li><i class="fa fa-money"></i><span>Cair Dana</span></li>
        </ul>
        <div class="step-illus"><i class="fa fa-money"></i></div>
    </article>
    </div>
    </div>
  </div>
</section>
<!-- /works area -->
    <!-- Mitra Kami -->
<!-- Mitra Kami (dengan Tab) -->
<section class="partner_area partnerX ">
  <span class="px-beam"></span>
  <span class="px-dot a"></span>
  <span class="px-dot b"></span>

  <div class="container">
    <!-- Judul -->
    <div class="row">
      <div class="col-lg-12 text-center mb-4">
        <h3 class="section_title mb-1">Mitra Kami</h3>
        <p class="partner-sub">Bank, pendanaan, dan penyaluran yang bekerja sama dengan NSB</p>
      </div>
    </div>

    <!-- Tabs -->
    <!-- Chip bar -->
      <div id="mitraChipBar" class="d-flex flex-wrap gap-2 justify-content-center mb-4">
        <a href="<?= current_url() ?>#bank"       class="chip active" data-tab="bank">
          <i class="fa fa-bank"></i> Bank
        </a>
        <a href="<?= current_url() ?>#pendanaan"  class="chip" data-tab="pendanaan">
          <i class="fa fa-money"></i> Pendanaan
        </a>
        <a href="<?= current_url() ?>#penyaluran" class="chip" data-tab="penyaluran">
          <i class="fa fa-handshake-o"></i> Penyaluran
        </a>
      </div>

      <!-- Pane: BANK (logo grid seperti sebelumnya) -->
      <div id="mitra-bank" class="mitra-pane active">
        <div class="row justify-content-center text-center">
          <div class="col-6 col-md-4 col-lg-2 mb-4">
            <div class="partner_logo shadow-sm">
              <img src="<?= base_url() ?>assets/home/img/mitra/ocbc.png" alt="OCBC" class="img-fluid">
            </div>
          </div>
          <div class="col-6 col-md-4 col-lg-2 mb-4">
            <div class="partner_logo shadow-sm">
              <img src="<?= base_url() ?>assets/home/img/mitra/bni.png" alt="BNI" class="img-fluid">
            </div>
          </div>
          <div class="col-6 col-md-4 col-lg-2 mb-4">
            <div class="partner_logo shadow-sm">
              <img src="<?= base_url() ?>assets/home/img/mitra/bri.png" alt="BRI" class="img-fluid">
            </div>
          </div>
          <div class="col-6 col-md-4 col-lg-2 mb-4">
            <div class="partner_logo shadow-sm">
              <img src="<?= base_url() ?>assets/home/img/mitra/bca.png" alt="BCA" class="img-fluid">
            </div>
          </div>
          <div class="col-6 col-md-4 col-lg-2 mb-4">
            <div class="partner_logo shadow-sm">
              <img src="<?= base_url() ?>assets/home/img/mitra/permata.png" alt="Permata Bank" class="img-fluid">
            </div>
          </div>
          <div class="col-6 col-md-4 col-lg-2 mb-4">
            <div class="partner_logo shadow-sm">
              <img src="<?= base_url() ?>assets/home/img/mitra/mekar.png" alt="Mekar" class="img-fluid">
            </div>
          </div>
        </div>
      </div>

      <!-- Pane: PENDANAAN (logo + nama di bawahnya) -->
          <div id="mitra-pendanaan" class="mitra-pane">
            <div class="row justify-content-center">
              <div class="col-lg-10">
                <div class="mitra-cards">
                  <!-- contoh 2 pendanaan dari PDF -->
                  <div class="mitra-card">
                    <img class="logo" src="<?= base_url('assets/home/img/mitra/mekar.png') ?>" alt="PT Mekar Investama Teknologi">
                    <div class="name">PT Mekar Investama Teknologi</div>
                  </div>
                  <div class="mitra-card">
                    <img class="logo logo-damar"
                        src="<?= base_url('assets/home/img/mitra/dnl.png') ?>"
                        alt="PT Damar Nirwana Laba">
                    <div class="name">PT Damar Nirwana Laba</div>
                  </div>

                  <!-- kalau belum punya logo: bisa pakai placeholder -->
                  <!-- <div class="mitra-card"><img class="logo" src="<?= base_url('assets/home/img/mitra/placeholder.png') ?>" alt=""><div class="name">Nama Mitra</div></div> -->
                </div>
              </div>
            </div>
          </div>

          <!-- Pane: PENYALURAN (teks + ikon; rapi, responsif) -->
          <div id="mitra-penyaluran" class="mitra-pane">
            <div class="row justify-content-center">
              <div class="col-lg-10">
                <div class="mitra-list-wrap">
                  <ul class="mitra-ul">
                    <li class="mitra-li"><span class="dot"><i class="fa fa-circle"></i></span><span class="txt">PT Chingluh Indonesia</span></li>
                    <li class="mitra-li"><span class="dot"><i class="fa fa-circle"></i></span><span class="txt">PT Dahseng</span></li>

                    <li class="mitra-li"><span class="dot"><i class="fa fa-circle"></i></span><span class="txt">PT Eagle Nice Indonesia</span></li>
                    <li class="mitra-li"><span class="dot"><i class="fa fa-circle"></i></span><span class="txt">PT Power Steel</span></li>

                    <li class="mitra-li"><span class="dot"><i class="fa fa-circle"></i></span><span class="txt">PT Karinda Kharisma</span></li>
                    <li class="mitra-li"><span class="dot"><i class="fa fa-circle"></i></span><span class="txt">PT Nikomas Gemilang</span></li>

                    <li class="mitra-li"><span class="dot"><i class="fa fa-circle"></i></span><span class="txt">PT Utama Berkah Mukti</span></li>
                    <li class="mitra-li"><span class="dot"><i class="fa fa-circle"></i></span><span class="txt">PT Adis Dimension Footwear</span></li>

                    <li class="mitra-li"><span class="dot"><i class="fa fa-circle"></i></span><span class="txt">PT Baiksan Indonesia</span></li>
                    <li class="mitra-li"><span class="dot"><i class="fa fa-circle"></i></span><span class="txt">PT Jiss Indonesia Sejahtera</span></li>

                    <li class="mitra-li"><span class="dot"><i class="fa fa-circle"></i></span><span class="txt">PT Gyokai Indonesia</span></li>
                    <li class="mitra-li"><span class="dot"><i class="fa fa-circle"></i></span><span class="txt">PT Syang Fung Tian</span></li>

                    <li class="mitra-li"><span class="dot"><i class="fa fa-circle"></i></span><span class="txt">PT Victoria Chingluh Indonesia</span></li>
                    <li class="mitra-li"><span class="dot"><i class="fa fa-circle"></i></span><span class="txt">PT Vinton Multikarya Harmoni</span></li>
                  </ul>
                </div>
              </div>
            </div>
          </div>

      </div>
    </div>
  </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
  if (!window.ApexCharts) return console.error("ApexCharts belum dimuat.");

  // Data sesuai company profile (dalam miliar)
  const months = ['Maret', 'April', 'Mei', 'Juni'];
  const sales = [10, 12, 16, 20]; // miliar
  const lastUpdated = '25 Juni 2025';

  const options = {
    chart: {
      type: 'bar',
      height: 360,
      toolbar: { show: false },
      animations: { enabled: true, easing: 'easeinout', speed: 800 }
    },
    series: [
      { name: 'Penjualan', data: sales }
    ],
    xaxis: {
      categories: months,
      labels: { style: { colors: '#5f6f82' } }
    },
    yaxis: {
      min: 0,
      labels: {
        formatter: (v) => v + ' M',
        style: { colors: '#5f6f82' }
      }
    },
    plotOptions: {
      bar: {
        columnWidth: '45%',
        borderRadius: 8
      }
    },
    dataLabels: { enabled: false },
    stroke: { show: false },
    grid: { borderColor: 'rgba(0,0,0,.06)' },
    colors: ['#018cd3'], // single series (selaras nuansa hero)
    tooltip: {
      y: {
        formatter: (v) => `Rp ${v.toLocaleString('id-ID')} Miliar`
      }
    },
    legend: { show: false }
  };

  const chart = new ApexCharts(document.querySelector("#simpleSalesChart"), options);
  chart.render();

  // Note "Terakhir diperbarui"
  const updatedEl = document.getElementById('salesLastUpdated');
  if (updatedEl) updatedEl.textContent = `Terakhir diperbarui: ${lastUpdated}`;
});


document.addEventListener('DOMContentLoaded', function(){
  const chips = Array.from(document.querySelectorAll('#mitraChipBar .chip'));
  const panes = {
    bank:       document.getElementById('mitra-bank'),
    pendanaan:  document.getElementById('mitra-pendanaan'),
    penyaluran: document.getElementById('mitra-penyaluran')
  };
  function show(tab){
    chips.forEach(c => c.classList.toggle('active', c.dataset.tab === tab));
    Object.keys(panes).forEach(k => panes[k].classList.toggle('active', k === tab));
  }
  const init = (location.hash || '#bank').replace('#','');
  show(['bank','pendanaan','penyaluran'].includes(init) ? init : 'bank');

  chips.forEach(ch => {
    const handler = (e)=>{
      if (e.metaKey || e.ctrlKey || e.shiftKey) return;
      e.preventDefault();
      const tab = ch.dataset.tab;
      show(tab);
      history.replaceState(null,'','#'+tab);
    };
    ch.addEventListener('click', handler, {passive:false});
    ch.addEventListener('touchstart', handler, {passive:false}); // ekstra aman di mobile
  });
});
</script>



