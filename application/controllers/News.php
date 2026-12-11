<?php
defined('BASEPATH') or exit('No direct script access allowed');

class News extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('News_model'); // model publik
    }

    // LIST publik
    public function index()
    {
        $data['title'] = 'Berita & Informasii';
        $data['pengumuman'] = $this->News_model->all();

        // pakai header/footer frontend (bukan admin)
        $this->load->view('layout/home/header', $data);
        $this->load->view('pengumuman', $data);           // view list publik
        $this->load->view('layout/home/footer');
    }

    // DETAIL publik
    public function detail($id)
    {
        $row = $this->News_model->find($id);
        if (!$row) { show_404(); }

        $data['title']  = $row['judul'];
        $data['detail'] = $row;

        $this->load->view('layout/home/header', $data);
        $this->load->view('pengumuman_detail', $data);    // view detail publik
        $this->load->view('layout/home/footer');
    }
}
