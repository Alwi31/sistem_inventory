<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Barang Controller
 * Handle CRUD untk master data barang
 */
class Barang extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Barang_model');
        // $this->load->helper('url');
        // $this->load->library('pagination');
    }

    /**
     * Halaman list barang dengan pagination & search
     * @return void
     */
    public function index()
    {
        $this->data['title'] = 'Data Barang';

        // Ambil keyword search dari GET
        $keyword = $this->input->get('keyword', TRUE);

        // Setup Pagination
        $pagination_data = $this->_setupPagination($keyword);

        // Ambil data barang dari model
        $this->data['barang'] = $this->Barang_model->getFiltered(
            $keyword,
            $pagination_data['per_page'],
            $pagination_data['offset'],
        );

        // Data untk view
        $this->data['pagination'] = $this->pagination->create_links();
        $this->data['keyword'] = $keyword;
        // Render View
        $this->render('barang/index');
    }

    /**
     * Setup konfigurasi pagination
     * @param string $keyword Keyword pencarian
     * @return array Config pagination
     */
    private function _setupPagination($keyword)
    {
        // Pagination config
        $config['base_url'] = site_url('barang/index');
        $config['total_rows'] = $this->Barang_model->countFiltered($keyword);
        $config['per_page'] = 5; // 5 item per halaman
        $config['uri_segment'] = 3;
        $config['use_page_numbers'] = TRUE;

        // Bootstrap 4 styling
        $config['full_tag_open'] = '<nav><ul class="pagination justify-content-center">';
        $config['full_tag_close'] = '</ul></nav>';

        $config['first_tag_open'] = '<li class="page-item">';
        $config['first_tag_close'] = '</li>';
        $config['first_link'] = '&laquo; First';

        $config['last_tag_open'] = '<li class="page-item">';
        $config['last_tag_close'] = '</li>';
        $config['last_link'] = 'Last &raquo;';

        $config['next_tag_open'] = '<li class="page-item">';
        $config['next_tag_close'] = '</li>';
        $config['next_link'] = 'Next &rsaquo;';

        $config['prev_tag_open'] = '<li class="page-item">';
        $config['prev_tag_close'] = '</li>';
        $config['prev_link'] = '&lsaquo; Prev';

        $config['cur_tag_open'] = '<li class="page-item active"><span class="page-link">';
        $config['cur_tag_close'] = '</span></li>';

        $config['num_tag_open'] = '<li class="page-item">';
        $config['num_tag_close'] = '</li>';
        $config['attributes'] = ['class' => 'page-link'];

        // Initialize pagination
        $this->pagination->initialize($config);
        // Calculate offset (fix PHP 8 Compatibility)
        $page = (int) $this->uri->segment(3);
        $offset = ($page > 1) ? ($page - 1) * $config['per_page'] : 0;

        return [
            'per_page' => $config['per_page'],
            'offset' => $offset
        ];
    }

    /**
     * Form Tambah Barang
     * @return void
     */
    public function tambah()
    {
        $this->data['title'] = 'Tambah Barang';
        // Set form validation rules
        $this->_setValidationRules();

        if ($this->form_validation->run() == FALSE) {
            // Validasi gagal, tampilkan form
            $this->render('barang/form');
        } else {
            // Jika sukses, simpan data
            $this->_saveBarang();
        }
    }

    /**
     * Form Edit Barang
     * @param int $id ID barang
     * @return void
     */
    public function edit($id)
    {
        $this->data['title'] = 'Edit Barang';
        // Ambil data by ID
        $this->data['barang'] = $this->Barang_model->getById($id);

        // Cek Validasi barang ditemukan atau tidak
        if (!$this->data['barang']) {
            $this->setFlashMessage('Data barang tidak ditemukan', 'danger');
            redirect('barang');
        }

        // Set validation rules
        $this->_setValidationRules(true);
        if ($this->form_validation->run() == FALSE) {
            $this->render('barang/form');
        } else {
            $this->_updateBarang($id);
        }
    }

    /**
     * Hapus Barang
     * @param int $id ID barang
     * @return void
     */
    public function hapus($id)
    {
        // Cek apakah barang ada
        $barang = $this->Barang_model->getById($id);

        if (!$barang) {
            $this->setFlashMessage('Data barang tidak ditemukan', 'danger');
            redirect('barang');
        }

        // Hapus data
        $deleted = $this->Barang_model->delete($id);
        if ($deleted) {
            $this->setFlashMessage('Data berhasil dihapus');
        } else {
            $this->setFlashMessage('Gagal menghapus data barang', 'danger');
        }

        redirect('barang');
    }

    /**
     * Set validation rules untk form barang
     * @param bool $is_edit Apakah untk form edit
     * @return void
     */
    private function _setValidationRules($is_edit = false)
    {
        // Kode barang harus unique kecuali saat edit
        $unique_rule = $is_edit ? '' : '|is_unique[barang.kode_barang]';
        $this->form_validation->set_rules(
            'kode_barang',
            'Kode Barang',
            'required|trim' . $unique_rule,
            [
                'required' => 'Kode barang harus diisi',
                'is_unique' => 'Kode barang sudah terdaftar'
            ]
        );

        $this->form_validation->set_rules(
            'stok',
            'Stok',
            'required|numeric|greater_than_equal_to[0]',
            [
                'required' => 'Stok harus diisi',
                'numeric' => 'Stok harus berupa angka',
                'greater_than_equal_to' => 'Stok tidak boleh negatif'
            ]
        );

        $this->form_validation->set_rules(
            'harga_beli',
            'Harga Beli',
            'numeric|greater_than_equal_to[0]',
            [
                'numeric' => 'Harga beli harus berupa angka',
                'greater_than_equal_to' => 'Harga beli tidak boleh negatif'
            ]
        );

        $this->form_validation->set_rules(
            'harga_jual',
            'Harga Jual',
            'required|numeric|greater_than_equal_to[0]',
            [
                'required' => 'Harga jual harus diisi',
                'numeric' => 'Harga jual harus berupa angka',
                'greater_than_equal_to' => 'Harga jual tidak boleh negatif'
            ]
        );
    }

    /**
     * Simpan data barang baru
     * @return void
     */
    private function _saveBarang()
    {
        $data = [
            'kode_barang' => $this->input->post('kode_barang', TRUE),
            'nama_barang' => $this->input->post('nama_barang', TRUE),
            'stok'        => $this->input->post('stok', TRUE),
            'satuan'      => $this->input->post('satuan', TRUE),
            'harga_beli'  => $this->input->post('harga_beli', TRUE) ?: 0,
            'harga_jual'  => $this->input->post('harga_jual', TRUE),
            'created_at'  => date('Y-m-d H:i:s')
        ];

        $inserted = $this->Barang_model->insert($data);

        if ($inserted) {
            $this->setFlashMessage('Data barang berhasil ditambahkan');
        } else {
            $this->setFlashMessage('Gagal menambahkan data barang', 'danger');
        }

        redirect('barang');
    }

    /**
     * Update data barang
     * @param int $id ID barang
     * @return void
     */
    private function _updateBarang($id)
    {
        $data = [
            'kode_barang' => $this->input->post('kode_barang', TRUE),
            'nama_barang' => $this->input->post('nama_barang', TRUE),
            'stok'        => $this->input->post('stok', TRUE),
            'satuan'      => $this->input->post('satuan', TRUE),
            'harga_beli'  => $this->input->post('harga_beli', TRUE) ?: 0,
            'harga_jual'  => $this->input->post('harga_jual', TRUE),
            'updated_at'  => date('Y-m-d H:i:s')
        ];

        $updated = $this->Barang_model->update($id, $data);

        if ($updated) {
            $this->setFlashMessage('Data barang berhasil diupdate');
        } else {
            $this->setFlashMessage('Gagal mengupdate data barang', 'danger');
        }

        redirect('barang');
    }

    /**
     * Export data barang ke Excel (optional)
     * @return void
     */
    public function export()
    {
        // TODO: Implementasi export Excel
        $this->setFlashMessage('Fitur export sedang dalam pengembangan', 'info');
        redirect('barang');
    }
}
    // public function tambah()
    // {
    //     $this->load->view('layout/header');
    //     $this->load->view('barang/form');
    // }

    // public function simpan()
    // {
    //     $data = [
    //         'kode_barang' => $this->input->post('kode_barang'),
    //         'nama_barang' => $this->input->post('nama_barang'),
    //         'satuan' => $this->input->post('satuan'),
    //         'stok' => $this->input->post('stok'),
    //         'harga_beli' => $this->input->post('harga_beli'),
    //         'harga_jual' => $this->input->post('harga_jual')
    //     ];

    //     $this->load->model('Barang_model');
    //     $this->Barang_model->insert($data);

    //     $this->session->set_flashdata(
    //         'success',
    //         'Barang berhasil ditambahkan'
    //     );
    //     redirect('barang');
    // }


    // $this->load->model('Barang_model');
    // $data['barang'] = $this->Barang_model->getById($id);
    // $this->load->view('layout/header');
    // $this->load->view('barang/form', $data);



    // public function update($id)
    // {
    //     $data = [
    //         'nama_barang' => $this->input->post('nama_barang'),
    //         'satuan' => $this->input->post('satuan'),
    //         'stok' => $this->input->post('stok'),
    //         'harga_beli' => $this->input->post('harga_beli'),
    //         'harga_jual' => $this->input->post('harga_jual')
    //     ];

    //     $this->load->model('Barang_model');
    //     $this->Barang_model->update($id, $data);

    //     $this->session->set_flashdata(
    //         'success',
    //         'Barang berhasil diperbarui'
    //     );
    //     redirect('barang');
    // }


