<?php
// kalau mau pakai session nanti
// session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Aku Bisa Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <link rel="shortcut icon" href="assets/imgs/theme/akubisa2.jpg" />
    <link href="assets/css/main.css" rel="stylesheet" />
</head>

<body>
<div class="screen-overlay"></div>

<!-- SIDEBAR -->
<aside class="navbar-aside" id="offcanvas_aside">
    <div class="aside-top">
        <a href="utama.php" class="brand-wrap">
            <img src="assets/imgs/theme/akubisa.jpg" class="logo" alt="Logo" />
        </a>
    </div>

    <nav>
        <ul class="menu-aside">
            <li class="menu-item active">
                <a class="menu-link" href="utama.php">
                    <i class="icon material-icons md-add_box"></i>
                    <span class="text">Tambah Produk</span>
                </a>
            </li>
        </ul>
    </nav>
</aside>

<!-- MAIN -->
<main class="main-wrap">

    <!-- HEADER -->
    <header class="main-header navbar">
        <div class="col-nav">
            <ul class="nav">
                <li class="nav-item">
                    <a class="nav-link btn-icon" href="logout.php">
                        <i class="material-icons md-exit_to_app"></i>
                    </a>
                </li>
            </ul>
        </div>
    </header>

    <!-- CONTENT -->
    <section class="content-main">
        <?php include "tambah_produk.php"; ?>
    </section>

</main>

<!-- JS -->
<script src="assets/js/vendors/jquery-3.6.0.min.js"></script>
<script src="assets/js/vendors/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
