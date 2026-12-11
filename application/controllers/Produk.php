<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Produk extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if ($this->session->userdata('level') != "pegawai") {
            redirect('auth/loginPegawai', 'refresh');
        }
        $this->load->model('produk_model');
    }

    public function index()
    {
        $data['title'] = 'Data Produk';
        $data['produk'] = $this->produk_model->getAllProduk();
        $this->load->view('layout/pegawai/header', $data);
        $this->load->view('layout/pegawai/sidebar');
        $this->load->view('layout/pegawai/top');
        $this->load->view('produk/index', $data);
        $this->load->view('layout/pegawai/footer');
    }

   public function add()
{
    $this->form_validation->set_rules('nama', 'Nama', 'required');
    $this->form_validation->set_rules('kategori', 'Kategori', 'required');
    $this->form_validation->set_rules('deskripsi', 'Deskripsi', 'required');
    // definisi/syarat/benefit optional – tidak perlu rules

    if ($this->form_validation->run() == FALSE) {
        $data['title'] = 'Tambah Produk';
        $this->load->view('layout/pegawai/header', $data);
        $this->load->view('layout/pegawai/sidebar');
        $this->load->view('layout/pegawai/top');
        $this->load->view('produk/tambah');
        $this->load->view('layout/pegawai/footer');
    } else {
        $this->produk_model->save();
        $this->session->set_flashdata('message','<div class="alert alert-success">Produk berhasil ditambahkan</div>');
        redirect('admin/produk');
    }
}

    public function edit($id)
    {
        $data['title'] = 'Edit Produk';
        $data['produk'] = $this->produk_model->getProdukById($id);

        $this->load->view('layout/pegawai/header', $data);
        $this->load->view('layout/pegawai/sidebar');
        $this->load->view('layout/pegawai/top');
        $this->load->view('produk/edit', $data);
        $this->load->view('layout/pegawai/footer');
    }

   public function prosesEdit()
    {
        $this->form_validation->set_rules('nama', 'Nama', 'required');
        $this->form_validation->set_rules('kategori', 'Kategori', 'required');
        $this->form_validation->set_rules('deskripsi', 'Deskripsi', 'required');

        if ($this->form_validation->run() == FALSE) {
            redirect('admin/produk');
        } else {
            $this->produk_model->update();
            $this->session->set_flashdata('message','<div class="alert alert-success">Produk berhasil diupdate</div>');
            redirect('admin/produk');
        }
    }

    public function delete($id)
    {
        if ($this->input->method(TRUE) !== 'POST') {
            show_error('Metode tidak diizinkan.', 405);
            return;
        }

        $this->produk_model->delete($id);
        $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">Produk berhasil dihapus</div>');
        redirect('admin/produk');
    }

    public function detail($id)
{
    $data['title']  = 'Detail Produk';
    $data['produk'] = $this->produk_model->getProdukById($id); // konsisten pakai produk_model

    if (!$data['produk']) show_404();

    $this->load->view('layout/pegawai/header', $data);
    $this->load->view('layout/pegawai/sidebar');
    $this->load->view('layout/pegawai/top');
    $this->load->view('produk/detail', $data);
    $this->load->view('layout/pegawai/footer');
}

}
