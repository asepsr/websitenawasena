<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Tentangkami_model extends CI_Model
{
    private $table = 'tentangkami'; // sesuaikan dengan nama tabel kamu

    // ambil data pertama (karena isinya cuma 1 row untuk Tentang Kami)
    public function getFirst()
    {
        return $this->db->get($this->table)->row_array();
    }

    // ambil data berdasarkan id
    public function get_by_id($id)
    {
        return $this->db->get_where($this->table, ['id' => $id])->row_array();
    }

    // update data berdasarkan id
    public function update($id, $data)
    {
        return $this->db->where('id', $id)->update($this->table, $data);
    }
}
