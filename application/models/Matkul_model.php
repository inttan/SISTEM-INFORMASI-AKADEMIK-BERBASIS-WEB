<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Matkul_model extends CI_Model {

    public function get_all() {
        return $this->db->get('matkul')->result();
    }

    public function get_by_id($id) {
        return $this->db->get_where('matkul', ['id' => $id])->row();
    }

    public function insert($data) {
        return $this->db->insert('matkul', $data);
    }

    public function update($id, $data) {
        return $this->db->where('id', $id)->update('matkul', $data);
    }

    public function delete($id) {
        return $this->db->where('id', $id)->delete('matkul');
    }
}
