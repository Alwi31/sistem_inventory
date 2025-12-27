<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Menu_model extends CI_Model
{
    /**
     * Ambil menu utama berdasarkan Role
     */
    public function getMenuWithSubmenuByRole($role_id)
    {
        // 1. Ambi menu yang boleh diakses role
        $menu = $this->db
            ->select('user_menu.id, user_menu.menu')
            ->from('user_menu')
            ->join('user_access_menu', 'user_menu.id = user_access_menu.menu_id')
            ->where('user_access_menu.role_id', $role_id)
            ->order_by('user_menu.id', 'ASC')
            ->get()
            ->result_array();

        // 2. Ambil Submenu per Menu
        foreach ($menu as &$menus) {
            $this->db->where('menu_id', $menus['id']);
            $this->db->where('is_active', 1);

            // Filter khusus Operator
            if ($role_id == 2) {
                $this->db->where_in('title', [
                    'Dashboard',
                    'My Profile',
                    'Edit Profile',
                    'Barang'
                ]);
            }

            $menus['submenu'] = $this->db
                ->get('user_sub_menu')
                ->result_array();
        }

        return $menu;
    }

    /**
     * Ambil Submenu per Menu
     */
    // public function getSubMenu($menu_id)
    // {
    //     return $this->db
    //         ->where('menu_id', $menu_id)
    //         ->where('is_active', 1)
    //         ->get('user_sub_menu')
    //         ->result_array();
    // }
}
