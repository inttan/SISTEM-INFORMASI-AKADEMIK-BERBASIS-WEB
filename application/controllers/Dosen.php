<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dosen extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Dosen_model');
    }

    public function index()
    {
        $data['dosen'] = $this->Dosen_model->get_all();
        $this->load->view('layout/header');
        $this->load->view('layout/sidebar');
        $this->load->view('dosen/index', $data);
        $this->load->view('layout/footer');
    }

    public function simpan()
    {
        $data = [
            'nama' => $this->input->post('nama'),
            'nidn' => $this->input->post('nidn')
        ];
        $this->Dosen_model->insert($data);
        redirect('dosen');
    }

    public function update()
    {
        $id = $this->input->post('id');
        $data = [
            'nama' => $this->input->post('nama'),
            'nidn' => $this->input->post('nidn')
        ];
        $this->Dosen_model->update($id, $data);
        redirect('dosen');
    }

public function hapus($id = null)
{
    if ($id === null) {
        show_error('ID dosen harus diberikan untuk menghapus data.');
    }

    $this->Dosen_model->delete($id);
    redirect('dosen');
}

}
