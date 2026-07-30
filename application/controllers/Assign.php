<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require FCPATH.'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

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
		$data['dashboard_rows'] = $cre === 'all' && $sdate && $edate
			? $this->adminmodel->assign_dashboard_all_sources($sdate, $edate)
			: null;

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
		$data['claim_page_title'] = 'View Pending Claims';
		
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
		$data['claim_page_title'] = 'View Approved Claims';
		
		$this->load->view('includes/sidebar-assign', $data);
		$this->load->view('assign/view_pending_claims', $data);
	}

	/** Shows the standalone advance form for active Field Executives / CREs. */
	public function add_field_executive_advance()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$data['cre'] = $this->adminmodel->view_all_active_cre();
		$this->load->view('includes/sidebar-assign', $data);
		$this->load->view('assign/add_field_executive_advance', $data);
	}

	/** Creates one independent advance row; it is not attached to a claim. */
	public function submit_field_executive_advance()
	{
		$cre_id = $this->input->post('cre_id', true);
		$advance_date = $this->input->post('advance_date', true);
		$amount = trim($this->input->post('amount', true));
		$remark = trim($this->input->post('remark', true));
		$active_cre = $this->adminmodel->view_all_active_cre();
		$active_cre_ids = array_map(function ($cre) { return (string) $cre->emp_id; }, $active_cre);

		if (!in_array((string) $cre_id, $active_cre_ids, true)) {
			$this->session->set_flashdata('message', 'Please select an active Field Executive / CRE.');
		} elseif (!$this->is_valid_ledger_date($advance_date)) {
			$this->session->set_flashdata('message', 'Please enter a valid advance date.');
		} elseif ($amount === '' || !is_numeric($amount) || (float) $amount <= 0) {
			$this->session->set_flashdata('message', 'Please enter an advance amount greater than zero.');
		} elseif ($remark === '') {
			$this->session->set_flashdata('message', 'Please enter an advance remark.');
		} elseif ($this->adminmodel->add_field_executive_advance($cre_id, $advance_date, $amount, $remark, $this->session->userdata('emp_id'))) {
			$this->session->set_flashdata('success_message', 'Field Executive advance saved successfully.');
		} else {
			$this->session->set_flashdata('message', 'Unable to save the Field Executive advance.');
		}

		redirect('assign/add_field_executive_advance');
	}

	/**
	 * Shows one Field Executive's claim ledger.
	 * The optional status filter maps directly to the Pending/Approved claim tabs.
	 */
	public function field_executive_ledger()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$data['cre'] = $this->adminmodel->view_all_active_cre();
		$data['selected_cre'] = $this->input->get('cre_id', true);
		$active_cre_ids = array_map(function ($cre) { return (string) $cre->emp_id; }, $data['cre']);
		if (!in_array((string) $data['selected_cre'], $active_cre_ids, true)) {
			$data['selected_cre'] = '';
		}
		$data['from_date'] = $this->input->get('from_date', true);
		$data['to_date'] = $this->input->get('to_date', true);
		$data['approval_status'] = $this->input->get('approval_status', true);
		if (!in_array($data['approval_status'], array('approved', 'pending'), true)) {
			$data['approval_status'] = '';
		}
		$data['claims'] = $this->adminmodel->view_cre_claim_ledger($data['selected_cre'], $data['from_date'], $data['to_date'], $data['approval_status']);
		$data['advances'] = $this->adminmodel->view_field_executive_advances($data['selected_cre'], $data['from_date'], $data['to_date']);
		// Accounting summary always debits approved claims; pending claims are reported separately.
		$summary_approved_claims = $this->adminmodel->view_cre_claim_ledger($data['selected_cre'], $data['from_date'], $data['to_date'], 'approved');
		$summary_pending_claims = $this->adminmodel->view_cre_claim_ledger($data['selected_cre'], $data['from_date'], $data['to_date'], 'pending');
		$data['ledger_summary'] = $this->build_field_executive_ledger_summary($summary_approved_claims, $summary_pending_claims, $data['advances']);

		$this->load->view('includes/sidebar-assign', $data);
		$this->load->view('assign/field_executive_ledger', $data);
	}

	/** Downloads one row per claim with all particulars combined into one cell. */
	public function export_field_executive_ledger_detailed()
	{
		list($claims, $selected_cre, $selected_cre_name) = $this->get_ledger_export_data();
		if (empty($selected_cre)) {
			redirect('assign/field_executive_ledger');
		}

		$advances = $this->adminmodel->view_field_executive_advances($selected_cre, $this->input->get('from_date', true), $this->input->get('to_date', true));
		$summary_approved_claims = $this->adminmodel->view_cre_claim_ledger($selected_cre, $this->input->get('from_date', true), $this->input->get('to_date', true), 'approved');
		$summary_pending_claims = $this->adminmodel->view_cre_claim_ledger($selected_cre, $this->input->get('from_date', true), $this->input->get('to_date', true), 'pending');
		$ledger_summary = $this->build_field_executive_ledger_summary($summary_approved_claims, $summary_pending_claims, $advances);
		$items_by_action = $this->get_ledger_items_by_action($claims);
		$rows = array();
		foreach ($advances as $advance) {
			$rows[] = array('Advance', '', '', $selected_cre_name, '', '', '', '', date('d M Y', strtotime($advance->cfea_date)), $advance->cfea_amount, '', 'Advance', '', $advance->cfea_remark, 'Advance payment');
		}
		foreach ($claims as $claim) {
			$items = isset($items_by_action[$claim->cre_claim_action_id]) ? $items_by_action[$claim->cre_claim_action_id] : array();
			$particular_details = array();
			foreach ($items as $item) {
				$particular_details[] = $item->cci_particular.' | ₹ '.number_format((float) $item->cci_amount, 2).' | '.$item->cci_remark;
			}
			$rows[] = array(
				'Claim', $claim->lead_id, $claim->cre_claim_action_id, $claim->own_name, $claim->own_phone, $claim->lead_address,
				$this->format_ledger_datetime($claim->assign_date, $claim->assign_time), $this->format_ledger_datetime($claim->demo_complete_time), $this->format_ledger_datetime($claim->cre_claim_datetime),
				$claim->cre_claim_amount,
				$claim->cre_claim_settle_amount, $claim->cre_claim_assign_approve == '1' ? 'Approved' : 'Pending',
				$claim->cre_claim_payment_acc, $claim->cre_claim_settle_remark, implode("\n", $particular_details)
			);
		}

		$this->download_ledger_xlsx(
			'Field Executive Ledger',
			array('Record Type', 'Lead ID', 'Demo Action ID', 'Customer Name', 'Customer Phone', 'Customer Address', 'Assign Date & Time', 'Demo Complete Date & Time', 'Claim Entry Date & Time', 'Total Amount', 'Approved Amount', 'Claim Status', 'Payment Account', 'Approval Remark', 'Particulars Detail'),
			$rows,
			'field_executive_ledger_'.date('Ymd_His').'.xlsx',
			$this->get_ledger_export_filter_summary($selected_cre_name),
			$ledger_summary
		);
	}

	private function get_ledger_export_data()
	{
		$selected_cre = $this->input->get('cre_id', true);
		$active_cre = $this->adminmodel->view_all_active_cre();
		$active_ids = array_map(function ($cre) { return (string) $cre->emp_id; }, $active_cre);
		if (!in_array((string) $selected_cre, $active_ids, true)) {
			return array(array(), '', '');
		}
		$status = $this->input->get('approval_status', true);
		$status = in_array($status, array('pending', 'approved'), true) ? $status : '';
		$selected_cre_name = '';
		foreach ($active_cre as $cre) {
			if ((string) $cre->emp_id === (string) $selected_cre) {
				$selected_cre_name = $cre->emp_name;
				break;
			}
		}
		return array($this->adminmodel->view_cre_claim_ledger($selected_cre, $this->input->get('from_date', true), $this->input->get('to_date', true), $status), $selected_cre, $selected_cre_name);
	}

	private function is_valid_ledger_date($date)
	{
		$parsed_date = DateTime::createFromFormat('Y-m-d', $date);
		return $parsed_date && $parsed_date->format('Y-m-d') === $date;
	}

	private function get_ledger_export_filter_summary($selected_cre_name)
	{
		$from_date = $this->input->get('from_date', true);
		$to_date = $this->input->get('to_date', true);
		$status = $this->input->get('approval_status', true);
		$status_label = $status === 'approved' ? 'Approved' : ($status === 'pending' ? 'Pending Approval' : 'All Claims');
		return 'Field Executive / CRE: '.$selected_cre_name.' | Claim From: '.($from_date ?: 'All dates').' | Claim To: '.($to_date ?: 'All dates').' | Status: '.$status_label;
	}

	private function get_ledger_items_by_action($claims)
	{
		$action_ids = array_filter(array_map(function ($claim) { return $claim->cre_claim_action_id; }, $claims));
		$grouped = array();
		foreach ($this->adminmodel->view_cre_claim_items_by_action_ids($action_ids) as $item) {
			$grouped[$item->cci_action_id][] = $item;
		}
		return $grouped;
	}

	/*
	 * Credit is standalone advance paid to the FE. Debit includes approved claim
	 * totals only; pending claims are deliberately reported outside the balance.
	 * Work in paise to avoid float drift.
	 */
	private function build_field_executive_ledger_summary($approved_claims, $pending_claims, $advances)
	{
		$credit_paise = 0;
		$debit_paise = 0;
		foreach ($advances as $advance) {
			$credit_paise += (int) round(((float) $advance->cfea_amount) * 100);
		}
		$pending_paise = 0;
		foreach ($approved_claims as $claim) {
			$debit_paise += (int) round(((float) $claim->cre_claim_amount) * 100);
		}
		foreach ($pending_claims as $claim) {
			$pending_paise += (int) round(((float) $claim->cre_claim_amount) * 100);
		}
		$balance_paise = $credit_paise - $debit_paise;
		if ($balance_paise > 0) {
			$result = 'Company gave excess advance; FE should return the excess.';
		} elseif ($balance_paise < 0) {
			$result = 'Company has an unsettled amount to pay the FE.';
		} else {
			$result = 'No unsettled amount.';
		}
		return array(
			'credit' => $credit_paise / 100,
			'debit' => $debit_paise / 100,
			'pending_amount' => $pending_paise / 100,
			'pending_count' => count($pending_claims),
			'balance' => $balance_paise / 100,
			'result' => $result,
			'balance_type' => $balance_paise > 0 ? 'excess' : ($balance_paise < 0 ? 'payable' : 'settled')
		);
	}

	private function format_ledger_datetime($date, $time = null)
	{
		if (empty($date)) return '';
		$value = !empty($time) ? $date.' '.$time : $date;
		return date(!empty($time) ? 'd M Y h:i A' : 'd M Y h:i A', strtotime($value));
	}

	private function download_ledger_xlsx($sheet_title, $headers, $rows, $filename, $filter_summary, $ledger_summary)
	{
		$spreadsheet = new Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();
		$sheet->setTitle($sheet_title);
		$last_column = Coordinate::stringFromColumnIndex(count($headers));
		$sheet->mergeCells('A1:'.$last_column.'1');
		$sheet->mergeCells('A2:'.$last_column.'2');
		$sheet->setCellValue('A1', $sheet_title);
		$sheet->setCellValue('A2', $filter_summary);
		$sheet->fromArray($headers, null, 'A4');
		if (!empty($rows)) $sheet->fromArray($rows, null, 'A5');
		$last_row = max(4, count($rows) + 4);
		$sheet->freezePane('A5');
		$sheet->setAutoFilter('A4:'.$last_column.$last_row);
		$sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16)->getColor()->setRGB('1B5E91');
		$sheet->getStyle('A2')->getFont()->setItalic(true)->getColor()->setRGB('555555');
		$sheet->getStyle('A4:'.$last_column.'4')->getFont()->setBold(true)->getColor()->setRGB('FFFFFF');
		$sheet->getStyle('A4:'.$last_column.'4')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('1B5E91');
		$sheet->getStyle('A4:'.$last_column.$last_row)->getAlignment()->setVertical(Alignment::VERTICAL_TOP)->setWrapText(true);
		$summary_row = $last_row + 2;
		$sheet->mergeCells('A'.$summary_row.':C'.$summary_row);
		$sheet->setCellValue('A'.$summary_row, 'Ledger Calculation (Field Executive Perspective)');
		$sheet->setCellValue('A'.($summary_row + 1), 'Credit: Advances paid to FE');
		$sheet->setCellValue('B'.($summary_row + 1), $ledger_summary['credit']);
		$sheet->setCellValue('A'.($summary_row + 2), 'Debit: Claim total spent for company work');
		$sheet->setCellValue('B'.($summary_row + 2), $ledger_summary['debit']);
		$sheet->setCellValue('A'.($summary_row + 3), 'Pending Claims: Excluded from debit ('.$ledger_summary['pending_count'].' claim(s))');
		$sheet->setCellValue('B'.($summary_row + 3), $ledger_summary['pending_amount']);
		$sheet->setCellValue('A'.($summary_row + 4), 'Total Unsettled: Credit - Debit');
		$sheet->setCellValue('B'.($summary_row + 4), $ledger_summary['balance']);
		$sheet->mergeCells('A'.($summary_row + 5).':'.$last_column.($summary_row + 5));
		$sheet->setCellValue('A'.($summary_row + 5), $ledger_summary['result']);
		$sheet->getStyle('A'.$summary_row.':C'.$summary_row)->getFont()->setBold(true);
		$sheet->getStyle('A'.$summary_row.':C'.$summary_row)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('EAF4FB');
		$sheet->getStyle('B'.($summary_row + 1).':B'.($summary_row + 4))->getNumberFormat()->setFormatCode('#,##0.00');
		for ($column = 1; $column <= count($headers); $column++) {
			$sheet->getColumnDimension(Coordinate::stringFromColumnIndex($column))->setWidth(18);
		}
		$sheet->getColumnDimension('E')->setWidth(32);
		$sheet->getColumnDimension($last_column)->setWidth(48);
		if (ob_get_length()) ob_end_clean();
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment; filename="'.$filename.'"');
		header('Cache-Control: max-age=0');
		(new Xlsx($spreadsheet))->save('php://output');
		exit;
	}

	




}
