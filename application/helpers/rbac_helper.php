<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('check_access')) {
    function check_access()
    {
        $CI =& get_instance();

        if (!$CI->session->userdata('logged_in')) {
            redirect('auth');
        }

        $role_id = $CI->session->userdata('role_id');
        $url = $CI->uri->segment(1);

        if ($url == '' || $url == 'auth') {
            return;
        }

        $CI->db->where('url', $url);
        $menu = $CI->db->get('menus')->row_array();

        if (!$menu) {
            show_404();
        }

        $CI->db->where('role_id', $role_id);
        $CI->db->where('menu_id', $menu['id']);
        $access = $CI->db->get('role_access_menu')->row_array();

        if (!$access) {
            show_error('Anda tidak memiliki akses ke halaman ini.', 403);
        }
    }
}

if (!function_exists('get_user_menus')) {
    function get_user_menus($role_id)
    {
        $CI =& get_instance();

        $CI->db->select('menus.*');
        $CI->db->from('menus');
        $CI->db->join(
            'role_access_menu',
            'role_access_menu.menu_id = menus.id'
        );
        $CI->db->where('role_access_menu.role_id', $role_id);
        $CI->db->where('menus.is_active', 1);

        return $CI->db->get()->result_array();
    }
}

if (!function_exists('has_access')) {
    function has_access($role_id, $menu_id)
    {
        $CI =& get_instance();

        $CI->db->where('role_id', $role_id);
        $CI->db->where('menu_id', $menu_id);

        return $CI->db->get('role_access_menu')->num_rows() > 0;
    }
}
