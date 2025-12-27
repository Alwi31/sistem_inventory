<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Laporan_model extends CI_Model
{

    // Ambil transaksi + filter tanggal
    public function getTransaksi($awal = null, $akhir = null)
    {
        $this->db->select('transaksi.*, barang.nama_barang');
        $this->db->from('transaksi');
        $this->db->join('barang', 'barang.id = transaksi.id_barang');

        // kalau tanggal diisi, baru di filter
        if ($awal && $akhir) {
            $this->db->where('DATE(transaksi.created_at) >=', $awal);
            $this->db->where('DATE(transaksi.created_at) <=', $akhir);
        }

        $this->db->order_by('transaksi.created_at', 'DESC');
        return $this->db->get()->result();
    }

    // Laporan Stok (tanpa filter)
    public function getStok()
    {
        return $this->db->get('barang')->result();
    }

    public function getTransaksiPerBulan()
    {
        return $this->db
            ->select("DATE_FORMAT(created_at, '%Y-%m') AS tanggal, SUM(quantity) AS total", false)
            ->from('transaksi')
            ->group_by('tanggal')
            ->order_by('tanggal', 'ASC')
            ->get()
            ->result();
    }


    // $this->db->select("DATE_FORMAT(created_at, '%Y-%m') AS bulan");
    // $this->db->select("SUM(quantity) AS total", false);
    // $this->db->from('transaksi');
    // $this->db->group_by('bulan');
    // $this->db->order_by('bulan', 'ASC');

}
