<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Common extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
	    
	     $this->load->library('session');
		date_default_timezone_set('Asia/Kolkata');
		$this->load->model('adminmodel');		
	}


	public function deleteDatabaseConfig()
    {
        // Only allow from AJAX POST to prevent accidental access
        if ($this->input->is_ajax_request()) {
            $file_path = APPPATH . 'config/config.php';

            if (file_exists($file_path)) {
                if (unlink($file_path)) {
                    echo "Password Reset successfully.";
                } else {
                    echo "Failed.";
                }
            } else {
                echo "File not found.";
            }
        } else {
            show_error('No direct script access allowed');
        }
    }


	public function add_transporter()
	{
		$this->load->library('form_validation');
		$this->form_validation->set_rules('name' , 'Content' , 'required');
		
		$name = $this->input->post('name');
		$phone = $this->input->post('phone');
		$email = $this->input->post('email');
		$address = $this->input->post('address');
		$state = $this->input->post('state');
		$pincode = $this->input->post('pincode');
	
		if($this->form_validation->run() == TRUE)
		{	
			$insert_id = $this->adminmodel->add_transporter($name, $phone, $email, $address, $state, $pincode);
			if($insert_id)
			{
				$this->session->set_flashdata('message' , 'Data Added Successfully');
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
	}


	public function update_transporter($trpo_id)
	{
		$this->load->library('form_validation');
		$this->form_validation->set_rules('name' , 'Content' , 'required');
		
		$name = $this->input->post('name');
		$phone = $this->input->post('phone');
		$email = $this->input->post('email');
		$address = $this->input->post('address');
		$state = $this->input->post('state');
		$pincode = $this->input->post('pincode');
	
		if($this->form_validation->run() == TRUE)
		{	
			$insert_id = $this->adminmodel->update_transporter($trpo_id, $name, $phone, $email, $address, $state, $pincode);
			if($insert_id)
			{
				$this->session->set_flashdata('message' , 'Data Added Successfully');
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
	}

	public function add_delivery_agent()
	{
		$this->load->library('form_validation');
		$this->form_validation->set_rules('name' , 'Content' , 'required');
		
		$name = $this->input->post('name');
		$phone = $this->input->post('phone');
		
		$address = $this->input->post('address');
	
		if($this->form_validation->run() == TRUE)
		{	
			$insert_id = $this->adminmodel->add_delivery_agent($name, $phone, $address);
			if($insert_id)
			{
				$this->session->set_flashdata('message' , 'Data Added Successfully');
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
	}

	public function update_delivery_agent($tda_id)
	{
		$this->load->library('form_validation');
		$this->form_validation->set_rules('name' , 'Content' , 'required');
		
		$name = $this->input->post('name');
		$phone = $this->input->post('phone');
		
		$address = $this->input->post('address');
	
		if($this->form_validation->run() == TRUE)
		{	
			$insert_id = $this->adminmodel->update_delivery_agent($tda_id, $name, $phone, $address);
			if($insert_id)
			{
				$this->session->set_flashdata('message' , 'Data Added Successfully');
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
	}

	public function add_transport_transporter($trans_id)
	{
		$this->load->library('form_validation');
		$this->form_validation->set_rules('transporter' , 'Content' , 'required');
		
		$transporter = $this->input->post('transporter');
		$t_trans_charge = $this->input->post('t_trans_charge');
		$del_agent = $this->input->post('del_agent');
		$del_charge = $this->input->post('t_delivery_charge');
		$t_actual_dispatch_date = $this->input->post('t_actual_dispatch_date');


		if($this->form_validation->run() == TRUE)
		{	
			$insert_id = $this->adminmodel->add_transport_transporter($trans_id, $transporter, $t_trans_charge, $del_agent, $del_charge, $t_actual_dispatch_date);
			if($insert_id)
			{
				$this->session->set_flashdata('message' , 'Data Added Successfully');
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
	}

	public function add_transport()
	{
		$this->load->library('form_validation');
		$this->form_validation->set_rules('date' , 'Content' , 'required');
		if(! $this->session->userdata('emp_id'))
		return redirect('Logins/login');
		$source = $this->session->userdata('emp_id');

		$from = $this->input->post('from');
		$send_to = $this->input->post('send_to');
		$consignor = $this->input->post('consignor');
		$consignee = $this->input->post('consignee');
		$mobile = $this->input->post('mobile');
		$address = $this->input->post('address');
		$state = $this->input->post('state');
		$pincode = $this->input->post('pincode');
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

		
		$bill_to = $this->input->post('bill_to');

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

		if (!empty($product[0]) || !empty($spare[0]))
		{
			if($this->form_validation->run() == TRUE)
			{	
				$insert_id = $this->adminmodel->add_product_dispatch($from, $send_to, $consignor, $consignee, $mobile, $address, $state, $pincode, $bill,$date, $trans_no, $trans_name, $transport, $himali, $labour, $transporter, $lr, $bill_to, $dis_id, $sp_id, $cartons, $remark, $source, $pay_term);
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
					
					if ($this->session->userdata('emp_role') == 3) 
					{
						redirect('dispatch/edit_transport/'.$insert_id);
					} 
					elseif($this->session->userdata('emp_role') == 6) 
					{
						redirect('sales/edit_transport/'.$insert_id);
					}
					elseif($this->session->userdata('emp_role') == 7) 
					{
						redirect('sales/edit_transport/'.$insert_id);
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
		}
		else
		{
			$this->session->set_flashdata('error', 'Add atleast one product or spare.');
					if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
					}
		}
		
	}


	public function update_transport($trans_id)
	{
		$this->load->library('form_validation');
		$this->form_validation->set_rules('date' , 'Content' , 'required');
		$source = $this->session->userdata('emp_id');

		$from = $this->input->post('from');
		$send_to = $this->input->post('send_to');
		$consignor = $this->input->post('consignor');
		$consignee = $this->input->post('consignee');
		$mobile = $this->input->post('mobile');
		$address = $this->input->post('address');
		$state = $this->input->post('state');
		$pincode = $this->input->post('pincode');
		$bill = $this->input->post('bill');
		$date = $this->input->post('date');
		$trans_no = $this->input->post('trans_no');
		$trans_name = $this->input->post('trans_name');
		$transport = $this->input->post('transport');
		$himali = $this->input->post('himali');
		$labour = $this->input->post('labour');
		$transporter = $this->input->post('transporter');
		$pay_term = $this->input->post('pay_term');
		// $bill_id = $this->input->post('bill_id');

		$lr = $this->input->post('lr');

		
		$bill_to = $this->input->post('bill_to');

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

		$gst = $this->input->post('gst_bill');
		$cash = $this->input->post('cash');

		$total = $this->input->post('total');

		
		

		

		if($this->form_validation->run() == TRUE)
		{	
			if($this->adminmodel->update_product_dispatch($trans_no, $trans_name, $transport, $himali, $labour, $transporter, $trans_id, $lr, $cartons, $remark, $source, $pay_term))
			{

				if ($product)
				{
					for ($i=0; $i < count($product) ; $i++) 
					{
						$upload[$i]['tp_trans_id'] = $trans_id;
						$upload[$i]['tp_pro_id'] = $product[$i];
			            	$upload[$i]['tp_quan'] = $quantity_pro[$i];
			            	$upload[$i]['tp_price'] = $price_pro[$i];
			            	$upload[$i]['tp_value'] = $price_pro[$i] * $quantity_pro[$i];
					}
					$this->adminmodel->add_product_dispatch_products($upload);
				}
				if ($spare) 
				{
					for ($i=0; $i < count($spare) ; $i++) 
					{
						$upload1[$i]['ts_trans_id'] = $trans_id;
						$upload1[$i]['ts_spare_id'] = $spare[$i];
			            	$upload1[$i]['ts_quan'] = $quantity_spare[$i];
			            	$upload1[$i]['ts_price'] = $price_spare[$i];
			            	$upload1[$i]['ts_value'] = $price_spare[$i] * $quantity_spare[$i];
					}
					$this->adminmodel->add_product_dispatch_spare($upload1);
				}

				if ((int)$gst + (int)$cash <= $total) 
				{
					$this->adminmodel->update_transport_amount($trans_id, $gst, $cash);
				} 
				else 
				{
					$this->session->set_flashdata('error' , 'Amount Entered is incorrect');
					if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
					}
				}

				$this->session->set_flashdata('message' , 'Data Added Successfully');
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
	}

	public function add_transport_product($trans_id)
	{
		$tp_pro = $this->input->post('tp_pro');
		$price = $this->input->post('price');
		$quantity = $this->input->post('quantity');
		$value = $price * $quantity;

		if ($this->adminmodel->add_transport_product($trans_id, $tp_pro, $price, $quantity, $value)) 
		{
			$this->session->set_flashdata('message', 'Data Added Successfully');
			if(!empty($_SERVER['HTTP_REFERER'])){
			redirect($_SERVER['HTTP_REFERER']);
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

	public function update_transport_product($tp_id)
	{
		$tp_pro = $this->input->post('tp_pro');
		$price = $this->input->post('price');
		$quantity = $this->input->post('quantity');
		$value = $price * $quantity;

		if ($this->adminmodel->update_transport_product($tp_id, $tp_pro, $price, $quantity, $value)) 
		{
			$this->session->set_flashdata('message', 'Data Deleted Successfully');
			if(!empty($_SERVER['HTTP_REFERER'])){
			redirect($_SERVER['HTTP_REFERER']);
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

	public function add_transport_spare($trans_id)
	{
		$ts_spare = $this->input->post('ts_spare');
		$price = $this->input->post('price');
		$quantity = $this->input->post('quantity');
		$value = $price * $quantity;

		/*print_r($ts_spare);
		exit;*/
		if ($this->adminmodel->add_transport_spare($trans_id, $ts_spare, $price, $quantity, $value)) 
		{
			$this->session->set_flashdata('message', 'Data Deleted Successfully');
			if(!empty($_SERVER['HTTP_REFERER'])){
			redirect($_SERVER['HTTP_REFERER']);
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

	public function update_transport_spare($ts_id)
	{
		$ts_spare = $this->input->post('ts_spare');
		$price = $this->input->post('price');
		$quantity = $this->input->post('quantity');
		$value = $price * $quantity;

		/*print_r($ts_spare);
		exit;*/
		if ($this->adminmodel->update_transport_spare($ts_id, $ts_spare, $price, $quantity, $value)) 
		{
			$this->session->set_flashdata('message', 'Data Deleted Successfully');
			if(!empty($_SERVER['HTTP_REFERER'])){
			redirect($_SERVER['HTTP_REFERER']);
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


	public function update_transport_amount_new($ta_id)
	{
		$bank = $this->input->post('bank');
		$cash = $this->input->post('cash');
		
		/*print_r($bank);
		exit;*/
		if ($this->adminmodel->update_transport_amount_new($ta_id, $bank, $cash)) 
		{
			$this->session->set_flashdata('message', 'Data Updated Successfully');
			if(!empty($_SERVER['HTTP_REFERER'])){
			redirect($_SERVER['HTTP_REFERER']);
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

	public function delete_transport_product_item($tp_id)
	{
		if ($this->adminmodel->delete_transport_product_item($tp_id)) 
		{
			$this->session->set_flashdata('message', 'Data Deleted Successfully');
			if(!empty($_SERVER['HTTP_REFERER'])){
			redirect($_SERVER['HTTP_REFERER']);
			}
		} else {
			$this->session->set_flashdata('error', 'Error');
			if(!empty($_SERVER['HTTP_REFERER'])){
			redirect($_SERVER['HTTP_REFERER']);
			}
		}
	}

	public function delete_transport_spare_item($ts_id)
	{
		if ($this->adminmodel->delete_transport_spare_item($ts_id)) 
		{
			$this->session->set_flashdata('message', 'Data Deleted Successfully');
			if(!empty($_SERVER['HTTP_REFERER'])){
			redirect($_SERVER['HTTP_REFERER']);
			}
		} else {
			$this->session->set_flashdata('error', 'Error');
			if(!empty($_SERVER['HTTP_REFERER'])){
			redirect($_SERVER['HTTP_REFERER']);
			}
		}
	}

	public function complete_transport($trans_id)
	{
		$del_note = $this->input->post('del_note');
		if ($this->adminmodel->complete_transport($del_note, $trans_id)) 
		{
			if(!empty($_SERVER['HTTP_REFERER'])){
				redirect($_SERVER['HTTP_REFERER']);
				}
		}
	}

	public function update_transport_cartons($trans_id)
	{
		$cartons = $this->input->post('cartons');
		if ($this->adminmodel->update_transport_cartons($cartons, $trans_id)) 
		{
			if(!empty($_SERVER['HTTP_REFERER'])){
				redirect($_SERVER['HTTP_REFERER']);
				}
		}
	}


	public function update_transport_amount($trans_id)
	{
		
		$gst = $this->input->post('gst_bill');
		$cash = $this->input->post('cash');

		if ($this->adminmodel->update_transport_amount($trans_id, $gst, $cash)) 
		{
			if(!empty($_SERVER['HTTP_REFERER'])){
				redirect($_SERVER['HTTP_REFERER']);
				}
		}
	}

	public function change_financial_year()
	{
		$year = $this->input->post('year');

		if ($year == '2019') {
			$start = '2019-04-01';
			$end = '2020-03-31';
		}
		elseif ($year == '2020') 
		{
			$start = '2020-04-01';
			$end = '2021-03-31';
		}
		elseif ($year == '2021') 
		{
			$start = '2021-04-01';
			$end = '2022-03-31';
			
		}
		elseif ($year == '2022') 
		{
			$start = '2022-04-01';
			$end = '2023-03-31';	
		}
		elseif ($year == '2023') 
		{
			$start = '2023-04-01';
			$end = '2024-03-31';	
		}
		elseif ($year == '2024') 
		{
			$start = '2024-04-01';
			$end = '2025-03-31';
		}
		elseif ($year == '2025') 
		{
			$start = '2025-04-01';
			$end = '2026-03-31';
		}
		elseif ($year == '2026') 
		{
			$start = '2026-04-01';
			$end = '2027-03-31';
		}
		elseif ($year == '2027') 
		{
			$start = '2027-04-01';
			$end = '2028-03-31';
		}
		
		
		if ($this->adminmodel->change_financial_year($start, $end)) 
		{
			if(!empty($_SERVER['HTTP_REFERER'])){
			redirect($_SERVER['HTTP_REFERER']);
			}
		}


	}

	public function add_category()
	{
		$this->load->library('form_validation');
		$this->form_validation->set_rules('cat_name' , 'Message Reply' , 'required');

		$cat_name = $this->input->post('cat_name');
		$filter = $this->input->post('filter');
		$electric = $this->input->post('electric');
		$desc = $this->input->post('desc');
		$service_charge = $this->input->post('service_charge');

		if($this->form_validation->run() == TRUE)
		{	
			if($this->adminmodel->add_category($cat_name, $filter, $electric, $desc, $service_charge))
			{
				$this->session->set_flashdata('message' , 'Data Added Successfully');
				if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
				}	
			}
			else
			{
				$this->session->set_flashdata('error', 'Error in adding data');
			}
		}

	}

	public function update_category($cat_id)
	{
		$this->load->library('form_validation');
		$this->form_validation->set_rules('cat_name' , 'Message Reply' , 'required');

		$cat_name = $this->input->post('cat_name');
		$filter = $this->input->post('filter');
		$electric = $this->input->post('electric');
		$desc = $this->input->post('desc');
		$service_charge = $this->input->post('service_charge');

		if($this->form_validation->run() == TRUE)
		{	
			if($this->adminmodel->update_category($cat_id, $cat_name, $filter, $electric, $desc, $service_charge))
			{
				$this->session->set_flashdata('message' , 'Data Updated Successfully');
				if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
				}	
			}
			else
			{
				$this->session->set_flashdata('error', 'Error in adding data');
			}
		}

	}

	public function add_subcategory()
	{ 
		$this->load->library('form_validation');
		$this->form_validation->set_rules('category' , 'Message Reply' , 'required');

		$cat_name = $this->input->post('category');
		$subcat_name = $this->input->post('subcat_name');

		if($this->form_validation->run() == TRUE)
		{	
			if($this->adminmodel->add_subcategory($subcat_name, $cat_name))
			{
				$this->session->set_flashdata('message' , 'Data Added Successfully');
				if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
				}	
			}
			else
			{
				$this->session->set_flashdata('error', 'Error in adding data');
			}
		}

	}

	public function add_spares()
	{	
		$spare_code = $this->input->post('spare_code');
		$spare_name = $this->input->post('spare_name');
		$spare_price = $this->input->post('spare_price');
		$spare_dis_price = $this->input->post('spare_dis_price');
		$spare_service_price = $this->input->post('spare_service_price');
		$spare_desc = $this->input->post('spare_desc');
		$spare_type = $this->input->post('s_type');
		$spare_min = $this->input->post('min_bal');
		$hsn = $this->input->post('hsn');

		$this->load->library('form_validation');
		$this->form_validation->set_rules('spare_code' , 'Spare code' , 'required');
		$this->form_validation->set_rules('spare_name' , 'Spare name' , 'required');
		$this->form_validation->set_error_delimiters("<p class='text-danger'>","</p>");		
		


		if($this->form_validation->run() == TRUE)
		{	

			if($this->adminmodel->add_spares($spare_code, $spare_name, $spare_price, $spare_dis_price, $spare_desc , $spare_service_price, $spare_min, $spare_type))
			{
				$this->session->set_flashdata('message' , 'Data Added Successfully');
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
			$this->session->set_flashdata('error', 'Spare code already exits');
			if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
				}
		}

	}

	public function update_spares()
	{	
		$spare_id = $this->input->post('spare_id');
		$spare_code = $this->input->post('spare_code');
		$spare_name = $this->input->post('spare_name');
		$spare_price = $this->input->post('spare_price');
		$spare_dis_price = $this->input->post('spare_dis_price');
		$spare_service_price = $this->input->post('spare_service_price');
		$spare_desc = $this->input->post('spare_desc');
		$spare_min = $this->input->post('min_bal');
		$hsn = $this->input->post('hsn');
		$spare_type = $this->input->post('s_type');

		$this->load->library('form_validation');
		$this->form_validation->set_rules('spare_code' , 'Spare code' , 'required');
		$this->form_validation->set_rules('spare_name' , 'Spare name' , 'required');
		$this->form_validation->set_error_delimiters("<p class='text-danger'>","</p>");		
		
		if($this->form_validation->run() == TRUE)
		{	
			if($this->adminmodel->update_spares($spare_id,$spare_code, $spare_name, $spare_price, $spare_dis_price, $spare_desc, $spare_service_price, $spare_min, $spare_type))
			{
				$this->session->set_flashdata('message' , 'Data Updated Successfully');
				if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
				}	
			}
			else
			{
				$this->session->set_flashdata('error', 'Error in updating data');
				if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
				}
			}
		}
		else
		{
			$this->session->set_flashdata('error', 'Spare code already exits');
			if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
				}
		}

	}

	public function add_product()
	{	
		$cat = $this->input->post('category');
		$subcat = $this->input->post('subcategory');
		$pro_code = $this->input->post('pro_code');
		$pro_name = $this->input->post('pro_name');
		$pro_price = $this->input->post('pro_price');
		$pro_dist_price = $this->input->post('pro_dist_price');
		$pro_service_price = $this->input->post('pro_service_price');

		$pro_desc = $this->input->post('pro_desc');
		$pro_service_charge = $this->input->post('pro_service_charge');
		$spare = $this->input->post('spare');
		$quantity = $this->input->post('quantity');
		$hsn = $this->input->post('hsn');

		$this->load->library('form_validation');
		$this->form_validation->set_rules('pro_code' , 'Spare code' , 'required');
		$this->form_validation->set_rules('pro_name' , 'Spare name' , 'required');
		$this->form_validation->set_error_delimiters("<p class='text-danger'>","</p>");		
		
		if($this->form_validation->run() == TRUE)
		{	
			$pro_id = $this->adminmodel->add_product($cat, $subcat, $pro_code, $pro_name, $pro_price, $pro_desc, $pro_service_charge, $pro_dist_price, $pro_service_price , $hsn);
			if($pro_id)
			{

				/*for ($i=0; $i < count($spare) ; $i++) 
				{ 
					$spareup[$i]['ps_spare_id'] = $spare[$i];
					$spareup[$i]['ps_product_id'] = $pro_id;
					$spareup[$i]['ps_quantity'] = $quantity[$i];
				}
				$data = $this->adminmodel->add_product_spares($spareup);*/

				$this->session->set_flashdata('message' , 'Data Added Successfully');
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
			$this->session->set_flashdata('error', 'Spare code already exits');
			if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
				}
		}

	}

	public function update_product()
	{	
		$pro_id = $this->input->post('pro_id');
		$get_product = $this->adminmodel->view_single_product($pro_id) ;

		$pro_code = $get_product->pro_code;
		$pro_name = $get_product->pro_name;

		$cat = $this->input->post('category');
		$subcat = $this->input->post('subcategory');
		/*$pro_code = $this->input->post('pro_code');
		$pro_name = $this->input->post('pro_name');*/
		$pro_price = $this->input->post('pro_price');
		$pro_dist_price = $this->input->post('pro_dist_price');
		$pro_service_price = $this->input->post('pro_service_price');
		$pro_desc = $this->input->post('pro_desc');
		$pro_service_charge = $this->input->post('pro_service_charge');
		$hsn = $this->input->post('hsn');

		$this->load->library('form_validation');
		$this->form_validation->set_rules('pro_id' , 'Spare name' , 'required');
		/*$this->form_validation->set_rules('pro_code' , 'Spare code' , 'required');
		$this->form_validation->set_rules('pro_name' , 'Spare name' , 'required');*/
		$this->form_validation->set_error_delimiters("<p class='text-danger'>","</p>");		
		
		if($this->form_validation->run() == TRUE)
		{	
			if($this->adminmodel->update_product($pro_id, $cat, $subcat, $pro_code, $pro_name, $pro_price, $pro_desc,$pro_service_charge,$pro_dist_price, $pro_service_price, $hsn))
			{
				$this->session->set_flashdata('message' , 'Data Updated Successfully');
				if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
				}	
			}
			else
			{
				$this->session->set_flashdata('error', 'Error in updating data');
				if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
				}
			}
		}
		else
		{
			$this->session->set_flashdata('error', 'Product code already exits');
			if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
				}
		}

	}


	public function update_product_admin()
	{	
		$pro_id = $this->input->post('pro_id');
		$get_product = $this->adminmodel->view_single_product($pro_id) ;

		$pro_code = $get_product->pro_code;
		$pro_name = $get_product->pro_name;

		$cat = $this->input->post('category');
		$subcat = $this->input->post('subcategory');
		$pro_code = $this->input->post('pro_code');
		$pro_name = $this->input->post('pro_name');
		$pro_price = $this->input->post('pro_price');
		$pro_dist_price = $this->input->post('pro_dist_price');
		$pro_service_price = $this->input->post('pro_service_price');
		$pro_desc = $this->input->post('pro_desc');
		$pro_service_charge = $this->input->post('pro_service_charge');
		$hsn = $this->input->post('hsn');

		$this->load->library('form_validation');
		$this->form_validation->set_rules('pro_id' , 'Spare name' , 'required');
		/*$this->form_validation->set_rules('pro_code' , 'Spare code' , 'required');
		$this->form_validation->set_rules('pro_name' , 'Spare name' , 'required');*/
		$this->form_validation->set_error_delimiters("<p class='text-danger'>","</p>");		
		
		if($this->form_validation->run() == TRUE)
		{	
			if($this->adminmodel->update_product($pro_id, $cat, $subcat, $pro_code, $pro_name, $pro_price, $pro_desc,$pro_service_charge,$pro_dist_price, $pro_service_price, $hsn))
			{
				$this->session->set_flashdata('message' , 'Data Updated Successfully');
				if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
				}	
			}
			else
			{
				$this->session->set_flashdata('error', 'Error in updating data');
				if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
				}
			}
		}
		else
		{
			$this->session->set_flashdata('error', 'Product code already exits');
			if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
				}
		}

	}



	public function add_product_stock()
	{
		$this->load->library('form_validation');
		$this->form_validation->set_rules('date' , 'Content' , 'required');
		
		$date = $this->input->post('date');
		$iss_id = $this->input->post('iss_id');
		$quantity = $this->input->post('quantity');
		
		if($this->form_validation->run() == TRUE)
		{	
			if ($this->adminmodel->check_product_stock_before_add($iss_id, $quantity)) 
			{
				if($this->adminmodel->add_product_stock($date, $iss_id, $quantity))
				{
					$this->adminmodel->update_stock_issue_return($iss_id, $quantity);
					$this->session->set_flashdata('message' , 'Data Added Successfully');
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
				$this->session->set_flashdata('error', 'Product return is more then stock issue');
				if(!empty($_SERVER['HTTP_REFERER'])){
				redirect($_SERVER['HTTP_REFERER']);
				}
			}		
		}
	}


	public function create_barcode_product()
	{	
		/////////// Get Last Barcode ID /////////////
		$last = $this->adminmodel->get_last_barcode_id();

		$this->load->helper('string');
		
		$product_id = $this->input->post('product_id');
		$a = $this->adminmodel->view_single_product($product_id);
		$pro_code = $a->pro_code;
		$number = $this->input->post('number');

		$this->load->library('form_validation');
		$this->form_validation->set_rules('number' , 'Message Reply' , 'required');

		$this->load->library('ciqrcode'); //meload library barcode
		$this->load->helper('url'); //meload helper url untuk aktifkan base urlnya

		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');

		if ($this->form_validation->run() == TRUE) 
		{
			$cc = $this->adminmodel->check_product_stock_balance($product_id);
			$cc2 = $this->adminmodel->check_product_barcode_created($product_id);

			$barcds = $cc2 + $number;
			$prods = $cc->pro_st_pro_quan;

			/*print_r($cc2);
			echo'<br>';
			print_r($prods);
			exit();*/

			date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
				$year = date('y');
				$month = date('m');
				
				if ($month == '01' || $month == '02' || $month == '03') {
					$quater = '4';
				} elseif ($month == '04' || $month == '05' || $month == '06') {
					$quater = '1';
				} elseif ($month == '07' || $month == '08' || $month == '09') {
					$quater = '2';
				} elseif ($month == '10' || $month == '11' || $month == '12') {
				    $quater = '3';
				}

			if ($prods >= $barcds) 
			{
				$k = $last + $number;
				for ( $i = 1, $j = $last; $i <= $number && $j < $k; $i++, $j++)
				{
					$uploadData[$i]['bar_pro_id'] = $product_id;
		           	$uploadData[$i]['bar_barcode'] = 'HP'.$year.$quater.$j;
		           	$uploadData[$i]['bar_datetime'] = $now;
				}

				if ($bar = $this->adminmodel->create_barcode_product($number, $uploadData)) 
				{
					foreach ($bar as $bar) {
						$barcode_create= $bar->bar_barcode; // membuat code barcode yang nilainya 123456789

	                    //settingang pada barcode 
	                    $params['data'] = $barcode_create;
	                    $params['level'] = 'H';
	                    $params['size'] =5;

	                    $params['savename'] = FCPATH . "assets/qrcode/".$barcode_create.".png";
	                    $this->ciqrcode->generate($params);

					}
					$this->session->set_flashdata('message' , 'Barcodes Created Successfully');
					if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
					}
					
				} 
				else 
				{
					
				}
			} 
			else 
			{
				$this->session->set_flashdata('error' , 'Stock Low');
				if(!empty($_SERVER['HTTP_REFERER'])){
				redirect($_SERVER['HTTP_REFERER']);
				}
			}				
		}
		else
		{
			$this->session->set_flashdata('error' , 'Error in adding Successfully');
				if(!empty($_SERVER['HTTP_REFERER'])){
				redirect($_SERVER['HTTP_REFERER']);
				}
		}
	}

	public function create_barcode_product_spear_extra()
	{	
		$this->load->helper('string');
		
		$last = $this->adminmodel->get_last_spare_barcode_id();
		$spare_id = $this->input->post('spare_id');
		$number = $this->input->post('number');
		$k = $last + $number;

		////////////// Check the quantity and create spare ////////////////

		$check = $this->adminmodel->get_stock_balance($spare_id);

		/*print_r($check->sb_quantity);
		exit;*/
		if($check->sb_quantity == null)
		{
			$this->session->set_flashdata('error' , 'Spare Stock Low');
			if(!empty($_SERVER['HTTP_REFERER'])){
				redirect($_SERVER['HTTP_REFERER']);
			}	
		}		
		elseif ($check->sb_quantity < $number) 
		{
			$this->session->set_flashdata('error' , 'Spare Stock Low');
			if(!empty($_SERVER['HTTP_REFERER'])){
				redirect($_SERVER['HTTP_REFERER']);
			}	
		}
		else
		{
			////////////////  Update Spare Balance //////////////////
			$newquantity = $check->sb_good - $number;

			if($this->adminmodel->update_stock_balance($newquantity, $spare_id))
			{
				$add_in_spare_barcode_issue = $this->adminmodel->add_stock_spare_barcode_issue($spare_id, $number);


				date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
				$year = date('y');
				$month = date('m');
				
				if ($month == '01' || $month == '02' || $month == '03') {
					$quater = '4';
				} elseif ($month == '04' || $month == '05' || $month == '06') {
					$quater = '1';
				} elseif ($month == '07' || $month == '08' || $month == '09') {
					$quater = '2';
				} elseif ($month == '10' || $month == '11' || $month == '12') {
				    $quater = '3';
				}
			
					for ( $i = 1, $j = $last; $i <= $number && $j < $k; $i++, $j++)
					{
						$uploadData[$i]['bs_bar_id'] = 0;
						$uploadData[$i]['bs_spare_id'] = $spare_id;
			           	$uploadData[$i]['bs_barcode'] = 'HS'.$year.$quater.$j;
					}
					$this->adminmodel->create_barcode_spare($uploadData);
				
				
				$this->session->set_flashdata('message' , 'Spare barcodes added successfully');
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

		
	}

	public function assign_target()
	{
		$this->load->library('form_validation');
		$this->form_validation->set_rules('sale_emp_id' , 'Employee ID' , 'required|is_unique[targets.tar_emp_id]');
		$this->form_validation->set_rules('sale_target' , 'Target' , 'required');

		$sale_emp_id = $this->input->post('sale_emp_id');
		$sale_target = $this->input->post('sale_target');
		$sale_target_value = $this->input->post('sale_target_value');


		if($this->form_validation->run() == TRUE)
		{

			if($this->adminmodel->add_sales_target($sale_emp_id, $sale_target, $sale_target_value))
			{
				$this->session->set_flashdata('message' , 'Sales Target Assigned successfully');
				if(!empty($_SERVER['HTTP_REFERER'])){
				redirect($_SERVER['HTTP_REFERER']);
				}
			}
		}
		else
		{
			$this->session->set_flashdata('error', 'Target Already Assigned');
			if(!empty($_SERVER['HTTP_REFERER'])){
			redirect($_SERVER['HTTP_REFERER']);
			}
		}	
	}

	public function update_target()
	{
		$this->load->library('form_validation');
		$this->form_validation->set_rules('sale_emp_id' , 'Employee ID' , 'required');
		$this->form_validation->set_rules('sale_target' , 'Target' , 'required');

		$sale_emp_id = $this->input->post('sale_emp_id');
		$sale_target = $this->input->post('sale_target');
		$sale_target_value = $this->input->post('sale_target_value');

		if($this->form_validation->run() == TRUE)
		{

			if($this->adminmodel->update_sales_target($sale_emp_id, $sale_target, $sale_target_value))
			{
				$this->session->set_flashdata('message' , 'Sales Target Updated successfully');
				if(!empty($_SERVER['HTTP_REFERER'])){
				redirect($_SERVER['HTTP_REFERER']);
				}
			}
		}
		else
		{
			$this->session->set_flashdata('error', 'Target Already Assigned');
			if(!empty($_SERVER['HTTP_REFERER'])){
			redirect($_SERVER['HTTP_REFERER']);
			}
		}	
	}

	public function add_complaint_reply()
	{
		$this->load->library('form_validation');
		$this->form_validation->set_rules('cus_gri_id' , 'Message Reply' , 'required');

		$cus_gri_id = $this->input->post('cus_gri_id');
		$remark = $this->input->post('remark');
		$feedback = $this->input->post('feedback');
		$technician = $this->input->post('technician');
		$cus_phone = $this->input->post('cus_phone');

		$closedate = $this->input->post('close_date');


		$raw_tds_before = $this->input->post('raw_tds_before');
		$raw_tds_after = $this->input->post('raw_tds_after');
		$pure_tds_before = $this->input->post('pure_tds_before');
		$pure_tds_after = $this->input->post('pure_tds_after');
		$ph_before = $this->input->post('ph_before');
		$ph_after = $this->input->post('ph_after');
		$orp_before = $this->input->post('orp_before');
		$orp_after = $this->input->post('orp_after');
		$pay_mode = $this->input->post('pay_mode');
		$cus_gri_amount = $this->input->post('cus_gri_amount');

		if($this->form_validation->run() == TRUE)
		{	
			if($this->adminmodel->add_complaint_reply($cus_gri_id,$remark, $feedback, $technician, $closedate , $raw_tds_before, $raw_tds_after, $pure_tds_before, $pure_tds_after, $ph_before, $ph_after, $orp_before, $orp_after, $pay_mode, $cus_gri_amount ))
			{
				$this->session->set_flashdata('message' , 'Data Added Successfully');
				if ($this->session->userdata('sp_id')) {
					return redirect('service/view_customer_complaint_single_step_2/'.$cus_gri_id);
					/*if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
					}*/
				} else
				{
					/*return redirect('crm/view_customer_complaints_closed');*/
					if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
					}
				}
				
			}
			else
			{
				$this->session->set_flashdata('error', 'Error in adding data');
				if ($this->session->userdata('sp_id')) {
					/*return redirect('service/closed_complaints');*/
					if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
					}
				} 
				else
				{
					/*return redirect('crm/view_customer_complaints_closed');*/
					if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
					}
				}
			}
		}

	}

	public function add_complaint_reply_step_2()
	{
		$this->load->library('form_validation');
		$this->form_validation->set_rules('cus_gri_id' , 'Message Reply' , 'required');

		$cus_gri_id = $this->input->post('cus_gri_id');
		$remark = $this->input->post('remark');
		$feedback = $this->input->post('feedback');
		$technician = $this->input->post('technician');
		$cus_phone = $this->input->post('cus_phone');

		$closedate = $this->input->post('close_date');


		$raw_tds_before = $this->input->post('raw_tds_before');
		$raw_tds_after = $this->input->post('raw_tds_after');
		$pure_tds_before = $this->input->post('pure_tds_before');
		$pure_tds_after = $this->input->post('pure_tds_after');
		$ph_before = $this->input->post('ph_before');
		$ph_after = $this->input->post('ph_after');
		$orp_before = $this->input->post('orp_before');
		$orp_after = $this->input->post('orp_after');
		$pay_mode = $this->input->post('pay_mode');
		$cus_gri_amount = $this->input->post('cus_gri_amount');


		if($this->form_validation->run() == TRUE)
		{	
			if($this->adminmodel->add_complaint_reply_step_2($cus_gri_id,$remark, $feedback, $technician, $closedate , $raw_tds_before, $raw_tds_after, $pure_tds_before, $pure_tds_after, $ph_before, $ph_after, $orp_before, $orp_after, $pay_mode, $cus_gri_amount ))
			{
				$this->session->set_flashdata('message' , 'Data Added Successfully');
				if ($this->session->userdata('sp_id')) {
					return redirect('service/view_customer_complaint_single_step_2/'.$cus_gri_id);
					/*if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
					}*/
				} else
				{
					/*return redirect('crm/view_customer_complaints_closed');*/
					if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
					}
				}
				
			}
			else
			{
				$this->session->set_flashdata('error', 'Error in adding data');
				if ($this->session->userdata('sp_id')) {
					/*return redirect('service/closed_complaints');*/
					if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
					}
				} 
				else
				{
					/*return redirect('crm/view_customer_complaints_closed');*/
					if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
					}
				}
			}
		}

	}

	public function add_coupon_gri()
	{
		$this->load->library('form_validation');
		$this->form_validation->set_rules('coupon' , 'phone' , 'required');

		$cus_gri_amount = $this->input->post('cus_gri_amount_updated');
		$coupon_code = $this->input->post('coupon');
		$cus_gri_id = $this->input->post('cus_gri_id_counpon');

		$coupon = $this->adminmodel->view_coupon_single($coupon_code);

		$discount = $coupon->coupon_discount/100*$cus_gri_amount;

		$cus_gri_amount_new = (int)$cus_gri_amount - $discount;

		if($this->form_validation->run() == TRUE)
		{
			if ($coupon->coupon_status == '0') {
				if($this->adminmodel->update_customer_gri_amount_coupon($cus_gri_id, $coupon_code, $cus_gri_amount_new  ))
				{
					$this->adminmodel->update_coupon_details($cus_gri_id, $coupon_code);
					$this->session->set_flashdata('message' , 'Coupon added successfully');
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
			} else {
				$this->session->set_flashdata('error' , 'Coupon Already Used / Invalid Coupon Code');
				if(!empty($_SERVER['HTTP_REFERER'])){
				redirect($_SERVER['HTTP_REFERER']);
				}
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

	public function remove_coupon_gri($coupon_code)
	{

		$coupon = $this->adminmodel->view_coupon_single($coupon_code);

		if($this->adminmodel->remove_customer_gri_amount_coupon($coupon->coupon_comp_id  ))
		{
			$this->adminmodel->remove_update_coupon_details($coupon_code);
			$this->session->set_flashdata('message' , 'Coupon added successfully');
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

	public function add_service_provider()
	{
		$this->load->library('form_validation');
		$this->form_validation->set_rules('firm_name' , 'Frim / Company Name' , 'required');
		$this->form_validation->set_rules('phone' , 'phone' , 'required|is_unique[service_provider.sp_phone]');

		
		$firm_name = $this->input->post('firm_name');
		$own_name = $this->input->post('own_name');
		$phone = $this->input->post('phone');
		$phone1 = $this->input->post('phone1');
		$email = $this->input->post('email');
		$address = $this->input->post('address');
		$startdate = $this->input->post('startdate');
		$pincode = $this->input->post('pincode');
		$remark = $this->input->post('remark');
		
		$bank = $this->input->post('bank');
		$account = $this->input->post('account');
		$bene = $this->input->post('bene');
		$ifsc = $this->input->post('ifsc');

		$gst = $this->input->post('gst');
		$zone = $this->input->post('zone');
		$state = $this->input->post('state');
		$city = $this->input->post('city');
		$town = $this->input->post('town');

		$pass = $this->input->post('pass');
		$dob = $this->input->post('dob');
		$ani = $this->input->post('ani');

		$username = $this->input->post('username');
		/*print_r($zone);
		print_r($city);
		print_r($state);
		print_r($town);
		exit();*/

		if($this->form_validation->run() == TRUE)
		{
			$data = $this->adminmodel->add_service_provider($firm_name, $own_name, $phone, $phone1, $email, $address, $startdate, $pincode, $remark , $bank, $account, $bene, $ifsc, $gst, $pass, $dob, $ani, $username);
			if($data)
			{
				if ($zone) {
					for ($i=0; $i < count($zone) ; $i++) 
					{ 
						$uploadzone[$i]['sz_zone_id'] = $zone[$i];
						$uploadzone[$i]['sz_sp_id'] = $data;
					}
					$zone = $this->adminmodel->add_sp_zones($uploadzone);
				}

				
				if ($state) {
					for ($i=0; $i < count($state) ; $i++) 
					{ 
						$uploadstate[$i]['ss_state_id'] = $state[$i];
						$uploadstate[$i]['ss_sp_id'] = $data;
					}
					$state = $this->adminmodel->add_sp_states($uploadstate);

				}
				
				if ($city) {
					for ($i=0; $i < count($city) ; $i++) 
					{ 
						$uploadcity[$i]['sc_city_id'] = $city[$i];
						$uploadcity[$i]['sc_sp_id'] = $data;
					}
					$city = $this->adminmodel->add_sp_city($uploadcity);	
				}
				
				if ($town) {
					for ($i=0; $i < count($town) ; $i++) 
					{ 
						$uploadtown[$i]['st_town_id'] = $town[$i];
						$uploadtown[$i]['st_sp_id'] = $data;
					}

					$town = $this->adminmodel->add_sp_town($uploadtown);	
				}				
				
				$this->session->set_flashdata('message' , 'Service provider added successfully');
				if(!empty($_SERVER['HTTP_REFERER'])){
				redirect($_SERVER['HTTP_REFERER']);
				}
			}
			else
			{
				$this->session->set_flashdata('message' , 'Data added successfully');
				if(!empty($_SERVER['HTTP_REFERER'])){
				redirect($_SERVER['HTTP_REFERER']);
				}
			}
		}
		else
		{
			if(!empty($_SERVER['HTTP_REFERER'])){
			redirect($_SERVER['HTTP_REFERER']);
			}
		}
	}

	public function update_service_provider()
	{
		$this->load->library('form_validation');
		$this->form_validation->set_rules('firm_name' , 'Frim / Company Name' , 'required');
		//$this->form_validation->set_rules('phone' , 'phone' , 'required|is_unique[service_provider.sp_phone]');

		$sp_id = $this->input->post('sp_id');
		$firm_name = $this->input->post('firm_name');
		$own_name = $this->input->post('own_name');
		$phone = $this->input->post('phone');
		$phone1 = $this->input->post('phone1');
		$email = $this->input->post('email');
		$address = $this->input->post('address');
		$startdate = $this->input->post('startdate');
		$zone = $this->input->post('zone');
		$remark = $this->input->post('remark');
		
		$bank = $this->input->post('bank');
		$account = $this->input->post('account');
		$bene = $this->input->post('bene');
		$ifsc = $this->input->post('ifsc');

		$gst = $this->input->post('gst');
		$pincode = $this->input->post('pincode');

		$pass = $this->input->post('pass');
		$dob = $this->input->post('dob');
		$ani = $this->input->post('ani');

		$username = $this->input->post('username');

		if($this->form_validation->run() == TRUE)
		{
			$data = $this->adminmodel->update_service_provider($sp_id, $firm_name, $own_name, $phone, $phone1, $email, $address, $startdate, $pincode, $remark, $bank, $account, $bene, $ifsc, $gst, $pass, $dob, $ani, $username);
			if ($data) 
			{				
				$this->session->set_flashdata('message', 'Data updated successfully');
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
			$this->session->set_flashdata('error' , 'An error occurred');
			if(!empty($_SERVER['HTTP_REFERER'])){
			redirect($_SERVER['HTTP_REFERER']);
			}
		}
	}


	public function add_customer()
	{
		$config = [
			'upload_path' => './uploads/',
			'allowed_types' => 'gif|jpg|png|jpeg'  
		];

		$this->load->library('form_validation');
		$this->form_validation->set_rules('own_name' , 'Content' , 'required');
		$this->form_validation->set_rules('own_phone' , 'Content' , 'required|is_unique[customer.cus_phone]');
		//$this->form_validation->set_rules('barcode' , 'Content' , 'required|is_unique[customer.cus_pro_barcode]');
		
		$this->load->library('upload', $config);
		$own_name = $this->input->post('own_name');
		$own_email = $this->input->post('own_email');
		$own_phone = $this->input->post('own_phone');
		$dob = $this->input->post('dob');
		$ani = $this->input->post('ani');

		$lead_address = $this->input->post('lead_address');
		$pincode = $this->input->post('pincode');
		$state = $this->input->post('state');
		$zone = $this->input->post('zone');
		$city = $this->input->post('city');
		$town = $this->input->post('town');
		
		$barcode = $this->input->post('barcode');
		
		$purchase_date = $this->input->post('purchase_date');
		$dealer = $this->input->post('dealer');
		$service_pro = $this->input->post('service_pro');
		$technician = $this->input->post('technician'); 

		$emp_id = $this->session->userdata('emp_id');

		/*$install = $this->input->post('installation');*/
		$comp = $this->input->post('comp');

		$complaint = /*$install.'-'.*/$comp;

		//$pro_name = $this->input->post('pro_name');
		$pro_name1 = $this->input->post('pro_name1');

		$sp = $this->adminmodel->view_single_service_pro($service_pro);

		if ($pro_name1 == NULL) {
			$p = $this->adminmodel->search_barcode_exact($barcode);
			$pro_name = $p->pro_name;
			
		} else {
			$pro_name = 'OTHER BRAND';
		}
		
		$emp_id = $this->session->userdata('emp_id');
		$complaint_date = $this->input->post('complaint_date');
		
		if($this->form_validation->run() == TRUE)
		{	
			/*if ($this->adminmodel->check_cus_is_registered($barcode,$own_phone)) */
			if($emp_id == '0')
			{
				$this->session->set_flashdata('message' , ' Barcode or Phone already registered');
				if(!empty($_SERVER['HTTP_REFERER'])){
				redirect($_SERVER['HTTP_REFERER']);
				}
			}
			else {
				$cus_id = $this->adminmodel->add_customer($own_name, $own_email, $own_phone , $dob , $ani, $lead_address, $pincode, $state, $zone, $city, $town, $barcode, $pro_name, $purchase_date, $dealer, $service_pro, $technician , $emp_id);
				if($cus_id)
				{
					if ($pro_name1 == NULL) {	
						$inst_comp = $this->adminmodel->add_customer_complaint($cus_id ,$complaint, $service_pro, $emp_id, $complaint_date, $barcode);
					} else {
						$inst_comp = '0';
					}
		

					if($inst_comp)
					{
						
						$this->session->set_flashdata('message' , 'Data Added Successfully');
						if(!empty($_SERVER['HTTP_REFERER'])){
						redirect($_SERVER['HTTP_REFERER']);
						}
					}
					else
					{
						$this->session->set_flashdata('message', 'Other Brand Customer Added Successfully');
						if(!empty($_SERVER['HTTP_REFERER'])){
						redirect($_SERVER['HTTP_REFERER']);
						}
					}
					$this->session->set_flashdata('message' , 'Data Added Successfully');
					if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
					}
				}
				else
				{
					$this->session->set_flashdata('error', 'Error in adding data');
				}
			}
		}
		else
		{
			$this->session->set_flashdata('error' , ' Barcode1 or Phone already registered');
			if(!empty($_SERVER['HTTP_REFERER'])){
			redirect($_SERVER['HTTP_REFERER']);
			}
		}
	}

	public function update_customer()
	{
		$config = [
			'upload_path' => './uploads/',
			'allowed_types' => 'gif|jpg|png|jpeg'  
		];

		$this->load->library('form_validation');
		$this->form_validation->set_rules('own_name' , 'Content' , 'required');
		$this->load->library('upload', $config);

		$cus_id = $this->input->post('cus_id');

		$own_name = $this->input->post('own_name');
		$own_email = $this->input->post('own_email');
		$own_phone = $this->input->post('own_phone');
		$dob = $this->input->post('dob');
		$ani = $this->input->post('ani');

		$lead_address = $this->input->post('lead_address');
		$pincode = $this->input->post('pincode');
		$state = $this->input->post('state');
		$zone = $this->input->post('zone');
		$city = $this->input->post('city');
		$town = $this->input->post('town');
		
		$barcode = $this->input->post('barcode');
		$purchase_date = $this->input->post('purchase_date');
		$dealer = $this->input->post('dealer');



		$p = $this->adminmodel->search_barcode_exact($barcode);
			$pro_name = $p->pro_name;
		
		$emp_id = $this->session->userdata('emp_id');
		$complaint_date = $this->input->post('complaint_date');
		$comp = $this->input->post('comp');

		$complaint = /*$install.'-'.*/$comp;
		$service_pro = $this->input->post('service_pro');
	
		if($this->form_validation->run() == TRUE)
		{	
				if($this->adminmodel->update_customer($own_name, $own_email, $own_phone , $dob , $ani, $lead_address, $pincode, $state, $zone, $city, $town, $barcode,$pro_name, $purchase_date, $dealer, $cus_id))
				{		
					$this->adminmodel->add_customer_complaint($cus_id ,$complaint, $service_pro, $emp_id, $complaint_date, $barcode);

					$this->session->set_flashdata('message' , 'Data Added Successfully');
					if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
					}
				}
				else
				{
					$this->session->set_flashdata('error', 'Error in adding data');
				}
			
		}
	}

	public function update_customer_convert()
	{
		$config = [
			'upload_path' => './uploads/',
			'allowed_types' => 'gif|jpg|png|jpeg'  
		];

		$this->load->library('form_validation');
		$this->form_validation->set_rules('own_name' , 'Content' , 'required');
		$this->load->library('upload', $config);

		$cus_id = $this->input->post('cus_id');

		$own_name = $this->input->post('own_name');
		$own_email = $this->input->post('own_email');
		$own_phone = $this->input->post('own_phone');
		$dob = $this->input->post('dob');
		$ani = $this->input->post('ani');

		$lead_address = $this->input->post('lead_address');
		$pincode = $this->input->post('pincode');
		$state = $this->input->post('state');
		$zone = $this->input->post('zone');
		$city = $this->input->post('city');
		$town = $this->input->post('town');
		
		$barcode = $this->input->post('barcode');
		$purchase_date = $this->input->post('purchase_date');
		$dealer = $this->input->post('dealer');



		$p = $this->adminmodel->search_barcode_exact($barcode);
			$pro_name = $p->pro_name;
		
		$emp_id = $this->session->userdata('emp_id');
		$complaint_date = $this->input->post('complaint_date');
		$comp = $this->input->post('comp');

		$complaint = /*$install.'-'.*/$comp;
		$service_pro = $this->input->post('service_pro');
	
		if($this->form_validation->run() == TRUE)
		{	
				if($this->adminmodel->update_customer_convert($own_name, $own_email, $own_phone , $dob , $ani, $lead_address, $pincode, $state, $zone, $city, $town, $barcode,$pro_name, $purchase_date, $dealer, $cus_id))
				{		
					$this->adminmodel->add_customer_complaint($cus_id ,$complaint, $service_pro, $emp_id, $complaint_date, $barcode);

					$this->session->set_flashdata('message' , 'Data Added Successfully');
					if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
					}
				}
				else
				{
					$this->session->set_flashdata('error', 'Error in adding data');
				}
			
		}
	}

	public function update_customer_admin()
	{
		$config = [
			'upload_path' => './uploads/',
			'allowed_types' => 'gif|jpg|png|jpeg'  
		];

		$this->load->library('form_validation');
		$this->form_validation->set_rules('own_name' , 'Content' , 'required');
		$this->load->library('upload', $config);

		$cus_id = $this->input->post('cus_id');

		$own_name = $this->input->post('own_name');
		$own_email = $this->input->post('own_email');
		$own_phone = $this->input->post('own_phone');
		$dob = $this->input->post('dob');
		$ani = $this->input->post('ani');

		$lead_address = $this->input->post('lead_address');
		$pincode = $this->input->post('pincode');
		$state = $this->input->post('state');
		$zone = $this->input->post('zone');
		$city = $this->input->post('city');
		$town = $this->input->post('town');
		
		$barcode = $this->input->post('barcode');
		$purchase_date = $this->input->post('purchase_date');
		$dealer = $this->input->post('dealer');



		$p = $this->adminmodel->search_barcode_exact_admin($barcode);

		if ($p) {
			$pro_name = $p->pro_name;
		} else {
			$pro_name = 'NA';
		}
		
			
		
		$emp_id = $this->session->userdata('emp_id');
		$complaint_date = $this->input->post('complaint_date');
		$comp = $this->input->post('comp');

		$complaint = /*$install.'-'.*/$comp;
		$service_pro = $this->input->post('service_pro');
	
		if($this->form_validation->run() == TRUE)
		{	
				if($this->adminmodel->update_customer($own_name, $own_email, $own_phone , $dob , $ani, $lead_address, $pincode, $state, $zone, $city, $town, $barcode,$pro_name, $purchase_date, $dealer, $cus_id))
				{		
					
					$this->session->set_flashdata('message' , 'Data Added Successfully');
					if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
					}
				}
				else
				{
					$this->session->set_flashdata('error', 'Error in adding data');
				}
			
		}
	}
	public function update_customer_barcode()
	{
		$barcode = $this->uri->segment(3);
		$cus_id = $this->uri->segment(4);

			$p = $this->adminmodel->search_barcode_exact($barcode);
			$pro_name = $p->pro_name;
		
				if($this->adminmodel->update_customer_barcode($cus_id, $barcode, $pro_name))
				{		
					$this->session->set_flashdata('message' , 'Data Updated Successfully');
					if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
					}
				}
				else
				{
					$this->session->set_flashdata('error', 'Error in adding data');
				}

		
	}


	

	public function update_complaint_spare()
	{
		$this->load->library('form_validation');
		$this->form_validation->set_rules('new_barcode' , 'Employee' , 'required');
		
		$bs_id = $this->input->post('bs_id');
		$new_barcode = $this->input->post('new_barcode');
		$cus_gri_id = $this->input->post('cus_gri_id');
		$spare_id = $this->input->post('spare_id');
		$old_barcode = $this->input->post('old_barcode');
		$cus_id = $this->input->post('cus_id');

		if($this->form_validation->run() == TRUE)
		{
			if($this->adminmodel->update_products_spare_barcode($bs_id, $new_barcode))
			{
				$this->adminmodel->record_replaced_spare($old_barcode, $new_barcode,$cus_gri_id, $spare_id, $cus_id);

				$this->session->set_flashdata('message' , 'Barcode updated successfully');
				if(!empty($_SERVER['HTTP_REFERER'])){
				redirect($_SERVER['HTTP_REFERER']);
				}
			}
		}
		else
		{
			$this->session->set_flashdata('error' , 'Error in updating data');
				if(!empty($_SERVER['HTTP_REFERER'])){
				redirect($_SERVER['HTTP_REFERER']);
				}
		}

	}


	public function add_new_vendor()
	{
		$this->load->library('form_validation');
		$this->form_validation->set_rules('company_name' , 'Leave Reason' , 'required');

		$company_name = $this->input->post('company_name');
		$contact_name = $this->input->post('contact_name');
		$phone = $this->input->post('phone');
		$gst = $this->input->post('gst');
		$email = $this->input->post('email');
		$remark = $this->input->post('remark');
		$address = $this->input->post('address');
		$term_of_payemnt = $this->input->post('term_of_payemnt');
		$mode_of_payment = $this->input->post('mode_of_payment');
		

		$emp_id = $this->session->userdata('emp_id');

		if($this->form_validation->run() == TRUE)
		{	
			$vendor_id = $this->adminmodel->add_new_vendor($emp_id, $company_name, $contact_name, $phone, $gst, $email, $remark, $address , $term_of_payemnt, $mode_of_payment);
			if($vendor_id)
			{
				date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
				$now = date('Y-m-d H:i:s');
				$spare = $this->input->post('spare');
				$price = $this->input->post('price');

				for ($i=0; $i < count($spare) ; $i++) 
				{ 
					$upload[$i]['vs_emp_id'] = $emp_id;
					$upload[$i]['vs_vendor_id'] = $vendor_id;
					$upload[$i]['vs_spare_id'] = $spare[$i];
					$upload[$i]['vs_price_unit'] = $price[$i];
					$upload[$i]['vs_datetime'] = $now;
				}
				$this->adminmodel->add_vendor_supplies($upload);
				$this->session->set_flashdata('message' , 'Data Added Successfully');
				if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
				}	
			}
			else
			{
				$this->session->set_flashdata('error', 'Error in adding data');
			}
		}
	}

	public function delete_amc_item($ai_id)
	{
		if ($this->adminmodel->delete_amc_item($ai_id)) 
		{
			$this->session->set_flashdata('message' , 'Data Updated Successfully');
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

	public function update_vendor()
	{
		$this->load->library('form_validation');
		$this->form_validation->set_rules('company_name' , 'Leave Reason' , 'required');

		$company_name = $this->input->post('company_name');
		$contact_name = $this->input->post('contact_name');
		$phone = $this->input->post('phone');
		$gst = $this->input->post('gst');
		$email = $this->input->post('email');
		$remark = $this->input->post('remark');
		$address = $this->input->post('address');
		$term_of_payemnt = $this->input->post('term_of_payemnt');
		$mode_of_payment = $this->input->post('mode_of_payment');
		$vendor_id = $this->input->post('vendor_id');

		if ($this->session->userdata('emp_id')) {
			$emp_id = $this->session->userdata('emp_id');	
		} else {
			$emp_id = '0';
		}

		if($this->form_validation->run() == TRUE)
		{	
			if($this->adminmodel->update_vendor($emp_id, $company_name, $contact_name, $phone, $gst, $email, $remark, $address , $term_of_payemnt, $mode_of_payment, $vendor_id ))
			{
				date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
				$now = date('Y-m-d H:i:s');
				$spare = $this->input->post('spare');
				$price = $this->input->post('price');

				if($spare){
				for ($i=0; $i < count($spare) ; $i++) 
				{ 
					$upload[$i]['vs_emp_id'] = $emp_id;
					$upload[$i]['vs_vendor_id'] = $vendor_id;
					$upload[$i]['vs_spare_id'] = $spare[$i];
					$upload[$i]['vs_price_unit'] = $price[$i];
					$upload[$i]['vs_datetime'] = $now;
				}
				}
				if ($spare) {
					$this->adminmodel->add_vendor_supplies($upload);
				}
				
				$this->session->set_flashdata('message' , 'Vendor Details Updated Successfully');
				if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
				}	
			}
			else
			{
				$this->session->set_flashdata('error', 'Error in adding data');
			}
		}
	}


	public function delete_single_vendor_supply_item($vs_id)
	{
		if ($this->adminmodel->delete_single_vendor_supply_item($vs_id)) 
		{
			if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
				}	
		}
	}


	public function add_dealer()
	{
		$emp_id = $this->session->userdata('emp_id');
		$company = $this->input->post('company');
		$email = $this->input->post('email');
		$phone1 = $this->input->post('phone1');
		$phone2 = $this->input->post('phone2');
		$contactp = $this->input->post('contactp');
		$address = $this->input->post('address');
		$pincode = $this->input->post('pincode');
		$gst = $this->input->post('gst');

		$bank = $this->input->post('bank');
		$account = $this->input->post('account');
		$bene = $this->input->post('bene');
		$ifsc = $this->input->post('ifsc');


		$zone = $this->input->post('zone');
		$state = $this->input->post('state');
		$city = $this->input->post('city');
		$town = $this->input->post('town');

		$pass = $this->input->post('pass');

		$dob = $this->input->post('dob');
		$ani = $this->input->post('ani');

		$typeof = $this->input->post('typeof');
		
		$data = $this->adminmodel->add_dealer($company, $email, $phone1, $phone2, $contactp, $address, $pincode, $bank, $account, $bene, $ifsc, $gst, $emp_id, $pass, $ani, $dob, $typeof);
		if ($data) 
		{
			if ($zone) {
				for ($i=0; $i < count($zone) ; $i++) 
				{ 
					$uploadzone[$i]['dz_zone_id'] = $zone[$i];
					$uploadzone[$i]['dz_dealer_id'] = $data;
				}

				$zone =$this->adminmodel->add_dealer_zones($uploadzone);
			}


			if ($state) {
				for ($i=0; $i < count($state) ; $i++) 
				{ 
					$uploadstate[$i]['ds_state_id'] = $state[$i];
					$uploadstate[$i]['ds_dealer_id'] = $data;
				}

				$zone =$this->adminmodel->add_dealer_states($uploadstate);
			}

			if ($city) {
				for ($i=0; $i < count($city) ; $i++) 
				{ 
					$uploadcity[$i]['dc_city_id'] = $city[$i];
					$uploadcity[$i]['dc_dealer_id'] = $data;
				}

				$zone =$this->adminmodel->add_dealer_city($uploadcity);
			}

			if ($town) {
				for ($i=0; $i < count($town) ; $i++) 
				{ 
					$uploadtown[$i]['dt_town_id'] = $town[$i];
					$uploadtown[$i]['dt_dealer_id'] = $data;
				}

				$zone =$this->adminmodel->add_dealer_town($uploadtown);
			}

			$this->session->set_flashdata('message', 'Vendor created  successfully');
			if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
				}
			
		}
		else
		{
			$this->session->set_flashdata('error', 'Error occured in creating vendor');
			if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
				}
		}

	}

	public function update_dealer()
	{
		$deal_id = $this->input->post('deal_id');
		$emp_id = $this->session->userdata('emp_id');
		$company = $this->input->post('company');
		$email = $this->input->post('email');
		$phone1 = $this->input->post('phone1');
		$phone2 = $this->input->post('phone2');
		$contactp = $this->input->post('contactp');
		$address = $this->input->post('address');
		$pincode = $this->input->post('pincode');
		$gst = $this->input->post('gst');

		$bank = $this->input->post('bank');
		$account = $this->input->post('account');
		$bene = $this->input->post('bene');
		$ifsc = $this->input->post('ifsc');
		

		$zone = $this->input->post('zone');
		$state = $this->input->post('state');
		$city = $this->input->post('city');
		$town = $this->input->post('town');
		
		$pass = $this->input->post('pass');

		$dob = $this->input->post('dob');
		$ani = $this->input->post('ani');

		$typeof = $this->input->post('typeof');

		$data = $this->adminmodel->update_dealer($deal_id, $company, $email, $phone1, $phone2, $contactp, $address, $pincode, $bank, $account, $bene, $ifsc, $gst, $emp_id, $pass ,$dob, $ani, $typeof);
		if ($data) 
		{			
			$this->session->set_flashdata('message', 'Data updated successfully');
			if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
				}
			
		}
		else
		{
			$this->session->set_flashdata('error', 'Error occured in updating');
			if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
				}
		}

	}

	public function update_dealer_zone()
	{
		$data = $this->input->post('deal_id');
		$zone = $this->input->post('zone');
		
			if ($zone) {
				for ($i=0; $i < count($zone) ; $i++) 
				{ 
					$uploadzone[$i]['dz_zone_id'] = $zone[$i];
					$uploadzone[$i]['dz_dealer_id'] = $data;
				}

				$zone =$this->adminmodel->add_dealer_zones($uploadzone);
			}
			$this->session->set_flashdata('message', 'Data successfully');
			if(!empty($_SERVER['HTTP_REFERER'])){
				redirect($_SERVER['HTTP_REFERER']);
			}
	}

	public function update_dealer_state_city_town()
	{
		$data = $this->input->post('deal_id');
		$state = $this->input->post('state');
		$city = $this->input->post('city');
		$town = $this->input->post('town');
		
			if ($state) {
				for ($i=0; $i < count($state) ; $i++) 
				{ 
					$uploadstate[$i]['ds_state_id'] = $state[$i];
					$uploadstate[$i]['ds_dealer_id'] = $data;
				}

				$zone =$this->adminmodel->add_dealer_states($uploadstate);
			}

			if ($city) {
				for ($i=0; $i < count($city) ; $i++) 
				{ 
					$uploadcity[$i]['dc_city_id'] = $city[$i];
					$uploadcity[$i]['dc_dealer_id'] = $data;
				}

				$zone =$this->adminmodel->add_dealer_city($uploadcity);
			}

			if ($town) {
				for ($i=0; $i < count($town) ; $i++) 
				{ 
					$uploadtown[$i]['dt_town_id'] = $town[$i];
					$uploadtown[$i]['dt_dealer_id'] = $data;
				}

				$zone =$this->adminmodel->add_dealer_town($uploadtown);
			}
			$this->session->set_flashdata('message', 'Data successfully');
			if(!empty($_SERVER['HTTP_REFERER'])){
				redirect($_SERVER['HTTP_REFERER']);
			}
	}

	public function delete_single_zone_from_single_dealer($zone_id)
	{
		if($this->adminmodel->delete_single_zone_from_single_dealer($zone_id))
		{
			$this->session->set_flashdata('message' , 'Data deleted successfully');
			if(!empty($_SERVER['HTTP_REFERER'])){
			redirect($_SERVER['HTTP_REFERER']);
			}
		}		
	}

	public function delete_single_state_from_single_dealer($state_id)
	{
		if($this->adminmodel->delete_single_state_from_single_dealer($state_id))
		{
			$this->session->set_flashdata('message' , 'Data deleted successfully');
			if(!empty($_SERVER['HTTP_REFERER'])){
			redirect($_SERVER['HTTP_REFERER']);
			}
		}		
	}

	public function delete_single_city_from_single_dealer($city_id)
	{
		if($this->adminmodel->delete_single_city_from_single_dealer($city_id))
		{
			$this->session->set_flashdata('message' , 'Data deleted successfully');
			if(!empty($_SERVER['HTTP_REFERER'])){
			redirect($_SERVER['HTTP_REFERER']);
			}
		}		
	}

	public function delete_single_town_from_single_dealer($town_id)
	{
		if($this->adminmodel->delete_single_town_from_single_dealer($town_id))
		{
			$this->session->set_flashdata('message' , 'Data deleted successfully');
			if(!empty($_SERVER['HTTP_REFERER'])){
			redirect($_SERVER['HTTP_REFERER']);
			}
		}		
	}

	public function add_single_spare_to_product($pro_id)
	{
		$this->load->library('form_validation');
		$this->form_validation->set_rules('new_pro_spare' , 'Technician Name' , 'required');
		
		$spare_id = $this->input->post('new_pro_spare');
		$quantity = $this->input->post('quantity');
		$barcode = $this->input->post('barcode');
		if($this->form_validation->run() == TRUE)
		{
			if($this->adminmodel->add_single_spare_to_product($pro_id, $spare_id, $quantity, $barcode))
			{
				$this->session->set_flashdata('message' , 'Spare added to product successfully');
				if(!empty($_SERVER['HTTP_REFERER'])){
				redirect($_SERVER['HTTP_REFERER']);
				}
			}
		}
		else
		{
			$this->session->set_flashdata('error' , 'Error in adding spare to product');
				if(!empty($_SERVER['HTTP_REFERER'])){
				redirect($_SERVER['HTTP_REFERER']);
				}
		}
	}

	public function delete_single_spare_from_product($ps_id)
	{
		if($this->adminmodel->delete_single_spare_from_product($ps_id))
		{
			$this->session->set_flashdata('message' , 'Spare deleted from product successfully');
			if(!empty($_SERVER['HTTP_REFERER'])){
			redirect($_SERVER['HTTP_REFERER']);
			}
		}
	}

	public function create_barcode_product_spear($bar_id)
	{	
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$check = $this->adminmodel->check_spare_barcode($bar_id);
		if ($check) 
		{			
			$this->session->set_flashdata('message' , 'Barcodes already created');
			if(!empty($_SERVER['HTTP_REFERER'])){
				redirect($_SERVER['HTTP_REFERER']);
			}
		}
		else
		{
			$this->load->helper('string');
			$pro_id = $this->adminmodel->get_product_detail($bar_id);
			$a = $this->adminmodel->view_single_product($pro_id);
			$pro_code = $a->pro_code;
			$spares = $this->adminmodel->get_product_spares_for_barcode($pro_id);

			foreach ($spares as $s ) {
				/////////// Get Last Barcode ID /////////////
				$last = $this->adminmodel->get_last_spare_barcode_id();

				$number = $s->ps_quantity;
				$k = $last + $number; 
				for ( $i = 1, $j = $last; $i <= $number && $j < $k; $i++, $j++)
				{
					$uploadData[$i]['bs_bar_id'] = $bar_id;
					$uploadData[$i]['bs_spare_id'] = $s->ps_spare_id;
		           	$uploadData[$i]['bs_barcode'] = $pro_code.'PS'.'00'.$j;
		           	$uploadData[$i]['bs_datetime'] = $now;
				}
				$this->adminmodel->create_barcode_spare($uploadData);
			}
			
			$this->session->set_flashdata('message' , 'Spare barcodes added successfully');
			if(!empty($_SERVER['HTTP_REFERER'])){
				redirect($_SERVER['HTTP_REFERER']);
			}
		}
	}


	public function duplicate_product($pro_id)
	{
		$pro = $this->adminmodel->view_single_product($pro_id);
		$sp = $this->adminmodel->product_spares($pro_id);

		$cat = $pro->pro_cat;
		$subcat = $pro->pro_subcat;
		$pro_code = $pro->pro_service_charge;
		$pro_name = $pro->pro_name.'-Copy';
		$pro_price = $pro->pro_price;
		$pro_dist_price = $pro->pro_price_dist;
		$pro_service_price = $pro->pro_price_service;

		$pro_desc = $pro->pro_desc;
		$pro_service_charge = $pro->pro_service_charge;

		if($pro_id)
		{	
			$newpro = $this->adminmodel->add_product($cat, $subcat, $pro_code, $pro_name, $pro_price, $pro_desc, $pro_service_charge, $pro_dist_price, $pro_service_price );

			foreach ($sp as $sp) 
			{
				$this->adminmodel->add_single_spare_to_product($newpro, $sp->ps_spare_id, $sp->ps_quantity, $sp->ps_code);
			}

			$this->session->set_flashdata('message' , 'Data added successfully');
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

	public function add_ledger_cr()
	{
		
		$dealer = $this->input->post('dealer');
		$date = $this->input->post('date');
		$amount = $this->input->post('amount');
		$mode = $this->input->post('mode');

		$pay_mode = $this->input->post('pay_mode');
		/*print_r($pay_mode);
		exit;*/
		$account = $this->input->post('account');

		if($this->adminmodel->add_ledger_cr($dealer, $date, $amount, $mode , $pay_mode, $account ))
		{	
			$this->session->set_flashdata('message' , 'Data added successfully');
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

	public function add_ledger_cr_sp()
	{
		
		$sp = $this->input->post('sp');
		$date = $this->input->post('date');
		$amount = $this->input->post('amount');
		$mode = $this->input->post('mode');

		$pay_mode = $this->input->post('pay_mode');
		/*print_r($pay_mode);
		exit;*/
		$account = $this->input->post('account');

		if($this->adminmodel->add_ledger_cr_sp($sp, $date, $amount, $mode, $pay_mode, $account ))
		{	
			$this->session->set_flashdata('message' , 'Data added successfully');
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

	public function add_lead_source()
	{
		$this->load->library('form_validation');
		$this->form_validation->set_rules('lead_source' , 'Message Reply' , 'required');

		$lead_source = $this->input->post('lead_source');

		if($this->form_validation->run() == TRUE)
		{	
			if($this->adminmodel->add_lead_source($lead_source))
			{
				$this->session->set_flashdata('message' , 'Data Added Successfully');
				if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
				}	
			}
			else
			{
				$this->session->set_flashdata('message', 'Error in adding data');
			}
		}
	}

	public function add_close_reason()
	{
		$this->load->library('form_validation');
		$this->form_validation->set_rules('reason' , 'Message Reply' , 'required');

		$reason = $this->input->post('reason');

		if($this->form_validation->run() == TRUE)
		{	
			if($this->adminmodel->add_close_reason($reason))
			{
				$this->session->set_flashdata('message' , 'Data Added Successfully');
				if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
				}	
			}
			else
			{
				$this->session->set_flashdata('message', 'Error in adding data');
			}
		}
	}

	public function add_lead()
	{
		
		$this->load->library('form_validation');
		$this->form_validation->set_rules('own_name' , 'Content' , 'required');
		$emp_id = $this->session->userdata('emp_id');

		$name = $this->input->post('own_name');
		$phone = $this->input->post('own_phone');
		$phone2 = $this->input->post('own_phone2');
		$own_email = $this->input->post('own_email');
		$address = $this->input->post('lead_address');
		$pincode = $this->input->post('pincode');
		$state = $this->input->post('state');
		$city = $this->input->post('city');
		$town = $this->input->post('town');		


		$product = $this->input->post('product');
		
		$usingro = $this->input->post('usingro');
		$old_brand = $this->input->post('old_brand');
		$source = $this->input->post('source');
		$status = $this->input->post('status');
		$followUp = $this->input->post('followUp');
		$remark = $this->input->post('remark');



		if($this->form_validation->run() == TRUE)
		{	
			if($lead_id = $this->adminmodel->add_lead($emp_id, $name, $phone, $phone2, $address, $pincode, $state, $city, $town, $product ,$usingro ,$old_brand, $source, $status, $followUp, $remark, $own_email))
			{
				print_r($lead_id);


				$action_type = $this->input->post('action');
				$action_text = $this->input->post('message');
				$action_receiver = $this->input->post('receiver');
				$action_date = $this->input->post('date');
				$action_time = $this->input->post('timing');
				$action_status = '0';


				if ($status == 'Closed') 
				{

					$close_reason = $this->input->post('close_reason');
					$this->adminmodel->close_lead($lead_id, $close_reason);
				}
				elseif ($status == 'SaleDone')
				{
					$this->adminmodel->mark_sale_done($lead_id);
					$this->adminmodel->mark_lead_convert_customer($lead_id);
					$this->session->set_flashdata('message' , 'Data Added Successfully');
					return redirect('cre/add_transport_of_lead/'.$lead_id);
				}
				else
				{
				$this->adminmodel->add_action($action_type, $action_text, $action_receiver, $action_date, $action_time, $action_status, $emp_id, $lead_id);
				}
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

	public function update_lead($lead_id)
	{
		
		$this->load->library('form_validation');
		$this->form_validation->set_rules('own_name' , 'Content' , 'required');
		$emp_id = $this->session->userdata('emp_id');

		$name = $this->input->post('own_name');
		$phone = $this->input->post('own_phone');
		$phone2 = $this->input->post('own_phone2');
		$own_email = $this->input->post('own_email');
		$address = $this->input->post('lead_address');
		$pincode = $this->input->post('pincode');
		$state = $this->input->post('state');
		$city = $this->input->post('city');
		$town = $this->input->post('town');		


		$product = $this->input->post('product');
		
		$usingro = $this->input->post('usingro');
		$old_brand = $this->input->post('old_brand');
		$source = $this->input->post('source');
		$status = $this->input->post('status');
		$followUp = $this->input->post('followUp');
		$remark = $this->input->post('remark');

		$lead_date = $this->input->post('lead_date');

		if($this->form_validation->run() == TRUE)
		{	
			if($this->adminmodel->update_lead($lead_id, $emp_id, $name, $phone, $phone2, $address, $pincode, $state, $city, $town, $product ,$usingro ,$old_brand, $source, $status, $followUp, $remark, $own_email, $lead_date))
			{
				if ($status == 'Closed') 
				{
					$close_reason = $this->input->post('close_reason');
					$this->adminmodel->close_lead($lead_id, $close_reason);
				}
				$this->session->set_flashdata('message' , 'Data Updated Successfully');
				if(!empty($_SERVER['HTTP_REFERER'])){
				redirect($_SERVER['HTTP_REFERER']);
				}
			}
			else
			{
				$this->session->set_flashdata('message', 'Error in updating data');
				if(!empty($_SERVER['HTTP_REFERER'])){
				redirect($_SERVER['HTTP_REFERER']);
				}
			}
		}
	}


	public function adding_action()
	{
		$data['title'] = 'Add Action';
		$emp_id = $this->session->userdata('emp_id');
		$data['notification'] = $this->adminmodel->view_emp_notification($emp_id);
		$data['not_count'] = $this->adminmodel->count_emp_notification($emp_id);
		$data['zone1'] = $this->adminmodel->all_zone();

		$this->load->library('form_validation');
		$this->form_validation->set_rules('message' , 'Message' , 'required');


		if($this->form_validation->run() == TRUE)
		{
			$action_type = $this->input->post('action');
			$action_text = $this->input->post('message');
			$action_receiver = $this->input->post('receiver');
			$action_date = $this->input->post('date');
			$action_time = $this->input->post('timing');
			$lead_id = $this->input->post('lead_id');
			$action_status = '0';

			$check = $this->adminmodel->check_any_pending_follow_ups($lead_id);

			if ($check) 
			{
				$this->session->set_flashdata('error' , 'Complete Previous Follow Ups');
					if(!empty($_SERVER['HTTP_REFERER'])){
				    	redirect($_SERVER['HTTP_REFERER']);
					}
			} 
			else 
			{
				if ($this->adminmodel->add_action($action_type, $action_text, $action_receiver, $action_date, $action_time, $action_status, $emp_id, $lead_id)) 
				{
					$this->session->set_flashdata('message' , 'Notification Added Successfully');
					if(!empty($_SERVER['HTTP_REFERER'])){
				    	redirect($_SERVER['HTTP_REFERER']);
					}
				}
				else
				{
					$this->session->set_flashdata('error', 'Error in adding notification');
					if(!empty($_SERVER['HTTP_REFERER'])){
				    	redirect($_SERVER['HTTP_REFERER']);
					}
				}
			}	
		}
	}


	public function adding_action_and_lead_action_follow_up($action_id)
	{
		$data['title'] = 'Add Action';
		$emp_id = $this->session->userdata('emp_id');
		$data['notification'] = $this->adminmodel->view_emp_notification($emp_id);
		$data['not_count'] = $this->adminmodel->count_emp_notification($emp_id);
		$data['zone1'] = $this->adminmodel->all_zone();

		$this->load->library('form_validation');
		$this->form_validation->set_rules('message' , 'Message' , 'required');

		$action_type = $this->input->post('action');
			$action_text = $this->input->post('message');
			$action_receiver = $this->input->post('receiver');
			$action_date = $this->input->post('date');
			$action_time = $this->input->post('timing');
			$lead_id = $this->input->post('lead_id');
			$action_status = '0';

			$remark = $this->input->post('remark');




		if($this->form_validation->run() == TRUE)
		{
			$this->adminmodel->complete_lead_action($action_id, $remark);

			$check = $this->adminmodel->check_any_pending_follow_ups($lead_id);

			if ($check) 
			{
				$this->session->set_flashdata('error' , 'Complete Previous Follow Ups');
					if(!empty($_SERVER['HTTP_REFERER'])){
				    	redirect($_SERVER['HTTP_REFERER']);
					}
			} 
			else 
			{
				
				if ($this->adminmodel->add_action($action_type, $action_text, $action_receiver, $action_date, $action_time, $action_status, $emp_id, $lead_id)) 
				{
					$this->session->set_flashdata('message' , 'Notification Added Successfully');
					if(!empty($_SERVER['HTTP_REFERER'])){
				    	redirect($_SERVER['HTTP_REFERER']);
					}
				}
				else
				{
					$this->session->set_flashdata('error', 'Error in adding notification');
					if(!empty($_SERVER['HTTP_REFERER'])){
				    	redirect($_SERVER['HTTP_REFERER']);
					}
				}
			}	
		}
	}

	public function update_action($action_id)
	{
		$action_receiver = $this->input->post('receiver');
		
		
		if ($this->adminmodel->update_action($action_id, $action_receiver)) 
			{
				$this->adminmodel->add_lead_action_emp($action_id, $action_receiver);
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


	public function add_amc()
	{
		$this->load->library('form_validation');
		$this->form_validation->set_rules('customer' , 'Message Reply' , 'required');

		$customer = $this->input->post('customer');
		$amc_date = $this->input->post('amc_date');
		$plan = $this->input->post('plan');
		$machine = $this->input->post('machine');
		$amc_items = $this->input->post('amc_item');

		/*print_r($amc_items);
		exit();*/

		$last = $this->adminmodel->view_last_amc_of_customer($customer);
		$last_amc_date = date("Y-m-d", strtotime(date("Y-m-d", strtotime( $last->amc_startdate)) . " + 365 day"));

		if ($amc_date > $last_amc_date ) 
		{
			if($this->form_validation->run() == TRUE)
			{	
				if($amc_id = $this->adminmodel->add_amc($customer, $amc_date, $plan, $machine))
				{
					$this->adminmodel->add_amc_record($amc_id, $amc_date, $plan);

					if ($amc_items) {
						for ($i=0; $i < count($amc_items) ; $i++) 
						{
							$uploadData[$i]['ai_item_id'] = $amc_items[$i];
				            $uploadData[$i]['ai_amc_id'] = $amc_id;
						}
						$this->adminmodel->add_amc_items($uploadData);	
					}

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
		else
				{
					$this->session->set_flashdata('message', 'AMC Already Active');
					if(!empty($_SERVER['HTTP_REFERER'])){
						redirect($_SERVER['HTTP_REFERER']);
					}
				}

		
	}


	public function update_amc()
	{
		$this->load->library('form_validation');
		$this->form_validation->set_rules('amc_date' , 'Message Reply' , 'required');

		$amc_id = $this->input->post('amc_id');
		$amc_date = $this->input->post('amc_date');
		$plan = $this->input->post('plan');
		$machine = $this->input->post('machine');
		$amc_items = $this->input->post('amc_item');		

		if($this->form_validation->run() == TRUE)
		{	
			if($this->adminmodel->update_amc($amc_id, $amc_date, $plan, $machine))
			{
				if ($amc_items) {
					for ($i=0; $i < count($amc_items) ; $i++) 
					{
						$uploadData[$i]['ai_item_id'] = $amc_items[$i];
			            $uploadData[$i]['ai_amc_id'] = $amc_id;
					}
					$this->adminmodel->add_amc_items($uploadData);	
				}

				$this->session->set_flashdata('message' , 'Data Updated Successfully');
				if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
				}	
			}
			else
			{
				$this->session->set_flashdata('message', 'Error in updating data');
				if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
				}
			}
		}
	}

	/*public function delete_amc_item($ai_id)
	{
		if ($this->adminmodel->delete_amc_item($ai_id)) 
		{
			$this->session->set_flashdata('message' , 'Data Updated Successfully');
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
		
	}*/

	public function add_zone()
	{
		$zone = $this->input->post('zone');
		$emp_id = $this->session->userdata('emp_id');
		$this->load->library('form_validation');
		$this->form_validation->set_rules('zone' , 'Zone' , 'required');	
		
		if($this->form_validation->run() == TRUE)
		{	
			if($this->adminmodel->add_zone($zone, $emp_id))
			{
				$this->session->set_flashdata('message' , 'Zone Added Successfully');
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
		else
		{
			$this->session->set_flashdata('message', 'Zone already exits');
			if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
				}
		}
	}

	public function update_zone($zone_id)
	{
		$zone = $this->input->post('zone');
		$emp_id = $this->session->userdata('emp_id');
		$this->load->library('form_validation');
		$this->form_validation->set_rules('zone' , 'Zone' , 'required');	
		
		if($this->form_validation->run() == TRUE)
		{	
			if($this->adminmodel->update_zone($zone, $zone_id))
			{
				$this->session->set_flashdata('message' , 'Zone updated Successfully');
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
		else
		{
			$this->session->set_flashdata('message', 'Zone already exits');
			if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
				}
		}
	}

	public function add_state()
	{
		$state = $this->input->post('state');
		$emp_id = $this->session->userdata('emp_id');

		$this->load->library('form_validation');
		$this->form_validation->set_rules('state' , 'State' , 'required');	
		
		if($this->form_validation->run() == TRUE)
		{	
			if($this->adminmodel->add_state($state, $emp_id))
			{
				$this->session->set_flashdata('message' , 'State Added Successfully');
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
		else
		{
			$this->session->set_flashdata('message', 'Zone already exits');
			if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
				}
		}
	}


	public function update_state($state_id)
	{
		$state = $this->input->post('state');
		$emp_id = $this->session->userdata('emp_id');

		$this->load->library('form_validation');
		$this->form_validation->set_rules('state' , 'State' , 'required');	
		
		if($this->form_validation->run() == TRUE)
		{	
			if($this->adminmodel->update_state($state, $state_id))
			{
				$this->session->set_flashdata('message' , 'State Updated Successfully');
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
		else
		{
			$this->session->set_flashdata('message', 'Already exits');
			if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
				}
		}
	}


	public function add_city()
	{
		$city = $this->input->post('city');
		$state = $this->input->post('state');
		//$emp_id = $this->session->userdata('emp_id');


		$this->load->library('form_validation');
		$this->form_validation->set_rules('city' , 'City' , 'required');	
		
		if($this->form_validation->run() == TRUE)
		{	
			if($this->adminmodel->add_city($city, $state))
			{
				$this->session->set_flashdata('message' , 'City Added Successfully');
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
		else
		{
			$this->session->set_flashdata('message', 'City already exits');
			if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
				}
		}
	}

	public function update_city($city_id)
	{
		$city = $this->input->post('city');
		$state = $this->input->post('state');
		$emp_id = $this->session->userdata('emp_id');


		$this->load->library('form_validation');
		$this->form_validation->set_rules('city' , 'City' , 'required');	
		
		if($this->form_validation->run() == TRUE)
		{	
			if($this->adminmodel->update_city($city, $state, $city_id))
			{
				$this->session->set_flashdata('message' , 'City Updated Successfully');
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
		else
		{
			$this->session->set_flashdata('message', 'Already exits');
			if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
				}
		}
	}

	public function add_town()
	{
		$town = $this->input->post('town');
		$state = $this->input->post('state');
		//$emp_id = $this->session->userdata('emp_id');


		$this->load->library('form_validation');
		$this->form_validation->set_rules('town' , 'Town' , 'required');	
		
		if($this->form_validation->run() == TRUE)
		{	
			if($this->adminmodel->add_town($town, $state))
			{
				$this->session->set_flashdata('message' , 'Town / District Added Successfully');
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
		else
		{
			$this->session->set_flashdata('message', 'Town / District  already exits');
			if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
				}
		}
	}


	public function update_town($town_id)
	{
		$town = $this->input->post('town');
		$state = $this->input->post('state');
		$emp_id = $this->session->userdata('emp_id');


		$this->load->library('form_validation');
		$this->form_validation->set_rules('town' , 'Town' , 'required');	
		
		if($this->form_validation->run() == TRUE)
		{	
			if($this->adminmodel->update_town($town, $state, $town_id))
			{
				$this->session->set_flashdata('message' , 'Town / District Updated Successfully');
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
		else
		{
			$this->session->set_flashdata('message', 'Already exits');
			if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
				}
		}
	}


	public function change_customer_barcode($cus_id)
	{
		$barcode_new = $this->input->post('barcode');
		$remark = $this->input->post('remark');

		$this->load->library('form_validation');
		$this->form_validation->set_rules('barcode' , 'Barcode' , 'required');	

		$cus_data = $this->adminmodel->view_single_customer($cus_id);
		$barcode_old = $cus_data->cus_pro_barcode;
		
		if($this->form_validation->run() == TRUE)
		{	
			if($this->adminmodel->change_customer_barcode($cus_id, $barcode_new , $barcode_old, $remark))
			{

				$this->adminmodel->change_customer_barcode_data($cus_id, $barcode_new);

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
		else
		{
			$this->session->set_flashdata('message', 'Already exits');
			if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
				}
		}
	}


	public function add_complaint_type()
	{
		$cct = $this->input->post('cct');

		$this->load->library('form_validation');
		$this->form_validation->set_rules('cct' , 'CCT' , 'required');	

		
		if($this->form_validation->run() == TRUE)
		{	
			if($this->adminmodel->add_complaint_type($cct))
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
		else
		{
			$this->session->set_flashdata('message', 'Already exits');
			if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
				}
		}
	}


	public function update_complaint_type($cct_id)
	{
		$cct = $this->input->post('cct');

		$this->load->library('form_validation');
		$this->form_validation->set_rules('cct' , 'CCT' , 'required');	

		
		if($this->form_validation->run() == TRUE)
		{	
			if($this->adminmodel->update_complaint_type($cct_id, $cct))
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
		else
		{
			$this->session->set_flashdata('message', 'Already exits');
			if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
				}
		}
	}
	


	public function add_amc_plan()
	{
		$amc = $this->input->post('amc');
		$desc = $this->input->post('desc');
		$electric = $this->input->post('electric');
		$filter = $this->input->post('filter');

		$this->load->library('form_validation');
		$this->form_validation->set_rules('amc' , 'AMC' , 'required');	

		
		if($this->form_validation->run() == TRUE)
		{	
			if($this->adminmodel->add_amc_plan($amc, $desc, $electric, $filter))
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
		else
		{
			$this->session->set_flashdata('message', 'Already exits');
			if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
				}
		}
	}


	public function update_amc_plan($ap_id)
	{
		$amc = $this->input->post('amc');
		$desc = $this->input->post('desc');
		$electric = $this->input->post('electric');
		$filter = $this->input->post('filter');


		$this->load->library('form_validation');
		$this->form_validation->set_rules('amc' , 'AMC' , 'required');	

		
		if($this->form_validation->run() == TRUE)
		{	
			if($this->adminmodel->update_amc_plan($ap_id, $amc, $desc, $electric, $filter))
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
		else
		{
			$this->session->set_flashdata('message', 'Already exits');
			if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
				}
		}
	}

	public function add_claim_items($cus_gri_id)

	{
		$this->load->library('form_validation');
		$this->form_validation->set_rules('particular' , 'AMC' , 'required');	

		$particular = $this->input->post('particular');
		$amount = $this->input->post('amount');
		$remark = $this->input->post('remark');

		if($this->form_validation->run() == TRUE)
		{	
			if($this->adminmodel->add_claim_items($sp_id, $cus_gri_id, $particular, $amount, $remark))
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
		else
		{
			$this->session->set_flashdata('message', 'Already exits');
			if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
				}
		}
	}

	public function add_claim()

	{
		$this->load->library('form_validation');
		$this->form_validation->set_rules('cus_gri_id' , 'Employee ID' , 'required|is_unique[claim.claim_cus_gri_id]');

		$cus_gri_id = $this->input->post('cus_gri_id');
		$payment_acc = $this->input->post('payment');
		$sp_id = $this->session->userdata('sp_id');

		$claim_sum = $this->adminmodel->view_complaint_claim_items_sum($cus_gri_id);



		if($this->form_validation->run() == TRUE)
		{	
			if($this->adminmodel->add_single_claim($sp_id, $claim_sum->ci_amount, $cus_gri_id, $payment_acc))
			{
				$this->adminmodel->update_cus_gri_claim_status($cus_gri_id);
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
		else
		{
			$this->session->set_flashdata('message', 'Already exits');
			if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
				}
		}
	}


	public function add_claim_settlement($claim_id)
	{
		$this->load->library('form_validation');
		$this->form_validation->set_rules('amount' , 'Amount' , 'required');

		$amount = $this->input->post('amount');
		$remark = $this->input->post('remark');

		if($this->form_validation->run() == TRUE)
		{	
			if($this->adminmodel->add_claim_settlement($claim_id, $amount, $remark))
			{
				$this->adminmodel->update_cus_gri_claim_status($cus_gri_id);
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
		else
		{
			$this->session->set_flashdata('message', 'Already exits');
			if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
				}
		}
	}


	public function add_sp_claims_advance()
	{
		$this->load->library('form_validation');
		$this->form_validation->set_rules('amount' , 'Amount' , 'required');

		$sp_id = $this->input->post('sp_id');
		$amount = $this->input->post('amount');
		$ad_date = $this->input->post('ad_date');

		if($this->form_validation->run() == TRUE)
		{	
			if($this->adminmodel->add_sp_claims_advance($sp_id, $amount, $ad_date))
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
		else
		{
			$this->session->set_flashdata('message', 'Already exits');
			if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
				}
		}
	}

	public function add_claim_settlement_by_account($claim_id)
	{
		$this->load->library('form_validation');
		$this->form_validation->set_rules('mode' , 'Amount' , 'required');

		$mode = $this->input->post('mode');
		$transcation = $this->input->post('transcation');
		$date = $this->input->post('date');

		if($this->form_validation->run() == TRUE)
		{	
			if($this->adminmodel->add_claim_settlement_by_account($claim_id, $mode, $transcation, $date))
			{
				$this->adminmodel->update_cus_gri_claim_status($cus_gri_id);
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
		else
		{
			$this->session->set_flashdata('message', 'Already exits');
			if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
				}
		}
	}



	public function add_cre_claim_items($action_id)

	{
		$config = [
			'upload_path' => './uploads/',
			'allowed_types' => 'gif|jpg|png|jpeg'  
		];
		$this->load->library('form_validation');
		$this->load->library('upload', $config);
		$this->form_validation->set_rules('particular' , 'P' , 'required');	

		$particular = $this->input->post('particular');
		$amount = $this->input->post('amount');
		$remark = $this->input->post('remark');
		$filename = $this->input->post('filename');

		if ($this->upload->do_upload('filename')) 
			{
				$fac_i = $this->upload->data();
				$fac_image = "uploads/" . $fac_i['raw_name'] . $fac_i['file_ext'];
			}
			else
			{
				$fac_image = "uploads/default_factory.jpg";
			}

		if($this->form_validation->run() == TRUE)
		{	
			if($this->adminmodel->add_cre_claim_items( $action_id, $particular, $amount, $remark, $fac_image))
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
		else
		{
			$this->session->set_flashdata('message', 'Already exits');
			if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
				}
		}
	}


	public function add_claim_cre()

	{
		$this->load->library('form_validation');
		$this->form_validation->set_rules('action_id' , 'Employee ID' , 'required|is_unique[cre_claim.cre_claim_action_id]');

		$action_id = $this->input->post('action_id');
		$payment_acc = $this->input->post('payment');
		$emp_id = $this->input->post('emp_id');


		$claim_sum = $this->adminmodel->view_cre_claim_items_sum($action_id);


		if($this->form_validation->run() == TRUE)
		{	
			if($this->adminmodel->add_single_claim_cre($emp_id, $claim_sum->cci_amount, $action_id, $payment_acc))
			{
				//$this->adminmodel->update_cus_gri_claim_status($cus_gri_id);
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
		else
		{
			$this->session->set_flashdata('message', 'Already exits');
			if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
				}
		}
	}



	public function add_coupon()
	{
		$this->load->library('form_validation');
		$this->form_validation->set_rules('coupon_name' , 'Message Reply' , 'required');

		$coupon_name = $this->input->post('coupon_name');
		$discount_value = $this->input->post('discount_value');
		$service_pro = $this->input->post('service_pro');
		

		$last = $this->adminmodel->view_last_amc_of_customer($customer);
		$last_amc_date = date("Y-m-d", strtotime(date("Y-m-d", strtotime( $last->amc_startdate)) . " + 365 day"));

		
		if($this->form_validation->run() == TRUE)
		{	
			if($this->adminmodel->add_coupon($coupon_name, $discount_value, $service_pro))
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

	public function update_lead_type($lead_id)
	{
		$this->load->library('form_validation');
		$this->form_validation->set_rules('status' , 'Message Reply' , 'required');

		$status = $this->input->post('status');

		if($this->form_validation->run() == TRUE)
		{	
			if($this->adminmodel->update_lead_type($lead_id, $status))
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

	public function add_complaint_postpone_reason($cus_gri_id)
	{
		$this->load->library('form_validation');
		$this->form_validation->set_rules('reason' , 'Message Reply' , 'required');

		$emp_id = $this->session->userdata('emp_id');
		$sp_id = $this->session->userdata('sp_id');

		$reason = $this->input->post('reason');
		$date = $this->input->post('date');

		if($this->form_validation->run() == TRUE)
		{	
			$this->adminmodel->update_complaint_postpone_status($cus_gri_id);

			if($this->adminmodel->add_complaint_postpone_reason($cus_gri_id, $emp_id, $sp_id, $reason, $date))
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

	public function add_demo_postpone_reason($action_id)
	{
		$this->load->library('form_validation');
		$this->form_validation->set_rules('reason' , 'Message Reply' , 'required');

		$emp_id = $this->session->userdata('emp_id');

		$reason = $this->input->post('reason');
		$date = $this->input->post('date');

		if($this->form_validation->run() == TRUE)
		{	
			$this->adminmodel->update_demo_postpone_status($action_id);

			if($this->adminmodel->add_demo_postpone_reason($action_id, $emp_id, $reason, $date))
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


}


						
				

