<div class="row">
    <div class="col-md-12 col-sm-12">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title fw-semibold mb-4">Hasil Klasterisasi</h5>

                <div class="table-responsive mt-4">
                    <table class="table table-bordered text-nowrap">
                        <thead>
                            <tr>
                                <th>Kelompok</th>
                                <th>Siswa</th>
                                <th>Cluster</th>
                            </tr>                    
                        </thead>
                        <tbody>
                            <?php
                                $no = 1;
                                foreach ($cluster->result() as $row) {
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

            </div>
        </div>
    </div>

    
</div>
