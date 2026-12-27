<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cek_reservasi extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->library('session');
    }

    public function index()
    {
        $data['title'] = 'Cek Reservasi - Puri Kelapa Guest House';
        $data['hasil'] = NULL;

        $this->load->view('public/templates/header', $data);
        $this->load->view('public/cek_reservasi', $data);
        $this->load->view('public/footer');
    }

    public function proses()
    {
        if ($this->input->method() !== 'post') {
            redirect('cek-reservasi');
            return;
        }

        // Ambil kode reservasi dan nomor telepon
        $kode = strtoupper(trim(
            $this->input->post('kode_reservasi', TRUE)
        ));

        $no_telepon = trim(
            $this->input->post('no_telepon', TRUE)
        );

        // Validasi format kode reservasi baru
        if (
            !preg_match('/^PKG-\d{6}-\d{6}$/', $kode) ||
            $no_telepon === ''
        ) {
            $this->session->set_flashdata(
                'error',
                'Kode reservasi atau nomor HP tidak ditemukan.'
            );

            redirect('cek-reservasi');
            return;
        }

        // Cari reservasi berdasarkan kode dan nomor HP
        $reservasi = $this->db
            ->select('
                reservasi.*,
                tamu.nama_tamu,
                tamu.no_telepon,
                tipe_kamar.nama_tipe,
                pembayaran.status_pembayaran,
                pembayaran.bukti_pembayaran,
                pembayaran.metode_pembayaran,
                pembayaran.tanggal_pembayaran
            ')
            ->from('reservasi')
            ->join(
                'tamu',
                'tamu.id = reservasi.tamu_id'
            )
            ->join(
                'tipe_kamar',
                'tipe_kamar.id = reservasi.tipe_kamar_id'
            )
            ->join(
                'pembayaran',
                'pembayaran.reservasi_id = reservasi.id',
                'left'
            )
            ->where('reservasi.kode_reservasi', $kode)
            ->where('tamu.no_telepon', $no_telepon)
            ->get()
            ->row_array();

        // Jika data tidak ditemukan
        if (empty($reservasi)) {
            $this->session->set_flashdata(
                'error',
                'Kode reservasi atau nomor HP tidak ditemukan.'
            );

            redirect('cek-reservasi');
            return;
        }

        // Tampilkan hasil pencarian
        $data['title'] = 'Status Reservasi - Puri Kelapa Guest House';
        $data['hasil'] = $reservasi;

        $this->load->view('public/templates/header', $data);
        $this->load->view('public/cek_reservasi', $data);
        $this->load->view('public/footer');
    }
}
