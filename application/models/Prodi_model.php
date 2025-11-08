<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Prodi_model extends CI_Model
{
    public function lihatdata()
    {
        return $this->db->get('prodi')->result();
    }

    public function getAll()
    {
        return $this->db->get('prodi')->result();
    }

    public function get_all()
    {
        return $this->db->get('prodi')->result();
    }

    public function insert($data)
    {
        return $this->db->insert('prodi',$data );
    }

    public function get_by_id($id)
    {
        $query = $this->db->get_where('prodi',['id_prodi'=>$id]);
        return $query->row();
    }

    public function update($id,$data)
    {
        return $this->db->update('prodi',$data,['id_prodi'=>$id]);
    }

    public function delete($id)
    {
        return $this->db->delete('prodi',['id_prodi'=>$id]);
    }
}
