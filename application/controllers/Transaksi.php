<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Transaksi extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper('url');
        $this->load->library(['pagination', 'form_validation']);
        $this->load->model(['Transaksi_model', 'Barang_model']);
    }

    public function index()
    {
        $data['title'] = 'Data Transaksi';
        // User (samain pola Barang)
        $data['user'] = $this->db->get_where(
            'user',
            ['email' => $this->session->userdata('email')]
        )->row_array();

        // Keyword search
        $keyword = $this->input->get('keyword');

        // Pagination config
        $config['base_url'] = site_url('transaksi/index');
        $config['total_rows'] = $this->Transaksi_model->countFiltered($keyword);
        $config['per_page'] = 5;
        $config['uri_segment'] = 3;
        $config['use_page_numbers'] = TRUE;

        // Styling pagination (SB Admin 2)
        $config['full_tag_open'] = '<nav><ul class="pagination justify-content-center">';
        $config['full_tag_close'] = '</ul></nav>';
        $config['cur_tag_open'] = '<li class="page-item active"><span class="page-link">';
        $config['cur_tag_close'] = '</span></li>';
        $config['num_tag_open'] = '<li class="page-item">';
        $config['num_tag_close'] = '</li>';
        $config['attributes'] = ['class' => 'page-link'];
        $config['prev_tag_open'] = '<li class="page-item">';
        $config['prev_tag_close'] = '</li>';
        $config['next_tag_open'] = '<li class="page-item">';
        $config['next_tag_close'] = '</li>';

        $this->pagination->initialize($config);

        // Offset (fix PHP 8)
        $page = (int) $this->uri->segment(3);
        $offset = ($page > 1) ? ($page - 1) * $config['per_page'] : 0;

        // Data transaksi
        $data['transaksi'] = $this->Transaksi_model
            ->getFiltered($keyword, $config['per_page'], $offset);

        $data['pagination'] = $this->pagination->create_links();
        $data['keyword'] = $keyword;

        // Render template SB Admin 2
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $this->data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('transaksi/index', $data);
        $this->load->view('templates/footer');
    }

    public function tambah()
    {
        $data['title'] = 'Tambah Transaksi';
        // User (samain pola Barang)
        $data['user'] = $this->db->get_where(
            'user',
            ['email' => $this->session->userdata('email')]
        )->row_array();
        $data['barang'] = $this->Barang_model->getAll();

        $this->form_validation->set_rules('id_barang', 'Barang', 'required');
        $this->form_validation->set_rules('jenis', 'Jenis', 'required');
        $this->form_validation->set_rules('quantity', 'Quantity', 'required|numeric|greater_than[0]');

        if ($this->form_validation->run() == false) {

            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar', $this->data);
            $this->load->view('templates/topbar', $this->data);
            $this->load->view('transaksi/form', $data);
            $this->load->view('templates/footer');
        } else {

            $this->simpan();
        }
    }

    public function simpan()
    {
        $id_barang  = $this->input->post('id_barang');
        $jenis      = $this->input->post('jenis');
        $qty        = (int) $this->input->post('quantity');
        $keterangan = $this->input->post('keterangan');

        $barang = $this->Barang_model->getById($id_barang);

        if (!$barang) {
            $this->session->set_flashdata(
                'message',
                '<div class="alert alert-danger">Barang tidak ditemukan</div>'
            );
            redirect('transaksi/tambah');
        }

        if ($jenis == 'keluar' && $qty > $barang->stok) {
            $this->session->set_flashdata(
                'message',
                '<div class="alert alert-danger">Stok tidak mencukupi</div>'
            );
            redirect('transaksi/tambah');
        }

        // Hitung stok baru
        $stokBaru = ($jenis == 'masuk')
            ? $barang->stok + $qty
            : $barang->stok - $qty;

        // Simpan transaksi
        $this->Transaksi_model->insert([
            'id_barang'  => $id_barang,
            'jenis'      => $jenis,
            'quantity'   => $qty,
            'keterangan' => $keterangan,
            'created_at' => date('Y-m-d H:i:s')
        ]);

        // Update stok barang
        $this->Barang_model->updateStok($id_barang, $stokBaru);

        $this->session->set_flashdata(
            'message',
            '<div class="alert alert-success">Transaksi berhasil disimpan</div>'
        );

        redirect('transaksi');
    }

    public function hapus($id)
    {
        $this->Transaksi_model->delete($id);
        $this->session->set_flashdata(
            'message',
            '<div class="alert alert-success">Transaksi berhasil dihapus</div>'
        );
        redirect('transaksi');
    }
}

