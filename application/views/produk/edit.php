<div class="content mt-3">
    <div class="animated fadeIn">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <strong>Edit Produk</strong>
                    </div>
                    <div class="card-body card-block">
                        <?php if (validation_errors()): ?>
                            <div class="alert alert-danger" role="alert">
                                <?= validation_errors() ?>
                            </div>
                        <?php endif; ?>

                        <form action="<?= base_url('admin/produk/prosesEdit') ?>" method="post">
                            <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                            <input type="hidden" name="id" value="<?= $produk['id']; ?>">

                            <!-- Nama Produk -->
                            <div class="row form-group">
                                <div class="col col-md-3">
                                    <label for="nama" class="form-control-label">Nama Produk</label>
                                </div>
                                <div class="col-12 col-md-9">
                                    <input type="text" 
                                           id="nama" 
                                           name="nama" 
                                           value="<?= $produk['nama']; ?>" 
                                           class="form-control" 
                                           required 
                                           placeholder="Masukkan nama produk">
                                </div>
                            </div>

                            <!-- Kategori Produk -->
                            <div class="row form-group">
                                <div class="col col-md-3">
                                    <label for="kategori" class="form-control-label">Kategori</label>
                                </div>
                                <div class="col-12 col-md-9">
                                    <select name="kategori" id="kategori" class="form-control" required>
                                        <option value="">-- Pilih Kategori --</option>
                                        <option value="Simpanan" <?= ($produk['kategori'] == 'Simpanan') ? 'selected' : '' ?>>Simpanan</option>
                                        <option value="Pembiayaan" <?= ($produk['kategori'] == 'Pembiayaan') ? 'selected' : '' ?>>Pembiayaan</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Deskripsi Produk -->
                            <div class="row form-group">
                                <div class="col col-md-3">
                                    <label for="deskripsi" class="form-control-label">Deskripsi</label>
                                </div>
                                <div class="col-12 col-md-9">
                                    <textarea name="deskripsi" 
                                              id="deskripsi" 
                                              rows="8" 
                                              class="form-control" 
                                              placeholder="Tuliskan deskripsi produk" 
                                              required><?= $produk['deskripsi']; ?></textarea>
                                </div>
                            </div>
                            <!-- Syarat -->
                                <div class="row form-group">
                                <div class="col col-md-3"><label for="syarat" class="form-control-label">Syarat</label></div>
                                <div class="col-12 col-md-9">
                                    <textarea id="syarat" name="syarat" rows="6" class="form-control"
                                    placeholder="Satu baris untuk satu poin"><?= htmlspecialchars($produk['syarat'] ?? '') ?></textarea>
                                </div>
                                </div>

                                <!-- Benefit -->
                                <div class="row form-group">
                                <div class="col col-md-3"><label for="benefit" class="form-control-label">Benefit</label></div>
                                <div class="col-12 col-md-9">
                                    <textarea id="benefit" name="benefit" rows="6" class="form-control"
                                    placeholder="Satu baris untuk satu poin"><?= htmlspecialchars($produk['benefit'] ?? '') ?></textarea>
                                </div>
                                </div>
                            <!-- Tombol -->
                            <div class="text-center">
                                <a href="<?= base_url('admin/produk'); ?>" class="btn btn-secondary btn-sm">
                                    <i class="fa fa-arrow-left"></i> Back
                                </a>
                                <button type="submit" name="submit" class="btn btn-success btn-sm">
                                    <i class="fa fa-save"></i> Simpan Perubahan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
