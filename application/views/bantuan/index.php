<div class="card">
    <div class="card-body">
        <h5 class="card-title fw-semibold mb-4">Bantuan</h5>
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
        <!-- <a href="<?= site_url('bantuan/add') ?>" class="btn btn-primary"><i class="ti ti-plus"></i></a> -->
        <div class="table-responsive mt-4">
            <table class="table table-bordered text-nowrap" id="table-1">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Judul</th>
                        <th>Deskripsi</th>
                        <th>Gambar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        foreach ($bantuan->result() as $no => $row) {
                    ?>
                    <tr>
                        <td><?= ++$no ?></td>
                        <td><?= $row->judul ?></td>
                        <td><?= substr($row->deskripsi, 0, 100) ?></td>
                        <td>
                            <?php
                                if($row->gambar <> '') {
                            ?>
                                <img src="<?= base_url($row->gambar) ?>" width="80">
                            <?php
                                } else {
                            ?>
                            <i class="text-danger">Belum ada gambar</i>
                            <?php
                                }
                            ?>
                        </td>
                        <td>
                            <a href="<?=base_url('bantuan/edit/'.$row->id)?>" class="btn btn-primary btn-sm"><i class="ti ti-edit"></i></a>
                            <!-- <a href="<?=base_url('bantuan/delete/'.$row->id)?>" class="btn btn-danger btn-sm"><i class="ti ti-trash"></i></a> -->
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