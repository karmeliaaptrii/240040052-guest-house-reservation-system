<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Reservasi extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->helper('rbac');
        check_access();

        $this->load->model('Reservasi_model');
        $this->load->library('form_validation');
    }

    public function index($edit_id = NULL)
    {
        $data['title'] = 'Reservasi';
        $data['reservasi'] = $this->Reservasi_model->get_all();
        $data['tamu'] = $this->Reservasi_model->get_tamu();
        $data['tipe_kamar'] = $this->db
            ->order_by('nama_tipe', 'ASC')
            ->get('tipe_kamar')
            ->result_array();

        $data['menus'] = get_user_menus(
            $this->session->userdata('role_id')
        );

        $data['edit_reservasi'] = NULL;

        if ($edit_id !== NULL) {
            $data['edit_reservasi'] =
                $this->Reservasi_model->get_by_id($edit_id);

            if (!$data['edit_reservasi']) {
                show_404();
                return;
            }
        }

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('reservasi/index', $data);
        $this->load->view('templates/footer');
    }

    public function kamar_tersedia()
    {
    $tipe_kamar_id = $this->input->get('tipe_kamar_id', TRUE);
    $checkin = $this->input->get('checkin', TRUE);
    $checkout = $this->input->get('checkout', TRUE);
    $reservasi_id = $this->input->get('reservasi_id', TRUE);

    $tanggal1 = DateTime::createFromFormat('Y-m-d', $checkin);
    $tanggal2 = DateTime::createFromFormat('Y-m-d', $checkout);

    if (
        !ctype_digit((string) $tipe_kamar_id) ||
        !$tanggal1 ||
        !$tanggal2 ||
        $tanggal1->format('Y-m-d') !== $checkin ||
        $tanggal2->format('Y-m-d') !== $checkout ||
        $tanggal2 <= $tanggal1
    ) {
        $hasil = array(
            'tersedia' => 0
        );
    } else {
        if (
            $reservasi_id === '' ||
            !ctype_digit((string) $reservasi_id)
        ) {
            $reservasi_id = NULL;
        }

        $hasil = array(
            'tersedia' => $this->Reservasi_model
                ->get_jumlah_kamar_tersedia(
                    $tipe_kamar_id,
                    $checkin,
                    $checkout,
                    $reservasi_id
                )
        );
    }

    $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode($hasil));
}


