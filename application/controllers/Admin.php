<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Admin Controller
 * Handle role management & access control
 */
class Admin extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Dashboard_model');
    }

    /**
     * Halaman utama admin (redirect ke dashboard)
     * @return void
     */
    public function index()
    {
        $this->data['title'] = 'Dashboard';
        $dashboard_data = $this->Dashboard_model->getDashboardSummary();
        $this->render('dashboard/index', $dashboard_data);
    }

    /**
     * Halaman management role
     * @return void
     */
    public function role()
    {
        $this->data['title'] = 'Role Management';

        // Ambil semua role dari database
        $this->data['role'] = $this->db->get('user_role')->result_array();

        // Render view
        $this->render('admin/role');
    }

    /**
     * Tambah role baru
     * @return void
     */
    public function addRole()
    {
        // Set validation
        $this->form_validation->set_rules(
            'role_name',
            'Role Name',
            'required|trim|is_unique[user_role.role]',
            [
                'required' => 'Nama role harus diisi',
                'is_unique' => 'Role sudah ada'
            ]
        );

        if ($this->form_validation->run() == FALSE) {
            $this->data['title'] = 'Tambah Role';
            $this->render('admin/role_form');
        } else {
            $data = [
                'role' => $this->input->post('role_name', TRUE)
            ];

            $this->db->insert('user_role', $data);
            $this->setFlashMessage('Role berhasil ditambahkan');
            redirect('admin/role');
        }
    }

    /**
     * Halaman role access management
     * @param int $role_id ID role
     * @return void
     */
    public function roleAccess($role_id)
    {
        $this->data['title'] = 'Role Access Management';

        // Ambil data role
        $this->data['role'] = $this->db->get_where('user_role', ['id' => $role_id])->row_array();

        // Cek apakah role ditemukan
        if (!$this->data['role']) {
            $this->setFlashMessage('Role tidak ditemukan', 'danger');
            redirect('admin/role');
        }

        // Ambil semua menu kecuali menu Admin (id=1)
        $this->db->where('id !=', 1);
        $this->data['menu'] = $this->db->get('user_menu')->result_array();

        // Render view
        $this->render('admin/role-access');
    }

    /**
     * Toggle access menu untuk role tertentu (AJAX)
     * @return void
     */
    public function changeAccess()
    {
        // Validasi AJAX request
        $this->validateAjax();

        $menu_id = $this->input->post('menuId', TRUE);
        $role_id = $this->input->post('roleId', TRUE);

        // Validasi input
        if (!$menu_id || !$role_id) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Invalid input'
            ], 400);
        }

        $data = [
            'role_id' => $role_id,
            'menu_id' => $menu_id
        ];

        // Cek apakah akses sudah ada
        $result = $this->db->get_where('user_access_menu', $data);

        if ($result->num_rows() < 1) {
            // Belum ada, insert
            $this->db->insert('user_access_menu', $data);
            $action = 'granted';
        } else {
            // Sudah ada, delete (toggle)
            $this->db->delete('user_access_menu', $data);
            $action = 'revoked';
        }

        $this->jsonResponse([
            'success' => true,
            'action' => $action,
            'message' => 'Access ' . $action
        ]);
    }
}

// class Admin extends CI_Controller
// {

//     public function __construct()
//     {
//         parent::__construct();
//         is_login();
//     }

//     public function index()
//     {
//         redirect('dashboard');
//         // $data['title'] = 'Dashboard Admin';
//         // $data['user'] = $this->db->get_where('user', ['email' => $this->session->userdata('email')])->row_array();

//         // $this->load->view('templates/header', $data);
//         // $this->load->view('templates/sidebar', $data);
//         // $this->load->view('templates/topbar', $data);
//         // $this->load->view('admin/index', $data);
//         // $this->load->view('templates/footer');
//     }


//     public function role()
//     {
//         $data['title'] = 'Role';
//         $data['user'] = $this->db->get_where('user', ['email' => $this->session->userdata('email')])->row_array();

//         $data['role'] = $this->db->get('user_role')->result_array();

//         $this->load->view('templates/header', $data);
//         $this->load->view('templates/sidebar', $data);
//         $this->load->view('templates/topbar', $data);
//         $this->load->view('admin/role', $data);
//         $this->load->view('templates/footer');
//     }


//     public function roleAccess($role_id)
//     {
//         $data['title'] = 'Role';
//         $data['user'] = $this->db->get_where('user', ['email' => $this->session->userdata('email')])->row_array();

//         $data['role'] = $this->db->get_where('user_role', ['id' => $role_id])->row_array();

//         $this->db->where('id !=', 1);
//         $data['menu'] = $this->db->get('user_menu')->result_array();

//         $this->load->view('templates/header', $data);
//         $this->load->view('templates/sidebar', $data);
//         $this->load->view('templates/topbar', $data);
//         $this->load->view('admin/role-access', $data);
//         $this->load->view('templates/footer');
//     }

//     public function changeAccess()
//     {
//         $menu_id = $this->input->post('menuId');
//         $role_id = $this->input->post('roleId');

//         $data = [
//             'role_id' => $role_id,
//             'menu_id' => $menu_id
//         ];

//         $result = $this->db->get_where('user_access_menu', $data);

//         if ($result->num_rows() < 1) {
//             $this->db->insert('user_access_menu', $data);
//         } else {
//             $this->db->delete('user_access_menu', $data);
//         }

//         $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">Access Changed!</div>');
//     }
// }
