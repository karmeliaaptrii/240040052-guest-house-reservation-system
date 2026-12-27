<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Reservasi_model extends CI_Model
{
    public function get_all()
    {
        $this->db->select('
            reservasi.*,
            tamu.nama_tamu,
            kamar.nama_kamar,
            tipe_kamar.nama_tipe,
            GROUP_CONCAT(DISTINCT kamar_penempatan.nama_kamar
                ORDER BY kamar_penempatan.nama_kamar
                SEPARATOR ", ") AS daftar_nomor_kamar
        ');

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
            'tipe_kamar',
            'tipe_kamar.id = reservasi.tipe_kamar_id',
            'left'
        );

        $this->db->join(
            'reservasi_kamar',
            'reservasi_kamar.reservasi_id = reservasi.id',
            'left'
        );

        $this->db->join(
            'kamar AS kamar_penempatan',
            'kamar_penempatan.id = reservasi_kamar.kamar_id',
            'left'
        );

        $this->db->group_by('reservasi.id');
        $this->db->order_by('reservasi.id', 'DESC');

        return $this->db->get()->result_array();
    }
    
    public function get_by_id($id)
    {
        return $this->db
            ->get_where('reservasi', array('id' => $id))
            ->row_array();
    }

    public function insert($data)
    {
        return $this->db->insert('reservasi', $data);
    }

    public function update($id, $data)
    {
        return $this->db
            ->where('id', $id)
            ->update('reservasi', $data);
    }

    public function delete($id)
    {
        return $this->db
            ->delete('reservasi', array('id' => $id));
    }

    public function get_tamu()
    {
        return $this->db->get('tamu')->result_array();
    }

    public function get_kamar()
    {
        $this->db->select('
            kamar.id,
            kamar.nama_kamar,
            kamar.tipe_kamar_id,
            kamar.status,
            tipe_kamar.nama_tipe,
            tipe_kamar.harga AS harga
        ');

        $this->db->from('kamar');
        $this->db->join(
            'tipe_kamar',
            'tipe_kamar.id = kamar.tipe_kamar_id',
            'left'
        );

        return $this->db->get()->result_array();
    }

    public function cek_kamar_bentrok(
        $kamar_id,
        $checkin,
        $checkout,
        $reservasi_id = NULL
    ) {
        $status_aktif = array(
            'Menunggu',
            'Menunggu pembayaran',
            'Menunggu verifikasi',
            'Dikonfirmasi',
            'Check-in',
            'checkin'
        );

        $this->db
            ->from('reservasi')
            ->where('kamar_id', $kamar_id)
            ->where('tanggal_checkin <', $checkout)
            ->where('tanggal_checkout >', $checkin)
            ->where_in('status_reservasi', $status_aktif);

        if ($reservasi_id !== NULL) {
            $this->db->where('id !=', $reservasi_id);
        }

        return $this->db->count_all_results() > 0;
    }

    public function get_kamar_tersedia(
        $checkin,
        $checkout,
        $reservasi_id = NULL
    ) {
        $semua_kamar = $this->get_kamar();
        $kamar_tersedia = array();

        foreach ($semua_kamar as $kamar) {
            if ($kamar['status'] == 'Perbaikan') {
                continue;
            }

            if ($this->cek_kamar_bentrok(
                $kamar['id'],
                $checkin,
                $checkout,
                $reservasi_id
            )) {
                continue;
            }

            $kamar_tersedia[] = $kamar;
        }

        return $kamar_tersedia;
    }

        public function get_jumlah_kamar_tersedia(
        $tipe_kamar_id,
        $checkin,
        $checkout,
        $reservasi_id = NULL
    ) {
        $total_unit = $this->db
            ->where('tipe_kamar_id', $tipe_kamar_id)
            ->where('status !=', 'Perbaikan')
            ->count_all_results('kamar');

        $status_aktif = array(
            'Menunggu',
            'Menunggu pembayaran',
            'Menunggu verifikasi',
            'Dikonfirmasi',
            'Check-in',
            'checkin'
        );

        $this->db
            ->select_sum('jumlah_kamar')
            ->from('reservasi')
            ->where('tipe_kamar_id', $tipe_kamar_id)
            ->where('tanggal_checkin <', $checkout)
            ->where('tanggal_checkout >', $checkin)
            ->where_in('status_reservasi', $status_aktif);

        if ($reservasi_id !== NULL) {
            $this->db->where('id !=', $reservasi_id);
        }

        $reservasi = $this->db->get()->row();

        $jumlah_dipesan = $reservasi->jumlah_kamar
            ? (int) $reservasi->jumlah_kamar
            : 0;

        return max(0, $total_unit - $jumlah_dipesan);
    }


    public function get_kamar_untuk_penempatan($reservasi_id)
    {
        $reservasi = $this->get_by_id($reservasi_id);

        if (!$reservasi) {
            return array();
        }

        $semua_kamar = $this->db
            ->where('tipe_kamar_id', $reservasi['tipe_kamar_id'])
            ->where('status !=', 'Perbaikan')
            ->get('kamar')
            ->result_array();

        $kamar_tersedia = array();

        foreach ($semua_kamar as $kamar) {
            $status_aktif = array(
                'Menunggu',
                'Menunggu pembayaran',
                'Menunggu verifikasi',
                'Dikonfirmasi',
                'Check-in',
                'checkin'
            );

            $bentrok_penempatan = $this->db
                ->from('reservasi_kamar rk')
                ->join(
                    'reservasi r',
                    'r.id = rk.reservasi_id'
                )
                ->where('rk.kamar_id', $kamar['id'])
                ->where('r.id !=', $reservasi_id)
                ->where('r.tanggal_checkin <', $reservasi['tanggal_checkout'])
                ->where('r.tanggal_checkout >', $reservasi['tanggal_checkin'])
                ->where_in('r.status_reservasi', $status_aktif)
                ->count_all_results() > 0;

            // Cek penempatan lama melalui reservasi.kamar_id
            $bentrok_lama = $this->db
                ->from('reservasi')
                ->where('kamar_id', $kamar['id'])
                ->where('id !=', $reservasi_id)
                ->where('tanggal_checkin <', $reservasi['tanggal_checkout'])
                ->where('tanggal_checkout >', $reservasi['tanggal_checkin'])
                ->where_in('status_reservasi', $status_aktif)
                ->count_all_results() > 0;

            if (!$bentrok_penempatan && !$bentrok_lama) {
                $kamar_tersedia[] = $kamar;
            }
        }

        return $kamar_tersedia;
    }

    public function get_penempatan_kamar($reservasi_id)
    {
        return $this->db
            ->select('
                reservasi_kamar.*,
                kamar.nama_kamar,
                kamar.tipe_kamar_id
            ')
            ->from('reservasi_kamar')
            ->join(
                'kamar',
                'kamar.id = reservasi_kamar.kamar_id'
            )
            ->where('reservasi_kamar.reservasi_id', $reservasi_id)
            ->get()
            ->result_array();
    }

}
