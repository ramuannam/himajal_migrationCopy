<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Assign extends CI_Controller {

	public function __construct()
	{
	    parent::__construct();
	    
	    $this->load->library('session');
	    if(! $this->session->userdata('emp_id'))
		return redirect('Logins');
		date_default_timezone_set('Asia/Kolkata');
		$this->load->model('adminmodel');
		
	}

	public function index()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$first_day_this_month = date('Y-m-01'); // hard-coded '01' for first day
		$last_day_this_month  = date('Y-m-t');

		$session = $this->adminmodel->view_financial_year();

		$data['cre'] = $this->adminmodel->view_all_cre();
		$data['cre1'] = $this->adminmodel->view_all_cre();
		$data['cre2'] = $this->adminmodel->view_all_cre();
		$data['cre3'] = $this->adminmodel->view_all_cre();
		$data['cre4'] = $this->adminmodel->view_all_cre();

		$data['to_assing'] = $this->adminmodel->view_actions_for_demo_count();

		$data['pending'] = $this->adminmodel->view_actions_assigned_pending_count();
		$data['postponed'] = $this->adminmodel->view_actions_assigned_postponed_count();

		/*echo "<pre>";
		print_r($cre);
		exit;*/

		/////////////Leads//////////
		$total_leads = $this->db->select('* ')
								 ->from('leads')
								 ->get();
		$data['total_leads'] = $total_leads->num_rows();

		$open = $this->db->select('* ')
								 ->from('leads')
								 ->where('lead_sale_done' , '0')
								  ->where('lead_closed' , '0')
								 ->get();
		$data['open'] = $open->num_rows();

		$sale_done = $this->db->select('* ')
								 ->from('leads')
								 ->where('lead_sale_done' , '1')
								 ->get();
		$data['sale_done'] = $sale_done->num_rows();

		$closed_leads = $this->db->select('* ')
								 ->from('leads')
								 ->where('lead_closed' , '1')
								 ->get();
		$data['closed_leads'] = $closed_leads->num_rows();

		/////////////Demo Assignment//////////
		$assign_pending = $this->db->select('* ')
							 ->from('lead_action')
							 ->join('leads', 'leads.lead_id = lead_action.action_lead_id', 'left')
							 ->where('lead_is_cus', '0')	
							 ->order_by('lead_id', 'DESC')
							 ->where('lead_send_assign', '1')
							 ->where('lead_demo_done', '0')
							 ->where('action_type', 'Assign For Demo')
							 ->where('action_receiver', NUll)
							 ->get();
		$data['assign_pending'] = $assign_pending->num_rows();

		$demo_assigned = $this->db->select('* ')
							 ->from('lead_action')
							 ->join('leads', 'leads.lead_id = lead_action.action_lead_id', 'left')
							 ->where('lead_is_cus', '0')	
							 ->where('lead_send_assign', '1')
							 ->where('action_type', 'Assign For Demo')
							 ->where('action_receiver !=', NUll)
							 ->get();
		$data['demo_assigned'] = $demo_assigned->num_rows();

		$demo_pending = $this->db->select('* ')
							 ->from('lead_action')
							 ->join('leads', 'leads.lead_id = lead_action.action_lead_id', 'left')
							 ->where('lead_is_cus', '0')	
							 ->where('lead_send_assign', '1')
							 ->where('lead_demo_done', '0')
							 ->where('action_type', 'Assign For Demo')
							 ->where('action_receiver !=', NUll)
							 ->get();
		$data['demo_pending'] = $demo_pending->num_rows();

		$demo_complete = $this->db->select('* ')
							 ->from('lead_action')
							 ->join('leads', 'leads.lead_id = lead_action.action_lead_id', 'left')
							 ->where('lead_is_cus', '0')	
							 ->order_by('lead_id', 'DESC')
							 ->where('lead_send_assign', '1')
							 ->where('lead_demo_done', '1')
							 ->where('action_type', 'Assign For Demo')
							 ->where('action_receiver !=', NUll)
							 ->get();
		$data['demo_complete'] = $demo_complete->num_rows();


		/////////////Follow Ups//////////
		$now = date('Y-m-d');
		$tom = date('Y-m-d', strtotime($now . ' +1 day'));
		$data['remark'] = $this->adminmodel->lead_action($now, $emp_id);
		$today_follow =  $this->db->select('*')
								->from('lead_action')
								->join('emp', 'emp.emp_id = lead_action.action_receiver')
								->join('leads', 'lead_action.action_lead_id = leads.lead_id')
								->order_by('action_creation_time', 'DESC')
								->where('action_receiver', $emp_id)
								->where('action_date', $now)
								->where('action_type', 'CALL')
								->get();
		$data['today_follow'] = $today_follow->num_rows();

		$tommorow_follow = $this->db->select('*')
								->from('lead_action')
								->join('emp', 'emp.emp_id = lead_action.action_receiver')
								->join('leads', 'lead_action.action_lead_id = leads.lead_id')
								->order_by('action_creation_time', 'DESC')
								->where('action_receiver', $emp_id)
								->where('action_date', $tom)
								->where('action_type', 'CALL')
								->get();
		$data['tommorow_follow'] = $tommorow_follow->num_rows();

		$pending_follow = $this->db->select('* ')
								 ->from('lead_action')
								 ->where('action_receiver', $emp_id)
								 ->where('action_status', '0')
								 ->where('action_type', 'CALL')
								 ->get();
		$data['pending_follow'] = $pending_follow->num_rows();

		/////////////Sales Matrix//////////

		$data['orders'] = $this->adminmodel->view_sales_transport_count($emp_id, $first_day_this_month,$last_day_this_month );
		$data['target'] = $this->adminmodel->view_single_emp($emp_id);

		$data['target_ach'] = $this->adminmodel->view_sales_transport_target_acheived($emp_id, $first_day_this_month, $last_day_this_month);

		$dd = $this->db->select('*')
						->from('transport')
						->join('transport_amount', 'transport_amount.ta_trans_id = transport.trans_id', 'left')
						->where('t_source', $emp_id)
						->where('t_date >=', $first_day_this_month)
						->where('t_date <=', $last_day_this_month)
						->get();
		$data['t_D'] = $dd->result();

	
        $r = $this->db->select_sum('rd_amount')
        			->from('return_data')
                    ->join('transport', 'transport.trans_id = return_data.rd_trans_id', 'left' )
                    ->join('emp', 'emp.emp_id = transport.t_source', 'left')
                    ->where('t_date >=', $first_day_this_month)
                    ->where('t_date <=', $last_day_this_month)
                    ->where('t_source', $emp_id)
                    ->get();
        $data['return'] = $r->row();
		
		$this->load->view('includes/sidebar-assign', $data);
		$this->load->view('assign/dashboard');
	}


	public function my_leads()
	{	
		$emp_id = $this->session->userdata('emp_id');
		$date = date("Y-m-d");
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$data['data'] = $this->adminmodel->view_leads_all();
		
		
		$this->load->view('includes/sidebar-assign', $data);
		$this->load->view('assign/view_leads', $data);
	}

	public function demo_leads()
	{	
		$emp_id = $this->session->userdata('emp_id');
		$date = date("Y-m-d");
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		/*$data['data'] = $this->adminmodel->view_leads_for_demo();*/

		$data['all_emp'] = $this->adminmodel->all_emp_cre();
		$data['data'] = $this->adminmodel->view_actions_for_demo();
		
		
		$this->load->view('includes/sidebar-assign', $data);
		$this->load->view('assign/demo_leads', $data);
	}

	public function assigned()
	{	
		$emp_id = $this->session->userdata('emp_id');
		$date = date("Y-m-d");
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		$data['all_emp'] = $this->adminmodel->all_emp();
		$data['data'] = $this->adminmodel->view_actions_assigned();
		
		
		$this->load->view('includes/sidebar-assign', $data);
		$this->load->view('assign/assigned', $data);
	}

	public function pending()
	{	
		$emp_id = $this->session->userdata('emp_id');
		$date = date("Y-m-d");
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		$data['all_emp'] = $this->adminmodel->all_emp();
		$data['data'] = $this->adminmodel->view_actions_assigned_pending();
		
		
		$this->load->view('includes/sidebar-assign', $data);
		$this->load->view('assign/assigned', $data);
	}

	public function complete()
	{	
		$emp_id = $this->session->userdata('emp_id');
		$date = date("Y-m-d");
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		$data['all_emp'] = $this->adminmodel->all_emp();
		$data['data'] = $this->adminmodel->view_actions_assigned_complete();
		
		
		$this->load->view('includes/sidebar-assign', $data);
		$this->load->view('assign/assigned', $data);
	}

	public function postponed()
	{	
		$emp_id = $this->session->userdata('emp_id');
		$date = date("Y-m-d");
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		$data['all_emp'] = $this->adminmodel->all_emp();
		$data['data'] = $this->adminmodel->view_actions_assigned_postponed_pending();
		
		
		$this->load->view('includes/sidebar-assign', $data);
		$this->load->view('assign/assigned', $data);
	}

	public function all_postponed()
	{	
		$emp_id = $this->session->userdata('emp_id');
		$date = date("Y-m-d");
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		$data['all_emp'] = $this->adminmodel->all_emp();
		$data['data'] = $this->adminmodel->view_actions_assigned_postponed();
		
		
		$this->load->view('includes/sidebar-assign', $data);
		$this->load->view('assign/assigned', $data);
	}

	public function emp_wise()
	{	
		$emp_id = $this->session->userdata('emp_id');
		$date = date("Y-m-d");
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		$data['all_emp'] = $this->adminmodel->all_emp();
		$data['data'] = $this->adminmodel->view_actions_assigned_complete();
		
		
		$this->load->view('includes/sidebar-assign', $data);
		$this->load->view('assign/emp_wise', $data);
	}

	public function emp_wise_data()
	{	
		$emp_id = $this->session->userdata('emp_id');
		$date = date("Y-m-d");
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		$data['all_emp'] = $this->adminmodel->all_emp();
		$emp_id = $this->input->post('emp');
		$data['data'] = $this->adminmodel->view_actions_of_emp($emp_id);
		
		
		$this->load->view('includes/sidebar-assign', $data);
		$this->load->view('assign/emp_wise', $data);
	}

	/*public function add_action($lead_id)
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$data['lead_id'] = $lead_id;
		
		$data['all_emp'] = $this->adminmodel->all_emp();

		$data['action'] = $this->adminmodel->view_action_single($action_id);

		$this->load->view('includes/sidebar-assign', $data);
		$this->load->view('assign/add_action', $data);
	}*/

	/*public function lead_status($lead_id)
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		$data['status'] = $this->adminmodel->lead_status($lead_id);
		$data['remark'] = $this->adminmodel->lead_action_data($lead_id);
		
		$this->load->view('includes/sidebar-assign', $data);
		$this->load->view('cre/lead_status', $data);
	}*/


	public function add_lead_source()
	{	
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

 		$this->load->view('includes/sidebar-assign', $data);
		$this->load->view('account/add_lead_source');
	}

	public function view_lead_source()
	{	
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		$data['source'] = $this->adminmodel->view_lead_source();

 		$this->load->view('includes/sidebar-assign', $data);
		$this->load->view('assign/view_lead_source');
	}


	public function add_close_reason()
	{	
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

 		$this->load->view('includes/sidebar-assign', $data);
		$this->load->view('assign/add_close_reason');
	}

	public function view_close_reason()
	{	
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		$data['reason'] = $this->adminmodel->view_close_reason();

 		$this->load->view('includes/sidebar-assign', $data);
		$this->load->view('assign/view_close_reason');
	}

	public function edit_action_emp($action_id)
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		$data['action'] = $this->adminmodel->view_action_single($action_id);

		$data['all_emp'] = $this->adminmodel->all_emp_cre();

 		$this->load->view('includes/sidebar-assign', $data);
		$this->load->view('assign/edit_action');
	}

	public function update_action_receiver($action_id)
	{
		$this->load->library('form_validation');
		$this->form_validation->set_rules('receiver' , 'Message Reply' , 'required');

		$receiver = $this->input->post('receiver');

		if($this->form_validation->run() == TRUE)
		{	
			$this->adminmodel->update_action_receiver($action_id, $receiver);

			if($this->adminmodel->add_lead_action_emp($action_id, $receiver))
			{
				$this->session->set_flashdata('message' , 'Data Added Successfully');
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
	}


	public function lead_dashboard()
	{
		$data['cre'] = $this->adminmodel->view_all_cre();
		$data['adtype'] = $this->adminmodel->view_leads_all_by_lead_source();
		$data['emp'] = NULL;
		$cre = $this->input->post('cre');
		$this->load->view('includes/sidebar-assign', $data);
		$this->load->view('assign/lead_dashboard_emp', $data);
	}

	public function lead_dashboard_emp()
	{	
		$data['adtype'] = $this->adminmodel->view_leads_all_by_lead_source();
		
		$cre = $this->input->post('cre');
		$sdate = $this->input->post('sdate');
		$edate = $this->input->post('edate');

		$data['emp'] = $cre;
		$data['sdate'] = $sdate;
		$data['edate'] = $edate;

		$data['emp_details'] = $this->adminmodel->view_single_emp($cre);
		$data['cre'] = $this->adminmodel->view_all_cre();

		$this->load->view('includes/sidebar-assign', $data);
		$this->load->view('assign/lead_dashboard_emp', $data);
	}

	public function lead_dashboard_emp_check()
	{	
		$data['adtype'] = $this->adminmodel->view_leads_all_by_lead_source();
		
		$cre = $this->input->post('cre');
		$sdate = $this->input->post('sdate');
		$edate = $this->input->post('edate');

		$data['emp'] = $cre;
		$data['sdate'] = $sdate;
		$data['edate'] = $edate;

		$data['emp_details'] = $this->adminmodel->view_single_emp($cre);
		$data['cre'] = $this->adminmodel->view_all_cre();

		$this->load->view('includes/sidebar-assign', $data);
		$this->load->view('assign/lead_dashboard_emp_check', $data);
	}

	public function state_sales_dashboard()
	{
		$first_day_this_month = date('Y-m-01');
		$last_day_this_month  = date('Y-m-d');

		$data['state'] = $this->adminmodel->all_states();
		$data['selected_state'] = 'all';
		$data['sdate'] = $first_day_this_month;
		$data['edate'] = $last_day_this_month;
		$data['state_name'] = 'All States - Source wise Leads';
		$data['dashboard_first_column'] = 'Lead Source';
		$data['dashboard_title'] = 'Lead Source Analytics';
		$data['dashboard_rows'] = $this->adminmodel->state_sales_dashboard_rows('all', $data['sdate'], $data['edate']);
		$data['dashboard_summary'] = $this->adminmodel->state_sales_dashboard_summary($data['dashboard_rows']);

		$this->load->view('includes/sidebar-assign', $data);
		$this->load->view('assign/state_sales_dashboard', $data);
	}

	public function state_sales_dashboard_data()
	{
		$state_id = $this->input->post('state');
		$sdate = $this->input->post('sdate');
		$edate = $this->input->post('edate');

		if (!$state_id) {
			$state_id = 'all';
		}
		if (!$sdate) {
			$sdate = date('Y-m-01');
		}
		if (!$edate) {
			$edate = date('Y-m-d');
		}

		$data['state'] = $this->adminmodel->all_states();
		$data['selected_state'] = $state_id;
		$data['sdate'] = $sdate;
		$data['edate'] = $edate;
		$data['state_name'] = 'All States - Source wise Leads';
		$data['dashboard_first_column'] = 'Lead Source';
		$data['dashboard_title'] = 'Lead Source Analytics';
		if ($state_id == 'all_state') {
			$data['state_name'] = 'All States - State wise Leads';
			$data['dashboard_first_column'] = 'State';
			$data['dashboard_title'] = 'State-wise Lead Analytics';
		} elseif ($state_id != 'all') {
			if (strpos($state_id, 'name:') === 0) {
				$data['state_name'] = substr($state_id, 5);
			} else {
				foreach ($data['state'] as $state) {
					if ((string) $state->state_id === (string) $state_id) {
						$data['state_name'] = $state->state_name;
						break;
					}
				}
			}
		}
		if ($state_id == 'all_state') {
			$data['dashboard_rows'] = $this->adminmodel->state_sales_dashboard_state_rows($sdate, $edate);
		} else {
			$data['dashboard_rows'] = $this->adminmodel->state_sales_dashboard_rows($state_id, $sdate, $edate);
		}
		$data['dashboard_summary'] = $this->adminmodel->state_sales_dashboard_summary($data['dashboard_rows']);

		$this->load->view('includes/sidebar-assign', $data);
		$this->load->view('assign/state_sales_dashboard', $data);
	}


	public function lead_dashboard_campaign()
	{
		$data['lead_source'] = $this->adminmodel->view_leads_all_by_lead_source();
		$data['cre'] = $this->adminmodel->view_all_cre();
		$data['lead_sour'] = NULL;
		$lead_source = $this->input->post('lead_source');
		
		$this->load->view('includes/sidebar-assign', $data);
		$this->load->view('assign/lead_dashboard_campaign', $data);
	}

	public function lead_dashboard_campaign_data()
	{
		$data['lead_source'] = $this->adminmodel->view_leads_all_by_lead_source();
		
		$data['cre'] = $this->adminmodel->view_all_cre();

		$lead_source = $this->input->post('lead_source');
		$sdate = $this->input->post('sdate');
		$edate = $this->input->post('edate');

		$data['lead_sour'] = $lead_source;
		$data['sdate'] = $sdate;
		$data['edate'] = $edate;

		$this->load->view('includes/sidebar-assign', $data);
		$this->load->view('assign/lead_dashboard_campaign', $data);
	}


	public function lead_dashboard_close_reason()
	{
		$data['lead_source'] = $this->adminmodel->view_leads_all_by_lead_source();
		$data['reason'] = $this->adminmodel->view_close_reason();
		$data['lead_source'] = $this->adminmodel->view_leads_all_by_lead_source();
		$data['cre'] = $this->adminmodel->view_all_cre();
		
		$data['emp_id'] = NULL;
		
		$this->load->view('includes/sidebar-assign', $data);
		$this->load->view('assign/lead_dashboard_close_reason', $data);
	}

	public function lead_dashboard_close_reason_data()
	{
		$data['lead_source'] = $this->adminmodel->view_leads_all_by_lead_source();
		$data['reason'] = $this->adminmodel->view_close_reason();
		$data['lead_source'] = $this->adminmodel->view_leads_all_by_lead_source();
		$data['cre'] = $this->adminmodel->view_all_cre();

		$lead_sour = $this->input->post('lead_source');
		$cre_id = $this->input->post('cre');
		$sdate = $this->input->post('sdate');
		$edate = $this->input->post('edate');


		$data['lead_sour'] = $lead_sour;
		$data['lead_sour1'] = $lead_sour;
		$data['cre_id'] = $cre_id;
		$data['sdate'] = $sdate;
		$data['edate'] = $edate;


		$data['emp_details'] = $this->adminmodel->view_single_emp($cre_id);

		$this->load->view('includes/sidebar-assign', $data);
		$this->load->view('assign/lead_dashboard_close_reason_data', $data);
	}


	public function lead_dashboard_demo()
	{
		$data['lead_source'] = $this->adminmodel->view_leads_all_by_lead_source();
		$data['cre'] = $this->adminmodel->view_all_cre();
		$data['state'] = $this->adminmodel->all_states();
		$data['lead_sour'] = NULL;
		
		$data['demo_provider'] = NULL;
		$data['status'] = NULL;
		
		$this->load->view('includes/sidebar-assign', $data);
		$this->load->view('assign/lead_dashboard_demo', $data);
	}

	public function lead_dashboard_demo_data()
	{
		$data['lead_source'] = $this->adminmodel->view_leads_all_by_lead_source();
		
		$data['cre'] = $this->adminmodel->view_all_cre();
		$data['state'] = $this->adminmodel->all_states();

		$demo_provider = $this->input->post('demo_provider');
		$sdate = $this->input->post('sdate');
		$edate = $this->input->post('edate');
		$status = $this->input->post('status');


		$data['demo_provider'] = $demo_provider;
		$data['sdate'] = $sdate;
		$data['edate'] = $edate;
		$data['status'] = $status;

		$this->load->view('includes/sidebar-assign', $data);
		$this->load->view('assign/lead_dashboard_demo', $data);
	}


	public function lead_dashboard_demo_cre()
	{
		$data['lead_source'] = $this->adminmodel->view_leads_all_by_lead_source();
		$data['cre'] = $this->adminmodel->view_all_cre();
		$data['state'] = $this->adminmodel->all_states();

		$data['state_count'] = $this->adminmodel->all_states_count();
		$data['telecaller'] = NULL;
		
		$data['lead_sour'] = NULL;
		
		$data['demo_provider'] = NULL;
		$data['status'] = NULL;
		
		$this->load->view('includes/sidebar-assign', $data);
		$this->load->view('assign/lead_dashboard_demo_cre', $data);
	}

	public function lead_dashboard_demo_cre_data()
	{
		$data['lead_source'] = $this->adminmodel->view_leads_all_by_lead_source();
		
		$data['cre'] = $this->adminmodel->view_all_cre();
		$data['state'] = $this->adminmodel->all_states();

		$data['state_count'] = $this->adminmodel->all_states_count();

		$telecaller = $this->input->post('telecaller');
		$sdate = $this->input->post('sdate');
		$edate = $this->input->post('edate');


		$data['telecaller'] = $telecaller;
		$data['sdate'] = $sdate;
		$data['edate'] = $edate;

		$this->load->view('includes/sidebar-assign', $data);
		$this->load->view('assign/lead_dashboard_demo_cre', $data);
	}


	public function lead_status_cre()
	{
		$data['lead_source'] = $this->adminmodel->view_leads_all_by_lead_source();
		$data['cre'] = $this->adminmodel->view_all_cre_active_above_zero_target();
		$data['lead_sour'] = NULL;
		$lead_source = $this->input->post('lead_source');

		$date      = new DateTime();
		$data['firstDate'] = $date->format('Y-m-01');
        $data['lastDate']  = $date->format('Y-m-t');
		
		$this->load->view('includes/sidebar-assign', $data);
		$this->load->view('assign/lead_status_cre', $data);
	}

	public function lead_status_cre_month($month)
	{
		$data['lead_source'] = $this->adminmodel->view_leads_all_by_lead_source();
		$data['cre'] = $this->adminmodel->view_all_cre_active_above_zero_target();
		$data['lead_sour'] = NULL;
		$lead_source = $this->input->post('lead_source');

		$date      = new DateTime();
		
		$data['firstDate'] = $date->format('Y-' . $month . '-01');       
        $data['lastDate']  = $date->format('Y-' . $month . '-t');

		
		$this->load->view('includes/sidebar-assign', $data);
		$this->load->view('assign/lead_status_cre', $data);
	}

	public function lead()
	{
		$data['lead_source'] = $this->adminmodel->view_leads_all_by_lead_source();
		$data['cre'] = $this->adminmodel->view_all_cre();

		$lead_source = $this->input->post('lead_source');
		$sdate = $this->input->post('sdate');
		$edate = $this->input->post('edate');
		
		$data['lead_sour'] = $lead_source;
		$data['sdate'] = $sdate;
		$data['edate'] = $edate;

		$this->load->view('includes/sidebar-assign', $data);
		$this->load->view('assign/lead_dashboard_campaign', $data);
	}





	

	











	public function delete_lead($lead_id)
	{
		if ($this->adminmodel->delete_lead($lead_id)) 
		{
			$this->session->set_flashdata('message' , 'Lead Data Deleted Successfully');
			return redirect('cre/my_leads');
		} 
		else 
		{
			$this->session->set_flashdata('message' , 'An error occured');
			return redirect('cre/my_leads');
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

	public function upload_leads()
	{
		$this->load->view('includes/sidebar-assign');
		$this->load->view('assign/excel_upload');
	}

	public function upload_leads_ivr()
	{
		$this->load->view('includes/sidebar-assign');
		$this->load->view('assign/excel_upload_ivr');
	}

	public function view_uploaded_leads()
	{

		$data['leads'] = $this->adminmodel->view_leads_uploaded();
		$data['cre'] = $this->adminmodel->view_all_cre();

		$this->load->view('includes/sidebar-assign', $data);
		$this->load->view('assign/view_uploaded_leads');
	}

	public function assign_cre()
	{
		$cre = $this->input->post('cre');
		$lead_id = $this->input->post('lead_id');

		if ($this->adminmodel->assign_cre($lead_id, $cre) )
		{
			$this->session->set_flashdata('message' , 'Data Added Successfully');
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

	public function view_pending_claims()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		$data['claims'] = $this->adminmodel->view_cre_claim_all_pending();
		
		$this->load->view('includes/sidebar-assign', $data);
		$this->load->view('assign/view_pending_claims', $data);
	}

	public function approve_cre_claim($cre_claim_id)
	{
		$amount = $this->input->post('amount');
		$remark = $this->input->post('remark');

		if ($this->adminmodel->approve_cre_claim($cre_claim_id, $amount, $remark)) 
		{
			$this->session->set_flashdata('message' , 'Data Added Successfully');
			if(!empty($_SERVER['HTTP_REFERER'])){
				redirect($_SERVER['HTTP_REFERER']);
			}
		} else 
		{
			$this->session->set_flashdata('message', 'Error in adding data');
			if(!empty($_SERVER['HTTP_REFERER'])){
				redirect($_SERVER['HTTP_REFERER']);
			}
		}
		
	}

	public function view_approved_claims()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		$data['claims'] = $this->adminmodel->view_cre_claim_all_approved();
		
		$this->load->view('includes/sidebar-assign', $data);
		$this->load->view('assign/view_pending_claims', $data);
	}

	




}
