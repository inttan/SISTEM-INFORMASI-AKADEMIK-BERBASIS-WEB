<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Matkul extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Matkul_model');
    }

    public function index() {
        $data['matkul'] = $this->Matkul_model->get_all();
        $this->load->view('layout/header');
        $this->load->view('layout/sidebar');
        $this->load->view('matkul/index', $data);
        $this->load->view('layout/footer');
    }

    public function simpan() {
        $data = [
            'namamatkul' => $this->input->post('namamatkul'),
            'kodematkul' => $this->input->post('kodematkul')
        ];

        $this->Matkul_model->insert($data);
        $this->session->set_flashdata('pesan', 'Data mata kuliah berhasil disimpan.');
        redirect('matkul');
    }

    public function update() {
        $id = $this->input->post('id');

        $data = [
            'namamatkul' => $this->input->post('namamatkul'),
            'kodematkul' => $this->input->post('kodematkul')
        ];

        $this->Matkul_model->update($id, $data);
        $this->session->set_flashdata('pesan', 'Data mata kuliah berhasil diupdate.');
        redirect('matkul');
    }

    public function hapus($id) {
        $this->Matkul_model->delete($id);
        $this->session->set_flashdata('pesan', 'Data mata kuliah berhasil dihapus.');
        redirect('matkul');
    }
}
