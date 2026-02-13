<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Ryu Plastik</title>
  <meta name="description" content="">
  <meta name="keywords" content="">

  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto&family=Raleway&family=Nunito&display=swap" rel="stylesheet">

  <!-- Vendor CSS -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Main CSS -->
  <link href="assets/css/main.css" rel="stylesheet">
</head>

<body class="index-page">

<!-- ================= HEADER ================= -->
<header id="header" class="header d-flex align-items-center sticky-top">
  <div class="container d-flex align-items-center position-relative">

    <a href="utama.php?page=list" class="logo d-flex align-items-center me-auto">
      <h1 class="sitename">Ryu Plastik</h1><span>.</span>
    </a>

    <nav id="navmenu" class="navmenu">
      <ul>
        <li>
          <a href="utama.php?page=list"
            class="<?php echo ($_GET['page']=='list' || $_GET['page']=='') ? 'active' : ''; ?>">
            Home
          </a>
        </li>
        <li>
          <a href="utama.php?page=about"
            class="<?php echo ($_GET['page']=='about') ? 'active' : ''; ?>">
            About
          </a>
        </li>
        <li>
          <a href="utama.php?page=product"
            class="<?php echo ($_GET['page']=='product') ? 'active' : ''; ?>">
            Product
          </a>
        </li>
        <li>
          <a href="utama.php?page=contact"
            class="<?php echo ($_GET['page']=='contact') ? 'active' : ''; ?>">
            Contact
          </a>
        </li>
      </ul>

      <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
    </nav>

  </div>
</header>
<!-- ================= END HEADER ================= -->

<?php
error_reporting(0);

if ($_GET['page'] == 'list') {
  include "list.php";

} elseif ($_GET['page'] == 'about') {
  include "about.php";

} elseif ($_GET['page'] == 'product') {
  include "product.php";

} elseif ($_GET['page'] == 'detail_product') {
  include "detail_product.php";

} elseif ($_GET['page'] == 'contact') {


?>
  <!-- ================= MAP CONTACT ================= -->
  <div class="container-fluid p-0">
    <iframe 
      src="https://www.google.com/maps?q=Kp.Jati%20Bulak%20Tambun%20Selatan%20Bekasi&output=embed"
      width="100%" 
      height="350" 
      style="border:0;" 
      allowfullscreen 
      loading="lazy">
    </iframe>
  </div>
  <!-- ================= END MAP ================= -->
<?php
}
?>

<!-- ================= FOOTER ================= -->
<footer id="footer" class="footer dark-background">

  <div class="container footer-top">
    <div class="row gy-4">

      <div class="col-lg-4 col-md-6 footer-about">
        <a href="#" class="logo d-flex align-items-center">
          <span class="sitename">Ryu Plastik</span>
        </a>

        <div class="footer-contact pt-3">
          <p>Kp.Jati Bulak RT.03/002</p>
          <p>Bekasi, Tambun Selatan 17510</p>
          <p class="mt-3">
            <strong>Phone:</strong>
              <a>085775902115</a>
          </p>
          <p><strong>Email:</strong> <span>leofirmansyah@gmail.com</span></p>
        </div>

        <div class="social-links d-flex mt-4">
          <a href="https://wa.me/6285775902115" target="_blank">
            <i class="bi bi-whatsapp"></i>
          </a>
          <a href="#"><i class="bi bi-facebook"></i></a>
          <a href="#"><i class="bi bi-instagram"></i></a>
        </div>
      </div>

      <div class="col-lg-2 col-md-3 footer-links">
        <h4>Useful Links</h4>
        <ul>
          <li><a href="utama.php?page=list">Home</a></li>
          <li><a href="utama.php?page=about">About us</a></li>
        </ul>
      </div>

    </div>
  </div>

  <div class="container text-center mt-4 copyright">
    <p>© <span>Copyright</span> <strong class="px-1 sitename">Company</strong> <span>All Rights Reserved</span></p>
    <div class="credits">
      Designed by <a>Arranzy Syahzidan</a>
    </div>
  </div>

</footer>
<!-- ================= END FOOTER ================= -->

<!-- Scroll Top -->
<a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center">
  <i class="bi bi-arrow-up-short"></i>
</a>

<!-- Preloader -->
<div id="preloader"></div>

<!-- Vendor JS -->
<script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="assets/vendor/php-email-form/validate.js"></script>
<script src="assets/vendor/aos/aos.js"></script>
<script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
<script src="assets/vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
<script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
<script src="assets/vendor/waypoints/noframework.waypoints.js"></script>
<script src="assets/vendor/swiper/swiper-bundle.min.js"></script>

<!-- Main JS -->
<script src="assets/js/main.js"></script>

</body>
</html>
