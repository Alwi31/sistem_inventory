<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Dashboard Controller
 * Menampilkan summary dan statistik inventory
 */
class Dashboard extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        // is_login();

        // Load model yang dibutuhkan
        $this->load->model('Dashboard_model');
    }

    /**
     * Halaman Index Dashboard
     * @return void
     */
    public function index()
    {
        // Set Page title
        $this->data['title'] = 'Dashboard';

        // Ambil data dashboard dari model
        $dashboard_data = $this->Dashboard_model->getDashboardSummary();

        // Render View dengan data
        $this->render('dashboard/index', $dashboard_data);
    }
}
// // Data untuk header dan topbar
        // $data['title'] = 'Dashboard';
        // $data['user'] = $this->db->get_where('user', [
        //     'email' => $this->session->userdata('email')
        // ])->row_array();

        // $summary = $this->Dashboard_model->getDashboardSummary();
        // $data = array_merge($data, $summary);

        // // Load views
        // $this->load->view('templates/header', $data);
        // $this->load->view('templates/sidebar', $data);
        // $this->load->view('templates/topbar', $data);
        // $this->load->view('dashboard/index', $data); // View dashboard baru
        // $this->load->view('templates/footer');