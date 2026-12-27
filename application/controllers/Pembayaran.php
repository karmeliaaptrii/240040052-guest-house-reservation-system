
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pembayaran extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->helper('rbac');
        check_access();

        $this->load->model('Pembayaran_model');
        $this->load->library('form_validation');
    }

    public function index($edit_id = NULL)
    {
        $data['title'] = 'Pembayaran';
        $data['pembayaran'] = $this->Pembayaran_model->get_all();
        $data['reservasi'] = $this->Pembayaran_model->get_reservasi();
        $data['menus'] = get_user_menus(
            $this->session->userdata('role_id')
        );

        if ($edit_id != NULL) {
            $data['edit_pembayaran'] =
                $this->Pembayaran_model->get_by_id($edit_id);

            if (!$data['edit_pembayaran']) {
                show_404();
                return;
            }
        }

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('pembayaran/index', $data);
        $this->load->view('templates/footer');
    }

    private function sinkron_status_reservasi($reservasi_id, $status_pembayaran)
    {
        $status_reservasi = NULL;

        if ($status_pembayaran == 'Berhasil') {
            $status_reservasi = 'Dikonfirmasi';
        } elseif (
            $status_pembayaran == 'Ditolak' ||
            $status_pembayaran == 'Gagal'
        ) {
            $status_reservasi = 'Menunggu pembayaran';
        } elseif ($status_pembayaran == 'Menunggu verifikasi') {
            $status_reservasi = 'Menunggu verifikasi';
        } elseif ($status_pembayaran == 'Menunggu') {
            $status_reservasi = 'Menunggu pembayaran';
        }

        if ($status_reservasi !== NULL) {
            return $this->db
                ->where('id', $reservasi_id)
                ->update('reservasi', array(
                    'status_reservasi' => $status_reservasi
                ));
        }

        return TRUE;
    }

    public function store()
    {
        $this->form_validation->set_rules(
            'reservasi_id', 'Reservasi', 'required|integer'
        );
        $this->form_validation->set_rules(
            'tanggal_pembayaran', 'Tanggal Pembayaran', 'required'
        );
        $this->form_validation->set_rules(
            'jumlah_pembayaran', 'Jumlah Pembayaran', 'required|numeric'
        );
        $this->form_validation->set_rules(
            'metode_pembayaran', 'Metode Pembayaran', 'required'
        );
        $this->form_validation->set_rules(
            'status_pembayaran', 'Status Pembayaran', 'required'
        );

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('pembayaran');
            return;
        }

        $reservasi_id = $this->input->post('reservasi_id', TRUE);
        $status_pembayaran = $this->input->post('status_pembayaran', TRUE);

        $reservasi = $this->db->get_where(
            'reservasi',
            array('id' => $reservasi_id)
        )->row_array();

        if (!$reservasi) {
            $this->session->set_flashdata(
                'error',
                'Data reservasi tidak ditemukan.'
            );
            redirect('pembayaran');
            return;
        }

        // Cegah pembayaran ganda untuk satu reservasi.
        $pembayaran_lama = $this->db->get_where(
            'pembayaran',
            array('reservasi_id' => $reservasi_id)
        )->row_array();

        if ($pembayaran_lama) {
            $this->session->set_flashdata(
                'error',
                'Pembayaran untuk reservasi ini sudah tercatat. Silakan edit data pembayaran yang ada.'
            );
            redirect('pembayaran');
            return;
        }

        $data = array(
            'reservasi_id' => $reservasi_id,
            'tanggal_pembayaran' => $this->input->post('tanggal_pembayaran', TRUE),
            'jumlah_pembayaran' => $this->input->post('jumlah_pembayaran', TRUE),
            'metode_pembayaran' => $this->input->post('metode_pembayaran', TRUE),
            'status_pembayaran' => $status_pembayaran
        );

        $this->db->trans_begin();

        $this->Pembayaran_model->insert($data);

        $this->sinkron_status_reservasi(
            $reservasi_id,
            $status_pembayaran
        );

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();

            $this->session->set_flashdata(
                'error',
                'Data pembayaran gagal disimpan.'
            );
            redirect('pembayaran');
            return;
        }

        $this->db->trans_commit();

        $this->session->set_flashdata(
            'success',
            'Data pembayaran berhasil ditambahkan.'
        );

        redirect('pembayaran');
    }

    public function update($id)
    {
        $pembayaran_lama = $this->Pembayaran_model->get_by_id($id);

        if (!$pembayaran_lama) {
            show_404();
            return;
        }

        $this->form_validation->set_rules(
            'reservasi_id', 'Reservasi', 'required|integer'
        );
        $this->form_validation->set_rules(
            'tanggal_pembayaran', 'Tanggal Pembayaran', 'required'
        );
        $this->form_validation->set_rules(
            'jumlah_pembayaran', 'Jumlah Pembayaran', 'required|numeric'
        );
        $this->form_validation->set_rules(
            'metode_pembayaran', 'Metode Pembayaran', 'required'
        );
        $this->form_validation->set_rules(
            'status_pembayaran', 'Status Pembayaran', 'required'
        );

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('pembayaran');
            return;
        }

        $reservasi_id = $this->input->post('reservasi_id', TRUE);
        $status_pembayaran = $this->input->post('status_pembayaran', TRUE);

        $reservasi = $this->db->get_where(
            'reservasi',
            array('id' => $reservasi_id)
        )->row_array();

        if (!$reservasi) {
            $this->session->set_flashdata(
                'error',
                'Data reservasi tidak ditemukan.'
            );
            redirect('pembayaran');
            return;
        }

        $data = array(
            'reservasi_id' => $reservasi_id,
            'tanggal_pembayaran' => $this->input->post('tanggal_pembayaran', TRUE),
            'jumlah_pembayaran' => $this->input->post('jumlah_pembayaran', TRUE),
            'metode_pembayaran' => $this->input->post('metode_pembayaran', TRUE),
            'status_pembayaran' => $status_pembayaran
        );

        $this->db->trans_begin();

        $this->Pembayaran_model->update($id, $data);

        $this->sinkron_status_reservasi(
            $reservasi_id,
            $status_pembayaran
        );

        // Jika pembayaran dipindahkan ke reservasi lain,
        // perbarui juga status reservasi sebelumnya.
        if ($pembayaran_lama['reservasi_id'] != $reservasi_id) {
            $this->sinkron_status_reservasi(
                $pembayaran_lama['reservasi_id'],
                'Menunggu'
            );
        }

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();

            $this->session->set_flashdata(
                'error',
                'Data pembayaran gagal diperbarui.'
            );
            redirect('pembayaran');
            return;
        }

        $this->db->trans_commit();

        $this->session->set_flashdata(
            'success',
            'Data pembayaran dan status reservasi berhasil diperbarui.'
        );

        redirect('pembayaran');
    }

    public function delete($id)
    {
        $pembayaran = $this->Pembayaran_model->get_by_id($id);

        if (!$pembayaran) {
            show_404();
            return;
        }

        $this->Pembayaran_model->delete($id);

        $this->session->set_flashdata(
            'success',
            'Data pembayaran berhasil dihapus.'
        );

        redirect('pembayaran');
    }
}
