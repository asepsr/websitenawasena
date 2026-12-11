<div class="content mt-3">
    <div class="animated fadeIn">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <strong class="card-title">Data Produk</strong>
                    </div>
                    <div class="card-body card-block">
                        <?= $this->session->flashdata('message'); ?>
                        <form action="" method="post" enctype="multipart/form-data" class="form-horizontal">
                            <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                            <div class="input-group">
                                <?php echo anchor('admin/produk/add', 'Tambah', array('class' => 'btn btn-info btn-sm')) ?>
                            </div>
                        </form>
                    </div>
                    <div class="card-body">
                        <table id="bootstrap-data-table-export" class="table table-striped table-bordered table-responsive-lg">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Produk</th>
                                    <th>Kategori</th>
                                    <th>Deskripsi</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; foreach ($produk as $pd): ?>
                                    <tr>
                                        <td><?= $no++; ?></td>
                                        <td><?= $pd['nama']; ?></td>
                                        <td><?= $pd['kategori']; ?></td>
                                        <td><?= substr($pd['deskripsi'], 0, 80); ?>...</td>
                                        <td>
                                            <a href="<?= base_url('admin/produk/detail/' . $pd['id']) ?>" class="badge badge-info btn-small">
                                                <i class="fa fa-eye"></i> Detail
                                            </a>
                                            <a href="<?= base_url('admin/produk/edit/' . $pd['id']) ?>" class="badge badge-primary btn-small">
                                                <i class="fa fa-edit"></i> Edit
                                            </a>
                                            <form action="<?= base_url('admin/produk/delete/' . $pd['id']) ?>" method="post" style="display:inline" onsubmit="return confirm('Apakah anda yakin ingin menghapus produk ini?')">
                                                <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                                                <button type="submit" class="badge badge-danger btn-small"><i class="fa fa-trash"></i> Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div><!-- .animated -->
</div><!-- .content -->
