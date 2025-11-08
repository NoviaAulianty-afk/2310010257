<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa_model extends CI_Model
{
    public function lihatdata()
    {
        $this->db->select('mahasiswa.*, prodi.nama_prodi');
        $this->db->from('mahasiswa');
        $this->db->join('prodi', 'mahasiswa.id_prodi = prodi.id_prodi', 'left');
        $query = $this->db->get();
        return $query->result();
    }

    public function metodeResult()
    {
        $query = $this->db->get('mahasiswa');
        return $query->result();
    }

    public function metodeRow()
    {
        $this->db->where('id_mahasiswa', 1);
        $query = $this->db->get('mahasiswa');
        return $query->row();
    }

    public function metoderesultArray()
    {
        $query = $this->db->get('mahasiswa');
        return $query->result_array();
    }

    public function metodeRowArray()
    {
        $this->db->where('id_mahasiswa', 1);
        $query = $this->db->get('mahasiswa');
        return $query->row_array();
    }

    public function simpan($data)
    {
        return $this->db->insert('mahasiswa',$data );
    }

    public function getById($id)
    {
        $query = $this->db->get_where('mahasiswa',['id_mahasiswa'=>$id]);
        return $query->row();
    }

    public function perbaharui($id,$data)
    {
        return $this->db->update('mahasiswa',$data,['id_mahasiswa'=>$id]);
    }

    public function hapus($id)
    {
        return $this->db->delete('mahasiswa',['id_mahasiswa'=>$id]);
    }

    public function get_by_id($id)
    {
        $this->db->select('mahasiswa.*, prodi.nama_prodi');
        $this->db->from('mahasiswa');
        $this->db->join('prodi', 'mahasiswa.id_prodi = prodi.id_prodi', 'left');
        $this->db->where('mahasiswa.id_mahasiswa', $id);
        return $this->db->get()->row();
    }

    public function insert($data)
    {
        return $this->db->insert('mahasiswa', $data);
    }

    public function update($id, $data)
    {
        return $this->db->update('mahasiswa',$data,['id_mahasiswa'=>$id]);
    }

    public function delete($id)
    {
        return $this->db->delete('mahasiswa',['id_mahasiswa'=>$id]);
    }
}
