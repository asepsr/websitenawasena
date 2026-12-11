<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pengumuman_model extends CI_Model
{
    // urutan default: terbaru (DESC)
    public function getAllPengumuman($order = 'DESC')
    {
        // whitelist biar aman
        $order = strtoupper($order) === 'ASC' ? 'ASC' : 'DESC';

        $this->db->select('peng.*, p.*');
        $this->db->from('pengumuman peng');
        $this->db->join('pegawai p', 'peng.id_pegawai = p.id_pegawai');
        $this->db->order_by('peng.tanggal_post', $order);
        return $this->db->get()->result_array();
    }

    public function getPengumumanById($id)
    {
        // (opsional) lebih aman pakai binding:
        $this->db->select('peng.*, p.*');
        $this->db->from('pengumuman peng');
        $this->db->join('pegawai p', 'peng.id_pegawai = p.id_pegawai');
        $this->db->where('peng.id_pengumuman', (int)$id);
        return $this->db->get()->result_array();
    }
    public function save()
{
    $data = [
        "id_pegawai"    => $this->session->userdata('id_pegawai'),
        "judul"         => $this->input->post('judul'),
        "isi"           => $this->input->post('isi'),
        "tanggal_post"  => date("Y-m-d H:i:s")
    ];

    // Default gambar
    $data['header_gambar'] = 'Tidak Ada Gambar';

    if (!empty($_FILES['header_gambar']['name'])) {
        $file_name = $_FILES['header_gambar']['name'];
        $newfile_name = str_replace(' ', '', $file_name);
        $newName = date('dmYHis') . $newfile_name;

        $config['upload_path']   = './assets/datakoperasi/pengumuman/';
        $config['allowed_types'] = 'jpg|png|jpeg';
        $config['file_name']     = $newName;
        $config['max_size']      = 5100;

        $this->load->library('upload', $config);

        if ($this->upload->do_upload('header_gambar')) {
            $data['header_gambar'] = $newName;
        } else {
            // Debug kalau gagal
            log_message('error', $this->upload->display_errors());
        }
    }

    return $this->db->insert('pengumuman', $data);
}


    public function update()
    {
        $pathPengumuman = "assets/datakoperasi/pengumuman/";
        $id = $this->input->post('id_pengumuman');
        $getDataGambar = $this->db->query("SELECT * FROM pengumuman WHERE id_pengumuman = ?", array($id));
        $gambar = $getDataGambar->row_array();
        if (!$gambar) {
            return false;
        }
        $header_gambar = $gambar['header_gambar'];
        if (empty($_FILES['header_gambar']['name'])) {
            $data = [
                "id_pegawai" => $this->session->userdata('id_pegawai'),
                "judul" => $this->input->post('judul'),
                "isi" => $this->input->post('isi'),
                "tanggal_post" => date("Y-m-d H:i:s")
            ];
            $this->db->where('id_pengumuman', $id);
            $this->db->update('pengumuman', $data);
        } else {
            $file_name = $_FILES['header_gambar']['name'];
            $newfile_name = str_replace(' ', '', $file_name);
            $config['upload_path']          = './assets/datakoperasi/pengumuman';
            $config['allowed_types']        = 'jpg|png';
            $newName = date('Y-m-d H:i:s') . $newfile_name;
            $config['file_name']         = $newName;
            $config['max_size']             = 5100;
            $this->load->library('upload', $config);
            $this->upload->initialize($config);
            if ($this->upload->do_upload('header_gambar')) {
                if ($header_gambar != "Tidak Ada Gambar") {
                    unlink($pathPengumuman . $header_gambar);
                }
                $this->upload->data('file_name');
                $data = [
                    "id_pegawai" => $this->session->userdata('id_pegawai'),
                    "judul" => $this->input->post('judul'),
                    "isi" => $this->input->post('isi'),
                    "header_gambar" => $newName,
                    "tanggal_post" => date("Y-m-d H:i:s")
                ];

                $this->db->where('id_pengumuman', $id);
                $this->db->update('pengumuman', $data);
            } else {
                $error = array('error' => $this->upload->display_errors());
                return $this->session->set_flashdata('error', $error['error']);
            }
        }
    }

    public function delete($id)
    {
        $pathPengumuman = "assets/datakoperasi/pengumuman/";
        $getDataGambar = $this->db->query("SELECT * FROM pengumuman WHERE id_pengumuman = ?", array($id));
        $gambar = $getDataGambar->row_array();
        if (!$gambar) {
            return false;
        }
        $header_gambar = $gambar['header_gambar'];

        if ($header_gambar != "Tidak Ada Gambar") {
            unlink($pathPengumuman . $header_gambar);
        }

        $this->db->where('id_pengumuman', $id);
        $this->db->delete('pengumuman');
    }
}
