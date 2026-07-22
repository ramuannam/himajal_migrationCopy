<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Hr extends CI_Controller {

	public function __construct()
	{
	    parent::__construct();
	    
	    $this->load->library('session');
	    if(! $this->session->userdata('emp_id'))
		return redirect('Logins');
		date_default_timezone_set('Asia/Kolkata');
		$this->load->model('adminmodel');
		$this->load->library('numbertowords');
	}



	public function index()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$data['admin'] = $this->adminmodel->admin_detail();
		$data['session'] = $this->adminmodel->view_financial_year();

		$data['total_emp'] = $this->adminmodel->emp_count();
		$data['sales_emp'] = $this->adminmodel->emp_count_sales();
		
		$this->load->view('includes/sidebar-hr', $data);
		$this->load->view('hr/dashboard', $data);
	}

	
	public function add_employee()
	{
		$config = [
			'upload_path' => './uploads/',
			'allowed_types' => 'gif|jpg|png|jpeg'  
		];
		$this->load->library('upload', $config);

		$this->load->library('form_validation');
		$this->form_validation->set_rules('fullname' , 'Content' , 'required');
		$this->form_validation->set_rules('password' , 'Password' , 'required');
		$this->form_validation->set_rules('username' , 'Username' , 'required|is_unique[emp.emp_username]');
		$this->form_validation->set_rules('repassword' , 'Retype Password' , 'required|matches[password]');
		$this->form_validation->set_error_delimiters("<p class='text-danger'>","</p>");

		$emp_name = $this->input->post('fullname');
		$email = $this->input->post('email');
		$username = $this->input->post('username');
		$password = $this->input->post('password');
		$gender = $this->input->post('gender');
		$dob =$this->input->post('dob');
		$role = $this->input->post('role');
		$bio = $this->input->post('bio');
		$phone = $this->input->post('phone');
		$emp_image = $this->input->post('emp_img');
		$rel_image = $this->input->post('rel_image');
		$address = $this->input->post('address');
		$postcode = $this->input->post('postcode');
		$ani_date = $this->input->post('anidate');
		$salary = $this->input->post('salary');
		$hra = $this->input->post('hra');
		$edu_all = $this->input->post('edu_all');
		$med_all = $this->input->post('med_all');
		$ex_all = $this->input->post('ex_all');

		$des = $this->input->post('des');
		$joining_date = $this->input->post('join_date');
		$emg_num = $this->input->post('emg_num');

		$acc_no = $this->input->post('acc_no');
		$bank_name = $this->input->post('bank_name');
		$ifsc_code = $this->input->post('ifsc_code');
		$bene_name = $this->input->post('bene_name');
		$account_type = $this->input->post('account_type');
		$key_role = $this->input->post('key_role');

		$emp_qual = $this->input->post('qualification');
		$emp_yop = $this->input->post('yop');
		$emp_adhar = $this->input->post('aadhar');
		$emp_pan = $this->input->post('pan');
		$emp_blood_group = $this->input->post('blood');
		$emp_tshirt = $this->input->post('tshirt');
		$emp_area_covered = $this->input->post('area');
		$emp_bank_add = $this->input->post('bank_add');

		$emp_designation = $this->input->post('emp_designation');
		$emp_code = $this->input->post('emp_code');
		$rel_name = $this->input->post('rel_name');
		$ctc = $this->input->post('ctc');
		$basic = $this->input->post('basic');
		$da = $this->input->post('da');

		if($this->form_validation->run() == TRUE)
		{
			if ($this->upload->do_upload('emp_img')) 
			{
				$emp_i = $this->upload->data();
				$emp_image = "uploads/" . $emp_i['raw_name'] . $emp_i['file_ext'];
			}
			if ($this->upload->do_upload('rel_image')) 
			{
				$rel_i = $this->upload->data();
				$rel_image = "uploads/" . $rel_i['raw_name'] . $rel_i['file_ext'];
			}


			$this->load->model('adminmodel');
			if($this->adminmodel->add_emp($emp_name, $email, $username, $password, $gender, $dob, $role, $bio, $emp_image, $rel_image, $address, $postcode , $phone, $ani_date, $salary, $hra, $edu_all, $med_all, $ex_all, $des, $joining_date, $emg_num, $acc_no, $bank_name, $ifsc_code, $bene_name, $account_type, $key_role,   $emp_qual, $emp_yop, $emp_adhar, $emp_pan, $emp_blood_group, $emp_tshirt, $emp_area_covered, $emp_bank_add,$emp_designation, $emp_code, $rel_name, $ctc, $basic, $da))
			{
				$this->session->set_flashdata('message' , 'Emp. added successfully');
				return redirect('hr/view_employee');
			}
			else
			{
				$this->session->set_flashdata('error', 'Error in adding data');
			}
		}
		$data['zone'] = $this->adminmodel->all_zone();
		$data['title'] = 'Dashboard';
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$data['role'] = $this->adminmodel->all_job_roles();
		$data['message_count'] = $this->adminmodel->count_received_message($emp_id);
		$data['no_reply_day'] = $this->adminmodel->no_reply_day($emp_id);
		
		$this->load->view('includes/sidebar-hr', $data);
		$this->load->view('hr/add_emp', $data);
	}

	public function view_employee()
	{
		$this->load->model('adminmodel');
		$data['emp_all'] = $this->adminmodel->view_emp_all();
		$data['zone'] = $this->adminmodel->all_zone();
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		
		$this->load->view('includes/sidebar-hr', $data);
		$this->load->view('hr/view_emp', $data);
	}

	public function view_single_emp($single_emp)
	{
		$this->load->model('adminmodel');
		$data['emp_all'] = $this->adminmodel->view_emp();
		$data['zone'] = $this->adminmodel->all_zone();
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$data['oth_emp'] = $this->adminmodel->view_single_emp($single_emp);
		$data['docs'] = $this->adminmodel->emp_docs($single_emp);
		$data['message_count'] = $this->adminmodel->count_received_message($emp_id);
		$data['no_reply_day'] = $this->adminmodel->no_reply_day($emp_id);
		
		$this->load->view('includes/sidebar-hr', $data);
		$this->load->view('hr/view_single_emp', $data);
	}

	public function view_emp_edit($single_emp)
	{
		$this->load->model('adminmodel');
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		$data['oth_emp'] = $this->adminmodel->view_single_emp($single_emp);
		$data['message_count'] = $this->adminmodel->count_received_message($emp_id);
		$data['no_reply_day'] = $this->adminmodel->no_reply_day($emp_id);
		
		$data['role'] = $this->adminmodel->all_job_roles();
		
		$this->load->view('includes/sidebar-hr', $data);
		$this->load->view('hr/edit_emp', $data);
	}
	public function update_emp()
	{
		$config = [
			'upload_path' => './uploads/',
			'allowed_types' => 'gif|jpg|png|jpeg'  
		];
		$this->load->library('upload', $config);

		$this->load->library('form_validation');
		$this->form_validation->set_rules('fullname' , 'Content' , 'required');
		$this->form_validation->set_rules('password' , 'Password' , 'required');
		$this->form_validation->set_rules('username' , 'Username' , 'required');
		$this->form_validation->set_rules('repassword' , 'Retype Password' , 'required|matches[password]');
		$this->form_validation->set_error_delimiters("<p class='text-danger'>","</p>");
		$emp_id = $this->session->userdata('emp_id');
		$emp_id = $this->input->post('emp_id');
		$emp_name = $this->input->post('fullname');
		$email = $this->input->post('email');
		$username = $this->input->post('username');
		$password = $this->input->post('password');
		$gender = $this->input->post('gender');
		$dob =$this->input->post('dob');
		$role = $this->input->post('role');
		$bio = $this->input->post('bio');
		$phone = $this->input->post('phone');
		$emp_image = $this->input->post('emp_img');
		$rel_image = $this->input->post('rel_image');
		$address = $this->input->post('address');
		$postcode = $this->input->post('postcode');
		$ani_date = $this->input->post('anidate');
		$salary = $this->input->post('salary');
		$hra = $this->input->post('hra');
		$edu_all = $this->input->post('edu_all');
		$med_all = $this->input->post('med_all');
		$ex_all = $this->input->post('ex_all');

		$des = $this->input->post('des');
		$joining_date = $this->input->post('join_date');
		$emg_num = $this->input->post('emg_num');

		$acc_no = $this->input->post('acc_no');
		$bank_name = $this->input->post('bank_name');
		$ifsc_code = $this->input->post('ifsc_code');
		$bene_name = $this->input->post('bene_name');
		$account_type = $this->input->post('account_type');
		$key_role = $this->input->post('key_role');

		$emp_qual = $this->input->post('qualification');
		$emp_yop = $this->input->post('yop');
		$emp_adhar = $this->input->post('aadhar');
		$emp_pan = $this->input->post('pan');
		$emp_blood_group = $this->input->post('blood');
		$emp_tshirt = $this->input->post('tshirt');
		$emp_area_covered = $this->input->post('area');
		$emp_bank_add = $this->input->post('bank_add');

		$emp_designation = $this->input->post('emp_designation');
		$emp_code = $this->input->post('emp_code');
		$rel_name = $this->input->post('rel_name');
		$ctc = $this->input->post('ctc');
		$basic = $this->input->post('basic');
		$da = $this->input->post('da');

		if($this->form_validation->run() == TRUE)
		{
			$empdata = $this->adminmodel->view_single_emp($emp_id);

			if ($this->upload->do_upload('emp_img')) 
			{
				$emp_i = $this->upload->data();
				$emp_image = "uploads/" . $emp_i['raw_name'] . $emp_i['file_ext'];
			}
			else
			{
				$emp_image = $empdata->emp_photo;
			}
			if ($this->upload->do_upload('rel_image')) 
			{
				$rel_i = $this->upload->data();
				$rel_image = "uploads/" . $rel_i['raw_name'] . $rel_i['file_ext'];
			}
			else
			{
				$rel_image = $empdata->emp_rel_photo;
			}


			$this->load->model('adminmodel');
			if($this->adminmodel->update_emp($emp_id, $emp_name, $email, $username, $password, $gender, $dob, $role, $bio, $emp_image, $rel_image, $address, $postcode, $phone, $ani_date, $salary, $hra, $edu_all, $med_all, $ex_all ,$des, $joining_date, $emg_num, $acc_no, $bank_name, $ifsc_code, $bene_name, $account_type, $key_role,   $emp_qual, $emp_yop, $emp_adhar, $emp_pan, $emp_blood_group, $emp_tshirt, $emp_area_covered, $emp_bank_add, $emp_designation, $emp_code, $rel_name, $ctc, $basic, $da))
			{
				$this->session->set_flashdata('message' , 'Emp. updated successfully');
				/*return redirect('hr/view_employee');*/
				if(!empty($_SERVER['HTTP_REFERER'])){
						redirect($_SERVER['HTTP_REFERER']);
					}
			}
			else
			{
				$this->session->set_flashdata('error', 'Error in updating data');
				if(!empty($_SERVER['HTTP_REFERER'])){
						redirect($_SERVER['HTTP_REFERER']);
					}
			}
		}
		$data['message_count'] = $this->adminmodel->count_received_message($emp_id);
		$data['no_reply_day'] = $this->adminmodel->no_reply_day($emp_id);
		
		$data['zone'] = $this->adminmodel->all_zone();
		if(!empty($_SERVER['HTTP_REFERER'])){
						redirect($_SERVER['HTTP_REFERER']);
					}
		
	}

	public function add_job_role()
	{
		$this->load->model('adminmodel');
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$this->load->library('form_validation');
		$this->form_validation->set_rules('job' , 'Job Profile Name' , 'required');
	    
        if($this->form_validation->run() == TRUE)
		{
		    $job = $this->input->post('job');
		    $this->load->model('adminmodel');
			if($this->adminmodel->add_job($job))
			{
				$this->session->set_flashdata('message' , 'Job profile added successfully');
				return redirect('hr/add_job_role');
			}
			else
			{
				$this->session->set_flashdata('error', 'Error in adding data');
			}
		}
		$data['message_count'] = $this->adminmodel->count_received_message($emp_id);
		$data['no_reply_day'] = $this->adminmodel->no_reply_day($emp_id);
		
		$this->load->view('includes/sidebar-hr', $data);
		$this->load->view('hr/add_job_role',  $data);
	}


	public function inactivate_emp($emp_id)
	{
		$data = $this->adminmodel->inactivate_emp($emp_id);
		if ($data) {
			if(!empty($_SERVER['HTTP_REFERER'])){
						redirect($_SERVER['HTTP_REFERER']);
					}
		}
	}
	public function activate_emp($emp_id)
	{
		$data = $this->adminmodel->activate_emp($emp_id);
		if ($data) {
			if(!empty($_SERVER['HTTP_REFERER'])){
						redirect($_SERVER['HTTP_REFERER']);
					}
		}
	}


	public function assign_target()
	{
		
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		$data['bde'] = $this->adminmodel->view_emp_sales();

		$this->load->view('includes/sidebar-hr', $data);
		$this->load->view('hr/assign_sales_target');
	}

	public function view_target()
	{
		$this->load->model('adminmodel');
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$data['emp_all'] = $this->adminmodel->view_emp();
		
		
		$data['target'] = $this->adminmodel->view_targets();
		$this->load->view('includes/sidebar-hr', $data);
		$this->load->view('hr/view_target', $data);
	}


	public function view_target_edit($tar_emp_id)
	{
		$this->load->model('adminmodel');
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$data['emp_all'] = $this->adminmodel->view_emp();
		

		$data['single_target'] = $this->adminmodel->view_single_target($tar_emp_id);
		$this->load->view('includes/sidebar-hr', $data);
		$this->load->view('hr/edit_target');
	}


	public function add_new_customer()
	{	
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		
		$data['service_provider'] = $this->adminmodel->view_all_service_pro_active();
		$data['distri'] = $this->adminmodel->view_dealer_all_active();
		
		$data['get_barcodes'] = $this->adminmodel->view_all_barcodes();
		
		$data['state'] = $this->adminmodel->all_states();
		$data['city'] = $this->adminmodel->all_city();
		$data['town'] = $this->adminmodel->all_town();
		$data['zone'] = $this->adminmodel->all_zones();

		$data['source'] = $this->adminmodel->view_lead_source();
		$data['products'] = $this->adminmodel->view_all_products();

 		$this->load->view('includes/sidebar-hr', $data);
		$this->load->view('account/add_lead');
	}


	public function view_my_customer()
	{	
		$emp_id = $this->session->userdata('emp_id');
		$date = date("Y-m-d");
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		$data['leads'] = $this->adminmodel->view_leads($emp_id);

		$this->load->view('includes/sidebar-hr', $data);
		$this->load->view('account/view_my_leads', $data);
	}

	
}

