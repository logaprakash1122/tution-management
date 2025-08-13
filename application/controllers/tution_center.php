<?php
class Tution_center extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('enquiry_data');
        $this->load->helper('url');
        $this->load->library('form_validation');
        $this->load->library('session');

    }
    public function add()
    {
        $this->load->helper('url');
        $this->load->view('form_Success');
    }

    //insert
    public function index()
    {
        $this->load->view("enquiry_form");
        if ($this->input->post('submit')) {
            $data['StudentName'] = $this->input->post('StudentName');
            $data['DOB'] = $this->input->post('DOB');
            $data['Gender'] = $this->input->post('Gender');
            $data['Class'] = $this->input->post('Class');
            $data['SchoolName'] = $this->input->post('SchoolName');
            $data['ParentName'] = $this->input->post('ParentName');
            $data['Relationship'] = $this->input->post('Relationship');
            $data['ContactNo'] = $this->input->post('ContactNo');
            $data['Email'] = $this->input->post('Email');

            $subjects = $this->input->post('Subjects');
            $data['Subjects'] = is_array($subjects) ? implode(',', $subjects) : '';

            $data['BatchTime'] = $this->input->post('BatchTime');
            $data['Mode'] = $this->input->post('Mode');
            $data['Address'] = $this->input->post('Address');
            $data['City'] = $this->input->post('City');
            $data['Pincode'] = $this->input->post('Pincode');
            $data['Source'] = $this->input->post('Source');
            $data['Message'] = $this->input->post('Message');

            $data['Date'] = date('Y-m-d H:i:s');

            $response = $this->enquiry_data->save_details($data);

            if ($response == true) {
                $this->session->set_flashdata('success', 'Form submitted successfully!');
                redirect('tution_center/index');
            }
        }
    }
    //view
    // public function add2()
    // {
    //     $this->load->model('enquiry_data');
    //     $data['student'] = $this->enquiry_data->get_last_student(); 
    //     $this->load->view('view_form', $data); 
    // }
    public function add2()
    {
        $this->load->model('enquiry_data');
        $id = $this->input->get('id'); // ✅ Get student ID from URL
        $data['student'] = $this->enquiry_data->get_student_by_id($id); // ✅ Fetch specific student
        $this->load->view('view_form', $data);
    }


}

?>