<div class="card">
    <div class="card-body">
        <h5 class="card-title fw-semibold mb-4">Hitung Klasterisasi</h5>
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

        <h5 class="card-title fw-semibold mb-4">Tahap <?= $tahap ?></h5>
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

        <form action="<?= base_url('klasterisasi/proses_hitung2/' . $this->uri->segment(3)) ?>" method="post" enctype="multipart/form-data">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>Siswa</th>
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
    </div>
</div>

<?php
if ($datacluster->num_rows() > 0) {
?>
    <!-- <div class="card">
        <div class="card-body">
            <h5 class="card-title fw-semibold mb-4">Hasil Klasterisasi</h5>

            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Kelas</th>
                            <th>Siswa</th>
                            <th>Jenis Kelamin</th>
                            <th>Kecamatan</th>
                            <th>Alamat</th>
                            <th>Cluster</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        foreach ($datacluster->result() as $row) {
                        ?>
                            <tr>
                                <td><?= $row->nama_kelas ?></td>
                                <td><?= $row->nama_lengkap ?></td>
                                <td><?= $row->jenis_kelamin ?></td>
                                <td><?= $row->nama ?></td>
                                <td><?= $row->alamat ?></td>
                                <td><?= $row->cluster ?></td>
                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div> -->
<?php
}
?>