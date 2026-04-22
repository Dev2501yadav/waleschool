<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

require_once dirname(__FILE__) . '/mpdf/vendor/autoload.php';// loading fpdf library
  
//class Pdf extends MPDF
// Ref: https://github.com/mpdf/mpdf.github.io/tree/master
class MPdf_instance extends \Mpdf\Mpdf
{
    function __construct()
    {
        parent::__construct();
    }
}
  
/* End of file Pdf.php */
/* Location: ./application/libraries/Pdf.php */
