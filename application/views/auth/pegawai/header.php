<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?= $title ?></title>
    <meta name="description" content="Sufee Admin - HTML5 Admin Template">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="<?= base_url() ?>assets/datakoperasi/logo_koperasi.png">
    <link rel="apple-touch-icon" href="apple-icon.png">
    <link rel="shortcut icon" href="favicon.ico">


    <link rel="stylesheet" href="<?= base_url() ?>assets/dashboard/vendors/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= base_url() ?>assets/dashboard/vendors/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="<?= base_url() ?>assets/dashboard/vendors/themify-icons/css/themify-icons.css">
    <link rel="stylesheet" href="<?= base_url() ?>assets/dashboard/vendors/flag-icon-css/css/flag-icon.min.css">
    <link rel="stylesheet" href="<?= base_url() ?>assets/dashboard/vendors/selectFX/css/cs-skin-elastic.css">

    <link rel="stylesheet" href="<?= base_url() ?>assets/dashboard/assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">

    <link href='https://fonts.googleapis.com/css?family=Open+Sans:400,600,700,800' rel='stylesheet' type='text/css'>
    <style>
    :root{
        --brand1:#007bff;   /* biru NSB */
        --brand2:#00c896;   /* toska NSB */
        --ink:#0f2235;
    }

    /* ===== Latar gradient + dekor ===== */
    body.nsb-login {
        min-height: 100vh;
        background:
        radial-gradient(1200px 420px at -15% -10%, rgba(0,123,255,.14), transparent 60%),
        radial-gradient(900px 380px at 115% 110%, rgba(0,200,150,.16), transparent 60%),
        linear-gradient(135deg, rgba(0,123,255,.80), rgba(0,200,150,.80)),
        url('<?= base_url("assets/home/img/KoperasiDepan.jpeg") ?>') center/cover no-repeat fixed;
    }

    /* ===== Kartu (glass white) ===== */
    .nsb-card{
        background:#ffffff;
        border:1px solid rgba(0,0,0,.06);
        border-radius:20px;
        box-shadow:0 28px 80px rgba(13,71,161,.18);
        padding:28px 24px 22px;
    }
    .nsb-logo{ width:84px; height:84px; object-fit:contain; }
    .nsb-title{
        font-weight:500; color:var(--ink); letter-spacing:.3px;
        margin:10px 0 2px; font-size: clamp(18px, 2.2vw, 22px);
    }
    .nsb-sub{ color:#5f6f82; font-size:13.5px; margin:0; }

    /* input & icon */
    .form-control{
        border-radius:14px; padding:.7rem .9rem; border:1px solid rgba(0,0,0,.12);
    }
    .form-control:focus{
        border-color: transparent; box-shadow:0 0 0 3px rgba(0,123,255,.18);
    }
    .input-group-text{
        border-radius:14px 0 0 14px; border:1px solid rgba(0,0,0,.12); background:#f7f9fc; color:#5f6f82;
    }
    .input-group .form-control{ border-left:0; }

    /* tombol utama (gradient) */
    .btn-nsb{
        background:linear-gradient(135deg,var(--brand1),var(--brand2));
        border:0; color:#fff; border-radius:14px; font-weight:700; letter-spacing:.2px;
        box-shadow:0 14px 26px rgba(13,71,161,.25);
        padding:.8rem 1rem;
    }
    .btn-nsb:hover{ filter:brightness(1.05); transform:translateY(-1px); }

    /* link kecil */
    .nsb-links a{ color:var(--brand1); text-decoration:none; }
    .nsb-links a:hover{ text-decoration:underline; }

    /* status/flash */
    .nsb-alert{
        border-radius:14px; padding:.65rem .9rem; font-size:.92rem;
        background:#fff7f7; color:#b42318; border:1px solid #ffd8d3;
    }

    /* kecilkan kartu di HP */
    @media (max-width:575.98px){
        .nsb-card{ padding:22px 18px; border-radius:16px; }
        .nsb-logo{ width:72px; height:72px; }
    }

    /* sembunyikan label stokcoding kalau mau */
    .stokcoding-credit{ opacity:.65; }
    /* Gunakan font dasar yang lebih modern untuk isi */
    body, .form-control, .btn { font-family: "Plus Jakarta Sans", system-ui, -apple-system, Segoe UI, Roboto, "Open Sans", sans-serif; }

    /* Logo lebih besar */
    .nsb-logo{
    width: 136px; height: 200px; object-fit: contain;
    }
    @media (min-width: 992px){
    .nsb-logo{ width: 136px; height: 136px; }
    }

    /* Heading elegan + gradient seperti tema */
    .nsb-heading{
    font-family: "Poppins", sans-serif;
    font-weight: 800;
    line-height: 1.12;
    letter-spacing: .3px;
    margin: 6px 0 2px;
    }
    .nsb-heading--main{ font-size: clamp(22px, 2.4vw, 28px); }
    .nsb-heading--brand{ font-size: clamp(20px, 2.2vw, 24px); }

    /* Teks judul pakai gradient biru→toska */
    .gradient-text{
    background: linear-gradient(135deg, var(--brand1), var(--brand2));
    -webkit-background-clip: text; background-clip: text; color: transparent;
    }

    /* Aksen garis halus di bawah judul (opsional) */
    .nsb-underline{
    width: 86px; height: 4px; border-radius: 999px; margin: 8px auto 2px;
    background: linear-gradient(90deg, var(--brand1), var(--brand2));
    opacity: .85;
    }
/* ====== HEADER LOGIN: logo & heading lebih menonjol ====== */
.nsb-card { 
  padding-top: 18px !important;   /* sempitkan padding atas kartu */
}

.nsb-head {   
                /* bungkus header supaya mudah diatur */
  margin-bottom: 10px !important;  /* rapikan jarak bawah header */
}

/* Logo – besarkan, paksa override, dan sedikit zoom untuk PNG yg banyak whitespace */
.nsb-logo{
  width: 180px !important;        /* besarkan logo */
  height: auto !important;
  display: block;
  margin: 10px auto 2px;           /* rapikan jarak atas-bawah */
  transform: scale(1.18);         /* “zoom” isi logo */
  transform-origin: center;
  filter: drop-shadow(0 6px 16px rgba(13,71,161,.16));
  margin-bottom: 30px;
}

/* Judul – lebih padat & naik */
.nsb-heading{
  margin: 4px 0 0 !important;     /* kecilkan margin, naikkan judul */
  line-height: 1.12;
}
.nsb-heading--main{ font-size: clamp(24px, 2.6vw, 30px); }
.nsb-heading--brand{ font-size: clamp(21px, 2.4vw, 26px); }

/* Garis aksen – sedikit dinaikkan */
.nsb-underline{
  width: 200px; height: 3px; border-radius: 999px;
  margin: 6px auto 4px !important;
  background: linear-gradient(90deg, var(--brand1), var(--brand2));
  transform: translateY(-2px);    /* naikkan garis */
}

@media (min-width: 992px){
  .nsb-logo{ width: 200px !important; transform: scale(1.2); }
}

/* Jika masih “bandel” kecil karena ada style global img, paksa override ini juga */
.nsb-card img.nsb-logo {
  max-width: none !important;     /* jangan dibatasi 100% oleh style global */
}

    </style>

    <script>
        function passwordShowUnshow() {
            var x = document.getElementById("password");
            if (x.type === "password") {
                x.type = "text";
            } else {
                x.type = "password";
            }
        }
        
    </script>


</head>

<body class="nsb-login">

    <script src="<?= base_url() ?>assets/dashboard/vendors/jquery/dist/jquery.min.js"></script>
    <script src="<?= base_url() ?>assets/dashboard/vendors/popper.js/dist/umd/popper.min.js"></script>
    <script src="<?= base_url() ?>assets/dashboard/vendors/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="<?= base_url() ?>assets/dashboard/assets/js/main.js"></script>