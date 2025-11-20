<?php

class Model_admin extends CI_Model{
    public function tampil_data(){
        return $this->db->get_where("tb_user",array('role_akun' => 'admin','owner'));
    }

    public function tambah_admin($data,$table){
        $this->db->insert($table,$data);
    }

    public function edit_admin($where, $table){
        return $this->db->get_where($table,$where);
    }

    public function update_data($where, $data, $table)
    {
        $this->db->where($where);
        $this->db->update($table,$data);
    }

    public function hapus_data($where,$table){
        $this->db->where($where);
        $this->db->delete($table);
    }

    public function alamat($id_user){
        $result = $this->db->where('id', $id_user)->get('tb_user');
        if($result->num_rows() > 0){
            return $result->result();
        }else{
            return false;
        }
        
    }


}




