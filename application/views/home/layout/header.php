<!doctype html>
<html class="no-js" lang="zxx">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title><?= $title ?></title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="<?= base_url() ?>assets/datakoperasi/logo_koperasi.png">
    <link rel="stylesheet" href="<?= base_url() ?>assets/home/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= base_url() ?>assets/home/css/owl.carousel.min.css">
    <link rel="stylesheet" href="<?= base_url() ?>assets/home/css/magnific-popup.css">
    <link rel="stylesheet" href="<?= base_url() ?>assets/home/css/font-awesome.min.css">
    <link rel="stylesheet" href="<?= base_url() ?>assets/home/css/themify-icons.css">
    <link rel="stylesheet" href="<?= base_url() ?>assets/home/css/nice-select.css">
    <link rel="stylesheet" href="<?= base_url() ?>assets/home/css/flaticon.css">
    <link rel="stylesheet" href="<?= base_url() ?>assets/home/css/gijgo.css">
    <link rel="stylesheet" href="<?= base_url() ?>assets/home/css/animate.min.css">
    <link rel="stylesheet" href="<?= base_url() ?>assets/home/css/slick.css">
    <link rel="stylesheet" href="<?= base_url() ?>assets/home/css/slicknav.css">
    <link rel="stylesheet" href="<?= base_url() ?>assets/home/css/style.css?v=127">
    <!-- Font — Plus Jakarta Sans (variable 200–800) -->
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
/* Tema */
:root{ --nsb-primary:#028FD4; --nsb-secondary:#85CEEC; --nsb-ink:#0F172A; }

/* opsional: dorong tombol turun/naik 2–4px */
@media (max-width:991.98px){
  .mobile_menu{ transform: translateY(-2px); } /* + turun, - naik */



  /* 1) Hamburger: ukuran tetap & benar-benar center di dalam tombol */
  .mobile_menu .slicknav_btn{
    width:44px; height:44px; padding:0;
    display:flex; align-items:center; justify-content:center;
    border-radius:12px;
    background: rgba(255,255,255,.22);
    border:1px solid rgba(255,255,255,.55);
    box-shadow:0 4px 12px rgba(0,0,0,.10);
    transition: transform .25s ease, background .25s ease, box-shadow .25s ease;
  }
  .mobile_menu .slicknav_btn:hover{ background: rgba(255,255,255,.27); box-shadow:0 6px 14px rgba(0,0,0,.14); }

  .slicknav_menu .slicknav_icon{
    margin:0 !important;
    display:flex; flex-direction:column; align-items:center; justify-content:center;
    gap:5px; height:22px; width:22px;
  }
  .slicknav_icon-bar{
    width:20px; height:2px; margin:0 !important; border-radius:2px;
    background:#fff !important; transform-origin:center;
    transition: transform .25s ease, opacity .2s ease;
  }

  /* 2) Efek saat menu terbuka (class ditambahkan dari JS) */
  body.sv-open .mobile_menu .slicknav_btn{
    transform: rotate(90deg) scale(1.03);
    background: rgba(255,255,255,.30);
  }
  body.sv-open .slicknav_icon-bar:nth-child(1){ transform: translateY(7px) rotate(45deg); }
  body.sv-open .slicknav_icon-bar:nth-child(2){ opacity:0; transform: scaleX(.3); }
  body.sv-open .slicknav_icon-bar:nth-child(3){ transform: translateY(-7px) rotate(-45deg); }

  /* 3) Container menu: elegan + radius bawah + animasi */
  .slicknav_nav{
    position: absolute; right: 12px; top: calc(100% + 10px);
    width: min(88vw, 380px);
    background: rgba(255,255,255,.94);
    backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px);
    border:1px solid rgba(0,0,0,.06);
    border-radius: 12px 12px 16px 16px;           /* radius bawah lebih lembut */
    box-shadow: 0 18px 40px rgba(2,143,212,.18), 0 6px 16px rgba(0,0,0,.10);
    padding: 8px; overflow: hidden;
    opacity: 0; transform: translateY(-6px) scale(.98);
    transition: opacity .22s ease, transform .22s ease;
  }
  /* aksen garis gradient di atas */
  .slicknav_nav::before{
    content:""; position:absolute; left:0; right:0; top:0; height:4px;
    background: linear-gradient(90deg, var(--nsb-primary), var(--nsb-secondary));
  }
  /* tampilkan saat open */
  body.sv-open .slicknav_nav{ opacity:1; transform: translateY(0) scale(1); }

  /* 4) Item & ikon gradient (tetap seperti versi rapih kamu) */
  .slicknav_nav > li{ margin:0; border-radius:10px; overflow:hidden; }
  .slicknav_nav a{
    position:relative; display:block; padding:12px 14px 12px 48px;
    color:var(--nsb-ink); font-weight:600; border:none !important;
    transition: background .18s ease, transform .18s ease;
  }
  .slicknav_nav a:hover{ background: linear-gradient(90deg, rgba(2,143,212,.10), rgba(133,206,236,.12)); transform: translateX(1px); }
  .slicknav_nav li:nth-child(1) > a::before{ content:"\f015"; } /* Home */
  .slicknav_nav li:nth-child(2) > a::before{ content:"\f0a1"; } /* Pengumuman */
  .slicknav_nav li:nth-child(3) > a::before{ content:"\f05a"; } /* Tentang */
  .slicknav_nav li:nth-child(4) > a::before{ content:"\f290"; } /* Produk */
  .slicknav_nav a::before{
    font: normal normal normal 16px/1 FontAwesome;
    position:absolute; left:16px; top:50%; transform:translateY(-50%);
    background: linear-gradient(135deg, var(--nsb-primary), var(--nsb-secondary));
    -webkit-background-clip:text; -webkit-text-fill-color:transparent; color:transparent;
    width:18px; text-align:center;
  }
}
</style>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

</head>

<body>
    <!-- header-start -->
    <header>
    <div class="header-area">
        <div id="sticky-header" class="main-header-area" id="navbarKoperasi">
            <div class="container-fluid">
                <div class="header_bottom_border">
                    <div class="row align-items-center">
                        <div class="col-xl-3 col-lg-2">
                            <div class="logo">
                                <a href="<?= base_url() ?>">
                                    <img src="<?= base_url() ?>assets/home/img/nsblogo.png" width="50%">
                                </a>
                            </div>
                        </div>
                        <div class="col-xl-6 col-lg-7">
                            <div class="main-menu d-none d-lg-block">
                                <nav>
                                    <ul id="navigation">
                                        <li><a href="<?= base_url() ?>">Home</a></li>
                                        <li><a href="<?= base_url() ?>home/produk">Produk</a></li>
                                        <li><a href="<?= base_url() ?>home/pengumuman">Berita & Informasi</a></li>
                                        <li><a href="<?= base_url() ?>home/tentangkami">Tentang Kami</a></li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-3 d-none d-lg-block">
                            <div class="Appointment">
                                <div class="phone_num d-none d-xl-block">
                                    <a href=""> <i class="fa fa-phone"></i> (021) 89088634</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mobile_menu d-block d-lg-none"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

    <!-- header-end -->