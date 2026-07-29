<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Configuration wrapper for the reusable AJAX/DataTables leads browser below.
$cfg = [
    'title' => 'View Leads',
    'subtitle' => 'Search, review and manage your assigned leads.',
    'ajax' => 'cre/leads_data',
    'export' => 'cre/leads_export',
    'mode' => 'all',
    'family' => 'lead',
    'datecol' => 'Last Follow Up',
    'select' => null,
];

$this->load->view('cre/_leads_browser', [
    'cfg' => $cfg,
    'mode' => $mode,
    'counts' => $counts,
    'reason' => $reason,
]);



//this is a replacement for view_leads_old.php, which is now deprecated. The new view is _leads_browser.php, which is more flexible and can be used for different modes (all, open, closed, etc.) and different families (lead, customer, etc.).
//originally view_leads_old is view_leads.php, so i replaced it here for consistency. The new view is _leads_browser.php, which is more flexible and can be used for different modes (all, open, closed, etc.) and different families (lead, customer, etc.).
