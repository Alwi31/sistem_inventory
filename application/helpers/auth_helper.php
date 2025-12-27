<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Cek apakah user sudah login
 * Redirect ke halaman Auth jika belum login
 * @return void
 */
function is_login()
{
    $ci = get_instance();

    // 1. Cek apakah user sudah login
    if (!$ci->session->userdata('email')) {
        redirect('auth');
        return;
    }

    // 2. Ambil role_id user
    $role_id = $ci->session->userdata('role_id');

    // 3. Ambil URL segment pertama
    $url = $ci->uri->segment(1);

    // 4. Cari Submenu berdasarkan URL (bukan menu name)
    // Karena di database: Submenu='Dashboard' tapi url='admin'
    $subMenu = $ci->db->get_where('user_sub_menu', [
        'url'       => $url,
        'is_active' => 1
    ])->row_array();

    // $subMenu = $ci->db->get_where('user_menu', [
    //     'menu' => $menu
    // ])->row_array();

    // 5. Jika menu tidak ditemukan, allow
    if (!$subMenu) {
        return;
    }

    // 6. Cek apakah role punya akses
    $access = $ci->db->get_where('user_access_menu', [
        'role_id' => $role_id,
        'menu_id' => $subMenu['menu_id']
    ])->num_rows();

    // 7. Jika tidak punya akses, redirect blocked
    if ($access < 1) {
        redirect('auth/blocked');
    }
}

/**
 * Cek apakah user punya akses ke menu tertentu
 * Redirect ke halaman blocked jika tidak punya akses nya
 * @param string|null $menu_name Nama menu (null = auto detect dari URL)
 * @return void
 */
function check_access($role_id, $menu_id)
{
    $ci = get_instance();

    $result = $ci->db->get_where('user_access_menu', [
        'role_id' => $role_id,
        'menu_id' => $menu_id,
    ]);

    if ($result->num_rows() > 0) {
        return "checked='checked'";
    }

    return '';
}


/**
 * Cek apakah role tertentu punya akses ke menu tertentu
 * Digunakan untk render checkbox di halaman role access
 * @param int $role_id ID role
 * @param int $menu_id ID menu
 * @return string HTML attribute "checked='checked'" atau empty string
 */
// function check_role_access($role_id, $menu_id)
// {
    
// }

/**
 * Ambil data user yang sedang login
 * @return array|null
 */
function get_user_data()
{
    $ci = get_instance();

    $email = $ci->session->userdata('email');

    if (!$email) {
        return null;
    }
    return $ci->db->get_where('user', ['email' => $email])->row_array();
}

/**
 * Cek apakah user adalah admin (role_id = 1)
 * @return bool
 */
function is_admin()
{
    $ci = get_instance();
    return $ci->session->userdata('role_id') == 1;
}
