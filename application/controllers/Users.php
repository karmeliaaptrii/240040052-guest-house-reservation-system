<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Users extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        check_access();

        $this->load->model('User_model');
        $this->load->library('form_validation');
    }

    public function index($edit_id = NULL)
    {
        $role_id = $this->session->userdata('role_id');

        $data['title'] = 'Manajemen User';
        $data['menus'] = get_user_menus($role_id);
        $data['users'] = $this->User_model->get_all();
        $data['roles'] = $this->User_model->get_roles();
        $data['edit_user'] = $edit_id
            ? $this->User_model->get_by_id($edit_id)
            : NULL;

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('users/index', $data);
        $this->load->view('templates/footer');
    }

    public function store()
    {
        $name = trim($this->input->post('name', TRUE));
        $email = trim($this->input->post('email', TRUE));
        $password = $this->input->post('password');
        $role_id = $this->input->post('role_id');

        if ($name != '' && $email != '' && $password != '' && $role_id != '') {

            $cek_email = $this->db
                ->get_where('users', array('email' => $email))
                ->row_array();

            if ($cek_email) {
                $this->session->set_flashdata(
                    'error',
                    'Email sudah digunakan.'
                );
                redirect('users');
                return;
            }

            $this->User_model->insert(array(
                'name' => $name,
                'email' => $email,
                'password' => password_hash($password, PASSWORD_BCRYPT),
                'role_id' => $role_id
            ));

            $this->session->set_flashdata(
                'success',
                'User berhasil ditambahkan.'
            );
        }

        redirect('users');
    }

    public function update($id)
    {
        $name = trim($this->input->post('name', TRUE));
        $email = trim($this->input->post('email', TRUE));
        $password = $this->input->post('password');
        $role_id = $this->input->post('role_id');

        if ($name != '' && $email != '' && $role_id != '') {

            $cek_email = $this->db
                ->where('email', $email)
                ->where('id !=', $id)
                ->get('users')
                ->row_array();

            if ($cek_email) {
                $this->session->set_flashdata(
                    'error',
                    'Email sudah digunakan user lain.'
                );
                redirect('users');
                return;
            }

            $data = array(
                'name' => $name,
                'email' => $email,
                'role_id' => $role_id
            );

            if ($password != '') {
                $data['password'] = password_hash(
                    $password,
                    PASSWORD_BCRYPT
                );
            }

            $this->User_model->update($id, $data);

            $this->session->set_flashdata(
                'success',
                'Data user berhasil diperbarui.'
            );
        }

        redirect('users');
    }

    public function delete($id)
    {
        if ($id != $this->session->userdata('user_id')) {
            $this->User_model->delete($id);

            $this->session->set_flashdata(
                'success',
                'User berhasil dihapus.'
            );
        }

        redirect('users');
    }
}
