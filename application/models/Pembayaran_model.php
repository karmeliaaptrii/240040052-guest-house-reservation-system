<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pembayaran_model extends CI_Model
{
    public function get_all()
    {
        $this->db->select('
            pembayaran.*,
            reservasi.id AS kode_reservasi,
            tamu.nama_tamu
        ');

        $this->db->from('pembayaran');
        $this->db->join(
            'reservasi',
            'reservasi.id = pembayaran.reservasi_id'
        );
        $this->db->join(
            'tamu',
            'tamu.id = reservasi.tamu_id'
        );
        $this->db->order_by('pembayaran.id', 'DESC');

        return $this->db->get()->result_array();
    }

    public function get_by_id($id)
    {
        return $this->db
            ->get_where('pembayaran', array('id' => $id))
            ->row_array();
    }

    public function insert($data)
    {
        return $this->db->insert('pembayaran', $data);
    }

    public function update($id, $data)
    {
        return $this->db
            ->where('id', $id)
            ->update('pembayaran', $data);
    }

    public function delete($id)
    {
        return $this->db
            ->delete('pembayaran', array('id' => $id));
    }

    public function get_reservasi()
    {
        return $this->db->get('reservasi')->result_array();
    }
}