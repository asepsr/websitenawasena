<!doctype html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?= $title ?></title>
    <meta name="description" content="<?= $title ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="apple-touch-icon" href="apple-icon.png">
    <link rel="shortcut icon" href="favicon.ico">
    <link rel="icon" href="<?= base_url() ?>assets/datakoperasi/logo_koperasi.png">

    <link rel="stylesheet" href="<?= base_url() ?>assets/dashboard/vendors/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= base_url() ?>assets/dashboard/vendors/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="<?= base_url() ?>assets/dashboard/vendors/themify-icons/css/themify-icons.css">
    <link rel="stylesheet" href="<?= base_url() ?>assets/dashboard/vendors/flag-icon-css/css/flag-icon.min.css">
    <link rel="stylesheet" href="<?= base_url() ?>assets/dashboard/vendors/selectFX/css/cs-skin-elastic.css">
    <link rel="stylesheet" href="<?= base_url() ?>assets/dashboard/vendors/datatables.net-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="<?= base_url() ?>assets/dashboard/vendors/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css">

    <link rel="stylesheet" href="<?= base_url() ?>assets/dashboard/assets/css/style.css">

    <link href='https://fonts.googleapis.com/css?family=Open+Sans:400,600,700,800' rel='stylesheet' type='text/css'>
    <style>
    :root{
    --nsb-1:#007bff;         /* Biru NSB */
    --nsb-2:#00c896;         /* Toska NSB */
    --nsb-ink:#0f2235;
    --nsb-ink-2:#2b3b4e;
    --nsb-soft:#f4f8ff;
    }

    /* ===== Layout dasar ===== */
    body{ background: #f7fafc; color: var(--nsb-ink); }
    #right-panel{ background: transparent; }

    /* ===== Left Panel / Sidebar ===== */
    .left-panel{
    background: linear-gradient(180deg, #0b5ed7, #0aa79a);
    box-shadow: 0 14px 40px rgba(13,71,161,.25);
    }
    .left-panel .navbar{ background: transparent; border:0; }
    .left-panel .navbar-header{ padding:14px 16px 8px; }
    .left-panel .navbar-header .navbar-brand a{
    color:#fff; font-weight:800; letter-spacing:.2px; text-decoration:none;
    }
    .left-panel .navbar-header .navbar-brand.hidden{ color:#fff; }

    .left-panel .nav>li>a{
    color: rgba(255,255,255,.92);
    padding: .7rem 1rem;
    border-radius:12px;
    margin: 4px 10px;
    transition: .18s ease;
    }
    .left-panel .nav>li>a .menu-icon{ color:#fff; opacity:.95; }
    .left-panel .nav>li>a:hover{
    background: rgba(255,255,255,.12);
    transform: translateX(2px);
    }
    .left-panel .nav>li.active>a,
    .left-panel .nav>li>a:focus,
    .left-panel .nav>li>a:active{
    background: rgba(255,255,255,.2);
    box-shadow: inset 0 0 0 1px rgba(255,255,255,.28);
    }
    .left-panel .menu-title{
    color:#e9f6ff; opacity:.9;
    padding: 10px 16px 6px;
    margin-top: 6px;
    font-weight:800;
    font-size:.78rem;
    letter-spacing:.8px;
    text-transform:uppercase;
    }

    /* sub menu */
    .left-panel .sub-menu{
    background: rgba(255,255,255,.10);
    border-radius:12px; margin:4px 10px 10px; padding:6px;
    }
    .left-panel .sub-menu>li>a{
    color:#fff; padding:.55rem .75rem; margin:2px 6px; border-radius:10px;
    }
    .left-panel .sub-menu>li>a:hover{ background: rgba(255,255,255,.14); }

    /* ===== Topbar / Header kanan ===== */
    .header{
    background: rgba(255,255,255,.82);
    -webkit-backdrop-filter: blur(8px);
    backdrop-filter: blur(8px);
    border-bottom: 1px solid rgba(13,71,161,.10);
    box-shadow: 0 8px 24px rgba(13,71,161,.12);
    }
    .header .menutoggle{ color: var(--nsb-1); }
    .user-area>a{ color: var(--nsb-ink); font-weight:700; }
    .user-menu{ border-radius:14px; overflow:hidden; }
    .user-menu .nav-link{ padding:.6rem .9rem; }

    /* ===== Breadcrumb / Title bar ===== */
    .breadcrumbs{
    background: linear-gradient(180deg,#ffffff,#f7fbff);
    border-bottom: 1px solid rgba(0,0,0,.06);
    }
    .page-title h1{
    font-weight:800; letter-spacing:.2px;
    background: linear-gradient(135deg,var(--nsb-1),var(--nsb-2));
    -webkit-background-clip:text; background-clip:text; color:transparent;
    }

    /* ===== Cards / box ===== */
    .card{
    border:1px solid rgba(0,0,0,.06);
    border-radius:16px;
    box-shadow:0 14px 36px rgba(13,71,161,.08);
    }
    .card .card-header{
    background:#fff; border-bottom:1px solid rgba(0,0,0,.06);
    font-weight:800; color:var(--nsb-ink);
    }
    .card .card-header::after{
    content:""; display:block; height:3px; width:72px; border-radius:999px;
    margin-top:8px;
    background: linear-gradient(90deg,var(--nsb-1),var(--nsb-2));
    }

    /* ===== Buttons ===== */
    .btn-primary, .dt-buttons .btn.btn-primary{
    background: linear-gradient(135deg,var(--nsb-1),var(--nsb-2));
    border:0; color:#fff; font-weight:700;
    border-radius:12px; padding:.55rem 1rem;
    box-shadow:0 10px 22px rgba(13,71,161,.18);
    }
    .btn-primary:hover{ filter:brightness(1.05); }

    /* Outline style utk aksi sekunder */
    .btn-outline-primary{
    border:1px solid var(--nsb-1); color:var(--nsb-1);
    border-radius:12px; font-weight:700;
    }
    .btn-outline-primary:hover{
    background:linear-gradient(135deg,var(--nsb-1),var(--nsb-2));
    color:#fff; border-color:transparent;
    }

    /* ===== Tables / DataTables ===== */
    .table{ background:#fff; border-radius:14px; overflow:hidden; }
    .table thead th{
    background:#f5faff; color:var(--nsb-ink); border-bottom:1px solid rgba(0,0,0,.06);
    }
    .table tbody td{ color:#425466; }

    .dataTables_wrapper .dataTables_filter input{
    border-radius:12px; border:1px solid rgba(0,0,0,.12);
    padding:.35rem .6rem;
    }
    .dataTables_wrapper .dt-buttons .btn{
    border-radius:12px; border:0; margin-right:6px;
    }

    /* ===== Utilities ===== */
    .badge-nsb{
    background:linear-gradient(135deg,var(--nsb-1),var(--nsb-2));
    color:#fff; border-radius:999px; padding:.25rem .6rem; font-weight:700;
    }
    hr.nsb{ border:0; height:1px; background:linear-gradient(90deg,transparent,rgba(0,0,0,.12),transparent); }

    /* ===== Responsif kecil ===== */
    @media (max-width: 991.98px){
    .left-panel{ box-shadow: 0 14px 40px rgba(13,71,161,.35); }
    }
    /* === Sidebar dropdown: dukung .show & .open === */

    /* === NSB Sidebar — clean & elegant (safe overrides) ===================== */
    :root{
    --nsb-1:#007bff;     /* biru */
    --nsb-2:#00c896;     /* toska */
    --nsb-ink:#0f2235;   /* teks gelap */
    --nsb-soft:#eaf3ff;  /* aksen lembut */
    }

    /* wrapper */
    #left-panel.left-panel{
    width:260px;
    background: radial-gradient(120% 80% at 10% -20%, rgba(0,123,255,.18), transparent 50%),
                radial-gradient(120% 80% at 110% 120%, rgba(0,200,150,.18), transparent 52%),
                linear-gradient(180deg,#0f2235,#142a45 55%,#0f2235);
    color:#e9f1ff;
    border-right:1px solid rgba(255,255,255,.06);
    box-shadow:8px 0 24px rgba(13,71,161,.10);
    position:relative;
    z-index:1030;
    }

    /* brand area */
    #left-panel .navbar{ background:transparent; border:0; }
    #left-panel .navbar-header{
    padding:16px 16px 12px;
    border-bottom:1px solid rgba(255,255,255,.06);
    }
    #left-panel .navbar-header .navbar-brand{ margin:0; line-height:1; }
    #left-panel .navbar-header .navbar-brand a.none{
    font-weight:800; letter-spacing:.3px; text-decoration:none;
    background:linear-gradient(135deg,#e9f2ff,#c8fff0);
    -webkit-background-clip:text; background-clip:text; color:transparent;
    }

    /* hamburger (mobile) */
    #left-panel .navbar-toggler{
    border:1px solid rgba(255,255,255,.25); color:#fff; padding:.25rem .5rem; border-radius:8px;
    }
    #left-panel .navbar-toggler .fa-bars{ color:#fff; }

    /* list */
    #left-panel .nav{ padding:12px 10px 18px; }
    #left-panel .nav>li{ margin:3px 0; }

    /* item utama */
    #left-panel .nav>li>a{
    display:flex; align-items:center; gap:10px;
    padding:11px 12px; margin:2px 4px; border-radius:12px;
    color:#e9f1ff; text-decoration:none; font-weight:600; letter-spacing:.1px;
    transition:.15s ease;
    position:relative;
    }
    #left-panel .nav>li>a .menu-icon{
    width:28px; height:28px; border-radius:50%;
    display:grid; place-items:center; font-size:13px; color:#fff;
    background:linear-gradient(135deg,var(--nsb-1),var(--nsb-2));
    box-shadow:0 6px 16px rgba(13,71,161,.25);
    }
    #left-panel .nav>li>a:hover{
    background:linear-gradient(135deg,rgba(0,123,255,.16),rgba(0,200,150,.16));
    transform:translateX(1px);
    }

    /* state aktif / open */
    #left-panel .nav>li.active>a,
    #left-panel .nav>li.open>a,
    #left-panel .nav>li>a:focus{
    background:linear-gradient(135deg,rgba(0,123,255,.22),rgba(0,200,150,.22));
    box-shadow:inset 0 0 0 1px rgba(255,255,255,.10);
    }
    #left-panel .nav a.active{ /* link aktif dalam submenu */
    color:#ffffff;
    }

    /* judul section */
    #left-panel .menu-title{
    color:#cfd9ea; opacity:.95;
    font-size:12px; font-weight:800; letter-spacing:.12em;
    text-transform:uppercase;
    margin:14px 12px 8px; position:relative; padding-left:10px;
    }
    #left-panel .menu-title::before{
    content:""; position:absolute; left:0; top:50%; transform:translateY(-50%);
    width:4px; height:14px; border-radius:2px;
    background:linear-gradient(180deg,var(--nsb-1),var(--nsb-2));
    }

    /* submenu: kompatibel .open & .show (Bootstrap) */
    #left-panel .children.dropdown-menu{
    position:static !important; float:none !important;
    background:transparent; border:0; box-shadow:none;
    padding:6px 0 10px 44px; margin:0; display:none;
    }
    #left-panel .menu-item-has-children.open > .children.dropdown-menu,
    #left-panel .menu-item-has-children.show > .children.dropdown-menu,
    #left-panel .children.dropdown-menu.show{ display:block; }

    /* item submenu */
    #left-panel .children.dropdown-menu>li>a{
    display:flex; align-items:center; gap:10px;
    padding:8px 10px; border-radius:10px;
    color:#dfe9f6; font-weight:600;
    }
    #left-panel .children.dropdown-menu>li>a:hover{
    background:rgba(255,255,255,.08);
    }
    #left-panel .children .menu-icon{ width:20px; height:20px; font-size:11px; box-shadow:none; }

    /* caret panah */
    #left-panel .menu-item-has-children > a.dropdown-toggle{
    padding-right:34px; position:relative;
    }
    #left-panel .menu-item-has-children > a.dropdown-toggle::after{
    content:"\f107"; font: normal normal normal 14px/1 FontAwesome;
    position:absolute; right:12px; top:50%; transform:translateY(-50%);
    color:#cfe2ff; transition:.15s ease;
    }
    #left-panel .menu-item-has-children.open > a.dropdown-toggle::after,
    #left-panel .menu-item-has-children > a.dropdown-toggle[aria-expanded="true"]::after{
    transform:translateY(-50%) rotate(180deg); color:#fff;
    }

    /* scrollbar halus */
    #left-panel::-webkit-scrollbar{ width:10px; }
    #left-panel::-webkit-scrollbar-thumb{
    background:linear-gradient(180deg,rgba(255,255,255,.18),rgba(255,255,255,.10));
    border-radius:8px;
    }

    /* mobile: bayangan & overlay terasa */
    @media (max-width:991.98px){
    #left-panel.left-panel{ box-shadow:12px 0 40px rgba(13,71,161,.35); }
    }

    </style>

</head>

<body class="nsb-admin">
