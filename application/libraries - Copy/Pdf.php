<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
  
//require_once dirname(__FILE__) . '/tcpdf/tcpdf.php';// loading tcpdf library
require_once dirname(__FILE__) . '/fpdf/fpdf.php';// loading fpdf library
  
//class Pdf extends TCPDF
class Pdf extends FPDF
{
 function __construct()
 {
 parent::__construct();
 }
}
  
/* End of file Pdf.php */
/* Location: ./application/libraries/Pdf.php */
