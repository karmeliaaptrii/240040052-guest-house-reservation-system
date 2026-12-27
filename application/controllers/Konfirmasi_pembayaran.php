
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Konfirmasi_pembayaran extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->library('session');
    }

    public function index($id = NULL)
    {
        if ($id === NULL || !is_numeric($id)) {
            show_404();
            return;
        }

        // Periksa session booking
        $booking_id = $this->session->userdata('booking_reservasi_id');

        if (!$booking_id || (int) $booking_id !== (int) $id) {
            show_404();
            return;
        }

        // Ambil data reservasi dari database
        $data['reservasi'] = $this->db
            ->select('
                reservasi.*,
                tamu.nama_tamu,
                tamu.email,
                tamu.no_telepon,
                tipe_kamar.nama_tipe,
                tipe_kamar.harga,
                pembayaran.status_pembayaran,
                pembayaran.bukti_pembayaran
            ')
            ->from('reservasi')
            ->join('tamu', 'tamu.id = reservasi.tamu_id')
            ->join('tipe_kamar', 'tipe_kamar.id = reservasi.tipe_kamar_id')
            ->join('pembayaran', 'pembayaran.reservasi_id = reservasi.id', 'left')
            ->where('reservasi.id', $id)
            ->get()
            ->row_array();

        if (empty($data['reservasi'])) {
            show_404();
            return;
        }

        $data['title'] = 'Pembayaran Reservasi - Puri Kelapa Guest House';

        // Informasi rekening
        $data['nama_bank'] = 'BCA';
        $data['nomor_rekening'] = '77091328';
        $data['nama_pemilik_rekening'] = 'Puri Kelapa';

        $this->load->view('public/templates/header', $data);
        $this->load->view('public/konfirmasi_pembayaran', $data);
        $this->load->view('public/footer');
    }

    public function upload($id = NULL)
    {
        if ($id === NULL || !is_numeric($id)) {
            show_404();
            return;
        }

        // Periksa session booking
        $booking_id = $this->session->userdata('booking_reservasi_id');

        if (!$booking_id || (int) $booking_id !== (int) $id) {
            show_404();
            return;
        }

        // Pastikan request menggunakan POST
        if ($this->input->method() !== 'post') {
            show_404();
            return;
        }

        // Ambil data reservasi
        $reservasi = $this->db
            ->get_where('reservasi', array('id' => $id))
            ->row_array();

        if (empty($reservasi)) {
            show_404();
            return;
        }

        // Periksa pembayaran sebelumnya
        $pembayaran = $this->db
            ->get_where('pembayaran', array('reservasi_id' => $id))
            ->row_array();

        if (
            !empty($pembayaran) &&
            in_array(
                $pembayaran['status_pembayaran'],
                array('Menunggu verifikasi', 'Berhasil')
            )
        ) {
            $this->session->set_flashdata(
                'error',
                'Bukti pembayaran sudah dikirim atau pembayaran sudah berhasil.'
            );

            redirect('konfirmasi_pembayaran/index/' . $id);
            return;
        }

        // Pengaturan upload
        $folder = FCPATH . 'assets/uploads/pembayaran/';

        if (!is_dir($folder)) {
            mkdir($folder, 0755, TRUE);
        }

        $config['upload_path']   = $folder;
        $config['allowed_types'] = 'jpg|jpeg|png';
        $config['max_size']      = 2048;
        $config['encrypt_name']  = TRUE;

        $this->load->library('upload', $config);

        // Proses upload bukti
        if (!$this->upload->do_upload('bukti_pembayaran')) {

            $this->session->set_flashdata(
                'error',
                strip_tags($this->upload->display_errors('', ''))
            );

            redirect('konfirmasi_pembayaran/index/' . $id);
            return;
        }

        $file = $this->upload->data();

        // Data pembayaran
        $data_pembayaran = array(
            'reservasi_id'       => $id,
            'tanggal_pembayaran' => date('Y-m-d'),
            'jumlah_pembayaran'  => $reservasi['total_harga'],
            'metode_pembayaran'  => 'Transfer Bank',
            'status_pembayaran'  => 'Menunggu verifikasi',
            'bukti_pembayaran'   => $file['file_name']
        );

        // Mulai transaksi
        $this->db->trans_begin();

        if (!empty($pembayaran)) {
            $this->db
                ->where('id', $pembayaran['id'])
                ->update('pembayaran', $data_pembayaran);
        } else {
            $this->db->insert('pembayaran', $data_pembayaran);
        }

        // Ubah status reservasi
        $this->db
            ->where('id', $id)
            ->update('reservasi', array(
                'status_reservasi' => 'Menunggu verifikasi'
            ));

        // Periksa transaksi
        if ($this->db->trans_status() === FALSE) {

            $this->db->trans_rollback();

            if (file_exists($folder . $file['file_name'])) {
                unlink($folder . $file['file_name']);
            }

            $this->session->set_flashdata(
                'error',
                'Bukti pembayaran gagal disimpan. Silakan coba kembali.'
            );

            redirect('konfirmasi_pembayaran/index/' . $id);
            return;
        }

        // Simpan transaksi
        $this->db->trans_commit();

        // Hapus bukti lama jika ada
        if (
            !empty($pembayaran) &&
            !empty($pembayaran['bukti_pembayaran'])
        ) {
            $file_lama = $folder . $pembayaran['bukti_pembayaran'];

            if (file_exists($file_lama)) {
                unlink($file_lama);
            }
        }

        $this->session->set_flashdata(
            'success',
            'Bukti pembayaran berhasil dikirim. Silakan menunggu verifikasi Administrator.'
        );

        redirect('konfirmasi_pembayaran/index/' . $id);
    }
}
