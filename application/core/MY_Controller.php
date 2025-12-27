<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Base Controller untk halaman yang membutuhkan authentication
 * Semua controller yg butuh login harus extend class ini
 */
class MY_Controller extends CI_Controller
{
    protected $data = []; // Data yg akan dikirim ke view

    public function __construct()
    {
        parent::__construct();
        // Load Library/Helper yg sering dipakai
        $this->load->library(['form_validation', 'pagination']);
        $this->load->helper(['url', 'form', 'auth']);
        $this->load->model('Menu_model');
        // Cek login + access control otomatis
        is_login();
        // check_access($role_id, $menu_id);
        // Set default data yg selalu dipakai
        $this->_setDefaultData();

        $this->data['menu'] = $this->Menu_model
            ->getMenuWithSubmenuByRole(
                $this->session->userdata('role_id')
            );
    }

    /**
     * Set data default untk semua view
     * @return void
     */
    private function _setDefaultData()
    {
        $this->data['user'] = get_user_data();
    }

    /**
     * Helper untk load view dengan template lengkap
     * @param string $view_name Nama File View (dengan path)
     * @param array $additional_data Data tambahan untk view
     * @return void
     */
    protected function render($view_name, $additional_data = [])
    {
        // Merge data default dengan data tambahan
        $view_data = array_merge($this->data, $additional_data);

        // Load semua template
        $this->load->view('templates/header', $view_data);
        $this->load->view('templates/sidebar', $view_data);
        $this->load->view('templates/topbar', $view_data);
        $this->load->view($view_name, $view_data);
        $this->load->view('templates/footer', $view_data);
    }

    /**
     * Set flash message untk notifikasi
     * @param string $message Pesan yg akan ditampilkan
     * @param string $type Tipe alert (success, danger, warning, info)
     * @return void
     */
    protected function setFlashMessage($message, $type = 'success')
    {
        $alert_class = "alert alert-{$type} alert-dismissible fade show";
        $html       = "<div class='{$alert_class}' role='alert'>";
        $html      .= $message;
        $html      .= '<button type="button" class="close" data-dismiss="alert" aria-label="close">';
        $html      .= '<span aria-hidden="true">&times;</span>';
        $html      .= '</button></div>';

        $this->session->set_flashdata('message', $html);
    }

    /**
     * Validasi AJAX request
     * Redirect jika bukan ajax request
     * @return void
     */
    protected function validateAjax()
    {
        if (!$this->input->is_ajax_request()) {
            show_404();
        }
    }

    /**
     * JSON response helper
     * @param array $data Data yg akan di return
     * @param int $status HTTP status code
     * @return void
     */
    protected function jsonResponse($data, $status = 200)
    {
        $this->output
            ->set_status_header($status)
            ->set_content_type('application/json', 'utf-8')
            ->set_output(json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))
            ->_display();
        exit;
    }
}

/**
 * Public Controller untk halaman yg tidak membutuhkan authentication
 * Untk Landing Page, About, Contact, dll
 */
class Public_Contoller extends CI_Controller
{
    protected $data = [];

    public function __construct()
    {
        parent::__construct();
        $this->load->helper(['url', 'form']);
    }

    /**
     * Render view tanpa authentication
     * @param string $view_name Nama file View
     * @param array $data Data untk view
     * @return void
     */
    protected function render($view_name, $data = [])
    {
        $this->load->view($view_name, $data);
    }
}
