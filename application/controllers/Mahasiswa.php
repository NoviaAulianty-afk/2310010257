<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Mahasiswa_model');
        $this->load->model('Prodi_model');
    }
    public function index()
    {
        $data['mahasiswa'] = $this->Mahasiswa_model->lihatdata();
        $this->load->view('mahasiswa_view', $data);
    }

    public function mhs_result()
    {
        $data['result'] = $this->Mahasiswa_model->metodeResult();
        $this->load->view('result_view', $data);
    }

    public function mhs_row()
    {
        $data['row'] = $this->Mahasiswa_model->metodeRow();
        $this->load->view('row_view', $data);
    }

    public function mhs_resultarray()
    {
        $data['resultarray'] = $this->Mahasiswa_model->metodeResultArray();
        $this->load->view('resultarray_view', $data);
    }

    public function mhs_rowarray()
    {
        $data['rowarray'] = $this->Mahasiswa_model->metodeRowArray();
        $this->load->view('rowarray_view', $data);
    }
    public function tambah()
    {
        $data['prodi'] = $this->Prodi_model->lihatdata();
        $this->load->view('mahasiswa_tambah', $data);
    }

    public function simpan()
    {
        $data = [
            'NIM'       => $this->input->post('nim'),
            'nama'      => $this->input->post('nama'),
            'id_prodi'  => $this->input->post('id_prodi')
        ];
        $this->Mahasiswa_model->insert($data);
        redirect('mahasiswa');
    }

    public function edit($id)
    {
        $data['mahasiswa'] = $this->Mahasiswa_model->get_by_id($id);
        $data['prodi'] = $this->Prodi_model->lihatdata();
        $this->load->view('mahasiswa_edit', $data);
    }

    public function perbaharui()
    {
        $id = $this->input->post('id_mahasiswa');
        $data = [
            'NIM'       => $this->input->post('nim'),
            'nama'      => $this->input->post('nama mhs'),
            'id_prodi'  => $this->input->post('id_prodi')
        ];
        $this->Mahasiswa_model->update($id, $data);
        redirect('mahasiswa');
    }
    public function hapus($id)
    {
        $this->Mahasiswa_model->delete($id);
        redirect('mahasiswa');
    }
    public function cetak()
    {
        $data['mahasiswa'] = $this->Mahasiswa_model->lihatdata();
        $this->load->view('mahasiswa_print', $data);
    }
}
