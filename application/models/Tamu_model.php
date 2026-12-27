<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tamu_model extends CI_Model
{
    public function get_all()
    {
        return $this->db
            ->order_by('id', 'DESC')
            ->get('tamu')
            ->result_array();
    }

    public function get_by_id($id)
    {
        return $this->db
            ->get_where('tamu', array('id' => $id))
            ->row_array();
    }

    public function insert($data)
    {
        return $this->db->insert('tamu', $data);
    }

    public function update($id, $data)
    {
        return $this->db
            ->where('id', $id)
            ->update('tamu', $data);
    }

    public function delete($id)
    {
        return $this->db
            ->delete('tamu', array('id' => $id));
    }
}
