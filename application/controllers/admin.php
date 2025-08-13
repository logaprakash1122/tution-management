<?php
class admin extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->library('form_validation');
        $this->load->database();
        $this->load->model("enquiry_data");
        $allowed_methods = ['login', 'login_user', 'forget', 'sendreq'];
        if (!in_array($this->router->method, $allowed_methods) && !$this->session->has_userdata('id')) {
            redirect('admin/login');
        }
    }


    //read
    public function index()
    {
        $result['data'] = $this->enquiry_data->display();
        $this->load->view('admin_panel', $result);
    }


    // update
    public function update_data()
    {
        $this->load->helper('url');
        $id = $this->input->get('id');
        $result['data'] = $this->enquiry_data->displayId($id);
        $this->load->view('update_form', $result);
        if ($this->input->post('update')) {
            $StudentName = $this->input->post('StudentName');
            $DOB = $this->input->post('DOB');
            $Gender = $this->input->post('Gender');
            $Class = $this->input->post('Class');
            $SchoolName = $this->input->post('SchoolName');
            $ParentName = $this->input->post('ParentName');
            $Relationship = $this->input->post('Relationship');
            $ContactNo = $this->input->post('ContactNo');
            $Email = $this->input->post('Email');
            $Subjects = $this->input->post('Subjects');
            $data['Subjects'] = is_array($Subjects) ? implode(',', $Subjects) : '';
            $BatchTime = $this->input->post('BatchTime');
            $Mode = $this->input->post('Mode');
            $Address = $this->input->post('Address');
            $City = $this->input->post('City');
            $Pincode = $this->input->post('Pincode');
            $Source = $this->input->post('Source');
            $Message = $this->input->post('Message');
            $Date = date('Y-m-d H:i:s');

            $this->enquiry_data->update_data(

                $StudentName,
                $DOB,
                $Gender,
                $Class,
                $SchoolName,
                $ParentName,
                $Relationship,
                $ContactNo,
                $Email,
                $data,
                $BatchTime,
                $Mode,
                $Address,
                $City,
                $Pincode,
                $Source,
                $Message,
                $Date,
                $id
            );
            redirect('admin/index');
        }
    }
    //status
    public function update_status()
    {
        $id = $this->input->post('id');
        $status = $this->input->post('status');

        if (!empty($id) && !empty($status)) {
            $this->db->where('id', $id);
            $this->db->update('student_details', ['status' => $status]);

            // echo "Status updated successfully!";
        } else {
            echo "Invalid ID or Status!";
        }
    }
    // //delete 
    public function delete_data()
    {
        $id = $this->input->post('id');
        $this->load->model('enquiry_data');
        $response = $this->enquiry_data->deletebyId($id);

        if ($response) {
            echo 'success';
        } else {
            echo 'error';
        }
    }


    //login and session
    public function login()
    {
        if ($this->session->has_userdata('id')) {
            redirect('admin/index');
        }
        $this->load->view('login');
    }


    public function login_user()
    {
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() == false) {
            $this->load->view('login');
        } else {
            $email = $this->input->post('email');
            $password = $this->input->post('password');

            $user = $this->enquiry_data->Getuser($email); // Adjust this based on your model

            if ($user->password == $password) {
                $this->session->set_userdata('id', $user->id);
                redirect('admin/index');
            } else {
                // Show general error on failed login
                $this->session->set_flashdata('login_error', 'Invalid email ID or password.');
                redirect('admin/login');
            }
        }
    }

    public function logout()
    {
        $this->session->unset_userdata('id');
        redirect('admin/login');
    }

    // public function forget()
    // {
    //     $this->session->unset_userdata('id');
    //     $this->load->view('forget_password');
    // }
    // public function change()
    // {
    //     $this->load->view('change_password');
    // }

    public function sendreq()
    {
        $this->form_validation->set_rules('email', 'email', 'required|valid_email');
        if ($this->form_validation->run() == false) {
            $this->load->view('forget_password');
        } else {
            $email = $this->input->post('email');
            $user = $this->enquiry_data->Getuser($email);
            if ($user) {
                if ($user->email == $email) {
                    $this->session->set_userdata('id', $user->id);
                    redirect('admin/change');
                }
            } else {
                $this->session->set_flashdata("login_error", "Email not found");
                $this->load->view('forget_password');  // ✅ load the view again

            }
        }
    }
    // public function changePassword()
    // {
    //     $this->form_validation->set_rules('current_password', 'password', 'required');
    //     if ($this->form_validation->run() == false) {
    //         $this->load->view('change_password');
    //     } else {
    //         $userid = $this->session->userdata('id');
    //         $current_password = $this->input->post('current_password');
    //         $new_password = $this->input->post('new_password');
    //         $confirm_password = $this->input->post('confirm_password');
    //         $user = $this->enquiry_data->getpass($userid);
    //         if ($current_password == $user->password) {
    //             if ($current_password == $new_password) {
    //                 $this->session->set_flashdata('message', 'Current password and New passowrd are same');
    //                 redirect('admin/change');
    //             } else {
    //                 if ($confirm_password == $new_password) {
    //                     $this->enquiry_data->updatepass($userid, $new_password);
    //                     $this->session->set_flashdata('success', 'Password Changed successfully');
    //                     redirect('admin/change');
    //                 } else {
    //                     $this->session->set_flashdata('message', "New password and Confirm password are incorrect");
    //                     redirect('admin/change');
    //                 }
    //             }
    //         } else {
    //             $this->session->set_flashdata('message', 'Current password are incorrect');
    //             redirect('admin/change');
    //         }
    //         $this->session->unset_userdata('reset_id');

    //     }

    // }
    //----------------------------------------
    //Admission Module
    public function admission()
    {
        $this->load->view('admission/header'); // if using a template system
        $this->load->view('admission/admission_form');
    }

    //admission_details
    public function admission1()
    {
        $this->load->view('admission/header');
        $result['data'] = $this->enquiry_data->display2();
        $this->load->view('admission/admission_details', $result);
    }
    public function admission_read()
    {
        $id = $this->input->get('id');
        $data['student'] =
            $this->enquiry_data->get_admission_by_id($id);
        $this->load->view('admission/header');
        $this->load->view('admission/admission_read', $data);
    }

    //Save admission data
    public function save_admission()
    {
        $this->load->library('form_validation');

        // Set validation rules
        $this->form_validation->set_rules('student_name', 'Student Name', 'required|regex_match[/^[a-zA-Z\s]+$/]');
        $this->form_validation->set_rules('aadhar_number', 'Aadhar Number', 'required|exact_length[12]|numeric');
        $this->form_validation->set_rules('nationality', 'Nationality', 'required|trim');
        $this->form_validation->set_rules('address', 'Address', 'required|trim');

        $this->form_validation->set_rules('class', 'Class', 'required|trim');
        $this->form_validation->set_rules('subjects', 'Subjects', 'required|trim');
        $this->form_validation->set_rules('mode', 'Mode', 'required');
        $this->form_validation->set_rules('batch_time', 'Batch Time', 'required|trim');
        $this->form_validation->set_rules('admission_date', 'Admission Date', 'required');

$this->form_validation->set_rules('parent_name', 'Parent Name', 'required|regex_match[/^[a-zA-Z\s]+$/]');
        $this->form_validation->set_rules('contact_no', 'Contact No', 'required|numeric|min_length[10]|max_length[15]');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');

        if ($this->form_validation->run() == FALSE) {
            // Validation failed
            $this->session->set_flashdata('error', 'Please correct the errors in the form.');
            $this->load->view('admission/header');
            $this->load->view('admission/admission_form');
        } else {
            // Handle file uploads
            $uploaded_files = [];
            if (!empty($_FILES['documents']['name'][0])) {
                $filesCount = count($_FILES['documents']['name']);
                for ($i = 0; $i < $filesCount; $i++) {
                    $_FILES['file']['name'] = $_FILES['documents']['name'][$i];
                    $_FILES['file']['type'] = $_FILES['documents']['type'][$i];
                    $_FILES['file']['tmp_name'] = $_FILES['documents']['tmp_name'][$i];
                    $_FILES['file']['error'] = $_FILES['documents']['error'][$i];
                    $_FILES['file']['size'] = $_FILES['documents']['size'][$i];

                    $config['upload_path'] = './uploads/';
                    $config['allowed_types'] = 'jpg|jpeg|png|pdf|doc|docx';
                    $config['encrypt_name'] = TRUE;

                    $this->load->library('upload', $config);

                    if ($this->upload->do_upload('file')) {
                        $uploadData = $this->upload->data();
                        $uploaded_files[] = $uploadData['file_name'];
                    }
                }
            }

            // Prepare data
            $data = [
                'student_name' => $this->input->post('student_name'),
                'dob' => $this->input->post('dob'),
                'gender' => $this->input->post('gender'),
                'aadhar_number' => $this->input->post('aadhar_number'),
                'religion' => $this->input->post('religion'),
                'nationality' => $this->input->post('nationality'),
                'address' => $this->input->post('address'),

                'class' => $this->input->post('class'),
                'subjects' => $this->input->post('subjects'),
                'mode' => $this->input->post('mode'),
                'batch_time' => $this->input->post('batch_time'),
                'admission_date' => $this->input->post('admission_date'),

                'parent_name' => $this->input->post('parent_name'),
                'contact_no' => $this->input->post('contact_no'),
                'alt_contact' => $this->input->post('alt_contact'),
                'email' =>strtolower($this->input->post('email')) ,

                'documents' => json_encode($uploaded_files),
            ];

            $this->enquiry_data->insert_admission($data);
            $this->session->set_flashdata('success', 'Admission submitted successfully!');

            redirect('admin/admission1');
        }
    }
    //delete_ admission data
    public function admission_delete()
    {
        $id = $this->input->get('id');

        if ($id) {
            $this->db->where('id', $id);
            $this->db->delete('student_admissions'); // replace 'admissions' with your actual table name

            $this->session->set_flashdata('success', 'Student deleted successfully!');
        }

        redirect('admin/admission1'); // change to your listing page
    }

    // status update
    public function update_fees_status()
    {
        $id = $this->input->post('id');
        $status = $this->input->post('fees_status');
        $this->db->where('id', $id)
            ->update('student_admissions', ['fees_status' => $status]);
        echo 'ok';
    }

    public function masters_course()
    {
        $result['data'] = $this->enquiry_data->display3();
        $this->load->view('masters/header1');
        $this->load->view('masters/master_course', $result);
    }

    public function course_save()
    {
        $this->load->view('masters/header1');
        $this->load->view('masters/master_course');
        $data['course_name'] = $this->input->post('course_name');
        $data['class'] = $this->input->post('class');
        $data['course_code'] = $this->input->post('course_code');
        $data['description'] = $this->input->post('description');
        $data['start_date'] = $this->input->post('start_date');
        $data['end_date'] = $this->input->post('end_date');
        $data['fees'] = $this->input->post('fees');
        $data['batch_timing'] = $this->input->post('batch_timing');
        $data['batch_status'] = $this->input->post('batch_status');
        $response = $this->enquiry_data->course_insert($data);
        if ($response == true) {
            $this->session->set_flashdata('success', 'Course saved successfully!');
            redirect('admin/masters_course');
        }

    }
    public function update_batch_status()
    {
        $id = $this->input->post('id');
        $status = $this->input->post('batch_status');

        $this->db->where('id', $id)->update('course_details', ['batch_status' => $status]);
        echo 'ok';
        // echo json_encode(['status' => 'success']);
    }

    //General_settings
    public function settings()
    {
        $this->load->view('settings/header3'); // if using a template system
        $this->load->view('settings/general_settings');
    }
    public function saveSettings()
    {
        // File upload config
        $config['upload_path'] = './uploads/';
        $config['allowed_types'] = 'gif|jpg|png|jpeg|webp';
        $config['max_size'] = 2048;

        $this->load->library('upload', $config);

        $logo = '';
        if (!empty($_FILES['logoUpload']['name']) && $this->upload->do_upload('logoUpload')) {
            $upload_data = $this->upload->data();
            $logo = $upload_data['file_name'];
        }

        // Prepare data
        $data = array(
            'tution_name' => $this->input->post('tutionName'),
            'tution_code' => $this->input->post('tutionCode'),
            'address' => $this->input->post('address'),
            'email' => $this->input->post('email'),
            'phone' => $this->input->post('phone')
        );

        // Only update logo if a new one is uploaded
        if (!empty($logo)) {
            $data['logo'] = 'uploads/' . $logo;
        }

        // Check if settings already exist (assuming single row with ID = 1)
        $existing = $this->db->get_where('general_settings', ['id' => 1])->row();

        if ($existing) {
            // Update existing row
            $this->db->where('id', 1);
            $this->db->update('general_settings', $data);
        }
        $this->session->set_flashdata('message', 'Settings saved successfully!');
        redirect('admin/settings');
    }
    public function getSettings()
    {
        $settings = $this->enquiry_data->getSettings();

        if ($settings) {
            $response = [
                'status' => 'success',
                'data' => $settings,
                'message' => ''
            ];
        } else {
            $response = [
                'status' => 'error',
                'data' => null,
                'message' => 'No settings found'
            ];
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($response));
    }

    //add admin
    public function add_admin()
    {
        $this->form_validation->set_rules('admin_name', 'Admin Name', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[user.email]',  array('is_unique' => 'This email is already registered.'));
        $this->form_validation->set_rules('Newpassword', 'New Password', 'required');
        $this->form_validation->set_rules('Confrimpassword', 'Confirm Password', 'required|matches[Newpassword]');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
           redirect('admin/settings');
        } else {
            $data['admin_name'] = $this->input->post('admin_name');
            $data['email'] = $this->input->post('email');
            $data['password'] = $this->input->post('Confrimpassword'); // Confirmed match
            $response = $this->enquiry_data->add_admin($data);
            if ($response == true) {
                $this->session->set_flashdata('message', 'New Admin Added');
                redirect('admin/settings');
            }

        }
    }
      public function changePassword()
    {
        $this->form_validation->set_rules('current_password', 'password', 'required');
        if ($this->form_validation->run() == false) {
            $this->load->view('settings/general_settings');
        } else {
            $userid = $this->session->userdata('id');
            $current_password = $this->input->post('current_password');
            $new_password = $this->input->post('new_password');
            $confirm_password = $this->input->post('confirm_password');
            $user = $this->enquiry_data->getpass($userid);
            if ($current_password == $user->password) {
                if ($current_password == $new_password) {
                    $this->session->set_flashdata('danger', 'Current password and New passowrd are same');
                    redirect('admin/settings');
                } else {
                    if ($confirm_password == $new_password) {
                        $this->enquiry_data->updatepass($userid, $new_password);
                        $this->session->set_flashdata('success', 'Password Changed successfully');
                        redirect('admin/settings');
                    } else {
                        $this->session->set_flashdata('danger', "New password and Confirm password are incorrect");
                        redirect('admin/settings');
                    }
                }
            } else {
                $this->session->set_flashdata('danger', 'Current password are incorrect');
                redirect('admin/settings');
            }
            $this->session->unset_userdata('reset_id');

        }

    }
}
?>