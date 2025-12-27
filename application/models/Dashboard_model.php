<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard_model extends CI_Model
{
    /**
     * Hitung total jumlah barang (unique items)
     * @return int
     */
    public function getTotalBarang()
    {
        return $this->db->count_all('barang');
    }

    /**
     * Hitung total stok keseluruhan
     * @return int
     */
    public function getTotalStok()
    {
        $result = $this->db->select_sum('stok')
            ->get('barang')
            ->row();

        return $result->stok ?? 0;
    }

    /**
     * Hitung total nilai inventori (stok * harga_jual)
     * @return float
     */
    public function getTotalNilaiInventori()
    {
        $query = $this->db->query('
            SELECT SUM(stok * harga_jual) as total_nilai 
            FROM barang
        ');

        $result = $query->row();
        return $result->total_nilai ?? 0;
    }

    /**
     * Hitung jumlah barang dengan stok menipis (< 10)
     * @param int $threshold Batas minimum stok
     * @return int
     */
    public function getBarangMenipis($threshold = 10)
    {
        return $this->db->where('stok <', $threshold)
            ->count_all_results('barang');
    }

    /**
     * Ambil top N barang berdasarkan stok
     * @param int $limit Jumlah data yang diambil
     * @return array
     */
    public function getTopBarang($limit = 5)
    {
        return $this->db->select('nama_barang, stok')
            ->order_by('stok', 'DESC')
            ->limit($limit)
            ->get('barang')
            ->result_array();
    }

    /**
     * Ambil barang yang baru ditambahkan
     * @param int $limit Jumlah data yang diambil
     * @return array
     */
    public function getRecentBarang($limit = 5)
    {
        return $this->db->select('kode_barang, nama_barang, stok, created_at')
            ->order_by('created_at', 'DESC')
            ->limit($limit)
            ->get('barang')
            ->result_array();
    }

    /**
     * Ambil barang dengan stok rendah
     * @param int $threshold Batas minimum stok
     * @param int $limit Jumlah data yang diambil
     * @return array
     */
    public function getLowStockBarang($threshold = 10, $limit = 5)
    {
        return $this->db->select('kode_barang, nama_barang, stok')
            ->where('stok <', $threshold)
            ->order_by('stok', 'ASC')
            ->limit($limit)
            ->get('barang')
            ->result_array();
    }

    /**
     * Ambil semua data summary dashboard sekaligus (lebih efisien)
     * @return array
     */
    public function getDashboardSummary()
    {
        return [
            'total_barang'    => $this->getTotalBarang(),
            'total_stok'      => $this->getTotalStok(),
            'total_nilai'     => $this->getTotalNilaiInventori(),
            'barang_menipis'  => $this->getBarangMenipis(),
            'top_barang'      => $this->getTopBarang(),
            'recent_barang'   => $this->getRecentBarang(),
            'low_stock'       => $this->getLowStockBarang()
        ];
    }
}
