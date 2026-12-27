<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tamu extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->helper('rbac');
        check_access();

        $this->load->model('Tamu_model');
        $this->load->library('form_validation');
    }

    public function index($edit_id = NULL)
    {
        $data['title'] = 'Data Tamu';

        $data['tamu'] = $this->Tamu_model->get_all();

        $data['menus'] = get_user_menus(
            $this->session->userdata('role_id')
        );

        $data['edit_tamu'] = NULL;

        if ($edit_id !== NULL) {
            $data['edit_tamu'] = $this->Tamu_model->get_by_id($edit_id);

            if (!$data['edit_tamu']) {
                show_404();
                return;
            }
        }

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('tamu/index', $data);
        $this->load->view('templates/footer');
    }

    public function store()
    {
        $this->form_validation->set_rules('nama_tamu', 'Nama Tamu', 'required|trim');
        $this->form_validation->set_rules('email', 'Email', 'trim|valid_email');
        $this->form_validation->set_rules('no_telepon', 'Nomor Telepon', 'required|trim');
        $this->form_validation->set_rules('alamat', 'Alamat', 'trim');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('tamu');
            return;
        }

        $data = array(
            'nama_tamu' => $this->input->post('nama_tamu', TRUE),
            'email' => $this->input->post('email', TRUE),
            'no_telepon' => $this->input->post('no_telepon', TRUE),
            'alamat' => $this->input->post('alamat', TRUE)
        );

        $this->Tamu_model->insert($data);

        $this->session->set_flashdata('success', 'Data tamu berhasil ditambahkan.');

        redirect('tamu');
    }

    public function update($id)
    {
        $tamu = $this->Tamu_model->get_by_id($id);

        if (!$tamu) {
            show_404();
            return;
        }

        $this->form_validation->set_rules('nama_tamu', 'Nama Tamu', 'required|trim');
        $this->form_validation->set_rules('email', 'Email', 'trim|valid_email');
        $this->form_validation->set_rules('no_telepon', 'Nomor Telepon', 'required|trim');
        $this->form_validation->set_rules('alamat', 'Alamat', 'trim');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('tamu/index/' . $id);
            return;
        }

        $data = array(
            'nama_tamu' => $this->input->post('nama_tamu', TRUE),
            'email' => $this->input->post('email', TRUE),
            'no_telepon' => $this->input->post('no_telepon', TRUE),
            'alamat' => $this->input->post('alamat', TRUE)
        );

        $this->Tamu_model->update($id, $data);

        $this->session->set_flashdata('success', 'Data tamu berhasil diperbarui.');

        redirect('tamu');
    }

    
    public function delete($id)
    {
        $tamu = $this->Tamu_model->get_by_id($id);

        if (!$tamu) {
            show_404();
            return;
        }

        $jumlah_reservasi = $this->db
            ->where('tamu_id', $id)
            ->count_all_results('reservasi');

        if ($jumlah_reservasi > 0) {
            $this->session->set_flashdata(
                'error',
                'Data tamu tidak dapat dihapus karena masih memiliki riwayat reservasi.'
            );

            redirect('tamu');
            return;
        }

        $hasil = $this->Tamu_model->delete($id);

        if ($hasil) {
            $this->session->set_flashdata(
                'success',
                'Data tamu berhasil dihapus.'
            );
        } else {
            $this->session->set_flashdata(
                'error',
                'Data tamu gagal dihapus. Silakan coba kembali.'
            );
        }

        redirect('tamu');
    }

}
