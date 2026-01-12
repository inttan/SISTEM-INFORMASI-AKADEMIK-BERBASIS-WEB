<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Mahasiswa_model');
    }

    public function index() {
        $data['mahasiswa'] = $this->Mahasiswa_model->get_all();
        $this->load->view('layout/header');
        $this->load->view('layout/sidebar');
        $this->load->view('mahasiswa/index', $data);
        $this->load->view('layout/footer');
    }

    public function simpan() {
        $data = [
            'nama'   => $this->input->post('nama'),
            'npm'    => $this->input->post('npm'),
            'prodi'  => $this->input->post('prodi'),
            'alamat' => $this->input->post('alamat'),
            'email'  => $this->input->post('email')
        ];

        $this->Mahasiswa_model->insert($data);
        $this->session->set_flashdata('pesan', 'Data mahasiswa berhasil disimpan.');
        redirect('mahasiswa');
    }

    public function update() {
        $id = $this->input->post('id');

        $data = [
            'nama'   => $this->input->post('nama'),
            'npm'    => $this->input->post('npm'),
            'prodi'  => $this->input->post('prodi'),
            'alamat' => $this->input->post('alamat'),
            'email'  => $this->input->post('email')
        ];

        $this->Mahasiswa_model->update($id, $data);
        $this->session->set_flashdata('pesan', 'Data mahasiswa berhasil diupdate.');
        redirect('mahasiswa');
    }

    public function hapus($id) {
        $this->Mahasiswa_model->delete($id);
        $this->session->set_flashdata('pesan', 'Data mahasiswa berhasil dihapus.');
        redirect('mahasiswa');
    }
}
