<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Target extends CI_Controller {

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
		$first_day_this_year = date('Y-01-01'); // hard-coded '01' for first day
		$first_day_this_month = date('Y-m-01');
		$last_day_this_month  = date('Y-m-t');
		$now = date('Y-m-d');

		$data['adtype'] = $this->adminmodel->view_leads_all_by_lead_source();
		$data['complaint_amount'] = $this->adminmodel->amount_collected_against_complaint($first_day_this_year, $last_day_this_month); 
		$data['complaint_amount_month'] = $this->adminmodel->amount_collected_against_complaint($first_day_this_month, $last_day_this_month); 


		
		
		
		$this->load->view('includes/sidebar-target', $data);
		$this->load->view('admin/dashboardnew', $data);
	}

	public function view_target()
	{
		$this->load->model('adminmodel');
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$data['emp_all'] = $this->adminmodel->view_emp();
		
		
		$data['target'] = $this->adminmodel->view_targets(); 
		$this->load->view('includes/sidebar-target', $data);
		$this->load->view('admin/view_target', $data);
	}

	public function view_financial_year_target()
	{
		$this->load->model('adminmodel');
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$data['emp_all'] = $this->adminmodel->view_emp();
		
		$data['target'] = $this->adminmodel->view_targets(); 
		$this->load->view('includes/sidebar-target', $data);
		$this->load->view('admin/view_financial_year_target', $data);
	}

	public function view_financial_year_target_whole()
	{
		$this->load->model('adminmodel');
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$data['emp_all'] = $this->adminmodel->view_emp();
		
		$data['target'] = $this->adminmodel->view_targets(); 
		$this->load->view('includes/sidebar-target', $data);
		$this->load->view('admin/view_financial_year_target_whole', $data);
	}

	public function current_month_bills_total()
	{
		$this->load->model('adminmodel');
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$data['emp_all'] = $this->adminmodel->view_emp();
		
		$data['target'] = $this->adminmodel->view_targets(); 
		$this->load->view('includes/sidebar-target', $data);
		$this->load->view('admin/current_month_bills_total', $data);
	}


	public function current_month_bills_total_emp()
	{
		$this->load->model('adminmodel');
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$data['emp_all'] = $this->adminmodel->view_emp();
		
		$data['target'] = $this->adminmodel->view_targets(); 
		$this->load->view('includes/sidebar-target', $data);
		$this->load->view('admin/current_month_bills_total_emp', $data);
	}
}