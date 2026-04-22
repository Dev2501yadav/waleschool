<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2025-06-29 00:10:26 --> Could not find the language line "lacture_video"
ERROR - 2025-06-29 00:25:12 --> Could not find the language line "lacture_video"
ERROR - 2025-06-29 14:09:08 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-29 14:09:09 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-29 14:46:25 --> Could not find the language line "lacture_video"
ERROR - 2025-06-29 14:47:07 --> Could not find the language line "lacture_video"
ERROR - 2025-06-29 14:48:10 --> Could not find the language line "lacture_video"
ERROR - 2025-06-29 14:48:54 --> Could not find the language line "lacture_video"
ERROR - 2025-06-29 14:49:36 --> Could not find the language line "lacture_video"
ERROR - 2025-06-29 14:50:32 --> Could not find the language line "lacture_video"
ERROR - 2025-06-29 17:15:47 --> Could not find the language line "lacture_video"
ERROR - 2025-06-29 17:34:06 --> Could not find the language line "lacture_video"
ERROR - 2025-06-29 17:47:14 --> Could not find the language line "lacture_video"
ERROR - 2025-06-29 18:07:56 --> Could not find the language line "lacture_video"
ERROR - 2025-06-29 19:55:14 --> Could not find the language line "student_fees1"
ERROR - 2025-06-29 19:55:18 --> Could not find the language line "student_fees1"
ERROR - 2025-06-29 20:00:05 --> Could not find the language line "lacture_video"
ERROR - 2025-06-29 20:11:45 --> Could not find the language line "by_date1"
ERROR - 2025-06-29 20:11:54 --> Could not find the language line "by_date1"
ERROR - 2025-06-29 20:11:55 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-29 20:13:17 --> Could not find the language line "by_date1"
ERROR - 2025-06-29 20:13:25 --> Could not find the language line "by_date1"
ERROR - 2025-06-29 20:13:26 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-29 20:16:56 --> Could not find the language line "by_date1"
ERROR - 2025-06-29 20:17:03 --> Could not find the language line "by_date1"
ERROR - 2025-06-29 20:17:04 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-29 20:20:26 --> Could not find the language line "lacture_video"
ERROR - 2025-06-29 20:29:26 --> Could not find the language line "student_fees1"
ERROR - 2025-06-29 21:02:55 --> Could not find the language line "array_search(needle, haystack)"
ERROR - 2025-06-29 21:03:13 --> Query error: Unknown column 'student_session.is_leave' in 'WHERE' - Invalid query: SELECT promoted_students.id as `promoted_student_id`,`classes`.`id` AS `class_id`, `student_session`.`id` as `student_session_id`, `students`.`id`, `classes`.`class`, `sections`.`id` AS `section_id`, `sections`.`section`, `students`.`id`, `students`.`admission_no`, `students`.`roll_no`, `students`.`admission_date`, `students`.`firstname`, `students`.`middlename`, `students`.`lastname`, `students`.`image`, `students`.`mobileno`, `students`.`email`, `students`.`state`, `students`.`city`, `students`.`pincode`, `students`.`religion`, `students`.`dob`, `students`.`current_address`, `students`.`permanent_address`, IFNULL(students.category_id, 0) as `category_id`, IFNULL(categories.category, '') as `category`, `students`.`adhar_no`, `students`.`samagra_id`, `students`.`bank_account_no`, `students`.`bank_name`, `students`.`ifsc_code`, `students`.`guardian_name`, `students`.`guardian_relation`, `students`.`guardian_phone`, `students`.`guardian_address`, `students`.`is_active`, `students`.`created_at`, `students`.`updated_at`, `students`.`father_name`, `students`.`rte`, `students`.`gender` FROM `students` JOIN `student_session` ON `student_session`.`student_id` = `students`.`id` JOIN `classes` ON `student_session`.`class_id` = `classes`.`id` JOIN `sections` ON `sections`.`id` = `student_session`.`section_id` LEFT JOIN `categories` ON `students`.`category_id` = `categories`.`id` LEFT join (select * from student_session WHERE session_id=28 and class_id=36 and section_id=1) as promoted_students on promoted_students.student_id=students.id WHERE `student_session`.`is_leave` =0 and  `student_session`.`session_id` = 28 AND `students`.`is_active` = 'yes' AND `student_session`.`class_id` = 36 AND `student_session`.`section_id` = 1 and promoted_students.id IS NULL ORDER BY `students`.`id`
ERROR - 2025-06-29 21:04:20 --> Could not find the language line "array_search(needle, haystack)"
ERROR - 2025-06-29 21:54:53 --> Could not find the language line "by_date1"
ERROR - 2025-06-29 21:55:02 --> Could not find the language line "by_date1"
ERROR - 2025-06-29 21:55:03 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-29 22:38:52 --> Could not find the language line "class1"
ERROR - 2025-06-29 22:39:08 --> Could not find the language line "by_date1"
ERROR - 2025-06-29 22:39:14 --> Could not find the language line "by_date1"
ERROR - 2025-06-29 22:39:15 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-29 22:39:37 --> Could not find the language line "Castmanagement"
ERROR - 2025-06-29 22:39:37 --> Could not find the language line "class1"
ERROR - 2025-06-29 22:39:59 --> Could not find the language line "lacture_video"
ERROR - 2025-06-29 22:42:54 --> Could not find the language line "lacture_video"
ERROR - 2025-06-29 22:59:31 --> Could not find the language line "lacture_video"
