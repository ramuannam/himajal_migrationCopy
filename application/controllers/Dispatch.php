<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dispatch extends CI_Controller {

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
		$data['order_count'] = $this->adminmodel->pickup_count();
		$data['active_order_count'] = $this->adminmodel->active_pickup_count();
		$data['dc_count'] = $this->adminmodel->dc_print_count();
		$data['order_complete_count'] = $this->adminmodel->order_complete_count();
		$data['cancel'] = $this->adminmodel->order_cancelled_count();
		$data['session'] = $this->adminmodel->view_financial_year();


		$data['transporter'] = $this->adminmodel->view_transporter_limit('6');

		$this->load->view('dashboard', $data);
	}

	public function post()
	{
		$this->load->view('post');
	}

	

	public function view_product_return_single()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$data['order_count'] = $this->adminmodel->pickup_count();
		if ($this->input->post('trans_id')) 
		{
			$trans_id = $this->input->post('trans_id');
			$data['transport'] = $this->adminmodel->view_product_dispatch_final_single($trans_id);
		} 
		else 
		{
			$data['transport'] = $this->adminmodel->view_product_dispatch_final_single(0);
		}
		
		$this->load->view('view_product_dispatch_return_single', $data);
	}

	public function view_product_return_panel()
	{
		$data['order_count'] = $this->adminmodel->pickup_count();

		$this->load->view('view_product_dispatch_return', $data);
	}

	public function view_product_return($offset = 0, $limit = 10)
	{
		$data['order_count'] = $this->adminmodel->pickup_count();
		$session = $this->adminmodel->view_financial_year();

		$start = $this->input->post('start');
		$d = $this->db->select('*')
						->from('transport')
						->join('state', 'state.state_id = transport.t_state', 'left')
						->join('service_provider', 'service_provider.sp_id = transport.t_sp_id','left')
						->join('dealer', 'dealer.deal_id = transport.t_dis_id','left')
						->join('bill', 'bill.bill_trans_id = transport.trans_id', 'left')
						->join('dispatch_source', 'dispatch_source.ds_id = transport.t_source', 'left')
						->order_by('trans_id', 'DESC')
						->where('t_date >=', $session->fy_start_date)
						->where('t_date <=', $session->fy_end_date)
						->limit($limit, $offset)
						->get();

		$data['transport'] = $d->result();

		$this->load->view('data/view_product_return', $data);

		$dd = $d->result();
		$html = '';
		foreach ($dd as $data ) {
			$html.=	'<tr>';

            	$html.= '<td>'.$data->trans_id.'</td>';

            	

	            /*if ($data->t_return == '1') {
	            	$html.= '<td><a href="" class="btn btn-xs btn-danger">Returned</a></td>';
	            } else {
					$html.= '<td><a href="<?= base_url("dispatch/return_dispatch/"'.$data->trans_id.')" class="btn btn-xs btn-info" data-toggle="modal" data-target="#exampleModal'. $data->trans_id .'">Return</a> </td>';
				}*/

				$html.= '<td>'.$data->ds_name.'</td>';

				$html.= '<td>'. $data->t_date.'</td>';
				$html.= '<td>'. $data->t_from.'</td>';
                $html.= '<td>'. $data->t_to.'</td>';
                $html.= '<td>'. $data->t_consignor.'</td>';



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

                $html.= '<td>'. $data->t_trans_charge .'</td>';
                $html.= '<td>'. $data->t_himali_charge .'</td>';
                $html.= '<td>'. $data->t_labour .'</td>';
                $html.= '<td>'. $data->t_truckno .'</td>';
                $html.= '<td>'. $data->t_drivername .'</td>';

            $html.='<tr>';       
		} 
		echo $html;
	}

	public function return_dispatch_product()
	{
		$trans_id = $this->uri->segment(3);
		$bar_id = $this->uri->segment(4);

		$pro = $this->adminmodel->view_transport_bill_items_single($trans_id, $bar_id);
		$pro_id = $pro->bar_pro_id;

		$inward = $this->input->post('inward');
		$use = $this->input->post('use');

		$tp = $this->adminmodel->view_transport_product_single($trans_id, $pro_id);


		$this->adminmodel->remove_product_from_dispatch($bar_id);
		$this->adminmodel->make_barcode_product_unbilled($bar_id);
		
		$this->adminmodel->store_return_record($trans_id, '1', $bar_id, $tp->tp_price, $inward, $use);

		$this->session->set_flashdata('message' , 'Dispatch return Successfully');
			if(!empty($_SERVER['HTTP_REFERER'])){
			redirect($_SERVER['HTTP_REFERER']);
			}
	}

	public function return_dispatch_spare()
	{
		$trans_id = $this->uri->segment(3);
		$bs_id = $this->uri->segment(4);

		$spare = $this->adminmodel->view_transport_bill_items_spare_single($trans_id, $bs_id);
		$spare_id = $spare->bs_spare_id;

		$ts = $this->adminmodel->view_transport_spare_single($trans_id, $spare_id);

		/*echo'<pre>';
		print_r($ts->ts_price);
		print_r($spare);
		exit;*/

		$inward = $this->input->post('inward');
		$use = $this->input->post('use');
		
		$this->adminmodel->remove_spare_from_dispatch($bs_id);
		$this->adminmodel->make_barcode_spare_unbilled($bs_id);

		
		$this->adminmodel->store_return_record($trans_id, '2', $bs_id, $ts->ts_price, $inward, $use);

		$this->session->set_flashdata('message' , 'Dispatch return Successfully');
			if(!empty($_SERVER['HTTP_REFERER'])){
			redirect($_SERVER['HTTP_REFERER']);
			}
	}

	public function view_transport_return_records()
	{
		$data['order_count'] = $this->adminmodel->pickup_count();
		$data['return'] = $this->adminmodel->view_all_return_items();
		$this->load->view('view_all_return_items', $data);
	}

	public function view_transport_picklist()
	{
		$data['order_count'] = $this->adminmodel->pickup_count();
		$this->load->view('view_transport_picklist', $data);
	}

	public function view_trasnport_pick_list($offset = 0, $limit = 10)
	{
		$session = $this->adminmodel->view_financial_year();

		$d = $this->db->select('*')
						->from('transport')
						->join('state', 'state.state_id = transport.t_state', 'left')
						->join('service_provider', 'service_provider.sp_id = transport.t_sp_id','left')
						->join('dealer', 'dealer.deal_id = transport.t_dis_id','left')
						->join('bill', 'bill.bill_trans_id = transport.trans_id', 'left')
						->join('dispatch_source', 'dispatch_source.ds_id = transport.t_source', 'left')
						->join('emp', 'emp.emp_id = transport.t_source', 'left')
						->order_by('trans_id', 'DESC')
						->where('t_picklist', '0')
						->where('t_cancel', '0')
						->where('t_date >=', $session->fy_start_date)
						->where('t_date <=', $session->fy_end_date)
						->limit($limit, $offset)
						->get();
		$data['transport'] = $d->result();

		$this->load->view('data/view_trasnport_pick_list', $data);

	}

	public function pick_transport($trans_id)
	{

		if ($this->adminmodel->pick_transport($trans_id)) 
		{
			if(!empty($_SERVER['HTTP_REFERER'])){
			redirect($_SERVER['HTTP_REFERER']);
			}
		}
		else
		{
			if(!empty($_SERVER['HTTP_REFERER'])){
			redirect($_SERVER['HTTP_REFERER']);
			}
		}
	}

	public function cancel_transport($trans_id)
	{

		if ($this->adminmodel->cancel_transport($trans_id)) 
		{
			$this->session->set_flashdata('message' , 'Process successfully');
			if(!empty($_SERVER['HTTP_REFERER'])){
			redirect($_SERVER['HTTP_REFERER']);
			}
		}
		else
		{
			if(!empty($_SERVER['HTTP_REFERER'])){
			redirect($_SERVER['HTTP_REFERER']);
			}
		}
	}


	public function view_transport_picklist_active()
	{
		$data['order_count'] = $this->adminmodel->pickup_count();

		$this->load->view('view_transport_picklist_active', $data);
	}

	public function view_trasnport_pick_list_active($offset = 0, $limit = 10)
	{
		$session = $this->adminmodel->view_financial_year();

		$start = $this->input->post('start');
		$d = $this->db->select('*')
						->from('transport')
						->join('state', 'state.state_id = transport.t_state', 'left')
						->join('service_provider', 'service_provider.sp_id = transport.t_sp_id','left')
						->join('dealer', 'dealer.deal_id = transport.t_dis_id','left')
						->join('bill', 'bill.bill_trans_id = transport.trans_id', 'left')
						->join('dispatch_source', 'dispatch_source.ds_id = transport.t_source', 'left')
						->join('emp', 'emp.emp_id = transport.t_source', 'left')
						->order_by('trans_id', 'DESC')
						->where('t_picklist', '1')
						->where('t_active_picklist', '0')
						->where('t_cancel', '0')
						->where('t_date >=', $session->fy_start_date)
						->where('t_date <=', $session->fy_end_date)
						->limit($limit, $offset)
						->get();
		$data['transport'] = $d->result();

		$this->load->view('data/view_trasnport_pick_list_active', $data);
	}


	public function pick_transport_active($trans_id)
	{
		if ($this->adminmodel->pick_transport_active($trans_id)) 
		{
			if(!empty($_SERVER['HTTP_REFERER'])){
			redirect($_SERVER['HTTP_REFERER']);
			}
		}
		else
		{
			if(!empty($_SERVER['HTTP_REFERER'])){
			redirect($_SERVER['HTTP_REFERER']);
			}
		}
	}

	

	public function view_transport_dcprint()
	{
		$data['order_count'] = $this->adminmodel->pickup_count();
		$this->load->view('view_transport_dcprint', $data);
	}

	public function view_trasnport_dc_print($offset = 0, $limit = 10)
	{
		$session = $this->adminmodel->view_financial_year();

		$start = $this->input->post('start');
		$d = $this->db->select('*')
						->from('transport')
						->join('state', 'state.state_id = transport.t_state', 'left')
						->join('service_provider', 'service_provider.sp_id = transport.t_sp_id','left')
						->join('dealer', 'dealer.deal_id = transport.t_dis_id','left')
						->join('bill', 'bill.bill_trans_id = transport.trans_id', 'left')
						->join('dispatch_source', 'dispatch_source.ds_id = transport.t_source', 'left')
						->join('emp', 'emp.emp_id = transport.t_source', 'left')
						->order_by('trans_id', 'DESC')
						->where('t_picklist', '1')
						->where('t_active_picklist', '1')
						->where('t_dc_print', '0')
						->where('t_cancel', '0')
						->where('t_date >=', $session->fy_start_date)
						->where('t_date <=', $session->fy_end_date)
						->limit($limit, $offset)
						->get();
		$data['transport'] = $d->result();

		$this->load->view('data/view_trasnport_dc_print', $data);
	}


	public function transport_dcprint($trans_id)
	{
		if ($this->adminmodel->transport_dcprint($trans_id)) 
		{
			if(!empty($_SERVER['HTTP_REFERER'])){
			redirect($_SERVER['HTTP_REFERER']);
			}
		}
		else
		{
			if(!empty($_SERVER['HTTP_REFERER'])){
			redirect($_SERVER['HTTP_REFERER']);
			}
		}
	}

	public function view_transport_complete()
	{
		$data['order_count'] = $this->adminmodel->pickup_count();
		$this->load->view('view_transport_complete', $data);
	}

	public function view_transport_complete_data($offset = 0, $limit = 10)
	{
		$session = $this->adminmodel->view_financial_year();

		$start = $this->input->post('start');
		$d = $this->db->select('*')
						->from('transport')
						->join('state', 'state.state_id = transport.t_state', 'left')
						->join('service_provider', 'service_provider.sp_id = transport.t_sp_id','left')
						->join('dealer', 'dealer.deal_id = transport.t_dis_id','left')
						->join('bill', 'bill.bill_trans_id = transport.trans_id', 'left')
						->join('dispatch_source', 'dispatch_source.ds_id = transport.t_source', 'left')
						->join('emp', 'emp.emp_id = transport.t_source', 'left')
						->order_by('trans_id', 'DESC')
						->where('t_picklist', '1')
						->where('t_active_picklist', '1')
						->where('t_dc_print', '1')
						->where('t_cancel', '0')
						->where('t_date >=', $session->fy_start_date)
						->where('t_date <=', $session->fy_end_date)
						->limit($limit, $offset)
						->get();
		$data['transport'] = $d->result();

		$this->load->view('data/view_transport_complete', $data);

	}



	public function view_transport_cancelled()
	{
		$data['order_count'] = $this->adminmodel->pickup_count();

		$this->load->view('view_transport_cancelled', $data);
	}

	public function view_transport_cancelled_data($offset = 0, $limit = 10)
	{
		$session = $this->adminmodel->view_financial_year();

		$start = $this->input->post('start');
		$d = $this->db->select('*')
						->from('transport')
						->join('state', 'state.state_id = transport.t_state', 'left')
						->join('service_provider', 'service_provider.sp_id = transport.t_sp_id','left')
						->join('dealer', 'dealer.deal_id = transport.t_dis_id','left')
						->join('bill', 'bill.bill_trans_id = transport.trans_id', 'left')
						->join('dispatch_source', 'dispatch_source.ds_id = transport.t_source', 'left')
						->join('emp', 'emp.emp_id = transport.t_source', 'left')
						->order_by('trans_id', 'DESC')
						->where('t_cancel', '1')
						->where('t_date >=', $session->fy_start_date)
						->where('t_date <=', $session->fy_end_date)
						->limit($limit, $offset)
						->get();
		$data['transport'] = $d->result();

		$this->load->view('data/view_transport_cancelled_data', $data);
	}


	public function search_transport()
	{
		$data['order_count'] = $this->adminmodel->pickup_count();

		$query = $this->input->post('query');

		if ($query) {
			$data['transport'] = $this->adminmodel->search_transport($query);
		}
		else
		{
			$data['transport'] = $this->adminmodel->search_transport('00000000000');
		}
		$this->load->view('search_transport', $data);
	}

	public function view_unbilled_barcodes_of_product($pro_id)
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		//$data['product'] = $this->adminmodel->view_all_products();

		$data['product'] = $this->adminmodel->view_unbilled_barcodes_of_product($pro_id);
		$data['order_count'] = $this->adminmodel->pickup_count();

		$this->load->view('view_unbilled_barcodes_of_product', $data);
	}









	



	public function total_product_stock()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$data['product'] = $this->adminmodel->total_product_stock();
		$data['order_count'] = $this->adminmodel->pickup_count();

		$this->load->view('view_product_stock', $data);
	}

	public function add_transporter()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$data['state'] = $this->adminmodel->all_states();
		$data['order_count'] = $this->adminmodel->pickup_count();

		$this->load->view('add_transporter', $data);
	}


	public function edit_transporter($trpo_id)
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$data['state'] = $this->adminmodel->all_states();
		$data['order_count'] = $this->adminmodel->pickup_count();
		$data['transporter'] = $this->adminmodel->view_transporter_single($trpo_id);

		$this->load->view('edit_transporter', $data);
	}


	public function view_transporter()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$data['transporter'] = $this->adminmodel->view_transporter_all();
		$data['order_count'] = $this->adminmodel->pickup_count();

		$this->load->view('view_transporter', $data);
	}

	public function add_transport()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$data['admin'] = $this->adminmodel->admin_detail();
		$data['product'] = $this->adminmodel->view_all_products_active();
		$data['spares'] = $this->adminmodel->view_all_spares();

		$data['state'] = $this->adminmodel->all_states();
		$data['dealer'] = $this->adminmodel->view_dealer_dist_oem_all_active();
		$data['service'] = $this->adminmodel->view_all_service_pro_active();
		$data['order_count'] = $this->adminmodel->pickup_count();
		
		$this->load->view('create_transport', $data);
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
			redirect('dispatch/view_transport_single/'.$transport->trans_id);
		} else {
			$this->load->view('edit_transport', $data);
		}
	}



	public function view_dc($trans_id)
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$data['admin'] = $this->adminmodel->admin_detail();

		
		$data['transport'] = $this->adminmodel->view_product_dispatch_single($trans_id);
		$transport = $this->adminmodel->view_product_dispatch_single($trans_id);

		if ($transport->t_gp_datetime) 
		{
			
		} else {
			$this->adminmodel->create_gp_datetime($trans_id);
		}
		


		$data['trans_pro'] = $this->adminmodel->view_transport_product($trans_id);
		$data['trans_spare'] = $this->adminmodel->view_transport_spare($trans_id);

		$data['trans_pro_sum'] = $this->adminmodel->view_transport_product_sum($trans_id);
		$data['trans_spare_sum'] = $this->adminmodel->view_transport_spare_sum($trans_id);

		$data['ta'] = $this->adminmodel->view_transport_amount($trans_id);
		$data['order_count'] = $this->adminmodel->pickup_count();

		$this->load->view('view_dc', $data);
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

		$this->load->view('view_transport_single', $data);
	}

	public function add_transport_transporter($trans_id)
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
		$this->load->view('add_transport_transporter', $data);
	}

	public function check_barcode_is_billed()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$data['order_count'] = $this->adminmodel->pickup_count();

		$data['bar'] = '';
		$data['bar_spare'] = '';

		$this->load->view('check_barcode_is_billed', $data);
	}

	public function check_pro_barcode_is_billed()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$data['order_count'] = $this->adminmodel->pickup_count();

		$bar = $this->input->post('pro_bar');

		$data['bar'] = $this->adminmodel->check_barcode_is_billed($bar);
		$data['bar_spare'] = '';

		$this->load->view('check_barcode_is_billed', $data);	
	}

	public function check_spare_barcode_is_billed()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$data['order_count'] = $this->adminmodel->pickup_count();

		$bar = $this->input->post('spare_bar');

		$data['bar'] = '';
		$data['bar_spare'] = $this->adminmodel->check_spare_barcode_is_billed($bar);

		$this->load->view('check_barcode_is_billed', $data);	
	}


	public function view_transport()
	{
		$data['order_count'] = $this->adminmodel->pickup_count();
		
		$this->load->view('view_transport', $data);
	}

	public function view_my_transport($offset = 0, $limit = 10)
	{
		$session = $this->adminmodel->view_financial_year();
		$emp_id = $this->session->userdata('emp_id');

		$start = $this->input->post('start');
		$d = $this->db->select('*')
						->from('transport')
						->join('state', 'state.state_id = transport.t_state', 'left')
						->join('service_provider', 'service_provider.sp_id = transport.t_sp_id','left')
						->join('dealer', 'dealer.deal_id = transport.t_dis_id','left')
						->join('bill', 'bill.bill_trans_id = transport.trans_id', 'left')
						->join('dispatch_source', 'dispatch_source.ds_id = transport.t_source', 'left')
						->join('emp', 'emp.emp_id = transport.t_source', 'left')
						->order_by('trans_id', 'DESC')
						//->where('t_picklist', '0')
						->where('t_date >=', $session->fy_start_date)
						->where('t_date <=', $session->fy_end_date)
						->limit($limit, $offset)
						->where('t_source', $emp_id)
						->get();
		$data['transport'] = $d->result();

		$this->load->view('data/view_my_transport', $data);

	}


	public function add_delivery_agent()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$data['state'] = $this->adminmodel->all_states();
		$data['order_count'] = $this->adminmodel->pickup_count();

		$this->load->view('add_delivery_agent', $data);
	}

	public function view_delivery_agent()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$data['del_agent'] = $this->adminmodel->view_delivery_agent_all();
		$data['order_count'] = $this->adminmodel->pickup_count();

		$this->load->view('view_delivery_agent', $data);
	}

	public function edit_delivery_agent($del_agent_id)
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$data['del_agent'] = $this->adminmodel->view_delivery_agent_single($del_agent_id);
		$data['order_count'] = $this->adminmodel->pickup_count();

		$this->load->view('edit_delivery_agent', $data);
	}


	public function add_new_customer()
	{	
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		
		$data['service_provider'] = $this->adminmodel->view_all_service_pro_active();
		$data['distri'] = $this->adminmodel->view_dealer_all_active();
		
		$data['get_barcodes'] = $this->adminmodel->view_all_barcodes();
		$data['order_count'] = $this->adminmodel->pickup_count();
		
		$data['state'] = $this->adminmodel->all_states();
		$data['city'] = $this->adminmodel->all_city();
		$data['town'] = $this->adminmodel->all_town();
		$data['zone'] = $this->adminmodel->all_zones();

		$data['source'] = $this->adminmodel->view_lead_source();
		$data['products'] = $this->adminmodel->view_all_products();

 		$this->load->view('includes/sidebar-dispatch', $data);
		$this->load->view('add_lead');
	}


	public function view_my_customer()
	{	
		$emp_id = $this->session->userdata('emp_id');
		$date = date("Y-m-d");
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		$data['leads'] = $this->adminmodel->view_leads($emp_id);
		$data['order_count'] = $this->adminmodel->pickup_count();

		$this->load->view('includes/sidebar-dispatch', $data);
		$this->load->view('view_my_leads', $data);
	}


	public function add_lead_source()
	{	
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$data['order_count'] = $this->adminmodel->pickup_count();

 		$this->load->view('includes/sidebar-dispatch', $data);
		$this->load->view('add_lead_source');
	}

	public function product_sales()
	{
		$data['mon'] = date('m'); // n returns the month without leading zeros (1-12)
		$data['yr'] = date('Y'); // Y returns the year in 4-digit format (e.g., 2023)
		$data['product'] =  $this->adminmodel->view_all_products();
		$data['order_count'] = $this->adminmodel->pickup_count();

		$this->load->view('includes/sidebar-dispatch', $data);
		$this->load->view('product_sales');
	}

	public function product_sales_month_year()
	{
		$data['mon'] = $this->input->post('month');
		$data['yr'] = $this->input->post('year');
		$data['product'] =  $this->adminmodel->view_all_products();
		$data['order_count'] = $this->adminmodel->pickup_count();

		$this->load->view('includes/sidebar-dispatch', $data);
		$this->load->view('product_sales');
	}


	public function view_delivery_tranport_charge()
	{
		$this->load->helper('date');
		$emp_id = $this->session->userdata('emp_id');
		$data['order_count'] = $this->adminmodel->pickup_count();

		///////////////////////////////////////////////// NEW SECTION ////////////////////////
		$data['transport'] = NULL;
		///////////////////////////////////////////////// NEW SECTION ////////////////////////
		
		$this->load->view('view_delivery_charge', $data);
	}

	public function view_delivery_tranport_charge_value()
	{
		$this->load->helper('date');
		$emp_id = $this->session->userdata('emp_id');
		$data['order_count'] = $this->adminmodel->pickup_count();

		///////////////////////////////////////////////// NEW SECTION ////////////////////////
		$sdate = $this->input->post('sdate');
		$edate = $this->input->post('edate');

			$d = $this->db->select('*')
						->from('transport')
						->join('state', 'state.state_id = transport.t_state', 'left')
						->join('service_provider', 'service_provider.sp_id = transport.t_sp_id','left')
						->join('dealer', 'dealer.deal_id = transport.t_dis_id','left')
						->join('bill', 'bill.bill_trans_id = transport.trans_id', 'left')
						->join('dispatch_source', 'dispatch_source.ds_id = transport.t_source', 'left')
						->join('transporter', 'transporter.trpo_id = transport.t_transporter', 'left')
						->join('trans_delivery_agent', 'trans_delivery_agent.tda_id = transport.t_delivery_agent', 'left')
						->join('emp', 'emp.emp_id = transport.t_source', 'left')
						->order_by('trans_id', 'DESC')
						->where('t_date >=', $sdate)
						->where('t_date <=', $edate)
						->get();
			$data['transport'] = $d->result();
		///////////////////////////////////////////////// NEW SECTION ////////////////////////
		
		$this->load->view('view_delivery_charge', $data);
	}

	public function view_delivery_tranport_charge_data($offset = 0, $limit = 10)
	{
		$this->load->helper('date');
		$emp_id = $this->session->userdata('emp_id');
		$session = $this->adminmodel->view_financial_year();
		$data['order_count'] = $this->adminmodel->pickup_count();

		$d = $this->db->select('*')
						->from('transport')
						->join('state', 'state.state_id = transport.t_state', 'left')
						->join('service_provider', 'service_provider.sp_id = transport.t_sp_id','left')
						->join('dealer', 'dealer.deal_id = transport.t_dis_id','left')
						->join('bill', 'bill.bill_trans_id = transport.trans_id', 'left')
						->join('dispatch_source', 'dispatch_source.ds_id = transport.t_source', 'left')
						->join('transporter', 'transporter.trpo_id = transport.t_transporter', 'left')
						->join('trans_delivery_agent', 'trans_delivery_agent.tda_id = transport.t_delivery_agent', 'left')
						->join('emp', 'emp.emp_id = transport.t_source', 'left')
						->order_by('trans_id', 'DESC')
						->where('t_date >=', $session->fy_start_date)
						->where('t_date <=', $session->fy_end_date)
						->limit($limit, $offset)
						->get();
		$data['transport'] = $d->result();

		$this->load->view('data/view_delivery_charge_data', $data);
	}


	public function  complete_packaging_without_scan($trans_id)
	{
		$transport = $this->adminmodel->view_product_dispatch_single($trans_id);

		
		if ($transport->t_cartons) 
		{
			$this->adminmodel->store_packeging_without_scan($trans_id);
			
				if ($this->adminmodel->complete_packaging($trans_id)) 
				{
					$this->session->set_flashdata('message' , 'Completed Successfully');
					if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
					}
				} 
				else 
				{
					$this->session->set_flashdata('error' , 'Error');
					if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
					}
				}
			
		} 
		else 
		{
			$this->session->set_flashdata('error' , 'Enter No. Of Cartons In View ');
				if(!empty($_SERVER['HTTP_REFERER'])){
				redirect($_SERVER['HTTP_REFERER']);
				}
		}
	}


	public function view_transport_between_dates()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['order_count'] = $this->adminmodel->pickup_count();
		$data['transport'] = NULL;

		
		$this->load->view('view_transport_between_dates', $data);
	}


	public function view_transport_between_dates_data()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['order_count'] = $this->adminmodel->pickup_count();
		$sdate = $this->input->post('sdate');
		$edate = $this->input->post('edate'); 

		$data['transport'] = $this->adminmodel->view_orders_between_dates_single_sales_emp($emp_id, $sdate, $edate);

		$this->load->view('view_transport_between_dates', $data);
	}
	

}


						
				

