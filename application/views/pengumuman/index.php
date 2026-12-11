<div class="content mt-3">
    <div class="animated fadeIn">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <strong class="card-title">Data Berita & Informasi</strong>
                    </div>
                    <div class="card-body card-block">
                        <?= $this->session->flashdata('message'); ?>
                        <form action="" method="post" enctype="multipart/form-data" class="form-horizontal">
                            <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                            <div class="input-group">
                                <?php echo anchor('pengumuman/add', 'Tambah', array('class' => 'btn btn-info btn-sm')) ?>
                            </div>
                        </form>
                    </div>
                    <div class="card-body">
                        <table id="bootstrap-data-table-export" class="table table-striped table-bordered table-responsive-lg">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Judul</th>
                                    <th>Gambar</th>
                                    <th>Penulis</th>
                                    <th>Tanggal Post</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                foreach ($pengumuman as $pengumuman) : ?>
                                    <tr>
                                        <td><?= $no; ?></td>
                                        <td><?= htmlspecialchars($pengumuman['judul'], ENT_QUOTES, 'UTF-8') ?></td>

                                        <!-- Kolom gambar -->
                                        <td>
                                            <?php if ($pengumuman['header_gambar'] != 'Tidak Ada Gambar'): ?>
                                                <img src="<?= htmlspecialchars(base_url('assets/datakoperasi/pengumuman/' . $pengumuman['header_gambar']), ENT_QUOTES, 'UTF-8') ?>"
                                                    alt="gambar pengumuman"
                                                    width="120"
                                                    class="img-thumbnail">
                                            <?php else: ?>
                                                <span class="text-muted">Tidak ada gambar</span>
                                            <?php endif; ?>
                                        </td>

                                        <td><?= htmlspecialchars($pengumuman['nama_pegawai'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars($pengumuman['tanggal_post'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td>
                                            <a href="<?= base_url('pengumuman/detail/' . $pengumuman['id_pengumuman']) ?>" class="badge badge-info btn-small"><i class="fa fa-eye"></i> Detail</a>
                                            <a href="<?= base_url('pengumuman/edit/' . $pengumuman['id_pengumuman']) ?>" class="badge badge-primary btn-small"><i class="fa fa-edit"></i> Edit</a>
                                            <form action="<?= base_url('pengumuman/delete/' . $pengumuman['id_pengumuman']) ?>" method="post" style="display:inline" onsubmit="return confirm('Apakah anda yakin ingin menghapus pengumuman ini?')">
                                                <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                                                <button type="submit" class="badge badge-danger btn-small"><i class="fa fa-trash"></i> Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php $no++; endforeach; ?>
                            </tbody>

                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div><!-- .animated -->
</div><!-- .content -->
