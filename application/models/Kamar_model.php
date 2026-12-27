<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kamar_model extends CI_Model
{
    public function get_all()
    {
        return $this->db
            ->select('
                kamar.*,
                tipe_kamar.nama_tipe,
                tipe_kamar.harga AS harga_tipe,
                tipe_kamar.fasilitas AS fasilitas_tipe,
                tipe_kamar.foto AS foto_tipe
            ')
            ->from('kamar')
            ->join(
                'tipe_kamar',
                'tipe_kamar.id = kamar.tipe_kamar_id',
                'left'
            )
            ->order_by('kamar.id', 'DESC')
            ->get()
            ->result_array();
    }

    public function get_by_id($id)
    {
        return $this->db
            ->get_where('kamar', array('id' => $id))
            ->row_array();
    }

    public function cek_nomor_kamar($nama_kamar, $id = NULL)
    {
    $this->db->where('nama_kamar', $nama_kamar);

    if ($id !== NULL) {
        $this->db->where('id !=', $id);
    }

    return $this->db->count_all_results('kamar') > 0;
}

    public function insert($data)
    {
        $this->db->insert('kamar', $data);

        return $this->db->insert_id();
    }

    public function update($id, $data)
    {
        return $this->db
            ->where('id', $id)
            ->update('kamar', $data);
    }

    public function delete($id)
    {
        return $this->db
            ->where('id', $id)
            ->delete('kamar');
    }
}
