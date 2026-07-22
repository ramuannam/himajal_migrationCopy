<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

	public function __construct()
	{
	    parent::__construct();
	    
	    $this->load->library('session');
	    if(! $this->session->userdata('ad_id'))
		return redirect('Logins/adminlogin');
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
		$data['session'] = $this->adminmodel->view_financial_year();
		/*$data['orders'] = $this->adminmodel->view_sales_transport_count($emp_id, $session->fy_start_date, $session->fy_end_date);
		$data['target'] = $this->adminmodel->view_single_emp($emp_id);

		$data['target_ach'] = $this->adminmodel->view_sales_transport_target_acheived($emp_id, $first_day_this_month, $last_day_this_month);*/

		$data['sp_count'] = $this->adminmodel->total_spares_count();
		$data['vendor_total'] = $this->adminmodel->total_vendors();
		$data['pro_count'] = $this->adminmodel->total_products();

		$data['total_emp'] = $this->adminmodel->emp_count();
		$data['sales_emp'] = $this->adminmodel->emp_count_sales();

		$data['total_customers'] = $this->adminmodel->total_customers();
		$data['open_comp'] = $this->adminmodel->view_customer_complaints_open_count();
		$data['closed_comp'] = $this->adminmodel->total_complaint_closed();
		$data['total_amc'] = $this->adminmodel->total_amc();

		$data['dealer'] = $this->adminmodel->dealer_all_active_count();
		$data['dis'] = $this->adminmodel->distributor_all_active_count();
		$data['oem'] = $this->adminmodel->oem_all_active_count();

		$data['new_orders'] = $this->adminmodel->new_pick_orders_count();
		$data['active_orders'] = $this->adminmodel->active_pick_orders_count();


		$data['spare_stock'] = $this->adminmodel->view_all_spares_balance();
		$data['product_stock'] = $this->adminmodel->total_product_stock_limit(6);

		$data['sales_employee'] = $this->adminmodel->view_emp_sales();

		$data['cancel'] = $this->adminmodel->order_cancelled_count();
		
		
		$this->load->view('includes/sidebar-admin', $data);
		$this->load->view('admin/dashboard', $data);
	}

	public function dashboard()
	{
		$first_day_this_year = date('Y-01-01'); // hard-coded '01' for first day
		$first_day_this_month = date('Y-m-01');
		$last_day_this_month  = date('Y-m-t');
		$now = date('Y-m-d');

		$data['adtype'] = $this->adminmodel->view_leads_all_by_lead_source();
		$data['complaint_amount'] = $this->adminmodel->amount_collected_against_complaint($first_day_this_year, $last_day_this_month); 
		$data['complaint_amount_month'] = $this->adminmodel->amount_collected_against_complaint($first_day_this_month, $last_day_this_month); 


		
		
		
		$this->load->view('includes/sidebar-admin', $data);
		$this->load->view('admin/dashboardnew', $data);
	}

	public function add_zone()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		$data['state'] = $this->adminmodel->all_states();
		$data['state1'] = $this->adminmodel->all_states();
		
		$this->load->view('includes/sidebar-admin', $data);
		$this->load->view('admin/add_zone', $data);
	}

	public function view_customers()
	{	
		$emp_id = $this->session->userdata('emp_id');
		$date = date("Y-m-d");
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		$data['data'] = $this->adminmodel->view_customers();	
		$data['state'] = $this->adminmodel->all_states();
		$data['city'] = $this->adminmodel->all_city();
		$data['town'] = $this->adminmodel->all_town();
		$data['zone'] = $this->adminmodel->all_zones();


		$this->load->view('includes/sidebar-admin', $data);
		$this->load->view('admin/view_customer', $data);
	}

	public function edit_customer($cus_id)
	{	
		$emp_id = $this->session->userdata('emp_id');
		$date = date("Y-m-d");
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		$data['cus'] = $this->adminmodel->view_single_customer($cus_id);
		
		$data['data'] = $this->adminmodel->view_customers();	
		$data['state'] = $this->adminmodel->all_states();
		$data['city'] = $this->adminmodel->all_city();
		$data['town'] = $this->adminmodel->all_town();
		$data['zone'] = $this->adminmodel->all_zones();

		$data['open_comp'] = $this->adminmodel->view_customer_complaints_open_count();
		$this->load->view('includes/sidebar-admin', $data);
		$this->load->view('admin/edit_customer', $data);
	}

	public function search_customer()
	{	
		$emp_id = $this->session->userdata('emp_id');
		$date = date("Y-m-d");
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);


		$zone = $this->input->post('zone');
		$state = $this->input->post('state');
		$city = $this->input->post('city');
		$town = $this->input->post('town');
		
		$data['data'] = $this->adminmodel->search_customer($zone, $state, $city, $town);	
		
		
		$data['state'] = $this->adminmodel->all_states();
		$data['city'] = $this->adminmodel->all_city();
		$data['town'] = $this->adminmodel->all_town();
		$data['zone'] = $this->adminmodel->all_zones();

		$data['open_comp'] = $this->adminmodel->view_customer_complaints_open_count();
		$this->load->view('includes/sidebar-admin', $data);
		$this->load->view('admin/view_customer', $data);
	}

	public function search_customer_by_barcode()
	{	
		$emp_id = $this->session->userdata('emp_id');
		$date = date("Y-m-d");
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		

		$query = $this->input->post('query');
		
		$data['data'] = $this->adminmodel->search_customer_by_barcode($query);	
		
		
		$data['state'] = $this->adminmodel->all_states();
		$data['city'] = $this->adminmodel->all_city();
		$data['town'] = $this->adminmodel->all_town();
		$data['zone'] = $this->adminmodel->all_zones();

		$data['open_comp'] = $this->adminmodel->view_customer_complaints_open_count();
		$this->load->view('includes/sidebar-admin', $data);
		$this->load->view('admin/view_customer', $data);
	}

	public function view_amc()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		$data['service'] = $this->adminmodel->view_all_service_pro_active();

		$data['amc'] = $this->adminmodel->view_all_amc();
		$data['amc_items'] = $this->adminmodel->view_amc_item_type();

		$data['ap'] = $this->adminmodel->view_amc_plan();
		$data['customer'] = $this->adminmodel->view_customers();

		$this->load->view('includes/sidebar-admin', $data);
		$this->load->view('admin/view_amc');
	}

	public function amc_plan()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		

		$data['ap'] = $this->adminmodel->view_amc_plan();
		
		$this->load->view('includes/sidebar-admin', $data);
		$this->load->view('admin/amc_plan');
	}

	public function delete_amc_plan($ap_id)
	{
		if ($this->adminmodel->delete_amc_plan($ap_id)) 
		{
			$this->session->set_flashdata('message' , 'Data Deleted Successfully');
				if(!empty($_SERVER['HTTP_REFERER'])){
				redirect($_SERVER['HTTP_REFERER']);
				}
		}
		else
		{
				$this->session->set_flashdata('error', 'Error in adding data');
				if(!empty($_SERVER['HTTP_REFERER'])){
				redirect($_SERVER['HTTP_REFERER']);
				}
		}
	}

	public function month_service()
	{	
		$this->load->helper('date');
		$emp_id = $this->session->userdata('emp_id');
		$date = date("Y-m-d");
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		$data['data'] = $this->adminmodel->view_customers();


		$data['state'] = $this->adminmodel->all_states();
		$data['city'] = $this->adminmodel->all_city();
		$data['town'] = $this->adminmodel->all_town();
		$data['zone'] = $this->adminmodel->all_zones();


		$data['dataamc'] = $this->adminmodel->view_all_amc();

		$this->load->view('includes/sidebar-admin', $data);
		$this->load->view('admin/four_month_service', $data);
	}	

	public function month_service_data()
	{
		$this->load->helper('date');
		$emp_id = $this->session->userdata('emp_id');
		$session = $this->adminmodel->view_financial_year();
		
		/*$com = $this->adminmodel->view_customer_complaints_open();*/
		$start = $this->input->post('start');

		$d = $this->db->select('* ')
				 ->from('customer')
				 ->join('barcode', 'barcode.bar_barcode = customer.cus_pro_barcode', 'left')	
				 ->join('product', 'barcode.bar_pro_id = product.pro_id', 'left')
				 ->join('city' , 'city.city_id = customer.cus_district', 'left')
				 ->join('state' , 'state.state_id = customer.cus_state', 'left')
				 ->join('town' , 'town.town_id = customer.cus_town', 'left')
				 ->join('zone' , 'zone.zone_id = customer.cus_zone', 'left')
				 ->join('category', 'product.pro_cat = category.cat_id', 'left')
				 //->join('amc', 'amc.amc_cus_id = customer.cus_id', 'left')
				 ->order_by('cus_id', 'desc')			 
				 ->limit('2500')	 
				 ->get();

		$dd = $d->result();

		$html = '';
		foreach ($dd as $data ) {

						date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
                              $now = date('Y-m-d H:i:s');
                              
                                
                              if ($data->cat_filter_warenty == 0) {
                                $warranty = date("Y-m-d ", strtotime('+0 days', strtotime($data->cus_pro_purchase ?? 'default')));
                              } elseif ($data->cat_filter_warenty == 1) {
                                $warranty = date("Y-m-d ", strtotime('+30 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_filter_warenty == 2) {
                                $warranty = date("Y-m-d ", strtotime('+60 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_filter_warenty == 3) {
                                $warranty = date("Y-m-d ", strtotime('+91 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_filter_warenty == 4) {
                                $warranty = date("Y-m-d ", strtotime('+121 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_filter_warenty == 5) {
                                $warranty = date("Y-m-d ", strtotime('+152 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_filter_warenty == 6) {
                                $warranty = date("Y-m-d ", strtotime('+183 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_filter_warenty == 7) {
                                $warranty = date("Y-m-d ", strtotime('+213 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_filter_warenty == 8) {
                                $warranty = date("Y-m-d ", strtotime('+244 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_filter_warenty == 9) {
                                $warranty = date("Y-m-d ", strtotime('+274 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_filter_warenty == 10) {
                                $warranty = date("Y-m-d ", strtotime('+304 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_filter_warenty == 11) {
                                $warranty = date("Y-m-d ", strtotime('+335 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_filter_warenty == 12) {
                                $warranty = date("Y-m-d ", strtotime('+365 days', strtotime($data->cus_pro_purchase)));
                              } else {
                                $warranty = date("Y-m-d ", strtotime('+0 days', strtotime($data->cus_pro_purchase)));
                              }

                              if ($data->cat_electric_warenty == 0) {
                                $warranty1 = date("Y-m-d ", strtotime('+0 days', strtotime($data->cus_pro_purchase ?? 'default')));
                              } elseif ($data->cat_electric_warenty == 1) {
                                $warranty1 = date("Y-m-d ", strtotime('+30 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_electric_warenty == 2) {
                                $warranty1 = date("Y-m-d ", strtotime('+60 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_electric_warenty == 3) {
                                $warranty1 = date("Y-m-d ", strtotime('+91 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_electric_warenty == 4) {
                                $warranty1 = date("Y-m-d ", strtotime('+121 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_electric_warenty == 5) {
                                $warranty1 = date("Y-m-d ", strtotime('+152 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_electric_warenty == 6) {
                                $warranty1 = date("Y-m-d ", strtotime('+183 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_electric_warenty == 7) {
                                $warranty1 = date("Y-m-d ", strtotime('+213 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_electric_warenty == 8) {
                                $warranty1 = date("Y-m-d ", strtotime('+244 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_electric_warenty == 9) {
                                $warranty1 = date("Y-m-d ", strtotime('+274 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_electric_warenty == 10) {
                                $warranty1 = date("Y-m-d ", strtotime('+304 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_electric_warenty == 11) {
                                $warranty1 = date("Y-m-d ", strtotime('+335 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_electric_warenty == 12) {
                                $warranty1 = date("Y-m-d ", strtotime('+365 days', strtotime($data->cus_pro_purchase)));
                              } else {
                                $warranty1 = date("Y-m-d ", strtotime('+0 days', strtotime($data->cus_pro_purchase)));
                              }
              						  $date1 = date('Y-m-d' , strtotime($data->cus_pro_purchase ?? 'default'));
                            $date2 = date('Y-m-d');
                            
                            $diff = strtotime($date2) - strtotime($date1);
                            $ddd = abs(round($diff / 86400));
                            
                            


                            $d = (fmod($ddd, 121.6));

              if (($d < '5') || ($d > '118' )) {
							$html.=	'<tr>';

							$html.= '<td>'. $data->cus_id.'</td>';
							$html.= '<td>'. $data->cus_name .'</td>';
							
							$amc = $this->adminmodel->view_all_amc_of_customer($data->cus_id);
							if ($amc) {
									$html.= '<td><table class="table-striped">
													   <tr>
													   	 <th>AMC START DATE</th>
													   	 <th>AMC Type</th>
													   </tr>';
								  foreach ($amc as $amc ) {
								  	$html.= '<tr>
								  						<td>'.$amc->amc_startdate.'</td>
								  						<td>';
								    if ($amc->amc_plan == '1')
								    {
								    		$html.= 'Rs. 999';
								    } else {
								    		$html.= 'Rs. 4999';
								    }

								    $html.= '</td>
								  					 </tr>';
								  }
									$html.= '</table></td>';
								
							} else {
								$html.= '<td><label class="badge badge-info">NO AMC</label></td>';
							}
							
							
							if ($warranty >= $now)
               {
               	$html.= '<td><label class="badge badge-success">In warranty</label></td>';
               }
               else
               {
               	$html.= '<td><label class="badge badge-danger">No warranty</label></td>';
               }

               if ($warranty1 >= $now)
               {
               	$html.= '<td><label class="badge badge-success">In warranty</label></td>';
               }
               else
               {
               	$html.= '<td><label class="badge badge-danger">No warranty</label></td>';
               }
              $html.= '<td>'.$data->cus_phone .'</td>';
              $html.= '<td>'.$data->cus_pro_barcode.'</td>';
              $html.= '<td>'.$data->cus_pro_name.'</td>';
              $html.= '<td>'.$data->cus_pro_purchase.'</td>';
              $html.= '<td>'.$data->cus_address.'-'.$data->state_name.'-'. $data->city_name. '-'.$data->town_name.'</td>';
              
             }
			$html.='<tr>';  
		}
		echo $html;
		
	}
	public function edit_complaint($cus_gri_id)
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		$comp = $this->adminmodel->view_customer_complaint_single($cus_gri_id);
		$cus_id = $comp->cus_gri_cus_id;

		$data['comp'] = $this->adminmodel->view_customer_complaint_single($cus_gri_id);
		$data['cus_id'] = $cus_id;
		$data['cus'] = $this->adminmodel->view_single_customer($cus_id);
		$data['service_provider'] = $this->adminmodel->view_all_service_pro_active();

		$this->load->view('includes/sidebar-admin', $data);
		

		$this->load->view('crm/edit_customer_complaint');
	}


	public function edit_complaint_details()
	{
		$this->load->library('form_validation');
		$this->form_validation->set_rules('service_provider' , 'Complaint' , 'required');

		$cus_gri_id = $this->input->post('cus_gri_id');
		$service_provider = $this->input->post('service_provider');


		if($this->form_validation->run() == TRUE)
		{	
			if($this->adminmodel->edit_customer_complaint($cus_gri_id, $service_provider))
			{

				$this->session->set_flashdata('message' , 'Data updated Successfully');
				if(!empty($_SERVER['HTTP_REFERER'])){
				redirect($_SERVER['HTTP_REFERER']);
				}	
			}
			else
			{
				$this->session->set_flashdata('error', 'Error in adding data');
				if(!empty($_SERVER['HTTP_REFERER'])){
				redirect($_SERVER['HTTP_REFERER']);
				}
			}
		}
		else
		{
			$this->session->set_flashdata('error', 'Error');
				if(!empty($_SERVER['HTTP_REFERER'])){
				redirect($_SERVER['HTTP_REFERER']);
				}
		}
	}


	public function cancel_complaint($cus_gri_id)
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		$comp = $this->adminmodel->view_customer_complaint_single($cus_gri_id);
		$cus_id = $comp->cus_gri_cus_id;

		$data['comp'] = $this->adminmodel->view_customer_complaint_single($cus_gri_id);
		$data['cus_id'] = $cus_id;
		$data['cus'] = $this->adminmodel->view_single_customer($cus_id);
		$data['service_provider'] = $this->adminmodel->view_all_service_pro_active();

		$this->load->view('includes/sidebar-admin', $data);
		$this->load->view('admin/cancel_complaint');
	}


	public function cancel_complaint_details($cus_gri_id)
	{
		$this->load->library('form_validation');
		$this->form_validation->set_rules('reason' , 'reason' , 'required');

		$reason = $this->input->post('reason');


		if($this->form_validation->run() == TRUE)
		{	
			if($this->adminmodel->delete_customer_complaint_single($cus_gri_id, $reason))
			{

				$this->session->set_flashdata('message' , 'Data updated Successfully');
				redirect('admin/view_customer_complaints');
			}
			else
			{
				$this->session->set_flashdata('error', 'Error in adding data');
				if(!empty($_SERVER['HTTP_REFERER'])){
				redirect($_SERVER['HTTP_REFERER']);
				}
			}
		}
		else
		{
			$this->session->set_flashdata('error', 'Error');
				if(!empty($_SERVER['HTTP_REFERER'])){
				redirect($_SERVER['HTTP_REFERER']);
				}
		}
	}

	public function view_customer_complaints()
	{
		$this->load->helper('date');
		$emp_id = $this->session->userdata('emp_id');
		
		$this->load->view('includes/sidebar-admin');
		$this->load->view('admin/view_customer_complaints');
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

		$this->load->view('admin/view_customer_complaints_data', $data);
	}


	public function view_customer_complaints_closed()
	{
		$this->load->helper('date');
		$emp_id = $this->session->userdata('emp_id');
		
		
		$this->load->view('includes/sidebar-admin');
		$this->load->view('admin/view_customer_complaints_closed');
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

		$this->load->view('admin/view_customer_complaints_closed_data', $data);		
	}

	public function view_customer_complaints_cancelled()
	{
		$this->load->helper('date');
		$emp_id = $this->session->userdata('emp_id');
		
		$this->load->view('includes/sidebar-admin');
		$this->load->view('admin/view_customer_complaint_cancelled');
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

		$this->load->view('admin/view_customer_complaint_cancelled_data', $data);
	}











	public function search_complaint()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$session = $this->adminmodel->view_financial_year();
		
		$query = $this->input->post('query');

		$d = $this->db->select('* ')
				 ->from('cus_grievance')
				 ->join('customer', 'customer.cus_id = cus_grievance.cus_gri_cus_id','left')
				 ->join('lead_source', 'cus_grievance.cus_gri_source = lead_source.ls_id', 'left')
				 ->join('barcode', 'barcode.bar_barcode = customer.cus_pro_barcode', 'left')	
				 ->join('product', 'barcode.bar_pro_id = product.pro_id', 'left')
				 ->join('category', 'product.pro_cat = category.cat_id', 'left')
				 ->join('service_provider' , 'cus_grievance.cus_gri_service_pro = service_provider.sp_id', 'left')	
				 ->order_by('cus_gri_id', 'desc')			
				 ->where('cus_gri_date >=', $session->fy_start_date)
				 ->where('cus_gri_date <=', $session->fy_end_date)	 
				 ->group_start()
				 		->like('cus_gri_id' , $query)
				 		->or_like('cus_name' , $query)
				 		->or_like('cus_phone' , $query)
				 		->or_like('cus_phone' , $query)
				 ->group_end() 
				 ->limit(40)
				 ->get();

		$dd = $d->result();
		$data['complaints'] = $dd;
		$this->load->view('includes/sidebar-admin', $data);
		$this->load->view('admin/search_results');
		
	}


	public function complaint_between_dates()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$session = $this->adminmodel->view_financial_year();
		
		$sdate = $this->input->post('sdate');
		$edate = $this->input->post('edate');

		$d = $this->db->select('* ')
				 ->from('cus_grievance')
				 ->join('customer', 'customer.cus_id = cus_grievance.cus_gri_cus_id','left')
				 ->join('lead_source', 'cus_grievance.cus_gri_source = lead_source.ls_id', 'left')
				 ->join('barcode', 'barcode.bar_barcode = customer.cus_pro_barcode', 'left')	
				 ->join('product', 'barcode.bar_pro_id = product.pro_id', 'left')
				 ->join('category', 'product.pro_cat = category.cat_id', 'left')
				 ->join('service_provider' , 'cus_grievance.cus_gri_service_pro = service_provider.sp_id', 'left')	
				 ->order_by('cus_gri_id', 'desc')			
				 ->where('cus_gri_date >=', $sdate)
				 ->where('cus_gri_date <=', $edate)	 
				 ->get();

		$dd = $d->result();
		$data['complaints'] = $dd;
		$this->load->view('includes/sidebar-admin', $data);
		$this->load->view('admin/search_results');
		
	}

	/*public function view_customer_complaints()
	{
		$this->load->helper('date');
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		$data['complaints'] = $this->adminmodel->view_customer_complaints();
		////////////// NOTIFICATION ///////////////////
		$data['not1'] = $this->adminmodel->view_customer_complaints_open_count();                         
		////////////// NOTIFICATION ///////////////////
		
		$this->load->view('includes/sidebar-admin', $data);
		$this->load->view('admin/view_customer_complaints');
	}*/


	/*public function view_customer_complaints_data()
	{
		$this->load->helper('date');
		$emp_id = $this->session->userdata('emp_id');
		$session = $this->adminmodel->view_financial_year();
		
		$start = $this->input->post('start');

		$d = $this->db->select('* ')
				 ->from('cus_grievance')
				 ->where('cus_gri_status' , '0')
				 ->join('customer', 'customer.cus_id = cus_grievance.cus_gri_cus_id','left')
				 ->join('lead_source', 'cus_grievance.cus_gri_source = lead_source.ls_id', 'left')
				 ->join('barcode', 'barcode.bar_barcode = customer.cus_pro_barcode', 'left')	
				 ->join('product', 'barcode.bar_pro_id = product.pro_id', 'left')
				 ->join('category', 'product.pro_cat = category.cat_id', 'left')
				 ->join('service_provider' , 'cus_grievance.cus_gri_service_pro = service_provider.sp_id', 'left')	
				 ->order_by('cus_gri_id', 'desc')			
				 ->where('cus_gri_date >=', $session->fy_start_date)
				 ->where('cus_gri_date <=', $session->fy_end_date)	 
				 ->limit('40', $start)	 
				 ->get();

		$dd = $d->result();

		$html = '';
		foreach ($dd as $data ) {

						date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
                              $now = date('Y-m-d H:i:s');
                              $unix = mysql_to_unix($data->cus_gri_date);
                              $diff = timespan($unix, $now, '3');  
                              $greentime = date("Y-m-d H:i:s", strtotime('+48 hours', strtotime($data->cus_gri_date)));
                              $yellowtime = date("Y-m-d H:i:s", strtotime('+96 hours', strtotime($data->cus_gri_date)));
                                
                              if ($data->cat_filter_warenty == 0) {
                                $warranty = date("Y-m-d ", strtotime('+0 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_filter_warenty == 1) {
                                $warranty = date("Y-m-d ", strtotime('+30 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_filter_warenty == 2) {
                                $warranty = date("Y-m-d ", strtotime('+60 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_filter_warenty == 3) {
                                $warranty = date("Y-m-d ", strtotime('+91 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_filter_warenty == 4) {
                                $warranty = date("Y-m-d ", strtotime('+121 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_filter_warenty == 5) {
                                $warranty = date("Y-m-d ", strtotime('+152 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_filter_warenty == 6) {
                                $warranty = date("Y-m-d ", strtotime('+183 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_filter_warenty == 7) {
                                $warranty = date("Y-m-d ", strtotime('+213 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_filter_warenty == 8) {
                                $warranty = date("Y-m-d ", strtotime('+244 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_filter_warenty == 9) {
                                $warranty = date("Y-m-d ", strtotime('+274 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_filter_warenty == 10) {
                                $warranty = date("Y-m-d ", strtotime('+304 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_filter_warenty == 11) {
                                $warranty = date("Y-m-d ", strtotime('+335 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_filter_warenty == 12) {
                                $warranty = date("Y-m-d ", strtotime('+365 days', strtotime($data->cus_pro_purchase)));
                              } else {
                                $warranty = date("Y-m-d ", strtotime('+0 days', strtotime($data->cus_pro_purchase)));
                              }

                              if ($data->cat_electric_warenty == 0) {
                                $warranty1 = date("Y-m-d ", strtotime('+0 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_electric_warenty == 1) {
                                $warranty1 = date("Y-m-d ", strtotime('+30 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_electric_warenty == 2) {
                                $warranty1 = date("Y-m-d ", strtotime('+60 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_electric_warenty == 3) {
                                $warranty1 = date("Y-m-d ", strtotime('+91 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_electric_warenty == 4) {
                                $warranty1 = date("Y-m-d ", strtotime('+121 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_electric_warenty == 5) {
                                $warranty1 = date("Y-m-d ", strtotime('+152 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_electric_warenty == 6) {
                                $warranty1 = date("Y-m-d ", strtotime('+183 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_electric_warenty == 7) {
                                $warranty1 = date("Y-m-d ", strtotime('+213 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_electric_warenty == 8) {
                                $warranty1 = date("Y-m-d ", strtotime('+244 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_electric_warenty == 9) {
                                $warranty1 = date("Y-m-d ", strtotime('+274 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_electric_warenty == 10) {
                                $warranty1 = date("Y-m-d ", strtotime('+304 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_electric_warenty == 11) {
                                $warranty1 = date("Y-m-d ", strtotime('+335 days', strtotime($data->cus_pro_purchase)));
                              } elseif ($data->cat_electric_warenty == 12) {
                                $warranty1 = date("Y-m-d ", strtotime('+365 days', strtotime($data->cus_pro_purchase)));
                              } else {
                                $warranty1 = date("Y-m-d ", strtotime('+0 days', strtotime($data->cus_pro_purchase)));
                              }

			$html.=	'<tr>';

			$html.= '<td>'. $data->cus_gri_id.'</td>';
			$html.= '<td><a href="'.base_url("admin/print_complaint_single/$data->cus_gri_id").'"class="btn btn-sm btn-info">Print</a></td>';

			if ($data->cus_gri_status == 0) { 
				$html.= '<td><span href="#" class="btn btn-primary btn-sm">Take Action</span></td>';
			} else {
				$html.= '<td><label class="badge badge-success">Closed</label></td>';
			} 

			$html.= '<td><span href="" class="btn btn-sm btn-warning">Edit</span></td>';
			if ($data->cus_gri_cancel == 1)
               {
               	$html.= '<td><a href="'.base_url("admin/delete_customer_complaint_single/$data->cus_gri_id").'" class="btn btn-sm btn-danger">Delete</a></td>';
               }
               else
               {
               	$html.= '<td><a href="'.base_url("admin/delete_customer_complaint_single/$data->cus_gri_id").'" class="btn btn-sm btn-warning">Deleted</a></td>';
               }
			
			$html.= '<td>'. $data->cus_name .'</td>';
               $html.= '<td>'.$data->cus_pro_purchase .'</td>';

               if ($warranty >= $now)
               {
               	$html.= '<td><label class="badge badge-success">In warranty</label></td>';
               }
               else
               {
               	$html.= '<td><label class="badge badge-danger">No warranty</label></td>';
               }

               if ($warranty1 >= $now)
               {
               	$html.= '<td><label class="badge badge-success">In warranty</label></td>';
               }
               else
               {
               	$html.= '<td><label class="badge badge-danger">No warranty</label></td>';
               }

               $html.= '<td>'. $data->cus_phone .'</td>';
               $html.= '<td>'.$data->cus_address .'</td>';

               if ($now > $yellowtime)
               {
               	$html.= '<td> <span class="text-danger">'. $diff .'</span></td>';
               }
               else
               {
               	if ($now > $greentime && $now < $yellowtime)
               	{
               		$html.= '<td> <span class="text-warning">'. $diff .'</span></td>';
               	}
               	else
               	{
               		$html.= '<td> <span class="text-success">'. $diff .'</span></td>';
               	}
               	
               }

               $html.= '<td>'.$data->cus_gri_grievance .'</td>';

               if($data->cus_gri_status == 0) 
               {
 				$html.= '<td><a href="'.base_url("crm/print_complaint_single/$data->cus_gri_id").'" target="_blank"><label class="badge badge-danger">Open</label></a></td>';
 			}
 			else
 			{
				$html.= '<td><a href="'.base_url("crm/print_complaint_single/$data->cus_gri_id").'" target="_blank"><label class="badge badge-success">Closed</label></a></td>';
			}


			if($data->cus_gri_status == 0) 
			{
                    $html.= '<td>NA</td>';
               } 
               else 
               { 
                    $html.= '<td>'.$data->cus_gri_feedback.'</td>';
			}

			$html.= '<td>'.$data->sp_company.'</td>';
               $html.= '<td>'.$data->sp_contact_name .'</td>';
			$html.= '<td>'. $data->sp_phone .'</td>';
               $html.= '<td>'. $data->cus_gri_reply .'</td>';
			$html.= '<td>'. $data->cus_gri_date .'</td>';


			$html.='<tr>';  
		}
		echo $html;
		
	}*/

	public function delete_customer_complaint_single($cus_gri_id)
	{
		if ($this->adminmodel->delete_customer_complaint_single($cus_gri_id, $reason)) 
		{
			$this->session->set_flashdata('message' , 'Data Deleted Successfully');
				redirect('admin/view_customer_complaints');
		}
		else
		{
				$this->session->set_flashdata('error', 'Error in adding data');
				redirect('admin/view_customer_complaints');
		}
	}


	


	public function print_complaint_single($cus_gri_id)
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		$data['notification'] = $this->adminmodel->view_emp_notification($emp_id);
		$data['not_count'] = $this->adminmodel->count_emp_notification($emp_id);

		$data['cus'] = $this->adminmodel->view_customer_complaint_single($cus_gri_id);

		$data1 = $data['cus'];
		$bar_id =  $data1->bar_id;
		$cus_id = $data1->cus_gri_cus_id;
		$data['message_count'] = $this->adminmodel->count_received_message($emp_id);
		$data['no_reply_day'] = $this->adminmodel->no_reply_day($emp_id);
		
		$sp_id = $data1->cus_gri_service_pro;
		$data['technician'] = $this->adminmodel->view_technician_of_service_provider($sp_id);
		$data['spares'] = $this->adminmodel->view_spare_detail_by_barcode($bar_id);
		$data['replaced'] = $this->adminmodel->get_replaced_spare_of_product($cus_id);

		$data['admin'] = $this->adminmodel->admin_detail();

		$data['open_comp'] = $this->adminmodel->view_customer_complaints_open_count();
		$this->load->view('admin/print_customer_complaint', $data);
	}

	public function view_service_provider()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		$data['service_provider'] = $this->adminmodel->view_all_service_pro();
		
		$data['open_comp'] = $this->adminmodel->view_customer_complaints_open_count();
		$this->load->view('includes/sidebar-admin', $data);
		$this->load->view('admin/view_service_provider');
	}


	public function inactive_service_provider($sp_id)
	{
		if ($this->adminmodel->inactive_service_provider($sp_id)) {
			$this->session->set_flashdata('message' , 'Action successfully');
			return redirect('admin/view_service_provider');
		}
		else
		{
			$this->session->set_flashdata('message' , 'An error occured');
			return redirect('admin/view_service_provider');
		}
	}

	public function activate_service_provider($sp_id)
	{
		if ($this->adminmodel->activate_service_provider($sp_id)) {
			$this->session->set_flashdata('message' , 'Action successfully');
			return redirect('admin/view_service_provider');
		}
		else
		{
			$this->session->set_flashdata('message' , 'An error occured');
			return redirect('admin/view_service_provider');
		}
	}

	public function view_spares()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		
		$data['spares'] = $this->adminmodel->view_spares_all();
 		$this->load->view('includes/sidebar-admin', $data);
		$this->load->view('admin/view_spares');
	}

	public function edit_spare($spare_id)
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		
		$data['spare_single'] = $this->adminmodel->view_single_spare($spare_id);
 		$this->load->view('includes/sidebar-admin', $data);
		$this->load->view('admin/edit_spare');
	}

	public function view_product()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		
		$data['product'] = $this->adminmodel->view_all_products();
		$this->load->view('includes/sidebar-admin', $data);
		$this->load->view('admin/view_product');
	}

	public function edit_product($pro_id)
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		
		$data['category'] = $this->adminmodel->get_category();
		$data['pro_single'] = $this->adminmodel->view_single_product($pro_id);
		$data['pro_spares'] = $this->adminmodel->product_spares($pro_id);
		$data['all_spares'] = $this->adminmodel->view_all_spares();
 		$this->load->view('includes/sidebar-admin', $data);
		$this->load->view('admin/edit_product');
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

		$data['dealer'] = $this->adminmodel->view_dealer_all();
		
		$this->load->view('includes/sidebar-admin', $data);
		$this->load->view('admin/view_dealer');
	}

	public function inactivate_dealer_single($deal_id)
	{
		if ($this->adminmodel->inactivate_deal($deal_id)) 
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

	public function activate_dealer_single($deal_id)
	{
		if ($this->adminmodel->activate_deal($deal_id)) 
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


	/*public function view_distributor()
	{
		$data['title'] = 'Dashboard';
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		$data['zone'] = $this->adminmodel->all_zones();		
		$data['state'] = $this->adminmodel->all_states();		
		$data['city'] = $this->adminmodel->all_city();		
		$data['town'] = $this->adminmodel->all_town();		

		$data['dealer'] = $this->adminmodel->view_distributor_all_active();
		
		$this->load->view('includes/sidebar-admin', $data);
		$this->load->view('admin/view_dealer');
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
		
		$this->load->view('includes/sidebar-admin', $data);
		$this->load->view('admin/view_dealer');
	}*/




	




	public function view_transport_picklist()
	{
		$data['order_count'] = $this->adminmodel->pickup_count();
		$this->load->view('includes/sidebar-admin', $data);
		$this->load->view('admin/view_transport_picklist', $data);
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

		$this->load->view('dataadmin/view_trasnport_pick_list', $data);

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
		$this->load->view('includes/sidebar-admin', $data);
		$this->load->view('admin/view_transport_picklist_active', $data);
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

		$this->load->view('dataadmin/view_trasnport_pick_list_active', $data);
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
		$this->load->view('includes/sidebar-admin', $data);
		$this->load->view('admin/view_transport_dcprint', $data);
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

		$this->load->view('dataadmin/view_trasnport_dc_print', $data);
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
		$this->load->view('includes/sidebar-admin', $data);
		$this->load->view('admin/view_transport_complete', $data);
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

		$this->load->view('dataadmin/view_transport_complete', $data);

	}



	public function view_transport_cancelled()
	{
		$data['order_count'] = $this->adminmodel->pickup_count();
		$this->load->view('includes/sidebar-admin', $data);
		$this->load->view('admin/view_transport_cancelled', $data);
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

		$this->load->view('dataadmin/view_transport_cancelled_data', $data);
	}

	public function view_orders_without_barcodes()
	{
		$data['order_count'] = $this->adminmodel->pickup_count();
		$d = $this->db->select('*')
						->from('trans_wihout_scan')
						->join('transport', 'transport.trans_id = trans_wihout_scan.tws_trans_id')
						->join('state', 'state.state_id = transport.t_state', 'left')
						->join('service_provider', 'service_provider.sp_id = transport.t_sp_id','left')
						->join('dealer', 'dealer.deal_id = transport.t_dis_id','left')
						->join('bill', 'bill.bill_trans_id = transport.trans_id', 'left')
						->join('dispatch_source', 'dispatch_source.ds_id = transport.t_source', 'left')
						->join('emp', 'emp.emp_id = transport.t_source', 'left')
						->order_by('tws_trans_id', 'DESC')
						->get();
		$data['transport'] = $d->result();

		$this->load->view('includes/sidebar-admin', $data);
		$this->load->view('admin/view_orders_without_barcodes', $data);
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

	public function send_to_packer($trans_id)
	{
		if ($this->adminmodel->send_to_packer($trans_id)) 
		{
			$this->session->set_flashdata('message' , 'Data Updated Successfully');
			if(!empty($_SERVER['HTTP_REFERER'])){
			redirect($_SERVER['HTTP_REFERER']);
			}
		}
		else
		{
			$this->session->set_flashdata('error' , 'An error occured');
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

		$data['del_agent'] = $this->adminmodel->view_delivery_agent_all();

		$data['transporter'] = $this->adminmodel->view_transporter_all();

		$data['pro'] = $this->adminmodel->view_all_products();
		$data['spare'] = $this->adminmodel->view_all_spares();

		$this->load->view('includes/sidebar-admin');
		$this->load->view('admin/view_transport_single', $data);
	}

	public function view_dc($trans_id)
	{
		
		$data['admin'] = $this->adminmodel->admin_detail();
		

		
		$data['transport'] = $this->adminmodel->view_product_dispatch_single($trans_id);
		$transport = $this->adminmodel->view_product_dispatch_single($trans_id);

		$data['ta'] = $this->adminmodel->view_transport_amount($trans_id);
		$data['order_count'] = $this->adminmodel->pickup_count();

		$this->load->view('includes/sidebar-admin');
		$this->load->view('admin/view_dc', $data);
	}




	public function view_product_return_panel()
	{
		$data['order_count'] = $this->adminmodel->pickup_count();

		$this->load->view('includes/sidebar-admin');
		$this->load->view('admin/view_product_dispatch_return', $data);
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
		$this->load->view('includes/sidebar-admin');
		$this->load->view('admin/view_product_dispatch_return_single', $data);
	}


	public function view_product_return()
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
						->limit('40', $start)
						->get();
		$dd = $d->result();
		$html = '';
		foreach ($dd as $data ) {
			$html.=	'<tr>';

            	$html.= '<td>'.$data->trans_id.'</td>';

            	if ($data->t_lr) {
	             $html.= '<td>'.$data->t_lr.'</td>';
	            } else {
	             $html.= '<td><p class="text-danger">LR Not Entered</p></td>';  
	            }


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

	public function view_employee()
	{
		$this->load->model('adminmodel');
		$data['emp_all'] = $this->adminmodel->view_emp_all();
		$data['zone'] = $this->adminmodel->all_zone();
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		
		$this->load->view('includes/sidebar-admin', $data);
		$this->load->view('admin/view_emp', $data);
	}

	public function inactivate_emp($emp_id)
	{
		$data = $this->adminmodel->inactivate_emp($emp_id);
		if ($data) {
			if(!empty($_SERVER['HTTP_REFERER'])){
						redirect($_SERVER['HTTP_REFERER']);
					}
		}
	}
	public function activate_emp($emp_id)
	{
		$data = $this->adminmodel->activate_emp($emp_id);
		if ($data) {
			if(!empty($_SERVER['HTTP_REFERER'])){
						redirect($_SERVER['HTTP_REFERER']);
					}
		}
	}

	public function view_emp_edit($single_emp)
	{
		$this->load->model('adminmodel');
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		$data['oth_emp'] = $this->adminmodel->view_single_emp($single_emp);
		$data['message_count'] = $this->adminmodel->count_received_message($emp_id);
		$data['no_reply_day'] = $this->adminmodel->no_reply_day($emp_id);
		
		$data['role'] = $this->adminmodel->all_job_roles();
		
		$this->load->view('includes/sidebar-admin', $data);
		$this->load->view('hr/edit_emp', $data);
	}

	public function view_target()
	{
		$this->load->model('adminmodel');
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$data['emp_all'] = $this->adminmodel->view_emp();
		
		
		$data['target'] = $this->adminmodel->view_targets(); 
		$this->load->view('includes/sidebar-admin', $data);
		$this->load->view('admin/view_target', $data);
	}

	public function view_financial_year_target()
	{
		$this->load->model('adminmodel');
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$data['emp_all'] = $this->adminmodel->view_emp();
		
		$data['target'] = $this->adminmodel->view_targets(); 
		$this->load->view('includes/sidebar-admin', $data);
		$this->load->view('admin/view_financial_year_target', $data);
	}

	public function view_financial_year_target_whole()
	{
		$this->load->model('adminmodel');
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$data['emp_all'] = $this->adminmodel->view_emp();
		
		$data['target'] = $this->adminmodel->view_targets(); 
		$this->load->view('includes/sidebar-admin', $data);
		$this->load->view('admin/view_financial_year_target_whole', $data);
	}


	public function current_month_bills_total()
	{
		$this->load->model('adminmodel');
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$data['emp_all'] = $this->adminmodel->view_emp();
		
		$data['target'] = $this->adminmodel->view_targets(); 
		$this->load->view('includes/sidebar-admin', $data);
		$this->load->view('admin/current_month_bills_total', $data);
	}


	public function current_month_bills_total_emp()
	{
		$this->load->model('adminmodel');
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$data['emp_all'] = $this->adminmodel->view_emp();
		
		$data['target'] = $this->adminmodel->view_targets_specifics(); 
		$this->load->view('includes/sidebar-admin', $data);
		$this->load->view('admin/current_month_bills_total_emp', $data);
	}






	public function view_added_stock()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		$this->load->view('includes/sidebar-admin', $data);
		$this->load->view('admin/view_added_stock');
	}

	public function view_added_stock_data()
	{
		$session = $this->adminmodel->view_financial_year();
		$emp_id = $this->session->userdata('emp_id');

		$start = $this->input->post('start');
		$d =  $this->db->select('*')
						->from('stock_add')
						->join('vendor', 'vendor.vendor_id = stock_add.st_add_vendor_id', 'left')
						->join('spares', 'spares.spare_id = stock_add.st_add_item_id', 'left')
						->where('st_add_date >=', $session->fy_start_date)
						->where('st_add_date <=', $session->fy_end_date)
						->limit('40', $start)
						->order_by('st_add_id', 'DESC')
						->get();
		$dd = $d->result();

		$html = '';
		foreach ($dd as $data ) {
			$html.=	'<tr>';
				$checked = (int)$data->st_add_good + (int)$data->st_add_damage; 
				$unchecked = (int)$data->st_add_quantity - $checked ;
            	
        $html.= '<td>'.$data->st_add_id.'</td>';
				$html.= '<td>'.$data->vendor_company .'</td>';
				$html.= '<td>'.date("d-m-Y", strtotime($data->st_add_date)).'</td>';
				$html.= '<td>'.$data->st_add_lr .'</td>';
				$html.= '<td>'.$data->st_add_invoice .'</td>';
				$html.= '<td>'.$data->st_add_transporter .'</td>';
				$html.= '<td>'.$data->spare_code .'</td>';
				$html.= '<td>'.$data->spare_name .'</td>';
				$html.= '<td>'.$data->st_add_quantity .'</td>';
				$html.= '<td>'.$data->st_add_good.'</td>';
				$html.= '<td><span class="text-danger">'.$data->st_add_damage.'</span></td>';

				                
				
                $html.= '<td>'. $unchecked .'</td>';

                $html.= '<div id="my'. $data->st_add_id.'" class="modal fade" role="dialog">
                              <div class="modal-dialog">

                                <!-- Modal content-->
                                <div class="modal-content">
                                  
                                  <div class="modal-body">
                                     '. form_open('stock/add_as_good_product/'.$data->st_add_id).' 
                                        <h4>Add Stock Good</h4>
                                         '.form_hidden('spare_id', $data->spare_id).'
                                         '.form_hidden('firm', $data->st_add_firm).'
                                         '.form_hidden('total', $data->st_add_quantity).'
                                        <div class="form-group">
                                          <label>Good Quantity</label>
                                          '.form_input(['name' => 'quantity' , 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "Enter Quantity" , 'required' => '', 'value' => set_value('quantity')  ]).' 
                                        </div>
                                        <div class="form-group">
                                          <label>Damage Quantity</label>
                                           '.form_input(['name' => 'damage' , 'type' => 'text' , 'class' => 'form-control' ,'placeholder' => "Enter Quantity Damage" , 'value' => set_value('damage')  ]).'
                                        </div>
                                        <button type="submit" class="btn btn-success mr-2">Submit</button>
                                        
                                    </form>
                                  </div>
                                  <div class="modal-footer">
                                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                  </div>
                                </div>

                              </div>
                            </div></td>';

                
            $html.='<tr>';       
		} 
		echo $html;
	}


	public function view_remaining_stock_spares()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		$data['spare'] = $this->adminmodel->view_all_spares();
		

		
		$this->load->view('includes/sidebar-admin', $data);
		$this->load->view('admin/view_stock_balance');
	}

	public function view_remaining_stock_spares_data()
	{
		$session = $this->adminmodel->view_financial_year();
		$emp_id = $this->session->userdata('emp_id');

		$start = $this->input->post('start');
		
		$data = $this->db->select('*')
					->from('spares')
					->join('unit' , 'unit.unit_id = spares.spare_unit', 'left')
					->limit('40', $start)
					->get();
		$dd = $data->result();

		$html = '';
		foreach ($dd as $spare ) {
			$html.=	'<tr>';

			$session = $this->adminmodel->view_financial_year();
            $check = $this->adminmodel->view_spare_stock_is_added($spare->spare_id, $session->fy_start_date, $session->fy_end_date);
            $stock_no = $this->adminmodel->total_spare_added_entry_numbers($spare->spare_id, $session->fy_start_date, $session->fy_end_date);
            $rnd = $this->adminmodel->total_spares_used_in_products_between_dates($spare->spare_id, $session->fy_start_date, $session->fy_end_date);

            $stock = $this->adminmodel->total_spare_added($spare->spare_id, $session->fy_start_date, $session->fy_end_date);  

            ////////////////////////////Opening Stock ////////////////////////////////

            $stock_opening = $this->adminmodel->total_spare_added_before($spare->spare_id, $session->fy_start_date, $session->fy_end_date); 
            $stock_used_before = $this->adminmodel->total_spares_used_in_products_between_dates_opening($spare->spare_id, $session->fy_start_date, $session->fy_end_date);

            $openingStock = $stock_opening->st_add_good - $stock_used_before->sii_quantity;

            //////////////////////////// Opening Stock ////////////////////////////////

            //////////////////////////// Closing Stock ////////////////////////////////

            $closingStock = $openingStock + $stock->st_add_good - $stock->st_add_damage - $rnd->sii_quantity;

            //////////////////////////// Closing Stock ////////////////////////////////


            $html.= '<td> <p class="tx-dark mg-b-0"><a href="" class="tx-dark mg-b-0 tx-semibold">#'.$spare->spare_id.'</a> | '.$spare->spare_name.'</p>
                                          <span class="tx-12 mg-b-0 tx-gray-500">Spare Code:'. $spare->spare_code .''. $check.'</span></td>';
            

            $html.='<td>'.$openingStock.'</td>';

            if ($check > 0) 
            {
             	$html.= '<td>'.$stock->st_add_quantity.'</td>';
            } else {
            	$html.= '<td>NA</td>'; 
            }


            if ($check > 0) 
            {
             	$html.= '<td>'.$stock->st_add_good.'</td>';
            } else {
            	$html.= '<td>NA</td>'; 
            }

            if ($check > 0) 
            {	
             	$html.= '<td>'.$stock->st_add_damage.'</td>';
            } else {
            	$html.= '<td>NA</td>'; 
            }


            if ($check > 0) 
            {	
             	$html.= '<td>'.$stock->st_add_damage_return_quantity.'</td>';
            } else {
            	$html.= '<td>NA</td>'; 
            }

            $html.= '<td>'.$rnd->sii_quantity.'</td>';

            $html.='<td>'.$closingStock.'</td>';  

            $html.='</tr>';                         
        }
        echo $html;
	}


	public function search_spare_stock()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		$data['spare'] = $this->adminmodel->view_all_spares();
		$query = $this->input->post('query');

		$da = $this->db->select('*')
					->from('spares')
					->join('unit' , 'unit.unit_id = spares.spare_unit', 'left')
					->group_start()->like('spare_name' , $query)->group_end()
					->order_by('spare_id', 'desc')
					->get();
		 $dd = $da->result();

		$data['query'] = $dd;
		$this->load->view('includes/sidebar-admin', $data);
		$this->load->view('admin/search_stock_balance');
	}

	public function view_stock_low()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		$data['stock'] = $this->adminmodel->view_stock_low_on_count_data();

			
		$this->load->view('includes/sidebar-admin', $data);
		$this->load->view('admin/view_stock_low');
	}
	
	public function product_stock_balance()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		//$data['product'] = $this->adminmodel->view_all_products();

		$data['product'] = $this->adminmodel->total_product_stock();

		
		$this->load->view('includes/sidebar-admin', $data);
		$this->load->view('admin/view_product_stock_balance');
	}

	public function view_vendor()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		$data['vendor'] = $this->adminmodel->view_vendor();


		
		$this->load->view('includes/sidebar-admin', $data);
		$this->load->view('admin/view_vendor', $data);
	}

	public function product_sales()
	{
		$data['mon'] = date('m'); // n returns the month without leading zeros (1-12)
		$data['yr'] = date('Y'); // Y returns the year in 4-digit format (e.g., 2023)
		$data['product'] =  $this->adminmodel->view_all_products();
		$data['order_count'] = $this->adminmodel->pickup_count();

		$this->load->view('includes/sidebar-admin', $data);
		$this->load->view('admin/product_sales');
	}

	public function product_sales_month_year()
	{
		$data['mon'] = $this->input->post('month');
		$data['yr'] = $this->input->post('year');
		$data['product'] =  $this->adminmodel->view_all_products();
		$data['order_count'] = $this->adminmodel->pickup_count();

		$this->load->view('includes/sidebar-admin', $data);
		$this->load->view('admin/product_sales');
	}

  public function inactive_product($pro_id)
	{
		if ($this->adminmodel->inactive_product($pro_id)) {
			$this->session->set_flashdata('message' , 'Action successfully');
			return redirect('admin/view_product');
		}
		else
		{
			$this->session->set_flashdata('message' , 'An error occured');
			return redirect('admin/view_product');
		}
	}

	public function active_product($pro_id)
	{
		if ($this->adminmodel->active_product($pro_id)) {
			$this->session->set_flashdata('message' , 'Action successfully');
			return redirect('admin/view_product');
		}
		else
		{
			$this->session->set_flashdata('message' , 'An error occured');
			return redirect('admin/view_product');
		}
	}



	public function inactive_spare($spare_id)
	{
		if ($this->adminmodel->inactive_spare($spare_id)) {
			$this->session->set_flashdata('message' , 'Action successfully');
			if(!empty($_SERVER['HTTP_REFERER'])){
				redirect($_SERVER['HTTP_REFERER']);
				}
		}
		else
		{
			$this->session->set_flashdata('message' , 'An error occured');
			if(!empty($_SERVER['HTTP_REFERER'])){
				redirect($_SERVER['HTTP_REFERER']);
				}
		}
	}

	public function active_spare($spare_id)
	{
		if ($this->adminmodel->active_spare($spare_id)) {
			$this->session->set_flashdata('message' , 'Action successfully');
			if(!empty($_SERVER['HTTP_REFERER'])){
				redirect($_SERVER['HTTP_REFERER']);
				}
		}
		else
		{
			$this->session->set_flashdata('message' , 'An error occured');
			if(!empty($_SERVER['HTTP_REFERER'])){
				redirect($_SERVER['HTTP_REFERER']);
				}
		}
	}

	public function view_delivery_tranport_charge()
	{
		$this->load->helper('date');
		$emp_id = $this->session->userdata('emp_id');

		///////////////////////////////////////////////// NEW SECTION ////////////////////////
		$data['transport'] = NULL;
		///////////////////////////////////////////////// NEW SECTION ////////////////////////
		
		$this->load->view('includes/sidebar-admin');
		$this->load->view('admin/view_delivery_charge', $data);
	}

	public function view_delivery_tranport_charge_value()
	{
		$this->load->helper('date');
		$emp_id = $this->session->userdata('emp_id');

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
		
		$this->load->view('includes/sidebar-admin');
		$this->load->view('admin/view_delivery_charge', $data);
	}


	/*public function view_delivery_tranport_charge_data($offset = 0, $limit = 10)
	{
		$this->load->helper('date');
		$emp_id = $this->session->userdata('emp_id');
		$session = $this->adminmodel->view_financial_year();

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
	}*/


	public function view_service_provider_complaints()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		$data['service_provider'] = $this->adminmodel->view_all_service_pro();
		
		$data['open_comp'] = $this->adminmodel->view_customer_complaints_open_count();
		$this->load->view('includes/sidebar-admin', $data);
		$this->load->view('admin/view_service_provider_complaints');
	}

	public function view_complaint_between_dates_of_service_provider()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		$data['service_provider'] = $this->adminmodel->view_all_service_pro();

		$sdate = $this->input->post('sdate');
		$edate = $this->input->post('edate');
		$sp = $this->input->post('service_pro');

		$d = $this->db->select('* ')
				 ->from('cus_grievance')
				 ->join('customer', 'customer.cus_id = cus_grievance.cus_gri_cus_id','left')
				 /*->join('lead_source', 'cus_grievance.cus_gri_source = lead_source.ls_id', 'left')
				 ->join('barcode', 'barcode.bar_barcode = customer.cus_pro_barcode', 'left')	
				 ->join('product', 'barcode.bar_pro_id = product.pro_id', 'left')
				 ->join('category', 'product.pro_cat = category.cat_id', 'left')*/
				 ->join('service_provider' , 'cus_grievance.cus_gri_service_pro = service_provider.sp_id', 'left')	
				 ->order_by('cus_gri_id', 'desc')			
				 ->where('cus_gri_date >=', $sdate)
				 ->where('cus_gri_date <=', $edate)	 
				 ->where('cus_gri_service_pro', $sp)	 
				 ->get();

		$dd = $d->result();
		$data['complaints'] = $dd;
		
		$this->load->view('includes/sidebar-admin', $data);
		$this->load->view('crm/service_provider_complaints');
	}


	public function view_zone()
	{
		$data['zone'] = $this->adminmodel->all_zones();
		
		$this->load->view('includes/sidebar-admin', $data);
		$this->load->view('admin/view_zone');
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
		
		$this->load->view('includes/sidebar-admin', $data);
		$this->load->view('admin/view_state');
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
		
		$this->load->view('includes/sidebar-admin', $data);
		$this->load->view('admin/view_city', $data);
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
		
		$this->load->view('includes/sidebar-admin', $data);
		$this->load->view('admin/view_town', $data);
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

	public function view_complaint_types()
	{

		$data['cct'] = $this->adminmodel->view_customer_complaint_type();
		
		$this->load->view('includes/sidebar-admin', $data);
		$this->load->view('admin/view_complaint_types', $data);
	}

	public function delete_complaint_type($cct_id)
	{
		if ($this->adminmodel->delete_complaint_type($cct_id)) 
		{
			$this->session->set_flashdata('message' , 'Data Deleted Successfully');
				if(!empty($_SERVER['HTTP_REFERER'])){
				redirect($_SERVER['HTTP_REFERER']);
				}
		}
		else
		{
				$this->session->set_flashdata('error', 'Error in adding data');
				if(!empty($_SERVER['HTTP_REFERER'])){
				redirect($_SERVER['HTTP_REFERER']);
				}
		}
	}


	public function view_other_brands()
	{

		$data['ap'] = $this->adminmodel->view_other_brands();
		
		$this->load->view('includes/sidebar-admin', $data);
		$this->load->view('admin/view_other_brands', $data);
	}

	public function delete_other_brands($cob_id)
	{
		if ($this->adminmodel->delete_other_brands($cob_id)) 
		{
			$this->session->set_flashdata('message' , 'Data Deleted Successfully');
				if(!empty($_SERVER['HTTP_REFERER'])){
				redirect($_SERVER['HTTP_REFERER']);
				}
		}
		else
		{
				$this->session->set_flashdata('error', 'Error in adding data');
				if(!empty($_SERVER['HTTP_REFERER'])){
				redirect($_SERVER['HTTP_REFERER']);
				}
		}
	}




	public function add_category()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		
		$data['category'] = $this->adminmodel->get_category();
		$this->load->view('includes/sidebar-admin', $data);
		$this->load->view('account/add_category');
	}

	public function edit_category($cat_id)
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		
		$data['category'] = $this->adminmodel->single_category($cat_id);
		$this->load->view('includes/sidebar-admin', $data);
		$this->load->view('account/edit_category');
	}

	public function view_category()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		
		$data['category'] = $this->adminmodel->get_category();
		$this->load->view('includes/sidebar-admin', $data);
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
		$this->load->view('includes/sidebar-admin', $data);
		$this->load->view('account/add_subcategory');
	}

	public function view_subcategory()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		
		$data['subcategory'] = $this->adminmodel->get_subcategory();
		$this->load->view('includes/sidebar-admin', $data);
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

	public function switch() {
    $this->load->view('admin/database_switch');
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
			
			redirect ('admin/view_payments_account_wise_single_account/'.$taa_id);
		}
		else
		{
			$data['payments'] = array();
			$data['sp_ledger_pay'] = array();
			$data['deal_ledger_pay'] = array();
			$this->load->view('includes/sidebar-admin', $data);
			$this->load->view('admin/view_payments_account_wise');
		}

		
	}


	public function view_payments_account_wise_single_account()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$data['account'] = $this->adminmodel->view_payment_account();

		$taa_id = $this->input->post('account');
		$sdate = $this->input->post('sdate');
		$edate = $this->input->post('edate');


		$data['payments'] = $this->adminmodel->view_payments_account_wise($taa_id, $sdate, $edate);
		$data['sp_ledger_pay'] = $this->adminmodel->view_sp_ledger_account_wise($taa_id, $sdate, $edate);
		$data['deal_ledger_pay'] = $this->adminmodel->view_deal_ledger_account_wise($taa_id, $sdate, $edate);
		
		$this->load->view('includes/sidebar-admin', $data);
		$this->load->view('admin/view_payments_account_wise');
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

		$this->load->view('includes/sidebar-admin', $data);
		$this->load->view('admin/view_ledger_of_deal');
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

		$this->load->view('includes/sidebar-admin', $data);
		$this->load->view('admin/view_ledger_of_sp');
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

	public function sale_report_dept()
	{		
		$data['telecaller'] = NULL;
		$data['status'] = NULL;

		$data['cre'] = $this->adminmodel->view_all_cre();
		$data['job_role'] = $this->adminmodel->all_job_roles();

		$this->load->view('includes/sidebar-admin', $data);
		$this->load->view('admin/sale_report_dept', $data);
	}

	public function sale_report_dept_data()
	{		
		$telecaller = $this->input->post('telecaller');
		$sdate = $this->input->post('sdate');
		$edate = $this->input->post('edate');
		$status = $this->input->post('status');


		$data['telecaller'] = $telecaller;
		$data['sdate'] = $sdate;
		$data['edate'] = $edate;
		$data['status'] = $status;

		$data['cre'] = $this->adminmodel->view_all_cre();
		$data['job_role'] = $this->adminmodel->all_job_roles();

		$this->load->view('includes/sidebar-admin', $data);
		$this->load->view('admin/sale_report_dept', $data);
	}

	public function sale_report_service_provider()
	{
		$data['service_provider'] = NULL;
		$data['status'] = NULL;

		$data['sp'] = $this->adminmodel->view_all_service_pro();
		

		$this->load->view('includes/sidebar-admin', $data);
		$this->load->view('admin/sale_report_service_provider', $data);
	}

	public function sale_report_service_provider_data()
	{
		$telecaller = $this->input->post('service_provider');
		$sdate = $this->input->post('sdate');
		$edate = $this->input->post('edate');
		$status = $this->input->post('status');


		$data['service_provider'] = $telecaller;
		$data['sdate'] = $sdate;
		$data['edate'] = $edate;
		$data['status'] = $status;

		$data['sp'] = $this->adminmodel->view_all_service_pro();

		$this->load->view('includes/sidebar-admin', $data);
		$this->load->view('admin/sale_report_service_provider', $data);
	}


	public function view_payments()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		$data['transport'] = array();

		$data['modes'] = $this->adminmodel->view_payment_modes();
		$data['account'] = $this->adminmodel->view_payment_account();
		
		$this->load->view('includes/sidebar-admin', $data);
		$this->load->view('admin/view_payments');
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
		
		$this->load->view('includes/sidebar-admin', $data);
		$this->load->view('admin/view_payments');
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
		
		$this->load->view('includes/sidebar-admin', $data);
		$this->load->view('admin/view_payments');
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
		
		$this->load->view('includes/sidebar-admin', $data);
		$this->load->view('admin/view_payments');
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
				return redirect('admin/view_payments_of_transport_single_by_id/'.$trans_id);
			}
			else
			{
				$this->session->set_flashdata('message', 'Error in adding data');
				return redirect('admin/view_payments_of_transport_single_by_id/'.$trans_id);
			}
		}
		else
		{
			$this->session->set_flashdata('message', 'Error in adding data');
			return redirect('admin/view_payments_of_transport_single_by_id/'.$trans_id);
		}
	}
	

}

