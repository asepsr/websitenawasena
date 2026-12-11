<div class="content mt-3">
    <div class="animated fadeIn">
        <div class="row">
            <div class="col-md-12">
                <?= $this->session->flashdata('message'); ?>
                <div class="card">
                    <div class="card-header">
                        <strong class="card-title">Edit Tentang Kami</strong>
                    </div>
                    <div class="card-body">
                       <form action="<?= base_url('tentangkami/edit') ?>" method="post" enctype="multipart/form-data">
                           <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                            <input type="hidden" name="id" value="<?= htmlspecialchars($tentangkami['id'], ENT_QUOTES, 'UTF-8') ?>">

                            <div class="form-group">
                                <label>Profil</label>
                                <textarea name="profil" class="form-control"><?= htmlspecialchars($tentangkami['profil'], ENT_QUOTES, 'UTF-8') ?></textarea>
                            </div>

                            <div class="form-group">
                                <label>Visi</label>
                                <textarea name="visi" class="form-control"><?= htmlspecialchars($tentangkami['visi'], ENT_QUOTES, 'UTF-8') ?></textarea>
                            </div>

                            <div class="form-group">
                                <label>Misi</label>
                                <textarea name="misi" class="form-control"><?= htmlspecialchars($tentangkami['misi'], ENT_QUOTES, 'UTF-8') ?></textarea>
                            </div>

                            <div class="form-group">
                                <label>Legalitas</label>
                                <textarea name="legalitas" class="form-control"><?= htmlspecialchars($tentangkami['legalitas'], ENT_QUOTES, 'UTF-8') ?></textarea>
                            </div>

                            <div class="form-group">
                                <label>Kontak</label>
                                <input type="text" name="kontak" value="<?= htmlspecialchars($tentangkami['kontak'], ENT_QUOTES, 'UTF-8') ?>" class="form-control">
                            </div>

                            <div class="form-group">
                                <label>Gambar Profil</label><br>
                                <?php if (!empty($tentangkami['gambar_profil'])): ?>
                                    <img src="<?= htmlspecialchars(base_url('assets/datakoperasi/tentangkami/' . $tentangkami['gambar_profil']), ENT_QUOTES, 'UTF-8') ?>" width="200" class="mb-2">
                                <?php endif; ?>
                                <input type="file" name="gambar_profil" class="form-control">
                            </div>

                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
