<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('User_model');
    }

    /**
     * Login page
     */
    public function login() {
        // Redirect if already logged in
        if (is_logged_in()) {
            redirect('dashboard');
        }

        if ($this->input->method() == 'post') {
            $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
            $this->form_validation->set_rules('password', 'Password', 'required');

            if ($this->form_validation->run() == TRUE) {
                $email = $this->input->post('email');
                $password = $this->input->post('password');

                $user = $this->User_model->verify_password($email, $password);

                if ($user) {
                    // Set session
                    $this->session->set_userdata(array(
                        'user_id' => $user->user_id,
                        'nama' => $user->nama,
                        'email' => $user->email,
                        'peran' => $user->peran
                    ));

                    $this->session->set_flashdata('success', 'Login berhasil! Selamat datang, ' . $user->nama);
                    // Redirect to 'next' if provided and internal
                    $next = $this->input->post('next') ?: $this->input->get('next');
                    if ($next && strpos($next, 'http') === false) {
                        redirect($next);
                    } else {
                        redirect('dashboard');
                    }
                } else {
                    $this->session->set_flashdata('error', 'Email atau password salah');
                }
            }
        }

        $data['title'] = 'Login - Eventique';
        $this->load->view('auth/login', $data);
    }

    /**
     * Register page
     */
    public function register() {
        // Redirect if already logged in
        if (is_logged_in()) {
            redirect('dashboard');
        }

        if ($this->input->method() == 'post') {
            $this->form_validation->set_rules('nama', 'Nama', 'required|min_length[3]');
            $this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[user.email]');
            $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
            $this->form_validation->set_rules('confirm_password', 'Konfirmasi Password', 'required|matches[password]');

            if ($this->form_validation->run() == TRUE) {
                $data = array(
                    'nama' => $this->input->post('nama'),
                    'email' => $this->input->post('email'),
                    'password_hash' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
                    'peran' => 'user'
                );

                if ($this->User_model->create($data)) {
                    $this->session->set_flashdata('success', 'Registrasi berhasil! Silakan login.');
                    redirect('auth/login');
                } else {
                    $this->session->set_flashdata('error', 'Gagal mendaftarkan akun. Silakan coba lagi.');
                }
            }
        }

        $data['title'] = 'Registrasi - Eventique';
        $this->load->view('auth/register', $data);
    }

    /**
     * Logout
     */
    public function logout() {
        $this->session->sess_destroy();
        redirect('auth/login');
    }
}