public function store()
{
    $this->form_validation->set_rules(
        'tamu_id', 'Tamu', 'required|integer'
    );
    $this->form_validation->set_rules(
        'tipe_kamar_id', 'Tipe Kamar', 'required|integer'
    );
    $this->form_validation->set_rules(
        'jumlah_kamar', 'Jumlah Kamar',
        'required|integer|greater_than[0]'
    );
    $this->form_validation->set_rules(
        'tanggal_checkin', 'Tanggal Check-in', 'required'
    );
    $this->form_validation->set_rules(
        'tanggal_checkout', 'Tanggal Check-out', 'required'
    );
    $this->form_validation->set_rules(
        'jumlah_tamu', 'Jumlah Tamu',
        'required|integer|greater_than[0]'
    );

    if ($this->form_validation->run() == FALSE) {
        $this->session->set_flashdata('error', validation_errors());
        redirect('reservasi');
        return;
    }

    $tamu_id = $this->input->post('tamu_id', TRUE);
    $tipe_kamar_id = $this->input->post('tipe_kamar_id', TRUE);
    $jumlah_kamar = (int) $this->input->post('jumlah_kamar', TRUE);
    $checkin = $this->input->post('tanggal_checkin', TRUE);
    $checkout = $this->input->post('tanggal_checkout', TRUE);
    $jumlah_tamu = $this->input->post('jumlah_tamu', TRUE);

    $tanggal1 = DateTime::createFromFormat('Y-m-d', $checkin);
    $tanggal2 = DateTime::createFromFormat('Y-m-d', $checkout);

    if (
        !$tanggal1 ||
        !$tanggal2 ||
        $tanggal1->format('Y-m-d') !== $checkin ||
        $tanggal2->format('Y-m-d') !== $checkout ||
        $tanggal2 <= $tanggal1
    ) {
        $this->session->set_flashdata(
            'error',
            'Tanggal check-out harus setelah tanggal check-in.'
        );
        redirect('reservasi');
        return;
    }

    $tipe = $this->db
        ->get_where('tipe_kamar', array('id' => $tipe_kamar_id))
        ->row_array();

    $tamu = $this->db
        ->get_where('tamu', array('id' => $tamu_id))
        ->row_array();

    if (!$tipe || !$tamu) {
        $this->session->set_flashdata(
            'error',
            'Data tamu atau tipe kamar tidak valid.'
        );
        redirect('reservasi');
        return;
    }

    $tersedia = $this->Reservasi_model
        ->get_jumlah_kamar_tersedia(
            $tipe_kamar_id,
            $checkin,
            $checkout
        );

    if ($jumlah_kamar > $tersedia) {
        $this->session->set_flashdata(
            'error',
            'Jumlah kamar yang diminta melebihi unit yang tersedia. Saat ini tersedia ' . $tersedia . ' unit.'
        );
        redirect('reservasi');
        return;
    }

    $jumlah_hari = $tanggal1->diff($tanggal2)->days;
    $total_harga = $jumlah_hari * $tipe['harga'] * $jumlah_kamar;

    $data = array(
        'tamu_id' => $tamu_id,
        'kamar_id' => NULL,
        'tipe_kamar_id' => $tipe_kamar_id,
        'jumlah_kamar' => $jumlah_kamar,
        'tanggal_checkin' => $checkin,
        'tanggal_checkout' => $checkout,
        'jumlah_tamu' => $jumlah_tamu,
        'status_reservasi' => 'Menunggu',
        'total_harga' => $total_harga
    );

    $this->Reservasi_model->insert($data);

    $this->session->set_flashdata(
        'success',
        'Reservasi berhasil ditambahkan.'
    );

    redirect('reservasi');
}


   
public function update($id)
{
    $reservasi = $this->Reservasi_model->get_by_id($id);

    if (!$reservasi) {
        show_404();
        return;
    }

    $this->form_validation->set_rules(
        'tamu_id', 'Tamu', 'required|integer'
    );
    $this->form_validation->set_rules(
        'tipe_kamar_id', 'Tipe Kamar', 'required|integer'
    );
    $this->form_validation->set_rules(
        'jumlah_kamar', 'Jumlah Kamar',
        'required|integer|greater_than[0]'
    );
    $this->form_validation->set_rules(
        'tanggal_checkin', 'Tanggal Check-in', 'required'
    );
    $this->form_validation->set_rules(
        'tanggal_checkout', 'Tanggal Check-out', 'required'
    );
    $this->form_validation->set_rules(
        'jumlah_tamu', 'Jumlah Tamu',
        'required|integer|greater_than[0]'
    );
    $this->form_validation->set_rules(
        'status_reservasi', 'Status Reservasi', 'required'
    );

    if ($this->form_validation->run() == FALSE) {
        $this->session->set_flashdata('error', validation_errors());
        redirect('reservasi/index/' . $id);
        return;
    }

    $tamu_id = $this->input->post('tamu_id', TRUE);
    $tipe_kamar_id = $this->input->post('tipe_kamar_id', TRUE);
    $jumlah_kamar = (int) $this->input->post('jumlah_kamar', TRUE);
    $checkin = $this->input->post('tanggal_checkin', TRUE);
    $checkout = $this->input->post('tanggal_checkout', TRUE);
    $jumlah_tamu = $this->input->post('jumlah_tamu', TRUE);
    $status_reservasi = $this->input->post('status_reservasi', TRUE);

    $tanggal1 = DateTime::createFromFormat('Y-m-d', $checkin);
    $tanggal2 = DateTime::createFromFormat('Y-m-d', $checkout);

    if (
        !$tanggal1 ||
        !$tanggal2 ||
        $tanggal1->format('Y-m-d') !== $checkin ||
        $tanggal2->format('Y-m-d') !== $checkout ||
        $tanggal2 <= $tanggal1
    ) {
        $this->session->set_flashdata(
            'error',
            'Tanggal check-out harus setelah tanggal check-in.'
        );
        redirect('reservasi/index/' . $id);
        return;
    }

    $tipe = $this->db
        ->get_where('tipe_kamar', array('id' => $tipe_kamar_id))
        ->row_array();

    $tamu = $this->db
        ->get_where('tamu', array('id' => $tamu_id))
        ->row_array();

    if (!$tipe || !$tamu) {
        $this->session->set_flashdata(
            'error',
            'Data tamu atau tipe kamar tidak valid.'
        );
        redirect('reservasi/index/' . $id);
        return;
    }

    $tersedia = $this->Reservasi_model
        ->get_jumlah_kamar_tersedia(
            $tipe_kamar_id,
            $checkin,
            $checkout,
            $id
        );

    if (
        $reservasi['status_reservasi'] != 'Dibatalkan' &&
        $reservasi['status_reservasi'] != 'Ditolak' &&
        $status_reservasi != 'Dibatalkan' &&
        $status_reservasi != 'Ditolak' &&
        $jumlah_kamar > $tersedia
    ) {
        $this->session->set_flashdata(
            'error',
            'Jumlah kamar melebihi unit yang tersedia. Saat ini tersedia ' . $tersedia . ' unit.'
        );
        redirect('reservasi/index/' . $id);
        return;
    }

    $jumlah_hari = $tanggal1->diff($tanggal2)->days;
    $total_harga = $jumlah_hari * $tipe['harga'] * $jumlah_kamar;

    $data = array(
        'tamu_id' => $tamu_id,
        'kamar_id' => NULL,
        'tipe_kamar_id' => $tipe_kamar_id,
        'jumlah_kamar' => $jumlah_kamar,
        'tanggal_checkin' => $checkin,
        'tanggal_checkout' => $checkout,
        'jumlah_tamu' => $jumlah_tamu,
        'status_reservasi' => $status_reservasi,
        'total_harga' => $total_harga
    );

  $this->Reservasi_model->update($id, $data);

    if (in_array($status_reservasi, array(
        'Selesai',
        'Dibatalkan',
        'Ditolak'
    ))) {

        $kamar_terpilih =
            $this->Reservasi_model->get_penempatan_kamar($id);

        foreach ($kamar_terpilih as $kamar) {
            $this->db
                ->where('id', $kamar['kamar_id'])
                ->update('kamar', array(
                    'status' => 'Tersedia'
                ));
        }

        if (in_array($status_reservasi, array(
            'Dibatalkan',
            'Ditolak'
        ))) {
            $this->db->delete(
                'reservasi_kamar',
                array('reservasi_id' => $id)
            );
        }
    }

    $this->session->set_flashdata(
        'success',
        'Reservasi berhasil diperbarui.'
    );

    redirect('reservasi');
    }



    public function atur_kamar($id)
    {
        $reservasi = $this->db
            ->select('
                reservasi.*,
                tamu.nama_tamu,
                tipe_kamar.nama_tipe
            ')
            ->from('reservasi')
            ->join('tamu', 'tamu.id = reservasi.tamu_id', 'left')
            ->join('tipe_kamar', 'tipe_kamar.id = reservasi.tipe_kamar_id', 'left')
            ->where('reservasi.id', $id)
            ->get()
            ->row_array();

        if (!$reservasi) {
            show_404();
            return;
        }

        if ($reservasi['status_reservasi'] != 'Check-in') {
            $this->session->set_flashdata(
                'error',
                'Nomor kamar hanya dapat diatur untuk reservasi yang sudah dikonfirmasi.'
            );
            redirect('reservasi');
            return;
        }

        $data['title'] = 'Atur Nomor Kamar';
        $data['reservasi'] = $reservasi;
        $data['kamar_tersedia'] =
            $this->Reservasi_model->get_kamar_untuk_penempatan($id);
        $data['kamar_terpilih'] =
            $this->Reservasi_model->get_penempatan_kamar($id);
        $data['menus'] = get_user_menus(
            $this->session->userdata('role_id')
        );

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('reservasi/atur_kamar', $data);
        $this->load->view('templates/footer');
    }



  
public function simpan_kamar($id)
{
    $reservasi = $this->Reservasi_model->get_by_id($id);

    if (!$reservasi) {
        show_404();
        return;
    }

    if ($reservasi['status_reservasi'] != 'Check-in') {
        $this->session->set_flashdata(
            'error',
            'Reservasi belum berstatus Check-in.'
        );
        redirect('reservasi');
        return;
    }

    $kamar_id = $this->input->post('kamar_id');

    if (!is_array($kamar_id)) {
        $kamar_id = array();
    }

    $kamar_id = array_values(array_unique($kamar_id));

    if (count($kamar_id) != (int) $reservasi['jumlah_kamar']) {
        $this->session->set_flashdata(
            'error',
            'Jumlah nomor kamar harus sesuai dengan jumlah kamar yang dipesan.'
        );
        redirect('reservasi/atur_kamar/' . $id);
        return;
    }

    $kamar_tersedia =
        $this->Reservasi_model->get_kamar_untuk_penempatan($id);

    $id_tersedia = array();

    foreach ($kamar_tersedia as $kamar) {
        $id_tersedia[] = (string) $kamar['id'];
    }

    foreach ($kamar_id as $pilihan) {
        if (
            !ctype_digit((string) $pilihan) ||
            !in_array((string) $pilihan, $id_tersedia, TRUE)
        ) {
            $this->session->set_flashdata(
                'error',
                'Ada nomor kamar yang tidak tersedia atau tidak valid.'
            );
            redirect('reservasi/atur_kamar/' . $id);
            return;
        }
    }

    $this->db->trans_begin();

    $this->db->delete(
        'reservasi_kamar',
        array('reservasi_id' => $id)
    );

    foreach ($kamar_id as $pilihan) {

        $this->db->insert(
            'reservasi_kamar',
            array(
                'reservasi_id' => $id,
                'kamar_id' => $pilihan
            )
        );

        $this->db
            ->where('id', $pilihan)
            ->update('kamar', array(
                'status' => 'Terisi'
            ));
    }

    if ($this->db->trans_status() === FALSE) {

        $error = $this->db->error();

        $this->db->trans_rollback();

        log_message(
            'error',
            'Gagal menyimpan penempatan kamar: ' .
            print_r($error, TRUE)
        );

        $this->session->set_flashdata(
            'error',
            'Gagal menyimpan nomor kamar.'
        );

    } else {

        $this->db->trans_commit();

        $this->session->set_flashdata(
            'success',
            'Nomor kamar berhasil disimpan.'
        );
    }

    redirect('reservasi');
}



    public function delete($id)
    {
        $reservasi = $this->Reservasi_model->get_by_id($id);

        if (!$reservasi) {
            show_404();
            return;
        }

        $this->Reservasi_model->delete($id);

        $this->session->set_flashdata(
            'success',
            'Reservasi berhasil dihapus.'
        );

        redirect('reservasi');
    }
}
