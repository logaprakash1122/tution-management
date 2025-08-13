<?php
class enquiry_data extends CI_Model
{
    public function save_details($data)
    {
        $this->db->insert("student_details", $data);
        return true;
    }
    //read
    public function display()
    {
        $query = $this->db->get("student_details");
        return $query->result();
    }

    public function get_student_by_id($id)
    {
        $query = $this->db->get_where('student_details', ['id' => $id]);
        return $query->row_array();
    }

    //update

    public function displayId($id)
    {
        $query = $this->db->query("Select * from student_details where id='" . $id . "'");
        return $query->result();
    }

    public function update_data(
        $StudentName,
        $DOB,
        $Gender,
        $Class,
        $SchoolName,
        $ParentName,
        $Relationship,
        $ContactNo,
        $Email,
        $Subjects,
        $BatchTime,
        $Mode,
        $Address,
        $City,
        $Pincode,
        $Source,
        $Message,
        $Date,
        $id
    ) {
        if (is_array($Subjects)) {
            $Subjects = implode(',', $Subjects);
        }

        $data = array(
            'StudentName' => $StudentName,
            'DOB' => $DOB,
            'Gender' => $Gender,
            'Class' => $Class,
            'SchoolName' => $SchoolName,
            'ParentName' => $ParentName,
            'Relationship' => $Relationship,
            'ContactNo' => $ContactNo,
            'Email' => $Email,
            'Subjects' => $Subjects,
            'BatchTime' => $BatchTime,
            'Mode' => $Mode,
            'Address' => $Address,
            'City' => $City,
            'Pincode' => $Pincode,
            'Source' => $Source,
            'Message' => $Message,
            'Date' => $Date
        );

        $this->db->where('id', $id);
        $this->db->update('student_details', $data);
    }

    public function deletebyId($id)
    {
        $this->db->where('id', $id);
        $this->db->delete('student_details');
        return true;
    }

    // view
    // public function get_last_student()
    // {
    //     $this->db->order_by('id', 'DESC');  // Assuming your table has an "id" primary key
    //     $query = $this->db->get('student_details', 1);
    //     return $query->row_array();
    // }

    //LOGIN
    public function Getuser($email)
    {
        return $this->db->where('email', $email)->get('user')->row();
    }

    public function getpass($userid)
    {
        return $this->db->where('id', $userid)->get('user')->row();
    }
    public function updatepass($userid, $new_password)
    {
        $this->db->where('id', $userid)->update('user', array('password' => $new_password));
    }
    //admission module
    public function insert_admission($data)
    {
        return $this->db->insert('student_admissions', $data);
    }

    public function display2()
    {
        $query = $this->db->get("student_admissions");
        return $query->result();
    }
    public function get_admission_by_id($id)
    {
        $query = $this->db->get_where('student_admissions', ['id' => $id]);
        return $query->row_array();
    }
    public function course_insert(array $data)
    {
        $this->db->insert('course_details', $data);
        return true;
    }
    public function display3()
    {
        $query = $this->db->get("course_details");
        return $query->result(); // returns an array of stdClass objects
    }
    public function insertSettings($data)
    {
        $this->db->insert('general_settings', $data);
        return true;
    }

    public function getSettings()
    {
        return $this->db->get('general_settings')->row_array();  // or use where() if needed
    }
    public function add_admin($data){
        $this->db->insert('user', $data);
        return true;
    }
}
?>