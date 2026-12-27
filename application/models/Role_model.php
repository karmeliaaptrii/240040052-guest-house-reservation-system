<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Role_model extends CI_Model
{
    public function get_all()
    {
        return $this->db->get('roles')->result_array();
    }

    public function get_by_id($id)
    {
        return $this->db
            ->get_where('roles', array('id' => $id))
            ->row_array();
    }

    public function insert($data)
    {
        return $this->db->insert('roles', $data);
    }

    public function update($id, $data)
    {
        return $this->db
            ->where('id', $id)
            ->update('roles', $data);
    }

    public function delete($id)
    {
        $this->db->delete(
            'role_access_menu',
            array('role_id' => $id)
        );

        return $this->db->delete(
            'roles',
            array('id' => $id)
        );
    }

    public function get_menus()
    {
        return $this->db->get('menus')->result_array();
    }

    public function toggle_access($role_id, $menu_id)
    {
        $data = array(
            'role_id' => $role_id,
            'menu_id' => $menu_id
        );

        $cek = $this->db
            ->get_where('role_access_menu', $data);

        if ($cek->num_rows() < 1) {
            $this->db->insert('role_access_menu', $data);
        } else {
            $this->db->delete('role_access_menu', $data);
        }
    }
}
