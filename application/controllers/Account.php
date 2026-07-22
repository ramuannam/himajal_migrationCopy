<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Account extends CI_Controller {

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
		$data['deal'] = $this->adminmodel->dealer_all_active_count();
		$data['dis'] = $this->adminmodel->distributor_all_active_count();
		$data['oem'] = $this->adminmodel->oem_all_active_count();
		$data['session'] = $this->adminmodel->view_financial_year();

		$data['spares'] = $this->adminmodel->view_all_spares_limit(10);
		$data['product'] = $this->adminmodel->view_all_products_limit(10);

		$this->load->view('includes/sidebar-account', $data);
		$this->load->view('account/dashboard');
	}

	public function add_category()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		
		$data['category'] = $this->adminmodel->get_category();
		$this->load->view('includes/sidebar-account', $data);
		$this->load->view('account/add_category');
	}

	public function edit_category($cat_id)
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		
		$data['category'] = $this->adminmodel->single_category($cat_id);
		$this->load->view('includes/sidebar-account', $data);
		$this->load->view('account/edit_category');
	}

	public function view_category()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		
		$data['category'] = $this->adminmodel->get_category();
		$this->load->view('includes/sidebar-account', $data);
		$this->load->view('account/view_category');
	}

	public function delete_category($cat_id)
	{
		if($this->adminmodel->delete_category($cat_id))
		{
			$this->session->set_flashdata('message', 'Category Removed Successfully');
			if(!empty($_SERVER['HTTP_REFERER'])){
				redirect($_SERVER['HTTP_REFERER']);
				}	
		}
		else
		{
			$this->session->set_flashdata('message', 'Error');
			if(!empty($_SERVER['HTTP_REFERER'])){
				redirect($_SERVER['HTTP_REFERER']);
				}
		}
	}

	public function add_subcategory()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		
		$data['category'] = $this->adminmodel->get_category();
		$this->load->view('includes/sidebar-account', $data);
		$this->load->view('account/add_subcategory');
	}

	public function view_subcategory()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		
		$data['subcategory'] = $this->adminmodel->get_subcategory();
		$this->load->view('includes/sidebar-account', $data);
		$this->load->view('account/view_subcategory');
	}

	public function delete_subcategory($cat_id)
	{
		if($this->adminmodel->delete_subcategory($cat_id))
		{
			$this->session->set_flashdata('message', 'Category Removed Successfully');
			if(!empty($_SERVER['HTTP_REFERER'])){
				redirect($_SERVER['HTTP_REFERER']);
				}	
		}
		else
		{
			$this->session->set_flashdata('message', 'Error');
			if(!empty($_SERVER['HTTP_REFERER'])){
				redirect($_SERVER['HTTP_REFERER']);
				}
		}
	}

	public function fetch_subcat_ajax()
	{
		if($this->input->post('cat_id'))
		{
			echo $this->adminmodel->fetch_subcat_ajax($this->input->post('cat_id'));
		}
	}

	public function add_spares()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		
		$this->load->view('includes/sidebar-account', $data);
		$this->load->view('account/add_spares');
	}

	public function view_spares()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		
		$data['spares'] = $this->adminmodel->view_all_spares();
 		$this->load->view('includes/sidebar-account', $data);
		$this->load->view('account/view_spares');
	}

	public function edit_spare($spare_id)
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		
		$data['spare_single'] = $this->adminmodel->view_single_spare($spare_id);
 		$this->load->view('includes/sidebar-account', $data);
		$this->load->view('account/edit_spares');
	}

	public function delete_spare($spare_id)
	{
		if($this->adminmodel->delete_spare($spare_id))
		{
			$this->session->set_flashdata('message', 'Spare Removed Successfully');
			return redirect('account/view_spares');	
		}
	}

	public function add_product()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		
		$data['category'] = $this->adminmodel->get_category();
		$data['spares'] = $this->adminmodel->view_all_spares();
		$this->load->view('includes/sidebar-account', $data);
		$this->load->view('account/add_product');
	}

	public function view_product()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		
		$data['product'] = $this->adminmodel->view_all_products();
		$this->load->view('includes/sidebar-account', $data);
		$this->load->view('account/view_product');
	}

	public function delete_product($pro_id)
	{
		if($this->adminmodel->delete_product($pro_id))
		{
			$this->session->set_flashdata('message', 'Product Removed Successfully');
			return redirect('account/view_product');	
		}
	}

	public function edit_product($pro_id)
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		
		$data['category'] = $this->adminmodel->get_category();
		$data['pro_single'] = $this->adminmodel->view_single_product($pro_id);
		$data['pro_spares'] = $this->adminmodel->product_spares($pro_id);
		$data['all_spares'] = $this->adminmodel->view_all_spares();
 		$this->load->view('includes/sidebar-account', $data);
		$this->load->view('account/edit_product');
	}


	public function add_dealer()
	{
		$data['title'] = 'Dashboard';
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		$data['zone'] = $this->adminmodel->all_zones();		
		$data['state'] = $this->adminmodel->all_states();		
		$data['city'] = $this->adminmodel->all_city();		
		$data['town'] = $this->adminmodel->all_town();				
		$this->load->view('includes/sidebar-account', $data);
		$this->load->view('account/add_dealer');
	}

	public function edit_dealer($deal_id)
	{
		$data['title'] = 'Dashboard';
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		

		$data['dealer'] = $this->adminmodel->view_dealer_single($deal_id);
		$data['zone'] = $this->adminmodel->view_dealer_zone_single($deal_id);
		$data['city'] = $this->adminmodel->view_dealer_city_single($deal_id);
		$data['state'] = $this->adminmodel->view_dealer_state_single($deal_id);
		$data['town'] = $this->adminmodel->view_dealer_town_single($deal_id);

		$data['add_zone'] = $this->adminmodel->all_zones();		
		$data['add_state'] = $this->adminmodel->all_states();		
		$data['add_city'] = $this->adminmodel->all_city();		
		$data['add_citytown'] = $this->adminmodel->all_town();
		
		$this->load->view('includes/sidebar-account', $data);
		$this->load->view('account/edit_dealer');
	}

	public function view_dealer()
	{
		$data['title'] = 'Dashboard';
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		$data['zone'] = $this->adminmodel->all_zones();		
		$data['state'] = $this->adminmodel->all_states();		
		$data['city'] = $this->adminmodel->all_city();		
		$data['town'] = $this->adminmodel->all_town();		

		$data['dealer'] = $this->adminmodel->view_dealer_all_active();
		
		$this->load->view('includes/sidebar-account', $data);
		$this->load->view('account/view_dealer');
	}

	public function view_distributor()
	{
		$data['title'] = 'Dashboard';
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		$data['zone'] = $this->adminmodel->all_zones();		
		$data['state'] = $this->adminmodel->all_states();		
		$data['city'] = $this->adminmodel->all_city();		
		$data['town'] = $this->adminmodel->all_town();		

		$data['dealer'] = $this->adminmodel->view_distributor_all_active();
		
		$this->load->view('includes/sidebar-account', $data);
		$this->load->view('account/view_dealer');
	}

	public function view_oem()
	{
		$data['title'] = 'Dashboard';
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		$data['zone'] = $this->adminmodel->all_zones();		
		$data['state'] = $this->adminmodel->all_states();		
		$data['city'] = $this->adminmodel->all_city();		
		$data['town'] = $this->adminmodel->all_town();		

		$data['dealer'] = $this->adminmodel->view_oem_all_active();
		
		$this->load->view('includes/sidebar-account', $data);
		$this->load->view('account/view_dealer');
	}


	public function view_dealer_single($deal_id)
	{
		$data['title'] = 'Dashboard';
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		


		$data['dealer'] = $this->adminmodel->view_dealer_single($deal_id);
		$data['zone'] = $this->adminmodel->view_dealer_zone_single($deal_id);
		$data['city'] = $this->adminmodel->view_dealer_city_single($deal_id);
		$data['state'] = $this->adminmodel->view_dealer_state_single($deal_id);
		$data['town'] = $this->adminmodel->view_dealer_town_single($deal_id);
		
		$this->load->view('includes/sidebar-account', $data);
		$this->load->view('account/view_single_dealer');
	}


	public function add_ledger()
	{
		$data['title'] = 'Dashboard';
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		$data['dealer'] = $this->adminmodel->view_dealer_dist_oem_all_active();
		
		$this->load->view('includes/sidebar-account', $data);
		$this->load->view('account/add_ledger');
	}

	public function view_ledger_entry_record()
	{
		$data['ledger_cr'] = $this->adminmodel->view_ledger_entry_record();

		$this->load->view('includes/sidebar-account', $data);
		$this->load->view('account/view_ledger_cr');
	}

	public function view_ledger_of_deal()
	{
		$deal_id = $this->input->post('dealer');
		$sdate = $this->input->post('sdate');
		$edate = $this->input->post('edate');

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

		$this->load->view('includes/sidebar-account', $data);
		$this->load->view('account/view_ledger_of_deal');
	} 


	public function add_ledger_sp()
	{
		$data['title'] = 'Dashboard';
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		$data['service'] = $this->adminmodel->view_all_service_pro();
		
		$this->load->view('includes/sidebar-account', $data);
		$this->load->view('account/add_ledger_sp');
	}

	public function view_ledger_entry_record_sp()
	{
		$data['ledger_cr'] = $this->adminmodel->view_ledger_entry_record_sp();

		$this->load->view('includes/sidebar-account', $data);
		$this->load->view('account/view_ledger_cr_sp');
	}

	public function view_ledger_of_sp()
	{
		$sp_id = $this->input->post('sp');
		$sdate = $this->input->post('sdate');
		$edate = $this->input->post('edate');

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

		$this->load->view('includes/sidebar-account', $data);
		$this->load->view('account/view_ledger_of_sp');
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

 		$this->load->view('includes/sidebar-account', $data);
		$this->load->view('account/add_lead');
	}


	public function view_my_customer()
	{	
		$emp_id = $this->session->userdata('emp_id');
		$date = date("Y-m-d");
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		$data['leads'] = $this->adminmodel->view_leads($emp_id);

		$this->load->view('includes/sidebar-account', $data);
		$this->load->view('account/view_my_leads', $data);
	}


	public function add_lead_source()
	{	
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

 		$this->load->view('includes/sidebar-account', $data);
		$this->load->view('account/add_lead_source');
	}


	public function product_sales()
	{
		$data['mon'] = date('m'); // n returns the month without leading zeros (1-12)
		$data['yr'] = date('Y'); // Y returns the year in 4-digit format (e.g., 2023)
		$data['product'] =  $this->adminmodel->view_all_products();
		

		$this->load->view('includes/sidebar-account', $data);
		$this->load->view('account/product_sales');
	}

	public function product_sales_month_year()
	{
		$data['mon'] = $this->input->post('month');
		$data['yr'] = $this->input->post('year');
		$data['product'] =  $this->adminmodel->view_all_products();
		

		$this->load->view('includes/sidebar-account', $data);
		$this->load->view('account/product_sales');
	}







	public function add_expense_type()
	{
		
		$this->load->library('form_validation');
		$this->form_validation->set_rules('expense' , 'Expense' , 'required');
		$this->form_validation->set_rules('exp_value' , 'Expense Value' , 'required');

		
		$expense_name = $this->input->post('expense');
		$expense_value = $this->input->post('exp_value');

		if($this->form_validation->run() == TRUE)
		{
			if($this->adminmodel->add_expense_type($expense_name, $expense_value))
			{
				$this->session->set_flashdata('message' , 'Expense added successfully');
				if(!empty($_SERVER['HTTP_REFERER'])){
				redirect($_SERVER['HTTP_REFERER']);
				}
			}
		}		

		$data['expenses'] = $this->adminmodel->all_expenses();
		$this->load->view('includes/sidebar-account', $data);
		$this->load->view('account/add_expense_type');
	}

	


	public function update_expense_type($exp_id)
	{
		
		$this->load->library('form_validation');
		$this->form_validation->set_rules('expense' , 'Expense' , 'required');
		$this->form_validation->set_rules('exp_value' , 'Expense Value' , 'required');

		$expense_name = $this->input->post('expense');
		$expense_value = $this->input->post('exp_value');

		if($this->form_validation->run() == TRUE)
		{
			if($this->adminmodel->update_expense_cap($exp_id, $expense_name, $expense_value))
			{
				$this->session->set_flashdata('message' , 'Expense Updated successfully');
				if(!empty($_SERVER['HTTP_REFERER'])){
				redirect($_SERVER['HTTP_REFERER']);
				}
			}
		}
		else
		{
			$this->session->set_flashdata('message' , 'Error');
				if(!empty($_SERVER['HTTP_REFERER'])){
				redirect($_SERVER['HTTP_REFERER']);
				}
		}
	}

	public function add_expenses()
	{
		$this->load->model('adminmodel');
		


		$data['expenses'] = $this->adminmodel->all_expenses();

		$this->load->view('includes/sidebar-account', $data);
		$this->load->view('account/add_expense',  $data);
	}

	public function add_expense_value()
	{
		
		$this->load->library('form_validation');
		$this->form_validation->set_rules('exp_amount' , 'Expense Amt' , 'required');
		$this->form_validation->set_rules('exp_date' , 'Expense Date' , 'required');

		
		$exp_date = $this->input->post('exp_date');
		$expense = $this->input->post('expense');
		$exp_amount = $this->input->post('exp_amount');
		$exp_remark = $this->input->post('exp_remark');

		if($this->form_validation->run() == TRUE)
		{
			if($this->adminmodel->add_expense_value($exp_date, $expense, $exp_amount, $exp_remark))
			{
				$this->session->set_flashdata('message' , 'Expense Amount added successfully');
				return redirect('account/add_expenses');
			}
		}
	}

	public function view_expense_value()
	{
		$data['expenses'] = $this->adminmodel->all_expenses();
		$data['expense'] = $this->adminmodel->view_all_expenses_account();
		
		$this->load->view('includes/sidebar-account', $data);
		$this->load->view('account/view_all_expenses',  $data);
	}

	public function view_expense_value_range()
	{
		$data['expenses'] = $this->adminmodel->all_expenses();
		
		
		$sdate = $this->input->post('start_date');
		$edate = $this->input->post('end_date');
		$expense = $this->input->post('expense');

		if ($expense == 'all') 
		{
			$data['expense'] = $this->adminmodel->view_all_expenses_account_bt_dates($sdate,$edate);
		}
		else
		{
			$data['expense'] = $this->adminmodel->view_all_expenses_by_type_bt_dates($expense,$sdate,$edate);
		}

		$this->load->view('includes/sidebar-account', $data);
		$this->load->view('account/view_all_expenses',  $data);
	}








	public function view_claims()
	{

		$this->load->library('form_validation');
		$this->form_validation->set_rules('service_provider' , 'Employee ID' , 'required');

		$sp_id = $this->input->post('service_provider');
		

		$data['ser_pro'] = $this->adminmodel->view_all_service_pro();
		
		$data['claims'] = $this->adminmodel->view_claim_of_settled_by_crm_prnding_by_account();
		$this->load->view('includes/sidebar-account', $data);
        $this->load->view('account/view_claims', $data);
	}


	public function view_claims_settled()
	{

		$this->load->library('form_validation');
		$this->form_validation->set_rules('service_provider' , 'Employee ID' , 'required');

		$sp_id = $this->input->post('service_provider');
		

		$data['ser_pro'] = $this->adminmodel->view_all_service_pro();
		
		$data['claims'] = $this->adminmodel->view_claim_of_settled_by_crm_and_account();
		$this->load->view('includes/sidebar-account', $data);
        $this->load->view('account/view_claims_settled', $data);
	}


	public function view_claims_log()
	{

		$this->load->library('form_validation');
		$this->form_validation->set_rules('service_provider' , 'Employee ID' , 'required');

		$sp_id = $this->input->post('service_provider');
		

		$data['ser_pro'] = $this->adminmodel->view_all_service_pro();
		if($this->form_validation->run() == TRUE)
		{	
			redirect ('account/view_claims_log_of_service_provider_settled/'.$sp_id);
		}
		else
		{
			$data['claims'] = array();
			$this->load->view('includes/sidebar-account', $data);
        	$this->load->view('account/view_claims_log', $data);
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
			$this->load->view('includes/sidebar-account', $data);
        	$this->load->view('account/view_claims_log', $data);
		}
		else
		{
			$data['settle_sum'] = '0';
			$data['advance_sum'] = '0';
			$data['claims'] = array();
			$this->load->view('includes/sidebar-account', $data);
        	$this->load->view('account/view_claims_log', $data);
		}

	}

	public function add_sp_claims_advance()
	{
		$data['ser_pro'] = $this->adminmodel->view_all_service_pro();
		$this->load->view('includes/sidebar-account', $data);
        $this->load->view('crm/add_sp_claims_advance', $data);
	}






}