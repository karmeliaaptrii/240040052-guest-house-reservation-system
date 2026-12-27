<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profile extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->helper('rbac');
        check_access();

        $this->load->model('User_model');
        $this->load->library('form_validation');
    }

    public function index()
    {
        $user_id = $this->session->userdata('user_id');

        $data['title'] = 'Profil Saya';
        $data['user'] = $this->User_model->get_by_id($user_id);
        $data['menus'] = get_user_menus(
            $this->session->userdata('role_id')
        );

        if (!$data['user']) {
            show_404();
        }

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('profile/index', $data);
        $this->load->view('templates/footer');
    }

    public function update()
    {
        $user_id = $this->session->userdata('user_id');

        $user = $this->User_model->get_by_id($user_id);

        if (!$user) {
            show_404();
        }

        $this->form_validation->set_rules(
            'name', 'Nama', 'required|trim'
        );

        $this->form_validation->set_rules(
            'email', 'Email', 'required|trim|valid_email'
        );

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata(
                'error',
                validation_errors()
            );
            redirect('profile');
        }

        $email = $this->input->post('email');

        if ($this->User_model->email_exists($email, $user_id)) {
            $this->session->set_flashdata(
                'error',
                'Email sudah digunakan akun lain.'
            );
            redirect('profile');
        }

        $data = array(
            'name' => $this->input->post('name', TRUE),
            'email' => $email
        );

        $password = $this->input->post('password');

        if (!empty($password)) {
            $data['password'] = password_hash(
                $password,
                PASSWORD_BCRYPT
            );
        }

        $this->User_model->update($user_id, $data);

        $this->session->set_userdata(array(
            'name' => $data['name'],
            'email' => $data['email']
        ));

        $this->session->set_flashdata(
            'success',
            'Profil berhasil diperbarui.'
        );

        redirect('profile');
    }
}