// {
//     public function __construct()
//     {
//         parent::__construct();
//         $this->load->helper('url');
//         $this->load->library('pagination');
//     }

//     public function index()
//     {
//         $this->load->model('Transaksi_model');
//         $data['title'] = 'Transaksi Barang';
//         $data['transaksi'] = $this->Transaksi_model->getAll();
//         $this->load->view('layout/header', $data);
//         $this->load->view('transaksi/index', $data);
//     }

//     public function tambah()
//     {
//         $data['title'] = 'Form Transaksi';
//         $this->load->model('Barang_model');
//         $data['barang'] = $this->Barang_model->getAll();
//         $this->load->view('layout/header', $data);
//         $this->load->view('transaksi/form', $data);
//     }

//     public function edit($id)
//     {
//         $this->load->model('Barang_model');
//         $data['barang'] = $this->Barang_model->getById($id);
//         $this->load->view('layout/header');
//         $this->load->view('transaksi/form', $data);
//     }

//     public function simpan()
//     {
//         // Ambil data dari form
//         $id_barang = $this->input->post('id_barang');
//         $jenis = $this->input->post('jenis');
//         $qty = (int) $this->input->post('quantity');
//         $keterangan = $this->input->post('keterangan');

//         // Get ById
//         $this->load->model('Barang_model');
//         $barang = $this->Barang_model->getById($id_barang);

//         if (!$barang) {
//             $this->session->set_flashdata(
//                 'error',
//                 'Barang tidak ditemukan'
//             );
//             redirect('transaksi/tambah');
//             return;
//         }

//         // Validasi quantity minimal
//         if ($qty <= 0) {
//             $this->session->set_flashdata(
//                 'error',
//                 '<div class="alert alert-danger" role="alert">Quantity harus lebih dari 0</div>'
//             );
//             redirect('transaksi/tambah');
//             return;
//         }

//         // jika transaksi keluar
//         if ($jenis == 'keluar' && $qty > $barang->stok) {
//             // Bandingkan qty dgn stok
//             $this->session->set_flashdata(
//                 'error',
//                 'Stok Tidak Mencukupi. Stok tersedia: ' . $barang->stok
//             );
//             redirect('transaksi/tambah');
//             return;
//         }

//         // hitung Stok baru
//         if ($jenis == 'masuk') {
//             $stokBaru = $barang->stok + $qty;
//         } else {
//             $stokBaru = $barang->stok - $qty;
//         }

//         $dataTransaksi = [
//             'id_barang'     => $id_barang,
//             'jenis'         => $jenis,
//             'quantity'      => $qty,
//             'keterangan'    => $keterangan
//         ];

//         $this->load->model('Transaksi_model');
//         $this->Transaksi_model->insert($dataTransaksi);

//         // Update Stok
//         $this->Barang_model->updateStok($id_barang, $stokBaru);
//         $this->session->set_flashdata(
//             'success',
//             'Transaksi berhasil disimpan'
//         );

//         redirect('transaksi');
//     }

//     public function hapus($id)
//     {
//         $this->load->model('Transaksi_model');
//         $this->Transaksi_model->delete($id);
//         redirect('transaksi');
//     }
// }
