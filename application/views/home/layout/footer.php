<!-- footer start -->
<footer class="footerE">
  <!-- wave separator -->
  <div class="footerE-wave" aria-hidden="true">
    <svg viewBox="0 0 1440 90" preserveAspectRatio="none">
      <path d="M0,60 C280,100 480,0 720,40 C960,80 1200,10 1440,50 L1440,0 L0,0 Z"></path>
    </svg>
  </div>

  <!-- dekor bubbles -->
  <span class="fe-blob a"></span>
  <span class="fe-blob b"></span>
  <span class="fe-dot a"></span>
  <span class="fe-dot b"></span>

  <div class="container">
    <div class="row gy-4 align-items-start">
      <!-- Kiri: Brand & tagline -->
      <div class="col-xl-4 col-lg-4 col-md-6 order-1 order-lg-1">
        <div class="fe-block">
          <img src="<?= base_url() ?>assets/home/img/nsblogo2.png" alt="Koperasi Nawasena Sanggah Bersama" class="fe-logo mb-3">
          <p class="fe-text mb-0">
            Koperasi Nawasena Sanggah Bersama — bersama tumbuh, bersama sejahtera.
            Layanan simpan pinjam yang ringkas, jelas, dan aman.
          </p>
        </div>
      </div>

      <!-- Tengah: Lokasi (map) -->
      <div class="col-xl-4 col-lg-4 col-md-12 order-3 order-lg-2">
        <div class="fe-block">
          <h5 class="fe-title">Lokasi Koperasi</h5>
          <div class="fe-mapwrap">
            <div class="map-responsive">
              <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15863.559888303605!2d106.52305455!3d-6.27819385!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e42072c366e5039%3A0x9893e624bb3ff43f!2sKoperasi%20Nawasena%20Sanggah%20Bersama!5e0!3m2!1sen!2sid!4v1758608611108!5m2!1sen!2sid" 
                width="100%" height="100%" style="border:0" allowfullscreen="" loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
            <a class="fe-maplink" target="_blank" rel="noopener"
               href="https://maps.google.com/?q=Koperasi Nawasena Sanggah Bersama">
              Buka di Google Maps →
            </a>
          </div>
        </div>
      </div>

      <!-- Kanan: Kontak (ikon) + Alamat -->
      <div class="col-xl-4 col-lg-4 col-md-6 order-2 order-lg-3">
        <div class="fe-block fe-right">
          <h5 class="fe-title">Kontak & Alamat</h5>

          <div class="fe-social mb-3">
            <a href="tel:02189088634" aria-label="Telepon"><i class="fa fa-phone"></i></a>
            <a href="mailto:info@koperasi.co.id" aria-label="Email"><i class="fa fa-envelope"></i></a>
            <a href="https://maps.google.com/?q=Koperasi Nawasena Sanggah Bersama" target="_blank" rel="noopener" aria-label="Lokasi"><i class="fa fa-map-marker"></i></a>
          </div>

          <address class="fe-addr mb-0">
            Ruko Garden Boulevard,<br>
            Jl. Citra Raya Boulevard No.75 Blok U 51,<br>
            Ciakar, Kec. Panongan, Kab. Tangerang,<br>
            Banten, 15710
          </address>
        </div>
      </div>
    </div>

    <hr class="fe-line">

    <p class="fe-copy mb-0 text-center">
      Copyright &copy;<?= date('Y') ?> All rights reserved | 
      <a href="https://koperasinsb" title="Koperasi NSB" target="_blank" rel="noopener">Koperasi Nawasena Sanggah Bersama</a>
    </p>
  </div>
</footer>
<!--/ footer end  -->

