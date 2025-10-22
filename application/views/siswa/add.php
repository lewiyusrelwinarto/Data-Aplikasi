<div class="card">
    <div class="card-body">
        <h5 class="card-title fw-semibold mb-4">Tambah Siswa</h5>
        <?php if ($this->session->flashdata('berhasil')) { ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <p><?= $this->session->flashdata('berhasil') ?></p>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php } elseif ($this->session->flashdata('gagal')) { ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <p><?= $this->session->flashdata('gagal') ?></p>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php } ?>
        <form action="<?= base_url('siswa/proses_add') ?>" method="post" enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-12 col-sm-12">
                    <div class="form-group mb-3">
                        <label for="" class="form-label">Kelas</label>
                        <select name="kelas_id" class="form-control">
                            <option value="">- Pilih -</option>
                            <?php
                                foreach ($kelas as $row) {
                            ?>
                                <option value="<?= $row->id ?>"><?= $row->nama_kelas ?></option>
                            <?php
                                }
                            ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-6 col-sm-12">
                    <div class="form-group mb-3">
                        <label for="" class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" class="form-control" autocomplete="off">
                    </div>
                </div>
                <div class="col-md-6 col-sm-12">
                    <div class="form-group mb-3">
                        <label for="" class="form-label">Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-control">
                            <option value="">- Pilih -</option>
                            <?php
                                foreach ($jenis_kelamin as $row) {
                            ?>
                                <option value="<?= $row ?>"><?= $row ?></option>
                            <?php
                                }
                            ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-6 col-sm-12">
                    <div class="form-group mb-3">
                        <label for="" class="form-label">Kecamatan</label>
                        <select name="kecamatan_id" class="form-control">
                            <option value="">- Pilih -</option>
                            <?php
                                foreach ($kecamatan as $row) {
                            ?>
                                <option value="<?= $row->id ?>"><?= $row->nama.' - '.$row->nilai ?></option>
                            <?php
                                }
                            ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-6 col-sm-12">
                    <div class="form-group mb-3">
                        <label for="" class="form-label">Alamat</label>
                        <input type="text" name="alamat" class="form-control" autocomplete="off">
                    </div>
                </div>
            </div>
            <div class="form-group">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="<?= site_url('siswa') ?>" class="btn btn-warning">Kembali</a>
            </div>
        </form>
    </div>
</div>