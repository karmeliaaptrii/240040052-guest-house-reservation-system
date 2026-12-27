<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kamar extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->helper('rbac');
        check_access();

        $this->load->model('Kamar_model');
        $this->load->model('Tipe_kamar_model');
        $this->load->library('form_validation');
    }

    public function index($edit_id = NULL)
    {
        $data['title'] = 'Unit Kamar';

        $data['kamar'] = $this->Kamar_model->get_all();

        $data['daftar_tipe'] = $this->Tipe_kamar_model->get_all();

        $data['menus'] = get_user_menus(
            $this->session->userdata('role_id')
        );

        $data['edit_kamar'] = NULL;

        if ($edit_id !== NULL) {
            $data['edit_kamar'] =
                $this->Kamar_model->get_by_id($edit_id);

            if (!$data['edit_kamar']) {
                show_404();
                return;
            }
        }

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('kamar/index', $data);
        $this->load->view('templates/footer');
    }

    public function store()
    {
        $this->form_validation->set_rules(
            'nama_kamar',
            'Nomor Kamar',
            'required|trim'
        );

        $this->form_validation->set_rules(
            'tipe_kamar_id',
            'Tipe Kamar',
            'required|integer'
        );

        $this->form_validation->set_rules(
            'status',
            'Status Kamar',
            'required'
        );

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata(
                'error',
                validation_errors()
            );

            redirect('kamar');
            return;
        }

        $nama_kamar = $this->input->post('nama_kamar', TRUE);

        if ($this->Kamar_model->cek_nomor_kamar($nama_kamar)) {
            $this->session->set_flashdata(
                'error',
                'Nomor kamar sudah digunakan. Silakan gunakan nomor lain.'
            );

            redirect('kamar');
            return;
        }

        $tipe_id = $this->input->post('tipe_kamar_id');

        $tipe = $this->Tipe_kamar_model->get_by_id($tipe_id);

        if (!$tipe) {
            $this->session->set_flashdata(
                'error',
                'Tipe kamar tidak ditemukan.'
            );

            redirect('kamar');
            return;
        }

        $status = $this->input->post('status', TRUE);

        $status_valid = array(
            'Tersedia',
            'Terisi',
            'Perbaikan'
        );

        if (!in_array($status, $status_valid, TRUE)) {
            $this->session->set_flashdata(
                'error',
                'Status kamar tidak valid.'
            );

            redirect('kamar');
            return;
        }

        $data = array(
            'nama_kamar'    => $nama_kamar,
            'tipe_kamar_id' => $tipe_id,
            'status'        => $status
        );

        $hasil = $this->Kamar_model->insert($data);

        if (!$hasil) {
            $this->session->set_flashdata(
                'error',
                'Data unit kamar gagal ditambahkan.'
            );

            redirect('kamar');
            return;
        }

        $this->session->set_flashdata(
            'success',
            'Unit kamar berhasil ditambahkan.'
        );

        redirect('kamar');
    }

    public function update($id)
    {
        $kamar = $this->Kamar_model->get_by_id($id);

        if (!$kamar) {
            show_404();
            return;
        }

        $this->form_validation->set_rules(
            'nama_kamar',
            'Nomor Kamar',
            'required|trim'
        );

        $this->form_validation->set_rules(
            'tipe_kamar_id',
            'Tipe Kamar',
            'required|integer'
        );

        $this->form_validation->set_rules(
            'status',
            'Status Kamar',
            'required'
        );

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata(
                'error',
                validation_errors()
            );

            redirect('kamar/index/' . $id);
            return;
        }

        // Mengecek nomor kamar, kecuali nomor milik unit yang sedang diedit
        $nama_kamar = $this->input->post('nama_kamar', TRUE);

        if ($this->Kamar_model->cek_nomor_kamar($nama_kamar, $id)) {
            $this->session->set_flashdata(
                'error',
                'Nomor kamar sudah digunakan oleh unit lain.'
            );

            redirect('kamar/index/' . $id);
            return;
        }

        $tipe_id = $this->input->post('tipe_kamar_id');

        $tipe = $this->Tipe_kamar_model->get_by_id($tipe_id);

        if (!$tipe) {
            $this->session->set_flashdata(
                'error',
                'Tipe kamar tidak ditemukan.'
            );

            redirect('kamar/index/' . $id);
            return;
        }

        $status = $this->input->post('status', TRUE);

        $status_valid = array(
            'Tersedia',
            'Terisi',
            'Perbaikan'
        );

        if (!in_array($status, $status_valid, TRUE)) {
            $this->session->set_flashdata(
                'error',
                'Status kamar tidak valid.'
            );

            redirect('kamar/index/' . $id);
            return;
        }

        $data = array(
            'nama_kamar'    => $nama_kamar,
            'tipe_kamar_id' => $tipe_id,
            'status'        => $status
        );

        $this->Kamar_model->update($id, $data);

        $this->session->set_flashdata(
            'success',
            'Data unit kamar berhasil diperbarui.'
        );

        redirect('kamar');
    }

    public function delete($id)
    {
        $kamar = $this->Kamar_model->get_by_id($id);

        if (!$kamar) {
            show_404();
            return;
        }

        $this->Kamar_model->delete($id);

        $this->session->set_flashdata(
            'success',
            'Unit kamar berhasil dihapus.'
        );

        redirect('kamar');
    }
}
