<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Home_model extends CI_Model
{
    public function getAllPengumuman()
    {
        $query = $this->db->query("SELECT * FROM pengumuman peng JOIN pegawai p ON peng.id_pegawai=p.id_pegawai");
        return $query->result_array();
    }
    public function getPengumumanById($id)
    {
        $query = $this->db->query("SELECT * FROM pengumuman peng JOIN pegawai p ON peng.id_pegawai=p.id_pegawai where peng.id_pengumuman = ?", array($id));
        return $query->result_array();
    }
    public function getAllProduk()
    {
        return $this->db->get('produk')->result_array();
    }

    public function getProdukById($id)
    {
        $this->db->select('p.*, d.definisi, d.syarat, d.benefit, d.gambar1, d.gambar2');
        $this->db->from('produk p');
        $this->db->join('produk_detail d', 'p.id = d.produk_id', 'left');
        $this->db->where('p.id', $id);
        return $this->db->get()->row_array();
    }
   public function getTentangKami()
    {
        return $this->db->get('tentangkami')->row_array(); // ambil 1 baris (karena datanya tunggal)
    }

    public function updateTentangKami($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('tentangkami', $data);
    }
    public function produk()
    {
        $this->load->model('Produk_model'); // <- penting

        // ?kategori=all|Simpanan|Pembiayaan|Pinjaman
        $req = $this->input->get('kategori', true);
        $map = [
            'all' => 'all', 'All' => 'all', 'semua' => 'all', 'Semua' => 'all',
            'Simpanan' => 'Simpanan', 'simpanan' => 'Simpanan',
            'Pembiayaan' => 'Pembiayaan', 'pembiayaan' => 'Pembiayaan',
            'Pinjaman' => 'Pembiayaan', 'pinjaman' => 'Pembiayaan'
        ];
        $selected = $map[$req] ?? 'all';

        // Ambil data terfilter (server-side)
        if (method_exists($this->Produk_model, 'getProdukByKategori')) {
            $produk = $this->Produk_model->getProdukByKategori($selected);
        } else {
            // Fallback kalau method di atas belum ditambah
            $all = $this->Produk_model->getAllProduk();
            $produk = ($selected === 'all') ? $all : array_values(array_filter($all, function($p) use ($selected){
                return isset($p['kategori']) && $p['kategori'] === $selected;
            }));
        }

        $data['title']             = 'Produk & Layanan';
        $data['selected_kategori'] = $selected;
        $data['produk']            = $produk;

        $this->load->view('templates/header', $data);
        $this->load->view('home/produk', $data);
        $this->load->view('templates/footer');
    }

}
