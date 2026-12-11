<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Tentangkami extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if ($this->session->userdata('level') != "pegawai") {
            redirect('auth/loginPegawai', 'refresh');
        }
        $this->load->model('Tentangkami_model');
    }

    public function edit()
    {
        $data['title'] = 'Edit Tentang Kami';
        $data['tentangkami'] = $this->Tentangkami_model->getFirst();

        // 🔹 Jika ada submit POST → lakukan update
        if ($this->input->method() === 'post') {
            $id = $this->input->post('id');
            $tentang = $this->Tentangkami_model->get_by_id($id);

            $config['upload_path']   = './assets/datakoperasi/tentangkami/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['max_size']      = 2048;
            $config['file_name']     = time() . '_' . $_FILES['gambar_profil']['name'];

            $this->load->library('upload', $config);

            $gambar_baru = $tentang['gambar_profil']; // default gambar lama

            if (!empty($_FILES['gambar_profil']['name'])) {
                if ($this->upload->do_upload('gambar_profil')) {
                    // hapus gambar lama
                    if (!empty($tentang['gambar_profil']) && file_exists('./assets/datakoperasi/tentangkami/' . $tentang['gambar_profil'])) {
                        unlink('./assets/datakoperasi/tentangkami/' . $tentang['gambar_profil']);
                    }
                    $upload_data = $this->upload->data();
                    $gambar_baru = $upload_data['file_name'];
                } else {
                    $this->session->set_flashdata('message', '<div class="alert alert-danger">' . $this->upload->display_errors() . '</div>');
                    redirect('tentangkami/edit');
                }
            }

            $updateData = [
                'profil'        => $this->input->post('profil'),
                'visi'          => $this->input->post('visi'),
                'misi'          => $this->input->post('misi'),
                'legalitas'     => $this->input->post('legalitas'),
                'kontak'        => $this->input->post('kontak'),
                'gambar_profil' => $gambar_baru
            ];

            $this->Tentangkami_model->update($id, $updateData);
            $this->session->set_flashdata('message', '<div class="alert alert-success">Data berhasil diperbarui!</div>');

            redirect('tentangkami/edit');
        }

        // 🔹 Jika belum submit → tampilkan form edit
        $this->load->view('layout/pegawai/header', $data);
        $this->load->view('layout/pegawai/sidebar');
        $this->load->view('layout/pegawai/top');
        $this->load->view('tentangkami/edit', $data);
        $this->load->view('layout/pegawai/footer');
    }
}
