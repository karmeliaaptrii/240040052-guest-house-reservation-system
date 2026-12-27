<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->helper('rbac');
        check_access();

        $this->load->model('Laporan_model');
    }

    public function index()
    {
        $data['title'] = 'Laporan';

        $data['total_reservasi'] =
            $this->Laporan_model->get_total_reservasi();

        $data['total_pendapatan'] =
            $this->Laporan_model->get_total_pendapatan();

        $data['total_tamu'] =
            $this->Laporan_model->get_total_tamu();

        $data['total_kamar'] =
            $this->Laporan_model->get_total_kamar();

        $data['reservasi_terbaru'] =
            $this->Laporan_model->get_reservasi_terbaru();

        $data['tamu_checkin'] =
            $this->Laporan_model->get_tamu_checkin();

        $data['menus'] = get_user_menus(
            $this->session->userdata('role_id')
        );

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('laporan/index', $data);
        $this->load->view('templates/footer');
    }
}
