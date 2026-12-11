<?php
defined('BASEPATH') or exit('No direct script access allowed');

class News_model extends CI_Model
{
    // list untuk publik
    public function all()
    {
        return $this->db->select('peng.*, p.nama_pegawai')
            ->from('pengumuman peng')
            ->join('pegawai p', 'peng.id_pegawai = p.id_pegawai', 'left')
            ->order_by('peng.tanggal_post', 'DESC')
            ->get()->result_array();
    }

    // detail satu baris
    public function find($id)
    {
        return $this->db->select('peng.*, p.nama_pegawai')
            ->from('pengumuman peng')
            ->join('pegawai p', 'peng.id_pegawai = p.id_pegawai', 'left')
            ->where('peng.id_pengumuman', (int)$id)
            ->limit(1)
            ->get()->row_array();
    }
}
