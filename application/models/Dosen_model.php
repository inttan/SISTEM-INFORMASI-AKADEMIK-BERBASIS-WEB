<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dosen_model extends CI_Model {

    private $table = 'dosen';

    // Ambil semua data dosen
    public function get_all()
    {
        return $this->db->get($this->table)->result();
    }

    // Simpan data dosen baru
    public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }

    // Update data dosen berdasarkan ID
    public function update($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }

    // Hapus data dosen berdasarkan ID
    public function delete($id)
    {
        return $this->db->delete($this->table, ['id' => $id]);
    }
}
