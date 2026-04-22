<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2025-06-02 04:32:43 --> Severity: error --> Exception: syntax error, unexpected 'echo' (T_ECHO), expecting function (T_FUNCTION) or const (T_CONST) /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/Student.php 16
ERROR - 2025-06-02 04:32:51 --> Severity: error --> Exception: syntax error, unexpected 'echo' (T_ECHO), expecting function (T_FUNCTION) or const (T_CONST) /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/Student.php 16
ERROR - 2025-06-02 04:32:52 --> Severity: error --> Exception: syntax error, unexpected 'echo' (T_ECHO), expecting function (T_FUNCTION) or const (T_CONST) /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/Student.php 16
ERROR - 2025-06-02 11:10:12 --> Severity: error --> Exception: syntax error, unexpected 'echo' (T_ECHO), expecting function (T_FUNCTION) or const (T_CONST) /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/Student.php 16
ERROR - 2025-06-02 11:10:12 --> Severity: error --> Exception: syntax error, unexpected 'echo' (T_ECHO), expecting function (T_FUNCTION) or const (T_CONST) /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/Student.php 16
ERROR - 2025-06-02 11:12:01 --> Severity: error --> Exception: syntax error, unexpected 'echo' (T_ECHO), expecting function (T_FUNCTION) or const (T_CONST) /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/Student.php 16
ERROR - 2025-06-02 11:18:09 --> Could not find the language line "student_fees1"
ERROR - 2025-06-02 11:18:19 --> Could not find the language line "student_fees1"
ERROR - 2025-06-02 16:48:45 --> Severity: error --> Exception: syntax error, unexpected 'echo' (T_ECHO), expecting function (T_FUNCTION) or const (T_CONST) /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/Student.php 16
ERROR - 2025-06-02 16:51:25 --> Severity: error --> Exception: syntax error, unexpected 'echo' (T_ECHO), expecting function (T_FUNCTION) or const (T_CONST) /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/Student.php 16
ERROR - 2025-06-02 16:51:30 --> Severity: error --> Exception: syntax error, unexpected end of file /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/Student.php 2270
ERROR - 2025-06-02 16:56:59 --> Severity: error --> Exception: Call to undefined method Student_model::get_all_students() /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/Student.php 7043
ERROR - 2025-06-02 16:59:21 --> Severity: error --> Exception: Call to undefined method Student_model::get_all_students() /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/Student.php 7043
ERROR - 2025-06-02 16:59:22 --> Severity: error --> Exception: Call to undefined method Student_model::get_all_students() /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/Student.php 7043
ERROR - 2025-06-02 16:59:24 --> Severity: error --> Exception: Call to undefined method Student_model::get_all_students() /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/Student.php 7043
ERROR - 2025-06-02 16:59:25 --> Severity: error --> Exception: Call to undefined method Student_model::get_all_students() /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/Student.php 7043
ERROR - 2025-06-02 16:59:58 --> Severity: error --> Exception: syntax error, unexpected end of file /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/Student.php 2270
ERROR - 2025-06-02 17:01:18 --> Could not find the language line "class1"
ERROR - 2025-06-02 17:05:25 --> Query error: Unknown column 'certificatecounts.sessionid' in 'WHERE' - Invalid query: SELECT `certificatecounts`.*, `students`.`firstname`, `students`.`lastname`, `students`.`middlename`, `students`.`admission_no`, `students`.`gender`, `student_session`.`class_id`, `student_session`.`section_id`, `classes`.`class` as `class_name`, `sections`.`section` as `section_name`, `staff`.`name` as `staff_name`
FROM `certificatecounts`
JOIN `students` ON `students`.`id` = `certificatecounts`.`student_id`
JOIN `student_session` ON `student_session`.`student_id` = `students`.`id`
JOIN `classes` ON `classes`.`id` = `student_session`.`class_id`
JOIN `sections` ON `sections`.`id` = `student_session`.`section_id`
LEFT JOIN `staff` ON `staff`.`id` = `certificatecounts`.`user_id`
WHERE `certificatecounts`.`sessionid` = '19'
ERROR - 2025-06-02 17:06:09 --> Could not find the language line "class1"
ERROR - 2025-06-02 17:07:08 --> Could not find the language line "class1"
ERROR - 2025-06-02 17:07:34 --> Severity: Notice --> Undefined index: admin_panel_whatsapp /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-06-02 17:07:34 --> Severity: Notice --> Undefined index: admin_panel_whatsapp /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-06-02 17:07:34 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-06-02 17:07:34 --> Severity: Notice --> Undefined variable: count /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/student/studentEdit.php 66
ERROR - 2025-06-02 17:09:19 --> Severity: Notice --> Undefined index: admin_panel_whatsapp /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-06-02 17:09:19 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-06-02 17:09:19 --> Severity: Notice --> Undefined variable: count /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/student/studentEdit.php 66
ERROR - 2025-06-02 17:11:07 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-06-02 17:11:07 --> Severity: Notice --> Undefined variable: count /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/student/studentEdit.php 66
ERROR - 2025-06-02 17:27:23 --> Could not find the language line "class1"
ERROR - 2025-06-02 17:28:11 --> Severity: Notice --> Undefined index: sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2113
ERROR - 2025-06-02 17:28:11 --> Severity: Notice --> Undefined index: sch_recog_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2115
ERROR - 2025-06-02 17:28:11 --> Severity: Notice --> Undefined index: sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2117
ERROR - 2025-06-02 17:28:11 --> Severity: error --> Exception: FPDF error: Not a PNG file: https://finalschool710.dolittletech.co.in//uploads/qr_image/2.png /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 270
ERROR - 2025-06-02 17:34:03 --> Severity: Notice --> Undefined index: sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2117
ERROR - 2025-06-02 17:34:04 --> Severity: error --> Exception: FPDF error: Not a PNG file: https://finalschool710.dolittletech.co.in//uploads/qr_image/2.png /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 270
ERROR - 2025-06-02 17:34:23 --> Severity: error --> Exception: FPDF error: Not a PNG file: https://finalschool710.dolittletech.co.in//uploads/qr_image/2.png /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 270
ERROR - 2025-06-02 17:35:54 --> Severity: error --> Exception: FPDF error: Not a PNG file: https://finalschool710.dolittletech.co.in//uploads/qr_image/2.png /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 270
ERROR - 2025-06-02 17:35:59 --> Severity: error --> Exception: FPDF error: Image file name is empty /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 270
ERROR - 2025-06-02 17:36:02 --> Severity: error --> Exception: FPDF error: Image file name is empty /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 270
ERROR - 2025-06-02 17:36:06 --> Severity: error --> Exception: FPDF error: Image file name is empty /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 270
ERROR - 2025-06-02 18:22:45 --> Could not find the language line "by_date1"
ERROR - 2025-06-02 18:22:50 --> Could not find the language line "by_date1"
ERROR - 2025-06-02 18:22:56 --> Could not find the language line "by_date1"
ERROR - 2025-06-02 18:23:16 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-06-02 18:23:16 --> Severity: Notice --> Undefined variable: count /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/student/studentEdit.php 66
ERROR - 2025-06-02 18:32:15 --> Severity: error --> Exception: syntax error, unexpected ')', expecting ';' or ',' /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/student/studentShow.php 48
ERROR - 2025-06-02 18:32:46 --> Severity: error --> Exception: syntax error, unexpected ')', expecting ';' or ',' /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/student/studentShow.php 48
