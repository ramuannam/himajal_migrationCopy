<?php

class Login extends CI_Model {

	public function bde_login($username, $password)
	{
		$q = $this->db->where(['emp_username' => $username , 'emp_password' => $password, 'emp_status' => '1'])->get('emp'); 		

 		if($q->num_rows())
 		{
 			return $q->row();
 		}
 		else
 		{
 			return False;
 		}
	}

	public function customer_login($username, $password)
	{
		$q = $this->db->where(['cus_pro_barcode' => $username , 'cus_phone' => $password])->get('customer'); 		

 		if($q->num_rows())
 		{
 			return $q->row();
 		}
 		else
 		{
 			return False;
 		}
	}

	public function dealer_login($username, $password)
	{
		$q = $this->db->where(['deal_email' => $username , 'deal_pass' => $password, 'deal_status' => '1'])->get('dealer'); 		

 		if($q->num_rows())
 		{
 			return $q->row();
 		}
 		else
 		{
 			return False;
 		}
	}

	public function service_login($username, $password)
	{
		$q = $this->db->where(['sp_username' => $username , 'sp_pass' => $password, 'sp_status' => '1'])->get('service_provider'); 		

 		if($q->num_rows())
 		{
 			return $q->row();
 		}
 		else
 		{
 			return False;
 		}
	}

	public function admin_login($username, $password)
	{
		$q = $this->db->where(['ad_username' => $username , 'ad_pass' => $password])->get('admin'); 		

 		if($q->num_rows())
 		{
 			return $q->row();
 		}
 		else
 		{
 			return False;
 		}
	}
}