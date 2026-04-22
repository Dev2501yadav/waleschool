<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Examgroupstudent_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
        $this->current_session = $this->setting_model->getCurrentSession();
    }

    public function searchExamGroupStudentAttempted1($exam_group_id, $class_id, $batch_id)
    {
        $sql   = "select IFNULL(exam_group_students.id, 0) as `exam_group_student_id`,students.admission_no , students.id as `student_id`, students.roll_no,students.admission_date,students.firstname, students.middlename, students.lastname,students.image,    students.mobileno, students.email ,students.state ,   students.city , students.pincode ,     students.religion,students.dob ,students.current_address,    students.permanent_address,students.category_id, IFNULL(categories.category, '') as `category`,   students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code , students.guardian_name, students.guardian_relation,students.guardian_phone,`classes`.`class`,students.guardian_address,students.is_active,`students`.`father_name`,`students`.`gender`,students.batch_id,batch.name,student_session.* from student_session INNER join students on students.id=student_session.student_id JOIN `classes` ON `student_session`.`class_id` = `classes`.`id` LEFT JOIN `categories` ON `students`.`category_id` = `categories`.`id` inner join batch on students.batch_id=batch.id INNER JOIN exam_group_students on exam_group_students.exam_group_id=" . $this->db->escape($exam_group_id) . " and exam_group_students.student_id =students.id WHERE student_session.class_id=" . $this->db->escape($class_id) . " and students.batch_id=" . $this->db->escape($batch_id) . " GROUP BY students.id ORDER BY students.id asc";
        $query = $this->db->query($sql);
        return $query->result_array();
    }

    public function searchExamGroupStudentAttempted($exam_group_id, $exam_id, $class_id, $section_id, $session_id)
    {
        $sql   = "select IFNULL(exam_group_students.id, 0) as `exam_group_student_id`,students.admission_no , students.id as `student_id`, students.roll_no,students.admission_date,students.firstname,students.middlename, students.lastname,students.image, students.mobileno, students.email ,students.state , students.city , students.pincode , students.religion,students.dob ,students.current_address, students.permanent_address,students.category_id, IFNULL(categories.category, '') as `category`, students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code , students.guardian_name, students.guardian_relation,students.guardian_phone,`classes`.`class`,students.guardian_address,students.is_active,`students`.`father_name`,`students`.`gender`,student_session.* from student_session INNER join students on students.id=student_session.student_id and student_session.class_id=" . $this->db->escape($class_id) . " and student_session.section_ids=" . $this->db->escape($section_id) . " and student_session.session_id=" . $this->db->escape($session_id) . " JOIN `classes` ON `student_session`.`class_id` = `classes`.`id` LEFT JOIN `categories` ON `students`.`category_id` = `categories`.`id` INNER JOIN exam_group_students on exam_group_students.exam_group_id=" . $this->db->escape($exam_group_id) . " and exam_group_students.student_id =students.id ORDER BY students.id asc";
        $query = $this->db->query($sql);
        return $query->result_array();
    }

    public function searchExamStudentsByExam($exam_id)
    {
        $sql = "SELECT  exam_group_class_batch_exam_students.id as `exam_group_class_batch_exam_student_id`,exam_group_class_batch_exam_students.rank,exam_group_class_batch_exam_students.roll_no as `exam_roll_no`,exam_group_class_batch_exam_students.teacher_remark,students.admission_no , students.id as `student_id`, students.roll_no,students.admission_date,students.firstname,students.middlename, students.lastname,students.image, students.mobileno, students.email ,students.state , students.city , students.pincode , students.religion,students.dob ,students.current_address, students.permanent_address,students.category_id, IFNULL(categories.category, '') as `category`, students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code , students.guardian_name, students.guardian_relation,students.guardian_phone,students.guardian_email,`classes`.`class`,students.guardian_address,students.is_active,`students`.`father_name`,`students`.`gender`,`students`.`app_key`,`students`.`parent_app_key`,exam_group_class_batch_exam_students.rank,sections.section as student_section FROM `exam_group_class_batch_exam_students` INNER JOIN student_session on student_session.id=exam_group_class_batch_exam_students.student_session_id INNER join students on students.id=student_session.student_id  INNER JOIN `classes` ON `student_session`.`class_id` = `classes`.`id` INNER JOIN `sections` ON `student_session`.`section_id` = `sections`.`id`  LEFT JOIN `categories` ON `students`.`category_id` = `categories`.`id` WHERE exam_group_class_batch_exam_id=" . $this->db->escape($exam_id) . " AND students.is_active='yes' order by exam_group_class_batch_exam_students.rank asc";
        $query = $this->db->query($sql);
        return $query->result();
    }

    // public function searchExamStudents($exam_group_id, $exam_id, $class_id, $section_id, $session_id)
    // {
    //     $sql   = "SELECT  exam_group_class_batch_exam_students.id as `exam_group_class_batch_exam_student_id`,exam_group_class_batch_exam_students.rank,exam_group_class_batch_exam_students.roll_no as `exam_roll_no`,students.admission_no , students.id as `student_id`, students.roll_no,students.admission_date,students.firstname,students.middlename, students.lastname,students.image, students.mobileno, students.email ,students.state , students.city , students.pincode , students.religion,students.dob ,students.current_address, students.permanent_address,students.category_id, IFNULL(categories.category, '') as `category`, students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code , students.guardian_name, students.guardian_relation,students.guardian_phone,`classes`.`class`,students.guardian_address,students.is_active,`students`.`father_name`,`students`.`gender` FROM `exam_group_class_batch_exam_students` INNER JOIN student_session on student_session.id=exam_group_class_batch_exam_students.student_session_id INNER join students on students.id=student_session.student_id  INNER JOIN `classes` ON `student_session`.`class_id` = `classes`.`id` LEFT JOIN `categories` ON `students`.`category_id` = `categories`.`id` WHERE exam_group_class_batch_exam_id=" . $this->db->escape($exam_id) . " AND students.is_active='yes' AND student_session.class_id=" . $this->db->escape($class_id) . " and student_session.section_id=" . $this->db->escape($section_id) . " and student_session.session_id=" . $this->db->escape($session_id)."order by students.firstname asc";
    //     $query = $this->db->query($sql);
    //     return $query->result();
    // }
    
    public function searchExamStudents($exam_group_id, $exam_id, $class_id, $section_id, $session_id) {

        

        if(is_array($exam_id) && !empty($exam_id)){

            

            $sql = "SELECT  exam_group_class_batch_exam_students.id as `exam_group_class_batch_exam_student_id`,exam_group_class_batch_exam_students.roll_no as `exam_roll_no`,students.admission_no , students.id as `student_id`, students.roll_no,students.admission_date,students.firstname,students.middlename, students.lastname,students.image, students.mobileno, students.email ,students.state , students.city , students.pincode , students.religion,students.dob ,students.current_address, students.permanent_address,students.category_id, IFNULL(categories.category, '') as `category`, students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code , students.guardian_name, students.guardian_relation,students.guardian_phone,`classes`.`class`,students.guardian_address,students.is_active,`students`.`father_name`,`students`.`gender`,`student_session`.`section_id` FROM `exam_group_class_batch_exam_students` INNER JOIN student_session on student_session.id=exam_group_class_batch_exam_students.student_session_id INNER join students on students.id=student_session.student_id  INNER JOIN `classes` ON `student_session`.`class_id` = `classes`.`id` LEFT JOIN `categories` ON `students`.`category_id` = `categories`.`id` WHERE exam_group_class_batch_exam_id IN(" . implode(',',$exam_id) . ") AND students.is_active='yes' AND student_session.class_id=" . $this->db->escape($class_id) . " and student_session.session_id=" . $this->db->escape($session_id). " ORDER BY `students`.`gender` ASC, students.firstname ASC ";

        }

        else{

            

            $sql = "SELECT  exam_group_class_batch_exam_students.id as `exam_group_class_batch_exam_student_id`,exam_group_class_batch_exam_students.roll_no as `exam_roll_no`,students.admission_no , students.id as `student_id`, students.roll_no,students.admission_date,students.firstname,students.middlename, students.lastname,students.image, students.mobileno, students.email ,students.state , students.city , students.pincode , students.religion,students.dob ,students.current_address, students.permanent_address,students.category_id, IFNULL(categories.category, '') as `category`, students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code , students.guardian_name, students.guardian_relation,students.guardian_phone,`classes`.`class`,`sections`.`section`,students.guardian_address,students.is_active,`students`.`father_name`,`students`.`gender`,`student_session`.`section_id` FROM `exam_group_class_batch_exam_students` INNER JOIN student_session on student_session.id=exam_group_class_batch_exam_students.student_session_id INNER join students on students.id=student_session.student_id  INNER JOIN `classes` ON `student_session`.`class_id` = `classes`.`id` INNER JOIN `sections` ON `student_session`.`section_id` = `sections`.`id` LEFT JOIN `categories` ON `students`.`category_id` = `categories`.`id` WHERE exam_group_class_batch_exam_id=" . $this->db->escape($exam_id) . " AND students.is_active='yes' AND student_session.class_id=" . $this->db->escape($class_id) . " and student_session.section_id=" . $this->db->escape($section_id) . " and student_session.session_id=" . $this->db->escape($session_id) . " ORDER BY `students`.`gender` ASC, students.firstname ASC ";

        }

        

        $query = $this->db->query($sql);



        return $query->result();

    }
    
    
    // maharashtra examination code start
    
    public function getMHExamStudents($mh_exam_group_class_batch_exam_student_id)
    {
        $this->db->select('*');
        $this->db->from('mh_exam_group_class_batch_exam_students');
        $this->db->where_in('id',$mh_exam_group_class_batch_exam_student_id);
        $query = $this->db->get();
        return $query->result_array();
    }
    
    public function getExamStudents($mh_exam_group_class_batch_exam_student_id)
    {
        $this->db->select('*');
        $this->db->from('exam_group_class_batch_exam_students');
        $this->db->where_in('id',$mh_exam_group_class_batch_exam_student_id);
        $query = $this->db->get();
        return $query->result_array();
    }
    
    public function searchMHExamStudentsByExam($exam_id) {
        $sql = "SELECT  mh_exam_group_class_batch_exam_students.id as `exam_group_class_batch_exam_student_id`,mh_exam_group_class_batch_exam_students.roll_no as `exam_roll_no`,mh_exam_group_class_batch_exam_students.teacher_remark,students.admission_no , students.id as `student_id`, students.roll_no,students.admission_date,students.firstname,students.middlename, students.lastname,students.image, students.mobileno, students.email ,students.state , students.city , students.pincode , students.religion,students.dob ,students.current_address, students.permanent_address,students.category_id, IFNULL(categories.category, '') as `category`, students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code , students.guardian_name, students.guardian_relation,students.guardian_phone,students.guardian_email,`classes`.`class`,students.guardian_address,students.is_active,`students`.`father_name`,`students`.`gender`,`students`.`app_key`,`students`.`parent_app_key` FROM `mh_exam_group_class_batch_exam_students` INNER JOIN student_session on student_session.id=mh_exam_group_class_batch_exam_students.student_session_id INNER join students on students.id=student_session.student_id  INNER JOIN `classes` ON `student_session`.`class_id` = `classes`.`id` LEFT JOIN `categories` ON `students`.`category_id` = `categories`.`id` WHERE exam_group_class_batch_exam_id=" . $this->db->escape($exam_id) . " AND students.is_active='yes'";

        $query = $this->db->query($sql);

        return $query->result();
    }
    
    
    public function searchMHExamStudents($exam_group_id, $exam_id, $class_id, $section_id, $session_id) {
        // if (!empty($section_id)) {
        //     $section_ids = implode(',', $section_id);
        // }
         
        if(is_array($exam_id) && !empty($exam_id)){
            // $sql = "SELECT  mh_exam_group_class_batch_exam_students.id as `exam_group_class_batch_exam_student_id`,mh_exam_group_class_batch_exam_students.roll_no as `exam_roll_no`,students.admission_no , students.id as `student_id`, students.roll_no,students.admission_date,students.firstname,students.middlename, students.lastname,students.image, students.mobileno, students.email ,students.state , students.city , students.pincode , students.religion,students.dob ,students.current_address, students.permanent_address,students.category_id, IFNULL(categories.category, '') as `category`, students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code , students.guardian_name, students.guardian_relation,students.guardian_phone,`classes`.`class`,students.guardian_address,students.is_active,`students`.`father_name`,`students`.`gender`,`student_session`.`section_id` FROM `mh_exam_group_class_batch_exam_students` INNER JOIN student_session on student_session.id=mh_exam_group_class_batch_exam_students.student_session_id INNER join students on students.id=student_session.student_id  INNER JOIN `classes` ON `student_session`.`class_id` = `classes`.`id` LEFT JOIN `categories` ON `students`.`category_id` = `categories`.`id` WHERE exam_group_class_batch_exam_id IN(" . implode(',',$exam_id) . ") AND students.is_active='yes' AND student_session.class_id=" . $this->db->escape($class_id) . " AND student_session.section_id =". $this->db->escape($section_id) . " and student_session.session_id=" . $this->db->escape($session_id) . " ORDER BY `students`.`gender` ASC, students.firstname ASC ";
            $sql = "SELECT  mh_exam_group_class_batch_exam_students.id as `exam_group_class_batch_exam_student_id`,mh_exam_group_class_batch_exam_students.roll_no as `exam_roll_no`,mh_exam_group_class_batch_exam_students.teacher_remark,students.admission_no , students.id as `student_id`, students.roll_no,students.admission_date,students.firstname,students.middlename, students.lastname,students.image, students.mobileno, students.email ,students.state , students.city , students.pincode , students.religion,students.dob ,students.current_address, students.permanent_address,students.category_id, IFNULL(categories.category, '') as `category`, students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code , students.guardian_name, students.guardian_relation,students.guardian_phone,`classes`.`class`,IFNULL(sections.section, '') AS `section`,students.guardian_address,students.is_active,`students`.`father_name`,`students`.`gender`,`student_session`.`section_id` FROM `mh_exam_group_class_batch_exam_students` INNER JOIN student_session on student_session.id=mh_exam_group_class_batch_exam_students.student_session_id INNER join students on students.id=student_session.student_id  INNER JOIN `classes` ON `student_session`.`class_id` = `classes`.`id` LEFT JOIN `categories` ON `students`.`category_id` = `categories`.`id` LEFT JOIN `sections` ON `sections`.`id` = `student_session`.`section_id` WHERE exam_group_class_batch_exam_id IN(" . implode(',',$exam_id) . ") AND students.is_active='yes' AND student_session.class_id=" . $this->db->escape($class_id) . " AND student_session.section_id =". $this->db->escape($section_id) . " and student_session.session_id=" . $this->db->escape($session_id) . " ORDER BY `students`.`gender` ASC, students.firstname ASC ";
        }
        else{
            // $sql = "SELECT  mh_exam_group_class_batch_exam_students.id as `exam_group_class_batch_exam_student_id`,mh_exam_group_class_batch_exam_students.roll_no as `exam_roll_no`,students.admission_no , students.id as `student_id`, students.roll_no,students.admission_date,students.firstname,students.middlename, students.lastname,students.image, students.mobileno, students.email ,students.state , students.city , students.pincode , students.religion,students.dob ,students.current_address, students.permanent_address,students.category_id, IFNULL(categories.category, '') as `category`, students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code , students.guardian_name, students.guardian_relation,students.guardian_phone,`classes`.`class`,students.guardian_address,students.is_active,`students`.`father_name`,`students`.`gender`,`student_session`.`section_id` FROM `mh_exam_group_class_batch_exam_students` INNER JOIN student_session on student_session.id=mh_exam_group_class_batch_exam_students.student_session_id INNER join students on students.id=student_session.student_id  INNER JOIN `classes` ON `student_session`.`class_id` = `classes`.`id` LEFT JOIN `categories` ON `students`.`category_id` = `categories`.`id` WHERE exam_group_class_batch_exam_id=" . $this->db->escape($exam_id) . " AND students.is_active='yes' AND student_session.class_id=" . $this->db->escape($class_id) . " and student_session.section_id=" . $this->db->escape($section_id) . " and student_session.session_id=" . $this->db->escape($session_id) . " ORDER BY `students`.`gender` ASC, students.firstname ASC ";
            $sql = "SELECT  mh_exam_group_class_batch_exam_students.id as `exam_group_class_batch_exam_student_id`,mh_exam_group_class_batch_exam_students.roll_no as `exam_roll_no`,mh_exam_group_class_batch_exam_students.teacher_remark,students.admission_no , students.id as `student_id`, students.roll_no,students.admission_date,students.firstname,students.middlename, students.lastname,students.image, students.mobileno, students.email ,students.state , students.city , students.pincode , students.religion,students.dob ,students.current_address, students.permanent_address,students.category_id, IFNULL(categories.category, '') as `category`, students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code , students.guardian_name, students.guardian_relation,students.guardian_phone,`classes`.`class`,IFNULL(sections.section, '') AS `section`,students.guardian_address,students.is_active,`students`.`father_name`,`students`.`gender`,`student_session`.`section_id` FROM `mh_exam_group_class_batch_exam_students` INNER JOIN student_session on student_session.id=mh_exam_group_class_batch_exam_students.student_session_id INNER join students on students.id=student_session.student_id  INNER JOIN `classes` ON `student_session`.`class_id` = `classes`.`id` LEFT JOIN `categories` ON `students`.`category_id` = `categories`.`id` LEFT JOIN `sections` ON `sections`.`id` = `student_session`.`section_id` WHERE exam_group_class_batch_exam_id=" . $this->db->escape($exam_id) . " AND students.is_active='yes' AND student_session.class_id=" . $this->db->escape($class_id) . " and student_session.section_id=" . $this->db->escape($section_id) . " and student_session.session_id=" . $this->db->escape($session_id) . " ORDER BY `students`.`gender` ASC, students.firstname ASC ";
        }
        
        // $query = $this->db->query($sql);

        // return $query->result();
        $query = $this->db->query($sql);

        return $this->dedupe_mh_search_exam_group_students($query->result());
    }
    
    public function searchMHExamStudentsMulti($exam_group_id, $exam_id, $class_id, $section_id, $session_id) {
        $section_sql = '';
        if ($section_id !== null && $section_id !== '') {
            $section_sql = ' AND student_session.section_id = ' . $this->db->escape($section_id);
        }

        if(is_array($exam_id) && !empty($exam_id)){
            $exam_id_in = implode(',', array_map('intval', $exam_id));
            $sql = "SELECT  mh_exam_group_class_batch_exam_students.id as `exam_group_class_batch_exam_student_id`,mh_exam_group_class_batch_exam_students.exam_group_class_batch_exam_id,mh_exam_group_class_batch_exam_students.roll_no as `exam_roll_no`,students.admission_no , students.id as `student_id`,sections.section, students.roll_no,students.admission_date,students.firstname,students.middlename, students.lastname,students.image, students.mobileno, students.email ,students.state , students.city , students.pincode , students.religion,students.dob ,students.current_address, students.permanent_address,students.category_id, IFNULL(categories.category, '') as `category`, students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code , students.guardian_name, students.guardian_relation,students.guardian_phone,`classes`.`class`,students.guardian_address,students.is_active,`students`.`father_name`,`students`.`gender`,`student_session`.`section_id` FROM `mh_exam_group_class_batch_exam_students` INNER JOIN student_session on student_session.id=mh_exam_group_class_batch_exam_students.student_session_id INNER join students on students.id=student_session.student_id  INNER JOIN `classes` ON `student_session`.`class_id` = `classes`.`id` INNER JOIN `sections` ON `student_session`.`section_id` = `sections`.`id` LEFT JOIN `categories` ON `students`.`category_id` = `categories`.`id` WHERE exam_group_class_batch_exam_id IN(" . $exam_id_in . ")  AND student_session.class_id=" . $this->db->escape($class_id) . $section_sql . " and student_session.session_id=" . $this->db->escape($session_id) . " ORDER BY `sections`.`section` ASC, `students`.`roll_no` ASC ";
        }
        else{
            $sql = "SELECT  mh_exam_group_class_batch_exam_students.id as `exam_group_class_batch_exam_student_id`,mh_exam_group_class_batch_exam_students.exam_group_class_batch_exam_id,mh_exam_group_class_batch_exam_students.roll_no as `exam_roll_no`,students.admission_no , students.id as `student_id`,sections.section , students.roll_no,students.admission_date,students.firstname,students.middlename, students.lastname,students.image, students.mobileno, students.email ,students.state , students.city , students.pincode , students.religion,students.dob ,students.current_address, students.permanent_address,students.category_id, IFNULL(categories.category, '') as `category`, students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code , students.guardian_name, students.guardian_relation,students.guardian_phone,`classes`.`class`,students.guardian_address,students.is_active,`students`.`father_name`,`students`.`gender`,`student_session`.`section_id` FROM `mh_exam_group_class_batch_exam_students` INNER JOIN student_session on student_session.id=mh_exam_group_class_batch_exam_students.student_session_id INNER join students on students.id=student_session.student_id  INNER JOIN `classes` ON `student_session`.`class_id` = `classes`.`id` INNER JOIN `sections` ON `student_session`.`section_id` = `sections`.`id` LEFT JOIN `categories` ON `students`.`category_id` = `categories`.`id` WHERE exam_group_class_batch_exam_id=" . $this->db->escape($exam_id) . " AND student_session.class_id=" . $this->db->escape($class_id) . $section_sql . " and student_session.session_id=" . $this->db->escape($session_id) . " ORDER BY `sections`.`section` ASC, `students`.`roll_no` ASC";
        }
        
        $query = $this->db->query($sql);

        return $query->result();
    }
    
    private function dedupe_mh_search_exam_group_students($rows)
    {
        if (empty($rows)) {
            return $rows;
        }
        $by_student = [];
        foreach ($rows as $row) {
            if (!isset($row->student_id)) {
                continue;
            }
            $kid = $row->student_id;
            if (!isset($by_student[$kid])) {
                $by_student[$kid] = $row;
                continue;
            }
            $by_student[$kid] = $this->prefer_mh_exam_group_student_row($row, $by_student[$kid]);
        }

        return array_values($by_student);
    }

    private function prefer_mh_exam_group_student_row($a, $b)
    {
        $has_meaningful_exam_roll = function ($x) {
            if (!isset($x->exam_roll_no) || $x->exam_roll_no === '' || $x->exam_roll_no === null) {
                return false;
            }

            return (string) $x->exam_roll_no !== '0';
        };
        if ($has_meaningful_exam_roll($a) !== $has_meaningful_exam_roll($b)) {
            return $has_meaningful_exam_roll($a) ? $a : $b;
        }
        $exam_roll = function ($x) {
            if (!isset($x->exam_roll_no) || $x->exam_roll_no === '' || $x->exam_roll_no === null) {
                return 0;
            }

            return (int) $x->exam_roll_no;
        };
        $ra = $exam_roll($a);
        $rb = $exam_roll($b);
        if ($ra !== $rb) {
            return ($ra > $rb) ? $a : $b;
        }
        $tr = function ($x) {
            return isset($x->teacher_remark) && $x->teacher_remark !== '' && $x->teacher_remark !== null;
        };
        if ($tr($a) && !$tr($b)) {
            return $a;
        }
        if ($tr($b) && !$tr($a)) {
            return $b;
        }
        $id_a = isset($a->exam_group_class_batch_exam_student_id) ? (int) $a->exam_group_class_batch_exam_student_id : 0;
        $id_b = isset($b->exam_group_class_batch_exam_student_id) ? (int) $b->exam_group_class_batch_exam_student_id : 0;

        return ($id_a >= $id_b) ? $a : $b;
    }
    
    
    public function MHexamGroupSubjectResult($exam_subject_id, $class_id, $section_id, $session_id) {
        $sql = "SELECT IFNULL(mh_exam_group_exam_results.id, 0) as exam_group_exam_result_id,IFNULL(mh_exam_group_exam_results.attendence,'') as `exam_group_exam_result_attendance`,IFNULL(mh_exam_group_exam_results.get_marks,'') as `exam_group_exam_result_get_marks`,mh_exam_group_exam_results.comp_marks as `exam_group_exam_result_comp_marks`,IFNULL(mh_exam_group_exam_results.previous_exammarks,'') as `exam_group_exam_result_previous_exam_marks`, IFNULL(mh_exam_group_exam_results.get_grade,'') as `exam_group_exam_result_get_grade` ,IFNULL(mh_exam_group_exam_results.note,'') as `exam_group_exam_result_note`,mh_exam_group_class_batch_exam_students.id as `exam_group_class_batch_exam_students_id`,mh_exam_group_class_batch_exam_students.roll_no as `exam_roll_no`,mh_exam_group_class_batch_exam_students.exam_seat_no,mh_exam_group_class_batch_exam_subjects.*,subjects.name,subjects.code,subjects.type,students.admission_no , students.roll_no,students.id as `student_id`, students.roll_no,students.admission_date,students.firstname,students.middlename, students.lastname,students.image, students.mobileno, students.email ,students.state , students.city , students.pincode , students.religion,students.dob ,students.current_address, students.permanent_address,students.category_id, IFNULL(categories.category, '') as `category`, students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code , students.guardian_name, students.guardian_relation,students.guardian_phone,students.guardian_address,students.is_active,`students`.`father_name`,`students`.`gender`,mh_exam_group_class_batch_exams.use_exam_roll_no FROM `mh_exam_group_class_batch_exam_subjects` INNER JOIN mh_exam_group_class_batch_exams on mh_exam_group_class_batch_exams.id=mh_exam_group_class_batch_exam_subjects.exam_group_class_batch_exams_id INNER JOIN subjects on subjects.id=mh_exam_group_class_batch_exam_subjects.subject_id INNER JOIN mh_exam_group_class_batch_exam_students on mh_exam_group_class_batch_exam_students.exam_group_class_batch_exam_id=mh_exam_group_class_batch_exam_subjects.exam_group_class_batch_exams_id INNER join student_session on student_session.id=mh_exam_group_class_batch_exam_students.student_session_id LEFT join mh_exam_group_exam_results on mh_exam_group_exam_results.exam_group_class_batch_exam_subject_id=mh_exam_group_class_batch_exam_subjects.id and mh_exam_group_exam_results.exam_group_class_batch_exam_student_id=mh_exam_group_class_batch_exam_students.id  INNER JOIN students on students.id=student_session.student_id LEFT JOIN `categories` ON `students`.`category_id` = `categories`.`id`  WHERE students.is_active='yes' AND mh_exam_group_class_batch_exam_subjects.id=" . $this->db->escape($exam_subject_id) . " and  student_session.class_id=" . $this->db->escape($class_id) . " and student_session.section_id=" . $this->db->escape($section_id) . " and student_session.session_id=" . $this->db->escape($session_id) . " ORDER BY `students`.`gender` ASC, students.firstname ASC";
    
        $query = $this->db->query($sql);
        // return $query->result_array();
        $rows  = $query->result_array();
        return $this->dedupe_mh_subject_result_rows($rows);
    }
    
    private function dedupe_mh_subject_result_rows(array $rows)
    {
        if (empty($rows)) {
            return $rows;
        }
        $by = [];
        foreach ($rows as $row) {
            if (!isset($row['student_id'])) {
                continue;
            }
            $student_id = (int) $row['student_id'];
            if (!isset($by[$student_id])) {
                $by[$student_id] = $row;
                continue;
            }
            $by[$student_id] = $this->prefer_mh_subject_result_row($row, $by[$student_id]);
        }
        return array_values($by);
    }
    
    private function prefer_mh_subject_result_row(array $a, array $b)
    {
        $a_result_id = (int) (isset($a['exam_group_exam_result_id']) ? $a['exam_group_exam_result_id'] : 0);
        $b_result_id = (int) (isset($b['exam_group_exam_result_id']) ? $b['exam_group_exam_result_id'] : 0);
        if ($a_result_id !== $b_result_id) {
            return ($a_result_id > $b_result_id) ? $a : $b;
        }

        $a_roll = isset($a['exam_roll_no']) ? trim((string) $a['exam_roll_no']) : '';
        $b_roll = isset($b['exam_roll_no']) ? trim((string) $b['exam_roll_no']) : '';
        $a_has_roll = ($a_roll !== '' && $a_roll !== '0');
        $b_has_roll = ($b_roll !== '' && $b_roll !== '0');
        if ($a_has_roll !== $b_has_roll) {
            return $a_has_roll ? $a : $b;
        }

        $a_sid = (int) (isset($a['exam_group_class_batch_exam_students_id']) ? $a['exam_group_class_batch_exam_students_id'] : 0);
        $b_sid = (int) (isset($b['exam_group_class_batch_exam_students_id']) ? $b['exam_group_class_batch_exam_students_id'] : 0);
        return ($a_sid >= $b_sid) ? $a : $b;
    }
    
    public function getPreviousExamMarks($exam_subject_id, $class_id, $section_id, $session_id, $unit_type = 'unit1') {
        // Determine order based on unit type
        if ($unit_type == 'unit1') {
            // Earliest previous exam
            $order = "ASC";
            $limit = "1";
        } else {
            // Latest previous exam
            $order = "DESC";
            $limit = "1";
        }

        $sql = "SELECT 
                    mh_exam_groups.name AS exam_group_name,  
                    mh_exam_group_class_batch_exams.exam AS previous_exam_name,
                    mh_exam_group_class_batch_exam_subjects.max_marks AS previous_exam_max_marks,
                    mh_exam_group_class_batch_exams.id AS previous_exam_id,
                    IFNULL(mh_exam_group_exam_results.get_marks, '') AS previous_exam_marks,
                    students.id AS student_id,
                    students.firstname, students.middlename, students.lastname,
                    students.roll_no
                FROM mh_exam_group_class_batch_exam_subjects
                INNER JOIN mh_exam_group_class_batch_exams 
                    ON mh_exam_group_class_batch_exams.id = mh_exam_group_class_batch_exam_subjects.exam_group_class_batch_exams_id
                INNER JOIN mh_exam_groups 
                    ON mh_exam_groups.id = mh_exam_group_class_batch_exams.exam_group_id
                INNER JOIN mh_exam_group_class_batch_exam_students 
                    ON mh_exam_group_class_batch_exam_students.exam_group_class_batch_exam_id = mh_exam_group_class_batch_exam_subjects.exam_group_class_batch_exams_id
                INNER JOIN student_session 
                    ON student_session.id = mh_exam_group_class_batch_exam_students.student_session_id
                LEFT JOIN mh_exam_group_exam_results 
                    ON mh_exam_group_exam_results.exam_group_class_batch_exam_subject_id = mh_exam_group_class_batch_exam_subjects.id 
                    AND mh_exam_group_exam_results.exam_group_class_batch_exam_student_id = mh_exam_group_class_batch_exam_students.id
                INNER JOIN students 
                    ON students.id = student_session.student_id
                WHERE students.is_active = 'yes'
                    AND mh_exam_group_class_batch_exam_subjects.id = (
                        SELECT id 
                        FROM mh_exam_group_class_batch_exam_subjects
                        WHERE subject_id = (
                            SELECT subject_id 
                            FROM mh_exam_group_class_batch_exam_subjects 
                            WHERE id = " . $this->db->escape($exam_subject_id) . "
                        )
                        AND exam_group_class_batch_exams_id IN (
                            SELECT id 
                            FROM mh_exam_group_class_batch_exams
                            WHERE exam_group_id = (
                                SELECT exam_group_id 
                                FROM mh_exam_group_class_batch_exams 
                                WHERE id = (
                                    SELECT exam_group_class_batch_exams_id 
                                    FROM mh_exam_group_class_batch_exam_subjects 
                                    WHERE id = " . $this->db->escape($exam_subject_id) . "
                                )
                            )
                            AND is_termexam != 'yes'
                        )
                        ORDER BY id $order 
                        LIMIT $limit
                    )
                    AND student_session.class_id = " . $this->db->escape($class_id) . "
                    AND student_session.section_id = " . $this->db->escape($section_id) . "
                    AND student_session.session_id = " . $this->db->escape($session_id) . "
                ORDER BY students.firstname ASC";

        $query = $this->db->query($sql);
        return $query->result_array();
    }


    public function getLastExamId($exam_group_id)
    {
        $this->db->select('id');
        $this->db->from('mh_exam_group_class_batch_exams');
        $this->db->where('exam_group_id', $exam_group_id);
        $this->db->order_by('id', 'DESC');
        $this->db->limit(1);
        $query = $this->db->get();
        $row = $query->row();
        return $row ? $row->id : null;
    }
    
    
    public function add_mh_result($insert_array) {

        $this->db->trans_start(); # Starting Transaction
        $this->db->trans_strict(false); # See Note 01. If you wish can remove as well

        if (!empty($insert_array)) {
            foreach ($insert_array as $student_key => $student_value) {

                $student_value['exam_group_class_batch_exam_subject_id'];
                $student_value['exam_group_class_batch_exam_student_id'];

                $this->db->where('exam_group_class_batch_exam_subject_id', $student_value['exam_group_class_batch_exam_subject_id']);
                $this->db->where('exam_group_class_batch_exam_student_id', $student_value['exam_group_class_batch_exam_student_id']);
                $q = $this->db->get('mh_exam_group_exam_results');

                if ($q->num_rows() > 0) {
                    $update_result = $q->row();
                    $this->db->where('id', $update_result->id);
                    $this->db->update('mh_exam_group_exam_results', $student_value);
                } else {

                    $this->db->insert('mh_exam_group_exam_results', $student_value);
                }
            }
        }

        $this->db->trans_complete(); # Completing transaction

        /* Optional */

        if ($this->db->trans_status() === false) {
            # Something went wrong.
            $this->db->trans_rollback();
            return false;
        } else {
            # Everything is Perfect.
            # Committing data to the database.
            $this->db->trans_commit();
            return true;
        }
    }
    
    
    public function updateMHExamStudent($data){
        $this->db->update_batch('mh_exam_group_class_batch_exam_students', $data, 'id');
    }
    
    // maharashtra examination code end
    
    
        public function searchExamsStudents($exam_group_id, $exam_ids, $class_id, $section_id = null, $session_id) {
        // Check if $exam_ids is a valid, non-empty array
        if (empty($exam_ids) || !is_array($exam_ids)) {
            return []; // Return an empty array if no valid exam IDs are provided
        }
    
        $this->db->select([
            'exam_group_class_batch_exam_students.id as exam_group_class_batch_exam_student_id',
            'exam_group_class_batch_exam_students.roll_no as exam_roll_no',
            'students.admission_no',
            'students.id as student_id',
            'students.roll_no',
            'students.admission_date',
            'students.firstname',
            'students.middlename',
            'students.lastname',
            'students.image',
            'students.mobileno',
            'students.email',
            'students.state',
            'students.city',
            'students.pincode',
            'students.religion',
            'students.dob',
            'students.current_address',
            'students.permanent_address',
            'students.category_id',
            'IFNULL(categories.category, "") as category',
            'students.adhar_no',
            'students.samagra_id',
            'students.bank_account_no',
            'students.bank_name',
            'students.ifsc_code',
            'students.guardian_name',
            'students.guardian_relation',
            'students.guardian_phone',
            '`classes`.class',
            '`sections`.section',
            'students.guardian_address',
            'students.is_active',
            'students.father_name',
            'students.gender',
            'student_session.section_id'
        ]);
    
        $this->db->from('exam_group_class_batch_exam_students');
        $this->db->join('student_session', 'student_session.id = exam_group_class_batch_exam_students.student_session_id');
        $this->db->join('students', 'students.id = student_session.student_id');
        $this->db->join('classes', 'student_session.class_id = classes.id');
        $this->db->join('sections', 'student_session.section_id = sections.id');
        $this->db->join('categories', 'students.category_id = categories.id', 'left');
    
        // Add WHERE conditions
        $this->db->where_in('exam_group_class_batch_exam_students.exam_group_class_batch_exam_id', $exam_ids);
        $this->db->where('students.is_active', 'yes');
        $this->db->where('student_session.class_id', $class_id);
        $this->db->where('student_session.session_id', $session_id);
    
        // Add optional filter for section_id
        if ($section_id) {
            $this->db->where('student_session.section_id', $section_id);
        }
    
        // Add ORDER BY clause
        $this->db->order_by('students.gender', 'ASC');
        $this->db->order_by('students.firstname', 'ASC');
    
        // Execute query
        $query = $this->db->get();
    
        return $query->result();
    }
    

    public function searchExamGroupStudents($exam_group_id, $class_id, $section_id, $session_id)
    {
        $sql   = "select IFNULL(exam_group_students.id, 0) as `exam_group_student_id`,students.admission_no , students.id as `student_id`, students.roll_no,students.admission_date,students.firstname,students.middlename, students.lastname,students.image, students.mobileno, students.email ,students.state , students.city , students.pincode , students.religion,students.dob ,students.current_address, students.permanent_address,students.category_id, IFNULL(categories.category, '') as `category`, students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code , students.guardian_name, students.guardian_relation,students.guardian_phone,`classes`.`class`,students.guardian_address,students.is_active,`students`.`father_name`,`students`.`gender`,student_session.* from student_session INNER join students on students.id=student_session.student_id and student_session.class_id=" . $this->db->escape($class_id) . " and student_session.section_id=" . $this->db->escape($section_id) . " and student_session.session_id=" . $this->db->escape($session_id) . " JOIN `classes` ON `student_session`.`class_id` = `classes`.`id` LEFT JOIN `categories` ON `students`.`category_id` = `categories`.`id` LEFT JOIN exam_group_students on exam_group_students.exam_group_id=" . $this->db->escape($exam_group_id) . " and exam_group_students.student_id =students.id ORDER BY students.id asc";
        $query = $this->db->query($sql);
        return $query->result_array();
    }

    public function add($data_insert, $data_delete, $exam_group_id)
    {
        $this->db->trans_begin();
        if (!empty($data_insert)) {
            foreach ($data_insert as $student_key => $student_value) {
                $this->db->where('exam_group_id', $student_value['exam_group_id']);
                $this->db->where('student_id', $student_value['student_id']);
                $q = $this->db->get('exam_group_students');
                if ($q->num_rows() == 0) {
                    $this->db->insert('exam_group_students', $data_insert[$student_key]);
                }
            }
        }
        if (!empty($data_delete)) {
            $this->db->where('exam_group_id', $exam_group_id);
            $this->db->where_in('student_id', $data_delete);
            $this->db->delete('exam_group_students');
        }

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return false;
        } else {
            $this->db->trans_commit();
            return true;
        }
    }

    public function examGroupSubjectResult($exam_subject_id, $class_id, $section_id, $session_id)
    {
        $sql = "SELECT IFNULL(exam_group_exam_results.id, 0) as exam_group_exam_result_id,IFNULL(exam_group_exam_results.attendence,'') as `exam_group_exam_result_attendance`,IFNULL(exam_group_exam_results.get_marks,'') as `exam_group_exam_result_get_marks`, IFNULL(exam_group_exam_results.get_grade,'') as `exam_group_exam_result_get_grade` ,IFNULL(exam_group_exam_results.note,'') as `exam_group_exam_result_note`,exam_group_class_batch_exam_students.id as `exam_group_class_batch_exam_students_id`,exam_group_class_batch_exam_students.roll_no as `exam_roll_no`,exam_group_class_batch_exam_students.exam_seat_no,exam_group_class_batch_exam_subjects.*,subjects.name,subjects.code,subjects.type,students.admission_no , students.roll_no,students.id as `student_id`, students.roll_no,students.admission_date,students.firstname,students.middlename, students.lastname,students.image, students.mobileno, students.email ,students.state , students.city , students.pincode , students.religion,students.dob ,students.current_address, students.permanent_address,students.category_id, IFNULL(categories.category, '') as `category`, students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code , students.guardian_name, students.guardian_relation,students.guardian_phone,students.guardian_address,students.is_active,`students`.`father_name`,`students`.`gender`,exam_group_class_batch_exams.use_exam_roll_no FROM `exam_group_class_batch_exam_subjects` INNER JOIN exam_group_class_batch_exams on exam_group_class_batch_exams.id=exam_group_class_batch_exam_subjects.exam_group_class_batch_exams_id INNER JOIN subjects on subjects.id=exam_group_class_batch_exam_subjects.subject_id INNER JOIN exam_group_class_batch_exam_students on exam_group_class_batch_exam_students.exam_group_class_batch_exam_id=exam_group_class_batch_exam_subjects.exam_group_class_batch_exams_id INNER join student_session on student_session.id=exam_group_class_batch_exam_students.student_session_id LEFT join exam_group_exam_results on exam_group_exam_results.exam_group_class_batch_exam_subject_id=exam_group_class_batch_exam_subjects.id and exam_group_exam_results.exam_group_class_batch_exam_student_id=exam_group_class_batch_exam_students.id  INNER JOIN students on students.id=student_session.student_id LEFT JOIN `categories` ON `students`.`category_id` = `categories`.`id`  WHERE students.is_active='yes' AND exam_group_class_batch_exam_subjects.id=" . $this->db->escape($exam_subject_id) . " and  student_session.class_id=" . $this->db->escape($class_id) . " and student_session.section_id=" . $this->db->escape($section_id) . " and student_session.session_id=" . $this->db->escape($session_id) . " ORDER BY cast(students.admission_no as unsigned) asc";

        $query = $this->db->query($sql);
        return $query->result_array();
    }

    public function add_result($insert_array)
    {
        $this->db->trans_start(); # Starting Transaction
        $this->db->trans_strict(false); # See Note 01. If you wish can remove as well
        if (!empty($insert_array)) {
            foreach ($insert_array as $student_key => $student_value) {
                $student_value['exam_group_class_batch_exam_subject_id'];
                $student_value['exam_group_class_batch_exam_student_id'];
                $this->db->where('exam_group_class_batch_exam_subject_id', $student_value['exam_group_class_batch_exam_subject_id']);
                $this->db->where('exam_group_class_batch_exam_student_id', $student_value['exam_group_class_batch_exam_student_id']);
                $q = $this->db->get('exam_group_exam_results');
                if ($q->num_rows() > 0) {
                    $update_result = $q->row();
                    $this->db->where('id', $update_result->id);
                    $this->db->update('exam_group_exam_results', $student_value);
                } else {
                    $this->db->insert('exam_group_exam_results', $student_value);
                }
            }
        }

        $this->db->trans_complete(); # Completing transaction

        /* Optional */

        if ($this->db->trans_status() === false) {
            # Something went wrong.
            $this->db->trans_rollback();
            return false;
        } else {
            # Everything is Perfect.
            # Committing data to the database.
            $this->db->trans_commit();
            return true;
        }
    }

    public function searchStudentByClassSectionSession($class_id, $section_id, $session_id)
    {
        $sql = "SELECT students.admission_no , students.id as `student_id`, students.roll_no,students.admission_date,students.firstname, students.middlename,students.lastname,students.image, students.mobileno, students.email ,students.state , students.city , students.pincode , students.religion,students.dob ,students.current_address, students.permanent_address,students.category_id, IFNULL(categories.category, '') as `category`, students.adhar_no,students.samagra_id,students.bank_account_no,students.bank_name, students.ifsc_code , students.guardian_name, students.guardian_relation,students.guardian_phone,students.guardian_address,students.is_active,`students`.`father_name`,`students`.`gender` FROM `students` LEFT JOIN `categories` ON `students`.`category_id` = `categories`.`id` INNER join student_session on students.id=student_session.student_id and student_session.class_id=" . $this->db->escape($class_id) . " and student_session.section_id=" . $this->db->escape($section_id) . " and student_session.session_id=" . $this->db->escape($session_id) . " ORDER BY students.id asc";
        $query = $this->db->query($sql);
        return $query->result_array();
    }

    public function searchStudentExams($student_session_id, $is_active = false, $is_publish = false)
    {
        $inner_sql = "";
        if ($is_active) {
            $inner_sql = "and exam_group_class_batch_exams.is_active=1 ";
        }
        if ($is_publish) {
            $inner_sql .= "and exam_group_class_batch_exams.is_publish=1 ";
        }
        $sql = "SELECT exam_group_class_batch_exam_students.*,exam_group_class_batch_exams.exam_group_id,exam_group_class_batch_exams.exam,exam_group_class_batch_exams.date_from,exam_group_class_batch_exams.date_to,exam_group_class_batch_exams.description,exam_groups.name,exam_groups.exam_type,exam_group_class_batch_exams.passing_percentage FROM `exam_group_class_batch_exam_students` INNER JOIN exam_group_class_batch_exams on exam_group_class_batch_exams.id=exam_group_class_batch_exam_students.exam_group_class_batch_exam_id  INNER JOIN exam_groups on exam_groups.id=exam_group_class_batch_exams.exam_group_id WHERE student_session_id=" . $this->db->escape($student_session_id) . $inner_sql . " ORDER BY id asc";
        $query        = $this->db->query($sql);
        $student_exam = $query->result();
        if (!empty($student_exam)) {
            foreach ($student_exam as $student_exam_key => $student_exam_value) {
                $student_exam_value->exam_result = $this->examresult_model->getStudentExamResults($student_exam_value->exam_group_class_batch_exam_id, $student_exam_value->exam_group_id, $student_exam_value->id, $student_exam_value->student_id);
            }
        }
        return $student_exam;
    }

    public function studentExams($student_session_id)
    {
        $sql = "SELECT exam_group_class_batch_exam_students.*,exam_group_class_batch_exams.id as `exam_group_class_batch_exam_id`,exam_group_class_batch_exams.exam,exam_group_class_batch_exams.description,exam_group_class_batch_exams.exam_group_id FROM `exam_group_class_batch_exam_students` INNER JOIN exam_group_class_batch_exams on exam_group_class_batch_exam_students.exam_group_class_batch_exam_id=exam_group_class_batch_exams.id WHERE student_session_id=" . $this->db->escape($student_session_id) . " and exam_group_class_batch_exams.is_active=1";
        $query        = $this->db->query($sql);
        $student_exam = $query->result();
        return $student_exam;
    }
    public function updateExamStudent($data)
    {
        $this->db->update_batch('exam_group_class_batch_exam_students', $data, 'id');
    }

    public function getexamresult($student_session_id, $exam_id, $is_active = false, $is_publish = false)
    {
        $inner_sql = "";
        if ($is_active) {
            $inner_sql = "and exam_group_class_batch_exams.is_active=1 ";
        }
        if ($is_publish) {
            $inner_sql .= "and exam_group_class_batch_exams.is_publish=1 ";
        }
        $sql = "SELECT exam_group_class_batch_exam_students.*,exam_group_class_batch_exams.exam_group_id,exam_group_class_batch_exams.exam,exam_group_class_batch_exams.passing_percentage,exam_group_class_batch_exams.date_from,exam_group_class_batch_exams.date_to,exam_group_class_batch_exams.description,exam_groups.name,exam_groups.exam_type FROM `exam_group_class_batch_exam_students` INNER JOIN exam_group_class_batch_exams on exam_group_class_batch_exams.id=exam_group_class_batch_exam_students.exam_group_class_batch_exam_id  INNER JOIN exam_groups on exam_groups.id=exam_group_class_batch_exams.exam_group_id WHERE exam_group_class_batch_exam_students.exam_group_class_batch_exam_id = " . $this->db->escape($exam_id) . " and  student_session_id=" . $this->db->escape($student_session_id) . $inner_sql . " ORDER BY id asc";

        $query        = $this->db->query($sql);
        $student_exam = $query->result();

        if (!empty($student_exam)) {
            foreach ($student_exam as $student_exam_key => $student_exam_value) {
                $student_exam_value->exam_result = $this->examresult_model->getStudentExamResults($student_exam_value->exam_group_class_batch_exam_id, $student_exam_value->exam_group_id, $student_exam_value->id, $student_exam_value->student_id);
            }
        }
        return $student_exam;
    }

}
