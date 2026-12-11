<div class="content mt-3">
    <div class="animated fadeIn">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <strong>Edit Berita</strong>
                    </div>
                    <div class="card-body card-block">
                        <?php if (validation_errors()) {
                        ?>
                            <div class="alert alert-danger" role="alert">
                                <?= validation_errors() ?>
                            </div>
                        <?php
                        } ?>
                        <form action="<?= base_url() ?>pengumuman/prosesEdit" method="post" enctype="multipart/form-data">
                            <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                            <?php
                            foreach ($pengumuman as $item) { ?>
                                <input type="hidden" value="<?= htmlspecialchars($item['id_pengumuman'], ENT_QUOTES, 'UTF-8') ?>" name="id_pengumuman">
                                <div class="row form-group">
                                    <div class="col col-md-3"><label for="textarea-input" class=" form-control-label">Judul</label></div>
                                    <div class="col-12 col-md-9"><input value="<?= htmlspecialchars($item['judul'], ENT_QUOTES, 'UTF-8') ?>" type="text" required class="form-control" name="judul" placeholder="Judul Pengumuman"></div>

                                </div>
                                <div class="row form-group">
                                    <div class="col col-md-3"><label for="textarea-input" class=" form-control-label">Deskripsi</label></div>
                                    <div class="col-12 col-md-9"><textarea rows="9" class="form-control" name="isi" placeholder="Deskripsi Pengumuman" required><?= htmlspecialchars($item['isi'], ENT_QUOTES, 'UTF-8') ?></textarea></div>

                                </div>
                                <div class="row form-group">
                                    <div class="col col-md-3"><label for="textarea-input" class=" form-control-label">Gambar :</label></div>
                                    <div class="col-12 col-md-9">
                                        <?php
                                        if ($item['header_gambar'] != 'Tidak Ada Gambar') {
                                        ?>
                                            <br>
                                            <img src="<?= htmlspecialchars(base_url('assets/datakoperasi/pengumuman/' . $item['header_gambar']), ENT_QUOTES, 'UTF-8') ?>" width="40%" />

                                        <?php
                                        } else {
                                            echo "Tidak Ada Gambar";
                                        } ?>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <div class="col col-md-3"></div>
                                    <div class="col-12 col-md-9"><input class="form-control-file" type="file" name="header_gambar" />
                                        <small>* Jika ingin ganti gambar upload file, jika tidak biarkan kosong.</small>
                                    </div>

                                </div>
                                <div class="text-center">
                                    <a href="<?= base_url() ?>pengumuman" class="btn btn-secondary btn-sm"><i class="fa fa-arrow-left"></i> Back</a>
                                    <button type="submit" name="submit" class="btn btn-success btn-sm">Edit Berita</button>
                                </div>
                            <?php }
                            ?>
                    </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</div>