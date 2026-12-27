
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan_model extends CI_Model
{
    public function get_total_reservasi()
    {
        return $this->db->count_all('reservasi');
    }

    public function get_total_pendapatan()
    {
        $this->db->select_sum('jumlah_pembayaran');
        $this->db->where('status_pembayaran', 'Berhasil');

        $result = $this->db->get('pembayaran')->row_array();

        return $result['jumlah_pembayaran'] ?? 0;
    }

    public function get_total_tamu()
    {
        return $this->db->count_all('tamu');
    }

    public function get_total_kamar()
    {
        return $this->db->count_all('kamar');
    }

    // Mengambil maksimal 5 reservasi terbaru
    public function get_reservasi_terbaru()
    {
        $this->db->select("
            reservasi.*,
            tamu.nama_tamu,
            COALESCE(
                daftar_kamar.nama_kamar,
                kamar.nama_kamar,
                '-'
            ) AS nama_kamar
        ", FALSE);

        $this->db->from('reservasi');

        $this->db->join(
            'tamu',
            'tamu.id = reservasi.tamu_id',
            'left'
        );

        $this->db->join(
            'reservasi_kamar',
            'reservasi_kamar.reservasi_id = reservasi.id',
            'left'
        );

        $this->db->join(
            'kamar',
            'kamar.id = reservasi.kamar_id',
            'left'
        );

        $this->db->join(
            '(SELECT
                reservasi_kamar.reservasi_id,
                GROUP_CONCAT(
                    DISTINCT kamar.nama_kamar
                    ORDER BY kamar.nama_kamar
                    SEPARATOR ", "
                ) AS nama_kamar
              FROM reservasi_kamar
              JOIN kamar
                ON kamar.id = reservasi_kamar.kamar_id
              GROUP BY reservasi_kamar.reservasi_id
            ) AS daftar_kamar',
            'daftar_kamar.reservasi_id = reservasi.id',
            'left',
            FALSE
        );

        $this->db->group_by('reservasi.id');
        $this->db->order_by('reservasi.id', 'DESC');
        $this->db->limit(5);

        return $this->db->get()->result_array();
    }

    // Mengambil daftar tamu yang sedang Check-in
    public function get_tamu_checkin()
    {
        $this->db->select("
            reservasi.id,
            reservasi.kode_reservasi,
            reservasi.tanggal_checkin,
            reservasi.tanggal_checkout,
            tamu.nama_tamu,
            COALESCE(
                daftar_kamar.nama_kamar,
                kamar.nama_kamar,
                '-'
            ) AS nama_kamar
        ", FALSE);

        $this->db->from('reservasi');

        $this->db->join(
            'tamu',
            'tamu.id = reservasi.tamu_id',
            'left'
        );

        $this->db->join(
            'kamar',
            'kamar.id = reservasi.kamar_id',
            'left'
        );

        $this->db->join(
            '(SELECT
                reservasi_kamar.reservasi_id,
                GROUP_CONCAT(
                    DISTINCT kamar.nama_kamar
                    ORDER BY kamar.nama_kamar
                    SEPARATOR ", "
                ) AS nama_kamar
              FROM reservasi_kamar
              JOIN kamar
                ON kamar.id = reservasi_kamar.kamar_id
              GROUP BY reservasi_kamar.reservasi_id
            ) AS daftar_kamar',
            'daftar_kamar.reservasi_id = reservasi.id',
            'left',
            FALSE
        );

        $this->db->where('reservasi.status_reservasi', 'Check-in');
        $this->db->order_by('reservasi.tanggal_checkin', 'DESC');

        return $this->db->get()->result_array();
    }
}
