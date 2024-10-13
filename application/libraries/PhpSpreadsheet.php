<?php

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

require_once APPPATH . 'third_party/autoload.php';

/**
 * Class PhpSpreadsheet
 */
class PhpSpreadsheet
{

	public $spreadsheet;
	public $sheet;
	public $writer;

	public function __construct()
	{
		$this->spreadsheet = new Spreadsheet();
		$this->spreadsheet->addSheet(new Worksheet($this->spreadsheet, 'Planilha 1'), 1);
		$this->spreadsheet->removeSheetByIndex(0);
		$this->sheet = $this->spreadsheet->getActiveSheet();
		$this->writer = new Xlsx($this->spreadsheet);
	}

}
