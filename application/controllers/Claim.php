<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Claim extends CI_Controller {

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
		$this->load->helper('date');
		$emp_id = $this->session->userdata('emp_id');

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
				 ->join('service_provider' , 'cus_grievance.cus_gri_service_pro = service_provider.sp_id', 'left')	
				 ->order_by('cus_gri_id', 'desc')			
				 ->where('cus_gri_date >=', $session->fy_start_date)
				 ->where('cus_gri_date <=', $session->fy_end_date)	 
				 /*->limit($limit, $offset)	*/
				 ->get();

		$data['cus_gri'] = $d->result();
		
		$this->load->view('includes/sidebar-claim', $data);
		$this->load->view('claim/view_customer_complaints_closed_sp', $data);
	}

	public function view_customer_complaints_closed_sp()
	{
		$this->load->helper('date');
		$emp_id = $this->session->userdata('emp_id');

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
				 ->join('service_provider' , 'cus_grievance.cus_gri_service_pro = service_provider.sp_id', 'left')	
				 ->order_by('cus_gri_id', 'desc')			
				 ->where('cus_gri_date >=', $session->fy_start_date)
				 ->where('cus_gri_date <=', $session->fy_end_date)	 
				 /*->limit($limit, $offset)	*/
				 ->get();

		$data['cus_gri'] = $d->result();
		
		$this->load->view('includes/sidebar-claim', $data);
		$this->load->view('claim/view_customer_complaints_closed_sp', $data);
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
		$this->load->view('includes/sidebar-claim', $data);
		$this->load->view('claim/search_result');
		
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
		$this->load->view('claim/print_customer_complaint', $data);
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
			redirect ('claim/view_claims_of_sp/'.$sp_id);
		}
		else
		{
			$data['claims'] = array();
			$this->load->view('includes/sidebar-claim', $data);
        	$this->load->view('claim/view_claims', $data);
		}
	}

	public function view_claims_of_sp($sp_id)
	{
		$data['ser_pro'] = $this->adminmodel->view_all_service_pro();

		if($sp_id)
		{	
			$data['claims'] = $this->adminmodel->view_claim_of_service_provider_not_settled($sp_id);
			$this->load->view('includes/sidebar-claim', $data);
        	$this->load->view('claim/view_claims', $data);
		}
		else
		{
			$data['claims'] = array();
			$this->load->view('includes/sidebar-claim', $data);
        	$this->load->view('claim/view_claims', $data);
		}
	}

	public function view_claims_all_new()
	{

		$sp_id = $this->input->post('service_provider');
		

		$data['ser_pro'] = $this->adminmodel->view_all_service_pro();
		$data['claims'] = $this->adminmodel->view_all_claims_not_settled();

		$this->load->view('includes/sidebar-claim', $data);
        $this->load->view('claim/view_claims', $data);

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
			redirect ('claim/view_claims_of_sp_settled/'.$sp_id);
		}
		else
		{
			$data['claims'] = array();
			$this->load->view('includes/sidebar-claim', $data);
        	$this->load->view('claim/view_claims_settled', $data);
		}
	}

	public function view_claims_of_sp_settled($sp_id)
	{
		$data['ser_pro'] = $this->adminmodel->view_all_service_pro();

		if($sp_id)
		{	
			$data['claims'] = $this->adminmodel->view_claim_of_service_provider_settled($sp_id);
			$this->load->view('includes/sidebar-claim', $data);
        	$this->load->view('claim/view_claims_settled', $data);
		}
		else
		{
			$data['claims'] = array();
			$this->load->view('includes/sidebar-claim', $data);
        	$this->load->view('claim/view_claims_settled', $data);
		}

	}


	public function view_claims_settled_all()
	{

		$this->load->library('form_validation');
		$this->form_validation->set_rules('service_provider' , 'Employee ID' , 'required');

		$sp_id = $this->input->post('service_provider');
		

		$data['ser_pro'] = $this->adminmodel->view_all_service_pro();
		
		$data['claims'] = $this->adminmodel->view_all_claims_settled();
		$this->load->view('includes/sidebar-claim', $data);
        $this->load->view('claim/view_claims_settled', $data);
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
			redirect ('claim/view_claims_log_of_service_provider_settled/'.$sp_id);
		}
		else
		{
			$data['claims'] = array();
			$this->load->view('includes/sidebar-claim', $data);
        	$this->load->view('claim/view_claims_log', $data);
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
			$this->load->view('includes/sidebar-claim', $data);
        	$this->load->view('claim/view_claims_log', $data);
		}
		else
		{
			$data['settle_sum'] = '0';
			$data['advance_sum'] = '0';
			$data['claims'] = array();
			$this->load->view('includes/sidebar-claim', $data);
        	$this->load->view('claim/view_claims_log', $data);
		}

	}

	public function time_in_out_service_provider()
	{

		$this->load->library('form_validation');
		$this->form_validation->set_rules('service_provider' , 'Employee ID' , 'required');

		$sp_id = $this->input->post('service_provider');
		
		$sdate = $this->input->post('sdate');
		$edate = $this->input->post('edate');

		if ($sdate) {
			$start = new DateTime($sdate);
			$end   = new DateTime($edate);

			// Include last date
			$end->modify('+1 day');

			$interval = new DateInterval('P1D');
			$period   = new DatePeriod($start, $interval, $end);

			$data['period'] = $period;
		} else {
			$data['period'] = array();
		}
		

		$data['sp_id'] = $sp_id;
		$data['ser_pro'] = $this->adminmodel->view_all_service_pro();
		
		
		$this->load->view('includes/sidebar-claim', $data);
        $this->load->view('claim/time_in_out_service_provider', $data);
	}

	



}