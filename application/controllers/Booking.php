
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Booking extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->model('Tipe_kamar_model');
        $this->load->library('form_validation');
        $this->load->library('session');
    }

    public function index()
    {
        redirect('home#booking');
    }

    public function simpan()
    {
        if ($this->input->method() !== 'post') {
            redirect('home#booking');
            return;
        }

        $nama_tamu = trim($this->input->post('nama_tamu', TRUE));
        $no_telepon = trim($this->input->post('no_telepon', TRUE));
        $email = trim($this->input->post('email', TRUE));
        $alamat = trim($this->input->post('alamat', TRUE));

        $tipe_kamar_id = (int) $this->input->post('tipe_kamar_id');
        $jumlah_kamar = (int) $this->input->post('jumlah_kamar');
        $jumlah_tamu = (int) $this->input->post('jumlah_tamu');

        $tanggal_checkin = $this->input->post('tanggal_checkin', TRUE);
        $tanggal_checkout = $this->input->post('tanggal_checkout', TRUE);

        // Validasi data wajib
        if (
            $nama_tamu === '' ||
            $no_telepon === '' ||
            $tipe_kamar_id <= 0 ||
            $jumlah_kamar <= 0 ||
            $jumlah_tamu <= 0 ||
            !$tanggal_checkin ||
            !$tanggal_checkout
        ) {
            $this->session->set_flashdata(
                'error',
                'Mohon lengkapi semua data wajib reservasi.'
            );

            redirect('home#booking');
            return;
        }

        // Validasi tanggal
        $checkin = DateTime::createFromFormat('!Y-m-d', $tanggal_checkin);
        $checkout = DateTime::createFromFormat('!Y-m-d', $tanggal_checkout);

        if (
            !$checkin ||
            !$checkout ||
            $checkin->format('Y-m-d') !== $tanggal_checkin ||
            $checkout->format('Y-m-d') !== $tanggal_checkout ||
            $checkout <= $checkin
        ) {
            $this->session->set_flashdata(
                'error',
                'Tanggal check-out harus setelah tanggal check-in.'
            );

            redirect('home#booking');
            return;
        }

        // Ambil data tipe kamar
        $tipe = $this->Tipe_kamar_model->get_by_id($tipe_kamar_id);

        if (empty($tipe)) {
            $this->session->set_flashdata(
                'error',
                'Tipe kamar tidak ditemukan.'
            );

            redirect('home#booking');
            return;
        }

        $jumlah_malam = $checkin->diff($checkout)->days;

        // Mulai transaksi database
        $this->db->trans_begin();

        // Periksa ketersediaan kamar
        $tersedia = $this->Tipe_kamar_model->get_jumlah_tersedia(
            $tipe_kamar_id,
            $tanggal_checkin,
            $tanggal_checkout
        );

        if ($jumlah_kamar > $tersedia) {
            $this->db->trans_rollback();

            $this->session->set_flashdata(
                'error',
                'Maaf, kamar yang tersedia hanya ' . $tersedia . ' unit.'
            );

            redirect('home#booking');
            return;
        }

        // Simpan data tamu
        $data_tamu = array(
            'nama_tamu' => $nama_tamu,
            'no_telepon' => $no_telepon,
            'email' => $email !== '' ? $email : NULL,
            'alamat' => $alamat !== '' ? $alamat : NULL
        );

        $this->db->insert('tamu', $data_tamu);
        $tamu_id = $this->db->insert_id();

        // Hitung total harga
        $total_harga = (float) $tipe['harga']
            * $jumlah_malam
            * $jumlah_kamar;

        // Siapkan data reservasi
        $data_reservasi = array(
            'tamu_id' => $tamu_id,
            'kamar_id' => NULL,
            'tipe_kamar_id' => $tipe_kamar_id,
            'jumlah_kamar' => $jumlah_kamar,
            'tanggal_checkin' => $tanggal_checkin,
            'tanggal_checkout' => $tanggal_checkout,
            'jumlah_tamu' => $jumlah_tamu,
            'status_reservasi' => 'Menunggu pembayaran',
            'total_harga' => $total_harga
        );

        // Simpan reservasi
        $this->db->insert('reservasi', $data_reservasi);

        // Ambil ID reservasi yang benar-benar dibuat
        $reservasi_id = $this->db->insert_id();

        // Buat kode reservasi berdasarkan ID tersebut
        $kode_reservasi = 'PKG-' . date('Ym') . '-' . str_pad(
            $reservasi_id,
            6,
            '0',
            STR_PAD_LEFT
        );

        // Simpan kode reservasi ke database
        $this->db->where('id', $reservasi_id);
        $this->db->update(
            'reservasi',
            array('kode_reservasi' => $kode_reservasi)
        );

        // Periksa hasil transaksi
        if (
            $this->db->trans_status() === FALSE ||
            !$reservasi_id
        ) {
            $this->db->trans_rollback();

            $this->session->set_flashdata(
                'error',
                'Reservasi gagal disimpan. Silakan coba kembali.'
            );

            redirect('home#booking');
            return;
        }

        // Simpan transaksi
        $this->db->trans_commit();

        // Simpan informasi reservasi ke session
        $this->session->set_userdata(
            'booking_reservasi_id',
            $reservasi_id
        );

        $this->session->set_userdata(
            'kode_reservasi',
            $kode_reservasi
        );

        // Arahkan ke halaman pembayaran
        redirect('konfirmasi_pembayaran/index/' . $reservasi_id);
    }
}
