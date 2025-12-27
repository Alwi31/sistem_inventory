<?php
defined('BASEPATH') or exit('No direct script access allowed');

require_once APPPATH . 'third_party/fpdf/fpdf.php';
require_once APPPATH . 'third_party/fpdf/html_table.php';

class Pdf_fpdf extends PDF
{
    public function __construct()
    {
        parent::__construct();
    }
}
