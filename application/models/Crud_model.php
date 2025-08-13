<?php 
class Crud_model extends CI_Model{
    public function saverecord($data){
        $this->db->insert("crud",$data);
        return true;
    }
}
?>