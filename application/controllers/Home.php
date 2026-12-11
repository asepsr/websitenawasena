<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Home extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('home_model');
    }

    private function mapKategori($raw)
    {
        $map = [
            'all' => 'all', 'All' => 'all', 'semua' => 'all', 'Semua' => 'all',
            'Simpanan' => 'Simpanan', 'simpanan' => 'Simpanan', 'Funding' => 'Simpanan', 'funding' => 'Simpanan',
            'Pembiayaan' => 'Pembiayaan', 'pembiayaan' => 'Pembiayaan',
            'Lending' => 'Pembiayaan', 'lending' => 'Pembiayaan',
            'Pinjaman' => 'Pembiayaan', 'pinjaman' => 'Pembiayaan',
        ];
        return $map[$raw] ?? 'all';
    }

    // 🔹 Halaman Beranda
    public function index()
    {
        $data['title']  = 'Koperasi NSB';
        $data['produk'] = $this->home_model->getAllProduk();

        $this->load->view('home/layout/header', $data);
        $this->load->view('home/index', $data);
        $this->load->view('home/layout/footer');
    }

    // 🔹 Halaman Pengumuman
    // 🔹 Halaman Pengumuman (LIST & DETAIL)
public function pengumuman($id = null)
{
    $data['title'] = 'Berita & Informasi - Koperasi NSB';

    if ($id === null) {
        // LIST
        $data['pengumuman'] = $this->home_model->getAllPengumuman();
        $this->load->view('home/layout/header', $data);
        $this->load->view('home/pengumuman', $data);
        $this->load->view('home/layout/footer');
        return;
    }

    // DETAIL
    $row = $this->home_model->getPengumumanById((int)$id);

    // Antisipasi bila model mengembalikan result_array()
    if (is_array($row) && isset($row[0])) {
        $row = $row[0];
    }

    if (empty($row)) {
        show_404();
    }

    $data['title']  = 'Detail Berita & Informasi - '.$row['judul'];
    $data['detail'] = $row;

    $this->load->view('home/layout/header', $data);
    $this->load->view('home/pengumuman_detail', $data);
    $this->load->view('home/layout/footer');
}


    // 🔹 Halaman Produk
    // application/controllers/Home.php
// application/controllers/Home.php
   public function produk()
    {
        $sel = $this->mapKategori($this->input->get('kategori', true) ?? 'all');

        // ⬅️ INI PENTING: selalu ambil SEMUA produk
        $all = $this->home_model->getAllProduk();

        $data['title']             = 'Produk & Layanan';
        $data['selected_kategori'] = $sel;
        $data['produk']            = $all; // kirim all, jangan subset

        $this->load->view('home/layout/header', $data);
        $this->load->view('home/produk', $data);
        $this->load->view('home/layout/footer');
    }



    // 🔹 Detail Produk
    public function produk_detail($id)
    {
        $data['title'] = 'Detail Produk';

        // Ambil produk utama
        $data['produk'] = $this->db->get_where('produk', ['id' => $id])->row_array();

        // Ambil detail produk
        $data['produk_detail'] = $this->db->get_where('produk_detail', ['produk_id' => $id])->row_array();

        $this->load->view('home/layout/header', $data);
        $this->load->view('home/produk_detail', $data);
        $this->load->view('home/layout/footer');
    }

    // 🔹 Halaman Tentang Kami
    public function tentangkami()
{
    $data['title'] = 'Tentang Kami - Koperasi NSB';
    $data['tentangkami'] = $this->home_model->getTentangKami();

    $this->load->view('home/layout/header', $data);
    $this->load->view('home/tentangkami', $data);
    $this->load->view('home/layout/footer');
}

    public function redirectTentangKami()
    {
        redirect('tentangkami', 'location', 301);
    }

    public function redirectHome()
    {
        redirect(base_url(), 'location', 301);
    }

    public function redirectPengumuman($id = NULL)
    {
        $uri = 'pengumuman';
        if ($id !== NULL) {
            $uri .= '/' . (int) $id;
        } else {
            $sort = $this->input->get('urut', TRUE);
            if (is_string($sort) && in_array($sort, array('terlama', 'terbaru'), TRUE)) {
                $uri .= '?urut=' . rawurlencode($sort);
            }
        }

        redirect($uri, 'location', 301);
    }

    public function redirectProduk()
    {
        $uri = 'produk';
        $category = $this->input->get('kategori', TRUE);
        if (is_string($category) && $category !== '') {
            $uri .= '?kategori=' . rawurlencode($this->mapKategori($category));
        }

        redirect($uri, 'location', 301);
    }

    public function redirectProdukDetail($id)
    {
        redirect('produk/' . (int) $id, 'location', 301);
    }

}
