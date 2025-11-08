<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Prodi extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Prodi_model');
    }

    public function index()
    {
        $data['prodi'] = $this->Prodi_model->get_all();
        $this->load->view('prodi_view', $data);
    }

    public function tambah()
    {
        $this->load->view('prodi_tambah');
    }

    public function simpan()
    {
        $data = [
            'kode_prodi' =>$this->input->post('kode_prodi'),
            'nama_prodi' =>$this->input->post('nama_prodi')
        ];
        $this->Prodi_model->insert($data);
        redirect('prodi');
    }

    public function edit($id)
    {
        $data['prodi'] = $this->Prodi_model->get_by_id($id);
        $this->load->view('prodi_edit',$data);
    }

    public function perbaharui($id)
    {
        $data = [
            'kode_prodi' =>$this->input->post('kode_prodi'),
            'nama_prodi' =>$this->input->post('nama_prodi')
        ];
        $this->Prodi_model->update($id,$data);
        redirect('prodi');
    }

    public function hapus($id)
    {
        $this->Prodi_model->delete($id);
        redirect('prodi');
    }
}
