<div class="content mt-3">
    <div class="animated fadeIn">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <?php
                    foreach ($pengumuman as $i) {
                    ?>
                        <div class="card-body card-block">
                            <a href="<?= base_url() ?>pengumuman" class="btn btn-secondary btn-sm"><i class="fa fa-arrow-left"></i> Back</a>
                            <center>
                                <h1><?= htmlspecialchars($i['judul'], ENT_QUOTES, 'UTF-8') ?></h1>
                                <br>
                                <?php
                                if ($i['header_gambar'] != 'Tidak Ada Gambar') {
                                ?>
                                    <img src="<?= htmlspecialchars(base_url('assets/datakoperasi/pengumuman/' . $i['header_gambar']), ENT_QUOTES, 'UTF-8') ?>" width="40%" />
                                <?php
                                } else {
                                ?>
                                    <img src="<?php echo base_url('assets/datakoperasi/pengumuman/imgnotav.png') ?>" width="20%" />
                                <?php
                                } ?>
                            </center>
                            <p style="white-space: pre-line;color:black; text-align: justify;">
                                <?= htmlspecialchars($i['isi'], ENT_QUOTES, 'UTF-8') ?>
                            </p>
                            <hr>
                            <i class="fa fa-calendar"></i> <?= htmlspecialchars($i['tanggal_post'], ENT_QUOTES, 'UTF-8') ?></a> |
                            <i class="fa fa-user"></i> <?= htmlspecialchars($i['nama_pegawai'], ENT_QUOTES, 'UTF-8') ?></a>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