<!-- JS here (biarkan tetap) -->
<script src="<?= base_url() ?>assets/home/js/vendor/modernizr-3.5.0.min.js"></script>
<script src="<?= base_url() ?>assets/home/js/vendor/jquery-1.12.4.min.js"></script>
<script src="<?= base_url() ?>assets/home/js/popper.min.js"></script>
<script src="<?= base_url() ?>assets/home/js/bootstrap.min.js"></script>
<script src="<?= base_url() ?>assets/home/js/owl.carousel.min.js"></script>
<script src="<?= base_url() ?>assets/home/js/isotope.pkgd.min.js"></script>
<script src="<?= base_url() ?>assets/home/js/ajax-form.js"></script>
<script src="<?= base_url() ?>assets/home/js/waypoints.min.js"></script>
<script src="<?= base_url() ?>assets/home/js/jquery.counterup.min.js"></script>
<script src="<?= base_url() ?>assets/home/js/imagesloaded.pkgd.min.js"></script>
<script src="<?= base_url() ?>assets/home/js/scrollIt.js"></script>
<script src="<?= base_url() ?>assets/home/js/jquery.scrollUp.min.js"></script>
<script src="<?= base_url() ?>assets/home/js/wow.min.js"></script>
<script src="<?= base_url() ?>assets/home/js/nice-select.min.js"></script>
<script src="<?= base_url() ?>assets/home/js/jquery.slicknav.min.js"></script>

<script>
  $(function(){
    // Jika sudah pernah init, biarkan. Kalau belum, init sederhana:
    if (!$('#navigation').data('slicknav')) {
      $('#navigation').slicknav({
        appendTo: '.mobile_menu',
        label: '',
        closeOnClick: true
      });
    }
    // Tambah class ke <body> agar CSS animasi aktif
    $('#navigation').on('click', '.slicknav_btn', function(e){ /* guard untuk beberapa tema */ });

    // Gunakan callback bawaan SlickNav
    try {
      $('#navigation').slicknav('open');  // trigger to ensure api exists; then close back
      $('#navigation').slicknav('close');
    } catch(e) { /* ignore */ }

    // Tambah hook open/close yang andal
    // Solusi: amati perubahan class .slicknav_open / .slicknav_collapsed
    $(document).on('click', '.slicknav_btn', function(){
      // tombol di-klik, tunggu DOM update singkat lalu sinkronkan state ke <body>
      setTimeout(function(){
        if ($('.slicknav_menu .slicknav_btn').hasClass('slicknav_open')) {
          $('body').addClass('sv-open');
        } else {
          $('body').removeClass('sv-open');
        }
      }, 0);
    });

    // Tutup saat klik link di menu
    $(document).on('click', '.slicknav_nav a', function(){
      $('body').removeClass('sv-open');
    });
  });
</script>
<script>
document.addEventListener('DOMContentLoaded', function(){
  // 1. Burger toggle visual
  document.addEventListener('click', function(e){
    // cari klik di tombol slicknav (yang diinject)
    if(e.target.closest('.slicknav_btn,[data-mobile-menu-trigger] .slicknav_btn')){
      document.body.classList.toggle('sv-open');
    }
  });

  // 2. Scroll -> solidify header
  const topbar = document.querySelector('.site-topbar-glass');
  function onScroll(){
    if(!topbar) return;
    if(window.scrollY > 12){
      topbar.classList.add('scrolled');
    }else{
      topbar.classList.remove('scrolled');
    }
  }
  onScroll();
  window.addEventListener('scroll', onScroll, {passive:true});
});
</script>

<script src="<?= base_url() ?>assets/home/js/jquery.magnific-popup.min.js"></script>
<script src="<?= base_url() ?>assets/home/js/plugins.js"></script>
<script src="<?= base_url() ?>assets/home/js/gijgo.min.js"></script>
<script src="<?= base_url() ?>assets/home/js/slick.min.js"></script>
<!-- contact js -->
<script src="<?= base_url() ?>assets/home/js/contact.js"></script>
<script src="<?= base_url() ?>assets/home/js/jquery.ajaxchimp.min.js"></script>
<script src="<?= base_url() ?>assets/home/js/jquery.form.js"></script>
<script src="<?= base_url() ?>assets/home/js/jquery.validate.min.js"></script>
<script src="<?= base_url() ?>assets/home/js/mail-script.js"></script>
<script src="<?= base_url() ?>assets/home/js/main.js"></script>
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

</body>
</html>
