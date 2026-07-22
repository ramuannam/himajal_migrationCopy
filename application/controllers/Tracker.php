<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Tracker — Public Complaint & Order Status Tracker
 * 
 * URL: /tracker
 * NO LOGIN REQUIRED — accessible to anyone with a reference number or mobile.
 * READ-ONLY module. Zero writes to any table.
 * Does NOT touch any existing controller, model, session, or route.
 */
class Tracker extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        date_default_timezone_set('Asia/Kolkata');
        $this->load->model('Tracker_model', 'tracker');
        $this->load->helper(['url', 'form']);
    }

    // ── Home / Search Page ───────────────────────────────────
    public function index()
    {
        $this->load->view('tracker/search');
    }

    // ── Search handler ───────────────────────────────────────
    public function search()
    {
        $type   = $this->input->post('search_type') ?: $this->input->get('type');
        $query  = trim($this->input->post('query')  ?: $this->input->get('q'));

        if (! $query) {
            $this->session->set_flashdata('error', 'Please enter a search value.');
            redirect('tracker');
        }

        $data['query']       = $query;
        $data['search_type'] = $type;
        $data['complaints']  = [];
        $data['orders']      = [];
        $data['error']       = null;

        switch ($type) {
            case 'mobile':
                $data['complaints'] = $this->tracker->find_complaints_by_mobile($query);
                $data['orders']     = $this->tracker->find_orders_by_mobile($query);
                break;

            case 'complaint':
                $c = $this->tracker->find_complaint_by_id($query);
                $data['complaints'] = $c ? [$c] : [];
                break;

            case 'order':
                $o = $this->tracker->find_order_by_id($query);
                $data['orders'] = $o ? [$o] : [];
                break;

            default:
                // Auto-detect: search complaints and orders only
                $data['complaints'] = $this->tracker->find_complaints_by_mobile($query);
                $data['orders']     = $this->tracker->find_orders_by_mobile($query);
                if (is_numeric($query)) {
                    $c = $this->tracker->find_complaint_by_id($query);
                    if ($c && empty($data['complaints'])) $data['complaints'] = [$c];
                    $o = $this->tracker->find_order_by_id($query);
                    if ($o && empty($data['orders'])) $data['orders'] = [$o];
                }
        }

        if (empty($data['complaints']) && empty($data['orders'])) {
            $data['error'] = 'No records found for "<strong>' . htmlspecialchars($query) . '</strong>". Please check the number and try again.';
        }

        $this->load->view('tracker/results', $data);
    }

    // ── Full Complaint Detail ────────────────────────────────
    public function complaint($id = 0)
    {
        $id = (int) $id;
        if (! $id) redirect('tracker');

        $data['complaint']   = $this->tracker->get_complaint_full($id);
        if (! $data['complaint']) {
            $this->session->set_flashdata('error', 'Complaint not found.');
            redirect('tracker');
        }

        $data['spares']      = $this->tracker->get_complaint_spares($id);
        $data['timeline']    = $this->tracker->get_complaint_timeline($id);
        $data['postpones']   = $this->tracker->get_complaint_postpones($id);

        $this->load->view('tracker/complaint_detail', $data);
    }

    // ── Dedicated Lead Search (separate form, separate route) ───
    public function lead_search()
    {
        $query = trim($this->input->post('lead_query'));
        if (empty($query)) {
            redirect('tracker');
        }

        $data['query'] = $query;
        $data['leads'] = $this->tracker->find_leads_by_mobile($query);

        $this->load->view('tracker/_header');
        $this->load->view('tracker/lead_results', $data);
    }

    // ── Full Lead Detail ─────────────────────────────────────
    // FIX Bug 5: this method was missing entirely — "View Full Details" on a
    // lead result would 404 because Tracker had no lead() action.
    public function lead($id = 0)
    {
        $id = (int) $id;
        if (! $id) redirect('tracker');

        $data['lead'] = $this->tracker->get_lead_full($id);
        if (! $data['lead']) {
            $this->session->set_flashdata('error', 'Lead not found.');
            redirect('tracker');
        }

        $data['followups']       = $this->tracker->get_lead_followups($id);
        $data['linked_customer'] = $this->tracker->get_linked_customer($id);

        $this->load->view('tracker/lead_detail', $data);
    }

    // ── Full Order Detail ────────────────────────────────────
    public function order($id = 0)
    {
        $id = (int) $id;
        if (! $id) redirect('tracker');

        $data['order']    = $this->tracker->get_order_full($id);
        if (! $data['order']) {
            $this->session->set_flashdata('error', 'Order not found.');
            redirect('tracker');
        }

        $data['products'] = $this->tracker->get_order_products($id);
        $data['spares']   = $this->tracker->get_order_spares($id);
        $data['amount']   = $this->tracker->get_order_amount($id);

        $this->load->view('tracker/order_detail', $data);
    }
}
