<div class="card">
    <div class="card-body">
        <h5 class="card-title fw-semibold mb-4">Daftar Klasterisasi</h5>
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

        <form action="<?= base_url('klasterisasi/store') ?>" method="post" enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-12 col-sm-12">
                    <div class="form-group mb-3">
                        <label for="" class="form-label">Kelompok</label>
                        <input type="number" name="kelompok" class="form-control" value="<?= $kelompok_max ?>" readonly>
                    </div>
                </div>
                <div class="col-md-4 col-sm-12">
                    <div class="form-group mb-3">
                        <label for="" class="form-label">C1</label>
                        <select name="c1" class="form-control">
                            <option value="">- Pilih -</option>
                            <?php
                                foreach ($siswa as $row) {
                            ?>
                                <option value="<?= $row->id ?>"><?= $row->nama_lengkap.' - '.$row->nama.' - '.$row->nilai ?></option>
                            <?php
                                }
                            ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-4 col-sm-12">
                    <div class="form-group mb-3">
                        <label for="" class="form-label">C2</label>
                        <select name="c2" class="form-control">
                            <option value="">- Pilih -</option>
                            <?php
                                foreach ($siswa as $row) {
                            ?>
                                <option value="<?= $row->id ?>"><?= $row->nama_lengkap.' - '.$row->nama.' - '.$row->nilai ?></option>
                            <?php
                                }
                            ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-4 col-sm-12">
                    <div class="form-group mb-3">
                        <label for="" class="form-label">C3</label>
                        <select name="c3" class="form-control">
                            <option value="">- Pilih -</option>
                            <?php
                                foreach ($siswa as $row) {
                            ?>
                                <option value="<?= $row->id ?>"><?= $row->nama_lengkap.' - '.$row->nama.' - '.$row->nilai ?></option>
                            <?php
                                }
                            ?>
                        </select>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <button type="submit" class="btn btn-primary">Simpan</button>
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
                        <td><?= $row->c1_siswa ?></td>
                        <td><?= $row->c2_siswa ?></td>
                        <td><?= $row->c3_siswa ?></td>
                        <td>
                            <a href="<?=base_url('klasterisasi/hitung/'.$row->id)?>" class="btn btn-primary btn-sm"><i class="ti ti-edit"></i> Hitung</a>
                            <a href="<?=base_url('klasterisasi/delete/'.$row->id)?>" class="btn btn-danger btn-sm"><i class="ti ti-trash"></i> Hapus</a>
                        </td>
                    </tr>
                    <?php
                        }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>