<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Auth_model');
        $this->load->library('form_validation');
    }

    public function index()
    {
        if ($this->session->userdata('logged_in')) {
            redirect('dashboard');
        }

        $this->form_validation->set_rules(
            'email',
            'Email',
            'required|valid_email'
        );

        $this->form_validation->set_rules(
            'password',
            'Password',
            'required'
        );

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('auth/login');
        } else {
            $email = $this->input->post('email', TRUE);
            $password = $this->input->post('password');

            $user = $this->Auth_model->get_user_by_email($email);

            if (
                $user &&
                $user['is_active'] == 1 &&
                password_verify($password, $user['password'])
            ) {
                $session_data = array(
                    'user_id' => $user['id'],
                    'name' => $user['name'],
                    'email' => $user['email'],
                    'role_id' => $user['role_id'],
                    'logged_in' => TRUE
                );

                $this->session->set_userdata($session_data);
                redirect('dashboard');
            } else {
                $data['error'] = 'Email atau password salah, atau akun tidak aktif.';
                $this->load->view('auth/login', $data);
            }
        }
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('auth');
    }

    public function blocked()
    {
        show_error('Anda tidak memiliki hak akses ke halaman ini.', 403);
    }
}