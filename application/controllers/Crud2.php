<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Crud2 extends CI_Controller{
    public function __construct(){
        parent::__construct();
        $this->load->database();
        $this->load->model("Crud_model2");
    }
    //read
    public function index(){
        $this->load->helper('url');
        $result['data']=$this->Crud_model2->display();
        $this->load->view('read',$result);
    }


    //update
    public function update_record(){
        $this->load->helper('url');
       $id=$this->input->get('id');
        $result['data']=$this->Crud_model2->displayby_id($id);
        $this->load->view('update',$result);
        if($this->input->post('update')){
            $first_name = $this->input->post('first_name');
            $last_name = $this->input->post('last_name');
            $email = $this->input->post('email');
            $this->Crud_model2->Update_data($first_name,$last_name,$email,$id);
            redirect('crud2/index');
            echo 'updated successfully';
        }
    }
}
?>