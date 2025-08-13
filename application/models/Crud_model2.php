<?php
class Crud_model2 extends CI_Model
{
    public function display()
    {
        $quary = $this->db->get("crud");
        return $quary->result();
    }


    //update

    public function displayby_id($id){
        $query = $this->db->query("select * from crud where id='".$id."'");
        return $query->result();
    }
    public function Update_data($first_name, $last_name, $email, $id) {
        $this->db->set('first_name', $first_name);
        $this->db->set('last_name', $last_name);
        $this->db->set('email', $email);
        $this->db->where('id', $id);
        $this->db->update('crud');
    } 
}