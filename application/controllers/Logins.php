<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Logins extends CI_Controller {

	public function __construct()
	{
	    parent::__construct();
	    $this->load->library('session');
	}

	public function landing()
	{	
		$this->load->model('adminmodel');
		$data['admin'] = $this->adminmodel->admin_detail();
		$this->load->view('login', $data);

	}

	public function index()
	{	
		if ($this->session->userdata('emp_role') == 1)
		{
            redirect(site_url('hr/index'), 'refresh');
		}

        elseif ($this->session->userdata('emp_role') == 2) 
        {
            redirect(site_url('account/index'), 'refresh');
        }

        elseif ($this->session->userdata('emp_role') == 3) 
        {
            redirect(site_url('dispatch/index'), 'refresh');
        }

        elseif ($this->session->userdata('emp_role') == 4) 
        {
            redirect(site_url('crm/index'), 'refresh');
        }

        elseif ($this->session->userdata('emp_role') == 5) 
        {
            redirect(site_url('stock/index'), 'refresh');
        }

        elseif ($this->session->userdata('emp_role') == 6) 
        {
            redirect(site_url('sales/index'), 'refresh');
        }

        elseif ($this->session->userdata('emp_role') == 7) 
        {
            redirect(site_url('sales/index'), 'refresh');
        }

        elseif ($this->session->userdata('emp_role') == 8) 
        {
            redirect(site_url('packer/index'), 'refresh');
        }

        elseif ($this->session->userdata('emp_role') == 9) 
        {
            redirect(site_url('target/index'), 'refresh');
        }
        elseif ($this->session->userdata('emp_role') == 10) 
        {
            redirect(site_url('cre/index'), 'refresh');
        }
        elseif ($this->session->userdata('emp_role') == 11) 
        {
            redirect(site_url('sales/index'), 'refresh');
        }
        elseif ($this->session->userdata('emp_role') == 12) 
        {
            redirect(site_url('claim/index'), 'refresh');
        }
        elseif ($this->session->userdata('emp_role') == 13) 
        {
            redirect(site_url('assign/index'), 'refresh');
        }

        elseif ($this->session->userdata('emp_role') == 14) 
        {
            redirect(site_url('newaccount/index'), 'refresh');
        }


        /*print_r($this->session->userdata());
        exit();*/
        $this->load->view('login');

	}

	public function login()
	{
		/*if ($this->session->userdata('crm') == 1)
            redirect(site_url('crm/index'), 'refresh');

        if ($this->session->userdata('service') == 1)
            redirect(site_url('service/index'), 'refresh');*/



		$this->load->library('form_validation');

		$this->form_validation->set_rules('username' , 'Username' , 'required');
		$this->form_validation->set_rules('password' , 'Password' , 'required');

		$this->form_validation->set_error_delimiters("<p class='text-danger'>","</p>");
		if ( $this->form_validation->run() ==  TRUE)
		{
			$username = $this->input->post('username');
			$password = $this->input->post('password');

			$this->load->model('login');
			$data = $this->login->bde_login($username, $password);
			if ($data)
			{
				$this->load->library('session');
				if($data->emp_role == '1')
				{
					$this->session->set_userdata('emp_role', '1');
					$this->session->set_userdata('emp_id', $data->emp_id);
					return redirect('hr/index');	
				}
				elseif ($data->emp_role == '2') 
				{
					$this->session->set_userdata('emp_role', '2');
					$this->session->set_userdata('emp_id', $data->emp_id);
					return redirect('account/index');
				}
				elseif ($data->emp_role == '3') 
				{
					$this->session->set_userdata('emp_role', '3');
					$this->session->set_userdata('emp_id', $data->emp_id);
					return redirect('dispatch/index');
				}
				elseif ($data->emp_role == '4') 
				{
					$this->session->set_userdata('emp_role', '4');
					$this->session->set_userdata('emp_id', $data->emp_id);
					return redirect('crm/index');
				}
				elseif ($data->emp_role == '5') 
				{
					$this->session->set_userdata('emp_role', '5');
					$this->session->set_userdata('emp_id', $data->emp_id);
					return redirect('stock/index');
				}
				elseif ($data->emp_role == '6') 
				{
					$this->session->set_userdata('emp_role', '6');
					$this->session->set_userdata('emp_id', $data->emp_id);
					return redirect('sales/index');
				}
				elseif ($data->emp_role == '7') 
				{
					$this->session->set_userdata('emp_role', '7');
					$this->session->set_userdata('emp_id', $data->emp_id);
					return redirect('sales/index');
				}
				elseif ($data->emp_role == '8') 
				{
					$this->session->set_userdata('emp_role', '8');
					$this->session->set_userdata('emp_id', $data->emp_id);
					return redirect('packer/index');
				}

				elseif ($data->emp_role == '9') 
				{
					$this->session->set_userdata('emp_role', '9');
					$this->session->set_userdata('emp_id', $data->emp_id);
					return redirect('target/index');
				}
				elseif ($data->emp_role == '10') 
				{
					$this->session->set_userdata('emp_role', '10');
					$this->session->set_userdata('emp_id', $data->emp_id);
					return redirect('cre/index');
				}

				elseif ($data->emp_role == '11') 
				{
					$this->session->set_userdata('emp_role', '11');
					$this->session->set_userdata('emp_id', $data->emp_id);
					return redirect('sales/index');
				}

				elseif ($data->emp_role == '12') 
				{
					$this->session->set_userdata('emp_role', '12');
					$this->session->set_userdata('emp_id', $data->emp_id);
					return redirect('claim/index');
				}

				elseif ($data->emp_role == '13') 
				{
					$this->session->set_userdata('emp_role', '13');
					$this->session->set_userdata('emp_id', $data->emp_id);
					return redirect('assign/index');
				}
				elseif ($data->emp_role == '14') 
				{
					$this->session->set_userdata('emp_role', '14');
					$this->session->set_userdata('emp_id', $data->emp_id);
					return redirect('newaccount/index');
				}

				
			}
			else {
				$this->session->set_flashdata('message', 'Invalid Username / Password');
				return redirect('Logins');
			}
		}
		else
		{
			$this->load->view('login');
		}
	}

	public function logout() 
	{
		$this->session->sess_destroy();
		return redirect('Logins/landing','refresh');
	}

	public function customer_login()
	{
		if( $this->session->userdata('cus_id'))
		return redirect('customer/index');
		$this->load->library('form_validation');

		$this->form_validation->set_rules('username' , 'Username' , 'required');
		$this->form_validation->set_rules('password' , 'Password' , 'required');

		$this->form_validation->set_error_delimiters("<p class='text-danger'>","</p>");
		if ( $this->form_validation->run() ==  TRUE)
		{
			$username = $this->input->post('username');
			$password = $this->input->post('password');

			$this->load->model('login');
			$data = $this->login->customer_login($username, $password);
			if ($data)
			{
				$this->load->library('session');
				$this->session->set_userdata('cus_id', $data->cus_id);
				return redirect('customer/index');				
			}
			else {
				$this->session->set_flashdata('error', 'Invalid Username / Password');
				return redirect('Logins/customer_login');
			}
		}
		else
		{
			$this->load->view('customer_login');
		}
	}

	public function customer_logout() 
	{
		/*$this->session->unset_userdata('cus_id');*/
		$this->session->sess_destroy();
		return redirect('Logins/customer_login');
	}

	public function adminlogin()
	{
		if( $this->session->userdata('ad_id'))
		return redirect('admin');
		$this->load->library('form_validation');

		$this->form_validation->set_rules('username' , 'Username' , 'required');
		$this->form_validation->set_rules('password' , 'Password' , 'required');

		$this->form_validation->set_error_delimiters("<p class='text-danger'>","</p>");
		if ( $this->form_validation->run() ==  TRUE)
		{
			$username = $this->input->post('username');
			$password = $this->input->post('password');

			$this->load->model('login');
			$data = $this->login->admin_login($username, $password);
			if ($data)
			{
				$this->load->library('session');
				$this->session->set_userdata('ad_id', $data->ad_id);
				return redirect('admin/index');
			}
			else {
				$this->session->set_flashdata('error', 'Invalid Username / Password');
				return redirect('Logins/adminlogin');
			}
		}
		else
		{
			$this->load->view('admin/login');
		}
	}

	public function adminlogout() 
	{
		$this->session->unset_userdata('ad_id');
		return redirect('Logins/adminlogin');
	}
	
	public function dealer_login()
	{
		if( $this->session->userdata('deal_id'))
		return redirect('distributer/index');
		$this->load->library('form_validation');

		$this->form_validation->set_rules('username' , 'Username' , 'required');
		$this->form_validation->set_rules('password' , 'Password' , 'required');

		$this->form_validation->set_error_delimiters("<p class='text-danger'>","</p>");
		if ( $this->form_validation->run() ==  TRUE)
		{
			$username = $this->input->post('username');
			$password = $this->input->post('password');

			$this->load->model('login');
			$data = $this->login->dealer_login($username, $password);
			if ($data)
			{
				$this->session->set_userdata('deal_role', '1');
				$this->session->set_userdata('deal_id', $data->deal_id);
				return redirect('distributer/index');	
			}
			else {
				$this->session->set_flashdata('error', 'Invalid Username / Password');
				return redirect('Logins/dealer_login');
			}
		}
		else
		{
			$this->load->view('dealer_login');
		}
	}

	public function dealer_logout() 
	{
		$this->session->sess_destroy();
		return redirect('Logins/dealer_login');
	}

	public function service_login()
	{
		if( $this->session->userdata('sp_id'))
		return redirect('service');
		$this->load->library('form_validation');

		$this->form_validation->set_rules('username' , 'Username' , 'required');
		$this->form_validation->set_rules('password' , 'Password' , 'required');

		$this->form_validation->set_error_delimiters("<p class='text-danger'>","</p>");
		if ( $this->form_validation->run() ==  TRUE)
		{
			$username = $this->input->post('username');
			$password = $this->input->post('password');
			
			$this->load->model('login');
			$data = $this->login->service_login($username, $password);
			if ($data)
			{
				$this->session->set_userdata('sp_id', $data->sp_id);
				return redirect('service/index');	
			}
			else {
				$this->session->set_flashdata('error', 'Invalid Username / Password');
				return redirect('Logins/service_login');
			}
		}
		else
		{
			$this->load->view('service/login');
		}
	}

	public function service_logout() 
	{
		$this->session->sess_destroy();
		return redirect('Logins/service_login');
	}

}
