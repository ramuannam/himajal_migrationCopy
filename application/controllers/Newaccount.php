<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Newaccount extends CI_Controller {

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
		/*$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		$d = $this->db->select_sum('ta_gst_amount')
						->select_sum('ta_cash_amount')
						->from('transport')
						->join('transport_amount', 'transport.trans_id = transport_amount.ta_trans_id', 'left')
						->order_by('trans_id', 'DESC')
						->where('t_date >=', $sdate)
						->where('t_date <=', $edate)
						->get();
		$data['transport'] = $d->result();
		
		$this->load->view('includes/sidebar-newaccount', $data);
		$this->load->view('newaccount/dashboard');*/
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$data['account'] = $this->adminmodel->view_payment_account();
		
		$this->load->view('includes/sidebar-newaccount', $data);
		$this->load->view('newaccount/view_payment_account');
	}

	public function view_payment_accounts()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$data['account'] = $this->adminmodel->view_payment_account();
		
		$this->load->view('includes/sidebar-newaccount', $data);
		$this->load->view('newaccount/view_payment_account');
	}

	public function add_payment_account()
	{
		$account = $this->input->post('account');

		if ($this->adminmodel->add_payment_account($account)) 
		{
			$this->session->set_flashdata('message' , 'Data Updated Successfully');
				if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
				}
		}
		else
		{
			$this->session->set_flashdata('message', 'Error in adding data');
			if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
				}
		}
	}

	public function view_payment_modes()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$data['modes'] = $this->adminmodel->view_payment_modes();
		
		$this->load->view('includes/sidebar-newaccount', $data);
		$this->load->view('newaccount/view_payment_modes');
	}

	public function add_payment_modes()
	{
		$modes = $this->input->post('modes');

		if ($this->adminmodel->add_payment_mode($modes)) 
		{
			$this->session->set_flashdata('message' , 'Data Updated Successfully');
				if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
				}
		}
		else
		{
			$this->session->set_flashdata('message', 'Error in adding data');
			if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
				}
		}
	}


	public function view_payments()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		$data['transport'] = array();

		$data['modes'] = $this->adminmodel->view_payment_modes();
		$data['account'] = $this->adminmodel->view_payment_account();
		
		$this->load->view('includes/sidebar-newaccount', $data);
		$this->load->view('newaccount/view_payments');
	}

	public function view_payments_of_transport_in_between()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$session = $this->adminmodel->view_financial_year();
		
		$s_trans_id = $this->input->post('trans_id_s');
		$e_trans_id = $this->input->post('trans_id_e');

		if ($e_trans_id >= $s_trans_id) 
		{
			$d = $this->db->select('*')
						->from('transport')
						->join('state', 'state.state_id = transport.t_state', 'left')
						->join('service_provider', 'service_provider.sp_id = transport.t_sp_id','left')
						->join('dealer', 'dealer.deal_id = transport.t_dis_id','left')
						->join('bill', 'bill.bill_trans_id = transport.trans_id', 'left')
						->join('dispatch_source', 'dispatch_source.ds_id = transport.t_source', 'left')
						->join('emp', 'emp.emp_id = transport.t_source', 'left')
						->join('transport_amount', 'transport.trans_id = transport_amount.ta_trans_id', 'left')
						->order_by('trans_id', 'DESC')
						->where('trans_id >=', $s_trans_id)
						->where('trans_id <=', $e_trans_id)
						//->limit('30')
						->get();
			$data['transport'] = $d->result();
		} else {
			
			$data['transport'] = array();
		}
		
		$data['modes'] = $this->adminmodel->view_payment_modes();
		$data['account'] = $this->adminmodel->view_payment_account();
		
		$this->load->view('includes/sidebar-newaccount', $data);
		$this->load->view('newaccount/view_payments');
	}


	public function view_payments_of_transport_single()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$session = $this->adminmodel->view_financial_year();
		
		$trans_id = $this->input->post('trans_id');
		
		$d = $this->db->select('*')
						->from('transport')
						->join('state', 'state.state_id = transport.t_state', 'left')
						->join('service_provider', 'service_provider.sp_id = transport.t_sp_id','left')
						->join('dealer', 'dealer.deal_id = transport.t_dis_id','left')
						->join('bill', 'bill.bill_trans_id = transport.trans_id', 'left')
						->join('dispatch_source', 'dispatch_source.ds_id = transport.t_source', 'left')
						->join('emp', 'emp.emp_id = transport.t_source', 'left')
						->join('transport_amount', 'transport.trans_id = transport_amount.ta_trans_id', 'left')
						->order_by('trans_id', 'DESC')
						->where('trans_id', $trans_id)
						->get();
		$data['transport'] = $d->result();
		
		$data['modes'] = $this->adminmodel->view_payment_modes();
		$data['account'] = $this->adminmodel->view_payment_account();
		
		$this->load->view('includes/sidebar-newaccount', $data);
		$this->load->view('newaccount/view_payments');
	}

	public function view_payments_of_transport_single_by_id($trans_id)
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$session = $this->adminmodel->view_financial_year();
		
		$d = $this->db->select('*')
						->from('transport')
						->join('state', 'state.state_id = transport.t_state', 'left')
						->join('service_provider', 'service_provider.sp_id = transport.t_sp_id','left')
						->join('dealer', 'dealer.deal_id = transport.t_dis_id','left')
						->join('bill', 'bill.bill_trans_id = transport.trans_id', 'left')
						->join('dispatch_source', 'dispatch_source.ds_id = transport.t_source', 'left')
						->join('emp', 'emp.emp_id = transport.t_source', 'left')
						->join('transport_amount', 'transport.trans_id = transport_amount.ta_trans_id', 'left')
						->order_by('trans_id', 'DESC')
						->where('trans_id', $trans_id)
						->get();
		$data['transport'] = $d->result();
		
		$data['modes'] = $this->adminmodel->view_payment_modes();
		$data['account'] = $this->adminmodel->view_payment_account();
		
		$this->load->view('includes/sidebar-newaccount', $data);
		$this->load->view('newaccount/view_payments');
	}

	public function view_payments_complaint()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		$data['complaints'] = array();

		$data['modes'] = $this->adminmodel->view_payment_modes();
		$data['account'] = $this->adminmodel->view_payment_account();
		
		$this->load->view('includes/sidebar-newaccount', $data);
		$this->load->view('newaccount/view_payments_complaint');
	}

	public function view_payments_of_complaints_in_between()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$session = $this->adminmodel->view_financial_year();
		
		$s_comp_id = $this->input->post('comp_id_s');
		$e_comp_id = $this->input->post('comp_id_e');

		if ($e_comp_id >= $s_comp_id) 
		{

			$d = $this->db->select('* ')
				 ->from('cus_grievance')
				 ->where('cus_gri_cancel' , '1')
				 ->join('customer', 'customer.cus_id = cus_grievance.cus_gri_cus_id','left')
				 ->join('coupon', ' coupon.coupon_name = cus_grievance.cus_gri_coupon', 'left')
				 ->join('service_provider' , 'cus_grievance.cus_gri_service_pro = service_provider.sp_id', 'left')	
				 ->order_by('cus_gri_id', 'desc')			
				 ->where('cus_gri_id >=', $s_comp_id)
				 ->where('cus_gri_id <=', $e_comp_id)	 
				 ->get();
			$data['complaints'] = $d->result();
		} else {
			
			$data['complaints'] = array();
		}
		
		$data['modes'] = $this->adminmodel->view_payment_modes();
		$data['account'] = $this->adminmodel->view_payment_account();
		
		$this->load->view('includes/sidebar-newaccount', $data);
		$this->load->view('newaccount/view_payments_complaint');
	}


	public function view_payments_of_complaint_single_by_id($cus_gri_id)
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$session = $this->adminmodel->view_financial_year();
		
		$d = $this->db->select('* ')
				 ->from('cus_grievance')
				 ->where('cus_gri_cancel' , '1')
				 ->join('customer', 'customer.cus_id = cus_grievance.cus_gri_cus_id','left')
				 ->join('coupon', ' coupon.coupon_name = cus_grievance.cus_gri_coupon', 'left')
				 ->join('service_provider' , 'cus_grievance.cus_gri_service_pro = service_provider.sp_id', 'left')	
				 ->order_by('cus_gri_id', 'desc')			 
				 ->where('cus_gri_id', $cus_gri_id)
				 ->get();
		$data['complaints'] = $d->result();
		
		$data['modes'] = $this->adminmodel->view_payment_modes();
		$data['account'] = $this->adminmodel->view_payment_account();
		
		$this->load->view('includes/sidebar-newaccount', $data);
		$this->load->view('newaccount/view_payments_complaint');
	}

	public function view_payments_of_complaint_single_by_id_data()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$session = $this->adminmodel->view_financial_year();

		$cus_gri_id = $this->input->post('comp_id');
		
		$d = $this->db->select('* ')
				 ->from('cus_grievance')
				 ->where('cus_gri_cancel' , '1')
				 ->join('customer', 'customer.cus_id = cus_grievance.cus_gri_cus_id','left')
				 ->join('coupon', ' coupon.coupon_name = cus_grievance.cus_gri_coupon', 'left')
				 ->join('service_provider' , 'cus_grievance.cus_gri_service_pro = service_provider.sp_id', 'left')	
				 ->order_by('cus_gri_id', 'desc')			 
				 ->where('cus_gri_id', $cus_gri_id)
				 ->get();
		$data['complaints'] = $d->result();
		
		$data['modes'] = $this->adminmodel->view_payment_modes();
		$data['account'] = $this->adminmodel->view_payment_account();
		
		$this->load->view('includes/sidebar-newaccount', $data);
		$this->load->view('newaccount/view_payments_complaint');
	}


	


	public function add_transport_amount_details($trans_id)
	{
		$this->load->library('form_validation');
		$this->form_validation->set_rules('date' , 'Amount' , 'required');

		$date = $this->input->post('date');
		$account = $this->input->post('account');
		$mode = $this->input->post('mode');
		$transaction = $this->input->post('transaction');
		$amount = $this->input->post('amount');

		$d = $this->db->select('*')
						->from('transport')
						->join('transport_amount', 'transport.trans_id = transport_amount.ta_trans_id', 'left')
						->where('trans_id', $trans_id)
						->get();
		$transport = $d->row();

		$bank = (int)$transport->ta_gst_amount  ;
        $gst = 18/100 * (int)$transport->ta_gst_amount ;   
		$cash = (int)$transport->ta_cash_amount  ;
		$added = $bank + $gst + $cash;

		$jama = $this->adminmodel->transport_amount_details_of_transport_sum($trans_id);

		$check =  (int)$jama->tad_amount + (int)$amount;

		if($check <= $added)
		{
			if ($this->adminmodel->add_transport_amount_details($trans_id, $date, $account, $mode, $transaction, $amount)) 
			{
				$this->session->set_flashdata('message' , 'Data Updated Successfully');
				return redirect('newaccount/view_payments_of_transport_single_by_id/'.$trans_id);
			}
			else
			{
				$this->session->set_flashdata('message', 'Error in adding data');
				return redirect('newaccount/view_payments_of_transport_single_by_id/'.$trans_id);
			}
		}
		else
		{
			$this->session->set_flashdata('message', 'Error in adding data');
			return redirect('newaccount/view_payments_of_transport_single_by_id/'.$trans_id);
		}
	}


	public function view_payments_account_wise()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$data['account'] = $this->adminmodel->view_payment_account();

		$this->load->library('form_validation');
		$this->form_validation->set_rules('account' , 'Employee ID' , 'required');
		$taa_id = $this->input->post('account');

		
		if($this->form_validation->run() == TRUE)
		{	
			
			redirect ('newaccount/view_payments_account_wise_single_account/'.$taa_id);
		}
		else
		{
			$data['payments'] = array();
			$this->load->view('includes/sidebar-newaccount', $data);
			$this->load->view('newaccount/view_payments_account_wise');
		}

		
	}


	public function view_payments_account_wise_single_account($taa_id)
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$data['account'] = $this->adminmodel->view_payment_account();

		$data['payments'] = $this->adminmodel->view_payments_account_wise($taa_id);
		
		$this->load->view('includes/sidebar-newaccount', $data);
		$this->load->view('newaccount/view_payments_account_wise');
	}

	
	public function view_all_sales()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		$data['modes'] = $this->adminmodel->view_payment_modes();
		$data['account'] = $this->adminmodel->view_payment_account();

		$data['job_roles'] = $this->adminmodel->all_job_roles();

		$jr_id = $this->input->post('jr_id');
		$sdate = $this->input->post('sdate');
		$edate = $this->input->post('edate');

		if ($jr_id) 
		{
			$d = $this->db->select('*')
						->from('transport')
						->join('state', 'state.state_id = transport.t_state', 'left')
						->join('service_provider', 'service_provider.sp_id = transport.t_sp_id','left')
						->join('dealer', 'dealer.deal_id = transport.t_dis_id','left')
						->join('bill', 'bill.bill_trans_id = transport.trans_id', 'left')
						->join('dispatch_source', 'dispatch_source.ds_id = transport.t_source', 'left')
						->join('emp', 'emp.emp_id = transport.t_source', 'left')
						->join('transport_amount', 'transport.trans_id = transport_amount.ta_trans_id', 'left')
						->order_by('trans_id', 'DESC')
						->where('emp_role', $jr_id)
						->where('t_date >=', $sdate)
						->where('t_date <=', $edate)
						->get();
			$data['transport'] = $d->result();
			$this->load->view('includes/sidebar-newaccount', $data);
			$this->load->view('newaccount/view_all_sales');
			/*return redirect('newaccount/view_all_sales_of_job_role/'.$jr_id);*/
		}
		else
		{
			$data['transport'] = array();
			$this->load->view('includes/sidebar-newaccount', $data);
			$this->load->view('newaccount/view_all_sales');
		}
	}

	/*public function view_all_sales_of_job_role($jr_id)
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		$d = $this->db->select('*')
						->from('transport')
						->join('state', 'state.state_id = transport.t_state', 'left')
						->join('service_provider', 'service_provider.sp_id = transport.t_sp_id','left')
						->join('dealer', 'dealer.deal_id = transport.t_dis_id','left')
						->join('bill', 'bill.bill_trans_id = transport.trans_id', 'left')
						->join('dispatch_source', 'dispatch_source.ds_id = transport.t_source', 'left')
						->join('emp', 'emp.emp_id = transport.t_source', 'left')
						->join('transport_amount', 'transport.trans_id = transport_amount.ta_trans_id', 'left')
						->order_by('trans_id', 'DESC')
						->where('emp_role', $jr_id)
						->get();
		$data['transport'] = $d->result();

		$data['job_roles'] = $this->adminmodel->all_job_roles();
		
		$this->load->view('includes/sidebar-newaccount', $data);
		$this->load->view('newaccount/view_all_sales');
	}*/


	public function view_all_dues()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		$data['modes'] = $this->adminmodel->view_payment_modes();
		$data['account'] = $this->adminmodel->view_payment_account();

		$data['job_roles'] = $this->adminmodel->all_job_roles();

		$jr_id = $this->input->post('jr_id');
		$sdate = $this->input->post('sdate');
		$edate = $this->input->post('edate');

		if ($jr_id) 
		{
			$d = $this->db->select('*')
						->from('transport')
						->join('state', 'state.state_id = transport.t_state', 'left')
						->join('service_provider', 'service_provider.sp_id = transport.t_sp_id','left')
						->join('dealer', 'dealer.deal_id = transport.t_dis_id','left')
						->join('bill', 'bill.bill_trans_id = transport.trans_id', 'left')
						->join('dispatch_source', 'dispatch_source.ds_id = transport.t_source', 'left')
						->join('emp', 'emp.emp_id = transport.t_source', 'left')
						->join('transport_amount', 'transport.trans_id = transport_amount.ta_trans_id', 'left')
						->order_by('trans_id', 'DESC')
						->where('emp_role', $jr_id)
						->where('t_date >=', $sdate)
						->where('t_date <=', $edate)
						->get();
			$data['transport'] = $d->result();
			$this->load->view('includes/sidebar-newaccount', $data);
			$this->load->view('newaccount/view_all_dues');
			/*return redirect('newaccount/view_all_dues_of_job_role/'.$jr_id);*/
		}
		else
		{
			$data['transport'] = array();
			$this->load->view('includes/sidebar-newaccount', $data);
			$this->load->view('newaccount/view_all_dues');
		}
	}

	/*public function view_all_dues_of_job_role($jr_id)
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		$d = $this->db->select('*')
						->from('transport')
						->join('state', 'state.state_id = transport.t_state', 'left')
						->join('service_provider', 'service_provider.sp_id = transport.t_sp_id','left')
						->join('dealer', 'dealer.deal_id = transport.t_dis_id','left')
						->join('bill', 'bill.bill_trans_id = transport.trans_id', 'left')
						->join('dispatch_source', 'dispatch_source.ds_id = transport.t_source', 'left')
						->join('emp', 'emp.emp_id = transport.t_source', 'left')
						->join('transport_amount', 'transport.trans_id = transport_amount.ta_trans_id', 'left')
						->order_by('trans_id', 'DESC')
						->where('emp_role', $jr_id)
						->get();
		$data['transport'] = $d->result();

		$data['job_roles'] = $this->adminmodel->all_job_roles();
		
		$this->load->view('includes/sidebar-newaccount', $data);
		$this->load->view('newaccount/view_all_dues');
	}*/



	public function employee_sales_and_dues()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		$data['employee'] = $this->adminmodel->view_emp();

		$employee = $this->input->post('employee');
		$status = $this->input->post('status');
		$sdate = $this->input->post('sdate');
		$edate = $this->input->post('edate');

		if ($employee) 
		{
			$d = $this->db->select('*')
						->from('transport')
						->join('state', 'state.state_id = transport.t_state', 'left')
						->join('service_provider', 'service_provider.sp_id = transport.t_sp_id','left')
						->join('dealer', 'dealer.deal_id = transport.t_dis_id','left')
						->join('bill', 'bill.bill_trans_id = transport.trans_id', 'left')
						->join('dispatch_source', 'dispatch_source.ds_id = transport.t_source', 'left')
						->join('emp', 'emp.emp_id = transport.t_source', 'left')
						->join('transport_amount', 'transport.trans_id = transport_amount.ta_trans_id', 'left')
						->order_by('trans_id', 'DESC')
						->where('t_date >=', $sdate)
						->where('t_date <=', $edate)
						->where('t_source', $employee)
						->get();
			$data['transport'] = $d->result();
			$data['status'] = $status;
			$this->load->view('includes/sidebar-newaccount', $data);
			$this->load->view('newaccount/employee_sales_and_dues');
			/*return redirect('newaccount/employee_sales_and_dues_single/'.$employee);*/
		}
		else
		{
			$data['transport'] = array();
			$this->load->view('includes/sidebar-newaccount', $data);
			$this->load->view('newaccount/employee_sales_and_dues');
		}
	}

	/*public function employee_sales_and_dues_single($employee)
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		$d = $this->db->select('*')
						->from('transport')
						->join('state', 'state.state_id = transport.t_state', 'left')
						->join('service_provider', 'service_provider.sp_id = transport.t_sp_id','left')
						->join('dealer', 'dealer.deal_id = transport.t_dis_id','left')
						->join('bill', 'bill.bill_trans_id = transport.trans_id', 'left')
						->join('dispatch_source', 'dispatch_source.ds_id = transport.t_source', 'left')
						->join('emp', 'emp.emp_id = transport.t_source', 'left')
						->join('transport_amount', 'transport.trans_id = transport_amount.ta_trans_id', 'left')
						->order_by('trans_id', 'DESC')
						->where('t_source', $employee)
						->get();
		$data['transport'] = $d->result();

		$data['employee'] = $this->adminmodel->view_emp_all();
		
		$this->load->view('includes/sidebar-newaccount', $data);
		$this->load->view('newaccount/employee_sales_and_dues');
	}*/


	public function add_ledger()
	{
		$data['title'] = 'Dashboard';
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		$data['dealer'] = $this->adminmodel->view_dealer_dist_oem_all_active();

		$data['modes'] = $this->adminmodel->view_payment_modes();
		$data['account'] = $this->adminmodel->view_payment_account();
		
		$this->load->view('includes/sidebar-newaccount', $data);
		$this->load->view('newaccount/add_ledger');
	}

	public function view_ledger_entry_record()
	{
		$data['ledger_cr'] = $this->adminmodel->view_ledger_entry_record();

		$this->load->view('includes/sidebar-newaccount', $data);
		$this->load->view('newaccount/view_ledger_cr');
	}

	public function view_ledger_of_deal()
	{
		$deal_id = $this->input->post('dealer');
		$sdate = $this->input->post('sdate');
		$edate = $this->input->post('edate');
		$data['dealer'] = $this->adminmodel->view_dealer_dist_oem_all_active();

		$data['modes'] = $this->adminmodel->view_payment_modes();
		$data['account'] = $this->adminmodel->view_payment_account();
		
		$data['dealer'] = $this->adminmodel->view_dealer_dist_oem_all_active();
		if ($sdate) {
			$data['transport'] = $this->adminmodel->view_transport_of_dealer($deal_id, $sdate, $edate);
			$data['single_data'] = $this->adminmodel->view_ledger_of_dealer($deal_id, $sdate, $edate);
			$data['open_balance'] = $this->adminmodel->view_transport_of_dealer_before_date($deal_id, $sdate);
			$data['balance_sum'] = $this->adminmodel->view_transport_sum_of_dealer_between_dates($deal_id, $sdate, $edate);
			$data['ledger_cr_sum'] = $this->adminmodel->view_ledger_of_dealer_bt_dates_sum($deal_id, $sdate, $edate);
		}
		else
		{
			$data['transport'] = '0';
			$data['single_data'] = '0';
		}

		$data['deal'] = $this->adminmodel->view_dealer_single($deal_id);
		$data['sdate'] = $this->input->post('sdate');
		$data['edate'] = $this->input->post('edate');

		$this->load->view('includes/sidebar-newaccount', $data);
		$this->load->view('newaccount/view_ledger_of_deal');
	} 


	public function add_ledger_sp()
	{
		$data['title'] = 'Dashboard';
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		$data['service'] = $this->adminmodel->view_all_service_pro();

		$data['modes'] = $this->adminmodel->view_payment_modes();
		$data['account'] = $this->adminmodel->view_payment_account();
		
		$this->load->view('includes/sidebar-newaccount', $data);
		$this->load->view('newaccount/add_ledger_sp');
	}

	public function view_ledger_entry_record_sp()
	{
		$data['ledger_cr'] = $this->adminmodel->view_ledger_entry_record_sp();

		$this->load->view('includes/sidebar-newaccount', $data);
		$this->load->view('newaccount/view_ledger_cr_sp');
	}

	public function view_ledger_of_sp()
	{
		$sp_id = $this->input->post('sp');
		$sdate = $this->input->post('sdate');
		$edate = $this->input->post('edate');

		$data['service'] = $this->adminmodel->view_all_service_pro();

		$data['modes'] = $this->adminmodel->view_payment_modes();
		$data['account'] = $this->adminmodel->view_payment_account();

		$data['sp'] = $this->adminmodel->view_all_service_pro();
		if ($sdate) {
			$data['transport'] = $this->adminmodel->view_transport_of_sp($sp_id, $sdate, $edate);
			$data['single_data'] = $this->adminmodel->view_ledger_of_sp($sp_id, $sdate, $edate);
			$data['open_balance'] = $this->adminmodel->view_transport_of_sp_before_date($sp_id, $sdate);
			$data['balance_sum'] = $this->adminmodel->view_transport_sum_of_sp_between_dates($sp_id, $sdate, $edate);
			$data['ledger_cr_sum'] = $this->adminmodel->view_ledger_of_sp_bt_dates_sum($sp_id, $sdate, $edate);

			//echo'<pre>';
			//print_r($data['single_data']);
			//exit;
		}
		else
		{
			$data['transport'] = '0';
			$data['single_data'] = '0';
		}

		$data['service'] = $this->adminmodel->view_single_service_pro($sp_id);
		$data['sdate'] = $this->input->post('sdate');
		$data['edate'] = $this->input->post('edate');

		$this->load->view('includes/sidebar-newaccount', $data);
		$this->load->view('newaccount/view_ledger_of_sp');
	} 


	public function add_zone()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		$data['state'] = $this->adminmodel->all_states();
		$data['state1'] = $this->adminmodel->all_states();
		
		$this->load->view('includes/sidebar-newaccount', $data);
		$this->load->view('crm/add_zone', $data);
	}


	public function view_zone()
	{
		$data['zone'] = $this->adminmodel->all_zones();
		
		$this->load->view('includes/sidebar-newaccount', $data);
		$this->load->view('newaccount/view_zone');
	}

	public function delete_zone($zone_id)
	{
		if ($this->adminmodel->delete_zone($zone_id)) {
			$this->session->set_flashdata('message' , 'Successful');
				if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
				}
		} else {
			$this->session->set_flashdata('message' , 'Error');
				if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
				}
		}
	}

	public function view_state()
	{
		$data['state'] = $this->adminmodel->all_states();
		
		$this->load->view('includes/sidebar-newaccount', $data);
		$this->load->view('newaccount/view_state');
	}

	public function delete_state($state_id)
	{
		if ($this->adminmodel->delete_state($state_id)) {
			$this->session->set_flashdata('message' , 'Successful');
				if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
				}
		} else {
			$this->session->set_flashdata('message' , 'Error');
				if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
				}
		}
	}

	public function view_city()
	{
		$data['city'] = $this->adminmodel->all_city();
		$data['states'] = $this->adminmodel->all_states();
		
		$this->load->view('includes/sidebar-newaccount', $data);
		$this->load->view('newaccount/view_city', $data);
	}

	public function delete_city($city_id)
	{
		if ($this->adminmodel->delete_city($city_id)) {
			$this->session->set_flashdata('message' , 'Successful');
				if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
				}
		} else {
			$this->session->set_flashdata('message' , 'Error');
				if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
				}
		}
	}

	public function view_town()
	{
		$data['town'] = $this->adminmodel->all_town();
		$data['states'] = $this->adminmodel->all_states();
		
		$this->load->view('includes/sidebar-newaccount', $data);
		$this->load->view('newaccount/view_town', $data);
	}

	public function delete_town($town_id)
	{
		if ($this->adminmodel->delete_town($town_id)) {
			$this->session->set_flashdata('message' , 'Successful');
				if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
				}
		} else {
			$this->session->set_flashdata('message' , 'Error');
				if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
				}
		}
	}

	public function add_complaint_amount_details($cus_gri_id)
	{
		$this->load->library('form_validation');
		$this->form_validation->set_rules('date' , 'Amount' , 'required');

		$date = $this->input->post('date');
		$account = $this->input->post('account');
		$mode = $this->input->post('mode');
		$transaction = $this->input->post('transaction');
		$amount = $this->input->post('amount');

		$d = $this->db->select('*')
						->from('cus_grievance')
						->join('coupon', ' coupon.coupon_name = cus_grievance.cus_gri_coupon', 'left')
						->where('cus_gri_id', $cus_gri_id)
						->get();
		$complaint = $d->row();

		$added = $complaint->cus_gri_amount;

		$net = (int)$complaint->cus_gri_amount - (int)$complaint->coupon_discount/100 * (int)$complaint->cus_gri_amount;

		$jama = $this->adminmodel->complaint_amount_details_of_complaint_sum($cus_gri_id);

		$check =  (int)$jama->cgad_amount + (int)$amount;


		if($check <= $net)
		{
			if ($this->adminmodel->add_complaint_amount_details($cus_gri_id, $date, $account, $mode, $transaction, $amount)) 
			{
				
				$this->session->set_flashdata('message' , 'Data Updated Successfully');
				return redirect('newaccount/view_payments_of_complaint_single_by_id/'.$cus_gri_id);	
			}
			else
			{
				$this->session->set_flashdata('message', 'Error in adding data');
				return redirect('newaccount/view_payments_of_complaint_single_by_id/'.$cus_gri_id);
			}
		}
		else
		{
			$this->session->set_flashdata('message', 'Error in adding data');
			return redirect('newaccount/view_payments_of_complaint_single_by_id/'.$cus_gri_id);
		}
	}

	public function view_transport_single($trans_id)
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$data['admin'] = $this->adminmodel->admin_detail();
		$data['product'] = $this->adminmodel->view_all_products();
		$data['spares'] = $this->adminmodel->view_all_spares();

		$data['state'] = $this->adminmodel->all_states();
		$data['dealer'] = $this->adminmodel->view_dealer_dist_all_active();
		$data['service'] = $this->adminmodel->view_all_service_pro_active();
		$data['transport'] = $this->adminmodel->view_product_dispatch_single($trans_id);
		$transport = $this->adminmodel->view_product_dispatch_single($trans_id);

		$data['trans_pro'] = $this->adminmodel->view_transport_product($trans_id);
		$data['trans_spare'] = $this->adminmodel->view_transport_spare($trans_id);

		$data['trans_pro_sum'] = $this->adminmodel->view_transport_product_sum($trans_id);
		$data['trans_spare_sum'] = $this->adminmodel->view_transport_spare_sum($trans_id);

		$data['ta'] = $this->adminmodel->view_transport_amount($trans_id);
		$data['order_count'] = $this->adminmodel->pickup_count();

		$data['del_agent'] = $this->adminmodel->view_delivery_agent_all();

		$data['transporter'] = $this->adminmodel->view_transporter_all();

		$data['pro'] = $this->adminmodel->view_all_products();
		$data['spare'] = $this->adminmodel->view_all_spares();

		$this->load->view('includes/sidebar-newaccount', $data);
		$this->load->view('admin/view_transport_single', $data);
	}






}