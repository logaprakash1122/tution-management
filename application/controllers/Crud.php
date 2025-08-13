<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Crud extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Crud_model');
        $this->load->helper('url');
    }
    public function index()
    {   
        $this->load->view('insert');
        if ($this->input->post('save')) {
            $data['first_name'] = $this->input->post('first_name');
            $data['last_name'] = $this->input->post('last_name');
            $data['email'] = $this->input->post('email');
            $respone = $this->Crud_model->saverecord($data);
            if ($respone == true) {
                redirect('crud2/index');
            }
            else{
                echo 'Something Wrong';
            }
        }
    }
}