<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require FCPATH.'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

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

    public function upload_excel()
    {
        $upload_file = $_FILES['file']['name'];
        $extension = pathinfo($upload_file, PATHINFO_EXTENSION);

        if ($extension == 'csv') {
            $reader = new \PhpOffice\PhpSpreadsheet\Reader\Csv();
        } elseif ($extension == 'xls') {
            $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xls();
        } else {
            $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
        }

        $spreadsheet = $reader->load($_FILES['file']['tmp_name']);
        $rows = $spreadsheet->getActiveSheet()->toArray();

        $insertData = [];
        $duplicates = 0;

        foreach ($rows as $key => $row) {

            if ($key === 0) continue;

            $email = trim($row[13]);
            $phone = trim($row[15]);
            $date = date('Y-m-d', strtotime($row[2]));

            if (!$email || !$phone) continue;

            $exists = $this->db
                ->group_start()
                    ->where('own_email', $email)
                    ->or_where('own_phone', $phone)
                ->group_end()
                ->get('leads')
                ->num_rows();

            if ($exists > 0) {
                $duplicates++;
                continue;
            }

            $insertData[] = [
                'own_name'        => trim($row[14]),
                'own_email'       => $email,
                'own_phone'       => $phone,
                'lead_using_ro'   => trim($row[12]),
                'lead_date'       => $date,
                'lead_datetime'   => $date,
                'lead_adname'     => trim($row[3]),
                'lead_source'     => trim($row[3]),
                'lead_excel'      => '1'
            ];
        }

        $this->db->trans_start();

        if (!empty($insertData)) {
            $this->db->insert_batch('leads', $insertData);
        }

        $this->db->trans_complete();

        echo json_encode([
            'status'     => true,
            'inserted'   => count($insertData),
            'duplicates' => $duplicates
        ]);
    }


    public function upload_excel_ivr()
    {
        $upload_file = $_FILES['file']['name'];
        $extension = pathinfo($upload_file, PATHINFO_EXTENSION);

        if ($extension == 'csv') {
            $reader = new \PhpOffice\PhpSpreadsheet\Reader\Csv();
        } elseif ($extension == 'xls') {
            $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xls();
        } else {
            $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
        }

        $spreadsheet = $reader->load($_FILES['file']['tmp_name']);
        $rows = $spreadsheet->getActiveSheet()->toArray();

        $insertData = [];
        $duplicates = 0;

        foreach ($rows as $key => $row) {

            if ($key === 0) continue;

            $phone = trim($row[7]);

            $exists = $this->db
                ->group_start()
                    ->or_where('own_phone', $phone)
                ->group_end()
                ->get('leads')
                ->num_rows();

            if ($exists > 0) {
                $duplicates++;
                continue;
            }

            $insertData[] = [
                'own_phone'       => $phone,
                'lead_date'       => trim($row[4]),
                'lead_datetime'   => trim($row[4]),
                'lead_source'     => trim($row[2]),
                'lead_excel'      => '1'
            ];
        }

        $this->db->trans_start();

        if (!empty($insertData)) {
            $this->db->insert_batch('leads', $insertData);
        }

        $this->db->trans_complete();

        echo json_encode([
            'status'     => true,
            'inserted'   => count($insertData),
            'duplicates' => $duplicates
        ]);
    }
}
