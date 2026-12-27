<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Roles extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        check_access();

        $this->load->model('Role_model');
    }

    public function index($edit_id = NULL)
    {
        $role_id = $this->session->userdata('role_id');

        $data['title'] = 'Manajemen Role';
        $data['menus'] = get_user_menus($role_id);
        $data['roles'] = $this->Role_model->get_all();
        $data['edit_role'] = $edit_id
            ? $this->Role_model->get_by_id($edit_id)
            : NULL;

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('roles/index', $data);
        $this->load->view('templates/footer');
    }

    public function store()
    {
        $name = trim($this->input->post('role_name', TRUE));

        if ($name != '') {
            $this->Role_model->insert(array(
                'role_name' => $name
            ));

            $this->session->set_flashdata(
                'success',
                'Role berhasil ditambahkan.'
            );
        }

        redirect('roles');
    }

    public function update($id)
    {
        $name = trim($this->input->post('role_name', TRUE));

        if ($name != '') {
            $this->Role_model->update($id, array(
                'role_name' => $name
            ));

            $this->session->set_flashdata(
                'success',
                'Role berhasil diperbarui.'
            );
        }

        redirect('roles');
    }

    public function delete($id)
    {
        if ($id != 1) {
            $this->Role_model->delete($id);

            $this->session->set_flashdata(
                'success',
                'Role berhasil dihapus.'
            );
        }

        redirect('roles');
    }

    public function access($role_id)
    {
        $data['title'] = 'Atur Hak Akses Role';
        $data['menus'] = get_user_menus(
            $this->session->userdata('role_id')
        );
        $data['role'] = $this->Role_model->get_by_id($role_id);
        $data['all_menus'] = $this->Role_model->get_menus();

        if (!$data['role']) {
            show_404();
        }

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('roles/access', $data);
        $this->load->view('templates/footer');
    }

    public function toggle($role_id, $menu_id)
    {
        $this->Role_model->toggle_access($role_id, $menu_id);

        redirect('roles/access/' . $role_id);
    }
}
