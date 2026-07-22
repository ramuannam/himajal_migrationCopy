<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require FCPATH.'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

class Import extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->library('upload');
    }

    public function index()
    {
        $this->load->view('assign/excel_upload');
    }

    /**
     * Reads the header row and returns a [lowercased_header => column_index] map.
     * Lets the importer find columns by NAME instead of fixed position,
     * so it survives column reordering / extra columns in the source file.
     */
    private function _header_map($headerRow)
    {
        $map = [];
        foreach ($headerRow as $idx => $label) {
            $key = strtolower(trim((string) $label));
            $key = preg_replace('/[^a-z0-9]+/', '_', $key);
            $key = trim($key, '_');
            if ($key !== '') {
                $map[$key] = $idx;
            }
        }
        return $map;
    }

    /**
     * Looks up a value from a row using a list of acceptable header aliases.
     * Returns '' if none of the aliases exist in the header map.
     */
    private function _col($row, $map, array $aliases)
    {
        foreach ($aliases as $alias) {
            if (isset($map[$alias]) && isset($row[$map[$alias]])) {
                $val = trim((string) $row[$map[$alias]]);
                if ($val !== '') return $val;
            }
        }
        return '';
    }

    /**
     * Robust date parser — handles:
     *   - Excel serial date numbers (e.g. 45828)
     *   - DD-MM-YYYY / DD/MM/YYYY
     *   - MM-DD-YYYY / MM/DD/YYYY (only if day > 12 makes DMY impossible)
     *   - YYYY-MM-DD / YYYY/MM/DD
     *   - Common text formats like "19 Jun 2025", "Jun 19, 2025"
     * Returns 'Y-m-d' format string, or today's date if parsing fails.
     */
    private function _parse_date($value)
    {
        $value = trim((string) $value);
        if ($value === '') return date('Y-m-d');

        // Excel serial date number (pure numeric, typically 5 digits)
        if (is_numeric($value) && $value > 1000 && $value < 100000) {
            try {
                $dt = ExcelDate::excelToDateTimeObject((float) $value);
                return $dt->format('Y-m-d');
            } catch (\Throwable $e) {
                // fall through to text parsing
            }
        }

        // YYYY-MM-DD or YYYY/MM/DD (already correct / ISO format)
        if (preg_match('/^(\d{4})[-\/](\d{1,2})[-\/](\d{1,2})/', $value, $m)) {
            $y = $m[1]; $mo = str_pad($m[2], 2, '0', STR_PAD_LEFT); $d = str_pad($m[3], 2, '0', STR_PAD_LEFT);
            if (checkdate((int)$mo, (int)$d, (int)$y)) return "$y-$mo-$d";
        }

        // DD-MM-YYYY or DD/MM/YYYY  (most common in Indian exports)
        if (preg_match('/^(\d{1,2})[-\/](\d{1,2})[-\/](\d{4})/', $value, $m)) {
            $d = (int) $m[1]; $mo = (int) $m[2]; $y = (int) $m[3];
            // If first number > 12, it MUST be the day (DMY) — confirms format
            if ($d > 12 && $mo <= 12 && checkdate($mo, $d, $y)) {
                return sprintf('%04d-%02d-%02d', $y, $mo, $d);
            }
            // If second number > 12, the format was actually MM-DD-YYYY
            if ($mo > 12 && $d <= 12 && checkdate($d, $mo, $y)) {
                return sprintf('%04d-%02d-%02d', $y, $d, $mo);
            }
            // Ambiguous (both <= 12) — default to DD-MM-YYYY since most leads are India-sourced
            if (checkdate($mo, $d, $y)) {
                return sprintf('%04d-%02d-%02d', $y, $mo, $d);
            }
        }

        // Last resort — let PHP's strtotime try (handles "19 Jun 2025", "June 19 2025", etc.)
        $ts = strtotime($value);
        if ($ts !== false) {
            return date('Y-m-d', $ts);
        }

        // Could not parse — fall back to today rather than inserting garbage
        return date('Y-m-d');
    }

    /**
     * Lead upload from Meta / Website / general Excel exports.
     *
     * REQUIRED CSV/XLSX HEADER ROW (column order does NOT matter, names do —
     * matching is case-insensitive and ignores spaces/underscores):
     *
     *   name            (aliases: name, full_name, customer_name)
     *   phone           (aliases: phone, mobile, phone_number, contact_number)
     *   email           (aliases: email, email_address)
     *   date            (aliases: date, lead_date, created_date, created_time)
     *   campaign        (aliases: campaign, campaign_name, ad_name, source)
     *   using_ro        (aliases: using_ro, ro_status)  — optional
     *
     * Only NAME + DATE + CAMPAIGN + EMAIL + PHONE are used for matching/insert.
     * At least PHONE is required for each row to be imported.
     */
    public function upload_excel()
    {
        $upload_file = $_FILES['file']['name'];
        $extension = strtolower(pathinfo($upload_file, PATHINFO_EXTENSION));

        if ($extension == 'csv') {
            $reader = new \PhpOffice\PhpSpreadsheet\Reader\Csv();
        } elseif ($extension == 'xls') {
            $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xls();
        } else {
            $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
        }

        $spreadsheet = $reader->load($_FILES['file']['tmp_name']);
        $rows = $spreadsheet->getActiveSheet()->toArray();

        if (empty($rows)) {
            echo json_encode(['status' => false, 'msg' => 'File is empty.']);
            return;
        }

        $headerMap = $this->_header_map($rows[0]);

        $insertData = [];
        $duplicates = 0;
        $skipped_no_phone = 0;

        foreach ($rows as $key => $row) {
            if ($key === 0) continue; // skip header row
            if (count(array_filter($row, function($v) { return trim((string)$v) !== ''; })) === 0) continue; // skip blank rows

            $name     = $this->_col($row, $headerMap, ['name', 'full_name', 'customer_name', 'own_name']);
            $phone    = $this->_col($row, $headerMap, ['phone', 'mobile', 'phone_number', 'contact_number', 'mobile_number']);
            $email    = $this->_col($row, $headerMap, ['email', 'email_address']);
            $dateRaw  = $this->_col($row, $headerMap, ['date', 'lead_date', 'created_date', 'created_time', 'datetime']);
            $campaign = $this->_col($row, $headerMap, ['campaign', 'campaign_name', 'ad_name', 'adname', 'source']);
            $usingRo  = $this->_col($row, $headerMap, ['using_ro', 'ro_status', 'currently_using_ro']);

            // Clean phone: keep digits only, take last 10
            $phone = preg_replace('/\D/', '', $phone);
            if (strlen($phone) > 10) $phone = substr($phone, -10);

            if (!$phone) {
                $skipped_no_phone++;
                continue;
            }

            $exists = $this->db
                ->group_start()
                    ->where('own_phone', $phone)
                    ->or_where(($email ? "own_email = '" . $this->db->escape_str($email) . "'" : '1=0'), null, false)
                ->group_end()
                ->get('leads')
                ->num_rows();

            if ($exists > 0) {
                $duplicates++;
                continue;
            }

            $leadDate = $this->_parse_date($dateRaw);

            $insertData[] = [
                'own_name'        => $name,
                'own_email'       => $email,
                'own_phone'       => $phone,
                'lead_using_ro'   => $usingRo,
                'lead_date'       => $leadDate,
                'lead_datetime'   => $leadDate,
                'lead_adname'     => $campaign,
                'lead_source'     => $campaign,
                'lead_excel'      => '1'
            ];
        }

        $this->db->trans_start();
        if (!empty($insertData)) {
            $this->db->insert_batch('leads', $insertData);
        }
        $this->db->trans_complete();

        echo json_encode([
            'status'           => true,
            'inserted'         => count($insertData),
            'duplicates'       => $duplicates,
            'skipped_no_phone' => $skipped_no_phone,
            'total_rows'       => count($rows) - 1,
        ]);
    }


    /**
     * Lead upload from IVR call logs.
     *
     * REQUIRED CSV/XLSX HEADER ROW (column order does NOT matter):
     *
     *   phone     (aliases: phone, mobile, caller_number, phone_number)
     *   date      (aliases: date, call_date, lead_date, created_time)
     *   source    (aliases: source, campaign, ivr_source)   — optional, defaults to "IVR"
     */
    public function upload_excel_ivr()
    {
        $upload_file = $_FILES['file']['name'];
        $extension = strtolower(pathinfo($upload_file, PATHINFO_EXTENSION));

        if ($extension == 'csv') {
            $reader = new \PhpOffice\PhpSpreadsheet\Reader\Csv();
        } elseif ($extension == 'xls') {
            $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xls();
        } else {
            $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
        }

        $spreadsheet = $reader->load($_FILES['file']['tmp_name']);
        $rows = $spreadsheet->getActiveSheet()->toArray();

        if (empty($rows)) {
            echo json_encode(['status' => false, 'msg' => 'File is empty.']);
            return;
        }

        $headerMap = $this->_header_map($rows[0]);

        $insertData = [];
        $duplicates = 0;
        $skipped_no_phone = 0;

        foreach ($rows as $key => $row) {
            if ($key === 0) continue;
            if (count(array_filter($row, fn($v) => trim((string)$v) !== '')) === 0) continue;

            $phone   = $this->_col($row, $headerMap, ['phone', 'mobile', 'caller_number', 'phone_number', 'mobile_number']);
            $dateRaw = $this->_col($row, $headerMap, ['date', 'call_date', 'lead_date', 'created_time', 'datetime']);
            $source  = $this->_col($row, $headerMap, ['source', 'campaign', 'ivr_source']) ?: 'IVR';

            $phone = preg_replace('/\D/', '', $phone);
            if (strlen($phone) > 10) $phone = substr($phone, -10);

            if (!$phone) {
                $skipped_no_phone++;
                continue;
            }

            $exists = $this->db
                ->where('own_phone', $phone)
                ->get('leads')
                ->num_rows();

            if ($exists > 0) {
                $duplicates++;
                continue;
            }

            $leadDate = $this->_parse_date($dateRaw);

            $insertData[] = [
                'own_phone'       => $phone,
                'lead_date'       => $leadDate,
                'lead_datetime'   => $leadDate,
                'lead_source'     => $source,
                'lead_excel'      => '1'
            ];
        }

        $this->db->trans_start();
        if (!empty($insertData)) {
            $this->db->insert_batch('leads', $insertData);
        }
        $this->db->trans_complete();

        echo json_encode([
            'status'           => true,
            'inserted'         => count($insertData),
            'duplicates'       => $duplicates,
            'skipped_no_phone' => $skipped_no_phone,
            'total_rows'       => count($rows) - 1,
        ]);
    }
}
