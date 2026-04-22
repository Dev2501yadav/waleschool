<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Studentfeemaster_model extends MY_Model
{

    protected $balance_group;
    protected $balance_type;

    public function __construct()
    {
        parent::__construct();
        $this->load->config('ci-blog');
        $this->balance_group   = $this->config->item('ci_balance_group');
        $this->balance_type    = $this->config->item('ci_balance_type');
        $this->current_session = $this->setting_model->getCurrentSession();
    }

    public function searchAssignFeeByClassSection($class_id = null, $section_id = null, $fee_session_group_id = null, $category = null, $gender = null, $rte = null)
    {
        $sql = "SELECT IFNULL(`student_fees_master`.`id`, '0') as `student_fees_master_id`,`classes`.`id` AS `class_id`,"
            . " `student_session`.`id` as `student_session_id`, `students`.`id`, "
            . "`classes`.`class`, `sections`.`id` AS `section_id`, `sections`.`section`, "
            . "`students`.`id`, `students`.`admission_no`, `students`.`roll_no`,"
            . " `students`.`admission_date`, `students`.`firstname`, `students`.`middlename`,`students`.`lastname`,"
            . " `students`.`image`, `students`.`mobileno`, `students`.`email`, `students`.`state`,"
            . " `students`.`city`, `students`.`pincode`, `students`.`religion`, `students`.`dob`, "
            . "`students`.`current_address`, `students`.`permanent_address`,"
            . " IFNULL(students.category_id, 0) as `category_id`,"
            . " IFNULL(categories.category, '') as `category`,"
            . " `students`.`adhar_no`, `students`.`samagra_id`,"
            . " `students`.`bank_account_no`, `students`.`bank_name`, `students`.`ifsc_code`,"
            . " `students`.`guardian_name`, `students`.`guardian_relation`, `students`.`guardian_phone`,"
            . " `students`.`guardian_address`, `students`.`is_active`, `students`.`created_at`,"
            . " `students`.`updated_at`, `students`.`father_name`, `students`.`rte`,"
            . " `students`.`gender` FROM `students` JOIN `student_session` "
            . "ON `student_session`.`student_id` = `students`.`id` JOIN `classes` "
            . "ON `student_session`.`class_id` = `classes`.`id` JOIN `sections` "
            . "ON `sections`.`id` = `student_session`.`section_id` LEFT JOIN `categories` "
            . "ON `students`.`category_id` = `categories`.`id` LEFT JOIN student_fees_master on"
            . " student_fees_master.student_session_id=student_session.id"
            . "  AND student_fees_master.fee_session_group_id=" . $this->db->escape($fee_session_group_id)
            . "WHERE `student_session`.`session_id` =  " . $this->current_session
            . " and `students`.`is_active` =  'yes'";

        if ($class_id != null) {
            $sql .= " AND `student_session`.`class_id` = " . $this->db->escape($class_id);
        }
        if ($section_id != null) {
            $sql .= " AND `student_session`.`section_id` =" . $this->db->escape($section_id);
        }
        if ($category != null) {
            $sql .= " AND `students`.`category_id` =" . $this->db->escape($category);
        }
        if ($gender != null) {
            $sql .= " AND `students`.`gender` =" . $this->db->escape($gender);
        }
        if ($rte != null) {
            $sql .= " AND `students`.`rte` =" . $this->db->escape($rte);
        }
        $sql .= " ORDER BY `students`.`id`";

        $query = $this->db->query($sql);
        return $query->result_array();
    }
    
    

    public function add($data)
    {
        $this->db->where('student_session_id', $data['student_session_id']);
        $this->db->where('fee_session_group_id', $data['fee_session_group_id']);
        $q = $this->db->get('student_fees_master');

        if ($q->num_rows() > 0) {
            return $q->row()->id;
        } else {
            $this->db->insert('student_fees_master', $data);
            $id = $this->db->insert_id();
            $message   = INSERT_RECORD_CONSTANT . " On student fees master id " . $id;
            $action    = "Insert";
            $record_id = $id;            
        }
    }

    public function assign_bulk_fees($fee_session_group, $student_session_id, $delete_fee_session_group)
    {
        if (!empty($fee_session_group)) {
            $data_insert = array();
            foreach ($fee_session_group as $fee_session_key => $fee_session_value) {
                $array = array();
                $array['is_system'] = 0;
                $array['student_session_id'] = $student_session_id;
                $array['fee_session_group_id'] = $fee_session_value;
                $data_insert[] = $array;
            }
            $this->db->insert_batch('student_fees_master', $data_insert);
        }

        if (!empty($delete_fee_session_group)) {
            $this->db->where('student_session_id', $student_session_id);
            $this->db->where_in('fee_session_group_id', $delete_fee_session_group);
            $this->db->delete('student_fees_master');
        }
    }

    public function addPreviousBal($student_data, $due_date)
    {
        $this->db->trans_start();
        $this->db->trans_strict(false);
        $fee_group_exists = $this->feegroup_model->checkGroupExistsByName($this->balance_group);
        $fee_type_exists  = $this->feetype_model->checkFeetypeByName($this->balance_type);
        $fee_group_id     = 0;
        $fee_type_id      = 0;
        if (!$fee_group_exists) {
            $this->db->insert('fee_groups', array('name' => $this->balance_group, 'is_system' => 1));
            $fee_group_id = $this->db->insert_id();
        } else {
            $fee_group_id = $fee_group_exists->id;
        }

        if (!$fee_type_exists) {
            $this->db->insert('feetype', array('type' => $this->balance_type, 'code' => $this->balance_type, 'is_system' => 1));
            $fee_type_id = $this->db->insert_id();
        } else {
            $fee_type_id = $fee_type_exists->id;
        }
        $to_be_insert = array(
            'session_id'           => $this->current_session,
            'fee_groups_id'        => $fee_group_id,
            'feetype_id'           => $fee_type_id,
            'fee_session_group_id' => 0,
            'due_date'             => $due_date,
        );
        $parentid = $this->feesessiongroup_model->group_exists($to_be_insert['fee_groups_id']);

        $to_be_insert['fee_session_group_id'] = $parentid;

        $session_group_exists = $this->feesessiongroup_model->checkExists($to_be_insert);
        if (!$session_group_exists) {
            $this->db->insert('fee_groups_feetype', $to_be_insert);
        } else {
            $this->db->where('id', $session_group_exists);
            $this->db->update('fee_groups_feetype', $to_be_insert);
        }
        $student_list = array();
        if (isset($student_data) && !empty($student_data)) {

            $total_rec = count($student_data);
            for ($i = 0; $i < $total_rec; $i++) {
                $student_list[]                           = $student_data[$i]['student_session_id'];
                $student_data[$i]['id']                   = 0;
                $student_data[$i]['fee_session_group_id'] = $parentid;
            }
            $check_insert_feemaster = $this->selectInArray($parentid, $student_list);
            if (!empty($check_insert_feemaster)) {
                $insert_new_student = array();
                foreach ($student_data as $student_key => $student_value) {
                    $student_data[$student_key]['id'] = $this->findValueExists($check_insert_feemaster, $student_value['student_session_id']);
                    if ($student_data[$student_key]['id'] == 0) {
                        $insert_new_student[] = $student_data[$student_key];
                        unset($student_data[$student_key]);
                    }
                }

                if (!empty($insert_new_student)) {
                    $this->db->insert_batch('student_fees_master', $insert_new_student);
                }
                $this->db->update_batch('student_fees_master', $student_data, 'id');
            } else {
                $this->db->insert_batch('student_fees_master', $student_data);
            }
        }
        $this->db->trans_complete();
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return false;
        } else {
            $this->db->trans_commit();
            return true;
        }
    }

    public function findValueExists($array, $find)
    {
        $id = 0;
        foreach ($array as $x => $x_value) {
            if ($x_value->student_session_id == $find) {
                return $x_value->id;
            }
        }
        return $id;
    }

    public function selectInArray($fee_session_groups, $student_session_array)
    {
        $this->db->where('fee_session_group_id', $fee_session_groups);
        $this->db->where_in('student_session_id', $student_session_array);
        $q      = $this->db->get('student_fees_master');
        $result = $q->result();
        return $result;
    }

    public function delete($fee_session_groups, $array)
    {
        $this->db->where('fee_session_group_id', $fee_session_groups);
        $this->db->where_in('student_session_id', $array);
        $this->db->delete('student_fees_master');
    }

    public function getBalanceMasterRecord($group_name, $student_session_array)
    {
        $sql = "select * from student_fees_master where student_session_id in $student_session_array and fee_session_group_id=(SELECT id FROM `fee_session_groups` where fee_groups_id=(SELECT id FROM `fee_groups` WHERE name=" . "'" . $group_name . "'" . ") and session_id=$this->current_session)";

        $query  = $this->db->query($sql);
        $result = $query->result();
        return $result;
    }

    public function getStudentFeesByClassSectionStudent($class_id = NULL, $section_id = NULL, $student_id = NULL)
    {
        $where_condition = array();
        if ($class_id != NULL) {
            $where_condition[] = " and student_session.class_id=" . $class_id;
        }
        if ($section_id != NULL) {
            $where_condition[] = " and student_session.section_id=" . $section_id;
        }
        if ($student_id != NULL) {
            $where_condition[] = " and student_session.student_id=" . $student_id;
        }

        $where_condition_string = implode(" ", $where_condition);

        $sql = "SELECT student_fees_master.*,student_session.id as `student_session_id`,students.firstname,students.middlename,students.lastname,student_session.class_id,classes.class,sections.section,students.category_id,students.image,students.id as student_id,students.father_name,students.admission_no,students.mobileno,students.roll_no,students.rte, IFNULL(categories.category, '') as `category` FROM `student_fees_master` INNER JOIN student_session on student_session.id=student_fees_master.student_session_id INNER JOIN students on students.id=student_session.student_id INNER JOIN classes on classes.id =student_session.class_id left join  categories on students.category_id = categories.id INNER join sections on sections.id=student_session.section_id  WHERE student_session.session_id=" . $this->db->escape($this->current_session) . $where_condition_string;

        $query        = $this->db->query($sql);
        $result       = $query->result();
        $student_fees = array();
        if (!empty($result)) {

            foreach ($result as $result_key => $result_value) {
                $fee_session_group_id   = $result_value->fee_session_group_id;
                $student_fees_master_id = $result_value->id;
                $result_value->fees     = $this->getDueFeeByFeeSessionGroup($fee_session_group_id, $student_fees_master_id);

                if ($result_value->is_system != 0) {
                    $result_value->fees[0]->amount = $result_value->amount;
                }

                if (!array_key_exists($result_value->student_session_id, $student_fees)) {

                    $student_fees[$result_value->student_session_id] = array(
                        'student_session_id' => $result_value->student_session_id,
                        'firstname' => $result_value->firstname,
                        'student_id' => $result_value->student_id,
                        'middlename' => $result_value->middlename,
                        'lastname' => $result_value->lastname,
                        'class_id' => $result_value->class_id,
                        'class' => $result_value->class,
                        'section' => $result_value->section,
                        'father_name' => $result_value->father_name,
                        'admission_no' => $result_value->admission_no,
                        'mobileno' => $result_value->mobileno,
                        'roll_no' => $result_value->roll_no,
                        'category_id' => $result_value->category_id,
                        'category' => $result_value->category,
                        'rte' => $result_value->rte,
                        'image' => $result_value->image
                    ); //the magic

                    $student_fees[$result_value->student_session_id]['student_discount_fee'] = $this->feediscount_model->getStudentFeesDiscount($result_value->student_session_id);
                }

                $student_fees[$result_value->student_session_id]['fees'][] = $result_value->fees;
            }
        }

        return $student_fees;
    }

    // public function getStudentFees($student_session_id)
    // {
    //     $sql    = "SELECT `student_fees_master`.*,fee_groups.name FROM `student_fees_master` INNER JOIN fee_session_groups on student_fees_master.fee_session_group_id=fee_session_groups.id INNER JOIN fee_groups on fee_groups.id=fee_session_groups.fee_groups_id  WHERE `student_session_id` = " . $student_session_id . " ORDER BY `student_fees_master`.`id`";
    //     $query  = $this->db->query($sql);
    //     $result = $query->result();
    //     if (!empty($result)) {
    //         foreach ($result as $result_key => $result_value) {

    //             $fee_session_group_id   = $result_value->fee_session_group_id;
    //             $student_fees_master_id = $result_value->id;
    //             $result_value->fees     = $this->getDueFeeByFeeSessionGroup($fee_session_group_id, $student_fees_master_id);

    //             if ($result_value->is_system != 0) {
    //                 $result_value->fees[0]->amount = $result_value->amount;
    //             }
    //         }
    //     }

    //     return $result;
    // }
    
    
    public function getStudentFees($student_session_id)
    {
        $sql    = "SELECT `student_fees_master`.*,fee_groups.name FROM `student_fees_master` INNER JOIN fee_session_groups on student_fees_master.fee_session_group_id=fee_session_groups.id INNER JOIN fee_groups on fee_groups.id=fee_session_groups.fee_groups_id  WHERE `student_session_id` = " . $student_session_id . " ORDER BY `student_fees_master`.`id`";
        
        $query  = $this->db->query($sql);
        $result = $query->result();
        
        if (!empty($result)) {
            foreach ($result as $result_key => $result_value) {

                $fee_session_group_id   = $result_value->fee_session_group_id;
                
                
                $student_fees_master_id = $result_value->id;
                
                    $result_value->fees     = $this->getDueFeeByFeeSessionGroup($fee_session_group_id, $student_fees_master_id);
                
                
                $result_value->revert_fees     = $this->getStudentFeesReverted($student_session_id);
                

                if ($result_value->is_system != 0) {
                    $result_value->fees[0]->amount = $result_value->amount;
                }
            }
        }

        return $result;
    }
    
    
    // public function getStudentTermFees($student_session_id,$feetype_id)
    // {
        
    //     $this->db->select('student_fees_master.*, fee_groups.name')
    //      ->from('student_fees_master')
    //      ->join('fee_session_groups', 'student_fees_master.fee_session_group_id = fee_session_groups.id')
    //      ->join('fee_groups', 'fee_groups.id = fee_session_groups.fee_groups_id')
    //      ->where('student_fees_master.student_session_id', $student_session_id)
    //      ->order_by('student_fees_master.id', 'ASC');

    //     $result = $this->db->get()->result();

        
    //     if (!empty($result)) {
    //         foreach ($result as $result_key => $result_value) {

    //             $fee_session_group_id   = $result_value->fee_session_group_id;
                
                
    //             $student_fees_master_id = $result_value->id;
                
    //                 $result_value->fees     = $this->getDueFeeByFeeSessionGroupAndTerm($fee_session_group_id, $student_fees_master_id,$feetype_id);
                     
                
                
    //             $result_value->revert_fees     = $this->getStudentFeesReverted($student_session_id);
                

    //             if ($result_value->is_system != 0) {
    //                 // Check if fees array exists and has at least one element
    //                 if (!empty($result_value->fees) && isset($result_value->fees[0])) {
    //                     $result_value->fees[0]->amount = $result_value->amount;
    //                 } else {
    //                     // Handle the case where fees array is empty or null
    //                     // You might want to log this or create a new fee object
    //                     error_log("Warning: fees array is empty for student session: " . $student_session_id);
    //                 }
    //             }
    //         }
            
    //     }

    //     return $result;
    // }
