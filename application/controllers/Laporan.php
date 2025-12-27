<?php
defined('BASEPATH') or exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Laporan extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model(['Laporan_model', 'Barang_model']);
        $this->load->helper('url');
        $this->load->library('Pdf_fpdf');
    }

    // ========== LAPORAN STOK ==========
    public function stok()
    {
        $data['title'] = 'Laporan Stok Barang';

        // User info (samain pola Transaksi)
        $data['user'] = $this->db->get_where(
            'user',
            ['email' => $this->session->userdata('email')]
        )->row_array();

        $data['barang'] = $this->Barang_model->getAll();

        // Render template SB Admin 2
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $this->data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('laporan/stok', $data);
        $this->load->view('templates/footer');
    }

    // Export Stok ke PDF
    public function stok_pdf()
    {
        $data = $this->Barang_model->getAll();

        $pdf = new Pdf_fpdf();
        $pdf->AddPage();
        $pdf->SetFont('Arial', 'B', 16);

        // ===== JUDUL =====
        $pdf->Cell(0, 10, 'LAPORAN STOK BARANG', 0, 1, 'C');
        $pdf->Ln(5);

        // ===== INFO TANGGAL =====
        $pdf->SetFont('Arial', '', 10);
        $pdf->Cell(0, 8, 'Tanggal Cetak: ' . date('d-m-Y H:i:s'), 0, 1);
        $pdf->Ln(5);

        // ===== HEADER TABLE =====
        $pdf->SetFont('Arial', 'B', 11);
        $pdf->Cell(10, 8, 'No', 1, 0, 'C');
        $pdf->Cell(80, 8, 'Nama Barang', 1, 0, 'C');
        $pdf->Cell(30, 8, 'Stok', 1, 0, 'C');
        $pdf->Cell(40, 8, 'Status', 1, 0, 'C');
        $pdf->Ln();

        // ===== ISI DATA =====
        $pdf->SetFont('Arial', '', 10);
        $no = 1;

        foreach ($data as $b) {
            // Logic status stok
            if ($b->stok <= 5) {
                $statusText = 'Menipis';
            } elseif ($b->stok <= 20) {
                $statusText = 'Aman';
            } else {
                $statusText = 'Banyak';
            }

            $pdf->Cell(10, 8, $no++, 1, 0, 'C');
            $pdf->Cell(80, 8, $b->nama_barang, 1);
            $pdf->Cell(30, 8, $b->stok, 1, 0, 'C');
            $pdf->Cell(40, 8, $statusText, 1, 0, 'C');
            $pdf->Ln();
        }

        $pdf->Output('I', 'laporan_stok_barang_' . date('YmdHis') . '.pdf');
    }

    // Export Stok ke Excel
    public function stok_excel()
    {
        $data = $this->Barang_model->getAll();

        require APPPATH . 'third_party/vendor/autoload.php';

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // ================= JUDUL =================
        $sheet->setCellValue('A1', 'LAPORAN STOK BARANG');
        $sheet->mergeCells('A1:D1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal('center');

        // Info tanggal
        $sheet->setCellValue('A2', 'Tanggal Cetak: ' . date('d-m-Y H:i:s'));
        $sheet->mergeCells('A2:D2');

        // ================= HEADER =================
        $sheet->setCellValue('A4', 'No');
        $sheet->setCellValue('B4', 'Nama Barang');
        $sheet->setCellValue('C4', 'Stok');
        $sheet->setCellValue('D4', 'Status');

        // Styling header
        $sheet->getStyle('A4:D4')->getFont()->setBold(true);
        $sheet->getStyle('A4:D4')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A4:D4')->getFill()
            ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
            ->getStartColor()->setARGB('FFD9E1F2');

        // ================= ISI DATA =================
        $row = 5;
        $no = 1;

        foreach ($data as $b) {
            // Logic status stok
            if ($b->stok <= 5) {
                $statusText = 'Menipis';
            } elseif ($b->stok <= 20) {
                $statusText = 'Aman';
            } else {
                $statusText = 'Banyak';
            }

            $sheet->setCellValue('A' . $row, $no++);
            $sheet->setCellValue('B' . $row, $b->nama_barang);
            $sheet->setCellValue('C' . $row, $b->stok);
            $sheet->setCellValue('D' . $row, $statusText);

            // Center align untuk kolom No dan Stok
            $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal('center');
            $sheet->getStyle('C' . $row)->getAlignment()->setHorizontal('center');
            $sheet->getStyle('D' . $row)->getAlignment()->setHorizontal('center');

            $row++;
        }

        // Auto width biar rapi
        foreach (range('A', 'D') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Border untuk tabel
        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                ],
            ],
        ];
        $sheet->getStyle('A4:D' . ($row - 1))->applyFromArray($styleArray);

        // ================= OUTPUT =================
        $writer = new Xlsx($spreadsheet);

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="laporan_stok_barang_' . date('YmdHis') . '.xlsx"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit;
    }

    // ========== LAPORAN TRANSAKSI ==========
    public function transaksi()
    {
        $data['title'] = 'Laporan Transaksi';

        // User info
        $data['user'] = $this->db->get_where(
            'user',
            ['email' => $this->session->userdata('email')]
        )->row_array();

        // Ambil tanggal dari URL (GET)
        $tanggal_awal = $this->input->get('tanggal_awal');
        $tanggal_akhir = $this->input->get('tanggal_akhir');

        // Kirim ke model
        $data['transaksi'] = $this->Laporan_model->getTransaksi($tanggal_awal, $tanggal_akhir);
        $data['tanggal_awal'] = $tanggal_awal;
        $data['tanggal_akhir'] = $tanggal_akhir;

        // Render template SB Admin 2
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $this->data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('laporan/transaksi', $data);
        $this->load->view('templates/footer');
    }

    // Export Transaksi ke PDF
    public function transaksi_pdf()
    {
        $awal  = $this->input->get('tanggal_awal');
        $akhir = $this->input->get('tanggal_akhir');

        $data = $this->Laporan_model->getTransaksi($awal, $akhir);

        $pdf = new Pdf_fpdf();
        $pdf->AddPage();
        $pdf->SetFont('Arial', 'B', 16);

        // ===== JUDUL =====
        $pdf->Cell(0, 10, 'LAPORAN TRANSAKSI', 0, 1, 'C');
        $pdf->Ln(3);

        // ===== INFO PERIODE =====
        $pdf->SetFont('Arial', '', 10);
        if ($awal && $akhir) {
            $pdf->Cell(0, 8, 'Periode: ' . date('d-m-Y', strtotime($awal)) . ' s/d ' . date('d-m-Y', strtotime($akhir)), 0, 1);
        } else {
            $pdf->Cell(0, 8, 'Periode: Semua Data', 0, 1);
        }
        $pdf->Cell(0, 8, 'Tanggal Cetak: ' . date('d-m-Y H:i:s'), 0, 1);
        $pdf->Ln(5);

        // ===== HEADER TABLE =====
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(10, 8, 'No', 1, 0, 'C');
        $pdf->Cell(50, 8, 'Nama Barang', 1, 0, 'C');
        $pdf->Cell(25, 8, 'Jenis', 1, 0, 'C');
        $pdf->Cell(20, 8, 'Qty', 1, 0, 'C');
        $pdf->Cell(45, 8, 'Tanggal', 1, 0, 'C');
        $pdf->Ln();

        // ===== ISI DATA =====
        $pdf->SetFont('Arial', '', 10);
        $no = 1;

        if (empty($data)) {
            $pdf->Cell(150, 8, 'Tidak ada data transaksi', 1, 1, 'C');
        } else {
            foreach ($data as $t) {
                $pdf->Cell(10, 8, $no++, 1, 0, 'C');
                $pdf->Cell(50, 8, $t->nama_barang, 1);
                $pdf->Cell(25, 8, ucfirst($t->jenis), 1, 0, 'C');
                $pdf->Cell(20, 8, $t->quantity, 1, 0, 'C');
                $pdf->Cell(45, 8, date('d-m-Y H:i', strtotime($t->created_at)), 1, 0, 'C');
                $pdf->Ln();
            }
        }

        $pdf->Output('I', 'laporan_transaksi_' . date('YmdHis') . '.pdf');
    }

    // Export Transaksi ke Excel
    public function transaksi_excel()
    {
        $awal  = $this->input->get('tanggal_awal');
        $akhir = $this->input->get('tanggal_akhir');

        $data = $this->Laporan_model->getTransaksi($awal, $akhir);

        require APPPATH . 'third_party/vendor/autoload.php';

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // ================= JUDUL =================
        $sheet->setCellValue('A1', 'LAPORAN TRANSAKSI');
        $sheet->mergeCells('A1:E1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal('center');

        // Info periode
        if ($awal && $akhir) {
            $periode = 'Periode: ' . date('d-m-Y', strtotime($awal)) . ' s/d ' . date('d-m-Y', strtotime($akhir));
        } else {
            $periode = 'Periode: Semua Data';
        }
        $sheet->setCellValue('A2', $periode);
        $sheet->mergeCells('A2:E2');

        $sheet->setCellValue('A3', 'Tanggal Cetak: ' . date('d-m-Y H:i:s'));
        $sheet->mergeCells('A3:E3');

        // ================= HEADER =================
        $sheet->setCellValue('A5', 'No');
        $sheet->setCellValue('B5', 'Nama Barang');
        $sheet->setCellValue('C5', 'Jenis');
        $sheet->setCellValue('D5', 'Qty');
        $sheet->setCellValue('E5', 'Tanggal');

        // Styling header
        $sheet->getStyle('A5:E5')->getFont()->setBold(true);
        $sheet->getStyle('A5:E5')->getAlignment()->setHorizontal('center');
        $sheet->getStyle('A5:E5')->getFill()
            ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
            ->getStartColor()->setARGB('FFD9E1F2');

        // ================= ISI DATA =================
        $row = 6;
        $no = 1;

        foreach ($data as $t) {
            $sheet->setCellValue('A' . $row, $no++);
            $sheet->setCellValue('B' . $row, $t->nama_barang);
            $sheet->setCellValue('C' . $row, ucfirst($t->jenis));
            $sheet->setCellValue('D' . $row, $t->quantity);
            $sheet->setCellValue('E' . $row, date('d-m-Y H:i:s', strtotime($t->created_at)));

            // Center align
            $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal('center');
            $sheet->getStyle('C' . $row)->getAlignment()->setHorizontal('center');
            $sheet->getStyle('D' . $row)->getAlignment()->setHorizontal('center');

            $row++;
        }

        // Auto width
        foreach (range('A', 'E') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Border
        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                ],
            ],
        ];
        $sheet->getStyle('A5:E' . ($row - 1))->applyFromArray($styleArray);

        // ================= OUTPUT =================
        $writer = new Xlsx($spreadsheet);

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="laporan_transaksi_' . date('YmdHis') . '.xlsx"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit;
    }

    // ========== CHART TRANSAKSI ==========
    public function chart()
    {
        $data['title'] = 'Chart Transaksi';

        // User info
        $data['user'] = $this->db->get_where(
            'user',
            ['email' => $this->session->userdata('email')]
        )->row_array();

        $dataTransaksi = $this->Laporan_model->getTransaksiPerBulan();
        // $dataTransaksi = $this->Laporan_model->getTransaksiPerBulan();
        // echo '<pre>';
        // print_r($dataTransaksi);
        // die;

        $tanggal = [];
        $total = [];

        if (!empty($dataTransaksi)) {
            foreach ($dataTransaksi as $row) {
                $tanggal[] = $row->tanggal;
                $total[] = $row->total;
            }
        }

        $data['tanggal'] = json_encode($tanggal);
        $data['total'] = json_encode($total);

        // Render template SB Admin 2
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $this->data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('laporan/chart', $data);
        $this->load->view('templates/footer');
    }
}
