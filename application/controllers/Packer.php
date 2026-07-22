<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Packer extends CI_Controller {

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
		$data['session'] = $this->adminmodel->view_financial_year();


		//////////////////// NEW ORDER PACK COUNT //////////////////
		$session = $this->adminmodel->view_financial_year();
		
		$new = $this->db->select('*')
						->from('transport')
						->where('t_picklist', '1')
						->where('t_active_picklist', '0')
						->where('t_pack_start', '0')
						->where('t_pack_end', '0')
						->where('t_date >=', $session->fy_start_date)
						->where('t_date <=', $session->fy_end_date)
						->get();
		$data['new'] = $new->num_rows();
		///////////////////// Under Process /////////////////////////

		$up = $this->db->select('*')
						->from('transport')
						->order_by('trans_id', 'DESC')
						->where('t_picklist', '1')
						->where('t_active_picklist', '0')
						->where('t_pack_start', '1')
						->where('t_pack_end', '0')
						->where('t_date >=', $session->fy_start_date)
						->where('t_date <=', $session->fy_end_date)
						->get();
		$data['up'] = $up->num_rows();

		///////////////////// ORDER Complete /////////////////////////

		$packed = $this->db->select('*')
						->from('transport')
						->order_by('trans_id', 'DESC')
						->where('t_picklist', '1')
						->where('t_active_picklist', '0')
						->where('t_pack_start', '1')
						->where('t_pack_end', '1')
						->where('t_date >=', $session->fy_start_date)
						->where('t_date <=', $session->fy_end_date)
						->get();
		$data['packed'] = $packed->num_rows();



		$this->load->view('includes/sidebar-packer', $data);
		$this->load->view('packer/dashboard');
	}


	public function view_transport()
	{
		$data['order_count'] = $this->adminmodel->pickup_count();
		$this->load->view('includes/sidebar-packer');
		$this->load->view('packer/view_transport', $data);
	}

	public function view_trasnport_picked_not_packed($offset = 0, $limit = 10)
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
						->where('t_pack_start', '0')
						->where('t_pack_end', '0')
						->where('t_date >=', $session->fy_start_date)
						->where('t_date <=', $session->fy_end_date)
						->limit($limit, $offset)
						->get();

		$data['transport'] = $d->result();

		$this->load->view('packer/data/view_transport', $data);

	}


	public function view_transport_under_packaging()
	{
		$data['order_count'] = $this->adminmodel->pickup_count();
		$this->load->view('includes/sidebar-packer');
		$this->load->view('packer/view_transport_under_packaging', $data);
	}

	public function view_trasnport_under_packaging_order($offset = 0, $limit = 10)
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
						->where('t_pack_start', '1')
						->where('t_pack_end', '0')
						->where('t_date >=', $session->fy_start_date)
						->where('t_date <=', $session->fy_end_date)
						->limit($limit, $offset)
						->get();
		$data['transport'] = $d->result();

		$this->load->view('packer/data/view_transport_under_packaging', $data);

	}


	public function view_transport_packed()
	{
		$data['order_count'] = $this->adminmodel->pickup_count();
		$this->load->view('includes/sidebar-packer');
		$this->load->view('packer/view_transport_packed', $data);
	}

	public function view_transport_packed_data($offset = 0, $limit = 10)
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
						->where('t_pack_start', '1')
						->where('t_pack_end', '1')
						->where('t_date >=', $session->fy_start_date)
						->where('t_date <=', $session->fy_end_date)
						->limit($limit, $offset)
						->get();
		$data['transport'] = $d->result();

		$this->load->view('packer/data/view_transport_packed', $data);
	}

	public function start_packaging($trans_id)
	{
		if ($this->adminmodel->start_packaging($trans_id)) 
		{
			$this->session->set_flashdata('message' , 'Started Successfully');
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

	public function complete_packaging($trans_id)
	{
		$trans_pro = $this->adminmodel->view_transport_product_count($trans_id);
		$trans_spare = $this->adminmodel->view_transport_spare_count($trans_id);

		$trans_items = (int)$trans_pro->tp_quan + (int)$trans_spare->ts_quan;

		$bi_pro = $this->adminmodel->get_bill_items_of_transport_count($trans_id);
		$bi_spare = $this->adminmodel->get_bill_items_spare_of_transport_count($trans_id);

		$bill_items = (int)$bi_pro + (int)$bi_spare;

		$transport = $this->adminmodel->view_product_dispatch_single($trans_id);
		/*echo "<pre>";
		print_r($trans_items);
		echo "<br>";
		print_r($bill_items);
		echo "<br>";
		exit();*/

		if ($transport->t_cartons) 
		{
			if($trans_items == $bill_items)
			{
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
				$this->session->set_flashdata('message' , 'All Items Not Scanned');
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

		$this->load->view('includes/sidebar-packer');
		$this->load->view('packer/view_transport_single', $data);
	}

	public function scantest($trans_id)
	{
		$data['trans_id'] = $trans_id;
		$this->load->view('packer/scantest', $data);
	}

	public function viewscandata()
	{
		$trans_id = $this->uri->segment(3);
		$barcode = $this->uri->segment(4);

		/*$pro_bar = $this->adminmodel->view_product_by_barcode($barcode);
		print_r($pro_bar);
			exit;*/

		if ($this->adminmodel->view_product_by_barcode($barcode)) 
		{
			/*echo"here";
			exit;*/
			$pro = $this->adminmodel->view_product_by_barcode($barcode);
			
			if ($pro->bar_bill == '1') 												///////////// Barcode Used
			{
				$this->session->set_flashdata('message', 'Barcode Already Used');
				return redirect('packer/view_transport_single/'.$trans_id);
			}
			else
			{
				$items = $this->adminmodel->view_transport_product($trans_id);
				foreach ($items as $item ) 											///////////// All types of product
				{	
					/*print_r($pro->bar_pro_id);
						print_r($item->tp_pro_id);*/
					if ($pro->bar_pro_id == $item->tp_pro_id) 							///////////// Check Product type present in Transport
					{
						$checkcount = $this->db->select('*')
										->from('bill_items')
										->join('barcode', 'barcode.bar_id = bill_items.bi_pro_id', 'left')
										->join('product', 'product.pro_id = barcode.bar_pro_id', 'left')
										->where('bi_bill_id', $trans_id)
										->where('pro_id', $pro->bar_pro_id)
										->get();
						$check = $checkcount->num_rows();
						/*print_r($check );
						exit;*/

						if ($item->tp_quan  > $check) 
						{
							$this->adminmodel->make_barcode_product_billed($pro->bar_id);
							$this->adminmodel->add_bill_item_single($trans_id, $pro->bar_id);
							$this->session->set_flashdata('message', 'Barcode Added Successfully');
							//return redirect('packer/view_transport_single/'.$trans_id);	
						}
						else
						{
							$this->session->set_flashdata('error', 'Barcodes can not be more then transport items or Incorrect Barcode Scanned');
							//return redirect('packer/view_transport_single/'.$trans_id);
						}
					}
					else
					{
						//$this->session->set_flashdata('error', 'Incorrect Barcode Scanned');
						//return redirect('packer/view_transport_single/'.$trans_id);
					}
				}
				return redirect('packer/view_transport_single/'.$trans_id);
			}
			
		} 
		elseif ($this->adminmodel->search_barcode_spare($barcode))  
		{			
			$spare = $this->adminmodel->search_barcode_spare($barcode);

			if ($spare->bs_bill == '1') 												///////////// Barcode Used
			{
				$this->session->set_flashdata('message', 'Barcode Already Used');
				return redirect('packer/view_transport_single/'.$trans_id);
			}
			else
			{
				$items = $this->adminmodel->view_transport_spare($trans_id);
				/*echo"<pre>";
				print_r($items);
				exit;*/
				foreach ($items as $item ) 											///////////// All types of product
				{	


					if ($spare->bs_spare_id == $item->ts_spare_id) 							///////////// Check Product type present in Transport
					{


						$checkcount = $this->db->select('*')
										->from('bill_items_spare')
										->join('barcode_spare', 'barcode_spare.bs_id = bill_items_spare.bis_spare_id', 'left')
										->join('spares', 'spares.spare_id = barcode_spare.bs_spare_id', 'left')
										->where('bis_bill_id', $trans_id)
										->where('spare_id', $spare->bs_spare_id)
										->get();
						$check = $checkcount->num_rows();
						/*print_r($check );
						exit;*/

						if ($item->ts_quan  > $check) 
						{
							$this->adminmodel->make_barcode_spare_billed($spare->bs_id);
							$this->adminmodel->add_bill_item_spare_single($trans_id, $spare->bs_id);
							$this->session->set_flashdata('message', 'Barcode Added Successfully');
							return redirect('packer/view_transport_single/'.$trans_id);	
						}

						else
						{
							$this->session->set_flashdata('error', 'Barcodes can not be more then transport items');
							//return redirect('packer/view_transport_single/'.$trans_id);
						}
					}
					else
					{
						//$this->session->set_flashdata('error', 'Incorrect Barcode Scanned');
						//return redirect('packer/view_transport_single/'.$trans_id);
					}


				}
			}
		}
		else
		{
			$this->session->set_flashdata('error', 'Error');
			return redirect('packer/view_transport_single/'.$trans_id);
		}
		

	}

	public function remove_barcode_scan_product($bar_id)
	{
		$this->adminmodel->make_barcode_product_unbilled($bar_id);
		$this->adminmodel->remove_bill_item_single_product($bar_id);
		$this->session->set_flashdata('message' , 'Data removerd Successfully');
		if(!empty($_SERVER['HTTP_REFERER'])){
			redirect($_SERVER['HTTP_REFERER']);
		}
	}

	public function remove_barcode_scan_spare($bs_id)
	{
		$this->adminmodel->make_barcode_spare_unbilled($bs_id);
		$this->adminmodel->remove_bill_item_single_spares($bs_id);
		$this->session->set_flashdata('message' , 'Data removerd Successfully');
		if(!empty($_SERVER['HTTP_REFERER'])){
			redirect($_SERVER['HTTP_REFERER']);
		}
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
		$this->load->view('includes/sidebar-packer');
		$this->load->view('packer/search_transport', $data);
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

 		$this->load->view('includes/sidebar-packer', $data);
		$this->load->view('account/add_lead');
	}


	public function view_my_customer()
	{	
		$emp_id = $this->session->userdata('emp_id');
		$date = date("Y-m-d");
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		$data['leads'] = $this->adminmodel->view_leads($emp_id);

		$this->load->view('includes/sidebar-packer', $data);
		$this->load->view('account/view_my_leads', $data);
	}
}

