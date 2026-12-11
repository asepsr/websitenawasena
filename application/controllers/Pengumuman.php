
   <?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pengumuman extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if ($this->session->userdata('level') != "pegawai") {
            redirect('auth/loginPegawai', 'refresh');
        }
        $this->load->model('pengumuman_model');
    }

    public function index()
    {
        $data['title'] = 'Data Berita dan Informasi';

        // baca ?urut=terlama|terbaru (default: terbaru)
        $urut  = $this->input->get('urut') ?: 'terbaru';
        $order = ($urut === 'terlama') ? 'ASC' : 'DESC';

        // ambil data sesuai urutan
        $data['pengumuman']    = $this->pengumuman_model->getAllPengumuman($order);
        $data['selected_urut'] = $urut;

        $this->load->view('layout/pegawai/header', $data);
        $this->load->view('layout/pegawai/sidebar');
        $this->load->view('layout/pegawai/top');
        $this->load->view('pengumuman/index'); // pastikan view baca $selected_urut
        $this->load->view('layout/pegawai/footer');
    }
    public function add()
    {
        $this->form_validation->set_rules('judul', 'judul', 'required');
        $this->form_validation->set_rules('isi', 'isi', 'required');
        if ($this->form_validation->run() == FALSE) {
            $data['title'] = 'Tambah Berita';
            $this->load->view('layout/pegawai/header', $data);
            $this->load->view('layout/pegawai/sidebar');
            $this->load->view('layout/pegawai/top');
            $this->load->view('pengumuman/tambah');
            $this->load->view('layout/pegawai/footer');
        } else {
            $this->pengumuman_model->save();
            $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">
           Sukses Menambah Berita
          </div>');
            redirect('pengumuman/index');
        }
    }
    public function detail($id)
    {
        $data['title'] = 'Detail Berita';
        $data['pengumuman'] = $this->pengumuman_model->getPengumumanById($id);
        $this->load->view('layout/pegawai/header', $data);
        $this->load->view('layout/pegawai/sidebar');
        $this->load->view('layout/pegawai/top');
        $this->load->view('pengumuman/detail');
        $this->load->view('layout/pegawai/footer');
    }
    public function edit($id)
    {
        $data['title'] = 'Edit Berita';
        $data['pengumuman'] = $this->pengumuman_model->getPengumumanById($id);
        $this->load->view('layout/pegawai/header', $data);
        $this->load->view('layout/pegawai/sidebar');
        $this->load->view('layout/pegawai/top');
        $this->load->view('pengumuman/edit');
        $this->load->view('layout/pegawai/footer');
    }

    public function prosesEdit()
    {
        $this->form_validation->set_rules('judul', 'judul', 'required');
        $this->form_validation->set_rules('isi', 'isi', 'required');
        if ($this->form_validation->run() == FALSE) {
            redirect('pegawai');
            // redirect('pengumuman/edit/' . $this->input->post('id_pengumuman'));
        } else {
            $this->pengumuman_model->update();
            $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">
           Sukses Mengedit Berita
          </div>');
            redirect('pengumuman/index');
        }
    }
    public function delete($id)
    {
        if ($this->input->method(TRUE) !== 'POST') {
            show_error('Metode tidak diizinkan.', 405);
            return;
        }

        $this->pengumuman_model->delete($id);
        $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">
           Sukses Menghapus Berita.
          </div>');
        redirect('pengumuman/index');
    }
}
