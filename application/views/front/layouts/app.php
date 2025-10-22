<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title><?= $settings->nama_website ?></title>
  <meta name="description" content="">
  <meta name="keywords" content="">

  <!-- Favicons -->
  <link rel="shortcut icon" type="image/png" href="<?= base_url($settings->favicon_website) ?>" />

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="<?= base_url('assets/front') ?>/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= base_url('assets/front') ?>/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="<?= base_url('assets/front') ?>/vendor/aos/aos.css" rel="stylesheet">
  <link href="<?= base_url('assets/front') ?>/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="<?= base_url('assets/front') ?>/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="<?= base_url('assets/front') ?>/css/main.css" rel="stylesheet">
</head>

<body class="starter-page-page">

  <header id="header" class="header d-flex align-items-center fixed-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center justify-content-between">

      <a href="#" class="logo d-flex align-items-center text-uppercase">
        <!-- Uncomment the line below if you also wish to use an image logo -->
        <img src="<?= base_url($settings->logo_website) ?>" alt="">
        <?= $settings->nama_website ?>
      </a>

      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="<?= site_url() ?>">Home</a></li>
          <li><a href="<?= site_url('home/kmeans') ?>">K - Means</a></li>
          <li><a href="<?= site_url('home/bantuan') ?>">Bantuan</a></li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

    </div>
  </header>

  <main class="main">

    <?php $this->load->view($view); ?>

  </main>

  <footer id="footer" class="footer dark-background">

    <div class="container copyright text-center mt-4">
      <p>© <?= date('Y') ?> <span>Copyright</span> <strong class="px-1 sitename"><?= $settings->nama_website ?></strong> <span>All Rights Reserved</span></p>
    </div>

  </footer>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="<?= base_url('assets/front') ?>/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="<?= base_url('assets/front') ?>/vendor/php-email-form/validate.js"></script>
  <script src="<?= base_url('assets/front') ?>/vendor/aos/aos.js"></script>
  <script src="<?= base_url('assets/front') ?>/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="<?= base_url('assets/front') ?>/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="<?= base_url('assets/front') ?>/vendor/swiper/swiper-bundle.min.js"></script>

  <!-- Main JS File -->
  <script src="<?= base_url('assets/front') ?>/js/main.js"></script>

</body>

</html>