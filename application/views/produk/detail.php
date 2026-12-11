<div class="content mt-3">
    <div class="animated fadeIn">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <strong>Detail Produk</strong>
                    </div>
                    <div class="card-body card-block">
                        <a href="<?= base_url('admin/produk'); ?>" class="btn btn-secondary btn-sm">
                            <i class="fa fa-arrow-left"></i> Back
                        </a>
                        <center>
                            <h1><?= $produk['nama']; ?></h1>
                            <br>
                            <?php if (!empty($produk['gambar'])): ?>
                                <img src="<?= base_url('assets/datakoperasi/produk/' . $produk['gambar']); ?>" width="40%" />
                            <?php else: ?>
                                <img src="<?= base_url('assets/datakoperasi/produk/imgnotav.png'); ?>" width="20%" />
                            <?php endif; ?>
                        </center>

                        <br>
                        <p style="white-space: pre-line; color:black; text-align: justify;">
                            <?= $produk['deskripsi']; ?>
                        </p>

                        <hr>
                        <i class="fa fa-tag"></i> <?= $produk['kategori']; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
