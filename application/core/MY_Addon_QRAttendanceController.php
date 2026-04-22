<?php
if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class MY_Addon_QRAttendanceController extends Admin_Controller
{

    public function __construct()
    {

        parent::__construct();
        $this->load->config('qrattendance-config');
        $this->load->model("qrattendance/qrsetting_model");
        $this->load->model("attendencetype_model");
    
      

   return true;
    }

}
