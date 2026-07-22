<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Crm2 extends CI_Controller {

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
		$data['amc_count'] = $this->adminmodel->view_all_amc_count();
		$session = $this->adminmodel->view_financial_year();
		$data['session'] = $this->adminmodel->view_financial_year();

		$d = $this->db->select('* ')
				 ->from('cus_grievance')
				 ->where('cus_gri_status' , '0')
				 //->where('cus_gri_status_service' , '0')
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

		$data['amc'] = $this->adminmodel->view_all_amc_limit(40);
		
		$this->load->view('includes/sidebar-crm', $data);
		$this->load->view('crm/dashboard');
	}


	public function customer_complaints_assign_service_provider()
	{
		$this->load->helper('date');
		$emp_id = $this->session->userdata('emp_id');

		$session = $this->adminmodel->view_financial_year();
		$data['service_provider'] = $this->adminmodel->view_all_service_pro_active();

		$d = $this->db->select('* ')
				 ->from('cus_grievance')
				 ->where('cus_gri_service_pro' , NULL)
				 ->where('cus_gri_cancel' , '1')
				 ->join('customer', 'customer.cus_id = cus_grievance.cus_gri_cus_id','left')
				 ->join('barcode', 'barcode.bar_barcode = customer.cus_pro_barcode', 'left')
				 ->join('product', 'barcode.bar_pro_id = product.pro_id', 'left')
				 ->join('service_provider' , 'cus_grievance.cus_gri_service_pro = service_provider.sp_id', 'left')	
				 ->order_by('cus_gri_id', 'desc')			
				 ->where('cus_gri_date >=', $session->fy_start_date)
				 ->where('cus_gri_date <=', $session->fy_end_date)	 
				 ->get();

		$data['cus_gri'] = $d->result();
		
		$this->load->view('includes/sidebar-crm');
		$this->load->view('crm/complaint/customer_complaints_assign_service_provider', $data);
	}
	

	public function view_customer_complaints()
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
				 ->where('cus_gri_service_pro !=' , NULL)
				 ->join('customer', 'customer.cus_id = cus_grievance.cus_gri_cus_id','left')
				 ->join('service_provider' , 'cus_grievance.cus_gri_service_pro = service_provider.sp_id', 'left')	
				 ->join('emp' , 'emp.emp_id = customer.cus_crm_id', 'left')
				 	
				 ->join('barcode', 'barcode.bar_barcode = customer.cus_pro_barcode', 'left')
				 ->join('product', 'barcode.bar_pro_id = product.pro_id', 'left')	
				 ->order_by('cus_gri_id', 'desc')			
				 ->where('cus_gri_date >=', $session->fy_start_date)
				 ->where('cus_gri_date <=', $session->fy_end_date)	 
				 /*->limit($limit, $offset)	*/ 
				 ->get();

		$data['cus_gri'] = $d->result();
		
		$this->load->view('includes/sidebar-crm', $data);
		$this->load->view('crm/complaint/view_customer_complaint', $data);
	}


	public function view_customer_complaints_open_postponed()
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
				 ->where('cus_gri_service_pro !=' , NULL)
				 ->where('cus_gri_postpone', '1')
				 ->join('customer', 'customer.cus_id = cus_grievance.cus_gri_cus_id','left')
				 ->join('service_provider' , 'cus_grievance.cus_gri_service_pro = service_provider.sp_id', 'left')	
				 ->join('emp' , 'emp.emp_id = cus_grievance.cus_gri_source', 'left')
				 	
				 ->join('barcode', 'barcode.bar_barcode = customer.cus_pro_barcode', 'left')
				 ->join('product', 'barcode.bar_pro_id = product.pro_id', 'left')	
				 ->order_by('cus_gri_id', 'desc')			
				 ->where('cus_gri_date >=', $session->fy_start_date)
				 ->where('cus_gri_date <=', $session->fy_end_date)	 
				 /*->limit($limit, $offset)	*/ 
				 ->get();

		$data['cus_gri'] = $d->result();
		
		$this->load->view('includes/sidebar-crm', $data);
		$this->load->view('crm/complaint/view_customer_complaint_postponed', $data);
	}

	public function view_customer_complaints_postponed()
	{
		$this->load->helper('date');
		$emp_id = $this->session->userdata('emp_id');
		$session = $this->adminmodel->view_financial_year();
		
		/*$com = $this->adminmodel->view_customer_complaints_open();*/
		$start = $this->input->post('start');

		$d = $this->db->select('* ')
				 ->from('cus_grievance')
				 ->where('cus_gri_postpone', '1')
				 ->join('customer', 'customer.cus_id = cus_grievance.cus_gri_cus_id','left')
				 ->join('service_provider' , 'cus_grievance.cus_gri_service_pro = service_provider.sp_id', 'left')	
				 ->join('emp' , 'emp.emp_id = cus_grievance.cus_gri_source', 'left')
				 	
				 ->join('barcode', 'barcode.bar_barcode = customer.cus_pro_barcode', 'left')
				 ->join('product', 'barcode.bar_pro_id = product.pro_id', 'left')	
				 ->order_by('cus_gri_id', 'desc')			
				 ->where('cus_gri_date >=', $session->fy_start_date)
				 ->where('cus_gri_date <=', $session->fy_end_date)	 
				 ->get();

		$data['cus_gri'] = $d->result();
		
		$this->load->view('includes/sidebar-crm', $data);
		$this->load->view('crm/complaint/view_customer_complaint_postponed', $data);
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
		
		
		$this->load->view('includes/sidebar-crm');
		$this->load->view('crm/complaint/view_customer_complaints_closed');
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
				 ->order_by('cus_gri_id', 'desc')			
				 ->where('cus_gri_date >=', $session->fy_start_date)
				 ->where('cus_gri_date <=', $session->fy_end_date)	 
				 ->limit($limit, $offset)	 
				 ->get();

		$data['cus_gri'] = $d->result();

		$this->load->view('crm/complaint/view_customer_complaints_closed_data', $data);		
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
		
		$this->load->view('includes/sidebar-crm', $data);
		$this->load->view('crm/complaint/view_customer_complaints_closed_sp', $data);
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
				 ->join('service_provider' , 'cus_grievance.cus_gri_service_pro = service_provider.sp_id', 'left')	
				 ->order_by('cus_gri_id', 'desc')			
				 ->where('cus_gri_date >=', $session->fy_start_date)
				 ->where('cus_gri_date <=', $session->fy_end_date)	 
				 ->limit($limit, $offset)	
				 ->get();

		$data['cus_gri'] = $d->result();

		$this->load->view('crm/complaint/view_customer_complaints_closed_sp_data', $data);	
		
	}


	public function view_customer_complaints_cancelled()
	{
		$this->load->helper('date');
		$emp_id = $this->session->userdata('emp_id');
		
		$this->load->view('includes/sidebar-crm');
		$this->load->view('crm/complaint/view_customer_complaint_cancelled');
	}

	public function view_customer_complaints_cancelled_data($offset = 0, $limit = 10)
	{
		$this->load->helper('date');
		$emp_id = $this->session->userdata('emp_id');
		$session = $this->adminmodel->view_financial_year();
		
		/*$com = $this->adminmodel->view_customer_complaints_open();*/
		$start = $this->input->post('start');

		$d = $this->db->select('* ')
				 ->from('cus_grievance')
				 //->where('cus_gri_status' , '0')
				 //->where('cus_gri_status_service' , '0')
				 ->where('cus_gri_cancel' , '0')
				 ->join('customer', 'customer.cus_id = cus_grievance.cus_gri_cus_id','left')
				 ->join('service_provider' , 'cus_grievance.cus_gri_service_pro = service_provider.sp_id', 'left')	
				 ->order_by('cus_gri_id', 'desc')			
				 ->where('cus_gri_date >=', $session->fy_start_date)
				 ->where('cus_gri_date <=', $session->fy_end_date)	 
				 ->limit($limit, $offset)	 
				 ->get();

		$data['cus_gri'] = $d->result();

		$this->load->view('crm/complaint/view_customer_complaint_cancelled_data', $data);
	}

}

