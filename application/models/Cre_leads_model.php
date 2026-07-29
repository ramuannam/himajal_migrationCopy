<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cre_leads_model extends CI_Model
{
    private $allowed_statuses = ['', 'open', 'sale', 'closed', 'demo_req'];

    /** Return the employee's total lead count before search or status filtering. */
    public function count_all_for_employee($emp_id)
    {
        return $this->db->where('lead_emp_id', $emp_id)->count_all_results('leads');
    }

    /** Return the count after applying the same search/status filters as get_page(). */
    public function count_filtered($emp_id, $search, $status)
    {
        $this->db->from('leads l');
        $this->apply_filters($emp_id, $search, $status);
        return $this->db->count_all_results();
    }

    /**
     * Fetch just one DataTables page, enriched with state/city/town names.
     * $start and $length become SQL OFFSET and LIMIT values.
     */
    public function get_page($emp_id, $start, $length, $search, $status, $order_by, $order_dir)
    {
        $this->db->select([
            'l.lead_id', 'l.own_name', 'l.own_phone', 'l.own_phone2', 'l.own_email',
            'l.lead_address', 'l.lead_pincode', 'l.lead_source', 'l.lead_pro_name',
            'l.lead_using_ro', 'l.lead_old_brand', 'l.lead_type', 'l.lead_date',
            'l.lead_remark', 'l.lead_close_remark', 'l.lead_demo_remark',
            'l.lead_closed', 'l.lead_sale_done', 'l.lead_convert_customer',
            'l.lead_send_assign', 'l.lead_demo_done', 's.state_name', 'c.city_name',
            't.town_name',
        ])->from('leads l')
          ->join('state s', 's.state_id = l.lead_state', 'left')
          ->join('city c', 'c.city_id = l.lead_city', 'left')
          ->join('town t', 't.town_id = l.lead_town', 'left')
          ->select('(SELECT MAX(la.action_date) FROM lead_action la WHERE la.action_lead_id = l.lead_id) AS last_follow_up', false);

        $this->apply_filters($emp_id, $search, $status);

        return $this->db->order_by($this->database_order_column($order_by), $order_dir)
            ->limit($length, $start)->get()->result();
    }

    /** Calculate all five status-chip counts in one query for the page header. */
    public function get_status_counts($emp_id)
    {
        $row = $this->db->select("COUNT(*) AS total,
            SUM(lead_closed = '0' AND lead_sale_done = '0' AND lead_convert_customer = '0') AS open,
            SUM(lead_closed = '0' AND (lead_sale_done = '1' OR lead_convert_customer = '1')) AS sale,
            SUM(lead_send_assign = '1' AND lead_demo_done = '0') AS demo_req,
            SUM(lead_closed = '1') AS closed", false)
            ->from('leads')->where('lead_emp_id', $emp_id)->get()->row_array();

        return [
            'total' => (int) ($row['total'] ?? 0),
            'open' => (int) ($row['open'] ?? 0),
            'sale' => (int) ($row['sale'] ?? 0),
            'demo_req' => (int) ($row['demo_req'] ?? 0),
            'closed' => (int) ($row['closed'] ?? 0),
        ];
    }

    /**
     * Fetch all rows matching the current browser filters for CSV export.
     * It deliberately reuses apply_filters() so the export matches the table.
     */
    public function get_export_rows($emp_id, $search, $status, $order_by, $order_dir)
    {
        $this->db->select([
            'l.lead_id', 'l.own_name', 'l.own_phone', 'l.own_phone2', 'l.own_email',
            'l.lead_address', 'l.lead_pincode', 'l.lead_source', 'l.lead_pro_name',
            'l.lead_using_ro', 'l.lead_old_brand', 'l.lead_type', 'l.lead_date',
            'l.lead_remark', 'l.lead_close_remark', 'l.lead_demo_remark',
            'l.lead_closed', 'l.lead_sale_done', 'l.lead_convert_customer',
            'l.lead_send_assign', 'l.lead_demo_done', 's.state_name', 'c.city_name',
            't.town_name',
        ])->from('leads l')
          ->join('state s', 's.state_id = l.lead_state', 'left')
          ->join('city c', 'c.city_id = l.lead_city', 'left')
          ->join('town t', 't.town_id = l.lead_town', 'left')
          ->select('(SELECT MAX(la.action_date) FROM lead_action la WHERE la.action_lead_id = l.lead_id) AS last_follow_up', false);

        $this->apply_filters($emp_id, $search, $status);

        return $this->db->order_by($this->database_order_column($order_by), $order_dir)->get()->result();
    }

    /** Map allow-listed browser sort keys to the corresponding database columns. */
    private function database_order_column($order_by)
    {
        $columns = [
            'lead_id' => 'l.lead_id',
            'own_name' => 'l.own_name',
            'lead_date' => 'l.lead_date',
            'lead_pro_name' => 'l.lead_pro_name',
            'lead_closed' => 'l.lead_closed',
            'lead_demo_done' => 'l.lead_demo_done',
            'last_follow_up' => 'last_follow_up',
        ];

        return isset($columns[$order_by]) ? $columns[$order_by] : 'l.lead_id';
    }

    /**
     * Apply employee ownership plus optional text search and status rules.
     * Shared by count_filtered() and get_page() so their results always agree.
     */
    private function apply_filters($emp_id, $search, $status)
    {
        $this->db->where('l.lead_emp_id', $emp_id);

        if ($search !== '') {
            $this->db->group_start()
                ->like('l.own_name', $search)->or_like('l.own_phone', $search)
                ->or_like('l.own_phone2', $search)->or_like('l.own_email', $search)
                ->or_like('l.lead_pro_name', $search)->or_like('l.lead_id', $search)
                ->group_end();
        }

        if (!in_array($status, $this->allowed_statuses, true)) {
            $status = '';
        }

        switch ($status) {
            case 'open':
                $this->db->where('l.lead_closed', '0')->where('l.lead_sale_done', '0')
                    ->where('l.lead_convert_customer', '0');
                break;
            case 'sale':
                $this->db->where('l.lead_closed', '0')->group_start()
                    ->where('l.lead_sale_done', '1')->or_where('l.lead_convert_customer', '1')
                    ->group_end();
                break;
            case 'closed':
                $this->db->where('l.lead_closed', '1');
                break;
            case 'demo_req':
                $this->db->where('l.lead_send_assign', '1')->where('l.lead_demo_done', '0');
                break;
        }
    }
}
