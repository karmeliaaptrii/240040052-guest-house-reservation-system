<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->helper('rbac');

        check_access();
    }

    public function index()
    {
        $role_id = $this->session->userdata('role_id');

        $data['title'] = 'Dashboard';
        $data['menus'] = get_user_menus($role_id);

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('dashboard/index', $data);
        $this->load->view('templates/footer');
    }
}
