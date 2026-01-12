<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('User_model');
    }

    // Tampilkan halaman login
    public function login() {
        // Jika sudah login, langsung redirect ke halaman dosen
        if ($this->session->userdata('logged_in')) {
            redirect('dosen');
        }

        $this->load->view('auth/login');
    }

    // Proses login
    public function login_action() {
        $username = $this->input->post('username');
        $password = md5($this->input->post('password'));

        $user = $this->User_model->get_user($username, $password);

        if ($user) {
            // Simpan data login di session
            $this->session->set_userdata([
                'user_id'   => $user->id,
                'username'  => $user->username,
                'logged_in' => true
            ]);
            redirect('dosen'); // Redirect ke halaman dosen
        } else {
            $this->session->set_flashdata('error', 'Username atau password salah');
            redirect('auth/login');
        }
    }

    // Tampilkan halaman register
    public function register() {
        $this->load->view('auth/register');
    }

    // Proses registrasi user baru
    public function register_action() {
        $username = $this->input->post('username');
        $email    = $this->input->post('email');
        $password = md5($this->input->post('password')); // Hash password

        // Cek apakah username sudah terdaftar
        $existing = $this->db->get_where('users', ['username' => $username])->row();
        if ($existing) {
            $this->session->set_flashdata('error', 'Username sudah digunakan');
            redirect('auth/register');
            return;
        }

        // Simpan user baru
        $this->db->insert('users', [
            'username' => $username,
            'email'    => $email,
            'password' => $password
        ]);

        $this->session->set_flashdata('success', 'Registrasi berhasil! Silakan login.');
        redirect('auth/login');
    }

    // Logout dan hapus session
    public function logout() {
        $this->session->sess_destroy();
        redirect('auth/login');
    }
}
