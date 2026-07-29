<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cre extends CI_Controller {

	public function __construct()
	{
	    parent::__construct();
	    
	     $this->load->library('session');
	    if(! $this->session->userdata('emp_id'))
		return redirect('Logins');
		date_default_timezone_set('Asia/Kolkata');
		$this->load->model('adminmodel');
		$this->load->model('Cre_leads_model', 'cre_leads_model');
		$this->load->library('numbertowords');
	}

	public function index()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$first_day_this_month = date('Y-m-01'); // hard-coded '01' for first day
		$last_day_this_month  = date('Y-m-t');

		$session = $this->adminmodel->view_financial_year();

		/////////////Leads//////////
		$total_leads = $this->db->select('* ')
								 ->from('leads')
								 ->where('lead_emp_id', $emp_id)
								 ->get();
		$data['total_leads'] = $total_leads->num_rows();

		$total_leads_not_acc = $this->db->select('* ')
								 ->from('leads')
								 ->where('lead_emp_id', $emp_id)
								 ->where('lead_cre_accept', '0')
				 				 ->where('lead_excel', '1')
								 ->get();
		$data['total_leads_not_acc'] = $total_leads_not_acc->num_rows();

		$open = $this->db->select('* ')
								 ->from('leads')
								 ->where('lead_emp_id', $emp_id)
								 ->where('lead_sale_done' , '0')
								 ->where('lead_convert_customer' , '0')
								 ->where('lead_closed' , '0')
								 ->get();
		$data['open'] = $open->num_rows();

		$sale_done = $this->db->select('* ')
								 ->from('leads')
								 ->where('lead_emp_id', $emp_id)
								 ->where('lead_sale_done' , '1')
								 ->where('lead_convert_customer' , '1')
								 ->get();
		$data['sale_done'] = $sale_done->num_rows();

		$closed_leads = $this->db->select('* ')
								 ->from('leads')
								 ->where('lead_emp_id', $emp_id)
								 ->where('lead_closed' , '1')
								 ->get();
		$data['closed_leads'] = $closed_leads->num_rows();

		/////////////Demo Assignment//////////
		$demo_pending = $this->db->select('* ')
								 ->from('leads')
								 ->where('lead_emp_id', $emp_id)
								 ->where('lead_send_assign', '1')
								 ->where('lead_demo_done', '0')
								 ->get();
		$data['demo_pending'] = $demo_pending->num_rows();

		$demo_complete = $this->db->select('* ')
								 ->from('leads')
								 ->where('lead_emp_id', $emp_id)
								 ->where('lead_send_assign', '1')
								 ->where('lead_demo_done', '1')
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
								->where('action_status', '0')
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
								->where('action_status', '0')
								->where('action_type', 'CALL')
								->get();
		$data['tommorow_follow'] = $tommorow_follow->num_rows();

		$pending_follow = $this->db->select('* ')
								 ->from('lead_action')
								 ->where('action_receiver', $emp_id)
								->where('action_status', '0')
								->where('action_date <', $now)
								->where('action_type', 'CALL')
								->get();
		$data['pending_follow'] = $pending_follow->num_rows();

		$future_follow = $this->db->select('* ')
								 ->from('lead_action')
								 ->where('action_receiver', $emp_id)								
								->where('action_status', '0')
								->where('action_date >', $now)
								->where('action_type', 'CALL')
								->get();
		$data['future_follow'] = $future_follow->num_rows();

		$today_spoken =  $this->db->select('*')
								->from('lead_action')
								->where('action_receiver', $emp_id)
								->where('action_date', $now)
								->where('action_status', '1')
								->where('action_type', 'CALL')
								->get();
		$data['today_spoken'] = $today_spoken->num_rows();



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
		
		$this->load->view('includes/sidebar-cre', $data);
		$this->load->view('cre/dashboard');
	}

	public function add_lead()
	{	
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$data['zone'] = $this->adminmodel->all_zone();
		
		
		$data['product'] = $this->adminmodel->view_all_products();
		$data['source'] = $this->adminmodel->view_lead_source();
		$data['state'] = $this->adminmodel->all_states();
		$data['reason'] = $this->adminmodel->view_close_reason();
		
		$this->load->view('includes/sidebar-cre', $data);
		$this->load->view('cre/add_lead');
	}

	public function edit_lead($lead_id)
	{	
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$data['zone'] = $this->adminmodel->all_zone();
		
		
		$data['product'] = $this->adminmodel->view_all_products();
		$data['source'] = $this->adminmodel->view_lead_source();
		$data['state'] = $this->adminmodel->all_states();
		$data['reason'] = $this->adminmodel->view_close_reason();

		$data['lead'] = $this->adminmodel->view_lead_single($lead_id);
		
		$this->load->view('includes/sidebar-cre', $data);
		$this->load->view('cre/edit_lead');
	}

	/**
	 * Previous non-AJAX implementation retained temporarily as a rollback reference.
	 * It loads every lead before rendering, so it is not used by the new browser.
	 */
	public function my_leads_legacy()
	{	
		/*$emp_id = $this->session->userdata('emp_id');
		$date = date("Y-m-d");
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$data['data'] = $this->adminmodel->view_leads($emp_id);
		$data['reason'] = $this->adminmodel->view_close_reason();
		
		$this->load->view('includes/sidebar-cre', $data);
		$this->load->view('cre/view_leads', $data);*/

		$emp_id = $this->session->userdata('emp_id');
	    // 1. Single query to get all leads
	    $leads    = $this->adminmodel->get_all_leads($emp_id);
	    $lead_ids = array_column((array) $leads, 'lead_id');
	 
	    // 2. Three batch queries instead of 3 × N individual queries
	    $customer_map  = [];
	    $transport_map = [];
	    $followup_map  = [];
	 
	    if (!empty($lead_ids)) {
	        $customers  = $this->adminmodel->get_customers_by_leads($lead_ids);
	        $transports = $this->adminmodel->get_transports_by_leads($lead_ids);
	        $followups  = $this->adminmodel->get_last_followups_by_leads($lead_ids);
	 
	        // Key each result by lead_id for O(1) lookup in the view
	        foreach ((array) $customers  as $row) $customer_map[$row->cus_lead_id]  = $row;
	        foreach ((array) $transports as $row) $transport_map[$row->t_lead_id] = $row;
	        foreach ((array) $followups  as $row) $followup_map[$row->action_lead_id]  = $row;
	    }
	 	$this->load->view('includes/sidebar-cre');
	    $this->load->view('cre/view_leads', [
	        'data'          => $leads,
	        'customer_map'  => $customer_map,
	        'transport_map' => $transport_map,
	        'followup_map'  => $followup_map,
	        'reason'        => $this->adminmodel->get_close_reasons(),
	    ]);

	}

	/**
	 * Renders the initial View Leads page shell.
	 * DataTables fetches the actual lead rows later from leads_data() via AJAX.
	 */
	public function my_leads()
	{
		$emp_id = (int) $this->session->userdata('emp_id');
		$data = [
			'mode' => 'all',
			'counts' => $this->cre_leads_model->get_status_counts($emp_id),
			'reason' => $this->adminmodel->get_close_reasons(),
		];

		$this->load->view('includes/sidebar-cre', $data);
		$this->load->view('cre/view_leads', $data);
	}

	/**
	 * DataTables AJAX endpoint.
	 * Returns one filtered/sorted page of leads as JSON for the signed-in employee.
	 */
	public function leads_data()
	{
		$emp_id = (int) $this->session->userdata('emp_id');
		if (!$emp_id) {
			return $this->output->set_status_header(401)->set_content_type('application/json')
				->set_output(json_encode(['error' => 'Session expired']));
		}

		$draw = max(0, (int) $this->input->get('draw'));
		$start = max(0, (int) $this->input->get('start'));
		$requested_length = (int) $this->input->get('length');
		$length = $requested_length > 0 ? min($requested_length, 100) : 25;
		$search = trim((string) $this->input->get('q'));
		$status = trim((string) $this->input->get('status'));
		$order_by = (string) $this->input->get('order_by');
		$order_by = in_array($order_by, ['lead_id', 'own_name', 'lead_date', 'lead_pro_name', 'lead_closed', 'lead_demo_done', 'last_follow_up'], true) ? $order_by : 'lead_id';
		$order_dir = strtolower((string) $this->input->get('order_dir')) === 'asc' ? 'ASC' : 'DESC';

		$records_total = $this->cre_leads_model->count_all_for_employee($emp_id);
		$records_filtered = $this->cre_leads_model->count_filtered($emp_id, $search, $status);
		$leads = $this->cre_leads_model->get_page($emp_id, $start, $length, $search, $status, $order_by, $order_dir);
		$lead_ids = array_map(static function ($lead) { return (int) $lead->lead_id; }, $leads);
		$customer_map = [];
		$transport_map = [];
		$followup_map = [];
		if ($lead_ids) {
			foreach ($this->adminmodel->get_customers_by_leads($lead_ids) as $customer) $customer_map[$customer->cus_lead_id] = $customer;
			foreach ($this->adminmodel->get_transports_by_leads($lead_ids) as $transport) $transport_map[$transport->t_lead_id] = $transport;
			foreach ($this->adminmodel->get_last_followups_by_leads($lead_ids) as $followup) $followup_map[$followup->action_lead_id] = $followup;
		}

		$rows = [];
		foreach ($leads as $lead) {
			$id = (int) $lead->lead_id;
			$customer = isset($customer_map[$id]) ? $customer_map[$id] : null;
			$transport = isset($transport_map[$id]) ? $transport_map[$id] : null;
			$followup = isset($followup_map[$id]) ? $followup_map[$id] : null;
			$rows[] = [
				'id' => $id, 'name' => html_escape($lead->own_name), 'phone' => html_escape($lead->own_phone),
				'phone2' => html_escape($lead->own_phone2), 'email' => html_escape($lead->own_email),
				'address' => html_escape($lead->lead_address), 'pincode' => html_escape($lead->lead_pincode),
				'state' => html_escape($lead->state_name), 'city' => html_escape($lead->city_name), 'town' => html_escape($lead->town_name),
				'source' => html_escape($lead->lead_source), 'product' => html_escape($lead->lead_pro_name),
				'using' => html_escape($lead->lead_using_ro), 'old_brand' => html_escape($lead->lead_old_brand),
				'type' => html_escape($lead->lead_type), 'date' => html_escape($lead->lead_date),
				'remark' => html_escape($lead->lead_remark), 'close_rmk' => html_escape($lead->lead_close_remark),
				'demo_rmk' => html_escape($lead->lead_demo_remark), 'follow' => $followup ? html_escape($followup->action_date) : null,
				'cus_id' => $customer ? (int) $customer->cus_id : null, 'trans_id' => $transport ? (int) $transport->trans_id : null,
				'f' => ['closed' => $lead->lead_closed === '1', 'sale' => $lead->lead_sale_done === '1',
					'convert' => $lead->lead_convert_customer === '1', 'assign' => $lead->lead_send_assign === '1',
					'demo' => (string) $lead->lead_demo_done, 'trans' => $transport !== null],
			];
		}

		return $this->output->set_content_type('application/json')->set_output(json_encode([
			'draw' => $draw, 'recordsTotal' => $records_total, 'recordsFiltered' => $records_filtered, 'data' => $rows,
		]));
	}

	/**
	 * Small JSON health check used only when the DataTables request fails.
	 * It distinguishes a missing endpoint from a data/query error.
	 */
	public function leads_ping()
	{
		return $this->output->set_content_type('application/json')->set_output(json_encode(['engine' => true]));
	}

	/**
	 * Downloads a CSV containing every lead matching the current table search,
	 * status filter, and sort selection. This is a normal browser download,
	 * not a DataTables AJAX response.
	 */
	public function leads_export()
	{
		$emp_id = (int) $this->session->userdata('emp_id');
		if (!$emp_id) {
			return redirect('Logins');
		}

		$search = trim((string) $this->input->get('q'));
		$status = trim((string) $this->input->get('status'));
		$order_by = (string) $this->input->get('order_by');
		$order_by = in_array($order_by, ['lead_id', 'own_name', 'lead_date', 'lead_pro_name', 'lead_closed', 'lead_demo_done', 'last_follow_up'], true) ? $order_by : 'lead_id';
		$order_dir = strtolower((string) $this->input->get('order_dir')) === 'asc' ? 'ASC' : 'DESC';
		$leads = $this->cre_leads_model->get_export_rows($emp_id, $search, $status, $order_by, $order_dir);

		$stream = fopen('php://temp', 'r+');
		fwrite($stream, "\xEF\xBB\xBF"); // UTF-8 BOM: Excel opens Indian-language text correctly.
		fputcsv($stream, [
			'Lead ID', 'Name', 'Phone', 'Secondary Phone', 'Email', 'Product',
			'Status', 'Demo Status', 'Lead Date', 'State', 'City', 'Town',
			'Address', 'Pincode', 'Lead Source', 'Using Water Purifier',
			'Old Brand', 'Lead Type', 'Close Reason', 'Demo Remark', 'Remark',
		]);

		foreach ($leads as $lead) {
			$status_label = $lead->lead_closed === '1' ? 'Closed'
				: (($lead->lead_sale_done === '1' || $lead->lead_convert_customer === '1') ? 'Sale Done' : 'Open');
			$demo_label = $lead->lead_demo_done === '1' ? 'Complete'
				: ($lead->lead_demo_done === '0' ? ($lead->lead_send_assign === '1' ? 'Requested' : 'Not Initiated') : 'Cancelled');
			fputcsv($stream, [
				$lead->lead_id, $lead->own_name, $lead->own_phone, $lead->own_phone2,
				$lead->own_email, $lead->lead_pro_name, $status_label, $demo_label,
				$lead->lead_date, $lead->state_name, $lead->city_name, $lead->town_name,
				$lead->lead_address, $lead->lead_pincode, $lead->lead_source,
				$lead->lead_using_ro, $lead->lead_old_brand, $lead->lead_type,
				$lead->lead_close_remark, $lead->lead_demo_remark, $lead->lead_remark,
			]);
		}

		rewind($stream);
		$csv = stream_get_contents($stream);
		fclose($stream);
		$filename = 'leads-' . date('Y-m-d-His') . '.csv';

		return $this->output->set_content_type('text/csv; charset=UTF-8')
			->set_header('Content-Disposition: attachment; filename="' . $filename . '"')
			->set_output($csv);
	}

	public function my_leads_uploaded_not_accepted()
	{	
		$emp_id = $this->session->userdata('emp_id');
		$date = date("Y-m-d");
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$data['data'] = $this->adminmodel->view_leads_emp_uploaded_not_accepted($emp_id);
		$data['reason'] = $this->adminmodel->view_close_reason();
		
		$this->load->view('includes/sidebar-cre', $data);
		$this->load->view('cre/view_leads_accept', $data);
	}

	public function accpet_leads()
	{
		$leads = $this->input->post('items');

		foreach ($leads as $lead_id) {
			$this->adminmodel->accpet_leads($lead_id);
		}

		redirect('cre/my_leads_uploaded_not_accepted');
	}

	public function my_leads_uploaded_accepted()
	{	
		/*$emp_id = $this->session->userdata('emp_id');
		$date = date("Y-m-d");
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$data['data'] = $this->adminmodel->view_leads_emp_uploaded_accepted($emp_id);
		$data['reason'] = $this->adminmodel->view_close_reason();
		
		$this->load->view('includes/sidebar-cre', $data);
		$this->load->view('cre/view_leads', $data);*/


		$emp_id = $this->session->userdata('emp_id');
	    // 1. Single query to get all leads
	    $leads    = $this->adminmodel->view_leads_emp_uploaded_accepted($emp_id);
	    $lead_ids = array_column((array) $leads, 'lead_id');
	 
	    // 2. Three batch queries instead of 3 × N individual queries
	    $customer_map  = [];
	    $transport_map = [];
	    $followup_map  = [];
	 
	    if (!empty($lead_ids)) {
	        $customers  = $this->adminmodel->get_customers_by_leads($lead_ids);
	        $transports = $this->adminmodel->get_transports_by_leads($lead_ids);
	        $followups  = $this->adminmodel->get_last_followups_by_leads($lead_ids);
	 
	        // Key each result by lead_id for O(1) lookup in the view
	        foreach ((array) $customers  as $row) $customer_map[$row->cus_lead_id]  = $row;
	        foreach ((array) $transports as $row) $transport_map[$row->t_lead_id] = $row;
	        foreach ((array) $followups  as $row) $followup_map[$row->action_lead_id]  = $row;
	    }
	 	$this->load->view('includes/sidebar-cre');
	    $this->load->view('cre/view_leads_uploaded_accepted', [
	        'data'          => $leads,
	        'customer_map'  => $customer_map,
	        'transport_map' => $transport_map,
	        'followup_map'  => $followup_map,
	        'reason'        => $this->adminmodel->get_close_reasons(),
	    ]);
	}

	public function my_leads_all_data()
	{	
		$emp_id = $this->session->userdata('emp_id');
		$date = date("Y-m-d");
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$data['data'] = $this->adminmodel->view_leads_all_data();
		$data['reason'] = $this->adminmodel->view_close_reason();
		
		$this->load->view('includes/sidebar-cre', $data);
		$this->load->view('cre/view_leads', $data);
	}

	public function demo_requested()
	{	
		$emp_id = $this->session->userdata('emp_id');
		$date = date("Y-m-d");
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$data['data'] = $this->adminmodel->view_leads_demo_requested($emp_id);
		$data['reason'] = $this->adminmodel->view_close_reason();
		
		$this->load->view('includes/sidebar-cre', $data);
		$this->load->view('cre/view_leads', $data);
	}

	public function demo_completed()
	{	
		$emp_id = $this->session->userdata('emp_id');
		$date = date("Y-m-d");
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$data['data'] = $this->adminmodel->view_leads_demo_complete($emp_id);
		$data['reason'] = $this->adminmodel->view_close_reason();
		
		$this->load->view('includes/sidebar-cre', $data);
		$this->load->view('cre/view_leads', $data);
	}

	public function add_action($lead_id)
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$data['lead_id'] = $lead_id;
		
		$data['all_emp'] = $this->adminmodel->all_emp_bdm();

		$data['status'] = $this->adminmodel->lead_status($lead_id);
		$data['remark'] = $this->adminmodel->lead_action_data($lead_id);

		$this->load->view('includes/sidebar-cre', $data);
		$this->load->view('cre/add_action', $data);
	}

	public function lead_status($lead_id)
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		$data['status'] = $this->adminmodel->lead_status($lead_id);
		$data['remark'] = $this->adminmodel->lead_action_data($lead_id);

		$data['demo'] = $this->adminmodel->lead_demo_data($lead_id);
		
		$this->load->view('includes/sidebar-cre', $data);
		$this->load->view('cre/lead_status', $data);
	}

	public function send_to_assign($lead_id)
	{
		$emp_id = $this->session->userdata('emp_id');
		$action_type = $this->input->post('action');
			$action_text = $this->input->post('message');
			$action_receiver = $this->input->post('receiver');
			$action_date = $this->input->post('date');
			$action_time = $this->input->post('timing');
			$lead_id = $this->input->post('lead_id');
			$action_status = '0';

			$action_id = $this->input->post('action_id');
			if($action_id)
			{
				$this->adminmodel->complete_lead_action($action_id, $action_text);
			}
			
			if ($this->adminmodel->add_action($action_type, $action_text, $action_receiver, $action_date, $action_time, $action_status, $emp_id, $lead_id)) 
			{	

				$this->adminmodel->send_to_assign($lead_id);
				$this->session->set_flashdata('message' , 'Notification Added Successfully');
				if(!empty($_SERVER['HTTP_REFERER'])){
			    	redirect($_SERVER['HTTP_REFERER']);
				}
			}
			else
			{
				$this->session->set_flashdata('message', 'Error in adding notification');
				if(!empty($_SERVER['HTTP_REFERER'])){
			    	redirect($_SERVER['HTTP_REFERER']);
				}
			}		
	}

	public function send_to_assign_self_demo($lead_id)
	{

		$emp_id = $this->session->userdata('emp_id');
		$action_type = $this->input->post('action');
			$action_text = $this->input->post('message');
			$action_receiver = $this->input->post('receiver');
			$action_date = $this->input->post('date');
			$action_time = $this->input->post('timing');
			$lead_id = $this->input->post('lead_id');
			$action_status = '0';

			$action_id = $this->input->post('action_id');
			if($action_id)
			{
				$this->adminmodel->complete_lead_action($action_id, $action_text);
			}
			
			if ($insert_id = $this->adminmodel->add_action1($action_type, $action_text, $action_receiver, $action_date, $action_time, $action_status, $emp_id, $lead_id)) 
			{	
				print_r($insert_id);
				print_r($emp_id);
				

				$this->adminmodel->send_to_assign($lead_id);
				if ($this->adminmodel->update_action($insert_id, $emp_id)) 
					{
						$this->adminmodel->add_lead_action_emp($insert_id, $emp_id);
						$this->session->set_flashdata('message' , 'Notification Added Successfully');
						if(!empty($_SERVER['HTTP_REFERER'])){
					    	redirect($_SERVER['HTTP_REFERER']);
						}
					}
					else
					{
						$this->session->set_flashdata('message', 'Error in adding notification');
						if(!empty($_SERVER['HTTP_REFERER'])){
					    	redirect($_SERVER['HTTP_REFERER']);
						}
					}
				$this->session->set_flashdata('message' , 'Notification Added Successfully');
				if(!empty($_SERVER['HTTP_REFERER'])){
			    	redirect($_SERVER['HTTP_REFERER']);
				}
			}
			else
			{
				$this->session->set_flashdata('message', 'Error in adding notification');
				if(!empty($_SERVER['HTTP_REFERER'])){
			    	redirect($_SERVER['HTTP_REFERER']);
				}
			}		
	}

	public function close_lead_data($lead_id)
	{
		$close_reason = $this->input->post('close_reason');
		$pending_follow = $this->adminmodel->lead_action_pending_of_lead($lead_id);


		if ($pending_follow) {
			$this->session->set_flashdata('message' , 'Close Followups First');
					if(!empty($_SERVER['HTTP_REFERER'])){
						redirect($_SERVER['HTTP_REFERER']);
					}
		}
		else
		{

			if ($this->adminmodel->close_lead($lead_id, $close_reason)) 
			{
				$this->session->set_flashdata('message' , 'Data Added Successfully');
					if(!empty($_SERVER['HTTP_REFERER'])){
						redirect($_SERVER['HTTP_REFERER']);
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
		
	}













	public function today_follow()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d');
		$data['remark'] = $this->adminmodel->lead_action($now, $emp_id);
		$data['reason'] = $this->adminmodel->view_close_reason();
		
		$this->load->view('includes/sidebar-cre', $data);
		$this->load->view('cre/follow_up', $data);
	}

	public function tomm_follow()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d');
		$tom = date('Y-m-d', strtotime($now . ' +1 day'));
		$data['remark'] = $this->adminmodel->lead_action($tom, $emp_id);
		$data['reason'] = $this->adminmodel->view_close_reason();
		
		$this->load->view('includes/sidebar-cre', $data);
		$this->load->view('cre/follow_up', $data);
	}

	public function all_follow()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		$data['remark'] = $this->adminmodel->lead_action_future_of_emp_call($emp_id);
		$data['reason'] = $this->adminmodel->view_close_reason();
		
		$this->load->view('includes/sidebar-cre', $data);
		$this->load->view('cre/follow_up', $data);
	}

	public function pending_follow()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		$data['remark'] = $this->adminmodel->lead_action_pending_of_emp_call($emp_id);
		$data['reason'] = $this->adminmodel->view_close_reason();
		
		$this->load->view('includes/sidebar-cre', $data);
		$this->load->view('cre/follow_up', $data);
	}


	public function pending_demo()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		$data['remark'] = $this->adminmodel->lead_action_pending_of_emp($emp_id);
		$data['reason'] = $this->adminmodel->view_close_reason();

		
		$this->load->view('includes/sidebar-cre', $data);
		$this->load->view('cre/demo', $data);
	}

	public function completed_demo()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		$data['remark'] = $this->adminmodel->lead_action_completed_of_emp($emp_id);
		$data['reason'] = $this->adminmodel->view_close_reason();

		
		$this->load->view('includes/sidebar-cre', $data);
		$this->load->view('cre/demo', $data);
	}

	public function complete_lead_action_demo($action_id)
	{
		$remark = $this->input->post('remark');

		
		$tank_capacity = $this->input->post('tank_capacity');
		$time_taken_tank = $this->input->post('time_taken_tank');
		$time_taken_bucket = $this->input->post('time_taken_bucket');
		$sump_motor = $this->input->post('sump_motor');
		$pipe_line = $this->input->post('pipe_line');
		$tds = $this->input->post('tds');
		$iron_content = $this->input->post('iron_content');
		$water_testing = $this->input->post('water_testing');
		$power_connection = $this->input->post('power_connection');
		$fitting = $this->input->post('fitting');
		$dust = $this->input->post('dust');
		$color_of_water = $this->input->post('color_of_water'); 
		$smell = $this->input->post('smell'); 
		$construction = $this->input->post('construction'); 
		$motor = $this->input->post('motor'); 

		if ($this->adminmodel->complete_lead_action($action_id, $remark)) 
		{	
			$lead = $this->adminmodel->view_action_single($action_id);

			$this->adminmodel->add_lead_demo_data($lead->action_lead_id, $action_id, $tank_capacity, $time_taken_tank, $time_taken_bucket, $sump_motor, $pipe_line, $tds, $iron_content, $water_testing, $power_connection, $fitting, $dust, $color_of_water, $smell, $construction, $motor );
			
			$this->adminmodel->update_lead_demo_done($lead->action_lead_id, $remark);
			$this->session->set_flashdata('message' , ' Updated Successfully');
				if(!empty($_SERVER['HTTP_REFERER'])){
				redirect($_SERVER['HTTP_REFERER']);
				}
		} else {
			$this->session->set_flashdata('message' , ' Error');
				if(!empty($_SERVER['HTTP_REFERER'])){
				redirect($_SERVER['HTTP_REFERER']);
				}
		}
	}


	public function complete_lead_action_follow_up($action_id)
	{
		$remark = $this->input->post('remark');
		if ($this->adminmodel->complete_lead_action($action_id, $remark)) 
		{	
			$lead = $this->adminmodel->view_action_single($action_id);

			$close_reason = $this->input->post('close_reason');
			$pending_follow = $this->adminmodel->lead_action_pending_of_lead($lead->lead_id);

			

			if ($pending_follow) {
				$this->session->set_flashdata('message' , 'Close Followups First');
						if(!empty($_SERVER['HTTP_REFERER'])){
							redirect($_SERVER['HTTP_REFERER']);
						}
			}
			else
			{

				if ($this->adminmodel->close_lead($lead->lead_id, $close_reason)) 
				{
					$this->session->set_flashdata('message' , 'Data Added Successfully');
						if(!empty($_SERVER['HTTP_REFERER'])){
							redirect($_SERVER['HTTP_REFERER']);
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

		} 
		else {
			$this->session->set_flashdata('message' , ' Error');
				if(!empty($_SERVER['HTTP_REFERER'])){
				redirect($_SERVER['HTTP_REFERER']);
				}
		}
	}



	public function complete_lead_action_follow_up_and_convert_to_cus($action_id)
	{
		$remark = $this->input->post('remark');
		if ($this->adminmodel->complete_lead_action($action_id, $remark)) 
		{	
			$lead = $this->adminmodel->view_action_single($action_id);
			$this->session->set_flashdata('message' , ' Updated Successfully. Please Complete the Order Otherwise Data Will be lost');
			
			redirect('cre/add_transport_of_lead/'.$lead->lead_id);
		} 
		else {
			$this->session->set_flashdata('message' , ' Error');
				if(!empty($_SERVER['HTTP_REFERER'])){
				redirect($_SERVER['HTTP_REFERER']);
				}
		}
	}












	public function mark_sale_done($lead_id)
	{
		if ($this->adminmodel->mark_sale_done($lead_id)) 
		{	
			$this->adminmodel->mark_lead_convert_customer($lead_id);
			$this->session->set_flashdata('message' , ' Updated Successfully');
				if(!empty($_SERVER['HTTP_REFERER'])){
				redirect($_SERVER['HTTP_REFERER']);
				}
		} else {
			$this->session->set_flashdata('message' , ' Error');
				if(!empty($_SERVER['HTTP_REFERER'])){
				redirect($_SERVER['HTTP_REFERER']);
				}
		}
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

	





	public function add_transport()
	{
		$emp_id = $this->session->userdata('emp_id');
		$emp = $this->adminmodel->view_single_emp($emp_id);;

		/*print_r($emp->emp_role);
		exit;*/

		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$data['admin'] = $this->adminmodel->admin_detail();
		$data['product'] = $this->adminmodel->view_all_products_active();
		$data['spares'] = $this->adminmodel->view_all_spares();

		$data['state'] = $this->adminmodel->all_states();
		
		$data['lead'] = $this->adminmodel->all_leads_not_customer_of_emp($emp_id);
		$data['order_count'] = $this->adminmodel->pickup_count();

		$data['single_lead'] = NULL;
		
		$this->load->view('includes/sidebar-cre', $data);
		$this->load->view('cre/create_transport', $data);
	}


	public function add_transport_of_lead($lead_id)
	{
		$emp_id = $this->session->userdata('emp_id');
		$emp = $this->adminmodel->view_single_emp($emp_id);;

		

		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$data['admin'] = $this->adminmodel->admin_detail();
		$data['product'] = $this->adminmodel->view_all_products_active();
		$data['spares'] = $this->adminmodel->view_all_spares();

		$data['state'] = $this->adminmodel->all_states();
		
		$data['lead'] = $this->adminmodel->all_leads_not_customer_of_emp($emp_id);
		$data['order_count'] = $this->adminmodel->pickup_count();

		$data['single_lead'] = $this->adminmodel->view_lead_single($lead_id);

		$pending_follow = $this->adminmodel->lead_action_pending_of_lead($lead_id);

		if ($pending_follow) {
			$this->session->set_flashdata('message' , 'Close Followups First');
					if(!empty($_SERVER['HTTP_REFERER'])){
						redirect($_SERVER['HTTP_REFERER']);
					}
		}
		else
		{
			$this->load->view('includes/sidebar-cre', $data);
			$this->load->view('cre/create_transport', $data);
		}
		
		
	}

	public function view_transport()
	{
		$data['order_count'] = $this->adminmodel->pickup_count();
		$session = $this->adminmodel->view_financial_year();
		$emp_id = $this->session->userdata('emp_id');
		$today = date("Y-m-d");
		$date = date('Y-m-d', strtotime('-45 days'));
		$d = $this->db->select('*')
						->from('transport')
						->join('state', 'state.state_id = transport.t_state', 'left')
						->join('service_provider', 'service_provider.sp_id = transport.t_sp_id','left')
						->join('dealer', 'dealer.deal_id = transport.t_dis_id','left')
						->join('bill', 'bill.bill_trans_id = transport.trans_id', 'left')
						->join('dispatch_source', 'dispatch_source.ds_id = transport.t_source', 'left')
						->join('emp', 'emp.emp_id = transport.t_source', 'left')
						->join('leads', 'leads.lead_id = transport.t_lead_id', 'left')
						->order_by('trans_id', 'DESC')
						->where('t_date >=', $date)
						//->where('t_date <=', $today)
						->where('t_source', $emp_id)
						->get();
		$data['transport'] = $d->result();
		$this->load->view('includes/sidebar-cre');
		$this->load->view('cre/view_transport', $data);
	}

	public function view_my_trasnport($offset = 0, $limit = 10)
	{
		$session = $this->adminmodel->view_financial_year();
		$emp_id = $this->session->userdata('emp_id');
		$today = date("Y-m-d");
		$date = date('Y-m-d', strtotime('-45 days'));
		$d = $this->db->select('*')
						->from('transport')
						->join('state', 'state.state_id = transport.t_state', 'left')
						->join('service_provider', 'service_provider.sp_id = transport.t_sp_id','left')
						->join('dealer', 'dealer.deal_id = transport.t_dis_id','left')
						->join('bill', 'bill.bill_trans_id = transport.trans_id', 'left')
						->join('dispatch_source', 'dispatch_source.ds_id = transport.t_source', 'left')
						->join('emp', 'emp.emp_id = transport.t_source', 'left')
						->order_by('trans_id', 'DESC')
						->where('t_date >=', $date)
						//->where('t_date <=', $today)
						->limit($limit, $offset)
						->where('t_source', $emp_id)
						->get();
		$data['transport'] = $d->result();

		$this->load->view('cre/data/view_my_transport', $data);
	}


	public function add_transport_data()
	{
		$this->load->library('form_validation');
		$this->form_validation->set_rules('date' , 'Content' , 'required');
		if(! $this->session->userdata('emp_id'))
		return redirect('Logins/login');
		$source = $this->session->userdata('emp_id');

		$from = $this->input->post('from');
		$send_to = $this->input->post('send_to');
		$consignor = $this->input->post('consignor');
		
		
		
		$bill = $this->input->post('bill');
		$date = $this->input->post('date');
		$trans_no = $this->input->post('trans_no');
		$trans_name = $this->input->post('trans_name');
		$transport = $this->input->post('transport');
		$himali = $this->input->post('himali');
		$labour = $this->input->post('labour');
		$transporter = $this->input->post('transporter');
		$pay_term = $this->input->post('pay_term');

		$lr = $this->input->post('lr');

		
		$bill_to_one = $this->input->post('bill_to');

		$dis_id = $this->input->post('dist');
		$sp_id = $this->input->post('service');

		$cartons = $this->input->post('cartons');
		$remark = $this->input->post('remark');

		
		$product = $this->input->post('product');
		$quantity_pro = $this->input->post('quantity_pro');
		$price_pro = $this->input->post('price_pro');

		$spare = $this->input->post('spare');
		$quantity_spare = $this->input->post('quantity_spare');
		$price_spare = $this->input->post('price_spare');

		$lead_id = $this->input->post('lead');

		if ($bill_to_one == '1') {
			$lead = $this->adminmodel->view_lead_single($lead_id);
			$consignee = $lead->own_name;
			$mobile = $lead->own_phone;
			$address = $lead->lead_address;
			$state = $lead->lead_state;
			$pincode = $lead->lead_pincode;
		} else {
			$consignee = $this->input->post('consignee');
			$mobile = $this->input->post('mobile');
			$address = $this->input->post('address');
			$state = $this->input->post('state');
			$pincode = $this->input->post('pincode');
		}

		$bill_to = '3';	

		$this->adminmodel->mark_lead_convert_customer($lead_id);
		$this->adminmodel->mark_sale_done($lead_id);
		/*print_r($lead_id);
		exit;*/

		if($this->form_validation->run() == TRUE)
		{	
			$insert_id = $this->adminmodel->add_product_dispatch_cre($from, $send_to, $consignor, $consignee, $mobile, $address, $state, $pincode, $bill,$date, $trans_no, $trans_name, $transport, $himali, $labour, $transporter, $lr, $bill_to, $dis_id, $sp_id, $cartons, $remark, $source, $pay_term, $lead_id);
			if($insert_id)
			{
				
				$this->adminmodel->add_transport_amount($insert_id);

				if (!empty($product[0]))
				{
					for ($i=0; $i < count($product) ; $i++) 
					{
						$upload[$i]['tp_trans_id'] = $insert_id;
						$upload[$i]['tp_pro_id'] = $product[$i];
			            $upload[$i]['tp_quan'] = $quantity_pro[$i];
			            $upload[$i]['tp_price'] = $price_pro[$i];
			            $upload[$i]['tp_value'] = (int)$price_pro[$i] * (int)$quantity_pro[$i];
					}
					$this->adminmodel->add_product_dispatch_products($upload);
				}
				if (!empty($spare[0])) 
				{
					for ($i=0; $i < count($spare) ; $i++) 
					{
						$upload1[$i]['ts_trans_id'] = $insert_id;
						$upload1[$i]['ts_spare_id'] = $spare[$i];
			            	$upload1[$i]['ts_quan'] = $quantity_spare[$i];
			            	$upload1[$i]['ts_price'] = $price_spare[$i];
			            	$upload1[$i]['ts_value'] = (int)$price_spare[$i] * (int)$quantity_spare[$i];
					}
					$this->adminmodel->add_product_dispatch_spare($upload1);
				}
				

				$this->session->set_flashdata('message' , 'Data Added Successfully');
				
				redirect('cre/edit_transport/'.$insert_id);
				
				

				
			}
			else
			{
				$this->session->set_flashdata('error', 'Error in adding data');
				if(!empty($_SERVER['HTTP_REFERER'])){
				redirect($_SERVER['HTTP_REFERER']);
				}
			}
		}
	}


	public function edit_transport($trans_id)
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

		$data['order_count'] = $this->adminmodel->pickup_count();

		$data['ta'] = $this->adminmodel->view_transport_amount($trans_id);

		if ($transport->t_final == '1') {
			redirect('cre/view_transport_single/'.$transport->trans_id);
		} else {
			$this->load->view('includes/sidebar-cre');
			$this->load->view('sales/edit_transport', $data);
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

		$this->load->view('includes/sidebar-cre');
		$this->load->view('sales/view_transport_single', $data);
	}

	public function view_transport_between_dates()
	{
		$emp_id = $this->session->userdata('emp_id');

		$data['transport'] = NULL;

		$this->load->view('includes/sidebar-cre');
		$this->load->view('cre/view_transport_between_dates', $data);
	}


	public function view_transport_between_dates_data()
	{
		$emp_id = $this->session->userdata('emp_id');

		$sdate = $this->input->post('sdate');
		$edate = $this->input->post('edate'); 

		$data['transport'] = $this->adminmodel->view_orders_between_dates_single_sales_emp($emp_id, $sdate, $edate);

		/*echo "<pre>";
		print_r($data['transport']);
		exit;*/

		$this->load->view('includes/sidebar-cre');
		$this->load->view('cre/view_transport_between_dates', $data);
	}

	public function convert_to_customer($trans_id)
	{
		$trans = $this->adminmodel->view_product_dispatch_single($trans_id);
		$remark = $this->input->post('remark');

		$phone = $trans->t_consignee_mobile;

		/*$check = $this->adminmodel->view_customer_by_phone($phone);*/

		$check = "Great";

		if ($check != "Great") {
			$this->session->set_flashdata('message' , ' Phone already registered');
				if(!empty($_SERVER['HTTP_REFERER'])){
				redirect($_SERVER['HTTP_REFERER']);
				}
		} 
		else 
		{
			if($this->adminmodel->add_customer_convert($trans->t_consignee, $trans->t_consignee_mobile, $trans->t_address , $trans->t_state, $trans->t_pincode, $trans->trans_id, $remark ))
			{
				$this->session->set_flashdata('message' , ' Customer Added Successfully');
				if(!empty($_SERVER['HTTP_REFERER'])){
				redirect($_SERVER['HTTP_REFERER']);
				}
			}
		}
	}


	public function add_claim()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		$data['remark'] = $this->adminmodel->lead_action_completed_of_emp($emp_id);
		$data['reason'] = $this->adminmodel->view_close_reason();

		
		$this->load->view('includes/sidebar-cre', $data);
		$this->load->view('cre/add_claim', $data);
	}

	public function add_claim_for_single_demo($action_id)
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		$data['remark'] = $this->adminmodel->lead_action_completed_of_emp($emp_id);
		$data['not'] = $this->adminmodel->view_action_single($action_id);

		$data['claim_items'] = $this->adminmodel->view_cre_claim_items($action_id);
   		$data['claim_sum'] = $this->adminmodel->view_cre_claim_items_sum($action_id);

		
		$this->load->view('includes/sidebar-cre', $data);
		$this->load->view('cre/add_claim_for_single_demo', $data);
	}

	public function view_claim()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		
		$data['reason'] = $this->adminmodel->view_close_reason();
		$data['claims'] = $this->adminmodel->view_cre_claim($emp_id);

		
		$this->load->view('includes/sidebar-cre', $data);
		$this->load->view('cre/view_claim', $data);
	}


	




}
