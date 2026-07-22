<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Service extends CI_Controller {

	public function __construct()
	{
	    parent::__construct();
	    
	    $this->load->library('session');
	    if(! $this->session->userdata('sp_id'))
		return redirect('Logins/service_login');
		date_default_timezone_set('Asia/Kolkata');
		$this->load->model('adminmodel');
		$this->load->library('numbertowords');
	}



	public function index()
	{
		$sp_id = $this->session->userdata('sp_id');

		$first_day_this_month = date('Y-m-01'); // hard-coded '01' for first day
		$last_day_this_month  = date('Y-m-t');

		$session = $this->adminmodel->view_financial_year();

		$d = $this->db->select('* ')
				 ->from('cus_grievance')
				 ->where('cus_gri_status' , '0')
				 ->where('cus_gri_status_service' , '0')
				 ->where('cus_gri_cancel' , '1')
				 ->where('cus_gri_service_pro', $sp_id)
				 ->where('cus_gri_date >=', $session->fy_start_date)
				 ->where('cus_gri_date <=', $session->fy_end_date)	  
				 ->get();

		$data['open_comp'] = $d->num_rows();

		$dd = $this->db->select('* ')
				 ->from('cus_grievance')
				 ->where('cus_gri_status_service' , '1')
				 ->where('cus_gri_service_pro', $sp_id)
				 ->where('cus_gri_date >=', $session->fy_start_date)
				 ->where('cus_gri_date <=', $session->fy_end_date)	 
				 ->get();

		$data['closed_comp'] = $dd->num_rows();

		
		
		
		$this->load->view('includes/sidebar-service', $data);
		$this->load->view('service/dashboard', $data);
	}

	public function view_customer_complaints()
	{
		$this->load->helper('date');
		$sp_id = $this->session->userdata('sp_id');
		
		$session = $this->adminmodel->view_financial_year();
		
		$start = $this->input->post('start');
		$d = $this->db->select('* ')
				 ->from('cus_grievance')
				 ->where('cus_gri_status' , '0')
				 ->where('cus_gri_status_service' , '0')
				 ->where('cus_gri_cancel' , '1')
				 ->join('customer', 'customer.cus_id = cus_grievance.cus_gri_cus_id','left')	
				 ->order_by('cus_gri_id', 'desc')		
				 ->where('cus_gri_service_pro', $sp_id)	
				 ->where('cus_gri_date >=', $session->fy_start_date)
				 ->where('cus_gri_date <=', $session->fy_end_date)	 
				 //->limit($limit, $offset)
				 ->get();

		$data['transport'] = $d->result();
		
		$this->load->view('includes/sidebar-service', $data);
		$this->load->view('service/view_customer_complaints');
	}


	/*public function view_customer_complaints_data($offset = 0, $limit = 10)
	{
		$this->load->helper('date');
		$sp_id = $this->session->userdata('sp_id');
		$session = $this->adminmodel->view_financial_year();
		
		$start = $this->input->post('start');

		$d = $this->db->select('* ')
				 ->from('cus_grievance')
				 ->where('cus_gri_status' , '0')
				 ->where('cus_gri_status_service' , '0')
				 ->where('cus_gri_cancel' , '1')
				 ->join('customer', 'customer.cus_id = cus_grievance.cus_gri_cus_id','left')	
				 ->order_by('cus_gri_id', 'desc')		
				 ->where('cus_gri_service_pro', $sp_id)	
				 ->where('cus_gri_date >=', $session->fy_start_date)
				 ->where('cus_gri_date <=', $session->fy_end_date)	 
				 ->limit($limit, $offset)
				 ->get();

		$data['transport'] = $d->result();

		$this->load->view('service/data/view_customer_complaints_data', $data);
		
	}*/

	public function view_customer_complaints_cl()
	{
		$this->load->helper('date');
		$sp_id = $this->session->userdata('sp_id');
		
		$session = $this->adminmodel->view_financial_year();
		
		
		$firstDate = new DateTime('first day of this month');
		$fd = $firstDate->format('Y-m-d');

		
		$lastDate = new DateTime('last day of this month');
		$ld = $lastDate->format('Y-m-d') ;

		$start = $this->input->post('start');

		$d = $this->db->select('* ')
				 ->from('cus_grievance')
				 ->where('cus_gri_status_service' , '1')
				 ->where('cus_gri_cancel' , '1')
				 ->join('customer', 'customer.cus_id = cus_grievance.cus_gri_cus_id','left')
				 ->order_by('cus_gri_id', 'desc')			
				 ->where('cus_gri_date >=', $fd)
				 ->where('cus_gri_date <=', $ld)	 
				 ->where('cus_gri_service_pro', $sp_id)
				 ->get();

		$data['transport'] = $d->result();
		
		$this->load->view('includes/sidebar-service', $data);
		$this->load->view('service/view_customer_complaints_closed', $data);
	}

	/*public function view_customer_complaints_closed()
	{
		$this->load->helper('date');
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		$data['complaints'] = $this->adminmodel->view_customer_complaints_closed();
				
		$this->load->view('includes/sidebar-service', $data);
		$this->load->view('service/view_customer_complaints_closed');
	}*/



	public function view_customer_complaints_closed_data($offset = 0, $limit = 10)
	{
		$this->load->helper('date');
		$sp_id = $this->session->userdata('sp_id');
		$session = $this->adminmodel->view_financial_year();
		
		
		$firstDate = new DateTime('first day of this month');
		$fd = $firstDate->format('Y-m-d');

		
		$lastDate = new DateTime('last day of this month');
		$ld = $lastDate->format('Y-m-d') ;

		$start = $this->input->post('start');

		$d = $this->db->select('* ')
				 ->from('cus_grievance')
				 ->where('cus_gri_status_service' , '1')
				 ->where('cus_gri_cancel' , '1')
				 ->join('customer', 'customer.cus_id = cus_grievance.cus_gri_cus_id','left')
				 ->order_by('cus_gri_id', 'desc')			
				 ->where('cus_gri_date >=', $fd)
				 ->where('cus_gri_date <=', $ld)	 
				 ->where('cus_gri_service_pro', $sp_id)
				 ->limit($limit, $offset)
				 ->get();

		$data['transport'] = $d->result();

		$this->load->view('service/data/view_customer_complaints_closed_data', $data);

		
		
	}

	public function print_complaint_single($cus_gri_id)
	{
		
		$data['cus'] = $this->adminmodel->view_customer_complaint_single($cus_gri_id);
		$cus = $this->adminmodel->view_customer_complaint_single($cus_gri_id);
		$cus_id = $cus->cus_gri_cus_id;

		$data['admin'] = $this->adminmodel->admin_detail();

		$data['open_comp'] = $this->adminmodel->view_customer_complaints_open_count();
		$data['replaced'] = $this->adminmodel->get_replaced_spare_of_product($cus_id);
		$this->load->view('service/print_customer_complaint', $data);
	}

	public function view_customer_complaint_single($cus_gri_id)
	{
		
		$data['cus'] = $this->adminmodel->view_customer_complaint_single($cus_gri_id);

		$data1 = $data['cus'];
		$bar_id =  $data1->bar_id;
		$cus_id = $data1->cus_gri_cus_id;
		
		$sp_id = $data1->cus_gri_service_pro;
		$data['technician'] = $this->adminmodel->view_technician_of_service_provider($sp_id);
		$data['spares'] = $this->adminmodel->view_spare_detail_by_barcode($bar_id);
		$data['replaced'] = $this->adminmodel->get_replaced_spare_of_product($cus_id);

		$data['open_comp'] = $this->adminmodel->view_customer_complaints_open_count();
		$this->load->view('includes/sidebar-service', $data);
		$this->load->view('service/view_customer_complaint_single');
	}

	public function view_customer_complaint_single_step_2($cus_gri_id)
	{
		
		$data['cus'] = $this->adminmodel->view_customer_complaint_single($cus_gri_id);

		$data1 = $data['cus'];
		$bar_id =  $data1->bar_id;
		$cus_id = $data1->cus_gri_cus_id;
		
		$sp_id = $data1->cus_gri_service_pro;
		$data['technician'] = $this->adminmodel->view_technician_of_service_provider($sp_id);
		$data['spares'] = $this->adminmodel->view_spare_detail_by_barcode($bar_id);
		$data['replaced'] = $this->adminmodel->get_replaced_spare_of_product_single_comp($cus_id, $cus_gri_id);

		$data['open_comp'] = $this->adminmodel->view_customer_complaints_open_count();
		$this->load->view('includes/sidebar-service', $data);
		$this->load->view('service/view_customer_complaint_single_step_2');
	}

	public function scantest( $bs_id, $cus_gri_id)
	{
		$data['cus_gri_id'] = $cus_gri_id;
		/*$data['bar_id'] = $bar_id;*/
		$data['bs_id'] = $bs_id;

		$this->load->view('service/scantest', $data);
	}

	public function viewscandata()
	{
		$bs_id = $this->uri->segment(3);
		$cus_gri_id = $this->uri->segment(4);
		$new_barcode = $this->uri->segment(5);

		#Get New Barcode Spare Id and Details

		$new_spare = $this->adminmodel->view_barcode_spare_single_by_barcode($new_barcode);
		
		#Get Customer ID Form Complaint ID

		$comp = $this->adminmodel->view_customer_complaint_single($cus_gri_id);

		  $now = date('Y-m-d H:i:s');
                               if ($comp->cat_filter_warenty == 0) {
                                $warranty = date("Y-m-d ", strtotime('+0 days', strtotime($comp->cus_pro_purchase)));
                              } elseif ($comp->cat_filter_warenty == 1) {
                                $warranty = date("Y-m-d ", strtotime('+30 days', strtotime($comp->cus_pro_purchase)));
                              } elseif ($comp->cat_filter_warenty == 2) {
                                $warranty = date("Y-m-d ", strtotime('+60 days', strtotime($comp->cus_pro_purchase)));
                              } elseif ($comp->cat_filter_warenty == 3) {
                                $warranty = date("Y-m-d ", strtotime('+91 days', strtotime($comp->cus_pro_purchase)));
                              } elseif ($comp->cat_filter_warenty == 4) {
                                $warranty = date("Y-m-d ", strtotime('+121 days', strtotime($comp->cus_pro_purchase)));
                              } elseif ($comp->cat_filter_warenty == 5) {
                                $warranty = date("Y-m-d ", strtotime('+152 days', strtotime($comp->cus_pro_purchase)));
                              } elseif ($comp->cat_filter_warenty == 6) {
                                $warranty = date("Y-m-d ", strtotime('+183 days', strtotime($comp->cus_pro_purchase)));
                              } elseif ($comp->cat_filter_warenty == 7) {
                                $warranty = date("Y-m-d ", strtotime('+213 days', strtotime($comp->cus_pro_purchase)));
                              } elseif ($comp->cat_filter_warenty == 8) {
                                $warranty = date("Y-m-d ", strtotime('+244 days', strtotime($comp->cus_pro_purchase)));
                              } elseif ($comp->cat_filter_warenty == 9) {
                                $warranty = date("Y-m-d ", strtotime('+274 days', strtotime($comp->cus_pro_purchase)));
                              } elseif ($comp->cat_filter_warenty == 10) {
                                $warranty = date("Y-m-d ", strtotime('+304 days', strtotime($comp->cus_pro_purchase)));
                              } elseif ($comp->cat_filter_warenty == 11) {
                                $warranty = date("Y-m-d ", strtotime('+335 days', strtotime($comp->cus_pro_purchase)));
                              } elseif ($comp->cat_filter_warenty == 12) {
                                $warranty = date("Y-m-d ", strtotime('+365 days', strtotime($comp->cus_pro_purchase)));
                              } else {
                                $warranty = date("Y-m-d ", strtotime('+0 days', strtotime($comp->cus_pro_purchase)));
                              }

                              if ($comp->cat_electric_warenty == 0) {
                                $warranty1 = date("Y-m-d ", strtotime('+0 days', strtotime($comp->cus_pro_purchase)));
                              } elseif ($comp->cat_electric_warenty == 1) {
                                $warranty1 = date("Y-m-d ", strtotime('+30 days', strtotime($comp->cus_pro_purchase)));
                              } elseif ($comp->cat_electric_warenty == 2) {
                                $warranty1 = date("Y-m-d ", strtotime('+60 days', strtotime($comp->cus_pro_purchase)));
                              } elseif ($comp->cat_electric_warenty == 3) {
                                $warranty1 = date("Y-m-d ", strtotime('+91 days', strtotime($comp->cus_pro_purchase)));
                              } elseif ($comp->cat_electric_warenty == 4) {
                                $warranty1 = date("Y-m-d ", strtotime('+121 days', strtotime($comp->cus_pro_purchase)));
                              } elseif ($comp->cat_electric_warenty == 5) {
                                $warranty1 = date("Y-m-d ", strtotime('+152 days', strtotime($comp->cus_pro_purchase)));
                              } elseif ($comp->cat_electric_warenty == 6) {
                                $warranty1 = date("Y-m-d ", strtotime('+183 days', strtotime($comp->cus_pro_purchase)));
                              } elseif ($comp->cat_electric_warenty == 7) {
                                $warranty1 = date("Y-m-d ", strtotime('+213 days', strtotime($comp->cus_pro_purchase)));
                              } elseif ($comp->cat_electric_warenty == 8) {
                                $warranty1 = date("Y-m-d ", strtotime('+244 days', strtotime($comp->cus_pro_purchase)));
                              } elseif ($comp->cat_electric_warenty == 9) {
                                $warranty1 = date("Y-m-d ", strtotime('+274 days', strtotime($comp->cus_pro_purchase)));
                              } elseif ($comp->cat_electric_warenty == 10) {
                                $warranty1 = date("Y-m-d ", strtotime('+304 days', strtotime($comp->cus_pro_purchase)));
                              } elseif ($comp->cat_electric_warenty == 11) {
                                $warranty1 = date("Y-m-d ", strtotime('+335 days', strtotime($comp->cus_pro_purchase)));
                              } elseif ($comp->cat_electric_warenty == 12) {
                                $warranty1 = date("Y-m-d ", strtotime('+365 days', strtotime($comp->cus_pro_purchase)));
                              } else {
                                $warranty1 = date("Y-m-d ", strtotime('+0 days', strtotime($comp->cus_pro_purchase)));
                              }

        $amc = $this->adminmodel->view_last_amc_of_customer($comp->cus_id); 
        
        if($amc)
        	{
        		 									if ($amc->ap_electric  == 0) {
                                $warrantyae = date("Y-m-d ", strtotime('+0 days', strtotime($amc->amc_startdate)));
                              } elseif ($amc->ap_electric  == 1) {
                                $warrantyae = date("Y-m-d ", strtotime('+30 days', strtotime($amc->amc_startdate)));
                              } elseif ($amc->ap_electric  == 2) {
                                $warrantyae = date("Y-m-d ", strtotime('+60 days', strtotime($amc->amc_startdate)));
                              } elseif ($amc->ap_electric  == 3) {
                                $warrantyae = date("Y-m-d ", strtotime('+91 days', strtotime($amc->amc_startdate)));
                              } elseif ($amc->ap_electric  == 4) {
                                $warrantyae = date("Y-m-d ", strtotime('+121 days', strtotime($amc->amc_startdate)));
                              } elseif ($amc->ap_electric  == 5) {
                                $warrantyae = date("Y-m-d ", strtotime('+152 days', strtotime($amc->amc_startdate)));
                              } elseif ($amc->ap_electric  == 6) {
                                $warrantyae = date("Y-m-d ", strtotime('+183 days', strtotime($amc->amc_startdate)));
                              } elseif ($amc->ap_electric  == 7) {
                                $warrantyae = date("Y-m-d ", strtotime('+213 days', strtotime($amc->amc_startdate)));
                              } elseif ($amc->ap_electric  == 8) {
                                $warrantyae = date("Y-m-d ", strtotime('+244 days', strtotime($amc->amc_startdate)));
                              } elseif ($amc->ap_electric  == 9) {
                                $warrantyae = date("Y-m-d ", strtotime('+274 days', strtotime($amc->amc_startdate)));
                              } elseif ($amc->ap_electric  == 10) {
                                $warrantyae = date("Y-m-d ", strtotime('+304 days', strtotime($amc->amc_startdate)));
                              } elseif ($amc->ap_electric  == 11) {
                                $warrantyae = date("Y-m-d ", strtotime('+335 days', strtotime($amc->amc_startdate)));
                              } elseif ($amc->ap_electric  == 12) {
                                $warrantyae = date("Y-m-d ", strtotime('+365 days', strtotime($amc->amc_startdate)));
                              } else {
                                $warrantyae = date("Y-m-d ", strtotime('+0 days', strtotime($amc->amc_startdate)));
                              }

                              if ($amc->ap_filter  == 0) {
                                $warrantyaf = date("Y-m-d ", strtotime('+0 days', strtotime($amc->amc_startdate)));
                              } elseif ($amc->ap_filter  == 1) {
                                $warrantyaf = date("Y-m-d ", strtotime('+30 days', strtotime($amc->amc_startdate)));
                              } elseif ($amc->ap_filter  == 2) {
                                $warrantyaf = date("Y-m-d ", strtotime('+60 days', strtotime($amc->amc_startdate)));
                              } elseif ($amc->ap_filter  == 3) {
                                $warrantyaf = date("Y-m-d ", strtotime('+91 days', strtotime($amc->amc_startdate)));
                              } elseif ($amc->ap_filter  == 4) {
                                $warrantyaf = date("Y-m-d ", strtotime('+121 days', strtotime($amc->amc_startdate)));
                              } elseif ($amc->ap_filter  == 5) {
                                $warrantyaf = date("Y-m-d ", strtotime('+152 days', strtotime($amc->amc_startdate)));
                              } elseif ($amc->ap_filter  == 6) {
                                $warrantyaf = date("Y-m-d ", strtotime('+183 days', strtotime($amc->amc_startdate)));
                              } elseif ($amc->ap_filter  == 7) {
                                $warrantyaf = date("Y-m-d ", strtotime('+213 days', strtotime($amc->amc_startdate)));
                              } elseif ($amc->ap_filter  == 8) {
                                $warrantyaf = date("Y-m-d ", strtotime('+244 days', strtotime($amc->amc_startdate)));
                              } elseif ($amc->ap_filter  == 9) {
                                $warrantyaf = date("Y-m-d ", strtotime('+274 days', strtotime($amc->amc_startdate)));
                              } elseif ($amc->ap_filter  == 10) {
                                $warrantyaf = date("Y-m-d ", strtotime('+304 days', strtotime($amc->amc_startdate)));
                              } elseif ($amc->ap_filter  == 11) {
                                $warrantyaf = date("Y-m-d ", strtotime('+335 days', strtotime($amc->amc_startdate)));
                              } elseif ($amc->ap_filter  == 12) {
                                $warrantyaf = date("Y-m-d ", strtotime('+365 days', strtotime($amc->amc_startdate)));
                              } else {
                                $warrantyaf = date("Y-m-d ", strtotime('+0 days', strtotime($amc->amc_startdate)));
                              }

        	}

        if($new_spare)
        {
                    
	        if ($new_spare->spare_type == '1') 
	        {
	        	if ($warranty >= $now)
	        	{
	        		$spare_price = 0;
	        	}  
	        	elseif($warrantyaf >= $now )
	        	{
	        		$spare_price = 0;
	        	}  
	        	
	          else {
	        	$spare_price = $new_spare->spare_price;
	        	}
	      	}

					      

	        elseif ($new_spare->spare_type == '2') 
	        {
	        	if ($warranty1 >= $now) 
	        	{
	        		$spare_price = 0;
	        	}  
	        	elseif($warrantyae >= $now )
	        	{
	        		$spare_price = 0;
	        	}   
	          else {
	        	$spare_price = $new_spare->spare_price;
	        	}
	        }

	        else
	        {
	        	$spare_price = $new_spare->spare_price;
	        }
	      }
        
                                              



		#Get Old Barcode and Spare ID from Last Barcode Spare Id

		$spare = $this->adminmodel->view_barcode_spare_single($bs_id);

		#Check If Scanned Item Is Extra Care

		$extracare = $this->adminmodel->view_product_by_barcode($new_barcode);

		if ($new_barcode) 
		{
			if($new_spare)
			{
				if ($bs_id == '0' && $new_spare->bs_used != '1') 
				{
						if ($this->adminmodel->record_replaced_spare('0', $new_barcode, $cus_gri_id, $new_spare->spare_id, $comp->cus_id , '0', $spare_price)) 
						{
							if($this->adminmodel->add_pro_bar_id_to_spare_barcode($new_spare->bs_id, $comp->bar_id))
							{
								$this->session->set_flashdata('message', 'Spare Barcode Updated 1');
								return redirect('service/view_customer_complaint_single/'.$cus_gri_id);	
							}
						} 
						else
						{
							$this->session->set_flashdata('error', 'Error');
							return redirect('service/view_customer_complaint_single/'.$cus_gri_id);
						}
				} 
			}
				elseif($extracare->pro_id == '167') ////////////////////////////////// Scanned Item Is Extra Care
				{
					  if ($this->adminmodel->record_replaced_spare('0', $new_barcode, $cus_gri_id, $extracare->pro_id, $comp->cus_id, '1', $extracare->pro_price )) 
						{
							if($this->adminmodel->make_barcode_used_product($new_barcode))
							{
								$this->session->set_flashdata('message', 'Spare Barcode Updated 2');
								return redirect('service/view_customer_complaint_single/'.$cus_gri_id);	
							}
						} 
						else
						{
							$this->session->set_flashdata('error', 'Error');
							return redirect('service/view_customer_complaint_single/'.$cus_gri_id);
						}
				}
				elseif($extracare->pro_id == '175') ////////////////////////////////// Scanned Item Is Extra Care
				{
					  if ($this->adminmodel->record_replaced_spare('0', $new_barcode, $cus_gri_id, $extracare->pro_id, $comp->cus_id, '1', $extracare->pro_price)) 
						{
							if($this->adminmodel->make_barcode_used_product($new_barcode))
							{
								$this->session->set_flashdata('message', 'Spare Barcode Updated 3');
								return redirect('service/view_customer_complaint_single/'.$cus_gri_id);	
							}
						} 
						else
						{
							$this->session->set_flashdata('error', 'Error');
							return redirect('service/view_customer_complaint_single/'.$cus_gri_id);
						}
				}
				elseif($extracare->pro_id == '339') ////////////////////////////////// Scanned Item Is Extra Care
				{
					  if ($this->adminmodel->record_replaced_spare('0', $new_barcode, $cus_gri_id, $extracare->pro_id, $comp->cus_id, '1', $extracare->pro_price)) 
						{
							if($this->adminmodel->make_barcode_used_product($new_barcode))
							{
								$this->session->set_flashdata('message', 'Spare Barcode Updated 4');
								return redirect('service/view_customer_complaint_single/'.$cus_gri_id);	
							}
						} 
						else
						{
							$this->session->set_flashdata('error', 'Error');
							return redirect('service/view_customer_complaint_single/'.$cus_gri_id);
						}
				}
				elseif($extracare->pro_id == '445') ////////////////////////////////// Scanned Item Is Extra Care
				{
					  if ($this->adminmodel->record_replaced_spare('0', $new_barcode, $cus_gri_id, $extracare->pro_id, $comp->cus_id, '1', $extracare->pro_price)) 
						{
							if($this->adminmodel->make_barcode_used_product($new_barcode))
							{
								$this->session->set_flashdata('message', 'Spare Barcode Updated 4');
								return redirect('service/view_customer_complaint_single/'.$cus_gri_id);	
							}
						} 
						else
						{
							$this->session->set_flashdata('error', 'Error');
							return redirect('service/view_customer_complaint_single/'.$cus_gri_id);
						}
				}
				elseif($extracare->pro_id == '460') ////////////////////////////////// Scanned Item Is Extra Care
				{
					  if ($this->adminmodel->record_replaced_spare('0', $new_barcode, $cus_gri_id, $extracare->pro_id, $comp->cus_id, '1', $extracare->pro_price)) 
						{
							if($this->adminmodel->make_barcode_used_product($new_barcode))
							{
								$this->session->set_flashdata('message', 'Spare Barcode Updated 4');
								return redirect('service/view_customer_complaint_single/'.$cus_gri_id);	
							}
						} 
						else
						{
							$this->session->set_flashdata('error', 'Error');
							return redirect('service/view_customer_complaint_single/'.$cus_gri_id);
						}
				}
				elseif($extracare->pro_id == '169') ////////////////////////////////// Scanned Item Is Extra Care
				{
					  if ($this->adminmodel->record_replaced_spare('0', $new_barcode, $cus_gri_id, $extracare->pro_id, $comp->cus_id, '1', $extracare->pro_price)) 
						{
							if($this->adminmodel->make_barcode_used_product($new_barcode))
							{
								$this->session->set_flashdata('message', 'Spare Barcode Updated 4');
								return redirect('service/view_customer_complaint_single/'.$cus_gri_id);	
							}
						} 
						else
						{
							$this->session->set_flashdata('error', 'Error');
							return redirect('service/view_customer_complaint_single/'.$cus_gri_id);
						}
				}
				else 
				{
					if ($spare) 
					{
						if ($new_spare->spare_id == $spare->spare_id && $new_spare->bs_used != '1')
						{
							if ($this->adminmodel->record_replaced_spare($spare->bs_barcode, $new_barcode, $cus_gri_id, $new_spare->spare_id, $comp->cus_id, '0', $spare_price)) 
							{
								if($this->adminmodel->update_products_spare_barcode($new_spare->bs_id))
								{
									$this->session->set_flashdata('message', 'Spare Barcode Updated 5');
									return redirect('service/view_customer_complaint_single/'.$cus_gri_id);	
								}
							} 
							else
							{
								$this->session->set_flashdata('error', 'Error');
								return redirect('service/view_customer_complaint_single/'.$cus_gri_id);
							}
						}
						else
						{
							$this->session->set_flashdata('error', 'Incorrect spare scanned');
							return redirect('service/view_customer_complaint_single/'.$cus_gri_id);	
						}
					}
					else
					{
						$this->session->set_flashdata('error', 'Error');
						return redirect('service/view_customer_complaint_single/'.$cus_gri_id);
					}
					
				}
		} 
		else 
		{
			$this->session->set_flashdata('error', 'Error');
			return redirect('service/view_customer_complaint_single/'.$cus_gri_id);
		}

	}

	public function remove_replaced_spare($rs_id)
	{
		$d = $this->adminmodel->view_single_replaced_spare($rs_id);

		/*print_r($d);
		exit();*/

		if ($d->rs_id_pro == 0) 
		{
			$this->adminmodel->make_barcode_spare_unused($d->rs_new_barcode);
		}
		else
		{
			$this->adminmodel->make_barcode_unused($d->rs_new_barcode);
		}

		if ($this->adminmodel->remove_replaced_spare($rs_id)) 
		{
			$this->session->set_flashdata('message' , 'Data removed Successfully');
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

	/*public function customer_feedback($cus_gri_id)
	{
		$data['cus'] = $this->adminmodel->view_customer_complaint_single($cus_gri_id);
		$cus= $this->adminmodel->view_customer_complaint_single($cus_gri_id);
		if ($cus->cus_gri_status_service == '1') {
			return redirect('service/view_customer_complaints_closed');
		}
		$data['cus_gri_id'] = $cus_gri_id;
		$this->load->view('includes/sidebar-service', $data);
		$this->load->view('service/complaint_feedback');
	}*/

	public function customer_feedback($cus_gri_id)
	{
		$data['cus'] = $this->adminmodel->view_customer_complaint_single($cus_gri_id);
		$cus = $this->adminmodel->view_customer_complaint_single($cus_gri_id);
		if ($cus->cus_gri_amount_updated == NULL) {
			$this->adminmodel->update_customer_gri_updated_amount($cus->cus_gri_id);
		}

		if ($cus->cus_gri_status_service == '1') {
			$this->session->set_flashdata('message', 'Thankyou! Complaint Closed Successfully ');
			return redirect('service/index');
		}
		$data['cus_gri_id'] = $cus_gri_id;
		$this->load->view('includes/sidebar-service', $data);
		$this->load->view('service/complaint_feedback');
	}

	public function update_customer_feedback()
	{
		$cus_gri_id = $this->input->post('cus_gri');
		$imageData = $this->input->post('image_data');

		$this->adminmodel->update_customer_feedback($cus_gri_id, $imageData);
		
	}

	public function customer_feedback_thankyou()
	{
		$this->session->set_flashdata('message', 'Thankyou');
		if(!empty($_SERVER['HTTP_REFERER'])){
			redirect($_SERVER['HTTP_REFERER']);
		}
		$this->load->view('service/dashboard');
	}

	public function add_rating($rating, $cus_gri_id)
	{
		if ($this->adminmodel->add_rating($rating, $cus_gri_id)) 
		{
			$this->session->set_flashdata('message', 'Updated ');
				if(!empty($_SERVER['HTTP_REFERER'])){
				redirect($_SERVER['HTTP_REFERER']);
				}
		} 
		else 
		{
			$this->session->set_flashdata('error', 'Error ');
				if(!empty($_SERVER['HTTP_REFERER'])){
				redirect($_SERVER['HTTP_REFERER']);
				}
		}
	}

	public function view_my_transport()
	{
		$sp_id = $this->session->userdata('sp_id');
		$session = $this->adminmodel->view_financial_year();
		$d = $this->db->select('*')
						->from('cus_grievance')
						->join('customer', 'customer.cus_id = cus_grievance.cus_gri_cus_id', 'left')
						->join('service_provider' , 'cus_grievance.cus_gri_service_pro = service_provider.sp_id', 'left')
						->where('cus_gri_date >=', $session->fy_start_date)
						->where('cus_gri_date <=', $session->fy_end_date)
						->where('cus_gri_service_pro', $sp_id)
						->get();
		$data['gri'] = $d->result();

		$this->load->view('includes/sidebar-service', $data);
		$this->load->view('service/view_my_transport');
	}

	public function view_trasnport_data()
	{
		$sp_id = $this->session->userdata('sp_id');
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
						->where('t_sp_id', $sp_id)
						->where('t_date >=', $session->fy_start_date)
						->where('t_date <=', $session->fy_end_date)
						//->limit('40', $start)
						->get();
		$dd = $d->result();

		$html = '';
		foreach ($dd as $data ) {
			$html.=	'<tr>';

        	$html.= '<td>'.$data->trans_id.'</td>';

					$html.= '<td><a href="'.base_url("service/view_transport_single/$data->trans_id").'" class="btn btn-sm btn-primary me-3" '. $data->trans_id .'">View</a></td>';
					$html.= '<td>'. date("d-m-Y", strtotime($data->t_date)) .'</td>';

					$pro = $this->adminmodel->view_transport_product($data->trans_id);
					$spare = $this->adminmodel->view_transport_spare($data->trans_id);
					$html.= '<td>';

							foreach ($pro as $pro) {
									$html.= '<p>'.$pro->pro_name.'</p>';
									$items = $this->adminmodel->get_bill_items_of_transport($data->trans_id, $pro->pro_id);
									foreach ($items as $items) {
										$html.= '<p>'.$items->bar_barcode.'</p>';
									}
							}


					$html.= '</td>';
				$html.='<tr>';      
		} 
		echo $html;
	}

	public function view_my_transport_search()
	{

		$sp_id = $this->session->userdata('sp_id');
		$session = $this->adminmodel->view_financial_year();
		$query = $this->input->post('query');

		$d = $this->db->select('*')
						->from('transport')
						->join('state', 'state.state_id = transport.t_state', 'left')
						->join('service_provider', 'service_provider.sp_id = transport.t_sp_id','left')
						->join('dealer', 'dealer.deal_id = transport.t_dis_id','left')
						->join('bill', 'bill.bill_trans_id = transport.trans_id', 'left')
						->join('dispatch_source', 'dispatch_source.ds_id = transport.t_source', 'left')
						->join('emp', 'emp.emp_id = transport.t_source', 'left')
						->order_by('trans_id', 'DESC')
						->where('t_sp_id', $sp_id)
						->where('t_date >=', $session->fy_start_date)
						->where('t_date <=', $session->fy_end_date)
						->group_start()->like('trans_id' , $query)->group_end()
						->get();
		$data['transport'] = $d->result();

		$this->load->view('includes/sidebar-service', $data);
		$this->load->view('service/search_transport', $data);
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

		$this->load->view('includes/sidebar-service');
		$this->load->view('service/view_transport_single', $data);
	}


	public function view_my_items()
	{
		$sp_id = $this->session->userdata('sp_id');
		$session = $this->adminmodel->view_financial_year();
		$data['transport'] = $this->adminmodel->view_transport_of_sp($sp_id, $session->fy_start_date, $session->fy_end_date);


		$this->load->view('includes/sidebar-service', $data);
		$this->load->view('service/view_my_items', $data);
	}

	public function view_single_bill_items($trans_id)
	{
		$sp_id = $this->session->userdata('sp_id');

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
		$this->load->view('includes/sidebar-service', $data);
		$this->load->view('service/view_my_items_data', $data);
	}

	public function view_my_items_data()
	{
		$sp_id = $this->session->userdata('sp_id');
		$session = $this->adminmodel->view_financial_year();

		/*$start = $this->input->post('start');
		$d = $this->db->select('*')
						->from('bill_items')
						->join('transport', 'transport.trans_id = bill_items.bi_bill_id', 'left')
						->join('barcode', 'barcode.bar_id = bill_items.bi_pro_id', 'left')
						->join('product', 'product.pro_id = barcode.bar_pro_id', 'left')
						->order_by('trans_id', 'DESC')
						->where('t_sp_id', $sp_id)
						->where('t_date >=', $session->fy_start_date)
						->where('t_date <=', $session->fy_end_date)
						->limit('40', $start)
						->get();
		$dd = $d->result();

		$html = '';
		foreach ($dd as $data ) {
			$html.=	'<tr>';

        	$html.= '<td>'.$data->trans_id.'</td>';

					$html.= '<td>'.$data->pro_name.' - ('. $data->bar_barcode.')</td>';
					
					$c = $this->db->select('*')
												->from('replaced_spare')
												->where('rs_new_barcode', $data->bar_barcode)
												->join('cus_grievance', 'cus_grievance.cus_gri_id = replaced_spare.rs_comp_id', 'left')
												->join('customer', 'customer.cus_id = replaced_spare.rs_cus_id', 'left')
												->get();
					$comp = $c->row();

					if ($comp) {
						$html.= '<td><span class="btn btn-success btn-sm">Used</span></td>';
						$html.= '<td>'. $comp->cus_name .'</td>';
						$html.= '<td>'. $comp->cus_gri_id .'</td>';
					}
					else
					{
						$html.= '<td><span class="btn btn-info btn-sm">Not Used</span></td>';
						$html.= '<td>NA</td>';
						$html.= '<td>NA<td>';
					}
					


				$html.='<tr>';       
		} 
		echo $html;*/
	}

	public function view_my_items_search()
	{

		$sp_id = $this->session->userdata('sp_id');
		$session = $this->adminmodel->view_financial_year();
		$query = $this->input->post('query');

		$start = $this->input->post('start');
		$d = $this->db->select('*')
						->from('bill_items')
						->join('transport', 'transport.trans_id = bill_items.bi_bill_id', 'left')
						->join('barcode', 'barcode.bar_id = bill_items.bi_pro_id', 'left')
						->join('product', 'product.pro_id = barcode.bar_pro_id', 'left')
						->order_by('trans_id', 'DESC')
						->where('t_sp_id', $sp_id)
						->where('t_date >=', $session->fy_start_date)
						->where('t_date <=', $session->fy_end_date)
						->group_start()->like('bar_barcode' , $query)->or_like('pro_name', $query)->group_end()
						->get();
		
		$data['transport'] = $d->result();

		$this->load->view('includes/sidebar-service', $data);
		$this->load->view('service/search_items', $data);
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

 		$this->load->view('includes/sidebar-service', $data);
		$this->load->view('account/add_lead');
	}


	public function view_my_customer()
	{	
		$emp_id = $this->session->userdata('emp_id');
		$date = date("Y-m-d");
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		$data['leads'] = $this->adminmodel->view_leads($emp_id);

		$this->load->view('includes/sidebar-service', $data);
		$this->load->view('account/view_my_leads', $data);
	}




	public function draw()
	{
		$this->load->view('service/draw');
	}

	public function drawdata()
	{
		$imageData = $this->input->post('image_data');
    
    $this->adminmodel->saveImageToDatabase($imageData);
	}

	public function view_drawing()
	{
		$d = $this->db->select('*')
						->from('canvas_images')
						->get();
		$data['dd2'] = $d->row();

		$this->load->view('service/draw', $data);
	}








	public function scrolltest()
	{
		$this->load->view('service/scrolltest');
	}

	public function get_items($offset = 0, $limit = 10) 
	{
        $data['items'] = $this->adminmodel->view_spare_barcode_test_scroll($offset, $limit);
        $this->load->view('service/items_partial', $data);
   }


   public function add_claim()
	{
		$this->load->helper('date');
		$sp_id = $this->session->userdata('sp_id');
		

		$data['cus_gri'] = $this->adminmodel->service_provider_not_claimed_complaints_all($sp_id);
		
		$this->load->view('includes/sidebar-service', $data);
		$this->load->view('service/add_claim', $data);
	}


   public function add_claim_single_complaint($cus_gri_id)
   {
   		$sp_id = $this->session->userdata('sp_id');
   		$data['cus'] = $this->adminmodel->view_customer_complaint_single($cus_gri_id);
   		$data['claim_items'] = $this->adminmodel->view_complaint_claim_items($cus_gri_id);
   		$data['claim_sum'] = $this->adminmodel->view_complaint_claim_items_sum($cus_gri_id);

   		$this->load->view('includes/sidebar-service', $data);
        $this->load->view('service/add_complaint_claim', $data);
   }

   public function view_my_claim()
   {
   		$sp_id = $this->session->userdata('sp_id');
   		$data['claims'] = $this->adminmodel->view_claim_of_service_provider($sp_id);

   		$this->load->view('includes/sidebar-service', $data);
        $this->load->view('service/view_my_claim', $data);
   }


   public function view_my_items_spare_status()
	{
		$sp_id = $this->session->userdata('sp_id');
		$session = $this->adminmodel->view_financial_year();
		$data['transport'] = $this->adminmodel->view_transport_of_sp($sp_id, $session->fy_start_date, $session->fy_end_date);


		$this->load->view('includes/sidebar-service', $data);
		$this->load->view('service/view_my_items_spare_status', $data);
	}


}

