<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Barang_model extends CI_Model
{
    public function getAll()
    {
        return $this->db->get('barang')->result();
    }

    public function insert($data)
    {
        return $this->db->insert('barang', $data);
    }

    public function update($id, $data)
    {
        return $this->db->where('id', $id)->update('barang', $data);
    }

    public function getById($id)
    {
        return $this->db->where('id', $id)->get('barang')->row();
    }

    public function delete($id)
    {
        return $this->db->where('id', $id)->delete('barang');
    }


    public function updateStok($id_barang, $stokBaru)
    {
        $this->db->where('id', $id_barang);
        return $this->db->update('barang', [
            'stok' => $stokBaru
        ]);
    }

    public function getFiltered($keyword = null, $limit = null, $offset = null)
    {
        if ($keyword) {
            $this->db->like('nama_barang', $keyword);
            $this->db->or_like('kode_barang', $keyword);
        }

        if ($limit !== null) {
            $this->db->limit($limit, $offset);
        }

        return $this->db->get('barang')->result();
    }

    public function countFiltered($keyword = null)
    {
        if ($keyword) {
            $this->db->like('nama_barang', $keyword);
            $this->db->or_like('kode_barang', $keyword);
        }

        return $this->db->count_all_results('barang');
    }
}