/**
 * Code sebelumnya pada index 
 */
// public function index(){}
// $data['title'] = 'Barang';
        // $data['user'] = $this->db->get_where(
        //     'user',
        //     ['email' => $this->session->userdata('email')]
        // )->row_array();

        // $this->load->model('Barang_model');

        // // Ambil keyword search
        // $keyword = $this->input->get('keyword');

        // // Pagination config
        // $config['base_url'] = site_url('barang/index');
        // $config['total_rows'] = $this->Barang_model->countFiltered($keyword);
        // $config['per_page'] = 5;
        // $config['uri_segment'] = 3;
        // $config['use_page_numbers'] = TRUE;

        // // Bootstrap styling
        // $config['full_tag_open'] = '<nav><ul class="pagination justify-content-center">';
        // $config['full_tag_close'] = '</ul></nav>';
        // $config['cur_tag_open'] = '<li class="page-item active"><span class="page-link">';
        // $config['cur_tag_close'] = '</span></li>';
        // $config['num_tag_open'] = '<li class="page-item">';
        // $config['num_tag_close'] = '</li>';
        // $config['attributes'] = ['class' => 'page-link'];

        // // Tambahin prev/next tag juga biar konsisten
        // $config['prev_tag_open'] = '<li class="page-item">';
        // $config['prev_tag_close'] = '</li>';
        // $config['next_tag_open'] = '<li class="page-item">';
        // $config['next_tag_close'] = '</li>';
        // $config['first_tag_open'] = '<li class="page-item">';
        // $config['first_tag_close'] = '</li>';
        // $config['last_tag_open'] = '<li class="page-item">';
        // $config['last_tag_close'] = '</li>';

        // $this->pagination->initialize($config);

        // // OFFSET (FIX PHP 8)
        // $page = (int) $this->uri->segment(3);
        // $offset = ($page > 1) ? ($page - 1) * $config['per_page'] : 0;

        // $data['barang'] = $this->Barang_model
        //     ->getFiltered($keyword, $config['per_page'], $offset);

        // $data['pagination'] = $this->pagination->create_links();
        // $data['keyword'] = $keyword;

        // // Render view
        // $this->load->view('templates/header', $data);
        // $this->load->view('templates/sidebar', $data);
        // $this->load->view('templates/topbar', $data);
        // $this->load->view('barang/index', $data);
        // $this->load->view('templates/footer');

