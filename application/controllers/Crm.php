<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Crm extends CI_Controller {

	public function __construct()
	{
	    parent::__construct();
	    
	    $this->load->library('session');
	    if(! $this->session->userdata('emp_id'))
		return redirect('Logins');
		date_default_timezone_set('Asia/Kolkata');
		$this->load->model('adminmodel');
		$this->load->library('numbertowords');
		$this->load->helper('text');
	}

	public function index()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$data['customer'] = $this->adminmodel->view_customers_count();
		$data['amc_count'] = $this->adminmodel->view_active_amc_count();
		$session = $this->adminmodel->view_financial_year();
		$data['session'] = $this->adminmodel->view_financial_year();

		$d = $this->db->select('* ')
				 ->from('cus_grievance')
				 ->where('cus_gri_status' , '0')
				 ->where('cus_gri_status_service' , '0')
				 ->where('cus_gri_cancel' , '1')
				 ->where('cus_gri_service_pro !=' , NULL)
				 ->where('cus_gri_date >=', $session->fy_start_date)
				 ->where('cus_gri_date <=', $session->fy_end_date)	  
				 ->get();

		$data['open_comp'] = $d->num_rows();

		$dd = $this->db->select('* ')
				 ->from('cus_grievance')
				 ->where('cus_gri_status' , '0')
				 ->where('cus_gri_status_service' , '1')
				 ->where('cus_gri_date >=', $session->fy_start_date)
				 ->where('cus_gri_date <=', $session->fy_end_date)	 
				 ->get();

		$data['closed_comp'] = $dd->num_rows();

		$ddd = $this->db->select('* ')
				 ->from('cus_grievance')
				 ->where('cus_gri_cancel' , '0')
				 //->where('cus_gri_status_service' , '1')
				 ->where('cus_gri_date >=', $session->fy_start_date)
				 ->where('cus_gri_date <=', $session->fy_end_date)	 
				 ->get();

		$data['cancel'] = $ddd->num_rows();

		$dddd = $this->db->select('* ')
				 ->from('cus_grievance')
				 ->where('cus_gri_service_pro' , NULL)
				 ->where('cus_gri_cancel' , '1')			
				 ->where('cus_gri_date >=', $session->fy_start_date)
				 ->where('cus_gri_date <=', $session->fy_end_date)	 
				 ->get();

		$data['assign'] = $dddd->num_rows();

		$firstDate = new DateTime('first day of this month');
		$fd = $firstDate->format('Y-m-d');
		$lastDate = new DateTime('last day of this month');
		$ld = $lastDate->format('Y-m-d');

		$dd = $this->db->select('* ')
				 ->from('cus_grievance')
				 ->where('cus_gri_status' , '0')
				 ->where('cus_gri_status_service' , '1')
				 ->where('cus_gri_date >=', $fd)
				 ->where('cus_gri_date <=', $ld)	 
				 ->get();

		$data['closed_comp_current'] = $dd->num_rows();


		$convert_cus_count = $this->db->select('* ')
				 ->from('customer')
				 ->where('cus_status', '1')	
				 ->where('cus_convert', '1')			 
				 ->order_by('cus_id', 'DESC')
				 ->get();

		$data['convert_cus_count'] = $convert_cus_count->num_rows();


		$pending_postoponed_water_pur = $this->db->select('* ')
				 ->from('cus_grievance')
				 ->where('cus_gri_status' , '0')
				 ->where('cus_gri_status_service' , '0')
				 ->where('cus_gri_cancel' , '1')
				 ->where('cus_gri_service_pro !=' , NULL)
				 ->where('cus_gri_postpone', '1')	 
				 ->join('customer', 'cus_grievance.cus_gri_id = customer.cus_id', 'left')
				 ->join('product', 'product.pro_name = customer.cus_pro_name', 'left')
				 ->where('pro_cat', '14')
				 ->get();

		$data['pending_postoponed_water_pur'] = $pending_postoponed_water_pur->num_rows();

		$pending_postoponed_water_con = $this->db->select('* ')
				 ->from('cus_grievance')
				 ->where('cus_gri_status' , '0')
				 ->where('cus_gri_status_service' , '0')
				 ->where('cus_gri_cancel' , '1')
				 ->where('cus_gri_service_pro !=' , NULL)
				 ->where('cus_gri_postpone', '1')	 
				 ->join('customer', 'cus_grievance.cus_gri_id = customer.cus_id', 'left')
				 ->join('product', 'product.pro_name = customer.cus_pro_name', 'left')
				 ->where('pro_cat', '16')
				 ->get();

		$data['pending_postoponed_water_con'] = $pending_postoponed_water_con->num_rows();

		$datecheck = date('Y-m-d', strtotime('-1 year'));

		/*$inwarrentypurifier = $this->db->select('*')
					->from('customer')
				 	->join('barcode', 'barcode.bar_barcode = customer.cus_pro_barcode', 'left')	
				 	->join('product', 'barcode.bar_pro_id = product.pro_id', 'left')
				 	->join('category', 'product.pro_cat = category.cat_id', 'left')
				 	->where($date("Y-m-d ", strtotime('+0 days', strtotime($amc->amc_startdate))))
				 	->get();*/
		
		$inwarrenty_pur = $this->db->select('* ')
				 ->from('customer')
				 ->join('product', 'product.pro_name = customer.cus_pro_name', 'left')
				 ->where('pro_cat', '14')
				 ->where('cus_pro_purchase >=', $datecheck)
				 ->get();

		$data['inwarrenty_pur'] = $inwarrenty_pur->num_rows();	

		$outwarrenty_pur = $this->db->select('* ')
				 ->from('customer')
				 ->join('product', 'product.pro_name = customer.cus_pro_name', 'left')
				 ->where('pro_cat', '14')
				 ->where('cus_pro_purchase <=', $datecheck)
				 ->get();

		$data['outwarrenty_pur'] = $outwarrenty_pur->num_rows();	

		$inwarrenty_con = $this->db->select('* ')
				 ->from('customer')
				 ->join('product', 'product.pro_name = customer.cus_pro_name', 'left')
				 ->where('pro_cat', '16')
				 ->where('cus_pro_purchase >=', $datecheck)
				 ->get();

		$data['inwarrenty_con'] = $inwarrenty_con->num_rows();	

		$outwarrenty_con = $this->db->select('* ')
				 ->from('customer')
				 ->join('product', 'product.pro_name = customer.cus_pro_name', 'left')
				 ->where('pro_cat', '16')
				 ->where('cus_pro_purchase <=', $datecheck)
				 ->get();

		$data['outwarrenty_con'] = $outwarrenty_con->num_rows();	
	

		$data['amc'] = $this->adminmodel->view_all_amc_limit(40);
		
		$this->load->view('includes/sidebar-crm', $data);
		$this->load->view('crm/dashboard');
	}


	public function view_customer_complaints()
	{
		$this->load->helper('date');
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		$data['complaints'] = $this->adminmodel->view_customer_complaints_open();
		////////////// NOTIFICATION ///////////////////
		$data['not1'] = $this->adminmodel->view_customer_complaints_open_count();                         
		////////////// NOTIFICATION ///////////////////
		
		$this->load->view('includes/sidebar-crm', $data);
		$this->load->view('crm/view_customer_complaints');
	}

	public function view_customer_complaints_closed_curr_month()
	{
		$this->load->helper('date');
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		$firstDate = new DateTime('first day of this month');
		$fd = $firstDate->format('Y-m-d');
		$lastDate = new DateTime('last day of this month');
		$ld = $lastDate->format('Y-m-d');
		$dd = $this->db->select('* ')
				 ->from('cus_grievance')
				 ->join('customer', 'customer.cus_id = cus_grievance.cus_gri_cus_id','left')
				 ->join('service_provider' , 'cus_grievance.cus_gri_service_pro = service_provider.sp_id', 'left')	
				 ->where('cus_gri_status' , '0')
				 ->where('cus_gri_status_service' , '1')
				 ->where('cus_gri_date >=', $fd)
				 ->where('cus_gri_date <=', $ld)	 
				 ->get();
		
		$data['cus_gri'] = $dd->result();

		$this->load->view('includes/sidebar-crm', $data);
		$this->load->view('crm/complaint/view_customer_complaint_closed_curr_month', $data);
	}


	public function view_customer_complaints_data($offset = 0, $limit = 10)
	{
		$this->load->helper('date');
		$emp_id = $this->session->userdata('emp_id');
		$session = $this->adminmodel->view_financial_year();
		
		/*$com = $this->adminmodel->view_customer_complaints_open();*/
		$start = $this->input->post('start');

		$d = $this->db->select('* ')
				 ->from('cus_grievance')
				 ->where('cus_gri_status' , '0')
				 ->where('cus_gri_status_service' , '0')
				 ->where('cus_gri_cancel' , '1')
				 ->join('customer', 'customer.cus_id = cus_grievance.cus_gri_cus_id','left')
				 ->join('lead_source', 'cus_grievance.cus_gri_source = lead_source.ls_id', 'left')
				 ->join('barcode', 'barcode.bar_barcode = customer.cus_pro_barcode', 'left')	
				 ->join('product', 'barcode.bar_pro_id = product.pro_id', 'left')
				 ->join('category', 'product.pro_cat = category.cat_id', 'left')
				 ->join('service_provider' , 'cus_grievance.cus_gri_service_pro = service_provider.sp_id', 'left')	
				 ->order_by('cus_gri_id', 'desc')			
				 ->where('cus_gri_date >=', $session->fy_start_date)
				 ->where('cus_gri_date <=', $session->fy_end_date)	 
				 ->limit($limit, $offset)	 
				 ->get();

		$data['cus_gri'] = $d->result();

		$this->load->view('crm/complaint/view_customer_complaints_data', $data);
		
	}



	public function view_customer_complaints_closed()
	{
		$this->load->helper('date');
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		$data['complaints'] = $this->adminmodel->view_customer_complaints_open();
		////////////// NOTIFICATION ///////////////////
		$data['not1'] = $this->adminmodel->view_customer_complaints_open_count();                         
		////////////// NOTIFICATION ///////////////////
		
		$this->load->view('includes/sidebar-crm', $data);
		$this->load->view('crm/view_customer_complaints_closed');
	}

	public function view_customer_complaints_closed_data($offset = 0, $limit = 10)
	{
		$this->load->helper('date');
		$emp_id = $this->session->userdata('emp_id');
		$session = $this->adminmodel->view_financial_year();
		
		/*$com = $this->adminmodel->view_customer_complaints_open();*/
		$start = $this->input->post('start');

		$d = $this->db->select('* ')
				 ->from('cus_grievance')
				 ->where('cus_gri_status' , '1')
				 ->where('cus_gri_cancel' , '1')
				 ->join('customer', 'customer.cus_id = cus_grievance.cus_gri_cus_id','left')
				 ->join('lead_source', 'cus_grievance.cus_gri_source = lead_source.ls_id', 'left')
				 ->join('barcode', 'barcode.bar_barcode = customer.cus_pro_barcode', 'left')	
				 ->join('product', 'barcode.bar_pro_id = product.pro_id', 'left')
				 ->join('category', 'product.pro_cat = category.cat_id', 'left')
				 ->join('service_provider' , 'cus_grievance.cus_gri_service_pro = service_provider.sp_id', 'left')	
				 ->order_by('cus_gri_id', 'desc')			
				 ->where('cus_gri_date >=', $session->fy_start_date)
				 ->where('cus_gri_date <=', $session->fy_end_date)	 
				 ->limit($limit, $offset)	 
				 ->get();

		$data['cus_gri'] = $d->result();

		$this->load->view('crm/data/view_customer_complaints_closed_data', $data);		
	}

	public function view_customer_complaints_closed_sp()
	{
		$this->load->helper('date');
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		$data['complaints'] = $this->adminmodel->view_customer_complaints_open();
		////////////// NOTIFICATION ///////////////////
		$data['not1'] = $this->adminmodel->view_customer_complaints_open_count();                         
		////////////// NOTIFICATION ///////////////////
		
		$this->load->view('includes/sidebar-crm', $data);
		$this->load->view('crm/view_customer_complaints_closed_sp');
	}

	public function view_customer_complaints_closed_sp_data($offset = 0, $limit = 10)
	{
		$this->load->helper('date');
		$emp_id = $this->session->userdata('emp_id');
		$session = $this->adminmodel->view_financial_year();
		
		/*$com = $this->adminmodel->view_customer_complaints_open();*/
		$start = $this->input->post('start');

		$d = $this->db->select('* ')
				 ->from('cus_grievance')
				 ->where('cus_gri_status' , '0')
				 ->where('cus_gri_status_service' , '1')
				 ->where('cus_gri_cancel' , '1')
				 ->join('customer', 'customer.cus_id = cus_grievance.cus_gri_cus_id','left')
				 ->join('lead_source', 'cus_grievance.cus_gri_source = lead_source.ls_id', 'left')
				 ->join('barcode', 'barcode.bar_barcode = customer.cus_pro_barcode', 'left')	
				 ->join('product', 'barcode.bar_pro_id = product.pro_id', 'left')
				 ->join('category', 'product.pro_cat = category.cat_id', 'left')
				 ->join('service_provider' , 'cus_grievance.cus_gri_service_pro = service_provider.sp_id', 'left')	
				 ->order_by('cus_gri_id', 'desc')			
				 ->where('cus_gri_date >=', $session->fy_start_date)
				 ->where('cus_gri_date <=', $session->fy_end_date)	 
				 ->limit($limit, $offset)	
				 ->get();

		$data['cus_gri'] = $d->result();

		$this->load->view('crm/data/view_customer_complaints_closed_sp_data', $data);	
		
	}

	public function update_complaint_status($cus_gri_id)
	{
		$feedback = $this->input->post('crm_feedback');
		$receipt = $this->input->post('receipt');

		if ($this->adminmodel->update_complaint_status($cus_gri_id, $feedback, $receipt)) 
		{
			$this->session->set_flashdata('message', 'Updated ');
				if(!empty($_SERVER['HTTP_REFERER'])){
				redirect($_SERVER['HTTP_REFERER']);
				}
		} 
		else 
		{
			$this->session->set_flashdata('message', 'Error ');
				if(!empty($_SERVER['HTTP_REFERER'])){
				redirect($_SERVER['HTTP_REFERER']);
				}
		}
		
	}

	public function view_customer_complaint_single($cus_gri_id)
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		$data['notification'] = $this->adminmodel->view_emp_notification($emp_id);
		$data['not_count'] = $this->adminmodel->count_emp_notification($emp_id);

		$data['cus'] = $this->adminmodel->view_customer_complaint_single($cus_gri_id);

		$data1 = $data['cus'];
		$bar_id =  $data1->bar_id;
		$cus_id = $data1->cus_gri_cus_id;
		$data['message_count'] = $this->adminmodel->count_received_message($emp_id);
		$data['no_reply_day'] = $this->adminmodel->no_reply_day($emp_id);
		
		$sp_id = $data1->cus_gri_service_pro;
		$data['technician'] = $this->adminmodel->view_technician_of_service_provider($sp_id);
		$data['spares'] = $this->adminmodel->view_spare_detail_by_barcode($bar_id);
		$data['replaced'] = $this->adminmodel->get_replaced_spare_of_product($cus_id);

		$data['open_comp'] = $this->adminmodel->view_customer_complaints_open_count();
		$this->load->view('includes/sidebar-crm', $data);
		$this->load->view('crm/view_customer_complaint_single');
	}

	public function print_complaint_single($cus_gri_id)
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		$data['notification'] = $this->adminmodel->view_emp_notification($emp_id);
		$data['not_count'] = $this->adminmodel->count_emp_notification($emp_id);

		$data['cus'] = $this->adminmodel->view_customer_complaint_single($cus_gri_id);

		$data1 = $data['cus'];
		$bar_id =  $data1->bar_id;
		$cus_id = $data1->cus_gri_cus_id;
		$data['message_count'] = $this->adminmodel->count_received_message($emp_id);
		$data['no_reply_day'] = $this->adminmodel->no_reply_day($emp_id);
		
		$sp_id = $data1->cus_gri_service_pro;
		$data['technician'] = $this->adminmodel->view_technician_of_service_provider($sp_id);
		$data['spares'] = $this->adminmodel->view_spare_detail_by_barcode($bar_id);
		$data['replaced'] = $this->adminmodel->get_replaced_spare_of_product($cus_id);

		$data['admin'] = $this->adminmodel->admin_detail();

		$data['open_comp'] = $this->adminmodel->view_customer_complaints_open_count();
		$this->load->view('crm/print_customer_complaint', $data);
	}


	public function edit_complaint($cus_gri_id)
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		$comp = $this->adminmodel->view_customer_complaint_single($cus_gri_id);
		$cus_id = $comp->cus_gri_cus_id;

		$data['comp'] = $this->adminmodel->view_customer_complaint_single($cus_gri_id);
		$data['cus_id'] = $cus_id;
		$data['cus'] = $this->adminmodel->view_single_customer($cus_id);
		$data['service_provider'] = $this->adminmodel->view_all_service_pro_active();
		$this->load->view('includes/sidebar-crm', $data);
		$this->load->view('crm/edit_customer_complaint');
	}


	public function edit_complaint_details()
	{
		$this->load->library('form_validation');
		$this->form_validation->set_rules('service_provider' , 'Complaint' , 'required');

		$cus_gri_id = $this->input->post('cus_gri_id');
		$service_provider = $this->input->post('service_provider');


		if($this->form_validation->run() == TRUE)
		{	
			if($this->adminmodel->edit_customer_complaint($cus_gri_id, $service_provider))
			{
				$this->adminmodel->add_complaint_service_provider($cus_gri_id, $service_provider);
				$this->session->set_flashdata('message' , 'Data updated Successfully');
				if(!empty($_SERVER['HTTP_REFERER'])){
				redirect($_SERVER['HTTP_REFERER']);
				}	
			}
			else
			{
				$this->session->set_flashdata('error', 'Error in adding data');
				if(!empty($_SERVER['HTTP_REFERER'])){
				redirect($_SERVER['HTTP_REFERER']);
				}
			}
		}
		else
		{
			$this->session->set_flashdata('error', 'Error');
				if(!empty($_SERVER['HTTP_REFERER'])){
				redirect($_SERVER['HTTP_REFERER']);
				}
		}
	}


	



	public function add_service_provider()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		
		$data['zone'] = $this->adminmodel->all_zones();		
		$data['state'] = $this->adminmodel->all_states();		
		$data['city'] = $this->adminmodel->all_city();		
		$data['town'] = $this->adminmodel->all_town();

		$data['open_comp'] = $this->adminmodel->view_customer_complaints_open_count();	
		$this->load->view('includes/sidebar-crm', $data);
		$this->load->view('crm/add_service_provider');
	}

	public function view_service_provider()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		$data['service_provider'] = $this->adminmodel->view_all_service_pro();
		
		$data['open_comp'] = $this->adminmodel->view_customer_complaints_open_count();
		$this->load->view('includes/sidebar-crm', $data);
		$this->load->view('crm/view_service_provider');
	}

	public function edit_service_provider($sp_id)
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);


		$data['service_provider'] = $this->adminmodel->view_single_service_pro($sp_id);
		$data['zone'] = $this->adminmodel->view_sp_zone_single($sp_id);
		$data['city'] = $this->adminmodel->view_sp_city_single($sp_id);
		$data['state'] = $this->adminmodel->view_sp_state_single($sp_id);
		$data['town'] = $this->adminmodel->view_sp_town_single($sp_id);

		$data['add_zone'] = $this->adminmodel->all_zones();		
		$data['add_state'] = $this->adminmodel->all_states();		
		$data['add_city'] = $this->adminmodel->all_city();		
		$data['add_citytown'] = $this->adminmodel->all_town();
		$data['message_count'] = $this->adminmodel->count_received_message($emp_id);
		$data['no_reply_day'] = $this->adminmodel->no_reply_day($emp_id);
		
		$data['open_comp'] = $this->adminmodel->view_customer_complaints_open_count();
		$this->load->view('includes/sidebar-crm', $data);
		$this->load->view('crm/edit_service_provider');
	}

	public function inactive_service_provider($sp_id)
	{
		if ($this->adminmodel->inactive_service_provider($sp_id)) {
			$this->session->set_flashdata('message' , 'Action successfully');
			return redirect('crm/view_service_provider');
		}
		else
		{
			$this->session->set_flashdata('error' , 'An error occured');
			return redirect('crm/view_service_provider');
		}
	}

	public function activate_service_provider($sp_id)
	{
		if ($this->adminmodel->activate_service_provider($sp_id)) {
			$this->session->set_flashdata('message' , 'Action successfully');
			return redirect('crm/view_service_provider');
		}
		else
		{
			$this->session->set_flashdata('error' , 'An error occured');
			return redirect('crm/view_service_provider');
		}
	}

	public function fetch_city_ajax()
	{
		if($this->input->post('state_id'))
		{
			echo $this->adminmodel->fetch_city_ajax($this->input->post('state_id'));
		}
	}

	public function fetch_town_ajax()
	{
		if($this->input->post('state_id'))
		{
			echo $this->adminmodel->fetch_town_ajax($this->input->post('state_id'));
		}
	}

	public function fetch_sp_ajax()
	{
		if($this->input->post('state_id'))
		{
			echo $this->adminmodel->fetch_sp_ajax($this->input->post('state_id'));
		}
	}

	public function month_service()
	{	
		$this->load->helper('date');
		$emp_id = $this->session->userdata('emp_id');
		$date = date("Y-m-d");
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		$data['data'] = $this->adminmodel->view_customers();


		$data['state'] = $this->adminmodel->all_states();
		$data['city'] = $this->adminmodel->all_city();
		$data['town'] = $this->adminmodel->all_town();
		$data['zone'] = $this->adminmodel->all_zones();


		$data['dataamc'] = $this->adminmodel->view_all_amc();

		$this->load->view('includes/sidebar-crm', $data);
		$this->load->view('crm/four_month_service', $data);
	}	

	public function month_service_data($offset = 0, $limit = 10)
	{
		$this->load->helper('date');
		$emp_id = $this->session->userdata('emp_id');
		$session = $this->adminmodel->view_financial_year();
		
		/*$com = $this->adminmodel->view_customer_complaints_open();*/
		$start = $this->input->post('start');

		$d = $this->db->select('* ')
				 ->from('customer')
				 ->join('barcode', 'barcode.bar_barcode = customer.cus_pro_barcode', 'left')	
				 ->join('product', 'barcode.bar_pro_id = product.pro_id', 'left')
				 ->join('city' , 'city.city_id = customer.cus_district', 'left')
				 ->join('state' , 'state.state_id = customer.cus_state', 'left')
				 ->join('town' , 'town.town_id = customer.cus_town', 'left')
				 ->join('zone' , 'zone.zone_id = customer.cus_zone', 'left')
				 ->join('category', 'product.pro_cat = category.cat_id', 'left')
				 ->join('amc', 'amc.amc_cus_id = customer.cus_id', 'left')			 
				 ->limit($limit, $offset)
				 ->get();

		$data['cus_gri'] = $d->result();

		$this->load->view('crm/data/month_service_data', $data);
		
	
		
	}

	/*public function eight_month_service()
	{	
		$this->load->helper('date');
		$emp_id = $this->session->userdata('emp_id');
		$date = date("Y-m-d");
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		
		$data['data'] = $this->adminmodel->view_customers();	
		$data['state'] = $this->adminmodel->all_states();
		$data['city'] = $this->adminmodel->all_city();
		$data['town'] = $this->adminmodel->all_town();
		$data['zone'] = $this->adminmodel->all_zones();


		$data['dataamc'] = $this->adminmodel->view_all_amc();

		$this->load->view('includes/sidebar-crm', $data);
		$this->load->view('crm/eight_month_service', $data);
	}*/

	public function four_month_service()
	{	
		$emp_id = $this->session->userdata('emp_id');
		$date = date("Y-m-d");
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		$data['data'] = $this->adminmodel->view_customers();
		$data['dataamc'] = $this->adminmodel->view_all_amc();

		$this->load->view('includes/sidebar-crm', $data);
		$this->load->view('crm/four_month_service', $data);
	}	

	public function eight_month_service()
	{	
		$emp_id = $this->session->userdata('emp_id');
		$date = date("Y-m-d");
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		$data['data'] = $this->adminmodel->view_customers();
		$data['dataamc'] = $this->adminmodel->view_all_amc();

		$this->load->view('includes/sidebar-crm', $data);
		$this->load->view('crm/eight_month_service', $data);
	}

	public function add_amc()
	{	
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		
		$data['service_provider'] = $this->adminmodel->view_all_service_pro_active();
		$data['distri'] = $this->adminmodel->view_dealer_all_active();
		
		
		$data['customer'] = $this->adminmodel->view_customers();
		$data['amc_items'] = $this->adminmodel->view_amc_item_type();

		$data['ap'] = $this->adminmodel->view_amc_plan();
 		$this->load->view('includes/sidebar-crm', $data);
		$this->load->view('crm/add_amc');
	}

	public function view_amc()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		$data['service'] = $this->adminmodel->view_all_service_pro_active();

		$data['amc'] = $this->adminmodel->view_all_amc();
		$data['amc_items'] = $this->adminmodel->view_amc_item_type();

		$data['ap'] = $this->adminmodel->view_amc_plan();

		$this->load->view('includes/sidebar-crm', $data);
		$this->load->view('crm/view_amc');
	}


	public function add_customer()
	{	
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		
		$data['service_provider'] = $this->adminmodel->view_all_service_pro_active();
		$data['distri'] = $this->adminmodel->view_dealer_all_active();
		
		$data['get_barcodes'] = $this->adminmodel->view_all_barcodes_limit();
		
		$data['state'] = $this->adminmodel->all_states();
		$data['city'] = $this->adminmodel->all_city();
		$data['town'] = $this->adminmodel->all_town();
		$data['zone'] = $this->adminmodel->all_zones();

 		$this->load->view('includes/sidebar-crm', $data);
		$this->load->view('crm/add_customer');
	}

	public function select_barcode_range()
	{	
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		$range = $this->input->post('barcode_range');

		if ($range) {
			$this->adminmodel->update_barcode_range($range);
		}

		

		$data['barcode_range'] = $this->adminmodel->view_barcode_range();
		

 		$this->load->view('includes/sidebar-crm', $data);
		$this->load->view('crm/barcode_range');
	}

	public function add_customer1()
	{	
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		
		$data['service_provider'] = $this->adminmodel->view_all_service_pro_active();
		$data['distri'] = $this->adminmodel->view_dealer_all_active();
		
		
		$data['state'] = $this->adminmodel->all_states();
		$data['city'] = $this->adminmodel->all_city();
		$data['town'] = $this->adminmodel->all_town();
		$data['zone'] = $this->adminmodel->all_zones();

 		$this->load->view('includes/sidebar-crm', $data);
		$this->load->view('crm/add_customer');
	}


	public function view_customers()
	{	
		$emp_id = $this->session->userdata('emp_id');
		$date = date("Y-m-d");
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		$data['data'] = $this->adminmodel->view_customers_without_convert();	
		$data['state'] = $this->adminmodel->all_states();
		$data['city'] = $this->adminmodel->all_city();
		$data['town'] = $this->adminmodel->all_town();
		$data['zone'] = $this->adminmodel->all_zones();

		$data['get_barcodes'] = $this->adminmodel->view_all_barcodes_limit();

		$this->load->view('includes/sidebar-crm', $data);
		$this->load->view('crm/view_customer', $data);
	}

	public function view_customers_convert()
	{	
		$emp_id = $this->session->userdata('emp_id');
		$date = date("Y-m-d");
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		$data['data'] = $this->adminmodel->view_customers_with_convert();	
		$data['state'] = $this->adminmodel->all_states();
		$data['city'] = $this->adminmodel->all_city();
		$data['town'] = $this->adminmodel->all_town();
		$data['zone'] = $this->adminmodel->all_zones();

		$data['get_barcodes'] = $this->adminmodel->view_all_barcodes_limit();

		$this->load->view('includes/sidebar-crm', $data);
		$this->load->view('crm/view_customer_convert', $data);
	}

	public function view_single_customer_complaints($cus_id)
	{	
		$emp_id = $this->session->userdata('emp_id');
		$date = date("Y-m-d");
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		$data['data'] = $this->adminmodel->view_customer_complaint_of_customer($cus_id);	
		$data['cus'] = $this->adminmodel->view_single_customer($cus_id);


		$this->load->view('includes/sidebar-crm', $data);
		$this->load->view('crm/view_single_customer_complaint', $data);
	}

	public function edit_customer($cus_id)
	{	
		$emp_id = $this->session->userdata('emp_id');
		$date = date("Y-m-d");
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);


		$data['cus'] = $this->adminmodel->view_single_customer($cus_id);
		$data['service_provider'] = $this->adminmodel->view_all_service_pro_active();
		$data['distri'] = $this->adminmodel->view_dealer_all_active();
		
		
		$data['data'] = $this->adminmodel->view_customers();	
		$data['state'] = $this->adminmodel->all_states();
		$data['city'] = $this->adminmodel->all_city();
		$data['town'] = $this->adminmodel->all_town();
		$data['zone'] = $this->adminmodel->all_zones();

		$this->load->view('includes/sidebar-crm', $data);
		$this->load->view('crm/edit_customer');
	}

	public function view_customer($cus_id)
	{	
		$emp_id = $this->session->userdata('emp_id');
		$date = date("Y-m-d");
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);


		$data['cus'] = $this->adminmodel->view_single_customer($cus_id);
		$data['get_barcodes'] = $this->adminmodel->view_all_barcodes_limit();
		
		$data['data'] = $this->adminmodel->view_customers();	
		$data['state'] = $this->adminmodel->all_states();
		$data['city'] = $this->adminmodel->all_city();
		$data['town'] = $this->adminmodel->all_town();
		$data['zone'] = $this->adminmodel->all_zones();

		$this->load->view('includes/sidebar-crm', $data);
		$this->load->view('crm/view_customer_single');
	}

	public function search_customer()
	{	
		$emp_id = $this->session->userdata('emp_id');
		$date = date("Y-m-d");
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);


		$zone = $this->input->post('zone');
		$state = $this->input->post('state');
		$city = $this->input->post('city');
		$town = $this->input->post('town');
		
		$data['data'] = $this->adminmodel->search_customer($zone, $state, $city, $town);	
		
		
		$data['state'] = $this->adminmodel->all_states();
		$data['city'] = $this->adminmodel->all_city();
		$data['town'] = $this->adminmodel->all_town();
		$data['zone'] = $this->adminmodel->all_zones();

		$data['open_comp'] = $this->adminmodel->view_customer_complaints_open_count();
		$this->load->view('includes/sidebar-crm', $data);
		$this->load->view('crm/view_customer', $data);
	}

	public function search_customer_by_barcode()
	{	
		$emp_id = $this->session->userdata('emp_id');
		$date = date("Y-m-d");
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		

		$query = $this->input->post('query');
		
		$data['data'] = $this->adminmodel->search_customer_by_barcode($query);	
		
		
		$data['state'] = $this->adminmodel->all_states();
		$data['city'] = $this->adminmodel->all_city();
		$data['town'] = $this->adminmodel->all_town();
		$data['zone'] = $this->adminmodel->all_zones();

		$data['open_comp'] = $this->adminmodel->view_customer_complaints_open_count();
		$this->load->view('includes/sidebar-crm', $data);
		$this->load->view('crm/view_customer', $data);
	}


	public function add_complaint($cus_id)
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		
		$data['cus_id'] = $cus_id;
		$data['cus'] = $this->adminmodel->view_single_customer($cus_id);
		$data['service_provider'] = $this->adminmodel->view_all_service_pro_active();
		$data['cct'] = $this->adminmodel->view_customer_complaint_type();

		$this->load->view('includes/sidebar-crm', $data);
		$this->load->view('crm/add_customer_complaint');
	}

	public function add_complaint_details()
	{
		$emp_id = $this->session->userdata('emp_id');
		$this->load->library('form_validation');
		$this->form_validation->set_rules('grievance' , 'Complaint' , 'required');

		$cus_id = $this->input->post('cus_id');
		$comp = $this->input->post('comp');
		$grievance = $this->input->post('grievance');
		$service_provider = $this->input->post('service_provider');

		$cus = $this->adminmodel->view_single_customer($cus_id);
		$cus_barcode = $cus->cus_pro_barcode;

		$complaint = $comp.'-'.$grievance;

		$complaint_date = $this->input->post('comp_date');

		if($this->form_validation->run() == TRUE)
		{	
			if($this->adminmodel->add_customer_complaint($cus_id ,$complaint, $service_provider, $emp_id, $complaint_date, $cus_barcode))
			{

				$this->session->set_flashdata('message' , 'Data Added Successfully');
				redirect('crm2/view_customer_complaints');	
			}
			else
			{
				$this->session->set_flashdata('error', 'Error in adding data');
				redirect('crm2/view_customer_complaints');
			}
		}
	}


	public function add_complaint_service_provider($cus_gri_id)
	{
		$emp_id = $this->session->userdata('emp_id');
		$this->load->library('form_validation');
		$this->form_validation->set_rules('service_provider' , 'Complaint' , 'required');

		$service_provider = $this->input->post('service_provider');

		
		if($this->form_validation->run() == TRUE)
		{	
			if($this->adminmodel->edit_customer_complaint($cus_gri_id , $service_provider))
			{
				$this->adminmodel->add_complaint_service_provider($cus_gri_id, $service_provider);
				$this->session->set_flashdata('message' , 'Data Added Successfully');
				redirect('crm2/customer_complaints_assign_service_provider');	
			}
			else
			{
				$this->session->set_flashdata('error', 'Error in adding data');
				redirect('crm2/customer_complaints_assign_service_provider');
			}
		}
	}

	public function add_zone()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		$data['state'] = $this->adminmodel->all_states();
		$data['state1'] = $this->adminmodel->all_states();
		
		$this->load->view('includes/sidebar-crm', $data);
		$this->load->view('crm/add_zone', $data);
	}

	public function search_complaint()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$session = $this->adminmodel->view_financial_year();
		
		$query = $this->input->post('query');

		$d = $this->db->select('* ')
				 ->from('cus_grievance')
				 ->join('customer', 'customer.cus_id = cus_grievance.cus_gri_cus_id','left')
				 ->join('lead_source', 'cus_grievance.cus_gri_source = lead_source.ls_id', 'left')
				 ->join('barcode', 'barcode.bar_barcode = customer.cus_pro_barcode', 'left')	
				 ->join('product', 'barcode.bar_pro_id = product.pro_id', 'left')
				 ->join('category', 'product.pro_cat = category.cat_id', 'left')
				 ->join('service_provider' , 'cus_grievance.cus_gri_service_pro = service_provider.sp_id', 'left')	
				 ->order_by('cus_gri_id', 'desc')			
				 ->where('cus_gri_date >=', $session->fy_start_date)
				 ->where('cus_gri_date <=', $session->fy_end_date)	 
				 ->group_start()
				 		->like('cus_gri_id' , $query)
				 		->or_like('cus_name' , $query)
				 		->or_like('cus_phone' , $query)
				 		->or_like('cus_phone' , $query)
				 ->group_end() 
				 ->limit(40)
				 ->get();

		$dd = $d->result();
		$data['complaints'] = $dd;
		$this->load->view('includes/sidebar-crm', $data);
		$this->load->view('crm/search_result');
		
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

 		$this->load->view('includes/sidebar-crm', $data);
		$this->load->view('account/add_lead');
	}


	public function view_my_customer()
	{	
		$emp_id = $this->session->userdata('emp_id');
		$date = date("Y-m-d");
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		$data['leads'] = $this->adminmodel->view_leads($emp_id);

		$this->load->view('includes/sidebar-crm', $data);
		$this->load->view('account/view_my_leads', $data);
	}


	public function add_lead_source()
	{	
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

 		$this->load->view('includes/sidebar-crm', $data);
		$this->load->view('account/add_lead_source');
	}


	public function update_service_status()
	{
		$this->db->set('cus_gri_status_service', '0');
		$data = $this->db->where('cus_gri_id >', '4198')->where('cus_gri_id <', '4226')->update('cus_grievance');
	}


	public function history_barcode_product()
	{
		$barcode = $this->input->post('barcode');

		$data['barcode'] = '0';
		
		$this->load->library('ciqrcode'); //meload library barcode
		$this->load->helper('url'); //meload helper url untuk aktifkan base urlnya

		$this->load->view('includes/sidebar-crm', $data);
		$this->load->view('crm/history_product_barcode');
	}

	public function search_history_barcode_product()
	{
		$bar = $this->input->post('barcode');

		$data['barcode'] =  $this->adminmodel->search_barcode_exact($bar);
		$data['transport'] = $this->adminmodel->view_single_bill_item($bar);
		$data['customer'] = $this->adminmodel->view_customers_by_barcode($bar);

		$trans = $this->adminmodel->view_single_bill_item($bar);
		
		if ($trans) {
			$trans_id = $trans->bi_bill_id;

			$d = $this->db->select('*')
							->from('transport')
							->join('emp', 'emp.emp_id = transport.t_source', 'left')
							->where('trans_id', $trans_id)
							->get();
			
			$data['source'] = $d->row();
		} else {
			
			$data['source'] = NULL;
		}
		
		$this->load->library('ciqrcode'); //meload library barcode
		$this->load->helper('url'); //meload helper url untuk aktifkan base urlnya

		$this->load->view('includes/sidebar-crm', $data);
		$this->load->view('crm/history_product_barcode');
	}


	public function history_barcode_spare()
	{
		$barcode = $this->input->post('barcode');

		$data['barcode'] = '0';
		
		$this->load->library('ciqrcode'); //meload library barcode
		$this->load->helper('url'); //meload helper url untuk aktifkan base urlnya

		$this->load->view('includes/sidebar-crm', $data);
		$this->load->view('crm/history_spare_barcode');
	}

	public function search_history_barcode_spare()
	{
		$bar = $this->input->post('barcode');

		$data['barcode'] =  $this->adminmodel->search_barcode_exact_spare($bar);
		$data['transport'] = $this->adminmodel->view_single_bill_item_spare($bar);
		$data['customer'] = $this->adminmodel->view_customers_by_barcode_spare($bar);

		$trans = $this->adminmodel->view_single_bill_item_spare($bar);
		if ($trans) {
			$trans_id = $trans->bis_bill_id;

			$d = $this->db->select('*')
							->from('transport')
							->join('emp', 'emp.emp_id = transport.t_source', 'left')
							->where('trans_id', $trans_id)
							->get();
			
			$data['source'] = $d->row();
		} else {
			
			$data['source'] = NULL;
		}
		
		$this->load->library('ciqrcode'); //meload library barcode
		$this->load->helper('url'); //meload helper url untuk aktifkan base urlnya

		$this->load->view('includes/sidebar-crm', $data);
		$this->load->view('crm/history_spare_barcode');
	}


	public function complaint_amount()
	{
		$bar = $this->input->post('barcode');
		$session = $this->adminmodel->view_financial_year();
		$data['session'] = $this->adminmodel->view_financial_year();
		$data['service_provider'] = $this->adminmodel->view_all_service_pro();

		$service_provider = $this->input->post('service_provider');
		$sdate = $this->input->post('sdate');
		$edate = $this->input->post('edate');
		$datetype = $this->input->post('datetype');

		if ($service_provider) {

			if ($service_provider == 'all') {
				$data['cus_gri'] =  $this->adminmodel->view_cus_gri_session($datetype, $sdate, $edate);
			} else {
				$data['cus_gri'] =  $this->adminmodel->view_cus_gri_session_of_service_provider($datetype, $service_provider, $sdate, $edate);
			}
			
		} else {
			$data['cus_gri'] =  array();
		}
		

		$this->load->view('includes/sidebar-crm', $data);
		$this->load->view('crm/view_complaint_amount');
	}

	public function view_service_provider_complaints()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		$data['service_provider'] = $this->adminmodel->view_all_service_pro();
		
		$data['open_comp'] = $this->adminmodel->view_customer_complaints_open_count();
		$this->load->view('includes/sidebar-crm', $data);
		$this->load->view('crm/view_service_provider_complaints');
	}



	/*public function view_service_provider_complaints()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		$data['service_provider'] = $this->adminmodel->view_all_service_pro();
		
		$data['open_comp'] = $this->adminmodel->view_customer_complaints_open_count();
		$this->load->view('includes/sidebar-crm', $data);
		$this->load->view('crm/view_service_provider_complaints');
	}*/





	public function view_complaint_between_dates_of_service_provider()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		$data['service_provider'] = $this->adminmodel->view_all_service_pro();

		$sdate = $this->input->post('sdate');
		$edate = $this->input->post('edate');
		$sp = $this->input->post('service_pro');

		$d = $this->db->select('* ')
				 ->from('cus_grievance')
				 ->join('customer', 'customer.cus_id = cus_grievance.cus_gri_cus_id','left')
				 /*->join('lead_source', 'cus_grievance.cus_gri_source = lead_source.ls_id', 'left')
				 ->join('barcode', 'barcode.bar_barcode = customer.cus_pro_barcode', 'left')	
				 ->join('product', 'barcode.bar_pro_id = product.pro_id', 'left')
				 ->join('category', 'product.pro_cat = category.cat_id', 'left')*/
				 ->join('service_provider' , 'cus_grievance.cus_gri_service_pro = service_provider.sp_id', 'left')	
				 ->order_by('cus_gri_id', 'desc')			
				 ->where('cus_gri_date >=', $sdate)
				 ->where('cus_gri_date <=', $edate)	 
				 ->where('cus_gri_service_pro', $sp)	 
				 ->get();

		$dd = $d->result();
		$data['complaints'] = $dd;
		
		$this->load->view('includes/sidebar-crm', $data);
		$this->load->view('crm/service_provider_complaints');
	}


	public function view_complaints_btw_dates()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$data['complaints'] = NULL;

		$this->load->view('includes/sidebar-crm', $data);
		$this->load->view('crm/view_complaint_btw_dates');
	}

	public function view_complaints_btw_dates_data()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		$sdate = $this->input->post('sdate');
		$edate = $this->input->post('edate');
		$datetype = $this->input->post('datetype');

		$d = $this->db->select('*')
			    ->from('cus_grievance')
			    ->join('customer', 'customer.cus_id = cus_grievance.cus_gri_cus_id', 'left')
			    ->join('lead_source', 'cus_grievance.cus_gri_source = lead_source.ls_id', 'left')
			    ->join('barcode', 'barcode.bar_barcode = customer.cus_pro_barcode', 'left')
			    ->join('product', 'barcode.bar_pro_id = product.pro_id', 'left')
			    ->join('category', 'product.pro_cat = category.cat_id', 'left')
			    ->join('service_provider', 'cus_grievance.cus_gri_service_pro = service_provider.sp_id', 'left')
			    ->order_by('cus_gri_id', 'desc');

			// Apply date condition separately
			if ($datetype == '1') {
			    $this->db->where('cus_gri_date >=', $sdate);
			    $this->db->where('cus_gri_date <=', $edate);
			} else {
			    $this->db->where('cus_gri_close_date >=', $sdate);
			    $this->db->where('cus_gri_close_date <=', $edate);
			}

			// Execute query
			$d = $this->db->get();
			$dd = $d->result();

		$data['complaints'] = $dd;

		$this->load->view('includes/sidebar-crm', $data);
		$this->load->view('crm/view_complaint_btw_dates');
	}

	
	public function add_sp_claims_advance()
	{
		$data['ser_pro'] = $this->adminmodel->view_all_service_pro();
		$this->load->view('includes/sidebar-crm', $data);
        $this->load->view('crm/add_sp_claims_advance', $data);
	}


	public function view_claims()
	{

		$this->load->library('form_validation');
		$this->form_validation->set_rules('service_provider' , 'Employee ID' , 'required');

		$sp_id = $this->input->post('service_provider');
		

		$data['ser_pro'] = $this->adminmodel->view_all_service_pro();
		if($this->form_validation->run() == TRUE)
		{	
			//$data['claims'] = $this->adminmodel->view_claim_of_service_provider($sp_id);
			redirect ('crm/view_claims_of_sp/'.$sp_id);
		}
		else
		{
			$data['claims'] = array();
			$this->load->view('includes/sidebar-crm', $data);
        	$this->load->view('crm/view_claims', $data);
		}
	}

	public function view_claims_of_sp($sp_id)
	{
		$data['ser_pro'] = $this->adminmodel->view_all_service_pro();

		if($sp_id)
		{	
			$data['claims'] = $this->adminmodel->view_claim_of_service_provider_not_settled($sp_id);
			$this->load->view('includes/sidebar-crm', $data);
        	$this->load->view('crm/view_claims', $data);
		}
		else
		{
			$data['claims'] = array();
			$this->load->view('includes/sidebar-crm', $data);
        	$this->load->view('crm/view_claims', $data);
		}
	}

	public function view_claims_all_new()
	{

		$sp_id = $this->input->post('service_provider');
		

		$data['ser_pro'] = $this->adminmodel->view_all_service_pro();
		$data['claims'] = $this->adminmodel->view_all_claims_not_settled();

		$this->load->view('includes/sidebar-crm', $data);
        $this->load->view('crm/view_claims', $data);

	}





	public function view_claims_settled()
	{

		$this->load->library('form_validation');
		$this->form_validation->set_rules('service_provider' , 'Employee ID' , 'required');

		$sp_id = $this->input->post('service_provider');
		

		$data['ser_pro'] = $this->adminmodel->view_all_service_pro();
		if($this->form_validation->run() == TRUE)
		{	
			//$data['claims'] = $this->adminmodel->view_claim_of_service_provider($sp_id);
			redirect ('crm/view_claims_of_sp_settled/'.$sp_id);
		}
		else
		{
			$data['claims'] = array();
			$this->load->view('includes/sidebar-crm', $data);
        	$this->load->view('crm/view_claims_settled', $data);
		}
	}

	public function view_claims_of_sp_settled($sp_id)
	{
		$data['ser_pro'] = $this->adminmodel->view_all_service_pro();

		if($sp_id)
		{	
			$data['claims'] = $this->adminmodel->view_claim_of_service_provider_settled($sp_id);
			$this->load->view('includes/sidebar-crm', $data);
        	$this->load->view('crm/view_claims_settled', $data);
		}
		else
		{
			$data['claims'] = array();
			$this->load->view('includes/sidebar-crm', $data);
        	$this->load->view('crm/view_claims_settled', $data);
		}

	}


	public function view_claims_settled_all()
	{

		$this->load->library('form_validation');
		$this->form_validation->set_rules('service_provider' , 'Employee ID' , 'required');

		$sp_id = $this->input->post('service_provider');
		

		$data['ser_pro'] = $this->adminmodel->view_all_service_pro();
		
		$data['claims'] = $this->adminmodel->view_all_claims_settled();
		$this->load->view('includes/sidebar-crm', $data);
        $this->load->view('crm/view_claims_settled', $data);
	}








	public function view_claims_log()
	{

		$this->load->library('form_validation');
		$this->form_validation->set_rules('service_provider' , 'Employee ID' , 'required');

		$sp_id = $this->input->post('service_provider');
		

		$data['ser_pro'] = $this->adminmodel->view_all_service_pro();
		if($this->form_validation->run() == TRUE)
		{	
			//$data['claims'] = $this->adminmodel->view_claim_of_service_provider($sp_id);
			redirect ('crm/view_claims_log_of_service_provider_settled/'.$sp_id);
		}
		else
		{
			$data['claims'] = array();
			$this->load->view('includes/sidebar-crm', $data);
        	$this->load->view('crm/view_claims_log', $data);
		}
	}

	public function view_claims_log_of_service_provider_settled($sp_id)
	{
		$data['ser_pro'] = $this->adminmodel->view_all_service_pro();

		if($sp_id)
		{	
			$data['settle_sum'] = $this->adminmodel->view_claim_of_service_provider_settled_sum($sp_id);
			$data['settle_sum_by_account'] = $this->adminmodel->view_claim_of_service_provider_settled_sum_by_account($sp_id);
			$data['advance_sum'] = $this->adminmodel->view_claim_of_service_provider_advance_sum($sp_id);
			$data['claims'] = $this->adminmodel->view_claim_of_service_provider_settled_and_advance($sp_id);
			$this->load->view('includes/sidebar-crm', $data);
        	$this->load->view('crm/view_claims_log', $data);
		}
		else
		{
			$data['settle_sum'] = '0';
			$data['advance_sum'] = '0';
			$data['claims'] = array();
			$this->load->view('includes/sidebar-crm', $data);
        	$this->load->view('crm/view_claims_log', $data);
		}

	}


	public function add_coupon()
	{

		$this->load->library('form_validation');
		$this->form_validation->set_rules('service_provider' , 'Employee ID' , 'required');
		
		$data['ser_pro'] = $this->adminmodel->view_all_service_pro();

		$this->load->view('includes/sidebar-crm', $data);
        $this->load->view('crm/add_coupon', $data);
	}

	public function view_coupon()
	{

		$this->load->library('form_validation');
		$this->form_validation->set_rules('service_provider' , 'Employee ID' , 'required');
		
		$data['coupon'] = $this->adminmodel->view_coupon();

		$this->load->view('includes/sidebar-crm', $data);
        $this->load->view('crm/view_coupon', $data);
	}


	public function water_purifier_services()
	{	
		$emp_id = $this->session->userdata('emp_id');
		$date = date("Y-m-d");
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		$data['data'] = $this->adminmodel->view_customer_complaint_last_water_purifier();

   		$data['data'] = $this->adminmodel->getFilteredCustomers();
	
		
		$this->load->view('includes/sidebar-crm', $data);
		
		$this->load->view('crm/water_purifier_service', $data);
	}

	public function water_conditioner_services()
	{
		$emp_id = $this->session->userdata('emp_id');
		$date = date("Y-m-d");
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		$data['data'] = $this->adminmodel->get_filtered_customers_conditioner();	
		
		$this->load->view('includes/sidebar-crm', $data);
		
		$this->load->view('crm/water_conditioner_service', $data);
	}

}

