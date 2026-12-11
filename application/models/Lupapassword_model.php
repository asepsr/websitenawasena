<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Lupapassword_model extends CI_Model
{
    public function getStatus($id)
    {
        $query = $this->db->where('id_anggota', $id)->get('lupa_password');
        return $query->result_array();
    }

    public function tambahPertanyaan()
    {
        $data = [
            'id_anggota' => $this->session->userdata('id_anggota'),
            'pertanyaankeamanan1' => htmlspecialchars($this->input->post('pertanyaankeamanan1', true)),
            'jawabankeamanan1' => htmlspecialchars($this->input->post('jawabankeamanan1', true)),
            'pertanyaankeamanan2' => htmlspecialchars($this->input->post('pertanyaankeamanan2', true)),
            'jawabankeamanan2' => htmlspecialchars($this->input->post('jawabankeamanan2', true))
        ];
        $this->db->insert('lupa_password', $data);
    }

    public function getPertanyaan($emailorusername)
    {
        $query = $this->db
            ->from('anggota')
            ->group_start()
                ->where('username', $emailorusername)
                ->or_where('email', $emailorusername)
            ->group_end()
            ->limit(1)
            ->get();
        if ($query->num_rows() == 1) {
            return $query->result();
        } else {
            return false;
        }
    }

    public function loadPertanyaan($id)
    {
        $query = $this->db->where('id_anggota', $id)->get('lupa_password');
        return $query->result_array();
    }

    public function cekJawaban($id, $j1, $j2)
    {
        $query = $this->db
            ->where('id_anggota', $id)
            ->where('jawabankeamanan1', htmlspecialchars($j1, ENT_QUOTES, 'UTF-8'))
            ->where('jawabankeamanan2', htmlspecialchars($j2, ENT_QUOTES, 'UTF-8'))
            ->limit(1)
            ->get('lupa_password');
        if ($query->num_rows() == 1) {
            return $query->result();
        } else {
            return false;
        }
    }
}
