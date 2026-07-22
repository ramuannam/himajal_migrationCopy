<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Account1 extends CI_Controller {

    private $emp;

    public function __construct()
    {
        parent::__construct();

        $this->load->library(['session', 'numbertowords']);
        $this->load->model('adminmodel');

        if (!$this->session->userdata('emp_id')) {
            redirect('Logins');
        }

        date_default_timezone_set('Asia/Kolkata');

        // Store employee globally
        $this->emp = $this->adminmodel->view_single_emp(
            $this->session->userdata('emp_id')
        );
    }

    /* ================= COMMON HELPERS ================= */

    private function render($view, $data = [])
    {
        $data['emp'] = $this->emp;
        $this->load->view('includes/sidebar-account', $data);
        $this->load->view("account/$view", $data);
    }

    private function redirectBack($msg = 'Success')
    {
        $this->session->set_flashdata('message', $msg);
        redirect($_SERVER['HTTP_REFERER'] ?? 'account');
    }

    private function commonLocationData()
    {
        return [
            'zone'  => $this->adminmodel->all_zones(),
            'state' => $this->adminmodel->all_states(),
            'city'  => $this->adminmodel->all_city(),
            'town'  => $this->adminmodel->all_town()
        ];
    }

    /* ================= DASHBOARD ================= */

    public function index()
    {
        $data = [
            'deal'     => $this->adminmodel->dealer_all_active_count(),
            'dis'      => $this->adminmodel->distributor_all_active_count(),
            'oem'      => $this->adminmodel->oem_all_active_count(),
            'session'  => $this->adminmodel->view_financial_year(),
            'spares'   => $this->adminmodel->view_all_spares_limit(10),
            'product'  => $this->adminmodel->view_all_products_limit(10)
        ];

        $this->render('dashboard', $data);
    }

    /* ================= CATEGORY ================= */

    public function add_category()
    {
        $this->render('add_category', [
            'category' => $this->adminmodel->get_category()
        ]);
    }

    public function edit_category($id)
    {
        $this->render('edit_category', [
            'category' => $this->adminmodel->single_category($id)
        ]);
    }

    public function view_category()
    {
        $this->render('view_category', [
            'category' => $this->adminmodel->get_category()
        ]);
    }

    public function delete_category($id)
    {
        $msg = $this->adminmodel->delete_category($id)
            ? 'Category Removed Successfully'
            : 'Error';

        $this->redirectBack($msg);
    }

    /* ================= SUBCATEGORY ================= */

    public function view_subcategory()
    {
        $this->render('view_subcategory', [
            'subcategory' => $this->adminmodel->get_subcategory()
        ]);
    }

    public function delete_subcategory($id)
    {
        $msg = $this->adminmodel->delete_subcategory($id)
            ? 'Category Removed Successfully'
            : 'Error';

        $this->redirectBack($msg);
    }

    public function fetch_subcat_ajax()
    {
        echo $this->adminmodel->fetch_subcat_ajax(
            $this->input->post('cat_id')
        );
    }

    /* ================= SPARES ================= */

    public function view_spares()
    {
        $this->render('view_spares', [
            'spares' => $this->adminmodel->view_all_spares()
        ]);
    }

    public function delete_spare($id)
    {
        if ($this->adminmodel->delete_spare($id)) {
            $this->session->set_flashdata('message', 'Spare Removed');
        }
        redirect('account/view_spares');
    }

    /* ================= PRODUCTS ================= */

    public function view_product()
    {
        $this->render('view_product', [
            'product' => $this->adminmodel->view_all_products()
        ]);
    }

    public function delete_product($id)
    {
        if ($this->adminmodel->delete_product($id)) {
            $this->session->set_flashdata('message', 'Product Removed');
        }
        redirect('account/view_product');
    }

    /* ================= DEALER ================= */

    public function add_dealer()
    {
        $data = array_merge(
            $this->commonLocationData(),
            ['title' => 'Dashboard']
        );

        $this->render('add_dealer', $data);
    }

    public function view_dealer()
    {
        $data = array_merge(
            $this->commonLocationData(),
            [
                'dealer' => $this->adminmodel->view_dealer_all_active(),
                'title'  => 'Dashboard'
            ]
        );

        $this->render('view_dealer', $data);
    }

    /* ================= LEDGER ================= */

    public function view_ledger_of_deal()
    {
        $deal_id = $this->input->post('dealer');
        $sdate   = $this->input->post('sdate');
        $edate   = $this->input->post('edate');

        $data = [
            'dealer' => $this->adminmodel->view_dealer_dist_oem_all_active(),
            'deal'   => $this->adminmodel->view_dealer_single($deal_id),
            'sdate'  => $sdate,
            'edate'  => $edate
        ];

        if ($sdate) {
            $data += [
                'transport'      => $this->adminmodel->view_transport_of_dealer($deal_id, $sdate, $edate),
                'single_data'    => $this->adminmodel->view_ledger_of_dealer($deal_id, $sdate, $edate),
                'open_balance'   => $this->adminmodel->view_transport_of_dealer_before_date($deal_id, $sdate),
                'balance_sum'    => $this->adminmodel->view_transport_sum_of_dealer_between_dates($deal_id, $sdate, $edate),
                'ledger_cr_sum'  => $this->adminmodel->view_ledger_of_dealer_bt_dates_sum($deal_id, $sdate, $edate)
            ];
        }

        $this->render('view_ledger_of_deal', $data);
    }

    /* ================= EXPENSE ================= */

    public function add_expense_type()
    {
        $this->load->library('form_validation');

        $this->form_validation->set_rules('expense', 'Expense', 'required');
        $this->form_validation->set_rules('exp_value', 'Expense Value', 'required');

        if ($this->form_validation->run()) {
            $this->adminmodel->add_expense_type(
                $this->input->post('expense'),
                $this->input->post('exp_value')
            );

            return $this->redirectBack('Expense added');
        }

        $this->render('add_expense_type', [
            'expenses' => $this->adminmodel->all_expenses()
        ]);
    }

}