<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model
{
    public function get_all()
    {
        $this->db->select('users.*, roles.role_name');
        $this->db->from('users');
        $this->db->join('roles', 'roles.id = users.role_id');
        return $this->db->get()->result_array();
    }

    public function get_by_id($id)
    {
        return $this->db
            ->get_where('users', array('id' => $id))
            ->row_array();
    }

    public function insert($data)
    {
        return $this->db->insert('users', $data);
    }

    public function update($id, $data)
    {
        return $this->db
            ->where('id', $id)
            ->update('users', $data);
    }

    public function delete($id)
    {
        return $this->db->delete('users', array('id' => $id));
    }

    public function get_roles()
    {
        return $this->db->get('roles')->result_array();
    }

    public function email_exists($email, $exclude_id)
    {
    $this->db->where('email', $email);
    $this->db->where('id !=', $exclude_id);

    return $this->db->get('users')->num_rows() > 0;
    }
}
