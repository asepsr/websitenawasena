<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Produk_model extends CI_Model
{
    private $table = 'produk';

    public function getAllProduk()
    {
        return $this->db->order_by('created_at','DESC')->get($this->table)->result_array();
    }

    public function getProdukById($id)
    {
        return $this->db->get_where($this->table, ['id' => (int)$id])->row_array();
    }

    public function save()
    {
        $data = [
            'nama'       => $this->input->post('nama', TRUE),
            'kategori'   => $this->input->post('kategori', TRUE),
            'deskripsi'  => $this->input->post('deskripsi', TRUE),
            // kolom baru (optional)
            'definisi'   => $this->input->post('definisi', TRUE) ?: NULL,
            'syarat'     => $this->input->post('syarat', TRUE)   ?: NULL,
            'benefit'    => $this->input->post('benefit', TRUE)  ?: NULL,
        ];

        // jika ada upload gambar (opsional)
        if (!empty($_FILES['gambar']['name'])) {
            $data['gambar'] = $this->_uploadGambar();
        }

        return $this->db->insert($this->table, $data);
    }

    public function update()
    {
        $id = (int)$this->input->post('id');
        $data = [
            'nama'       => $this->input->post('nama', TRUE),
            'kategori'   => $this->input->post('kategori', TRUE),
            'deskripsi'  => $this->input->post('deskripsi', TRUE),
            'definisi'   => $this->input->post('definisi', TRUE) ?: NULL,
            'syarat'     => $this->input->post('syarat', TRUE)   ?: NULL,
            'benefit'    => $this->input->post('benefit', TRUE)  ?: NULL,
        ];

        // jika ganti gambar (opsional)
        if (!empty($_FILES['gambar']['name'])) {
            $data['gambar'] = $this->_uploadGambar();
        }

        return $this->db->update($this->table, $data, ['id' => $id]);
    }

    public function delete($id)
    {
        return $this->db->delete($this->table, ['id' => (int)$id]);
    }

    private function _uploadGambar()
    {
        $config['upload_path']   = './assets/datakoperasi/produk/';
        $config['allowed_types'] = 'jpg|jpeg|png|webp';
        $config['encrypt_name']  = TRUE;
        $this->load->library('upload', $config);

        if ($this->upload->do_upload('gambar')) {
            return $this->upload->data('file_name');
        }
        // kalau gagal, diamkan saja (tidak ubah gambar)
        return null;
    }
}
