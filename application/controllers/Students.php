<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Students extends CI_Controller {

	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see https://codeigniter.com/userguide3/general/urls.html
	 */
    public function __construct()
	{
        parent::__construct();
        if(!$this->session->userdata('logged_in')){
           redirect('auth/dashboard');
        }
		$this->load->model('student_model');
	}
	public function index()
	{
        $data['students']=$this->student_model->getStudents();
		$this->load->view('students/index',$data);
	}
    public function create(){
        $this->load->view('students/create');
    }
    public function edit($student_id){
        $data['EDITDATA']=$this->student_model->fetchdatabyid($student_id); 
        $this->load->view('students/edit',$data);
    }
    public function store(){
      
        $this->form_validation->set_rules('student_name', 'Student Name', 'trim|required|alpha_numeric_spaces|min_length[3]');
        $this->form_validation->set_rules('student_email', 'Email Address', 'trim|required|valid_email|is_unique[students.email]');
        $this->form_validation->set_rules('student_gender', 'Student Gender', 'trim|required');
         // 2. Run the form validator
        if ($this->form_validation->run() == FALSE) {
            // Validation failed or form loaded for the first time
            $this->load->view('students/create');
        } 
         
        // Configurations array mapping preferences
        $config['upload_path']          = './uploads/'; 
        $config['allowed_types']        = 'gif|jpg|png|jpeg|jfif';
        $config['max_size']             = 2048; // Size in KB
        $config['encrypt_name']         = TRUE; // Encrypts file names securely
         // Initialize target upload folder check
        if (!is_dir($config['upload_path'])) {
            mkdir($config['upload_path'], 0777, true);
        }
        
          // Invoke the core CI library
        $this->load->library('upload', $config);
        
        if (!$this->upload->do_upload('student_image')) {
            //   echo "<pre>";print_r($this->upload->display_errors());die;
            $error = array('error' => $this->upload->display_errors());
            $this->load->view('students/create', $error);
        } else {
            $data = array('upload_data' => $this->upload->data());
            // echo "Success! File data: <pre>";
            // print_r($data);die;
        }
        $image="uploads/".$data['upload_data']['file_name'];
          
         $student_data = array(
                'name'    => $this->input->post('student_name'),
                'email'   => $this->input->post('student_email'),
                'gender' => $this->input->post('student_gender'),
                'phone' => $this->input->post('student_phone'),
                'image' => $image
            );
         
             // Send array payload to model layer for persistence
            if ($this->student_model->insert_student($student_data)) {
                $this->session->set_flashdata('success', 'Student record successfully added!');
            } else {
                $this->session->set_flashdata('error', 'Database error: Unable to store data.');
            }

            // Redirect back to flush POST stream and avoid double submissions
            redirect('students/create');
    }
    public function update($student_id) 
             {  
                 $data['EDITDATA']=$this->student_model->fetchdatabyid($student_id); 
                
                       $this->form_validation->set_rules('student_name', 'Student Name', 'trim|required|alpha_numeric_spaces|min_length[3]');
       if ($this->input->post('student_email') != $data['EDITDATA'][0]->email)
        {
            $this->form_validation->set_rules(
                'student_email',
                'Email',
                'required|valid_email|is_unique[students.email]'
            );
        }
        else
        {
            $this->form_validation->set_rules(
                'student_email',
                'Email',
                'required|valid_email'
            );
        }
        $this->form_validation->set_rules('student_gender', 'Student Gender', 'trim|required');
        // $this->form_validation->set_rules('student_phone', 'Student Phone', 'trim|required|numeric_spaces|min_length[10]');
         // 2. Run the form validator
        if ($this->form_validation->run() == FALSE) {
            // Validation failed or form loaded for the first time
            $this->load->view('students/edit');
        }     
                         if(isset($_POST)) 
                         { 
            //                  echo "Success! File data: <pre>";
            // print_r($_FILES);die;  
        // Configurations array mapping preferences
        $config['upload_path']          = './uploads/'; 
        $config['allowed_types']        = 'gif|jpg|png|jpeg|jfif';
        $config['max_size']             = 2048; // Size in KB
        $config['encrypt_name']         = TRUE; // Encrypts file names securely
         // Initialize target upload folder check
        if (!is_dir($config['upload_path'])) {
            mkdir($config['upload_path'], 0777, true);
        }
        
          // Invoke the core CI library
        $this->load->library('upload', $config);
            // echo "Success! File data: <pre>";
            // print_r($_FILES);die;
            if (!empty($_FILES['student_image']['name']))
            {
                 
                    if (!$this->upload->do_upload('student_image')) {
                        
                        //  print_r($_FILES);die('asa');
                        $error = array('error' => $this->upload->display_errors());
                         print_r($this->upload->display_errors());die('asa');
                        $this->load->view('students/edit', $error);
                    } else {
                        //  print_r($_FILES);die('afnfsa');
                        $data = array('upload_data' => $this->upload->data());
                        // echo "Success! File data: <pre>";
                        // print_r($data);die;
                    }

                        $uploadData = $this->upload->data();
                        $image = 'uploads/'.$uploadData['file_name'];
            }else{
                    $image=$data['EDITDATA'][0]->image;
            }
    
                                     $updatedata['name']=$this->input->post('student_name'); 
                                     $updatedata['email']=$this->input->post('student_email'); 
                                     $updatedata['gender']=$this->input->post('student_gender');
                                     $updatedata['phone']=$this->input->post('student_phone'); 
                                     $updatedata['image']=$image;
                                     
                                     
                                     $this->student_model->update($updatedata,$student_id); 
                                     redirect(base_url('students')); 
                         } 
                          redirect(base_url('students/edit/'.$student_id));  
                     
             } 
             public function import()
{
    $this->load->view('students/import');
}
public function importCSV()
{
    if (empty($_FILES['csv_file']['name'])) {
        $this->session->set_flashdata('error', 'Please select a CSV file.');
        redirect('students/import');
    }

    $config['upload_path']   = './uploads/';
    $config['allowed_types'] = 'csv';

    if (!is_dir($config['upload_path'])) {
        mkdir($config['upload_path'], 0777, true);
    }

    $this->load->library('upload');
    $this->upload->initialize($config);

    if (!$this->upload->do_upload('csv_file')) {
        echo $this->upload->display_errors();
        return;
    }

    $uploadData = $this->upload->data();

    $file = fopen($uploadData['full_path'], 'r');

    $header = true;

    $batchData = [];
    $batchSize = 500;

    while (($row = fgetcsv($file, 1000, ",")) !== FALSE)
    {
        if ($header) {
            $header = false;
            continue;
        }

        // Skip empty rows
        if (empty(trim($row[0])) && empty(trim($row[1]))) {
            continue;
        }

        // Skip duplicate emails
        if ($this->student_model->emailExists(trim($row[1]))) {
            continue;
        }

        $batchData[] = array(
            'name'   => trim($row[0]),
            'email'  => trim($row[1]),
            'phone'  => trim($row[2]),
            'gender' => trim($row[3])
        );

        // Insert every 500 records
        if (count($batchData) >= $batchSize) {

            $this->student_model->insertBatch($batchData);

            $batchData = [];
        }
    }

    // Insert remaining records
    if (!empty($batchData)) {
        $this->student_model->insertBatch($batchData);
    }

    fclose($file);

    unlink($uploadData['full_path']);

    $this->session->set_flashdata('success','CSV Imported Successfully');

    redirect('students');
}
public function sendSMS()
{
    $account_sid = "******";
    $auth_token  = "******";
    $from        = "+558585758";
    $to          = "+555565";

    $message = "Hello Pragya! SMS sent using Twilio API.";

    $url = "https://api.twilio.com/2010-04-01/Accounts/".$account_sid."/Messages.json";

    $postData = array(
        "To"   => $to,
        "From" => $from,
        "Body" => $message
    );

    $ch = curl_init();

    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    // Basic Authentication
    curl_setopt($ch, CURLOPT_USERPWD, $account_sid . ":" . $auth_token);

    $response = curl_exec($ch);

    if (curl_errno($ch))
    {
        echo curl_error($ch);
    }
    else
    {
        echo "<pre>";
        print_r(json_decode($response, true));
    }

    curl_close($ch);
}
    public function saveToken()
{
    $data = array(
        'user_id' => $this->input->post('user_id'),
        'device_token' => $this->input->post('device_token')
    );

    $this->db->insert('device_tokens',$data);

    echo json_encode(array(
        "status"=>true
    ));
}         
}
