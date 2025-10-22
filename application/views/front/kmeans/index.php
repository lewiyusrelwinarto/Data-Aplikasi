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
                    <div><span>Silahkan import file excel</span></div>
                </div><!-- End Section Title -->
                <form action="<?= site_url('home/import') ?>" method="post" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="" class="form-label">Kelompok</label>
                                <input type="number" name="kelompok" class="form-control" value="<?= $kelompok_max ?>" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label for="" class="form-label">
                                <i class="text-danger">*</i> Format File Import : </span><a href="<?= base_url('assets/documents/Contoh-Data.xlsx') ?>">Download</a>
                                </label>
                                <input type="file" name="file" class="form-control">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary d-block w-100 mt-4 text-uppercase">Import</button>
                    </div>
                </form>

                <div class="table-responsive mt-4">
                    <table class="table table-bordered text-nowrap">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kelompok</th>
                                <th>C1</th>
                                <th>C2</th>
                                <th>C3</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                foreach ($klasterisasi->result() as $no => $row) {
                            ?>
                            <tr>
                                <td><?= ++$no ?></td>
                                <td><?= $row->kelompok ?></td>
                                <td><?= $row->c1 ?></td>
                                <td><?= $row->c2 ?></td>
                                <td><?= $row->c3 ?></td>
                                <td>
                                    <?php
                                        if ($row->status <> 'selesai') {
                                    ?>
                                        <a href="<?=base_url('home/hitung2/'.$row->id)?>" class="btn btn-primary btn-sm"><i class="ti ti-edit"></i> Hitung</a>
                                        <a href="<?=base_url('home/delete/'.$row->id)?>" class="btn btn-danger btn-sm"><i class="ti ti-trash"></i> Hapus</a>
                                    <?php
                                        } else {
                                    ?>
                                        <a href="<?=base_url('home/hitung2/'.$row->id)?>" class="btn btn-primary btn-sm"><i class="ti ti-edit"></i> Hasil</a>
                                    <?php
                                        }
                                    ?>
                                </td>
                            </tr>
                            <?php
                                }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="col-md-4">
                <!-- Section Title -->
                <div class="container section-title" data-aos="fade-up">
                    <h2>Form</h2>
                    <div><span>Import File</span> </div>
                </div><!-- End Section Title -->
                <div class="row">
                    <div class="col-md-12">
                        <p class="text-danger">Kategori file yang bisa diimport : </p>
                        <ul>
                            <li>File excel yang diimport hanya bisa dengan format file Excel.</li>
                            <li>Untuk penulisan angka desimal setelah file diimport adalah titik sedangkan ribuan adalah koma.</li>
                            <li>Kolom excel yang dibaca adalah dari kolom pertama.</li>
                            <li>Posisikan data tabel di file excel dari pojok kiri atas atau kolom A1 dan baris A1.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

</section><!-- /Starter Section Section -->
