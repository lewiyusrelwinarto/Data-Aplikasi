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
                    <div><span>Hitung Klasterisasi</span></div>
                </div><!-- End Section Title -->

                <?php
        if ($this->session->flashdata('berhasil')) {
        ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <p><?= $this->session->flashdata('berhasil') ?></p>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php
        } elseif ($this->session->flashdata('gagal')) {
        ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <p><?= $this->session->flashdata('gagal') ?></p>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php
        }
        ?>
                <h3>Tahap <?= $tahap ?></h3>

                <table class="table table-bordered">
                    <tr>
                        <th></th>
                        <th>Kategori</th>
                    </tr>
                    <tr>
                        <td>C1</td>
                        <td><?= $c1_nilai ?></td>
                    </tr>
                    <tr>
                        <td>C2</td>
                        <td><?= $c2_nilai ?></td>
                    </tr>
                    <tr>
                        <td>C3</td>
                        <td><?= $c3_nilai ?></td>
                    </tr>
                </table>

                <form action="<?= base_url('home/proses_hitung2/' . $this->uri->segment(3)) ?>" method="post"
                    enctype="multipart/form-data">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>NO</th>
                                    <th>Nama</th>
                                    <th>Frekuensi</th>
                                    <th>C1</th>
                                    <th>C2</th>
                                    <th>C3</th>
                                    <th>MIN</th>
                                    <th>Cluster</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                        $nilai_1_c1 = [];
                        $nilai_1_c2 = [];
                        $nilai_1_c3 = [];
                        $id = $this->uri->segment(3);
                        if ($tahap > 1) {
                            $Ntahap = $tahap - 1;
                            $q_Tahap = $this->db->query("SELECT * FROM tahap_import WHERE klasterisasi_import_id = '$id' AND tahap = '$Ntahap'")->row();
                        }
                        $no = 1;
                        foreach ($klasterisasi_data as $row) {
                            $c1 = sqrt(pow($row->nilai_1 - $c1_nilai, 2));
                            $c2 = sqrt(pow($row->nilai_1 - $c2_nilai, 2));
                            $c3 = sqrt(pow($row->nilai_1 - $c3_nilai, 2));
                            $min = array($c1, $c2, $c3);

                            if ($c1 < $c2 && $c1 < $c3) {
                                $nilai_1_c1[] = $row->nilai_1;
                                $nilai_1 = $row->nilai_1;
                                $cluster = 1;
                            } elseif ($c2 < $c1 && $c2 < $c3) {
                                $nilai_1_c2[] = $row->nilai_1;
                                $nilai_1 = $row->nilai_1;
                                $cluster = 2;
                            } elseif ($c3 < $c1 && $c3 < $c2) {
                                $nilai_1_c3[] = $row->nilai_1;
                                $nilai_1 = $row->nilai_1;
                                $cluster = 3;
                            }
                            $keterangan = '';
                            if ($tahap > 1) {
                                $c1_tahap = sqrt(pow($row->nilai_1 - $q_Tahap->nilai_1_c1, 2));
                                $c2_tahap = sqrt(pow($row->nilai_1 - $q_Tahap->nilai_1_c2, 2));
                                $c3_tahap = sqrt(pow($row->nilai_1 - $q_Tahap->nilai_1_c3, 2));
                                if ($c1_tahap < $c2_tahap && $c1_tahap < $c3_tahap) {
                                    $cluster_tahap = 1;
                                } elseif ($c2_tahap < $c1_tahap && $c2_tahap < $c3_tahap) {
                                    $cluster_tahap = 2;
                                } elseif ($c3_tahap < $c1_tahap && $c3_tahap < $c2_tahap) {
                                    $cluster_tahap = 3;
                                }
                                if ($cluster == $cluster_tahap) {
                                    $keterangan = '<span class="badge bg-success">AMAN</span>';
                                } else {
                                    $keterangan = '<span class="badge bg-danger">BERUBAH</span>';
                                }
                            }
                        ?>
                                <input type="hidden" name="klasterisasi_data_id[]" value="<?= $row->id ?>">
                                <input type="hidden" name="nilai_1[]" value="<?= $nilai_1 ?>">
                                <input type="hidden" name="cluster[]" value="<?= $cluster ?>">
                                <tr>
                                    <td><?= $no ?></td>
                                    <td><?= $row->nama ?></td>
                                    <td><?= $row->nilai_1 ?></td>
                                    <td><?= $c1 ?></td>
                                    <td><?= $c2 ?></td>
                                    <td><?= $c3 ?></td>
                                    <td><?= min($min) ?></td>
                                    <td><?= $cluster ?></td>
                                    <td><?= $keterangan ?></td>
                                </tr>
                                <?php
                            $no++;
                        };
                        $totalnilai_1_c1 = array_sum($nilai_1_c1) / count($nilai_1_c1);
                        $totalnilai_1_c2 = array_sum($nilai_1_c2) / count($nilai_1_c2);
                        $totalnilai_1_c3 = array_sum($nilai_1_c3) / count($nilai_1_c3);
                        ?>
                            </tbody>
                        </table>
                    </div>

                    <input type="hidden" name="nilai_1_c1" value="<?= $totalnilai_1_c1 ?>">
                    <input type="hidden" name="nilai_1_c2" value="<?= $totalnilai_1_c2 ?>">
                    <input type="hidden" name="nilai_1_c3" value="<?= $totalnilai_1_c3 ?>">
                    <?php
                        if ($klasterisasi->status <> 'selesai') {
                    ?>
                    <button type="submit" name="button" value="0" class="btn btn-primary">Lanjut</button>
                    <button type="submit" name="button" value="1" class="btn btn-success">Selesai</button>
                    <?php
                        }
                    ?>
                </form>

                <?php
                    if ($klasterisasi->status == 'selesai') {
                ?>
                <h3>Hasil Klasterisasi</h3>
                <div class="table-responsive mt-4">
                    <table class="table table-bordered text-nowrap">
                        <thead>
                            <tr>
                                <th>Kelompok</th>
                                <th>Nama</th>
                                <th>Cluster</th>
                            </tr>                    
                        </thead>
                        <tbody>
                            <?php
                                $no = 1;
                                foreach ($clusterData->result() as $row) {
                            ?>
                                <tr>
                                    <td><?= $row->kelompok ?></td>
                                    <td><?= $row->nama ?></td>
                                    <td><?= $row->cluster ?></td>
                                </tr>
                            <?php
                                }
                            ?>
                        </tbody>
                    </table>
                </div>
                <?php
                    }
                ?>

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
                            <li>Untuk penulisan angka desimal setelah file diimport adalah titik sedangkan ribuan adalah
                                koma.</li>
                            <li>Kolom excel yang dibaca adalah dari kolom pertama.</li>
                            <li>Posisikan data tabel di file excel dari pojok kiri atas atau kolom A1 dan baris A1.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

</section><!-- /Starter Section Section -->