public function getStudentTermFees($student_session_id, $feetype_id)
{

    $this->db->select('student_fees_master.*, fee_groups.name')
        ->from('student_fees_master')
        ->join('fee_session_groups', 'student_fees_master.fee_session_group_id = fee_session_groups.id')
        ->join('fee_groups', 'fee_groups.id = fee_session_groups.fee_groups_id')
        ->where('student_fees_master.student_session_id', $student_session_id)
        ->order_by('student_fees_master.id', 'ASC');

    $result = $this->db->get()->result();

    if (!empty($result)) {
        foreach ($result as $result_key => $result_value) {

            $fee_session_group_id   = $result_value->fee_session_group_id;
            $student_fees_master_id = $result_value->id;

            // Logic: Check if $feetype_id is an array (Multiple Select) or Single ID
            if (is_array($feetype_id)) {
                $merged_fees = array();
                foreach ($feetype_id as $f_id) {
                    $fee_data = $this->getDueFeeByFeeSessionGroupAndTerm($fee_session_group_id, $student_fees_master_id, $f_id);
                    if (!empty($fee_data)) {
                        $merged_fees = array_merge($merged_fees, $fee_data);
                    }
                }
                $result_value->fees = $merged_fees;
            } else {
                // Fallback for single selection
                $result_value->fees = $this->getDueFeeByFeeSessionGroupAndTerm($fee_session_group_id, $student_fees_master_id, $feetype_id);
            }

            $result_value->revert_fees     = $this->getStudentFeesReverted($student_session_id);

            if ($result_value->is_system != 0) {
                if (!empty($result_value->fees) && isset($result_value->fees[0])) {
                    $result_value->fees[0]->amount = $result_value->amount;
                }
            }
        }
    }

    return $result;
}
    public function getTransStudentFees($student_session_id)
    {
        $sql    = "SELECT `student_fees_master`.*,fee_groups.name FROM `student_fees_master` INNER JOIN fee_session_groups on student_fees_master.fee_session_group_id=fee_session_groups.id INNER JOIN fee_groups on fee_groups.id=fee_session_groups.fee_groups_id  WHERE `student_session_id` = " . $student_session_id . " ORDER BY `student_fees_master`.`id`";
        $query  = $this->db->query($sql);
        $result_value = $query->result();

        $class_id = "";
        if (isset($_POST['class_id']) && !empty($_POST['class_id'])) {
            $class_id = $_POST['class_id'];
        }
        $section_id = "";
        if (isset($_POST['section_id']) && !empty($_POST['section_id'])) {
            $section_id = $_POST['section_id'];
        }
        $module = $this->module_model->getPermissionByModulename('transport');
        if ($module['is_active']) {
            $this->db->select('`student_fees_deposite`.*,0 as previous_balance_amount,route_pickup_point.fees as amount,students.firstname,students.middlename,students.lastname,student_session.class_id,classes.class,sections.section,student_session.section_id,student_session.student_id,"Transport Fees" as fee_group,"Transport Fees" as name, "Transport Fees" as `fee_type`, "" as `fee_code`,0 as is_system,student_transport_fees.student_session_id,students.admission_no, `student_session`.`id` as `student_session_id`,0 as is_system, "" as fee_session_group_id')->from('student_transport_fees');

            $this->db->join('student_fees_deposite', 'student_transport_fees.id = `student_fees_deposite`.`student_transport_fee_id`', 'left');
            $this->db->join('transport_feemaster', '`student_transport_fees`.`transport_feemaster_id` = `transport_feemaster`.`id`');
            $this->db->join('student_session', 'student_session.id= `student_transport_fees`.`student_session_id`', 'INNER');
            $this->db->join('route_pickup_point', 'route_pickup_point.id = student_transport_fees.route_pickup_point_id');

            $this->db->join('classes', 'classes.id= student_session.class_id');
            $this->db->join('sections', 'sections.id= student_session.section_id');
            $this->db->join('students', 'students.id=student_session.student_id');
            $this->db->where('student_session.session_id', $this->current_session);
            $this->db->where('student_session.id', $student_session_id);
            $this->db->order_by('student_fees_deposite.id', 'desc');

            if ($class_id != null) {
                $this->db->where('student_session.class_id', $class_id);
            }

            if ($section_id != null) {
                $this->db->where('student_session.section_id', $section_id);
            }

            $query1        = $this->db->get();
            $result_value1 = $query1->result();
        } else {
            $result_value1 = array();
        }
        if (empty($result_value)) {
            $result_value2 = $result_value1;
        } elseif (empty($result_value1)) {
            $result_value2 = $result_value;
        } else {
            $result_value2 = array_merge($result_value, $result_value1);
        }

        if (!empty($result_value2)) {
            foreach ($result_value2 as $result_key => $result_value) {
                $result_value->fees = array();
                $fee_session_group_id   = $result_value->fee_session_group_id;
                $student_fees_master_id = $result_value->id;
                
                if (empty($fee_session_group_id)) {
                    // Handle transport or manual record
                    $filtered_detail = [];
                    if (!empty($result_value->amount_detail)) {
                        $decoded = json_decode($result_value->amount_detail, true);
                        foreach ($decoded as $key => $entry) {
                            if (!isset($entry['status']) || strtolower($entry['status']) !== 'cancelled') {
                                $filtered_detail[$key] = $entry;
                            }
                        }
                    }
                
                    if (!empty($filtered_detail)) {
                        $result_value->fees[0] = (object)[
                            'amount_detail' => json_encode($filtered_detail),
                            'amount' => $result_value->amount
                        ];
                    }
                } else {
                    // Regular fees
                    $fees_data = $this->getDueFeeByFeeSessionGroup($fee_session_group_id, $student_fees_master_id);
                
                    // Filter the amount_detail entries for cancelled status
                    foreach ($fees_data as $fee_key => $fee_entry) {
                        if (!empty($fee_entry->amount_detail)) {
                            $decoded = json_decode($fee_entry->amount_detail, true);
                            $filtered_detail = [];
                
                            foreach ($decoded as $key => $entry) {
                                if (!isset($entry['status']) || strtolower($entry['status']) !== 'cancelled') {
                                    $filtered_detail[$key] = $entry;
                                }
                            }
                
                            if (!empty($filtered_detail)) {
                                $fees_data[$fee_key]->amount_detail = json_encode($filtered_detail);
                            } else {
                                unset($fees_data[$fee_key]); // All entries cancelled, remove
                            }
                        }
                    }
                
                    $result_value->fees = (object)$fees_data;
                }


                if ($result_value->is_system != 0) {                  
                    $result_value->fees->{"0"}->{'amount'} = $result_value->amount;
                }
            }
        }
        
        
        return $result_value2;
    }

    public function getStudentProcessingFees($student_session_id)
    {
        $sql    = "SELECT `student_fees_master`.*,fee_groups.name FROM `student_fees_master` INNER JOIN fee_session_groups on student_fees_master.fee_session_group_id=fee_session_groups.id INNER JOIN fee_groups on fee_groups.id=fee_session_groups.fee_groups_id  WHERE `student_session_id` = " . $student_session_id . " ORDER BY `student_fees_master`.`id`";
        $query  = $this->db->query($sql);
        $result = $query->result();
        if (!empty($result)) {
            foreach ($result as $result_key => $result_value) {

                $fee_session_group_id   = $result_value->fee_session_group_id;
                $student_fees_master_id = $result_value->id;
                $result_value->fees     = $this->getProcessingFeeByFeeSessionGroup($fee_session_group_id, $student_fees_master_id);
                if (!empty($result_value->fees)) {
                    if ($result_value->is_system != 0) {
                        $result_value->fees[0]->amount = $result_value->amount;
                    }
                }
            }
        }

        return $result;
    }
	
    public function getTransDueFeeByFeeSessionGroup($fee_session_groups_id, $student_fees_master_id)
    {
        $class_id = "";
        if (isset($_POST['class_id']) && !empty($_POST['class_id'])) {
            $class_id = $_POST['class_id'];
        }
        $section_id = "";
        if (isset($_POST['section_id']) && !empty($_POST['section_id'])) {
            $section_id = $_POST['section_id'];
        }

        $this->db->select('`student_fees_deposite`.*,0 as previous_balance_amount,route_pickup_point.fees as amount,students.firstname,students.middlename,students.lastname,student_session.class_id,classes.class,sections.section,student_session.section_id,student_session.student_id,"Transport Fees" as fee_group,"Transport Fees" as name, "Transport Fees" as `fee_type`, "" as `fee_code`,0 as is_system,student_transport_fees.student_session_id,students.admission_no, `student_session`.`id` as `student_session_id`,0 as is_system')->from('student_transport_fees');

        $this->db->join('student_fees_deposite', 'student_transport_fees.id = `student_fees_deposite`.`student_transport_fee_id`', 'left');
        $this->db->join('transport_feemaster', '`student_transport_fees`.`transport_feemaster_id` = `transport_feemaster`.`id`');
        $this->db->join('student_session', 'student_session.id= `student_transport_fees`.`student_session_id`', 'INNER');
        $this->db->join('route_pickup_point', 'route_pickup_point.id = student_transport_fees.route_pickup_point_id');
        $this->db->join('classes', 'classes.id= student_session.class_id');
        $this->db->join('sections', 'sections.id= student_session.section_id');
        $this->db->join('students', 'students.id=student_session.student_id');

        $this->db->where('student_session.session_id', $this->current_session);
        $this->db->order_by('student_fees_deposite.id', 'desc');

        if ($class_id != null) {
            $this->db->where('student_session.class_id', $class_id);
        }

        if ($section_id != null) {
            $this->db->where('student_session.section_id', $section_id);
        }

        $query1        = $this->db->get();
        $result_value1 = $query1->result();

        return $result_value1;
    }
   
    public function getDueFeeByFeeSessionGroup($fee_session_groups_id, $student_fees_master_id)
    {
        $sql = "SELECT student_fees_master.*, fee_groups_feetype.fine_type,fee_groups_feetype.id as `fee_groups_feetype_id`,fee_groups_feetype.amount,fee_groups_feetype.due_date,fee_groups_feetype.fine_amount,fee_groups_feetype.fee_groups_id,fee_groups.name,fee_groups_feetype.feetype_id,feetype.code,feetype.type, IFNULL(student_fees_deposite.id,0) as `student_fees_deposite_id`, IFNULL(student_fees_deposite.amount_detail,0) as `amount_detail`, IFNULL(student_fees_deposite.fees_receipt_id,'Not Paid') as `fees_receipt_id` FROM `student_fees_master` INNER JOIN fee_session_groups on fee_session_groups.id = student_fees_master.fee_session_group_id INNER JOIN fee_groups_feetype on  fee_groups_feetype.fee_session_group_id = fee_session_groups.id  INNER JOIN fee_groups on fee_groups.id=fee_groups_feetype.fee_groups_id INNER JOIN feetype on feetype.id=fee_groups_feetype.feetype_id LEFT JOIN student_fees_deposite on student_fees_deposite.student_fees_master_id=student_fees_master.id and student_fees_deposite.fee_groups_feetype_id=fee_groups_feetype.id WHERE student_fees_master.fee_session_group_id =" . $fee_session_groups_id . " and student_fees_master.id=" . $student_fees_master_id . " order by feetype.id asc";
        $query = $this->db->query($sql);
        $result_value = $query->result();
        return $result_value;
    }
    
    public function getDueFeeByFeeSessionGroupAndTerm($fee_session_groups_id, $student_fees_master_id,$feetype_id=null)
    {
        
        $sql = "SELECT student_fees_master.*, fee_groups_feetype.fine_type,fee_groups_feetype.id as `fee_groups_feetype_id`,fee_groups_feetype.amount,fee_groups_feetype.due_date,fee_groups_feetype.fine_amount,fee_groups_feetype.fee_groups_id,fee_groups.name,fee_groups_feetype.feetype_id,feetype.code,feetype.type, IFNULL(student_fees_deposite.id,0) as `student_fees_deposite_id`, IFNULL(student_fees_deposite.amount_detail,0) as `amount_detail`, IFNULL(student_fees_deposite.fees_receipt_id,'Not Paid') as `fees_receipt_id` FROM `student_fees_master` INNER JOIN fee_session_groups on fee_session_groups.id = student_fees_master.fee_session_group_id INNER JOIN fee_groups_feetype on  fee_groups_feetype.fee_session_group_id = fee_session_groups.id  INNER JOIN fee_groups on fee_groups.id=fee_groups_feetype.fee_groups_id INNER JOIN feetype on feetype.id=fee_groups_feetype.feetype_id LEFT JOIN student_fees_deposite on student_fees_deposite.student_fees_master_id=student_fees_master.id and student_fees_deposite.fee_groups_feetype_id=fee_groups_feetype.id WHERE student_fees_master.fee_session_group_id =" . $fee_session_groups_id . " and student_fees_master.id=" . $student_fees_master_id . " and fee_groups_feetype.feetype_id=" . $feetype_id . " order by feetype.id asc";
        $query = $this->db->query($sql);
        $result_value = $query->result();
        return $result_value;
    }

    public function getProcessingFeeByFeeSessionGroup($fee_session_groups_id, $student_fees_master_id)
    {
        $sql = "SELECT student_fees_master.*,fee_groups_feetype.fine_type,fee_groups_feetype.id as `fee_groups_feetype_id`,fee_groups_feetype.amount,fee_groups_feetype.due_date,fee_groups_feetype.fine_amount,fee_groups_feetype.fee_groups_id,fee_groups.name,fee_groups_feetype.feetype_id,feetype.code,feetype.type, IFNULL(student_fees_processing.id,0) as `student_fees_deposite_id`, IFNULL(student_fees_processing.amount_detail,0) as `amount_detail`,gateway_ins.unique_id FROM `student_fees_master` INNER JOIN fee_session_groups on fee_session_groups.id = student_fees_master.fee_session_group_id INNER JOIN fee_groups_feetype on  fee_groups_feetype.fee_session_group_id = fee_session_groups.id  INNER JOIN fee_groups on fee_groups.id=fee_groups_feetype.fee_groups_id INNER JOIN feetype on feetype.id=fee_groups_feetype.feetype_id INNER JOIN student_fees_processing on student_fees_processing.student_fees_master_id=student_fees_master.id and student_fees_processing.fee_groups_feetype_id=fee_groups_feetype.id inner join gateway_ins on gateway_ins.id=student_fees_processing.gateway_ins_id WHERE student_fees_master.fee_session_group_id =" . $fee_session_groups_id . " and student_fees_master.id=" . $student_fees_master_id . " order by fee_groups_feetype.due_date ASC";
        $query = $this->db->query($sql);
        return $query->result();
    }

    public function getProcessingTransportFees($student_session_id, $route_pickup_point_id)
    {
        $sql = "SELECT student_transport_fees.*,transport_feemaster.month,transport_feemaster.due_date ,route_pickup_point.fees,transport_feemaster.fine_amount, transport_feemaster.fine_type,transport_feemaster.fine_percentage,IFNULL(student_fees_processing.id,0) as `student_fees_processing_id`, IFNULL(student_fees_processing.amount_detail,0) as `amount_detail`,gateway_ins.unique_id
        FROM `student_transport_fees` INNER JOIN transport_feemaster on transport_feemaster.id =student_transport_fees.transport_feemaster_id INNER JOIN student_fees_processing on student_fees_processing.student_transport_fee_id=student_transport_fees.id INNER JOIN route_pickup_point on route_pickup_point.id = student_transport_fees.route_pickup_point_id inner join gateway_ins on gateway_ins.id=student_fees_processing.gateway_ins_id where student_transport_fees.student_session_id=" . $student_session_id . " and student_transport_fees.route_pickup_point_id=" . $route_pickup_point_id . " ORDER BY student_transport_fees.id asc";
        $query = $this->db->query($sql);
        return $query->result();
    }

    public function getDueFeesByStudent($student_session_id, $date)
    {
        $sql = "SELECT student_fees_master.*,fee_session_groups.fee_groups_id,fee_session_groups.session_id,fee_groups.name,fee_groups.is_system,fee_groups_feetype.amount as `fee_amount`,fee_groups_feetype.id as fee_groups_feetype_id,fee_groups_feetype.fine_type,fee_groups_feetype.due_date,fee_groups_feetype.fine_percentage,fee_groups_feetype.fine_amount,IFNULL(student_fees_deposite.id,0) as `student_fees_deposite_id`, IFNULL(student_fees_deposite.amount_detail,0) as `amount_detail`,students.is_active,classes.class,sections.section,feetype.type,feetype.code FROM `student_fees_master` INNER JOIN fee_session_groups on fee_session_groups.id=student_fees_master.fee_session_group_id INNER JOIN student_session on student_session.id=student_fees_master.student_session_id INNER JOIN students on students.id=student_session.student_id inner join classes on student_session.class_id=classes.id INNER JOIN sections on sections.id=student_session.section_id  INNER JOIN fee_groups_feetype on student_fees_master.fee_session_group_id=fee_groups_feetype.fee_session_group_id inner join fee_groups on fee_groups.id=fee_session_groups.fee_groups_id  INNER JOIN feetype on feetype.id= fee_groups_feetype.feetype_id LEFT JOIN student_fees_deposite on student_fees_deposite.student_fees_master_id=student_fees_master.id and student_fees_deposite.fee_groups_feetype_id=fee_groups_feetype.id WHERE student_fees_master.student_session_id='" . $student_session_id . "' AND student_session.session_id='" . $this->current_session . "' and  fee_session_groups.session_id='" . $this->current_session . "'  and fee_groups_feetype.due_date <  '" . $date . "' ORDER BY `student_fees_master`.`id` DESC";
        $query = $this->db->query($sql);
        return $query->result();
    }

    public function getDueTransportFeeByStudent($student_session_id, $route_pickup_point_id, $date)
    {
        if ($student_session_id != NULL && $route_pickup_point_id != NULL) {

            $sql = "SELECT student_transport_fees.*,transport_feemaster.month,transport_feemaster.due_date ,transport_feemaster.fine_amount, transport_feemaster.fine_type,transport_feemaster.fine_percentage,IFNULL(student_fees_deposite.id,0) as `student_fees_deposite_id`, IFNULL(student_fees_deposite.amount_detail,0) as `amount_detail` ,route_pickup_point.fees FROM `student_transport_fees` INNER JOIN transport_feemaster on transport_feemaster.id =student_transport_fees.transport_feemaster_id LEFT JOIN student_fees_deposite on student_fees_deposite.student_transport_fee_id=student_transport_fees.id  INNER JOIN route_pickup_point on route_pickup_point.id = student_transport_fees.route_pickup_point_id where student_transport_fees.student_session_id=" . $student_session_id . " and student_transport_fees.route_pickup_point_id=" . $route_pickup_point_id . " and transport_feemaster.due_date < '" . $date . "' ORDER BY student_transport_fees.id asc";

            $query = $this->db->query($sql);

            return $query->result();
        }
        return false;
    }

    public function getTransportFeesByDueDate($start_date, $end_date)
    {
        $sql    = "SELECT student_transport_fees.*,route_pickup_point.fees,transport_feemaster.month,transport_feemaster.due_date ,transport_feemaster.fine_amount, transport_feemaster.fine_type,transport_feemaster.fine_percentage,student_session.class_id,classes.class,sections.section,student_session.section_id,student_session.student_id, IFNULL(student_fees_deposite.id,0) as `student_fees_deposite_id`, IFNULL(student_fees_deposite.amount_detail,0) as `amount_detail`,students.id as `student_id`, students.roll_no,students.admission_date,students.firstname,students.middlename,  students.lastname,students.image,    students.mobileno, students.email ,students.state ,   students.city , students.pincode ,     students.religion,students.dob ,students.current_address,    students.permanent_address,students.category_id, IFNULL(categories.category, '') as `category`,   students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code , students.guardian_name, students.guardian_relation,students.guardian_phone,students.guardian_email,`classes`.`class`,students.guardian_address,students.is_active,`students`.`father_name`,`students`.`app_key`,`students`.`parent_app_key`,`students`.`gender`  FROM `student_transport_fees` INNER JOIN transport_feemaster on transport_feemaster.id =student_transport_fees.transport_feemaster_id   LEFT JOIN student_fees_deposite on student_fees_deposite.student_transport_fee_id=student_transport_fees.id INNER JOIN student_session on student_session.id= student_transport_fees.student_session_id INNER JOIN classes on classes.id= student_session.class_id INNER JOIN sections on sections.id= student_session.section_id INNER JOIN students on students.id=student_session.student_id INNER JOIN route_pickup_point on route_pickup_point.id = student_transport_fees.route_pickup_point_id LEFT JOIN `categories` ON `students`.`category_id` = `categories`.`id` WHERE transport_feemaster.due_date BETWEEN " . $this->db->escape($start_date) . " and " . $this->db->escape($end_date);
        $query  = $this->db->query($sql);
        $result = $query->result();

        return $result;
    }

    public function getFeesByStudentFeeMasterAndFeetype($student_fees_master_id, $fee_groups_feetype_id)
    {
        $sql = "SELECT student_fees_master.id,student_fees_master.is_system,student_fees_master.student_session_id,student_fees_master.fee_session_group_id,student_fees_master.amount as `student_fees_master_amount`,fee_groups_feetype.id as `fee_groups_feetype_id`,students.id as student_id,students.firstname,students.middlename,students.admission_no,students.lastname,student_session.class_id,classes.class,sections.section,students.guardian_name,students.guardian_phone,students.father_name,student_session.section_id,student_session.student_id,fee_groups_feetype.amount,fee_groups_feetype.due_date,fee_groups_feetype.fine_amount,fee_groups_feetype.fine_type,fee_groups_feetype.fee_groups_id,fee_groups.name,fee_groups_feetype.feetype_id,feetype.code,feetype.type, IFNULL(student_fees_deposite.id,0) as `student_fees_deposite_id`, IFNULL(student_fees_deposite.amount_detail,0) as `amount_detail` FROM `student_fees_master` INNER JOIN fee_session_groups on fee_session_groups.id = student_fees_master.fee_session_group_id INNER JOIN fee_groups_feetype on  fee_groups_feetype.fee_session_group_id = fee_session_groups.id  INNER JOIN fee_groups on fee_groups.id=fee_groups_feetype.fee_groups_id INNER JOIN feetype on feetype.id=fee_groups_feetype.feetype_id LEFT JOIN student_fees_deposite on student_fees_deposite.student_fees_master_id=student_fees_master.id and student_fees_deposite.fee_groups_feetype_id=fee_groups_feetype.id INNER JOIN student_session on student_session.id= student_fees_master.student_session_id INNER JOIN classes on classes.id= student_session.class_id INNER JOIN sections on sections.id= student_session.section_id INNER JOIN students on students.id=student_session.student_id  WHERE  student_fees_master.id=" . $student_fees_master_id . " and fee_groups_feetype.id= " . $fee_groups_feetype_id;

        $query = $this->db->query($sql);
        return $query->row();
    }

    public function getDueFeeByFeeSessionGroupFeetype($fee_session_groups_id, $student_fees_master_id, $fee_groups_feetype_id)
    {
        $sql = "SELECT fee_groups_feetype.fine_type,student_fees_deposite.fees_receipt_id,student_fees_master.id,student_fees_master.is_system,student_fees_master.student_session_id,student_fees_master.fee_session_group_id,student_fees_master.amount as `student_fees_master_amount`,fee_groups_feetype.id as `fee_groups_feetype_id`,students.id as student_id,students.firstname,students.middlename,students.admission_no,students.lastname,student_session.class_id,classes.class,sections.section,students.guardian_name,students.guardian_phone,students.father_name,student_session.section_id,student_session.student_id,fee_groups_feetype.amount,fee_groups_feetype.due_date,fee_groups_feetype.fine_amount,fee_groups_feetype.fee_groups_id,fee_groups.name,fee_groups_feetype.feetype_id,feetype.code,feetype.type, IFNULL(student_fees_deposite.id,0) as `student_fees_deposite_id`, IFNULL(student_fees_deposite.amount_detail,0) as `amount_detail` 
        FROM `student_fees_master` 
        INNER JOIN fee_session_groups on fee_session_groups.id = student_fees_master.fee_session_group_id 
        INNER JOIN fee_groups_feetype on fee_groups_feetype.fee_session_group_id = fee_session_groups.id  
        INNER JOIN fee_groups on fee_groups.id=fee_groups_feetype.fee_groups_id 
        INNER JOIN feetype on feetype.id=fee_groups_feetype.feetype_id 
        LEFT JOIN student_fees_deposite on student_fees_deposite.student_fees_master_id=student_fees_master.id 
            and student_fees_deposite.fee_groups_feetype_id=fee_groups_feetype.id
        INNER JOIN student_session on student_session.id= student_fees_master.student_session_id 
        INNER JOIN classes on classes.id= student_session.class_id 
        INNER JOIN sections on sections.id= student_session.section_id 
        INNER JOIN students on students.id=student_session.student_id  
        WHERE student_fees_master.fee_session_group_id = " . $fee_session_groups_id . " 
        and student_fees_master.id=" . $student_fees_master_id . " 
        and fee_groups_feetype.id= " . $fee_groups_feetype_id;
    
        $query = $this->db->query($sql);
        $result = $query->row();
        
        // Debugging - log the raw amount_detail before filtering
        error_log("Raw amount_detail: " . print_r($result->amount_detail, true));
        
        // Process amount_detail in PHP to remove cancelled payments
        if ($result && !empty($result->amount_detail) && $result->amount_detail != '0') {
            $amount_detail = json_decode($result->amount_detail);
            
            // Debugging - log the decoded JSON
            error_log("Decoded amount_detail: " . print_r($amount_detail, true));
            
            if (is_array($amount_detail)) {
                $filtered_details = array_filter($amount_detail, function($detail) {
                    // Debug each detail
                    error_log("Processing detail: " . print_r($detail, true));
                    
                    // Check if status exists and is not 'cancelled'
                    $status = isset($detail->status) ? strtolower($detail->status) : null;
                    $keep = ($status === null || $status !== 'cancelled');
                    
                    error_log("Status: " . $status . ", Keep: " . ($keep ? 'yes' : 'no'));
                    return $keep;
                });
                
                $result->amount_detail = json_encode(array_values($filtered_details));
                
                // Debug the filtered result
                error_log("Filtered amount_detail: " . $result->amount_detail);
            }
        }
        
        return $result;
    }

    public function fee_deposit_bulk($bulk_data, $fee_discounts = null)
    {
        $this->db->trans_start();
        $fees_return = array();
        $date=date("Y-m-d");
        foreach ($bulk_data as $fee_key => $fee_data) {

            if ($fee_data['fee_category'] == "fees") {

                $fee_data['student_transport_fee_id'] = NULL;
                $this->db->where('student_fees_master_id', $fee_data['student_fees_master_id']);
                $this->db->where('fee_groups_feetype_id', $fee_data['fee_groups_feetype_id']);
            } elseif ($fee_data['student_transport_fee_id'] > 0 && $fee_data['fee_category'] == "transport") {

                $fee_data['student_fees_master_id'] = NULL;
                $fee_data['fee_groups_feetype_id'] = NULL;
                $this->db->where('student_transport_fee_id', $fee_data['student_transport_fee_id']);
            }

            $fee_category = $fee_data['fee_category'];
            unset($fee_data['fee_category']);

            $q = $this->db->get('student_fees_deposite');

            if ($q->num_rows() > 0) {
                $desc = $fee_data['amount_detail']['description'];
                $row  = $q->row();
                $this->db->where('id', $row->id);
                $a                                   = json_decode($row->amount_detail, true);
                $inv_no                              = max(array_keys($a)) + 1;
                $fee_data['amount_detail']['inv_no'] = $inv_no;
                $a[$inv_no]                          = $fee_data['amount_detail'];
                $fee_data['amount_detail']           = json_encode($a);
                $this->db->update('student_fees_deposite', $fee_data);               

                if(!empty($fee_discounts)){
                    $discount_array_bulk=[];
                    foreach ($fee_discounts as $fee_discount_key => $fee_discount_value) {
                        $discount_array_bulk[]=array('student_fees_deposite_id'=>$row->id,'student_fees_discount_id'=>$fee_discount_value,'date'=>$date,'invoice_id' => $row->id, 'sub_invoice_id' => $inv_no);
                    }
                    $this->db->insert_batch('student_applied_discounts', $discount_array_bulk);
                }

                $fees_return[] = array(
                    'invoice_id' => $row->id,
                    'sub_invoice_id' => $inv_no,
                    'fee_groups_feetype_id' => $fee_data['fee_groups_feetype_id'],
                    'student_transport_fee_id' => $fee_data['student_transport_fee_id'],
                    'fee_category' => $fee_category
                );
            } else {
                $fee_data['amount_detail']['inv_no'] = 1;
                $desc                                = $fee_data['amount_detail']['description'];
                $fee_data['amount_detail']           = json_encode(array('1' => $fee_data['amount_detail']));
                    $data['fees_receipt_id']           = $this->getReciptNUmber();
                $this->db->insert('student_fees_deposite', $fee_data);
                $inserted_id = $this->db->insert_id();
                $message = INSERT_RECORD_CONSTANT . " On student fees deposite id " . $inserted_id;
                $action = "Insert";
                $record_id = $inserted_id;                

                $inserted_id = $this->db->insert_id();
                if (!empty($fee_discounts)) {
                    $discount_array_bulk=[];
                    foreach ($fee_discounts as $fee_discount_key => $fee_discount_value) {
                        $discount_array_bulk[]=array('student_fees_deposite_id'=>$inserted_id,'student_fees_discount_id'=>$fee_discount_value,'date'=>$date,'invoice_id' => $inserted_id, 'sub_invoice_id' => 1);
                    }
                    $this->db->insert_batch('student_applied_discounts', $discount_array_bulk);
                }

                $fees_return[] = array(
                    'invoice_id' => $inserted_id,
                    'sub_invoice_id' => 1,
                    'fee_groups_feetype_id' => $fee_data['fee_groups_feetype_id'],
                    'student_transport_fee_id' => $fee_data['student_transport_fee_id'],
                    'fee_category' => $fee_category
                );
            }
        }

        $this->db->trans_complete();
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return false;
        } else {
            $this->db->trans_commit();
            return $fees_return;
        }
    }

    // public function fee_deposit($data, $send_to, $fee_discounts,$date)
    // {
    //     if ($data['fee_category'] == "fees") {
    //         # code...
    //         $this->db->where('student_fees_master_id', $data['student_fees_master_id']);
    //         $this->db->where('fee_groups_feetype_id', $data['fee_groups_feetype_id']);
    //     } elseif ($data['student_transport_fee_id'] > 0 && $data['fee_category'] == "transport") {
    //         $this->db->where('student_transport_fee_id', $data['student_transport_fee_id']);
    //     }

    //     unset($data['fee_category']);
    //     $q = $this->db->get('student_fees_deposite');
    //     if ($q->num_rows() > 0) {
    //         $desc = $data['amount_detail']['description'];
    //         $this->db->trans_start(); // Query will be rolled back
    //         $row = $q->row();
    //         $this->db->where('id', $row->id);
    //         $a                               = json_decode($row->amount_detail, true);
    //         $inv_no                          = max(array_keys($a)) + 1;
    //         $data['amount_detail']['inv_no'] = $inv_no;
    //         $a[$inv_no]                      = $data['amount_detail'];
    //          //ANIL Amount details errror fix 
    //          $data['amount_detail'] = json_encode(array($a[$inv_no]  => $data['amount_detail']));
    //          //ANIL Amount details errror fix 
            
    //         $this->db->update('student_fees_deposite', $data);

    //         if (!empty($fee_discounts)) {
    //             $discount_array_bulk=[];
    //             foreach ($fee_discounts as $fee_discount_key => $fee_discount_value) {
    //             $discount_array_bulk[]=array('student_fees_deposite_id'=>$row->id,'student_fees_discount_id'=>$fee_discount_value,'date'=>$date,'invoice_id' => $row->id, 'sub_invoice_id' => $inv_no);
    //           }
    //         $this->db->insert_batch('student_applied_discounts', $discount_array_bulk);
    //         }

    //         $this->db->trans_complete();
    //         if ($this->db->trans_status() === false) {
    //             $this->db->trans_rollback();

    //             return false;
    //         } else {
    //             $this->db->trans_commit();
    //             return json_encode(array('invoice_id' => $row->id, 'sub_invoice_id' => $inv_no));
    //         }
    //     } else {

    //         $this->db->trans_start(); // Query will be rolled back
    //         $data['amount_detail']['inv_no'] = 1;
    //         $desc                            = $data['amount_detail']['description'];
    //         $data['amount_detail']           = json_encode(array('1' => $data['amount_detail']));
    //           $data['fees_receipt_id']           = $this->getReciptNUmber();
    //         $this->db->insert('student_fees_deposite', $data);
      
    //         $inserted_id = $this->db->insert_id();
    //         if (!empty($fee_discounts)) {
    //             $discount_array_bulk=[];
    //          foreach ($fee_discounts as $fee_discount_key => $fee_discount_value) {
    //             $discount_array_bulk[]=array('student_fees_deposite_id'=>$inserted_id,'student_fees_discount_id'=>$fee_discount_value,'date'=>$date,'invoice_id' => $inserted_id, 'sub_invoice_id' => 1);
    //         }
    //         $this->db->insert_batch('student_applied_discounts', $discount_array_bulk);
    //         }

    //         $this->db->trans_complete(); # Completing transaction

    //         if ($this->db->trans_status() === false) {

    //             $this->db->trans_rollback();
    //             return false;
    //         } else {
    //             $this->db->trans_commit();
    //             return json_encode(array('invoice_id' => $inserted_id, 'sub_invoice_id' => 1));
    //         }
    //     }
    // }
    
    public function fee_deposit($data, $send_to, $student_fees_discount_id = null)
    {
        $this->db->where('student_fees_master_id', $data['student_fees_master_id']);
        $this->db->where('fee_groups_feetype_id', $data['fee_groups_feetype_id']);
        $q = $this->db->get('student_fees_deposite');
        if ($q->num_rows() > 0) {
            $desc = $data['amount_detail']['description'];
            $this->db->trans_start(); // Query will be rolled back
            $row = $q->row();
            $this->db->where('id', $row->id);
            $a                               = json_decode($row->amount_detail, true);
            $inv_no                          = max(array_keys($a)) + 1;
            $data['amount_detail']['inv_no'] = $inv_no;
            $a[$inv_no]                      = $data['amount_detail'];
            $data['amount_detail']           = json_encode($a);
            $this->db->update('student_fees_deposite', $data);

            if ($student_fees_discount_id != null) {
                $this->db->where('id', $student_fees_discount_id);
                $this->db->update('student_fees_discounts', array('status' => 'applied', 'description' => $desc, 'payment_id' => $row->id . "//" . $inv_no));
				
				$message = UPDATE_RECORD_CONSTANT . " On  student fees discounts id " . $student_fees_discount_id;
				$action = "Update";
				$record_id = $student_fees_discount_id;
				$this->log($message, $record_id, $action);
            }

            $this->db->trans_complete();
            if ($this->db->trans_status() === false) {
                $this->db->trans_rollback();

                return false;
            } else {
                $this->db->trans_commit();
                return json_encode(array('invoice_id' => $row->id, 'sub_invoice_id' => $inv_no));
            }
        } else {

            $this->db->trans_start(); // Query will be rolled back
            $data['amount_detail']['inv_no'] = 1;
            $desc                            = $data['amount_detail']['description'];
            $data['amount_detail']           = json_encode(array('1' => $data['amount_detail']));
            $this->db->insert('student_fees_deposite', $data);
            $inserted_id = $this->db->insert_id();
            if ($student_fees_discount_id != null) {
                $this->db->where('id', $student_fees_discount_id);
                $this->db->update('student_fees_discounts', array('status' => 'applied', 'description' => $desc, 'payment_id' => $inserted_id . "//" . "1"));
            }

            $this->db->trans_complete(); # Completing transaction

            if ($this->db->trans_status() === false) {

                $this->db->trans_rollback();
                return false;
            } else {
                $this->db->trans_commit();
                return json_encode(array('invoice_id' => $inserted_id, 'sub_invoice_id' => 1));
            }
        }
    }

    public function get_discount_amount($discount_id_array){

        $discount_id_string= implode(",",$discount_id_array);
        $sql = "select fees_discounts.* from student_fees_discounts 
        left join fees_discounts on student_fees_discounts.fees_discount_id = fees_discounts.id
        where student_fees_discounts.id in ($discount_id_string)";
        $query = $this->db->query($sql);
        return $query->result_array();
    }

    public function get_feesreceived_by()
    {
        if ($this->session->has_userdata('admin')) {
            $getStaffRole     = $this->customlib->getStaffRole();
            $staffrole   =   json_decode($getStaffRole);

            $superadmin_visible = $this->customlib->superadmin_visible();
            if ($superadmin_visible == 'disabled' && $staffrole->id != 7) {
                $this->db->where("staff_roles.role_id !=", 7);
            }
        }

        $result = $this->db->select('CONCAT_WS(" ",staff.name,staff.surname) as name, staff.employee_id,staff.id')->from('staff')->join('staff_roles', 'staff.id=staff_roles.staff_id')->where('staff.is_active', '1')->get()->result_array();
        foreach ($result as $key => $value) {
            $data[$value['id']] = $value['name'] . " (" . $value['employee_id'] . ")";
        }
        return $data;
    }

    public function getFeeCollectionReport($start_date, $end_date, $feetype_id = null, $received_by = null, $group = null, $class_id = null, $section_id = null)
    {
        $this->db->select('`student_fees_deposite`.*,students.firstname,students.middlename,students.lastname,student_session.class_id,classes.class,sections.section,student_session.section_id,student_session.student_id,`fee_groups`.`name`, `feetype`.`type`, `feetype`.`code`,feetype.is_system,student_fees_master.student_session_id,students.admission_no')->from('student_fees_deposite');
        $this->db->join('fee_groups_feetype', 'fee_groups_feetype.id = student_fees_deposite.fee_groups_feetype_id');
        $this->db->join('fee_groups', 'fee_groups.id = fee_groups_feetype.fee_groups_id');
        $this->db->join('feetype', 'feetype.id = fee_groups_feetype.feetype_id');
        $this->db->join('student_fees_master', 'student_fees_master.id=student_fees_deposite.student_fees_master_id');
        $this->db->join('student_session', 'student_session.id= student_fees_master.student_session_id', 'left');
        $this->db->join('classes', 'classes.id= student_session.class_id');
        $this->db->join('sections', 'sections.id= student_session.section_id');
        $this->db->join('students', 'students.id=student_session.student_id');
        if ($feetype_id != null) {
            $this->db->where('fee_groups_feetype.feetype_id', $feetype_id);
        }
        // $this->db->where('fee_groups_feetype.session_id', $this->current_session);
        // $this->db->where('student_session.session_id', $this->current_session);       

        if ($class_id != null) {
            $this->db->where('student_session.class_id', $class_id);
        }

        if ($section_id != null) {
            $this->db->where('student_session.section_id', $section_id);
        }

        $query        = $this->db->get();
        $result_value = $query->result();
        $module = $this->module_model->getPermissionByModulename('transport');
        if ($module['is_active']) {
            $this->db->select('`student_fees_deposite`.*,students.firstname,students.middlename,students.lastname,student_session.class_id,classes.class,sections.section,student_session.section_id,student_session.student_id,"Transport Fees" as name, "Transport Fees" as `type`, "" as `code`,0 as is_system,student_transport_fees.student_session_id,students.admission_no')->from('student_fees_deposite');

            $this->db->join('student_transport_fees', 'student_transport_fees.id = `student_fees_deposite`.`student_transport_fee_id`');
            $this->db->join('transport_feemaster', '`student_transport_fees`.`transport_feemaster_id` = `transport_feemaster`.`id`');
            $this->db->join('student_session', 'student_session.id= `student_transport_fees`.`student_session_id`', 'INNER');
            $this->db->join('classes', 'classes.id= student_session.class_id');
            $this->db->join('sections', 'sections.id= student_session.section_id');
            $this->db->join('students', 'students.id=student_session.student_id');
            // $this->db->where('student_session.session_id', $this->current_session);
         
            if ($class_id != null) {
                $this->db->where('student_session.class_id', $class_id);
            }

            if ($section_id != null) {
                $this->db->where('student_session.section_id', $section_id);
            }

            $query1        = $this->db->get();
            $result_value1 = $query1->result();
        } else {
            $result_value1 = array();
        }
        if ($feetype_id != null) {
            if ($feetype_id != 'transport_fees') {
                $result_value1 = array();
            }
        }
        if (empty($result_value)) {
            $result_value2 = $result_value1;
        } elseif (empty($result_value1)) {
            $result_value2 = $result_value;
        } else {
            $result_value2 = array_merge($result_value, $result_value1);
        }


        $return_array = array();
        if (!empty($result_value2)) {
            $st_date = strtotime($start_date);
            $ed_date = strtotime($end_date);
            foreach ($result_value2 as $key => $value) {
                if ($received_by != null) {
                    $return = $this->findObjectByCollectId($value, $st_date, $ed_date, $received_by);
                } else {
                    $return = $this->findObjectById($value, $st_date, $ed_date);
                }

                if (!empty($return)) {
                    foreach ($return as $r_key => $r_value) {
                        
                        // if (isset($r_value->status) && strtolower($r_value->status) == 'cancelled') {
                        //     continue;
                        // }

                        $a['id']                     = $value->id;
                        $a['student_fees_master_id'] = $value->student_fees_master_id;
                        $a['fee_groups_feetype_id']  = $value->fee_groups_feetype_id;
                        $a['admission_no']           = $value->admission_no;
                        $a['firstname']              = $value->firstname;
                        $a['middlename']             = $value->middlename;
                        $a['lastname']               = $value->lastname;
                        $a['class_id']               = $value->class_id;
                        $a['class']                  = $value->class;
                        $a['section']                = $value->section;
                        $a['section_id']             = $value->section_id;
                        $a['student_id']             = $value->student_id;
                        $a['name']                   = $value->name;
                        $a['type']                   = $value->type;
                        $a['code']                   = $value->code;
                        $a['student_session_id']     = $value->student_session_id;
                        $a['is_system']              = $value->is_system;
                        $a['amount']                 = $r_value->amount;
                        $a['date']                   = $r_value->date;
                        $a['amount_discount']        = $r_value->amount_discount;
                        $a['amount_fine']            = $r_value->amount_fine;
                        $a['description']            = $r_value->description;
                        $a['payment_mode']           = $r_value->payment_mode;
                        $a['inv_no']                 = $r_value->inv_no;
                        $a['received_by']            = $r_value->received_by;
                        if (isset($r_value->received_by)) {

                            $a['received_by']     = $r_value->received_by;
                            $a['received_byname'] = $this->staff_model->get_StaffNameById($r_value->received_by);
                        } else {

                            $a['received_by']     = '';
                            $a['received_byname'] = array('name' => '', 'employee_id' => '', 'id' => '');
                        }

                        $return_array[] = $a;
                    }
                }
            }
        }

        return $return_array;
    }

    public function getFeeBetweenDate($start_date, $end_date)
    {
        $this->db->select('`student_fees_deposite`.*,students.firstname,students.middlename,students.lastname,student_session.class_id,classes.class,sections.section,student_session.section_id,student_session.student_id,`fee_groups`.`name`, `feetype`.`type`, `feetype`.`code`,student_fees_master.student_session_id')->from('student_fees_deposite');
        $this->db->join('fee_groups_feetype', 'fee_groups_feetype.id = student_fees_deposite.fee_groups_feetype_id');
        $this->db->join('fee_groups', 'fee_groups.id = fee_groups_feetype.fee_groups_id');
        $this->db->join('feetype', 'feetype.id = fee_groups_feetype.feetype_id');
        $this->db->join('student_fees_master', 'student_fees_master.id=student_fees_deposite.student_fees_master_id');
        $this->db->join('student_session', 'student_session.id= student_fees_master.student_session_id');
        $this->db->join('classes', 'classes.id= student_session.class_id');
        $this->db->join('sections', 'sections.id= student_session.section_id');
        $this->db->join('students', 'students.id=student_session.student_id');
        $this->db->order_by('student_fees_deposite.id');
        $query        = $this->db->get();
        $result_value = $query->result();
        $return_array = array();
        if (!empty($result_value)) {
            $st_date = strtotime($start_date);
            $ed_date = strtotime($end_date);
            foreach ($result_value as $key => $value) {
                $return = $this->findObjectById($value, $st_date, $ed_date);
                if (!empty($return)) {
                    foreach ($return as $r_key => $r_value) {
                        $a['id']                     = $value->id;
                        $a['student_fees_master_id'] = $value->student_fees_master_id;
                        $a['fee_groups_feetype_id']  = $value->fee_groups_feetype_id;
                        $a['firstname']              = $value->firstname;
                        $a['lastname']               = $value->lastname;
                        $a['class_id']               = $value->class_id;
                        $a['class']                  = $value->class;
                        $a['section']                = $value->section;
                        $a['section_id']             = $value->section_id;
                        $a['student_id']             = $value->student_id;
                        $a['name']                   = $value->name;
                        $a['type']                   = $value->type;
                        $a['code']                   = $value->code;
                        $a['student_session_id']     = $value->student_session_id;
                        $a['amount']                 = $r_value->amount;
                        $a['date']                   = $r_value->date;
                        $a['amount_discount']        = $r_value->amount_discount;
                        $a['amount_fine']            = $r_value->amount_fine;
                        $a['description']            = $r_value->description;
                        $a['payment_mode']           = $r_value->payment_mode;
                        $a['inv_no']                 = $r_value->inv_no;

                        $return_array[] = $a;
                    }
                }
            }
        }

        return $return_array;
    }

    public function getDepositAmountBetweenDate($start_date, $end_date)
    {
        $this->db->select('`student_fees_deposite`.*')->from('student_fees_deposite')->join('fee_groups_feetype', 'fee_groups_feetype.id=student_fees_deposite.fee_groups_feetype_id')->where('fee_groups_feetype.session_id', $this->current_session);
        $this->db->order_by('student_fees_deposite.id');
        $query        = $this->db->get();
        $result_value = $query->result();
        $return_array = array();
        if (!empty($result_value)) {
            $st_date = strtotime($start_date);
            $ed_date = strtotime($end_date);
            foreach ($result_value as $key => $value) {
                $return = $this->findObjectById($value, $st_date, $ed_date);

                if (!empty($return)) {
                    foreach ($return as $r_key => $r_value) {
                        $a                    = array();
                        $a['amount']          = $r_value->amount;
                        $a['date']            = $r_value->date;
                        $a['amount_discount'] = $r_value->amount_discount;
                        $a['amount_fine']     = $r_value->amount_fine;
                        $a['description']     = $r_value->description;
                        $a['payment_mode']    = $r_value->payment_mode;
                        $a['inv_no']          = $r_value->inv_no;
                        $return_array[]       = $a;
                    }
                }
            }
        }

        return $return_array;
    }

    public function findObjectAmount($array, $st_date, $ed_date)
    {
        $ar     = json_decode($array->amount_detail);
        $array  = array();
        $amount = 0;
        for ($i = $st_date; $i <= $ed_date; $i += 86400) {
            $find = date('Y-m-d', $i);
            foreach ($ar as $row_key => $row_value) {
                if ($row_value->date == $find) {
                    $array[] = $row_value;
                }
            }
        }
        return $array;
    }

    public function findObjectById($array, $st_date, $ed_date)
    {
        $ar = json_decode($array->amount_detail);

        $array = array();
        for ($i = $st_date; $i <= $ed_date; $i += 86400) {
            $find = date('Y-m-d', $i);
            foreach ($ar as $row_key => $row_value) {
                if (isset($row_value->status) && strtolower($row_value->status) == 'cancelled') {
                    continue;
                }
                if ($row_value->date == $find) {
                    $array[] = $row_value;
                }
            }
        }

        return $array;
    }

    public function findObjectByCollectId($array, $st_date, $ed_date, $receivedBy)
    {
        $ar = json_decode($array->amount_detail);

        $array = array();
        for ($i = $st_date; $i <= $ed_date; $i += 86400) {
            $find = date('Y-m-d', $i);
            foreach ($ar as $row_key => $row_value) {
                if (isset($row_value->status) && strtolower($row_value->status) == 'cancelled') {
                    continue;
                }
                if (isset($row_value->received_by)) {
                    if ($row_value->date == $find && $row_value->received_by == $receivedBy) {
                        $array[] = $row_value;
                    }
                }
            }
        }

        return $array;
    }	

    public function getTransportFeeByID($trans_fee_id) 
    {
        $sql = "SELECT student_transport_fees.*,student_fees_deposite.fees_receipt_id,route_pickup_point.fees,transport_feemaster.month,transport_feemaster.due_date ,transport_feemaster.fine_amount, transport_feemaster.fine_type,transport_feemaster.fine_percentage,students.id as student_id,students.firstname,students.middlename,students.admission_no,students.lastname,student_session.class_id,classes.class,sections.section,students.guardian_name,students.guardian_phone,students.father_name,student_session.section_id,student_session.student_id, IFNULL(student_fees_deposite.id,0) as `student_fees_deposite_id`, IFNULL(student_fees_deposite.amount_detail,0) as `amount_detail` FROM `student_transport_fees` INNER JOIN transport_feemaster on transport_feemaster.id =student_transport_fees.transport_feemaster_id   LEFT JOIN student_fees_deposite on student_fees_deposite.student_transport_fee_id=student_transport_fees.id INNER JOIN student_session on student_session.id= student_transport_fees.student_session_id INNER JOIN classes on classes.id= student_session.class_id INNER JOIN sections on sections.id= student_session.section_id INNER JOIN students on students.id=student_session.student_id INNER JOIN route_pickup_point on route_pickup_point.id = student_transport_fees.route_pickup_point_id  WHERE student_transport_fees.id=" . $trans_fee_id;
        $query = $this->db->query($sql);
        return $query->row();
    }
	
    public function getTransportFeeByInvoice($invoice_id, $sub_invoice_id)
    {
        $this->db->select('`student_fees_deposite`.*,students.id as std_id,students.firstname,students.middlename,students.lastname,students.admission_no,student_session.class_id,classes.class,sections.section,student_session.section_id,student_session.student_id,pickup_point.name as `pickup_name`,transport_route.route_title,transport_route_id,pickup_point_id,transport_feemaster.month,transport_feemaster.due_date,transport_feemaster.fine_amount,transport_feemaster.fine_type,route_pickup_point.fees')->from('student_fees_deposite');
        $this->db->join('student_transport_fees', 'student_transport_fees.id = student_fees_deposite.student_transport_fee_id');
        $this->db->join('transport_feemaster', 'transport_feemaster.id = student_transport_fees.transport_feemaster_id');
        $this->db->join('route_pickup_point', 'route_pickup_point.id = student_transport_fees.route_pickup_point_id');
        $this->db->join('pickup_point', 'route_pickup_point.pickup_point_id = pickup_point.id');
        $this->db->join('transport_route', 'route_pickup_point.transport_route_id = transport_route.id');
        $this->db->join('student_session', 'student_session.id= student_transport_fees.student_session_id');
        $this->db->join('classes', 'classes.id= student_session.class_id');
        $this->db->join('sections', 'sections.id= student_session.section_id');
        $this->db->join('students', 'students.id=student_session.student_id');
        $this->db->where('student_fees_deposite.id', $invoice_id);
        $q = $this->db->get();

        if ($q->num_rows() > 0) {
            $result = $q->row();
            $res    = json_decode($result->amount_detail);
            $a      = (array) $res;

            foreach ($a as $key => $value) {
                if ($key == $sub_invoice_id) {

                    return $result;
                }
            }
        }

        return false;
    }

    public function getFeeByInvoice($invoice_id, $sub_invoice_id)
    {
        $type = $this->db->select('`student_fees_deposite`.*')->from('`student_fees_deposite`')->where('id', $invoice_id)->get()->row_array();
        if (empty($type['student_transport_fee_id'])) {
            $this->db->select('`student_fees_deposite`.*,students.id as std_id,students.firstname,students.middlename,students.lastname,students.admission_no,student_session.class_id,classes.class,sections.section,student_session.section_id,student_session.student_id,`fee_groups`.`name`, `feetype`.`type`, `feetype`.`code`,feetype.is_system,student_fees_master.student_session_id,student_session.session_id,student_fees_master.amount as `student_fees_master_amount`,fee_groups_feetype.amount')->from('student_fees_deposite');
            $this->db->join('fee_groups_feetype', 'fee_groups_feetype.id = student_fees_deposite.fee_groups_feetype_id');
            $this->db->join('fee_groups', 'fee_groups.id = fee_groups_feetype.fee_groups_id');
            $this->db->join('feetype', 'feetype.id = fee_groups_feetype.feetype_id');
            $this->db->join('student_fees_master', 'student_fees_master.id=student_fees_deposite.student_fees_master_id');
            $this->db->join('student_session', 'student_session.id= student_fees_master.student_session_id');
            $this->db->join('classes', 'classes.id= student_session.class_id');
            $this->db->join('sections', 'sections.id= student_session.section_id');
            $this->db->join('students', 'students.id=student_session.student_id');
            $this->db->where('student_fees_deposite.id', $invoice_id);
            $q = $this->db->get();
            if ($q->num_rows() > 0) {
                $result = $q->row();
                $res    = json_decode($result->amount_detail);
                $a      = (array) $res;

                foreach ($a as $key => $value) {
                    if ($key == $sub_invoice_id) {

                        return $result;
                    }
                }
            }
        } else {
            $module = $this->module_model->getPermissionByModulename('transport');
            if ($module['is_active']) {
                $this->db->select('`student_fees_deposite`.*,students.firstname,students.middlename,students.lastname,student_session.class_id,classes.class,sections.section,student_session.section_id,student_session.student_id,"Transport Fees" as name, "Transport Fees" as `type`, transport_feemaster.month as `code`,0 as is_system,student_transport_fees.student_session_id,students.admission_no,student_session.session_id')->from('student_fees_deposite');

                $this->db->join('student_transport_fees', 'student_transport_fees.id = `student_fees_deposite`.`student_transport_fee_id`');
                $this->db->join('transport_feemaster', '`student_transport_fees`.`transport_feemaster_id` = `transport_feemaster`.`id`');
                $this->db->join('student_session', 'student_session.id= `student_transport_fees`.`student_session_id`', 'INNER');
                $this->db->join('classes', 'classes.id= student_session.class_id');
                $this->db->join('sections', 'sections.id= student_session.section_id');
                $this->db->join('students', 'students.id=student_session.student_id');
                $this->db->order_by('student_fees_deposite.id', 'desc');
                $this->db->where('student_fees_deposite.id', $invoice_id);
                $q        = $this->db->get();
                if ($q->num_rows() > 0) {
                    $result = $q->row();
                    $res    = json_decode($result->amount_detail);
                    $a      = (array) $res;

                    foreach ($a as $key => $value) {
                        if ($key == $sub_invoice_id) {

                            return $result;
                        }
                    }
                }
            }
        }

        return false;
    }

    // public function studentDeposit($data)
    // {
    //     $sql = "SELECT fee_groups_feetype.fine_type,fee_groups.is_system,student_fees_master.amount as `student_fees_master_amount`, fee_groups.name as `fee_group_name`,feetype.code as `fee_type_code`,fee_groups_feetype.amount,fee_groups_feetype.fine_percentage,fee_groups_feetype.fine_amount,fee_groups_feetype.due_date,IFNULL(student_fees_deposite.amount_detail,0) as `amount_detail` from student_fees_master
    //           INNER JOIN fee_session_groups on fee_session_groups.id=student_fees_master.fee_session_group_id
    //           INNER JOIN fee_groups_feetype on fee_groups_feetype.fee_groups_id=fee_session_groups.fee_groups_id
    //           INNER JOIN fee_groups on fee_groups_feetype.fee_groups_id=fee_groups.id
    //           INNER JOIN feetype on fee_groups_feetype.feetype_id=feetype.id
    //      LEFT JOIN student_fees_deposite on student_fees_deposite.student_fees_master_id=student_fees_master.id and student_fees_deposite.fee_groups_feetype_id=fee_groups_feetype.id WHERE student_fees_master.id =" . $data['student_fees_master_id'] . " and fee_groups_feetype.id =" . $data['fee_groups_feetype_id'];
    //     $query = $this->db->query($sql);

    //     return $query->row();
    // }
	
	// new code written by ashok for revert functionality
    
    public function studentDeposit($data)
    {
        $sql = "SELECT fee_groups.is_system,student_fees_master.amount as `student_fees_master_amount`, fee_groups.name as `fee_group_name`,feetype.code as `fee_type_code`,fee_groups_feetype.amount,fee_groups_feetype.fine_percentage,fee_groups_feetype.fine_amount,fee_groups_feetype.due_date,IFNULL(student_fees_deposite.amount_detail,0) as `amount_detail`, IFNULL(student_fees_deposite.id,0) as `student_fees_deposite_id` from student_fees_master
               INNER JOIN fee_session_groups on fee_session_groups.id=student_fees_master.fee_session_group_id
              INNER JOIN fee_groups_feetype on fee_groups_feetype.fee_groups_id=fee_session_groups.fee_groups_id
              INNER JOIN fee_groups on fee_groups_feetype.fee_groups_id=fee_groups.id
              INNER JOIN feetype on fee_groups_feetype.feetype_id=feetype.id
         LEFT JOIN student_fees_deposite on student_fees_deposite.student_fees_master_id=student_fees_master.id and student_fees_deposite.fee_groups_feetype_id=fee_groups_feetype.id WHERE student_fees_master.id =" . $data['student_fees_master_id'] . " and fee_groups_feetype.id =" . $data['fee_groups_feetype_id'];
        $query = $this->db->query($sql);

        return $query->row();
    }
	
    public function studentTransportDeposit($student_transport_fee_id)
    {
        $sql = "SELECT student_transport_fees.*,transport_feemaster.month,transport_feemaster.due_date ,route_pickup_point.fees,transport_feemaster.fine_amount, transport_feemaster.fine_type,transport_feemaster.fine_percentage,IFNULL(student_fees_deposite.id,0) as `student_fees_deposite_id`, IFNULL(student_fees_deposite.amount_detail,0) as `amount_detail` FROM `student_transport_fees` INNER JOIN transport_feemaster on transport_feemaster.id =student_transport_fees.transport_feemaster_id  LEFT JOIN student_fees_deposite on student_fees_deposite.student_transport_fee_id=student_transport_fees.id INNER JOIN route_pickup_point on route_pickup_point.id = student_transport_fees.route_pickup_point_id  where student_transport_fees.id=" . $this->db->escape($student_transport_fee_id);
        $query = $this->db->query($sql);
        return $query->row();
    }    

    public function getPreviousStudentFees($student_session_id)
    {
        $sql    = "SELECT `student_fees_master`.*,fee_groups.name FROM `student_fees_master` INNER JOIN fee_session_groups on student_fees_master.fee_session_group_id=fee_session_groups.id INNER JOIN fee_groups on fee_groups.id=fee_session_groups.fee_groups_id  WHERE `student_session_id` = " . $student_session_id . " ORDER BY `student_fees_master`.`id`";
        $query  = $this->db->query($sql);
        $result = $query->result();
        if (!empty($result)) {
            foreach ($result as $result_key => $result_value) {
                $fee_session_group_id   = $result_value->fee_session_group_id;
                $student_fees_master_id = $result_value->id;
                $result_value->fees     = $this->getDueFeeByFeeSessionGroup($fee_session_group_id, $student_fees_master_id);

                if ($result_value->is_system != 0) {
                    $result_value->fees[0]->amount = $result_value->amount;
                }
            }
        }

        return $result;
    }

    public function getReciptNUmber()
    {
          // Generate Fees Recipt Number
        // Step 1: Get config from cert_settings for 'fees_entry'
$this->db->where('cert_type', 'fees_entry');
$this->db->limit(1);
$setting = $this->db->get('cert_settings')->row();

if ($setting) {
    $prefix       = $setting->cert_prefix;        // e.g. 202425
    $start_from   = $setting->cert_start_from;    // e.g. 001
    $digit_length = (int) $setting->cert_no_digit; // e.g. 3
} else {
    // Default fallback (if no setting found)
    $prefix = '202425';
    $start_from = '001';
    $digit_length = 3;
}

// Step 2: Get latest non-empty fees_receipt_id with the prefix
$this->db->select('fees_receipt_id');
$this->db->from('student_fees_deposite');
$this->db->where('fees_receipt_id !=', '');
$this->db->where('fees_receipt_id IS NOT NULL', null, false);
$this->db->like('fees_receipt_id', $prefix, 'after');
$this->db->order_by('fees_receipt_id', 'DESC');
$this->db->limit(1);
$query = $this->db->get();

if ($query->num_rows() > 0) {
    $last_receipt = $query->row()->fees_receipt_id;
    $last_number = (int) substr($last_receipt, strlen($prefix));
    $new_number = $last_number + 1;
} else {
    // Start from cert_start_from if no previous record
    $new_number = (int) ltrim($start_from, '0'); // Convert '001' -> 1
}

// Step 3: Generate new receipt ID
$padded_number = str_pad($new_number, $digit_length, '0', STR_PAD_LEFT);
$new_fees_receipt_id = $prefix . $padded_number;
return $new_fees_receipt_id;
    }
      // Generate Fees Recipt Number

    // public function fee_deposit_collections($data)
    // {

    //     // Get Last insertID 
    //     if (!empty($data)) {
    //         $collected_fees = array();
    //         foreach ($data as $d_key => $d_value) {
    //             if ($d_value['fee_category'] == "transport") {
    //                 $this->db->where('student_transport_fee_id', $data[$d_key]['student_transport_fee_id']);
    //                 $data[$d_key]['student_fees_master_id'] = NULL;
    //                 $data[$d_key]['fee_groups_feetype_id'] = NULL;
    //             } elseif ($d_value['fee_category'] == "fees") {
    //                 $data[$d_key]['student_transport_fee_id'] = NULL;
    //                 $this->db->where('student_fees_master_id', $data[$d_key]['student_fees_master_id']);
    //                 $this->db->where('fee_groups_feetype_id', $data[$d_key]['fee_groups_feetype_id']);
    //             }

    //             unset($data[$d_key]['fee_category']);

    //             $q = $this->db->get('student_fees_deposite');
    //             if ($q->num_rows() > 0) {
    //                 $desc = $data[$d_key]['amount_detail']['description'];
    //                 $row  = $q->row();
    //                 $this->db->where('id', $row->id);
    //                 $a                                       = json_decode($row->amount_detail, true);
    //                 $inv_no                                  = max(array_keys($a)) + 1;
    //                 $data[$d_key]['amount_detail']['inv_no'] = $inv_no;
    //                 $a[$inv_no]                              = $data[$d_key]['amount_detail'];
    //                 $data[$d_key]['amount_detail']           = json_encode($a);
    //                 $data[$d_key]['fees_receipt_id']           = $this->getReciptNUmber();
    //                 $this->db->update('student_fees_deposite', $data[$d_key]);                   

    //                 $collected_fees[] = array(
    //                     'invoice_id' => $row->id,
    //                     'sub_invoice_id' => $inv_no,
    //                     'fee_groups_feetype_id' => $data[$d_key]['fee_groups_feetype_id'],
    //                     'student_transport_fee_id' => $data[$d_key]['student_transport_fee_id'],
    //                     'fee_category' => $d_value['fee_category']
    //                 );
    //             } else {

    //                 $data[$d_key]['amount_detail']['inv_no'] = 1;
    //                 $desc                                    = $data[$d_key]['amount_detail']['description'];
    //                 $data[$d_key]['amount_detail']           = json_encode(array('1' => $data[$d_key]['amount_detail']));
    //                   $data[$d_key]['fees_receipt_id']           = $this->getReciptNUmber();
    //                 $this->db->insert('student_fees_deposite', $data[$d_key]);
    //                 $inserted_id      = $this->db->insert_id();

    //                 $collected_fees[] = array(
    //                     'invoice_id' => $inserted_id,
    //                     'sub_invoice_id' => 1,
    //                     'fee_groups_feetype_id' => $data[$d_key]['fee_groups_feetype_id'],
    //                     'student_transport_fee_id' => $data[$d_key]['student_transport_fee_id'],
    //                     'fee_category' => $d_value['fee_category']
    //                 );
    //             }
    //         }
    //         return $collected_fees;
    //     }
    // }
    
    public function fee_deposit_collections($data)
    {
        if (!empty($data)) {
            $collected_fees = array();

            foreach ($data as $d_key => $d_value) {
                $this->db->where('student_fees_master_id', $data[$d_key]['student_fees_master_id']);
                $this->db->where('fee_groups_feetype_id', $data[$d_key]['fee_groups_feetype_id']);
                $q = $this->db->get('student_fees_deposite');
                if ($q->num_rows() > 0) {
                    $desc = $data[$d_key]['amount_detail']['description'];
                    $row  = $q->row();
                    $this->db->where('id', $row->id);
                    $a                                       = json_decode($row->amount_detail, true);
                    $inv_no                                  = max(array_keys($a)) + 1;
                    $data[$d_key]['amount_detail']['inv_no'] = $inv_no;
                    $a[$inv_no]                              = $data[$d_key]['amount_detail'];
                    $data[$d_key]['amount_detail']           = json_encode($a);
                    $this->db->update('student_fees_deposite', $data[$d_key]);
                    $collected_fees[] = array('invoice_id' => $row->id, 'sub_invoice_id' => $inv_no);
                } else {

                    $data[$d_key]['amount_detail']['inv_no'] = 1;
                    $desc                                    = $data[$d_key]['amount_detail']['description'];
                    $data[$d_key]['amount_detail']           = json_encode(array('1' => $data[$d_key]['amount_detail']));
                    $this->db->insert('student_fees_deposite', $data[$d_key]);
                    $inserted_id      = $this->db->insert_id();
                    $collected_fees[] = array('invoice_id' => $inserted_id, 'sub_invoice_id' => 1);
                }
            }
            return json_encode($collected_fees);
        }
    }

    public function findOnlineObjectById($array, $st_date, $ed_date)
    {
        $ar    = json_decode($array->amount_detail);
        $mode  = array('Cheque', 'Cash', 'DD');
        $array = array();
        for ($i = $st_date; $i <= $ed_date; $i += 86400) {
            $find = date('Y-m-d', $i);
            foreach ($ar as $row_key => $row_value) {
                if (isset($row_value->status) && strtolower($row_value->status) == 'cancelled') {
                            continue;
                        }
                if ($row_value->date == $find) {
                    if (!in_array($row_value->payment_mode, $mode, true)) {
                        $array[] = $row_value;
                    }
                }
            }
        }
        return $array;
    }

    public function getOnlineFeeCollectionReport($start_date, $end_date)
    {
        $this->db->select('`student_fees_deposite`.*,students.firstname,students.middlename,students.lastname,student_session.class_id,classes.class,sections.section,student_session.section_id,student_session.student_id,`fee_groups`.`name`, `feetype`.`type`, `feetype`.`code`,feetype.is_system,student_fees_master.student_session_id,students.admission_no')->from('student_fees_deposite');
        $this->db->join('fee_groups_feetype', 'fee_groups_feetype.id = student_fees_deposite.fee_groups_feetype_id');
        $this->db->join('fee_groups', 'fee_groups.id = fee_groups_feetype.fee_groups_id');
        $this->db->join('feetype', 'feetype.id = fee_groups_feetype.feetype_id');
        $this->db->join('student_fees_master', 'student_fees_master.id=student_fees_deposite.student_fees_master_id');
        $this->db->join('student_session', 'student_session.id= student_fees_master.student_session_id');
        $this->db->join('classes', 'classes.id= student_session.class_id');
        $this->db->join('sections', 'sections.id= student_session.section_id');
        $this->db->join('students', 'students.id=student_session.student_id');
        $this->db->where('student_session.session_id', $this->current_session);
        $this->db->order_by('student_fees_deposite.id');

        $query        = $this->db->get();
        $result_value = $query->result();
        $module = $this->module_model->getPermissionByModulename('transport');
        if ($module['is_active']) {
            $this->db->select('`student_fees_deposite`.*,students.firstname,students.middlename,students.lastname,student_session.class_id,classes.class,sections.section,student_session.section_id,student_session.student_id,"Transport Fees" as name, "Transport Fees" as `type`, "" as `code`,0 as is_system,student_transport_fees.student_session_id,students.admission_no')->from('student_fees_deposite');

            $this->db->join('student_transport_fees', 'student_transport_fees.id = `student_fees_deposite`.`student_transport_fee_id`');
            $this->db->join('transport_feemaster', '`student_transport_fees`.`transport_feemaster_id` = `transport_feemaster`.`id`');
            $this->db->join('student_session', 'student_session.id= `student_transport_fees`.`student_session_id`', 'INNER');
            $this->db->join('classes', 'classes.id= student_session.class_id');
            $this->db->join('sections', 'sections.id= student_session.section_id');
            $this->db->join('students', 'students.id=student_session.student_id');
            $this->db->where('student_session.session_id', $this->current_session);
            $this->db->order_by('student_fees_deposite.id', 'desc');

            $query1        = $this->db->get();
            $result_value1 = $query1->result();
        } else {
            $result_value1 = array();
        }
        if (empty($result_value)) {
            $result_value2 = $result_value1;
        } elseif (empty($result_value1)) {
            $result_value2 = $result_value;
        } else {
            $result_value2 = array_merge($result_value, $result_value1);
        }
        $return_array = array();
        if (!empty($result_value2)) {
            $st_date = strtotime($start_date);
            $ed_date = strtotime($end_date);
			 
            foreach ($result_value2 as $key => $value) {
                $return = $this->findOnlineObjectById($value, $st_date, $ed_date);
				
                if (!empty($return)) {

                    foreach ($return as $r_key => $r_value) {
                        $a['id']                     = $value->id;
                        $a['student_fees_master_id'] = $value->student_fees_master_id;
                        $a['fee_groups_feetype_id']  = $value->fee_groups_feetype_id;
                        $a['firstname']              = $value->firstname;
                        $a['middlename']             = $value->middlename;
                        $a['lastname']               = $value->lastname;
                        $a['class_id']               = $value->class_id;
                        $a['class']                  = $value->class;
                        $a['section']                = $value->section;
                        $a['section_id']             = $value->section_id;
                        $a['student_id']             = $value->student_id;
                        $a['name']                   = $value->name;
                        $a['type']                   = $value->type;
                        $a['code']                   = $value->code;
                        $a['student_session_id']     = $value->student_session_id;
                        $a['admission_no']           = $value->admission_no;
                        $a['amount']                 = $r_value->amount;
                        $a['date']                   = $r_value->date;
                        $a['amount_discount']        = $r_value->amount_discount;
                        $a['amount_fine']            = $r_value->amount_fine;
                        $a['description']            = $r_value->description;
                        $a['payment_mode']           = $r_value->payment_mode;
                        $a['payment_description']    = $r_value->description;						
                        $a['inv_no']                 = $r_value->inv_no;
                        $a['received_by']            = $r_value->received_by;
                        $a['is_system']              = $value->is_system;
                        $a['received_byname']        = $this->staff_model->get_StaffNameById($r_value->received_by);
                        $return_array[]              = $a;
                    }
                }
            }
        }

        return $return_array;
    }

    public function getFeesAwaiting($start_date, $end_date)
    {
        $sql    = "SELECT student_fees_master.*,fee_session_groups.fee_groups_id,fee_session_groups.session_id,fee_groups.name,fee_groups.is_system,fee_groups_feetype.amount as `fee_amount`,fee_groups_feetype.id as fee_groups_feetype_id,student_fees_deposite.amount_detail,students.firstname,students.middlename,students.is_active FROM `student_fees_master` INNER JOIN fee_session_groups on fee_session_groups.id=student_fees_master.fee_session_group_id INNER JOIN student_session on student_session.id=student_fees_master.student_session_id INNER JOIN students on students.id=student_session.student_id inner join fee_groups on fee_groups.id=fee_session_groups.fee_groups_id INNER JOIN fee_groups_feetype on fee_groups.id=fee_groups_feetype.fee_groups_id LEFT JOIN student_fees_deposite on student_fees_deposite.student_fees_master_id=student_fees_master.id and student_fees_deposite.fee_groups_feetype_id=fee_groups_feetype.id WHERE student_session.session_id='" . $this->current_session . "' and  fee_session_groups.session_id='" . $this->current_session . "' and fee_groups_feetype.due_date BETWEEN '" . $start_date . "' and '" . $end_date . "' and students.is_active='yes' order by fee_groups_feetype.due_date asc";
        $query  = $this->db->query($sql);
        $result = $query->result();

        return $result;
    }

    public function getCurrentSessionStudentFees()
    {
        $sql = "SELECT student_fees_master.*,fee_session_groups.fee_groups_id,fee_session_groups.session_id,fee_groups.name,fee_groups.is_system,fee_groups_feetype.amount as `fee_amount`,fee_groups_feetype.id as fee_groups_feetype_id,student_fees_deposite.id as `student_fees_deposite_id`,student_fees_deposite.amount_detail,students.admission_no , students.roll_no,students.admission_date,students.firstname,students.middlename,  students.lastname,students.father_name,students.image, students.mobileno, students.email ,students.state ,   students.city , students.pincode ,students.is_active,classes.class,sections.section 
        FROM `student_fees_master` 
        INNER JOIN fee_session_groups on fee_session_groups.id=student_fees_master.fee_session_group_id 
        INNER JOIN student_session on student_session.id=student_fees_master.student_session_id 
        INNER JOIN students on students.id=student_session.student_id 
        INNER JOIN classes on student_session.class_id=classes.id 
        INNER JOIN sections on sections.id=student_session.section_id 
        INNER JOIN fee_groups on fee_groups.id=fee_session_groups.fee_groups_id 
        INNER JOIN fee_groups_feetype on fee_groups.id=fee_groups_feetype.fee_groups_id 
        LEFT JOIN student_fees_deposite on student_fees_deposite.student_fees_master_id=student_fees_master.id and student_fees_deposite.fee_groups_feetype_id=fee_groups_feetype.id 
        WHERE student_session.session_id='" . $this->current_session . "' and  fee_session_groups.session_id='" . $this->current_session . "'";
    
        $query  = $this->db->query($sql);
        $result_value = $query->result();
    
        $module = $this->module_model->getPermissionByModulename('transport');
        if ($module['is_active']) {
            $this->db->select('`student_fees_deposite`.*,student_fees_deposite.id as `student_fees_deposite_id`,students.firstname,students.middlename,students.lastname,student_session.class_id,classes.class,sections.section,student_session.section_id,student_session.student_id,"Transport Fees" as name, "Transport Fees" as `type`, "" as `code`,0 as is_system,student_transport_fees.student_session_id,students.admission_no')
                ->from('student_fees_deposite')
                ->join('student_transport_fees', 'student_transport_fees.id = `student_fees_deposite`.`student_transport_fee_id`')
                ->join('transport_feemaster', '`student_transport_fees`.`transport_feemaster_id` = `transport_feemaster`.`id`')
                ->join('student_session', 'student_session.id= `student_transport_fees`.`student_session_id`', 'INNER')
                ->join('classes', 'classes.id= student_session.class_id')
                ->join('sections', 'sections.id= student_session.section_id')
                ->join('students', 'students.id=student_session.student_id')
                ->where('student_session.session_id', $this->current_session)
                ->order_by('student_fees_deposite.id', 'desc');
    
            $query1        = $this->db->get();
            $result_value1 = $query1->result();
        } else {
            $result_value1 = array();
        }
    
        // Merge and filter where amount_detail status != 'cancelled'
        $merged_results = array_merge($result_value, $result_value1);
        $filtered_results = [];
    
        foreach ($merged_results as $item) {
            $filtered_item = $item;
        
            if (!empty($item->amount_detail) && $item->amount_detail !== '0') {
                $details = json_decode($item->amount_detail, true);
        
                if (is_array($details)) {
                    // Keep only entries where status is NOT 'cancelled'
                    $valid_details = [];
        
                    foreach ($details as $entry) {
                        if (!isset($entry['status']) || strtolower($entry['status']) !== 'cancelled') {
                            $valid_details[] = $entry;
                        }
                    }
        
                    // Only include the item if there is at least one valid entry
                    if (count($valid_details) > 0) {
                        $filtered_item->amount_detail = json_encode($valid_details);
                        $filtered_results[] = $filtered_item;
                    }
                } else {
                    // If amount_detail is not valid JSON, skip the record
                    continue;
                }
            } else {
                // Include records with empty amount_detail
                $filtered_results[] = $item;
            }
        }



    
        return $filtered_results;
    }
    
    
    public function getCurrentSessionStudentFeesnew()
    {
        $sql = "SELECT student_fees_master.*,fee_session_groups.fee_groups_id,fee_session_groups.session_id,fee_groups.name,fee_groups.is_system,fee_groups_feetype.amount as `fee_amount`,fee_groups_feetype.id as fee_groups_feetype_id,student_fees_deposite.id as `student_fees_deposite_id`,student_fees_deposite.amount_detail,students.admission_no , students.roll_no,students.admission_date,students.firstname,students.middlename,  students.lastname,students.father_name,students.image, students.mobileno, students.email ,students.state ,   students.city , students.pincode ,students.is_active,classes.class,sections.section 
        FROM `student_fees_master` 
        INNER JOIN fee_session_groups on fee_session_groups.id=student_fees_master.fee_session_group_id 
        INNER JOIN student_session on student_session.id=student_fees_master.student_session_id 
        INNER JOIN students on students.id=student_session.student_id 
        INNER JOIN classes on student_session.class_id=classes.id 
        INNER JOIN sections on sections.id=student_session.section_id 
        INNER JOIN fee_groups on fee_groups.id=fee_session_groups.fee_groups_id 
        INNER JOIN fee_groups_feetype on fee_groups.id=fee_groups_feetype.fee_groups_id 
        LEFT JOIN student_fees_deposite on student_fees_deposite.student_fees_master_id=student_fees_master.id and student_fees_deposite.fee_groups_feetype_id=fee_groups_feetype.id 
        WHERE student_session.session_id='" . $this->current_session . "' and  fee_session_groups.session_id='" . $this->current_session . "'";
    
        $query  = $this->db->query($sql);
        $result_value = $query->result();
    
        $module = $this->module_model->getPermissionByModulename('transport');
        if ($module['is_active']) {
            $this->db->select('`student_fees_deposite`.*,student_fees_deposite.id as `student_fees_deposite_id`,students.firstname,students.middlename,students.lastname,student_session.class_id,classes.class,sections.section,student_session.section_id,student_session.student_id,"Transport Fees" as name, "Transport Fees" as `type`, "" as `code`,0 as is_system,student_transport_fees.student_session_id,students.admission_no')
                ->from('student_fees_deposite')
                ->join('student_transport_fees', 'student_transport_fees.id = `student_fees_deposite`.`student_transport_fee_id`')
                ->join('transport_feemaster', '`student_transport_fees`.`transport_feemaster_id` = `transport_feemaster`.`id`')
                ->join('student_session', 'student_session.id= `student_transport_fees`.`student_session_id`', 'INNER')
                ->join('classes', 'classes.id= student_session.class_id')
                ->join('sections', 'sections.id= student_session.section_id')
                ->join('students', 'students.id=student_session.student_id')
                ->where('student_session.session_id', $this->current_session)
                ->order_by('student_fees_deposite.id', 'desc');
    
            $query1        = $this->db->get();
            $result_value1 = $query1->result();
        } else {
            $result_value1 = array();
        }
    
        // Merge and filter where amount_detail status != 'cancelled'
        $merged_results = array_merge($result_value, $result_value1);
        $filtered_results = [];
    
        foreach ($merged_results as $item) {
            $filtered_item = $item;
        
            if (!empty($item->amount_detail) && $item->amount_detail !== '0') {
                $details = json_decode($item->amount_detail, true);
        
                if (is_array($details)) {
                    // Keep only entries where status is NOT 'cancelled'
                    $valid_details = [];
        
                    foreach ($details as $entry) {
                        if (!isset($entry['status']) || strtolower($entry['status']) !== 'cancelled') {
                            $valid_details[] = $entry;
                        }
                    }
        
                    // Only include the item if there is at least one valid entry
                    if (count($valid_details) > 0) {
                        $filtered_item->amount_detail = json_encode($valid_details);
                        $filtered_results[] = $filtered_item;
                    }
                } else {
                    // If amount_detail is not valid JSON, skip the record
                    continue;
                }
            } else {
                // Include records with empty amount_detail
                $filtered_results[] = $item;
            }
        }

        return $filtered_results;
    }
    


    public function getFeesDepositeByIdArray($id_array = array())
    {
        $id_implode = $imp = "'" . implode("','", $id_array) . "'";
      
        $sql = "SELECT student_fees_master.*,fee_session_groups.fee_groups_id,fee_session_groups.session_id,fee_groups.name,fee_groups.is_system,fee_groups_feetype.amount as `fee_amount`,fee_groups_feetype.id as fee_groups_feetype_id, feetype.type as feetype,student_fees_deposite.id as `student_fees_deposite_id`,student_fees_deposite.amount_detail,students.admission_no , students.roll_no,students.admission_date,students.firstname,students.middlename,  students.lastname,students.father_name,students.image, students.mobileno, students.email ,students.state ,   students.city , students.pincode ,students.is_active,classes.class,sections.section FROM `student_fees_master` INNER JOIN fee_session_groups on fee_session_groups.id=student_fees_master.fee_session_group_id INNER JOIN student_session on student_session.id=student_fees_master.student_session_id INNER JOIN students on students.id=student_session.student_id inner join classes on student_session.class_id=classes.id INNER JOIN sections on sections.id=student_session.section_id inner join fee_groups on fee_groups.id=fee_session_groups.fee_groups_id INNER JOIN fee_groups_feetype on fee_groups.id=fee_groups_feetype.fee_groups_id
            INNER JOIN feetype on fee_groups_feetype.feetype_id=feetype.id
            JOIN student_fees_deposite on student_fees_deposite.student_fees_master_id=student_fees_master.id and student_fees_deposite.fee_groups_feetype_id=fee_groups_feetype.id WHERE student_session.session_id='" . $this->current_session . "' and  fee_session_groups.session_id='" . $this->current_session . "' and student_fees_deposite.id in (" . $id_implode . ")";

        $query  = $this->db->query($sql);
        $result_value = $query->result();
        $module = $this->module_model->getPermissionByModulename('transport');
        if ($module['is_active']) {
            $this->db->select('`student_fees_deposite`.*,student_fees_deposite.id as `student_fees_deposite_id`,students.firstname,students.middlename,students.lastname,student_session.class_id,classes.class,sections.section,student_session.section_id,student_session.student_id,"Transport Fees" as name, "Transport Fees" as `type`, "" as `code`,0 as is_system,student_transport_fees.student_session_id,students.admission_no,students.father_name')->from('student_fees_deposite');

            $this->db->join('student_transport_fees', 'student_transport_fees.id = `student_fees_deposite`.`student_transport_fee_id`');
            $this->db->join('transport_feemaster', '`student_transport_fees`.`transport_feemaster_id` = `transport_feemaster`.`id`');
            $this->db->join('student_session', 'student_session.id= `student_transport_fees`.`student_session_id`', 'INNER');
            $this->db->join('classes', 'classes.id= student_session.class_id');
            $this->db->join('sections', 'sections.id= student_session.section_id');
            $this->db->join('students', 'students.id=student_session.student_id');

            $this->db->where('student_session.session_id', $this->current_session);
            $this->db->where_in('student_fees_deposite.id', $id_array);
			$query1        = $this->db->get();
            $result_value1 = $query1->result();
        } else {
            $result_value1 = array();
        }
        if (empty($result_value)) {
            $result_value2 = $result_value1;
        } elseif (empty($result_value1)) {
            $result_value2 = $result_value;
        } else {
            $result_value2 = array_merge($result_value, $result_value1);
        }
        
        // for revert amount skip
        $final_results = array_merge($result_value, $result_value1);
        $filtered_results = [];
        
        foreach ($final_results as $record) {
            if (!empty($record->amount_detail)) {
                $decoded = json_decode($record->amount_detail, true);
                $filtered_detail = [];
        
                foreach ($decoded as $key => $entry) {
                    if (!isset($entry['status']) || strtolower($entry['status']) !== 'cancelled') {
                        $filtered_detail[$key] = $entry;
                    }
                }
        
                // If at least one non-cancelled entry exists, update amount_detail
                if (!empty($filtered_detail)) {
                    $record->amount_detail = json_encode($filtered_detail);
                    $filtered_results[] = $record;
                }
            } else {
                // Include record if amount_detail is empty (assume not cancelled)
                $filtered_results[] = $record;
            }
        }

        return $filtered_results;

        // return $result_value2;
    }
    
    
    
    public function getFeesDepositeByIdArraynew($id_array = array())
    {
        $id_implode = $imp = "'" . implode("','", $id_array) . "'";
      
        $sql = "SELECT student_fees_master.*,fee_session_groups.fee_groups_id,fee_session_groups.session_id,fee_groups.name,fee_groups.is_system,fee_groups_feetype.amount as `fee_amount`,fee_groups_feetype.id as fee_groups_feetype_id, feetype.type as feetype,student_fees_deposite.id as `student_fees_deposite_id`,student_fees_deposite.amount_detail,students.admission_no , students.roll_no,students.admission_date,students.firstname,students.middlename,  students.lastname,students.father_name,students.image, students.mobileno, students.email ,students.state ,   students.city , students.pincode ,students.is_active,classes.class,sections.section FROM `student_fees_master` INNER JOIN fee_session_groups on fee_session_groups.id=student_fees_master.fee_session_group_id INNER JOIN student_session on student_session.id=student_fees_master.student_session_id INNER JOIN students on students.id=student_session.student_id inner join classes on student_session.class_id=classes.id INNER JOIN sections on sections.id=student_session.section_id inner join fee_groups on fee_groups.id=fee_session_groups.fee_groups_id INNER JOIN fee_groups_feetype on fee_groups.id=fee_groups_feetype.fee_groups_id
            INNER JOIN feetype on fee_groups_feetype.feetype_id=feetype.id
            JOIN student_fees_deposite on student_fees_deposite.student_fees_master_id=student_fees_master.id and student_fees_deposite.fee_groups_feetype_id=fee_groups_feetype.id WHERE student_session.session_id='" . $this->current_session . "' and  fee_session_groups.session_id='" . $this->current_session . "' and student_fees_deposite.id in (" . $id_implode . ")";

        $query  = $this->db->query($sql);
        $result_value = $query->result();
        $module = $this->module_model->getPermissionByModulename('transport');
        
        if ($module['is_active']) {
            $this->db->select('`student_fees_deposite`.*,student_fees_deposite.id as `student_fees_deposite_id`,students.firstname,students.middlename,students.lastname,student_session.class_id,classes.class,sections.section,student_session.section_id,student_session.student_id,"Transport Fees" as name, "Transport Fees" as `type`, "" as `code`,0 as is_system,student_transport_fees.student_session_id,students.admission_no,students.father_name')->from('student_fees_deposite');

            $this->db->join('student_transport_fees', 'student_transport_fees.id = `student_fees_deposite`.`student_transport_fee_id`');
            $this->db->join('transport_feemaster', '`student_transport_fees`.`transport_feemaster_id` = `transport_feemaster`.`id`');
            $this->db->join('student_session', 'student_session.id= `student_transport_fees`.`student_session_id`', 'INNER');
            $this->db->join('classes', 'classes.id= student_session.class_id');
            $this->db->join('sections', 'sections.id= student_session.section_id');
            $this->db->join('students', 'students.id=student_session.student_id');

            $this->db->where('student_session.session_id', $this->current_session);
            $this->db->where_in('student_fees_deposite.id', $id_array);
            $query1        = $this->db->get();
            $result_value1 = $query1->result();
        } else {
            $result_value1 = array();
        }
        
        if (empty($result_value)) {
            $result_value2 = $result_value1;
        } elseif (empty($result_value1)) {
            $result_value2 = $result_value;
        } else {
            $result_value2 = array_merge($result_value, $result_value1);
        }
        
        // for revert amount skip
        $final_results = array_merge($result_value, $result_value1);
        $filtered_results = [];
        
        foreach ($final_results as $record) {
            
            // Fix 1: Skip the record if 'fee_amount' is present but completely blank/empty
            if (property_exists($record, 'fee_amount') && trim($record->fee_amount) === '') {
                continue;
            }

            if (!empty($record->amount_detail)) {
                $decoded = json_decode($record->amount_detail, true);
                $filtered_detail = [];
        
                foreach ($decoded as $key => $entry) {
                    $is_cancelled = (isset($entry['status']) && strtolower($entry['status']) === 'cancelled');
                    
                    // Fix 2: Skip entries where amount is 0 (e.g., your discount-only entries)
                    $is_zero_amount = (isset($entry['amount']) && $entry['amount'] == 0);

                    if (!$is_cancelled && !$is_zero_amount) {
                        $filtered_detail[$key] = $entry;
                    }
                }
        
                // If at least one valid entry exists, update amount_detail
                if (!empty($filtered_detail)) {
                    $record->amount_detail = json_encode($filtered_detail);
                    $filtered_results[] = $record;
                }
            } else {
                // Include record if amount_detail is empty (assume not cancelled)
                $filtered_results[] = $record;
            }
        }

        return $filtered_results;
    }

    public function getStudentDueFeeTypesByDate($date, $class_id = null, $section_id = null)
    {
        $where_condition = array();
        if ($class_id != null) {
            $where_condition[] = " AND student_session.class_id=" . $class_id;
        }
        if ($section_id != null) {
            $where_condition[] = "student_session.section_id=" . $section_id;
        }
        $where_condition_string = implode(" AND ", $where_condition);

        $sql = "SELECT student_fees_master.*,fee_session_groups.fee_groups_id,fee_session_groups.session_id,fee_groups.name,fee_groups.is_system,fee_groups_feetype.amount as `fee_amount`,fee_groups_feetype.id as fee_groups_feetype_id,student_fees_deposite.amount_detail,students.admission_no , students.roll_no,students.admission_date,students.firstname,students.middlename,  students.lastname,students.father_name,students.image, students.mobileno, students.email ,students.state ,   students.city , students.pincode ,students.is_active,classes.class,classes.id as class_id,sections.section,sections.id as section_id,students.id as student_id FROM `student_fees_master` INNER JOIN fee_session_groups on fee_session_groups.id=student_fees_master.fee_session_group_id INNER JOIN student_session on student_session.id=student_fees_master.student_session_id INNER JOIN students on students.id=student_session.student_id inner join classes on student_session.class_id=classes.id INNER JOIN sections on sections.id=student_session.section_id inner join fee_groups on fee_groups.id=fee_session_groups.fee_groups_id INNER JOIN fee_groups_feetype on fee_groups.id=fee_groups_feetype.fee_groups_id LEFT JOIN student_fees_deposite on student_fees_deposite.student_fees_master_id=student_fees_master.id and student_fees_deposite.fee_groups_feetype_id=fee_groups_feetype.id WHERE student_session.session_id='" . $this->current_session . "' and  fee_session_groups.session_id='" . $this->current_session . "' and students.is_active ='yes' and fee_groups_feetype.due_date <=" . $this->db->escape($date) . $where_condition_string;

        $query  = $this->db->query($sql);
        $result = $query->result();
        return $result;
    }
	
	public function getStudentTransportFees($student_session_id, $route_pickup_point_id)
    {
		$date               = date('Y-m-d');
        if ($student_session_id != NULL && $route_pickup_point_id != NULL) {
            $sql = "SELECT student_transport_fees.*,transport_feemaster.month,transport_feemaster.due_date ,route_pickup_point.fees,transport_feemaster.fine_amount, transport_feemaster.fine_type,transport_feemaster.fine_percentage,IFNULL(student_fees_deposite.id,0) as `student_fees_deposite_id`, IFNULL(student_fees_deposite.amount_detail,0) as `amount_detail` FROM `student_transport_fees` INNER JOIN transport_feemaster on transport_feemaster.id =student_transport_fees.transport_feemaster_id LEFT JOIN student_fees_deposite on student_fees_deposite.student_transport_fee_id=student_transport_fees.id INNER JOIN route_pickup_point on route_pickup_point.id = student_transport_fees.route_pickup_point_id  where student_transport_fees.student_session_id=" . $student_session_id . " and student_transport_fees.route_pickup_point_id=" . $route_pickup_point_id . " and transport_feemaster.due_date <=" . $this->db->escape($date) . " ORDER BY student_transport_fees.id asc";
            $query = $this->db->query($sql);
            return $query->result();
        }
        return false;
    }
	
	public function getStudentTransportFeesByStudentSessionId($student_session_id, $route_pickup_point_id)
    {		 
        if ($student_session_id != NULL && $route_pickup_point_id != NULL) {
            $sql = "SELECT student_transport_fees.*,transport_feemaster.month,transport_feemaster.due_date ,route_pickup_point.fees,transport_feemaster.fine_amount, transport_feemaster.fine_type,transport_feemaster.fine_percentage,IFNULL(student_fees_deposite.id,0) as `student_fees_deposite_id`, IFNULL(student_fees_deposite.amount_detail,0) as `amount_detail` FROM `student_transport_fees` INNER JOIN transport_feemaster on transport_feemaster.id =student_transport_fees.transport_feemaster_id LEFT JOIN student_fees_deposite on student_fees_deposite.student_transport_fee_id=student_transport_fees.id INNER JOIN route_pickup_point on route_pickup_point.id = student_transport_fees.route_pickup_point_id  where student_transport_fees.student_session_id=" . $student_session_id . " and student_transport_fees.route_pickup_point_id=" . $route_pickup_point_id . " ORDER BY student_transport_fees.id asc";
            $query = $this->db->query($sql);
            return $query->result();
        }
        return false;
    }

    public function studentDepositByFeeGroupFeeTypeArray($student_session_id, $fee_type_array)
    {
        $fee_groups_feetype_ids = implode(', ', $fee_type_array);
        $sql = "SELECT fee_groups_feetype.*,student_fees_master.student_session_id,student_fees_master.amount as `previous_amount`,student_fees_master.is_system,student_fees_master.id as student_fees_master_id,feetype.code,feetype.type, IFNULL(student_fees_deposite.id,0) as `student_fees_deposite_id`,student_fees_deposite.amount_detail,fee_groups.name as `fee_group_name` FROM `fee_groups_feetype` INNER join student_fees_master on student_fees_master.fee_session_group_id=fee_groups_feetype.fee_session_group_id INNER JOIN feetype on feetype.id=fee_groups_feetype.feetype_id INNER JOIN fee_groups on fee_groups.id=fee_groups_feetype.fee_groups_id LEFT JOIN student_fees_deposite on student_fees_deposite.student_fees_master_id=student_fees_master.id and student_fees_deposite.fee_groups_feetype_id=fee_groups_feetype.id WHERE fee_groups_feetype.id in (" . $fee_groups_feetype_ids . ") and student_fees_master.student_session_id=" . $this->db->escape($student_session_id) . "  order by fee_groups_feetype.due_date asc";
        $query                  = $this->db->query($sql);
        return $query->result();
    }

    public function fees_reminder($date, $fee_groups_feetype, $student_session)
    {
        $sql = "SELECT fee_groups_feetype.*,student_fees_master.id as `student_fees_master_id`,student_fees_master.student_session_id,IFNULL(student_fees_deposite.id,0) as `student_fees_deposite_id`,student_fees_deposite.amount_detail,feetype.code,feetype.type FROM `fee_groups_feetype` INNER join student_fees_master on student_fees_master.fee_session_group_id=fee_groups_feetype.fee_session_group_id LEFT JOIN student_fees_deposite on student_fees_deposite.student_fees_master_id=student_fees_master.id and student_fees_deposite.fee_groups_feetype_id =fee_groups_feetype.id INNER JOIN feetype on feetype.id=fee_groups_feetype.feetype_id INNER JOIN fee_groups on fee_groups.id=fee_groups_feetype.fee_groups_id WHERE session_id=" . $this->current_session . " and due_date < '" . $date . "' and fee_groups_feetype.id not in " . $fee_groups_feetype . " AND student_fees_master.student_session_id in " . $student_session . " order by student_fees_master.student_session_id desc";

        $query  = $this->db->query($sql);
        return $query->result();
    }

      //**** fees master ****//
    public function unassignfees($fee_session_groups_id, $fee_groups_id, $student_session_id){

        $this->db->where('id', $fee_groups_id);        
        $this->db->delete('fee_groups');

        $this->db->where('id', $fee_session_groups_id);        
        $this->db->delete('fee_session_groups');        
        
        $this->db->where('student_session_id', $student_session_id);        
        $this->db->delete('feetype');   
        
    }
	
    // fees master fees collectiion
    public function get_cumulative_fine_amount($fee_groups_feetype_id)
    {
        $query  = $this->db->query("SELECT cumulative_fine.*,fee_groups_feetype.fine_per_day FROM `cumulative_fine` 
            left join fee_groups_feetype on fee_groups_feetype.id=cumulative_fine.fee_groups_feetype_id
            WHERE `fee_groups_feetype_id`=$fee_groups_feetype_id");
        $result = $query->result();
        return $result;
    }
    
    
    // student college fee master queries
    
    
    public function searchAssignFeeByClassSectionCollage($class_id = null, $section_id = null, $fee_head_course_id = null, $category = null, $gender = null, $rte = null,$course_id= null)
    {
        $sql = "SELECT IFNULL(student_fees_master.id, '0') as student_fees_master_id,classes.id AS class_id,"
        . " student_session.id as student_session_id, students.id, "
        . "classes.class, sections.id AS section_id, sections.section, "
        . "students.id, students.admission_no, students.roll_no,"
        . " students.admission_date, students.firstname, students.middlename,students.lastname,"
        . " students.image, students.mobileno, students.email, students.state,"
        . " students.city, students.pincode, students.religion, students.dob, "
        . "students.current_address, students.permanent_address,"
        . " IFNULL(students.category_id, 0) as category_id,"
        . " IFNULL(categories.category, '') as category,"
        . " students.adhar_no, students.samagra_id,"
        . " students.bank_account_no, students.bank_name, students.ifsc_code,"
        . " students.guardian_name, students.guardian_relation, students.guardian_phone,"
        . " students.guardian_address, students.is_active, students.created_at,"
        . " students.updated_at, students.father_name, students.rte,"
        . " students.gender FROM students JOIN student_session "
        . "ON student_session.student_id = students.id JOIN classes "
        . "ON student_session.class_id = classes.id JOIN sections "
        . "ON sections.id = student_session.section_id LEFT JOIN categories "
        . "ON students.category_id = categories.id LEFT JOIN student_fees_master on"
        . " student_fees_master.student_session_id=student_session.id"
        . " AND student_fees_master.fee_head_course_id=" . $this->db->escape($fee_head_course_id)
        . "WHERE student_session.session_id =  " . $this->current_session
            . " and students.is_active =  'yes'";

        if ($course_id != null) {
            $sql .= " AND student_session.course_id = " . $this->db->escape($course_id);
        }
        if ($class_id != null) {
            $sql .= " AND student_session.class_id = " . $this->db->escape($class_id);
        }
        if ($section_id != null) {
            $sql .= " AND student_session.section_id =" . $this->db->escape($section_id);
        }
        if ($category != null) {
            $sql .= " AND students.category_id =" . $this->db->escape($category);
        }
        if ($gender != null) {
            $sql .= " AND students.gender =" . $this->db->escape($gender);
        }
        if ($rte != null) {
            $sql .= " AND students.rte =" . $this->db->escape($rte);
        }
        $sql .= " ORDER BY students.id";

        $query = $this->db->query($sql);
        return $query->result_array();
    }
    
    
    public function add_feemaster_collage($data)
    {

        $this->db->where('student_session_id', $data['student_session_id']);
        $this->db->where('fee_head_course_id', $data['fee_head_course_id']);
        $q = $this->db->get('student_fees_master_collage');

        if ($q->num_rows() > 0) {
            return $q->row()->id;
        } else {
            $this->db->insert('student_fees_master_collage', $data);
            return $this->db->insert_id();
        }
    }
    
    public function selectFeemaster($fee_master_id)
    {

        $this->db->where('id', $fee_master_id);
        $q      = $this->db->get('student_fees_master');
        $result = $q->row();
        return $result;
    }


    public function getStudentFeesReverted($student_session_id)
    {
        // Explicitly specify the base table to avoid ambiguity
        $this->db->from('revert_fees_request');
        
        // Select the columns
        $this->db->select('revert_fees_request.*');
        
        // Where conditions
        $this->db->where('revert_fees_request.student_session_id', $student_session_id);
        $this->db->where('revert_fees_request.status', 'approved');
        
        
        
        
        // Execute the query
        $q = $this->db->get();
        
        // Return the result as an array
        $result = $q->result_array();
        return $result;
    }

    public function checkStudentFeesReverted($invoice_id,$sub_invoice_id)
    {
        // Explicitly specify the base table to avoid ambiguity
        $this->db->from('revert_fees_request');
        
        // Select the columns
        $this->db->select('revert_fees_request.*');
        
        // Where conditions
        // $this->db->where('revert_fees_request.student_session_id', $student_session_id);
        $this->db->where('revert_fees_request.sub_invoice', $sub_invoice_id);
        $this->db->where('revert_fees_request.invoice_id', $invoice_id);
        $this->db->where('revert_fees_request.status', 'approved');
        
        
        
        
        // Execute the query
        $q = $this->db->get();
        
        // Return the result as an array
        $result = $q->result();
        return $result;
    }
    
    public function deletecollege($fee_head_course_id, $array)
    {
        
        $this->db->trans_start(); # Starting Transaction
        $this->db->trans_strict(false); # See Note 01. If you wish can remove as well
        //=======================Code Start===========================
        $this->db->where('fee_head_course_id', $fee_head_course_id);
        $this->db->where_in('student_session_id', $array);
        $this->db->delete('student_fees_master');
        $message   = DELETE_RECORD_CONSTANT . " On  student fees master " . $fee_head_course_id;
        $action    = "Delete";
        $record_id = $fee_head_course_id;
        $this->log($message, $record_id, $action);
        //======================Code End==============================
        $this->db->trans_complete(); # Completing transaction
        /* Optional */
        if ($this->db->trans_status() === false) {
            # Something went wrong.
            $this->db->trans_rollback();
            return false;
        } else {
            //return $return_value;
        }
    }
    
    public function getStudentFeesTest($student_session_id)
    {
        $sql    = "SELECT `student_fees_master`.* FROM `student_fees_master`   WHERE `student_session_id` = " . $student_session_id . " ORDER BY `student_fees_master`.`id`";
        $query  = $this->db->query($sql);
        $result = $query->result();
        // print_r($result); die();
        if (!empty($result)) {
            foreach ($result as $result_key => $result_value) {

                $fee_session_group_id   = $result_value->fee_session_group_id;
                $fee_head_course_id   = $result_value->fee_head_course_id;
                
                $student_fees_master_id = $result_value->id;
                if ($fee_head_course_id!=0 || $fee_head_course_id!=null ) {
                    $result_value->fees     = $this->getDueFeeByFeeHeadCourse($fee_head_course_id, $student_fees_master_id);
                }else{
                    $result_value->fees     = $this->getDueFeeByFeeSessionGroup($fee_session_group_id, $student_fees_master_id);
                }
                
                $result_value->revert_fees     = $this->getStudentFeesReverted($student_session_id);
                

                if ($result_value->is_system != 0) {
                    $result_value->fees[0]->amount = $result_value->amount;
                }
            }
        }

        return $result;
    }
    
    public function getStudentBalanceFees($student_session_id, $search_type = null, $feetype_id = null)
    {

        $sql    = "SELECT `student_fees_master`.*,fee_groups.name FROM `student_fees_master` INNER JOIN fee_session_groups on student_fees_master.fee_session_group_id=fee_session_groups.id INNER JOIN fee_groups on fee_groups.id=fee_session_groups.fee_groups_id  WHERE `student_session_id` = " . $student_session_id . " ORDER BY `student_fees_master`.`id`";
            
            $query  = $this->db->query($sql);
            $result = $query->result();

            if (!empty($result)) {
                foreach ($result as $result_key => $result_value) {

                    $fee_session_group_id   = $result_value->fee_session_group_id;
                    $student_fees_master_id = $result_value->id;
                    $feesdata     = $this->getDueBalanceFeeByFeeSessionGroup($fee_session_group_id, $student_fees_master_id,$feetype_id);
                    
                    if(!empty($feesdata)){
                        
                        $result_value->fees = $feesdata;
                    }
                    
                   if(!empty($feesdata)){
                    if ($result_value->is_system != 0) {
                        $result_value->fees[0]->amount = $result_value->amount;
                    }
                   }
                }
            }



            return $result;

    }
    
    public function getDueFeeByFeeHeadCourse($fee_head_course_id, $student_fees_master_id)
    {
        $sql = "SELECT student_fees_master.*,fee_head_course.fee_type_id,fee_head_course.amount,feetype.code,feetype.type, IFNULL(student_fees_deposite.id,0) as `student_fees_deposite_id`, IFNULL(student_fees_deposite.amount_detail,0) as `amount_detail` FROM `student_fees_master` INNER JOIN fee_head_course on fee_head_course.id=student_fees_master.fee_head_course_id INNER JOIN feetype on feetype.id=fee_head_course.fee_type_id LEFT JOIN student_fees_deposite on student_fees_deposite.student_fees_master_id=student_fees_master.id and student_fees_deposite.fee_groups_feetype_id=fee_head_course.id WHERE student_fees_master.fee_head_course_id =" . $fee_head_course_id . " and student_fees_master.id=" . $student_fees_master_id . " order by fee_head_course.id ASC";

        $query = $this->db->query($sql);
        $result1= $query->result();

       
        return $result1;
    }
    
    public function getDueBalanceFeeByFeeSessionGroup($fee_session_groups_id, $student_fees_master_id, $feetype_id)
    {
        // Start the SQL query to fetch the due balance fees
        $sql = "SELECT student_fees_master.*, 
                       fee_groups_feetype.id as `fee_groups_feetype_id`, 
                       fee_groups_feetype.amount, 
                       fee_groups_feetype.due_date, 
                       fee_groups_feetype.fine_amount, 
                       fee_groups_feetype.fee_groups_id, 
                       fee_groups.name, 
                       fee_groups_feetype.feetype_id, 
                       feetype.code, 
                       feetype.type, 
                       IFNULL(student_fees_deposite.id, 0) as `student_fees_deposite_id`, 
                       IFNULL(student_fees_deposite.amount_detail, 0) as `amount_detail` 
                FROM `student_fees_master` 
                INNER JOIN fee_session_groups 
                    ON fee_session_groups.id = student_fees_master.fee_session_group_id 
                INNER JOIN fee_groups_feetype 
                    ON fee_groups_feetype.fee_session_group_id = fee_session_groups.id  
                INNER JOIN fee_groups 
                    ON fee_groups.id = fee_groups_feetype.fee_groups_id 
                INNER JOIN feetype 
                    ON feetype.id = fee_groups_feetype.feetype_id 
                LEFT JOIN student_fees_deposite 
                    ON student_fees_deposite.student_fees_master_id = student_fees_master.id 
                    AND student_fees_deposite.fee_groups_feetype_id = fee_groups_feetype.id 
                WHERE student_fees_master.fee_session_group_id = " . $fee_session_groups_id . " 
                    AND student_fees_master.id = " . $student_fees_master_id;

        // Add condition for feetype_id if it's provided
        if ($feetype_id != null) {
            $sql .= " AND fee_groups_feetype.feetype_id = " . (int) $feetype_id;
        }

        // Order the results by due date
        $sql .= " ORDER BY fee_groups_feetype.due_date ASC";

        // Execute the query
        $query = $this->db->query($sql);
        
        // Return the results

         $res=$query->result();

         // 
         
         return $res;
        
    }
    
    public function getBalanceFeeCollectionReport($start_date, $end_date, $feetype_id = null, $class_id = null, $section_id = null,$student_id = null)
    {
        $this->db->select('student_fees_deposite.*, students.firstname, students.middlename, students.lastname, student_session.class_id, classes.class, sections.section, student_session.section_id, student_session.student_id, fee_groups.name, feetype.type, feetype.code, student_fees_master.student_session_id')
            ->from('student_fees_deposite')
            ->join('fee_groups_feetype', 'fee_groups_feetype.id = student_fees_deposite.fee_groups_feetype_id')
            ->join('fee_groups', 'fee_groups.id = fee_groups_feetype.fee_groups_id')
            ->join('feetype', 'feetype.id = fee_groups_feetype.feetype_id')
            ->join('student_fees_master', 'student_fees_master.id = student_fees_deposite.student_fees_master_id')
            ->join('student_session', 'student_session.id = student_fees_master.student_session_id', 'left')
            ->join('classes', 'classes.id = student_session.class_id')
            ->join('sections', 'sections.id = student_session.section_id')
            ->join('students', 'students.id = student_session.student_id');

        if ($feetype_id != null) {
            $this->db->where('fee_groups_feetype.feetype_id', $feetype_id);
        }

        if ($class_id != null) {
            $this->db->where('classes.id', $class_id);
        }

        if ($section_id != null) {
            $this->db->where('sections.id', $section_id);
        }

        if ($student_id != null) {
            $this->db->where('students.id', $student_id);
        }

        $this->db->order_by('student_fees_deposite.fee_groups_feetype_id');
        $query = $this->db->get();
        $result_value = $query->result();
        $return_array = array();
        $totals = array(); // Array to hold totals for each fee_groups_feetype_id

        if (!empty($result_value)) {
            $st_date = strtotime($start_date);
            $ed_date = strtotime($end_date);

            foreach ($result_value as $key => $value) {
                
                    $return = $this->findObjectById($value, $st_date, $ed_date);
                

                if (!empty($return)) {
                    foreach ($return as $r_key => $r_value) {
                        $a['id'] = $value->id;
                        $a['student_fees_master_id'] = $value->student_fees_master_id;
                        $a['fee_groups_feetype_id'] = $value->fee_groups_feetype_id;
                        $a['firstname'] = $value->firstname;
                        $a['middlename'] = $value->middlename;
                        $a['lastname'] = $value->lastname;
                        $a['class_id'] = $value->class_id;
                        $a['class'] = $value->class;
                        $a['section'] = $value->section;
                        $a['section_id'] = $value->section_id;
                        $a['student_id'] = $value->student_id;
                        $a['name'] = $value->name;
                        $a['type'] = $value->type;
                        $a['code'] = $value->code;
                        $a['student_session_id'] = $value->student_session_id;
                        $a['amount'] = $r_value->amount;
                        $a['date'] = $r_value->date;
                        $a['amount_discount'] = $r_value->amount_discount;
                        $a['amount_fine'] = $r_value->amount_fine;
                        $a['description'] = $r_value->description;
                        $a['payment_mode'] = $r_value->payment_mode;
                        $a['inv_no'] = $r_value->inv_no;
                        $a['received_by'] = $r_value->received_by;

                        if (isset($r_value->received_by)) {
                            $a['received_by'] = $r_value->received_by;
                            $a['received_byname'] = $this->staff_model->get_StaffNameById($r_value->received_by);
                        } else {
                            $a['received_by'] = '';
                            $a['received_byname'] = array('name' => '', 'employee_id' => '', 'id' => '');
                        }

                        // Accumulate totals for each fee_groups_feetype_id
                        if (!isset($totals[$value->type])) {
                            $totals[$value->type] = 0;
                        }
                        $totals[$value->type] += $r_value->amount;

                        $return_array[] = $a;
                    }
                }
            }
        }

        // Add totals to the return array
        $return_array['totals'] = $totals;

        return $return_array;
    }
    
    public function getCollectionExpenseReport($start_date, $end_date, $feetype_id = null, $received_by = null, $group = null) {
        // First query to get data from student_fees_deposite and related tables
        // print_r($feetype_id); die();
        $this->db->select('student_fees_deposite.*,fee_groups.name, feetype.type, feetype.code, student_fees_master.student_session_id')
                 ->from('student_fees_deposite')
                 ->join('fee_groups_feetype', 'fee_groups_feetype.id = student_fees_deposite.fee_groups_feetype_id')
                 ->join('fee_groups', 'fee_groups.id = fee_groups_feetype.fee_groups_id')
                 ->join('feetype', 'feetype.id = fee_groups_feetype.feetype_id')
                 ->join('student_fees_master', 'student_fees_master.id = student_fees_deposite.student_fees_master_id');

        if ($feetype_id != null) {
            $this->db->where('fee_groups_feetype.feetype_id', $feetype_id);
        }

        $query1 = $this->db->get();
        $result1 = $query1->result_array();

        // Process result1 to extract date from amount_detail and filter records
        $processed_result1 = [];
        $st_date = strtotime($start_date);
        $ed_date = strtotime($end_date);
        foreach ($result1 as $record) {
            $amount_detail = json_decode($record['amount_detail'], true);
            if (is_array($amount_detail)) {
                foreach ($amount_detail as $detail) {
                    $detail_date = strtotime($detail['date']);
                    if ($detail_date >= $st_date && $detail_date <= $ed_date) {
                        $record['date'] = $detail['date'];
                        $record['amount'] = $detail['amount'];
                        $record['collect_type'] = 'RECIEPT';
                        $record['amount_discount'] = $detail['amount_discount'];
                        $record['amount_fine'] = $detail['amount_fine'];
                        $record['description'] = $detail['description'];
                        $record['payment_mode'] = $detail['payment_mode'];
                        $record['inv_no'] = $detail['inv_no'];
                        $record['received_by'] = $detail['received_by'];
                        $processed_result1[] = $record;
                    }
                }
            }
        }

        // Second query to get data from voucher_details
        $this->db->select('voucher_details.*, feetype.type as feetype_type')
                 ->from('voucher_details')
                 ->join('feetype', 'feetype.id = voucher_details.inc_head_id', 'left');

        if ($feetype_id != null) {
            $this->db->where('voucher_details.inc_head_id', $feetype_id);
        }

        $this->db->where('voucher_details.voucher_date >=', $start_date);
        $this->db->where('voucher_details.voucher_date <=', $end_date);

        $query2 = $this->db->get();
        $result2 = $query2->result_array();
        foreach ($result2 as &$row) {
        $row['collect_type'] = 'PAYMENT'; 
    }
    }
    
    public function getRevertFeeByInvoice($invoice_id, $sub_invoice_id,$student_session_id)
    {
        $this->db->from('revert_fees_request');
    
    // Select the columns
    $this->db->select('revert_fees_request.*');
    
    // Where conditions
    $this->db->where('revert_fees_request.invoice_id',$invoice_id);
    $this->db->where('revert_fees_request.sub_invoice',$sub_invoice_id);
    $this->db->where('revert_fees_request.student_session_id',$student_session_id);
    $this->db->where('revert_fees_request.status', 'approved');
    
    
    
    
    // Execute the query
    $q = $this->db->get();
    
    // Return the result as an array
    $result = $q->row();
    return $result;
    }
    
    public function updateFeeReceiptGeneretedDate($fee_groups_feetype_id, $fee_session_group_id, $fee_receipt_date)
    {
        $to_be_insert = array(
            'fee_receipt_date' => $fee_receipt_date,
        );
        $this->db->where('id', $fee_groups_feetype_id);
        $this->db->where('fee_session_group_id', $fee_session_group_id);
        $this->db->update('fee_groups_feetype', $to_be_insert);
    }
    
    
    
    public function getStudentFeesMasterAndGroups($student_session_id, $session_id, $fee_groups_id)
    {
        $sql    = "SELECT `student_fees_master`.*,fee_groups.name,fee_session_groups.fee_groups_id  FROM `student_fees_master` INNER JOIN fee_session_groups on student_fees_master.fee_session_group_id=fee_session_groups.id AND (fee_session_groups.session_id = " . $session_id . " AND fee_session_groups.fee_groups_id  = " . $fee_groups_id . ") INNER JOIN fee_groups on fee_groups.id=fee_session_groups.fee_groups_id  WHERE `student_session_id` = " . $student_session_id . " ORDER BY `student_fees_master`.`id`";

        $query  = $this->db->query($sql);
        $result = $query->result();
        return $result;
    }
    
    public function getStudentAdmissionFeesDeposites($student_session_id, $id = '')
    {
        if(valid($id))
        {
            $sql    = "SELECT `student_admission_fees_deposite`.*,fee_groups.name FROM `student_admission_fees_deposite` INNER JOIN fee_groups on fee_groups.id=student_admission_fees_deposite.fee_groups_id  WHERE `student_session_id` = " . $student_session_id . " AND `student_admission_fees_deposite`.id = " . $id . " ORDER BY `student_admission_fees_deposite`.`created_at` DESC ";
        }
        else
        {
            $sql    = "SELECT `student_admission_fees_deposite`.*,fee_groups.name FROM `student_admission_fees_deposite` INNER JOIN fee_groups on fee_groups.id=student_admission_fees_deposite.fee_groups_id  WHERE `student_session_id` = " . $student_session_id . " ORDER BY `student_admission_fees_deposite`.`created_at` DESC ";
        }
        $query  = $this->db->query($sql);
        $result = $query->result();
        return $result;
    }
    
    
 public function getStaffFeeConcession($session_id)
{
    $this->db->select('
        sfd.id as sfd_id,
        sfd.student_session_id,
        sfd.fees_discount_id,

        fd.amount as discount_amount,

        ss.student_id,
        ss.class_id,
        ss.section_id,

        stu.firstname,
        stu.lastname,
         stu.father_name,
        stu.admission_no,

        c.class,
        sec.section,

        fd.name as discount_name,
        fd.code as discount_code
    ');

    $this->db->from('student_fees_discounts as sfd');
    $this->db->join('student_session as ss', 'ss.id = sfd.student_session_id', 'left');
    $this->db->join('students as stu', 'stu.id = ss.student_id', 'left');
    $this->db->join('classes as c', 'c.id = ss.class_id', 'left');
    $this->db->join('sections as sec', 'sec.id = ss.section_id', 'left');
    $this->db->join('fees_discounts as fd', 'fd.id = sfd.fees_discount_id', 'left');

    if (!empty($session_id)) {
        $this->db->where('ss.session_id', $session_id);
    }

    return $this->db->get()->result_array();
}


    
    
}
