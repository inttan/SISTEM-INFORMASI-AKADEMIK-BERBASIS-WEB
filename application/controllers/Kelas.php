<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kelas extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Kelas_model');
    }

    public function index() {
        $data['kelas'] = $this->Kelas_model->get_all();
        $this->load->view('layout/header');
        $this->load->view('layout/sidebar');
        $this->load->view('kelas/index', $data);
        $this->load->view('layout/footer');
    }

    public function simpan() {
        $data = [
            'namakelas' => $this->input->post('namakelas'),
            'kodekelas' => $this->input->post('kodekelas')
        ];

        $this->Kelas_model->insert($data);
        $this->session->set_flashdata('pesan', 'Data kelas berhasil disimpan.');
        redirect('kelas');
    }

    public function update() {
        $id = $this->input->post('id');
        $data = [
            'namakelas' => $this->input->post('namakelas'),
            'kodekelas' => $this->input->post('kodekelas')
        ];

        $this->Kelas_model->update($id, $data);
        $this->session->set_flashdata('pesan', 'Data kelas berhasil diupdate.');
        redirect('kelas');
    }

    public function hapus($id) {
        $this->Kelas_model->delete($id);
        $this->session->set_flashdata('pesan', 'Data kelas berhasil dihapus.');
        redirect('kelas');
    }
}
