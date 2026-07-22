<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Tracker_model — READ-ONLY queries for complaint & order tracking.
 * Never writes to any table. Separate from Adminmodel.
 */
class Tracker_model extends CI_Model {

    /**
     * Normalizes any user-typed phone number to a clean 10-digit string,
     * matching the format phone numbers are stored in across leads/customer/transport
     * tables. Strips spaces, dashes, +91/91 country code, leading 0, etc.
     */
    private function _clean_phone($mobile)
    {
        $clean = preg_replace('/\D/', '', (string) $mobile);
        if (strlen($clean) > 10) {
            $clean = substr($clean, -10);
        }
        return $clean;
    }

    // ══════════════════════════════════════════════════════════
    // COMPLAINT QUERIES
    // ══════════════════════════════════════════════════════════

    /** Find complaints by customer mobile number */
    public function find_complaints_by_mobile($mobile)
    {
        $clean = $this->_clean_phone($mobile);
        if ($clean === '') return [];

        return $this->db
            ->select('cus_grievance.cus_gri_id, cus_gri_date, cus_gri_grievance, cus_gri_status,
                      cus_gri_cancel, cus_gri_close_date,
                      cus_name, cus_phone, cus_address,
                      sp_company, sp_contact_name, sp_phone,
                      pro_name, cat_name')
            ->from('cus_grievance')
            ->join('customer',        'customer.cus_id = cus_grievance.cus_gri_cus_id',            'left')
            ->join('service_provider','service_provider.sp_id = cus_grievance.cus_gri_service_pro', 'left')
            ->join('barcode',         'barcode.bar_barcode = customer.cus_pro_barcode',              'left')
            ->join('product',         'product.pro_id = barcode.bar_pro_id',                        'left')
            ->join('category',        'category.cat_id = product.pro_cat',                          'left')
            ->group_start()
                ->where('customer.cus_phone', $clean)
                ->or_like('customer.cus_phone', $clean)
            ->group_end()
            ->order_by('cus_gri_id', 'DESC')
            ->get()->result();
    }

    /** Find a single complaint by complaint ID */
    public function find_complaint_by_id($id)
    {
        return $this->db
            ->select('cus_grievance.cus_gri_id, cus_gri_date, cus_gri_grievance, cus_gri_status,
                      cus_gri_cancel, cus_gri_close_date,
                      cus_name, cus_phone, cus_address,
                      sp_company, sp_contact_name, sp_phone,
                      pro_name, cat_name')
            ->from('cus_grievance')
            ->join('customer',        'customer.cus_id = cus_grievance.cus_gri_cus_id',            'left')
            ->join('service_provider','service_provider.sp_id = cus_grievance.cus_gri_service_pro', 'left')
            ->join('barcode',         'barcode.bar_barcode = customer.cus_pro_barcode',              'left')
            ->join('product',         'product.pro_id = barcode.bar_pro_id',                        'left')
            ->join('category',        'category.cat_id = product.pro_cat',                          'left')
            ->where('cus_grievance.cus_gri_id', $id)
            ->get()->row();
    }

    /** Full complaint detail with all related data */
    public function get_complaint_full($id)
    {
        return $this->db
            ->select('cus_grievance.*,
                      cus_name, cus_phone, cus_email, cus_address, cus_town,
                      cus_district, cus_state, cus_pincode,
                      cus_pro_barcode, cus_pro_purchase,
                      sp_company, sp_contact_name, sp_phone as sp_phone_no,
                      sp_address as sp_address_detail, sp_email,
                      pro_name, cat_name,
                      emp_name as crm_emp_name,
                      cus_gri_technician,
                      ls_name as complaint_source')
            ->from('cus_grievance')
            ->join('customer',        'customer.cus_id = cus_grievance.cus_gri_cus_id',            'left')
            ->join('service_provider','service_provider.sp_id = cus_grievance.cus_gri_service_pro', 'left')
            ->join('barcode',         'barcode.bar_barcode = customer.cus_pro_barcode',              'left')
            ->join('product',         'product.pro_id = barcode.bar_pro_id',                        'left')
            ->join('category',        'category.cat_id = product.pro_cat',                          'left')
            ->join('lead_source',     'lead_source.ls_id = cus_grievance.cus_gri_source',           'left')
            ->join('emp',             'emp.emp_id = customer.cus_crm_id',                           'left')
            ->where('cus_grievance.cus_gri_id', $id)
            ->get()->row();
    }

    /** Spares replaced during this complaint */
    public function get_complaint_spares($gri_id)
    {
        return $this->db
            ->select('replaced_spare.*, spare_name, spare_code')
            ->from('replaced_spare')
            ->join('spares', 'spares.spare_id = replaced_spare.rs_spare_id', 'left')
            ->where('rs_comp_id', $gri_id)
            ->get()->result();
    }

    /** Complaint timeline — all activity/service notes */
    public function get_complaint_timeline($gri_id)
    {
        // complaint_postpone acts as a timeline of service visits/reassignments
        return $this->db
            ->select('complaint_postpone.*, emp_name, sp_company as postpone_sp,
                      cp_date, cp_reason, cp_emp_id, cp_sp_id')
            ->from('complaint_postpone')
            ->join('service_provider','service_provider.sp_id = complaint_postpone.cp_sp_id', 'left')
            ->join('emp',             'emp.emp_id = complaint_postpone.cp_emp_id',             'left')
            ->where('cp_comp_id', $gri_id)
            ->order_by('cp_id', 'ASC')
            ->get()->result();
    }

    /** Postpone history for a complaint */
    public function get_complaint_postpones($gri_id)
    {
        return $this->db
            ->select('complaint_postpone.*, emp_name, sp_company')
            ->from('complaint_postpone')
            ->join('service_provider','service_provider.sp_id = complaint_postpone.cp_sp_id', 'left')
            ->join('emp',             'emp.emp_id = complaint_postpone.cp_emp_id',             'left')
            ->where('cp_comp_id', $gri_id)
            ->order_by('cp_id', 'DESC')
            ->get()->result();
    }

    // ══════════════════════════════════════════════════════════
    // ORDER QUERIES
    // ══════════════════════════════════════════════════════════

    /** Find orders by consignee mobile */
    public function find_orders_by_mobile($mobile)
    {
        $clean = $this->_clean_phone($mobile);
        if ($clean === '') return [];

        return $this->db
            ->select('transport.trans_id, t_consignee, t_consignee_mobile, t_date,
                      t_address, t_state, t_pincode, t_del_note, t_final, t_remark,
                      t_payment_term, t_pack_end,
                      ta_gst_amount, ta_cash_amount,
                      emp_name as sales_person')
            ->from('transport')
            ->join('transport_amount','transport_amount.ta_trans_id = transport.trans_id', 'left')
            ->join('emp',             'emp.emp_id = transport.t_source',                   'left')
            ->group_start()
                ->where('t_consignee_mobile', $clean)
                ->or_like('t_consignee_mobile', $clean)
            ->group_end()
            ->order_by('trans_id', 'DESC')
            ->get()->result();
    }

    /** Find order by transport ID */
    public function find_order_by_id($id)
    {
        return $this->db
            ->select('transport.trans_id, t_consignee, t_consignee_mobile, t_date,
                      t_address, t_state, t_pincode, t_del_note, t_final, t_remark,
                      t_payment_term, t_pack_end,
                      ta_gst_amount, ta_cash_amount,
                      emp_name as sales_person')
            ->from('transport')
            ->join('transport_amount','transport_amount.ta_trans_id = transport.trans_id', 'left')
            ->join('emp',             'emp.emp_id = transport.t_source',                   'left')
            ->where('transport.trans_id', $id)
            ->get()->row();
    }

    /** Full order detail */
    public function get_order_full($id)
    {
        return $this->db
            ->select('transport.*,
                      ta_gst_amount, ta_cash_amount,
                      emp_name as sales_person, emp_phone as sales_phone,
                      t_transporter, t_truckno, t_drivername,
                      t_trans_charge, t_himali_charge, t_labour,
                      t_lr, t_cartons, t_payment_term, t_remark,
                      t_pack_end, t_del_note, t_final')
            ->from('transport')
            ->join('transport_amount','transport_amount.ta_trans_id = transport.trans_id', 'left')
            ->join('emp',             'emp.emp_id = transport.t_source',                   'left')
            ->where('transport.trans_id', $id)
            ->get()->row();
    }

    /** Products in this order */
    public function get_order_products($trans_id)
    {
        return $this->db
            ->select('transport_product.*, pro_name, tp_quan, tp_price, tp_value')
            ->from('transport_product')
            ->join('product', 'product.pro_id = transport_product.tp_pro_id', 'left')
            ->where('tp_trans_id', $trans_id)
            ->get()->result();
    }

    /** Spares in this order */
    public function get_order_spares($trans_id)
    {
        return $this->db
            ->select('transport_spare.*, spare_name, spare_code')
            ->from('transport_spare')
            ->join('spares', 'spares.spare_id = transport_spare.ts_spare_id', 'left')
            ->where('ts_trans_id', $trans_id)
            ->get()->result();
    }

    /** Order amount summary */
    public function get_order_amount($trans_id)
    {
        return $this->db
            ->select('ta_gst_amount, ta_cash_amount')
            ->from('transport_amount')
            ->where('ta_trans_id', $trans_id)
            ->get()->row();
    }

    // ══════════════════════════════════════════════════════════
    // LEAD QUERIES
    // ══════════════════════════════════════════════════════════

    /**
     * Find leads by mobile number (own_phone or own_phone2) — PRIMARY lead search method.
     *
     * Lead phone numbers are stored as clean 10-digit strings (see Import::upload_excel()
     * and Import::upload_excel_ivr(), which strip all non-digits and keep only the last
     * 10 digits before insert). The incoming search value must be normalized the SAME way,
     * otherwise an exact-match WHERE clause will never find anything — even though the
     * lead genuinely exists in the table. This was the root cause of "lead not found"
     * for every number: the user's typed value (which may include +91, spaces, dashes,
     * or a leading 0) was being compared raw against a clean 10-digit column.
     */
    public function find_leads_by_mobile($mobile)
    {
        $clean = $this->_clean_phone($mobile);
        if ($clean === '') {
            return [];
        }

        return $this->db
            ->select("leads.lead_id, own_name, own_phone, own_phone2, own_email,
                      lead_date, lead_type, lead_is_cus, lead_followup_date,
                      lead_excel, lead_adname, lead_send_assign, lead_demo_done,
                      pro_name, emp_name, emp_phone,
                      -- Bulk-uploaded leads (IVR/Meta) store the source as literal text
                      -- (e.g. 'IVR', 'Facebook') with no matching lead_source.ls_id, so
                      -- the join finds nothing. Use the raw text directly in that case
                      -- instead of showing a blank/Unknown source.
                      IFNULL(ls_name, leads.lead_source) as ls_name", false)
            ->from('leads')
            ->join('product',     'product.pro_id = leads.lead_pro_name', 'left')
            ->join('lead_source', 'lead_source.ls_id = leads.lead_source', 'left')
            ->join('emp',         'emp.emp_id = leads.lead_emp_id',       'left')
            ->group_start()
                ->where('own_phone', $clean)
                ->or_where('own_phone2', $clean)
                // Fallback for any older/legacy rows where the phone wasn't cleaned on insert
                ->or_like('own_phone', $clean)
            ->group_end()
            ->order_by('lead_id', 'DESC')
            ->get()->result();
    }

    /** Full lead detail with assignment + product + source — looked up by mobile */
    public function get_lead_full_by_mobile($mobile)
    {
        // FIX Bug 4: raw user input was compared against clean 10-digit DB column —
        // e.g. "+91 9876543210" would never match "9876543210". Normalize first.
        $mobile = $this->_clean_phone($mobile);
        if ($mobile === '') return null;

        return $this->db
            ->select("leads.*,
                      pro_name, cat_name,
                      IFNULL(ls_name, leads.lead_source) as source_name,
                      emp_name as assigned_to_name, emp_phone as assigned_to_phone,
                      emp_role as assigned_to_role,
                      job_name as assigned_to_designation", false)
            ->from('leads')
            ->join('product',      'product.pro_id = leads.lead_pro_name', 'left')
            ->join('category',     'category.cat_id = product.pro_cat',    'left')
            ->join('lead_source',  'lead_source.ls_id = leads.lead_source','left')
            ->join('emp',          'emp.emp_id = leads.lead_emp_id',       'left')
            ->join('job_profile',  'job_profile.job_id = emp.emp_role',    'left')
            ->group_start()
                ->where('own_phone', $mobile)
                ->or_where('own_phone2', $mobile)
            ->group_end()
            ->order_by('leads.lead_id', 'DESC')
            ->get()->row();
    }

    /** Full lead detail by lead_id — used internally once a specific lead is chosen */
    public function get_lead_full($id)
    {
        return $this->db
            ->select("leads.*,
                      pro_name, cat_name,
                      IFNULL(ls_name, leads.lead_source) as source_name,
                      emp_name as assigned_to_name, emp_phone as assigned_to_phone,
                      emp_role as assigned_to_role,
                      job_name as assigned_to_designation", false)
            ->from('leads')
            ->join('product',      'product.pro_id = leads.lead_pro_name', 'left')
            ->join('category',     'category.cat_id = product.pro_cat',    'left')
            ->join('lead_source',  'lead_source.ls_id = leads.lead_source','left')
            ->join('emp',          'emp.emp_id = leads.lead_emp_id',       'left')
            ->join('job_profile',  'job_profile.job_id = emp.emp_role',    'left')
            ->where('leads.lead_id', $id)
            ->get()->row();
    }

    /** All followup / call actions for a lead, in order */
    public function get_lead_followups($lead_id)
    {
        return $this->db
            ->select('lead_action.*, emp_name as receiver_name, emp_phone as receiver_phone')
            ->from('lead_action')
            ->join('emp', 'emp.emp_id = lead_action.action_receiver', 'left')
            ->where('action_lead_id', $lead_id)
            ->order_by('action_id', 'ASC')
            ->get()->result();
    }

    /** Next pending followup for a lead (if any) */
    public function get_lead_next_followup($lead_id)
    {
        return $this->db
            ->select('lead_action.*, emp_name as receiver_name')
            ->from('lead_action')
            ->join('emp', 'emp.emp_id = lead_action.action_receiver', 'left')
            ->where('action_lead_id', $lead_id)
            ->where('action_status', '0')
            ->order_by('action_date', 'ASC')
            ->limit(1)
            ->get()->row();
    }

    /** If lead converted to customer, fetch the linked customer record */
    public function get_linked_customer($lead_id)
    {
        return $this->db
            ->select('cus_id, cus_name, cus_phone, cus_pro_barcode, cus_pro_purchase')
            ->from('customer')
            ->where('cus_lead_id', $lead_id)
            ->get()->row();
    }

}
