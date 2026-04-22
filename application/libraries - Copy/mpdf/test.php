<?php


$stylesheet = '<style>p, td { font-family: freeserif; }</style>' ; // file_get_contents('css/style.css');
$authname = 'प्रतिक';
$feeDetails = 'प्रमाणपत्र';
$feeDetails2 = 'सोडल्याचे ';
$html = '<table class="table">
    <tr>
        <td><label> अथॉरिटी का नाम: <span>*</span></label></td>
        <td>' . $authname . '</td>
    </tr>
    <tr>
        <td><label> आवेदक का नाम  <span>*</span></label></td>
        <td>' . $feeDetails. '</td>
    </tr>
    <tr>
        <td><label> भूखण्ड संख्या : <span>*</span></label></td>
        <td>' . $feeDetails2 . '</td>
    </tr>
    </table>';

require_once __DIR__ . '/vendor/autoload.php';

$mpdf = new \Mpdf\Mpdf(['utf-8', 'A4-C']);
//$mpdf = new mPDF('utf-8', 'A4-C');
$mpdf->WriteHTML($stylesheet, 1);
$mpdf->WriteHTML($html);

//call watermark content aand image
//$mpdf->SetWatermarkText('phpflow.COM');
//$mpdf->showWatermarkText = true;
//$mpdf->watermarkTextAlpha = 0.1;
$mpdf->Output("phpflow.pdf", 'F');

$mpdf->Output();

exit;

require_once __DIR__ . '/vendor/autoload.php';

$mpdf = new \Mpdf\Mpdf('utf-8', 'A4-C');
$mpdf->WriteHTML('<h1>Hello world!   प्रतिक</h1>');
$mpdf->Output();