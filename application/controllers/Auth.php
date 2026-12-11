<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Auth extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('auth_model');
        $this->config->load('turnstile', TRUE);
    }

    public function index()
    {
        redirect('login', 'refresh');
    }

    public function login()
    {
        $role = $this->input->get('role', TRUE);
        if ($role !== NULL) {
            if (is_string($role) && in_array($role, array('anggota', 'pegawai'), TRUE)) {
                $this->session->set_flashdata('login_role', $role);
            }
            redirect('login', 'location', 302);
            return;
        }

        $role = $this->session->flashdata('login_role');
        $this->showLogin($role);
    }

    public function loginPegawai()
    {
        $this->session->set_flashdata('login_role', 'pegawai');
        redirect('login', 'refresh');
    }

    public function loginAnggota()
    {
        $this->session->set_flashdata('login_role', 'anggota');
        redirect('login', 'refresh');
    }

    private function showLogin($role)
    {
        if ($this->session->userdata('level') == "pegawai") {
            redirect('pegawai', 'refresh');
        } elseif ($this->session->userdata('level') == "anggota") {
            redirect('anggota', 'refresh');
        }

        $data['role'] = is_string($role) && in_array($role, array('anggota', 'pegawai'), TRUE)
            ? $role
            : 'anggota';
        $data['title'] = 'Login';
        $data['turnstileSiteKey'] = $this->config->item('site_key', 'turnstile');
        $data['turnstileConfigured'] = $data['turnstileSiteKey'] !== ''
            && $this->config->item('secret_key', 'turnstile') !== '';
        $this->load->view('auth/pegawai/header', $data);
        $this->load->view('auth/login', $data);
    }

    public function prosesLogin()
    {
        $role = $this->input->post('role');
        if (!is_string($role) || !in_array($role, array('anggota', 'pegawai'), TRUE)) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">Jenis akun tidak valid.</div>');
            redirect('login');
            return;
        }

        $this->authenticate($role);
    }

    public function prosesLoginPegawai()
    {
        $this->authenticate('pegawai');
    }

    public function prosesLoginAnggota()
    {
        $this->authenticate('anggota');
    }

    private function authenticate($role)
    {
        if (!$this->verifyTurnstile()) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">
                Verifikasi keamanan gagal. Silakan muat ulang halaman dan coba kembali.
              </div>');
            $this->session->set_flashdata('login_role', $role);
            redirect('login');
            return;
        }

        $email = $this->input->post('email');
        $password = $this->input->post('password');
        $cekLogin = false;
        if (is_string($email) && is_string($password)) {
            $cekLogin = $role === 'pegawai'
                ? $this->auth_model->loginPegawai($email, $password)
                : $this->auth_model->loginAnggota($email, $password);
        }

        if ($cekLogin) {
            $row = $cekLogin[0];
            $this->session->sess_regenerate(TRUE);
            if ($role === 'pegawai') {
                $this->session->set_userdata('id_pegawai', $row->id_pegawai);
                $this->session->set_userdata('username', $row->username);
                $this->session->set_userdata('nama_pegawai', $row->nama_pegawai);
                $this->session->set_userdata('email', $row->email);
                $this->session->set_userdata('kategori', $row->kategori);
                $this->session->set_userdata('level', 'pegawai');
                redirect('pegawai');
            } else {
                $this->session->set_userdata('id_anggota', $row->id_anggota);
                $this->session->set_userdata('username', $row->username);
                $this->session->set_userdata('nama_anggota', $row->nama_anggota);
                $this->session->set_userdata('email', $row->email);
                $this->session->set_userdata('status', $row->status_anggota);
                $this->session->set_userdata('level', 'anggota');
                redirect('anggota');
            }
        }

        $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">
            Username atau password salah.
          </div>');
        $this->session->set_flashdata('login_role', $role);
        redirect('login');
    }

    private function verifyTurnstile()
    {
        $siteKey = $this->config->item('site_key', 'turnstile');
        $secretKey = $this->config->item('secret_key', 'turnstile');
        $token = $this->input->post('cf-turnstile-response');

        if (!is_string($siteKey) || $siteKey === '' || !is_string($secretKey) || $secretKey === '') {
            log_message('error', 'Cloudflare Turnstile is not configured.');
            return false;
        }

        if (!is_string($token) || $token === '' || !function_exists('curl_init')) {
            return false;
        }

        $curl = curl_init('https://challenges.cloudflare.com/turnstile/v0/siteverify');
        curl_setopt_array($curl, array(
            CURLOPT_POST => TRUE,
            CURLOPT_POSTFIELDS => http_build_query(array(
                'secret' => $secretKey,
                'response' => $token,
            )),
            CURLOPT_RETURNTRANSFER => TRUE,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_TIMEOUT => 10,
            CURLOPT_FOLLOWLOCATION => FALSE,
            CURLOPT_SSL_VERIFYPEER => TRUE,
            CURLOPT_SSL_VERIFYHOST => 2,
        ));

        $response = curl_exec($curl);
        $statusCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $curlError = curl_errno($curl);
        curl_close($curl);

        if ($response === FALSE || $curlError !== 0 || $statusCode !== 200) {
            log_message('error', 'Cloudflare Turnstile verification request failed.');
            return false;
        }

        $result = json_decode($response, TRUE);
        $expectedHost = parse_url($this->config->item('base_url'), PHP_URL_HOST);

        return is_array($result)
            && isset($result['success'], $result['action'], $result['hostname'])
            && $result['success'] === TRUE
            && is_string($result['action'])
            && $result['action'] === 'login'
            && is_string($result['hostname'])
            && is_string($expectedHost)
            && hash_equals(strtolower($expectedHost), strtolower($result['hostname']));
    }

    public function registerAnggota()
    {
        if ($this->session->userdata('level') == "pegawai") {
            redirect('pegawai', 'refresh');
        } elseif ($this->session->userdata('level') == "anggota") {
            redirect('anggota', 'refresh');
        }
        $data['title'] = 'Register Anggota';
        $this->load->view('auth/anggota/header', $data);
        $this->load->view('auth/anggota/register');
    }

    public function prosesRegisterAnggota()
    {
        $this->form_validation->set_rules('nama_lengkap', 'nama_lengkap', 'trim|required');
        $this->form_validation->set_rules('alamat', 'alamat', 'trim|required');
        $this->form_validation->set_rules('no_telpon', 'no_telpon', 'trim|required|numeric');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[anggota.email]', [
            'is_unique' => 'This email already taken'
        ]);
        $this->form_validation->set_rules('username', 'Username', 'trim|required|is_unique[anggota.username]', [
            'is_unique' => 'This username already taken'
        ]);
        $this->form_validation->set_rules('password', 'Password', 'required|trim|min_length[10]', [
            'min_length' => 'Password minimum 10 karakter'
        ]);


        if ($this->form_validation->run() == FALSE) {
            if ($this->session->userdata('level') == "pegawai") {
                redirect('pegawai', 'refresh');
            } elseif ($this->session->userdata('level') == "anggota") {
                redirect('anggota', 'refresh');
            }
            $data['title'] = 'Register Anggota';
            $this->load->view('auth/anggota/header', $data);
            $this->load->view('auth/anggota/register');
        } else {
            $this->auth_model->registerAnggota();
            $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">
            Akun anda telah sukses dibuat! Silahkan login!
          </div>');
            redirect('login');
        }
    }

    public function logout()
    {
        $role = $this->session->userdata('level');
        $this->session->sess_destroy();
        redirect('login', 'refresh');
    }
}