/**
 * Method Hapus
 */
// public function hapus($id)
//     {
//         $this->load->model('Barang_model');
//         $this->Barang_model->delete($id);
//         redirect('barang');
//     }

/**
 * Methode Edit
 */
// public function edit($id)
// {
//     $this->load->model('Barang_model');

//     // Ambil data barang berdasarkan ID
//     $data['title']  = 'Edit Barang';
//     // User (samain pola Barang)
//     $data['user'] = $this->db->get_where(
//         'user',
//         ['email' => $this->session->userdata('email')]
//     )->row_array();
//     $data['barang'] = $this->Barang_model->getById($id);

//     // Validasi form
//     $this->form_validation->set_rules('nama_barang', 'Nama Barang', 'required|trim');
//     $this->form_validation->set_rules('stok', 'Stok', 'required|numeric');
//     $this->form_validation->set_rules('harga_jual', 'Harga Jual', 'required|numeric');

//     if ($this->form_validation->run() == false) {

//         // Kalau validasi gagal / pertama kali buka form
//         $this->load->view('templates/header', $data);
//         $this->load->view('templates/sidebar', $data);
//         $this->load->view('templates/topbar', $data);
//         $this->load->view('barang/form', $data);
//         $this->load->view('templates/footer');
//     } else {

//         // Ambil data dari form
//         $updateData = [
//             'nama_barang' => $this->input->post('nama_barang'),
//             'stok'        => $this->input->post('stok'),
//             'harga_jual'  => $this->input->post('harga_jual'),
//             'updated_at'  => date('Y-m-d H:i:s')
//         ];

