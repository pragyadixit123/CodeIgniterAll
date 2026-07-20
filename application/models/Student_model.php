<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Student_model extends CI_Model {

    public function insert_student($data) {
        // Inserts array data directly into the 'students' table
        return $this->db->insert('students', $data);
    }
    
   public function getStudents() {
        // Inserts array data directly into the 'students' table
        return $this->db->select('students.*')->from('students')->get()->result();
    }
    public function fetchdatabyid($student_id) {
        // Inserts array data directly into the 'students' table
        return $this->db->select('students.*')->from('students')->where('id',$student_id)->get()->result();
    }
    public function update($data,$student_id) {
        // echo '<pre>';print_r($data);die;
        // Inserts array data directly into the 'students' table
         $this->db->where('id', $student_id);
    return $this->db->update('students', $data);
    }
    public function emailExists($email)
{
    return $this->db
                ->where('email',$email)
                ->count_all_results('students');
}
    
}
