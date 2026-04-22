<?php
require_once(APPPATH . 'libraries/phpqrcode/qrlib.php');

class Qrcode {
    public function generate($params) {
        $data = $params['data'];
        $savePath = $params['savename'];
        $errorCorrectionLevel = isset($params['level']) ? $params['level'] : 'L';
        $matrixPointSize = isset($params['size']) ? $params['size'] : 4;

        QRcode::png($data, $savePath, $errorCorrectionLevel, $matrixPointSize);
    }
}
