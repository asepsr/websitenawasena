<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Lupapassword extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('anggota_model');
        $this->load->model('lupapassword_model');
    }

    public function index()
    {
        redirect('lupapassword/tambahPertanyaanKeamanan');
    }

    public function tambahPertanyaanKeamanan()
    {
        if ($this->session->userdata('level') != "anggota") {
            redirect('auth/loginAnggota', 'refresh');
        }
        $this->load->model('Lupapassword_model');
        $cekSetPertanyaan = $this->Lupapassword_model->getStatus($this->session->userdata('id_anggota'));

        if ($cekSetPertanyaan) {
            redirect('anggota');
        }
        $data['title'] = 'Tambah Pertanyaan Keamanan Anggota';
        $this->load->view('layout/anggota/header', $data);
        $this->load->view('layout/anggota/sidebar');
        $this->load->view('layout/anggota/top');
        $this->load->view('lupapassword/index');
        $this->load->view('layout/anggota/footer');
    }

    public function prosesTambahPertanyaanKeamanan()
    {
        if ($this->session->userdata('level') != "anggota") {
            redirect('auth/loginAnggota', 'refresh');
        }
        $this->load->model('Lupapassword_model');
        $cekSetPertanyaan = $this->Lupapassword_model->getStatus($this->session->userdata('id_anggota'));

        if ($cekSetPertanyaan) {
            redirect('anggota');
        }
        $this->form_validation->set_rules('pertanyaankeamanan1', 'pertanyaankeamanan1', 'trim|required');
        $this->form_validation->set_rules('jawabankeamanan1', 'jawabankeamanan1', 'trim|required');
        $this->form_validation->set_rules('pertanyaankeamanan2', 'pertanyaankeamanan2', 'trim|required');
        $this->form_validation->set_rules('jawabankeamanan2', 'jawabankeamanan2', 'trim|required');

        if ($this->form_validation->run() == FALSE) {
            $data['title'] = 'Tambah Pertanyaan Keamanan Anggota';
            $this->load->view('layout/anggota/header', $data);
            $this->load->view('layout/anggota/sidebar');
            $this->load->view('layout/anggota/top');
            $this->load->view('lupapassword/index');
            $this->load->view('layout/anggota/footer');
        } else {
            $this->Lupapassword_model->tambahPertanyaan();
            $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">
            Pertanyaan Keamanan Telah Diset!
          </div>');
            redirect('anggota');
        }
    }

    public function reset()
    {
        $this->load->model('lupapassword_model');
        $blockedUntil = (int) $this->session->userdata('password_reset_blocked_until');
        if ($blockedUntil > time()) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">
            Terlalu banyak percobaan. Silakan coba kembali beberapa menit lagi.
          </div>');
            $data['title'] = 'Reset Password';
            $this->load->view('auth/anggota/header', $data);
            $this->load->view('lupapassword/resetpassword');
            return;
        } elseif ($blockedUntil > 0) {
            $this->session->unset_userdata(array('password_reset_attempts', 'password_reset_blocked_until'));
        }

        $this->form_validation->set_rules('emailorusername', 'emailorusername', 'trim|required');

        if ($this->form_validation->run() == FALSE) {
            $data['title'] = 'Reset Password';
            $this->load->view('auth/anggota/header', $data);
            $this->load->view('lupapassword/resetpassword');
        } else {
            $getEmailorUsername = $this->lupapassword_model->getPertanyaan($this->input->post('emailorusername'));
            if ($getEmailorUsername) {
                $row = $getEmailorUsername[0];
                $idAnggota = $row->id_anggota;
                $questions = $this->lupapassword_model->loadPertanyaan($idAnggota);
                if (empty($questions)) {
                    $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">
                    Reset password tidak tersedia. Silakan hubungi koperasi.
                  </div>');
                    redirect('lupapassword/reset');
                    return;
                }

                $this->session->set_userdata('password_reset_pending_id', (int) $idAnggota);
                $this->session->set_userdata('password_reset_pending_at', time());
            } else {
                $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">
                Username dan Email tidak ditemukan
              </div>');
                redirect('lupapassword/reset');
            }
            $data['loadPertanyaan'] = $questions;
            $data['title'] = 'Jawab Pertanyaan';
            $this->load->view('auth/anggota/header', $data);
            $this->load->view('lupapassword/pertanyaan', $data);
        }
    }

    public function cekJawaban()
    {
        $blockedUntil = (int) $this->session->userdata('password_reset_blocked_until');
        if ($blockedUntil > time()) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">
            Terlalu banyak percobaan. Silakan coba kembali beberapa menit lagi.
          </div>');
            redirect('lupapassword/reset');
            return;
        }

        $this->form_validation->set_rules('jawabankeamanan1', 'jawabankeamanan1', 'trim|required');
        $this->form_validation->set_rules('jawabankeamanan2', 'jawabankeamanan2', 'trim|required');

        $idAnggota = (int) $this->session->userdata('password_reset_pending_id');
        $startedAt = (int) $this->session->userdata('password_reset_pending_at');
        if ($idAnggota <= 0 || $startedAt <= 0 || time() - $startedAt > 600) {
            $this->clearPasswordResetState();
            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">
            Sesi reset password sudah berakhir. Silakan mulai kembali.
          </div>');
            redirect('lupapassword/reset');
        } elseif ($this->form_validation->run() == FALSE) {
            redirect('lupapassword/reset');
        } else {
            $answer1 = $this->input->post('jawabankeamanan1');
            $answer2 = $this->input->post('jawabankeamanan2');
            $cekJawaban = is_string($answer1) && is_string($answer2)
                ? $this->lupapassword_model->cekJawaban($idAnggota, $answer1, $answer2)
                : false;
            if ($cekJawaban) {
                $this->session->sess_regenerate(TRUE);
                $this->session->set_userdata('password_reset_verified_id', $idAnggota);
                $this->session->set_userdata('password_reset_verified_at', time());
                $this->session->unset_userdata(array(
                    'password_reset_pending_id',
                    'password_reset_pending_at',
                    'password_reset_attempts'
                ));
            } else {
                $attempts = (int) $this->session->userdata('password_reset_attempts') + 1;
                if ($attempts >= 5) {
                    $this->session->set_userdata('password_reset_attempts', $attempts);
                    $this->session->set_userdata('password_reset_blocked_until', time() + 600);
                    $this->session->unset_userdata(array(
                        'password_reset_pending_id',
                        'password_reset_pending_at',
                        'password_reset_verified_id',
                        'password_reset_verified_at'
                    ));
                } else {
                    $this->session->set_userdata('password_reset_attempts', $attempts);
                }
                $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">
                Jawaban anda salah!<br>Silahkan ulangi lagi atau urus ganti password ke koperasi.
              </div>');
                redirect('lupapassword/reset');
            }
            $data['id'] = $this->anggota_model->getAnggotaById($idAnggota);
            $data['title'] = 'Ubah Password';
            $this->load->view('auth/anggota/header', $data);
            $this->load->view('lupapassword/gantipasswordlama', $data);
        }
    }

    public function prosesUbahPassword()
    {
        if ($this->input->method(TRUE) !== 'POST') {
            show_404();
            return;
        }

        $idAnggota = (int) $this->session->userdata('password_reset_verified_id');
        $verifiedAt = (int) $this->session->userdata('password_reset_verified_at');
        if ($idAnggota <= 0 || $verifiedAt <= 0 || time() - $verifiedAt > 600) {
            $this->clearPasswordResetState();
            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">
            Sesi reset password sudah berakhir. Silakan mulai kembali.
          </div>');
            redirect('lupapassword/reset');
            return;
        }

        $this->form_validation->set_rules('password', 'Password', 'required|trim|min_length[10]', array(
            'min_length' => 'Password minimum 10 karakter.'
        ));
        if (!$this->form_validation->run()) {
            $data['id'] = $this->anggota_model->getAnggotaById($idAnggota);
            $data['title'] = 'Ubah Password';
            $this->load->view('auth/anggota/header', $data);
            $this->load->view('lupapassword/gantipasswordlama', $data);
            return;
        }

        $password = $this->input->post('password');
        if (!is_string($password) || !$this->anggota_model->ubahPasswordById($idAnggota, $password)) {
            log_message('error', 'Unable to complete a verified password reset.');
            show_error('Password tidak dapat diperbarui. Silakan coba kembali.', 500);
            return;
        }

        $this->clearPasswordResetState();
        $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">
                Password anda telah diganti, silahkan login.
              </div>');
        redirect('auth/loginAnggota');
    }

    private function clearPasswordResetState()
    {
        $this->session->unset_userdata(array(
            'password_reset_pending_id',
            'password_reset_pending_at',
            'password_reset_attempts',
            'password_reset_blocked_until',
            'password_reset_verified_id',
            'password_reset_verified_at'
        ));
    }
}
