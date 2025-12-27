<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Transaksi_model extends CI_Model
{
    public function getAll()
    {
        $this->db->select('transaksi.*, barang.nama_barang');
        $this->db->from('transaksi');
        $this->db->join('barang', 'barang.id = transaksi.id_barang');
        $this->db->order_by('transaksi.created_at', 'DESC');
        return $this->db->get()->result();
    }

    public function countFiltered($keyword = null)
    {
        $this->db->from('transaksi');
        $this->db->join('barang', 'barang.id = transaksi.id_barang');

        if (!empty($keyword)) {
            $this->db->group_start();
            $this->db->like('barang.nama_barang', $keyword);
            $this->db->or_like('transaksi.jenis', $keyword);
            $this->db->or_like('transaksi.keterangan', $keyword);
            $this->db->group_end();
        }

        return $this->db->count_all_results();
    }

    public function getFiltered($keyword = null, $limit = 5, $offset = 0)
    {
        $this->db->select('transaksi.*, barang.nama_barang');
        $this->db->from('transaksi');
        $this->db->join('barang', 'barang.id = transaksi.id_barang');
        $this->db->order_by('transaksi.created_at', 'DESC');
        $this->db->limit($limit, $offset);

        if (!empty($keyword)) {
            $this->db->group_start();
            $this->db->like('barang.nama_barang', $keyword);
            $this->db->or_like('transaksi.jenis', $keyword);
            $this->db->or_like('transaksi.keterangan', $keyword);
            $this->db->group_end();
        }

        return $this->db->get()->result();
    }


    // HANYA insert transaksi (tanpa urus stok)
    public function insert($data)
    {
        return $this->db->insert('transaksi', $data);
    }

    public function update($id, $data)
    {
        return $this->db->where('id', $id)->update('barang', $data);
    }

    public function delete($id)
    {
        return $this->db->where('id', $id)->delete('transaksi');
    }
}
