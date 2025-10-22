<!-- Page Title -->
<div class="page-title dark-background" data-aos="fade">
    <div class="heading">
        <div class="container">
            <div class="row d-flex justify-content-center text-center">
                <div class="col-lg-8">
                    <h1 class="text-uppercase">Welcome to k - means clustering app</h1>
                </div>
            </div>
        </div>
    </div>
    <nav class="breadcrumbs">
        <div class="container">
            <ol>
                <li><a href="#" class="text-uppercase"><?= $settings->nama_website ?></a></li>
            </ol>
        </div>
    </nav>
</div><!-- End Page Title -->

<!-- Starter Section Section -->
<section id="starter-section" class="starter-section section">

    <div class="container" data-aos="fade-up">
        <div class="row">
            <div class="col-md-8">
                <!-- Section Title -->
                <div class="container section-title" data-aos="fade-up">
                    <h2>Tentang</h2>
                    <div><span><?= $tentang->judul ?></span></div>
                </div><!-- End Section Title -->
                <div class="row">
                    <div class="col-md-4">
                        <img src="<?= base_url($tentang->gambar) ?>" class="w-100">
                    </div>
                    <div class="col-md-8">
                        <?= $tentang->deskripsi ?>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <h5 class="text-uppercase">App K - means clustering</h5>
                        <p>
                            Menu ini berisikan aplikasi dari metode K - Means Clustering. Aplikasi 
                            ini diawali dengan mengimportkan file dengan format EXCEL, lalu setelah itu 
                            hanya dengan mengklik tombol lanjut untuk proses selanjutnya langsung dicoba saja 
                            dengan klik dibawah.
                        </p>
                        <a href="<?= site_url('home/kmeans') ?>">App K-Means Clustering</a>
                    </div>
                    <div class="col-md-6">
                        <h5 class="text-uppercase">Bantuan</h5>
                        <p>
                            Menu Bantuan adalah menu yang disiapkan untuk memberi informasi bagaimana cara kerja 
                            atau sistem aplikasi K-Means tersebut berjalan dan menjelaskan dengan jelas bagaimana 
                            cara kerja aplikasi ini dan bagaimana cara menggunakan aplikasi ini.
                        </p>
                        <a href="<?= site_url('home/bantuan') ?>">Bantuan</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <!-- Section Title -->
                <div class="container section-title" data-aos="fade-up">
                    <h2>Biodata</h2>
                    <div><span>Pembuat</span> </div>
                </div><!-- End Section Title -->
                <div class="row">
                    <div class="col-md-12">
                        <img src="<?= base_url($biodata->gambar) ?>" class="w-100">
                    </div>
                    <div class="col-md-12">
                        <?= $biodata->deskripsi ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

</section><!-- /Starter Section Section -->
