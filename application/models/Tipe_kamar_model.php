<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tipe_kamar_model extends CI_Model
{
    public function get_all()
    {
        return $this->db
            ->order_by('id', 'DESC')
            ->get('tipe_kamar')
            ->result_array();
    }

    public function get_by_id($id)
    {
        return $this->db
            ->get_where('tipe_kamar', array('id' => $id))
            ->row_array();
    }

    public function insert($data)
    {
        $this->db->insert('tipe_kamar', $data);
        return $this->db->insert_id();
    }

    public function update($id, $data)
    {
        return $this->db
            ->where('id', $id)
            ->update('tipe_kamar', $data);
    }

    public function delete($id)
    {
        return $this->db
            ->where('id', $id)
            ->delete('tipe_kamar');
    }

    public function get_foto($tipe_kamar_id)
    {
        return $this->db
            ->where('tipe_kamar_id', $tipe_kamar_id)
            ->order_by('urutan', 'ASC')
            ->get('kamar_foto')
            ->result_array();
    }

    public function insert_foto($data)
    {
        return $this->db->insert('kamar_foto', $data);
    }

    public function delete_foto($id)
    {
        return $this->db
            ->where('id', $id)
            ->delete('kamar_foto');
    }

    
    public function get_jumlah_tersedia($tipe_kamar_id, $checkin, $checkout)
    {
        $total_unit = $this->db
            ->where('tipe_kamar_id', $tipe_kamar_id)
            ->where('status !=', 'Perbaikan')
            ->count_all_results('kamar');

        $status_aktif = array(
            'Menunggu pembayaran',
            'Menunggu verifikasi',
            'Dikonfirmasi',
            'checkin'
        );

        $reservasi = $this->db
            ->select_sum('jumlah_kamar')
            ->where('tipe_kamar_id', $tipe_kamar_id)
            ->where('tanggal_checkin <', $checkout)
            ->where('tanggal_checkout >', $checkin)
            ->where_in('status_reservasi', $status_aktif)
            ->get('reservasi')
            ->row();

        $jumlah_dipesan = $reservasi->jumlah_kamar
            ? (int) $reservasi->jumlah_kamar
            : 0;

        return max(0, $total_unit - $jumlah_dipesan);
    }

}