//         // Update ke database
//         $this->Barang_model->update($id, $updateData);

//         // Notifikasi
//         $this->session->set_flashdata(
//             'message',
//             '<div class="alert alert-success">Data barang berhasil diupdate</div>'
//         );

//         redirect('barang');
//     }
// }

/**
 * Code method tambah sebelumnya
 */
// public function tambah()
    // {
    //     $data['title'] = 'Tambah Barang';
    //     $data['user'] = $this->db->get_where(
    //         'user',
    //         ['email' => $this->session->userdata('email')]
    //     )->row_array();

    //     $this->load->model('Barang_model');

    //     // Validasi form
    //     $this->form_validation->set_rules('kode_barang', 'Kode Barang', 'required|trim|is_unique[barang.kode_barang]');
    //     $this->form_validation->set_rules('nama_barang', 'Nama Barang', 'required|trim');
    //     $this->form_validation->set_rules('stok', 'Stok', 'required|numeric');
    //     $this->form_validation->set_rules('harga_jual', 'Harga Jual', 'required|numeric');

    //     if ($this->form_validation->run() == false) {

    //         // Pertama kali buka form / validasi gagal
    //         $this->load->view('templates/header', $data);
    //         $this->load->view('templates/sidebar', $data);
    //         $this->load->view('templates/topbar', $data);
    //         $this->load->view('barang/form', $data);
    //         $this->load->view('templates/footer');
    //     } else {

    //         // Data dari form
    //         $insertData = [
    //             'kode_barang' => $this->input->post('kode_barang'),
    //             'nama_barang' => $this->input->post('nama_barang'),
    //             'stok'        => $this->input->post('stok'),
    //             'satuan'      => $this->input->post('satuan'),
    //             'harga_beli'  => $this->input->post('harga_beli'),
    //             'harga_jual'  => $this->input->post('harga_jual'),
    //             'created_at'  => date('Y-m-d H:i:s')
    //         ];

    //         // Simpan ke database
    //         $this->Barang_model->insert($insertData);

    //         // Flash message
    //         $this->session->set_flashdata(
    //             'message',
    //             '<div class="alert alert-success">Barang berhasil ditambahkan</div>'
    //         );

    //         redirect('barang');
    //     }
    // }