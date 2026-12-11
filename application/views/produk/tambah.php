<div class="content mt-3">
    <div class="animated fadeIn">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <strong>Tambah Produk</strong>
                    </div>
                    <div class="card-body card-block">
                        <form action="<?= base_url("admin/produk/add") ?>" method="post" enctype="multipart/form-data">
                            <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                            
                            <!-- Nama Produk -->
                            <div class="row form-group">
                                <div class="col col-md-3">
                                    <label class="form-control-label">Nama Produk</label>
                                </div>
                                <div class="col-12 col-md-9">
                                    <input type="text" required 
                                           class="form-control <?= form_error('nama') ? 'is-invalid' : '' ?>" 
                                           name="nama" placeholder="Nama Produk">
                                    <div class="invalid-feedback">
                                        <?= form_error('nama') ?>
                                    </div>
                                </div>
                            </div>

                            <!-- Kategori -->
                            <div class="row form-group">
                                <div class="col col-md-3">
                                    <label class="form-control-label">Kategori</label>
                                </div>
                                <div class="col-12 col-md-9">
                                    <select name="kategori" class="form-control <?= form_error('kategori') ? 'is-invalid' : '' ?>" required>
                                        <option value="">-- Pilih Kategori --</option>
                                        <option value="Simpanan">Simpanan</option>
                                        <option value="Pembiayaan">Pembiayaan</option>
                                    </select>
                                    <div class="invalid-feedback">
                                        <?= form_error('kategori') ?>
                                    </div>
                                </div>
                            </div>

                            <!-- Deskripsi -->
                            <div class="row form-group">
                                <div class="col col-md-3">
                                    <label class="form-control-label">Deskripsi</label>
                                </div>
                                <div class="col-12 col-md-9">
                                    <textarea rows="6" class="form-control <?= form_error('deskripsi') ? 'is-invalid' : '' ?>" 
                                              required name="deskripsi" placeholder="Deskripsi Produk"></textarea>
                                    <div class="invalid-feedback">
                                        <?= form_error('deskripsi') ?>
                                    </div>
                                </div>
                            </div>

                            <!-- Syarat (tiap baris = 1 poin) -->
                                <div class="row form-group">
                                <div class="col col-md-3"><label class="form-control-label">Syarat</label></div>
                                <div class="col-12 col-md-9">
                                    <textarea rows="6" class="form-control" name="syarat" placeholder="Tulis syarat, satu baris untuk satu poin"></textarea>
                                    <small class="form-text text-muted">Contoh:
                                    <br/>• Fotokopi KTP
                                    <br/>• Usia minimal 21 tahun
                                    <br/>• Mengisi formulir pengajuan
                                    </small>
                                </div>
                                </div>

                                <!-- Benefit (tiap baris = 1 poin) -->
                                <div class="row form-group">
                                <div class="col col-md-3"><label class="form-control-label">Benefit</label></div>
                                <div class="col-12 col-md-9">
                                    <textarea rows="6" class="form-control" name="benefit" placeholder="Tulis benefit, satu baris untuk satu poin"></textarea>
                                </div>
                                </div>
                            <!-- Tombol -->
                            <div class="text-center">
                                <a href="<?= base_url('admin/produk') ?>" class="btn btn-secondary btn-sm">
                                    <i class="fa fa-arrow-left"></i> Back
                                </a>
                                <button type="submit" name="submit" class="btn btn-success btn-sm">
                                    Submit Produk
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
