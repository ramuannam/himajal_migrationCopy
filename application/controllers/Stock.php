<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require FCPATH.'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class stock extends CI_Controller {

	public function __construct()
	{
	    parent::__construct();
	    
	    $this->load->library('session');
	    if(! $this->session->userdata('emp_id'))
		  return redirect('Logins');
			date_default_timezone_set('Asia/Kolkata');
			$this->load->model('adminmodel');
			$this->load->library('numbertowords');
	}

	public function spreadsheet_download()
	{

			header ('Content-Type: application/');
			header ('Content-Disposition: attachment; filename= "helloworld.xlsx"');

			$spreadsheet = new Spreadsheet();

			$activeWorksheet = $spreadsheet->getActiveSheet();
			$activeWorksheet->setCellValue('A1', 'Hello World !');

			$writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xlsx');
			$writer->save("php://output");
	}

	public function index()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		$data['sp_count'] = $this->adminmodel->total_spares_count();
		$data['vendor_total'] = $this->adminmodel->total_vendors();
		$data['pro_count'] = $this->adminmodel->total_products();

		$data['spare_stock'] = $this->adminmodel->view_all_spares_balance();
		$data['product_stock'] = $this->adminmodel->total_product_stock_limit(6);

		$this->load->view('includes/sidebar-stock', $data);
		$this->load->view('stock/dashboard');
	}

	public function add_stock_spare()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		$data['unit'] = $this->adminmodel->view_unit();
		$data['spares'] = $this->adminmodel->view_all_spares();
		$data['factory'] = $this->adminmodel->view_factory();
		$data['vendor'] = $this->adminmodel->view_vendor();
		$this->load->library('form_validation');
		$this->form_validation->set_rules('unit' , 'Unit Name' , 'required');

		
		$vendor = $this->input->post('vendor');
		$date = $this->input->post('date');
		$lr = $this->input->post('lr');
		$invoice = $this->input->post('invoice');
		$transport = $this->input->post('transport');

		$firm = $this->input->post('firm');
		$spare= $this->input->post('spare');
		$quantity = $this->input->post('quantity');
		$unit = $this->input->post('unit');
		
		if($this->form_validation->run() == TRUE)
		{
			if($this->adminmodel->add_opening_spare_stock($vendor, $date, $lr, $invoice, $transport, $emp_id, $firm, $spare, $quantity, $unit))
			{
				
				$this->session->set_flashdata('message' , 'Stock added successfully');
					if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
					}
			}
			else
			{
				$this->session->set_flashdata('error' , 'Stock not entered');
					if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
					}
			}
		}

		$data['message_count'] = $this->adminmodel->count_received_message($emp_id);
		$data['no_reply_day'] = $this->adminmodel->no_reply_day($emp_id);
		

		$this->load->view('includes/sidebar-stock');
		$this->load->view('stock/add_stock_spare', $data);
	}


	public function view_added_stock()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		$this->load->view('includes/sidebar-stock', $data);
		$this->load->view('stock/view_added_stock');
	}

	public function view_added_stock_data($offset = 0, $limit = 20)
	{
		$session = $this->adminmodel->view_financial_year();
		$emp_id = $this->session->userdata('emp_id');

		$d =  $this->db->select('*')
						->from('stock_add')
						->join('vendor', 'vendor.vendor_id = stock_add.st_add_vendor_id', 'left')
						->join('spares', 'spares.spare_id = stock_add.st_add_item_id', 'left')
						->where('st_add_date >=', $session->fy_start_date)
						->where('st_add_date <=', $session->fy_end_date)
						->limit($limit, $offset)
						->order_by('st_add_id', 'DESC')
						->get();
		$data['stock_added'] = $d->result();

		$this->load->view('stock/data/view_added_stock_data', $data);
	}


	public function add_as_good_product($st_add_id)
	{
		$this->load->library('form_validation');
		$this->form_validation->set_rules('quantity' , 'Unit Name' , 'required');
		
		$quant = $this->input->post('quantity');
		$damage = $this->input->post('damage');

		$spare_id = $this->input->post('spare_id');
		$firm = $this->input->post('firm');
		$total = $this->input->post('total');

		$data = $this->adminmodel->view_added_stock_single($st_add_id);
		$st_add_good = /*$data->st_add_good +*/ $quant;
		//------- Checking if good and damage are greater then total invert
		$input = $st_add_good + $damage + $data->st_add_good + $data->st_add_damage;

		if ($input > $total) 
		{
			$this->session->set_flashdata('error' , 'Damage and Good cannot be greater then total invert');
			if(!empty($_SERVER['HTTP_REFERER'])){
			redirect($_SERVER['HTTP_REFERER']);
			}
		}
		else
		{
			if($this->form_validation->run() == TRUE)
			{
				if($this->adminmodel->add_as_good_product($st_add_id, $st_add_good, $spare_id, $firm, $damage))
				{
					$this->session->set_flashdata('message' , 'Stock added successfully');
					if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
					}
				}
				else
				{
					$this->session->set_flashdata('error' , 'Stock not entered');
					if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
					}
				}
			}
		}
	}

	public function return_damage_spare($st_add_id)
	{
		if ($this->adminmodel->return_damage_spare($st_add_id)) 
		{
			$this->session->set_flashdata('message' , 'Stock retuned successfully');
			if(!empty($_SERVER['HTTP_REFERER'])){
			redirect($_SERVER['HTTP_REFERER']);
			}
		}
	}

	public function reset_add_as_good_data($st_add_id)
	{
		if ($this->adminmodel->reset_add_as_good_data($st_add_id)) 
		{
			$this->session->set_flashdata('message' , 'Data reset successfully');
			if(!empty($_SERVER['HTTP_REFERER'])){
			redirect($_SERVER['HTTP_REFERER']);
			}
		}
	}

	public function view_remaining_stock_spares()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		$data['spare'] = $this->adminmodel->view_all_spares();
		

		
		$this->load->view('includes/sidebar-stock', $data);
		$this->load->view('stock/view_stock_balance');
	}

	public function view_remaining_stock_spares_data($offset = 0, $limit = 10)
	{
		$session = $this->adminmodel->view_financial_year();
		$emp_id = $this->session->userdata('emp_id');

		
		$d = $this->db->select('*')
					->from('spares')
					->limit($limit, $offset)
					->get();
		$data['spares'] = $d->result();

		$this->load->view('stock/data/view_remaining_stock_spares_data', $data);	
	}

	public function test()
	{

		/*$html = '';
		foreach ($dd as $spare ) {
			$html.=	'<tr>';

			$session = $this->adminmodel->view_financial_year();
            $check = $this->adminmodel->view_spare_stock_is_added($spare->spare_id, $session->fy_start_date, $session->fy_end_date);
            $stock_no = $this->adminmodel->total_spare_added_entry_numbers($spare->spare_id, $session->fy_start_date, $session->fy_end_date);
            $rnd = $this->adminmodel->total_spares_used_in_products_between_dates($spare->spare_id, $session->fy_start_date, $session->fy_end_date);
            $spare_barcodes = $this->adminmodel->stock_used_for_barcodes_between_dates($spare->spare_id, $session->fy_start_date, $session->fy_end_date);

            $stock = $this->adminmodel->total_spare_added($spare->spare_id, $session->fy_start_date, $session->fy_end_date);  

            

            $stock_opening = $this->adminmodel->total_spare_added_before($spare->spare_id, $session->fy_start_date, $session->fy_end_date); 
            $stock_used_before = $this->adminmodel->total_spares_used_in_products_between_dates_opening($spare->spare_id, $session->fy_start_date, $session->fy_end_date);
            $stock_used_for_barcodes = $this->adminmodel->stock_used_for_barcodes_date_opening($spare->spare_id, $session->fy_start_date, $session->fy_end_date);
            $openingStock = $stock_opening->st_add_good - ($stock_used_before->sii_quantity + $stock_used_for_barcodes->ssbi_quantity) ;

           

            $closingStock = $openingStock + $stock->st_add_good - $stock->st_add_damage - $rnd->sii_quantity - $spare_barcodes->ssbi_quantity;

            


            $html.= '<td> <p class="tx-dark mg-b-0"><a href="" class="tx-dark mg-b-0 tx-semibold">#'.$spare->spare_id.'</a> | '.$spare->spare_name.'</p>
                                          <span class="tx-12 mg-b-0 tx-gray-500">Spare Code:'. $spare->spare_code .''. $check.'</span></td>';
            

            $html.='<td>'.$openingStock.'</td>';

            if ($check > 0) 
            {
             	$html.= '<td>'.$stock->st_add_quantity.'</td>';
            } else {
            	$html.= '<td>NA</td>'; 
            }


            if ($check > 0) 
            {
             	$html.= '<td>'.$stock->st_add_good.'</td>';
            } else {
            	$html.= '<td>NA</td>'; 
            }

            if ($check > 0) 
            {	
             	$html.= '<td>'.$stock->st_add_damage.'</td>';
            } else {
            	$html.= '<td>NA</td>'; 
            }


            if ($check > 0) 
            {	
             	$html.= '<td>'.$stock->st_add_damage_return_quantity.'</td>';
            } else {
            	$html.= '<td>NA</td>'; 
            }

            $html.= '<td>'.$rnd->sii_quantity.'</td>';

            $html.= '<td>'.$spare_barcodes->ssbi_quantity.'</td>';

            $html.='<td>'.$closingStock.'</td>';  

            $html.='</tr>';                         
        }
        echo $html;*/
	}

	/*public function view_remaining_stock_spares_excel()
	{
		$session = $this->adminmodel->view_financial_year();
		$emp_id = $this->session->userdata('emp_id');

		$data = $this->db->select('*')
		    ->from('spares')
		    ->join('unit','unit.unit_id = spares.spare_unit','left')
		    ->get();

		$dd = $data->result();

		ob_end_clean();
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment; filename="product.xlsx"');
		header('Cache-Control: max-age=0');

		$spreadsheet = new Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();

		// Headers
		$headers = [
		    'A1'=>'Spare Detail',
		    'B1'=>'Opening Stock',
		    'C1'=>'Total Stock Invert',
		    'D1'=>'Good Stock Balance',
		    'E1'=>'Damaged In',
		    'F1'=>'Damaged Returned',
		    'G1'=>'Issued for Production',
		    'H1'=>'Barcode Produced',
		    'I1'=>'Closing Stock'
		];

		foreach ($headers as $cell => $text) {
		    $sheet->setCellValue($cell, $text);
		}

		$sn = 2;

		foreach ($dd as $spare) {

		    $check = $this->adminmodel->view_spare_stock_is_added($spare->spare_id,$session->fy_start_date,$session->fy_end_date);
		    $rnd = $this->adminmodel->total_spares_used_in_products_between_dates($spare->spare_id,$session->fy_start_date,$session->fy_end_date);
		    $spare_barcodes = $this->adminmodel->stock_used_for_barcodes_between_dates($spare->spare_id,$session->fy_start_date,$session->fy_end_date);
		    $stock = $this->adminmodel->total_spare_added($spare->spare_id,$session->fy_start_date,$session->fy_end_date);

		    $stock_opening = $this->adminmodel->total_spare_added_before($spare->spare_id,$session->fy_start_date,$session->fy_end_date);
		    $stock_used_before = $this->adminmodel->total_spares_used_in_products_between_dates_opening($spare->spare_id,$session->fy_start_date,$session->fy_end_date);
		    $stock_used_for_barcodes = $this->adminmodel->stock_used_for_barcodes_date_opening($spare->spare_id,$session->fy_start_date,$session->fy_end_date);

		    // Null safety
		    $stock_opening = $stock_opening ?? (object)['st_add_good'=>0];
		    $stock_used_before = $stock_used_before ?? (object)['sii_quantity'=>0];
		    $stock_used_for_barcodes = $stock_used_for_barcodes ?? (object)['ssbi_quantity'=>0];
		    $rnd = $rnd ?? (object)['sii_quantity'=>0];
		    $spare_barcodes = $spare_barcodes ?? (object)['ssbi_quantity'=>0];
		    $stock = $stock ?? (object)['st_add_quantity'=>0,'st_add_good'=>0,'st_add_damage'=>0,'st_add_damage_return_quantity'=>0];

		    $openingStock = $stock_opening->st_add_good - ($stock_used_before->sii_quantity + $stock_used_for_barcodes->ssbi_quantity);
		    $closingStock = $openingStock + $stock->st_add_good - $rnd->sii_quantity - $spare_barcodes->ssbi_quantity;

		    $sheet->setCellValue("A$sn",$spare->spare_name);
		    $sheet->setCellValue("B$sn",$openingStock);
		    $sheet->setCellValue("C$sn",$stock->st_add_quantity);
		    $sheet->setCellValue("D$sn",$stock->st_add_good);
		    $sheet->setCellValue("E$sn",$stock->st_add_damage);
		    $sheet->setCellValue("F$sn",$stock->st_add_damage_return_quantity);
		    $sheet->setCellValue("G$sn",$rnd->sii_quantity);
		    $sheet->setCellValue("H$sn",$spare_barcodes->ssbi_quantity);
		    $sheet->setCellValue("I$sn",$closingStock);

		    $sn++;
		}

		// Auto width
		foreach (range('A','I') as $col) {
		    $sheet->getColumnDimension($col)->setAutoSize(true);
		}

		$writer = new Xlsx($spreadsheet);
		$writer->save("php://output");
		exit;

	}*/


	public function view_remaining_stock_spares_excel()
{
    $session = $this->adminmodel->view_financial_year();
    $emp_id  = $this->session->userdata('emp_id');

    $data = $this->db->select('*')
        ->from('spares')
        ->join('unit', 'unit.unit_id = spares.spare_unit', 'left')
        ->get();

    $spares = $data->result();

    // Clear output buffer
    if (ob_get_length()) {
        ob_end_clean();
    }

    $filename = 'Remaining_Stock_Report_' . date('Ymd_His') . '.xlsx';

    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Cache-Control: max-age=0');

    $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
    $sheet       = $spreadsheet->getActiveSheet();

    $sheet->setTitle('Remaining Stock');

    // Headers
    $headers = [
        'A1' => 'Spare Detail',
        'B1' => 'Opening Stock',
        'C1' => 'Total Stock Inward',
        'D1' => 'Good Stock',
        'E1' => 'Damaged In',
        'F1' => 'Damaged Returned',
        'G1' => 'Issued For Production',
        'H1' => 'Barcode Produced',
        'I1' => 'Closing Stock'
    ];

    foreach ($headers as $cell => $text) {
        $sheet->setCellValue($cell, $text);
    }

    // Header Style
    $headerStyle = [
        'font' => [
            'bold'  => true,
            'color' => ['rgb' => 'FFFFFF'],
            'size'  => 11
        ],
        'fill' => [
            'fillType'   => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
            'startColor' => ['rgb' => '4472C4']
        ],
        'alignment' => [
            'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
            'vertical'   => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER
        ]
    ];

    $sheet->getStyle('A1:I1')->applyFromArray($headerStyle);

    $row = 2;

    foreach ($spares as $spare) {

        $rnd = $this->adminmodel->total_spares_used_in_products_between_dates(
            $spare->spare_id,
            $session->fy_start_date,
            $session->fy_end_date
        );

        $spare_barcodes = $this->adminmodel->stock_used_for_barcodes_between_dates(
            $spare->spare_id,
            $session->fy_start_date,
            $session->fy_end_date
        );

        $stock = $this->adminmodel->total_spare_added(
            $spare->spare_id,
            $session->fy_start_date,
            $session->fy_end_date
        );

        $stock_opening = $this->adminmodel->total_spare_added_before(
            $spare->spare_id,
            $session->fy_start_date,
            $session->fy_end_date
        );

        $stock_used_before = $this->adminmodel->total_spares_used_in_products_between_dates_opening(
            $spare->spare_id,
            $session->fy_start_date,
            $session->fy_end_date
        );

        $stock_used_for_barcodes = $this->adminmodel->stock_used_for_barcodes_date_opening(
            $spare->spare_id,
            $session->fy_start_date,
            $session->fy_end_date
        );

        // Null safety
        $stock_opening = $stock_opening ?? (object)[
            'st_add_good' => 0
        ];

        $stock_used_before = $stock_used_before ?? (object)[
            'sii_quantity' => 0
        ];

        $stock_used_for_barcodes = $stock_used_for_barcodes ?? (object)[
            'ssbi_quantity' => 0
        ];

        $rnd = $rnd ?? (object)[
            'sii_quantity' => 0
        ];

        $spare_barcodes = $spare_barcodes ?? (object)[
            'ssbi_quantity' => 0
        ];

        $stock = $stock ?? (object)[
            'st_add_quantity'               => 0,
            'st_add_good'                   => 0,
            'st_add_damage'                 => 0,
            'st_add_damage_return_quantity' => 0
        ];

        $openingStock = (
            $stock_opening->st_add_good -
            (
                $stock_used_before->sii_quantity +
                $stock_used_for_barcodes->ssbi_quantity
            )
        );

        $closingStock = (
            $openingStock +
            $stock->st_add_good -
            $rnd->sii_quantity -
            $spare_barcodes->ssbi_quantity
        );

        $spareDetail = !empty($spare->spare_code)
            ? $spare->spare_code . ' - ' . $spare->spare_name
            : $spare->spare_name;

        $sheet->setCellValue("A{$row}", $spareDetail);
        $sheet->setCellValue("B{$row}", $openingStock);
        $sheet->setCellValue("C{$row}", $stock->st_add_quantity);
        $sheet->setCellValue("D{$row}", $stock->st_add_good);
        $sheet->setCellValue("E{$row}", $stock->st_add_damage);
        $sheet->setCellValue("F{$row}", $stock->st_add_damage_return_quantity);
        $sheet->setCellValue("G{$row}", $rnd->sii_quantity);
        $sheet->setCellValue("H{$row}", $spare_barcodes->ssbi_quantity);
        $sheet->setCellValue("I{$row}", $closingStock);

        $row++;
    }

    // Total Row
    $sheet->setCellValue("A{$row}", "TOTAL");

    foreach (range('B', 'I') as $col) {
        $sheet->setCellValue(
            "{$col}{$row}",
            "=SUM({$col}2:{$col}" . ($row - 1) . ")"
        );
    }

    $sheet->getStyle("A{$row}:I{$row}")
        ->applyFromArray($headerStyle);

    // Borders
    $sheet->getStyle("A1:I{$row}")
        ->getBorders()
        ->getAllBorders()
        ->setBorderStyle(
            \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN
        );

    // Center numeric columns
    $sheet->getStyle("B2:I{$row}")
        ->getAlignment()
        ->setHorizontal(
            \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER
        );

    // Freeze Header
    $sheet->freezePane('A2');

    // Auto Size Columns
    foreach (range('A', 'I') as $column) {
        $sheet->getColumnDimension($column)->setAutoSize(true);
    }

    $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
    $writer->save('php://output');
    exit;
}
	public function search_spare_stock()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		$data['spare'] = $this->adminmodel->view_all_spares();
		$query = $this->input->post('query');

		$da = $this->db->select('*')
					->from('spares')
					->join('unit' , 'unit.unit_id = spares.spare_unit', 'left')
					->group_start()
						->like('spare_name' , $query)
					->group_end()
					->order_by('spare_id', 'desc')
					->get();
		 $dd = $da->result();

		$data['query'] = $dd;
		$this->load->view('includes/sidebar-stock', $data);
		$this->load->view('stock/search_stock_balance');
	}


	public function issue_stock()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		$data['firm'] = $this->adminmodel->view_factory_all();
		$data['employee'] = $this->adminmodel->view_production_team();
		$data['product'] = $this->adminmodel->view_all_products();

		
		$this->load->view('includes/sidebar-stock', $data);
		$this->load->view('stock/issue_stock');
	}

	public function issuing_stock()
	{
		$emp_id = $this->session->userdata('emp_id');
		$newdata['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$this->load->library('form_validation');
		$this->form_validation->set_rules('date' , 'Date' , 'required');
		$date = $this->input->post('date');
		$firm = $this->input->post('firm');
		$product = $this->input->post('product');
		$quantity = $this->input->post('quantity');
		$emp = $this->input->post('emp');
		$issuer = $this->session->userdata('emp_id');

		//-----------Checking -------------------------//
				$spare = $this->adminmodel->product_spares($product);
				foreach ($spare as $data) 
				{
					$spare_quan = $data->ps_quantity;
					$total_issue = $quantity * $spare_quan;

					if($this->adminmodel->check_stock_before_issue($total_issue, $data->spare_id))
					{
						
					}
					else
					{
						$amt = $this->adminmodel->check_stock_before_issue($total_issue, $data->spare_id);

						$this->session->set_flashdata('error', 'Spare stock not available');
						$this->session->set_userdata('quantity', $quantity);
						return redirect('stock/view_stock_less/'.$product);
					}
				}
		//------------Checking End --------------------//
		
		if($this->form_validation->run() == TRUE)
		{	
			$ins_id = $this->adminmodel->issue_stock($date, $firm, $product, $quantity, $emp, $issuer);
			if($ins_id)
			{
				$spare = $this->adminmodel->product_spares($product);
				foreach ($spare as $data) {
					$spare_quan = $data->ps_quantity;
					$total_issue = $quantity * $spare_quan;

					$this->adminmodel->update_spare_stock_issued($total_issue, $data->spare_id);
					$this->adminmodel->add_stock_isssue_item($data->spare_id, $total_issue, $ins_id, $date);
				}
				$newdata['iss_id'] = $ins_id;
				$newdata['spare'] = $this->adminmodel->product_spares($product);
				$newdata['quantity'] = $quantity;
				$newdata['date'] = $date;
				$newdata['product'] = $this->adminmodel->view_single_product($product);
		
				$this->session->set_flashdata('message' , 'Data Added Successfully');
				$this->load->view('includes/sidebar-stock', $newdata);
				$this->load->view('stock/print_issue_spare_list', $newdata);
			}
			else
			{
				$this->session->set_flashdata('error', 'Error in adding data');
				if(!empty($_SERVER['HTTP_REFERER'])){
				redirect($_SERVER['HTTP_REFERER']);
				}
			}
		}
	}

	public function view_stock_less($pro_id)
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		
		$data['category'] = $this->adminmodel->get_category();
		$data['pro_single'] = $this->adminmodel->view_single_product($pro_id);
		$data['pro_spares'] = $this->adminmodel->product_spares_balance($pro_id);
		$data['all_spares'] = $this->adminmodel->view_all_spares();
		$data['quantity'] = $this->session->userdata('quantity');
 		$this->load->view('includes/sidebar-stock', $data);
		$this->load->view('stock/view_product_less_stock');
	}


	public function view_issued_stock()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		$data['stock'] = $this->adminmodel->view_issued_stock();


		$this->load->view('includes/sidebar-stock', $data);
		$this->load->view('stock/view_issued_stock');
	}

	public function view_print_spare_sheet()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$product = $this->input->post('product');
		$quantity = $this->input->post('quantity');
		$date = $this->input->post('date');
		$data['iss_id'] = $this->input->post('iss_id');
		$data['spare'] = $this->adminmodel->product_spares($product);
		$data['quantity'] = $quantity;
		$data['date'] = $date;
		$data['product'] = $this->adminmodel->view_single_product($product);

		
		$this->load->view('includes/sidebar-stock', $data);
		$this->load->view('stock/print_issue_spare_list', $data);
	}


	public function add_product_stock()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$data['product'] = $this->adminmodel->view_all_products();

		$data['iss_id'] = $this->adminmodel->view_issued_stock_not_returned();
		
		
		$this->load->view('includes/sidebar-stock', $data);
		$this->load->view('stock/add_product_stock');
	}

	public function product_stock_balance()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		//$data['product'] = $this->adminmodel->view_all_products();

		$data['product'] = $this->adminmodel->total_product_stock();

		
		$this->load->view('includes/sidebar-stock', $data);
		$this->load->view('stock/view_product_stock_balance');
	}



	public function create_barcode()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		$data['products'] = $this->adminmodel->view_all_products();

		$this->load->view('includes/sidebar-stock', $data);
		$this->load->view('stock/create_barcode');
	}

	public function view_barcode_product()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		

		$data['barcode'] = $this->adminmodel->view_all_product_barcode();

		$this->load->library('ciqrcode'); //meload library barcode
		$this->load->helper('url'); //meload helper url untuk aktifkan base urlnya
        

		$this->load->view('includes/sidebar-stock', $data);
		$this->load->view('stock/view_barcode_product');
	}

	public function view_barcode_product_data($offset = 0, $limit = 10)
	{
		$session = $this->adminmodel->view_financial_year();
		$emp_id = $this->session->userdata('emp_id');
		$this->load->library('ciqrcode');
		$start = $this->input->post('start');
		$d = $this->db->select('*')
						 ->order_by('bar_id',"desc")
						 ->join('product' , 'product.pro_id = barcode.bar_pro_id' , 'left')
						 ->join('dealer', 'dealer.deal_id = barcode.bar_deal_id', 'left')
						 ->where('bar_used', '0')
						 ->from('barcode')
						->limit($limit, $offset)
						->order_by('bar_id', 'desc')
						->where('bar_datetime >=', $session->fy_start_date)
						->where('bar_datetime <=', $session->fy_end_date)
						->get();
		$data['barcode'] = $d->result();

		$this->load->view('stock/data/view_barcode_product_data', $data);
	}

	public function view_barcode_single_product_spares($bar_id)
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		$this->load->library('ciqrcode'); //meload library barcode
		$this->load->helper('url'); //meload helper url untuk aktifkan base urlnya

		$data['pro'] = $this->adminmodel->view_product_barcode_single($bar_id);
		$data['spare'] = $this->adminmodel->view_spare_detail_by_barcode($bar_id);
        
		/*$this->load->view('includes/inc-account', $data);*/

		$data['message_count'] = $this->adminmodel->count_received_message($emp_id);
		$data['no_reply_day'] = $this->adminmodel->no_reply_day($emp_id);
		$this->load->view('stock/view_barcode_single_product_spares', $data);
	}



	public function search_barcode()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		

		$data['barcode'] = '0';

		$this->load->library('ciqrcode'); //meload library barcode
		$this->load->helper('url'); //meload helper url untuk aktifkan base urlnya
        
		$this->load->view('includes/sidebar-stock', $data);
		$this->load->view('stock/search_barcode');
	}

	public function search_barcode_result()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		$query = $this->input->post('barcode');

		$data['barcode'] = $this->adminmodel->search_barcode_result($query);

		$this->load->library('ciqrcode'); //meload library barcode
		$this->load->helper('url'); //meload helper url untuk aktifkan base urlnya
       
		$this->load->view('includes/sidebar-stock', $data);
		$this->load->view('stock/search_barcode');
	}

	public function delete_barcode($bar_id)
	{
		if ($this->adminmodel->delete_barcode($bar_id)) 
		{
			$this->session->set_flashdata('message' , 'Data Deleted Successfully');
			redirect('stock/view_barcode_product');
		} else {
			$this->session->set_flashdata('error', 'Error in deleting data');
				if(!empty($_SERVER['HTTP_REFERER'])){
				redirect($_SERVER['HTTP_REFERER']);
				}
		}
		
	}

	public function activate_barcode($bar_id)
	{
		if ($this->adminmodel->activate_barcode($bar_id)) 
		{
			$this->session->set_flashdata('message' , 'Data activated Successfully');
				redirect('stock/view_barcode_single_product/'.$bar_id);
		} else {
			$this->session->set_flashdata('error', 'Error in activating data');
				redirect('stock/view_barcode_single_product/'.$bar_id);
		}
		
	}

	public function deactivate_barcode($bar_id)
	{
		if ($this->adminmodel->deactivate_barcode($bar_id)) 
		{
			$this->session->set_flashdata('message' , 'Data Deactivated Successfully');
				redirect('stock/view_barcode_single_product/'.$bar_id);
		} else {
			$this->session->set_flashdata('error', 'Error in deactivating data');
				if(!empty($_SERVER['HTTP_REFERER'])){
				redirect($_SERVER['HTTP_REFERER']);
				}
		}
		
	}

	public function view_barcode_single_product($bar_id)
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		$this->load->library('ciqrcode'); //meload library barcode
		$this->load->helper('url'); //meload helper url untuk aktifkan base urlnya

		$data['pro'] = $this->adminmodel->view_product_barcode_single($bar_id);
		$data['spare'] = $this->adminmodel->view_spare_detail_by_barcode($bar_id);
     

		$this->load->view('stock/view_barcode_single_product', $data);
	}


	public function view_barcode_single_product_clubed()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		$this->load->library('ciqrcode'); //meload library barcode
		$this->load->helper('url'); //meload helper url untuk aktifkan base urlnya

		$bar_id = $this->input->post('bar_id');
		
		foreach ($bar_id as $bar_id) {
		      $data1[] = $this->adminmodel->view_product_barcode_single($bar_id);
		   }
		$data['pro'] = $data1;
		
        
		
		$data['message_count'] = $this->adminmodel->count_received_message($emp_id);
		$data['no_reply_day'] = $this->adminmodel->no_reply_day($emp_id);
		$this->load->view('stock/view_barcode_single_product_clubed', $data);
	}

	public function create_barcode_spare()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		

		$data['spares'] = $this->adminmodel->view_all_spares();
		
		$this->load->view('includes/sidebar-stock', $data);
		$this->load->view('stock/create_barcode_spare');
	}

	public function view_barcode_spare()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		$this->load->library('ciqrcode');
		$data['notification'] = $this->adminmodel->view_emp_notification($emp_id);
		$data['not_count'] = $this->adminmodel->count_emp_notification($emp_id);
		$data['message_count'] = $this->adminmodel->count_received_message($emp_id);
		$data['no_reply_day'] = $this->adminmodel->no_reply_day($emp_id);




		//$data['spare_barcode'] = $this->adminmodel->view_spare_barcode_extra();
		$this->load->library("pagination");
		$config = array();
	      $config["base_url"] = base_url('stock/view_barcode_spare');
	      $config["total_rows"] = $this->adminmodel->view_spare_barcode_extra_count();
	      $config["per_page"] = 10;
	      $config['full_tag_open'] = '<div class="template-demo">
	                      <div class="btn-group" role="group" aria-label="Basic example">';
	      $config['full_tag_close'] = '</div>
	                  </div>';
	      $config['first_tag_open'] = '<button type="button" class="btn btn-pink">';
	      $config['first_tag_close'] = '</button>';
	      $config['last_tag_open'] = '<button type="button" class="btn btn-pink">';
	      $config['last_tag_close'] = '</button>';
	      $config['next_tag_open'] = '<button type="button" class="btn btn-pink">';
	      $config['next_tag_close'] = '</button>';
	      $config['prev_tag_open'] = '<button type="button" class="btn btn-pink">';
	      $config['prev_tag_close'] = '</button>';
	      $config['num_tag_open'] = '<button type="button" class="btn btn-pink">';
	      $config['num_tag_close'] = '</button>';
	      $config['cur_tag_open'] = '<button type="button" class="btn btn-pink">';
	      $config['cur_tag_close'] = '</button>';

	      $this->pagination->initialize($config);

	      $data['spare_barcode'] = $this->adminmodel->view_spare_barcode_extra_limit($config["per_page"], $this->uri->segment(3));
		
		
		$this->load->view('includes/sidebar-stock', $data);
		$this->load->view('stock/view_barcode_spare');
	}

	public function view_barcode_single_spare($bs_id)
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		$this->load->library('ciqrcode'); //meload library barcode
		$this->load->helper('url'); //meload helper url untuk aktifkan base urlnya

		$data['spare'] = $this->adminmodel->view_barcode_spare_single($bs_id);
        
		/*$this->load->view('includes/inc-account', $data);*/
		$data['message_count'] = $this->adminmodel->count_received_message($emp_id);
		$data['no_reply_day'] = $this->adminmodel->no_reply_day($emp_id);
		$this->load->view('stock/view_barcode_single_spare', $data);
	}


	public function view_barcode_single_spare_clubed()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		$this->load->library('ciqrcode'); //meload library barcode
		$this->load->helper('url'); //meload helper url untuk aktifkan base urlnya

		$bs_id = $this->input->post('bs_id');
		
		foreach ($bs_id as $bs_id) {
		      $data1[] = $this->adminmodel->view_barcode_spare_single($bs_id);
		   }
		$data['spare'] = $data1;
		
        
		
		$data['message_count'] = $this->adminmodel->count_received_message($emp_id);
		$data['no_reply_day'] = $this->adminmodel->no_reply_day($emp_id);
		$this->load->view('stock/view_barcode_single_spare_clubed', $data);
	}

	public function view_stock_low()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		$data['stock'] = $this->adminmodel->view_stock_low_on_count_data();

			
		$this->load->view('includes/sidebar-stock', $data);
		$this->load->view('stock/view_stock_low');
	}

	public function search_barcode_spare()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		

		$data['barcode'] = '0';

		$this->load->library('ciqrcode'); //meload library barcode
		$this->load->helper('url'); //meload helper url untuk aktifkan base urlnya
        
		$this->load->view('includes/sidebar-stock', $data);
		$this->load->view('stock/search_barcode_spare');
	}

	public function search_barcode_spare_result()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		
		$query = $this->input->post('barcode');

		$data['barcode'] = $this->adminmodel->search_barcode_spare_result($query);

		$this->load->library('ciqrcode'); //meload library barcode
		$this->load->helper('url'); //meload helper url untuk aktifkan base urlnya
       
		$this->load->view('includes/sidebar-stock', $data);
		$this->load->view('stock/search_barcode_spare');
	}


	public function add_vendor()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		$data['spares'] = $this->adminmodel->view_all_spares();
		$data['state'] = $this->adminmodel->all_states();
		$data['city'] = $this->adminmodel->all_city();
		$data['town'] = $this->adminmodel->all_town();

		
		$this->load->view('includes/sidebar-stock', $data);
		$this->load->view('stock/add_vendor', $data);
	}


	public function view_vendor()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		$data['vendor'] = $this->adminmodel->view_vendor();


		
		$this->load->view('includes/sidebar-stock', $data);
		$this->load->view('stock/view_vendor', $data);
	}

	public function edit_vendor($vendor_id)
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		$data['vendor'] = $this->adminmodel->view_single_vendor($vendor_id);
		$data['spare_present']= $this->adminmodel->view_single_vendor_supplies($vendor_id);
		

		$data['spares'] = $this->adminmodel->view_all_spares();

		
		$this->load->view('includes/sidebar-stock', $data);
		$this->load->view('stock/edit_vendor', $data);
	} 	

	public function delete_single_vendor_supply_item($vs_id)
	{
		if ($this->adminmodel->delete_single_vendor_supply_item($vs_id)) 
		{
			if(!empty($_SERVER['HTTP_REFERER'])){
					redirect($_SERVER['HTTP_REFERER']);
				}	
		}
	}

	public function history_barcode_product()
	{
		$barcode = $this->input->post('barcode');

		$data['barcode'] = '0';
		
		$this->load->library('ciqrcode'); //meload library barcode
		$this->load->helper('url'); //meload helper url untuk aktifkan base urlnya

		$this->load->view('includes/sidebar-stock', $data);
		$this->load->view('stock/history_product_barcode');
	}

	public function search_history_barcode_product()
	{
		$bar = $this->input->post('barcode');

		$data['barcode'] =  $this->adminmodel->search_barcode_exact($bar);
		$data['transport'] = $this->adminmodel->view_single_bill_item($bar);

		$trans = $this->adminmodel->view_single_bill_item($bar);
		
		if ($trans) {
			$trans_id = $trans->bi_bill_id;

			$d = $this->db->select('*')
							->from('transport')
							->join('emp', 'emp.emp_id = transport.t_source', 'left')
							->where('trans_id', $trans_id)
							->get();
			
			$data['source'] = $d->row();
		} else {
			
			$data['source'] = NULL;
		}

		$data['customer'] = $this->adminmodel->view_customers_by_barcode($bar);
		
		$this->load->library('ciqrcode'); //meload library barcode
		$this->load->helper('url'); //meload helper url untuk aktifkan base urlnya

		$this->load->view('includes/sidebar-stock', $data);
		$this->load->view('stock/history_product_barcode');
	}


	public function history_barcode_spare()
	{
		$barcode = $this->input->post('barcode');

		$data['barcode'] = '0';
		
		$this->load->library('ciqrcode'); //meload library barcode
		$this->load->helper('url'); //meload helper url untuk aktifkan base urlnya

		$this->load->view('includes/sidebar-stock', $data);
		$this->load->view('stock/history_spare_barcode');
	}

	public function search_history_barcode_spare()
	{
		$bar = $this->input->post('barcode');

		$data['barcode'] =  $this->adminmodel->search_barcode_exact_spare($bar);
		$data['transport'] = $this->adminmodel->view_single_bill_item_spare($bar);
		$data['customer'] = $this->adminmodel->view_customers_by_barcode_spare($bar);

		$trans = $this->adminmodel->view_single_bill_item_spare($bar);
		if ($trans) {
			$trans_id = $trans->bis_bill_id;

			$d = $this->db->select('*')
							->from('transport')
							->join('emp', 'emp.emp_id = transport.t_source', 'left')
							->where('trans_id', $trans_id)
							->get();
			
			$data['source'] = $d->row();
		} else {
			
			$data['source'] = NULL;
		}
		
		
		$this->load->library('ciqrcode'); //meload library barcode
		$this->load->helper('url'); //meload helper url untuk aktifkan base urlnya

		$this->load->view('includes/sidebar-stock', $data);
		$this->load->view('stock/history_spare_barcode');
	}

	public function update_transport_table()
	{
		$this->db->set('t_final', '1');
		$this->db->set('t_status', '1');
		$this->db->set('t_picklist', '1');
		$this->db->set('t_active_picklist', '1');
		$this->db->set('t_dc_print', '1');
		$this->db->set('t_pack_start', '1');
		$this->db->set('t_pack_end', '1');

		$this->db->update('transport');
	}

	public function update_sb_balance_firm()
	{
		$this->db->set('sb_firm', '1');
		$this->db->update('stock_balance');
	}


	public function view_product_production()
	{
		$data['mon'] = date('m'); // n returns the month without leading zeros (1-12)
		$data['yr'] = date('Y'); // Y returns the year in 4-digit format (e.g., 2023)
		$data['product'] =  $this->adminmodel->view_all_products();
		

		$this->load->view('includes/sidebar-stock', $data);
		$this->load->view('stock/view_product_production');
	}

	public function view_product_production_month_year()
	{
		$data['mon'] = $this->input->post('month');
		$data['yr'] = $this->input->post('year');
		$data['product'] =  $this->adminmodel->view_all_products();
		

		$this->load->view('includes/sidebar-stock', $data);
		$this->load->view('stock/view_product_production');
	}


	public function add_new_customer()
	{	
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		
		$data['service_provider'] = $this->adminmodel->view_all_service_pro_active();
		$data['distri'] = $this->adminmodel->view_dealer_all_active();
		
		$data['get_barcodes'] = $this->adminmodel->view_all_barcodes();
		
		$data['state'] = $this->adminmodel->all_states();
		$data['city'] = $this->adminmodel->all_city();
		$data['town'] = $this->adminmodel->all_town();
		$data['zone'] = $this->adminmodel->all_zones();

		$data['source'] = $this->adminmodel->view_lead_source();
		$data['products'] = $this->adminmodel->view_all_products();

 		$this->load->view('includes/sidebar-stock', $data);
		$this->load->view('account/add_lead');
	}


	public function view_my_customer()
	{	
		$emp_id = $this->session->userdata('emp_id');
		$date = date("Y-m-d");
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		$data['leads'] = $this->adminmodel->view_leads($emp_id);

		$this->load->view('includes/sidebar-stock', $data);
		$this->load->view('account/view_my_leads', $data);
	}

	public function view_unbilled_barcodes_of_product($pro_id)
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		//$data['product'] = $this->adminmodel->view_all_products();

		$data['product'] = $this->adminmodel->view_unbilled_barcodes_of_product($pro_id);

		
		$this->load->view('includes/sidebar-stock', $data);
		$this->load->view('stock/view_unbilled_barcodes_of_product');
	}


	public function barcode_produced_after_august()
	{
			$pro_id = $this->input->post('pro_id');
			$barcode = $this->db->select('*')
							->from('barcode')
							->join('product', 'product.pro_id = barcode.bar_pro_id', 'left')
							->where('bar_pro_id', $pro_id)
							->where('bar_datetime >=', '2023-08-01 00:00:00')
							->get();
			$data['barcode'] = $barcode->result();
			$data['pro'] = $this->adminmodel->view_all_products();
			/*echo "<pre>";
			print_r($data['barcode']);
			exit;*/
			$this->load->view('includes/sidebar-stock', $data);
			$this->load->view('stock/barcode_produced_after_august');
		
		
	}

	public function view_spare_barcodes_unbilled($spare_id)
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);
		//$data['product'] = $this->adminmodel->view_all_products();

		$data['spare'] = $this->adminmodel->view_unbilled_barcodes_of_spare($spare_id);

		
		$this->load->view('includes/sidebar-stock', $data);
		$this->load->view('stock/view_unbilled_barcodes_of_spare');
	}


	public function view_stock_vendor_wise()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		$vendor_id = $this->input->post('vendor');
		$sdate = $this->input->post('sdate');
		$edate = $this->input->post('edate');

		$data['vendor'] = $this->adminmodel->view_vendor();

		if ($vendor_id) {
			$data['ven_stock'] = $this->adminmodel->view_added_stock_by_vendor_dates($vendor_id, $sdate, $edate);
		} else {
			$data['ven_stock'] = array();
		}

		$this->load->view('includes/sidebar-stock', $data);
		$this->load->view('stock/view_stock_vendor_vise');
	}


	public function view_stock_spare_wise()
	{
		$emp_id = $this->session->userdata('emp_id');
		$data['emp'] = $this->adminmodel->view_single_emp($emp_id);

		$spare = $this->input->post('spare');
		$sdate = $this->input->post('sdate');
		$edate = $this->input->post('edate');

		$data['spare'] = $this->adminmodel->view_spares_all();

		if ($spare) {
			$data['spare_stock'] = $this->adminmodel->view_added_stock_by_spare_dates($spare, $sdate, $edate);
		} else {
			$data['spare_stock'] = array();
		}

		$this->load->view('includes/sidebar-stock', $data);
		$this->load->view('stock/view_stock_spare_wise');
	}



}