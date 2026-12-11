<div class="sufee-login d-flex align-content-center flex-wrap">
    <div class="container">
        <div class="login-content">
            <div class="login-form">
                <form action="<?= base_url() ?>lupapassword/cekJawaban" method="POST">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                    <div class="form-group">
                        <center><label style="font-weight: bold;">Jawab Pertanyaan Untuk Mereset Password</label></center>
                        <?= $this->session->flashdata('message'); ?><br>
                        <?php foreach ($loadPertanyaan as $load) {
                        ?>
                            <label class="font-weight-bold">Pertanyaan</label><br>
                            <label class="font-weight-bold">1. <?= htmlspecialchars($load['pertanyaankeamanan1'], ENT_QUOTES, 'UTF-8') ?></label>
                            <input type="text" name="jawabankeamanan1" class="form-control" placeholder="Masukkan Jawaban" autofocus required>
                            <label class="font-weight-bold">2. <?= htmlspecialchars($load['pertanyaankeamanan2'], ENT_QUOTES, 'UTF-8') ?></label>
                            <input type="text" name="jawabankeamanan2" class="form-control" placeholder="Masukkan Jawaban" required>
                        <?php
                        } ?>
                    </div>
                    <button type="submit" class="btn btn-success">Cek Jawaban <i class="fa fa-flag"></i></button>
                </form>
            </div>
        </div>
    </div>
</div>

</body>

</html>