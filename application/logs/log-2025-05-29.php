<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2025-05-29 04:50:54 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 259
ERROR - 2025-05-29 04:50:55 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 259
ERROR - 2025-05-29 04:52:37 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-05-29 04:52:37 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-05-29 04:52:37 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-05-29 04:52:37 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-05-29 04:52:37 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-05-29 04:52:37 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-05-29 04:52:37 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-05-29 04:52:37 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-05-29 04:52:54 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 259
ERROR - 2025-05-29 04:52:55 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 259
ERROR - 2025-05-29 04:55:01 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 259
ERROR - 2025-05-29 04:55:02 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 259
ERROR - 2025-05-29 04:57:10 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 259
ERROR - 2025-05-29 04:57:11 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 259
ERROR - 2025-05-29 04:59:20 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 259
ERROR - 2025-05-29 04:59:21 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 259
ERROR - 2025-05-29 05:09:29 --> Could not find the language line "class1"
ERROR - 2025-05-29 05:19:30 --> Query error: Unknown column 'cbse_exam_group_class_batch_exam_subjects.cbse_exam_group_class_batch_exams_id' in 'WHERE' - Invalid query: SELECT `cbse_exam_group_class_batch_exams`.*, IFNULL(exam_group_exam_connections.id, 0) as `exam_group_exam_connection_id`, IFNULL(exam_group_exam_connections.exam_weightage, "0.00") as exam_weightage, (select COUNT(*) from cbse_exam_group_class_batch_exam_subjects WHERE cbse_exam_group_class_batch_exam_subjects.cbse_exam_group_class_batch_exams_id = cbse_exam_group_class_batch_exams.id) as `total_subjects`
FROM `cbse_exam_group_class_batch_exams`
LEFT JOIN `exam_group_exam_connections` ON `exam_group_exam_connections`.`exam_group_id` = `cbse_exam_group_class_batch_exams`.`exam_group_id` and `exam_group_exam_connections`.`cbse_exam_group_class_batch_exams_id` = `cbse_exam_group_class_batch_exams`.`id`
WHERE `cbse_exam_group_class_batch_exams`.`exam_group_id` = '3'
ORDER BY `cbse_exam_group_class_batch_exams`.`id` ASC
ERROR - 2025-05-29 05:19:38 --> Query error: Unknown column 'cbse_exam_group_class_batch_exam_subjects.cbse_exam_group_class_batch_exams_id' in 'WHERE' - Invalid query: SELECT `cbse_exam_group_class_batch_exams`.*, IFNULL(exam_group_exam_connections.id, 0) as `exam_group_exam_connection_id`, IFNULL(exam_group_exam_connections.exam_weightage, "0.00") as exam_weightage, (select COUNT(*) from cbse_exam_group_class_batch_exam_subjects WHERE cbse_exam_group_class_batch_exam_subjects.cbse_exam_group_class_batch_exams_id = cbse_exam_group_class_batch_exams.id) as `total_subjects`
FROM `cbse_exam_group_class_batch_exams`
LEFT JOIN `exam_group_exam_connections` ON `exam_group_exam_connections`.`exam_group_id` = `cbse_exam_group_class_batch_exams`.`exam_group_id` and `exam_group_exam_connections`.`cbse_exam_group_class_batch_exams_id` = `cbse_exam_group_class_batch_exams`.`id`
WHERE `cbse_exam_group_class_batch_exams`.`exam_group_id` = '3'
ORDER BY `cbse_exam_group_class_batch_exams`.`id` ASC
ERROR - 2025-05-29 05:25:46 --> Could not find the language line "class1"
ERROR - 2025-05-29 07:25:21 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'and `student_fees_master`.`fee_session_group_id`=`fee_session_groups`.`id`
LE...' at line 4 - Invalid query: SELECT `fee_session_groups`.*, `fee_groups`.`name` as `group_name`, IFNULL(student_fees_master.id, 0) as `student_fees_master_id`, `student_session`.`student_id`, `fee_groups`.`nature`
FROM `fee_session_groups`
JOIN `fee_groups` ON `fee_groups`.`id` = `fee_session_groups`.`fee_groups_id`
LEFT JOIN `student_fees_master` ON `student_fees_master`.`student_session_id`= and `student_fees_master`.`fee_session_group_id`=`fee_session_groups`.`id`
LEFT JOIN `student_session` ON `student_session`.`id` = `student_fees_master`.`student_session_id`
WHERE `fee_session_groups`.`session_id` = '27'
AND `fee_groups`.`is_system` = 0
ORDER BY `student_fees_master_id` DESC
ERROR - 2025-05-29 08:17:08 --> Severity: error --> Exception: Call to undefined function set_magic_quotes_runtime() /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 1044
ERROR - 2025-05-29 08:19:30 --> Severity: error --> Exception: Call to undefined function set_magic_quotes_runtime() /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 1044
ERROR - 2025-05-29 08:21:23 --> Severity: Notice --> Undefined index: sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2113
ERROR - 2025-05-29 08:21:24 --> Severity: Notice --> Undefined index: sch_recog_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2115
ERROR - 2025-05-29 08:21:24 --> Severity: Notice --> Undefined index: sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2117
ERROR - 2025-05-29 08:21:24 --> Severity: error --> Exception: Call to undefined function set_magic_quotes_runtime() /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 1044
ERROR - 2025-05-29 08:24:39 --> Severity: Notice --> Undefined index: sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2113
ERROR - 2025-05-29 08:24:39 --> Severity: Notice --> Undefined index: sch_recog_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2115
ERROR - 2025-05-29 08:24:39 --> Severity: Notice --> Undefined index: sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2117
ERROR - 2025-05-29 08:24:39 --> Severity: error --> Exception: Call to undefined function set_magic_quotes_runtime() /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 1044
ERROR - 2025-05-29 08:30:11 --> Severity: Notice --> Undefined index: sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2113
ERROR - 2025-05-29 08:30:11 --> Severity: Notice --> Undefined index: sch_recog_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2115
ERROR - 2025-05-29 08:30:11 --> Severity: Notice --> Undefined index: sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2117
ERROR - 2025-05-29 08:30:11 --> Severity: error --> Exception: Call to undefined function set_magic_quotes_runtime() /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 1044
ERROR - 2025-05-29 08:30:19 --> Severity: Notice --> Undefined index: sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2113
ERROR - 2025-05-29 08:30:19 --> Severity: Notice --> Undefined index: sch_recog_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2115
ERROR - 2025-05-29 08:30:19 --> Severity: Notice --> Undefined index: sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2117
ERROR - 2025-05-29 08:30:19 --> Severity: error --> Exception: Call to undefined function set_magic_quotes_runtime() /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 1044
ERROR - 2025-05-29 08:30:22 --> Severity: Notice --> Undefined index: sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2113
ERROR - 2025-05-29 08:30:22 --> Severity: Notice --> Undefined index: sch_recog_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2115
ERROR - 2025-05-29 08:30:22 --> Severity: Notice --> Undefined index: sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2117
ERROR - 2025-05-29 08:30:22 --> Severity: error --> Exception: Call to undefined function set_magic_quotes_runtime() /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 1044
ERROR - 2025-05-29 08:30:28 --> Severity: Notice --> Undefined index: sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2113
ERROR - 2025-05-29 08:30:28 --> Severity: Notice --> Undefined index: sch_recog_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2115
ERROR - 2025-05-29 08:30:28 --> Severity: Notice --> Undefined index: sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2117
ERROR - 2025-05-29 08:30:28 --> Severity: error --> Exception: Call to undefined function set_magic_quotes_runtime() /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 1044
ERROR - 2025-05-29 08:31:01 --> Severity: Notice --> Undefined index: sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2113
ERROR - 2025-05-29 08:31:01 --> Severity: Notice --> Undefined index: sch_recog_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2115
ERROR - 2025-05-29 08:31:01 --> Severity: Notice --> Undefined index: sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2117
ERROR - 2025-05-29 08:31:01 --> Severity: error --> Exception: Call to undefined function set_magic_quotes_runtime() /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 1044
ERROR - 2025-05-29 08:31:31 --> Severity: error --> Exception: Call to undefined function set_magic_quotes_runtime() /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 1044
ERROR - 2025-05-29 08:31:44 --> Severity: Notice --> Undefined index: sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2113
ERROR - 2025-05-29 08:31:44 --> Severity: Notice --> Undefined index: sch_recog_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2115
ERROR - 2025-05-29 08:31:44 --> Severity: Notice --> Undefined index: sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2117
ERROR - 2025-05-29 08:31:44 --> Severity: error --> Exception: Call to undefined function set_magic_quotes_runtime() /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 1044
ERROR - 2025-05-29 08:33:08 --> Severity: Notice --> Undefined variable: UDISENumber /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2183
ERROR - 2025-05-29 08:33:08 --> Severity: error --> Exception: Call to undefined function set_magic_quotes_runtime() /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 1044
ERROR - 2025-05-29 08:34:13 --> Severity: error --> Exception: Class 'FPDF' not found /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2177
ERROR - 2025-05-29 08:34:48 --> Severity: error --> Exception: Call to undefined function set_magic_quotes_runtime() /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 1044
ERROR - 2025-05-29 08:35:08 --> Severity: error --> Exception: Call to undefined function set_magic_quotes_runtime() /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 1044
ERROR - 2025-05-29 08:35:24 --> Severity: Notice --> Undefined index: sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2113
ERROR - 2025-05-29 08:35:24 --> Severity: Notice --> Undefined index: sch_recog_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2115
ERROR - 2025-05-29 08:35:24 --> Severity: Notice --> Undefined index: sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2117
ERROR - 2025-05-29 08:35:25 --> Severity: error --> Exception: Call to undefined function set_magic_quotes_runtime() /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 1044
ERROR - 2025-05-29 08:36:53 --> Severity: Notice --> Undefined variable: UDISENumber /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2219
ERROR - 2025-05-29 08:36:53 --> Severity: error --> Exception: Call to undefined function set_magic_quotes_runtime() /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 1044
ERROR - 2025-05-29 08:38:45 --> Severity: error --> Exception: Call to undefined function set_magic_quotes_runtime() /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 1044
ERROR - 2025-05-29 08:38:59 --> Severity: error --> Exception: Call to undefined function set_magic_quotes_runtime() /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 1044
ERROR - 2025-05-29 08:39:18 --> Severity: error --> Exception: Call to undefined function set_magic_quotes_runtime() /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 1044
ERROR - 2025-05-29 08:39:21 --> Severity: error --> Exception: Call to undefined function set_magic_quotes_runtime() /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 1044
ERROR - 2025-05-29 08:39:22 --> Severity: error --> Exception: Call to undefined function set_magic_quotes_runtime() /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 1044
ERROR - 2025-05-29 08:39:31 --> Severity: error --> Exception: Call to undefined function set_magic_quotes_runtime() /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 1044
ERROR - 2025-05-29 08:39:59 --> Severity: error --> Exception: Call to undefined function set_magic_quotes_runtime() /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 1044
ERROR - 2025-05-29 08:40:31 --> Severity: Notice --> Undefined index: sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2113
ERROR - 2025-05-29 08:40:31 --> Severity: Notice --> Undefined index: sch_recog_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2115
ERROR - 2025-05-29 08:40:31 --> Severity: Notice --> Undefined index: sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2117
ERROR - 2025-05-29 08:40:32 --> Severity: error --> Exception: Call to undefined function set_magic_quotes_runtime() /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 1044
ERROR - 2025-05-29 08:47:04 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2059
ERROR - 2025-05-29 08:47:04 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2065
ERROR - 2025-05-29 08:47:04 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2081
ERROR - 2025-05-29 08:47:04 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2093
ERROR - 2025-05-29 08:47:04 --> Severity: Notice --> Undefined index: sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2101
ERROR - 2025-05-29 08:47:04 --> Severity: Notice --> Undefined index: sch_recog_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2103
ERROR - 2025-05-29 08:47:04 --> Severity: Notice --> Undefined index: sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2105
ERROR - 2025-05-29 08:47:04 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2221
ERROR - 2025-05-29 08:47:04 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2221
ERROR - 2025-05-29 08:47:04 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2221
ERROR - 2025-05-29 08:47:04 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2223
ERROR - 2025-05-29 08:47:04 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2223
ERROR - 2025-05-29 08:47:04 --> Severity: error --> Exception: Call to undefined function set_magic_quotes_runtime() /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 1044
ERROR - 2025-05-29 08:47:04 --> Severity: Warning --> Cannot modify header information - headers already sent by (output started at /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Exceptions.php:272) /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Common.php 571
ERROR - 2025-05-29 08:49:53 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2059
ERROR - 2025-05-29 08:49:53 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2065
ERROR - 2025-05-29 08:49:53 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2081
ERROR - 2025-05-29 08:49:53 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2093
ERROR - 2025-05-29 08:49:53 --> Severity: Notice --> Undefined index: sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2101
ERROR - 2025-05-29 08:49:53 --> Severity: Notice --> Undefined index: sch_recog_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2103
ERROR - 2025-05-29 08:49:53 --> Severity: Notice --> Undefined index: sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2105
ERROR - 2025-05-29 08:49:53 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2221
ERROR - 2025-05-29 08:49:53 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2221
ERROR - 2025-05-29 08:49:53 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2221
ERROR - 2025-05-29 08:49:53 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2223
ERROR - 2025-05-29 08:49:53 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2223
ERROR - 2025-05-29 08:49:54 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2255
ERROR - 2025-05-29 08:49:54 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2291
ERROR - 2025-05-29 08:49:54 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2291
ERROR - 2025-05-29 08:49:54 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2291
ERROR - 2025-05-29 08:49:54 --> Severity: error --> Exception: FPDF error: Not a PNG file: https://finalschool710.dolittletech.co.in//uploads/qr_image/1.png /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 270
ERROR - 2025-05-29 08:49:54 --> Severity: Warning --> Cannot modify header information - headers already sent by (output started at /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Exceptions.php:272) /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Common.php 571
ERROR - 2025-05-29 08:50:23 --> Severity: error --> Exception: FPDF error: Not a PNG file: https://finalschool710.dolittletech.co.in//uploads/qr_image/1.png /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 270
ERROR - 2025-05-29 08:50:34 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2059
ERROR - 2025-05-29 08:50:34 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2065
ERROR - 2025-05-29 08:50:34 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2081
ERROR - 2025-05-29 08:50:34 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2093
ERROR - 2025-05-29 08:50:34 --> Severity: Notice --> Undefined index: sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2101
ERROR - 2025-05-29 08:50:34 --> Severity: Notice --> Undefined index: sch_recog_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2103
ERROR - 2025-05-29 08:50:34 --> Severity: Notice --> Undefined index: sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2105
ERROR - 2025-05-29 08:50:34 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2221
ERROR - 2025-05-29 08:50:34 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2221
ERROR - 2025-05-29 08:50:34 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2221
ERROR - 2025-05-29 08:50:34 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2223
ERROR - 2025-05-29 08:50:34 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2223
ERROR - 2025-05-29 08:50:35 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2255
ERROR - 2025-05-29 08:50:35 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2291
ERROR - 2025-05-29 08:50:35 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2291
ERROR - 2025-05-29 08:50:35 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2291
ERROR - 2025-05-29 08:50:35 --> Severity: error --> Exception: FPDF error: Not a PNG file: https://finalschool710.dolittletech.co.in//uploads/qr_image/1.png /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 270
ERROR - 2025-05-29 08:50:35 --> Severity: Warning --> Cannot modify header information - headers already sent by (output started at /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Exceptions.php:272) /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Common.php 571
ERROR - 2025-05-29 08:53:00 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2059
ERROR - 2025-05-29 08:53:00 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2065
ERROR - 2025-05-29 08:53:00 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2081
ERROR - 2025-05-29 08:53:00 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2093
ERROR - 2025-05-29 08:53:00 --> Severity: Notice --> Undefined index: sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2101
ERROR - 2025-05-29 08:53:00 --> Severity: Notice --> Undefined index: sch_recog_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2103
ERROR - 2025-05-29 08:53:00 --> Severity: Notice --> Undefined index: sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2105
ERROR - 2025-05-29 08:53:00 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2221
ERROR - 2025-05-29 08:53:00 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2221
ERROR - 2025-05-29 08:53:00 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2221
ERROR - 2025-05-29 08:53:00 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2223
ERROR - 2025-05-29 08:53:00 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2223
ERROR - 2025-05-29 08:53:00 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2255
ERROR - 2025-05-29 08:53:00 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2291
ERROR - 2025-05-29 08:53:00 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2291
ERROR - 2025-05-29 08:53:00 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2291
ERROR - 2025-05-29 08:53:00 --> Severity: error --> Exception: FPDF error: Not a PNG file: https://finalschool710.dolittletech.co.in//uploads/qr_image/1.png /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 270
ERROR - 2025-05-29 08:53:00 --> Severity: Warning --> Cannot modify header information - headers already sent by (output started at /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Exceptions.php:272) /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Common.php 571
ERROR - 2025-05-29 08:53:27 --> Severity: error --> Exception: FPDF error: Not a PNG file: https://finalschool710.dolittletech.co.in//uploads/qr_image/1.png /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 270
ERROR - 2025-05-29 08:54:20 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2059
ERROR - 2025-05-29 08:54:20 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2065
ERROR - 2025-05-29 08:54:20 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2081
ERROR - 2025-05-29 08:54:20 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2093
ERROR - 2025-05-29 08:54:20 --> Severity: Notice --> Undefined index: sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2101
ERROR - 2025-05-29 08:54:20 --> Severity: Notice --> Undefined index: sch_recog_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2103
ERROR - 2025-05-29 08:54:20 --> Severity: Notice --> Undefined index: sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2105
ERROR - 2025-05-29 08:54:20 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2221
ERROR - 2025-05-29 08:54:20 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2221
ERROR - 2025-05-29 08:54:20 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2221
ERROR - 2025-05-29 08:54:20 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2223
ERROR - 2025-05-29 08:54:20 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2223
ERROR - 2025-05-29 08:54:20 --> Severity: error --> Exception: Call to undefined function set_magic_quotes_runtime() /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 1044
ERROR - 2025-05-29 08:54:20 --> Severity: Warning --> Cannot modify header information - headers already sent by (output started at /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Exceptions.php:272) /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Common.php 571
ERROR - 2025-05-29 08:54:48 --> Severity: error --> Exception: Call to undefined function set_magic_quotes_runtime() /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 1044
ERROR - 2025-05-29 08:54:56 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2059
ERROR - 2025-05-29 08:54:56 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2065
ERROR - 2025-05-29 08:54:56 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2081
ERROR - 2025-05-29 08:54:56 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2093
ERROR - 2025-05-29 08:54:56 --> Severity: Notice --> Undefined index: sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2101
ERROR - 2025-05-29 08:54:56 --> Severity: Notice --> Undefined index: sch_recog_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2103
ERROR - 2025-05-29 08:54:56 --> Severity: Notice --> Undefined index: sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2105
ERROR - 2025-05-29 08:54:56 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2221
ERROR - 2025-05-29 08:54:56 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2221
ERROR - 2025-05-29 08:54:56 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2221
ERROR - 2025-05-29 08:54:56 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2223
ERROR - 2025-05-29 08:54:56 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2223
ERROR - 2025-05-29 08:54:56 --> Severity: error --> Exception: Call to undefined function set_magic_quotes_runtime() /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 1044
ERROR - 2025-05-29 08:54:56 --> Severity: Warning --> Cannot modify header information - headers already sent by (output started at /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Exceptions.php:272) /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Common.php 571
ERROR - 2025-05-29 08:56:23 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2059
ERROR - 2025-05-29 08:56:23 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2065
ERROR - 2025-05-29 08:56:23 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2081
ERROR - 2025-05-29 08:56:23 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2093
ERROR - 2025-05-29 08:56:23 --> Severity: Notice --> Undefined index: sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2101
ERROR - 2025-05-29 08:56:23 --> Severity: Notice --> Undefined index: sch_recog_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2103
ERROR - 2025-05-29 08:56:23 --> Severity: Notice --> Undefined index: sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2105
ERROR - 2025-05-29 08:56:23 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2221
ERROR - 2025-05-29 08:56:23 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2221
ERROR - 2025-05-29 08:56:23 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2221
ERROR - 2025-05-29 08:56:23 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2223
ERROR - 2025-05-29 08:56:23 --> Severity: Notice --> Trying to access array offset on value of type null /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2223
ERROR - 2025-05-29 08:56:23 --> Severity: error --> Exception: Call to undefined function set_magic_quotes_runtime() /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 1044
ERROR - 2025-05-29 08:56:23 --> Severity: Warning --> Cannot modify header information - headers already sent by (output started at /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Exceptions.php:272) /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Common.php 571
ERROR - 2025-05-29 09:08:01 --> Severity: error --> Exception: Call to undefined function set_magic_quotes_runtime() /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 2087
ERROR - 2025-05-29 09:08:10 --> Severity: error --> Exception: Call to undefined function set_magic_quotes_runtime() /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 2087
ERROR - 2025-05-29 09:08:10 --> Severity: error --> Exception: Call to undefined function set_magic_quotes_runtime() /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 2087
ERROR - 2025-05-29 09:08:53 --> Severity: error --> Exception: Call to undefined function set_magic_quotes_runtime() /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 2087
ERROR - 2025-05-29 09:09:38 --> Severity: error --> Exception: Call to undefined function set_magic_quotes_runtime() /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 1044
ERROR - 2025-05-29 09:09:51 --> Severity: Notice --> Undefined index: sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2113
ERROR - 2025-05-29 09:09:51 --> Severity: Notice --> Undefined index: sch_recog_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2115
ERROR - 2025-05-29 09:09:51 --> Severity: Notice --> Undefined index: sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2117
ERROR - 2025-05-29 09:09:51 --> Severity: error --> Exception: Call to undefined function set_magic_quotes_runtime() /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 1044
ERROR - 2025-05-29 09:12:06 --> Severity: Notice --> Undefined index: sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2113
ERROR - 2025-05-29 09:12:06 --> Severity: Notice --> Undefined index: sch_recog_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2115
ERROR - 2025-05-29 09:12:06 --> Severity: Notice --> Undefined index: sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2117
ERROR - 2025-05-29 09:12:06 --> Severity: error --> Exception: Call to undefined function set_magic_quotes_runtime() /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 1054
ERROR - 2025-05-29 09:12:25 --> Severity: Notice --> Undefined index: sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2113
ERROR - 2025-05-29 09:12:25 --> Severity: Notice --> Undefined index: sch_recog_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2115
ERROR - 2025-05-29 09:12:25 --> Severity: Notice --> Undefined index: sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2117
ERROR - 2025-05-29 09:12:25 --> Severity: error --> Exception: Call to undefined function set_magic_quotes_runtime() /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 1044
ERROR - 2025-05-29 09:14:34 --> Could not find the language line "class1"
ERROR - 2025-05-29 09:19:44 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 259
ERROR - 2025-05-29 09:19:46 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 259
ERROR - 2025-05-29 09:22:09 --> Severity: Notice --> Undefined index: sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2113
ERROR - 2025-05-29 09:22:09 --> Severity: Notice --> Undefined index: sch_recog_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2115
ERROR - 2025-05-29 09:22:09 --> Severity: Notice --> Undefined index: sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2117
ERROR - 2025-05-29 09:22:09 --> Severity: error --> Exception: Call to undefined function set_magic_quotes_runtime() /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 1044
ERROR - 2025-05-29 09:23:09 --> Severity: Notice --> Undefined index: sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2113
ERROR - 2025-05-29 09:23:09 --> Severity: Notice --> Undefined index: sch_recog_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2115
ERROR - 2025-05-29 09:23:09 --> Severity: Notice --> Undefined index: sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2117
ERROR - 2025-05-29 09:23:10 --> Severity: error --> Exception: FPDF error: Not a PNG file: https://finalschool710.dolittletech.co.in//uploads/qr_image/1.png /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 270
ERROR - 2025-05-29 09:23:58 --> Severity: error --> Exception: FPDF error: Not a PNG file: https://finalschool710.dolittletech.co.in//uploads/qr_image/1.png /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 270
ERROR - 2025-05-29 09:24:04 --> Severity: error --> Exception: FPDF error: Not a PNG file: https://finalschool710.dolittletech.co.in//uploads/qr_image/1.png /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 270
ERROR - 2025-05-29 09:24:18 --> Severity: Notice --> Undefined index: sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2113
ERROR - 2025-05-29 09:24:18 --> Severity: Notice --> Undefined index: sch_recog_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2115
ERROR - 2025-05-29 09:24:18 --> Severity: Notice --> Undefined index: sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2117
ERROR - 2025-05-29 09:24:18 --> Severity: error --> Exception: FPDF error: Not a PNG file: https://finalschool710.dolittletech.co.in//uploads/qr_image/1.png /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 270
ERROR - 2025-05-29 09:32:41 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 259
ERROR - 2025-05-29 09:32:42 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 259
ERROR - 2025-05-29 09:45:12 --> Severity: Notice --> Undefined index: sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2113
ERROR - 2025-05-29 09:45:12 --> Severity: Notice --> Undefined index: sch_recog_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2115
ERROR - 2025-05-29 09:45:12 --> Severity: Notice --> Undefined index: sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2117
ERROR - 2025-05-29 09:45:12 --> Severity: error --> Exception: FPDF error: Not a PNG file: https://finalschool710.dolittletech.co.in//uploads/qr_image/1.png /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 270
ERROR - 2025-05-29 09:45:16 --> Severity: Notice --> Undefined index: sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2113
ERROR - 2025-05-29 09:45:16 --> Severity: Notice --> Undefined index: sch_recog_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2115
ERROR - 2025-05-29 09:45:16 --> Severity: Notice --> Undefined index: sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2117
ERROR - 2025-05-29 09:45:17 --> Severity: error --> Exception: FPDF error: Not a PNG file: https://finalschool710.dolittletech.co.in//uploads/qr_image/1.png /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 270
ERROR - 2025-05-29 09:58:10 --> Severity: Notice --> Undefined index: sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2115
ERROR - 2025-05-29 09:58:10 --> Severity: Notice --> Undefined index: sch_recog_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2117
ERROR - 2025-05-29 09:58:10 --> Severity: Notice --> Undefined index: sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2119
ERROR - 2025-05-29 09:58:10 --> Severity: error --> Exception: FPDF error: Image file name is empty /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 270
ERROR - 2025-05-29 09:58:10 --> Severity: Warning --> Cannot modify header information - headers already sent by (output started at /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/BarcodeQR/BarcodeQR.php:106) /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Common.php 571
ERROR - 2025-05-29 09:58:28 --> Severity: Notice --> Undefined index: sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2115
ERROR - 2025-05-29 09:58:28 --> Severity: Notice --> Undefined index: sch_recog_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2117
ERROR - 2025-05-29 09:58:28 --> Severity: Notice --> Undefined index: sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2119
ERROR - 2025-05-29 09:58:28 --> Severity: error --> Exception: FPDF error: Image file name is empty /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 270
ERROR - 2025-05-29 09:58:28 --> Severity: Warning --> Cannot modify header information - headers already sent by (output started at /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/BarcodeQR/BarcodeQR.php:106) /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Common.php 571
ERROR - 2025-05-29 09:59:04 --> Severity: error --> Exception: FPDF error: Image file name is empty /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 270
ERROR - 2025-05-29 09:59:10 --> Severity: error --> Exception: FPDF error: Image file name is empty /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 270
ERROR - 2025-05-29 10:00:29 --> Severity: Notice --> Undefined index: sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2113
ERROR - 2025-05-29 10:00:29 --> Severity: Notice --> Undefined index: sch_recog_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2115
ERROR - 2025-05-29 10:00:29 --> Severity: Notice --> Undefined index: sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2117
ERROR - 2025-05-29 10:00:29 --> Severity: error --> Exception: FPDF error: Not a PNG file: https://finalschool710.dolittletech.co.in//uploads/qr_image/1.png /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 270
ERROR - 2025-05-29 10:02:30 --> Severity: Notice --> Undefined index: sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2113
ERROR - 2025-05-29 10:02:30 --> Severity: Notice --> Undefined index: sch_recog_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2115
ERROR - 2025-05-29 10:02:30 --> Severity: Notice --> Undefined index: sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2117
ERROR - 2025-05-29 10:02:30 --> Severity: error --> Exception: FPDF error: Not a PNG file: https://finalschool710.dolittletech.co.in//uploads/qr_image/1.png /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 270
ERROR - 2025-05-29 10:03:06 --> Severity: Notice --> Undefined index: sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2113
ERROR - 2025-05-29 10:03:06 --> Severity: Notice --> Undefined index: sch_recog_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2115
ERROR - 2025-05-29 10:03:06 --> Severity: Notice --> Undefined index: sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2117
ERROR - 2025-05-29 10:03:07 --> Severity: error --> Exception: FPDF error: Not a PNG file: /home/sexgaaop/finalschool710.dolittletech.co.in//uploads/qr_image/1.png /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 270
ERROR - 2025-05-29 10:09:34 --> Severity: Notice --> Undefined index: sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2113
ERROR - 2025-05-29 10:09:34 --> Severity: Notice --> Undefined index: sch_recog_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2115
ERROR - 2025-05-29 10:09:34 --> Severity: Notice --> Undefined index: sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2117
ERROR - 2025-05-29 10:09:34 --> Severity: error --> Exception: FPDF error: Not a PNG file: https://finalschool710.dolittletech.co.in//uploads/qr_image/1.png /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 270
ERROR - 2025-05-29 10:09:43 --> Severity: Notice --> Undefined index: sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2113
ERROR - 2025-05-29 10:09:43 --> Severity: Notice --> Undefined index: sch_recog_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2115
ERROR - 2025-05-29 10:09:43 --> Severity: Notice --> Undefined index: sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2117
ERROR - 2025-05-29 10:09:43 --> Severity: error --> Exception: FPDF error: Not a PNG file: https://finalschool710.dolittletech.co.in//uploads/qr_image/1.png /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 270
ERROR - 2025-05-29 10:12:26 --> Severity: error --> Exception: Call to undefined method Setting_model::getPreviousSessionId() /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2666
ERROR - 2025-05-29 10:13:39 --> Severity: error --> Exception: Call to undefined method Setting_model::getPreviousSessionId() /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2668
ERROR - 2025-05-29 10:15:57 --> Severity: Notice --> Undefined index: sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2815
ERROR - 2025-05-29 10:15:57 --> Severity: Notice --> Undefined index: sch_recog_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2817
ERROR - 2025-05-29 10:15:57 --> Severity: Notice --> Undefined index: sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2819
ERROR - 2025-05-29 10:15:57 --> Severity: error --> Exception: FPDF error: Not a PNG file: https://finalschool710.dolittletech.co.in//uploads/qr_image/1.png /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 270
ERROR - 2025-05-29 10:17:32 --> Severity: Notice --> Undefined index: sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2815
ERROR - 2025-05-29 10:17:32 --> Severity: Notice --> Undefined index: sch_recog_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2817
ERROR - 2025-05-29 10:17:32 --> Severity: Notice --> Undefined index: sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2819
ERROR - 2025-05-29 10:17:32 --> Severity: error --> Exception: FPDF error: Some data has already been output, can't send PDF file /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 270
ERROR - 2025-05-29 10:24:31 --> Severity: Notice --> Undefined index: sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2815
ERROR - 2025-05-29 10:24:31 --> Severity: Notice --> Undefined index: sch_recog_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2817
ERROR - 2025-05-29 10:24:31 --> Severity: Notice --> Undefined index: sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Admin.php 2819
ERROR - 2025-05-29 10:24:31 --> Severity: error --> Exception: FPDF error: Some data has already been output, can't send PDF file /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 270
ERROR - 2025-05-29 10:25:01 --> Severity: error --> Exception: FPDF error: Not a PNG file: https://finalschool710.dolittletech.co.in//uploads/qr_image/1.png /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/fpdf/fpdf.php 270
ERROR - 2025-05-29 10:39:30 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 259
ERROR - 2025-05-29 10:39:31 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 259
ERROR - 2025-05-29 10:40:22 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 259
ERROR - 2025-05-29 10:40:23 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 259
ERROR - 2025-05-29 10:40:38 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 259
ERROR - 2025-05-29 10:40:39 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 259
ERROR - 2025-05-29 12:54:16 --> Could not find the language line "student_fee1"
ERROR - 2025-05-29 15:08:34 --> Could not find the language line "class1"
ERROR - 2025-05-29 15:09:33 --> Could not find the language line "class1"
ERROR - 2025-05-29 15:10:12 --> Could not find the language line "class1"
ERROR - 2025-05-29 15:10:55 --> Could not find the language line "class1"
ERROR - 2025-05-29 15:12:08 --> Could not find the language line "class1"
ERROR - 2025-05-29 15:12:48 --> Could not find the language line "class1"
ERROR - 2025-05-29 15:13:10 --> Could not find the language line "class1"
ERROR - 2025-05-29 15:13:29 --> Could not find the language line "class1"
ERROR - 2025-05-29 15:13:39 --> Could not find the language line "class1"
ERROR - 2025-05-29 15:16:38 --> Could not find the language line "class1"
