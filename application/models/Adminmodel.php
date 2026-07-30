<?php

class Adminmodel extends CI_Model {


	public function admin_details($ad_id)
	{
		$data = $this->db->select('*')
						->from('admin')
						->where('ad_id', $ad_id)
						->get();
		return $data->row();
	}
	public function admin_detail()
	{
		$data = $this->db->select('*')
						->from('admin')
						->where('ad_id', '1')
						->get();
		return $data->row();
	}

	public function add_lead($emp_id, $name, $phone, $phone2, $address, $pincode, $state, $city, $town, $product ,$usingro ,$old_brand, $source, $status, $followUp, $remark, $own_email)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d');
		$this->db->set('lead_emp_id', $emp_id);
		$this->db->set('own_name', $name);
		$this->db->set('own_phone', $phone);
		$this->db->set('own_phone2', $phone2);
		$this->db->set('own_email', $own_email);
		$this->db->set('lead_address', $address);
		$this->db->set('lead_pincode', $pincode);
		$this->db->set('lead_state', $state);
		$this->db->set('lead_city', $city);
		$this->db->set('lead_town', $town);
		$this->db->set('lead_pro_name', $product);
		$this->db->set('lead_using_ro', $usingro);
		$this->db->set('lead_old_brand', $old_brand);
		$this->db->set('lead_date', $now);
		$this->db->set('lead_source', $source);
		$this->db->set('lead_type', $status);
		$this->db->set('lead_followup_date', $followUp);
		$this->db->set('lead_remark', $remark);
		$this->db->set('lead_datetime', $now);
		$this->db->set('lead_send_assign', '0');
		$this->db->set('lead_demo_done', '0');
		//$this->db->set('lead_status', '0');

		$data = $this->db->insert('leads');
		$insertId = $this->db->insert_id();
		if($data)
		{
			return $insertId;
		}
		else {
			return false;
		}
	}


	public function update_lead($lead_id, $emp_id, $name, $phone, $phone2, $address, $pincode, $state, $city, $town, $product ,$usingro ,$old_brand, $source, $status, $followUp, $remark, $own_email, $lead_date)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d');
		$this->db->set('lead_emp_id', $emp_id);
		$this->db->set('own_name', $name);
		
		$this->db->set('own_phone2', $phone2);
		$this->db->set('own_email', $own_email);
		$this->db->set('lead_address', $address);
		$this->db->set('lead_pincode', $pincode);
		$this->db->set('lead_state', $state);
		$this->db->set('lead_city', $city);
		$this->db->set('lead_town', $town);
		$this->db->set('lead_pro_name', $product);
		$this->db->set('lead_using_ro', $usingro);
		$this->db->set('lead_old_brand', $old_brand);
		$this->db->set('lead_date', $now);
		$this->db->set('lead_source', $source);
		$this->db->set('lead_type', $status);
		$this->db->set('lead_followup_date', $followUp);
		$this->db->set('lead_remark', $remark);
		$this->db->set('lead_datetime', $now);

		$data = $this->db->where('lead_id', $lead_id)->update('leads');
		
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function add_customer($own_name, $own_email, $own_phone , $dob , $ani, $lead_address, $pincode, $state, $zone, $city, $town, $barcode, $pro_name, $purchase_date, $dealer, $service_pro, $technician , $emp_id)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('cus_name', $own_name);
		$this->db->set('cus_email', $own_email);
		$this->db->set('cus_phone', $own_phone);
		$this->db->set('cus_dob', $dob);
		$this->db->set('cus_ani', $ani);
		$this->db->set('cus_address', $lead_address);
		$this->db->set('cus_pincode', $pincode);
		$this->db->set('cus_state', $state);
		$this->db->set('cus_zone', $zone);
		$this->db->set('cus_district', $city);
		$this->db->set('cus_town', $town);
		$this->db->set('cus_pro_barcode', $barcode);
		$this->db->set('cus_pro_name', $pro_name);
		$this->db->set('cus_pro_purchase', $purchase_date);
		$this->db->set('cus_dealer', $dealer);
		$this->db->set('cus_service_pro', $service_pro);
		$this->db->set('cus_technician', $technician);
		$this->db->set('cus_crm_id', $emp_id);
		$this->db->set('cus_status', '1');
		$this->db->set('cus_datetime', $now);

		$data = $this->db->insert('customer');

		$insertId = $this->db->insert_id();
		if($data)
		{
			return $insertId;
		}
		else {
			return false;
		}
	}

	public function add_customer_convert($t_consignee, $t_consignee_mobile, $t_address , $t_state, $t_pincode, $trans_id, $remark)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('cus_name', $t_consignee);
		$this->db->set('cus_phone', $t_consignee_mobile);
		$this->db->set('cus_address', $t_address);
		$this->db->set('cus_pincode', $t_pincode);
		$this->db->set('cus_state', $t_state);
		$this->db->set('cus_status', '1');
		$this->db->set('cus_datetime', $now);
		$this->db->set('cus_convert', '1');
		$this->db->set('cus_trans_id', $trans_id);
		$this->db->set('cus_sales_remark', $remark);

		$data = $this->db->insert('customer');

		$insertId = $this->db->insert_id();
		if($data)
		{
			return $insertId;
		}
		else {
			return false;
		}
	}

	public function add_customer_convert_lead($t_consignee, $t_consignee_mobile, $t_address , $t_state, $t_pincode, $trans_id, $remark, $lead_id)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');

		$emp_id = $this->session->userdata('emp_id');

		$this->db->set('cus_name', $t_consignee);
		$this->db->set('cus_phone', $t_consignee_mobile);
		$this->db->set('cus_address', $t_address);
		$this->db->set('cus_pincode', $t_pincode);
		$this->db->set('cus_state', $t_state);
		$this->db->set('cus_status', '1');
		$this->db->set('cus_datetime', $now);
		$this->db->set('cus_convert', '1');
		$this->db->set('cus_lead_id', $lead_id);
		$this->db->set('cus_trans_id', $trans_id);
		$this->db->set('cus_crm_id', $emp_id);
		$this->db->set('cus_sales_remark', $remark);

		$data = $this->db->insert('customer');

		$insertId = $this->db->insert_id();
		if($data)
		{
			return $insertId;
		}
		else {
			return false;
		}
	}

	public function lead_customer_status_update($t_lead_id)
	{
		$this->db->set('lead_is_cus', '1');

		$data = $this->db->where('lead_id', $t_lead_id)->update('leads');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function update_customer($own_name, $own_email, $own_phone , $dob , $ani, $lead_address, $pincode, $state, $zone, $city, $town, $barcode,$pro_name, $purchase_date, $dealer, $cus_id)
	{
		
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('cus_name', $own_name);
		$this->db->set('cus_email', $own_email);
		$this->db->set('cus_phone', $own_phone);
		$this->db->set('cus_dob', $dob);
		$this->db->set('cus_ani', $ani);
		$this->db->set('cus_address', $lead_address);
		$this->db->set('cus_pincode', $pincode);
		$this->db->set('cus_state', $state);
		$this->db->set('cus_zone', $zone);
		$this->db->set('cus_district', $city);
		$this->db->set('cus_town', $town);
		$this->db->set('cus_pro_barcode', $barcode);
		$this->db->set('cus_pro_name', $pro_name);
		$this->db->set('cus_pro_purchase', $purchase_date);
		$this->db->set('cus_dealer', $dealer);
		$this->db->set('cus_status', '1');
		$this->db->set('cus_datetime', $now);

		$data = $this->db->where('cus_id', $cus_id)->update('customer');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	
	}

	public function update_customer_convert($own_name, $own_email, $own_phone , $dob , $ani, $lead_address, $pincode, $state, $zone, $city, $town, $barcode,$pro_name, $purchase_date, $dealer, $cus_id)
	{
		
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('cus_name', $own_name);
		$this->db->set('cus_email', $own_email);
		$this->db->set('cus_phone', $own_phone);
		$this->db->set('cus_dob', $dob);
		$this->db->set('cus_ani', $ani);
		$this->db->set('cus_address', $lead_address);
		$this->db->set('cus_pincode', $pincode);
		$this->db->set('cus_state', $state);
		$this->db->set('cus_zone', $zone);
		$this->db->set('cus_district', $city);
		$this->db->set('cus_town', $town);
		$this->db->set('cus_pro_barcode', $barcode);
		$this->db->set('cus_pro_name', $pro_name);
		$this->db->set('cus_pro_purchase', $purchase_date);
		$this->db->set('cus_dealer', $dealer);
		$this->db->set('cus_status', '1');
		$this->db->set('cus_datetime', $now);
		$this->db->set('cus_convert', '0');

		$data = $this->db->where('cus_id', $cus_id)->update('customer');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	
	}


	public function update_customer_barcode($cus_id, $barcode, $pro_name)
	{
		
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		
		$this->db->set('cus_pro_barcode', $barcode);
		$this->db->set('cus_pro_name', $pro_name);

		$data = $this->db->where('cus_id', $cus_id)->update('customer');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	
	}

	public function view_customer_transport($trans_id)
	{
		$data = $this->db->select('*')
				 ->from('customer')
				 ->join('transport', 'transport.trans_id = customer.cus_trans_id', 'left')
				 ->where('cus_trans_id', $trans_id)
				 ->get();
		return $data->row();
		
	}

	public function view_transport_customer($cus_id)
	{
		$data = $this->db->select('*')
				 ->from('customer')
				 ->join('transport', 'transport.trans_id = customer.cus_trans_id', 'left')
				 ->where('cus_id', $cus_id)
				 ->get();
		return $data->row();
		
	}


	public function check_cus_is_registered($barcode,$phone)
	{
		$data = $this->db->select('* ')
				 ->from('customer')
				 ->where('cus_pro_barcode', $barcode)
				 ->or_where('cus_phone', $phone)
				 ->get();
		if ($data->num_rows()) {
				return $data->num_rows();
			}	
			else
			{
				return false;
			}
	}

	
	public function all_logs()
	{
		$data = $this->db->select('*')
					->from('logdata')
					->join('emp' , 'logdata.uid = emp.emp_id', 'left')
					->get();
		return $data->result();
	}

	public function view_leads($emp_id)
	{
		$data = $this->db->select('* ')
				 ->from('leads')
				 //->where('lead_emp_id', $emp_id)
				 ->group_start()
				 	 ->where('lead_emp_id', $emp_id)
		             ->where('lead_excel', '1')
		             ->where('lead_cre_accept', '1')
		         ->group_end()
		         ->or_group_start()
		         	 ->where('lead_emp_id', $emp_id)
		             ->where('lead_excel', '0')
		             ->where('lead_cre_accept', '0')
		         ->group_end()
				 ->join('product' , 'product.pro_id = leads.lead_pro_name', 'left')
				 ->join('state' , 'state.state_id = leads.lead_state', 'left')
				 ->join('city' , 'city.city_id = leads.lead_city', 'left')
				 ->join('town' , 'town.town_id = leads.lead_town', 'left')
				 ->order_by('lead_id', 'DESC')
				 ->get();

		return $data->result();
	}

	public function view_leads_all_data()
	{
		$data = $this->db->select('* ')
				 ->from('leads')
				 ->join('product' , 'product.pro_id = leads.lead_pro_name', 'left')
				 ->join('state' , 'state.state_id = leads.lead_state', 'left')
				 ->join('city' , 'city.city_id = leads.lead_city', 'left')
				 ->join('town' , 'town.town_id = leads.lead_town', 'left')
				 ->order_by('lead_id', 'DESC')
				 ->get();

		return $data->result();
	}

	public function view_leads_demo_requested($emp_id)
	{
		$data = $this->db->select('* ')
				 ->from('leads')
				 ->where('lead_emp_id', $emp_id)
				 ->join('product' , 'product.pro_id = leads.lead_pro_name', 'left')
				 ->join('state' , 'state.state_id = leads.lead_state', 'left')
				 ->join('city' , 'city.city_id = leads.lead_city', 'left')
				 ->join('town' , 'town.town_id = leads.lead_town', 'left')
				 ->order_by('lead_id', 'DESC')
				 ->where('lead_send_assign', '1')
				 ->where('lead_demo_done', '0')
				 ->get();

		return $data->result();
	}

	public function view_leads_demo_complete($emp_id)
	{
		$data = $this->db->select('* ')
				 ->from('leads')
				 ->where('lead_emp_id', $emp_id)
				 ->join('product' , 'product.pro_id = leads.lead_pro_name', 'left')
				 ->join('state' , 'state.state_id = leads.lead_state', 'left')
				 ->join('city' , 'city.city_id = leads.lead_city', 'left')
				 ->join('town' , 'town.town_id = leads.lead_town', 'left')
				 ->order_by('lead_id', 'DESC')
				 ->where('lead_send_assign', '1')
				 ->where('lead_demo_done', '1')
				 ->get();

		return $data->result();
	}

	public function view_leads_all()
	{
		
		$data = $this->db->select('* ')
				 ->from('leads')
				 //->where('lead_is_cus', '0')	
				 ->join('lead_source', 'lead_source.ls_id = leads.lead_source', 'left')
				 ->join('state' , 'state.state_id = leads.lead_state', 'left')
				 ->join('city' , 'city.city_id = leads.lead_city', 'left')
				 ->join('town' , 'town.town_id = leads.lead_town', 'left')
				 ->order_by('lead_id', 'DESC')
				 ->get();

		return $data->result();
	}

	public function view_leads_all_by_lead_source()
	{
		
		$data = $this->db->select('* ')
				 ->from('leads')
				 //->where('lead_is_cus', '0')	
				 ->join('lead_source', 'lead_source.ls_id = leads.lead_source', 'left')
				 ->join('state' , 'state.state_id = leads.lead_state', 'left')
				 ->join('city' , 'city.city_id = leads.lead_city', 'left')
				 ->join('town' , 'town.town_id = leads.lead_town', 'left')
				 ->order_by('lead_id', 'DESC')
				 ->group_by('lead_source')
				 ->get();

		return $data->result();
	}

	/**
	 * Temporary fast path for Assign > Leads Dashboard when "All" employees is
	 * selected. One grouped query replaces the old per-source/per-lead queries.
	 */
	public function assign_dashboard_all_sources($sdate, $edate)
	{
		$sql = "SELECT
			COALESCE(NULLIF(l.lead_source, ''), 'EMP Leads') AS lead_source,
			COUNT(*) AS grand_total,
			SUM(l.lead_cre_accept = '0' AND l.lead_excel = '1') AS not_accepted,
			SUM(l.lead_send_assign = '1' AND l.lead_demo_done = '1') AS demo_visited,
			SUM(l.lead_send_assign = '1' AND l.lead_demo_done = '0') AS demo_pending,
			SUM(l.lead_closed = '1') AS closed,
			SUM(l.lead_closed = '0' AND (l.lead_sale_done = '1' OR l.lead_convert_customer = '1')) AS sale_done,
			SUM(l.lead_closed = '0' AND l.lead_sale_done = '0' AND COALESCE(a.action_count, 0) = 1) AS follow_up_1,
			SUM(l.lead_closed = '0' AND l.lead_sale_done = '0' AND COALESCE(a.action_count, 0) = 2) AS follow_up_2,
			SUM(l.lead_closed = '0' AND l.lead_sale_done = '0' AND COALESCE(a.action_count, 0) = 3) AS follow_up_3,
			SUM(l.lead_closed = '0' AND l.lead_sale_done = '0' AND COALESCE(a.action_count, 0) = 4) AS follow_up_4,
			SUM(l.lead_closed = '0' AND l.lead_sale_done = '0' AND COALESCE(a.action_count, 0) = 5) AS follow_up_5,
			SUM(l.lead_closed = '0' AND l.lead_sale_done = '0' AND COALESCE(a.action_count, 0) = 6) AS follow_up_6,
			SUM(l.lead_closed = '0' AND l.lead_sale_done = '0' AND COALESCE(a.action_count, 0) >= 7) AS follow_up_more_than_6,
			SUM(l.lead_closed = '0' AND l.lead_sale_done = '0' AND COALESCE(a.action_count, 0) = 0) AS no_follow_up
		FROM leads AS l
		LEFT JOIN (
			SELECT action_lead_id, COUNT(*) AS action_count
			FROM lead_action
			GROUP BY action_lead_id
		) AS a ON a.action_lead_id = l.lead_id
		WHERE l.lead_date >= ?
		  AND l.lead_date < DATE_ADD(?, INTERVAL 1 DAY)
		GROUP BY COALESCE(NULLIF(l.lead_source, ''), 'EMP Leads')
		ORDER BY grand_total DESC, lead_source ASC";

		return $this->db->query($sql, array($sdate, $edate))->result();
	}

	public function total_leads_by_source_and_emp_result($emp_id, $lead_source, $sdate, $edate)
	{
		$data = $this->db->select('lead_id')
				 ->from('leads')
				 ->where('lead_source', $lead_source)
    			 ->where('lead_emp_id', $emp_id)
    			 ->where('lead_date >=', $sdate)
				 ->where('lead_date <=', $edate)	
				 ->get();

		return $data->result();
	}

	

	public function total_leads_by_source_and_emp_result_all( $lead_source, $sdate, $edate)
	{
		$data = $this->db->select('lead_id')
				 ->from('leads')
				 ->where('lead_source', $lead_source)
    			 ->where('lead_date >=', $sdate)
				 ->where('lead_date <=', $edate)	
				 ->get();

		return $data->result();
	}

	

	public function total_leads_by_source_and_emp($emp_id, $lead_source, $sdate, $edate)
	{
		$data = $this->db->select('* ')
				 ->from('leads')
				 ->where('lead_source', $lead_source)
    			 ->where('lead_emp_id', $emp_id)
    			 ->where('lead_date >=', $sdate)
				 ->where('lead_date <=', $edate)
				 ->get();

		/*print_r($emp_id);
		print_r($data->result());
		exit;*/
		return $data->num_rows();
	}

	public function total_leads_by_source_and_emp_not_acc($emp_id, $lead_source, $sdate, $edate)
	{
		$data = $this->db->select('* ')
				 ->from('leads')
				 ->where('lead_source', $lead_source)
				 ->where('lead_emp_id', $emp_id)
    			 ->where('lead_date >=', $sdate)
				 ->where('lead_date <=', $edate)
				  ->where('lead_cre_accept', '0')
				 ->where('lead_excel', '1')
				 ->get();

		return $data->num_rows();
	}



	public function total_leads_by_source_and_emp_all( $lead_source, $sdate, $edate)
	{
		$data = $this->db->select('* ')
				 ->from('leads')
				 ->where('lead_source', $lead_source)
    			 ->where('lead_date >=', $sdate)
				 ->where('lead_date <=', $edate)
				 ->get();

		return $data->num_rows();
	}

	public function total_leads_by_source_and_emp_all_not_acc( $lead_source, $sdate, $edate)
	{
		$data = $this->db->select('* ')
				 ->from('leads')
				 ->where('lead_source', $lead_source)
    			 ->where('lead_date >=', $sdate)
				 ->where('lead_date <=', $edate)
				  ->where('lead_cre_accept', '0')
				 ->where('lead_excel', '1')
				 ->get();

		return $data->num_rows();
	}

	public function demo_done_leads_by_source_and_emp($emp_id, $lead_source, $sdate, $edate)
	{
		$data = $this->db->select('*')
				 ->from('lead_action')
				 ->join('leads', 'lead_action.action_lead_id = leads.lead_id', 'left')
				 ->where('action_type', 'Assign For Demo')
				 ->where('lead_source', $lead_source)
    			 ->where('lead_emp_id', $emp_id)
    			 ->where('lead_demo_done', '1')
    			 ->where('lead_date >=', $sdate)
				 ->where('lead_date <=', $edate)
				 ->get();

		return $data->num_rows();
	}

	public function demo_pending_leads_by_source_and_emp($emp_id, $lead_source, $sdate, $edate)
	{
		$data = $this->db->select('*')
				 ->from('lead_action')
				 ->join('leads', 'lead_action.action_lead_id = leads.lead_id', 'left')
				 ->where('action_type', 'Assign For Demo')
				 ->where('lead_source', $lead_source)
    			 ->where('lead_emp_id', $emp_id)
    			 ->where('lead_demo_done', '0')
    			 ->where('lead_date >=', $sdate)
				 ->where('lead_date <=', $edate)
				 ->get();

		return $data->num_rows();
	}

	public function demo_done_leads_by_source_all( $lead_source, $sdate, $edate)
	{
		$data = $this->db->select('*')
				 ->from('lead_action')
				 ->join('leads', 'lead_action.action_lead_id = leads.lead_id', 'left')
				 ->where('action_type', 'Assign For Demo')
				 ->where('lead_source', $lead_source)
				 ->where('lead_closed', '0')
				 ->where('lead_sale_done', '0')
    			 ->where('lead_demo_done', '1')
    			 ->where('lead_date >=', $sdate)
				 ->where('lead_date <=', $edate) 
				 ->group_by('lead_id')
				 ->get();

		return $data->num_rows();
	}

	public function demo_pending_leads_by_source_all( $lead_source, $sdate, $edate)
	{
		$data = $this->db->select('*')
				 ->from('lead_action')
				 ->join('leads', 'lead_action.action_lead_id = leads.lead_id', 'left')
				 ->where('action_type', 'Assign For Demo')
				 ->where('lead_source', $lead_source)
    			 ->where('lead_demo_done', '0')
    			 ->where('lead_closed', '0')
				 ->where('lead_sale_done', '0')
    			 ->where('lead_date >=', $sdate)
				 ->where('lead_date <=', $edate)
				 ->group_by('lead_id')
				 ->get();

		return $data->num_rows();
	}

	public function closed_leads_by_source_and_emp($emp_id, $lead_source, $sdate, $edate)
	{
		$data = $this->db->select('* ')
				 ->from('leads')
				 ->where('lead_source', $lead_source)
    			 ->where('lead_emp_id', $emp_id)
    			 ->where('lead_closed', '1')
    			 ->where('lead_date >=', $sdate)
				 ->where('lead_date <=', $edate)
				 ->get();

		return $data->num_rows();
	}


	public function closed_leads_by_source_and_emp_all( $lead_source, $sdate, $edate)
	{
		$data = $this->db->select('* ')
				 ->from('leads')
				 ->where('lead_source', $lead_source)
    			 ->where('lead_closed', '1')
    			 ->where('lead_sale_done', '0')
    			 ->where('lead_date >=', $sdate)
				 ->where('lead_date <=', $edate)
				 ->get();

		return $data->num_rows();
	}

	public function closed_leads_by_source_and_emp_and_close_reason($emp_id, $close_reason , $lead_source, $sdate, $edate)
	{
		$data = $this->db->select('* ')
				 ->from('leads')
				 ->where('lead_source', $lead_source)
				 ->where('lead_close_remark', $close_reason)
    			 ->where('lead_emp_id', $emp_id)
    			 ->where('lead_closed', '1')
    			 ->where('lead_date >=', $sdate)
				 ->where('lead_date <=', $edate)
				 ->get();

		return $data->num_rows();
	}

	public function closed_leads_by_source_and_emp_and_close_reason_all( $close_reason , $lead_source, $sdate, $edate)
	{
		$data = $this->db->select('* ')
				 ->from('leads')
				 ->where('lead_source', $lead_source)
				 ->where('lead_close_remark', $close_reason)
    			 ->where('lead_closed', '1')
    			 ->where('lead_date >=', $sdate)
				 ->where('lead_date <=', $edate)
				 ->get();

		return $data->num_rows();
	}

	public function closed_leads_by_source_emp($emp_id, $close_reason, $sdate, $edate)
	{
		$data = $this->db->select('* ')
				 ->from('leads')
				 ->where('lead_close_remark', $close_reason)
				 ->where('lead_emp_id', $emp_id)
    			 ->where('lead_closed', '1')
    			 ->where('lead_date >=', $sdate)
				 ->where('lead_date <=', $edate)
				 ->get();

		return $data->num_rows();
	}

	public function closed_leads_by_source_emp_all( $close_reason, $sdate, $edate)
	{
		$data = $this->db->select('* ')
				 ->from('leads')
				 ->where('lead_close_remark', $close_reason)
    			 ->where('lead_closed', '1')
    			 ->where('lead_date >=', $sdate)
				 ->where('lead_date <=', $edate)
				 ->get();

		return $data->num_rows();
	}

	public function saledone_leads_by_source_and_emp($emp_id, $lead_source, $sdate, $edate)
	{
		$data = $this->db->select('* ')
				 ->from('leads')
				 ->where('lead_source', $lead_source)
    			 ->where('lead_emp_id', $emp_id)
    			 ->where('lead_sale_done', '1')
    			 ->where('lead_date >=', $sdate)
				 ->where('lead_date <=', $edate)
				 ->get();

		return $data->num_rows();
	}

	public function saledone_leads_by_source_and_emp_all( $lead_source, $sdate, $edate)
	{
		$data = $this->db->select('* ')
				 ->from('leads')
				 ->where('lead_source', $lead_source)
    			 ->where('lead_sale_done', '1')
    			 ->where('lead_closed', '0')
    			 ->where('lead_date >=', $sdate)
				 ->where('lead_date <=', $edate)
				 ->get();

		return $data->num_rows();
	}

	public function open_leads_by_source_and_emp_all( $lead_source, $sdate, $edate)
	{
		$data = $this->db->select('* ')
				 ->from('leads')
				 ->where('lead_source', $lead_source)
    			 ->where('lead_sale_done', '0')
    			  ->where('lead_closed', '0')
    			 ->where('lead_date >=', $sdate)
				 ->where('lead_date <=', $edate)
				 ->get();

		return $data->num_rows();
	}

	public function open_leads_by_source_and_emp( $lead_source, $sdate, $edate)
	{
		$data = $this->db->select('* ')
				 ->from('leads')
				 ->where('lead_source', $lead_source)
    			 ->where('lead_sale_done', '0')
    			 ->where('lead_emp_id', $emp_id)
    			  ->where('lead_closed', '0')
    			 ->where('lead_date >=', $sdate)
				 ->where('lead_date <=', $edate)
				 ->get();

		return $data->num_rows();
	}

	public function follow_1_leads_by_source_and_emp($lead_id, $emp_id, $lead_source)
	{
		$count = $this->db
	    ->from('leads l')
	    ->join('lead_action la', 'la.action_lead_id = l.lead_id', 'left')
	    ->where('la.action_lead_id IS NULL', null, false)
	    ->where('l.lead_closed', 0)
	    ->where('l.lead_sale_done', 0)
	    ->where('l.lead_source', $lead_source)
	    ->count_all_results();

		return $count;		
	}


	public function follow_1_leads_by_source_and_emp_all($lead_id, $lead_source)
	{
		$data = $this->db->select('lead_id, lead_adname, action_id')
				 ->from('lead_action')
				 ->join('leads', 'lead_action.action_lead_id = leads.lead_id', 'left')
				 ->where('lead_closed', '0')
				 ->where('lead_sale_done', '0')
				 ->where('lead_source', $lead_source)
    			 ->where('action_lead_id', $lead_id)
				 ->get();
		if ($data->num_rows() == 1) {
		    return $data->num_rows();// single record
		}

		return false;		
	}

	public function follow_2_leads_by_source_and_emp($lead_id, $emp_id, $lead_source)
	{
		$data = $this->db->select('lead_id, lead_adname, action_id')
				 ->from('lead_action')
				 ->join('leads', 'lead_action.action_lead_id = leads.lead_id', 'left')
				 ->where('lead_closed', '0')
				 ->where('lead_sale_done', '0')
				 ->where('lead_source', $lead_source)
    			 ->where('lead_emp_id', $emp_id)
    			 ->where('action_lead_id', $lead_id)
				 ->get();

		/*echo'<pre>';
		print_r($data->result());*/
		if ($data->num_rows() == 2) {
		    return $data->num_rows();// single record
		}

		return false;		
	}

	public function follow_2_leads_by_source_and_emp_all($lead_id, $lead_source)
	{
		$data = $this->db->select('lead_id, lead_adname, action_id')
				 ->from('lead_action')
				 ->join('leads', 'lead_action.action_lead_id = leads.lead_id', 'left')
				 ->where('lead_closed', '0')
				 ->where('lead_sale_done', '0')
				 ->where('lead_source', $lead_source)
    			 ->where('action_lead_id', $lead_id)
				 ->get();

		if ($data->num_rows() == 2) {
		    return $data->num_rows();// single record
		}

		return false;		
	}

	public function follow_3_leads_by_source_and_emp($lead_id, $emp_id, $lead_source)
	{
		$data = $this->db->select('lead_id, lead_adname, action_id')
				 ->from('lead_action')
				 ->join('leads', 'lead_action.action_lead_id = leads.lead_id', 'left')
				 ->where('lead_closed', '0')
				 ->where('lead_sale_done', '0')
				 ->where('lead_source', $lead_source)
    			 ->where('lead_emp_id', $emp_id)
    			 ->where('action_lead_id', $lead_id)
				 ->get();

		if ($data->num_rows() == 3) {
		    return $data->num_rows();// single record
		}

		return false;		
	}

	public function follow_3_leads_by_source_and_emp_all($lead_id, $lead_source)
	{
		$data = $this->db->select('lead_id, lead_adname, action_id')
				 ->from('lead_action')
				 ->join('leads', 'lead_action.action_lead_id = leads.lead_id', 'left')
				 ->where('lead_closed', '0')
				 ->where('lead_sale_done', '0')
				 ->where('lead_source', $lead_source)
    			 ->where('action_lead_id', $lead_id)
				 ->get();

		if ($data->num_rows() == 3) {
		    return $data->num_rows();// single record
		}

		return false;		
	}

	public function follow_4_leads_by_source_and_emp($lead_id, $emp_id, $lead_source)
	{
		$data = $this->db->select('lead_id, lead_adname, action_id')
				 ->from('lead_action')
				 ->join('leads', 'lead_action.action_lead_id = leads.lead_id', 'left')
				 ->where('lead_closed', '0')
				 ->where('lead_sale_done', '0')
				 ->where('lead_source', $lead_source)
    			 ->where('lead_emp_id', $emp_id)
    			 ->where('action_lead_id', $lead_id)
				 ->get();

		if ($data->num_rows() == 4) {
		    return $data->num_rows();// single record
		}

		return false;		
	}

	public function follow_4_leads_by_source_and_emp_all($lead_id, $lead_source)
	{
		$data = $this->db->select('lead_id, lead_adname, action_id')
				 ->from('lead_action')
				 ->join('leads', 'lead_action.action_lead_id = leads.lead_id', 'left')
				 ->where('lead_closed', '0')
				 ->where('lead_sale_done', '0')
				 ->where('lead_source', $lead_source)
    			 ->where('action_lead_id', $lead_id)
				 ->get();

		if ($data->num_rows() == 4) {
		    return $data->num_rows();// single record
		}

		return false;		
	}

	public function follow_5_leads_by_source_and_emp($lead_id, $emp_id, $lead_source)
	{
		$data = $this->db->select('lead_id, lead_adname, action_id')
				 ->from('lead_action')
				 ->join('leads', 'lead_action.action_lead_id = leads.lead_id', 'left')
				 ->where('lead_closed', '0')
				 ->where('lead_sale_done', '0')
				 ->where('lead_source', $lead_source)
    			 ->where('lead_emp_id', $emp_id)
    			 ->where('action_lead_id', $lead_id)
				 ->get();

		if ($data->num_rows() == 5) {
		    return $data->num_rows();// single record
		}

		return false;		
	}

	public function follow_5_leads_by_source_and_emp_all($lead_id, $lead_source)
	{
		$data = $this->db->select('lead_id, lead_adname, action_id')
				 ->from('lead_action')
				 ->join('leads', 'lead_action.action_lead_id = leads.lead_id', 'left')
				 ->where('lead_closed', '0')
				 ->where('lead_sale_done', '0')
				 ->where('lead_source', $lead_source)
    			 ->where('action_lead_id', $lead_id)
				 ->get();

		if ($data->num_rows() == 5) {
		    return $data->num_rows();// single record
		}

		return false;		
	}

	public function follow_6_leads_by_source_and_emp($lead_id, $emp_id, $lead_source)
	{
		$data = $this->db->select('lead_id, lead_adname, action_id')
				 ->from('lead_action')
				 ->join('leads', 'lead_action.action_lead_id = leads.lead_id', 'left')
				 ->where('lead_closed', '0')
				 ->where('lead_sale_done', '0')
				 ->where('lead_source', $lead_source)
    			 ->where('lead_emp_id', $emp_id)
    			 ->where('action_lead_id', $lead_id)
				 ->get();

		if ($data->num_rows() == 6) {
		    return true;// single record
		}

		return false;		
	}

	public function follow_6_leads_by_source_and_emp_all($lead_id, $lead_source)
	{
		$data = $this->db->select('lead_id, lead_adname, action_id')
				 ->from('lead_action')
				 ->join('leads', 'lead_action.action_lead_id = leads.lead_id', 'left')
				 ->where('lead_closed', '0')
				 ->where('lead_sale_done', '0')
				 ->where('lead_source', $lead_source)
    			 ->where('action_lead_id', $lead_id)
				 ->get();

		if ($data->num_rows() == 6) {
		    return true;// single record
		}

		return false;		
	}

	public function follow_morethen_6_leads_by_source_and_emp($lead_id, $emp_id, $lead_source)
	{
		$data = $this->db->select('lead_id, lead_adname, action_id')
				 ->from('lead_action')
				 ->join('leads', 'lead_action.action_lead_id = leads.lead_id', 'left')
				 ->where('lead_closed', '0')
				 ->where('lead_sale_done', '0')
				 ->where('lead_source', $lead_source)
    			 ->where('lead_emp_id', $emp_id)
    			 ->where('action_lead_id', $lead_id)
				 ->get();

		if ($data->num_rows() >= 7) {
		    return true;// single record
		}

		return false;		
	}

	public function follow_morethen_6_leads_by_source_and_emp_all($lead_id, $lead_source)
	{
		$data = $this->db->select('lead_id, lead_adname, action_id')
				 ->from('lead_action')
				 ->join('leads', 'lead_action.action_lead_id = leads.lead_id', 'left')
				 ->where('lead_closed', '0')
				 ->where('lead_sale_done', '0')
				 ->where('lead_source', $lead_source)
    			 ->where('action_lead_id', $lead_id)
				 ->get();

		if ($data->num_rows() >= 7) {
		    return true;// single record
		}

		return false;		
	}

	public function state_sales_dashboard_rows($state_id, $sdate, $edate)
	{
		$this->db->select("
			leads.lead_id,
			leads.lead_source,
			leads.lead_cre_accept,
			leads.lead_excel,
			leads.lead_demo_done,
			leads.lead_closed,
			leads.lead_sale_done,
			state.state_name,
			CASE
				WHEN leads.lead_source IS NULL OR leads.lead_source = '' OR leads.lead_source = '0' THEN 'Not Specified'
				WHEN lead_source.ls_name IS NULL AND leads.lead_source REGEXP '^[0-9]+$' THEN CONCAT('Unknown Source (#', leads.lead_source, ')')
				WHEN lead_source.ls_name IS NULL THEN leads.lead_source
				ELSE lead_source.ls_name
			END AS source_name,
			COUNT(lead_action.action_id) AS followup_count
		", false);
		$this->db->from('leads');
		$this->db->join('lead_source', 'lead_source.ls_id = leads.lead_source', 'left');
		$this->db->join('state', 'state.state_id = leads.lead_state', 'left');
		$this->db->join('lead_action', 'lead_action.action_lead_id = leads.lead_id', 'left');
		$this->db->where('leads.lead_date >=', $sdate);
		$this->db->where('leads.lead_date <=', $edate);
		if ($state_id && $state_id != 'all') {
			if (strpos($state_id, 'name:') === 0) {
				$this->db->where('state.state_name', substr($state_id, 5));
			} else {
				$this->db->where('leads.lead_state', $state_id);
			}
		}
		$this->db->group_by('leads.lead_id');
		$this->db->order_by('source_name', 'ASC');
		$leads = $this->db->get()->result();

		$rows = array();
		$lead_sources = $this->db->select('ls_name')
			->from('lead_source')
			->order_by('ls_name', 'ASC')
			->get()
			->result();

		foreach ($lead_sources as $source) {
			$display_name = $source->ls_name ? trim($source->ls_name) : 'Not Specified';
			$key = $this->normalize_state_sales_source_key($display_name);
			$rows[$key] = (object) array(
				'lead_source' => $display_name,
				'total_leads' => 0,
				'not_accepted' => 0,
				'demo_visited' => 0,
				'demo_pending' => 0,
				'closed' => 0,
				'sale_done' => 0,
				'follow_up_1' => 0,
				'follow_up_2' => 0,
				'follow_up_3' => 0,
				'follow_up_4' => 0,
				'follow_up_5' => 0,
				'follow_up_6' => 0,
				'follow_up_more_than_6' => 0,
				'no_follow_up' => 0,
			);
		}

		foreach ($leads as $lead) {
			$display_name = $lead->source_name ? trim($lead->source_name) : 'Not Specified';
			$key = $this->normalize_state_sales_source_key($display_name);
			if (!isset($rows[$key])) {
				$rows[$key] = (object) array(
					'lead_source' => $display_name,
					'total_leads' => 0,
					'not_accepted' => 0,
					'demo_visited' => 0,
					'demo_pending' => 0,
					'closed' => 0,
					'sale_done' => 0,
					'follow_up_1' => 0,
					'follow_up_2' => 0,
					'follow_up_3' => 0,
					'follow_up_4' => 0,
					'follow_up_5' => 0,
					'follow_up_6' => 0,
					'follow_up_more_than_6' => 0,
					'no_follow_up' => 0,
				);
			}

			$followup_count = (int) $lead->followup_count;
			$rows[$key]->total_leads++;
			if ((string) $lead->lead_cre_accept === '0' && (string) $lead->lead_excel === '1') {
				$rows[$key]->not_accepted++;
			}
			if ((string) $lead->lead_demo_done === '1') {
				$rows[$key]->demo_visited++;
			}
			if ((string) $lead->lead_demo_done === '0' && (string) $lead->lead_closed === '0' && (string) $lead->lead_sale_done === '0') {
				$rows[$key]->demo_pending++;
			}
			if ((string) $lead->lead_closed === '1' && (string) $lead->lead_sale_done === '0') {
				$rows[$key]->closed++;
			}
			if ((string) $lead->lead_sale_done === '1') {
				$rows[$key]->sale_done++;
			}

			if ($followup_count === 0 && (string) $lead->lead_closed === '0' && (string) $lead->lead_sale_done === '0') {
				$rows[$key]->no_follow_up++;
			} elseif ($followup_count === 1) {
				$rows[$key]->follow_up_1++;
			} elseif ($followup_count === 2) {
				$rows[$key]->follow_up_2++;
			} elseif ($followup_count === 3) {
				$rows[$key]->follow_up_3++;
			} elseif ($followup_count === 4) {
				$rows[$key]->follow_up_4++;
			} elseif ($followup_count === 5) {
				$rows[$key]->follow_up_5++;
			} elseif ($followup_count === 6) {
				$rows[$key]->follow_up_6++;
			} elseif ($followup_count > 6) {
				$rows[$key]->follow_up_more_than_6++;
			}
		}

		$rows = array_filter($rows, function ($row) {
			return (int) $row->total_leads > 0;
		});

		return array_values($rows);
	}

	public function state_sales_dashboard_state_rows($sdate, $edate)
	{
		$leads = $this->state_sales_dashboard_leads(null, $sdate, $edate);
		$rows = array();

		foreach ($leads as $lead) {
			$display_name = $lead->state_name ? trim($lead->state_name) : 'Not Specified';
			$key = strtolower(preg_replace('/\s+/', ' ', $display_name));
			if (!isset($rows[$key])) {
				$rows[$key] = $this->empty_state_sales_dashboard_row($display_name);
			}

			$this->add_lead_to_state_sales_dashboard_row($rows[$key], $lead);
		}

		$rows = array_filter($rows, function ($row) {
			return (int) $row->total_leads > 0;
		});

		usort($rows, function ($a, $b) {
			return strcasecmp($a->lead_source, $b->lead_source);
		});

		return array_values($rows);
	}

	private function state_sales_dashboard_leads($state_id, $sdate, $edate)
	{
		$this->db->select("
			leads.lead_id,
			leads.lead_source,
			leads.lead_cre_accept,
			leads.lead_excel,
			leads.lead_demo_done,
			leads.lead_closed,
			leads.lead_sale_done,
			state.state_name,
			CASE
				WHEN leads.lead_source IS NULL OR leads.lead_source = '' OR leads.lead_source = '0' THEN 'Not Specified'
				WHEN lead_source.ls_name IS NULL AND leads.lead_source REGEXP '^[0-9]+$' THEN CONCAT('Unknown Source (#', leads.lead_source, ')')
				WHEN lead_source.ls_name IS NULL THEN leads.lead_source
				ELSE lead_source.ls_name
			END AS source_name,
			COUNT(lead_action.action_id) AS followup_count
		", false);
		$this->db->from('leads');
		$this->db->join('lead_source', 'lead_source.ls_id = leads.lead_source', 'left');
		$this->db->join('state', 'state.state_id = leads.lead_state', 'left');
		$this->db->join('lead_action', 'lead_action.action_lead_id = leads.lead_id', 'left');
		$this->db->where('leads.lead_date >=', $sdate);
		$this->db->where('leads.lead_date <=', $edate);
		if ($state_id && $state_id != 'all') {
			if (strpos($state_id, 'name:') === 0) {
				$this->db->where('state.state_name', substr($state_id, 5));
			} else {
				$this->db->where('leads.lead_state', $state_id);
			}
		}
		$this->db->group_by('leads.lead_id');
		$this->db->order_by('source_name', 'ASC');

		return $this->db->get()->result();
	}

	private function empty_state_sales_dashboard_row($label)
	{
		return (object) array(
			'lead_source' => $label,
			'total_leads' => 0,
			'not_accepted' => 0,
			'demo_visited' => 0,
			'demo_pending' => 0,
			'closed' => 0,
			'sale_done' => 0,
			'follow_up_1' => 0,
			'follow_up_2' => 0,
			'follow_up_3' => 0,
			'follow_up_4' => 0,
			'follow_up_5' => 0,
			'follow_up_6' => 0,
			'follow_up_more_than_6' => 0,
			'no_follow_up' => 0,
		);
	}

	private function add_lead_to_state_sales_dashboard_row($row, $lead)
	{
		$followup_count = (int) $lead->followup_count;
		$row->total_leads++;
		if ((string) $lead->lead_cre_accept === '0' && (string) $lead->lead_excel === '1') {
			$row->not_accepted++;
		}
		if ((string) $lead->lead_demo_done === '1') {
			$row->demo_visited++;
		}
		if ((string) $lead->lead_demo_done === '0' && (string) $lead->lead_closed === '0' && (string) $lead->lead_sale_done === '0') {
			$row->demo_pending++;
		}
		if ((string) $lead->lead_closed === '1' && (string) $lead->lead_sale_done === '0') {
			$row->closed++;
		}
		if ((string) $lead->lead_sale_done === '1') {
			$row->sale_done++;
		}

		if ($followup_count === 0 && (string) $lead->lead_closed === '0' && (string) $lead->lead_sale_done === '0') {
			$row->no_follow_up++;
		} elseif ($followup_count === 1) {
			$row->follow_up_1++;
		} elseif ($followup_count === 2) {
			$row->follow_up_2++;
		} elseif ($followup_count === 3) {
			$row->follow_up_3++;
		} elseif ($followup_count === 4) {
			$row->follow_up_4++;
		} elseif ($followup_count === 5) {
			$row->follow_up_5++;
		} elseif ($followup_count === 6) {
			$row->follow_up_6++;
		} elseif ($followup_count > 6) {
			$row->follow_up_more_than_6++;
		}
	}

	private function normalize_state_sales_source_key($source_name)
	{
		$source_name = trim((string) $source_name);
		if ($source_name === '') {
			return 'not specified';
		}

		return strtolower(preg_replace('/\s+/', ' ', $source_name));
	}

	public function state_sales_dashboard_summary($rows)
	{
		$summary = array(
			'total_leads' => 0,
			'not_accepted' => 0,
			'demo_visited' => 0,
			'demo_pending' => 0,
			'closed' => 0,
			'sale_done' => 0,
			'no_follow_up' => 0,
		);

		foreach ($rows as $row) {
			foreach ($summary as $key => $value) {
				$summary[$key] += isset($row->$key) ? (int) $row->$key : 0;
			}
		}

		return $summary;
	}

	public function total_demo_done_by_demoprovider_by_state_and_demo_status_of_single_cre($demo_provider, $state_name, $emp_id, $sdate, $edate, $status)
	{	
		//print_r($demo_provider);
		$this->db->select('action_id, action_type, action_creator, action_receiver, lead_emp_id, lead_date, lead_state')
         ->from('lead_action')
         ->join('leads', 'lead_action.action_lead_id = leads.lead_id', 'left')
         ->where('action_receiver', $demo_provider)
         ->where('lead_emp_id', $emp_id)
         ->where('lead_state', $state_name)
         ->where('lead_date >=', $sdate)
         ->where('lead_date <=', $edate)
         ->where('action_type', 'Assign For Demo');

			if ($status == '1') {
			    $this->db->where('action_status', '1');
			} else {
			    $this->db->where('action_status', '0');
			}

			$data = $this->db->get();

			return $data->num_rows();
		
	}

	public function total_demo_done_by_demoprovider_by_state_of_single_cre($emp_id, $state_name, $telecaller, $sdate, $edate)
	{	
		
		$data = $this->db->select('action_id, action_type, action_creator, action_receiver, lead_emp_id, lead_date, lead_state')
	         ->from('lead_action')
	         ->join('leads', 'lead_action.action_lead_id = leads.lead_id', 'left')
	         ->where('action_receiver', $emp_id)
	         ->where('lead_emp_id', $telecaller)
	         ->where('lead_state', $state_name)
	         ->where('lead_date >=', $sdate)
	         ->where('lead_date <=', $edate)
	         ->where('action_type', 'Assign For Demo')
	         ->where('action_status', '1')
	         ->get();
		

		return $data->num_rows();
		
	}

	public function total_sale_done_by_demoprovider_by_state_of_single_cre($emp_id, $state_name, $telecaller, $sdate, $edate)
	{	
		
		$data = $this->db->select('action_id, action_type, action_creator, action_receiver, lead_emp_id, lead_date, lead_state')
	         ->from('lead_action')
	         ->join('leads', 'lead_action.action_lead_id = leads.lead_id', 'left')
	         ->where('action_receiver', $emp_id)
	         ->where('lead_emp_id', $telecaller)
	         ->where('lead_state', $state_name)
	         ->where('lead_date >=', $sdate)
	         ->where('lead_date <=', $edate)
	         ->where('action_type', 'Assign For Demo')
	         ->where('action_status', '1')
	         ->where('lead_sale_done', '1')
	         ->get();
		

		return $data->num_rows();
		
	}


	public function total_sale_done_by_state($state_name, $sdate, $edate)
	{	
		
		$data = $this->db->select('*')
			 ->from('leads')
	         ->where('lead_state', $state_name)
	         ->where('lead_date >=', $sdate)
	         ->where('lead_date <=', $edate)
	         ->where('lead_sale_done', '1')
	         ->get();
		

		return $data->num_rows();
		
	}

	public function view_lead_single($lead_id)
	{
		
		$data = $this->db->select('* ')
				 ->from('leads')	
				 ->join('lead_source', 'lead_source.ls_id = leads.lead_source', 'left')
				 ->join('state' , 'state.state_id = leads.lead_state', 'left')
				 ->join('city' , 'city.city_id = leads.lead_city', 'left')
				 ->join('town' , 'town.town_id = leads.lead_town', 'left')
				 ->where('lead_id', $lead_id)
				 ->get();

		return $data->row();
	}

	public function view_leads_for_demo()
	{
		
		$data = $this->db->select('* ')
				 ->from('leads')
				 ->where('lead_is_cus', '0')	
				 ->join('lead_source', 'lead_source.ls_id = leads.lead_source', 'left')
				 ->join('state' , 'state.state_id = leads.lead_state', 'left')
				 ->join('city' , 'city.city_id = leads.lead_city', 'left')
				 ->join('town' , 'town.town_id = leads.lead_town', 'left')
				 ->order_by('lead_id', 'DESC')
				 ->where('lead_send_assign', '1')
				 ->where('lead_demo_done', '0')
				 ->get();

		return $data->result();
	}

	public function view_leads_uploaded()
	{
		$data = $this->db->select('* ')
				 ->from('leads')
				 ->where('lead_excel', '1')
				 ->where('lead_emp_id', NUll)
				 ->join('product' , 'product.pro_id = leads.lead_pro_name', 'left')
				 ->join('state' , 'state.state_id = leads.lead_state', 'left')
				 ->join('city' , 'city.city_id = leads.lead_city', 'left')
				 ->join('town' , 'town.town_id = leads.lead_town', 'left')
				 ->order_by('lead_id', 'DESC')
				 ->get();

		return $data->result();
	}

	public function view_leads_emp_uploaded_not_accepted($emp_id)
	{
		$data = $this->db->select('* ')
				 ->from('leads')
				 ->where('lead_emp_id', $emp_id)
				 ->where('lead_cre_accept', '0')
				 ->where('lead_excel', '1')
				 ->join('product' , 'product.pro_id = leads.lead_pro_name', 'left')
				 ->join('state' , 'state.state_id = leads.lead_state', 'left')
				 ->join('city' , 'city.city_id = leads.lead_city', 'left')
				 ->join('town' , 'town.town_id = leads.lead_town', 'left')
				 ->order_by('lead_id', 'DESC')
				 ->get();

		return $data->result();
	}

	public function view_leads_emp_uploaded_accepted($emp_id)
	{
		$data = $this->db->select('* ')
				 ->from('leads')
				 ->where('lead_emp_id', $emp_id)
				 ->where('lead_cre_accept', '1')
				 ->where('lead_excel', '1')
				 ->join('product' , 'product.pro_id = leads.lead_pro_name', 'left')
				 ->join('state' , 'state.state_id = leads.lead_state', 'left')
				 ->join('city' , 'city.city_id = leads.lead_city', 'left')
				 ->join('town' , 'town.town_id = leads.lead_town', 'left')
				 ->order_by('lead_id', 'DESC')
				 ->get();

		return $data->result();
	}

	public function accpet_leads($lead_id)
	{
		$this->db->set('lead_cre_accept', '1');

		return $this->db->where('lead_id', $lead_id)->update('leads');
	}

	public function view_actions_for_demo()
	{
		
		$data = $this->db->select('* ')
				 ->from('lead_action')
				 ->join('leads', 'leads.lead_id = lead_action.action_lead_id', 'left')
				 ->where('lead_is_cus', '0')	
				 ->join('lead_source', 'lead_source.ls_id = leads.lead_source', 'left')
				 ->join('state' , 'state.state_id = leads.lead_state', 'left')
				 ->join('city' , 'city.city_id = leads.lead_city', 'left')
				 ->join('town' , 'town.town_id = leads.lead_town', 'left')
				 ->order_by('lead_id', 'DESC')
				 ->where('lead_send_assign', '1')
				 ->where('lead_demo_done', '0')
				 ->where('action_type', 'Assign For Demo')
				 ->where('action_receiver', NUll)
				 ->get();

		return $data->result();
	}

	public function view_actions_for_demo_count()
	{
		
		$data = $this->db->select('* ')
				 ->from('lead_action')
				 ->join('leads', 'leads.lead_id = lead_action.action_lead_id', 'left')
				 ->where('lead_is_cus', '0')	
				 ->join('lead_source', 'lead_source.ls_id = leads.lead_source', 'left')
				 ->join('state' , 'state.state_id = leads.lead_state', 'left')
				 ->join('city' , 'city.city_id = leads.lead_city', 'left')
				 ->join('town' , 'town.town_id = leads.lead_town', 'left')
				 ->order_by('lead_id', 'DESC')
				 ->where('lead_send_assign', '1')
				 ->where('lead_demo_done', '0')
				 ->where('action_type', 'Assign For Demo')
				 ->where('action_receiver', NUll)
				 ->get();

		return $data->num_rows();
	}

	public function view_actions_assigned()
	{
		
		$data = $this->db->select('* ')
				 ->from('lead_action')
				 ->join('leads', 'leads.lead_id = lead_action.action_lead_id', 'left')
				 ->where('lead_is_cus', '0')	
				 ->join('lead_source', 'lead_source.ls_id = leads.lead_source', 'left')
				 ->join('state' , 'state.state_id = leads.lead_state', 'left')
				 ->join('city' , 'city.city_id = leads.lead_city', 'left')
				 ->join('town' , 'town.town_id = leads.lead_town', 'left')
				 ->order_by('lead_id', 'DESC')
				 ->where('lead_send_assign', '1')
				 ->where('action_type', 'Assign For Demo')
				 ->where('action_receiver !=', NUll)
				 ->get();

		return $data->result();
	}

	public function view_actions_assigned_pending()
	{
		
		$data = $this->db->select('* ')
				 ->from('lead_action')
				 ->join('leads', 'leads.lead_id = lead_action.action_lead_id', 'left')
				 ->where('lead_is_cus', '0')	
				 ->join('lead_source', 'lead_source.ls_id = leads.lead_source', 'left')
				 ->join('state' , 'state.state_id = leads.lead_state', 'left')
				 ->join('city' , 'city.city_id = leads.lead_city', 'left')
				 ->join('town' , 'town.town_id = leads.lead_town', 'left')
				 ->order_by('lead_id', 'DESC')
				 ->where('lead_send_assign', '1')
				 ->where('lead_demo_done', '0')
				 ->where('action_type', 'Assign For Demo')
				 ->where('action_receiver !=', NUll)
				 ->get();

		return $data->result();
	}

	public function view_actions_assigned_pending_count()
	{
		
		$data = $this->db->select('* ')
				 ->from('lead_action')
				 ->join('leads', 'leads.lead_id = lead_action.action_lead_id', 'left')
				 ->where('lead_is_cus', '0')	
				 ->join('lead_source', 'lead_source.ls_id = leads.lead_source', 'left')
				 ->join('state' , 'state.state_id = leads.lead_state', 'left')
				 ->join('city' , 'city.city_id = leads.lead_city', 'left')
				 ->join('town' , 'town.town_id = leads.lead_town', 'left')
				 ->order_by('lead_id', 'DESC')
				 ->where('lead_send_assign', '1')
				 ->where('lead_demo_done', '0')
				 ->where('action_type', 'Assign For Demo')
				 ->where('action_receiver !=', NUll)
				 ->get();

		return $data->num_rows();
	}

	public function view_actions_assigned_complete()
	{
		
		$data = $this->db->select('* ')
				 ->from('lead_action')
				 ->join('leads', 'leads.lead_id = lead_action.action_lead_id', 'left')
				 ->where('lead_is_cus', '0')	
				 ->join('lead_source', 'lead_source.ls_id = leads.lead_source', 'left')
				 ->join('state' , 'state.state_id = leads.lead_state', 'left')
				 ->join('city' , 'city.city_id = leads.lead_city', 'left')
				 ->join('town' , 'town.town_id = leads.lead_town', 'left')
				 ->order_by('lead_id', 'DESC')
				 ->where('lead_send_assign', '1')
				 ->where('lead_demo_done', '1')
				 ->where('action_type', 'Assign For Demo')
				 ->where('action_receiver !=', NUll)
				 ->get();

		return $data->result();
	}

	public function view_actions_assigned_postponed_pending()
	{
		
		$data = $this->db->select('* ')
				 ->from('lead_action')
				 ->join('leads', 'leads.lead_id = lead_action.action_lead_id', 'left')
				 ->where('lead_is_cus', '0')	
				 ->join('lead_source', 'lead_source.ls_id = leads.lead_source', 'left')
				 ->join('state' , 'state.state_id = leads.lead_state', 'left')
				 ->join('city' , 'city.city_id = leads.lead_city', 'left')
				 ->join('town' , 'town.town_id = leads.lead_town', 'left')
				 ->order_by('lead_id', 'DESC')
				 ->where('lead_send_assign', '1')
				 ->where('lead_demo_done', '0')
				 ->where('action_postpone', '1')
				 ->where('action_type', 'Assign For Demo')
				 ->where('action_receiver !=', NUll)
				 ->get();

		return $data->result();
	}

	public function view_actions_assigned_postponed()
	{
		
		$data = $this->db->select('* ')
				 ->from('lead_action')
				 ->join('leads', 'leads.lead_id = lead_action.action_lead_id', 'left')
				 ->where('lead_is_cus', '0')	
				 ->join('lead_source', 'lead_source.ls_id = leads.lead_source', 'left')
				 ->join('state' , 'state.state_id = leads.lead_state', 'left')
				 ->join('city' , 'city.city_id = leads.lead_city', 'left')
				 ->join('town' , 'town.town_id = leads.lead_town', 'left')
				 ->order_by('lead_id', 'DESC')
				 ->where('lead_send_assign', '1')
				 ->where('action_postpone', '1')
				 ->where('action_type', 'Assign For Demo')
				 ->where('action_receiver !=', NUll)
				 ->get();

		return $data->result();
	}

	public function view_actions_assigned_postponed_count()
	{
		
		$data = $this->db->select('* ')
				 ->from('lead_action')
				 ->join('leads', 'leads.lead_id = lead_action.action_lead_id', 'left')
				 ->where('lead_is_cus', '0')	
				 ->join('lead_source', 'lead_source.ls_id = leads.lead_source', 'left')
				 ->join('state' , 'state.state_id = leads.lead_state', 'left')
				 ->join('city' , 'city.city_id = leads.lead_city', 'left')
				 ->join('town' , 'town.town_id = leads.lead_town', 'left')
				 ->order_by('lead_id', 'DESC')
				 ->where('lead_send_assign', '1')
				 ->where('action_postpone', '1')
				 ->where('action_type', 'Assign For Demo')
				 ->where('action_receiver !=', NUll)
				 ->get();

		return $data->num_rows();
	}


	public function view_actions_of_emp($emp_id)
	{
		
		$data = $this->db->select('* ')
				 ->from('lead_action')
				 ->join('leads', 'leads.lead_id = lead_action.action_lead_id', 'left')
				 ->where('lead_is_cus', '0')	
				 ->join('lead_source', 'lead_source.ls_id = leads.lead_source', 'left')
				 ->join('state' , 'state.state_id = leads.lead_state', 'left')
				 ->join('city' , 'city.city_id = leads.lead_city', 'left')
				 ->join('town' , 'town.town_id = leads.lead_town', 'left')
				 ->order_by('lead_id', 'DESC')
				 ->where('lead_send_assign', '1')
				 //->where('lead_demo_done', '1')
				 ->where('action_type', 'Assign For Demo')
				 ->where('action_receiver', $emp_id)
				 ->get();

		return $data->result();
	}

	public function view_customers()
	{
		$data = $this->db->select('* ')
				 ->from('customer')
				 ->where('cus_status', '1')		
				 ->join('city' , 'city.city_id = customer.cus_district', 'left')
				 ->join('state' , 'state.state_id = customer.cus_state', 'left')
				 ->join('town' , 'town.town_id = customer.cus_town', 'left')
				 ->join('zone' , 'zone.zone_id = customer.cus_zone', 'left')
				 ->join('dealer', 'dealer.deal_id = customer.cus_dealer', 'left')		 
				 ->order_by('cus_id', 'DESC')
				 ->get();

		return $data->result();
	}

	public function view_customers_without_convert()
	{
		$data = $this->db->select('* ')
				 ->from('customer')
				 ->where('cus_status', '1')	
				 ->where('cus_convert', '0')		
				 ->join('city' , 'city.city_id = customer.cus_district', 'left')
				 ->join('state' , 'state.state_id = customer.cus_state', 'left')
				 ->join('town' , 'town.town_id = customer.cus_town', 'left')
				 ->join('zone' , 'zone.zone_id = customer.cus_zone', 'left')
				 ->join('dealer', 'dealer.deal_id = customer.cus_dealer', 'left')		 
				 ->order_by('cus_id', 'DESC')
				 ->get();

		return $data->result();
	}

	public function view_customers_with_convert()
	{
		$data = $this->db->select('* ')
				 ->from('customer')
				 ->where('cus_status', '1')	
				 ->where('cus_convert', '1')		
				 ->join('city' , 'city.city_id = customer.cus_district', 'left')
				 ->join('state' , 'state.state_id = customer.cus_state', 'left')
				 ->join('town' , 'town.town_id = customer.cus_town', 'left')
				 ->join('zone' , 'zone.zone_id = customer.cus_zone', 'left')
				 ->join('dealer', 'dealer.deal_id = customer.cus_dealer', 'left')
				 ->join('barcode','barcode.bar_barcode = customer.cus_pro_barcode', 'left')
				 ->join('bill_items','bill_items.bi_pro_id = barcode.bar_id', 'left')
				 ->join('transport','transport.trans_id = bill_items.bi_bill_id', 'left')
				 ->join('emp', 'emp.emp_id = transport.t_source', 'left')		 
				 ->order_by('cus_id', 'DESC')
				 ->get();

		return $data->result();
	}

	public function view_customers_count()
	{
		$data = $this->db->select('* ')
				 ->from('customer')
				 ->where('cus_status', '1')		
				 ->join('city' , 'city.city_id = customer.cus_district', 'left')
				 ->join('state' , 'state.state_id = customer.cus_state', 'left')
				 ->join('town' , 'town.town_id = customer.cus_town', 'left')
				 ->join('zone' , 'zone.zone_id = customer.cus_zone', 'left')
				 ->join('dealer', 'dealer.deal_id = customer.cus_dealer', 'left')		 
				 ->order_by('cus_id', 'DESC')
				 ->get();

		return $data->num_rows();
	}

	public function view_customer_by_phone($phone)
	{
		$data = $this->db->select('* ')
				 ->from('customer')
				 ->where('cus_phone', $phone)	
				 ->get();

		return $data->num_rows();	
	}

	public function view_customer_by_lead($lead_id)
	{
		$data = $this->db->select('*')
					->from('customer')
					->where('cus_lead_id', $lead_id)
					->where('cus_convert', '1')
					->get();
		return $data->row();
	}

	/*public function four_month_service_customers()
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
        $now = date('Y-m-d');
        $fourstart = date("Y-m-d ", strtotime('+117 days', strtotime($now)));
        $fourend = date("Y-m-d ", strtotime('+123 days', strtotime($now)));
                          
		$data = $this->db->select('* ')
				 ->from('customer')
				 ->where('cus_status', '1')	
				 ->where('cus_pro_purchase >' , $fourstart)	
				 ->where('cus_pro_purchase <' , $fourend)	
				 ->join('city' , 'city.city_id = customer.cus_district', 'left')
				 ->join('state' , 'state.state_id = customer.cus_state', 'left')
				 ->join('town' , 'town.town_id = customer.cus_town', 'left')
				 ->join('zone' , 'zone.zone_id = customer.cus_zone', 'left')
				 ->join('dealer', 'dealer.deal_id = customer.cus_dealer', 'left')		 
				 ->order_by('cus_id', 'DESC')
				 ->get();

		return $data->result();
	}*/

	public function total_customers()
	{
		$data = $this->db->select('*')
						->from('customer')
						->get();
		return $data->num_rows();
	}

	public function add_lead_as_customer($lead_id)
	{
		$data = $this->db->select('*')
						->from('leads')
						->where('lead_id', $lead_id)
						->get();
		$res = $data->row();

		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('cus_name', $res->own_name);
		$this->db->set('cus_email', $res->own_email);
		$this->db->set('cus_phone', $res->own_phone);
		$this->db->set('cus_address', $res->lead_address);
		$this->db->set('cus_status', '1');
		$this->db->set('cus_datetime', $now);

		$data = $this->db->insert('customer');
		$insertId = $this->db->insert_id();
		if($data)
		{
			$this->db->where('lead_id', $lead_id)->delete('leads');
			return $insertId;
		}
		else {
			return false;
		}
	}

	public function add_customer_complaint($cus_id, $grievance, $service_provider, $source, $complaint_date, $cus_barcode)
	{
		// Getting last complaint data //////
		$last = $this->db->select('*')
						->from('cus_grievance')
						->where('cus_gri_cus_id', $cus_id)
						->order_by('cus_gri_id', 'DESC')
						->limit('1')
						->get();
		$lastdata = $last->row();
		
		if ($lastdata) {
			$lastcomdate = $lastdata->cus_gri_date;	
		} else {
			$lastcomdate = NULL;
		}

		// Last Complaint Data Ends ////// 

		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('cus_gri_cus_id', $cus_id);
		$this->db->set('cus_gri_grievance', $grievance);
		$this->db->set('cus_gri_date', $complaint_date);
		$this->db->set('cus_gri_service_pro', $service_provider);
		$this->db->set('cus_gri_source', $source);
		$this->db->set('cus_gri_status', '0');
		$this->db->set('cus_gri_cancel', '1');
		$this->db->set('cus_gri_last_date', $lastcomdate);
		$this->db->set('cus_gri_barcode', $cus_barcode);

		$data = $this->db->insert('cus_grievance');
		$insertId = $this->db->insert_id();
		if($data)
		{
			return $insertId;
		}
		else
		{
			return False;
		}
	}

	public function edit_customer_complaint($cus_gri_id, $service_provider)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('cus_gri_service_pro', $service_provider);
		$this->db->set('cus_gri_last_date', $now);

		$data = $this->db->where('cus_gri_id', $cus_gri_id)->update('cus_grievance');
		if($data)
		{
			return true;
		}
		else
		{
			return False;
		}
	}




	public function add_customer_complaint_self($cus_id, $complaint)
	{
		// Getting last complaint data //////
		$last = $this->db->select('*')
						->from('cus_grievance')
						->where('cus_gri_cus_id', $cus_id)
						->order_by('cus_gri_id', 'DESC')
						->limit('1')
						->get();
		$lastdata = $last->row();
		$lastcomdate = $lastdata->cus_gri_date;

		// Last Complaint Data Ends ////// 

		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('cus_gri_cus_id', $cus_id);
		$this->db->set('cus_gri_grievance', $complaint);
		$this->db->set('cus_gri_date', $now);
		$this->db->set('cus_gri_status', '0');
		$this->db->set('cus_gri_last_date', $lastcomdate);

		$data = $this->db->insert('cus_grievance');

		if($data)
		{
			return TRUE;
		}
		else
		{
			return False;
		}
	}



	public function view_customer_complaints()
	{
		$data = $this->db->select('* ')
				 ->from('cus_grievance')
				 ->join('customer', 'customer.cus_id = cus_grievance.cus_gri_cus_id','left')	
				 ->join('service_provider' , 'cus_grievance.cus_gri_service_pro = service_provider.sp_id', 'left')		
				 ->join('lead_source', 'cus_grievance.cus_gri_source = lead_source.ls_id', 'left')	 
				 ->get();

		return $data->result();
	}


	public function view_customer_complaints_open()
	{
		$data = $this->db->select('* ')
				 ->from('cus_grievance')
				 ->where('cus_gri_status' , '0')
				 ->join('customer', 'customer.cus_id = cus_grievance.cus_gri_cus_id','left')
				 ->join('lead_source', 'cus_grievance.cus_gri_source = lead_source.ls_id', 'left')
				 ->join('barcode', 'barcode.bar_barcode = customer.cus_pro_barcode', 'left')	
				 ->join('product', 'barcode.bar_pro_id = product.pro_id', 'left')
				 ->join('category', 'product.pro_cat = category.cat_id', 'left')
				 ->join('service_provider' , 'cus_grievance.cus_gri_service_pro = service_provider.sp_id', 'left')			 
				 ->get();

		return $data->result();
	}

	public function view_customer_complaints_between_dates($sdate, $edate)
	{
		$data = $this->db->select('* ')
				 ->from('cus_grievance')
				 //->where('cus_gri_status' , '0')
				 ->join('customer', 'customer.cus_id = cus_grievance.cus_gri_cus_id','left')	
				 ->join('lead_source', 'cus_grievance.cus_gri_source = lead_source.ls_id', 'left')
				 ->join('service_provider' , 'cus_grievance.cus_gri_service_pro = service_provider.sp_id', 'left')	
				 ->where('cus_gri_date >=', $sdate)
				 ->where('cus_gri_date <=', $edate)		 
				 ->get();

		return $data->result();
	}

	public function view_customer_complaints_open_count()
	{
		$session = $this->adminmodel->view_financial_year();
		$data = $this->db->select('* ')
				 ->from('cus_grievance')
				 ->where('cus_gri_status' , '0')
				 ->where('cus_gri_date >=', $session->fy_start_date)
				 ->where('cus_gri_date <=', $session->fy_end_date)	 
				 ->get();

		return $data->num_rows();
	}

	public function view_customer_complaints_closed()
	{
		$data = $this->db->select('* ')
				 ->from('cus_grievance')
				 ->where('cus_gri_status' , '1')
				 ->join('customer', 'customer.cus_id = cus_grievance.cus_gri_cus_id','left')
				 ->join('barcode', 'barcode.bar_barcode = customer.cus_pro_barcode', 'left')	
				 ->join('product', 'barcode.bar_pro_id = product.pro_id', 'left')
				 ->join('lead_source', 'cus_grievance.cus_gri_source = lead_source.ls_id', 'left')
				 ->join('category', 'product.pro_cat = category.cat_id', 'left')
				 ->join('service_provider' , 'cus_grievance.cus_gri_service_pro = service_provider.sp_id', 'left')		
				 ->where('cus_gri_date >=', '2022-08-22 00:00:00')	 
				 ->get();

		return $data->result();
	}

	public function view_customer_complaint_single($cus_gri_id)
	{
		$data = $this->db->select('* ')
				 ->from('cus_grievance')
				 ->where('cus_gri_id' , $cus_gri_id)
				 ->join('customer', 'customer.cus_id = cus_grievance.cus_gri_cus_id','left')	
				 ->join('barcode', 'barcode.bar_barcode = customer.cus_pro_barcode', 'left')
				 ->join('product', 'barcode.bar_pro_id = product.pro_id', 'left')
				 ->join('lead_source', 'cus_grievance.cus_gri_source = lead_source.ls_id', 'left')
				 ->join('category', 'product.pro_cat = category.cat_id', 'left')
				 ->join('service_provider' , 'cus_grievance.cus_gri_service_pro = service_provider.sp_id', 'left')			 
				 ->get();

		return $data->row();
	}

	public function view_customer_complaint_single_by_transport_id($trans_id)
	{
		$data = $this->db->select('* ')
				 ->from('cus_grievance')
				 ->order_by('cus_gri_id', 'Asc')
				 ->join('customer', 'customer.cus_id = cus_grievance.cus_gri_cus_id','left')	
				 ->join('barcode', 'barcode.bar_barcode = customer.cus_pro_barcode', 'left')
				 ->join('product', 'barcode.bar_pro_id = product.pro_id', 'left')
				 ->join('lead_source', 'cus_grievance.cus_gri_source = lead_source.ls_id', 'left')
				 ->join('category', 'product.pro_cat = category.cat_id', 'left')
				 ->join('service_provider' , 'cus_grievance.cus_gri_service_pro = service_provider.sp_id', 'left')	
				 ->where('cus_trans_id' , $trans_id)		 
				 ->get();

		return $data->row();
	}

	public function view_customer_complaint_of_customer($cus_id)
	{
		$data = $this->db->select('* ')
				 ->from('cus_grievance')
				 ->where('cus_gri_cus_id' , $cus_id)
				 //->where('cus_gri_status' , '1')
				 ->join('customer', 'customer.cus_id = cus_grievance.cus_gri_cus_id','left')	
				 ->join('service_provider' , 'cus_grievance.cus_gri_service_pro = service_provider.sp_id', 'left')
				 ->get();

		return $data->result();
	}

	public function view_customer_complaint_of_customer_first($cus_id)
	{
		$data = $this->db->select('* ')
				 ->from('cus_grievance')
				 ->where('cus_gri_cus_id' , $cus_id)
				 //->where('cus_gri_status' , '1')
				 ->join('customer', 'customer.cus_id = cus_grievance.cus_gri_cus_id','left')	
				 ->join('service_provider' , 'cus_grievance.cus_gri_service_pro = service_provider.sp_id', 'left')
				 ->order_by('cus_gri_id', 'ASC')
				 ->get();

		return $data->row();
	}

	public function delete_customer_complaint_single($cus_gri_id, $reason)
	{
		$this->db->set('cus_gri_cancel', '0');
		$this->db->set('cus_gri_cancel_reason', $reason);

		return $this->db->where('cus_gri_id', $cus_gri_id)->update('cus_grievance');
	}

	public function update_products_spare_barcode($bs_id)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('bs_used', '1');
		//$this->db->set('bs_datetime', $now);

		$data = $this->db->where('bs_id', $bs_id)->update('barcode_spare');

		if($data)
		{
			return TRUE;
		}
		else
		{
			return False;
		}
	}

	public function add_pro_bar_id_to_spare_barcode($bs_id, $bar_id)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('bs_bar_id', $bar_id);
		$this->db->set('bs_used', '1');
		//$this->db->set('bs_datetime', $now);

		$data = $this->db->where('bs_id', $bs_id)->update('barcode_spare');

		if($data)
		{
			return TRUE;
		}
		else
		{
			return False;
		}
	}


	public function service_provider_customer_complaints_open($service_id)
	{
		$data = $this->db->select('* ')
				 ->from('cus_grievance')
				 ->where('cus_gri_status', '0')
				 ->where('cus_gri_service_pro', $service_id)
				 ->join('customer', 'customer.cus_id = cus_grievance.cus_gri_cus_id','left')
				 ->join('lead_source', 'cus_grievance.cus_gri_source = lead_source.ls_id', 'left')	
				 ->join('service_provider' , 'cus_grievance.cus_gri_service_pro = service_provider.sp_id', 'left')			 
				 ->get();

		return $data->result();
	}

	public function service_provider_customer_complaints_closed($sp_id)
	{
		$data = $this->db->select('*')
				 ->from('cus_grievance')
				 ->where('cus_gri_status', '1')
				 ->where('cus_gri_service_pro', $sp_id)
				 ->join('customer', 'customer.cus_id = cus_grievance.cus_gri_cus_id','left')	
				 ->join('lead_source', 'cus_grievance.cus_gri_source = lead_source.ls_id', 'left')
				 ->join('service_provider' , 'cus_grievance.cus_gri_service_pro = service_provider.sp_id', 'left')			 
				 ->get();

		return $data->result();
	}

	public function service_provider_customer_complaints_claim($sp_id)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$days21 = date('Y-m-d H:i:s', strtotime('-21 day', strtotime($now)));

		$data = $this->db->select('*')
				 ->from('cus_grievance')
				 ->where('cus_gri_status', '1')
				 ->where('cus_gri_service_pro', $sp_id)
				 ->where('cus_gri_claim', NUll)
				 ->join('lead_source', 'cus_grievance.cus_gri_source = lead_source.ls_id', 'left')
				 //->where('cus_gri_close_date <', $days21)
				 ->join('customer', 'customer.cus_id = cus_grievance.cus_gri_cus_id','left')	
				 ->join('service_provider' , 'cus_grievance.cus_gri_service_pro = service_provider.sp_id', 'left')			 
				 ->get();

		return $data->result();
	}

	public function view_single_lead_id($lead_id)
	{
		$data = $this->db->select('*')
					->from('leads')
					->where('lead_id', $lead_id)
					->get();

		return $data->row();
	}

	public function add_customer_product($lead_id, $product_id, $service_provider)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('cus_pro_cus_id', $lead_id);
		$this->db->set('cus_pro_pro_id', $product_id);
		$this->db->set('cus_pro_datetime', $now);
		$this->db->set('cus_pro_service_pro', $service_provider);
		$this->db->set('cus_pro_status', '1');

		$data = $this->db->insert('cus_product');

		if($data)
		{
			return TRUE;
		}
		else
		{
			return False;
		}
	}

	public function view_customer_product()
	{
		$data = $this->db->select('*')
					->from('customer')
					//->join('product', 'leads.lead_id = cus_product.cus_pro_cus_id', 'left')
					->get();

		return $data->result();

	}

	public function add_service_provider($firm_name, $own_name, $phone, $phone1, $email, $address, $startdate, $pincode, $remark, $bank, $account, $bene, $ifsc, $gst, $pass, $dob, $ani, $username)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('sp_company', $firm_name);
		$this->db->set('sp_contact_name', $own_name);
		$this->db->set('sp_phone', $phone);
		$this->db->set('sp_phone2', $phone1);
		$this->db->set('sp_pass', $pass);
		$this->db->set('sp_email', $email);
		$this->db->set('sp_address',$address);
		$this->db->set('sp_pincode', $pincode);
		$this->db->set('sp_start_date', $startdate);
		$this->db->set('sp_remark', $remark);
		$this->db->set('sp_datetime', $now);
		$this->db->set('sp_bank', $bank);
		$this->db->set('sp_account_no', $account);
		$this->db->set('sp_bene_name', $bene);
		$this->db->set('sp_ifsc_code', $ifsc);
		$this->db->set('sp_gst', $gst);
		$this->db->set('sp_status','1');
		$this->db->set('sp_dob', $dob);
		$this->db->set('sp_ani', $ani);
		$this->db->set('sp_username', $username);


		$data = $this->db->insert('service_provider');

		$insertId = $this->db->insert_id();
		if($data)
		{
			return $insertId;
		}
		else {
			return false;
		}
	}

	public function add_sp_zones($upload = array())
	{		
		$data = $this->db->insert_batch('sp_zone', $upload);
		if ($data) {
			return true;
		} else {
			return false;
		}
		
	}
	public function add_sp_states($upload = array())
	{		
		$data = $this->db->insert_batch('sp_state', $upload);
		if ($data) {
			return true;
		} else {
			return false;
		}
		
	}
	public function add_sp_city($upload = array())
	{		
		$data = $this->db->insert_batch('sp_city', $upload);
		if ($data) {
			return true;
		} else {
			return false;
		}
		
	}
	public function add_sp_town($upload = array())
	{		
		$data = $this->db->insert_batch('sp_town', $upload);
		if ($data) {
			return true;
		} else {
			return false;
		}
		
	}

	public function view_all_service_pro()
	{
		$data = $this->db->select('*')
					->from('service_provider')
					->order_by('sp_company', 'ASC')
					->get();

		return $data->result();
	}

	public function view_all_service_pro_active()
	{
		$data = $this->db->select('*')
					->from('service_provider')
					->where('sp_status', '1')
					->order_by('sp_company', 'ASC')
					->get();

		return $data->result();
	}

	public function view_single_service_pro($sp_id)
	{		
		$data = $this->db->select('*')
					->from('service_provider')
					->where('sp_id', $sp_id)
					->where('sp_status', '1')
					//->join('bdezone', 'bdezone.zone_id = service_provider.sp_zone', 'left')
					->get();

		return $data->row();
	}

	public function view_sp_zone_single($sp_id)
	{
		$data = $this->db->Select('*')
						->from('sp_zone')
						->where('sz_sp_id' , $sp_id)
						->join('zone' , 'zone.zone_id = sp_zone.sz_zone_id', 'left')
						->get();
		return $data->result();
	}

	public function view_sp_state_single($sp_id)
	{
		$data = $this->db->Select('*')
						->from('sp_state')
						->where('ss_sp_id' , $sp_id)
						->join('state' , 'state.state_id = sp_state.ss_state_id', 'left')
						->get();
		return $data->result();
	}

	public function view_sp_city_single($sp_id)
	{
		$data = $this->db->Select('*')
						->from('sp_city')
						->where('sc_sp_id' , $sp_id)
						->join('city' , 'city.city_id = sp_city.sc_city_id', 'left')
						->get();
		return $data->result();
	}

	public function view_sp_town_single($sp_id)
	{
		$data = $this->db->Select('*')
						->from('sp_town')
						->where('st_sp_id' , $sp_id)
						->join('town' , 'town.town_id = sp_town.st_town_id', 'left')
						->get();
		return $data->result();
	}
	public function update_service_provider($sp_id, $firm_name, $own_name, $phone, $phone1, $email, $address, $startdate, $pincode, $remark, $bank, $account, $bene, $ifsc, $gst, $pass, $dob, $ani, $username)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('sp_company', $firm_name);
		$this->db->set('sp_contact_name', $own_name);
		$this->db->set('sp_phone', $phone);
		$this->db->set('sp_phone2', $phone1);
		$this->db->set('sp_pass', $pass);
		$this->db->set('sp_email', $email);
		$this->db->set('sp_address',$address);
		$this->db->set('sp_start_date', $startdate);
		$this->db->set('sp_pincode', $pincode);
		$this->db->set('sp_remark', $remark);
		$this->db->set('sp_bank', $bank);
		$this->db->set('sp_account_no', $account);
		$this->db->set('sp_bene_name', $bene);
		$this->db->set('sp_ifsc_code', $ifsc);
		$this->db->set('sp_gst', $gst);
		$this->db->set('sp_status','1');
		$this->db->set('sp_dob', $dob);
		$this->db->set('sp_ani', $ani);
		$this->db->set('sp_username', $username);

		/*print_r($username);
		exit;*/
		$data = $this->db->where('sp_id', $sp_id)->update('service_provider');

		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function inactive_service_provider($sp_id)
	{
		$this->db->set('sp_status', '0');
		$data = $this->db->where('sp_id', $sp_id)->update('service_provider');

		if($data)
		{
			return TRUE;
		}
		else
		{
			return False;
		}

	}
	public function activate_service_provider($sp_id)
	{
		$this->db->set('sp_status', '1');
		$data = $this->db->where('sp_id', $sp_id)->update('service_provider');

		if($data)
		{
			return TRUE;
		}
		else
		{
			return False;
		}

	}
	public function delete_single_zone_from_single_sp($zone_id)
	{	
		$data = $this->db->where('sz_id', $zone_id)->delete('sp_zone');
		if ($data) 
		{
			return TRUE;
		}
		else
		{
			return FALSE;
		}
	}
	public function delete_single_state_from_single_sp($state_id)
	{	
		$data = $this->db->where('ss_id', $state_id)->delete('sp_state');
		if ($data) 
		{
			return TRUE;
		}
		else
		{
			return FALSE;
		}
	}
	public function delete_single_city_from_single_sp($city_id)
	{	
		$data = $this->db->where('sc_id', $city_id)->delete('sp_city');
		if ($data) 
		{
			return TRUE;
		}
		else
		{
			return FALSE;
		}
	}

	public function delete_single_town_from_single_sp($town_id)
	{	
		$data = $this->db->where('st_id', $town_id)->delete('sp_town');
		if ($data) 
		{
			return TRUE;
		}
		else
		{
			return FALSE;
		}
	}

	public function add_complaint_reply($cus_gri_id,$remark, $feedback, $technician, $closedate, $raw_tds_before, $raw_tds_after, $pure_tds_before, $pure_tds_after, $ph_before, $ph_after, $orp_before, $orp_after, $pay_mode, $cus_gri_amount )
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$closed = date('Y-m-d');
		$this->db->set('cus_gri_reply' , $remark);
		$this->db->set('cus_gri_feedback' , $feedback);
		$this->db->set('cus_gri_status' , '0');
		$this->db->set('cus_gri_status_service' , '0');
		$this->db->set('cus_gri_technician' , $technician);
		$this->db->set('cus_gri_close_date', $closed);
		$this->db->set('raw_tds_before', $raw_tds_before);
		$this->db->set('raw_tds_after', $raw_tds_before);
		$this->db->set('pure_tds_before', $pure_tds_before);
		$this->db->set('pure_tds_after', $pure_tds_after);
		$this->db->set('ph_before', $ph_before);
		$this->db->set('ph_after', $ph_after);
		$this->db->set('orp_before', $orp_before);
		$this->db->set('orp_after', $orp_after);
		
		$this->db->set('cus_gri_payment_mode', $pay_mode);
		$this->db->set('cus_gri_time_in', $now);

		$data = $this->db->where('cus_gri_id', $cus_gri_id)->update('cus_grievance');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}

	}

	public function add_complaint_reply_step_2($cus_gri_id,$remark, $feedback, $technician, $closedate, $raw_tds_before, $raw_tds_after, $pure_tds_before, $pure_tds_after, $ph_before, $ph_after, $orp_before, $orp_after, $pay_mode, $cus_gri_amount )
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$closed = date('Y-m-d');
		$this->db->set('cus_gri_reply' , $remark);
		$this->db->set('pure_tds_after', $pure_tds_after);
		$this->db->set('ph_after', $ph_after);
		$this->db->set('orp_after', $orp_after);
		$this->db->set('cus_gri_amount', $cus_gri_amount);
		$this->db->set('cus_gri_payment_mode', $pay_mode);
		
		$data = $this->db->where('cus_gri_id', $cus_gri_id)->update('cus_grievance');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}

	}

	public function record_replaced_spare($old_barcode, $new_barcode,$cus_gri_id, $spare_id, $cus_id, $is_pro, $price)
	{

		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		if ($sp_id = $this->session->userdata('sp_id')) {
			$sp_id = $this->session->userdata('sp_id');
		} else {
			$sp_id = '0';
		}
		
		$this->db->set('rs_comp_id' , $cus_gri_id);
		$this->db->set('rs_old_barcode' , $old_barcode);
		$this->db->set('rs_new_barcode' , $new_barcode);
		$this->db->set('rs_spare_id', $spare_id);
		$this->db->set('rs_cus_id', $cus_id);
		$this->db->set('rs_sp_id', $sp_id);
		$this->db->set('rs_is_pro', $is_pro);
		$this->db->set('rs_price', $price);
		$this->db->set('rs_datetime', $now);

		$data = $this->db->insert('replaced_spare');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function get_replaced_spare_of_product($cus_id)
	{
		$data = $this->db->Select('*')
						->from('replaced_spare')
						->where('rs_cus_id' , $cus_id)
						->join('spares', 'spares.spare_id = replaced_spare.rs_spare_id', 'left')
						->get();
		if($data)
		{
			return $data->result();
		}
		else {
			return false;
		}
	}

	public function get_replaced_spare_of_product_single_comp($cus_id, $cus_gri_id)
	{
		$data = $this->db->Select('*')
						->from('replaced_spare')
						->where('rs_cus_id' , $cus_id)
						->where('rs_comp_id', $cus_gri_id)
						->join('spares', 'spares.spare_id = replaced_spare.rs_spare_id', 'left')
						->get();
		if($data)
		{
			return $data->result();
		}
		else {
			return false;
		}
	}


	public function get_replaced_spare_of_complaint($cus_gri_id)
	{
		$data = $this->db->Select('*')
						->from('replaced_spare')
						->where('rs_comp_id' , $cus_gri_id)
						->join('spares', 'spares.spare_id = replaced_spare.rs_spare_id', 'left')
						->get();
		if($data)
		{
			return $data->result();
		}
		else {
			return false;
		}
	}

	public function get_complaint_of_replaced_spare($spare_id)
	{
		$data = $this->db->Select('*')
						->from('replaced_spare')
						->where('rs_new_barcode' , $spare_id)
						->join('spares', 'spares.spare_id = replaced_spare.rs_spare_id', 'left')
						->get();
		return $data->row();
	}

	public function view_single_replaced_spare($rs_id)
	{
		$data = $this->db->select('*')
						->from('replaced_spare')
						->where('rs_id', $rs_id)
						->get();
		return $data->row();
	}

	public function remove_replaced_spare($rs_id)
	{
		$data = $this->db->where('rs_id', $rs_id)->delete('replaced_spare');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}


	public function get_last_replaced_spare($rs_barcode)
	{
		$data = $this->db->Select('*')
						->from('replaced_spare')
						->where('rs_new_barcode' , $rs_barcode)
						->join('spares', 'spares.spare_id = replaced_spare.rs_spare_id', 'left')
						->order_by('rs_id', 'DESC')
						->get();
		if($data)
		{
			return $data->row();
		}
		else {
			return false;
		}
	}

	public function view_replaced_spare_amount_sum($cus_gri_id)
	{
		$data = $this->db->select_sum('rs_price')
						->from('replaced_spare')
						->where('rs_comp_id' , $cus_gri_id)
						->get();
		if($data)
		{
			return $data->row();
		}
		else {
			return false;
		}
	}

	public function reopen_complaint($cus_gri_id)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$this->db->set('cus_gri_reply' , NUll);
		$this->db->set('cus_gri_status' , '0');

		$data = $this->db->where('cus_gri_id', $cus_gri_id)->update('cus_grievance');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function view_all_spares()
	{
		$data = $this->db->select('*')
					->from('spares')
					->join('unit' , 'unit.unit_id = spares.spare_unit', 'left')
					->where('spare_status', '1')
					->order_by('spare_name', 'ASC')
					->get();
		return $data->result();
	}

	public function view_spares_all()
	{
		$data = $this->db->select('*')
					->from('spares')
					->join('unit' , 'unit.unit_id = spares.spare_unit', 'left')
					//->where('spare_status', '1')
					->order_by('spare_name', 'ASC')
					->get();
		return $data->result();
	}

	public function view_all_spares_limit($limit)
	{
		$data = $this->db->select('*')
					->from('spares')
					->join('unit' , 'unit.unit_id = spares.spare_unit', 'left')
					->where('spare_status', '1')
					->order_by('spare_name', 'ASC')
					->limit($limit)
					->get();
		return $data->result();
	}

	public function view_all_spares_balance()
	{
		/*$data = $this->db->select('*')
					->from('stock_balance')
					->join('spares', 'spares.spare_id = stock_balance.sb_spare_id', 'left')
					->join('unit' , 'unit.unit_id = stock_balance.sb_unit', 'left')
					->get();*/
		$data = $this->db
					->select_sum('st_add_good')
					->select_sum('st_add_quantity')
					->select_sum('st_add_damage')
					->select_sum('st_add_damage_return_quantity')
					->select('spare_id, spare_code, spare_name, sb_quantity, sb_good, unit_name, spare_min_count')
					->from('stock_balance')
					->join('spares', 'spares.spare_id = stock_balance.sb_spare_id', 'left')
					->join('unit' , 'unit.unit_id = stock_balance.sb_unit', 'left')
					//->join('office_stock', 'office_stock.off_spare_id = spares.spare_id', 'left')*/
					//->join('stock_issue_item' , 'stock_balance.sb_spare_id = stock_issue_item.sii_spare_id' ,'left')
					->join('stock_add' , 'stock_balance.sb_spare_id = stock_add.st_add_item_id' ,'left')
					->group_by('spare_id')
					->order_by('spare_id', 'DESC')
					->limit('6')
					->get();
			/*echo "<pre>";
			print_r($data->result());
			exit();*/
		return $data->result();
	}

	public function view_all_spares_balance_zero_limit()
	{
		$data = $this->db
					->select_sum('st_add_good')
					->select_sum('st_add_quantity')
					->select_sum('st_add_damage')
					->select_sum('st_add_damage_return_quantity')
					->select('spare_id, spare_code, spare_name, sb_quantity, sb_good, unit_name, spare_min_count')
					->from('stock_balance')
					->join('spares', 'spares.spare_id = stock_balance.sb_spare_id', 'left')
					->join('unit' , 'unit.unit_id = stock_balance.sb_unit', 'left')
					->join('stock_add' , 'stock_balance.sb_spare_id = stock_add.st_add_item_id' ,'left')
					->group_by('spare_id')
					->limit('0')
					->get();
		return $data->result();
	}

	public function view_all_spares_balance_between_dates($sdate, $edate)
	{
		$data = $this->db
					->select_sum('st_add_good')
					->select_sum('st_add_quantity')
					->select_sum('st_add_damage')
					->select_sum('st_add_damage_return_quantity')
					->select('spare_id, spare_code, spare_name, spare_min_count')
					->from('stock_add')
					->join('spares', 'spares.spare_id = stock_add.st_add_item_id', 'left')
					//->join('unit' , 'unit.unit_id = stock_balance.sb_unit', 'left')
					//->join('stock_add' , 'stock_balance.sb_spare_id = stock_add.st_add_item_id' ,'left')
					->group_by('spare_id')
					->where('st_add_date >=', $sdate)
					->where('st_add_date <=', $edate)
					->get();
		/*echo "<pre>";
		print_r($data->result());
		exit();*/
		return $data->result();
	}

	
	

	public function view_all_spares_balance_opening($spare_id,$sdate, $edate)
	{
		$data = $this->db
					->select_sum('st_add_good')
					->select_sum('st_add_quantity')
					->select_sum('st_add_damage')
					->select_sum('st_add_damage_return_quantity')
					->select('spare_id, spare_code, spare_name, spare_min_count')
					->from('stock_add')
					->join('spares', 'spares.spare_id = stock_add.st_add_item_id', 'left')
					->where('spare_id', $spare_id)
					->where('st_add_date <', $sdate)
					->get();
		
		return $data->row();
	}

	public function total_spares_used_in_products($spare_id)
	{
		$data = $this->db->select_sum('sii_quantity')
						->from('stock_issue_item')
						->where('sii_spare_id', $spare_id)
						->get();
		return $data->row();
	}

	public function total_spare_barcodes_created($spare_id)
	{
		$data = $this->db->select('*')
						->from('barcode_spare')
						->where('bs_spare_id', $spare_id)
						->get();
		return $data->num_rows();	
	}

	public function total_spare_added($spare_id, $fy_start_date, $fy_end_date)
	{
		$data = $this->db->select_sum('st_add_quantity')
						->select_sum('st_add_good')
						->select_sum('st_add_damage')
						->select_sum('st_add_damage_return_quantity')
						->from('stock_add')
						->where('st_add_item_id', $spare_id)
						->where('st_add_date >=', $fy_start_date)
						->where('st_add_date <=', $fy_end_date)
						->get();
		return $data->row();	
	}

	public function total_spare_added_before($spare_id, $fy_start_date, $fy_end_date)
	{
		$data = $this->db->select_sum('st_add_quantity')
						->select_sum('st_add_good')
						->select_sum('st_add_damage')
						->select_sum('st_add_damage_return_quantity')
						->from('stock_add')
						->where('st_add_item_id', $spare_id)
						->where('st_add_date <', $fy_start_date)
						->get();
		return $data->row();	
	}

	

	public function total_spare_added_entry_numbers($spare_id, $fy_start_date, $fy_end_date)
	{
		$data = $this->db->select('st_add_id')
						->from('stock_add')
						->where('st_add_item_id', $spare_id)
						->where('st_add_date >=', $fy_start_date)
						->where('st_add_date <=', $fy_end_date)
						->get();
		return $data->num_rows();	
	}

	public function view_spare_stock_is_added($spare_id, $fy_start_date, $fy_end_date)	
	{
		$data = $this->db->select('*')
					->from('stock_add')
					->where('st_add_item_id', $spare_id)
					->where('st_add_date >=', $fy_start_date)
					->where('st_add_date <=', $fy_end_date)
					->get();
		
		return $data->num_rows();
	}

	public function total_spares_used_in_products_between_dates($spare_id, $sdate, $edate)
	{
		$data = $this->db->select_sum('sii_quantity')
						->select('iss_issuer_id , sii_date')
						->from('stock_issue_item')
						->join('stock_issue', 'stock_issue.iss_id = stock_issue_item.sii_insert_id', 'left')
						->where('sii_spare_id', $spare_id)
						->where('sii_date >=', $sdate)
						->where('sii_date <=', $edate)
						->get();
		return $data->row();
	}

	public function total_spares_used_in_products_between_dates_opening($spare_id, $sdate, $edate)
	{
		$data = $this->db->select_sum('sii_quantity')
						->select('iss_issuer_id , sii_date')
						->from('stock_issue_item')
						->join('stock_issue', 'stock_issue.iss_id = stock_issue_item.sii_insert_id', 'left')
						->where('sii_spare_id', $spare_id)
						->where('sii_date <', $sdate)
						->get();
		return $data->row();
	}

	public function total_spares_used_in_products_opening($spare_id, $sdate, $edate)
	{
		$data = $this->db->select_sum('sii_quantity')
						->select('iss_issuer_id , sii_date')
						->from('stock_issue_item')
						->join('stock_issue', 'stock_issue.iss_id = stock_issue_item.sii_insert_id', 'left')
						->where('sii_spare_id', $spare_id)
						->where('sii_date <', $sdate)
						->get();
		return $data->row();
	}

	public function total_spares_used_in_products_closing($spare_id, $sdate, $edate)
	{
		$data = $this->db->select_sum('sii_quantity')
						->select('iss_issuer_id , sii_date')
						->from('stock_issue_item')
						->join('stock_issue', 'stock_issue.iss_id = stock_issue_item.sii_insert_id', 'left')
						->where('sii_spare_id', $spare_id)
						->where('sii_date >', $edate)
						->get();
		return $data->row();
	}

	public function view_firm_spares($firm_id)
	{
		$data = $this->db->select('*')
					->from('stock_balance')
					->join('unit' , 'unit.unit_id = stock_balance.sb_unit', 'left')
					->join('factory' , 'factory.fac_id = stock_balance.sb_firm' , 'left')
					->join('spares' , 'stock_balance.sb_spare_id = spares.spare_id', 'left')
					->get();
		return $data->result();
	}

	public function view_all_spares_without_stock()
	{
		$data = $this->db->select('*')
					->from('spares')
					->where('spare_stock', NUll)
					->get();
		return $data->result();
	}

	public function view_single_spare($spare_id)
	{
		$data = $this->db->select('*')
					->from('spares')
					->where('spare_id', $spare_id)
					->get();
		return $data->row();
	}

	public function keycheck_po($key)
	{
		$check = $this->db->select('*')->from('newstock_po')->where('nspo_key', $key)->get();

		if ($check->num_rows()) {
			return TRUE;
		}
		else
		{
			return FALSE;
		}
	}

	public function add_purchase_order_stock($sp_id, $date, $remark)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('nspo_sp_id', $sp_id);
		$this->db->set('nspo_date', $date);
		$this->db->set('nspo_remark', $remark);
		$this->db->set('nspo_status', '1');
		$this->db->set('nspo_datetime', $now);
		
		$data = $this->db->insert('newstock_po');
		$insertId = $this->db->insert_id();
		if ($data) {
			return $insertId;
		}
		else
		{
			return FALSE;
		}

	}

	public function add_purchase_order_stock_items($upload = array())
	{		
		$data = $this->db->insert_batch('newstock_po_items', $upload);
		if ($data) {
			return true;
		} else {
			return false;
		}
		
	}

	public function add_purchase_order_dealer_stock($deal_id, $date, $remark)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('pp_deal_id', $deal_id);
		$this->db->set('pp_date', $date);
		$this->db->set('pp_remark', $remark);
		$this->db->set('pp_status', '1');
		$this->db->set('pp_datetime', $now);
		
		$data = $this->db->insert('product_po');
		$insertId = $this->db->insert_id();
		if ($data) {
			return $insertId;
		}
		else
		{
			return FALSE;
		}

	}

	public function add_purchase_order_product_items($upload = array())
	{		
		$data = $this->db->insert_batch('product_po_items', $upload);
		if ($data) {
			return true;
		} else {
			return false;
		}
		
	}

	public function view_purchase_order_stock($emp_id)
	{
		$data = $this->db->select('*')->from('newstock_po')
							->where('nspo_sp_id', $emp_id)
							->get();
		return $data->result();
	}

	public function view_purchase_order_stock_all()
	{
		$data = $this->db->select('*')->from('newstock_po')
							->join('service_provider', 'service_provider.sp_id = newstock_po.nspo_sp_id', 'left')
							->get();
		return $data->result();
	}

	public function view_purchase_order_product($deal_id)
	{
		$data = $this->db->select('*')->from('product_po')
							->where('pp_deal_id', $deal_id)
							->get();
		return $data->result();
	}

	/*public function view_purchase_order_stock_single($nspo_id)
	{	
		$data = $this->db->select('*')->from('newstock_po')
						->where('nspo_id', $nspo_id)
						->get();
		$stock = $data->row();
		

		$items = $this->db->select('*')
						->from('newstock_po_items')
						
						->where('ns_po_id', $nspo_id)
						->join('spares', 'newstock_po_items.ns_item_spare_id = spares.spare_id', 'left')
						->get();
		$sp_id = $this->session->userdata('emp_id');
		$address = $this->db->select('*')->from('emp')
						->where('emp_id' , $sp_id)
						->get();
		$add = $address->row();

		$output ='<p><img src="'.base_url().'assests/himajal.png" style="height:100px"/></p>';
		$output .= '<table width="100%" cellspacing="5" cellpadding="5">';
		$output .= '<tr>
						<td width="70%"><h5>
						To, <br>
						Divyank Industries Pvt Ltd <br>
						Plot No: 31-G, SVCIE, <br>
						IDA Jeedimetla, <br>
						Hyderabad, Telangana, 500055. <br>
						Phone: +91-9866139900 <br>
						</h5></td>
						<td>
							<table width="100%" cellspacing="5" cellpadding="2" style="font-size:13px">
								<tr>
									<td>Order Date - '.$stock->nspo_date.'</td>
								</tr>
								<tr>	
									<td>Purchase Order Number - HJ'.$stock->nspo_id.'</td>
								</tr>
							</table>
						</td>
					</tr>
					<tr>
						<td><h5>From<br>
						'.$add->emp_address.'
						</h5></td>
					</tr>
					';
		$output .= '</table>';

		$output .= '<h5>Remark - '.$stock->nspo_remark.'</h5>';

		$output .= '<table width="100%" cellspacing="5" cellpadding="2" style="border:1px solid #cccccc">';
		$output .= '<tr style="font-size:14px">
						<th>S.No.</th>
						<th>Item Name</th>
						<th>Item Description</th>
						<th>Item Quantity</th>
						<th>Unit Price</th>
						<th>Amount</th>
					</tr>';		

		$i=1;			
		foreach($items->result() as $row)
		{
			$output .= '
			<tr>
				<td>'.$i++.'</td>
				<td>'. ucfirst($row->spare_name).'</td>
				<td>'. ucfirst($row->spare_desc).'</td>
				<td>'.$row->ns_item_quantity.'</td>
				<td>'.$row->spare_price.'</td>
				<td>'.$row->ns_item_quantity * $row->spare_price.'</td>
			</tr>
			';
		}
		$output .= '</table>';

		$output .= '<table>
					<tr>
					<p style="font-size:13px; padding-top:100px">
					<b>Note:-</b><br><br>
					OFFER AND ACCEPTANCE AND TERMS OF ORDER</b><br>
					Each purchase order and purchase order revision (“this Order”) issued by Buyer is an offer to Seller for the purchase of goods and/or services, and includes and is governed by the express terms contained on the face of this Order, these purchase order terms and conditions, and the terms contained in any addendum or supplement to this Order, any supplier manual provided by Buyer to Seller, and other document incorporated by reference in this Order or in these purchase order terms and conditions (collectively, the “Terms”). </p>
					</tr>
					</table>
		';
		
		return $output;
	}*/

	public function view_purchase_order_stock_single($nspo_id)
	{
		$data = $this->db->select('*')->from('newstock_po')
						->where('nspo_id', $nspo_id)
						->join('service_provider', 'service_provider.sp_id = newstock_po.nspo_sp_id', 'left')
						->get();
		return $data->row();
	}

	public function view_purchase_order_stock_single_items($nspo_id)
	{
		$items = $this->db->select('*')
						->from('newstock_po_items')
						->where('ns_po_id', $nspo_id)
						->join('spares', 'newstock_po_items.ns_item_spare_id = spares.spare_id', 'left')
						->get();
		return $items->result();
	}

	public function view_purchase_order_product_single($pp_id)
	{
		$data = $this->db->select('*')->from('product_po')
						->where('pp_id', $pp_id)
						->join('dealer', 'dealer.deal_id = product_po.pp_deal_id', 'left')
						->get();
		return $data->row();
	}

	public function view_purchase_order_product_single_items($pp_id)
	{
		$items = $this->db->select('*')
						->from('product_po_items')
						->where('pp_po_id', $pp_id)
						->join('product', 'product_po_items.pp_item_product_id = product.pro_id', 'left')
						->get();
		return $items->result();
	}


	public function add_category($cat_name, $filter, $electric, $desc, $service_charge)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('cat_name', $cat_name);
		$this->db->set('cat_filter_warenty', $filter);
		$this->db->set('cat_electric_warenty', $electric);
		$this->db->set('cat_desc', $desc);
		$this->db->set('cat_service_charge', $service_charge);
		$this->db->set('cat_date', $now);
		$this->db->set('cat_status', '1');
		
		$data = $this->db->insert('category');
		if ($data) {
			return TRUE;
		}
		else
		{
			return FALSE;
		}
	}

	public function update_category($cat_id, $cat_name, $filter, $electric, $desc, $service_charge)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('cat_name', $cat_name);
		$this->db->set('cat_filter_warenty', $filter);
		$this->db->set('cat_electric_warenty', $electric);
		$this->db->set('cat_desc', $desc);
		$this->db->set('cat_service_charge', $service_charge);
		
		$data = $this->db->where('cat_id', $cat_id)->update('category');
		if ($data) {
			return TRUE;
		}
		else
		{
			return FALSE;
		}
	}

	public function get_category()
	{
		$data = $this->db->select('*')
					->from('category')
					->get();
		return $data->result();

	}

	public function single_category($cat_id)
	{
		$data = $this->db->select('*')
					->from('category')
					->where('cat_id', $cat_id)
					->get();
		return $data->row();

	}	

	public function delete_category($cat_id)
	{
		$data = $this->db->where('cat_id', $cat_id)->delete('category');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function fetch_subcat_ajax($cat_id)
	{
		$data = $this->db->where('subcat_parent', $cat_id)
				 ->from('subcategory')
				 ->get();
		
		$output = '<option value="">Select Sub-category</option>';
		foreach($data->result() as $row)
		{
			$output .= '<option value="'.$row->subcat_id.'">'.$row->subcat_name.'</option>';
		}
		return $output;
	}

	public function add_subcategory($subcat_name, $cat_name)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('subcat_name', $subcat_name);
		$this->db->set('subcat_parent', $cat_name);
		$this->db->set('subcat_datetime', $now);
		$this->db->set('subcat_status', '1');
		
		$data = $this->db->insert('subcategory');
		if ($data) {
			return TRUE;
		}
		else
		{
			return FALSE;
		}
	}
	public function get_subcategory()
	{
		$data = $this->db->select('*')
					->from('subcategory')
					->join('category' , 'category.cat_id = subcategory.subcat_parent', 'left')
					->get();
		return $data->result();
	}	

	public function delete_subcategory($cat_id)
	{
		$data = $this->db->where('subcat_id', $cat_id)->delete('subcategory');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function add_spares($spare_code, $spare_name, $spare_price, $spare_dis_price, $spare_desc , $spare_service_price, $spare_min, $spare_type)
	{

		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('spare_code', $spare_code);
		$this->db->set('spare_name', $spare_name);
		$this->db->set('spare_price', $spare_price);
		$this->db->set('spare_dealer_price', $spare_dis_price);
		$this->db->set('spare_service_charge' , $spare_service_price);
		$this->db->set('spare_desc', $spare_desc);
		$this->db->set('spare_min_count', $spare_min);
		$this->db->set('spare_type', $spare_type);
		$this->db->set('spare_ad_time', $now);
		


		$data = $this->db->insert('spares');
		if ($data) {
			return TRUE;
		}
		else
		{
			return FALSE;
		}
	}

	public function update_spares($spare_id, $spare_code, $spare_name, $spare_price, $spare_dis_price, $spare_desc, $spare_service_price, $spare_min, $spare_type)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('spare_code', $spare_code);
		$this->db->set('spare_name', $spare_name);
		$this->db->set('spare_price', $spare_price);
		$this->db->set('spare_dealer_price', $spare_dis_price);
		$this->db->set('spare_service_charge' , $spare_service_price);
		$this->db->set('spare_desc', $spare_desc);
		$this->db->set('spare_min_count', $spare_min);
		$this->db->set('spare_type', $spare_type);
		$this->db->set('spare_update_time', $now);
		

		$data = $this->db->where('spare_id', $spare_id)->update('spares');
		if ($data) {
			return TRUE;
		}
		else
		{
			return FALSE;
		}
	}

	public function delete_spare($spare_id)
	{
		$data = $this->db->where('spare_id', $spare_id)->delete('spares');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	/*public function inactive_spare($spare_id)
	{
		$this->db->set('spare_status', '0');
		$data = $this->db->where('spare_id', $spare_id)->update('spares');

		if($data)
		{
			return TRUE;
		}
		else
		{
			return False;
		}

	}*/

	public function add_product($cat, $subcat, $pro_code, $pro_name, $pro_price, $pro_desc, $pro_service_charge, $pro_dist_price, $pro_service_price)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('pro_code', $pro_code);
		$this->db->set('pro_name', $pro_name);
		$this->db->set('pro_price', $pro_price);
		$this->db->set('pro_price_dist', $pro_dist_price);
		$this->db->set('pro_price_service', $pro_service_price);

		$this->db->set('pro_desc', $pro_desc);
		$this->db->set('pro_cat', $cat);
		$this->db->set('pro_subcat', $subcat);
		$this->db->set('pro_service_charge', $pro_service_charge);
		$this->db->set('pro_add_date', $now);
		

		$data = $this->db->insert('product');
		$insertId = $this->db->insert_id();
		if($data)
		{
			return $insertId;
		}
		else {
			return false;
		}
	}

	public function view_all_products()
	{
		$data = $this->db->select('*')
					->from('product')
					->join('category','product.pro_cat = category.cat_id','left')
					->join('subcategory','product.pro_subcat = subcategory.subcat_id','left')
					->order_by('pro_name', 'ASC')
					->get();
		return $data->result();
	}

	public function view_all_products_active()
	{
		$data = $this->db->select('*')
					->from('product')
					->join('category','product.pro_cat = category.cat_id','left')
					->join('subcategory','product.pro_subcat = subcategory.subcat_id','left')
					->order_by('pro_name', 'ASC')
					->where('pro_status', '1')
					->get();
		return $data->result();
	}

	public function view_all_products_limit($limit)
	{
		$data = $this->db->select('*')
					->from('product')
					->join('category','product.pro_cat = category.cat_id','left')
					->join('subcategory','product.pro_subcat = subcategory.subcat_id','left')
					->limit($limit)
					->get();
		return $data->result();
	}

	public function view_single_product($pro_id)
	{
		$data = $this->db->select('*')
					->from('product')
					->where('pro_id' , $pro_id)
					->join('category', 'category.cat_id = product.pro_cat','left')
					->join('subcategory','product.pro_subcat = subcategory.subcat_id','left')
					->get();
		return $data->row();
	}

	public function delete_product($pro_id)
	{
		$data = $this->db->where('pro_id', $pro_id)->delete('product');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}


	public function inactive_product($pro_id)
	{
		$this->db->set('pro_status', '0');

		$data = $this->db->where('pro_id', $pro_id)->update('product');
		if ($data) {
			return true;
		}
	}

	public function active_product($pro_id)
	{
		$this->db->set('pro_status', '1');

		$data = $this->db->where('pro_id', $pro_id)->update('product');
		if ($data) {
			return true;
		}
	}

	public function inactive_spare($spare_id)
	{
		$this->db->set('spare_status', '0');

		$data = $this->db->where('spare_id', $spare_id)->update('spares');
		if ($data) {
			return true;
		}
	}

	public function active_spare($spare_id)
	{
		$this->db->set('spare_status', '1');

		$data = $this->db->where('spare_id', $spare_id)->update('spares');
		if ($data) {
			return true;
		}
	}

	public function send_to_packer($trans_id)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('t_active_picklist', '0');
		$this->db->set('t_dc_print', '0');
		$this->db->set('t_pack_end', '0');

		$data = $this->db->where('trans_id', $trans_id)->update('transport');
		if ($data) {
			return TRUE;
		}
		else
		{
			return FALSE;
		}
	}

	public function update_product($pro_id, $cat, $subcat, $pro_code, $pro_name, $pro_price, $pro_desc, $pro_service_charge, $pro_dist_price, $pro_service_price)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('pro_code', $pro_code);
		$this->db->set('pro_name', $pro_name);
		$this->db->set('pro_price', $pro_price);
		$this->db->set('pro_price_dist', $pro_dist_price);
		$this->db->set('pro_price_service', $pro_service_price);
		$this->db->set('pro_desc', $pro_desc);
		$this->db->set('pro_cat', $cat);
		$this->db->set('pro_subcat', $subcat);
		$this->db->set('pro_service_charge', $pro_service_charge);
		$this->db->set('pro_add_date', $now);
		

		$data = $this->db->where('pro_id', $pro_id)->update('product');
		if ($data) {
			return TRUE;
		}
		else
		{
			return FALSE;
		}
	}

	public function add_factory($fac_name, $fac_location, $fac_image)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$this->db->set('fac_name', $fac_name);
		$this->db->set('fac_address', $fac_location);
		$this->db->set('fac_image', $fac_image);

		$data = $this->db->insert('factory');
		if($data)
		{
			return TRUE;
		}
		else
		{
			return False;
		}
	}

	public function edit_factory($fac_id, $fac_name, $fac_location, $fac_image)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$this->db->set('fac_name', $fac_name);
		$this->db->set('fac_address', $fac_location);
		$this->db->set('fac_image', $fac_image);
		
		$data = $this->db->where('fac_id', $fac_id)->update('factory');
		if($data)
		{
			return TRUE;
		}
		else
		{
			return False;
		}
	}

	public function view_factory_all()
	{
		$data = $this->db->select('*')
					->from('factory')
					->get();

		return $data->result();
	}

	public function view_factory()
	{
		$data = $this->db->select('*')
					->from('factory')
					->join('emp', 'emp.emp_id = factory.fac_pro_manager', 'left')
					//->join('emp', 'emp.emp_id = factory.fac_stock_manager', 'left')
					->get();

		return $data->result();
	}
	public function view_single_factory($fac_id)
	{
		$data = $this->db->select('*')
					->from('factory')
					->where('fac_id', $fac_id)
					->join('emp', 'emp.emp_id = factory.fac_pro_manager', 'left')
					->get();

		return $data->row();
	}

	public function add_opening_spare_stock($vendor, $date, $lr, $invoice, $transport, $emp_id, $firm, $spare, $quantity, $unit)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$r = $this->db->select('*')
						->from('spares')
						->where('spare_id', $spare)
						->get();
		$amt = $r->row();

		$newquantity = $quantity + $amt->spare_stock;
		
		//----------- Adding in Spear Balance ------------------------		
		
		$this->db->set('spare_stock', $newquantity);
		$this->db->set('spare_unit', $unit);

		$data = $this->db->where('spare_id', $spare)->update('spares');

		//----------- Adding in stock Balance ------------------------

		$bal = $this->db->select('*')
						->from('stock_balance')
						->where('sb_spare_id', $spare)
						//->where('sb_firm', $firm)
						->get();

		if($bal->num_rows() == 0)
		{
			$this->db->set('sb_spare_id', $spare);
			$this->db->set('sb_quantity' , $quantity);
			$this->db->set('sb_firm', $firm);
			$this->db->set('sb_unit', $unit);

			$d1 = $this->db->insert('stock_balance');
		}
		else
		{
			$balance = $bal->row();
			$newbalance = $quantity + $balance->sb_quantity;

			$this->db->set('sb_quantity', $newbalance);

			$d2 = $this->db->where('sb_spare_id', $spare)->update('stock_balance');

		}

		//----------- Adding in stock add ------------------------

		$this->db->set('st_add_vendor_id', $vendor);
		$this->db->set('st_add_date', $date);
		$this->db->set('st_add_lr', $lr);
		$this->db->set('st_add_invoice', $invoice);
		$this->db->set('st_add_transporter', $transport);

		$this->db->set('st_add_emp_id', $emp_id);
		$this->db->set('st_add_item_id', $spare);
		$this->db->set('st_add_quantity', $quantity);
		$this->db->set('st_add_firm', $firm);
		$this->db->set('st_add_datetime', $now);

		$data1 = $this->db->insert('stock_add');

		if($data1)
		{
			return TRUE;
		}
		else
		{
			return False;
		}
	}

	public function view_added_stock()
	{
		$data =  $this->db->select('*')
						->from('stock_add')
						->join('vendor', 'vendor.vendor_id = stock_add.st_add_vendor_id', 'left')
						->join('spares', 'spares.spare_id = stock_add.st_add_item_id', 'left')
						->get();
		return $data->result();
	}

	public function view_added_stock_single($st_add_id)
	{
		$data =  $this->db->select('*')
						->from('stock_add')
						->join('vendor', 'vendor.vendor_id = stock_add.st_add_vendor_id', 'left')
						->join('spares', 'spares.spare_id = stock_add.st_add_item_id', 'left')
						->where('st_add_id', $st_add_id)
						->get();
		return $data->row();
	}

	public function add_as_good_product($st_add_id, $st_add_good, $spare_id, $firm, $damage)
	{
		//---------------- Check Previous Tested in  ----  stock_add ----------------------	

		$p = $this->db->select('*')
						->from('stock_add')
						->where('st_add_id', $st_add_id)
						->get();
		$previous = $p->row();

		$update = $previous->st_add_good + $st_add_good;
		$damage = $previous->st_add_damage + $damage;

		$this->db->set('st_add_good', $update);
		$this->db->set('st_add_damage', $damage);

		$data = $this->db->where('st_add_id', $st_add_id)->update('stock_add');


		//---------------- Updating Stock Balance ----------------------

		/*print_r($spare_id);
		exit();*/
		$good_bal = $this->db->select('*')
						->from('stock_balance')
						->where('sb_spare_id', $spare_id)
						
						->get();
		$d = $good_bal->row();
		
		$new_good_balance = $d->sb_good + $st_add_good;
		/*print_r($new_good_balance);*/
		/*exit();*/

		$this->db->set('sb_good', $new_good_balance);
		$data1 = $this->db->where('sb_spare_id', $spare_id)->update('stock_balance');

		if($data)
		{
			return TRUE;
		}
		else
		{
			return False;
		}
	}

	public function reset_add_as_good_data($st_add_id)
	{
		//---------------- Check Previous Tested in  ----  stock_add ----------------------	

		$p = $this->db->select('*')
						->from('stock_add')
						->where('st_add_id', $st_add_id)
						->get();
		$previous = $p->row();

		$good = $previous->st_add_good ;

		//---------------- Updating Stock Balance ----------------------

		$good_bal = $this->db->select('*')
						->from('stock_balance')
						->where('sb_spare_id', $previous->st_add_item_id)
						->get();
		$d = $good_bal->row();
		
		$new_good_balance = $d->sb_good - $good;

		/*print_r($previous->st_add_item_id);
		print_r($previous->st_add_firm);
		
		exit();*/

		$this->db->set('sb_good', $new_good_balance);
		$data1 = $this->db->where('sb_spare_id', $previous->st_add_item_id)->update('stock_balance');

		if($data1)
		{
			$this->db->set('st_add_good', NUll);
			$this->db->set('st_add_damage', NUll);
			$this->db->set('st_add_damage_return_quantity', NUll);
			$this->db->set('st_add_damage_return_datetime', NUll);
			$this->db->set('st_add_damage_return', '0');

			$data = $this->db->where('st_add_id', $st_add_id)->update('stock_add');
			return TRUE;
		}
		else
		{
			return False;
		}
	}


	public function return_damage_spare($st_add_id)
	{
		$d = $this->db->select('*')
						->from('stock_add')
						->where('st_add_id', $st_add_id)
						->get();
		$dam = $d->row();

		$damage = $dam->st_add_damage;

		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');

		$this->db->set('st_add_damage_return_quantity', $damage);
		$this->db->set('st_add_damage_return', '1');
		$this->db->set('st_add_damage_return_datetime', $now );

		$data = $this->db->where('st_add_id', $st_add_id)
						->update('stock_add');
		if ($data) {
			return TRUE;
		}
		else
		{
			return False;
		}

	}


	public function update_stock_add_date($st_add_id, $st_add_date)
	{
		
		$this->db->set('st_add_date', $st_add_date);
		$data = $this->db->where('st_add_id', $st_add_id)->update('stock_add');
		if ($data) {
			return TRUE;
		}
		else
		{
			return False;
		}

	}

	/*public function update_spare_stock($emp_id, $firm, $spare, $quantity, $unit)
	{
		$now = date('Y-m-d H:i:s');
		$r = $this->db->select('*')
						->from('spares')
						->where('spare_id', $spare)
						->get();
		$amt = $r->row();

		$newquantity = $quantity + $amt->spare_stock;
		
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		
		$this->db->set('spare_stock', $newquantity);
		$this->db->set('spare_unit', $unit);

		$data = $this->db->where('spare_id', $spare)->update('spares');

		$this->db->set('st_add_emp_id', $emp_id);
		$this->db->set('st_add_item_id', $spare);
		$this->db->set('st_add_quantity', $quantity);
		$this->db->set('st_add_firm', $firm);
		$this->db->set('st_add_date', $now);

		$data1 = $this->db->insert('stock_add');

		if($data1)
		{
			return TRUE;
		}
		else
		{
			return False;
		}
	}*/

	public function add_zone($zone, $emp_id)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('zone_name' , $zone);
		$this->db->set('zone_creator_id' , $emp_id);
		$this->db->set('zone_datetime' , $now);

		$data = $this->db->insert('zone');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function update_zone($zone, $zone_id)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('zone_name' , $zone);

		$data = $this->db->where('zone_id', $zone_id)->update('zone');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function add_state($state, $emp_id)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('state_name' , $state);
		$this->db->set('state_creator_id' , $emp_id);
		$this->db->set('state_datetime' , $now);

		$data = $this->db->insert('state');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function update_state($state, $state_id)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('state_name' , $state);

		$data = $this->db->where('state_id', $state_id)->update('state');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function add_city($city, $state)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('city_name' , $city);
		$this->db->set('city_state_id' , $state);
		
		$this->db->set('city_datetime' , $now);

		$data = $this->db->insert('city');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function update_city($city, $state, $city_id)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('city_name' , $city);
		$this->db->set('city_state_id' , $state);

		$data = $this->db->where('city_id', $city_id)->update('city');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function add_town($town, $state)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('town_name' , $town);
		$this->db->set('town_state_id' , $state);
		$this->db->set('town_datetime' , $now);

		$data = $this->db->insert('town');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function update_town($town, $state, $town_id)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('town_name' , $town);
		$this->db->set('town_state_id' , $state);
		

		$data = $this->db->where('town_id', $town_id)->update('town');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function all_states()
	{
		$data = $this->db->Select('*')
						->from('state')
						->get();
		return $data->result();
	}

	public function all_states_count()
	{
		$data = $this->db->Select('*')
						->from('state')
						->get();
		return $data->num_rows();
	}

	public function delete_state($state_id)
	{
		return $this->db->where('state_id', $state_id)->delete('state');
	}

	public function all_city()
	{
		$data = $this->db->Select('*')
						->from('city')
						->join('state', 'state.state_id = city.city_state_id', 'left')
						->get();
		return $data->result();
	}

	public function delete_city($city_id)
	{
		return $this->db->where('city_id', $city_id)->delete('city');
	}

	public function all_town()
	{
		$data = $this->db->Select('*')
						->from('town')
						->join('state', 'state.state_id = town.town_state_id', 'left')
						->get();
		return $data->result();
	}

	public function delete_town($town_id)
	{
		return $this->db->where('town_id', $town_id)->delete('town');
	}

	public function all_zones()
	{
		$data = $this->db->Select('*')
						->from('zone')
						->get();
		return $data->result();
	}

	public function delete_zone($zone_id)
	{
		return $this->db->where('zone_id', $zone_id)->delete('zone');
	}
	
	public function add_dealer($company, $email, $phone1, $phone2, $contactp, $address, $pincode, $bank, $account, $bene, $ifsc, $gst, $emp_id, $pass, $dob, $ani, $typeof)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('deal_company' , $company);
		$this->db->set('deal_contact_name' , $contactp);
		$this->db->set('deal_email' , $email);
		$this->db->set('deal_phone' , $phone1);
		$this->db->set('deal_phone2' , $phone2);
		$this->db->set('deal_address' , $address);
		$this->db->set('deal_pincode' , $pincode);
		$this->db->set('deal_account_no' , $account);
		$this->db->set('deal_bank' , $bank);
		$this->db->set('deal_bene_name' , $bene);
		$this->db->set('deal_ifsc_code' , $ifsc);
		$this->db->set('deal_gst' , $gst);
		$this->db->set('deal_emp_id' , $emp_id);
		$this->db->set('deal_datetime' , $now);
		$this->db->set('deal_pass' , $pass);
		$this->db->set('deal_status' , '1');
		$this->db->set('deal_dob' , $dob);
		$this->db->set('deal_ani' , $ani);

		$this->db->set('deal_type' , $typeof);

		$data = $this->db->insert('dealer');
		$insertId = $this->db->insert_id();
		if($data)
		{
			return $insertId;
		}
		else {
			return false;
		}
		
	}

	public function update_dealer($deal_id, $company, $email, $phone1, $phone2, $contactp, $address, $pincode, $bank, $account, $bene, $ifsc, $gst, $emp_id, $pass, $dob, $ani, $typeof)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('deal_company' , $company);
		$this->db->set('deal_contact_name' , $contactp);
		$this->db->set('deal_email' , $email);
		$this->db->set('deal_phone' , $phone1);
		$this->db->set('deal_phone2' , $phone2);
		$this->db->set('deal_address' , $address);
		$this->db->set('deal_pincode' , $pincode);
		$this->db->set('deal_account_no' , $account);
		$this->db->set('deal_bank' , $bank);
		$this->db->set('deal_bene_name' , $bene);
		$this->db->set('deal_ifsc_code' , $ifsc);
		$this->db->set('deal_gst' , $gst);
		$this->db->set('deal_emp_id' , $emp_id);
		$this->db->set('deal_datetime' , $now);
		$this->db->set('deal_pass' , $pass);
		$this->db->set('deal_status' , '1');
		$this->db->set('deal_dob' , $dob);
		$this->db->set('deal_ani' , $ani);

		$this->db->set('deal_type' , $typeof);

		$data = $this->db->where('deal_id', $deal_id)->update('dealer');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function add_dealer_zones($upload = array())
	{		
		$data = $this->db->insert_batch('dealer_zone', $upload);
		if ($data) {
			return true;
		} else {
			return false;
		}
		
	}
	public function add_dealer_states($upload = array())
	{		
		$data = $this->db->insert_batch('dealer_state', $upload);
		if ($data) {
			return true;
		} else {
			return false;
		}
		
	}
	public function add_dealer_city($upload = array())
	{		
		$data = $this->db->insert_batch('dealer_city', $upload);
		if ($data) {
			return true;
		} else {
			return false;
		}
		
	}
	public function add_dealer_town($upload = array())
	{		
		$data = $this->db->insert_batch('dealer_town', $upload);
		if ($data) {
			return true;
		} else {
			return false;
		}
		
	}

	public function view_dealer_all()
	{
		$data = $this->db->Select('*')
						->from('dealer')
						->where('deal_status' , '1')
						->order_by('deal_company', 'ASC')
						->get();
		return $data->result();
	}

	public function activate_deal($deal_id)
	{
		$this->db->set('deal_status', '1');

		$data = $this->db->where('deal_id', $deal_id)->update('dealer');
		if ($data) {
			return true;
		} else {
			return false;
		}
	}

	public function inactivate_deal($deal_id)
	{
		$this->db->set('deal_status', '0');

		$data = $this->db->where('deal_id', $deal_id)->update('dealer');
		if ($data) {
			return true;
		} else {
			return false;
		}
	}

	public function view_dealer_dist_all_active()
	{
		$data = $this->db->Select('*')
						->from('dealer')
						->where('deal_status' , '1')
						->where('deal_type !=', '3')
						->order_by('deal_company', 'ASC')
						->get();
		return $data->result();
	}

	public function view_dealer_dist_oem_all_active()
	{
		$data = $this->db->Select('*')
						->from('dealer')
						->where('deal_status' , '1')
						->order_by('deal_company', 'ASC')
						->get();
		return $data->result();
	}

	public function view_dealer_all_active()
	{
		$data = $this->db->Select('*')
						->from('dealer')
						->where('deal_status' , '1')
						->where('deal_type' , '2')
						->order_by('deal_company', 'ASC')
						->get();
		return $data->result();
	}

	public function dealer_all_active_count()
	{
		$data = $this->db->Select('*')
						->from('dealer')
						->where('deal_status' , '1')
						->where('deal_type' , '2')
						->get();
		return $data->num_rows();
	}

	public function view_distributor_all_active()
	{
		$data = $this->db->Select('*')
						->from('dealer')
						->where('deal_status' , '1')
						->where('deal_type' , '1')
						->order_by('deal_company', 'ASC')
						->get();
		return $data->result();
	}

	public function distributor_all_active_count()
	{
		$data = $this->db->Select('*')
						->from('dealer')
						->where('deal_status' , '1')
						->where('deal_type' , '1')
						->get();
		return $data->num_rows();
	}

	public function view_oem_all_active()
	{
		$data = $this->db->Select('*')
						->from('dealer')
						->where('deal_status' , '1')
						->where('deal_type' , '3')
						->get();
		return $data->result();
	}

	public function oem_all_active_count()
	{
		$data = $this->db->Select('*')
						->from('dealer')
						->where('deal_status' , '1')
						->where('deal_type' , '3')
						->get();
		return $data->num_rows();
	}

	public function view_dealer_single($deal_id)
	{
		$data = $this->db->Select('*')
						->from('dealer')
						->where('deal_status' , '1')
						->where('deal_id', $deal_id)
						->get();
		return $data->row();
	}

	public function view_dealer_zone_single($deal_id)
	{
		$data = $this->db->Select('*')
						->from('dealer_zone')
						->where('dz_dealer_id' , $deal_id)
						->join('zone' , 'zone.zone_id = dealer_zone.dz_zone_id', 'left')
						->get();
		return $data->result();
	}

	public function view_dealer_state_single($deal_id)
	{
		$data = $this->db->Select('*')
						->from('dealer_state')
						->where('ds_dealer_id' , $deal_id)
						->join('state' , 'state.state_id = dealer_state.ds_state_id', 'left')
						->get();
		return $data->result();
	}

	public function view_dealer_city_single($deal_id)
	{
		$data = $this->db->Select('*')
						->from('dealer_city')
						->where('dc_dealer_id' , $deal_id)
						->join('city' , 'city.city_id = dealer_city.dc_city_id', 'left')
						->get();
		return $data->result();
	}

	public function view_dealer_town_single($deal_id)
	{
		$data = $this->db->Select('*')
						->from('dealer_town')
						->where('dt_dealer_id' , $deal_id)
						->join('town' , 'town.town_id = dealer_town.dt_town_id', 'left')
						->get();
		return $data->result();
	}

	public function delete_single_zone_from_single_dealer($zone_id)
	{	
		$data = $this->db->where('dz_id', $zone_id)->delete('dealer_zone');
		if ($data) 
		{
			return TRUE;
		}
		else
		{
			return FALSE;
		}
	}
	public function delete_single_state_from_single_dealer($state_id)
	{	
		$data = $this->db->where('ds_id', $state_id)->delete('dealer_state');
		if ($data) 
		{
			return TRUE;
		}
		else
		{
			return FALSE;
		}
	}
	public function delete_single_city_from_single_dealer($city_id)
	{	
		$data = $this->db->where('dc_id', $city_id)->delete('dealer_city');
		if ($data) 
		{
			return TRUE;
		}
		else
		{
			return FALSE;
		}
	}

	public function delete_single_town_from_single_dealer($town_id)
	{	
		$data = $this->db->where('dt_id', $town_id)->delete('dealer_town');
		if ($data) 
		{
			return TRUE;
		}
		else
		{
			return FALSE;
		}
	}

	public function add_product_spares($spare = array())
	{
		$data = $this->db->insert_batch('product_spare', $spare);
		if ($data) {
			return true;
		} else {
			return false;
		}
	}

	public function product_spares($pro_id)
	{
		$data = $this->db->select('*')
						->from('product_spare')
						->where('ps_product_id' , $pro_id)
						->join('spares' , 'spares.spare_id = product_spare.ps_spare_id', 'left')
						->get();
		return $data->result();
	}

	public function product_spares_balance($pro_id)
	{
		$data = $this->db->select('*')
						->from('product_spare')
						->where('ps_product_id' , $pro_id)
						->join('spares' , 'spares.spare_id = product_spare.ps_spare_id', 'left')
						->join('stock_balance', 'stock_balance.sb_spare_id = spares.spare_id', 'left')
						->get();
		return $data->result();
	}


	public function add_technician($emp_id, $tech_name, $tech_phone, $tech_sp, $remark)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('tech_name' , $tech_name);
		$this->db->set('tech_phone' , $tech_phone);
		$this->db->set('tech_status' , '1');
		$this->db->set('tech_emp_id' , $emp_id);
		$this->db->set('tech_sp_id' , $tech_sp);
		$this->db->set('tech_datetime' , $now);
		$this->db->set('tech_remark', $remark);
		
		$data = $this->db->insert('technician');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function update_technician($tech_id, $emp_id, $tech_name, $tech_phone, $tech_sp, $remark)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('tech_name' , $tech_name);
		$this->db->set('tech_phone' , $tech_phone);
		$this->db->set('tech_status' , '1');
		$this->db->set('tech_emp_id' , $emp_id);
		$this->db->set('tech_sp_id' , $tech_sp);
		$this->db->set('tech_datetime' , $now);
		$this->db->set('tech_remark', $remark);
		
		$data = $this->db->where('tech_id' ,$tech_id)->update('technician');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function view_all_technician()
	{
		$data = $this->db->select('*')
						->from('technician')
						->where('tech_status' , '1')
						->join('service_provider' , 'technician.tech_sp_id = service_provider.sp_id', 'left')
						->get();
		return $data->result();
	}

	public function view_single_technician($tech_id)
	{
		$data = $this->db->select('*')
						->from('technician')
						->where('tech_status' , '1')
						->where('tech_id' , $tech_id)
						->join('service_provider' , 'technician.tech_sp_id = service_provider.sp_id', 'left')
						->get();
		return $data->row();
	}

	public function delete_technician($tech_id)
	{
		$this->db->set('tech_status' , '0');

		$data = $this->db->where('tech_id' , $tech_id)->update('technician');
		if ($data) 
		{
			return TRUE;
		}
		else
		{
			return FALSE;
		}
	}
	public function view_technician_of_service_provider($sp_id)
	{
		$data = $this->db->select('*')
						->from('technician')
						->where('tech_sp_id' , $sp_id)
						->join('service_provider' , 'technician.tech_sp_id = service_provider.sp_id', 'left')
						->get();
		return $data->result();
	}	

	public function add_single_spare_to_product($pro_id, $spare_id, $quantity, $barcode)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('ps_product_id' , $pro_id);
		$this->db->set('ps_spare_id' , $spare_id);
		$this->db->set('ps_quantity' , $quantity);
		$this->db->set('ps_code' , $barcode);
		
		$data = $this->db->insert('product_spare');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function delete_single_spare_from_product($ps_id)
	{	

		$data = $this->db->where('ps_id', $ps_id)->delete('product_spare');
		if ($data) 
		{
			return TRUE;
		}
		else
		{
			return FALSE;
		}
	}

	public function check_product_stock_balance($pro_id)
	{
		$c1 = $this->db->select_sum('pro_st_pro_quan')
						->select('pro_id, pro_code, pro_name')
						->from('product_stock')
						->join('product', 'product.pro_id = product_stock.pro_st_pro_id', 'left')
						->where('pro_st_pro_id', $pro_id)
						//->where('pro_st_date', $pro_id)
						->get();
		$c11 = $c1->row();

		//print_r($c11->pro_st_pro_quan);
		return $c11;		
	}

	public function check_product_barcode_created($product_id)
	{
		$c1 = $this->db->select('*')
						->from('barcode')
						->where('bar_pro_id', $product_id)
						//->where('bar_datetime <= ', '2023-08-01 00:00:00')
						->get();
		$c11 = $c1->num_rows();

		return $c11;
		//print_r($c11);
		//exit();
	}

	public function check_product_barcode_created_august($product_id, $date)
	{
		$c1 = $this->db->select('*')
						->from('barcode')
						->where('bar_pro_id', $product_id)
						->where('bar_datetime >=', $date)
						->get();
		$c11 = $c1->num_rows();

		return $c11;
		//print_r($c11);
		//exit();
	}

	public function product_barcode_billed($product_id, $date)
	{
		$c1 = $this->db->select('*')
						->from('barcode')
						->where('bar_pro_id', $product_id)
						->where('bar_bill', '1')
						->where('bar_datetime >=', $date)
						->get();
		$c11 = $c1->num_rows();

		return $c11;
		//print_r($c11);
		//exit();
	}

	public function check_product_barcode_created_between_dates($pro_id, $sdate, $edate)
	{
		$c1 = $this->db->select('*')
						->from('barcode')
						->where('bar_pro_id', $pro_id)
						->where('bar_datetime >=', $sdate)
						->where('bar_datetime <=', $edate)
						->get();
		$c11 = $c1->num_rows();

		return $c11;
	}

	public function check_product_barcode_created_before_dates($pro_id, $sdate, $edate)
	{
		$c1 = $this->db->select('*')
						->from('barcode')
						->where('bar_pro_id', $pro_id)
						->where('bar_datetime <=', $sdate)
						->get();
		$c11 = $c1->num_rows();

		return $c11;
	}

	public function view_items_sold_before_date($pro_id, $sdate)
	{
		$data = $this->db->select('*')
						->from('bill_items')
						->join('barcode', 'barcode.bar_id = bill_items.bi_pro_id', 'left')
						->join('product','product.pro_id = barcode.bar_pro_id', 'left')
						->where('pro_id', $pro_id)
						->where('bi_datetime <=', $sdate)
						->get();
		return $data->num_rows();
	}

	public function view_items_sold_during_date($pro_id, $sdate, $edate)
	{
		$data = $this->db->select('*')
						->from('bill_items')
						->join('barcode', 'barcode.bar_id = bill_items.bi_pro_id', 'left')
						->join('product','product.pro_id = barcode.bar_pro_id', 'left')
						->where('pro_id', $pro_id)
						->where('bi_datetime >=', $sdate)
						->where('bi_datetime <=', $edate)
						->get();
		return $data->num_rows();
	}

	

	public function get_last_barcode_id()
	{
		$data = $this->db->order_by('bar_id',"desc")
						 ->limit(1)
						 ->get('barcode')
						 ->row();
		return $data->bar_id;
	}

	public function view_all_product_barcode()
	{
		$data = $this->db->select('*')
						 ->order_by('bar_id',"desc")
						 ->join('product' , 'product.pro_id = barcode.bar_pro_id' , 'left')
						 ->join('dealer', 'dealer.deal_id = barcode.bar_deal_id', 'left')
						 ->where('bar_used', '0')
						 ->from('barcode')
						 ->limit('200')
						 ->order_by('bar_id', 'desc')
						 ->get();
		return $data->result();
	}
	public function view_all_barcodes()
	{
		$data = $this->db->select('*')
						 ->order_by('bar_id',"desc")
						 ->join('product' , 'product.pro_id = barcode.bar_pro_id' , 'left')
						 ->from('barcode')
						 ->get();
		return $data->result();
	}

	public function view_all_barcodes_limit()
	{
		$range = $this->adminmodel->view_barcode_range();

		if ($range->br_range_id == "1") {
			$sr = '0';
			$er = '10000';
		} 
		elseif ($range->br_range_id == "2") {
			$sr = '10000';
			$er = '20000';
		} 
		elseif ($range->br_range_id == "3") {
			$sr = '20000';
			$er = '30000';
		} 
		elseif ($range->br_range_id == "4") {
			$sr = '30000';
			$er = '40000';
		} 
		
		$data = $this->db->select('*')
						 ->join('product' , 'product.pro_id = barcode.bar_pro_id' , 'left')
						 ->from('barcode')
						 ->order_by('bar_id', 'ASC')
						 //->order_by('bar_bill', '0')
						 //->limit('10000')
						 ->where('bar_id >=' , $sr)
						 ->where('bar_id <=' , $er)
						 ->get();
		return $data->result();
	}

	public function view_all_product_barcode_range($start, $end)
	{
		$data = $this->db->select('*')
						 ->order_by('bar_id',"desc")
						 ->join('product' , 'product.pro_id = barcode.bar_pro_id' , 'left')
						 ->join('dealer', 'dealer.deal_id = barcode.bar_deal_id', 'left')
						 ->where('bar_used', '0')
						 ->where('bar_id >=', $start)
						 ->where('bar_id <=', $end)
						 ->from('barcode')
						 ->limit('200')
						 ->order_by('bar_id', 'desc')
						 ->get();
		return $data->result();
	}

	public function view_all_product_barcode_not_billed()
	{
		$data = $this->db->select('*')
						 ->order_by('bar_id',"desc")
						 ->join('product' , 'product.pro_id = barcode.bar_pro_id' , 'left')
						 ->join('dealer', 'dealer.deal_id = barcode.bar_deal_id', 'left')
						 ->where('bar_bill', '0')
						 ->from('barcode')
						 ->get();
		return $data->result();
	}

	public function view_all_product_barcode_used()
	{
		$data = $this->db->select('*')
						 ->order_by('bar_id',"desc")
						 ->join('product' , 'product.pro_id = barcode.bar_pro_id' , 'left')
						 ->join('dealer', 'dealer.deal_id = barcode.bar_deal_id', 'left')
						 ->where('bar_used', '1')
						 ->from('barcode')
						 ->limit('200')
						 ->order_by('bar_id', 'desc')
						 ->get();
		return $data->result();
	}

	public function search_barcode_result($query)
	{
		$data = $this->db->select('*')
						 ->order_by('bar_id',"desc")
						 ->join('product' , 'product.pro_id = barcode.bar_pro_id' , 'left')
						 ->join('dealer', 'dealer.deal_id = barcode.bar_deal_id', 'left')
						 ->from('barcode')
						 ->group_start()->like('bar_barcode' , $query)->or_like('pro_name' , $query)->group_end()
						 ->limit('10')
						 ->order_by('bar_id', 'desc')
						 ->get();
		return $data->result();
	}

	public function search_barcode_spare_result($query)
	{
		$data = $this->db->select('*')
						 ->order_by('bs_id',"desc")
						 ->join('spares' , 'spares.spare_id = barcode_spare.bs_spare_id' , 'left')
						 ->from('barcode_spare')
						 ->group_start()->like('bs_barcode' , $query)->or_like('spare_name', $query)->group_end()
						 ->limit('10')
						 ->order_by('bs_id', 'desc')
						 ->get();
		return $data->result();
	}


	public function search_transport($query)
	{
		$data = $this->db->select('*')
						 ->from('transport')
						 ->join('state', 'state.state_id = transport.t_state', 'left')
						->join('service_provider', 'service_provider.sp_id = transport.t_sp_id','left')
						->join('dealer', 'dealer.deal_id = transport.t_dis_id','left')
						->join('bill', 'bill.bill_trans_id = transport.trans_id', 'left')
						->join('dispatch_source', 'dispatch_source.ds_id = transport.t_source', 'left')
						->join('emp', 'emp.emp_id = transport.t_source', 'left')
						 ->like('trans_id' , $query)
						 ->group_start()->like('trans_id' , $query)->group_end()
						 ->limit('10')
						 ->get();
		return $data->result();
	}

	public function get_last_spare_barcode_id()
	{
		$data = $this->db->order_by('bs_id',"desc")
						 ->limit(1)
						 ->get('barcode_spare')
						 ->row();
		return $data->bs_id;
	}

	public function get_product_detail($bar_id)
	{
		$data = $this->db->select('*')	
						 ->where('bar_id', $bar_id)
						 ->get('barcode')
						 ->row();
		return $data->bar_pro_id;
	}

	public function view_product_barcode_single($bar_id)
	{
		$data = $this->db->select('*')
						 ->from('barcode')	
						 ->where('bar_id', $bar_id)
						 ->join('product', 'product.pro_id = barcode.bar_pro_id', 'left')
						 ->get();
		return $data->row();
	}

	public function view_product_by_barcode($barcode)
	{
		$data = $this->db->select('*')
						 ->from('barcode')	
						 ->where('bar_barcode', $barcode)
						 ->join('product', 'product.pro_id = barcode.bar_pro_id', 'left')
						 ->get();
		return $data->row();
	}

	public function delete_barcode($bar_id)
	{
		return $this->db->where('bar_id', $bar_id)->delete('barcode');
	}

	public function activate_barcode($bar_id)
	{
		$this->db->set('bar_status', '1');

		$data = $this->db->where('bar_id', $bar_id)->update('barcode');
		if ($data) {
			return true;
		}
	}

	public function deactivate_barcode($bar_id)
	{
		$this->db->set('bar_status', '0');

		$data = $this->db->where('bar_id', $bar_id)->update('barcode');
		if ($data) {
			return true;
		}
	}

	public function make_barcode_used($bs_id)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('bs_used', '1');
		$this->db->set('bs_use_date', $now);

		$data = $this->db->where('bs_id', $bs_id)->update('barcode_spare');
		if ($data) {
			return true;
		}
	}

	public function make_barcode_unused($bar_id)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('bar_used', '0');

		$data = $this->db->where('bar_barcode', $bar_id)->update('barcode');
		if ($data) {
			return true;
		}
	}

	public function view_barcode_range()
	{
		$data = $this->db->select('*')
						->from('barcode_range')
						->get();
		return $data->row();
	}

	public function update_barcode_range($range)
	{
		if ($range == "1") {
			$this->db->set('br_value', '0 - 10000');
		} 
		elseif ($range == "2") {
			$this->db->set('br_value', '10000 - 20000');
		} 
		elseif ($range == "3") {
			$this->db->set('br_value', '20000 - 30000');
		} 
		elseif ($range == "4") {
			$this->db->set('br_value', '30000 - 40000');
		} 

		$this->db->set('br_range_id', $range);

		$data = $this->db->where('br_id', '1')->update('barcode_range');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function make_barcode_spare_billed($bs_id)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('bs_bill', '1');
		$this->db->set('bs_use_date', $now);

		$data = $this->db->where('bs_id', $bs_id)->update('barcode_spare');
		if ($data) {
			return true;
		}
	}

	public function make_barcode_used_product($bar_id)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('bar_used', '1');

		$data = $this->db->where('bar_id', $bar_id)->update('barcode');
		if ($data) {
			return true;
		}
	}

	public function make_barcode_product_billed($bar_id)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('bar_bill', '1');

		$data = $this->db->where('bar_id', $bar_id)->update('barcode');
		if ($data) {
			return true;
		}
	}


	public function view_barcode_spare_single($bs_id)
	{
		$data = $this->db->select('*')
						 ->from('barcode_spare')	
						 ->where('bs_id', $bs_id)
						 ->join('spares', 'spares.spare_id = barcode_spare.bs_spare_id', 'left')
						 ->get();
		return $data->row();
	}

	public function view_barcode_spare_single_by_barcode($bs_barcode)
	{
		$data = $this->db->select('*')
						 ->from('barcode_spare')	
						 ->where('bs_barcode', $bs_barcode)
						 ->join('spares', 'spares.spare_id = barcode_spare.bs_spare_id', 'left')
						 ->get();
		return $data->row();
	}

	public function view_spare_detail_by_barcode($bar_id)
	{
		$data = $this->db->select('*')
						 ->from('barcode_spare')	
						 ->where('bs_bar_id', $bar_id)
						 ->join('spares', 'spares.spare_id = barcode_spare.bs_spare_id', 'left')
						 //->join('replaced_spare', 'replaced_spare.rs_new_barcode = barcode_spare.bs_barcode', 'left')
						 ->get();
		return $data->result();
	}



	public function view_spare_barcode_extra()
	{
		$data = $this->db->select('*')
						 ->from('barcode_spare')	
						 ->join('spares', 'spares.spare_id = barcode_spare.bs_spare_id', 'left')
						 ->join('replaced_spare', 'replaced_spare.rs_new_barcode = barcode_spare.bs_barcode', 'left')
						 ->where('bs_bar_id', '0')
						 ->where('bs_used', '0')
						 ->get();
		return $data->result();
	}

	public function view_spare_barcode_extra_limit($limit, $start)
	{
		$session = $this->adminmodel->view_financial_year();
		$data = $this->db->select('*')
						 ->from('barcode_spare')	
						 ->join('spares', 'spares.spare_id = barcode_spare.bs_spare_id', 'left')
						 ->join('replaced_spare', 'replaced_spare.rs_new_barcode = barcode_spare.bs_barcode', 'left')
						 ->where('bs_bar_id', '0')
						 ->where('bs_used', '0')
						 ->limit($limit, $start)
						 ->order_by('bs_id', 'DESC')
						 ->where('bs_datetime >=', $session->fy_start_date)
						 ->where('bs_datetime <=', $session->fy_end_date)
						 ->get();
		return $data->result();
	}


	public function view_spare_barcode_test_scroll($offset, $limit)
	{
		$data = $this->db->select('*')
						 ->from('barcode_spare')	
						 ->limit($limit, $offset)
						 ->order_by('bs_id', 'ASC')
						 ->get();
		return $data->result();
	}

	public function view_spare_barcode_extra_count()
	{
		$data = $this->db->select('*')
						 ->from('barcode_spare')	
						 ->where('bs_bar_id', '0')
						 ->where('bs_used', '0')
						 ->get();
		return $data->num_rows();
	}

	public function view_spare_barcode_extra_not_billed()
	{
		$data = $this->db->select('*')
						 ->from('barcode_spare')	
						 ->join('spares', 'spares.spare_id = barcode_spare.bs_spare_id', 'left')
						 ->join('replaced_spare', 'replaced_spare.rs_new_barcode = barcode_spare.bs_barcode', 'left')
						 ->where('bs_bar_id', '0')
						 ->where('bs_bill', '0')
						 ->get();
		return $data->result();
	}

	public function view_spare_barcode_extra_billed_between_dates($spare_id, $sdate, $edate)
	{
		$data = $this->db->select_sum('bs_bill')
						 ->from('barcode_spare')	
						 //->join('spares', 'spares.spare_id = barcode_spare.bs_spare_id', 'left')
						 //->join('replaced_spare', 'replaced_spare.rs_new_barcode = barcode_spare.bs_barcode', 'left')
						 ->where('bs_bar_id', '0')
						 ->where('bs_bill', '1')
						 ->where('bs_spare_id', $spare_id)
						 ->where('bs_use_date >=', $sdate)
						 ->where('bs_use_date <=', $edate)
						 ->get();
		return $data->row();
	}

	public function view_spare_barcode_extra_billed_opening($spare_id, $sdate, $edate)
	{
		$data = $this->db->select_sum('bs_bill')
						 ->from('barcode_spare')	
						 ->join('spares', 'spares.spare_id = barcode_spare.bs_spare_id', 'left')
						 ->join('replaced_spare', 'replaced_spare.rs_new_barcode = barcode_spare.bs_barcode', 'left')
						 ->where('bs_bar_id', '0')
						 ->where('bs_bill', '1')
						 ->where('bs_spare_id', $spare_id)
						 ->where('bs_use_date <', $sdate)
						 ->get();
		return $data->row();
	}

	public function view_spare_barcode_extra_billed_closing($spare_id, $sdate, $edate)
	{
		$data = $this->db->select_sum('bs_bill')
						 ->from('barcode_spare')	
						 ->join('spares', 'spares.spare_id = barcode_spare.bs_spare_id', 'left')
						 ->join('replaced_spare', 'replaced_spare.rs_new_barcode = barcode_spare.bs_barcode', 'left')
						 ->where('bs_bar_id', '0')
						 ->where('bs_bill', '1')
						 ->where('bs_spare_id', $spare_id)
						 ->where('bs_use_date >', $edate)
						 ->get();
		return $data->row();
	}

	public function view_spare_barcode_extra_used()
	{
		$data = $this->db->select('*')
						 ->from('barcode_spare')	
						 ->join('spares', 'spares.spare_id = barcode_spare.bs_spare_id', 'left')
						 ->join('replaced_spare', 'replaced_spare.rs_new_barcode = barcode_spare.bs_barcode', 'left')
						 ->where('bs_bar_id', '0')
						 ->where('bs_used', '1')
						 ->get();
		return $data->result();
	}
	public function view_spare_barcode_extra_used_count()
	{
		$data = $this->db->select('*')
						 ->from('barcode_spare')	
						 ->where('bs_bar_id', '0')
						 ->where('bs_used', '1')
						 ->get();
		return $data->num_rows();
	}

	public function view_spare_barcode_extra_used_limit($limit, $start)
	{
		$data = $this->db->select('*')
						 ->from('barcode_spare')	
						 ->join('spares', 'spares.spare_id = barcode_spare.bs_spare_id', 'left')
						 ->join('replaced_spare', 'replaced_spare.rs_new_barcode = barcode_spare.bs_barcode', 'left')
						 ->where('bs_bar_id', '0')
						 ->where('bs_used', '1')
						 ->limit($limit, $start)
						 ->get();
		return $data->result();
	}

	public function search_barcode_spare($spare_barcode)
	{
		$data = $this->db->select('*')
						 ->from('barcode_spare')	
						 ->join('spares', 'spares.spare_id = barcode_spare.bs_spare_id', 'left')
						 ->join('replaced_spare', 'replaced_spare.rs_new_barcode = barcode_spare.bs_barcode', 'left')
						 ->where('bs_barcode', $spare_barcode)
						 ->get();
		return $data->row();
	}

	public function check_spare_barcode($bar_id)
	{
		$data = $this->db->select('*')
						 ->from('barcode_spare')	
						 ->where('bs_bar_id', $bar_id)
						 ->get();
		if($data->num_rows())
		{
			return TRUE;
		}
		else
		{
			return FALSE;
		}
	}

	public function get_product_spares($pro_id)
	{
		$data = $this->db->select('*')
						 ->from('product_spare')	
						 ->where('ps_product_id', $pro_id)
						 ->get();
		return $data->result();
	}

	public function get_product_spares_for_barcode($pro_id)
	{
		$data = $this->db->select('*')
						 ->from('product_spare')	
						 ->where('ps_product_id', $pro_id)
						 ->where('ps_code','1')
						 ->get();
		return $data->result();
	}

	public function create_barcode_product($number, $upload = array())
	{		
		$data = $this->db->insert_batch('barcode', $upload);
		if ($data) {
			$first = $this->db->insert_id();
			$last = $first + $number - 1;

			$new = $this->view_all_product_barcode_range($first, $last);
			return $new;
		} else {
			return false;
		}
	}

	public function create_barcode_spare($upload = array())
	{		
		$data = $this->db->insert_batch('barcode_spare', $upload);
		if ($data) {
			return true;
		} else {
			return false;
		}
	}

	public function fetch_city_ajax($state_id)
	{
		$data = $this->db->where('city_state_id', $state_id)
				 ->from('city')
				 ->get();
		
		$output = '<option value="">Select City</option>';
		foreach($data->result() as $row)
		{
			$output .= '<option value="'.$row->city_id.'">'.$row->city_name.'</option>';
		}
		return $output;
	}

	public function fetch_town_ajax($state_id)
	{
		$data = $this->db->where('town_state_id', $state_id)
				 ->from('town')
				 ->get();
		
		$output = '<option value="">Select Town</option>';
		foreach($data->result() as $row)
		{
			$output .= '<option value="'.$row->town_id.'">'.$row->town_name.'</option>';
		}
		return $output;
	}

	public function fetch_sp_ajax($state_id, $sp_id)
	{
		$data = $this->db->where('ss_state_id', $state_id)
				 ->from('sp_state')
				 ->join('service_provider' , 'service_provider.sp_id = sp_state.ss_sp_id', 'left')
				 ->get();
		
		$output = '<option value="">Select Service Provider</option>';
		foreach($data->result() as $row)
		{
			$output .= '<option value="'.$row->sp_id.'">'.$row->sp_company.'</option>';
		}
		return $output;
	}

	public function search_customer($zone, $state, $city, $town)
 	{
 		$this->db->select('*');
 		$this->db->from('customer');
		$this->db->join('state', 'customer.cus_state = state.state_id', 'left');
 		$this->db->join('city', 'customer.cus_district = city.city_id' , 'left');
		$this->db->join('town', 'customer.cus_town = town.town_id', 'left');
 		$this->db->join('zone', 'customer.cus_zone = zone.zone_id', 'left');
		if ($zone == 0) {
			if ($town == 0) {
				if ($city == 0) {
					if ($state == 0) {
								
					}
					$this->db->like('cus_state', $state);
				}
				$this->db->group_start();
 				$this->db->like('cus_state' , $state);
 				$this->db->like('cus_district', $city);
 				$this->db->group_end();
			}
			$this->db->group_start();
 			$this->db->like('cus_state' , $state);
 			$this->db->like('cus_town', $town);
 			$this->db->group_end();
 		} 	
 		$this->db->group_start();
 		$this->db->like('cus_state' , $state);
 		$this->db->or_like('cus_town', $town);		
 		$this->db->or_like('cus_district', $city);
 		$this->db->or_like('cus_zone' , $zone);
 		$this->db->group_end();	

 		$data =	$this->db->get();	
 		return $data->result();
 	}

 	public function search_customer_by_barcode($phone)
 	{
 		$this->db->select('*');
 		$this->db->from('customer');
		$this->db->join('state', 'customer.cus_state = state.state_id', 'left');
 		$this->db->join('city', 'customer.cus_district = city.city_id' , 'left');
		$this->db->join('town', 'customer.cus_town = town.town_id', 'left');
 		$this->db->join('zone', 'customer.cus_zone = zone.zone_id', 'left');
 		$this->db->join('dealer', 'dealer.deal_id = customer.cus_dealer', 'left');
	    $this->db->group_start();
	    $this->db->like('cus_phone', $phone);
	    $this->db->or_like('cus_pro_barcode', $phone);
	    $this->db->group_end();
	    
 		$data =	$this->db->get();	
 		return $data->result();
 	}

 	public function add_production_plan($firm, $date, $product, $start_time, $end_time, $staff, $total_pro, $good_pro, $def_pro, $in_progress, $remark, $emp_id)
 	{
 		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('pp_firm' , $firm);
		$this->db->set('pp_date' , $date);
		$this->db->set('pp_pro_id' , $product);
		$this->db->set('pp_start_time' , $start_time);
		$this->db->set('pp_end_time' , $end_time);
		$this->db->set('pp_staff' , $staff);
		$this->db->set('pp_total_pro' , $total_pro);
		$this->db->set('pp_good_pro' , $good_pro);
		$this->db->set('pp_def_pro' , $def_pro);
		$this->db->set('pp_in_progress' , $in_progress);
		$this->db->set('pp_remark' , $remark);
		$this->db->set('pp_emp_id' , $emp_id);
		$this->db->set('pp_datetime' , $now);
		
		$data = $this->db->insert('production_plan');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
 	}

 	public function view_production_plan_by_emp($emp_id)
 	{
 		$data = $this->db->where('pp_emp_id', $emp_id)
				 ->from('production_plan')
				 ->join('product' , 'product.pro_id = production_plan.pp_pro_id', 'left')
				 ->join('factory' , 'factory.fac_id = production_plan.pp_pro_id', 'left')
				 ->get();
		return $data->result();
 	}

 	public function view_production_plan_all()
 	{
 		$data = $this->db->select('*')
				 ->from('production_plan')
				 ->join('product' , 'product.pro_id = production_plan.pp_pro_id', 'left')
				 ->join('factory' , 'factory.fac_id = production_plan.pp_pro_id', 'left')
				 ->get();
		return $data->result();
 	}

 	public function check_production_plan_monthly($date, $firm)
 	{
 		$check = $this->db->select('*')
 						->from('production_monthly')
 						->where('pm_month_year', $date)
 						->where('pm_firm', $firm)
 						->get();
 		if($check->num_rows())
 		{
 			return False;
 		}
 		else
 		{
	 		return TRUE;
		}
 	}

 	public function add_production_plan_monthly($date, $remark, $emp_id, $firm)
 	{
 		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('pm_month_year' , $date);
		$this->db->set('pm_remark' , $remark);
		$this->db->set('pm_emp_id' , $emp_id);
		$this->db->set('pm_firm' , $firm);
		$this->db->set('pm_datetime' , $now);
		$data = $this->db->insert('production_monthly');
		$insert_id = $this->db->insert_id();
		if($data)
		{
			return $insert_id;
		}
		else {
			return false;
		}
 	}

 	public function add_production_plan_monthly_products($upload = array())
	{		
		$data = $this->db->insert_batch('pro_mon_product', $upload);
		if ($data) {
			return true;
		} else {
			return false;
		}		
	}

	public function view_monthly_production_plan()
	{
		$data = $this->db->select('*')
						->from('production_monthly')
						->join('factory', 'factory.fac_id = production_monthly.pm_firm', 'left')
						->get();
		return $data->result();
	}

	public function view_monthly_production_plan_target($firm, $month)
	{
		$data = $this->db->select_sum('pmp_pro_quantity')
					->select('pmp_pro_id , pmp_datetime')
					->from('pro_mon_product')
					->where('pmp_firm' , $firm)
					->where('pmp_date' , $month)
					->join('product', 'pro_mon_product.pmp_pro_id = product.pro_id', 'right')
					->group_by('pmp_pro_id')					
					->get();
		/*echo "<pre>";
		print_r($data->result());
		exit();*/
		return $data->result();
	}

	public function add_new_vendor($emp_id, $company_name, $contact_name, $phone, $gst, $email, $remark, $address , $term_of_payemnt, $mode_of_payment )
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('vendor_emp_id', $emp_id);
		$this->db->set('vendor_company', $company_name);
		$this->db->set('vendor_contact_name', $contact_name);
		$this->db->set('vendor_phone', $phone);
		$this->db->set('vendor_gst', $gst);
		$this->db->set('vendor_email', $email);
		$this->db->set('vendor_remark', $remark);
		$this->db->set('vendor_address', $address);
		$this->db->set('vendor_mop', $mode_of_payment);
		$this->db->set('vendor_payment_term' , $term_of_payemnt);
		$this->db->set('vendor_timestamp', $now);

		$data = $this->db->insert('vendor');
		$insertId = $this->db->insert_id();
		if($data)
		{
			return $insertId;
		}
		else
		{
			return False;
		}	
	}

	public function add_vendor_supplies($upload = array())
	{		
		$data = $this->db->insert_batch('vendor_supplies', $upload);
		if ($data) {
			return true;
		} else {
			return false;
		}		
	}

	public function update_vendor($emp_id, $company_name, $contact_name, $phone, $gst, $email, $remark, $address , $term_of_payemnt, $mode_of_payment, $vendor_id )
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('vendor_emp_id', $emp_id);
		$this->db->set('vendor_company', $company_name);
		$this->db->set('vendor_contact_name', $contact_name);
		$this->db->set('vendor_phone', $phone);
		$this->db->set('vendor_gst', $gst);
		$this->db->set('vendor_email', $email);
		$this->db->set('vendor_remark', $remark);
		$this->db->set('vendor_address', $address);
		$this->db->set('vendor_mop', $mode_of_payment);
		$this->db->set('vendor_payment_term' , $term_of_payemnt);
		$this->db->set('vendor_timestamp', $now);

		$data = $this->db->where('vendor_id', $vendor_id)->update('vendor');

		if($data)
		{
			return TRUE;
		}
		else
		{
			return False;
		}
	}

	public function view_vendor()
	{
		$data = $this->db->select('*')
					->from('vendor')
					->order_by('vendor_company', 'ASC')
					->get();

		return $data->result();
	}
	public function view_single_vendor($vendor_id)
	{
		$data = $this->db->select('*')
					->from('vendor')
					->where('vendor_id' , $vendor_id)
					->get();

		return $data->row();
	}

	public function view_all_vendor_supplies()
	{
		$data = $this->db->select('*')
					->from('vendor_supplies')
					->join('vendor', 'vendor_supplies.vs_vendor_id = vendor.vendor_id ', 'left')
					->join('spares', 'spares.spare_id = vendor_supplies.vs_spare_id', 'left')
					->get();

		return $data->result();
	}


	public function view_vendors_of_single_spare($spare_id)
	{
		$data = $this->db->select('*')
					->from('vendor_supplies')
					->where('vs_spare_id', $spare_id)
					->join('vendor', 'vendor_supplies.vs_vendor_id = vendor.vendor_id ', 'left')
					->join('spares', 'spares.spare_id = vendor_supplies.vs_spare_id', 'left')
					->get();

		return $data->result();
	}

	public function view_single_vendor_supplies($vendor_id)
	{
		$data = $this->db->select('*')
					->from('vendor_supplies')
					->where('vs_vendor_id' , $vendor_id)
					->join('spares', 'spares.spare_id = vendor_supplies.vs_spare_id', 'left')
					->get();

		return $data->result();
	}

	public function delete_single_vendor_supply_item($vs_id)
	{
		return $this->db->where('vs_id', $vs_id)->delete('vendor_supplies');
	}

	public function fetch_vendor_items_ajax($vendor_id)
	{
		$data = $this->db->select('*')
					->from('vendor_supplies')
					->where('vs_vendor_id' , $vendor_id)
					->join('spares', 'spares.spare_id = vendor_supplies.vs_spare_id', 'left')
					->get();
		
		$output = '<p><b>Select Spare And Enter Values</b></p> <hr>
						<table class="table table-striped">
							<tr>
								<th>Spare Name</th>
								<th>Spare Price</th>
								<th>Quantity Required</th>
							</tr>';
		foreach($data->result() as $row)
		{
			$output .= '<tr>
								<td><input type="hidden" name="spare_id[]" value="'.$row->vs_spare_id.'">'.ucfirst($row->spare_name).'</td>
								<td><input type="hidden" name="spare_price[]" value="'.$row->vs_price_unit.'">Rs. '.$row->vs_price_unit.'</td>
								<td><input type="text" name="quantity[]" placeholder="Enter Quantity" class="form-control" /></td>
							</tr>
						
						';
		}

		$output .= '</table>';
		return $output;
	}

	public function add_purchase_order_for_vendor($emp_id, $date, $remark, $vendor_id)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('pb_emp_id', $emp_id);
		$this->db->set('pb_vendor_id', $vendor_id);
		$this->db->set('pb_date', $date);
		$this->db->set('pb_remark', $remark);
		$this->db->set('pb_pro_approval', '1');
		$this->db->set('pb_account_approval', '0');
		$this->db->set('pb_stock_receive', '0');
		$this->db->set('pb_status', '1');
		$this->db->set('pb_datetime', $now);

		$data = $this->db->insert('po_buy');
		$insert_id = $this->db->insert_id();
		if($data)
		{
			return $insert_id;
		}
		else {
			return false;
		}

	}

	public function add_purchase_order_for_vendor_items($upload = array())
	{		
		$data = $this->db->insert_batch('po_buy_items', $upload);
		if ($data) {
			return true;
		} else {
			return false;
		}
		
	}

	public function view_purchase_order_for_vendor()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data = $this->db->select('*')
					->from('po_buy')
					->where('pb_emp_id' , $emp_id)
					->where('pb_status' , '1')
					->order_by('pb_datetime', 'DESC')
					->join('vendor', 'vendor.vendor_id = po_buy.pb_vendor_id', 'left')
					->get();

		return $data->result();
	}

	public function view_purchase_order_for_vendor_all()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data = $this->db->select('*')
					->from('po_buy')
					->where('pb_status' , '1')
					->order_by('pb_datetime', 'DESC')
					->join('vendor', 'vendor.vendor_id = po_buy.pb_vendor_id', 'left')
					->get();

		return $data->result();
	}

	public function delete_purchase_order_for_vendor($pb_id)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('pb_status', '0');

		$data = $this->db->where('pb_id', $pb_id)->update('po_buy');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function view_purchase_order_for_vendor_single($pb_id)
	{
		$emp_id = $this->session->userdata('emp_id');
		$data = $this->db->select('*')
					->from('po_buy')
					->where('pb_id' , $pb_id)
					->where('pb_emp_id' , $emp_id)
					->where('pb_status' , '1')
					->join('vendor', 'vendor.vendor_id = po_buy.pb_vendor_id', 'left')
					->get();

		return $data->row();
	}

	public function view_purchase_order_for_vendor_single_account($pb_id)
	{
		$emp_id = $this->session->userdata('emp_id');
		$data = $this->db->select('*')
					->from('po_buy')
					->where('pb_id' , $pb_id)
					->where('pb_status' , '1')
					->join('vendor', 'vendor.vendor_id = po_buy.pb_vendor_id', 'left')
					->get();

		return $data->row();
	}

	public function view_purchase_order_for_vendor_single_items($pb_id)
	{
		$emp_id = $this->session->userdata('emp_id');
		$data = $this->db->select('*')
					->from('po_buy_items')
					->where('pbi_po_id' , $pb_id)
					->where('pbi_quantity !=' , 0)
					->join('spares', 'spares.spare_id = po_buy_items.pbi_spare_id', 'left')
					->get();

		return $data->result();
	}

	public function approve_vendor_po_account($pb_id)
	{
		$this->db->set('pb_account_approval', '1');

		$data = $this->db->where('pb_id', $pb_id)->update('po_buy');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function disapprove_vendor_po_account($pb_id)
	{
		$this->db->set('pb_account_approval', '2');

		$data = $this->db->where('pb_id', $pb_id)->update('po_buy');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}
	public function add_assets($emp_id, $name, $quantity, $value, $status, $issue_date, $valid_date, $remark)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('as_emp_id', $emp_id);
		$this->db->set('as_name', $name);
		$this->db->set('as_quantity', $quantity);
		$this->db->set('as_value', $value);
		$this->db->set('as_status', $status);
		$this->db->set('as_issue_date', $issue_date);
		$this->db->set('as_valid_till', $valid_date);
		$this->db->set('as_remark', $remark);
		$this->db->set('as_datetime', $now);

		$data = $this->db->insert('assets');
		$insert_id = $this->db->insert_id();
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function view_all_assets()
	{
		$data = $this->db->select('*')
					->from('assets')
					->join('emp', 'emp.emp_id = assets.as_emp_id', 'left')
					->get();

		return $data->result();
	}

	public function return_assets($as_id, $return_date , $remark)
	{

		$this->db->set('as_return_date', $return_date);
		$this->db->set('as_return_remark', $remark);

		$data = $this->db->where('as_id', $as_id)->update('assets');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function view_emp_salary_status($emp, $month, $year)
	{
		$data = $this->db->select('*')
					->from('salary')
					->where('sal_emp_id', $emp)
					->where('sal_month', $month)
					->where('sal_year', $year)
					->join('emp', 'emp.emp_id = salary.sal_emp_id', 'left')
					->join('job_profile' , 'job_profile.job_id = emp.emp_role', 'left')
					->get();

		if ($data->row()) {
			return $data->row();
		}
		else
		{
			return false;
		}
	}

	public function create_emp_salary($emp, $month, $year)
	{
		$data = $this->db->select('*')
					->from('emp')
					->join('job_profile' , 'job_profile.job_id = emp.emp_role', 'left')
					->where('emp_id', $emp)
					->get();
		return $data->row();
	}

	public function add_salary($emp_id, $month, $year, $basic, $da, $hra, $edu, $med, $extra, $pf, $ded, $final, $remark)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('sal_emp_id', $emp_id);
		$this->db->set('sal_month', $month);
		$this->db->set('sal_year', $year);
		$this->db->set('sal_basic', $basic);
		$this->db->set('sal_da', $da);
		$this->db->set('sal_hra', $hra);
		$this->db->set('sal_edu_all', $edu);
		$this->db->set('sal_med_all', $med);
		$this->db->set('sal_extra', $extra);
		$this->db->set('sal_pf', $pf);
		$this->db->set('sal_deduction', $ded);
		$this->db->set('sal_final', $final);
		$this->db->set('sal_remark', $remark);
		$this->db->set('sal_datetime', $now);		

		$data = $this->db->insert('salary');
		$insert_id = $this->db->insert_id();
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function view_salary()
	{
		$data = $this->db->select('*')
					->from('salary')
					->join('emp', 'emp.emp_id = salary.sal_emp_id', 'left')
					->join('job_profile' , 'job_profile.job_id = emp.emp_role', 'left')
					->get();
		if ($data) 
		{
			return $data->result();
		}
		else
		{
			return false;
		}
	}

	public function view_salary_of_emp($emp_id)
	{
		$data = $this->db->select('*')
					->from('salary')
					->join('emp', 'emp.emp_id = salary.sal_emp_id', 'left')
					->join('job_profile' , 'job_profile.job_id = emp.emp_role', 'left')
					->where('sal_emp_id', $emp_id)
					->get();
		if ($data) 
		{
			return $data->result();
		}
		else
		{
			return false;
		}
	}

	public function add_resume($name, $email, $phone, $post_app, $resume)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('res_name', $name);
		$this->db->set('res_email', $email);
		$this->db->set('res_phone', $phone);
		$this->db->set('res_pos_app', $post_app);
		$this->db->set('res_resume', $resume);
	
		$data = $this->db->insert('resume');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function view_resume()
	{
		$data = $this->db->select('*')
					->from('resume')
					->get();
		if ($data) 
		{
			return $data->result();
		}
		else
		{
			return false;
		}
	}

	public function view_production_team()
	{
		$data = $this->db->select('*')
					->from('emp')
					->where('emp_role', '37')
					->get();
		if ($data) 
		{
			return $data->result();
		}
		else
		{
			return false;
		}	
	}

	public function check_stock_before_issue($total_issue, $spare_id)
	{
		$r = $this->db->select('*')
						->from('stock_balance')
						->where('sb_spare_id', $spare_id)
						->get();
		$amt = $r->row();
		if ($amt) 
		{
			if ($amt->sb_good >= $total_issue) {
				return TRUE;
			}
			else
			{
				return False;
			}
		}
		else
		{
			return false;
		}
		

	}

	public function get_stock_balance($spare_id)
	{
		$r = $this->db->select('*')
						->from('stock_balance')
						->where('sb_spare_id', $spare_id)
						->get();
		return $r->row();

	}

	public function issue_stock($date, $firm, $product, $quantity, $emp, $issuer)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('iss_firm', $firm);
		$this->db->set('iss_issuer_id', $issuer);
		$this->db->set('iss_date', $date);
		$this->db->set('iss_emp_id', $emp);
		$this->db->set('iss_po_no', $product);
		$this->db->set('iss_quantity', $quantity);
		$this->db->set('iss_datetime', $now);

		$data = $this->db->insert('stock_issue');
		$insertId = $this->db->insert_id();
		if($data)
		{
			return $insertId;
		}
		else {
			return false;
		}
	}

	public function update_spare_stock_issued($total_issue, $spare_id)
	{
		$r = $this->db->select('*')
						->from('stock_balance')
						->where('sb_spare_id', $spare_id)
						->get();
		$amt = $r->row();
		
		$newquantity = $amt->sb_good - $total_issue;

		$this->db->set('sb_good', $newquantity);

		$data1 = $this->db->where('sb_spare_id', $spare_id)->update('stock_balance');

		if($data1)
		{
			//-------------- Update Second table ------------------
			/*$this->db->set('sb_quantity', $newquantity);
			$data2 = $this->db->where('sb_spare_id', $spare_id)->update('stock_balance');*/
			return TRUE;
		}
		else
		{
			return False;
		}
		/*
		//------------OLD 
		$r = $this->db->select('*')
						->from('spares')
						->where('spare_id', $spare_id)
						->get();
		$amt = $r->row();
		
		$newquantity = $amt->spare_stock - $total_issue;

		$this->db->set('spare_stock', $newquantity);

		$data1 = $this->db->where('spare_id', $spare_id)->update('spares');

		if($data1)
		{
			//-------------- Update Second table ------------------
			$this->db->set('sb_quantity', $newquantity);
			$data2 = $this->db->where('sb_spare_id', $spare_id)->update('stock_balance');
			return TRUE;
		}
		else
		{
			return False;
		}*/
	}

	public function add_stock_isssue_item($spare_id, $total_issue, $ins_id, $date)
	{
		$this->db->set('sii_spare_id', $spare_id);
		$this->db->set('sii_quantity', $total_issue);
		$this->db->set('sii_insert_id',  $ins_id);
		$this->db->set('sii_date', $date);


		$data = $this->db->insert('stock_issue_item');
		if ($data) {
			return TRUE;
		}
	}

	public function add_stock_isssue_item_office($spare_id, $total_issue)
	{
		$this->db->set('off_spare_id', $spare_id);
		$this->db->set('off_quantity', $total_issue);

		$data = $this->db->insert('office_stock');
		if ($data) {
			return TRUE;
		}
	}

	public function view_issued_stock()
	{
		$session = $this->adminmodel->view_financial_year();

		$data = $this->db->select('*')
					->from('stock_issue')
					->join('emp', 'emp.emp_id = stock_issue.iss_emp_id', 'left')
					->join('product', 'product.pro_id = stock_issue.iss_po_no', 'left')
					->where('iss_date >=', $session->fy_start_date)
					->where('iss_date <=', $session->fy_end_date)
					->get();
		if ($data) 
		{
			return $data->result();
		}
		else
		{
			return false;
		}		
	}

	public function view_issued_stock_bt_dates($pro_id, $date)
	{
		$data = $this->db->select_sum('iss_quantity')
					->from('stock_issue')
					//->join('emp', 'emp.emp_id = stock_issue.iss_emp_id', 'left')
					//->join('product', 'product.pro_id = stock_issue.iss_po_no', 'left')
					->where('iss_date >=', $date)
					->where('iss_po_no', $pro_id)
					->get();
		if ($data) 
		{
			return $data->row();
		}
		else
		{
			return false;
		}		
	}


	public function view_issued_stock_of_product_on_date($product, $date)
	{
		$data = $this->db->select_sum('iss_quantity')
					->from('stock_issue')
					->join('emp', 'emp.emp_id = stock_issue.iss_emp_id', 'left')
					->join('product', 'product.pro_id = stock_issue.iss_po_no', 'left')
					->where('iss_po_no', $product)
					->where('iss_date', $date)
					->get();
		if ($data) 
		{
			return $data->row();
		}
		else
		{
			return false;
		}		
	}

	public function update_date_of_stock_issue_items($iss_id)
	{
		$check = $this->db->select('*')->from('stock_issue')->where('iss_id', $iss_id)->get();
		$c = $check->row();

		$update = $this->db->select('*')->from('stock_issue_item')->where('sii_insert_id', $iss_id)->get();

		$u = $update->result();

		foreach ($u as $u) 
		{
			$this->db->set('sii_date', $c->iss_date);
			$this->db->where('sii_insert_id', $iss_id)->update('stock_issue_item');
		}
		
		return true;
	}

	public function view_issued_stock_office()
	{
		$data = $this->db->select('*')
					->from('office_stock')
					->join('spares', 'spares.spare_id = office_stock.off_spare_id', 'left')
					->get();
		if ($data) 
		{
			return $data->result();
		}
		else
		{
			return false;
		}		
	}

	public function total_spares_issued_office($spare_id)
	{
		$data = $this->db->select_sum('off_quantity')
					->from('office_stock')
					->where('off_spare_id', $spare_id)
					->join('spares', 'spares.spare_id = office_stock.off_spare_id', 'left')
					->get();
		if ($data) 
		{
			return $data->row();
		}
		else
		{
			return false;
		}
	}

	public function total_spares_issued_office_between_dates($spare_id, $sdate, $edate)
	{
		$data = $this->db->select_sum('off_quantity')
					->from('office_stock')
					->where('off_spare_id', $spare_id)
					->join('spares', 'spares.spare_id = office_stock.off_spare_id', 'left')
					->where('off_datetime >=', $sdate )
					->where('off_datetime <=', $edate)
					->get();
		if ($data) 
		{
			return $data->row();
		}
		else
		{
			return false;
		}
	}

	public function total_spares_issued_office_opening($spare_id, $sdate, $edate)
	{
		$data = $this->db->select_sum('off_quantity')
					->from('office_stock')
					->where('off_spare_id', $spare_id)
					->join('spares', 'spares.spare_id = office_stock.off_spare_id', 'left')
					->where('off_datetime <', $sdate )
					->get();
		if ($data) 
		{
			return $data->row();
		}
		else
		{
			return false;
		}
	}

	public function total_spares_issued_office_closing($spare_id, $sdate, $edate)
	{
		$data = $this->db->select_sum('off_quantity')
					->from('office_stock')
					->where('off_spare_id', $spare_id)
					->join('spares', 'spares.spare_id = office_stock.off_spare_id', 'left')
					->where('off_datetime >', $edate )
					->get();
		if ($data) 
		{
			return $data->row();
		}
		else
		{
			return false;
		}
	}

	public function view_issued_stock_not_returned()
	{
		$session = $this->adminmodel->view_financial_year();

		$data = $this->db->select('*')
					->from('stock_issue')
					->where('iss_quantity != iss_quantity_return')
					->join('product', 'product.pro_id = stock_issue.iss_po_no', 'left')
					->join('emp' , 'stock_issue.iss_emp_id = emp.emp_id', 'left')
					->where('iss_date >=', $session->fy_start_date)
					->where('iss_date <=', $session->fy_end_date)
					->get();
		if ($data) 
		{
			return $data->result();
		}
		else
		{
			return false;
		}	
	}

	public function check_product_stock_before_add($iss_id, $quantity)
	{
		$r = $this->db->select('*')
						->from('stock_issue')
						->where('iss_id', $iss_id)
						->get();
		$amt = $r->row();
		
		$newquantity = (int)$amt->iss_quantity_return + (int)$quantity;

		if($newquantity > $amt->iss_quantity)
		{
			return False;
		}
		else
		{
			return TRUE;
		}
		
	}

	public function add_product_stock($date, $iss_id, $quantity)
	{
		$r = $this->db->select('*')
						->from('stock_issue')
						->where('iss_id', $iss_id)
						->get();
		$pro = $r->row();
		$pro_id = $pro->iss_po_no;
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('pro_st_iss_id', $iss_id);
		$this->db->set('pro_st_pro_id', $pro_id);
		$this->db->set('pro_st_date', $date);
		$this->db->set('pro_st_pro_quan', $quantity);
		$this->db->set('pro_st_datetime', $now);

		$data = $this->db->insert('product_stock');

		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function update_stock_issue_return($iss_id, $quantity)
	{
		$r = $this->db->select('*')
						->from('stock_issue')
						->where('iss_id', $iss_id)
						->get();
		$amt = $r->row();
		
		$newquantity = (int)$amt->iss_quantity_return + (int)$quantity;

		$this->db->set('iss_quantity_return', $newquantity);

		$data1 = $this->db->where('iss_id', $iss_id)->update('stock_issue');

		if($data1)
		{
			return TRUE;
		}
		else
		{
			return False;
		}
	}

	public function add_stock_isssue_item_rnd($spare_id, $total_issue)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('rnd_spare_id', $spare_id);
		$this->db->set('rnd_quantity', $total_issue);
		$this->db->set('rnd_datetime', $now);

		$data = $this->db->insert('rnd_stock');
		if ($data) {
			return TRUE;
		}
	}

	public function view_issued_stock_rnd()
	{
		$data = $this->db->select('*')
					->from('rnd_stock')
					->join('spares', 'spares.spare_id = rnd_stock.rnd_spare_id', 'left')
					->get();
		if ($data) 
		{
			return $data->result();
		}
		else
		{
			return false;
		}		
	}

	public function total_spares_issued_rnd($spare_id)
	{
		$data = $this->db->select_sum('rnd_quantity')
					->from('rnd_stock')
					->where('rnd_spare_id', $spare_id)
					->join('spares', 'spares.spare_id = rnd_stock.rnd_spare_id', 'left')
					->get();
		if ($data) 
		{
			return $data->row();
		}
		else
		{
			return false;
		}
	}

	public function total_spares_issued_rnd_between_dates($spare_id, $sdate, $edate)
	{
		$data = $this->db->select_sum('rnd_quantity')
					->from('rnd_stock')
					->where('rnd_spare_id', $spare_id)
					->join('spares', 'spares.spare_id = rnd_stock.rnd_spare_id', 'left')
					->where('rnd_datetime >=', $sdate )
					->where('rnd_datetime <=', $edate)
					->get();
		if ($data) 
		{
			return $data->row();
		}
		else
		{
			return false;
		}
	}

	public function total_spares_issued_rnd_opening($spare_id, $sdate, $edate)
	{
		$data = $this->db->select_sum('rnd_quantity')
					->from('rnd_stock')
					->where('rnd_spare_id', $spare_id)
					->join('spares', 'spares.spare_id = rnd_stock.rnd_spare_id', 'left')
					->where('rnd_datetime <', $sdate)
					->get();
		if ($data) 
		{
			return $data->row();
		}
		else
		{
			return false;
		}
	}

	public function total_spares_issued_rnd_closing($spare_id, $sdate, $edate)
	{
		$data = $this->db->select_sum('rnd_quantity')
					->from('rnd_stock')
					->where('rnd_spare_id', $spare_id)
					->join('spares', 'spares.spare_id = rnd_stock.rnd_spare_id', 'left')
					->where('rnd_datetime >', $edate)
					->get();
		if ($data) 
		{
			return $data->row();
		}
		else
		{
			return false;
		}
	}

	/*public function total_spares_used_in_products()
	{
		$data = $this->db->select_sum('iss_quantity')
						->select('iss_po_no')
						->from('stock_issue')
						->group_by('iss_po_no')
						->get();
		$total = $data->result();
		foreach ($total as $data) {
			$data2 = $this->select('*')
						->from('')

		}
	}*/

	public function total_product_stock()
	{
		$data = $this->db
		                //->select_sum('pro_st_pro_quan')
						//->group_by('pro_st_pro_id')
						->select('pro_id, pro_code, pro_name')
						->from('product')
						//->join('product', 'product.pro_id = product_stock.pro_st_pro_id', 'left')
						->get();
		if($data)
		{
			return $data->result();
		}
		else
		{
			return False;
		}
	}

	public function total_product_stock_count($pro_id)
	{
		$data = $this->db
		                ->select_sum('pro_st_pro_quan')
						->from('product_stock')
						//->join('product', 'product.pro_id = product_stock.pro_st_pro_id', 'left')
						->where('pro_st_pro_id', $pro_id)
						->get();
		if($data)
		{
			return $data->row();
		}
		else
		{
			return False;
		}
	}

	public function total_product_stock_limit($limit)
	{
		$data = $this->db->select_sum('pro_st_pro_quan')
						->group_by('pro_st_pro_id')
						->select('pro_id, pro_code, pro_name')
						->from('product_stock')
						->join('product', 'product.pro_id = product_stock.pro_st_pro_id', 'left')
						->limit($limit)
						->get();
		if($data)
		{
			return $data->result();
		}
		else
		{
			return False;
		}
	}

	public function total_product_stock_of_single($pro_id)
	{
		$data = $this->db->select_sum('pro_st_pro_quan')
						->group_by('pro_st_pro_id')
						->select('pro_id, pro_code, pro_name')
						->from('product_stock')
						->join('product', 'product.pro_id = product_stock.pro_st_pro_id', 'left')
						->where('pro_id', $pro_id)
						->get();
		if($data)
		{
			return $data->row();
		}
		else
		{
			return False;
		}
	}

	public function total_product_stock_between_dates($sdate, $edate)
	{
		$data = $this->db->select_sum('pro_st_pro_quan')
						->group_by('pro_st_pro_id')
						->select('pro_id, pro_code, pro_name')
						->from('product_stock')
						->join('product', 'product.pro_id = product_stock.pro_st_pro_id', 'left')
						->where('pro_st_datetime >=', $sdate)
						->where('pro_st_datetime <=', $edate)
						->get();
		if($data)
		{
			return $data->result();
		}
		else
		{
			return False;
		}
	}

	public function total_product_stock_before_date($sdate, $pro_id)
	{
		$data = $this->db->select_sum('pro_st_pro_quan')
						//->group_by('pro_st_pro_id')
						->select('pro_id, pro_code, pro_name')
						->from('product_stock')
						->join('product', 'product.pro_id = product_stock.pro_st_pro_id', 'left')
						->where('pro_st_datetime <', $sdate)
						->where('pro_id', $pro_id)					
						->get();
		if($data)
		{
			return $data->row();
		}
		else
		{
			return False;
		}
	}

	public function add_transporter($name, $phone, $email, $address, $state, $pincode)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('trpo_name', $name);
		$this->db->set('trpo_phone', $phone);
		$this->db->set('trpo_email', $email);
		$this->db->set('trpo_address', $address);
		$this->db->set('trpo_state', $state);
		$this->db->set('trpo_pincode', $pincode);
		$this->db->set('trpo_datetime', $now);

		$data = $this->db->insert('transporter');
		$insertId = $this->db->insert_id();
		if($data)
		{
			return $insertId;
		}
		else {
			return false;
		}

	}

	public function update_transporter($trpo_id, $name, $phone, $email, $address, $state, $pincode)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('trpo_name', $name);
		$this->db->set('trpo_phone', $phone);
		$this->db->set('trpo_email', $email);
		$this->db->set('trpo_address', $address);
		$this->db->set('trpo_state', $state);
		$this->db->set('trpo_pincode', $pincode);

		$data = $this->db->where('trpo_id', $trpo_id)->update('transporter');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}

	}

	public function view_transporter_all()
	{
		$data = $this->db->select('*')
						->from('transporter')
						->join('state', 'state.state_id = transporter.trpo_state', 'left')
						->get();
		if($data)
		{
			return $data->result();
		}
		else
		{
			return False;
		}	
	}

	public function view_transporter_limit($limit)
	{
		$data = $this->db->select('*')
						->from('transporter')
						->join('state', 'state.state_id = transporter.trpo_state', 'left')
						->limit($limit)
						->get();
		if($data)
		{
			return $data->result();
		}
		else
		{
			return False;
		}	
	}

	public function view_transporter_single($trpo_id)
	{
		$data = $this->db->select('*')
						->from('transporter')
						->join('state', 'state.state_id = transporter.trpo_state', 'left')
						->where('trpo_id', $trpo_id)
						->get();
		return $data->row();
	}


	public function add_delivery_agent($name, $phone, $address)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('tda_name', $name);
		$this->db->set('tda_phone', $phone);
		$this->db->set('tda_address', $address);
		$this->db->set('tda_datetime', $now);

		$data = $this->db->insert('trans_delivery_agent');
		$insertId = $this->db->insert_id();
		if($data)
		{
			return $insertId;
		}
		else {
			return false;
		}

	}

	public function update_delivery_agent($tda_id, $name, $phone, $address)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('tda_name', $name);
		$this->db->set('tda_phone', $phone);
		$this->db->set('tda_address', $address);

		$data = $this->db->where('tda_id', $tda_id)->update('trans_delivery_agent');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}

	}

	public function view_delivery_agent_all()
	{
		$data = $this->db->select('*')
						->from('trans_delivery_agent')
						->get();
		if($data)
		{
			return $data->result();
		}
		else
		{
			return False;
		}	
	}

	public function view_delivery_agent_limit($limit)
	{
		$data = $this->db->select('*')
						->from('trans_delivery_agent')
						->limit($limit)
						->get();
		if($data)
		{
			return $data->result();
		}
		else
		{
			return False;
		}	
	}

	public function view_delivery_agent_single($del_agent_id)
	{
		$data = $this->db->select('*')
						->from('trans_delivery_agent')
						->where('tda_id', $del_agent_id)
						->get();
		return $data->row();	
	}

	public function add_transport_transporter($trans_id, $transporter, $t_trans_charge , $del_agent, $del_charge, $t_actual_dispatch_date)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('t_trans_charge', $t_trans_charge);
		$this->db->set('t_transporter', $transporter);
		$this->db->set('t_delivery_agent', $del_agent);
		$this->db->set('t_delivery_charge', $del_charge);
		

		$data = $this->db->where('trans_id', $trans_id)->update('transport');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}


	}




	public function add_product_dispatch($from, $send_to, $consignor, $consignee, $mobile, $address, $state, $pincode, $bill,$date, $trans_no, $trans_name, $transport, $himali, $labour,$transporter, $lr, $bill_to, $dis_id, $sp_id, $cartons, $remark, $source, $pay_term)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('t_lr', $lr);
		$this->db->set('t_bill_to', $bill_to);
		$this->db->set('t_from', $from);
		$this->db->set('t_to', $send_to);
		$this->db->set('t_consignor', $consignor);
		if ($bill_to == '1') {
			$this->db->set('t_consignee', '0');
			$this->db->set('t_consignee_mobile', '0');
			$this->db->set('t_address', '0');
			$this->db->set('t_state', '0');
			$this->db->set('t_pincode', '0');
			$this->db->set('t_dis', '1');
			$this->db->set('t_dis_id', $dis_id);
			$this->db->set('t_sp', '0');
			$this->db->set('t_sp_id', '0');
		} elseif ($bill_to == '2') {
			$this->db->set('t_consignee', '0');
			$this->db->set('t_consignee_mobile', '0');
			$this->db->set('t_address', '0');
			$this->db->set('t_state', '0');
			$this->db->set('t_pincode', '0');
			$this->db->set('t_dis', '0');
			$this->db->set('t_dis_id', '0');
			$this->db->set('t_sp', '1');
			$this->db->set('t_sp_id', $sp_id);
		} else {
			$this->db->set('t_consignee', $consignee);
			$this->db->set('t_consignee_mobile', $mobile);
			$this->db->set('t_address', $address);
			$this->db->set('t_state', $state);
			$this->db->set('t_pincode', $pincode);
			$this->db->set('t_dis', '0');
			$this->db->set('t_dis_id', '0');
			$this->db->set('t_sp', '0');
			$this->db->set('t_sp_id', '0');
		}
		
		
		/*$this->db->set('t_value', $bill);*/
		$this->db->set('t_date', $date);
		$this->db->set('t_truckno', $trans_no);
		$this->db->set('t_drivername', $trans_name);
		$this->db->set('t_trans_charge', $transport);
		$this->db->set('t_himali_charge', $himali);
		$this->db->set('t_labour', $labour);
		$this->db->set('t_transporter', $transporter);
		$this->db->set('t_final', '0');
		$this->db->set('t_cartons', $cartons);
		$this->db->set('t_payment_term', $pay_term);
		$this->db->set('t_remark', $remark);
		$this->db->set('t_source', $source);
		$this->db->set('t_datetime', $now);
		$this->db->set('t_status', '1');

		$data = $this->db->insert('transport');
		$insertId = $this->db->insert_id();
		if($data)
		{
			return $insertId;
		}
		else {
			return false;
		}

	}


	public function add_product_dispatch_cre($from, $send_to, $consignor, $consignee, $mobile, $address, $state, $pincode, $bill,$date, $trans_no, $trans_name, $transport, $himali, $labour,$transporter, $lr, $bill_to, $dis_id, $sp_id, $cartons, $remark, $source, $pay_term, $lead_id)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('t_lr', $lr);
		$this->db->set('t_bill_to', $bill_to);
		$this->db->set('t_from', $from);
		$this->db->set('t_to', $send_to);
		$this->db->set('t_consignor', $consignor);
		$this->db->set('t_consignee', $consignee);
		$this->db->set('t_consignee_mobile', $mobile);
		$this->db->set('t_address', $address);
		$this->db->set('t_state', $state);
		$this->db->set('t_pincode', $pincode);
		$this->db->set('t_dis', '0');
		$this->db->set('t_dis_id', '0');
		$this->db->set('t_sp', '0');
		$this->db->set('t_sp_id', '0');
		
		
		
		/*$this->db->set('t_value', $bill);*/
		$this->db->set('t_date', $date);
		$this->db->set('t_truckno', $trans_no);
		$this->db->set('t_drivername', $trans_name);
		$this->db->set('t_trans_charge', $transport);
		$this->db->set('t_himali_charge', $himali);
		$this->db->set('t_labour', $labour);
		$this->db->set('t_transporter', $transporter);
		$this->db->set('t_final', '0');
		$this->db->set('t_cartons', $cartons);
		$this->db->set('t_payment_term', $pay_term);
		$this->db->set('t_remark', $remark);
		$this->db->set('t_source', $source);
		$this->db->set('t_datetime', $now);
		$this->db->set('t_status', '1');

		$this->db->set('t_is_lead', '1');
		$this->db->set('t_lead_id', $lead_id);


		$data = $this->db->insert('transport');
		$insertId = $this->db->insert_id();
		if($data)
		{
			return $insertId;
		}
		else {
			return false;
		}

	}

	public function update_product_dispatch($trans_no, $trans_name, $transport, $himali, $labour, $transporter, $trans_id, $lr, $cartons, $remark, $source, $pay_term)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('t_lr', $lr);
		$this->db->set('t_truckno', $trans_no);
		$this->db->set('t_drivername', $trans_name);
		$this->db->set('t_trans_charge', $transport);
		$this->db->set('t_himali_charge', $himali);
		$this->db->set('t_labour', $labour);
		$this->db->set('t_transporter', $transporter);
		$this->db->set('t_final', '0');
		$this->db->set('t_cartons', $cartons);
		$this->db->set('t_payment_term', $pay_term);
		
		$this->db->set('t_source', $source);
		$this->db->set('t_datetime', $now);

		$data = $this->db->where('trans_id', $trans_id)->update('transport');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}

	}

	public function add_product_dispatch_products($upload = array())
	{		
		$data = $this->db->insert_batch('transport_product', $upload);
		if ($data) {
			return true;
		} else {
			return false;
		}
		
	}

	public function add_product_dispatch_spare($upload = array())
	{		
		$data = $this->db->insert_batch('transport_spare', $upload);
		if ($data) {
			return true;
		} else {
			return false;
		}
		
	}

	public function add_transport_product($trans_id, $tp_pro, $price, $quantity, $value)
	{
		$this->db->set('tp_trans_id', $trans_id);
		$this->db->set('tp_pro_id', $tp_pro);
		$this->db->set('tp_quan', $quantity);
		$this->db->set('tp_price', $price);
		$this->db->set('tp_value', $value);
		$data = $this->db->insert('transport_product');
		if($data)
		{
			return true;
		}
		else {
			return false;
		} 
	}

	public function update_transport_product($tp_id, $tp_pro, $price, $quantity, $value)
	{
		$this->db->set('tp_pro_id', $tp_pro);
		$this->db->set('tp_quan', $quantity);
		$this->db->set('tp_price', $price);
		$this->db->set('tp_value', $value);
		$data = $this->db->where('tp_id', $tp_id)->update('transport_product');
		if($data)
		{
			return true;
		}
		else {
			return false;
		} 
	}

	public function add_transport_spare($trans_id, $ts_spare, $price, $quantity, $value)
	{
		$this->db->set('ts_trans_id', $trans_id);
		$this->db->set('ts_spare_id', $ts_spare);
		$this->db->set('ts_quan', $quantity);
		$this->db->set('ts_price', $price);
		$this->db->set('ts_value', $value);
		$data = $this->db->insert('transport_spare');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function update_transport_spare($ts_id, $ts_spare, $price, $quantity, $value)
	{
		$this->db->set('ts_spare_id', $ts_spare);
		$this->db->set('ts_quan', $quantity);
		$this->db->set('ts_price', $price);
		$this->db->set('ts_value', $value);
		$data = $this->db->where('ts_id', $ts_id)->update('transport_spare');
		if($data)
		{
			return true;
		}
		else {
			return false;
		} 
	}

	public function update_transport_amount_new($ta_id, $bank, $cash)
	{
		$this->db->set('ta_gst_amount', $bank);
		$this->db->set('ta_cash_amount', $cash);
		
		$data = $this->db->where('ta_id', $ta_id)->update('transport_amount');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	} 

	public function delete_transport_product_item($tp_id)
	{
		return $this->db->where('tp_id', $tp_id)->delete('transport_product');
	}

	public function delete_transport_spare_item($ts_id)
	{
		return $this->db->where('ts_id', $ts_id)->delete('transport_spare');
	}

	public function complete_transport($del_note, $trans_id)
	{
		$this->db->set('t_del_note', $del_note);
		$this->db->set('t_final', '1');

		$data = $this->db->where('trans_id', $trans_id)->update('transport');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function update_transport_cartons($cartons, $trans_id)
	{
		$this->db->set('t_cartons', $cartons);
		$this->db->set('t_final', '1');

		$data = $this->db->where('trans_id', $trans_id)->update('transport');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function add_transport_amount($trans_id)
	{
		$this->db->set('ta_trans_id', $trans_id);

		$data = $this->db->insert('transport_amount');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}


	public function update_transport_amount($trans_id, $gst, $cash)
	{
		$this->db->set('ta_gst_amount', $gst);
		$this->db->set('ta_cash_amount', $cash);

		$data = $this->db->where('ta_trans_id', $trans_id)->update('transport_amount');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function view_transport_amount($trans_id)
	{
		$data = $this->db->select('*')
					->from('transport_amount')
					->where('ta_trans_id', $trans_id)
					->get();
		return $data->row();
	}




	public function view_transport_product($trans_id)
	{
		$data = $this->db->select('*')
					->from('transport_product')
					->join('product', 'product.pro_id = transport_product.tp_pro_id', 'left')
					->where('tp_trans_id', $trans_id)
					->get();
		return $data->result();
	}

	public function view_transport_product_number($trans_id)
	{
		$data = $this->db->select('*')
					->from('transport_product')
					->join('product', 'product.pro_id = transport_product.tp_pro_id', 'left')
					->where('tp_trans_id', $trans_id)
					->get();
		return $data->num_rows();
	}

	public function view_transport_product_single_row($trans_id)
	{
		$data = $this->db->select('*')
					->from('transport_product')
					->join('product', 'product.pro_id = transport_product.tp_pro_id', 'left')
					->where('tp_trans_id', $trans_id)
					->get();
		return $data->row();
	}


	public function view_transport_product_count($trans_id)
	{
		$data = $this->db->select_sum('tp_quan')
					->from('transport_product')
					->join('product', 'product.pro_id = transport_product.tp_pro_id', 'left')
					->where('tp_trans_id', $trans_id)
					->get();
		return $data->row();
	}

	public function view_transport_spare($trans_id)
	{
		$data = $this->db->select('*')
					->from('transport_spare')
					->join('spares', 'spares.spare_id = transport_spare.ts_spare_id', 'left')
					->where('ts_trans_id', $trans_id)
					->get();
		return $data->result();
	}

	public function view_transport_spare_count($trans_id)
	{
		$data = $this->db->select_sum('ts_quan')
					->from('transport_spare')
					->join('spares', 'spares.spare_id = transport_spare.ts_spare_id', 'left')
					->where('ts_trans_id', $trans_id)
					->get();
		return $data->row();
	}

	public function view_transport_product_sum($trans_id)
	{
		$data = $this->db->select_sum('tp_value')
					->from('transport_product')
					->join('product', 'product.pro_id = transport_product.tp_pro_id', 'left')
					->where('tp_trans_id', $trans_id)
					->get();
		return $data->row();
	}

	public function view_transport_spare_sum($trans_id)
	{
		$data = $this->db->select_sum('ts_value')
					->from('transport_spare')
					->where('ts_trans_id', $trans_id)
					->get();
		return $data->row();
	}



	public function remove_product_from_dispatch($bar_id)  // To be deleted from bill item table
	{
		$this->db->where('bi_pro_id', $bar_id)->delete('bill_items');
	}

	public function make_barcode_product_unbilled($bar_id)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('bar_bill', '0');
		$data = $this->db->where('bar_id', $bar_id)->update('barcode');
		if ($data) {
			return true;
		}
	}

	public function store_return_record($trans_id, $type, $sp_pro_id, $amount, $inward, $use)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('rd_trans_id', $trans_id);
		$this->db->set('rd_type', $type);
		$this->db->set('rd_product_spare_id', $sp_pro_id);
		$this->db->set('rd_amount', $amount);
		$this->db->set('rd_datetime', $now);
		$this->db->set('rd_inward', $inward);
		$this->db->set('rd_use', $use);

		$data = $this->db->insert('return_data');
		if ($data) {
			return true;
		}
		else
		{
			return false;
		}
	}

	public function view_all_return_items()
	{
		$data = $this->db->select('*')
						->from('return_data')
						->get();
		return $data->result();
	}

	public function remove_spare_from_dispatch($bs_id)  // To be deleted from bill spare table
	{
		$this->db->where('bis_spare_id', $bs_id)->delete('bill_items_spare');
	}

	public function make_barcode_spare_unbilled($bs_id)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('bs_bill', '0');
		//$this->db->set('bs_use_date', NUll);

		$data = $this->db->where('bs_id', $bs_id)->update('barcode_spare');
		if ($data) {
			return true;
		}
	}

	public function make_barcode_spare_unused($bs_barcode)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('bs_bill', '0');
		$this->db->set('bs_used', '0');

		$data = $this->db->where('bs_barcode', $bs_barcode)->update('barcode_spare');
		if ($data) {
			return true;
		}
	}

	public function final_product_dispatch($trans_id)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('t_final', '1');

		$data = $this->db->where('trans_id', $trans_id)->update('transport');
		if ($data) {
			return true;
		}
	}

	public function view_product_dispatch()
	{
		$data = $this->db->select('*')
						->from('transport')
						->join('state', 'state.state_id = transport.t_state', 'left')
						->join('service_provider', 'service_provider.sp_id = transport.t_sp_id','left')
						->join('dealer', 'dealer.deal_id = transport.t_dis_id','left')
						->join('dispatch_source', 'dispatch_source.ds_id = transport.t_source', 'left')
						->where('t_final', '0')
						->get();
		if($data)
		{
			return $data->result();
		}
		else
		{
			return False;
		}	
	}

	public function view_product_dispatch_service($sp_id)
	{
		$data = $this->db->select('*')
						->from('transport')
						->join('state', 'state.state_id = transport.t_state', 'left')
						->join('service_provider', 'service_provider.sp_id = transport.t_sp_id','left')
						->join('dealer', 'dealer.deal_id = transport.t_dis_id','left')
						->join('dispatch_source', 'dispatch_source.ds_id = transport.t_source', 'left')
						//->where('t_final', '0')
						->where('t_sp_id', $sp_id)
						->get();
		if($data)
		{
			return $data->result();
		}
		else
		{
			return False;
		}	
	}

	public function view_product_dispatch_final()
	{
		$data = $this->db->select('*')
						->from('transport')
						->join('state', 'state.state_id = transport.t_state', 'left')
						->join('service_provider', 'service_provider.sp_id = transport.t_sp_id','left')
						->join('dealer', 'dealer.deal_id = transport.t_dis_id','left')
						->join('bill', 'bill.bill_trans_id = transport.trans_id', 'left')
						->join('dispatch_source', 'dispatch_source.ds_id = transport.t_source', 'left')
						->where('t_final', '1')
						//->limit('200')
						->order_by('trans_id', 'DESC')
						->get();
		if($data)
		{
			/*echo "<pre>";
			print_r($data->result());
			exit;*/
			return $data->result();
		}
		else
		{
			return False;
		}	
	}


	public function view_sales_transport_count($emp_id, $start_date, $end_date)
	{
		$data = $this->db->select('*')
						->from('transport')
						->where('t_source', $emp_id)
						->where('t_datetime >=', $start_date)
						->where('t_datetime <=', $end_date)
						->get();
		return $data->num_rows();	
	}

	public function view_sales_transport_target_acheived($emp_id, $first_day_this_month, $last_day_this_month)
	{		
		$data = $this->db->select_sum('ta_gst_amount')
						->select_sum('ta_cash_amount')
						->from('transport')
						->join('transport_amount', 'transport_amount.ta_trans_id = transport.trans_id', 'left')
						->where('t_source', $emp_id)
						->where('t_date >=', $first_day_this_month)
						->where('t_date <=', $last_day_this_month)
						->where('t_del_note !=', null)
						->get();
		return $data->row();	
	}
	

	public function view_sales_target_acheived_in_month($first_day_this_month, $last_day_this_month)
	{		
		$data = $this->db->select_sum('ta_gst_amount')
						->select_sum('ta_cash_amount')
						->from('transport')
						->join('transport_amount', 'transport_amount.ta_trans_id = transport.trans_id', 'left')
						->where('t_date >=', $first_day_this_month)
						->where('t_date <=', $last_day_this_month)
						->get();
		
		return $data->row();	
	}

	public function view_sales_target_acheived_in_month_gst($first_day_this_month, $last_day_this_month)
	{		
		$d = $this->db->select_sum('ta_gst_amount')
						->select_sum('ta_cash_amount')
						->from('transport')
						->join('transport_amount', 'transport_amount.ta_trans_id = transport.trans_id', 'left')
						->where('t_date >=', $first_day_this_month)
						->where('t_date <=', $last_day_this_month)
						->get()->row();;
		$mta = (int)$d->ta_gst_amount + round(18/100 * (int)$d->ta_gst_amount) + (int)$d->ta_cash_amount;
		return $mta;
		
	}
	

	public function view_product_dispatch_final_single($trans_id)
	{
		$data = $this->db->select('*')
						->from('transport')
						->join('state', 'state.state_id = transport.t_state', 'left')
						->join('service_provider', 'service_provider.sp_id = transport.t_sp_id','left')
						->join('dealer', 'dealer.deal_id = transport.t_dis_id','left')
						->join('bill', 'bill.bill_trans_id = transport.trans_id', 'left')
						->join('dispatch_source', 'dispatch_source.ds_id = transport.t_source', 'left')
						->where('t_final', '1')
						//->limit('200')
						->order_by('trans_id', 'DESC')
						->where('trans_id', $trans_id)
						->get();
		if($data)
		{
			//echo "<pre>";
			//print_r($data->result());
			//exit;
			return $data->result();
		}
		else
		{
			return False;
		}	
	}

	public function view_product_dispatch_final_nocomp()
	{
		$data = $this->db->select('*')
						->from('transport')
						->join('state', 'state.state_id = transport.t_state', 'left')
						->join('service_provider', 'service_provider.sp_id = transport.t_sp_id','left')
						->join('dealer', 'dealer.deal_id = transport.t_dis_id','left')
						->join('bill', 'bill.bill_trans_id = transport.trans_id', 'left')
						->join('dispatch_source', 'dispatch_source.ds_id = transport.t_source', 'left')
						->where('t_final', '1')
						->where('t_bill_id', null)
						->order_by('trans_id', 'DESC')
						->limit('200')
						->get();
		if($data)
		{
			return $data->result();
		}
		else
		{
			return False;
		}	
	}

	public function view_product_dispatch_between_two_dates($sdate, $edate)
	{
		$data = $this->db->select('*')
						->from('transport')
						->join('state', 'state.state_id = transport.t_state', 'left')
						->join('service_provider', 'service_provider.sp_id = transport.t_sp_id','left')
						->join('dealer', 'dealer.deal_id = transport.t_dis_id','left')
						->join('bill', 'bill.bill_trans_id = transport.trans_id', 'left')
						->join('dispatch_source', 'dispatch_source.ds_id = transport.t_source', 'left')
						->where('t_final', '1')
						->where('t_date >=', $sdate )
						->where('t_date <=', $edate )
						->get();
		if($data)
		{
			return $data->result();
		}
		else
		{
			return False;
		}	
	}

	public function view_product_dispatch_between_two_dates_value($sdate, $edate)
	{
		$data = $this->db->select_sum('bill_value')
						->from('transport')
						->join('state', 'state.state_id = transport.t_state', 'left')
						->join('service_provider', 'service_provider.sp_id = transport.t_sp_id','left')
						->join('dealer', 'dealer.deal_id = transport.t_dis_id','left')
						->join('bill', 'bill.bill_trans_id = transport.trans_id', 'left')
						->join('dispatch_source', 'dispatch_source.ds_id = transport.t_source', 'left')
						->where('t_final', '1')
						->where('t_date >=', $sdate )
						->where('t_date <=', $edate )
						->get();
		if($data)
		{
			return $data->row();
		}
		else
		{
			return False;
		}	
	}

	public function view_product_dispatch_final_comp()
	{
		$data = $this->db->select('*')
						->from('transport')
						->join('state', 'state.state_id = transport.t_state', 'left')
						->join('service_provider', 'service_provider.sp_id = transport.t_sp_id','left')
						->join('dealer', 'dealer.deal_id = transport.t_dis_id','left')
						->join('bill', 'bill.bill_trans_id = transport.trans_id', 'left')
						->join('dispatch_source', 'dispatch_source.ds_id = transport.t_source', 'left')
						->where('t_final', '1')
						->where('t_bill_id !=', null)
						->order_by('trans_id', 'DESC')
						->limit('200')
						->get();
		if($data)
		{
			return $data->result();
		}
		else
		{
			return False;
		}	
	}

	public function view_product_dispatch_billed()
	{
		$data = $this->db->select('*')
						->from('transport')
						->join('state', 'state.state_id = transport.t_state', 'left')
						->join('service_provider', 'service_provider.sp_id = transport.t_sp_id','left')
						->join('transporter', 'transporter.trpo_id = transport.t_transporter', 'left')
						->join('trans_delivery_agent', 'trans_delivery_agent.tda_id = transport.t_delivery_agent', 'left')
						->join('dealer', 'dealer.deal_id = transport.t_dis_id','left')
						->join('dispatch_source', 'dispatch_source.ds_id = transport.t_source', 'left')
						->where('t_bill_id', '1')
						->get();
		if($data)
		{
			return $data->result();
		}
		else
		{
			return False;
		}	
	}

	public function view_product_dispatch_single($trans_id)
	{
		$data = $this->db->select('*')
						->from('transport')
						->where('trans_id', $trans_id)
						->join('state', 'state.state_id = transport.t_state', 'left')
						->join('transporter', 'transporter.trpo_id = transport.t_transporter', 'left')
						->join('trans_delivery_agent', 'trans_delivery_agent.tda_id = transport.t_delivery_agent', 'left')
						->join('service_provider', 'service_provider.sp_id = transport.t_sp_id','left')
						->join('dealer', 'dealer.deal_id = transport.t_dis_id','left')
						->join('dispatch_source', 'dispatch_source.ds_id = transport.t_source', 'left')
						->join('emp', 'emp.emp_id = transport.t_source', 'left')
						->get();
		if($data)
		{
			return $data->row();
		}
		else
		{
			return False;
		}	
	}

	public function create_gp_datetime($trans_id)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('t_gp_datetime', $now);

		$data = $this->db->where('trans_id', $trans_id)->update('transport');

		if ($data) {
				return TRUE;
			} else {
				return False;
			}
				
	}




	public function view_bill_of_single_distributor($dis)
	{
		$data = $this->db->select('*')
						->from('transport')
						->join('state', 'state.state_id = transport.t_state', 'left')
						->join('service_provider', 'service_provider.sp_id = transport.t_sp_id','left')
						->join('dealer', 'dealer.deal_id = transport.t_dis_id','left')
						->join('bill', 'bill.bill_trans_id = transport.trans_id', 'left')
						->join('dispatch_source', 'dispatch_source.ds_id = transport.t_source', 'left')
						->join('transporter', 'transporter.trpo_id = transport.t_transporter', 'left')
						->join('trans_delivery_agent', 'trans_delivery_agent.tda_id = transport.t_delivery_agent', 'left')
						//->where('t_final', '1')
						->where('t_dis_id', $dis )
						->get();
		if($data)
		{
			/*print_r($data->result());
			exit();*/
			return $data->result();
		}
		else
		{
			return False;
		}	
	}

	public function view_bill_of_single_sp($sp)
	{
		$data = $this->db->select('*')
						->from('transport')
						->join('state', 'state.state_id = transport.t_state', 'left')
						->join('service_provider', 'service_provider.sp_id = transport.t_sp_id','left')
						->join('dealer', 'dealer.deal_id = transport.t_dis_id','left')
						->join('bill', 'bill.bill_trans_id = transport.trans_id', 'left')
						->join('dispatch_source', 'dispatch_source.ds_id = transport.t_source', 'left')
						->join('transporter', 'transporter.trpo_id = transport.t_transporter', 'left')
						->join('trans_delivery_agent', 'trans_delivery_agent.tda_id = transport.t_delivery_agent', 'left')
						->where('t_final', '1')
						->where('t_sp_id', $sp )
						->get();
		if($data)
		{
			return $data->result();
		}
		else
		{
			return False;
		}	
	}

	

	public function delete_dispatch($trans_id)
	{
		$this->db->set('t_status', '0');
		
		$data = $this->db->where('trans_id', $trans_id)->update('transport');
		if($data)
		{
			return true;
		}
		else
		{
			return False;
		}
	}

	public function return_dispatch($trans_id)
	{
		$this->db->set('t_return', '1');

		$this->db->where('trans_id', $trans_id)->update('transport');
		return true;
	}

	public function view_products_of_transport($trans_id)
	{
		$data = $this->db->select('*')
						->from('bill_items')
						->where('bi_bill_id', $trans_id)
						->get();
		if($data)
		{
			return $data->result();
		}
		else
		{
			return False;
		}
	}

	public function view_transport_bill_items_single($trans_id, $bar_id)
	{
		$data = $this->db->select('*')
						->from('bill_items')
						->join('barcode', 'barcode.bar_id = bill_items.bi_pro_id', 'left')
						->where('bi_bill_id', $trans_id)
						->where('bi_pro_id', $bar_id)
						->get();
		
		return $data->row();
	}

	public function view_transport_product_single($trans_id, $pro_id)
	{
		$data = $this->db->select('*')
						->from('transport_product')
						->where('tp_trans_id', $trans_id)
						->where('tp_pro_id', $pro_id)
						->get();
		
		return $data->row();
	}

	public function view_transport_bill_items_spare_single($trans_id, $bs_id)
	{
		$data = $this->db->select('*')
						->from('bill_items_spare')
						->join('barcode_spare', 'barcode_spare.bs_id = bill_items_spare.bis_spare_id', 'left')
						->where('bis_bill_id', $trans_id)
						->where('bis_spare_id', $bs_id)
						->get();
		
		return $data->row();
	}

	public function view_transport_spare_single($trans_id, $spare_id)
	{
		$data = $this->db->select('*')
						->from('transport_spare')
						->where('ts_trans_id', $trans_id)
						->where('ts_spare_id', $spare_id)
						->get();
		
		return $data->row();
	}
	
	public function view_spares_of_transport($trans_id)
	{
		$data = $this->db->select('*')
						->from('bill_items_spare')
						->where('bis_bill_id', $trans_id)
						->get();
		if($data)
		{
			return $data->result();
		}
		else
		{
			return False;
		}
	}


	public function view_product_dispatch_per_transport($trans_id)
	{
		$data = $this->db->select('*')
						->from('transport_product')
						->where('tp_trans_id', $trans_id)
						->join('product', 'product.pro_id = transport_product.tp_pro_id', 'left')
						->get();
		if($data)
		{
			return $data->result();
		}
		else
		{
			return False;
		}	
	}

	public function view_product_dispatch_of_single_dealer($deal_id)
	{
		$data = $this->db->select('*')
						->from('transport')
						->join('state', 'state.state_id = transport.t_state', 'left')
						->join('service_provider', 'service_provider.sp_id = transport.t_sp_id','left')
						->join('dealer', 'dealer.deal_id = transport.t_dis_id','left')
						->join('transporter', 'transporter.trpo_id = transport.t_transporter', 'left')
						->join('trans_delivery_agent', 'trans_delivery_agent.tda_id = transport.t_delivery_agent', 'left')
						->where('t_dis_id', $deal_id)
						->get();
		if($data)
		{
			return $data->result();
		}
		else
		{
			return False;
		}	
	}


	public function add_product_gst($bi_price, $bi_id, $cgst, $sgst, $igst, $total)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('bi_price', $bi_price);
		$this->db->set('bi_cgst', $cgst);
		$this->db->set('bi_sgst', $sgst);
		$this->db->set('bi_igst', $igst);
		$this->db->set('bi_gst_price', $total);

		$data = $this->db->where('bi_id', $bi_id)->update('bill_items');
		if ($data) {
			return true;
		}
	}

	public function add_spare_gst($bis_price, $bis_id, $cgst, $sgst, $igst, $total)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('bis_price', $bis_price);
		$this->db->set('bis_cgst', $cgst);
		$this->db->set('bis_sgst', $sgst);
		$this->db->set('bis_igst', $igst);
		$this->db->set('bis_gst_price', $total);

		$data = $this->db->where('bis_id', $bis_id)->update('bill_items_spare');
		if ($data) {
			return true;
		}
	}


	public function view_cus_gri_self_open($cus_id)
	{
		$data = $this->db->select('*')
					->from('cus_grievance')
					->join('customer', 'customer.cus_id = cus_grievance.cus_gri_cus_id', 'left')
					->join('service_provider' , 'cus_grievance.cus_gri_service_pro = service_provider.sp_id', 'left')
					->where('cus_gri_cus_id' , $cus_id)
					->where('cus_gri_status' , '0')
					->order_by('cus_gri_date', 'DESC')
					->get();

		return $data->result();
	}

	public function view_cus_gri_self_closed($cus_id)
	{
		$data = $this->db->select('*')
					->from('cus_grievance')
					->join('customer', 'customer.cus_id = cus_grievance.cus_gri_cus_id', 'left')
					->join('service_provider' , 'cus_grievance.cus_gri_service_pro = service_provider.sp_id', 'left')
					->where('cus_gri_cus_id' , $cus_id)
					->where('cus_gri_status' , '1')
					->order_by('cus_gri_date', 'DESC')
					->get();

		return $data->result();
	}

	public function view_cus_gri_session($datetype, $sdate, $edate)
	{
		$d = $this->db->select('*')
					    ->from('cus_grievance')
					    ->join('customer', 'customer.cus_id = cus_grievance.cus_gri_cus_id', 'left')
					    ->join('service_provider', 'cus_grievance.cus_gri_service_pro = service_provider.sp_id', 'left')
					    ->where('cus_gri_status', '1');

					if ($datetype == '1') {
					    $this->db->where('cus_gri_date >=', $sdate);
					    $this->db->where('cus_gri_date <=', $edate);
					} else {
					    $this->db->where('cus_gri_close_date >=', $sdate);
					    $this->db->where('cus_gri_close_date <=', $edate);
					}

					// Execute query
					$d = $this->db->get();
					return $d->result();

	}

	public function view_cus_gri_session_of_service_provider($datetype, $sp_id, $sdate, $edate)
	{
		$d = $this->db->select('*')
					    ->from('cus_grievance')
					    ->join('customer', 'customer.cus_id = cus_grievance.cus_gri_cus_id', 'left')
					    ->join('service_provider', 'cus_grievance.cus_gri_service_pro = service_provider.sp_id', 'left')
					    ->where('cus_gri_service_pro', $sp_id)
					    ->where('cus_gri_status', '1');

					if ($datetype == '1') {
					    $this->db->where('cus_gri_date >=', $sdate);
					    $this->db->where('cus_gri_date <=', $edate);
					} else {
					    $this->db->where('cus_gri_close_date >=', $sdate);
					    $this->db->where('cus_gri_close_date <=', $edate);
					}

					// Execute query
					$d = $this->db->get();
					return $d->result();
	}

	public function day_planer_data()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data = $this->db->select('*')
						->from('day_plan')
						->where('dp_emp_id', $emp_id)
						->get();
		return $data->result();

	}

	public function add_event($dp_name, $start, $end)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$emp_id = $this->session->userdata('emp_id');
		$this->db->set('dp_emp_id' , $emp_id);
		$this->db->set('dp_event_name' , $dp_name);
		$this->db->set('dp_start_date', $start);
		$this->db->set('dp_end_date' , $end);
		$this->db->set('dp_datetime' , $now);
		
		$data = $this->db->insert('day_plan');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function add_daily_report($emp_id, $person, $company, $phone, $email, $day_report, $work_file, $date, $address, $timein, $timeout, $message)
	{
		$date1 = new DateTime("now");
		$curr_date = $date1->format('Y-m-d '); 
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('report_emp_id', $emp_id);
		$this->db->set('report_person', $person);
		$this->db->set('report_company', $company);
		$this->db->set('report_phone', $phone);
		$this->db->set('report_email', $email);
		$this->db->set('report_data', $day_report);
		$this->db->set('report_file', $work_file);
		$this->db->set('report_date', $date);
		$this->db->set('report_address', $address);
		$this->db->set('report_timein', $timein);
		$this->db->set('report_timeout', $timeout);
		$this->db->set('report_otp', $message );
		$this->db->set('report_otp_status', '0' );
		$this->db->set('report_datetime', $now );
		$data = $this->db->insert('reporting');
		$insertId = $this->db->insert_id();
		if ($data) {
			return $insertId;
		}
		else
		{
			return FALSE;
		}
		
	}

	public function view_daily_report_new($emp_id)
	{
		$data = $this->db->select('*')
						->from('reporting')
						->where('report_emp_id' , $emp_id)
						->order_by('report_date' , 'ASC')
						->get();
		return $data->result();
	}

	public function add_daily_report_new($emp_id, $day_report, $work_file)
	{
		$date = new DateTime("now");
		$curr_date = $date->format('Y-m-d '); 
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('report_emp_id', $emp_id);
		$this->db->set('report_data', $day_report);
		$this->db->set('report_file', $work_file);
		$this->db->set('report_date', $curr_date);
		$this->db->set('report_datetime', $now );
		$data = $this->db->insert('reporting');
		if($data)
		{
			return TRUE;
		}
		else
		{
			return False;
		}
	}

	public function view_daily_report($emp_id)
	{
		$data = $this->db->select('*')
						->from('reporting')
						->where('report_emp_id' , $emp_id)
						->order_by('report_datetime' , 'DESC')
						->get();
		return $data->result();
	}

	public function view_daily_report_all()
	{
		$data = $this->db->select('*')
						->from('reporting')
						->join('emp' , 'emp.emp_id = reporting.report_emp_id' , 'left')
						->order_by('report_datetime' , 'DESC')
						->get();
		return $data->result();
	}

	public function view_daily_report_all_last()
	{
		$data = $this->db->select('*')
						->from('reporting')
						->join('emp' , 'emp.emp_id = reporting.report_emp_id' , 'left')
						->order_by('report_datetime' , 'DESC')
						->limit('400')
						->get();
		return $data->result();
	}


	public function view_daily_report_sales()
	{
		$data = $this->db->select('*')
						->from('reporting')
						->join('emp' , 'emp.emp_id = reporting.report_emp_id' , 'left')
						->where('emp_role', '11')
						->order_by('report_date' , 'ASC')
						->get();
		return $data->result();
	}

	public function view_daily_report_date($date_start, $date_end)
	{
		$data = $this->db->select('*')
						->from('reporting')
						->where('DATE(report_datetime) >= ', $date_start)
						->where('DATE(report_datetime) <= ', $date_end )
						->join('emp' , 'emp.emp_id = reporting.report_emp_id' , 'left')
						->order_by('report_date' , 'ASC')
						->limit('300')
						->get();
		return $data->result();
	}

	public function view_daily_report_emp($emp1)
	{	
		$data = $this->db->select('*')
						->from('reporting')
						->where('report_emp_id', $emp1)
						->join('emp' , 'emp.emp_id = reporting.report_emp_id' , 'left')
						->order_by('report_date' , 'ASC')
						->get();
		return $data->result();
	}

	public function view_single_report($report_id)
	{
		$data = $this->db->select('*')
						->from('reporting')
						->where('report_id', $report_id)
						->join('emp' , 'emp.emp_id = reporting.report_emp_id' , 'left')
						->get();
		return $data->row();
	}

	public function confirm_otp($report_id, $otp)
	{
		$data = $this->db->select('*')
						->from('reporting')
						->where('report_id', $report_id)
						->join('emp' , 'emp.emp_id = reporting.report_emp_id' , 'left')
						->get();
		$report = $data->row();
		
		$otp_sent = $report->report_otp;

		/*date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
			$this->db->set('report_otp_status', '1');

			$data = $this->db->where('report_id', $report_id)->update('reporting');
			if($data)
			{
				return true;
			}
			else {
				return false;
			}*/

		if ($otp_sent == $otp) {
			date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
			$this->db->set('report_otp_status', '1');

			$data = $this->db->where('report_id', $report_id)->update('reporting');
			if($data)
			{
				return true;
			}
			else {
				return false;
			}
		}
		else
		{
			return false;
		}
		
	}



	public function add_report_reply($report_id, $mess_reply)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$this->db->set('report_reply' , $mess_reply);
		$this->db->set('report_seen', '1');

		$data = $this->db->where('report_id', $report_id)->update('reporting');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}

	}

	public function service_provider_replaced_spares($sp_id)
	{
		$data = $this->db->select('*')
						->from('replaced_spare')
						->where('rs_sp_id', $sp_id)
						->join('spares' , 'spares.spare_id = replaced_spare.rs_spare_id' , 'left')
						->get();

		return $data->result();
	}
	public function service_provider_installation_request($sp_id)
	{
		$data = $this->db->select('*')
						->from('cus_grievance')
						->where('cus_gri_service_pro', $sp_id)
						->where('cus_gri_status', '0')
						->like('cus_gri_grievance', 'Installation')
						->join('customer' , 'customer.cus_id = cus_grievance.cus_gri_cus_id' , 'left')
						->get();

		return $data->result();
	}

	public function service_provider_installed_products($sp_id)
	{
		$data = $this->db->select('*')
						->from('cus_grievance')
						->where('cus_gri_service_pro', $sp_id)
						->where('cus_gri_status', '1')
						->like('cus_gri_grievance', 'Installation')
						->join('customer' , 'customer.cus_id = cus_grievance.cus_gri_cus_id' , 'left')
						->get();

		return $data->result();
	}

	public function service_provider_not_installed_products($sp_id)
	{
		$data = $this->db->select('*')
						->from('cus_grievance')
						->where('cus_gri_service_pro', $sp_id)
						->where('cus_gri_status', '1')
						->like('cus_gri_grievance', 'Installation')
						->join('customer' , 'customer.cus_id = cus_grievance.cus_gri_cus_id' , 'left')
						->get();

		return $data->result();
	}

	public function service_provider_customers($sp_id)
	{
		$data = $this->db->select('*')
						->from('customer')
						->where('cus_service_pro', $sp_id)
						->join('city' , 'city.city_id = customer.cus_district', 'left')
				 		->join('state' , 'state.state_id = customer.cus_state', 'left')
				 		->join('town' , 'town.town_id = customer.cus_town', 'left')
				 		->join('zone' , 'zone.zone_id = customer.cus_zone', 'left')
						->get();

		return $data->result();
	}

	public function service_provider_technician($sp_id)
	{
		$data = $this->db->select('*')
						->from('technician')
						->where('tech_sp_id', $sp_id)
						->get();

		return $data->result();
	}

	public function add_stock_distributor($deal_id, $date, $product, $quantity)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('sd_deal_id' , $deal_id);
		$this->db->set('sd_date', $date);
		$this->db->set('sd_product_id', $product);
		$this->db->set('sd_quantity', $quantity);
		$this->db->set('sd_datetime', $now);

		$data = $this->db->insert('stock_dealer');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}

	}

	public function view_stock_distributor_single($deal_id)
	{
		$data = $this->db->select_sum('sd_quantity')
						->select('sd_date, stock_Dealer.sd_product_id , product.pro_name, product.pro_code')
						->from('stock_dealer')
						->where('sd_deal_id', $deal_id)
						->join('product', 'product.pro_id = stock_dealer.sd_product_id', 'left')
						->group_by('sd_product_id')
						->get();

		return $data->result();
	}

	public function view_stock_distributor_entries($deal_id)
	{
		$data = $this->db->select('*')
						->from('stock_dealer')
						->where('sd_deal_id', $deal_id)
						->join('product', 'product.pro_id = stock_dealer.sd_product_id', 'left')
						->get();

		return $data->result();
	}

	public function add_sub_distributor($deal_id, $company, $dealname, $email, $phone, $address, $pincode)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('subd_deal_id' , $deal_id);
		$this->db->set('subd_company' , $company);
		$this->db->set('subd_deal_name' , $dealname);
		$this->db->set('subd_email' , $email);
		$this->db->set('subd_phone' , $phone);
		$this->db->set('subd_address' , $address);
		$this->db->set('subd_pincode' , $pincode);
		$this->db->set('subd_datetime' , $now);

		$data = $this->db->insert('sub_dealer');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function view_sub_distributor_of_dist($deal_id)
	{
		$data = $this->db->select('*')
						->from('sub_dealer')
						->where('subd_deal_id', $deal_id)
						->get();

		return $data->result();
	}

	public function view_sub_distributor_single($subd_id)
	{
		$data = $this->db->select('*')
						->from('sub_dealer')
						->where('subd_id', $subd_id)
						->get();

		return $data->row();
	}

	public function delete_sub_distributor($deal_id)
	{
		return $this->db->where('subd_deal_id', $deal_id)->delete('sub_dealer');
	}


	public function assign_stock_to_sub_distributor($upload = array())
	{		
		$data = $this->db->insert_batch('stock_sub_dealer', $upload);
		if ($data) {
			return true;
		} else {
			return false;
		}
		
	}

	public function view_stock_of_sub_distributor($deal_id)
	{
		$data = $this->db->select_sum('ssd_quantity')
						->select('ssd_sub_dealer_id, sub_dealer.subd_deal_name , sub_dealer.subd_company, sub_dealer.subd_email, sub_dealer.subd_phone, product.pro_code, product.pro_name')
						->from('stock_sub_dealer')
						->where('ssd_deal_id', $deal_id)
						->join('product', 'product.pro_id = stock_sub_dealer.ssd_pro_id', 'left')
						->join('sub_dealer', 'sub_dealer.subd_id = stock_sub_dealer.ssd_sub_dealer_id', 'left')
						->group_by('ssd_pro_id, ssd_sub_dealer_id')
						->get();

		return $data->result();
	}

	public function view_stock_entries_sub_distributor($deal_id)
	{
		$data = $this->db->select('*')
						->from('stock_sub_dealer')
						->where('ssd_deal_id', $deal_id)
						->join('product', 'product.pro_id = stock_sub_dealer.ssd_pro_id', 'left')
						->join('sub_dealer', 'sub_dealer.subd_id = stock_sub_dealer.ssd_sub_dealer_id', 'left')
						->get();

		return $data->result();	
	}


	public function add_bill($emp_id, $date, $remark, $dist)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('bill_emp_id', $emp_id);
		$this->db->set('bill_date', $date);
		$this->db->set('bill_remark', $remark);
		$this->db->set('bill_dist', $dist);
		$this->db->set('bill_datetime', $now);
		
		$data = $this->db->insert('bill');
		$insertId = $this->db->insert_id();
		if ($data) {
			return $insertId;
		}
		else
		{
			return FALSE;
		}

	}

	public function add_bill_items($upload = array())
	{		
		$data = $this->db->insert_batch('bill_items', $upload);
		if ($data) {
			return true;
		} else {
			return false;
		}	
	}

	public function add_bill_item_single($trans_id, $bar_id)
	{	
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('bi_bill_id', $trans_id);
		$this->db->set('bi_pro_id', $bar_id);
		$this->db->set('bi_datetime', $now);

		$data = $this->db->insert('bill_items');
		if ($data) {
			return true;
		} else {
			return false;
		}	
	}

	public function remove_bill_item_single_product($bar_id)
	{	
		return $this->db->where('bi_pro_id', $bar_id)->delete('bill_items');	
	}

	public function add_bill_items_spares($upload = array())
	{		
		$data = $this->db->insert_batch('bill_items_spare', $upload);
		if ($data) {
			return true;
		} else {
			return false;
		}	
	}

	public function add_bill_item_spare_single($trans_id, $bs_id)
	{	
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('bis_bill_id', $trans_id);
		$this->db->set('bis_spare_id', $bs_id);
		$this->db->set('bis_datetime', $now);

		$data = $this->db->insert('bill_items_spare');
		if ($data) {
			return true;
		} else {
			return false;
		}	
	}

	public function remove_bill_item_single_spares($bs_id)
	{	
		return $this->db->where('bis_spare_id', $bs_id)->delete('bill_items_spare');	
	}

	public function view_all_bill()
	{
		$data = $this->db->select('*')
						->from('bill')
						->join('dealer', 'dealer.deal_id = bill.bill_dist', 'left')
						->get();
		return $data->result();
	}

	public function view_single_bill($bill_id)
	{
		$data = $this->db->select('*')
						->from('bill')
						->join('dealer', 'dealer.deal_id = bill.bill_dist', 'left')
						->join('bill_items', 'bill_items.bi_bill_id = bill.bill_id', 'left')
						->where('bill_id', $bill_id)
						->get();
		return $data->row();
	}

	public function view_single_bill_by_transport($bill_trans_id)
	{
		$data = $this->db->select('*')
						->from('bill')
						->join('dealer', 'dealer.deal_id = bill.bill_dist', 'left')
						->join('bill_items', 'bill_items.bi_bill_id = bill.bill_id', 'left')
						->where('bill_trans_id', $bill_trans_id)
						->get();
		return $data->row();
	}

	public function view_single_bill_items_individual($bill_id)
	{
		$data = $this->db->select('*')
						->from('bill_items')
						->join('barcode' , 'barcode.bar_id = bill_items.bi_pro_id', 'left')
						->join('product', 'product.pro_id = barcode.bar_pro_id', 'left')
						->where('bi_bill_id', $bill_id)
						->where('bi_pro_id !=' , '')
						->get();
		return $data->result();
	}

	public function view_single_bill_items($bill_id)
	{
		$data = $this->db->select('*')
						->from('bill_items')
						->join('barcode' , 'barcode.bar_id = bill_items.bi_pro_id', 'left')
						->join('product', 'product.pro_id = barcode.bar_pro_id', 'left')
						->where('bi_bill_id', $bill_id)
						->where('bi_pro_id !=' , '')
						//->group_by('pro_id')
						->get();
		return $data->result();
	}

	




	public function view_single_bill_item_spare($barcode)
	{
		$data = $this->db->select('*')
						->from('bill_items_spare')
						->join('barcode_spare' , 'barcode_spare.bs_id = bill_items_spare.bis_spare_id', 'left')
						->join('spares', 'spares.spare_id = barcode_spare.bs_spare_id', 'left')
						->join('transport', 'transport.trans_id = bill_items_spare.bis_bill_id', 'left')
						->join('service_provider', 'service_provider.sp_id = transport.t_sp_id','left')
						->join('dealer', 'dealer.deal_id = transport.t_dis_id','left')
						->where('bs_barcode', $barcode)
						->get();
		return $data->row();
	}

	public function search_barcode_exact_spare($query)
	{
		$data = $this->db->select('*')
						 ->join('spares' , 'spares.spare_id = barcode_spare.bs_spare_id' , 'left')
						 //->join('dealer', 'dealer.deal_id = barcode.bar_deal_id', 'left')
						 ->from('barcode_spare')
						 ->where('bs_barcode', $query)
						 ->get();
		return $data->row();
	}

	public function view_customers_by_barcode_spare($query)
	{
		$data = $this->db->select('* ')
				 ->from('replaced_spare')
				 ->join('customer', 'replaced_spare.rs_cus_id = customer.cus_id', 'left')		 
				 ->where('rs_new_barcode', $query)
				 ->get();
		if ($data) {
			return $data->row();
		} else {
			return false;
		}
	}





	public function view_single_bill_item($barcode)
	{
		$data = $this->db->select('*')
						->from('bill_items')
						->join('barcode' , 'barcode.bar_id = bill_items.bi_pro_id', 'left')
						->join('product', 'product.pro_id = barcode.bar_pro_id', 'left')
						->join('transport', 'transport.trans_id = bill_items.bi_bill_id', 'left')
						->join('service_provider', 'service_provider.sp_id = transport.t_sp_id','left')
						->join('dealer', 'dealer.deal_id = transport.t_dis_id','left')
						->where('bar_barcode', $barcode)
						->get();
		return $data->row();
	}

	public function search_barcode_exact($query)
	{
		$data = $this->db->select('*')
						 ->order_by('bar_id',"desc")
						 ->join('product' , 'product.pro_id = barcode.bar_pro_id' , 'left')
						 ->join('dealer', 'dealer.deal_id = barcode.bar_deal_id', 'left')
						 ->from('barcode')
						 ->where('bar_barcode', $query)
						 ->get();
		return $data->row();
	}

	public function search_barcode_exact_admin($query)
	{
		$data = $this->db->select('*')
						 //->order_by('bar_id',"desc")
						 ->join('product' , 'product.pro_id = barcode.bar_pro_id' , 'left')
						 //->join('dealer', 'dealer.deal_id = barcode.bar_deal_id', 'left')
						 ->from('barcode')
						 ->where('bar_barcode', $query)
						 ->get();
		return $data->row();
	}

	public function view_customers_by_barcode($query)
	{
		$data = $this->db->select('* ')
				 ->from('customer')
				 ->where('cus_status', '1')		
				 ->join('city' , 'city.city_id = customer.cus_district', 'left')
				 ->join('state' , 'state.state_id = customer.cus_state', 'left')
				 ->join('town' , 'town.town_id = customer.cus_town', 'left')
				 ->join('zone' , 'zone.zone_id = customer.cus_zone', 'left')
				 ->join('dealer', 'dealer.deal_id = customer.cus_dealer', 'left')		 
				 ->where('cus_pro_barcode', $query)
				 ->get();

		return $data->row();
	}







	public function view_single_bill_items_count($bill_id, $pro_id)
	{
		$data = $this->db->select('*')
						->from('bill_items')
						->join('barcode' , 'barcode.bar_id = bill_items.bi_pro_id', 'left')
						->join('product', 'product.pro_id = barcode.bar_pro_id', 'left')
						->where('bi_bill_id', $bill_id)
						->where('pro_id' , $pro_id)
						//->group_by('pro_id')
						->get();
		return $data->num_rows();
	}

	public function view_single_bill_items_result($bill_id, $pro_id)
	{
		$data = $this->db->select('*')
						->from('bill_items')
						->join('barcode' , 'barcode.bar_id = bill_items.bi_pro_id', 'left')
						->join('product', 'product.pro_id = barcode.bar_pro_id', 'left')
						->where('bi_bill_id', $bill_id)
						->where('pro_id' , $pro_id)
						//->group_by('pro_id')
						->get();
		return $data->result();
	}

	public function view_single_bill_items_gst_price($bill_id, $pro_id)
	{
		$data = $this->db->select_sum('bi_gst_price')
						->from('bill_items')
						->join('barcode' , 'barcode.bar_id = bill_items.bi_pro_id', 'left')
						->join('product', 'product.pro_id = barcode.bar_pro_id', 'left')
						->where('bi_bill_id', $bill_id)
						->where('pro_id' , $pro_id)
						//->group_by('pro_id')
						->get();
		return $data->row();
	}

	public function view_single_bill_items_not_billed($bill_id)
	{
		$data = $this->db->select('*')
						->from('bill_items')
						->join('barcode' , 'barcode.bar_id = bill_items.bi_pro_id', 'left')
						->join('product', 'product.pro_id = barcode.bar_pro_id', 'left')
						->where('bi_bill_id', $bill_id)
						->where('bi_pro_id !=' , '')
						->where('bi_deal_bill', NUll)
						->get();
		return $data->result();
	}

	public function view_single_bill_items_sum($trans_id)
	{
		$data = $this->db->select_sum('bi_gst_price')
						->from('bill_items')
						->where('bi_bill_id', $trans_id)
						->group_by('bi_bill_id')
						->get();
		return $data->row();
	}
	public function view_single_bill_items_spare_sum($trans_id)
	{
		$data = $this->db->select_sum('bis_gst_price')
						->from('bill_items_spare')
						->where('bis_bill_id', $trans_id)
						->group_by('bis_bill_id')
						->get();
		return $data->row();
	}

	public function view_single_bill_items_spare_individual($bill_id)
	{
		$data = $this->db->select('*')
						->from('bill_items_spare')
						->join('barcode_spare', 'bill_items_spare.bis_spare_id =  barcode_spare.bs_id', 'left')
						->join('spares', 'barcode_spare.bs_spare_id = spares.spare_id', 'left')
						->where('bis_bill_id', $bill_id)
						->where('bis_spare_id !=' , '')
						//->group_by('spare_id')
						->get();
		return $data->result();
	}

	public function view_single_bill_items_spare($bill_id)
	{
		$data = $this->db->select('*')
						->from('bill_items_spare')
						->join('barcode_spare', 'bill_items_spare.bis_spare_id =  barcode_spare.bs_id', 'left')
						->join('spares', 'barcode_spare.bs_spare_id = spares.spare_id', 'left')
						->where('bis_bill_id', $bill_id)
						->where('bis_spare_id !=' , '')
						//->group_by('spare_id')
						->get();
		return $data->result();
	}

	public function view_single_bill_items_spare_count($bis_bill_id, $spare_id)
	{
		$data = $this->db->select('*')
						->from('bill_items_spare')
						->join('barcode_spare', 'bill_items_spare.bis_spare_id =  barcode_spare.bs_id', 'left')
						->join('spares', 'barcode_spare.bs_spare_id = spares.spare_id', 'left')
						->where('bis_bill_id', $bis_bill_id)
						->where('spare_id' , $spare_id)
						//->group_by('spare_id')
						->get();


		return $data->num_rows();
	}

	public function view_single_bill_items_spare_gst_price($bis_bill_id, $spare_id)
	{
		$data = $this->db->select_sum('bis_gst_price')
						->from('bill_items_spare')
						->join('barcode_spare', 'bill_items_spare.bis_spare_id =  barcode_spare.bs_id', 'left')
						->join('spares', 'barcode_spare.bs_spare_id = spares.spare_id', 'left')
						->where('bis_bill_id', $bis_bill_id)
						->where('spare_id' , $spare_id)
						//->group_by('spare_id')
						->get();


		return $data->row();
	}

	public function view_single_bill_items_spare_result($bis_bill_id, $spare_id)
	{
		/*print_r($bis_bill_id);
		echo "string";
		*/
		$data = $this->db->select('*')
						->from('bill_items_spare')
						->join('barcode_spare', 'bill_items_spare.bis_spare_id =  barcode_spare.bs_id', 'left')
						->join('spares', 'barcode_spare.bs_spare_id = spares.spare_id', 'left')
						->where('bis_bill_id', $bis_bill_id)
						->where('spare_id' , $spare_id)
						//->group_by('spare_id')
						->get();


		return $data->result();
	}

	public function add_bill_new($trans_id, $date, $remark, $value)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('bill_trans_id', $trans_id);
		$this->db->set('bill_date', $date);
		$this->db->set('bill_remark', $remark);
		$this->db->set('bill_value', $value);
		$this->db->set('bill_datetime', $now);
		
		$data = $this->db->insert('bill');
		if ($data) {
			return TRUE;
		}
		else
		{
			return FALSE;
		}
	}

	public function add_bill_amount($bill_id, $mode, $received)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('bill_received', $received);
		$this->db->set('bill_pay_mode', $mode);		
		
		$data = $this->db->where('bill_id', $bill_id)->update('bill');
		return true;
	}

	public function add_bill_amount_record($bill_id, $mode, $received, $date)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('ba_bill_id', $bill_id);
		$this->db->set('ba_value', $received);
		$this->db->set('ba_mode', $mode);
		$this->db->set('ba_date', $date);
		$this->db->set('ba_datetime', $now);	

		$data = $this->db->insert('bill_amount');
		if ($data) {
			return TRUE;
		}
		else
		{
			return FALSE;
		}
	}

	public function view_bill_amount_record($bill_id)
	{
		$data = $this->db->Select('*')
					->from('bill_amount')
					->where('ba_bill_id', $bill_id)
					->get();
		return $data->result();
	}

	public function update_bill_status_of_transport($trans_id)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('t_bill_id', '1');

		$data = $this->db->where('trans_id', $trans_id)->update('transport');
		if ($data) {
			return TRUE;
		}
		else
		{
			return FALSE;
		}
	}

	public function delete_single_bill($bill_id)
	{
		return $this->db->where('bill_id', $bill_id)->delete('bill');
	}

	public function get_meeting_person_details($emp_id)
	{
		$data = $this->db->select('*')
						->from('reporting')
						->where('report_emp_id', $emp_id)
						->get();
		return $data->result();
	}

	public function fetch_report_ajax($report_id)
	{
		$data = $this->db->where('report_id', $report_id)
				 ->from('reporting')
				 ->get();
		$out = $data->row();
		$output = '<div class="row">
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Meeting Person</label>
                          <div class="col-sm-9" >
                            <input type="text" class="form-control" name="person" value="'.$out->report_person.'"/>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Company Name</label>
                          <div class="col-sm-9">
                            <input type="text" class="form-control" name="company" value="'.$out->report_company.'"/>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Phone Number</label>
                          <div class="col-sm-9">
                            <input type="text" class="form-control" name="phone" value="'.$out->report_phone.'"/>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Email</label>
                          <div class="col-sm-9">
                            <input type="text" class="form-control" name="email" value="'.$out->report_email.'"/>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-12">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Address</label>
                          <div class="col-sm-9">
                            <input type="text" class="form-control" name="address" value="'.$out->report_address.'"/>
                          </div>
                        </div>
                      </div>
                    </div>';

		/*$output = '<input class="form-control" value="'.$out->report_id.'">';
		*/
		return $output;
	}


	public function add_tada($ta_date, $accomodation, $food, $travel, $modes, $distance)
	{
		$emp_id = $this->session->userdata('emp_id');
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('td_emp_id', $emp_id);
		$this->db->set('td_date', $ta_date);
		$this->db->set('td_accomodation', $accomodation);
		$this->db->set('td_food', $food);
		$this->db->set('td_travel', $travel);
		$this->db->set('td_travel_mode', $modes);
		$this->db->set('td_distance', $distance);
		$this->db->set('td_datetime', $now);

		
		$data = $this->db->insert('tada');
		$insertId = $this->db->insert_id();
		if ($data) {
			return $insertId;
		}
		else
		{
			return FALSE;
		}
	}

	public function view_tada_of_emp($emp_id)
	{
		$data = $this->db->select('*')
						->from('tada')
						->where('td_emp_id', $emp_id)
						->get();
		return $data->result();
	}

	public function view_tada_all()
	{
		$data = $this->db->select('*')
						->from('tada')
						->join('emp', 'emp.emp_id = tada.td_emp_id', 'left')
						->get();
		return $data->result();
	}

	public function add_tada_reply($td_id, $td_reply)
	{
		$this->db->set('td_reply', $td_reply);

		$data = $this->db->where('td_id', $td_id)->update('tada');
		if ($data) {
			return TRUE;
		} else {
			return FALse;
		}
		
	}

	public function view_stock_low_on_count()
	{
		$data = $this->db->select('*')
						->from('spares')
						->join('stock_balance' , 'stock_balance.sb_spare_id = spares.spare_id', 'left')
						->where('spare_min_count > sb_good')
						->get();
		return $data->num_rows();
	}

	public function view_stock_low_on_count_data()
	{
		$data = $this->db->select('*')
						->from('spares')
						->join('stock_balance' , 'stock_balance.sb_spare_id = spares.spare_id', 'left')
						->where('spare_min_count > sb_good')
						->get();
		return $data->result();
	}

	public function view_attendance_report($date)
	{
		$data = $this->db->select('*')
						->from('emp')
						->join('reporting' , 'emp.emp_id = reporting.report_emp_id', 'left')
						->where('report_date', $date)
						->group_by('emp_id')
						->get();
		return $data->result();
		echo "<pre>";
		print_r($r);
		exit();
	}

	public function add_pop($pop_name, $pop_price, $pop_desc)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('pop_name', $pop_name);
		$this->db->set('pop_price', $pop_price);
		$this->db->set('pop_desc', $pop_desc);
		$this->db->set('pop_datetime', $now);
		

		$data = $this->db->insert('pop');
		if ($data) {
			return TRUE;
		}
		else
		{
			return FALSE;
		}
	}

	public function update_pop($pop_id, $pop_name, $pop_price, $pop_desc)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('pop_name', $pop_name);
		$this->db->set('pop_price', $pop_price);
		$this->db->set('pop_desc', $pop_desc);
		$this->db->set('pop_datetime', $now);
		

		$data = $this->db->where('pop_id', $pop_id)->update('pop');
		if ($data) {
			return TRUE;
		}
		else
		{
			return FALSE;
		}
	}

	public function view_pop_all()
	{
		$data = $this->db->select('*')
						->from('pop')
						->get();
		return $data->result();
	}

	public function get_single_pop($pop_id)
	{
		$data = $this->db->select('*')
						->from('pop')
						->where('pop_id', $pop_id)
						->get();
		return $data->row();
	}

	public function delete_single_pop($pop_id)
	{
		return $this->db->where('pop_id', $pop_id)->delete('pop');
	}

	public function add_pop_stock($pop_id, $pop_quan)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');

		$pre = $this->db->select('*')
						->from('pop')
						->where('pop_id', $pop_id)
						->get();
		$predata = $pre->row();

		$pre_quan = $predata->pop_stock;

		$new_quan = $pre_quan + $pop_quan;

		$this->db->set('pop_stock', $new_quan);
		
		$data = $this->db->where('pop_id', $pop_id)->update('pop');
		if ($data) {
			return TRUE;
		}
		else
		{
			return FALSE;
		}
	}

	public function add_pop_stock_entry($pop_id, $pop_quan, $pop_vendor)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');

		$this->db->set('popin_pop_id', $pop_id);
		$this->db->set('popin_from', $pop_vendor);
		$this->db->set('popin_quan', $pop_quan);
		$this->db->set('popin_datetime', $now);
		
		$data = $this->db->insert('pop_in');;
		if ($data) {
			return TRUE;
		}
		else
		{
			return FALSE;
		}
	}

	public function dispatch_pop_stock($pop_id, $pop_quan)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');

		$pre = $this->db->select('*')
						->from('pop')
						->where('pop_id', $pop_id)
						->get();
		$predata = $pre->row();

		$pre_quan = $predata->pop_stock;

		$new_quan = $pre_quan - $pop_quan;

		$this->db->set('pop_stock', $new_quan);
		
		$data = $this->db->where('pop_id', $pop_id)->update('pop');
		if ($data) {
			return TRUE;
		}
		else
		{
			return FALSE;
		}
	}

	public function dispatch_pop_stock_entry($pop_id, $pop_quan, $pop_deliver_to)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');

		$this->db->set('popout_pop_id', $pop_id);
		$this->db->set('popout_to', $pop_deliver_to);
		$this->db->set('popout_quan', $pop_quan);
		$this->db->set('popout_datetime', $now);
		
		$data = $this->db->insert('pop_out');;
		if ($data) {
			return TRUE;
		}
		else
		{
			return FALSE;
		}
	}

	public function view_dispatch_pop_stock_entry()
	{
		$data = $this->db->select('*')
						->from('pop_out')
						->join('pop', 'pop.pop_id = pop_out.popout_pop_id', 'left')
						->get();
		return $data->result();
	}

	public function total_spares_count()
	{
		$data = $this->db->select('*')->from('spares')->get();
		return $data->num_rows();
	}

	public function total_barcodes_generated()
	{
		$data = $this->db->select('*')->from('barcode')->get();
		return $data->num_rows();
	}

	public function total_vendors()
	{
		$data = $this->db->select('*')->from('vendor')->get();
		return $data->num_rows();
	}

	public function total_messaged_received($emp_id)
	{
		$data = $this->db->select('*')->from('messaging')->where('mess_receiver', $emp_id)->get();
		return $data->num_rows();
	}

	public function total_products()
	{
		$data = $this->db->select('*')->from('product')->get();
		return $data->num_rows();
	}

	public function total_distributor()
	{
		$data = $this->db->select('*')->from('dealer')->get();
		return $data->num_rows();
	}

	public function total_dispatch()
	{
		$data = $this->db->select('*')->from('transport')->get();
		return $data->num_rows();
	}
	
	public function total_resumes()
	{
		$data = $this->db->select('*')->from('resume')->get();
		return $data->num_rows();
	}

	public function total_amc()
	{
		$data = $this->db->select('*')->from('amc')->get();
		return $data->num_rows();
	}

	public function total_complaint_closed()
	{
		$data = $this->db->select('*')->from('cus_grievance')->where('cus_gri_status', '1')->get();
		return $data->num_rows();
	}

	public function new_pick_orders_count()
	{
		$session = $this->adminmodel->view_financial_year();
		$d = $this->db->select('*')
						->from('transport')
						->where('t_picklist', '0')
						->where('t_date >=', $session->fy_start_date)
						->where('t_date <=', $session->fy_end_date)
						->get();
		return $d->num_rows();
	}

	public function active_pick_orders_count()
	{
		$session = $this->adminmodel->view_financial_year();
		$d = $this->db->select('*')
						->from('transport')
						->where('t_picklist', '1')
						->where('t_active_picklist', '0')
						->where('t_date >=', $session->fy_start_date)
						->where('t_date <=', $session->fy_end_date)
						->get();
		return $d->num_rows();
	}

	public function birthdays_today_emp()
	{
		$date = new DateTime("now");
 		$curr_date = $date->format('Y-m-d '); 
		$today= date("m-d",strtotime($curr_date));
		$tom1 = date('m-d', strtotime('+1 day', strtotime($curr_date)));
		$tom2 = date('m-d', strtotime('+2 day', strtotime($curr_date)));
		$tom3 = date('m-d', strtotime('+3 day', strtotime($curr_date)));
		$tom4 = date('m-d', strtotime('+4 day', strtotime($curr_date)));
		$tom5 = date('m-d', strtotime('+5 day', strtotime($curr_date)));
		$tom6 = date('m-d', strtotime('+6 day', strtotime($curr_date)));

		$array = array('emp_dob' => $today, 'emp_dob' => $tom1);

		$query = $this->db->select('*')
		 		->from('emp')
		 		->or_like('emp_dob', $today, 'before')
		 		->or_like('emp_dob', $tom1, 'before')
		 		->or_like('emp_dob', $tom2, 'before')
		 		->or_like('emp_dob', $tom3, 'before')
		 		->or_like('emp_dob', $tom4, 'before')
		 		->or_like('emp_dob', $tom5, 'before')
		 		->or_like('emp_dob', $tom6, 'before')
		 		->order_by('emp_dob', 'DESC')
		 		->where('emp_status', '1')
		 		->get();

		 return $query->result();
		 
	}

	public function birthdays_today_emp_count()
	{
		$date = new DateTime("now");
 		$curr_date = $date->format('Y-m-d '); 
		$today= date("m-d",strtotime($curr_date));
		$tom1 = date('m-d', strtotime('+1 day', strtotime($curr_date)));
		$tom2 = date('m-d', strtotime('+2 day', strtotime($curr_date)));
		$tom3 = date('m-d', strtotime('+3 day', strtotime($curr_date)));
		$tom4 = date('m-d', strtotime('+4 day', strtotime($curr_date)));
		$tom5 = date('m-d', strtotime('+5 day', strtotime($curr_date)));
		$tom6 = date('m-d', strtotime('+6 day', strtotime($curr_date)));

		$array = array('emp_dob' => $today, 'emp_dob' => $tom1);

		$query = $this->db->select('*')
		 		->from('emp')
		 		->or_like('emp_dob', $today, 'before')
		 		->or_like('emp_dob', $tom1, 'before')
		 		->or_like('emp_dob', $tom2, 'before')
		 		->or_like('emp_dob', $tom3, 'before')
		 		->or_like('emp_dob', $tom4, 'before')
		 		->or_like('emp_dob', $tom5, 'before')
		 		->or_like('emp_dob', $tom6, 'before')
		 		->order_by('emp_dob', 'DESC')
		 		->where('emp_status', '1')
		 		->get();

		 return $query->num_rows();
		 
	}

	public function anniversary_today_emp()
	{	
		
		$date = new DateTime("now");
 		$curr_date = $date->format('Y-m-d '); 
		$today= date("m-d",strtotime($curr_date));
		$tom1 = date('m-d', strtotime('+1 day', strtotime($curr_date)));
		$tom2 = date('m-d', strtotime('+2 day', strtotime($curr_date)));
		$tom3 = date('m-d', strtotime('+3 day', strtotime($curr_date)));
		$tom4 = date('m-d', strtotime('+4 day', strtotime($curr_date)));
		$tom5 = date('m-d', strtotime('+5 day', strtotime($curr_date)));
		$tom6 = date('m-d', strtotime('+6 day', strtotime($curr_date)));
		
		$query = $this->db->select('*')
		 		->from('emp')
		 		->or_like('emp_ani', $today, 'before')
		 		->or_like('emp_ani', $tom1, 'before')
		 		->or_like('emp_ani', $tom2, 'before')
		 		->or_like('emp_ani', $tom3, 'before')
		 		->or_like('emp_ani', $tom4, 'before')
		 		->or_like('emp_ani', $tom5, 'before')
		 		->or_like('emp_ani', $tom6, 'before')
		 		->get();

		 return $query->result();
	}

	public function anniversary_today_emp_count()
	{	
		
		$date = new DateTime("now");
 		$curr_date = $date->format('Y-m-d '); 
		$today= date("m-d",strtotime($curr_date));
		$tom1 = date('m-d', strtotime('+1 day', strtotime($curr_date)));
		$tom2 = date('m-d', strtotime('+2 day', strtotime($curr_date)));
		$tom3 = date('m-d', strtotime('+3 day', strtotime($curr_date)));
		$tom4 = date('m-d', strtotime('+4 day', strtotime($curr_date)));
		$tom5 = date('m-d', strtotime('+5 day', strtotime($curr_date)));
		$tom6 = date('m-d', strtotime('+6 day', strtotime($curr_date)));
		
		$query = $this->db->select('*')
		 		->from('emp')
		 		->or_like('emp_ani', $today, 'before')
		 		->or_like('emp_ani', $tom1, 'before')
		 		->or_like('emp_ani', $tom2, 'before')
		 		->or_like('emp_ani', $tom3, 'before')
		 		->or_like('emp_ani', $tom4, 'before')
		 		->or_like('emp_ani', $tom5, 'before')
		 		->or_like('emp_ani', $tom6, 'before')
		 		->get();

		 return $query->num_rows();
	}

	public function birthdays_today_customer()
	{
		$date = new DateTime("now");
 		$curr_date = $date->format('Y-m-d '); 
		$today= date("m-d",strtotime($curr_date));
		$tom1 = date('m-d', strtotime('+1 day', strtotime($curr_date)));
		$tom2 = date('m-d', strtotime('+2 day', strtotime($curr_date)));
		$tom3 = date('m-d', strtotime('+3 day', strtotime($curr_date)));
		$tom4 = date('m-d', strtotime('+4 day', strtotime($curr_date)));
		$tom5 = date('m-d', strtotime('+5 day', strtotime($curr_date)));
		$tom6 = date('m-d', strtotime('+6 day', strtotime($curr_date)));

		$array = array('cus_dob' => $today, 'cus_dob' => $tom1);

		$query = $this->db->select('*')
		 		->from('customer')
		 		->or_like('cus_dob', $today, 'before')
		 		->or_like('cus_dob', $tom1, 'before')
		 		->or_like('cus_dob', $tom2, 'before')
		 		->or_like('cus_dob', $tom3, 'before')
		 		->or_like('cus_dob', $tom4, 'before')
		 		->or_like('cus_dob', $tom5, 'before')
		 		->or_like('cus_dob', $tom6, 'before')
		 		->order_by('cus_dob', 'DESC')
		 		->get();

		 return $query->result();
		 
	}

	public function birthdays_today_customer_count()
	{
		$date = new DateTime("now");
 		$curr_date = $date->format('Y-m-d '); 
		$today= date("m-d",strtotime($curr_date));
		$tom1 = date('m-d', strtotime('+1 day', strtotime($curr_date)));
		$tom2 = date('m-d', strtotime('+2 day', strtotime($curr_date)));
		$tom3 = date('m-d', strtotime('+3 day', strtotime($curr_date)));
		$tom4 = date('m-d', strtotime('+4 day', strtotime($curr_date)));
		$tom5 = date('m-d', strtotime('+5 day', strtotime($curr_date)));
		$tom6 = date('m-d', strtotime('+6 day', strtotime($curr_date)));

		$array = array('cus_dob' => $today, 'cus_dob' => $tom1);

		$query = $this->db->select('*')
		 		->from('customer')
		 		->or_like('cus_dob', $today, 'before')
		 		->or_like('cus_dob', $tom1, 'before')
		 		->or_like('cus_dob', $tom2, 'before')
		 		->or_like('cus_dob', $tom3, 'before')
		 		->or_like('cus_dob', $tom4, 'before')
		 		->or_like('cus_dob', $tom5, 'before')
		 		->or_like('cus_dob', $tom6, 'before')
		 		->order_by('cus_dob', 'DESC')
		 		->get();

		 return $query->num_rows();
		 
	}

	public function anniversary_today_customer()
	{	
		
		$date = new DateTime("now");
 		$curr_date = $date->format('Y-m-d '); 
		$today= date("m-d",strtotime($curr_date));
		$tom1 = date('m-d', strtotime('+1 day', strtotime($curr_date)));
		$tom2 = date('m-d', strtotime('+2 day', strtotime($curr_date)));
		$tom3 = date('m-d', strtotime('+3 day', strtotime($curr_date)));
		$tom4 = date('m-d', strtotime('+4 day', strtotime($curr_date)));
		$tom5 = date('m-d', strtotime('+5 day', strtotime($curr_date)));
		$tom6 = date('m-d', strtotime('+6 day', strtotime($curr_date)));
		
		$query = $this->db->select('*')
		 		->from('customer')
		 		->or_like('cus_ani', $today, 'before')
		 		->or_like('cus_ani', $tom1, 'before')
		 		->or_like('cus_ani', $tom2, 'before')
		 		->or_like('cus_ani', $tom3, 'before')
		 		->or_like('cus_ani', $tom4, 'before')
		 		->or_like('cus_ani', $tom5, 'before')
		 		->or_like('cus_ani', $tom6, 'before')
		 		->get();

		 return $query->result();
	}

	public function anniversary_today_customer_count()
	{	
		
		$date = new DateTime("now");
 		$curr_date = $date->format('Y-m-d '); 
		$today= date("m-d",strtotime($curr_date));
		$tom1 = date('m-d', strtotime('+1 day', strtotime($curr_date)));
		$tom2 = date('m-d', strtotime('+2 day', strtotime($curr_date)));
		$tom3 = date('m-d', strtotime('+3 day', strtotime($curr_date)));
		$tom4 = date('m-d', strtotime('+4 day', strtotime($curr_date)));
		$tom5 = date('m-d', strtotime('+5 day', strtotime($curr_date)));
		$tom6 = date('m-d', strtotime('+6 day', strtotime($curr_date)));
		
		$query = $this->db->select('*')
		 		->from('customer')
		 		->or_like('cus_ani', $today, 'before')
		 		->or_like('cus_ani', $tom1, 'before')
		 		->or_like('cus_ani', $tom2, 'before')
		 		->or_like('cus_ani', $tom3, 'before')
		 		->or_like('cus_ani', $tom4, 'before')
		 		->or_like('cus_ani', $tom5, 'before')
		 		->or_like('cus_ani', $tom6, 'before')
		 		->get();

		 return $query->num_rows();
	}

	public function add_catalogue($name, $detail, $catalogue)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('calo_name', $name);
		$this->db->set('calo_description', $detail);
		$this->db->set('calo_file', $catalogue);
		$this->db->set('calo_datetime', $now);

		$data = $this->db->insert('catalogue');
		if($data)
		{
			return TRUE;
		}
		else
		{
			return False;
		}
	}

	public function view_catalogue()
	{
		$data = $this->db->select('*')
						->from('catalogue')
						->get();
		return $data->result();
	}

	public function delete_catalogue($calo_id)
	{
		return $this->db->where('calo_id', $calo_id)->delete('catalogue');
	}

	public function view_content()
	{
		$data = $this->db->select('*')
						->from('content')
						->get();
		return $data->result();
	}

	public function view_single_content($cont_id)
	{
		$data = $this->db->select('*')
						->from('content')
						->where('cont_id', $cont_id)
						->get();
		return $data->row();
	}

	public function edit_content($cont_id, $title, $data)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('cont_title', $title);
		$this->db->set('cont_data', $data);
		$this->db->set('cont_datetime', $now);

		$data = $this->db->where('cont_id', $cont_id)->update('content');
		if($data)
		{
			return TRUE;
		}
		else
		{
			return False;
		}
	}

	public function view_sales_attendance()
	{
		$data = $this->db->select('*')
						->from('reporting')
						->group_by('report_emp_id')
						->get();
		echo "<pre>";
		print_r($data->result());
		exit();
	}

	public function add_target($emp_id)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('tar_emp_id', $emp_id);
		$this->db->set('tar_value', '5');
		$this->db->set('tar_date', $now);

		$data = $this->db->insert('targets');
		if ($data) {
			return true;
		} else {
			return false;
		}
		
	}

	public function view_attendance_is_marked($emp_id, $att_date)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d 00:00:00');
		$date = new DateTime("now");
		$dd = strtotime($att_date);
		$y = date('Y', $dd);
		$m = date('m', $dd);
		$d = date('d', $dd);
		$start = $date->format('Y-m-d'); 
		/*$y = date('Y');
		$m = date('m');
		$d = date('d');*/


		$where = "attendance_year = $y AND attendance_month = $m AND atten_emp_id = $emp_id";
		$data = $this->db->select('*')
						->from('attendance')
						->where($where)
						->get();
		if(!$data->num_rows())
		{
			$this->db->set('attendance_year', $y);
			$this->db->set('attendance_month', $m);
			$this->db->set('atten_emp_id', $emp_id);
			$d3 = $this->db->insert('attendance');

			if ($d3) {
				echo "Insert";
			} else {
				
			}
		}
		else
		{
						
		}

			/////////////////// Creating of attendance by number of reports start //////////////////////////
			$d2 = $this->db->select('*')
						->from('attendance')
						->where($where)
						->get();
			$d4 = $d2->row();

			$feild = 'a'.$d;

			

			if ($this->db->field_exists($feild, 'attendance')) 
			{
				$c = $this->db->select($feild)
							->from('attendance')
							->where($where)
							->get();
				$cc = $c->row();
				
				/*print_r($cc);
			exit();*/
				if ($cc->$feild == NUll OR $cc->$feild == '0') {

					$reports = $this->db->select('*')
										->from('reporting')
										->where('report_emp_id', $emp_id )
										->where('DATE(report_datetime)', $att_date)
										->get();
					$submits = $reports->num_rows();
					/*print_r($submits);exit();*/
					$this->db->set($feild, $submits);
					$this->db->where($where)->update('attendance');

				} else {
					
				}
				
			} 
			else 
			{
			}
			/////////////////// Creating of attendance by number of reports end //////////////////////////


	}

	public function view_attendance($y, $m)
	{
		$where = "attendance_year = $y AND attendance_month = $m ";
		$data = $this->db->select()
						->from('attendance')
						->where($where)
						->join('emp' , 'emp.emp_id = attendance.atten_emp_id', 'left')
						->join('job_profile', 'emp.emp_role = job_profile.job_id', 'left')
						->join('targets', 'targets.tar_emp_id = emp.emp_id', 'left')
						->get();
		return $data->result();
	}

	public function view_attendance_single_emp($y, $m, $emp_id)
	{
		$where = "attendance_year = $y AND attendance_month = $m AND atten_emp_id = $emp_id";
		$data = $this->db->select()
						->from('attendance')
						->where($where)
						->join('emp' , 'emp.emp_id = attendance.atten_emp_id', 'left')
						->join('job_profile', 'emp.emp_role = job_profile.job_id', 'left')
						->join('targets', 'targets.tar_emp_id = emp.emp_id', 'left')
						->get();
		return $data->row();
	}

	public function view_attendance_single_emp_all($emp_id)
	{
		$where = "atten_emp_id = $emp_id";
		$data = $this->db->select()
						->from('attendance')
						->where($where)
						->join('emp' , 'emp.emp_id = attendance.atten_emp_id', 'left')
						->join('job_profile', 'emp.emp_role = job_profile.job_id', 'left')
						->join('targets', 'targets.tar_emp_id = emp.emp_id', 'left')
						->get();
		return $data->result();
	}

	public function view_targets()
	{
		$data = $this->db->select('*')
						->from('targets')
						->join('emp', 'emp.emp_id = targets.tar_emp_id', 'left')
						->join('job_profile', 'emp.emp_role = job_profile.job_id', 'left')
						->where('emp_status', '1')
						/*->where('job_id', '7')
					 	->or_where('job_id', '6')
					 	->or_where('job_id', '3')*/
						->get();
		return $data->result();
	}

	public function view_targets_specifics()
	{
		$data = $this->db->select('*')
						->from('targets')
						->join('emp', 'emp.emp_id = targets.tar_emp_id', 'left')
						->join('job_profile', 'emp.emp_role = job_profile.job_id', 'left')
						->where('emp_status', '1')
						->where('job_id', '7')
					 	->or_where('job_id', '6')
					 	->or_where('job_id', '3')
					 	->or_where('job_id', '4')
					 	->or_where('job_id', '10')
						->get();
		return $data->result();
	}

	public function product_wise_sales()
	{
		$data = $this->db->select_sum('bar_bill')
						->select('pro_name, pro_id')
						->from('bill_items')
						->join('barcode' , 'barcode.bar_id = bill_items.bi_pro_id', 'left')
						->join('product', 'product.pro_id = barcode.bar_pro_id', 'left')
						->where('bi_pro_id !=' , '')
						->group_by('pro_id')
						->get();

		
		return $data->result();
	}

	public function product_wise_sales_between_dates($sdate, $edate)
	{
		/*$data1 = $this->db->select('*')
						->from('bill')
						->where('bill_date >', $sdate)
						->where('bill_date <', $edate)
						->get();
		echo "<pre>";
		print_r($data1->result());
		exit();*/

		$data = $this->db//->select_sum('bar_bill')
						->select('pro_name, pro_id, bill_date')
						->from('bill_items')
						->join('barcode' , 'barcode.bar_id = bill_items.bi_pro_id', 'left')
						->join('product', 'product.pro_id = barcode.bar_pro_id', 'left')
						->join('bill', 'bill.bill_id = bill_items.bi_bill_id', 'left')
						->where('bi_pro_id !=' , '')
						->where('bi_datetime >=', $sdate)
						->where('bi_datetime <=', $edate)
						->group_by('pro_id')
						->get();
		/*echo "<pre>";
		print_r($data->result());
		exit();*/
		return $data->result();	
	}

	public function product_wise_sales_between_dates_per_product($pro_id)
	{
		$data = $this->db->select('pro_name, pro_id, bill_date')
						->from('bill_items')
						->join('barcode' , 'barcode.bar_id = bill_items.bi_pro_id', 'left')
						->join('product', 'product.pro_id = barcode.bar_pro_id', 'left')
						->join('bill', 'bill.bill_id = bill_items.bi_bill_id', 'left')
						->where('bi_pro_id !=' , '')
						->where('pro_id', $pro_id)
						->get();
		return $data->num_rows();	
	}

	public function product_wise_sales_between_dates_per_product_dates($pro_id, $sdate, $edate)
	{
		$data = $this->db->select('pro_name, pro_id, bill_date')
						->from('bill_items')
						->join('barcode' , 'barcode.bar_id = bill_items.bi_pro_id', 'left')
						->join('product', 'product.pro_id = barcode.bar_pro_id', 'left')
						->join('bill', 'bill.bill_id = bill_items.bi_bill_id', 'left')
						->where('bi_pro_id !=' , '')
						->where('bi_datetime >=', $sdate)
						->where('bi_datetime <=', $edate)
						->where('pro_id', $pro_id)
						->get();
		return $data->num_rows();	
	}

	public function view_bills_having_product($pro_id)
	{
		$data = $this->db->select('*')
						->from('bill_items')
						->join('barcode', 'barcode.bar_id = bill_items.bi_pro_id', 'left')
						->join('product', 'product.pro_id = barcode.bar_pro_id', 'left')
						->join('bill', 'bill_items.bi_bill_id = bill.bill_id', 'left')
						->join('transport', 'bill.bill_trans_id = transport.trans_id', 'left')
						->join('state', 'state.state_id = transport.t_state', 'left')
						->join('service_provider', 'service_provider.sp_id = transport.t_sp_id','left')
						->join('dealer', 'dealer.deal_id = transport.t_dis_id','left')
						->join('dispatch_source', 'dispatch_source.ds_id = transport.t_source', 'left')
						->where('pro_id', $pro_id)
						->get();
		if($data)
		{
			/*echo "<pre>";
			print_r($data->result());
			exit();*/
			return $data->result();
		}
		else
		{
			return False;
		}
	}

	public function view_replaced_spare()
	{
		$data = $this->db->Select('*')
						->from('replaced_spare')
						->join('customer','customer.cus_id = replaced_spare.rs_cus_id')
						->join('spares', 'spares.spare_id = replaced_spare.rs_spare_id', 'left')
						->join('service_provider', 'service_provider.sp_id = replaced_spare.rs_sp_id', 'left')
						->get();
		if($data)
		{
			return $data->result();
		}
		else {
			return false;
		}
	}

	public function view_financial_year()
	{
		$data = $this->db->select('*')
					->from('finacial_year')
					->get();
		return $data->row();
	}

	public function pick_transport($trans_id)
	{
		$this->db->set('t_picklist', '1');

		$data = $this->db->where('trans_id', $trans_id)->update('transport');

		return true;
	}

	public function cancel_transport($trans_id)
	{
		$this->db->set('t_cancel', '1');

		$data = $this->db->where('trans_id', $trans_id)->update('transport');

		return true;
	}

	public function pick_transport_active($trans_id)
	{
		$now = $now = date('Y-m-d');
		$this->db->set('t_active_picklist', '1');
		$this->db->set('t_actual_dispatch_date', $now);

		$data = $this->db->where('trans_id', $trans_id)->update('transport');

		return true;
	}

	public function transport_dcprint($trans_id)
	{
		$this->db->set('t_dc_print', '1');

		$data = $this->db->where('trans_id', $trans_id)->update('transport');

		return true;
	}

	public function pickup_count()
	{
		$session = $this->adminmodel->view_financial_year();
		$d = $this->db->select('*')
						->from('transport')
						//->join('state', 'state.state_id = transport.t_state', 'left')
						//->join('service_provider', 'service_provider.sp_id = transport.t_sp_id','left')
						//->join('dealer', 'dealer.deal_id = transport.t_dis_id','left')
						//->join('bill', 'bill.bill_trans_id = transport.trans_id', 'left')
						//->join('dispatch_source', 'dispatch_source.ds_id = transport.t_source', 'left')
						//->join('emp', 'emp.emp_id = transport.t_source', 'left')
						//->order_by('trans_id', 'DESC')
						->where('t_picklist', '0')
						->where('t_cancel', '0')
						->where('t_date >=', $session->fy_start_date)
						->where('t_date <=', $session->fy_end_date)
						->get();
		$dd = $d->num_rows();

		return $dd;
	}

	public function active_pickup_count()
	{
		$session = $this->adminmodel->view_financial_year();
		$d = $this->db->select('*')
						->from('transport')
						//->join('state', 'state.state_id = transport.t_state', 'left')
						//->join('service_provider', 'service_provider.sp_id = transport.t_sp_id','left')
						//->join('dealer', 'dealer.deal_id = transport.t_dis_id','left')
						//->join('bill', 'bill.bill_trans_id = transport.trans_id', 'left')
						//->join('dispatch_source', 'dispatch_source.ds_id = transport.t_source', 'left')
						//->join('emp', 'emp.emp_id = transport.t_source', 'left')
						//->order_by('trans_id', 'DESC')
						->where('t_picklist', '1')
						->where('t_active_picklist', '0')
						->where('t_date >=', $session->fy_start_date)
						->where('t_date <=', $session->fy_end_date)
						->where('t_cancel', '0')
						->get();
		$dd = $d->num_rows();

		return $dd;
	}

	public function dc_print_count()
	{
		$session = $this->adminmodel->view_financial_year();

		$d = $this->db->select('*')
						->from('transport')
						//->join('state', 'state.state_id = transport.t_state', 'left')
						//->join('service_provider', 'service_provider.sp_id = transport.t_sp_id','left')
						//->join('dealer', 'dealer.deal_id = transport.t_dis_id','left')
						//->join('bill', 'bill.bill_trans_id = transport.trans_id', 'left')
						//->join('dispatch_source', 'dispatch_source.ds_id = transport.t_source', 'left')
						//->join('emp', 'emp.emp_id = transport.t_source', 'left')
						//->order_by('trans_id', 'DESC')
						->where('t_picklist', '1')
						->where('t_active_picklist', '1')
						->where('t_dc_print', '0')
						->where('t_date >=', $session->fy_start_date)
						->where('t_date <=', $session->fy_end_date)
						
						->get();
		$dd = $d->num_rows();

		return $dd;
	}


	public function order_complete_count()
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
						->where('t_picklist', '1')
						->where('t_active_picklist', '1')
						->where('t_dc_print', '1')
						->where('t_cancel', '0')
						->where('t_date >=', $session->fy_start_date)
						->where('t_date <=', $session->fy_end_date)
						
						->get();
		$dd = $d->num_rows();

		return $dd;
	}

	public function order_cancelled_count()
	{
		$session = $this->adminmodel->view_financial_year();

		$d = $this->db->select('*')
						->from('transport')
						//->join('state', 'state.state_id = transport.t_state', 'left')
						//->join('service_provider', 'service_provider.sp_id = transport.t_sp_id','left')
						//->join('dealer', 'dealer.deal_id = transport.t_dis_id','left')
						//->join('bill', 'bill.bill_trans_id = transport.trans_id', 'left')
						//->join('dispatch_source', 'dispatch_source.ds_id = transport.t_source', 'left')
						//->join('emp', 'emp.emp_id = transport.t_source', 'left')
						//->order_by('trans_id', 'DESC')
						->where('t_cancel', '1')
						->where('t_date >=', $session->fy_start_date)
						->where('t_date <=', $session->fy_end_date)
						
						->get();
		$dd = $d->num_rows();

		return $dd;
	}

	public function change_financial_year($start, $end)
	{
		$this->db->set('fy_start_date', $start);
		$this->db->set('fy_end_date', $end);

		$data = $this->db->where('fy_id', '1')->update('finacial_year');

		return true;
	}

	public function view_unbilled_barcodes_of_product($pro_id)
	{
		$data = $this->db->select('*')
						->from('barcode')
						->join('product' , 'product.pro_id = barcode.bar_pro_id', 'left')
						->where('bar_pro_id', $pro_id)
						->where('bar_bill', '0')
						->get();
		return  $data->result();
	}

	public function view_unbilled_barcodes_of_spare($spare_id)
	{
		$data = $this->db->select('*')
						->from('barcode_spare')
						->join('spares' , 'spares.spare_id = barcode_spare.bs_spare_id', 'left')
						->where('bs_spare_id', $spare_id)
						->where('bs_bill', '0')
						->where('bs_bar_id', '0')
						->get();
		return  $data->result();
	}










































	public function add_emp($emp_name, $email, $username, $password, $gender, $dob, $role, $bio, $emp_image, $rel_image, $address, $postcode, $phone, $ani_date,  $salary, $hra, $edu_all, $med_all, $ex_all, $des, $joining_date, $emg_num, $acc_no, $bank_name, $ifsc_code, $bene_name, $account_type, $key_role, $emp_qual, $emp_yop, $emp_adhar, $emp_pan, $emp_blood_group, $emp_tshirt, $emp_area_covered, $emp_bank_add, $emp_designation, $emp_code, $rel_name, $ctc, $basic, $da)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('emp_name', $emp_name);
		$this->db->set('emp_username', $username);
		$this->db->set('emp_email', $email);
		$this->db->set('emp_dob', $dob);
		$this->db->set('emp_password', $password);
		$this->db->set('emp_photo', $emp_image);
		$this->db->set('emp_rel_photo', $rel_image);
		$this->db->set('emp_address', $address);
		$this->db->set('emp_pin', $postcode);
		$this->db->set('emp_bio', $bio);
		$this->db->set('emp_role', $role);
		$this->db->set('emp_status', '1');
		$this->db->set('emp_gender', $gender);
		$this->db->set('emp_phone', $phone);
		$this->db->set('emp_ani', $ani_date);
		$this->db->set('emp_salary', $salary);
		$this->db->set('emp_hra', $hra);
		$this->db->set('emp_edu_all', $edu_all);
		$this->db->set('emp_med_all', $med_all);
		$this->db->set('emp_extra', $ex_all);
		$this->db->set('emp_job_des', $des);
		$this->db->set('emp_join_date', $joining_date);
		$this->db->set('emp_emg_number', $emg_num);
		$this->db->set('emp_create_date', $now);

		$this->db->set('emp_account_on', $acc_no);
		$this->db->set('emp_bank_name', $bank_name);
		$this->db->set('emp_bank_ifsc', $ifsc_code);
		$this->db->set('emp_bene_name', $bene_name);
		$this->db->set('emp_account_type', $account_type);
		$this->db->set('emp_key_role', $key_role);

		$this->db->set('emp_qual', $emp_qual);
		$this->db->set('emp_yop', $emp_yop);
		$this->db->set('emp_adhar', $emp_adhar);
		$this->db->set('emp_pan', $emp_pan);
		$this->db->set('emp_blood_group', $emp_blood_group);
		$this->db->set('emp_tshirt', $emp_tshirt);
		$this->db->set('emp_area_covered', $emp_area_covered);
		$this->db->set('emp_bank_add', $emp_bank_add);

		$this->db->set('emp_designation', $emp_designation);
		$this->db->set('emp_emp_id', $emp_code);
		$this->db->set('emp_rel_name', $rel_name);
		$this->db->set('emp_ctc', $ctc);
		$this->db->set('emp_basic', $basic);
		$this->db->set('emp_da', $da);


		$data = $this->db->insert('emp');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}
	public function add_job($job)
	{
		$this->db->set('job_profile_name', $job);
		$data = $this->db->insert('job_profile');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}
	public function update_emp($emp_id, $emp_name, $email, $username, $password, $gender, $dob, $role, $bio, $emp_image, $rel_image, $address, $postcode, $phone, $ani_date, $salary, $hra, $edu_all, $med_all, $ex_all ,$des, $joining_date, $emg_num, $acc_no, $bank_name, $ifsc_code, $bene_name, $account_type, $key_role,   $emp_qual, $emp_yop, $emp_adhar, $emp_pan, $emp_blood_group, $emp_tshirt, $emp_area_covered, $emp_bank_add, $emp_designation, $emp_code, $rel_name, $ctc, $basic, $da)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$this->db->set('emp_name', $emp_name);
		$this->db->set('emp_username', $username);
		$this->db->set('emp_email', $email);
		$this->db->set('emp_dob', $dob);
		$this->db->set('emp_password', $password);
		$this->db->set('emp_photo', $emp_image);
		$this->db->set('emp_rel_photo', $rel_image);
		$this->db->set('emp_address', $address);
		$this->db->set('emp_pin', $postcode);
		$this->db->set('emp_bio', $bio);
		$this->db->set('emp_role', $role);
		$this->db->set('emp_status', '1');
		$this->db->set('emp_gender', $gender);
		$this->db->set('emp_phone', $phone);
		$this->db->set('emp_ani', $ani_date);
		$this->db->set('emp_salary', $salary);
		$this->db->set('emp_hra', $hra);
		$this->db->set('emp_edu_all', $edu_all);
		$this->db->set('emp_med_all', $med_all);
		$this->db->set('emp_extra', $ex_all);
		$this->db->set('emp_job_des', $des);
		$this->db->set('emp_join_date', $joining_date);
		$this->db->set('emp_emg_number', $emg_num);

		$this->db->set('emp_account_on', $acc_no);
		$this->db->set('emp_bank_name', $bank_name);
		$this->db->set('emp_bank_ifsc', $ifsc_code);
		$this->db->set('emp_bene_name', $bene_name);
		$this->db->set('emp_account_type', $account_type);
		$this->db->set('emp_key_role', $key_role);

		$this->db->set('emp_qual', $emp_qual);
		$this->db->set('emp_yop', $emp_yop);
		$this->db->set('emp_adhar', $emp_adhar);
		$this->db->set('emp_pan', $emp_pan);
		$this->db->set('emp_blood_group', $emp_blood_group);
		$this->db->set('emp_tshirt', $emp_tshirt);
		$this->db->set('emp_area_covered', $emp_area_covered);
		$this->db->set('emp_bank_add', $emp_bank_add);

		$this->db->set('emp_designation', $emp_designation);
		$this->db->set('emp_emp_id', $emp_code);
		$this->db->set('emp_rel_name', $rel_name);
		$this->db->set('emp_ctc', $ctc);
		$this->db->set('emp_basic', $basic);
		$this->db->set('emp_da', $da);

		$data = $this->db->where('emp_id', $emp_id)->update('emp');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function view_emp()
	{
		$data = $this->db->select('*')
					 ->from('emp')
					 ->join('job_profile', 'job_profile.job_id = emp.emp_role','left')
					 ->order_by('emp_name', 'ASC')
					 ->where('emp_status', '1')
					 ->get();

		return $data->result();
	}

	public function view_emp_all()
	{
		$data = $this->db->select('*')
					 ->from('emp')
					 ->join('job_profile', 'job_profile.job_id = emp.emp_role','left')
					 ->order_by('emp_name', 'ASC')
					 ->get();

		return $data->result();
	}

	public function view_emp_sales()
	{
		$data = $this->db->select('*')
					 ->from('emp')
					 ->where('emp_status', '1')
					 
					 ->join('job_profile', 'job_profile.job_id = emp.emp_role','left')
					 ->join('targets', 'targets.tar_emp_id = emp.emp_id', 'left')
					 ->order_by('emp_name', 'ASC')
					 ->get();

		return $data->result();
	}

	public function target_sum_sales()
	{
		$data = $this->db->select_sum('tar_ruppees')
					 ->from('targets')
					 ->join('emp', 'emp.emp_id = targets.tar_emp_id', 'left')
					 ->where('emp_status', '1')
					 ->get();

		return $data->row();
	}
	
	public function view_single_emp($emp_id)
	{
		$data = $this->db->select('*')
					->from('emp')
					->where('emp_id' , $emp_id)
					->join('job_profile', 'job_profile.job_id = emp.emp_role', 'left')
					->join('targets', 'targets.tar_emp_id = emp.emp_id', 'left')
					->get();

		return $data->row();
	}

	public function view_all_cre()
	{
		$data = $this->db->select('*')
					->from('emp')
					->where('emp_role' , '10')
					->join('targets', 'targets.tar_emp_id = emp.emp_id', 'left')
					->get();

		return $data->result();
	}

	public function view_all_cre_active_above_zero_target()
	{
		$data = $this->db->select('*')
					->from('emp')
					->where('emp_role' , '10')
					->join('targets', 'targets.tar_emp_id = emp.emp_id', 'left')
					->where('emp_status', '1')
					->where('tar_ruppees !=', NUll)
					->get();

		return $data->result();
	}

	public function sum_all_cre_active_above_zero_target()
	{
		$data = $this->db->select_sum('tar_ruppees')
					->from('emp')
					->where('emp_role' , '10')
					->join('targets', 'targets.tar_emp_id = emp.emp_id', 'left')
					->where('emp_status', '1')
					->where('tar_ruppees !=', NUll)
					->get();

		return $data->row();
	}

	public function all_zone()
	{
		$data = $this->db->select('*')
					->from('bdezone')
					->get();
		return $data->result();
	}

	public function all_job_roles()
	{
		$data = $this->db->select('*')
					->from('job_profile')
					->get();
		return $data->result();
	}

	public function zone_wise_leads($zone_id)
	{
		$data = $this->db->select('*')
					->from('leads')
					->where('lead_zone' , $zone_id)
					->join('bdezone' , 'leads.lead_zone = bdezone.zone_id')
					->join('emp' , 'leads.bde_id = emp.emp_id', 'left')
					->get();
		return $data->result();
	}

	public function action_details_by_lead($lead_id)
	{
		$data = $this->db->select('*')
					->from('lead_action')
					->where('action_lead_id' , $lead_id)
					->get();
		return $data->result();
	}

	public function all_leads()
	{
		$data = $this->db->select('*')
					->from('leads')
					->join('bdezone' , 'leads.lead_zone = bdezone.zone_id')
					->join('emp' , 'leads.bde_id = emp.emp_id', 'left')
					->get();
		return $data->result();
	}

	public function all_leads_not_customer_of_emp($emp_id)
	{
		$data = $this->db->select('*')
					->from('leads')
					->where('lead_is_cus', '0')
					->where('lead_closed', '0')
					->where('lead_emp_id', $emp_id)
					->order_by('lead_id', 'DESC')
					->get();
		return $data->result();
	}

	public function open_leads_of_emp($emp_id)
	{
		$open = $this->db->select('* ')
								 ->from('leads')
								 ->where('lead_emp_id', $emp_id)
								 ->where('lead_sale_done' , '0')
								  ->where('lead_closed' , '0')
								 ->get();
		return $open->num_rows();
	} 

	public function closed_leads_of_emp($emp_id)
	{
		$closed_leads = $this->db->select('* ')
								 ->from('leads')
								 ->where('lead_emp_id', $emp_id)
								 ->where('lead_closed' , '1')
								 ->get();
		return $closed_leads->num_rows();
	}

	public function saledone_leads_of_emp($emp_id)
	{
		$sale_done = $this->db->select('* ')
								 ->from('leads')
								 ->where('lead_emp_id', $emp_id)
								 ->where('lead_sale_done' , '1')
								 ->get();
		return $sale_done->num_rows();
	}

	public function all_emp()
	{
		$data = $this->db->select('*')
						->from('emp')
						->where('emp_status', '1')
						->get();

		return $data->result();
	}

	public function all_emp_cre()
	{
		$data = $this->db->select('*')
						->from('emp')
						->where('emp_status', '1')
						->where('emp_role', '10')
						->get();

		return $data->result();
	}
	
	
	public function all_emp_bdm()
	{
		
		$data = $this->db->select('*')
						->from('emp')
						->where('emp_role' , 3)
						->or_where('emp_role' , 11)
						->get();

		return $data->result();
	}

	

	public function add_remark($emp_id, $remark, $lead_id)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('re_emp_id', $emp_id);
		$this->db->set('re_lead_id', $lead_id);
		$this->db->set('remark', $remark);

		$data = $this->db->insert('remark');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function lead_status($lead_id)
	{
		$data = $this->db->select('*')
					->from('leads')
					->where('lead_id', $lead_id)
					->join('emp', 'emp.emp_id = leads.lead_emp_id', 'left')
					->join('state' , 'state.state_id = leads.lead_state', 'left')
				 	->join('city' , 'city.city_id = leads.lead_city', 'left')
				 	->join('town' , 'town.town_id = leads.lead_town', 'left')
					->get();
		return $data->row();
	}

	public function lead_remark($lead_id)
	{
		$data = $this->db->select('*')
					->from('remark')
					->where('re_lead_id' ,$lead_id)
					->join('emp', 'emp.emp_id = remark.re_emp_id', 'left')
					->order_by('remark_date', 'DESC')
					->get();

		return $data->result();
	}


	public function lead_action_data($lead_id)
	{
		$data = $this->db->select('*')
					->from('lead_action')
					//->join('emp', 'emp.emp_id = lead_action.action_receiver')
					->join('leads', 'lead_action.action_lead_id = leads.lead_id')
					->order_by('action_creation_time', 'DESC')
					->where('action_lead_id', $lead_id)
					->get();

		return $data->result();
	}

	public function lead_demo_data($lead_id)
	{
		$data = $this->db->select('*')
					->from('lead_demo')
					->where('ld_lead_id', $lead_id)
					->get();

		return $data->row();
	}


	public function lead_action($now, $emp_id)
	{
		$data = $this->db->select('*')
					->from('lead_action')
					->join('emp', 'emp.emp_id = lead_action.action_receiver')
					->join('leads', 'lead_action.action_lead_id = leads.lead_id')
					->order_by('action_creation_time', 'DESC')
					->where('action_receiver', $emp_id)
					->where('action_date', $now)
					->where('action_status', '0')
					->where('action_type', 'CALL')
					->get();

		return $data->result();
	}

	public function lead_action_all($emp_id)
	{
		$data = $this->db->select('*')
					->from('lead_action')
					->join('emp', 'emp.emp_id = lead_action.action_receiver')
					->join('leads', 'lead_action.action_lead_id = leads.lead_id')
					->order_by('action_creation_time', 'DESC')
					->where('action_receiver', $emp_id)
					->where('action_status', '0')
					->where('action_type', 'CALL')
					->get();

		return $data->result();
	}

	public function lead_action_pending_of_emp_call($emp_id)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d');

		$data = $this->db->select('*')
					->from('lead_action')
					->join('emp', 'emp.emp_id = lead_action.action_receiver')
					->join('leads', 'lead_action.action_lead_id = leads.lead_id')
					->where('action_receiver', $emp_id)
					->where('action_status', '0')
					->where('action_date <', $now)
					->where('action_type', 'CALL')
					->get();

		return $data->result();

	}

	public function lead_action_future_of_emp_call($emp_id)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d');

		$data = $this->db->select('*')
					->from('lead_action')
					->join('emp', 'emp.emp_id = lead_action.action_receiver')
					->join('leads', 'lead_action.action_lead_id = leads.lead_id')
					->where('action_receiver', $emp_id)
					->where('action_status', '0')
					->where('action_date >', $now)
					->where('action_type', 'CALL')
					->get();

		return $data->result();

	}


	public function lead_action_pending_of_lead($lead_id)
	{
		$data = $this->db->select('*')
					->from('lead_action')
					->join('leads', 'lead_action.action_lead_id = leads.lead_id')
					->where('action_status', '0')
					->where('action_lead_id', $lead_id)
					->get();

		return $data->num_rows();

	}


	public function lead_action_pending_of_emp($emp_id)
	{
		$data = $this->db->select('*')
					->from('lead_action')
					->join('emp', 'emp.emp_id = lead_action.action_receiver')
					->join('leads', 'lead_action.action_lead_id = leads.lead_id')
					->where('action_receiver', $emp_id)
					->where('action_status', '0')
					->where('action_type', 'Assign For Demo')
					->get();

		return $data->result();
	}


	public function lead_action_completed_of_emp($emp_id)
	{
		$data = $this->db->select('*')
					->from('lead_action')
					->join('emp', 'emp.emp_id = lead_action.action_receiver')
					->join('leads', 'lead_action.action_lead_id = leads.lead_id')
					->where('action_receiver', $emp_id)
					->where('action_status', '1')
					->where('action_type', 'Assign For Demo')
					->get();

		return $data->result();
	}

	public function complete_lead_action($action_id, $remark)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('action_status', '1');
		$this->db->set('action_reply_remark',  $remark);
		$this->db->set('action_complete_time', $now);

		$data = $this->db->where('action_id', $action_id)->update('lead_action');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function mark_sale_done($lead_id)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('lead_sale_done', '1');
		$this->db->set('lead_convert_customer', '1');

		$data = $this->db->where('lead_id', $lead_id)->update('leads');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function update_lead_demo_done($lead_id, $remark)
	{
		$this->db->set('lead_demo_done', '1');
		$this->db->set('lead_demo_remark', $remark);

		$data = $this->db->where('lead_id', $lead_id)->update('leads');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function view_lead_transport($lead_id)
	{
		$data = $this->db->select('*')
					->from('transport')
					->where('t_lead_id', $lead_id)
					->get();
		return $data->row();
	}

	public function add_lead_demo_data($lead_id, $action_id, $tank_capacity, $time_taken_tank, $time_taken_bucket, $sump_motor, $pipe_line, $tds, $iron_content, $water_testing, $power_connection, $fitting, $dust, $color_of_water, $smell, $construction, $motor)
	{
		$this->db->set('ld_lead_id', $lead_id);
		$this->db->set('ld_demo_id', $action_id);
		$this->db->set('ld_tank_capacity', $tank_capacity);
		$this->db->set('ld_time_to_fill_tank', $time_taken_tank);
		$this->db->set('ld_time_to_fill_bucket', $time_taken_bucket);
		$this->db->set('ld_sump_motor_capacity', $sump_motor);
		$this->db->set('ld_pipeline_size', $pipe_line);
		$this->db->set('ld_tds', $tds);
		$this->db->set('ld_iron_content', $iron_content);
		$this->db->set('ld_water_testing_need', $water_testing);
		$this->db->set('ld_power_available', $power_connection);
		$this->db->set('ld_fitting', $fitting);
		$this->db->set('ld_dust_in_water', $dust);
		$this->db->set('ld_color_of_water', $color_of_water);
		$this->db->set('ld_smell_in_water', $smell);
		$this->db->set('ld_construction', $construction);
		$this->db->set('ld_motor', $motor);
		
		$data = $this->db->insert('lead_demo');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}

	}

	public function update_lead_followup_done($lead_id)
	{
		$this->db->set('lead_demo_done', '1');

		$data = $this->db->where('lead_id', $lead_id)->update('leads');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function check_assign_for_demo($lead_id)
	{
		$data = $this->db->select('*')
					->from('lead_action')
					->where('action_lead_id', $lead_id)
					->where('action_type', 'Assign For Demo')
					->get();
		return $data->row();
	}

	public function view_action_single($action_id)
	{
		$data = $this->db->select('*')
					->from('lead_action')
					->join('leads', 'leads.lead_id = lead_action.action_lead_id', 'left')
					->where('action_id', $action_id)
					->get();
		return $data->row();
	}

	public function send_to_assign($lead_id)
	{
		$this->db->set('lead_send_assign', '1');

		$data = $this->db->where('lead_id', $lead_id)->update('leads');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function close_lead($lead_id, $remark)
	{
		$this->db->set('lead_closed', '1');
		$this->db->set('lead_close_remark', $remark);

		$data = $this->db->where('lead_id', $lead_id)->update('leads');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function zone_count()
	{
		$data = $this->db->select('*')
						->from('bdezone')
						->get();
		return $data->num_rows();
	}
	public function emp_count()
	{
		$data = $this->db->select('*')
						->from('emp')
						->get();
		return $data->num_rows();
	}

	public function emp_count_sales()
	{
		$data = $this->db->select('*')
						->from('emp')
						->join('job_profile', 'job_profile.job_id = emp.emp_role', 'left')
						->where('emp_role', '11')
						->get();
		return $data->num_rows();
	}
	public function total_leads()
	{
		$data = $this->db->select('*')
						->from('leads')
						->get();
		return $data->num_rows();
	}
	public function hot_leads()
	{
		$data = $this->db->select('*')
						->from('leads')
						->where('lead_nature' , '1')
						->get();
		return $data->num_rows();
	}

	
	public function edit_zone_data($zone_id)
	{
		$data = $this->db->select('*')
						->from('bdezone')
						->where('zone_id' , $zone_id)
						->get();

		return $data->row();
	}
	public function edit_zone($zone_id, $zone)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$this->db->set('zone_name' , $zone);

		$data = $this->db->where('zone_id', $zone_id)->update('bdezone');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function add_action($action_type, $action_text, $action_receiver, $action_date, $action_time, $action_status, $emp_id, $lead_id)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('action_type' , $action_type );
		$this->db->set('action_lead_id', $lead_id );
		$this->db->set('action_text' , $action_text );
		$this->db->set('action_creator' , $emp_id );
		$this->db->set('action_receiver' , $action_receiver );
		$this->db->set('action_time' , $action_time );
		$this->db->set('action_date' , $action_date );
		$this->db->set('action_status' , '0' );
		$this->db->set('action_creation_time', $now);

		$data = $this->db->insert('lead_action');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}	

	}

	public function add_action1($action_type, $action_text, $action_receiver, $action_date, $action_time, $action_status, $emp_id, $lead_id)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('action_type' , $action_type );
		$this->db->set('action_lead_id', $lead_id );
		$this->db->set('action_text' , $action_text );
		$this->db->set('action_creator' , $emp_id );
		$this->db->set('action_receiver' , $action_receiver );
		$this->db->set('action_time' , $action_time );
		$this->db->set('action_date' , $action_date );
		$this->db->set('action_status' , '0' );
		$this->db->set('action_creation_time', $now);

		$data = $this->db->insert('lead_action');
		$insertId = $this->db->insert_id();
		if($data)
		{
			return $insertId;
		}
		else
		{
			return False;
		}	

	}

	public function update_action($action_id, $action_receiver)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		
		$this->db->set('action_receiver' , $action_receiver );
		$this->db->set('action_assign_time' , $now );

		$data = $this->db->where('action_id', $action_id)->update('lead_action');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}	

	}

	public function check_any_pending_follow_ups($lead_id)
	{
		$data = $this->db->select('*')
					->from('lead_action')
					->where('action_status' , '0')
					->where('action_type' , 'Call')
					->where('action_lead_id' , $lead_id)
					->get();
		return $data->result();
	}

	public function get_last_followup_of_lead($lead_id)
	{
		$data = $this->db->select('*')
					->from('lead_action')
					//->where('action_status' , '0')
					//->where('action_type' , 'Call')
					->where('action_lead_id' , $lead_id)
					->order_by('action_id' , 'DESC')
					->get();
		return $data->row();
	}


	public function all_searched_leads($emp_id)
	{
		$data = $this->db->select('*')
					->from('leads')
					->join('bdezone' , 'leads.lead_zone = bdezone.zone_id')
					->join('emp' , 'leads.bde_id = emp.emp_id', 'left')
					->where('bde_id' , $emp_id)
					->get();
		return $data->result();
	}
		public function all_searched_log($emp_id)
	{
		$data = $this->db->select('*')
					->from('logdata')
					->join('emp' , 'logdata.uid = emp.emp_id')
					->where('uid' , $emp_id)
					->get();
		return $data->result();
	}

	public function mark_lead_convert_customer($lead_id)
	{
		$this->db->set('lead_convert_customer', '1');
		$this->db->set('lead_sale_done', '1');
		$data = $this->db->where('lead_id', $lead_id)->update('leads');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}	
	}
	
	public function search_data_emp_date($emp_id, $start_date, $end_date)
	{
		$data = $this->db->select('*')
					->from('leads')
					->join('bdezone' , 'leads.lead_zone = bdezone.zone_id')
					->join('emp' , 'leads.bde_id = emp.emp_id', 'left')
					->where('lead_date >=' , date('Y-m-d H:i', strtotime(str_replace('-','/', $start_date))))
					->where('lead_date <=' , date('Y-m-d H:i', strtotime(str_replace('-','/', $end_date))))
					->get();
		return $data->result();
	}

	public function view_emp_notification($emp_id)
	{
		$data = $this->db->select('*')
						->where('action_receiver', $emp_id)
						->from('lead_action')
						->join('emp', 'lead_action.action_creator = emp.emp_id')
						->limit(3)
						->order_by('action_creation_time', 'DESC')
						->get();
		return $data->result();
	}

	public function count_emp_notification($emp_id)
	{
		$data = $this->db->select('*')
						->where('action_receiver', $emp_id)
						->from('lead_action')
						->get();
		return $data->num_rows();
	}

	public function view_emp_notification_all($emp_id)
	{
		$data = $this->db->select('*')
						->where('action_receiver', $emp_id)
						->from('lead_action')
						->join('emp', 'lead_action.action_creator = emp.emp_id')
						->join('leads', 'lead_action.action_lead_id = leads.lead_id')
						->order_by('action_creation_time', 'DESC')
						->get();
		return $data->result();
	}


	public function excel_import($data)
	{
		$q = $this->db->insert_batch('leads', $data);

	}

	

	public function upload_document( $emp_id , $doc_name, $docs) 
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('doc_emp_id' , $emp_id );
		$this->db->set('doc_name', $doc_name );
		$this->db->set('doc_file' , $docs );
		$this->db->set('doc_date', $now);

		$data = $this->db->insert('documents');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}	

	}
	public function emp_docs($single_emp)
	{
		$data = $this->db->select('*')
						->from('documents')
						->where('doc_emp_id',  $single_emp)
						->get();
		return $data->result();

	}

	public function upload_banner($docs, $text)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$this->db->set('banner_file' , $docs );
		$this->db->set('banner_text', $text);


		$data = $this->db->where('banner_id', 1)->update('banner');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}
	public function view_banner()
	{
		$data = $this->db->select('*')
				->from('banner')
				->where('banner_id', 1)
				->get();

		return $data->row();
	}

	public function update_birthday($lead_id, $birthday)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$this->db->set('lead_birthday', $birthday);

		$data = $this->db->where('lead_id', $lead_id)->update('leads');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function update_ani($lead_id, $ani)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$this->db->set('lead_ani', $ani);

		$data = $this->db->where('lead_id', $lead_id)->update('leads');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function update_arc_birth($lead_id, $birthday)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$this->db->set('arc_birth', $birthday);

		$data = $this->db->where('lead_id', $lead_id)->update('leads');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function update_arc_ani($lead_id, $ani)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$this->db->set('arc_ani', $ani);

		$data = $this->db->where('lead_id', $lead_id)->update('leads');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}


	/*public function all_emp_for_attendance()
	{
		$date = new DateTime("now");
 		$curr_date = $date->format('Y-m-d '); 
		$today= date("Y-m-d",strtotime($curr_date));


		$attendance = $this->db->select('*')
							->from('attendance')
							->like('atten_time', $today , 'after')
							->get();
		if ($attendance->num_rows() == 0) 
		{
			$data = $this->db->select('*')
						->from('emp')
						->get();
			$emp = $data->result();
			foreach ($emp as $emp) {

				$this->db->set('atten_emp_id', $emp->emp_id);
				$this->db->set('atten_time' , $today);

				$q = $this->db->insert('attendance');
				
			}
			$r = $this->db->select('*')
						->from('emp')
						->join('attendance' , 'emp.emp_id = attendance.atten_emp_id', 'left')
						->join('job_profile', 'emp.emp_role = job_profile.job_id', 'left')
						->where('emp_status', '1')
						->like('atten_time', $today , 'after')
						->get();

			return $r->result();
		}
		else 
		{
			$data = $this->db->select('*')
						->from('emp')
						->join('attendance' , 'emp.emp_id = attendance.atten_emp_id', 'left')
						->join('job_profile', 'emp.emp_role = job_profile.job_id', 'left')
						->where('emp_status', '1')
						->like('atten_time', $today , 'after')
						->get();

			return $data->result();
		}		
	}*/

	public function all_emp_for_attendance($date)
	{
		$attendance = $this->db->select('*')
							->from('attendance')
							->like('atten_time', $date , 'after')
							->get();
		if ($attendance->num_rows() == 0) 
		{
			$data = $this->db->select('*')
						->from('emp')
						->get();
			$emp = $data->result();
			foreach ($emp as $emp) {

				$this->db->set('atten_emp_id', $emp->emp_id);
				$this->db->set('atten_time' , $date);

				$q = $this->db->insert('attendance');
				
			}
			$r = $this->db->select('*')
						->from('attendance')
						->join('emp' , 'emp.emp_id = attendance.atten_emp_id', 'left')
						->join('job_profile', 'emp.emp_role = job_profile.job_id', 'left')
						->where('emp_status', '1')
						->like('atten_time', $date , 'after')
						->get();

			return $r->result();
		}
		else 
		{
			$data = $this->db->select('*')
						->from('attendance')
						->join('emp' , 'emp.emp_id = attendance.atten_emp_id', 'left')
						->join('job_profile', 'emp.emp_role = job_profile.job_id', 'left')
						->where('emp_status', '1')
						->like('atten_time', $date , 'after')
						->get();

			return $data->result();
		}		
	}

	public function return_null()
	{
		$data = $this->db->select('*')
						->from('attendance')
						->where('atten_time', '01')
						->get();

	return $data->result();
	}

	public function fetch_emp_not_markerd_attendance($date)
	{
		$data = $this->db->select('*')
						->from('attendance')
						->join('emp' , 'emp.emp_id = attendance.atten_emp_id', 'left')
						->join('job_profile', 'emp.emp_role = job_profile.job_id', 'left')
						->where('date', $date)
						->get();
		
		$output = '<option value="">Select Employee</option>';
		foreach($data->result() as $row)
		{
			$output .= '<option value="'.$row->emp_id.'">'.$row->emp_name.'</option>';
		}
		return $output;
	}

	/*public function add_attendance($attendance, $employee_id)
	{
		$date = new DateTime("now");
 		$curr_date = $date->format('Y-m-d '); 
		$today= date("Y-m-d",strtotime($curr_date));

		$this->db->set('attendance' , $attendance);

		$array = array('atten_time' => $today, 'atten_emp_id' => $employee_id);
		$data = $this->db->where($array)->update('attendance');

		if ($data) {
			return TRUE;
		}
		else {
			return FALSE;
		}
	}*/

	public function add_attendance($attendance, $employee_id, $date)
	{
		$this->db->set('attendance' , $attendance);

		$array = array('atten_time' => $date, 'atten_emp_id' => $employee_id);
		$data = $this->db->where($array)->update('attendance');

		if ($data) {
			return TRUE;
		}
		else {
			return FALSE;
		}
	}

	/*public function view_attendance()
	{
		$date = new DateTime("now");
 		$curr_date = $date->format('Y-m-d '); 
		$today= date("Y-m-d",strtotime($curr_date));


		$data = $this->db->select('*')
						->from('attendance')
						->join('emp' , 'emp.emp_id = attendance.atten_emp_id', 'left')
						->join('job_profile', 'emp.emp_role = job_profile.job_id', 'left')
						->where('atten_time' , $today)
						->where('emp_status' , '1')
						->order_by('emp_name', 'ASC')
						->get();


		return $data->result();
	}*/

	public function view_attendance_date($attendate)
	{
		$data = $this->db->select('*')
						->from('attendance')
						->join('emp' , 'emp.emp_id = attendance.atten_emp_id', 'left')
						->join('job_profile', 'emp.emp_role = job_profile.job_id', 'left')
						->where('atten_time' , $attendate)
						->where('emp_status' , '1')
						->order_by('emp_name', 'ASC')
						->get();


		return $data->result();
	}


	/*public function view_attendance_single_emp($selected_emp, $attenstartdate, $attenenddate)
	{
		$data = $this->db->select('*')
						->from('attendance')
						->join('emp' , 'emp.emp_id = attendance.atten_emp_id', 'left')
						->join('job_profile', 'emp.emp_role = job_profile.job_id', 'left')
						->where('atten_time >=' , $attenstartdate)
						->where('atten_time <=' , $attenenddate)
						->where('emp_id' , $selected_emp)
						->where('emp_status' , '1')
						->order_by('emp_name', 'ASC')
						->get();


		return $data->result();
	}*/

	public function view_dayattendance()
	{
		$data = $this->db->select('*')
						->from('day_attendance')
						->order_by('da_date', 'ASC')
						->get();
		return $data->result();
	}

	public function view_single_salary($emp_id)
	{
		$d = $this->db->select('*')
					 ->from('emp')
					 ->where('emp_id', $emp_id)
					 ->join('job_profile', 'job_profile.job_id = emp.emp_role')
					 ->get();
		$data = $d->row();

		$output = '<input type="text" placeholder="Salary" id="basic" disabled class="form-control" value="'.$data->emp_salary.'"/>';

		return $output;

		//return $data->row();
	}

	public function add_single_salary($emp_id, $duty_hours, $overtime, $total_day_salary, $latemin, $totalpay, $salary_date, $late_deduction, $overtime_amount)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$this->db->set('sal_emp_id' , $emp_id );
		$this->db->set('duty_hours', $duty_hours );
		$this->db->set('overtime' , $overtime );
		$this->db->set('total_day_salary', $total_day_salary);
		$this->db->set('latemin', $latemin);
		$this->db->set('net_day_salary', $totalpay);
		$this->db->set('sal_date', $salary_date);
		$this->db->set('sal_deduction', $late_deduction);
		$this->db->set('overtime_amount', $overtime_amount);

		$array = array('sal_date' => $salary_date, 'sal_emp_id' => $emp_id);
		$r = $this->db->select('*')->from('salary')->where($array)->get();

		if($r->num_rows())
		{
			return false;
		}
		else
		{
			$data = $this->db->insert('salary');
			if($data)
			{
				return true;
			}
			else {
				return false;
			}	
		}

		
	}

	public function update_single_salary( $sal_id, $duty_hours, $overtime, $total_day_salary, $latemin, $totalpay, $late_deduction, $overtime_amount)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		
		$this->db->set('duty_hours', $duty_hours );
		$this->db->set('overtime' , $overtime );
		$this->db->set('total_day_salary', $total_day_salary);
		$this->db->set('latemin', $latemin);
		$this->db->set('net_day_salary', $totalpay);
		$this->db->set('sal_deduction', $late_deduction);
		$this->db->set('overtime_amount', $overtime_amount);

		$data = $this->db->where('sal_id', $sal_id)->update('salary');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}

		/*$array = array('sal_date' => $salary_date, 'sal_emp_id' => $emp_id);
		$r = $this->db->select('*')->from('salary')->where($array)->get();

		if($r->num_rows())
		{
			return false;
		}
		else
		{
			$data = $this->db->insert('salary');
			if($data)
			{
				return true;
			}
			else {
				return false;
			}	
		}*/

		
	}

	public function all_salary()
	{
		$data = $this->db->select('*')
				->from('salary')
				->join('emp', 'emp.emp_id = salary.sal_emp_id', 'left')
				->join('job_profile', 'emp.emp_role = job_profile.job_id', 'left')
				->get();

		return $data->result();
	}

	public function view_single_salary_emp($sal_id)
	{
		$data = $this->db->select('*')
				->from('salary')
				->where('sal_id', $sal_id)
				->join('emp', 'emp.emp_id = salary.sal_emp_id', 'left')
				->join('job_profile', 'emp.emp_role = job_profile.job_id', 'left')
				->get();

		return $data->row();
	}

	public function view_salary_emp_between_dates($selected_emp, $start_date, $end_date)
	{
		$data = $this->db->select('*')
					->from('salary')
					->join('emp' , 'emp.emp_id = salary.sal_emp_id', 'left')
					->join('job_profile', 'emp.emp_role = job_profile.job_id', 'left')
					->where('emp_id' , $selected_emp)
					->where('sal_date >=' , $start_date )
					->where('sal_date <=' , $end_date)
					->order_by('sal_date', 'ASC')
					->get();
		return $data->result();

	}

	public function view_salary_emp_all_logs($selected_emp)
	{
		$data = $this->db->select('*')
					->from('salary')
					->join('emp' , 'emp.emp_id = salary.sal_emp_id', 'left')
					->join('job_profile', 'emp.emp_role = job_profile.job_id', 'left')
					->where('emp_id' , $selected_emp)
					->order_by('sal_date', 'DESC')
					->get();
		return $data->result();

	}

	public function view_salary_emp_of_select_month($selected_emp, $month)
	{
		$data = $this->db->select('*')
					->from('salary')
					->join('emp' , 'emp.emp_id = salary.sal_emp_id', 'left')
					->join('job_profile', 'emp.emp_role = job_profile.job_id', 'left')
					->where('emp_id' , $selected_emp)
					->like('sal_date', $month, 'after')
					->order_by('sal_date', 'ASC')
					->get();
		return $data->result();


	}

	public function sum_salary_emp_between_dates($selected_emp, $start_date, $end_date)
	{
		$data = $this->db->select('sum(net_day_salary) as sal_total')
					->from('salary')
					->join('emp' , 'emp.emp_id = salary.sal_emp_id', 'left')
					->join('job_profile', 'emp.emp_role = job_profile.job_id', 'left')
					->where('emp_id' , $selected_emp)
					->where('sal_date >=' , $start_date )
					->where('sal_date <=' , $end_date)
					->order_by('sal_date', 'ASC')
					->get();
		
		return $data->row();
	}

	public function sum_salary_emp_all_data($selected_emp)
	{
		$data = $this->db->select('sum(net_day_salary) as sal_total')
					->from('salary')
					->join('emp' , 'emp.emp_id = salary.sal_emp_id', 'left')
					->join('job_profile', 'emp.emp_role = job_profile.job_id', 'left')
					->where('emp_id' , $selected_emp)
					->order_by('sal_date', 'ASC')
					->get();
		
		return $data->row();
	}

	public function sum_salary_emp_selected_month($selected_emp, $month)
	{
		$data = $this->db->select('sum(net_day_salary) as sal_total')
					->from('salary')
					->join('emp' , 'emp.emp_id = salary.sal_emp_id', 'left')
					->join('job_profile', 'emp.emp_role = job_profile.job_id', 'left')
					->where('emp_id' , $selected_emp)
					->like('sal_date', $month, 'after')
					->order_by('sal_date', 'ASC')
					->get();
		
		return $data->row();
	}

	public function view_salary_all_between_dates( $start_date, $end_date)
	{
		$data = $this->db->select_sum('net_day_salary')
					->select('emp_id, emp_name, job_profile_name')
					->from('salary')
					->group_by('sal_emp_id')
					->join('emp' , 'emp.emp_id = salary.sal_emp_id', 'left')
					->join('job_profile', 'emp.emp_role = job_profile.job_id', 'left')
					->where('sal_date >=' , $start_date )
					->where('sal_date <=' , $end_date)
					->get();

		return $data->result();



	}
	public function view_salary_all_month( )
	{
		$month = date('m');
		$data = $this->db->select_sum('net_day_salary')
					->select('emp_id, emp_name, job_profile_name')
					->from('salary')
					->group_by('sal_emp_id')
					->join('emp' , 'emp.emp_id = salary.sal_emp_id', 'left')
					->join('job_profile', 'emp.emp_role = job_profile.job_id', 'left')
					->where('month')
					->get();

		return $data->result();



	}


	// Accounts Panel Details Structure


	public function view_salary_of_month_all_emp( $month)
	{
		$data = $this->db->select_sum('net_day_salary')
					->select('emp_id, emp_name, job_profile_name')
					->from('salary')
					->group_by('sal_emp_id')
					//->group_by('MONTH(sal_date), YEAR(sal_date)')
					->join('emp' , 'emp.emp_id = salary.sal_emp_id', 'left')
					->join('job_profile', 'emp.emp_role = job_profile.job_id', 'left')
					->like('sal_date', $month, 'after')
					->get();

		$d = $data->result();

		

		$d1 = $this->db->select('month')
					   ->from('month_record')
					   ->where('month', $month)
					   ->get();
		
		if($d1->num_rows())
		{
			$r = $this->db->select('*')
						->from('month_record')
						->join('emp', 'emp.emp_id = month_record.mon_emp_id', 'left')
						->join('job_profile' , 'job_profile.job_id = emp.emp_role', 'left')
						->where('month', $month)
						->get();
			return $r->result();
		}
		else 
		{
			foreach ($d as $d) {
				date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
				$this->db->set('mon_total_amt', $d->net_day_salary);
				$this->db->set('mon_emp_id' , $d->emp_id);
				$this->db->set('month', $month);
				$q = $this->db->insert('month_record');
				
			}
			$r = $this->db->select('*')
						->from('month_record')
						->join('emp', 'emp.emp_id = month_record.mon_emp_id', 'left')
						->join('job_profile' , 'job_profile.job_id = emp.emp_role', 'left')
						->where('month', $month)
						->get();
			return $r->result();
		}
	}

	public function view_salary_of_month_all_emp_hr( $month)
	{
		$data = $this->db->select_sum('net_day_salary')
					->select_sum('overtime')
					->select_sum('overtime_amount')
					->select_sum('duty_hours')
					->select('emp_id, emp_name, job_profile_name ,emp_salary')
					->from('salary')
					->group_by('sal_emp_id')
					//->group_by('MONTH(sal_date), YEAR(sal_date)')
					->join('emp' , 'emp.emp_id = salary.sal_emp_id', 'left')
					->join('job_profile', 'emp.emp_role = job_profile.job_id', 'left')
					->like('sal_date', $month, 'after')
					->get();

		return $data->result();

		/*$d = $data->result();

		foreach ($d as $key) {
		   echo "<pre>";
		   print_r($key->emp_name);
		}
		exit();*/
	}

	public function add_salary_account($sal_emp_id, $total, $advance, $net, $month)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		//$this->db->set('mon_emp_id' , $sal_emp_id );
		//$this->db->set('mon_total_amt', $total );
		$this->db->set('mon_adv_ded' , $advance );
		$this->db->set('mon_net_pay', $net);
		//$this->db->set('month', $month);

		$array = array('month' => $month , 'mon_emp_id' => $sal_emp_id );
		/*$check = $this->db->select('*')
						->from('month_record')
						->where($array)
						->get();*/

		$data = $this->db->where($array)->update('month_record');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}

			
	}

	public function view_final_salary($month)
	{
		$data = $this->db->select('*')
					->from('month_record')
					->join('emp' , 'emp.emp_id = month_record.mon_emp_id', 'left')
					->join('job_profile', 'emp.emp_role = job_profile.job_id', 'left')
					->like('month', $month, 'after')
					->get();
		/*echo "<pre>";
		print_r($data->result());
		exit();
		*/
		return $data->result();
	}

	public function add_final_salary($month_net_pay, $sal_emp_id , $paid, $mode, $month)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$balance = $month_net_pay - $paid;

		$this->db->set('mon_paid_amount' , $paid);
		$this->db->set('pay_mode', $mode);
		$this->db->Set('balance' , $balance);


		$array = array('month' => $month , 'mon_emp_id' => $sal_emp_id );

		$data = $this->db->where($array)->update('month_record');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function design_add_record($emp_id, $ddate, $aoc, $starttime, $endtime, $cname, $remark, $des_img )
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('d_emp_id' , $emp_id);
		$this->db->set('d_aoc_no', $aoc);
		$this->db->Set('d_date' , $ddate);
		$this->db->set('d_start_time' , $starttime);
		$this->db->set('d_end_time', $endtime);
		$this->db->Set('d_remark' , $remark);
		$this->db->set('client_name', $cname);
		$this->db->set('d_image', $des_img);
		$this->db->set('entry_time', $now);

		$data = $this->db->insert('designer');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function view_designer()
	{
		//$array = array('emp_role =' => 11, 'emp_role =' => 25);
		$data = $this->db->select('*')
						->from('emp')
						->where('emp_role', 25)
						->get();
		return $data->result();

	}

	public function view_record_designer($emp_id)
	{
		$data = $this->db->select('*')
						->from('designer')
						->where('d_emp_id', $emp_id)
						->order_by('entry_time')
						->get();
		return $data->result();
	}

	public function add_appraisal($selected_emp, $appraisal_date, $appraisal)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$this->db->set('app_emp_id', $selected_emp);
		$this->db->set('app_remark', $appraisal);
		$this->db->set('app_date', $appraisal_date);

		$data = $this->db->insert('appraisal');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}
	public function view_appraisal()
	{
		$data = $this->db->select('*')
						->from('appraisal')
						->join('emp', 'emp.emp_id = appraisal.app_emp_id', 'left')
						->join('job_profile', 'emp.emp_role = job_profile.job_id', 'left')
						->get();
		return $data->result();
	}

	public function att_month()
	{
		$data = $this->db->select('*')
						->from('attendance')
						->group_by('atten_emp_id')
						->get();
		return $data->result();
	}

	public function add_emp_of_month($emp_of_month)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$this->db->set('eom_emp_id', $emp_of_month);
		$data = $this->db->insert('emp_of_month');
		if($data)
		{
			return TRUE;
		}
		else
		{
			return False;
		}
	}

	public function add_atten_of_month($atten_of_month)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$this->db->set('aom_emp_id', $atten_of_month);
		
		$data = $this->db->insert('att_of_month');
		if($data)
		{
			return TRUE;
		}
		else
		{
			return False;
		}
	}

	public function emp_of_month()
	{
		$data = $this->db->select('*')
						->from('emp_of_month')
						->join('emp', 'emp.emp_id = emp_of_month.eom_emp_id', 'left')
						->order_by('eom_id', 'DESC')
						->get();
		return $data->row();
	}

	public function atten_of_month()
	{
		$data = $this->db->select('*')
						->from('att_of_month')
						->join('emp', 'emp.emp_id = att_of_month.aom_emp_id', 'left')
						->order_by('aom_id', 'DESC')
						->get();
		return $data->row();
	}

	public function add_expense_type($expense_name, $expense_value)
	{
		//$this->load->dbforge();
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$this->db->set('exp_name' , $expense_name);
		$this->db->set('exp_value', $expense_value);

		/*$fields = array(
        'exd_'.$expense_name => array('type' => 'int(11)')
		);
		$this->dbforge->add_column('expenses_data', $fields);
*/
		$data = $this->db->insert('expenses');
		if($data)
		{
			return TRUE;
		}
		else
		{
			return False;
		}
	}

	public function get_expenses($exp_id)
	{
		$data = $this->db->select('*')
						->from('expenses')
						->where('exp_id', $exp_id)
						->get();
		return $data->row();
	}

	public function update_expense_cap($exp_id, $expense_name, $expense_value)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$this->db->set('exp_name' , $expense_name);
		$this->db->set('exp_value', $expense_value);

		$data = $this->db->where('exp_id', $exp_id)->update('expenses');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}
	public function all_expenses()
	{
		$data = $this->db->select('*')
						->from('expenses')
						->order_by('exp_id', 'ASC')
						->get();
		return $data->result();
	}

	public function add_expense_value($exp_date, $expense, $exp_amount, $exp_remark)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('exd_for' , $expense);
		$this->db->set('exd_amt', $exp_amount);
		$this->db->set('exd_date', $exp_date);
		$this->db->set('exd_remark', $exp_remark);
		$this->db->set('exd_datetime', $now);
		

		$data = $this->db->insert('expenses_data');
		if($data)
		{
			return TRUE;
		}
		else
		{
			return False;
		}
	}

	public function add_balance_value($exp_amt, $exp_date, $exp_mode)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('b_amount', $exp_amt);
		$this->db->set('b_date', $exp_date);
		$this->db->set('b_addtime', $now);
		$this->db->set('b_mode', $exp_mode);

		$data = $this->db->insert('balance');
		if($data)
		{
			return TRUE;
		}
		else
		{
			return False;
		}
	}

	public function view_balance()
	{
		$data = $this->db->select('*')
						->from('balance')
						->get();
		return $data->result();
	}

	public function view_cash_added_sum()
	{
		$data = $this->db->select('sum(b_amount) as b_cash')
					->from('balance')
					->where('b_mode', '2')
					->get();
		return $data->row();
	}

	public function view_cash_expense_sum()
	{
		$data = $this->db->select('sum(exd_amt) as e_cash')
					->from('expenses_data')
					->where('exd_expense', '2')
					->get();
		return $data->row();
	}

	public function view_cheque_added_sum()
	{
		$data = $this->db->select('sum(b_amount) as b_cash')
					->from('balance')
					->where('b_mode', '1')
					->get();
		return $data->row();
	}

	public function view_cheque_expense_sum()
	{
		$data = $this->db->select('sum(exd_amt) as e_cash')
					->from('expenses_data')
					->where('exd_expense', '1')
					->get();
		return $data->row();
	}

	public function add_sale_record($cname, $amt, $date)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$this->db->set('sale_client_name', $cname);
		$this->db->set('sale_amount', $amt);
		$this->db->set('sale_date', $date);
		$data = $this->db->insert('sales');
		if($data)
		{
			return TRUE;
		}
		else
		{
			return False;
		}
	}

	public function view_sale_record()
	{
		$data = $this->db->select('*')
					->from('sales')
					->order_by('sale_date', 'DESC')
					->get();

		return $data->result();
	}

	public function view_sale_record_yearly($startdate, $enddate)
	{
		$data = $this->db->select('*')
					->from('sales')
					->where('sale_date >=' , $startdate)
					->where('sale_date <=' , $enddate)
					->get();

		return $data->result();
		
	}

	public function view_sale_record_sum()
	{
		$data = $this->db->select('sum(sale_amount) as sales')
					->from('sales')
					->get();
		return $data->row();
	}

	public function add_purchase_record($vendor_name, $pur_material, $pur_quantity, $pur_value, $pur_date)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('pur_from', $vendor_name);
		$this->db->set('pur_material', $pur_material);
		$this->db->set('pur_quantity', $pur_quantity);
		$this->db->set('pur_value', $pur_value);
		$this->db->set('pur_date', $pur_date);
		$this->db->set('pur_timestamp', $now);

		$data = $this->db->insert('purchase');
		if($data)
		{
			return TRUE;
		}
		else
		{
			return False;
		}
	}

	public function view_purchase_record()
	{
		$data = $this->db->select('*')
					->from('purchase')
					->order_by('pur_date', 'DESC')
					->get();

		return $data->result();
	}

	public function view_purchase_record_sum()
	{
		$data = $this->db->select('sum(pur_value) as purchase')
					->from('purchase')
					->get();
		
		return $data->row();
	}

	public function approve_purchase($pur_id, $status)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$this->db->set('pur_status', $status);

		$data = $this->db->where('pur_id', $pur_id)->update('purchase');

		if($data)
		{
			return TRUE;
		}
		else
		{
			return False;
		}
	}

	public function approve_expense($exd_id, $expense, $remark)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$this->db->set('exd_expense', $expense);
		$this->db->set('exd_remark', $remark);

		$data = $this->db->where('exd_id', $exd_id)->update('expenses_data');

		if($data)
		{
			return TRUE;
		}
		else
		{
			return False;
		}
	}

	
	

	public function view_bde_bdm()
	{
		$array = array('emp_role' => '2', 'emp_role' => '1');
		$data = $this->db->select('*')
						->from('emp')
						->where($array)
						->order_by('emp_name', 'DESC')
						->get();

		return $data->result(); 
	}

	public function add_sales_target($sale_emp_id, $sale_target, $sale_target_value)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('tar_emp_id', $sale_emp_id);
		$this->db->set('tar_value', $sale_target);
		$this->db->set('tar_ruppees', $sale_target_value);
		$this->db->set('tar_date', $now);

		$data = $this->db->insert('targets');
		if($data)
		{
			return TRUE;
		}
		else
		{
			return False;
		}
	}

	public function update_sales_target($sale_emp_id, $sale_target, $sale_target_value)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('tar_value', $sale_target);
		$this->db->set('tar_ruppees', $sale_target_value);
		$this->db->set('tar_date', $now);

		$data = $this->db->where('tar_emp_id', $sale_emp_id)->update('targets');
		if($data)
		{
			return TRUE;
		}
		else
		{
			return False;
		}
	}

	public function view_target()
	{
		$data = $this->db->select('*')
					->from('targets')
					->join('emp', 'emp.emp_id = targets.tar_emp_id', 'left')
					->order_by('emp_name', 'ASC')
					->get();

		return $data->result();
	}

	public function view_single_target($tar_emp_id)
	{
		$data = $this->db->select('*')
					->from('targets')
					->where('tar_emp_id', $tar_emp_id)
					->join('emp', 'emp.emp_id = targets.tar_emp_id', 'left')
					->get();

		return $data->row();
	}

	public function add_target_acheived($sale_emp_id, $sale_date, $sale_mode, $sale_target_value, $bill_to, $dis_id, $sp_id, $cus_name, $cus_address, $cus_mobile)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('tar_ach_emp_id', $sale_emp_id);
		$this->db->set('tar_ach_mode', $sale_mode);
		$this->db->set('tar_ach_value', $sale_target_value);
		$this->db->set('tar_ach_bill_to', $bill_to);
		$this->db->set('tar_ach_sp_id', $sp_id);
		$this->db->set('tar_ach_dis_id', $dis_id);
		$this->db->set('tar_ach_cus_name', $cus_name);
		$this->db->set('tar_ach_cus_address', $cus_address);
		$this->db->set('tar_ach_cus_mobile', $cus_mobile);

		$this->db->set('tar_ach_date', $sale_date);
		$this->db->set('tar_ach_status', '1');
		$this->db->set('tar_ach_datetime', $now);

		$data = $this->db->insert('target_acheived');
		if($data)
		{
			return TRUE;
		}
		else
		{
			return False;
		}
	}

	public function view_target_achieved()
	{
		$data = $this->db->select('*')
					->from('target_acheived')
					->join('emp', 'emp.emp_id = target_acheived.tar_ach_emp_id', 'left')
					->join('targets', 'targets.tar_emp_id = target_acheived.tar_ach_emp_id', 'left')
					->join('service_provider', 'service_provider.sp_id = target_acheived.tar_ach_sp_id','left')
					->join('dealer','dealer.deal_id = target_acheived.tar_ach_dis_id', 'left')
					->where('tar_ach_status', '1')
					->get();
		return $data->result();
	}

	public function delete_target_achieved($tar_ach_id)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('tar_ach_status', '0');

		$data = $this->db->where('tar_ach_id', $tar_ach_id)->update('target_acheived');
		if($data)
		{
			return TRUE;
		}
		else
		{
			return False;
		}
	}

	public function view_target_achieved_single_employee($sal_emp_id, $start_date, $end_date)
	{
		$data = $this->db->select('*')
					->from('target_acheived')
					->join('emp', 'emp.emp_id = target_acheived.tar_ach_emp_id', 'left')
					->join('targets', 'targets.tar_emp_id = target_acheived.tar_ach_emp_id', 'left')
					->join('service_provider', 'service_provider.sp_id = target_acheived.tar_ach_sp_id','left')
					->join('dealer','dealer.deal_id = target_acheived.tar_ach_dis_id', 'left')
					->where('tar_ach_status', '1')
					->where('tar_ach_emp_id', $sal_emp_id)
					->where('tar_ach_date >', $start_date)
					->where('tar_ach_date <', $end_date)
					->get();
		return $data->result();
	}

	public function view_target_acheived_sum_employee($sal_emp_id, $start_date, $end_date)
	{
		$data = $this->db->select_sum('tar_ach_value')
					->from('target_acheived')
					->join('emp', 'emp.emp_id = target_acheived.tar_ach_emp_id', 'left')
					->join('targets', 'targets.tar_emp_id = target_acheived.tar_ach_emp_id', 'left')
					->join('service_provider', 'service_provider.sp_id = target_acheived.tar_ach_sp_id','left')
					->join('dealer','dealer.deal_id = target_acheived.tar_ach_dis_id', 'left')
					->where('tar_ach_status', '1')
					->where('tar_ach_emp_id', $sal_emp_id)
					->where('tar_ach_date >', $start_date)
					->where('tar_ach_date <', $end_date)
					->get();
		return $data->row();
	}


	public function service_provider_not_claimed_complaints_all($sp_id)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$days21 = date('Y-m-d H:i:s', strtotime('-21 day', strtotime($now)));

		$data = $this->db->select('*')
				 ->from('cus_grievance')
				 ->where('cus_gri_status_service', '1')
				// ->where('cus_gri_status' , '1')
				 ->where('cus_gri_service_pro', $sp_id)
				 ->where('cus_gri_claim', NUll)
				 ->join('customer', 'customer.cus_id = cus_grievance.cus_gri_cus_id','left')	
				 ->join('service_provider' , 'cus_grievance.cus_gri_service_pro = service_provider.sp_id', 'left')	
				 ->join('barcode', 'customer.cus_pro_barcode = barcode.bar_barcode', 'left')
				 ->join('product', 'product.pro_id = barcode.bar_pro_id', 'left')		
				 ->order_by('cus_gri_id', 'DESC')
				 ->limit('250') 
				 ->get();

		return $data->result();
	}

	public function service_provider_not_claimed_complaints_install($sp_id)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$days21 = date('Y-m-d H:i:s', strtotime('-21 day', strtotime($now)));

		$data = $this->db->select('*')
				 ->from('cus_grievance')
				 ->where('cus_gri_status', '1')
				 ->where('cus_gri_service_pro', $sp_id)
				 ->where('cus_gri_claim', NUll)
				 ->like('cus_gri_grievance', 'Installation')
				 ->join('customer', 'customer.cus_id = cus_grievance.cus_gri_cus_id','left')	
				 ->join('service_provider' , 'cus_grievance.cus_gri_service_pro = service_provider.sp_id', 'left')	
				 ->join('barcode', 'customer.cus_pro_barcode = barcode.bar_barcode', 'left')
				 ->join('product', 'product.pro_id = barcode.bar_pro_id', 'left')		 
				 ->get();

		return $data->result();
	}

	public function service_provider_not_claimed_complaints_others($sp_id)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$days21 = date('Y-m-d H:i:s', strtotime('-21 day', strtotime($now)));

		$data = $this->db->select('*')
				 ->from('cus_grievance')
				 ->where('cus_gri_status', '1')
				 ->where('cus_gri_service_pro', $sp_id)
				 ->where('cus_gri_claim', NUll)
				 ->not_like('cus_gri_grievance', 'Installation')
				 ->join('customer', 'customer.cus_id = cus_grievance.cus_gri_cus_id','left')	
				 ->join('service_provider' , 'cus_grievance.cus_gri_service_pro = service_provider.sp_id', 'left')
				 ->join('barcode', 'customer.cus_pro_barcode = barcode.bar_barcode', 'left')
				 ->join('product', 'product.pro_id = barcode.bar_pro_id', 'left')		 			 
				 ->get();
		/*print_r($data->result());
		exit();*/

		return $data->result();
	}


	public function check_sp_provider($cus_gri_date, $sp_id)
	{

		$data = $this->db->select('*')
				 ->from('cus_grievance')
				 ->where('cus_gri_date <', $cus_gri_date)
				 ->order_by('cus_gri_date', 'DESC')
				 ->get();

		print_r($data->row());
		exit();

		return $data->row();
	}

	public function add_single_claim($sp_id, $sum, $cus_gri_id, $payment_acc)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('claim_sp_id', $sp_id);
		$this->db->set('claim_cus_gri_id', $cus_gri_id);
		$this->db->set('claim_amount', $sum);
		$this->db->set('claim_payment_acc', $payment_acc);
		$this->db->set('claim_datetime', $now);
		$this->db->set('claim_status', '0');

		$data = $this->db->insert('claim');
		$insertId = $this->db->insert_id();
		if($data)
		{
			return $insertId;
		}
		else
		{
			return False;
		}		
	}


	public function add_claim_settlement($claim_id, $amount, $remark)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d');
		$this->db->set('claim_settle_amount', $amount);
		$this->db->set('claim_settle_remark', $remark);
		$this->db->set('claim_issue_date', $now);
		$this->db->set('claim_status', '1');

		$data = $this->db->where('claim_id', $claim_id)->update('claim');
		if ($data) {
			return true;
		} else {
			return false;
		}
	}


	public function add_claim_settlement_by_account($claim_id, $mode, $transcation, $date)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d');
		$this->db->set('claim_mode', $mode);
		$this->db->set('claim_transaction_no', $transcation);
		$this->db->set('claim_date_account', $date);
		$this->db->set('claim_account_status', '1');

		$data = $this->db->where('claim_id', $claim_id)->update('claim');
		if ($data) {
			return true;
		} else {
			return false;
		}
	}

	public function add_single_claim_items($upload = array())
	{		
		$data = $this->db->insert_batch('claim_items', $upload);
		if ($data) {
			return true;
		} else {
			return false;
		}
	}

	public function add_claim_items($sp_id, $cus_gri_id, $particular, $amount, $remark)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('ci_gri_id', $cus_gri_id);
		$this->db->set('ci_particular', $particular);
		$this->db->set('ci_amount', $amount);
		$this->db->set('ci_remark', $remark);
		$this->db->set('ci_datetime', $now);

		$data = $this->db->insert('claim_items');
		if ($data) {
			return true;
		} else {
			return false;
		}
	}

	public function view_complaint_claim_items($cus_gri_id)
	{
		$data = $this->db->select('*')
						->from('claim_items')
						->where('ci_gri_id', $cus_gri_id)
						->get();
		return $data->result();
	}

	public function view_complaint_claim_items_sum($cus_gri_id)
	{
		$data = $this->db->select_sum('ci_amount')
						->from('claim_items')
						->where('ci_gri_id', $cus_gri_id)
						->get();
		return $data->row();
	}

	public function view_cre_claim_items($action_id)
	{
		$data = $this->db->select('*')
						->from('cre_claim_items')
						->where('cci_action_id', $action_id)
						->get();
		return $data->result();
	}

	public function view_cre_claim_items_sum($action_id)
	{
		$data = $this->db->select_sum('cci_amount')
						->from('cre_claim_items')
						->where('cci_action_id', $action_id)
						->get();
		return $data->row();
	}

	/* Used before final submission so a claim header cannot exist without an item. */
	public function count_cre_claim_items($action_id)
	{
		return $this->db->from('cre_claim_items')
			->where('cci_action_id', $action_id)
			->count_all_results();
	}

	public function view_cre_claim_single($action_id)
	{
		$data = $this->db->select('*')
						->from('cre_claim')
						->where('cre_claim_action_id', $action_id)
						->get();
		return $data->row();
	}

	public function update_cus_gri_claim_status($cus_gri_id)
	{
		$this->db->set('cus_gri_claim', '1');

		$data = $this->db->where('cus_gri_id', $cus_gri_id)->update('cus_grievance');
		if($data)
		{
			return TRUE;
		}
		else
		{
			return False;
		}		
	}

	public function update_claim_status($claim_id, $mode, $claim_date)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('claim_mode', $mode);
		$this->db->set('claim_issue_date', $claim_date);
		$this->db->set('claim_status', '1');

		$data = $this->db->where('claim_id', $claim_id)->update('claim');
		if($data)
		{
			return true;
		}
		else
		{
			return False;
		}
	}

	public function add_sp_claims_advance($sp_id, $amount, $ad_date)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('claim_sp_id', $sp_id);
		$this->db->set('claim_cus_gri_id', '0');
		$this->db->set('claim_amount', $amount);
		$this->db->set('claim_issue_date', $ad_date);
		$this->db->set('claim_datetime', $now);
		$this->db->set('claim_status', '2');

		$data = $this->db->insert('claim');
		if($data)
		{
			return true;
		}
		else
		{
			return False;
		}		
	}

	public function make_claim_freeze($claim_id)
	{
		$this->db->set('claim_status', '2');

		$data = $this->db->where('claim_id', $claim_id)->update('claim');
		if($data)
		{
			return true;
		}
		else
		{
			return False;
		}
	}

	public function view_all_claims()
	{
		$data = $this->db->select('*')
						->from('claim')
						->join('service_provider', 'service_provider.sp_id = claim.claim_sp_id', 'left')
						->get();
		return $data->result();
	}

	public function view_all_claims_settled()
	{
		$data = $this->db->select('*')
						->from('claim')
						->join('service_provider', 'service_provider.sp_id = claim.claim_sp_id', 'left')
						->where('claim_status', '1')
						->get();
		return $data->result();
	}

	public function view_all_claims_not_settled()
	{
		$data = $this->db->select('*')
						->from('claim')
						->join('service_provider', 'service_provider.sp_id = claim.claim_sp_id', 'left')
						->where('claim_status', '0')
						->get();
		return $data->result();
	}

	public function view_claim_of_service_provider($sp_id)
	{
		$data = $this->db->select('*')
						->from('claim')
						->join('service_provider', 'service_provider.sp_id = claim.claim_sp_id', 'left')
						->where('claim_sp_id', $sp_id)
						->get();
		return $data->result();
	}

	public function view_claim_of_service_provider_not_settled($sp_id)
	{
		$data = $this->db->select('*')
						->from('claim')
						->join('service_provider', 'service_provider.sp_id = claim.claim_sp_id', 'left')
						->where('claim_sp_id', $sp_id)
						->where('claim_status', '0')
						->get();
		return $data->result();
	}

	public function view_claim_of_service_provider_settled($sp_id)
	{
		$data = $this->db->select('*')
						->from('claim')
						->join('service_provider', 'service_provider.sp_id = claim.claim_sp_id', 'left')
						->where('claim_sp_id', $sp_id)
						->where('claim_status', '1')
						->get();
		return $data->result();
	}

	public function view_claim_of_service_provider_settled_and_advance($sp_id)
	{
		$data = $this->db->select('*')
						->from('claim')
						->join('service_provider', 'service_provider.sp_id = claim.claim_sp_id', 'left')
						->where('claim_sp_id', $sp_id)
						->where_not_in('claim_status', '0')
						->order_by('claim_issue_date', 'ASC')
						->get();
		return $data->result();
	}

	public function view_claim_of_service_provider_settled_sum($sp_id)
	{
		$data = $this->db->select_sum('claim_settle_amount')
						->from('claim')
						->join('service_provider', 'service_provider.sp_id = claim.claim_sp_id', 'left')
						->where('claim_sp_id', $sp_id)
						->where('claim_status', '1')
						->get();
		return $data->row();
	}

	public function view_claim_of_service_provider_settled_sum_by_account($sp_id)
	{
		$data = $this->db->select_sum('claim_settle_amount')
						->from('claim')
						->join('service_provider', 'service_provider.sp_id = claim.claim_sp_id', 'left')
						->where('claim_sp_id', $sp_id)
						->where('claim_status', '1')
						->where('claim_account_status', '1')
						->get();
		return $data->row();
	}

	public function view_claim_of_service_provider_advance_sum($sp_id)
	{
		$data = $this->db->select_sum('claim_amount')
						->from('claim')
						->join('service_provider', 'service_provider.sp_id = claim.claim_sp_id', 'left')
						->where('claim_sp_id', $sp_id)
						->where('claim_status', '2')
						->get();
		return $data->row();
	}

	public function view_single_claim($claim_id)
	{
		$data = $this->db->select('*')
						->from('claim')
						->where('claim_id', $claim_id)
						->join('service_provider', 'service_provider.sp_id = claim.claim_sp_id', 'left')
						->get();
		return $data->row();
	}

	public function view_single_claim_items($claim_id)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');

		$data = $this->db->select('*')
				 ->from('claim_items')
				 ->where('ci_claim_id', $claim_id)
				 ->join('cus_grievance', 'cus_grievance.cus_gri_id = claim_items.ci_gri_id','left')
				 ->join('customer', 'customer.cus_id = cus_grievance.cus_gri_cus_id','left')	
				 //->join('service_provider' , 'cus_grievance.cus_gri_service_pro = service_provider.sp_id', 'left')
				 ->join('barcode', 'barcode.bar_barcode = customer.cus_pro_barcode', 'left')
				 ->join('product', 'product.pro_id = barcode.bar_pro_id', 'left')			 
				 ->get();

		return $data->result();
	}



	public function view_claim_of_settled_by_crm_prnding_by_account()
	{
		$data = $this->db->select('*')
						->from('claim')
						->join('service_provider', 'service_provider.sp_id = claim.claim_sp_id', 'left')
						->where('claim_status', '1')
						->where('claim_account_status', '0')
						->get();
		return $data->result();
	}

	public function view_claim_of_settled_by_crm_and_account()
	{
		$data = $this->db->select('*')
						->from('claim')
						->join('service_provider', 'service_provider.sp_id = claim.claim_sp_id', 'left')
						->where('claim_status', '1')
						->where('claim_account_status', '1')
						->get();
		return $data->result();
	}


	public function add_bill_of_distributor($bill_to, $sub_dist, $consignee, $mobile, $address, $pincode, $date, $himali, $labour)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$deal_id = $this->session->userdata('deal_id');
		$this->db->set('db_bill_to', $bill_to);
		$this->db->set('db_deal_id', $deal_id);
		$this->db->set('db_sub_deal_id', $sub_dist);
		$this->db->set('db_name', $consignee);
		$this->db->set('db_phone', $mobile);
		$this->db->set('db_address', $address);
		$this->db->set('db_pincode', $pincode);
		$this->db->set('db_date', $date);
		$this->db->set('db_himali_charge', $himali);
		$this->db->set('db_labour', $labour);
		$this->db->set('db_status', '0');
		$this->db->set('db_datetime', $now);

		$data = $this->db->insert('dealer_bill');
		$insertId = $this->db->insert_id();
		if($data)
		{
			return $insertId;
		}
		else {
			return false;
		}

	}

	public function make_bill_item_bi_deal_bill($bi_pro_id)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('bi_deal_bill', '1');

		$data = $this->db->where('bi_pro_id', $bi_pro_id)->update('bill_items');
		if ($data) {
			return true;
		}
	}

	public function make_bill_item_bi_deal_un_billed($dbi_bar_id)
	{
		$this->db->set('bi_deal_bill', NUll);

		$data = $this->db->where('bi_pro_id', $dbi_bar_id)->update('bill_items');
		if ($data) {
			return true;
		}
		else
		{
			return false;
		}
	}

	public function add_bill_items_of_dealer($upload = array())
	{		
		$data = $this->db->insert_batch('deal_bill_items', $upload);
		if ($data) {
			return true;
		} else {
			return false;
		}	
	}

	public function delete_dealer_bill_item_single($dbi_bar_id)
	{
		$data = $this->db->where('dbi_bar_id', $dbi_bar_id)->delete('deal_bill_items');
		if ($data) 
		{
			return TRUE;
		}
		else
		{
			return false;
		}
	}

	public function view_bill_of_distributor($deal_id)
	{
		$data = $this->db->select('*')
				->from('dealer_bill')
				->where('db_deal_id', $deal_id)
				->get();
		if ($data) {
			return $data->result();
		} else {
			return False;
		}
		
	}

	public function view_bill_of_distributor_single($deal_id, $db_id)
	{
		$data = $this->db->select('*')
				->from('dealer_bill')
				->where('db_deal_id', $deal_id)
				->where('db_id', $db_id)
				->get();
		if ($data) {
			return $data->row();
		} else {
			return False;
		}
	}

	public function view_bill_items_of_distributor_single($db_id)
	{
		$data = $this->db->select('*')
					->from('deal_bill_items')
					->where('dbi_bill_id', $db_id)
					->join('barcode','barcode.bar_id = deal_bill_items.dbi_bar_id', 'left')
					->join('product','product.pro_id = barcode.bar_pro_id', 'left')
					->get();
		return $data->result();
	}

	public function sum_bill_items_of_distributor_single($db_id)
	{
		$data = $this->db->select_sum('dbi_amount')
					->from('deal_bill_items')
					->where('dbi_bill_id', $db_id)
					->get();
		return $data->row();	
	}


	public function check_barcode_is_billed($bar)
	{
		$data = $this->db->select('*')
						->from('bill_items')
						->join('barcode', 'barcode.bar_id = bill_items.bi_pro_id', 'left')
						->join('transport', 'transport.trans_id = bill_items.bi_bill_id')
						->join('state', 'state.state_id = transport.t_state', 'left')
						->join('service_provider', 'service_provider.sp_id = transport.t_sp_id','left')
						->join('dealer', 'dealer.deal_id = transport.t_dis_id','left')
						->where('bar_barcode', $bar)
						->get();

		/*echo('<pre>');
		print_r($data->row());
		exit();*/
		return $data->row();
	}

	public function check_spare_barcode_is_billed($bar)
	{
		$data = $this->db->select('*')
						->from('bill_items_spare')
						->join('barcode_spare', 'barcode_spare.bs_id = bill_items_spare.bis_spare_id', 'left')
						->join('transport', 'transport.trans_id = bill_items_spare.bis_bill_id')
						->join('state', 'state.state_id = transport.t_state', 'left')
						->join('service_provider', 'service_provider.sp_id = transport.t_sp_id','left')
						->join('dealer', 'dealer.deal_id = transport.t_dis_id','left')
						->where('bs_barcode', $bar)
						->get();

		/*echo('<pre>');
		print_r($data->row());
		exit();*/
		return $data->row();
	}


	public function add_lead_source($lead_source)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		
		$this->db->set('ls_name', $lead_source);
		$this->db->set('ls_datetime', $now);

		$data = $this->db->insert('lead_source');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}		
	}

	public function view_lead_source()
	{
		$data = $this->db->Select('*')
						->from('lead_source')
						->get();
		return $data->result();
	}

	public function delete_lead_source($ls_id)
	{
		return $this->db->where('ls_id', $ls_id)->delete('lead_source');
	}

	public function assign_cre($lead_id, $cre)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		
		$this->db->set('lead_emp_id', $cre);

		$data = $this->db->where('lead_id', $lead_id)->update('leads');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}		
	}

	public function add_close_reason($reason)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		
		$this->db->set('cr_name', $reason);
		$this->db->set('cr_status', '1');
		$this->db->set('cr_datetime', $now);

		$data = $this->db->insert('close_reason');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}		
	}

	public function view_close_reason()
	{
		$data = $this->db->Select('*')
						->from('close_reason')
						->get();
		return $data->result();
	}

	public function add_dispatch_source($lead_source)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		
		$this->db->set('ds_name', $lead_source);
		$this->db->set('ds_datetime', $now);

		$data = $this->db->insert('dispatch_source');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}		
	}

	public function view_dispatch_source()
	{
		$data = $this->db->Select('*')
						->from('dispatch_source')
						->get();
		return $data->result();
	}

	public function delete_dispatch_source($ds_id)
	{
		return $this->db->where('ds_id', $ds_id)->delete('dispatch_source');
	}


	public function add_amc_item_type($item)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		
		$this->db->set('ait_name', $item);
		$this->db->set('ait_datetime', $now);

		$data = $this->db->insert('amc_items_types');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}		
	}

	public function view_amc_item_type()
	{
		$data = $this->db->Select('*')
						->from('amc_items_types')
						->get();
		return $data->result();
	}

	public function delete_amc_item_type($ait_id)
	{
		return $this->db->where('ait_id', $ait_id)->delete('amc_items_types');
	}


	public function add_amc($customer, $amc_date, $plan, $machine)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		
		$this->db->set('amc_cus_id', $customer);
		$this->db->set('amc_startdate', $amc_date);
		$this->db->set('amc_plan', $plan);
		$this->db->set('amc_machine', $machine);
		$this->db->set('amc_status', '1');
		$this->db->set('amc_datetime', $now);

		$data = $this->db->insert('amc');
		$insertId = $this->db->insert_id();
		if($data)
		{
			return $insertId;
		}
		else {
			return false;
		}		
	}

	public function add_amc_record($amc_id, $amc_date, $plan)
	{
		$firstservice = date("Y-m-d", strtotime('+182 days', strtotime($amc_date)));
		$secondservice = date("Y-m-d", strtotime('+365 days', strtotime($amc_date)));
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');

		$this->db->set('ar_amc_id', $amc_id);
		$this->db->set('ar_amc_plan', $plan);
		$this->db->set('ar_session', $plan);
		$this->db->set('ar_first_service', $firstservice);
		$this->db->set('ar_second_service', $secondservice);		
		$this->db->set('ar_status', '1');
		$this->db->set('ar_datetime', $now);

		$data = $this->db->insert('amc_records');

		if($data)
		{
			return true;
		}
		else {
			return false;
		}	

	}

	public function update_amc($amc_id, $amc_date, $plan, $machine)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		
		
		$this->db->set('amc_startdate', $amc_date);
		$this->db->set('amc_plan', $plan);
		$this->db->set('amc_machine', $machine);
		$this->db->set('amc_status', '1');
		
		$data = $this->db->where('amc_id', $amc_id)->update('amc');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function view_all_amc()
	{
		$data = $this->db->select('*')
					->from('amc')
					->join('customer', 'customer.cus_id = amc.amc_cus_id', 'left')
					->join('city' , 'city.city_id = customer.cus_district', 'left')
				 	->join('state' , 'state.state_id = customer.cus_state', 'left')
				 	->join('town' , 'town.town_id = customer.cus_town', 'left')
				 	->join('zone' , 'zone.zone_id = customer.cus_zone', 'left')
				 	->join('dealer', 'dealer.deal_id = customer.cus_dealer', 'left')	
					->get();

		return $data->result();
	}

	public function view_all_amc_of_customer($cus_id)
	{
		$data = $this->db->select('*')
					->from('amc')
					->join('customer', 'customer.cus_id = amc.amc_cus_id', 'left')
					->join('city' , 'city.city_id = customer.cus_district', 'left')
				 	->join('state' , 'state.state_id = customer.cus_state', 'left')
				 	->join('town' , 'town.town_id = customer.cus_town', 'left')
				 	->join('zone' , 'zone.zone_id = customer.cus_zone', 'left')
				 	->join('dealer', 'dealer.deal_id = customer.cus_dealer', 'left')
				 	->where('amc_cus_id', $cus_id)	
					->get();

		return $data->result();
	}

	public function view_last_amc_of_customer($cus_id)
	{
		$data = $this->db->select('*')
					->from('amc')
					->join('customer', 'customer.cus_id = amc.amc_cus_id', 'left')
					->join('city' , 'city.city_id = customer.cus_district', 'left')
				 	->join('state' , 'state.state_id = customer.cus_state', 'left')
				 	->join('town' , 'town.town_id = customer.cus_town', 'left')
				 	->join('zone' , 'zone.zone_id = customer.cus_zone', 'left')
				 	->join('dealer', 'dealer.deal_id = customer.cus_dealer', 'left')
				 	->join('amc_plan', 'amc_plan.ap_name = amc.amc_plan', 'left')
				 	->where('amc_cus_id', $cus_id)	
				 	->order_by('amc_startdate', 'DESC')
					->get();
		if ($data->row()) 
		{
			return $data->row();
		}
		else
		{
			return false;
		}
		
	}

	public function view_all_amc_limit($limit)
	{
		$data = $this->db->select('*')
					->from('amc')
					->join('customer', 'customer.cus_id = amc.amc_cus_id', 'left')
					->join('city' , 'city.city_id = customer.cus_district', 'left')
				 	->join('state' , 'state.state_id = customer.cus_state', 'left')
				 	->join('town' , 'town.town_id = customer.cus_town', 'left')
				 	->join('zone' , 'zone.zone_id = customer.cus_zone', 'left')
				 	->join('dealer', 'dealer.deal_id = customer.cus_dealer', 'left')
				 	->limit($limit)	
					->get();

		return $data->result();
	}

	public function view_active_amc_count()
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d');
		$nn = date('Y-m-d', strtotime('-1 year', strtotime($now)));
		/*print_r($nn);
		exit;*/
		$data = $this->db->select('*')
					->from('amc')
					->join('customer', 'customer.cus_id = amc.amc_cus_id', 'left')
					->join('city' , 'city.city_id = customer.cus_district', 'left')
				 	->join('state' , 'state.state_id = customer.cus_state', 'left')
				 	->join('town' , 'town.town_id = customer.cus_town', 'left')
				 	->join('zone' , 'zone.zone_id = customer.cus_zone', 'left')
				 	->join('dealer', 'dealer.deal_id = customer.cus_dealer', 'left')
				 	->where('amc_startdate >=', $nn)
					->get();

		return $data->num_rows();
	}


	public function view_active_amc()
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d');
		$nn = date('Y-m-d', strtotime('-1 year', strtotime($now)));
		$data = $this->db->select('*')
					->from('amc')
					->join('customer', 'customer.cus_id = amc.amc_cus_id', 'left')
					->join('city' , 'city.city_id = customer.cus_district', 'left')
				 	->join('state' , 'state.state_id = customer.cus_state', 'left')
				 	->join('town' , 'town.town_id = customer.cus_town', 'left')
				 	->join('zone' , 'zone.zone_id = customer.cus_zone', 'left')
				 	->join('dealer', 'dealer.deal_id = customer.cus_dealer', 'left')
				 	->where('amc_startdate >=', $nn)	
					->get();

		return $data->result();
	}

	public function view_all_amc_count()
	{
		$data = $this->db->select('*')
					->from('amc')
					->join('customer', 'customer.cus_id = amc.amc_cus_id', 'left')
					->join('city' , 'city.city_id = customer.cus_district', 'left')
				 	->join('state' , 'state.state_id = customer.cus_state', 'left')
				 	->join('town' , 'town.town_id = customer.cus_town', 'left')
				 	->join('zone' , 'zone.zone_id = customer.cus_zone', 'left')
				 	->join('dealer', 'dealer.deal_id = customer.cus_dealer', 'left')	
					->get();

		return $data->num_rows();
	}

	public function add_amc_items($upload = array())
	{		
		$data = $this->db->insert_batch('amc_items', $upload);
		if ($data) {
			return true;
		} else {
			return false;
		}
		
	}

	public function view_amc_items_of_machine($amc_id)
	{
		$data = $this->db->select('*')
					->from('amc_items')
					->where('ai_amc_id', $amc_id)
					->join('amc_items_types', 'amc_items_types.ait_id = amc_items.ai_item_id', 'left')
					->get();
		return $data->result();
	}

	public function delete_amc_item($ai_id)
	{
		return $this->db->where('ai_id', $ai_id)->delete('amc_items');
	}

	public function view_amc_records($amc_id)
	{
		$data = $this->db->select('*')
					->from('amc_records')
					->where('ar_amc_id', $amc_id)
					->get();
		return $data->result();
	}

	public function start_packaging($trans_id)
	{
		$this->db->set('t_pack_start', '1');
		
		$data = $this->db->where('trans_id', $trans_id)->update('transport');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function complete_packaging($trans_id)
	{
		$this->db->set('t_pack_start', '1');
		$this->db->set('t_pack_end', '1');
		
		$data = $this->db->where('trans_id', $trans_id)->update('transport');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function store_packeging_without_scan($trans_id)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		
		$this->db->set('tws_trans_id', $trans_id);
		$this->db->set('tws_datetime', $now);
		
		$data = $this->db->insert('trans_wihout_scan');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
		
	}














































































	public function view_pro_manager()
	{
		$data = $this->db->select('*')
					->from('emp')
					->where('emp_role', '27')
					->get();

		return $data->result();
	}
	public function view_stock_manager()
	{
		$data = $this->db->select('*')
					->from('emp')
					->where('emp_role', '21')
					->get();

		return $data->result();
	}

	public function view_pro_man_fac($emp_id)
	{
		$data = $this->db->select('*')
					->from('factory')
					->where('fac_pro_manager', $emp_id)
					->get();

		return $data->result();
	}

	public function add_production_detail($emp_id, $fac_id, $aoc_no, $start_date, $end_date, $cut_list, $hot_press, $panel_saw_cutting, $panel_saw_grouping, $bim_saw, $edge_blending, $multi_boring, $hing_boring, $paint_shop, $assemble, $packing, $order_status)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$this->db->set('pro_fac_id', $fac_id);
		$this->db->set('pro_emp_id', $emp_id);
		$this->db->set('pro_aoc_no', $aoc_no);

		$this->db->set('pro_start_date', $start_date);
		$this->db->set('pro_end_date', $end_date);
		$this->db->set('pro_cutting_list', $cut_list);
		$this->db->set('pro_hot_press', $hot_press);
		$this->db->set('pro_panel_saw_cutting', $panel_saw_cutting);
		$this->db->set('pro_panel_saw_grouping', $panel_saw_grouping);
		$this->db->set('pro_bim_saw', $bim_saw);
		$this->db->set('pro_edge_blending', $edge_blending);
		$this->db->set('pro_multi_boring', $multi_boring);
		$this->db->set('pro_hing_boring', $hing_boring);
		$this->db->set('pro_paint_shop', $paint_shop);
		$this->db->set('pro_assemble', $assemble);
		$this->db->set('pro_packing', $packing);
		$this->db->set('pro_order_status', $order_status);
		

		$data = $this->db->insert('production');
		if($data)
		{
			return TRUE;
		}
		else
		{
			return False;
		}
	}

	public function view_production()
	{
		$data = $this->db->select('*')
						->from('production')
						->join('factory', 'factory.fac_id = production.pro_fac_id')
						->join('aoc_detail' , 'production.pro_aoc_no = aoc_detail.aoc_id' , 'left')
						->order_by('pro_enter_time' , 'DESC')
						->get();
		return $data->result();
	}

	public function view_single_production($pro_id)
	{
		$data = $this->db->select('*')
						->from('production')
						->join('factory', 'factory.fac_id = production.pro_fac_id')
						->join('aoc_detail' , 'production.pro_aoc_no = aoc_detail.aoc_id' , 'left')
						->where('pro_id', $pro_id)
						->order_by('pro_enter_time' , 'DESC')
						->get();
		return $data->row();
	}

	public function update_schedule($schedule, $fac_id)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$this->db->set('fac_schedule', $schedule);
		$data = $this->db->where('fac_id', $fac_id)->update('factory');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function add_unit($emp_id, $unit)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$this->db->set('unit_name', $unit);
		$this->db->set('unit_emp_id', $emp_id);

		$data = $this->db->insert('unit');
		if($data)
		{
			return TRUE;
		}
		else
		{
			return False;
		}

	}
	public function view_unit()
	{
		$data = $this->db->select('*')
						->from('unit')
						->get();

		return $data->result();
	}

	public function get_stock_manager_factory($emp_id)
	{
		$data = $this->db->select('*')
						->from('factory')
						->where('fac_stock_manager', $emp_id)
						->join('emp', 'emp.emp_id = factory.fac_stock_manager', 'left')
						->get();
		return $data->row();
	}

	public function add_stock_item($stock_mng_id, $stock_fac_id, $itemname, $quantity, $unit, $cat)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$this->db->set('stock_mag_id', $stock_mng_id);
		$this->db->set('stock_fac_id', $stock_fac_id);
		$this->db->set('stock_item', $itemname);
		$this->db->set('stock_quantity', $quantity);
		$this->db->set('stock_unit', $unit);
		$this->db->set('stock_cat', $cat);


		$data = $this->db->insert('stockitems');
		if($data)
		{
			return TRUE;
		}
		else
		{
			return False;
		}
	}

	public function view_item_stock_mng($emp_id)
	{
		$data = $this->db->select('*')
						->from('stockitems')
						->where('stock_mag_id' , $emp_id)
						->join('factory' , 'factory.fac_id = stockitems.stock_fac_id', 'left')
						->join('unit' , 'unit.unit_id = stockitems.stock_unit', 'left')
						->join('vend_stock_cat' , 'vend_stock_cat.vsc_id = stockitems.stock_cat', 'left')
						->get();
		return $data->result();
	}

	

	public function get_aoc_details()
	{
		$data = $this->db->select('*')
						->from('aoc_detail')
						->join('emp', 'emp.emp_id = aoc_detail.aoc_des_id', 'left')
						->order_by('aoc_no' , 'ASC')
						->get();
		return $data->result();
	}
	public function get_single_aoc($pro_id)
	{
		$data = $this->db->select('*')
						->from('aoc_detail')
						->where('aoc_id', $pro_id)
						->get();
		return $data->result();
	}

	public function get_helper()
	{
		$data = $this->db->select('*')
						->from('emp')
						->where('emp_role', '12')
						->get();
		return $data->result();
	}
	public function issue_stock_item($emp_id, $aoc_no, $item_id, $helper, $quantity)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('iss_emp_id', $emp_id);
		$this->db->set('iss_aoc_no', $aoc_no);
		$this->db->set('iss_item_id', $item_id);
		$this->db->set('iss_quantity', $quantity);
		$this->db->set('iss_helper', $helper);
		$this->db->set('iss_date', $now);

		$data = $this->db->insert('stock_issue');

		$r = $this->db->select('*')
						->from('stockitems')
						->where('stock_id', $item_id)
						->get();
		$amt = $r->row();
		
		$newquantity = $amt->stock_quantity - $quantity;

		$this->db->set('stock_quantity', $newquantity);

		$data1 = $this->db->where('stock_id', $item_id)->update('stockitems');

		if($data)
		{
			return TRUE;
		}
		else
		{
			return False;
		}
	}



	public function add_it_product($pro_name, $rene_date, $remark)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$this->db->set('it_name', $pro_name);
		$this->db->set('it_rene_date', $rene_date);
		$this->db->set('it_remark', $remark);

		$data = $this->db->insert('it_product');

		if($data)
		{
			return TRUE;
		}
		else
		{
			return False;
		}
	}

	public function view_it_product()
	{
		$data = $this->db->select('*')
					->from('it_product')
					->order_by('it_rene_date', 'ASC')
					->get();

		return $data->result();
	}
	public function view_single_it_product($it_id)
	{
		$data = $this->db->select('*')
						->from('it_product')
						->where('it_id' , $it_id)
						->get();
		return $data->row();
	}

	public function update_it_product($it_id, $pro_name, $rene_date, $remark)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$this->db->set('it_name', $pro_name);
		$this->db->set('it_rene_date', $rene_date);
		$this->db->set('it_remark', $remark);

		$data = $this->db->where('it_id', $it_id)->update('it_product');

		if($data)
		{
			return TRUE;
		}
		else
		{
			return False;
		}
	}

	public function add_machine($mac_service_date, $mac_name, $mac_efficiency)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$this->db->set('mac_name', $mac_name);
		$this->db->set('mac_service_date', $mac_service_date);
		$this->db->set('mac_efficency', $mac_efficiency);

		$data = $this->db->insert('machine');

		if($data)
		{
			return TRUE;
		}
		else
		{
			return False;
		}
	}
	public function view_machine()
	{
		$data = $this->db->select('*')
					->from('machine')
					->get();

		return $data->result();
	}

	public function view_factory_machine($fac_id)
	{
		$data = $this->db->select('*')
						 ->from('machine')
						 ->where('mac_fac_id', $fac_id)
						 ->get();

		return $data->result();
	}

	public function view_machine_work($mac_id)
	{
		$data = $this->db->select('*')
						 ->from('machine')
						 ->where('mac_id', $mac_id)
						 ->join('machine_actual', 'machine_actual.mac_ac_mac_id = machine.mac_id', 'left')
						 ->join('aoc_detail', 'machine_actual.mac_ac_aoc_id = aoc_detail.aoc_id', 'left')
						 ->get();

		return $data->result();
	}


	public function add_social_image($emp_id, $img_name, $social_image, $social_plt)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('social_purpose', $img_name);
		$this->db->set('social_img', $social_image);
		$this->db->set('social_emp_id', $emp_id);
		$this->db->set('social_plt', $social_plt);
		$this->db->set('social_date',$now);

		$data = $this->db->insert('social_media');

		if($data)
		{
			return TRUE;
		}
		else
		{
			return False;
		}
	}
	public function view_social_image()
	{
		$data = $this->db->select('*')
					->from('social_media')
					->join('social_plt', 'social_plt.sp_id = social_media.social_plt', 'left')
					->order_by('social_date', 'DESC')
					->get();

		return $data->result();
	}
	public function view_social_image_emp()
	{
		$data = $this->db->select('*')
					->from('social_media')
					->join('emp', 'emp.emp_id = social_media.social_emp_id', 'left')
					->join('social_plt' , 'social_plt.sp_id = social_media.social_plt', 'left')
					->order_by('social_date', 'DESC')
					->get();

		return $data->result();
	}

	public function add_aoc_record($emp_id, $aoc, $client_name, $pro_date, $del_date, $pro_detail, $remark  )
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('aoc_des_id', $emp_id);
		$this->db->set('aoc_no', $aoc);
		$this->db->set('aoc_client_name', $client_name);
		$this->db->set('aoc_item_name', $pro_detail);
		$this->db->set('aoc_pro_date', $pro_date);
		$this->db->set('aoc_delivery_date', $del_date);
		$this->db->set('aoc_remark', $remark);
		$this->db->set('aoc_add_date', $now);

		$data = $this->db->insert('aoc_detail');

		if($data)
		{
			return TRUE;
		}
		else
		{
			return False;
		}
	}

	public function view_aoc($emp_id)
	{
		$data = $this->db->select('*')
					->from('aoc_detail')
					->where('aoc_des_id', $emp_id)
					->get();

		return $data->result();
	}

	public function get_installers()
	{
		$data = $this->db->select('*')
					->from('emp')
					->where('emp_role', '16')
					->order_by('emp_name', 'DESC')
					->get();

		return $data->result();
	}

	public function get_helpers()
	{
		$data = $this->db->select('*')
					->from('emp')
					->where('emp_role','12')
					->order_by('emp_name', 'DESC')
					->get();

		return $data->result();
	}

	public function add_installation($aoc_no, $installer, $helper, $remark, $pro_img, $date)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('inst_aoc', $aoc_no);
		$this->db->set('inst_installer', $installer);
		$this->db->set('inst_helper', $helper);
		$this->db->set('inst_image', $pro_img);
		$this->db->set('inst_remark', $remark);
		$this->db->set('inst_date', $date);
		$this->db->set('inst_enter_date', $now);

		$data = $this->db->insert('installation');

		if($data)
		{
			return TRUE;
		}
		else
		{
			return False;
		}
	}

	public  function view_installation()
	{
		$data = $this->db->select('*')
					->from('installation')
					->join('emp', 'emp.emp_id = installation.inst_installer', 'left')
					->join('aoc_detail', 'aoc_detail.aoc_id = installation.inst_aoc','left')
					->get();

		return $data->result();
	}

	public function view_single_installation($aoc_id)
	{
		$data = $this->db->select('*')
					->from('installation')
					->where('inst_aoc', $aoc_id)
					->join('emp', 'emp.emp_id = installation.inst_installer', 'left')
					->join('aoc_detail', 'aoc_detail.aoc_id = installation.inst_aoc','left')
					->get();

		return $data->result();
	}

	public function add_dispatch($aoc_no, $material, $remark, $date, $pending, $vehicle)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('dis_aoc_id', $aoc_no);
		$this->db->set('dis_material', $material);
		$this->db->set('dis_remark', $remark);
		$this->db->set('dis_date', $date);
		$this->db->set('dis_pending', $pending);
		$this->db->set('dis_vehicle', $vehicle);
		$this->db->set('dis_add_date', $now);

		$data = $this->db->insert('dispatch');

		if($data)
		{
			return TRUE;	
		}
		else
		{
			return False;
		}
	}

	public  function view_dispatch()
	{
		$data = $this->db->select('*')
					->from('dispatch')
					//->join('emp', 'emp.emp_id = installation.inst_installer', 'left')
					->join('aoc_detail', 'aoc_detail.aoc_id = dispatch.dis_aoc_id','left')
					->get();

		return $data->result();
	}

	public function view_single_dispatch($aoc_id)
	{
		$data = $this->db->select('*')
					->from('dispatch')
					//->join('emp', 'emp.emp_id = installation.inst_installer', 'left')
					->where('dis_aoc_id' , $aoc_id)
					->join('aoc_detail', 'aoc_detail.aoc_id = dispatch.dis_aoc_id','left')
					->get();

		return $data->result();
	}

	public function add_grievance($emp_id, $grievance)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('gri_emp_id', $emp_id);
		$this->db->set('gri_grievance', $grievance);
		$this->db->set('gri_date', $now);

		$data = $this->db->insert('grievance');

		if($data)
		{
			return TRUE;
		}
		else
		{
			return False;
		}

	}

	public function view_grievance_all()
	{
		$data = $this->db->select('*')
					->from('grievance')
					->join('emp', 'emp.emp_id = grievance.gri_emp_id', 'left')
					->where('gri_status' , '0')
					->get();

		return $data->result();
	}
	public function view_single_grievance($gri_id)
	{
		$data = $this->db->select('*')
					->from('grievance')
					->join('emp', 'emp.emp_id = grievance.gri_emp_id', 'left')
					->where('gri_id', $gri_id)
					->order_by('gri_date', 'DESC')
					->get();

		return $data->row();
	}

	public function update_grievance($gri_id, $reply)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('gri_id', $gri_id);
		$this->db->set('gri_reply', $reply);
		$this->db->set('gri_status' , '1');
		$this->db->set('gri_date', $now);

		$data = $this->db->where('gri_id', $gri_id)->update('grievance');

		if($data)
		{
			return TRUE;
		}
		else
		{
			return False;
		}
	}

	public function view_grievance_all_reply()
	{
		$data = $this->db->select('*')
					->from('grievance')
					->join('emp', 'emp.emp_id = grievance.gri_emp_id', 'left')
					->where('gri_status' , '1')
					->order_by('gri_date', 'DESC')
					->get();

		return $data->result();
	}

	public function view_emp_gri($emp_id)
	{
		$data = $this->db->select('*')
					->from('grievance')
					->join('emp', 'emp.emp_id = grievance.gri_emp_id', 'left')
					->where('gri_emp_id' , $emp_id)
					->order_by('gri_date', 'DESC')
					->get();

		return $data->result();
	}

	public function view_all_expenses()
	{	
		$data = $this->db->select_sum('exd_amt')
					->select('exp_id, , exp_name, exp_value')
					->from('expenses_data')
					->group_by('exd_for')
					->join('expenses' , 'expenses.exp_id = expenses_data.exd_for', 'left')
					->get();

		return $data->result();
	}

	public function view_all_expenses_between($start, $end)
	{
		$where = array(
			  "exd_date <=" => $start,
			  "exd_date >=" => $end
			);
		$data = $this->db->select_sum('exd_amt')
					->select('exp_id, , exp_name, exp_value')
					->from('expenses_data')
					->group_by('exd_for')
					->join('expenses' , 'expenses.exp_id = expenses_data.exd_for', 'left')
					->where('exd_date >=' , $start)
					->where('exd_date <=', $end)
					->get();
		return $data->result();

	}

	public function view_single_expense($exp_id)
	{
		$data = $this->db->select('*')
					->from('expenses_data')
					->join('expenses' , 'expenses.exp_id = expenses_data.exd_for', 'left')
					->where('exd_for' , $exp_id)
					->get();
		return $data->result();
	}

	public function view_all_expenses_account()
	{
		$data = $this->db->select('*')
						->from('expenses_data')
						->join('expenses' , 'expenses.exp_id = expenses_data.exd_for', 'left')
						->order_by('exd_date' , 'DESC')
						->get();
		return $data->result(); 
	}

	public function view_all_expenses_account_bt_dates($sdate,$edate)
	{
		$data = $this->db->select('*')
						->from('expenses_data')
						->join('expenses' , 'expenses.exp_id = expenses_data.exd_for', 'left')
						->order_by('exd_date' , 'DESC')
						->where('exd_date >=', $sdate)
						->where('exd_date <=', $edate)
						->get();
		return $data->result(); 
	}

	public function view_all_expenses_by_type_bt_dates($expense,$sdate,$edate)
	{
		$data = $this->db->select('*')
						->from('expenses_data')
						->join('expenses' , 'expenses.exp_id = expenses_data.exd_for', 'left')
						->order_by('exd_date' , 'DESC')
						->where('exd_for', $expense)
						->where('exd_date >=', $sdate)
						->where('exd_date <=', $edate)
						->get();
		return $data->result(); 
	}

	public function view_current_stock()
	{
		$data = $this->db->select('*')
						->from('stockitems')
						->join('emp', 'emp.emp_id = stockitems.stock_mag_id', 'left')
						->join('factory' , 'factory.fac_id = stockitems.stock_fac_id', 'left')
						->get();
		return $data->result();
	}

	public function view_stock_added()
	{
		$data = $this->db->select('*')
						->from('stock_add')
						->join('emp', 'emp.emp_id = stock_add.st_add_emp_id', 'left')
						->join('stockitems' , 'stock_add.st_add_item_id = stockitems.stock_id', 'left')
						->get();
		return $data->result();
	}

	public function view_stock_issued()
	{
		$data = $this->db->select('*')
						->from('stock_issue')
						->join('emp', 'emp.emp_id = stock_issue.iss_helper', 'left')
						->join('stockitems' , 'stock_issue.iss_item_id = stockitems.stock_id', 'left')
						->join('aoc_detail', 'aoc_detail.aoc_id = stock_issue.iss_aoc_no', 'left')
						->order_by('iss_date')
						->get();
		return $data->result();
	}

	public function upload_production_aoc_details($emp_id, $aoc_no, $mat_file , $mat_remark, $chart_file, $chart_remark , $work_days , $cleint, $hard_file, $hard_remark)
	{
		$check = $this->db->select('*')
							->from('production_manger')
							->where('pro_mag_aoc_no' , $aoc_no)
							->get();
		if($check->num_rows())
		{
			return False;
		}
		else
		{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('pro_mag_emp_id', $emp_id);
		$this->db->set('pro_mag_aoc_no', $aoc_no);
		$this->db->set('pro_mag_mat_file', $mat_file);
		$this->db->set('pro_mag_mat_remark' , $mat_remark);
		$this->db->set('pro_mag_chart_file' , $chart_file);
		$this->db->set('pro_mag_chart_remark' , $chart_remark);
		$this->db->set('pro_mag_working_day' , $work_days);
		$this->db->set('pro_mag_client', $cleint);
		$this->db->set('pro_mag_hard_file', $hard_file);
		$this->db->set('pro_mag_hard_remark', $hard_remark);
		$this->db->Set('pro_mag_time', $now);


		$data = $this->db->insert('production_manger');

			if($data)
			{
				return TRUE;
			}
			else
			{
				return False;
			}
		}
	}

	public function view_production_details()
	{
		$data = $this->db->select('*')
						->from('production_manger')
						->join('emp', 'emp.emp_id = production_manger.pro_mag_emp_id', 'left')
						->join('aoc_detail' , 'aoc_detail.aoc_id = production_manger.pro_mag_aoc_no', 'left')
						->order_by('pro_mag_time', 'DESC')
						->get();
		return $data->result();
	}

	public function view_production_details_single($aoc_id)
	{
		$data = $this->db->select('*')
						->from('production_manger')
						->join('emp', 'emp.emp_id = production_manger.pro_mag_emp_id', 'left')
						->join('aoc_detail' , 'aoc_detail.aoc_id = production_manger.pro_mag_aoc_no', 'left')
						->where('pro_mag_aoc_no', $aoc_id)
						->get();
		return $data->result();
	}



	public function add_machine_ideal_aoc($emp_id, $aoc_id, $mac_id, $quantity)
	{
		$d = $this->db->select('mac_efficency')
						->from('machine')
						->where('mac_id', $mac_id)
						->get();
		$r = $d->row();
		
		$time = $r->mac_efficency * $quantity; 
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('mac_il_aoc_id', $aoc_id);
		$this->db->set('mac_il_mac_id', $mac_id);
		$this->db->set('mac_il_quantity', $quantity);
		$this->db->set('mac_il_time', $time);
		$this->db->set('mac_il_emp_id', $emp_id);
		$this->db->set('mac_il_datetime', $now);

		$data = $this->db->insert('machine_ideal');

		if($data)
		{
			return TRUE;
		}
		else
		{
			return False;
		}
		
	}
	public function view_machine_ideal_aoc()
	{
		$data = $this->db->select('*')
					->from('machine_ideal')
					->join('machine', 'machine_ideal.mac_il_mac_id = machine.mac_id', 'left')
					->join('aoc_detail', 'machine_ideal.mac_il_aoc_id = aoc_detail.aoc_id', 'left')
					->get();

		return $data->result();
	}

	public function view_machine_ideal_aoc_single($aoc_id)
	{
		$data = $this->db->select('*')
					->from('machine_ideal')
					->join('machine', 'machine_ideal.mac_il_mac_id = machine.mac_id', 'left')
					->join('aoc_detail', 'machine_ideal.mac_il_aoc_id = aoc_detail.aoc_id', 'left')
					->where('mac_il_aoc_id', $aoc_id)
					->get();

		return $data->result();
	}

	public function add_machine_actual_aoc($emp_id, $aoc_id, $mac_id, $start_date, $start_time, $end_time, $remark)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('mac_ac_emp_id', $emp_id);
		$this->db->set('mac_ac_aoc_id', $aoc_id);
		$this->db->set('mac_ac_mac_id', $mac_id);
		$this->db->set('mac_ac_start_time', $start_time);
		$this->db->set('mac_ac_end_time', $end_time);
		$this->db->set('mac_ac_date', $start_date);
		$this->db->set('mac_ac_remark', $remark);
		$this->db->set('mac_ac_timestamp', $now);

		$data = $this->db->insert('machine_actual');

		if($data)
		{
			return TRUE;
		}
		else
		{
			return False;
		}

	}

	public function view_machine_actual_aoc()
	{
		$data = $this->db->select('*')
					->from('machine_actual')
					->join('machine', 'machine_actual.mac_ac_mac_id = machine.mac_id', 'left')
					->join('aoc_detail', 'machine_actual.mac_ac_aoc_id = aoc_detail.aoc_id', 'left')
					->get();

		return $data->result();
	}

	public function view_machine_actual_aoc_single($aoc_id)
	{
		$data = $this->db->select('*')
					->from('machine_actual')
					->join('machine', 'machine_actual.mac_ac_mac_id = machine.mac_id', 'left')
					->join('aoc_detail', 'machine_actual.mac_ac_aoc_id = aoc_detail.aoc_id', 'left')
					->where('mac_ac_aoc_id', $aoc_id)
					->get();

		return $data->result();
	}

	public function add_leave_request($emp_id, $leave, $leave_reason)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('leave_emp_id', $emp_id);
		$this->db->set('leave_time', $leave);
		$this->db->set('leave_reason', $leave_reason);
		$this->db->set('leave_status', '0');
		$this->db->set('leave_datetime', $now);
		//$this->db->set('leave_aproval_emp_id', $end_time);

		$data = $this->db->insert('leave');

		if($data)
		{
			return TRUE;
		}
		else
		{
			return False;
		}
	}

	public function view_leave_emp($emp_id)
	{
		$data = $this->db->select('*')
					->from('leave')
					->where('leave_emp_id', $emp_id)
					->get();

		return $data->result();
	}
	
	public function view_all_leave()
	{	
		$data = $this->db->select('*')
					->from('leave')
					->join('emp' , 'emp.emp_id = leave.leave_emp_id' , 'left')
					->get();

		return $data->result();
	}

	public function approve_leave(/*$emp_id,*/ $leave_id, $status, $remark)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('leave_status', $status);
		/*$this->db->set('leave_aproval_emp_id', $emp_id);*/
		$this->db->set('leave_remark', $remark);
		/*$this->db->set('leave_datetime', $now);*/

		$data = $this->db->where('leave_id', $leave_id)->update('leave');

		if($data)
		{
			return TRUE;
		}
		else
		{
			return False;
		}
	} 

	

	public function add_message($send_to, $message, $sender)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('mess_sender', $sender);
		$this->db->set('mess_receiver', $send_to);
		$this->db->set('mess_message', $message);
		$this->db->set('mess_datetime', $now);
		
		$data = $this->db->insert('messaging');
		if($data)
		{
			return TRUE;
		}
		else
		{
			return False;
		}
	
	}

	public function view_my_message($emp_id)
	{
		$data = $this->db->select('*')
						->from('messaging')
						->where('mess_sender', $emp_id)
						->join('emp' , 'emp.emp_id = messaging.mess_receiver' , 'left')
						->order_by('mess_datetime', 'ASC')
						->get();

		return $data->result();
	}

	public function view_received_message($emp_id)
	{
		$data = $this->db->select('*')
						->from('messaging')
						->where('mess_receiver', $emp_id)
						->join('emp' , 'emp.emp_id = messaging.mess_sender' , 'left')
						->order_by('mess_datetime' , 'DESC')
						->get();
		return $data->result();
	}

	public function count_received_message($emp_id)
	{
		$array = array('mess_receiver' => $emp_id, 'mess_seen' => '0');
		$data = $this->db->select('*')
						->from('messaging')
						->where($array)
						->get();
		return $data->num_rows();
	}

	public function add_message_reply($mess_id, $mess_reply)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$this->db->set('mess_reply' , $mess_reply);
		$this->db->set('mess_seen' , '1');

		$data = $this->db->where('mess_id', $mess_id)->update('messaging');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}

	}

	public function add_new_req_reply($rr_id, $reply)
	{
		//date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$this->db->set('rr_reply' , $reply);

		$data = $this->db->where('rr_id', $rr_id)->update('raise_req');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}

	}

	public function view_received_message_admin()
	{
		$data = $this->db->select('*')
						->from('messaging')
						->where('mess_receiver', '0')
						->join('emp' , 'emp.emp_id = messaging.mess_sender' , 'left')
						->get();
		return $data->result();
	}

	public function view_all_messages()
	{
		$data = $this->db->select('*')
						->from('messaging')
						->join('emp' , 'emp.emp_id = messaging.mess_receiver' , 'left')
						->get();
		return $data->result();
	}

	/*public function view_my_message_admin()
	{
		$data = $this->db->select('*')
						->from('messaging')
						->where('mess_sender', '0')
						->join('emp' , 'emp.emp_id = messaging.mess_receiver' , 'left')
						->get();

		return $data->result();
	}*/

	/*public function add_message_admin($send_to, $message, $sender)
	{
		$this->db->set('mess_sender', 0);
		$this->db->set('mess_receiver', $send_to);
		$this->db->set('mess_message', $message);
		
		$data = $this->db->insert('messaging');
		if($data)
		{
			return TRUE;
		}
		else
		{
			return False;
		}
	
	}*/

	public function view_vend_stock_cat()
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$data = $this->db->select('*')
						->from('vend_stock_cat')
						->get();
		return $data->result();
	}


	public function add_vendor_cat($cat)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$this->db->set('vsc_name', $cat);

		$data = $this->db->insert('vend_stock_cat');
		if($data)
		{
			return TRUE;
		}
		else
		{
			return False;
		}
	}

	public function update_vendor_cat($cat, $vsc_id)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$this->db->set('vsc_name', $cat);

		$data = $this->db->where('vsc_id' , $vsc_id)->update('vend_stock_cat');
		if($data)
		{
			return TRUE;
		}
		else
		{
			return False;
		}
	}

	public function view_single_vendor_cat($vsc_id)
	{
		$data = $this->db->select('*')
						->from('vend_stock_cat')
						->where('vsc_id', $vsc_id)
						->get();
		return $data->row();
	}


	public function add_machine_service($machine, $service_date, $next_service_date, $service_remark)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('ms_mac_id', $machine);
		$this->db->set('ms_service_date', $service_date);
		$this->db->set('ms_next_service_date', $next_service_date);
		$this->db->set('ms_remark', $service_remark);
		$this->db->set('ms_timestamp', $now);
		
		$data = $this->db->insert('machine_service');
		if($data)
		{
			return TRUE;
		}
		else
		{
			return False;
		}
	}

	public function view_service_machine()
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$data = $this->db->select('*')
					->from('machine_service')
					->join('machine' , 'machine.mac_id = machine_service.ms_mac_id', 'left')
					->get();

		return $data->result();
	}

	public function change_profile_img($ad_id, $pro_img)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$this->db->set('ad_profile_pic', $pro_img);
		$data = $this->db->where('ad_id', $ad_id)->update('admin');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function change_relative_img($ad_id, $rel_img)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$this->db->set('ad_rel_pic', $rel_img);
		$data = $this->db->where('ad_id', $ad_id)->update('admin');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function change_bio($ad_id, $bio)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$this->db->set('ad_bio', $bio);
		$data = $this->db->where('ad_id', $ad_id)->update('admin');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function change_profile_img_emp($emp_id, $pro_img)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$this->db->set('emp_photo', $pro_img);
		$data = $this->db->where('emp_id', $emp_id)->update('emp');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function change_relative_img_emp($emp_id, $rel_img)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$this->db->set('emp_rel_photo', $rel_img);
		$data = $this->db->where('emp_id', $emp_id)->update('emp');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function change_bio_emp($emp_id, $bio)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$this->db->set('emp_bio', $bio);
		$data = $this->db->where('emp_id', $emp_id)->update('emp');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function change_password_emp($emp_id, $pass)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$this->db->set('emp_password', $pass);
		$data = $this->db->where('emp_id', $emp_id)->update('emp');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}	
	}

	public function change_password_admin($ad_id, $pass)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$this->db->set('ad_pass', $pass);
		$data = $this->db->where('ad_id', $ad_id)->update('admin');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}	
	}

	

	public function add_next_day_plan($emp_id, $next_day_plan)
	{
		$date = new DateTime("now");
		$curr_date = $date->format('Y-m-d '); 
		$tom = date('Y-m-d', strtotime('+1 day', strtotime($curr_date)));
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');

		$this->db->set('nd_emp_id', $emp_id);
		$this->db->set('nd_report', $next_day_plan);
		$this->db->set('nd_report_date', $tom);
		$this->db->set('nd_timestamp', $now );
		$data = $this->db->insert('next_day');
		if($data)
		{
			return TRUE;
		}
		else
		{
			return False;
		}
	}

	public function view_next_day_plan($emp_id)
	{
		$data = $this->db->select('*')
						->from('next_day')
						->where('nd_emp_id' , $emp_id)
						->order_by('nd_report_date' , 'ASC')
						->get();
		return $data->result();
	}

	public function view_next_day_plan_all()
	{
		$data = $this->db->select('*')
						->from('next_day')
						->join('emp' , 'emp.emp_id = next_day.nd_emp_id' , 'left')
						->order_by('nd_report_date' , 'ASC')
						->get();
		return $data->result();
	}

	public function add_nd_reply($nd_id, $nd_report_reply)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$this->db->set('nd_report_reply' , $nd_report_reply);
		$this->db->set('nd_seen' , '1');

		$data = $this->db->where('nd_id', $nd_id)->update('next_day');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}

	}

	public function delete_nd_remark($nd_id)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$this->db->set('nd_report_reply' , NUll);

		$data = $this->db->where('nd_id', $nd_id)->update('next_day');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}


	public function upload_rnd($uploadData = array())
	{
		$data = $this->db->insert_batch('rnd', $uploadData);
		if($data)
		{
			return TRUE;
		}
		else
		{
			return False;
		}

	}

	public function upload_rnd_emp($emp, $message, $key)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('rnd_emp_id', $emp);
		$this->db->set('rnd_emp_message', $message);
		$this->db->set('rnd_emp_key', $key);
		$this->db->set('rnd_emp_datetime', $now);
		$data = $this->db->insert('rnd_emp');
		if($data)
		{
			return TRUE;
		}
		else
		{
			return False;
		}

	}


	public function view_rnd()
	{
		$data = $this->db->select('rnd_emp_key')
						->from('rnd_emp')						
						->get();
		return $data->result();

		/*foreach ($q as $data ) {
			$datan = $this->db->select('*')
						->from('rnd')
						->where('rnd_key' , $data->rnd_emp_key)
						->get();
			$q[] = $datan->result();

			
		}
		/*echo "<pre>";
		print_r($q);
		exit();
		return $q;*/
		
	}

	public function view_rnd_all()
	{
		$data = $this->db->select('*')
						->from('rnd_emp')
						//->where('rnd_emp_key', $key)						
						->get();
		return $data->result();	
	}

	public function view_rnd_emp($group_id)
	{
		$data = $this->db->select('emp.emp_name')
    			 ->from('emp')
    			 ->where('emp.emp_id', $groupid)
    			 ->get();
    
    	return $data->result_array();
	}

	public function view_rnd_files($key)
	{
		$data = $this->db->select('*')
    			 ->from('rnd')
    			 ->where('rnd.rnd_key', $key)
    			 ->get();
    
    	return $data->result();
	}

	public function new_daily_report_admin()
	{
		$date = new DateTime("now");
 		$curr_date = $date->format('Y-m-d '); 
		$array = array('report_reply' => NUll, 'report_date' => $curr_date);

		$data = $this->db->select('*')
						->from('reporting')
						->where($array)
						->get();
		return $data->num_rows();
	}

	public function new_nd_plan_admin()
	{
		$date = new DateTime("now");
 		$curr_date = $date->format('Y-m-d '); 
 		$tom1 = date('Y-m-d', strtotime('+1 day', strtotime($curr_date)));
		$array = array('nd_report_reply' => NUll, 'nd_report_date' => $tom1);

		$data = $this->db->select('*')
						->from('next_day')
						->where($array)
						->get();
		return $data->num_rows();
	}

	public function new_purchase_request()
	{
		$data = $this->db->select('*')
						->from('purchase')
						->where('pur_status', '0')
						->get();
		return $data->num_rows();
	}

	public function new_leave_request()
	{
		$data = $this->db->select('*')
						->from('leave')
						->where('leave_status', '0')
						->get();
		return $data->num_rows();
	}

	public function new_gri_count()
	{
		$data = $this->db->select('*')
						->from('cus_grievance')
						->where('cus_gri_status', '0')
						->get();
		return $data->num_rows();
	}

	public function leads_count()
	{
		$data = $this->db->select('*')
						->from('leads')
						->get();
		return $data->num_rows();
	}

	public function no_reply_gri($emp_id)
	{
		$data = $this->db->select('*')
						->from('grievance')
						->where('gri_reply', NUll)
						->where('gri_emp_id', $emp_id)
						->get();
		return $data->num_rows();
	}

	public function nd_reply($emp_id)
	{
		$data = $this->db->select('*')
						->from('next_day')
						->where('nd_Report_reply', NUll)
						->where('nd_emp_id', $emp_id)
						->get();
		return $data->num_rows();
	}

	public function no_reply_day($emp_id)
	{
		$data = $this->db->select('*')
						->from('reporting')
						->where('report_reply', NUll)
						->where('report_emp_id', $emp_id)
						->get();
		return $data->num_rows();
	}
	public function no_reply_leave($emp_id)
	{
		$data = $this->db->select('*')
						->from('leave')
						->where('leave_status', '0')
						->where('leave_emp_id', $emp_id)
						->get();
		return $data->num_rows();
	}



	public function delete_remark($report_id)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$this->db->set('report_reply' , NUll);

		$data = $this->db->where('report_id', $report_id)->update('reporting');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function add_payment($emp_id, $pay, $amount, $pay_date)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$this->db->set('pay_emp_id' , $emp_id );
		$this->db->set('pay_name' , $pay );
		$this->db->set('pay_value' , $amount );
		$this->db->set('pay_date' , $date );

		$data = $this->db->insert('payment');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}	
	}
	public function update_payment($pay_id, $pay, $amount, $pay_date)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$this->db->set('pay_id' , $pay_id );
		$this->db->set('pay_name' , $pay );
		$this->db->set('pay_value' , $amount );
		$this->db->set('pay_date' , $pay_date );

		$data = $this->db->where('pay_id', $pay_id)->update('payment');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}	
	}

	public function view_payment()
	{
		$data = $this->db->select('*')
					->from('payment')
					->get();
		return $data->result();
	}

	public function view_single_payment($pay_id)
	{
		$data = $this->db->select('*')
					->from('payment')
					->where('pay_id', $pay_id)
					->get();
		return $data->row();
	}

	public function add_payment_data($emp_id, $pay, $remark, $pay_date)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('pd_emp_id' , $emp_id );
		$this->db->set('pd_pay_id' , $pay );
		$this->db->set('pd_remark' , $remark );
		$this->db->set('pd_date' , $pay_date );
		$this->db->set('pad_datetime', $now );

		$data = $this->db->insert('payment_data');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}	
	}

	public function view_payment_data()
	{
		$data = $this->db->select('*')
					->from('payment_data')
					->join('payment' , 'payment.pay_id = payment_data.pd_pay_id', 'left')
					->get();
		return $data->result();
	}

	public function upcoming_payment()
	{
		$date = new DateTime("now");
 		$curr_date = $date->format('Y-m-d '); 
		$today= date("d",strtotime($curr_date));
		$tom1 = date('d', strtotime('+1 day', strtotime($curr_date)));
		$tom2 = date('d', strtotime('+2 day', strtotime($curr_date)));
		$tom3 = date('d', strtotime('+3 day', strtotime($curr_date)));
		$tom4 = date('d', strtotime('+4 day', strtotime($curr_date)));
		$tom5 = date('d', strtotime('+5 day', strtotime($curr_date)));
		$tom6 = date('d', strtotime('+6 day', strtotime($curr_date)));

		$query = $this->db->select('*')
		 		->from('payment')
		 		->or_like('pay_date', $today, 'before')
		 		->or_like('pay_date', $tom1, 'before')
		 		->or_like('pay_date', $tom2, 'before')
		 		->or_like('pay_date', $tom3, 'before')
		 		->or_like('pay_date', $tom4, 'before')
		 		->or_like('pay_date', $tom5, 'before')
		 		->or_like('pay_date', $tom6, 'before')
		 		->order_by('pay_date', 'DESC')
		 		->get();

		 return $query->result();

	}
	public function upcoming_payment_count()
	{
		$date = new DateTime("now");
 		$curr_date = $date->format('Y-m-d '); 
		$today= date("d",strtotime($curr_date));
		$tom1 = date('d', strtotime('+1 day', strtotime($curr_date)));
		$tom2 = date('d', strtotime('+2 day', strtotime($curr_date)));
		$tom3 = date('d', strtotime('+3 day', strtotime($curr_date)));
		$tom4 = date('d', strtotime('+4 day', strtotime($curr_date)));
		$tom5 = date('d', strtotime('+5 day', strtotime($curr_date)));
		$tom6 = date('d', strtotime('+6 day', strtotime($curr_date)));

		$query = $this->db->select('*')
		 		->from('payment')
		 		->or_like('pay_date', $today, 'before')
		 		->or_like('pay_date', $tom1, 'before')
		 		->or_like('pay_date', $tom2, 'before')
		 		->or_like('pay_date', $tom3, 'before')
		 		->or_like('pay_date', $tom4, 'before')
		 		->or_like('pay_date', $tom5, 'before')
		 		->or_like('pay_date', $tom6, 'before')
		 		->order_by('pay_date', 'DESC')
		 		->get();

		 return $query->num_rows();

	}

	public function add_dispatch_remark($dis_id, $dispatch_remark)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$this->db->set('dis_admin_remark', $dispatch_remark);
		$data = $this->db->where('dis_id', $dis_id)->update('dispatch');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}	
	}

	public function add_inst_remark($inst_id, $inst_remark)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$this->db->set('inst_admin_remark', $inst_remark);
		$data = $this->db->where('inst_id', $inst_id)->update('installation');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}	
	}

	public function add_payment_remark($pd_id, $remark)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$this->db->set('pd_remark_admin', $remark);
		$data = $this->db->where('pd_id', $pd_id)->update('payment_data');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}	
	}

	public function approve_payment($pd_id, $status)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$this->db->set('pd_status', $status);

		$data = $this->db->where('pd_id', $pd_id)->update('payment_data');

		if($data)
		{
			return TRUE;
		}
		else
		{
			return False;
		}
	}

	public function approve_designer_data($d_id, $status, $remark)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$this->db->set('d_status', $status);
		$this->db->set('d_admin_remark' , $remark);

		$data = $this->db->where('d_id', $d_id)->update('designer');

		if($data)
		{
			return TRUE;
		}
		else
		{
			return False;
		}	
	}

	public function delete_payment_data($pd_id)
	{
		$this->db->set('pd_remark_admin' , NUll);
		$this->db->set('pd_status', '0');

		$data = $this->db->where('pd_id', $pd_id)->update('payment_data');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function delete_leave_remark($leave_id)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$this->db->set('leave_remark' , NUll);
		$this->db->set('leave_status', '0');
		/*$this->db->set('leave_aproval_emp_id', '0');*/

		$data = $this->db->where('leave_id', $leave_id)->update('leave');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function delete_gri_remark($gri_id)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$this->db->set('gri_reply' , NUll);
		$this->db->set('gri_status' , '0');

		$data = $this->db->where('gri_id', $gri_id)->update('grievance');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function delete_designer_remark($d_id)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$this->db->set('d_admin_remark' , NUll);
		$this->db->set('d_status' , '0');

		$data = $this->db->where('d_id', $d_id)->update('designer');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function delete_expense_remark($exd_id)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$this->db->set('exd_remark' , NUll);
		$this->db->set('exd_expense' , '0');

		$data = $this->db->where('exd_id', $exd_id)->update('expenses_data');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function view_2d_report()
	{
		$data = $this->db->select('*')
						->from('designer')
						->join('emp', 'emp.emp_id = designer.d_emp_id', 'left')
						->where('emp_role', '6')
						->get();
		return $data->result();
	}

	public function view_3d_report()
	{
		$data = $this->db->select('*')
						->from('designer')
						->join('emp', 'emp.emp_id = designer.d_emp_id', 'left')
						->where('emp_role', '25')
						->get();
		return $data->result();
	}

	public function add_social_plt($plt)
	{
		$this->db->set('sp_name' , $plt);

		$data = $this->db->insert('social_plt');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function view_social_plt()
	{
		$data = $this->db->select('*')
						->from('social_plt')
						->get();
		return $data->result();
	}

	public function add_policy($job_profile, $policy, $pol_file, $pol_text, $pol_remark)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('pol_name' , $policy);
		$this->db->set('pol_file', $pol_file);
		$this->db->set('pol_text' , $pol_text);
		$this->db->set('pol_remarks', $pol_remark);
		$this->db->set('pol_date', $now);
		$this->db->set('pol_job_role', $job_profile);

		$data = $this->db->insert('policy');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function view_policy()
	{
		$data = $this->db->select('*')
						->from('policy')
						->join('job_profile', 'job_profile.job_id = policy.pol_job_role', 'left')
						->get();
		return $data->result();
	}

	public function view_single_policy($pol_id)
	{
		$data = $this->db->select('*')
						->from('policy')
						->where('pol_id', $pol_id)
						->join('job_profile', 'job_profile.job_id = policy.pol_job_role', 'left')
						->get();
		return $data->row();
	}

	public function view_single_policy_prolife($pro_id)
	{
		$data = $this->db->select('*')
						->from('policy')
						->where('pol_job_role', $pro_id)
						->join('job_profile', 'job_profile.job_id = policy.pol_job_role', 'left')
						->get();
		return $data->result();
	}

	public function update_policy($job_profile, $pol_id, $policy, $pol_file, $pol_text, $pol_remark)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$this->db->set('pol_name' , $policy);
		$this->db->set('pol_file', $pol_file);
		$this->db->set('pol_text' , $pol_text);
		$this->db->set('pol_remarks', $pol_remark);
		$this->db->set('pol_job_role', $job_profile);
		$data = $this->db->where('pol_id', $pol_id)->update('policy');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function delete_policy($pol_id)
	{
		return $this->db->where('pol_id', $pol_id)->delete('policy');
	}


	public function add_requirement($send_to, $required, $quantity, $remark, $sender)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('req_emp_id', $sender);
		$this->db->set('req_send_to', $send_to);
		$this->db->set('req_item_name', $required);
		$this->db->set('req_quantity', $quantity);
		$this->db->set('req_remark', $remark);
		$this->db->set('req_datetime', $now);
		
		$data = $this->db->insert('requirement');
		if($data)
		{
			return TRUE;
		}
		else
		{
			return False;
		}
	
	}

	public function view_my_req($emp_id)
	{
		$data = $this->db->select('*')
						->from('requirement')
						->where('req_emp_id', $emp_id)
						->join('emp' , 'emp.emp_id = requirement.req_send_to' , 'left')
						->order_by('req_datetime', 'ASC')
						->get();

		return $data->result();
	}

	public function view_req_received($emp_id)
	{
		$data = $this->db->select('*')
						->from('requirement')
						->where('req_send_to', $emp_id)
						->join('emp' , 'emp.emp_id = requirement.req_emp_id' , 'left')
						->order_by('req_datetime', 'ASC')
						->get();
		return $data->result();
	}

	public function add_req_reply($req_id, $req_reply)
	{
		$this->db->set('req_reply' , $req_reply);

		$data = $this->db->where('req_id', $req_id)->update('requirement');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}

	}


	public function view_all_requirements()
	{
		$data = $this->db->select('*')
						->from('requirement')
						->join('emp' , 'emp.emp_id = requirement.req_emp_id' , 'left')
						->order_by('req_datetime', 'ASC')
						->get();
		return $data->result();
	}

	public function raise_stock_req($emp_id, $aoc_no, $itemname, $required_by, $quantity, $remark)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('rr_emp_id', $emp_id);
		$this->db->set('rr_aoc', $aoc_no);
		$this->db->set('rr_cat', $itemname);
		$this->db->set('rr_req_date', $required_by);
		$this->db->set('rr_quantity', $quantity);
		$this->db->set('rr_remark', $remark);
		$this->db->set('rr_datetime', $now);
		
		$data = $this->db->insert('raise_req');
		if($data)
		{
			return TRUE;
		}
		else
		{
			return False;
		}
	}

	public function view_stock_required($emp_id)
	{
		$data = $this->db->select('*')
						->from('raise_req')
						->where('rr_emp_id', $emp_id)
						->join('emp', 'emp.emp_id = raise_req.rr_emp_id', 'left')
						->join('stockitems' , 'raise_req.rr_cat = stockitems.stock_id', 'left')
						->join('aoc_detail', 'aoc_detail.aoc_id = raise_req.rr_aoc', 'left')
						->order_by('rr_req_date', 'ASC')
						->get();
		return $data->result();
	}

	public function view_all_stock_requirements()
	{
		$data = $this->db->select('*')
						->from('raise_req')
						->join('emp', 'emp.emp_id = raise_req.rr_emp_id', 'left')
						->join('stockitems' , 'raise_req.rr_cat = stockitems.stock_id', 'left')
						->join('aoc_detail', 'aoc_detail.aoc_id = raise_req.rr_aoc', 'left')
						->order_by('rr_req_date', 'ASC')
						->get();
		return $data->result();
	}


	public function delete_req_remark($rr_id)
	{
		//date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$this->db->set('rr_reply' , $reply);

		$data = $this->db->where('rr_id', $rr_id)->update('raise_req');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}

	}

	public function upload_attendance($date, $remark, $off_file , $fac_file)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('da_date', $date);
		$this->db->set('da_remark', $remark);
		$this->db->set('da_off_file', $off_file);
		$this->db->set('da_fac_file', $fac_file);
		$this->db->set('da_datetime', $now);
		
		$data = $this->db->insert('day_attendance');
		if($data)
		{
			return TRUE;
		}
		else
		{
			return False;
		}
	}

	public function count_received_requirement($emp_id)
	{
		$array = array('req_send_to' => $emp_id, 'req_reply' => NUll);
		$data = $this->db->select('*')
						->from('requirement')
						->where($array)
						->get();
		return $data->num_rows();
	}

	public function upload_3dimage($uploadData = array())
	{
		$data = $this->db->insert_batch('three_des_img', $uploadData);
		if($data)
		{
			return TRUE;
		}
		else
		{
			return False;
		}

	}

	public function upload_3d_data($date, $aoc_no, $client_name, $remark, $key, $emp_id)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('tdd_date', $date);
		$this->db->set('tdd_emp_id', $emp_id);
		$this->db->set('tdd_client_name', $client_name);
		$this->db->set('tdd_remark', $remark);
		$this->db->set('tdd_aoc', $aoc_no);
		$this->db->set('tdd_key', $key);
		$this->db->set('tdd_datetime', $now);
		$data = $this->db->insert('three_design_data');
		if($data)
		{
			return TRUE;
		}
		else
		{
			return False;
		}

	}

	public function view_record_3designer($emp_id)
	{
		$data = $this->db->select('*')
						->from('three_design_data')
						->where('tdd_emp_id', $emp_id)
						->get();
		return $data->result();
	}
	public function view_img_3designer_key($key)
	{
		$data = $this->db->select('*')
						->from('three_des_img')
						->where('tdi_key', $key)
						->get();
		return $data->result();
	}

	public function add_pdc_record($cname, $amt, $cdate, $remark)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('pdc_client', $cname);
		$this->db->set('pdc_amt', $amt);
		$this->db->set('pdc_date', $cdate);
		$this->db->set('pdc_remark', $remark);
		$this->db->set('pdc_datetime', $now);
		$data = $this->db->insert('pdc_details');
		if($data)
		{
			return TRUE;
		}
		else
		{
			return False;
		}
	}

	public function view_pdc_details()
	{
		$data = $this->db->select('*')
						->from('pdc_details')
						->get();
		return $data->result();
	}

	public function add_pdc_reply($pdc_id, $pdc_reply)
	{
		$this->db->set('pdc_admin_remark' , $pdc_reply);

		$data = $this->db->where('pdc_id', $pdc_id)->update('pdc_details');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}

	}

	public function delete_pdc($pdc_id)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$this->db->set('pdc_admin_remark' , NUll);

		$data = $this->db->where('pdc_id', $pdc_id)->update('pdc_details');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function delete_message($mess_id)
	{
		return $this->db->where('mess_id', $mess_id)->delete('messaging');
	}

	public function delete_sale($sale_id)
	{
		return $this->db->where('sale_id', $sale_id)->delete('sales');
	}

	public function mark_as_seen_message($mess_id)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$this->db->set('mess_seen' , '1');

		$data = $this->db->where('mess_id', $mess_id)->update('messaging');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function delete_report($report_id)
	{
		return $this->db->where('report_id', $report_id)->delete('reporting');
	}


	public function mark_as_seen_report($report_id)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$this->db->set('report_seen' , '1');

		$data = $this->db->where('report_id', $report_id)->update('reporting');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function delete_nextday($nd_id)
	{
		return $this->db->where('nd_id', $nd_id)->delete('next_day');
	}


	public function mark_as_seen_nextday($nd_id)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$this->db->set('nd_seen' , '1');

		$data = $this->db->where('nd_id', $nd_id)->update('next_day');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function delete_lead($lead_id)
	{
		return $this->db->where('lead_id', $lead_id)->delete('leads');
	}


	public function delete_selected_messages($id)
	{
		$this->db->where('mess_id', $id);
 		$this->db->delete('messaging');
	}

	public function read_selected_messages($id)
	{
		$this->db->set('mess_seen' , '1');

		$this->db->where('mess_id', $id)
				->update('messaging');
	}
	public function delete_selected_leads($id)
	{
		$this->db->where('lead_id', $id);
 		$this->db->delete('leads');
	}
	public function delete_selected_purchase($id)
	{
		$this->db->where('pur_id', $id);
 		$this->db->delete('purchase');
	}

	public function delete_selected_sale($id)
	{
		$this->db->where('sale_id', $id);
 		$this->db->delete('sales');
	}

	public function delete_selected_report($id)
	{
		$this->db->where('report_id', $id);
 		$this->db->delete('reporting');
	}

	public function read_selected_report($id)
	{
		$this->db->set('report_seen' , '1');

		$this->db->where('report_id', $id)
				->update('reporting');
	}

	public function delete_selected_nextreport($id)
	{
		$this->db->where('nd_id', $id);
 		$this->db->delete('next_day');
	}

	public function read_selected_nextreport($id)
	{
		$this->db->set('nd_seen' , '1');

		$this->db->where('nd_id', $id)
				->update('next_day');
	}

	public function delete_selected_pdc($id)
	{
		$this->db->where('pdc_id', $id);
 		$this->db->delete('pdc_details');
	}

	public function delete_selected_leave($id)
	{
		$this->db->where('leave_id', $id);
 		$this->db->delete('leave');
	}

	public function delete_selected_gri($id)
	{
		$this->db->where('gri_id', $id);
 		$this->db->delete('grievance');
	}

	public function delete_selected_rr($id)
	{
		$this->db->where('rr_id', $id);
 		$this->db->delete('raise_req');
	}

	public function delete_selected_policy($id)
	{
		$this->db->where('pol_id', $id);
 		$this->db->delete('policy');
	}

	public function delete_selected_paytype($id)
	{
		$this->db->where('pay_id', $id);
 		$this->db->delete('payment');
	}

	public function delete_selected_pd($id)
	{
		$this->db->where('pd_id', $id);
 		$this->db->delete('payment_data');
	}

	public function delete_selected_pro_mag($id)
	{
		$this->db->where('pro_mag_id', $id);
 		$this->db->delete('production_manger');
	}

	public function delete_selected_mac_idl($id)
	{
		$this->db->where('mac_il_id', $id);
 		$this->db->delete('machine_ideal');
	}

	public function delete_selected_mac_ac($id)
	{
		$this->db->where('mac_ac_id', $id);
 		$this->db->delete('machine_actual');
	}

	public function insert_message($id,$message)
	{
		$this->db->set('testid', $id);
		$this->db->set('testmess', $message);
		$this->db->insert_batch('test');
	}




	public function inactivate_emp($emp_id)
	{
		$this->db->set('emp_status' , '0');

		$data = $this->db->where('emp_id', $emp_id)
				->update('emp');
		if ($data) {
			return TRUE;
		}
		else
		{
			return False;
		}
	}

	public function activate_emp($emp_id)
	{
		$this->db->set('emp_status' , '1');

		$data = $this->db->where('emp_id', $emp_id)
				->update('emp');
		if ($data) {
			return TRUE;
		}
		else
		{
			return False;
		}
	}



	public function view_single_customer($cus_id)
	{
		$data = $this->db->select('*')
					->from('customer')
					->where('cus_id' , $cus_id)
					->join('zone', 'zone.zone_id = customer.cus_zone', 'left')
					->join('state', 'state.state_id = customer.cus_state', 'left')
					->join('dealer', 'dealer.deal_id = customer.cus_dealer', 'left')
					->get();

		return $data->row();
	}

	public function add_grievance_customer($cus_id, $grievance)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('cus_gri_cus_id', $cus_id);
		$this->db->set('cus_gri_grievance', $grievance);
		$this->db->set('cus_gri_date', $now);

		$data = $this->db->insert('cus_grievance');

		if($data)
		{
			return TRUE;
		}
		else
		{
			return False;
		}
	}

	public function view_cus_gri($cus_id)
	{
		$data = $this->db->select('*')
					->from('cus_grievance')
					->join('customer', 'customer.cus_id = cus_grievance.cus_gri_cus_id', 'left')
					->where('cus_gri_cus_id' , $cus_id)
					->order_by('cus_gri_date', 'DESC')
					->get();

		return $data->result();
	}

	public function add_message_customer($message, $cus_id)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('cus_mess_cus_id', $cus_id);
		$this->db->set('cus_mess_message', $message);
		$this->db->set('cus_mess_datetime', $now);
		
		$data = $this->db->insert('cus_message');
		if($data)
		{
			return TRUE;
		}
		else
		{
			return False;
		}
	}


	public function change_customer_barcode($cus_id, $barcode_new , $barcode_old, $remark)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('cb_cus_id', $cus_id);
		$this->db->set('cb_new_bar', $barcode_new);
		$this->db->set('cb_old_bar', $barcode_old);
		$this->db->set('cb_remark', $remark);
		$this->db->set('cb_change_date', $now);
		
		$data = $this->db->insert('customer_barcodes');
		if($data)
		{
			return TRUE;
		}
		else
		{
			return False;
		}	
	}

	public function change_customer_barcode_data($cus_id, $barcode_new)
	{
		$this->db->set('cus_pro_barcode', $barcode_new);
		
		$data = $this->db->where('cus_id', $cus_id)->update('customer');
		if($data)
		{
			return TRUE;
		}
		else
		{
			return False;
		}	
	}

	public function view_changed_barcodes_of_customer($cus_id)
	{
		$data = $this->db->select('*')
						->from('customer_barcodes')
						->where('cb_cus_id', $cus_id)
						->get();

		return $data->result();
	}


	public function view_my_message_customer($cus_id)
	{
		$data = $this->db->select('*')
						->from('cus_message')
						->where('cus_mess_cus_id', $cus_id)
						//->join('customer' , 'customer.cus_id = cus_message.mess_receiver' , 'left')
						->order_by('cus_mess_datetime', 'ASC')
						->get();

		return $data->result();
	}

	public function view_hierarchy_data()
	{
		$data = $this->db->select('*')
					 ->from('hierarchy')
					 ->join('emp', 'emp.emp_id = hierarchy.hi_emp_id', 'left')
					 ->join('job_profile', 'job_profile.job_id = emp.emp_role','left')
					 ->order_by('emp_name', 'ASC')
					 ->get();

		return $data->result();
	}

	public function add_in_hierarchy($emp, $parent)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('hi_emp_id', $emp);
		$this->db->set('hi_pt_id', $parent);
		$this->db->set('hi_date', $now);
		$data = $this->db->insert('hierarchy');
		if($data)
		{
			return TRUE;
		}
		else
		{
			return False;
		}
	}

	/*public function add_new_dealer($name, $username, $pass, $phone, $email, $address )
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('cus_name', $name);
		$this->db->set('cus_username', $username);
		$this->db->set('cus_password', $pass);
		$this->db->set('cus_phone', $phone);
		$this->db->set('cus_email', $email);
		$this->db->set('cus_address', $address);
		$this->db->set('cus_status', '1');

		$data = $this->db->insert('customer');

		if($data)
		{
			return TRUE;
		}
		else
		{
			return False;
		}	
	}*/

	/*public function view_dealer_all()
	{
		$data = $this->db->select('*')
						->from('customer')
						->get();

		return $data->result();
	}*/

	public function delete_stock_item($stockid)
	{
		return $this->db->where('stock_id' , $stockid)->delete('stockitems');
	}

	public function add_cut_record($emp_id, $orderno, $size, $thickness, $front_color, $back_color, $quantity )
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('cut_aoc_no', $orderno);
		$this->db->set('cut_emp_id', $emp_id);
		$this->db->set('cut_size', $size);
		$this->db->set('cut_thickness', $thickness);
		$this->db->set('cut_front_color', $front_color);
		$this->db->set('cut_back_color', $back_color);
		$this->db->set('cut_quant', $quantity);
		$this->db->set('cut_datetime', $now);

		$data = $this->db->insert('cut_record');

		if($data)
		{
			return TRUE;
		}
		else
		{
			return False;
		}	
	}

	public function view_cut_peice($emp_id)
	{
		$data = $this->db->select('*')->from('cut_record')
						 ->where('cut_emp_id', $emp_id)
						 ->get();
		return $data->result();
	}


	public function import_state($data)
	{
		$q = $this->db->insert_batch('state', $data);

	}

	public function import_city($data)
	{
		$q = $this->db->insert_batch('city', $data);

	}

	public function import_town($data)
	{
		$q = $this->db->insert_batch('town', $data);

	}

	public function import_spare($data)
	{
		$q = $this->db->insert_batch('spares', $data);

	}

	public function import_spare_stock($data)
	{
		$q = $this->db->insert_batch('stock_balance', $data);

	}

	public function import_spare_stock_add($data)
	{
		$q = $this->db->insert_batch('stock_add', $data);

	}

	public function import_emp($data)
	{
		$q = $this->db->insert_batch('emp', $data);
	}

	public function import_institute($data)
	{
		$q = $this->db->insert_batch('institute', $data);
	}

	public function add_images($img_file, $img_order)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('ai_path' , $img_file);
		$this->db->set('ai_order' , $img_order);
		$this->db->set('ai_status', '1');
		$this->db->set('ai_datetime', $now);

		$data = $this->db->insert('app_images');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function view_images()
	{
		$data = $this->db->select('*')
						->from('app_images')
						 ->get();
		return $data->result();
	}

	public function delete_image($img_id)
	{
		return $this->db->where('ai_id', $img_id)->delete('app_images');
	}


	public function get_bill_items_of_transport($trans_id, $pro_id)
	{
		
		$data = $this->db->select('*')
					->from('bill_items')
					->join('barcode', 'barcode.bar_id = bill_items.bi_pro_id', 'left')
					->join('product', 'barcode.bar_pro_id = product.pro_id', 'left')
					->where('pro_id' , $pro_id)
					->where('bi_bill_id', $trans_id)
					->get();
		return $data->result();
	}

	public function get_bill_items_of_transport_count($trans_id)
	{
		$data = $this->db->select('*')
					->from('bill_items')
					->join('barcode', 'barcode.bar_id = bill_items.bi_pro_id', 'left')
					->join('product', 'barcode.bar_pro_id = product.pro_id', 'left')
					->where('bi_bill_id', $trans_id)
					->get();
		return $data->num_rows();
	}

	public function get_return_items_of_transport($trans_id, $pro_id)
	{
		
		$data = $this->db->select('*')
					->from('return_data')
					->join('barcode', 'barcode.bar_id = return_data.rd_product_spare_id', 'left')
					->join('product', 'barcode.bar_pro_id = product.pro_id', 'left')
					->where('pro_id' , $pro_id)
					->where('rd_trans_id', $trans_id)
					->get();
		return $data->result();
	}

	public function get_bill_items_spare_of_transport($trans_id, $spare_id)
	{
		$data = $this->db->select('*')
					->from('bill_items_spare')
					->join('barcode_spare', 'barcode_spare.bs_id = bill_items_spare.bis_spare_id', 'left')
					->join('spares', 'barcode_spare.bs_spare_id = spares.spare_id', 'left')
					->where('spare_id' , $spare_id)
					->where('bis_bill_id', $trans_id)
					->get();
		/*echo '<pre>';
		print_r($data->result());
		exit;*/
		return $data->result();
	}

	public function get_bill_items_spare_of_transport_count($trans_id)
	{
		$data = $this->db->select('*')
					->from('bill_items_spare')
					->join('barcode_spare', 'barcode_spare.bs_id = bill_items_spare.bis_spare_id', 'left')
					->join('spares', 'barcode_spare.bs_spare_id = spares.spare_id', 'left')
					->where('bis_bill_id', $trans_id)
					->get();
	
		return $data->num_rows();
	}

	public function get_return_items_spare_of_transport($trans_id, $spare_id)
	{
		
		$data = $this->db->select('*')
					->from('return_data')
					->join('barcode_spare', 'barcode_spare.bs_id = return_data.rd_product_spare_id', 'left')
					//->join('barcode', 'barcode.bar_id = return_data.rd_product_spare_id', 'left')
					->join('spares', 'barcode_spare.bs_spare_id = spares.spare_id', 'left')
					//->join('product', 'barcode.bar_pro_id = product.pro_id', 'left')
					->where('spare_id' , $spare_id)
					->where('rd_trans_id', $trans_id)
					->get();
		return $data->result();
	}

	public function update_complaint_status($cus_gri_id, $feedback, $receipt)
	{
		$this->db->set('cus_gri_crm_feedback', $feedback);
		$this->db->set('cus_gri_receipt', $receipt);
		$this->db->set('cus_gri_status', '1');

		$data = $this->db->where('cus_gri_id', $cus_gri_id)->update('cus_grievance');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function update_customer_feedback($cus_gri_id, $imageData)
	{
		

		$this->db->set('cus_gri_feedback', $imageData);
		$this->db->set('cus_gri_status_service', '1');

		$data = $this->db->where('cus_gri_id', $cus_gri_id)->update('cus_grievance');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function add_rating($rating, $cus_gri_id)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('cus_gri_rating', $rating);
		$this->db->set('cus_gri_time_out', $now);
		/*print_r($)*/
		$data = $this->db->where('cus_gri_id', $cus_gri_id)->update('cus_grievance');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function saveImageToDatabase($imageData)
	{
		$data = array(
            'data' => $imageData,
            'cus_gri_id' => '1'
        );

       
        $this->db->insert('canvas_images', $data);
	}


	public function update_stock_balance($newquantity, $spare_id)
	{

		$this->db->set('sb_good', $newquantity);

		$data = $this->db->where('sb_spare_id', $spare_id)->update('stock_balance');
		
		if ($data) {
			return true;
		}
		else
		{
			exit();
		}
	}

	public function add_stock_spare_barcode_issue($spare_id, $number)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d');
		$this->db->set('ssbi_spare_id' , $spare_id);
		$this->db->set('ssbi_quantity' , $number);;
		$this->db->set('ssbi_datetime', $now);

		$data = $this->db->insert('stock_spare_barcode_issue');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function stock_used_for_barcodes_date_opening($spare_id, $sdate, $edate)
	{
		$data = $this->db->select_sum('ssbi_quantity')
						->select(' ssbi_datetime')
						->from('stock_spare_barcode_issue')
						
						->where('ssbi_spare_id', $spare_id)
						->where('ssbi_datetime<', $sdate)
						->get();
		return $data->row();
	}


	public function stock_used_for_barcodes_between_dates($spare_id, $sdate, $edate)
	{
		$data = $this->db->select_sum('ssbi_quantity')
						->select(' ssbi_datetime')
						->from('stock_spare_barcode_issue')
						->where('ssbi_spare_id', $spare_id)
						->where('ssbi_datetime >=', $sdate)
						->where('ssbi_datetime <=', $edate)
						->get();
		return $data->row();
	}

	public function total_bill_count_of_day($date)
	{
		$data = $this->db->select('*')
						->from('transport')
						->where('t_date', $date)
						->get();
		return $data->num_rows();
	}

	public function total_bill_count_of_day_of_emp($date, $emp)
	{
		$data = $this->db->select('*')
						->from('transport')
						->where('t_date', $date)
						->where('t_source', $emp)
						->get();
		return $data->num_rows();
	}

	public function total_bill_value_of_day($date)
	{
		$data = $this->db->select_sum('ta_gst_amount')
						->select_sum('ta_cash_amount')
						->from('transport')
						->join('transport_amount', 'transport_amount.ta_trans_id = transport.trans_id', 'left')
						->where('t_date', $date)
						->get();
		return $data->row();
	}

	public function total_bill_value_of_day_of_emp($date, $emp)
	{
		$data = $this->db->select_sum('ta_gst_amount')
						->select_sum('ta_cash_amount')
						->from('transport')
						->join('transport_amount', 'transport_amount.ta_trans_id = transport.trans_id', 'left')
						->where('t_date', $date)
						->where('t_source', $emp)
						->get();
		return $data->row();
	}

	public function add_ledger_cr($dealer, $date, $amount, $mode, $pay_mode, $account )
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d');
		$this->db->set('leg_deal_id' , $dealer);
		$this->db->set('led_date' , $date);;
		$this->db->set('led_amount', $amount);
		$this->db->set('led_cr_to', $mode);
		$this->db->set('led_mode', $pay_mode);
		$this->db->set('led_account', $account);
		$this->db->set('led_datetime', $now);

		$data = $this->db->insert('ledger_cr');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function view_ledger_entry_record()
	{
		$data = $this->db->select('*')
						->from('ledger_cr')
						->join('dealer', 'dealer.deal_id = ledger_cr.leg_deal_id', 'left')
						->join('transport_amount_mode', 'transport_amount_mode.tam_id = ledger_cr.led_mode', 'left')
						->join('transport_amount_account', 'transport_amount_account.taa_id = ledger_cr.led_account', 'left')
						->order_by('leg_id', 'DESC')
						->get();
		return $data->result();
	}

	public function view_ledger_of_dealer($deal_id, $sdate, $edate)
	{
		$data = $this->db->select('*')
						->from('ledger_cr')
						->join('dealer', 'dealer.deal_id = ledger_cr.leg_deal_id', 'left')
						->join('transport_amount_mode', 'transport_amount_mode.tam_id = ledger_cr.led_mode', 'left')
						->join('transport_amount_account', 'transport_amount_account.taa_id = ledger_cr.led_account', 'left')
						->where('leg_deal_id', $deal_id)
						->where('led_date >=', $sdate)
						->where('led_date <=', $edate)
						->get();
		return $data->result();
	}

	public function view_transport_of_dealer($deal_id, $sdate, $edate)
	{
		$data = $this->db->select('*')
						->from('transport')
						->join('transport_amount', 'transport_amount.ta_trans_id = transport.trans_id', 'left')
						->join('dealer', 'dealer.deal_id = transport.t_dis_id', 'left')
						->where('t_dis_id', $deal_id)
						->where('t_date >=', $sdate)
						->where('t_date <=', $edate)
						->order_by('t_date', 'ASC')
						->get();
		return $data->result();
	}


	public function view_transport_of_dealer_before_date($deal_id, $sdate)
	{
		$data = $this->db->select_sum('ta_gst_amount')
						->select_sum('ta_cash_amount')
						->from('transport')
						->join('transport_amount', 'transport_amount.ta_trans_id = transport.trans_id', 'left')
						->join('dealer', 'dealer.deal_id = transport.t_dis_id', 'left')
						->where('t_dis_id', $deal_id)
						->where('t_date <=', $sdate)
						->get();
		return $data->row();
	}

	public function view_transport_sum_of_dealer_between_dates($deal_id, $sdate, $edate)
	{
		$data = $this->db->select_sum('ta_gst_amount')
						->select_sum('ta_cash_amount')
						->from('transport')
						->join('transport_amount', 'transport_amount.ta_trans_id = transport.trans_id', 'left')
						->join('dealer', 'dealer.deal_id = transport.t_dis_id', 'left')
						->where('t_dis_id', $deal_id)
						->where('t_date >=', $sdate)
						->where('t_date <=', $edate)
						->get();
		return $data->row();
	}

	public function view_ledger_of_dealer_bt_dates_sum($deal_id, $sdate, $edate)
	{
		$data = $this->db->select_sum('led_amount')
						->from('ledger_cr')
						//->join('dealer', 'dealer.deal_id = ledger_cr.leg_deal_id', 'left')
						->where('leg_deal_id', $deal_id)
						->where('led_date >=', $sdate)
						->where('led_date <=', $edate)
						->get();
		return $data->row();
	}

	public function product_sold_in_a_month($pro_id, $sdate, $edate)
	{
		$data = $this->db->select_sum('tp_quan')
						->from('transport_product')
						->join('transport', 'transport.trans_id = transport_product.tp_trans_id', 'left')
						->where('tp_pro_id', $pro_id)
						->where('t_date >=', $sdate)
						->where('t_date <=', $edate)
						->get();
		return $data->row();
	}






	public function add_ledger_cr_sp($sp, $date, $amount, $mode , $pay_mode, $account)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d');
		$this->db->set('lsp_sp_id' , $sp);
		$this->db->set('lsp_date' , $date);;
		$this->db->set('lsp_amount', $amount);
		$this->db->set('lsp_cr_to', $mode);
		$this->db->set('lsp_mode', $pay_mode);
		$this->db->set('lsp_account', $account);
		$this->db->set('lsp_datetime', $now);

		$data = $this->db->insert('ledger_sp');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function view_ledger_entry_record_sp()
	{
		$data = $this->db->select('*')
						->from('ledger_sp')
						->join('service_provider', 'service_provider.sp_id = ledger_sp.lsp_sp_id', 'left')
						->join('transport_amount_mode', 'transport_amount_mode.tam_id = ledger_sp.lsp_mode', 'left')
						->join('transport_amount_account', 'transport_amount_account.taa_id = ledger_sp.lsp_account', 'left')
						->order_by('lsp_id', 'DESC')
						->get();
		return $data->result();
	}


	public function view_transport_of_sp($sp_id, $sdate, $edate)
	{
		$data = $this->db->select('*')
						->from('transport')
						->join('transport_amount', 'transport_amount.ta_trans_id = transport.trans_id', 'left')
						->join('service_provider', 'service_provider.sp_id = transport.t_sp_id', 'left')
						->where('t_sp_id', $sp_id)
						->where('t_date >=', $sdate)
						->where('t_date <=', $edate)
						->order_by('t_date', 'ASC')
						->get();
		return $data->result();
	}

	public function view_ledger_of_sp($sp_id, $sdate, $edate)
	{
		$data = $this->db->select('*')
						->from('ledger_sp')
						->join('service_provider', 'service_provider.sp_id = ledger_sp.lsp_sp_id', 'left')
						->join('transport_amount_mode', 'transport_amount_mode.tam_id = ledger_sp.lsp_mode', 'left')
						->join('transport_amount_account', 'transport_amount_account.taa_id = ledger_sp.lsp_account', 'left')
						->where('lsp_sp_id', $sp_id)
						->where('lsp_date >=', $sdate)
						->where('lsp_date <=', $edate)
						->get();
		return $data->result();
	}

	public function view_transport_of_sp_before_date($sp_id, $sdate)
	{
		$data = $this->db->select_sum('ta_gst_amount')
						->select_sum('ta_cash_amount')
						->from('transport')
						->join('transport_amount', 'transport_amount.ta_trans_id = transport.trans_id', 'left')
						->join('service_provider', 'service_provider.sp_id = transport.t_sp_id', 'left')
						->where('t_sp_id', $sp_id)
						->where('t_date <=', $sdate)
						->get();
		return $data->row();
	}

	public function view_transport_sum_of_sp_between_dates($sp_id, $sdate, $edate)
	{
		$data = $this->db->select_sum('ta_gst_amount')
						->select_sum('ta_cash_amount')
						->from('transport')
						->join('transport_amount', 'transport_amount.ta_trans_id = transport.trans_id', 'left')
						->join('service_provider', 'service_provider.sp_id = transport.t_sp_id', 'left')
						->where('t_sp_id', $sp_id)
						->where('t_date >=', $sdate)
						->where('t_date <=', $edate)
						->get();
		return $data->row();
	}

	public function view_ledger_of_sp_bt_dates_sum($sp_id, $sdate, $edate)
	{
		$data = $this->db->select_sum('lsp_amount')
						->from('ledger_sp')
						//->join('dealer', 'dealer.deal_id = ledger_cr.leg_deal_id', 'left')
						->where('lsp_sp_id', $sp_id)
						->where('lsp_date >=', $sdate)
						->where('lsp_date <=', $edate)
						->get();
		return $data->row();
	}

	public function view_orders_between_dates_single_sales_emp($emp_id, $sdate, $edate)
	{
		/*print_r($sdate);
		print_r($edate);
		exit;*/
		$data = $this->db->select('*')
						->from('transport')
						->join('state', 'state.state_id = transport.t_state', 'left')
						//->join('service_provider', 'service_provider.sp_id = transport.t_sp_id','left')
						//->join('dealer', 'dealer.deal_id = transport.t_dis_id','left')
						//->join('bill', 'bill.bill_trans_id = transport.trans_id', 'left')
						//->join('dispatch_source', 'dispatch_source.ds_id = transport.t_source', 'left')
						//->join('emp', 'emp.emp_id = transport.t_source', 'left')
						->join('transport_amount', 'transport_amount.ta_trans_id = transport.trans_id', 'left')
						->order_by('trans_id', 'DESC')
						->where('t_date >=', $sdate)
						->where('t_date <=', $edate)
						->where('t_source', $emp_id)
						->get();
		return $data->result();
	}


	public function view_customer_complaint_type()
	{
		$data = $this->db->select('*')
						->from('customer_complaint_types')
						->get();
		return $data->result();
	}

	public function delete_complaint_type($cct_id)
	{

		return $this->db->where('cct_id', $cct_id)->delete('customer_complaint_types');
	}


	public function view_other_brands()
	{
		$data = $this->db->select('*')
						->from('customer_other_brand')
						->get();
		return $data->result();
	}

	public function delete_other_brands($cct_id)
	{

		return $this->db->where('cct_id', $cct_id)->delete('customer_other_brand');
	}

	public function add_complaint_type($cct)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d');
		$this->db->set('cct_name' , $cct);
		$this->db->set('cct_datetime', $now);

		$data = $this->db->insert('customer_complaint_types');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function update_complaint_type($cct_id, $cct)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d');
		$this->db->set('cct_name' , $cct);
		//$this->db->set('cct_datetime', $now);

		$data = $this->db->where('cct_id', $cct_id)->update('customer_complaint_types');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}




	public function view_amc_plan()
	{
		$data = $this->db->select('*')
						->from('amc_plan')
						->get();
		return $data->result();
	}

	public function delete_amc_plan($ap_id)
	{

		return $this->db->where('ap_id', $ap_id)->delete('amc_plan');
	}


	public function add_amc_plan($ap, $desc, $electric, $filter)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d');
		$this->db->set('ap_name' , $ap);
		$this->db->set('ap_des' , $desc);
		$this->db->set('ap_electric' , $electric);
		$this->db->set('ap_filter' , $filter);
		$this->db->set('ap_datetime', $now);

		$data = $this->db->insert('amc_plan');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function update_amc_plan($ap_id, $ap, $desc, $electric, $filter)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d');
		$this->db->set('ap_name' , $ap);
		$this->db->set('ap_des' , $desc);
		$this->db->set('ap_electric' , $electric);
		$this->db->set('ap_filter' , $filter);
		//$this->db->set('cct_datetime', $now);

		$data = $this->db->where('ap_id', $ap_id)->update('amc_plan');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function view_added_stock_by_vendor_dates($vendor_id, $sdate, $edate)
	{
		$data =  $this->db->select('*')
						->from('stock_add')
						->join('vendor', 'vendor.vendor_id = stock_add.st_add_vendor_id', 'left')
						->join('spares', 'spares.spare_id = stock_add.st_add_item_id', 'left')
						->where('st_add_vendor_id', $vendor_id)
						->where('st_add_date>=', $sdate)
						->where('st_add_date<=', $edate)
						->get();
		return $data->result();
	}

	public function view_added_stock_by_spare_dates($spare_id, $sdate, $edate)
	{
		$data =  $this->db->select('*')
						->from('stock_add')
						->join('vendor', 'vendor.vendor_id = stock_add.st_add_vendor_id', 'left')
						->join('spares', 'spares.spare_id = stock_add.st_add_item_id', 'left')
						->where('spare_id', $spare_id)
						->where('st_add_date>=', $sdate)
						->where('st_add_date<=', $edate)
						->get();
		return $data->result();
	}


	public function add_payment_account($account)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d');
		$this->db->set('taa_name' , $account);
		$this->db->set('taa_status' , '1');
		$this->db->set('taa_datetime', $now);

		$data = $this->db->insert('transport_amount_account');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function view_payment_account()
	{
		$data =  $this->db->select('*')
						->from('transport_amount_account')
						->order_by('taa_name', 'ASC')
						->get();
		return $data->result();
	}


	public function add_payment_mode($modes)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d');
		$this->db->set('tam_name' , $modes);
		$this->db->set('tam_status' , '1');
		$this->db->set('tam_datetime', $now);

		$data = $this->db->insert('transport_amount_mode');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function view_payment_modes()
	{
		$data =  $this->db->select('*')
						->from('transport_amount_mode')
						->get();
		return $data->result();
	}

	public function add_transport_amount_details($trans_id, $date, $account, $mode, $transaction, $amount)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d');
		$this->db->set('tad_trans_id' , $trans_id);
		$this->db->set('tad_date' , $date);
		$this->db->set('tad_account_no' , $account);
		$this->db->set('tad_mode' , $mode);
		$this->db->set('tad_transaction_id' , $transaction);
		$this->db->set('tad_amount' , $amount);
		$this->db->set('tad_datetime', $now);

		$data = $this->db->insert('transport_amount_details');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}


	public function transport_amount_details_of_transport($trans_id)
	{
		$data =  $this->db->select('*')
						->from('transport_amount_details')
						->where('tad_trans_id', $trans_id)
						->get();
		return $data->result();
	}

	public function transport_amount_details_of_transport_sum($trans_id)
	{
		$data =  $this->db->select_sum('tad_amount')
						->from('transport_amount_details')
						->where('tad_trans_id', $trans_id)
						->get();
		return $data->row();
	}

	public function transport_amount_details_of_transport_sum_of_emp($emp_id, $sdate, $edate)
	{
		$data =  $this->db->select_sum('tad_amount')
						->from('transport_amount_details')
						->join('transport', 'transport.trans_id = transport_amount_details.tad_trans_id', 'left')
						->where('t_source', $emp_id)
						->where('t_date >=', $sdate)
                        ->where('t_date <=', $edate)
						->get();
		return $data->row();
	}

	public function view_payments_account_wise($taa_id, $sdate, $edate)
	{
		$this->db->select('*')
			    ->from('transport_amount_details')
			    ->join('transport_amount_mode', 'transport_amount_mode.tam_id = transport_amount_details.tad_mode', 'left')
			    ->join('transport_amount_account', 'transport_amount_account.taa_id = transport_amount_details.tad_account_no', 'left');

			// Apply filters only if values are provided
			if (!empty($taa_id)) {
			    $this->db->where('transport_amount_details.tad_account_no', $taa_id);
			}
			if (!empty($sdate)) {
			    $this->db->where('transport_amount_details.tad_date >=', $sdate);
			}
			if (!empty($edate)) {
			    $this->db->where('transport_amount_details.tad_date <=', $edate);
			}

			$query = $this->db->get();
			return $query->result();
	}

	public function view_payments_transport_wise($trans_id)
	{
		$data =  $this->db->select('*')
						->from('transport_amount_details')
						->join('transport_amount_mode', 'transport_amount_mode.tam_id = transport_amount_details.tad_mode', 'left')
						->join('transport_amount_account', 'transport_amount_account.taa_id = transport_amount_details.tad_account_no', 'left')
						->where('tad_trans_id', $trans_id)
						->get();
		return $data->result();
	}


	public function add_coupon($coupon_name, $discount_value, $service_pro)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d');
		$this->db->set('coupon_name' , $coupon_name);
		$this->db->set('coupon_discount' , $discount_value);
		$this->db->set('coupon_sp' , $service_pro);
		$this->db->set('coupon_status' , '0');
		$this->db->set('coupon_datetime', $now);

		$data = $this->db->insert('coupon');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function view_coupon()
	{
		$data =  $this->db->select('*')
						->from('coupon')
						->join('service_provider', 'service_provider.sp_id = coupon.coupon_sp', 'left')
						->get();
		return $data->result();
	}

	public function view_coupon_single($coupon_name)
	{
		$data =  $this->db->select('*')
						->from('coupon')
						->join('service_provider', 'service_provider.sp_id = coupon.coupon_sp', 'left')
						->where('coupon_name', $coupon_name)
						->get();
		return $data->row();
	}

	public function view_coupon_complaint($coupon_comp_id)
	{
		$data =  $this->db->select('*')
						->from('coupon')
						->join('cus_grievance', 'cus_grievance.cus_gri_id = coupon.coupon_comp_id', 'left')
						->join('customer', 'cus_grievance.cus_gri_cus_id = customer.cus_id', 'left')
						->where('coupon_comp_id', $coupon_comp_id)
						->get();
		return $data->row();
	}

	public function update_customer_gri_updated_amount($cus_gri_id)
	{
		$this->db->set('cus_gri_amount_updated' , '0');
		
		$data = $this->db->where('cus_gri_id', $cus_gri_id)->update('cus_grievance');
		return true;
	}

	public function update_customer_gri_amount_coupon($cus_gri_id, $coupon_code, $cus_gri_amount_new)
	{
		$this->db->set('cus_gri_amount_updated' , $cus_gri_amount_new);
		$this->db->set('cus_gri_coupon' , $coupon_code);
		
		$data = $this->db->where('cus_gri_id', $cus_gri_id)->update('cus_grievance');
		return true;
	}

	public function update_coupon_details($cus_gri_id, $coupon_code)
	{
		$this->db->set('coupon_comp_id' , $cus_gri_id);
		$this->db->set('coupon_status' , '1');
		
		$data = $this->db->where('coupon_name', $coupon_code)->update('coupon');
		return true;
	}

	public function remove_customer_gri_amount_coupon($cus_gri_id)
	{
		$this->db->set('cus_gri_amount_updated' , NUll);
		$this->db->set('cus_gri_coupon' , NUll);
		
		$data = $this->db->where('cus_gri_id', $cus_gri_id)->update('cus_grievance');
		return true;
	}

	public function remove_update_coupon_details($coupon_code)
	{
		$this->db->set('coupon_comp_id' , NUll);
		$this->db->set('coupon_status' , '0');
		
		$data = $this->db->where('coupon_name', $coupon_code)->update('coupon');
		return true;
	}

	public function update_lead_type($lead_id, $status)
	{
		$this->db->set('lead_type' , $status);
		
		$data = $this->db->where('lead_id', $lead_id)->update('leads');
		return true;
	}

	public function add_complaint_postpone_reason($cus_gri_id, $emp_id, $sp_id, $reason, $date)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('cp_comp_id' , $cus_gri_id);
		$this->db->set('cp_date' , $date);
		$this->db->set('cp_reason' , $reason);
		$this->db->set('cp_emp_id', $emp_id);
		$this->db->set('cp_sp_id', $sp_id);
		$this->db->set('cp_datetime' , $now);
		
		$data = $this->db->insert('complaint_postpone');
		return true;
	}

	public function update_complaint_postpone_status($cus_gri_id)
	{
		$this->db->set('cus_gri_postpone' , '1');
		$this->db->set('cus_gri_service_pro', null);
		
		$data = $this->db->where('cus_gri_id', $cus_gri_id)->update('cus_grievance');
		return true;
	}

	public function view_complaint_postpone_of_complaint($cus_gri_id)
	{
		$data = $this->db->select('*')
						->from('complaint_postpone')
						->join('service_provider', 'service_provider.sp_id = complaint_postpone.cp_sp_id', 'left')
						->join('emp', 'emp.emp_id = complaint_postpone.cp_emp_id', 'left')
						->where('cp_comp_id', $cus_gri_id)
						->get();
		return $data->result();
	}


	public function add_demo_postpone_reason($action_id, $emp_id, $reason, $date)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('lap_action_id' , $action_id);
		$this->db->set('lap_date' , $date);
		$this->db->set('lap_reason' , $reason);
		$this->db->set('lap_emp_id' , $emp_id);
		$this->db->set('lap_datetime' , $now);
		
		$data = $this->db->insert('lead_action_postpone');
		return true;
	}

	public function update_demo_postpone_status($action_id)
	{
		$this->db->set('action_postpone' , '1');
		
		$data = $this->db->where('action_id', $action_id)->update('lead_action');
		return true;
	}

	public function view_action_postpone_of_action($action_id)
	{
		$data = $this->db->select('*')
						->from('lead_action_postpone')
						->join('emp', 'emp.emp_id = lead_action_postpone.lap_emp_id', 'left')
						->where('lap_action_id', $action_id)
						->get();
		return $data->result();
	}

	public function add_complaint_service_provider($cus_gri_id, $service_provider)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('csp_comp_id' , $cus_gri_id);
		$this->db->set('csp_sp_id' , $service_provider);
		$this->db->set('csp_datetime' , $now);

		$data = $this->db->insert('complaint_service_provider');
		return true;
	}

	public function view_complaint_service_provider($cus_gri_id)
	{
		$data = $this->db->select('*')
						->from('complaint_service_provider')
						->join('service_provider', 'service_provider.sp_id = complaint_service_provider.csp_sp_id', 'left')
						->where('csp_comp_id', $cus_gri_id)
						->get();
		
		return $data->result();
	}



	public function update_action_receiver($action_id, $receiver)
	{
		$this->db->set('action_receiver' , $receiver);
		
		$data = $this->db->where('action_id', $action_id)->update('lead_action');
		return true;
	}

	public function add_lead_action_emp($action_id, $receiver)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('lae_action_id' , $action_id);
		$this->db->set('lae_emp_id' , $receiver);
		$this->db->set('lae_datetime' , $now);

		$data = $this->db->insert('lead_action_emp');
		return true;
	}

	public function view_lead_action_emp($action_id)
	{
		$data = $this->db->select('*')
						->from('lead_action_emp')
						->join('emp', 'emp.emp_id = lead_action_emp.lae_emp_id', 'left')
						->where('lae_action_id', $action_id)
						->get();
		
		return $data->result();
	}

	public function view_lead_action_demo($lead_id)
	{
		$data = $this->db->select('*')
						->from('lead_action')
						->join('emp', 'emp.emp_id = lead_action.action_receiver', 'left')
						->where('action_lead_id', $lead_id)
						->where('action_type', 'Assign For Demo')
						->get();
		/*echo '<pre>';
		print_r($data->row());
		exit();*/
		return $data->row();
	}


	public function view_customer_complaint_last_water_purifier()
	{
		/*$data = $this->db->select('cus_gri_cus_id, cus_id, cus_name ,cus_gri_date, cus_phone, cus_pro_barcode, cus_pro_name, cus_pro_purchase, state_name, city_name, town_name, cus_address')
				 ->from('cus_grievance')
				 ->join('customer', 'customer.cus_id = cus_grievance.cus_gri_cus_id','left')		
				 ->join('city' , 'city.city_id = customer.cus_district', 'left')
				 ->join('state' , 'state.state_id = customer.cus_state', 'left')
				 ->join('town' , 'town.town_id = customer.cus_town', 'left')
				 ->join('zone' , 'zone.zone_id = customer.cus_zone', 'left')
				 ->order_by('cus_gri_id', 'DESC')
				 ->group_by('cus_gri_cus_id')
				 ->get();*/

		$subquery = "(SELECT cus_gri_cus_id, MAX(cus_gri_date) as last_date 
              FROM cus_grievance 
              GROUP BY cus_gri_cus_id) as t";

				$this->db->select('g.cus_gri_cus_id, c.cus_id, c.cus_name, g.cus_gri_date, c.cus_phone, c.cus_pro_barcode, c.cus_pro_name, c.cus_pro_purchase, s.state_name, ci.city_name, twn.town_name, c.cus_address');
				$this->db->from('cus_grievance g');
				$this->db->join($subquery, 'g.cus_gri_cus_id = t.cus_gri_cus_id AND g.cus_gri_date = t.last_date');
				$this->db->join('customer c', 'c.cus_id = g.cus_gri_cus_id','left');
				$this->db->join('city ci', 'ci.city_id = c.cus_district','left');
				$this->db->join('state s', 's.state_id = c.cus_state','left');
				$this->db->join('town twn', 'twn.town_id = c.cus_town','left');
				$this->db->join('zone z', 'z.zone_id = c.cus_zone','left');
				$this->db->order_by('g.cus_gri_date','DESC');
				$query = $this->db->get();

				$data = $query->result();
		
		return $data;
	}

	public function view_customer_complaint_last_water_conditioner()
	{
		$subquery = "(SELECT cus_gri_cus_id, MAX(cus_gri_date) as last_date 
              FROM cus_grievance 
              GROUP BY cus_gri_cus_id) as t";

				$this->db->select('g.cus_gri_cus_id, c.cus_id, c.cus_name, g.cus_gri_date, c.cus_phone, c.cus_pro_barcode, c.cus_pro_name, c.cus_pro_purchase, s.state_name, ci.city_name, twn.town_name, c.cus_address');
				$this->db->from('cus_grievance g');
				$this->db->join($subquery, 'g.cus_gri_cus_id = t.cus_gri_cus_id AND g.cus_gri_date = t.last_date');
				$this->db->join('customer c', 'c.cus_id = g.cus_gri_cus_id','left');
				$this->db->join('city ci', 'ci.city_id = c.cus_district','left');
				$this->db->join('state s', 's.state_id = c.cus_state','left');
				$this->db->join('town twn', 'twn.town_id = c.cus_town','left');
				$this->db->join('zone z', 'z.zone_id = c.cus_zone','left');
				$this->db->order_by('g.cus_gri_date','DESC');
				$query = $this->db->get();

				$data = $query->result();
		
		return $data;
	}



	public function view_sp_ledger_account_wise($lsp_account, $sdate, $edate)
	{
		$this->db->select('*')
						->from('ledger_sp')
						->join('service_provider', 'service_provider.sp_id = ledger_sp.lsp_sp_id', 'left')
						->join('transport_amount_mode', 'transport_amount_mode.tam_id = ledger_sp.lsp_mode', 'left')
						->join('transport_amount_account', 'transport_amount_account.taa_id = ledger_sp.lsp_account', 'left');

				// Apply filters only if values are provided
				if (!empty($lsp_account)) {
				    $this->db->where('ledger_sp.lsp_account', $lsp_account);
				}
				if (!empty($sdate)) {
				    $this->db->where('ledger_sp.lsp_date >=', $sdate);
				}
				if (!empty($edate)) {
				    $this->db->where('ledger_sp.lsp_date <=', $edate);
				}
				
				$this->db->order_by('ledger_sp.lsp_id', 'DESC');

				$query = $this->db->get();
				return $query->result();
	}

	public function view_deal_ledger_account_wise($led_account, $sdate, $edate)
	{
		$this->db->select('*')
				    ->from('ledger_cr')
				    ->join('dealer', 'dealer.deal_id = ledger_cr.leg_deal_id', 'left')
				    ->join('transport_amount_mode', 'transport_amount_mode.tam_id = ledger_cr.led_mode', 'left')
				    ->join('transport_amount_account', 'transport_amount_account.taa_id = ledger_cr.led_account', 'left');

				// Apply filters only if values are provided
				if (!empty($led_account)) {
				    $this->db->where('ledger_cr.led_account', $led_account);
				}
				if (!empty($sdate)) {
				    $this->db->where('ledger_cr.led_date >=', $sdate);
				}
				if (!empty($edate)) {
				    $this->db->where('ledger_cr.led_date <=', $edate);
				}

				$this->db->order_by('ledger_cr.leg_id', 'DESC');

				$query = $this->db->get();
				return $query->result();
	}


	public function view_payments_complaint_wise($cus_gri_id)
	{
		$data =  $this->db->select('*')
						->from('cus_gri_amount_details')
						->join('transport_amount_mode', 'transport_amount_mode.tam_id = cus_gri_amount_details.cgad_mode', 'left')
						->join('transport_amount_account', 'transport_amount_account.taa_id = cus_gri_amount_details.cgad_account_no', 'left')
						->where('cgad_cus_gri_id', $cus_gri_id)
						->get();
		return $data->result();
	}


	public function complaint_amount_details_of_complaint_sum($cus_gri_id)
	{
		$data =  $this->db->select_sum('cgad_amount')
						->from('cus_gri_amount_details')
						->where('cgad_cus_gri_id', $cus_gri_id)
						->get();
		return $data->row();
	}

	public function add_complaint_amount_details($cus_gri_id, $date, $account, $mode, $transaction, $amount)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d');
		$this->db->set('cgad_cus_gri_id' , $cus_gri_id);
		$this->db->set('cgad_date' , $date);
		$this->db->set('cgad_account_no' , $account);
		$this->db->set('cgad_mode' , $mode);
		$this->db->set('cgad_transaction_id' , $transaction);
		$this->db->set('cgad_amount' , $amount);
		$this->db->set('cgad_datetime', $now);

		$data = $this->db->insert('cus_gri_amount_details');
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function insert_batch($data){
		$this->db->insert_batch('leads',$data);
		if($this->db->affected_rows()>0)
		{
			return 1;
		}
		else{
			return 0;
		}
	}
	public function product_list()
	{
		$this->db->select('*');
		$this->db->from('product');
		$query=$this->db->get();
		return $query->result();
	}


	public function view_first_compaint_of_day_by_service_provider($sp_id, $date)
	{
		$data = $this->db->select('*')
						->from('cus_grievance')
						->where('cus_gri_service_pro', $sp_id)
						->where('cus_gri_close_date', $date)
						->order_by('cus_gri_time_in', 'ASC')
						->get();
		if ($data->row())
		{
			return $data->row();
		}	
		else
		{
			return false;
		}
	}

	public function view_last_compaint_of_day_by_service_provider($sp_id, $date)
	{
		$data = $this->db->select('*')
						->from('cus_grievance')
						->where('cus_gri_service_pro', $sp_id)
						->where('cus_gri_close_date', $date)
						->order_by('cus_gri_time_out', 'DESC')
						->get();
		if ($data->row())
		{
			return $data->row();
		}	
		else
		{
			return false;
		}
	}

	public function view_total_compaint_of_day_by_service_provider($sp_id, $date)
	{
		$data = $this->db->select('*')
						->from('cus_grievance')
						->where('cus_gri_service_pro', $sp_id)
						->where('cus_gri_close_date', $date)
						->get();
		return $data->num_rows();
	}

	public function view_compaint_amount_of_day_by_service_provider($sp_id, $date)
	{
		$data = $this->db->select_sum('cus_gri_amount_updated')
						->from('cus_grievance')
						->where('cus_gri_service_pro', $sp_id)
						->where('cus_gri_close_date', $date)
						->get();
		return $data->row();
	}

	public function getFilteredCustomers()
	{
	    date_default_timezone_set('Asia/Kolkata');
	    $today = date('Y-m-d');

	    $this->db->select('*');

	    $this->db->from('cus_grievance');
	    $this->db->join('customer', 'customer.cus_id = cus_grievance.cus_gri_cus_id','left');
	    $this->db->join('barcode', 'barcode.bar_barcode = customer.cus_pro_barcode', 'left');
	    $this->db->join('product', 'barcode.bar_pro_id = product.pro_id', 'left');
	    $this->db->join('category', 'product.pro_cat = category.cat_id', 'left');
	    $this->db->join('state', 'state.state_id = customer.cus_state', 'left');
	    $this->db->join('city', 'city.city_id = customer.cus_district', 'left');
	    $this->db->join('town', 'town.town_id = customer.cus_town', 'left');

	    // ✅ Filter category
	    $this->db->where('category.cat_id', 14);

	    // ✅ Date condition: today BETWEEN (gri_date +120) AND (gri_date +126)
	    $this->db->where("DATE('$today') >=", "DATE_ADD(cus_grievance.cus_gri_date, INTERVAL 120 DAY)", FALSE);
	    $this->db->where("DATE('$today') <=", "DATE_ADD(cus_grievance.cus_gri_date, INTERVAL 126 DAY)", FALSE);

	    // Optional: avoid null dates
	    $this->db->where('cus_grievance.cus_gri_date IS NOT NULL', NULL, FALSE);

	    return $this->db->get()->result();
	}

	public function get_filtered_customers_conditioner()
	{
	    date_default_timezone_set('Asia/Kolkata');
	    $today = date('Y-m-d');

	    $this->db->select('*');

	    $this->db->from('cus_grievance');
	    $this->db->join('customer', 'customer.cus_id = cus_grievance.cus_gri_cus_id','left');
	    $this->db->join('barcode', 'barcode.bar_barcode = customer.cus_pro_barcode', 'left');
	    $this->db->join('product', 'barcode.bar_pro_id = product.pro_id', 'left');
	    $this->db->join('category', 'product.pro_cat = category.cat_id', 'left');
	    $this->db->join('state', 'state.state_id = customer.cus_state', 'left');
	    $this->db->join('city', 'city.city_id = customer.cus_district', 'left');
	    $this->db->join('town', 'town.town_id = customer.cus_town', 'left');

	    // ✅ Filter category
	    $this->db->where('category.cat_id', 16);

	    // ✅ Date condition: today BETWEEN (gri_date +120) AND (gri_date +126)
	    $this->db->where("DATE('$today') >=", "DATE_ADD(cus_grievance.cus_gri_date, INTERVAL 60 DAY)", FALSE);
	    $this->db->where("DATE('$today') <=", "DATE_ADD(cus_grievance.cus_gri_date, INTERVAL 66 DAY)", FALSE);

	    // Optional: avoid null dates
	    $this->db->where('cus_grievance.cus_gri_date IS NOT NULL', NULL, FALSE);

	    return $this->db->get()->result();
	}
	
	public function add_cre_claim_items($action_id, $particular, $amount, $remark, $file)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('cci_action_id', $action_id);
		$this->db->set('cci_particular', $particular);
		$this->db->set('cci_amount', $amount);
		$this->db->set('cci_image', $file);
		$this->db->set('cci_remark', $remark);
		$this->db->set('cci_datetime', $now);

		$data = $this->db->insert('cre_claim_items');
		if ($data) {
			return true;
		} else {
			return false;
		}
	}

	public function add_single_claim_cre($emp_id, $sum, $action_id, $payment_acc)
	{
		date_default_timezone_set('Asia/Kolkata'); # add your city to set local time zone
		$now = date('Y-m-d H:i:s');
		$this->db->set('cre_claim_cre_id', $emp_id);
		$this->db->set('cre_claim_action_id', $action_id);
		$this->db->set('cre_claim_amount', $sum);
		$this->db->set('cre_claim_payment_acc', $payment_acc);
		$this->db->set('cre_claim_datetime', $now);
		$this->db->set('cre_claim_status', '0');

		$data = $this->db->insert('cre_claim');
		$insertId = $this->db->insert_id();
		if($data)
		{
			return $insertId;
		}
		else
		{
			return False;
		}		
	}

	public function view_cre_claim($emp_id)
	{
		$data = $this->db->select('*')
						->from('cre_claim')
						->where('cre_claim_cre_id', $emp_id)
						->get();
		return $data->result();
	}

	public function view_cre_claim_all_pending()
	{
		$data = $this->db->select('*')
						->from('cre_claim')
						->join('emp' , 'emp.emp_id = cre_claim.cre_claim_cre_id', 'left')
						->where('cre_claim_assign_approve', '0')
						->get();
		return $data->result();
	}

	public function view_cre_claim_all_approved()
	{
		$data = $this->db->select('*')
						->from('cre_claim')
						->join('emp' , 'emp.emp_id = cre_claim.cre_claim_cre_id', 'left')
						->where('cre_claim_assign_approve', '1')
						->get();
		return $data->result();
	}

	/* Active CREs/Field Executives as maintained in the HR employee panel. */
	public function view_all_active_cre()
	{
		return $this->db->select('emp_id, emp_name')
			->from('emp')
			->where('emp_role', '10')
			->where('emp_status', '1')
			->order_by('emp_name', 'ASC')
			->get()
			->result();
	}

	/*
	 * Ledger rows keep the claim, its assigned demo and the lead together.
	 * approval_status accepts only: pending (same as Pending Claims) or
	 * approved (same as Approved Claims). An empty value returns both.
	 */
	public function view_cre_claim_ledger($cre_id = null, $from_date = null, $to_date = null, $approval_status = null)
	{
		$this->db->select('cre_claim.*, emp.emp_name, lead_action.action_date AS assign_date, lead_action.action_time AS assign_time, lead_action.action_complete_time AS demo_complete_time, leads.lead_id, leads.own_name, leads.own_phone, leads.lead_address')
			->from('cre_claim')
			->join('emp', 'emp.emp_id = cre_claim.cre_claim_cre_id', 'left')
			->join('lead_action', 'lead_action.action_id = cre_claim.cre_claim_action_id', 'left')
			->join('leads', 'leads.lead_id = lead_action.action_lead_id', 'left');

		if (!empty($cre_id)) {
			$this->db->where('cre_claim.cre_claim_cre_id', $cre_id);
		}
		if (!empty($from_date)) {
			$this->db->where('DATE(cre_claim.cre_claim_datetime) >=', $from_date);
		}
		if (!empty($to_date)) {
			$this->db->where('DATE(cre_claim.cre_claim_datetime) <=', $to_date);
		}
		if ($approval_status === 'approved') {
			$this->db->where('cre_claim.cre_claim_assign_approve', '1');
		} elseif ($approval_status === 'pending') {
			$this->db->where('cre_claim.cre_claim_assign_approve', '0');
		}

		return $this->db->order_by('cre_claim.cre_claim_datetime', 'DESC')->get()->result();
	}

	public function view_cre_complaint_claim_items($action_id)
	{
		$data = $this->db->select('*')
						->from('cre_claim_items')
						->where('cci_action_id', $action_id)
						->get();
		return $data->result();
	}

	/* Independent advances entered by Assign for a Field Executive / CRE. */
	public function add_field_executive_advance($cre_id, $advance_date, $amount, $remark, $created_by)
	{
		return $this->db->insert('cre_field_executive_advance', array(
			'cfea_cre_id' => $cre_id,
			'cfea_date' => $advance_date,
			'cfea_amount' => $amount,
			'cfea_remark' => $remark,
			'cfea_created_by' => $created_by,
			'cfea_created_at' => date('Y-m-d H:i:s')
		));
	}

	/* Date filters use the actual advance date so it aligns with ledger filters. */
	public function view_field_executive_advances($cre_id = null, $from_date = null, $to_date = null)
	{
		if (empty($cre_id)) {
			return array();
		}
		$this->db->select('cfea.*, emp.emp_name')
			->from('cre_field_executive_advance AS cfea')
			->join('emp', 'emp.emp_id = cfea.cfea_cre_id', 'left')
			->where('cfea.cfea_cre_id', $cre_id);
		if (!empty($from_date)) {
			$this->db->where('cfea.cfea_date >=', $from_date);
		}
		if (!empty($to_date)) {
			$this->db->where('cfea.cfea_date <=', $to_date);
		}
		return $this->db->order_by('cfea.cfea_date', 'DESC')->order_by('cfea.cfea_id', 'DESC')->get()->result();
	}

	/* Batch lookup used by ledger Excel exports to avoid one query per claim. */
	public function view_cre_claim_items_by_action_ids($action_ids)
	{
		if (empty($action_ids)) {
			return array();
		}

		return $this->db->select('*')
			->from('cre_claim_items')
			->where_in('cci_action_id', $action_ids)
			->order_by('cci_action_id', 'ASC')
			->get()
			->result();
	}

	public function approve_cre_claim($cre_claim_id, $amount, $remark)
	{
		$this->db->set('cre_claim_settle_amount', $amount);
		$this->db->set('cre_claim_settle_remark', $remark);
		$this->db->set('cre_claim_assign_approve', '1');
		$data = $this->db->where('cre_claim_id', $cre_claim_id)->update('cre_claim');
		
		if($data)
		{
			return true;
		}
		else {
			return false;
		}
	}

	public function monthly_target_acheived($emp_id, $firstDate, $lastDate)
	{
		$d = $this->db
           ->select_sum('ta_gst_amount')
           ->select_sum('ta_cash_amount')
           ->from('transport')
           ->join('transport_amount', 'transport.trans_id = transport_amount.ta_trans_id', 'left')
           ->where('t_date >=', $firstDate)
           ->where('t_date <=', $lastDate)
           ->where('t_source', $emp_id)
           ->get()->row();
         $mta = (int)$d->ta_gst_amount + round(18/100 * (int)$d->ta_gst_amount) + (int)$d->ta_cash_amount;
		return $mta;
	}

	public function amount_collected_against_complaint($first_day_this_year, $last_day_this_month)
	{
		$d = $this->db
           ->select_sum('cus_gri_amount_updated')
           ->from('cus_grievance')
           ->where('cus_gri_date >=', $first_day_this_year)
           ->where('cus_gri_date <=', $last_day_this_month)
           ->get();
         
		return $d->row();
	}



	//////////////////////////////////////////////
	/////////////////////////////////////////////
	//////////////// CRE LEADS VIEW//////////////

	public function get_all_leads($emp_id)
	{
	    $this->db->select('l.*, s.state_name, c.city_name, t.town_name, l.lead_pro_name')
	             ->from('leads l')
	             ->join('state s',   's.state_id = l.lead_state',   'left')
	             ->join('city c',   'c.city_id  = l.lead_city',    'left')
	             ->join('town t',    't.town_id  = l.lead_town',    'left')
	             ->join('product p', 'p.pro_id   = l.lead_pro_name', 'left')
	             ->where('lead_emp_id', $emp_id)
	             ->order_by('l.lead_id', 'DESC');
	 
	    return $this->db->get()->result();
	}
	 
	/**
	 * Batch fetch customers for multiple lead IDs (one IN query).
	 */
	public function get_customers_by_leads(array $lead_ids)
	{
	    return $this->db
	        ->where_in('cus_lead_id', $lead_ids)
	        ->get('customer')      // ← change 'customers' to your actual table name
	        ->result();
	}
	 
	/**
	 * Batch fetch transport records for multiple lead IDs (one IN query).
	 */
	public function get_transports_by_leads(array $lead_ids)
	{
	    return $this->db
	        ->where_in('t_lead_id', $lead_ids)
	        ->get('transport') // ← change to your actual table name
	        ->result();
	}
	 
	/**
	 * Batch fetch the latest follow-up date per lead (one query with GROUP BY).
	 */
	public function get_last_followups_by_leads(array $lead_ids)
	{
	    return $this->db
	        ->select('action_lead_id, MAX(action_date) AS action_date')
	        ->where_in('action_lead_id', $lead_ids)
	        ->group_by('action_lead_id')
	        ->get('lead_action')   // ← change to your actual follow-up table name
	        ->result();
	}
	 
	/**
	 * Fetch close reasons (unchanged – called once).
	 */
	public function get_close_reasons()
	{
	    return $this->db->get('close_reason')->result(); // ← adjust table name
	}


	//////////////////////////////////////////////
	/////////////////////////////////////////////
	//////////////// CRE LEADS VIEW END //////////////



	
}
