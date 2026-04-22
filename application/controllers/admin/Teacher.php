<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Teacher extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('mailsmsconf');
        $this->load->model("classteacher_model");
        $this->load->model("class_model");
        $this->load->model("section_model");
        $this->load->model("subjectgroup_model");
        $this->load->model("Generatetimetable_model");
        $this->role;
        $this->current_session = $this->setting_model->getCurrentSession();
    }

    public function index()
    {
        $this->session->set_userdata('top_menu', 'Academics');
        $this->session->set_userdata('sub_menu', 'teacher/index');
        $data['title']       = 'Add Teacher';
        $data['teacherlist'] = $this->teacher_model->get();         
        $data['genderList']  = $this->customlib->getGender(); 
        $this->load->view('layout/header', $data);
        $this->load->view('admin/teacher/teacherList', $data);
        $this->load->view('layout/footer', $data);
    }

    public function getSubjctByClassandSection()
    {
        $class_id   = $this->input->post('class_id');
        $section_id = $this->input->post('section_id');
        $data       = $this->teachersubject_model->getSubjectByClsandSection($class_id, $section_id);
        echo json_encode($data);
    }

    // public function assignteacher()
    // {
    //     $this->session->set_userdata('top_menu', 'Academics');
    //     $this->session->set_userdata('sub_menu', 'admin/teacher/viewassignteacher');
    //     $data['title'] = 'Assign Teacher with Class and Subject wise';

    //     $teacher             = $this->staff_model->getStaffbyrole(2);
    //     $data['teacherlist'] = $teacher;
    //     $subject             = $this->subject_model->get();
    //     $data['subjectlist'] = $subject;
    //     $class               = $this->class_model->get();
    //     $data['classlist']   = $class;
    //     $userdata            = $this->customlib->getUserData();

    //     $this->load->view('layout/header', $data);
    //     $this->load->view('admin/teacher/assignTeacher', $data);
    //     $this->load->view('layout/footer', $data);
    //     if ($this->input->server('REQUEST_METHOD') == "POST") {
    //         $loop  = $this->input->post('i');
    //         $array = array();
    //         $dt    = array();

    //         foreach ($loop as $key => $value) {
    //             $s               = array();
    //             $s['session_id'] = $this->setting_model->getCurrentSession();
    //             $class_id        = $this->input->post('class_id');
    //             $section_id      = $this->input->post('section_id');
    //             $dt              = $this->classsection_model->getDetailbyClassSection($class_id, $section_id);

    //             $s['class_section_id'] = $dt['id'];
    //             $s['teacher_id']       = $this->input->post('teacher_id_' . $value);
    //             $s['subject_id']       = $this->input->post('subject_id_' . $value);
    //             $row_id                = $this->input->post('row_id_' . $value);
    //             if ($row_id == 0) {
    //                 $insert_id = $this->teachersubject_model->add($s);
    //                 $array[]   = $insert_id;
    //             } else {
    //                 $s['id'] = $row_id;
    //                 $array[] = $row_id;
    //                 $this->teachersubject_model->add($s);
    //             }
    //         }

    //         $ids              = $array;
    //         $class_section_id = $dt['id'];
    //         $this->teachersubject_model->deleteBatch($ids, $class_section_id);
    //         $this->session->set_flashdata('msg', '<div class="alert alert-success">' . $this->lang->line('success_message') . '</div>');
    //         redirect('admin/teacher/assignteacher');
    //     }
    // }
    
     public function assignteacher() {

        $this->session->set_userdata('top_menu', 'Academics');

        $this->session->set_userdata('sub_menu', 'admin/teacher/viewassignteacher');

        $data['title'] = 'Assign Teacher with Class and Subject wise';



        $teacher = $this->staff_model->getStaffbyroles([1, 2, 4, 8, 10]);

        $data['teacherlist'] = $teacher;

        $subject = $this->subject_model->get();

        $data['subjectlist'] = $subject;

        $class = $this->class_model->get();

        $data['classlist'] = $class;

        $userdata = $this->customlib->getUserData();



        $this->load->view('layout/header', $data);

        $this->load->view('admin/teacher/assignTeacher', $data);

        $this->load->view('layout/footer', $data);

        if ($this->input->server('REQUEST_METHOD') == "POST") {

            $loop = $this->input->post('i');

            $array = array();

            $dt = array();



            foreach ($loop as $key => $value) {

                $s = array();

                $s['session_id'] = $this->setting_model->getCurrentSession();

                $class_id = $this->input->post('class_id');

                $section_id = $this->input->post('section_id');

                $dt = $this->classsection_model->getDetailbyClassSection($class_id, $section_id);



                $s['class_section_id'] = $dt['id'];

                $s['teacher_id'] = $this->input->post('teacher_id_' . $value);

                $s['subject_id'] = $this->input->post('subject_id_' . $value);

                $row_id = $this->input->post('row_id_' . $value);

                if ($row_id == 0) {

                    $insert_id = $this->teachersubject_model->add($s);

                    $array[] = $insert_id;

                } else {

                    $s['id'] = $row_id;

                    $array[] = $row_id;

                    $this->teachersubject_model->add($s);

                }

            }



            $ids = $array;

            $class_section_id = $dt['id'];

            $this->teachersubject_model->deleteBatch($ids, $class_section_id);

            $this->session->set_flashdata('msg', '<div class="alert alert-success">' . $this->lang->line('success_message') . '</div>');

            redirect('admin/teacher/assignteacher');

        }

    }
    // timetable start here 
    
    public function generate_timetable()
    {
        $this->session->set_userdata('top_menu', 'Academics');
        $this->session->set_userdata('sub_menu', 'admin/teacher/class_subject_periods');
        $data['title'] = 'Assign Class Subject Counts';
        $class = $this->class_model->get();
        $data['classlist'] = $class;
        $this->form_validation->set_error_delimiters('', '');
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');

        if ($this->form_validation->run()) {

            $class_id = $this->input->post('class_id');
            $section_id = $this->input->post('section_id');
            $subject_group_id = $this->input->post('subject_group_id');
            $data['class_post']            = $class_id;
            $data['section_post']          = $section_id;
            $data['subject_group_id']      = $subject_group_id;

        $dt = $this->subjectgroup_model->getDetailofClassSection($class_id, $section_id);
        $subjects = $this->teachersubject_model->getClassSectionSubjectgroupSubjects($dt['id'],$subject_group_id);
        $class_week_periods = $this->teachersubject_model->getWeekPeriodsForClass($dt['id']);
        // print_r($subjects); die();
        

        $data['subjects'] = $subjects;
        $data['class_week_periods'] = $class_week_periods['periods'];

        }
        $menu_data['selected'] = 'generate_timetable';
        $data['top_menu_option'] = $this->load->view('admin/teacher/topMenuOptions', $menu_data, true);
        $this->load->view('layout/header', $data);
        $this->load->view('admin/teacher/generate_timetable', $data);
        $this->load->view('layout/footer', $data);
    }
     public function savetimeline()
    {
        $class_id = $this->input->post('class_id');
        $section_id = $this->input->post('section_id'); 
        $subjectPeriods = $this->Generatetimetable_model->get_subject_weekly_periods($section_id);
        $timingConfig   = $this->Generatetimetable_model->get_school_timing_config();
        $shortBreakId   = $this->Generatetimetable_model->get_short_break_subject_id();
        $lunchBreakId   = $this->Generatetimetable_model->get_lunch_break_subject_id();

        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        $daily_slots = 6; // 8 periods/day - 2 breaks = 6 subject periods/day
        $totalSlots = $daily_slots * count($days);

        // Flatten subject IDs by weekly count
        $subject_slots = [];
        foreach ($subjectPeriods as $row) {
            if (!empty($row->subject_group_subject_id) && $row->subject_group_subject_id > 0) {
                for ($i = 0; $i < $row->periods; $i++) {
                    $subject_slots[] = $row->subject_group_subject_id;
                }
            }
        }

       
        shuffle($subject_slots); // random order

        $this->Generatetimetable_model->delete_existing_timetable($class_id, $section_id);

        $timetable = [];
        $slotIndex = 0;

        foreach ($days as $dayIndex => $day) {
            for ($period = 1; $period <= 8; $period++) {
                if ($period == 3) {
                    $subject_id = $shortBreakId;
                } elseif ($period == 6) {
                    $subject_id = $lunchBreakId;
                } else {
                    if (isset($subject_slots[$slotIndex])) {
                        $subject_id = $subject_slots[$slotIndex];
                        $slotIndex++;
                    } else {
                        // If all subjects used, fallback or skip
                        $subject_id = 0; // or you could break here
                    }
                }

                $raw_time_from = $this->Generatetimetable_model->get_period_time($period, 'from', $timingConfig);
                $raw_time_to   = $this->Generatetimetable_model->get_period_time($period, 'to', $timingConfig);

                $time_from = date("h:i A", strtotime($raw_time_from));
                $time_to   = date("h:i A", strtotime($raw_time_to));

                $timetable[] = [
                    'class_id'   => $class_id,
                    'section_id' => $section_id,
                    'day'        => $day, 
                    'period_id'  => $period,
                    'subject_id' => $subject_id,
                    'time_from'  => $time_from,
                    'time_to'    => $time_to,
                    'status'     => 1,
                ];
            }
        }


        $this->Generatetimetable_model->save_timetable($timetable);
        

        echo json_encode(['status' => true, 'message' => 'Timetable generated successfully.']);
    }


    public function class_subject_periods()
    {
        $this->session->set_userdata('top_menu', 'Academics');
        $this->session->set_userdata('sub_menu', 'admin/teacher/class_subject_periods');
        $data['title'] = 'Assign Class Subject Counts';
        $class = $this->class_model->get();
        $data['classlist'] = $class;

        

        $this->form_validation->set_error_delimiters('', '');
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('subject_group_id', $this->lang->line('subject_group'), 'trim|required|xss_clean');
        if ($this->form_validation->run()) {

            $class_id = $this->input->post('class_id');
            $section_id = $this->input->post('section_id');
            $subject_group_id = $this->input->post('subject_group_id');
            $data['class_post']            = $class_id;
            $data['section_post']          = $section_id;
            $data['subject_group_id']      = $subject_group_id;

        $dt = $this->subjectgroup_model->getDetailofClassSection($class_id, $section_id);
        $subjects = $this->teachersubject_model->getClassSectionSubjectgroupSubjects($dt['id'],$subject_group_id);
        $class_week_periods = $this->teachersubject_model->getWeekPeriodsForClass($dt['id']);
        // print_r($subjects); die();
        

        $data['subjects'] = $subjects;
        $data['class_week_periods'] = $class_week_periods['periods'];

        }
        $menu_data['selected'] = 'class_subject_periods';
        $data['top_menu_option'] = $this->load->view('admin/teacher/topMenuOptions', $menu_data, true);
        $this->load->view('layout/header', $data);
        $this->load->view('admin/teacher/view_class_subject_periods', $data);
        $this->load->view('layout/footer', $data);
        
    }

    public function save_class_subject_periods()
    {
        $class_id = $this->input->post('class_id');
        $section_id = $this->input->post('section_id');
        $subject_group_subject_ids = $this->input->post('subject_group_subject_id'); // Array
        $periods = $this->input->post('periods'); // Array

        $dt = $this->subjectgroup_model->getDetailofClassSection($class_id, $section_id);

        // print_r($subject_group_subject_ids); die();

        if (empty($class_id) || empty($section_id) || empty($subject_group_subject_ids) || empty($periods)) {
            echo json_encode(['status' => false, 'message' => 'All fields are required!']);
            return;
        }

        $insert_data = [];

        foreach ($subject_group_subject_ids as $key => $subject_id) {
            $insert_data[] = [
                'class_section_id' => $dt['id'],
                'subject_group_subject_id' => $subject_id,
                'periods' => $periods[$key] // Matching periods with subject ID
            ];
        }

        $this->teachersubject_model->add_class_subject_periods($insert_data);

        echo json_encode(['status' => true, 'message' => 'Data processed successfully!']);
    }

    public function class_periods_for_week()
    {
        // error_reporting(E_ALL);
        // ini_set('display_errors', 1);
        $this->session->set_userdata('top_menu', 'Academics');
        $this->session->set_userdata('sub_menu', 'admin/teacher/class_total_periods_for_week');
        $data['title'] = 'class total periods for week';
        $class = $this->class_model->get();
        $data['classlist'] = $class;

        $this->form_validation->set_error_delimiters('', '');
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');
        
        if ($this->form_validation->run()) {

            $class_id = $this->input->post('class_id');
            $section_id = $this->input->post('section_id');
            
            $data['class_post']            = $class_id;
            $data['section_post']          = $section_id;
            

        $dt = $this->subjectgroup_model->getDetailofClassSection($class_id, $section_id);
        $weekperiods = $this->teachersubject_model->getWeekPeriodsForClass($dt['id']);
        // print_r($subjects); die();

        if ($weekperiods) {
            $week_periods = $weekperiods;
        }else{
            $week_periods = [];
        }
        

        $data['week_periods'] = $week_periods;

        }
        $menu_data['selected'] = 'class_total_periods_for_week';
        $data['top_menu_option'] = $this->load->view('admin/teacher/topMenuOptions', $menu_data, true);
        $this->load->view('layout/header', $data);
        $this->load->view('admin/teacher/view_class_periods_for_week', $data);
        $this->load->view('layout/footer', $data);
        
    }


    public function save_class_week_periods()
    {
        $class_id = $this->input->post('class_id');
        $section_id = $this->input->post('section_id');
        $periods = $this->input->post('periods'); 

        $dt = $this->subjectgroup_model->getDetailofClassSection($class_id, $section_id);

        // print_r($subject_group_subject_ids); die();

        if (empty($class_id) || empty($section_id) || empty($periods)) {
            echo json_encode(['status' => false, 'message' => 'All fields are required!']);
            return;
        }

        

       
            $insert_data = [
                'class_section_id' => $dt['id'],
                'periods' => $periods
            ];



        $this->teachersubject_model->add_class_week_periods($insert_data);

        echo json_encode(['status' => true, 'message' => 'Data processed successfully!']);
    }


    public function periods_time()
    {
        $this->session->set_userdata('top_menu', 'Academics');
        $this->session->set_userdata('sub_menu', 'admin/teacher/periods_time');
        $data['title'] = 'Assign Periods Time';

        
        $data['periods_data'] = $this->teachersubject_model->get_periods_time();
        if ($this->input->server('REQUEST_METHOD') == "POST") {
            $school_start_time = $this->input->post('school_start_time');
            $school_end_time = $this->input->post('school_end_time');
            $lunch_start_time = $this->input->post('lunch_break_start_time');
            $lunch_end_time = $this->input->post('lunch_break_end_time');
            $short_break_start_time = $this->input->post('short_break_start_time');
            $short_break_end_time = $this->input->post('short_break_end_time');

            // Capture period times
            $first_period = $this->input->post('first_period');
            $second_period = $this->input->post('second_period');
            $third_period = $this->input->post('third_period');
            $fourth_period = $this->input->post('fourth_period');
            $fifth_period = $this->input->post('fifth_period');
            $sixth_period = $this->input->post('sixth_period');
            $seventh_period = $this->input->post('seventh_period');
            $eighth_period = $this->input->post('eighth_period');

            // Data array
            $data = array(
                'school_start_time'   => $school_start_time,
                'school_end_time'     => $school_end_time,
                'lunch_break_start_time'    => $lunch_start_time,
                'lunch_break_end_time'      => $lunch_end_time,
                'short_break_start_time' => $short_break_start_time,
                'short_break_end_time'   => $short_break_end_time,
                'first_period'        => $first_period,
                'second_period'       => $second_period,
                'third_period'        => $third_period,
                'fourth_period'       => $fourth_period,
                'fifth_period'        => $fifth_period,
                'sixth_period'        => $sixth_period,
                'seventh_period'      => $seventh_period,
                'eight_period'       => $eighth_period
            );

            // Insert or update
            $this->teachersubject_model->insert_or_update_periods_time($data);

            // Redirect with message
            $this->session->set_flashdata('msg', 'Periods time saved successfully.');
            redirect('admin/teacher/periods_time');
        }

        $menu_data['selected'] = 'periods_time';
        $data['top_menu_option'] = $this->load->view('admin/teacher/topMenuOptions', $menu_data, true);
        $this->load->view('layout/header', $data);
        $this->load->view('admin/teacher/periods_time', $data);
        $this->load->view('layout/footer', $data);
    }
    
    public function getteacher()
    {
        $subject_group_id = $this->input->post('subject_id');
        $class_id         = $this->input->post('class_id');
        $section_id       = $this->input->post('section_id');

        // Get details for the class and section
        $dt = $this->classsection_model->getDetailbyClassSection($class_id, $section_id);
        $subject = $this->teachersubject_model->SubjectsBySubjectGroup($subject_group_id);
        $subject_id = $subject['subject_id'];

        // Get teacher for the class, section, and subject
        $class_section_id = $dt['id'];
        $class_teacher = $this->teachersubject_model->TeacherClassSectionSjubject($subject_id, $class_section_id);

        // Fetch teacher data
        if (!empty($class_teacher)) {
            $teacherData = $this->staff_model->get($class_teacher['teacher_id']);
            if (!empty($teacherData)) {
                echo json_encode([
                    'status'  => 'success',
                    'teacher' => [
                        'id'        => $teacherData['id'],
                        'name'      => $teacherData['name'],
                        'surname'   => $teacherData['surname'],
                        'employee_id' => $teacherData['employee_id'],
                    ],
                ]);
                return;
            }
        }

        echo json_encode(['status' => 'error', 'message' => 'No teacher found.']);
    }
    
    
    public function cbse_assignteacher() {
    $this->session->set_userdata('top_menu', 'Academics');
    $this->session->set_userdata('sub_menu', 'admin/teacher/viewassignteacher');
    $data['title'] = 'Assign Teacher with Class and Subject Wise';

    $data['teacherlist'] = $this->staff_model->getStaffbyroles([1, 2, 4, 8, 10]);
    $data['subjectlist'] = $this->subject_model->get();
    $data['classlist'] = $this->class_model->get();
    $session = $this->setting_model->getCurrentSession();
    $menu_data['selected'] = 'cbse_assign_subject_teacher';
    $data['top_menu_option'] = $this->load->view('admin/teacher/topMenuOptions', $menu_data, true);

    $this->load->view('layout/header', $data);
    $this->load->view('admin/teacher/cbseassignTeacher', $data);
    $this->load->view('layout/footer', $data);

    if ($this->input->server('REQUEST_METHOD') == "POST") {
        $class_id = $this->input->post('class_id');
        $section_id = $this->input->post('section_id');
        $subject_group_id = $this->input->post('subject_group_id');

        $dt = $this->subjectgroup_model->getDetailofClassSection($class_id, $section_id);
        $week_total_periods = $this->teachersubject_model->getWeekPeriodsForClass($dt['id']);
        $total_periods = $week_total_periods['periods'];
        $periods_per_day = ceil($total_periods / 6);

        $days_array = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        $periods_data = $this->teachersubject_model->get_periods_time();
        $start_time = $periods_data['school_start_time'];
        $subject_time_slots = [40, 40, 40, 25, 40, 40, 40, 10, 35, 35];

        $subject_periods_per_week = $this->teachersubject_model->getClassSectionSubjectwisePeriods($dt['id']);
        
        $delete_array = [];
        $insert_array = [];
        $prev_records = $this->subjecttimetable_model->getBySubjectGroupDayStaffClassSection($class_id, $section_id);
        if (!empty($prev_records)) {
            foreach ($prev_records as $prev_record) {
                $delete_array[] = $prev_record['id'];
            }
        }

        $subject_allocation = [];
        foreach ($subject_periods_per_week as $subject_data) {
            $subject_allocation[$subject_data['subject_group_subject_id']] = $subject_data['periods'];
        }

        $schedule = [];
        foreach ($days_array as $day) {
            $current_time = $start_time;
            $day_schedule = [];
            
            foreach ($subject_allocation as $subject_id => $remaining_periods) {
                if ($remaining_periods > 0) {
                    $subject_periods_today = ceil($remaining_periods / count($days_array));

                    for ($i = 0; $i < $subject_periods_today; $i++) {
                        $teacher_id = $this->input->post("teacher_id_$subject_id");
                        $room_no = $this->input->post("room_no_$subject_id");
                        $time_increment = $subject_time_slots[array_rand($subject_time_slots)];
                        $end_time = date("h:i A", strtotime("+{$time_increment} minutes", strtotime($current_time)));

                        $conflict = $this->subjecttimetable_model->checkTeacherConflict($teacher_id, $day, $current_time, $end_time);
                        if (!$conflict) {
                            $day_schedule[] = [
                                'day'                      => $day,
                                'class_id'                 => $class_id,
                                'section_id'               => $section_id,
                                'subject_group_id'         => $subject_group_id,
                                'subject_group_subject_id' => $subject_id,
                                'staff_id'                 => $teacher_id,
                                'time_from'                => $current_time,
                                'time_to'                  => $end_time,
                                'start_time'               => $this->customlib->timeFormat($current_time, true),
                                'end_time'                 => $this->customlib->timeFormat($end_time, true),
                                'room_no'                  => $room_no,
                                'session_id'               => $session,
                            ];
                            $current_time = $end_time;
                            $subject_allocation[$subject_id]--;
                        }
                    }
                }
            }
            shuffle($day_schedule);
            $schedule = array_merge($schedule, $day_schedule);
        }

        $this->subjecttimetable_model->add($delete_array, $schedule, []);
        // $this->teachersubject_model->deleteBatch(array_keys($subject_allocation), $dt['id']);

        $this->session->set_flashdata('msg', '<div class="alert alert-success">' . $this->lang->line('success_message') . '</div>');
        redirect('admin/teacher/cbse_assignteacher');
    }
}
    
    // timetable ends here

    public function viewassignteacher()
    {
        $this->session->set_userdata('top_menu', 'Academics');
        $this->session->set_userdata('sub_menu', 'admin/teacher/viewassignteacher');
        $data['title'] = 'Assign Teacher with Class and Subject wise';

        $teacher             = $this->staff_model->getStaffbyroles([1, 2, 4, 8, 10]);
        $data['teacherlist'] = $teacher;
        $subject             = $this->subject_model->get();
        $data['subjectlist'] = $subject;
        $class               = $this->class_model->get();
        $data['classlist']   = $class;
        $userdata            = $this->customlib->getUserData();

        $this->load->view('layout/header', $data);
        $this->load->view('admin/teacher/viewassignTeacher', $data);
        $this->load->view('layout/footer', $data);
        if ($this->input->server('REQUEST_METHOD') == "POST") {
            $loop  = $this->input->post('i');
            $array = array();
            foreach ($loop as $key => $value) {
                $s               = array();
                $s['session_id'] = $this->setting_model->getCurrentSession();
                $class_id        = $this->input->post('class_id');
                $section_id      = $this->input->post('section_id');
                $dt              = $this->classsection_model->getDetailbyClassSection($class_id, $section_id);

                $s['class_section_id'] = $dt['id'];
                $s['teacher_id']       = $this->input->post('teacher_id_' . $value);
                $s['subject_id']       = $this->input->post('subject_id_' . $value);
                $row_id                = $this->input->post('row_id_' . $value);
                if ($row_id == 0) {
                    $insert_id = $this->teachersubject_model->add($s);
                    $array[]   = $insert_id;
                } else {
                    $s['id'] = $row_id;
                    $array[] = $row_id;
                    $this->teachersubject_model->add($s);
                }
            }

            $ids              = $array;
            $class_section_id = $dt['id'];
            $this->teachersubject_model->deleteBatch($ids, $class_section_id);
            $this->session->set_flashdata('msg', '<div class="alert alert-success">' . $this->lang->line('success_message') . '</div>');
            redirect('admin/teacher/assignteacher');
        }
    }

    public function getSubjectTeachers()
    {
        if (!$this->rbac->hasPrivilege('assign_subject', 'can_view')) {
            access_denied();
        }
        $this->form_validation->set_error_delimiters('', '');
        $this->form_validation->set_rules('class_id', $this->lang->line('class'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('section_id', $this->lang->line('section'), 'trim|required|xss_clean');
        if ($this->form_validation->run()) {
            $class_id   = $this->input->post('class_id');
            $section_id = $this->input->post('section_id');
            $dt         = $this->classsection_model->getDetailbyClassSection($class_id, $section_id);
            $data       = $this->teachersubject_model->getDetailByclassAndSection($dt['id']);
            echo json_encode(array('st' => 0, 'msg' => $data));
        } else {
            $data = array(
                'class_id'   => form_error('class_id'),
                'section_id' => form_error('section_id'),
            );
            echo json_encode(array('st' => 1, 'msg' => $data));
        }
    }

    public function view($id)
    {
        if (!$this->rbac->hasPrivilege('assign_subject', 'can_view')) {
            access_denied();
        }
        $data['title']          = 'Teacher List';
        $teacher                = $this->teacher_model->get($id);
        $teachersubject         = $this->teachersubject_model->getTeacherClassSubjects($id);
        $data['teacher']        = $teacher;
        $data['teachersubject'] = $teachersubject;
        $this->load->view('layout/header', $data);
        $this->load->view('admin/teacher/teacherShow', $data);
        $this->load->view('layout/footer', $data);
    }

    public function delete($id)
    {
        if (!$this->rbac->hasPrivilege('assign_subject', 'can_delete')) {
            access_denied();
        }
        $data['title'] = 'Teacher List';
        $this->teacher_model->remove($id);
        redirect('admin/teacher/index');
    }

    public function create()
    {
        if (!$this->rbac->hasPrivilege('assign_subject', 'can_add')) {
            access_denied();
        }
        $data['title']      = 'Add teacher';
        $genderList         = $this->customlib->getGender();
        $data['genderList'] = $genderList;
        $this->form_validation->set_rules('name', $this->lang->line('teacher'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('email', $this->lang->line('email'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('gender', $this->lang->line('gender'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('dob', $this->lang->line('date_of_birth'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('phone', $this->lang->line('phone'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('file', $this->lang->line('image'), 'callback_handle_upload');
        if ($this->form_validation->run() == false) {
            $teacher_result      = $this->teacher_model->get();
            $data['teacherlist'] = $teacher_result;
            $genderList          = $this->customlib->getGender();
            $data['genderList']  = $genderList;
            $this->load->view('layout/header', $data);
            $this->load->view('admin/teacher/teacherCreate', $data);
            $this->load->view('layout/footer', $data);
        } else {
            $data = array(
                'name'     => $this->input->post('name'),
                'email'    => $this->input->post('email'),
                'password' => $this->input->post('password'),
                'sex'      => $this->input->post('gender'),
                'dob'      => date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('dob'))),
                'address'  => $this->input->post('address'),
                'phone'    => $this->input->post('phone'),
                'image'    => 'uploads/student_images/no_image.png',
            );
            $insert_id          = $this->teacher_model->add($data);
            $user_password      = $this->role->get_random_password($chars_min = 6, $chars_max = 6, $use_upper_case = false, $include_numbers = true, $include_special_chars = false);
            $data_student_login = array(
                'username' => $this->teacher_login_prefix . $insert_id,
                'password' => $user_password,
                'user_id'  => $insert_id,
                'role'     => 'teacher',
            );
            $this->user_model->add($data_student_login);
            if (isset($_FILES["file"]) && !empty($_FILES['file']['name'])) {
                $fileInfo = pathinfo($_FILES["file"]["name"]);
                $img_name = $insert_id . '.' . $fileInfo['extension'];
                move_uploaded_file($_FILES["file"]["tmp_name"], "./uploads/teacher_images/" . $img_name);
                $data_img = array('id' => $insert_id, 'image' => 'uploads/teacher_images/' . $img_name);
                $this->teacher_model->add($data_img);
            }
            $teacher_login_detail = array('id' => $insert_id, 'credential_for' => 'teacher', 'username' => $this->teacher_login_prefix . $insert_id, 'password' => $user_password, 'contact_no' => $this->input->post('phone'));

            $this->mailsmsconf->mailsms('login_credential', $teacher_login_detail);

            $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">' . $this->lang->line('success_message') . '</div>');
            redirect('admin/teacher/index');
        }
    }

    public function handle_upload()
    {
        if (isset($_FILES["file"]) && !empty($_FILES['file']['name'])) {
            $allowedExts = array('jpg', 'jpeg', 'png');
            $temp        = explode(".", $_FILES["file"]["name"]);
            $extension   = end($temp);
            if ($_FILES["file"]["error"] > 0) {
                $error .= "Error opening the file<br />";
            }
            if ($_FILES["file"]["type"] != 'image/gif' &&
                $_FILES["file"]["type"] != 'image/jpeg' &&
                $_FILES["file"]["type"] != 'image/png') {

                $this->form_validation->set_message('handle_upload', $this->lang->line('file_type_not_allowed'));
                return false;
            }
            if (!in_array($extension, $allowedExts)) {

                $this->form_validation->set_message('handle_upload', $this->lang->line('extension_not_allowed'));
                return false;
            }
            if ($_FILES["file"]["size"] > 10240000) {

                $this->form_validation->set_message('handle_upload', $this->lang->line('file_size_shoud_be_less_than'));
                return false;
            }
            if ($error == "") {
                return true;
            }
        } else {
            return true;
        }
    }

    public function edit($id)
    {

        if (!$this->rbac->hasPrivilege('assign_subject', 'can_edit')) {
            access_denied();
        }

        $data['title']      = 'Edit Teacher';
        $data['id']         = $id;
        $genderList         = $this->customlib->getGender();
        $data['genderList'] = $genderList;
        $teacher            = $this->teacher_model->get($id);
        $data['teacher']    = $teacher;
        $this->form_validation->set_rules('name', $this->lang->line('teacher'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('email', $this->lang->line('email'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('gender', $this->lang->line('gender'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('dob', $this->lang->line('date_of_birth'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('phone', $this->lang->line('phone'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('file', $this->lang->line('image'), 'callback_handle_upload');

        if ($this->form_validation->run() == false) {

            $teacher_result      = $this->teacher_model->get();
            $data['teacherlist'] = $teacher_result;
            $this->load->view('layout/header', $data);
            $this->load->view('admin/teacher/teacherEdit', $data);
            $this->load->view('layout/footer', $data);
        } else {

            $data = array(
                'id'       => $id,
                'name'     => $this->input->post('name'),
                'email'    => $this->input->post('email'),
                'password' => $this->input->post('password'),
                'sex'      => $this->input->post('gender'),
                'dob'      => date('Y-m-d', $this->customlib->datetostrtotime($this->input->post('dob'))),
                'address'  => $this->input->post('address'),
                'phone'    => $this->input->post('phone'),
            );
            $insert_id = $this->teacher_model->add($data);
            if (isset($_FILES["file"]) && !empty($_FILES['file']['name'])) {
                $fileInfo = pathinfo($_FILES["file"]["name"]);
                $img_name = $id . '.' . $fileInfo['extension'];
                move_uploaded_file($_FILES["file"]["tmp_name"], "./uploads/teacher_images/" . $img_name);
                $data_img = array('id' => $id, 'image' => 'uploads/teacher_images/' . $img_name);
                $this->teacher_model->add($data_img);
            }
            $this->session->set_flashdata('msg', '<div class="alert alert-success text-center">' . $this->lang->line('success_message') . '</div>');
            redirect('admin/teacher/index');
        }
    }

    public function getlogindetail()
    {
        $teacher_id   = $this->input->post('teacher_id');
        $examSchedule = $this->user_model->getTeacherLoginDetails($teacher_id);
        echo json_encode($examSchedule);
    }

    public function assign_class_teacher()
    {
        if (!$this->rbac->hasPrivilege('assign_class_teacher', 'can_view')) {
            access_denied();
        }
        $this->session->set_userdata('top_menu', 'Academics');
        $this->session->set_userdata('sub_menu', 'admin/teacher/assign_class_teacher');
        $data['title']      = 'Add Class Teacher';
        $data['title_list'] = 'Class List';

        $this->form_validation->set_rules(
            'class', $this->lang->line('class'), array(
                'required',
                array('class_exists', array($this->class_model, 'class_teacher_exists')),
            )
        );
        $this->form_validation->set_rules('section', $this->lang->line('section'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('teachers[]', $this->lang->line('class_teacher'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {

        } else {

            $class    = $this->input->post("class");
            $section  = $this->input->post("section");
            $teachers = $this->input->post("teachers");

            $i = 0;
            foreach ($teachers as $key => $value) {

                $classteacherid = $this->input->post("classteacherid");
                if (isset($classteacherid)) {

                    $data = array('id' => $classteacherid[$i],
                        'class_id'         => $class,
                        'section_id'       => $section,
                        'staff_id'         => $teachers[$i],
                        'session_id'       => $this->current_session,
                    );
                } else {
                    $data = array('class_id' => $class,
                        'section_id'             => $section,
                        'staff_id'               => $teachers[$i],
                        'session_id'             => $this->current_session,
                    );
                }
                $i++;
                $this->classteacher_model->addClassTeacher($data);
            }
            $this->session->set_flashdata('msg', '<div class="alert alert-success">' . $this->lang->line('success_message') . '</div>');
            redirect('admin/teacher/assign_class_teacher');
        }
        $classlist         = $this->class_model->get();
        $data['classlist'] = $classlist;

        $sectionlist         = $this->section_model->get();
        $data['sectionlist'] = $sectionlist;

        $assignteacherlist         = $this->class_model->getClassTeacher();
        $data['assignteacherlist'] = $assignteacherlist;

        foreach ($assignteacherlist as $key => $value) {
            $class_id   = $value["class_id"];
            $section_id = $value["section_id"];

            $tlist[] = $this->classteacher_model->teacherByClassSection($class_id, $section_id);
        }
        if (!empty($tlist)) {
            $data["tlist"] = $tlist;
        }
        $teacherlist = $this->staff_model->getStaffbyroles([1, 2, 4, 8, 10]);

        $data['teacherlist'] = $teacherlist;

        $this->load->view('layout/header', $data);
        $this->load->view('class/classTeacher', $data);
        $this->load->view('layout/footer', $data);
    }

    public function classteacheredit1111($class_id, $section_id)
    {
        if (!$this->rbac->hasPrivilege('assign_class_teacher', 'can_edit')) {
            access_denied();
        }

        $result = $this->classteacher_model->teacherByClassSection($class_id, $section_id);

        $data["result"] = $result;

        $assignteacherlist         = $this->class_model->getClassTeacher();
        $data['assignteacherlist'] = $assignteacherlist;
        foreach ($assignteacherlist as $key => $value) {
            $classid   = $value["class_id"];
            $sectionid = $value["section_id"];

            $tlist[] = $this->classteacher_model->teacherByClassSection($classid, $sectionid);
        }

        $data["tlist"]       = $tlist;
        $teacherlist         = $this->staff_model->getStaffbyroles([1, 2, 4, 8, 10]);
        $data['teacherlist'] = $teacherlist;
        $data['class_id']    = $class_id;
        $data['section_id']  = $section_id;
        $classlist           = $this->class_model->get();
        $data['classlist']   = $classlist;
        $sectionlist         = $this->section_model->get();
        $data['sectionlist'] = $sectionlist;

        $this->load->view('layout/header', $data);
        $this->load->view('class/classTeacherEdit', $data);
        $this->load->view('layout/footer', $data);
    }

    public function update_class_teacher($class_id, $section_id)
    {
        $this->session->set_userdata('top_menu', 'Academics');
        $this->session->set_userdata('sub_menu', 'classes/index');
        $data['title']      = 'Add Class Teacher';
        $data['title_list'] = 'Class List';

        $this->form_validation->set_rules(
            'class', $this->lang->line('class'), array(
                'required',
                array('class_exists', array($this->class_model, 'class_teacher_exists')),
            )
        );
        $this->form_validation->set_rules('section', $this->lang->line('section'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('teachers[]', $this->lang->line('class_teacher'), 'trim|required|xss_clean');

        if ($this->form_validation->run() == false) {
            $result = $this->classteacher_model->teacherByClassSection($class_id, $section_id);

            $data["result"] = $result;

            $assignteacherlist         = $this->class_model->getClassTeacher();
            $data['assignteacherlist'] = $assignteacherlist;
            foreach ($assignteacherlist as $key => $value) {
                $classid   = $value["class_id"];
                $sectionid = $value["section_id"];

                $tlist[] = $this->classteacher_model->teacherByClassSection($classid, $sectionid);
            }

            $data["tlist"]       = $tlist;
            $teacherlist         = $this->staff_model->getStaffbyroles([1, 2, 4, 8, 10]);
            $data['teacherlist'] = $teacherlist;
            $data['class_id'] = $class_id;
            $data['section_id'] = $section_id;
            $classlist         = $this->class_model->get();
            $data['classlist'] = $classlist;
            $sectionlist         = $this->section_model->get();
            $data['sectionlist'] = $sectionlist;
        } else {

            $section      = $this->input->post('section');
            $prev_teacher = $this->input->post('classteacherid');
            $staff_id     = $this->input->post('teachers');
            $class_id     = $this->input->post('class');
            if (!isset($prev_teacher)) {
                $prev_teacher = array();
            }
            $add_result    = array_diff($staff_id, $prev_teacher);
            $delete_result = array_diff($prev_teacher, $staff_id);

            if (!empty($add_result)) {
                $teacher_batch_array = array();
                foreach ($add_result as $teacher_add_key => $teacher_add_value) {
                    $teacher_batch_array[] = $teacher_add_value;
                }

                $insert_array = array();
                foreach ($teacher_batch_array as $vec_key => $vec_value) {

                    $vehicle_array = array(
                        'class_id'   => $class_id,
                        'section_id' => $section,
                        'staff_id'   => $vec_value,
                        'session_id' => $this->current_session,
                    );
                    $this->classteacher_model->addClassTeacher($vehicle_array);
                    $insert_array[] = $vehicle_array;
                }
            } else {
                $prev_class_id   = $this->input->post('prev_class_id');
                $prev_section_id = $this->input->post('prev_section_id');
                $previd          = $this->input->post('previd');

                if (!empty($previd)) {

                    if ($prev_class_id != $class_id || $prev_section_id != $section) {
                        $this->classteacher_model->updateTeacher($previd, $class_id, $section);
                    }
                }
            }

            if (!empty($delete_result)) {
                $classteacher_delete_array = array();
                foreach ($delete_result as $vec_delete_key => $vec_delete_value) {
                    $classteacher_delete_array[] = $vec_delete_value;
                }

                $this->classteacher_model->delete($class_id, $section, $classteacher_delete_array);
            }
            $this->session->set_flashdata('msg', '<div class="alert alert-success">' . $this->lang->line('update_message') . '</div>');
            redirect('admin/teacher/assign_class_teacher');
        }

        $this->load->view('layout/header', $data);
        $this->load->view('class/classTeacherEdit', $data);
        $this->load->view('layout/footer', $data);
    }

    public function classteacherdelete($class_id, $section_id)
    {
        if ((!empty($class_id)) && (!empty($section_id))) {

            $this->classteacher_model->delete($class_id, $section_id, null);
            $this->session->set_flashdata('msg', '<div class="alert alert-success text-center">' . $this->lang->line('delete_message') . '</div>');
            redirect("admin/teacher/assign_class_teacher");
        }
    }

}
