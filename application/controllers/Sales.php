<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sales extends CI_Controller {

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

		$first_day_this_month = date('Y-m-01'); // hard-coded '01' for first day
		$last_day_this_month  = date('Y-m-t');

		$session = $this->adminmodel->view_financial_year();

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
                                             
                                             

		$this->load->view('includes/sidebar-sales', $data);
		$this->load->view('sales/dashboard', $data);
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
		
		if ($emp->emp_role == '6') {
			$data['dealer'] = $this->adminmodel->view_distributor_all_active();
		} else {
			$data['dealer'] = $this->adminmodel->view_dealer_all_active();
		}
		
		$data['service'] = $this->adminmodel->view_all_service_pro_active();
		$data['order_count'] = $this->adminmodel->pickup_count();
		
		$this->load->view('includes/sidebar-sales', $data);
		$this->load->view('sales/create_transport', $data);
	}

	public function view_transport()
	{
		$data['order_count'] = $this->adminmodel->pickup_count();
		$this->load->view('includes/sidebar-sales');
		$this->load->view('sales/view_transport', $data);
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

		$this->load->view('sales/data/view_my_transport', $data);

		/*$html = '';
		foreach ($dd as $data ) {
			$html.=	'<tr>';

            	$html.= '<td>'.$data->trans_id.'</td>';

				$html.= '<td><a href="'.base_url("sales/edit_transport/$data->trans_id").'" class="btn btn-sm btn-primary me-3" '. $data->trans_id .'">View</a></td>';
				$html.= '<td>'. $data->emp_name.'</td>';
				$html.= '<td>'. date("d-m-Y", strtotime($data->t_datetime)).'</td>';
				$html.= '<td>'. date("d-m-Y", strtotime($data->t_date)) .'</td>';
				if ($data->t_pack_start == '0') {
					$html.= '<td><span  class="btn btn-sm btn-danger me-3">Processing Not Started</span></td>';
				} elseif ($data->t_pack_start == '1' && $data->t_pack_end == '0' && $data->t_dc_print = '0') {
					$html.= '<td><span  class="btn btn-sm btn-warning me-3">Under Process</span></td>';
				} else {
					$html.= '<td><span  class="btn btn-sm btn-success me-3">Complete</span></td>';
				}

                if ($data->t_consignee == '0' && $data->t_dis =="0" ) { 
                     $html.= '<td><b>SP - </b>'. $data->sp_company.'</td>';
                     $html.= '<td>'.$data->sp_phone .'</td>';
                     $html.= '<td>'.$data->sp_address .'</td>';
                     $html.= '<td></td>';
                     $html.= '<td>'.$data->sp_pincode.'</td>';
				} elseif ($data->t_consignee == '0' && $data->t_sp =="0") { 
					 $html.= '<td><b>DIS - </b>'. $data->deal_company .'</td>';
                     $html.= '<td>'. $data->deal_phone .'</td>';
                     $html.= '<td>'. $data->deal_address .'</td>';
                     $html.= '<td></td>';
                     $html.= '<td>'.$data->deal_pincode .'</td>';
                } else { 
                     $html.= '<td>'. $data->t_consignee .'</td>';
                     $html.= '<td>'.$data->t_consignee_mobile .'</td>';
                     $html.= '<td>'.$data->t_address .'</td>';
                     $html.= '<td>'.$data->state_name .'</td>';
                     $html.= '<td>'.$data->t_pincode .'</td>';
                } 

               

            $html.='<tr>';       
		} 
		echo $html;*/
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
			redirect('sales/view_transport_single/'.$transport->trans_id);
		} else {
			$this->load->view('includes/sidebar-sales');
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

		$this->load->view('includes/sidebar-sales');
		$this->load->view('sales/view_transport_single', $data);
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

 		$this->load->view('includes/sidebar-sales', $data);
		$this->load->view('account/add_lead');
	}


	public function view_my_customer()
	{	
		$emp_id = $this->session->userdata('emp_id');
		$date = date("Y-m-d");
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		$data['leads'] = $this->adminmodel->view_leads($emp_id);

		$this->load->view('includes/sidebar-sales', $data);
		$this->load->view('account/view_my_leads', $data);
	}

	
	public function view_transport_between_dates()
	{
		$emp_id = $this->session->userdata('emp_id');

		$data['transport'] = NULL;

		$this->load->view('includes/sidebar-sales');
		$this->load->view('sales/view_transport_between_dates', $data);
	}


	public function view_transport_between_dates_data()
	{
		$emp_id = $this->session->userdata('emp_id');

		$sdate = $this->input->post('sdate');
		$edate = $this->input->post('edate'); 

		$data['transport'] = $this->adminmodel->view_orders_between_dates_single_sales_emp($emp_id, $sdate, $edate);

		$this->load->view('includes/sidebar-sales');
		$this->load->view('sales/view_transport_between_dates', $data);
	}

	public function convert_to_customer($trans_id)
	{
		$trans = $this->adminmodel->view_product_dispatch_single($trans_id);
		$remark = $this->input->post('remark');

		$phone = $trans->t_consignee_mobile;

		/*$check = $this->adminmodel->view_customer_by_phone($phone);*/

		$trans_check = $this->adminmodel->view_product_dispatch_single($trans_id);

		if ($trans_check->t_is_lead == '1') {
				$this->adminmodel->lead_customer_status_update($trans->t_lead_id);
				if($this->adminmodel->add_customer_convert_lead($trans->t_consignee, $trans->t_consignee_mobile, $trans->t_address , $trans->t_state, $trans->t_pincode, $trans->trans_id, $remark , $trans->t_lead_id))
				{
					$this->session->set_flashdata('message' , ' Customer Added Successfully');
					if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
					}
				}
		} else {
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
		

		
	}	


}

