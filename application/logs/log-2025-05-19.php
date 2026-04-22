<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2025-05-19 04:36:04 --> Severity: Warning --> Undefined property: stdClass::$is_rtl /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/Gauthenticate.php 192
ERROR - 2025-05-19 04:36:04 --> Severity: Warning --> Undefined property: stdClass::$currency /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/Gauthenticate.php 213
ERROR - 2025-05-19 04:36:04 --> Severity: Warning --> Undefined property: stdClass::$base_price /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/Gauthenticate.php 214
ERROR - 2025-05-19 04:36:04 --> Severity: Warning --> Undefined property: stdClass::$symbol /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/Gauthenticate.php 216
ERROR - 2025-05-19 04:36:04 --> Severity: Warning --> Undefined property: stdClass::$symbol /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/Gauthenticate.php 216
ERROR - 2025-05-19 04:36:04 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 04:36:04 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 04:36:04 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 04:36:04 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 04:36:05 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 04:36:17 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 04:36:17 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 04:36:17 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 04:36:17 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 04:36:17 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 04:36:17 --> Could not find the language line "class1"
ERROR - 2025-05-19 04:59:12 --> Severity: Warning --> Undefined property: stdClass::$is_rtl /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/Gauthenticate.php 192
ERROR - 2025-05-19 04:59:12 --> Severity: Warning --> Undefined property: stdClass::$currency /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/Gauthenticate.php 213
ERROR - 2025-05-19 04:59:12 --> Severity: Warning --> Undefined property: stdClass::$base_price /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/Gauthenticate.php 214
ERROR - 2025-05-19 04:59:12 --> Severity: Warning --> Undefined property: stdClass::$symbol /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/Gauthenticate.php 216
ERROR - 2025-05-19 04:59:12 --> Severity: Warning --> Undefined property: stdClass::$symbol /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/Gauthenticate.php 216
ERROR - 2025-05-19 04:59:13 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 04:59:13 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 04:59:13 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 04:59:13 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 04:59:13 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 04:59:13 --> Could not find the language line "final"
ERROR - 2025-05-19 04:59:31 --> Severity: Warning --> Array to string conversion /home/sexgaaop/finalschool710.dolittletech.co.in/system/database/DB_query_builder.php 2443
ERROR - 2025-05-19 04:59:31 --> Query error: Unknown column 'Array' in 'WHERE' - Invalid query: SELECT `mh_exam_group_class_batch_exams`.*, `mh_exam_groups`.`exam_type` as `exam_group_type`, `sessions`.`session`, (select COUNT(*) from mh_exam_group_class_batch_exam_subjects WHERE mh_exam_group_class_batch_exam_subjects.exam_group_class_batch_exams_id = mh_exam_group_class_batch_exams.id) as `total_subjects`
FROM `mh_exam_group_class_batch_exams`
JOIN `sessions` ON `sessions`.`id` = `mh_exam_group_class_batch_exams`.`session_id`
JOIN `mh_exam_groups` ON `mh_exam_groups`.`id` = `mh_exam_group_class_batch_exams`.`exam_group_id`
WHERE `mh_exam_group_class_batch_exams`.`is_active` = 1
AND `mh_exam_group_class_batch_exams`.`is_termexam` = 'yes'
AND `mh_exam_group_class_batch_exams`.`exam_group_id` = Array
ORDER BY `mh_exam_group_class_batch_exams`.`exam_group_id`
ERROR - 2025-05-19 04:59:48 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 04:59:48 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 04:59:49 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 04:59:49 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 04:59:49 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 04:59:49 --> Could not find the language line "final"
ERROR - 2025-05-19 04:59:49 --> Severity: Warning --> Undefined variable $marksheet_template /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/admin/exampattern/mh/student_rank_report.php 120
ERROR - 2025-05-19 05:02:53 --> Severity: Warning --> Undefined property: stdClass::$is_rtl /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/Gauthenticate.php 192
ERROR - 2025-05-19 05:02:53 --> Severity: Warning --> Undefined property: stdClass::$currency /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/Gauthenticate.php 213
ERROR - 2025-05-19 05:02:53 --> Severity: Warning --> Undefined property: stdClass::$base_price /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/Gauthenticate.php 214
ERROR - 2025-05-19 05:02:53 --> Severity: Warning --> Undefined property: stdClass::$symbol /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/Gauthenticate.php 216
ERROR - 2025-05-19 05:02:53 --> Severity: Warning --> Undefined property: stdClass::$symbol /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/Gauthenticate.php 216
ERROR - 2025-05-19 05:02:55 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 05:02:55 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 05:02:55 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:02:55 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 05:02:56 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:02:57 --> Severity: Warning --> Undefined variable $event_for /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Calendar.php 267
ERROR - 2025-05-19 05:03:59 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 05:03:59 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 05:03:59 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:03:59 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 05:03:59 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:04:12 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 05:04:12 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 05:04:12 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:04:12 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 05:04:12 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:04:12 --> Could not find the language line "final"
ERROR - 2025-05-19 05:04:12 --> Severity: Warning --> Undefined variable $marksheet_template /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/admin/exampattern/mh/student_rank_report.php 120
ERROR - 2025-05-19 05:04:17 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 05:04:17 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 05:04:17 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:04:17 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 05:04:17 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:04:59 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 05:04:59 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 05:04:59 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:04:59 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 05:04:59 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:06:03 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 05:06:03 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 05:06:03 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:06:03 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 05:06:03 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:06:30 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 05:06:30 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 05:06:30 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:06:30 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 05:06:30 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:06:30 --> Could not find the language line "student_fees1"
ERROR - 2025-05-19 05:09:03 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 05:09:03 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 05:09:03 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:09:03 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 05:09:03 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:09:03 --> Could not find the language line "class1"
ERROR - 2025-05-19 05:09:16 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 05:09:16 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 05:09:16 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:09:16 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 05:09:16 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:09:16 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 48
ERROR - 2025-05-19 05:09:16 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 79
ERROR - 2025-05-19 05:09:16 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 97
ERROR - 2025-05-19 05:09:16 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 115
ERROR - 2025-05-19 05:09:16 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 137
ERROR - 2025-05-19 05:09:16 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 155
ERROR - 2025-05-19 05:09:16 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 173
ERROR - 2025-05-19 05:09:16 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 193
ERROR - 2025-05-19 05:09:16 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 219
ERROR - 2025-05-19 05:09:16 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 243
ERROR - 2025-05-19 05:09:16 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 245
ERROR - 2025-05-19 05:09:16 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 245
ERROR - 2025-05-19 05:09:16 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 286
ERROR - 2025-05-19 05:09:16 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 312
ERROR - 2025-05-19 05:09:16 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 330
ERROR - 2025-05-19 05:09:16 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 332
ERROR - 2025-05-19 05:09:16 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 372
ERROR - 2025-05-19 05:09:16 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 386
ERROR - 2025-05-19 05:09:25 --> Severity: Warning --> Undefined variable $base_assets_url /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/themes/custom_one/home_slider.php 34
ERROR - 2025-05-19 05:09:25 --> Severity: Warning --> Undefined variable $base_assets_url /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/themes/custom_one/home_slider.php 46
ERROR - 2025-05-19 05:09:25 --> Severity: Warning --> Undefined variable $base_assets_url /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/themes/custom_one/footer.php 20
ERROR - 2025-05-19 05:09:25 --> Severity: Warning --> Undefined variable $base_assets_url /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/themes/custom_one/footer.php 31
ERROR - 2025-05-19 05:09:58 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 05:09:58 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 05:09:58 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:09:58 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 05:09:58 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:11:18 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 05:11:18 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 05:11:18 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:11:18 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 05:11:18 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:11:23 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 05:11:23 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 05:11:23 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:11:23 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 05:11:23 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:11:32 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 05:11:32 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 05:11:32 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:11:32 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 05:11:32 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:11:36 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 05:11:36 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 05:11:36 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:11:36 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 05:11:36 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:11:40 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 05:11:40 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 05:11:40 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:11:40 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 05:11:40 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:14:45 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 05:14:45 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 05:14:45 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:14:45 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 05:14:45 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:14:50 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 05:14:50 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 05:14:50 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:14:50 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 05:14:50 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:15:24 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 05:15:24 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 05:15:24 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:15:24 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 05:15:24 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:21:07 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 05:21:07 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 05:21:07 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:21:07 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 05:21:07 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:21:07 --> Could not find the language line "student_fee1"
ERROR - 2025-05-19 05:22:44 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 05:22:44 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 05:22:44 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:22:44 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 05:22:44 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:22:45 --> Could not find the language line "student_fee1"
ERROR - 2025-05-19 05:22:57 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 05:22:57 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 05:22:57 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:22:57 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 05:22:57 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:23:04 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 05:23:04 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 05:23:05 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:23:05 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 05:23:05 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:23:18 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 05:23:18 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 05:23:18 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:23:18 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 05:23:18 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:23:24 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 05:23:24 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 05:23:24 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:23:24 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 05:23:24 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:24:49 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 05:24:49 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 05:24:49 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:24:49 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 05:24:49 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:24:49 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 48
ERROR - 2025-05-19 05:24:49 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 79
ERROR - 2025-05-19 05:24:49 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 97
ERROR - 2025-05-19 05:24:49 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 115
ERROR - 2025-05-19 05:24:49 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 137
ERROR - 2025-05-19 05:24:49 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 155
ERROR - 2025-05-19 05:24:49 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 173
ERROR - 2025-05-19 05:24:49 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 193
ERROR - 2025-05-19 05:24:49 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 219
ERROR - 2025-05-19 05:24:49 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 243
ERROR - 2025-05-19 05:24:49 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 245
ERROR - 2025-05-19 05:24:49 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 245
ERROR - 2025-05-19 05:24:49 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 286
ERROR - 2025-05-19 05:24:49 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 312
ERROR - 2025-05-19 05:24:49 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 330
ERROR - 2025-05-19 05:24:49 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 332
ERROR - 2025-05-19 05:24:49 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 372
ERROR - 2025-05-19 05:24:49 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 386
ERROR - 2025-05-19 05:25:21 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 05:25:21 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 05:25:21 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:25:21 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 05:25:21 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:25:36 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 05:25:36 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 05:25:36 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:25:36 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 05:25:36 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:33:13 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 05:33:13 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 05:33:13 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:33:13 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 05:33:14 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:33:17 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 05:33:17 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 05:33:17 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:33:17 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 05:33:17 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:33:17 --> Could not find the language line "edit_print_logo"
ERROR - 2025-05-19 05:33:17 --> Could not find the language line "edit_print_logo"
ERROR - 2025-05-19 05:33:17 --> Could not find the language line "edit_print_logo"
ERROR - 2025-05-19 05:33:17 --> Could not find the language line "edit_print_logo"
ERROR - 2025-05-19 05:33:46 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 05:33:46 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 05:33:46 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:33:46 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 05:33:46 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:33:46 --> Could not find the language line "edit_print_logo"
ERROR - 2025-05-19 05:33:46 --> Could not find the language line "edit_print_logo"
ERROR - 2025-05-19 05:33:46 --> Severity: Warning --> Undefined property: stdClass::$certificate_logo /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/logo.php 62
ERROR - 2025-05-19 05:34:06 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 05:34:06 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 05:34:06 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:34:06 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 05:34:06 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:34:07 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 48
ERROR - 2025-05-19 05:34:07 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 79
ERROR - 2025-05-19 05:34:07 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 97
ERROR - 2025-05-19 05:34:07 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 115
ERROR - 2025-05-19 05:34:07 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 137
ERROR - 2025-05-19 05:34:07 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 155
ERROR - 2025-05-19 05:34:07 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 173
ERROR - 2025-05-19 05:34:07 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 193
ERROR - 2025-05-19 05:34:07 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 219
ERROR - 2025-05-19 05:34:07 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 243
ERROR - 2025-05-19 05:34:07 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 245
ERROR - 2025-05-19 05:34:07 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 245
ERROR - 2025-05-19 05:34:07 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 286
ERROR - 2025-05-19 05:34:07 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 312
ERROR - 2025-05-19 05:34:07 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 330
ERROR - 2025-05-19 05:34:07 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 332
ERROR - 2025-05-19 05:34:07 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 372
ERROR - 2025-05-19 05:34:07 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 386
ERROR - 2025-05-19 05:38:53 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 05:38:53 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 05:38:53 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:38:53 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 05:38:53 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:38:53 --> Severity: Warning --> Undefined property: stdClass::$exam_type /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/admin/exampattern/mh/marksDistributionTypeEdit.php 99
ERROR - 2025-05-19 05:38:53 --> Severity: Warning --> Undefined property: stdClass::$exam_type /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/admin/exampattern/mh/marksDistributionTypeEdit.php 99
ERROR - 2025-05-19 05:38:53 --> Severity: Warning --> Undefined property: stdClass::$exam_type /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/admin/exampattern/mh/marksDistributionTypeEdit.php 99
ERROR - 2025-05-19 05:38:53 --> Severity: Warning --> Undefined property: stdClass::$exam_type /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/admin/exampattern/mh/marksDistributionTypeEdit.php 99
ERROR - 2025-05-19 05:38:53 --> Severity: Warning --> Undefined property: stdClass::$exam_type /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/admin/exampattern/mh/marksDistributionTypeEdit.php 99
ERROR - 2025-05-19 05:39:18 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 05:39:18 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 05:39:18 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:39:18 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 05:39:18 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:39:18 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 48
ERROR - 2025-05-19 05:39:18 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 79
ERROR - 2025-05-19 05:39:18 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 97
ERROR - 2025-05-19 05:39:18 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 115
ERROR - 2025-05-19 05:39:18 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 137
ERROR - 2025-05-19 05:39:18 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 155
ERROR - 2025-05-19 05:39:18 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 173
ERROR - 2025-05-19 05:39:18 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 193
ERROR - 2025-05-19 05:39:18 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 219
ERROR - 2025-05-19 05:39:18 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 243
ERROR - 2025-05-19 05:39:18 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 245
ERROR - 2025-05-19 05:39:18 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 245
ERROR - 2025-05-19 05:39:18 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 286
ERROR - 2025-05-19 05:39:18 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 312
ERROR - 2025-05-19 05:39:18 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 330
ERROR - 2025-05-19 05:39:18 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 332
ERROR - 2025-05-19 05:39:18 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 372
ERROR - 2025-05-19 05:39:18 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 386
ERROR - 2025-05-19 05:42:07 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 05:42:07 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 05:42:07 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:42:07 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 05:42:07 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:42:07 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 48
ERROR - 2025-05-19 05:42:07 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 79
ERROR - 2025-05-19 05:42:07 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 97
ERROR - 2025-05-19 05:42:07 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 115
ERROR - 2025-05-19 05:42:07 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 137
ERROR - 2025-05-19 05:42:07 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 155
ERROR - 2025-05-19 05:42:07 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 173
ERROR - 2025-05-19 05:42:07 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 193
ERROR - 2025-05-19 05:42:07 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 219
ERROR - 2025-05-19 05:42:07 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 243
ERROR - 2025-05-19 05:42:07 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 245
ERROR - 2025-05-19 05:42:07 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 245
ERROR - 2025-05-19 05:42:07 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 286
ERROR - 2025-05-19 05:42:07 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 312
ERROR - 2025-05-19 05:42:07 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 330
ERROR - 2025-05-19 05:42:07 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 332
ERROR - 2025-05-19 05:42:07 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 372
ERROR - 2025-05-19 05:42:07 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 386
ERROR - 2025-05-19 05:43:13 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 05:43:13 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 05:43:13 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:43:13 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 05:43:13 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:43:13 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 48
ERROR - 2025-05-19 05:43:13 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 79
ERROR - 2025-05-19 05:43:13 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 97
ERROR - 2025-05-19 05:43:13 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 115
ERROR - 2025-05-19 05:43:13 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 137
ERROR - 2025-05-19 05:43:13 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 155
ERROR - 2025-05-19 05:43:13 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 173
ERROR - 2025-05-19 05:43:13 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 193
ERROR - 2025-05-19 05:43:13 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 219
ERROR - 2025-05-19 05:43:13 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 243
ERROR - 2025-05-19 05:43:13 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 245
ERROR - 2025-05-19 05:43:13 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 245
ERROR - 2025-05-19 05:43:13 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 286
ERROR - 2025-05-19 05:43:13 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 312
ERROR - 2025-05-19 05:43:13 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 330
ERROR - 2025-05-19 05:43:13 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 332
ERROR - 2025-05-19 05:43:13 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 372
ERROR - 2025-05-19 05:43:13 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 386
ERROR - 2025-05-19 05:44:10 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 05:44:10 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 05:44:10 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:44:10 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 05:44:10 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:44:10 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 48
ERROR - 2025-05-19 05:44:10 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 79
ERROR - 2025-05-19 05:44:10 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 97
ERROR - 2025-05-19 05:44:10 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 115
ERROR - 2025-05-19 05:44:10 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 137
ERROR - 2025-05-19 05:44:10 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 155
ERROR - 2025-05-19 05:44:10 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 173
ERROR - 2025-05-19 05:44:10 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 193
ERROR - 2025-05-19 05:44:10 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 219
ERROR - 2025-05-19 05:44:10 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 243
ERROR - 2025-05-19 05:44:10 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 245
ERROR - 2025-05-19 05:44:10 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 245
ERROR - 2025-05-19 05:44:10 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 286
ERROR - 2025-05-19 05:44:10 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 312
ERROR - 2025-05-19 05:44:10 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 330
ERROR - 2025-05-19 05:44:10 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 332
ERROR - 2025-05-19 05:44:10 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 372
ERROR - 2025-05-19 05:44:10 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 386
ERROR - 2025-05-19 05:44:19 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 05:44:19 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 05:44:19 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:44:19 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 05:44:19 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:45:11 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 05:45:11 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 05:45:11 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:45:11 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 05:45:11 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:45:43 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 05:45:43 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 05:45:43 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:45:43 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 05:45:43 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:46:21 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 05:46:21 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 05:46:21 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:46:21 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 05:46:22 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:46:22 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 05:46:22 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 05:46:22 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:46:22 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 05:46:22 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:46:22 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 48
ERROR - 2025-05-19 05:46:22 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 79
ERROR - 2025-05-19 05:46:22 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 97
ERROR - 2025-05-19 05:46:22 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 115
ERROR - 2025-05-19 05:46:22 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 137
ERROR - 2025-05-19 05:46:22 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 155
ERROR - 2025-05-19 05:46:22 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 173
ERROR - 2025-05-19 05:46:22 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 193
ERROR - 2025-05-19 05:46:22 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 219
ERROR - 2025-05-19 05:46:22 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 243
ERROR - 2025-05-19 05:46:22 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 245
ERROR - 2025-05-19 05:46:22 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 245
ERROR - 2025-05-19 05:46:22 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 286
ERROR - 2025-05-19 05:46:22 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 312
ERROR - 2025-05-19 05:46:22 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 330
ERROR - 2025-05-19 05:46:22 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 332
ERROR - 2025-05-19 05:46:22 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 372
ERROR - 2025-05-19 05:46:22 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 386
ERROR - 2025-05-19 05:46:38 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 05:46:38 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 05:46:38 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:46:38 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 05:46:39 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:46:39 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 48
ERROR - 2025-05-19 05:46:39 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 79
ERROR - 2025-05-19 05:46:39 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 97
ERROR - 2025-05-19 05:46:39 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 115
ERROR - 2025-05-19 05:46:39 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 137
ERROR - 2025-05-19 05:46:39 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 155
ERROR - 2025-05-19 05:46:39 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 173
ERROR - 2025-05-19 05:46:39 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 193
ERROR - 2025-05-19 05:46:39 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 219
ERROR - 2025-05-19 05:46:39 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 243
ERROR - 2025-05-19 05:46:39 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 245
ERROR - 2025-05-19 05:46:39 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 245
ERROR - 2025-05-19 05:46:39 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 286
ERROR - 2025-05-19 05:46:39 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 312
ERROR - 2025-05-19 05:46:39 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 330
ERROR - 2025-05-19 05:46:39 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 332
ERROR - 2025-05-19 05:46:39 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 372
ERROR - 2025-05-19 05:46:39 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 386
ERROR - 2025-05-19 05:47:04 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 05:47:04 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 05:47:04 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:47:04 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 05:47:04 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:47:33 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 05:47:33 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 05:47:33 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:47:33 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 05:47:33 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:47:33 --> Could not find the language line "student_fee1"
ERROR - 2025-05-19 05:48:34 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 05:48:34 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 05:48:34 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:48:34 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 05:48:34 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:48:34 --> Could not find the language line "student_fee1"
ERROR - 2025-05-19 05:52:39 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 05:52:39 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 05:52:40 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:52:40 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 05:52:40 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:52:40 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 48
ERROR - 2025-05-19 05:52:40 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 79
ERROR - 2025-05-19 05:52:40 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 97
ERROR - 2025-05-19 05:52:40 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 115
ERROR - 2025-05-19 05:52:40 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 137
ERROR - 2025-05-19 05:52:40 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 155
ERROR - 2025-05-19 05:52:40 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 173
ERROR - 2025-05-19 05:52:40 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 193
ERROR - 2025-05-19 05:52:40 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 219
ERROR - 2025-05-19 05:52:40 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 243
ERROR - 2025-05-19 05:52:40 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 245
ERROR - 2025-05-19 05:52:40 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 245
ERROR - 2025-05-19 05:52:40 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 286
ERROR - 2025-05-19 05:52:40 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 312
ERROR - 2025-05-19 05:52:40 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 330
ERROR - 2025-05-19 05:52:40 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 332
ERROR - 2025-05-19 05:52:40 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 372
ERROR - 2025-05-19 05:52:40 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 386
ERROR - 2025-05-19 05:52:50 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 05:52:50 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 05:52:51 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:52:51 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 05:52:51 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:52:51 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 48
ERROR - 2025-05-19 05:52:51 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 79
ERROR - 2025-05-19 05:52:51 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 97
ERROR - 2025-05-19 05:52:51 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 115
ERROR - 2025-05-19 05:52:51 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 137
ERROR - 2025-05-19 05:52:51 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 155
ERROR - 2025-05-19 05:52:51 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 173
ERROR - 2025-05-19 05:52:51 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 193
ERROR - 2025-05-19 05:52:51 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 219
ERROR - 2025-05-19 05:52:51 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 243
ERROR - 2025-05-19 05:52:51 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 245
ERROR - 2025-05-19 05:52:51 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 245
ERROR - 2025-05-19 05:52:51 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 286
ERROR - 2025-05-19 05:52:51 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 312
ERROR - 2025-05-19 05:52:51 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 330
ERROR - 2025-05-19 05:52:51 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 332
ERROR - 2025-05-19 05:52:51 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 372
ERROR - 2025-05-19 05:52:51 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 386
ERROR - 2025-05-19 05:54:01 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 05:54:01 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 05:54:01 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:54:01 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 05:54:01 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:54:01 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 48
ERROR - 2025-05-19 05:54:01 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 79
ERROR - 2025-05-19 05:54:01 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 97
ERROR - 2025-05-19 05:54:01 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 115
ERROR - 2025-05-19 05:54:01 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 137
ERROR - 2025-05-19 05:54:01 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 155
ERROR - 2025-05-19 05:54:01 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 173
ERROR - 2025-05-19 05:54:01 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 193
ERROR - 2025-05-19 05:54:01 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 219
ERROR - 2025-05-19 05:54:01 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 243
ERROR - 2025-05-19 05:54:01 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 245
ERROR - 2025-05-19 05:54:01 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 245
ERROR - 2025-05-19 05:54:01 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 286
ERROR - 2025-05-19 05:54:01 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 312
ERROR - 2025-05-19 05:54:01 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 330
ERROR - 2025-05-19 05:54:01 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 332
ERROR - 2025-05-19 05:54:01 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 372
ERROR - 2025-05-19 05:54:01 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 386
ERROR - 2025-05-19 05:54:01 --> Severity: Warning --> Undefined property: stdClass::$principalname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 589
ERROR - 2025-05-19 05:54:11 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 05:54:11 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 05:54:11 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:54:11 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 05:54:11 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:54:11 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 48
ERROR - 2025-05-19 05:54:11 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 79
ERROR - 2025-05-19 05:54:11 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 97
ERROR - 2025-05-19 05:54:11 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 115
ERROR - 2025-05-19 05:54:11 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 137
ERROR - 2025-05-19 05:54:11 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 155
ERROR - 2025-05-19 05:54:11 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 173
ERROR - 2025-05-19 05:54:11 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 193
ERROR - 2025-05-19 05:54:11 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 219
ERROR - 2025-05-19 05:54:11 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 243
ERROR - 2025-05-19 05:54:11 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 245
ERROR - 2025-05-19 05:54:11 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 245
ERROR - 2025-05-19 05:54:11 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 286
ERROR - 2025-05-19 05:54:11 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 312
ERROR - 2025-05-19 05:54:11 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 330
ERROR - 2025-05-19 05:54:11 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 332
ERROR - 2025-05-19 05:54:11 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 372
ERROR - 2025-05-19 05:54:11 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 386
ERROR - 2025-05-19 05:54:11 --> Severity: Warning --> Undefined property: stdClass::$principalname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 589
ERROR - 2025-05-19 05:56:34 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 05:56:34 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 05:56:34 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:56:34 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 05:56:34 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:56:34 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 48
ERROR - 2025-05-19 05:56:34 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 79
ERROR - 2025-05-19 05:56:34 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 97
ERROR - 2025-05-19 05:56:34 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 115
ERROR - 2025-05-19 05:56:34 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 137
ERROR - 2025-05-19 05:56:34 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 155
ERROR - 2025-05-19 05:56:34 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 173
ERROR - 2025-05-19 05:56:34 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 193
ERROR - 2025-05-19 05:56:34 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 219
ERROR - 2025-05-19 05:56:34 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 243
ERROR - 2025-05-19 05:56:34 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 245
ERROR - 2025-05-19 05:56:34 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 245
ERROR - 2025-05-19 05:56:34 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 286
ERROR - 2025-05-19 05:56:34 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 312
ERROR - 2025-05-19 05:56:34 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 330
ERROR - 2025-05-19 05:56:34 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 332
ERROR - 2025-05-19 05:56:34 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 372
ERROR - 2025-05-19 05:56:34 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 386
ERROR - 2025-05-19 05:56:34 --> Severity: Warning --> Undefined property: stdClass::$principalname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 589
ERROR - 2025-05-19 05:56:44 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 05:56:44 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 05:56:44 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:56:44 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 05:56:44 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 05:56:44 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 48
ERROR - 2025-05-19 05:56:44 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 79
ERROR - 2025-05-19 05:56:44 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 97
ERROR - 2025-05-19 05:56:44 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 115
ERROR - 2025-05-19 05:56:44 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 137
ERROR - 2025-05-19 05:56:44 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 155
ERROR - 2025-05-19 05:56:44 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 173
ERROR - 2025-05-19 05:56:44 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 193
ERROR - 2025-05-19 05:56:44 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 219
ERROR - 2025-05-19 05:56:44 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 243
ERROR - 2025-05-19 05:56:44 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 245
ERROR - 2025-05-19 05:56:44 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 245
ERROR - 2025-05-19 05:56:44 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 286
ERROR - 2025-05-19 05:56:44 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 312
ERROR - 2025-05-19 05:56:44 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 330
ERROR - 2025-05-19 05:56:44 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 332
ERROR - 2025-05-19 05:56:44 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 372
ERROR - 2025-05-19 05:56:44 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 386
ERROR - 2025-05-19 05:56:44 --> Severity: Warning --> Undefined property: stdClass::$principalname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 589
ERROR - 2025-05-19 06:04:39 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 06:04:39 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 06:04:39 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:04:39 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 06:04:39 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:05:09 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 06:05:09 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 06:05:09 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:05:09 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 06:05:09 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:05:09 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 48
ERROR - 2025-05-19 06:05:09 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 79
ERROR - 2025-05-19 06:05:09 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 97
ERROR - 2025-05-19 06:05:09 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 115
ERROR - 2025-05-19 06:05:09 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 137
ERROR - 2025-05-19 06:05:09 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 155
ERROR - 2025-05-19 06:05:09 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 173
ERROR - 2025-05-19 06:05:09 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 193
ERROR - 2025-05-19 06:05:09 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 219
ERROR - 2025-05-19 06:05:09 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 243
ERROR - 2025-05-19 06:05:09 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 245
ERROR - 2025-05-19 06:05:09 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 245
ERROR - 2025-05-19 06:05:09 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 286
ERROR - 2025-05-19 06:05:09 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 312
ERROR - 2025-05-19 06:05:09 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 330
ERROR - 2025-05-19 06:05:09 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 332
ERROR - 2025-05-19 06:05:09 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 372
ERROR - 2025-05-19 06:05:09 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 386
ERROR - 2025-05-19 06:05:31 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 06:05:31 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 06:05:31 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:05:31 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 06:05:31 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:06:09 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 06:06:09 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 06:06:09 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:06:09 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 06:06:09 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:06:09 --> Could not find the language line "filter_by_name1"
ERROR - 2025-05-19 06:06:09 --> Severity: Warning --> Undefined variable $count /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/admin/transaction/studentBalanceTermReport.php 34
ERROR - 2025-05-19 06:06:51 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 06:06:51 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 06:06:51 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:06:51 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 06:06:51 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:06:56 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 06:06:56 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 06:06:56 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:06:56 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 06:06:56 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:06:56 --> Could not find the language line "filter_by_name1"
ERROR - 2025-05-19 06:06:56 --> Severity: Warning --> Undefined variable $count /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/admin/transaction/studentBalanceTermReport.php 34
ERROR - 2025-05-19 06:13:00 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 06:13:00 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 06:13:00 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:13:00 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 06:13:00 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:13:18 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 06:13:18 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 06:13:18 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:13:18 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 06:13:18 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:13:28 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 06:13:28 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 06:13:28 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:13:28 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 06:13:28 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:13:28 --> Severity: Warning --> Undefined variable $count /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/financereports/studentAcademicReport.php 34
ERROR - 2025-05-19 06:13:28 --> Severity: Warning --> Undefined variable $section_list /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/financereports/studentAcademicReport.php 47
ERROR - 2025-05-19 06:13:28 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/financereports/studentAcademicReport.php 47
ERROR - 2025-05-19 06:20:37 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 06:20:37 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 06:20:37 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:20:37 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 06:20:37 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:20:37 --> Severity: Warning --> Undefined variable $count /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/financereports/studentAcademicReport.php 34
ERROR - 2025-05-19 06:20:37 --> Severity: Warning --> Undefined variable $section_list /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/financereports/studentAcademicReport.php 47
ERROR - 2025-05-19 06:20:37 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/financereports/studentAcademicReport.php 47
ERROR - 2025-05-19 06:20:40 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 06:20:40 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 06:20:40 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:20:40 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 06:20:40 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:20:40 --> Could not find the language line "filter_by_name1"
ERROR - 2025-05-19 06:20:40 --> Severity: Warning --> Undefined variable $count /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/admin/transaction/studentBalanceTermReport.php 34
ERROR - 2025-05-19 06:21:37 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 06:21:37 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 06:21:37 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:21:37 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 06:21:37 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:21:37 --> Could not find the language line "filter_by_name1"
ERROR - 2025-05-19 06:21:37 --> Severity: Warning --> Undefined variable $count /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/admin/transaction/studentBalanceTermReport.php 34
ERROR - 2025-05-19 06:21:53 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 06:21:53 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 06:21:53 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:21:53 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 06:21:53 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:21:53 --> Could not find the language line "filter_by_name1"
ERROR - 2025-05-19 06:21:53 --> Severity: Warning --> Undefined variable $count /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/admin/transaction/studentBalanceTermReport.php 34
ERROR - 2025-05-19 06:22:39 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 06:22:39 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 06:22:39 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:22:39 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 06:22:39 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:22:39 --> Could not find the language line "filter_by_name1"
ERROR - 2025-05-19 06:22:39 --> Severity: Warning --> Undefined variable $count /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/admin/transaction/studentBalanceTermReport.php 34
ERROR - 2025-05-19 06:22:41 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 06:22:41 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 06:22:41 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:22:41 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 06:22:41 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:22:41 --> Could not find the language line "student_fee1"
ERROR - 2025-05-19 06:22:46 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 06:22:46 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 06:22:46 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:22:46 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 06:22:46 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:22:46 --> Severity: Warning --> Undefined variable $count /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/financereports/studentAcademicReport.php 34
ERROR - 2025-05-19 06:22:46 --> Severity: Warning --> Undefined variable $section_list /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/financereports/studentAcademicReport.php 47
ERROR - 2025-05-19 06:22:46 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/financereports/studentAcademicReport.php 47
ERROR - 2025-05-19 06:22:50 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 06:22:50 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 06:22:50 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:22:50 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 06:22:50 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:24:47 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 06:24:47 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 06:24:47 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:24:47 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 06:24:47 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:24:51 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 06:24:51 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 06:24:51 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:24:51 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 06:24:51 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:25:03 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 06:25:03 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 06:25:03 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:25:03 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 06:25:03 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:25:03 --> Could not find the language line "filter_by_name1"
ERROR - 2025-05-19 06:25:03 --> Severity: Warning --> Undefined variable $count /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/financereports/studentBalanceTermReport.php 94
ERROR - 2025-05-19 06:25:20 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 06:25:20 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 06:25:20 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:25:20 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 06:25:20 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:25:20 --> Could not find the language line "filter_by_name1"
ERROR - 2025-05-19 06:25:20 --> Severity: Warning --> Undefined variable $count /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/financereports/studentBalanceTermReport.php 94
ERROR - 2025-05-19 06:25:40 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 06:25:40 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 06:25:40 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:25:40 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 06:25:40 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:25:40 --> Could not find the language line "filter_by_name1"
ERROR - 2025-05-19 06:25:40 --> Severity: Warning --> Undefined variable $count /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/financereports/studentBalanceTermReport.php 94
ERROR - 2025-05-19 06:25:45 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 06:25:45 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 06:25:45 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:25:45 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 06:25:45 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:25:45 --> Could not find the language line "filter_by_name1"
ERROR - 2025-05-19 06:25:45 --> Severity: Warning --> Undefined variable $count /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/financereports/studentBalanceTermReport.php 94
ERROR - 2025-05-19 06:28:19 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 06:28:19 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 06:28:19 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:28:19 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 06:28:19 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:28:19 --> Could not find the language line "filter_by_name1"
ERROR - 2025-05-19 06:28:19 --> Severity: Warning --> Undefined variable $count /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/financereports/studentBalanceTermReport.php 94
ERROR - 2025-05-19 06:28:24 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 06:28:24 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 06:28:24 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:28:24 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 06:28:24 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:28:24 --> Could not find the language line "filter_by_name1"
ERROR - 2025-05-19 06:28:24 --> Severity: Warning --> Undefined variable $count /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/financereports/studentBalanceTermReport.php 94
ERROR - 2025-05-19 06:31:31 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 06:31:31 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 06:31:31 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:31:31 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 06:31:31 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:31:54 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 06:31:54 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 06:31:54 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:31:54 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 06:31:54 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:33:14 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 06:33:14 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 06:33:14 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:33:14 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 06:33:14 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:33:29 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 06:33:29 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 06:33:29 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:33:29 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 06:33:29 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:34:01 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 06:34:01 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 06:34:01 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:34:02 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 06:34:02 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:40:33 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 06:40:33 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 06:40:33 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:40:33 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 06:40:33 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:40:41 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 06:40:41 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 06:40:41 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:40:41 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 06:40:41 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:40:49 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 06:40:49 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 06:40:49 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:40:49 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 06:40:49 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:40:53 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 06:40:53 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 06:40:53 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:40:53 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 06:40:53 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:41:10 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 06:41:10 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 06:41:10 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:41:10 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 06:41:10 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:41:17 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 06:41:17 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 06:41:17 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:41:17 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 06:41:17 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:41:25 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 06:41:25 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 06:41:26 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:41:26 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 06:41:26 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:41:26 --> Could not find the language line "student_fee1"
ERROR - 2025-05-19 06:41:32 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 06:41:32 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 06:41:32 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:41:32 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 06:41:32 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:54:45 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 06:54:45 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 06:54:46 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 06:54:46 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 06:54:46 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 07:02:32 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 07:02:32 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 07:02:33 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 07:02:33 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 07:02:33 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 07:02:55 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 07:02:55 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 07:02:55 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 07:02:55 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 07:02:55 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 07:03:01 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 07:03:01 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 07:03:01 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 07:03:01 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 07:03:01 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 07:03:01 --> Severity: Warning --> Undefined property: stdClass::$exam_type /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/admin/exampattern/mh/marksDistributionTypeEdit.php 99
ERROR - 2025-05-19 07:03:01 --> Severity: Warning --> Undefined property: stdClass::$exam_type /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/admin/exampattern/mh/marksDistributionTypeEdit.php 99
ERROR - 2025-05-19 07:03:01 --> Severity: Warning --> Undefined property: stdClass::$exam_type /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/admin/exampattern/mh/marksDistributionTypeEdit.php 99
ERROR - 2025-05-19 07:03:01 --> Severity: Warning --> Undefined property: stdClass::$exam_type /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/admin/exampattern/mh/marksDistributionTypeEdit.php 99
ERROR - 2025-05-19 07:03:01 --> Severity: Warning --> Undefined property: stdClass::$exam_type /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/admin/exampattern/mh/marksDistributionTypeEdit.php 99
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property Mailsmsconf::$CI is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/Mailsmsconf.php 10
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property Mailer::$CI is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/Mailer.php 13
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property Attendencereports::$mail_config is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/Mailer.php 15
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property Attendencereports::$mailer is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 1284
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property Mailgateway::$sch_setting is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/Mailgateway.php 21
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property Attendencereports::$mailgateway is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 1284
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property Mailsmsconf::$config_mailsms is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/Mailsmsconf.php 16
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property Mailsmsconf::$sch_setting is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/Mailsmsconf.php 17
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property Attendencereports::$mailsmsconf is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 1284
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property Attendencereports::$config_attendance is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/Attendencereports.php 21
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property Attendencereports::$staff_attendance is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/Attendencereports.php 22
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property Attendencereports::$sch_setting_detail is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/Attendencereports.php 26
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property Attendencereports::$search_type is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/Attendencereports.php 27
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$load is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$benchmark is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$hooks is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$config is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$log is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$utf8 is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$uri is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$router is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$output is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$security is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$input is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$lang is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$email is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$session is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$form_validation is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$upload is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$pagination is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$agent is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$Notification_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$Setting_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$Notificationsetting_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$resume_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$paymentsetting_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$customlib is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$db is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$db_manager is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$session_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$staff_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$section_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$setting_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$class_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$classsection_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$category_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$student_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$feemaster_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$feecategory_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$feetype_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$studentfee_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$stuattendence_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$attendencetype_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$studentsession_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$language_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$admin_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$smsconfig_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$langpharses_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$subject_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$teacher_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$teachersubject_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$exam_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$mark_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$examschedule_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$examresult_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$expense_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$expensehead_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$studenttransportfee_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$book_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$grade_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$timetable_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$hostel_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$route_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$content_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$user_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$notification_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$payroll_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$roomtype_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$department_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$designation_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$hostelroom_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$vehicle_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$vehroute_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$librarian_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$accountant_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$homework_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$librarymanagement_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$librarymember_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$bookissue_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$feegroup_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$feegrouptype_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$feesessiongroup_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$studentfeemaster_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$feediscount_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$emailconfig_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$income_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$incomehead_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$itemcategory_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$schoolhouse_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$item_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$messages_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$itemstore_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$itemsupplier_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$notificationsetting_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$itemstock_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$itemissue_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$datatables is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$userlog_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$cms_program_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$cms_menu_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$cms_media_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$cms_page_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$cms_menuitems_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$cms_page_content_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$role_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$calendar_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$userpermission_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$staffroles_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$staffattendancemodel is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$rolepermission_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$Certificate_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$classteacher_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$Generatecertificate_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$Student_id_card_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$timeline_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$Generateidcard_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$Module_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$subjectgroup_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$studentsubjectgroup_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$subjecttimetable_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$studentsubjectattendence_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$audit_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$Chat_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$apply_leave_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$disable_reason_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$question_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$leavetypes_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$alumni_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$lessonplan_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$syllabus_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$Staffidcard_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$Generatestaffidcard_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$visitors_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$video_tutorial_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$customfield_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$onlinestudent_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$houselist_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$onlineexam_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$onlineexamquestion_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$onlineexamresult_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$examstudent_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$admitcard_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$marksheet_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$chatuser_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$examgroupstudent_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$examgroup_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$batchsubject_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$filetype_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$currency_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$examsubject_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$feereminder_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$student_login_prefix is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$parent_login_prefix is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$teacher_login_prefix is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$librarian_login_prefix is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$accountant_login_prefix is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$role is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$smsgateway is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$qdmailer is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$adler32 is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$aes is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$auth is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$module_lib is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$pushnotification is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$jsonlib is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$version_control is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$enc_lib is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$rbac is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$mail_config is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$mailer is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$mailgateway is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$mailsmsconf is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$config_attendance is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$staff_attendance is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$sch_setting_detail is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$search_type is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:22:34 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 07:22:34 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property Attendencereports::$sidebarmenu_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 359
ERROR - 2025-05-19 07:22:34 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 07:22:34 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> trim(): Passing null to parameter #1 ($string) of type string is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/Rbac.php 52
ERROR - 2025-05-19 07:22:34 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 07:22:34 --> Severity: 8192 --> Creation of dynamic property CI_Loader::$sidebarmenu_model is deprecated /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/Loader.php 932
ERROR - 2025-05-19 07:23:03 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 07:23:03 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 07:23:03 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 07:23:03 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 07:23:03 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 07:29:16 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 07:29:16 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 07:29:16 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 07:29:16 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 07:29:17 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 07:31:06 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 07:31:06 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 07:31:07 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 07:31:07 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 07:31:07 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 07:31:31 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 07:31:31 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 07:31:31 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 07:31:31 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 07:31:31 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 07:47:17 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 07:47:17 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 07:47:17 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 07:47:17 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 07:47:17 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 07:47:17 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 07:47:17 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 07:47:17 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 07:47:17 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 07:47:17 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 07:47:17 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 48
ERROR - 2025-05-19 07:47:17 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 48
ERROR - 2025-05-19 07:47:17 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 79
ERROR - 2025-05-19 07:47:17 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 79
ERROR - 2025-05-19 07:47:17 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 97
ERROR - 2025-05-19 07:47:17 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 97
ERROR - 2025-05-19 07:47:17 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 115
ERROR - 2025-05-19 07:47:17 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 115
ERROR - 2025-05-19 07:47:17 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 137
ERROR - 2025-05-19 07:47:17 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 137
ERROR - 2025-05-19 07:47:17 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 155
ERROR - 2025-05-19 07:47:17 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 155
ERROR - 2025-05-19 07:47:17 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 173
ERROR - 2025-05-19 07:47:17 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 173
ERROR - 2025-05-19 07:47:17 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 193
ERROR - 2025-05-19 07:47:17 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 193
ERROR - 2025-05-19 07:47:17 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 219
ERROR - 2025-05-19 07:47:17 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 219
ERROR - 2025-05-19 07:47:17 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 243
ERROR - 2025-05-19 07:47:17 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 243
ERROR - 2025-05-19 07:47:17 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 245
ERROR - 2025-05-19 07:47:17 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 245
ERROR - 2025-05-19 07:47:17 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 245
ERROR - 2025-05-19 07:47:17 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 245
ERROR - 2025-05-19 07:47:17 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 286
ERROR - 2025-05-19 07:47:17 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 286
ERROR - 2025-05-19 07:47:17 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 312
ERROR - 2025-05-19 07:47:17 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 312
ERROR - 2025-05-19 07:47:17 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 330
ERROR - 2025-05-19 07:47:17 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 330
ERROR - 2025-05-19 07:47:17 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 332
ERROR - 2025-05-19 07:47:17 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 332
ERROR - 2025-05-19 07:47:17 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 372
ERROR - 2025-05-19 07:47:17 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 372
ERROR - 2025-05-19 07:47:17 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 386
ERROR - 2025-05-19 07:47:17 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 386
ERROR - 2025-05-19 07:50:38 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 07:50:38 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 07:50:38 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 07:50:38 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 07:50:38 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 07:50:38 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 48
ERROR - 2025-05-19 07:50:38 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 79
ERROR - 2025-05-19 07:50:38 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 97
ERROR - 2025-05-19 07:50:38 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 115
ERROR - 2025-05-19 07:50:38 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 137
ERROR - 2025-05-19 07:50:38 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 155
ERROR - 2025-05-19 07:50:38 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 173
ERROR - 2025-05-19 07:50:38 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 193
ERROR - 2025-05-19 07:50:38 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 219
ERROR - 2025-05-19 07:50:38 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 243
ERROR - 2025-05-19 07:50:38 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 245
ERROR - 2025-05-19 07:50:38 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 245
ERROR - 2025-05-19 07:50:38 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 286
ERROR - 2025-05-19 07:50:38 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 312
ERROR - 2025-05-19 07:50:38 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 330
ERROR - 2025-05-19 07:50:38 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 332
ERROR - 2025-05-19 07:50:38 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 372
ERROR - 2025-05-19 07:50:38 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 386
ERROR - 2025-05-19 08:06:08 --> Severity: Warning --> Undefined property: stdClass::$is_rtl /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/Gauthenticate.php 192
ERROR - 2025-05-19 08:06:08 --> Severity: Warning --> Undefined property: stdClass::$currency /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/Gauthenticate.php 213
ERROR - 2025-05-19 08:06:08 --> Severity: Warning --> Undefined property: stdClass::$base_price /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/Gauthenticate.php 214
ERROR - 2025-05-19 08:06:08 --> Severity: Warning --> Undefined property: stdClass::$symbol /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/Gauthenticate.php 216
ERROR - 2025-05-19 08:06:08 --> Severity: Warning --> Undefined property: stdClass::$symbol /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/Gauthenticate.php 216
ERROR - 2025-05-19 08:06:08 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 08:06:08 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 08:06:08 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 08:06:08 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 08:06:08 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 08:06:08 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 48
ERROR - 2025-05-19 08:06:08 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 79
ERROR - 2025-05-19 08:06:08 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 97
ERROR - 2025-05-19 08:06:08 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 115
ERROR - 2025-05-19 08:06:08 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 137
ERROR - 2025-05-19 08:06:08 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 155
ERROR - 2025-05-19 08:06:08 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 173
ERROR - 2025-05-19 08:06:08 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 193
ERROR - 2025-05-19 08:06:08 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 219
ERROR - 2025-05-19 08:06:08 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 243
ERROR - 2025-05-19 08:06:08 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 245
ERROR - 2025-05-19 08:06:08 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 245
ERROR - 2025-05-19 08:06:08 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 286
ERROR - 2025-05-19 08:06:08 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 312
ERROR - 2025-05-19 08:06:08 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 330
ERROR - 2025-05-19 08:06:08 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 332
ERROR - 2025-05-19 08:06:08 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 372
ERROR - 2025-05-19 08:06:08 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 386
ERROR - 2025-05-19 08:08:15 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 08:08:15 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 08:08:15 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 08:08:15 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 08:08:15 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 08:08:15 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 48
ERROR - 2025-05-19 08:08:15 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 79
ERROR - 2025-05-19 08:08:15 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 97
ERROR - 2025-05-19 08:08:15 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 115
ERROR - 2025-05-19 08:08:15 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 137
ERROR - 2025-05-19 08:08:15 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 155
ERROR - 2025-05-19 08:08:15 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 173
ERROR - 2025-05-19 08:08:15 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 193
ERROR - 2025-05-19 08:08:15 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 219
ERROR - 2025-05-19 08:08:15 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 243
ERROR - 2025-05-19 08:08:15 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 245
ERROR - 2025-05-19 08:08:15 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 245
ERROR - 2025-05-19 08:08:15 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 286
ERROR - 2025-05-19 08:08:15 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 312
ERROR - 2025-05-19 08:08:15 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 330
ERROR - 2025-05-19 08:08:15 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 332
ERROR - 2025-05-19 08:08:15 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 372
ERROR - 2025-05-19 08:08:15 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 386
ERROR - 2025-05-19 08:09:46 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 08:09:46 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 08:09:46 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 08:09:46 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 08:09:47 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 08:09:47 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 48
ERROR - 2025-05-19 08:09:47 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 79
ERROR - 2025-05-19 08:09:47 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 97
ERROR - 2025-05-19 08:09:47 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 115
ERROR - 2025-05-19 08:09:47 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 137
ERROR - 2025-05-19 08:09:47 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 155
ERROR - 2025-05-19 08:09:47 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 173
ERROR - 2025-05-19 08:09:47 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 193
ERROR - 2025-05-19 08:09:47 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 219
ERROR - 2025-05-19 08:09:47 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 243
ERROR - 2025-05-19 08:09:47 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 245
ERROR - 2025-05-19 08:09:47 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 245
ERROR - 2025-05-19 08:09:47 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 286
ERROR - 2025-05-19 08:09:47 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 312
ERROR - 2025-05-19 08:09:47 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 330
ERROR - 2025-05-19 08:09:47 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 332
ERROR - 2025-05-19 08:09:47 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 372
ERROR - 2025-05-19 08:09:47 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 386
ERROR - 2025-05-19 08:11:25 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 08:11:25 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 08:11:25 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 08:11:25 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 08:11:25 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 08:11:25 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 48
ERROR - 2025-05-19 08:11:25 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 79
ERROR - 2025-05-19 08:11:25 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 97
ERROR - 2025-05-19 08:11:25 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 115
ERROR - 2025-05-19 08:11:25 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 137
ERROR - 2025-05-19 08:11:25 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 155
ERROR - 2025-05-19 08:11:25 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 173
ERROR - 2025-05-19 08:11:25 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 193
ERROR - 2025-05-19 08:11:25 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 219
ERROR - 2025-05-19 08:11:25 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 243
ERROR - 2025-05-19 08:11:25 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 245
ERROR - 2025-05-19 08:11:25 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 245
ERROR - 2025-05-19 08:11:25 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 286
ERROR - 2025-05-19 08:11:25 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 312
ERROR - 2025-05-19 08:11:25 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 330
ERROR - 2025-05-19 08:11:25 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 332
ERROR - 2025-05-19 08:11:25 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 372
ERROR - 2025-05-19 08:11:25 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 386
ERROR - 2025-05-19 08:11:57 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 08:11:57 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 08:11:57 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 08:11:57 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 08:11:57 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 08:12:18 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 08:12:18 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 08:12:18 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 08:12:18 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 08:12:18 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 08:12:18 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 48
ERROR - 2025-05-19 08:12:18 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 79
ERROR - 2025-05-19 08:12:18 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 97
ERROR - 2025-05-19 08:12:18 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 115
ERROR - 2025-05-19 08:12:18 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 137
ERROR - 2025-05-19 08:12:18 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 155
ERROR - 2025-05-19 08:12:18 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 173
ERROR - 2025-05-19 08:12:18 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 193
ERROR - 2025-05-19 08:12:18 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 219
ERROR - 2025-05-19 08:12:18 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 243
ERROR - 2025-05-19 08:12:18 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 245
ERROR - 2025-05-19 08:12:18 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 245
ERROR - 2025-05-19 08:12:18 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 286
ERROR - 2025-05-19 08:12:18 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 312
ERROR - 2025-05-19 08:12:18 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 330
ERROR - 2025-05-19 08:12:18 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 332
ERROR - 2025-05-19 08:12:18 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 372
ERROR - 2025-05-19 08:12:18 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 386
ERROR - 2025-05-19 08:12:36 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 08:12:36 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 08:12:36 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 08:12:36 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 08:12:36 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 08:12:36 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 48
ERROR - 2025-05-19 08:12:36 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 79
ERROR - 2025-05-19 08:12:36 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 97
ERROR - 2025-05-19 08:12:36 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 115
ERROR - 2025-05-19 08:12:36 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 137
ERROR - 2025-05-19 08:12:36 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 155
ERROR - 2025-05-19 08:12:36 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 173
ERROR - 2025-05-19 08:12:36 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 193
ERROR - 2025-05-19 08:12:36 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 219
ERROR - 2025-05-19 08:12:36 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 243
ERROR - 2025-05-19 08:12:36 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 245
ERROR - 2025-05-19 08:12:36 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 245
ERROR - 2025-05-19 08:12:36 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 286
ERROR - 2025-05-19 08:12:36 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 312
ERROR - 2025-05-19 08:12:36 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 330
ERROR - 2025-05-19 08:12:36 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 332
ERROR - 2025-05-19 08:12:36 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 372
ERROR - 2025-05-19 08:12:36 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 386
ERROR - 2025-05-19 08:13:00 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 08:13:00 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 08:13:00 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 08:13:00 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 08:13:00 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 08:13:00 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 48
ERROR - 2025-05-19 08:13:00 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 79
ERROR - 2025-05-19 08:13:00 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 97
ERROR - 2025-05-19 08:13:00 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 115
ERROR - 2025-05-19 08:13:00 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 137
ERROR - 2025-05-19 08:13:00 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 155
ERROR - 2025-05-19 08:13:00 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 173
ERROR - 2025-05-19 08:13:00 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 193
ERROR - 2025-05-19 08:13:00 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 219
ERROR - 2025-05-19 08:13:00 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 243
ERROR - 2025-05-19 08:13:00 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 245
ERROR - 2025-05-19 08:13:00 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 245
ERROR - 2025-05-19 08:13:00 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 286
ERROR - 2025-05-19 08:13:00 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 312
ERROR - 2025-05-19 08:13:00 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 330
ERROR - 2025-05-19 08:13:00 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 332
ERROR - 2025-05-19 08:13:00 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 372
ERROR - 2025-05-19 08:13:00 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 386
ERROR - 2025-05-19 08:18:31 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 08:18:31 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 08:18:31 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 08:18:31 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 08:18:31 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 08:18:31 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 48
ERROR - 2025-05-19 08:18:31 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 79
ERROR - 2025-05-19 08:18:31 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 97
ERROR - 2025-05-19 08:18:31 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 115
ERROR - 2025-05-19 08:18:31 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 137
ERROR - 2025-05-19 08:18:31 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 155
ERROR - 2025-05-19 08:18:31 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 173
ERROR - 2025-05-19 08:18:31 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 193
ERROR - 2025-05-19 08:18:31 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 219
ERROR - 2025-05-19 08:18:31 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 243
ERROR - 2025-05-19 08:18:31 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 245
ERROR - 2025-05-19 08:18:31 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 245
ERROR - 2025-05-19 08:18:31 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 286
ERROR - 2025-05-19 08:18:31 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 312
ERROR - 2025-05-19 08:18:31 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 330
ERROR - 2025-05-19 08:18:31 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 332
ERROR - 2025-05-19 08:18:31 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 372
ERROR - 2025-05-19 08:18:31 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 386
ERROR - 2025-05-19 08:21:03 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 08:21:03 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 08:21:03 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 08:21:03 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 08:21:03 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 08:21:03 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 60
ERROR - 2025-05-19 08:21:03 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 91
ERROR - 2025-05-19 08:21:03 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 109
ERROR - 2025-05-19 08:21:03 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 127
ERROR - 2025-05-19 08:21:03 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 149
ERROR - 2025-05-19 08:21:03 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 167
ERROR - 2025-05-19 08:21:03 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 185
ERROR - 2025-05-19 08:21:03 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 205
ERROR - 2025-05-19 08:21:03 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 231
ERROR - 2025-05-19 08:21:03 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 255
ERROR - 2025-05-19 08:21:03 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 08:21:03 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 08:21:03 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 298
ERROR - 2025-05-19 08:21:03 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 324
ERROR - 2025-05-19 08:21:03 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 342
ERROR - 2025-05-19 08:21:03 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 344
ERROR - 2025-05-19 08:21:03 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 384
ERROR - 2025-05-19 08:21:03 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 398
ERROR - 2025-05-19 08:21:57 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 08:21:57 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 08:21:57 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 08:21:57 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 08:21:57 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 08:21:57 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 60
ERROR - 2025-05-19 08:21:57 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 91
ERROR - 2025-05-19 08:21:57 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 109
ERROR - 2025-05-19 08:21:57 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 127
ERROR - 2025-05-19 08:21:57 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 149
ERROR - 2025-05-19 08:21:57 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 167
ERROR - 2025-05-19 08:21:57 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 185
ERROR - 2025-05-19 08:21:57 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 205
ERROR - 2025-05-19 08:21:57 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 231
ERROR - 2025-05-19 08:21:57 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 255
ERROR - 2025-05-19 08:21:57 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 08:21:57 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 08:21:57 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 298
ERROR - 2025-05-19 08:21:57 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 324
ERROR - 2025-05-19 08:21:57 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 342
ERROR - 2025-05-19 08:21:57 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 344
ERROR - 2025-05-19 08:21:57 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 384
ERROR - 2025-05-19 08:21:57 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 398
ERROR - 2025-05-19 08:22:40 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 08:22:40 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 08:22:41 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 08:22:41 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 08:22:41 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 08:22:41 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 60
ERROR - 2025-05-19 08:22:41 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 91
ERROR - 2025-05-19 08:22:41 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 109
ERROR - 2025-05-19 08:22:41 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 127
ERROR - 2025-05-19 08:22:41 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 149
ERROR - 2025-05-19 08:22:41 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 167
ERROR - 2025-05-19 08:22:41 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 185
ERROR - 2025-05-19 08:22:41 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 205
ERROR - 2025-05-19 08:22:41 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 231
ERROR - 2025-05-19 08:22:41 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 255
ERROR - 2025-05-19 08:22:41 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 08:22:41 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 08:22:41 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 298
ERROR - 2025-05-19 08:22:41 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 324
ERROR - 2025-05-19 08:22:41 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 342
ERROR - 2025-05-19 08:22:41 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 344
ERROR - 2025-05-19 08:22:41 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 384
ERROR - 2025-05-19 08:22:41 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 398
ERROR - 2025-05-19 08:39:41 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 08:39:41 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 08:39:41 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 08:39:41 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 08:39:41 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 08:39:41 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 60
ERROR - 2025-05-19 08:39:41 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 91
ERROR - 2025-05-19 08:39:41 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 109
ERROR - 2025-05-19 08:39:41 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 127
ERROR - 2025-05-19 08:39:41 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 149
ERROR - 2025-05-19 08:39:41 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 167
ERROR - 2025-05-19 08:39:41 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 185
ERROR - 2025-05-19 08:39:41 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 205
ERROR - 2025-05-19 08:39:41 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 231
ERROR - 2025-05-19 08:39:41 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 255
ERROR - 2025-05-19 08:39:41 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 08:39:41 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 08:39:41 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 298
ERROR - 2025-05-19 08:39:41 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 324
ERROR - 2025-05-19 08:39:41 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 342
ERROR - 2025-05-19 08:39:41 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 344
ERROR - 2025-05-19 08:39:41 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 384
ERROR - 2025-05-19 08:39:41 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 398
ERROR - 2025-05-19 08:39:41 --> Severity: Warning --> Undefined property: stdClass::$viceprincipalname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 629
ERROR - 2025-05-19 08:39:41 --> Severity: Warning --> Undefined property: stdClass::$clerkname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 658
ERROR - 2025-05-19 09:18:16 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 09:18:16 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 09:18:16 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 09:18:16 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 09:18:16 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 09:18:16 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 60
ERROR - 2025-05-19 09:18:16 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 91
ERROR - 2025-05-19 09:18:16 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 109
ERROR - 2025-05-19 09:18:16 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 127
ERROR - 2025-05-19 09:18:16 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 149
ERROR - 2025-05-19 09:18:16 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 167
ERROR - 2025-05-19 09:18:16 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 185
ERROR - 2025-05-19 09:18:16 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 205
ERROR - 2025-05-19 09:18:16 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 231
ERROR - 2025-05-19 09:18:16 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 255
ERROR - 2025-05-19 09:18:16 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 09:18:16 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 09:18:16 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 298
ERROR - 2025-05-19 09:18:16 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 324
ERROR - 2025-05-19 09:18:16 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 342
ERROR - 2025-05-19 09:18:16 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 344
ERROR - 2025-05-19 09:18:16 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 384
ERROR - 2025-05-19 09:18:16 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 398
ERROR - 2025-05-19 09:18:16 --> Severity: Warning --> Undefined property: stdClass::$viceprincipalname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 629
ERROR - 2025-05-19 09:18:16 --> Severity: Warning --> Undefined property: stdClass::$clerkname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 658
ERROR - 2025-05-19 09:30:09 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 09:30:09 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 09:30:09 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 09:30:09 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 09:30:09 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 09:30:09 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 60
ERROR - 2025-05-19 09:30:09 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 91
ERROR - 2025-05-19 09:30:09 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 109
ERROR - 2025-05-19 09:30:09 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 127
ERROR - 2025-05-19 09:30:09 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 149
ERROR - 2025-05-19 09:30:09 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 167
ERROR - 2025-05-19 09:30:09 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 185
ERROR - 2025-05-19 09:30:09 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 205
ERROR - 2025-05-19 09:30:09 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 231
ERROR - 2025-05-19 09:30:09 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 255
ERROR - 2025-05-19 09:30:09 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 09:30:09 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 09:30:09 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 298
ERROR - 2025-05-19 09:30:09 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 324
ERROR - 2025-05-19 09:30:09 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 342
ERROR - 2025-05-19 09:30:09 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 344
ERROR - 2025-05-19 09:30:09 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 384
ERROR - 2025-05-19 09:30:09 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 398
ERROR - 2025-05-19 09:30:09 --> Severity: Warning --> Undefined property: stdClass::$viceprincipalname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 643
ERROR - 2025-05-19 09:30:09 --> Severity: Warning --> Undefined property: stdClass::$clerkname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 672
ERROR - 2025-05-19 09:30:11 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 09:30:11 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 09:30:11 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 09:30:11 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 09:30:11 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 09:30:11 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 60
ERROR - 2025-05-19 09:30:11 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 91
ERROR - 2025-05-19 09:30:11 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 109
ERROR - 2025-05-19 09:30:11 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 127
ERROR - 2025-05-19 09:30:11 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 149
ERROR - 2025-05-19 09:30:11 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 167
ERROR - 2025-05-19 09:30:11 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 185
ERROR - 2025-05-19 09:30:11 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 205
ERROR - 2025-05-19 09:30:11 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 231
ERROR - 2025-05-19 09:30:11 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 255
ERROR - 2025-05-19 09:30:11 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 09:30:11 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 09:30:11 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 298
ERROR - 2025-05-19 09:30:11 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 324
ERROR - 2025-05-19 09:30:11 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 342
ERROR - 2025-05-19 09:30:11 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 344
ERROR - 2025-05-19 09:30:11 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 384
ERROR - 2025-05-19 09:30:11 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 398
ERROR - 2025-05-19 09:30:11 --> Severity: Warning --> Undefined property: stdClass::$viceprincipalname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 643
ERROR - 2025-05-19 09:30:11 --> Severity: Warning --> Undefined property: stdClass::$clerkname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 672
ERROR - 2025-05-19 09:30:24 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 09:30:24 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 09:30:24 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 09:30:24 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 09:30:24 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 09:30:24 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 60
ERROR - 2025-05-19 09:30:24 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 91
ERROR - 2025-05-19 09:30:24 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 109
ERROR - 2025-05-19 09:30:24 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 127
ERROR - 2025-05-19 09:30:24 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 149
ERROR - 2025-05-19 09:30:24 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 167
ERROR - 2025-05-19 09:30:24 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 185
ERROR - 2025-05-19 09:30:24 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 205
ERROR - 2025-05-19 09:30:24 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 231
ERROR - 2025-05-19 09:30:24 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 255
ERROR - 2025-05-19 09:30:24 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 09:30:24 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 09:30:24 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 298
ERROR - 2025-05-19 09:30:24 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 324
ERROR - 2025-05-19 09:30:24 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 342
ERROR - 2025-05-19 09:30:24 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 344
ERROR - 2025-05-19 09:30:24 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 384
ERROR - 2025-05-19 09:30:24 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 398
ERROR - 2025-05-19 09:30:24 --> Severity: Warning --> Undefined property: stdClass::$viceprincipalname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 643
ERROR - 2025-05-19 09:30:24 --> Severity: Warning --> Undefined property: stdClass::$clerkname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 672
ERROR - 2025-05-19 09:30:25 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 09:30:25 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 09:30:25 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 09:30:25 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 09:30:25 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 09:30:25 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 60
ERROR - 2025-05-19 09:30:25 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 91
ERROR - 2025-05-19 09:30:25 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 109
ERROR - 2025-05-19 09:30:25 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 127
ERROR - 2025-05-19 09:30:25 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 149
ERROR - 2025-05-19 09:30:25 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 167
ERROR - 2025-05-19 09:30:25 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 185
ERROR - 2025-05-19 09:30:25 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 205
ERROR - 2025-05-19 09:30:25 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 231
ERROR - 2025-05-19 09:30:25 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 255
ERROR - 2025-05-19 09:30:25 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 09:30:25 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 09:30:25 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 298
ERROR - 2025-05-19 09:30:25 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 324
ERROR - 2025-05-19 09:30:25 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 342
ERROR - 2025-05-19 09:30:25 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 344
ERROR - 2025-05-19 09:30:25 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 384
ERROR - 2025-05-19 09:30:25 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 398
ERROR - 2025-05-19 09:30:25 --> Severity: Warning --> Undefined property: stdClass::$viceprincipalname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 643
ERROR - 2025-05-19 09:30:25 --> Severity: Warning --> Undefined property: stdClass::$clerkname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 672
ERROR - 2025-05-19 09:31:03 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 09:31:03 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 09:31:03 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 09:31:03 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 09:31:03 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 09:31:03 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 60
ERROR - 2025-05-19 09:31:03 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 91
ERROR - 2025-05-19 09:31:03 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 109
ERROR - 2025-05-19 09:31:03 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 127
ERROR - 2025-05-19 09:31:03 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 149
ERROR - 2025-05-19 09:31:03 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 167
ERROR - 2025-05-19 09:31:03 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 185
ERROR - 2025-05-19 09:31:03 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 205
ERROR - 2025-05-19 09:31:03 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 231
ERROR - 2025-05-19 09:31:03 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 255
ERROR - 2025-05-19 09:31:03 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 09:31:03 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 09:31:03 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 298
ERROR - 2025-05-19 09:31:03 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 324
ERROR - 2025-05-19 09:31:03 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 342
ERROR - 2025-05-19 09:31:03 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 344
ERROR - 2025-05-19 09:31:03 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 384
ERROR - 2025-05-19 09:31:03 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 398
ERROR - 2025-05-19 09:31:03 --> Severity: Warning --> Undefined property: stdClass::$viceprincipalname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 643
ERROR - 2025-05-19 09:31:03 --> Severity: Warning --> Undefined property: stdClass::$clerkname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 672
ERROR - 2025-05-19 09:31:05 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 09:31:05 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 09:31:05 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 09:31:05 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 09:31:06 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 09:31:06 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 60
ERROR - 2025-05-19 09:31:06 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 91
ERROR - 2025-05-19 09:31:06 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 109
ERROR - 2025-05-19 09:31:06 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 127
ERROR - 2025-05-19 09:31:06 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 149
ERROR - 2025-05-19 09:31:06 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 167
ERROR - 2025-05-19 09:31:06 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 185
ERROR - 2025-05-19 09:31:06 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 205
ERROR - 2025-05-19 09:31:06 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 231
ERROR - 2025-05-19 09:31:06 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 255
ERROR - 2025-05-19 09:31:06 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 09:31:06 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 09:31:06 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 298
ERROR - 2025-05-19 09:31:06 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 324
ERROR - 2025-05-19 09:31:06 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 342
ERROR - 2025-05-19 09:31:06 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 344
ERROR - 2025-05-19 09:31:06 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 384
ERROR - 2025-05-19 09:31:06 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 398
ERROR - 2025-05-19 09:31:06 --> Severity: Warning --> Undefined property: stdClass::$viceprincipalname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 643
ERROR - 2025-05-19 09:31:06 --> Severity: Warning --> Undefined property: stdClass::$clerkname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 672
ERROR - 2025-05-19 09:31:25 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 09:31:25 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 09:31:25 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 09:31:25 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 09:31:25 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 09:31:25 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 60
ERROR - 2025-05-19 09:31:25 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 91
ERROR - 2025-05-19 09:31:25 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 109
ERROR - 2025-05-19 09:31:25 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 127
ERROR - 2025-05-19 09:31:25 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 149
ERROR - 2025-05-19 09:31:25 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 167
ERROR - 2025-05-19 09:31:25 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 185
ERROR - 2025-05-19 09:31:25 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 205
ERROR - 2025-05-19 09:31:25 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 231
ERROR - 2025-05-19 09:31:25 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 255
ERROR - 2025-05-19 09:31:25 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 09:31:25 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 09:31:25 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 298
ERROR - 2025-05-19 09:31:25 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 324
ERROR - 2025-05-19 09:31:25 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 342
ERROR - 2025-05-19 09:31:25 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 344
ERROR - 2025-05-19 09:31:25 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 384
ERROR - 2025-05-19 09:31:25 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 398
ERROR - 2025-05-19 09:31:25 --> Severity: Warning --> Undefined property: stdClass::$viceprincipalname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 643
ERROR - 2025-05-19 09:31:25 --> Severity: Warning --> Undefined property: stdClass::$clerkname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 672
ERROR - 2025-05-19 09:31:26 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 09:31:26 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 09:31:26 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 09:31:26 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 09:31:26 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 09:31:26 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 60
ERROR - 2025-05-19 09:31:26 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 91
ERROR - 2025-05-19 09:31:26 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 109
ERROR - 2025-05-19 09:31:26 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 127
ERROR - 2025-05-19 09:31:26 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 149
ERROR - 2025-05-19 09:31:26 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 167
ERROR - 2025-05-19 09:31:26 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 185
ERROR - 2025-05-19 09:31:26 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 205
ERROR - 2025-05-19 09:31:26 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 231
ERROR - 2025-05-19 09:31:26 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 255
ERROR - 2025-05-19 09:31:26 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 09:31:26 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 09:31:26 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 298
ERROR - 2025-05-19 09:31:26 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 324
ERROR - 2025-05-19 09:31:26 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 342
ERROR - 2025-05-19 09:31:26 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 344
ERROR - 2025-05-19 09:31:26 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 384
ERROR - 2025-05-19 09:31:26 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 398
ERROR - 2025-05-19 09:31:26 --> Severity: Warning --> Undefined property: stdClass::$viceprincipalname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 643
ERROR - 2025-05-19 09:31:26 --> Severity: Warning --> Undefined property: stdClass::$clerkname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 672
ERROR - 2025-05-19 09:39:27 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 09:39:27 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 09:39:27 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 09:39:27 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 09:39:27 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 09:39:34 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 09:39:34 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 09:39:34 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 09:39:34 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 09:39:34 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 09:39:49 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 09:39:49 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 09:39:49 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 09:39:49 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 09:39:49 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 09:41:53 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 09:41:53 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 09:41:53 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 09:41:53 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 09:41:53 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 09:42:05 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 09:42:05 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 09:42:05 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 09:42:05 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 09:42:05 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 09:43:59 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 09:43:59 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 09:43:59 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 09:43:59 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 09:43:59 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 09:43:59 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 60
ERROR - 2025-05-19 09:43:59 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 91
ERROR - 2025-05-19 09:43:59 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 109
ERROR - 2025-05-19 09:43:59 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 127
ERROR - 2025-05-19 09:43:59 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 149
ERROR - 2025-05-19 09:43:59 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 167
ERROR - 2025-05-19 09:43:59 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 185
ERROR - 2025-05-19 09:43:59 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 205
ERROR - 2025-05-19 09:43:59 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 231
ERROR - 2025-05-19 09:43:59 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 255
ERROR - 2025-05-19 09:43:59 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 09:43:59 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 09:43:59 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 298
ERROR - 2025-05-19 09:43:59 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 324
ERROR - 2025-05-19 09:43:59 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 342
ERROR - 2025-05-19 09:43:59 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 344
ERROR - 2025-05-19 09:43:59 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 384
ERROR - 2025-05-19 09:43:59 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 398
ERROR - 2025-05-19 09:43:59 --> Severity: Warning --> Undefined property: stdClass::$viceprincipalname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 643
ERROR - 2025-05-19 09:43:59 --> Severity: Warning --> Undefined property: stdClass::$clerkname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 672
ERROR - 2025-05-19 09:44:00 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 09:44:00 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 09:44:00 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 09:44:00 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 09:44:00 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 09:44:00 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 60
ERROR - 2025-05-19 09:44:00 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 91
ERROR - 2025-05-19 09:44:00 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 109
ERROR - 2025-05-19 09:44:00 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 127
ERROR - 2025-05-19 09:44:00 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 149
ERROR - 2025-05-19 09:44:00 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 167
ERROR - 2025-05-19 09:44:00 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 185
ERROR - 2025-05-19 09:44:00 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 205
ERROR - 2025-05-19 09:44:00 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 231
ERROR - 2025-05-19 09:44:00 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 255
ERROR - 2025-05-19 09:44:00 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 09:44:00 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 09:44:00 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 298
ERROR - 2025-05-19 09:44:00 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 324
ERROR - 2025-05-19 09:44:00 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 342
ERROR - 2025-05-19 09:44:00 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 344
ERROR - 2025-05-19 09:44:00 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 384
ERROR - 2025-05-19 09:44:00 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 398
ERROR - 2025-05-19 09:44:00 --> Severity: Warning --> Undefined property: stdClass::$viceprincipalname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 643
ERROR - 2025-05-19 09:44:00 --> Severity: Warning --> Undefined property: stdClass::$clerkname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 672
ERROR - 2025-05-19 09:44:00 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 09:44:00 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 09:44:01 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 09:44:01 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 09:44:01 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 09:44:01 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 60
ERROR - 2025-05-19 09:44:01 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 91
ERROR - 2025-05-19 09:44:01 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 109
ERROR - 2025-05-19 09:44:01 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 127
ERROR - 2025-05-19 09:44:01 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 149
ERROR - 2025-05-19 09:44:01 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 167
ERROR - 2025-05-19 09:44:01 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 185
ERROR - 2025-05-19 09:44:01 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 205
ERROR - 2025-05-19 09:44:01 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 231
ERROR - 2025-05-19 09:44:01 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 255
ERROR - 2025-05-19 09:44:01 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 09:44:01 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 09:44:01 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 298
ERROR - 2025-05-19 09:44:01 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 324
ERROR - 2025-05-19 09:44:01 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 342
ERROR - 2025-05-19 09:44:01 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 344
ERROR - 2025-05-19 09:44:01 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 384
ERROR - 2025-05-19 09:44:01 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 398
ERROR - 2025-05-19 09:44:01 --> Severity: Warning --> Undefined property: stdClass::$viceprincipalname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 643
ERROR - 2025-05-19 09:44:01 --> Severity: Warning --> Undefined property: stdClass::$clerkname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 672
ERROR - 2025-05-19 09:44:01 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 09:44:01 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 09:44:01 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 09:44:01 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 09:44:01 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 09:44:01 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 60
ERROR - 2025-05-19 09:44:01 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 91
ERROR - 2025-05-19 09:44:01 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 109
ERROR - 2025-05-19 09:44:01 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 127
ERROR - 2025-05-19 09:44:01 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 149
ERROR - 2025-05-19 09:44:01 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 167
ERROR - 2025-05-19 09:44:01 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 185
ERROR - 2025-05-19 09:44:01 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 205
ERROR - 2025-05-19 09:44:01 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 231
ERROR - 2025-05-19 09:44:01 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 255
ERROR - 2025-05-19 09:44:01 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 09:44:01 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 09:44:01 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 298
ERROR - 2025-05-19 09:44:01 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 324
ERROR - 2025-05-19 09:44:01 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 342
ERROR - 2025-05-19 09:44:01 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 344
ERROR - 2025-05-19 09:44:01 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 384
ERROR - 2025-05-19 09:44:01 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 398
ERROR - 2025-05-19 09:44:01 --> Severity: Warning --> Undefined property: stdClass::$viceprincipalname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 643
ERROR - 2025-05-19 09:44:01 --> Severity: Warning --> Undefined property: stdClass::$clerkname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 672
ERROR - 2025-05-19 09:57:37 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 09:57:37 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 09:57:37 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 09:57:37 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 09:57:37 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 09:58:02 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 09:58:02 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 09:58:02 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 09:58:02 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 09:58:02 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 09:58:02 --> Severity: Warning --> Undefined variable $examType_key /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/admin/exampattern/mh/subjectwiseRemarkEdit.php 47
ERROR - 2025-05-19 09:58:02 --> Severity: Warning --> Undefined variable $examType_key /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/admin/exampattern/mh/subjectwiseRemarkEdit.php 47
ERROR - 2025-05-19 09:58:02 --> Severity: Warning --> Undefined variable $examType_key /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/admin/exampattern/mh/subjectwiseRemarkEdit.php 47
ERROR - 2025-05-19 09:58:02 --> Severity: Warning --> Undefined variable $examType_key /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/admin/exampattern/mh/subjectwiseRemarkEdit.php 47
ERROR - 2025-05-19 09:58:02 --> Severity: Warning --> Undefined variable $examType_key /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/admin/exampattern/mh/subjectwiseRemarkEdit.php 47
ERROR - 2025-05-19 10:02:31 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 10:02:31 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 10:02:31 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 10:02:31 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 10:02:31 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 10:24:28 --> Severity: Warning --> Undefined property: stdClass::$is_rtl /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/Gauthenticate.php 192
ERROR - 2025-05-19 10:24:28 --> Severity: Warning --> Undefined property: stdClass::$currency /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/Gauthenticate.php 213
ERROR - 2025-05-19 10:24:28 --> Severity: Warning --> Undefined property: stdClass::$base_price /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/Gauthenticate.php 214
ERROR - 2025-05-19 10:24:28 --> Severity: Warning --> Undefined property: stdClass::$symbol /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/Gauthenticate.php 216
ERROR - 2025-05-19 10:24:28 --> Severity: Warning --> Undefined property: stdClass::$symbol /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/Gauthenticate.php 216
ERROR - 2025-05-19 10:24:28 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 10:24:28 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 10:24:29 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 10:24:29 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 10:24:29 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 10:24:32 --> Severity: Warning --> Undefined variable $event_for /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Calendar.php 267
ERROR - 2025-05-19 10:36:50 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 10:36:50 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 10:36:50 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 10:36:50 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 10:36:50 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 10:36:50 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 60
ERROR - 2025-05-19 10:36:50 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 91
ERROR - 2025-05-19 10:36:50 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 109
ERROR - 2025-05-19 10:36:50 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 127
ERROR - 2025-05-19 10:36:50 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 149
ERROR - 2025-05-19 10:36:50 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 167
ERROR - 2025-05-19 10:36:50 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 185
ERROR - 2025-05-19 10:36:50 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 205
ERROR - 2025-05-19 10:36:50 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 231
ERROR - 2025-05-19 10:36:50 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 255
ERROR - 2025-05-19 10:36:50 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 10:36:50 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 10:36:50 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 298
ERROR - 2025-05-19 10:36:50 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 324
ERROR - 2025-05-19 10:36:50 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 342
ERROR - 2025-05-19 10:36:50 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 344
ERROR - 2025-05-19 10:36:50 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 384
ERROR - 2025-05-19 10:36:50 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 398
ERROR - 2025-05-19 10:36:50 --> Severity: Warning --> Undefined property: stdClass::$viceprincipalname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 643
ERROR - 2025-05-19 10:36:50 --> Severity: Warning --> Undefined property: stdClass::$clerkname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 672
ERROR - 2025-05-19 10:36:51 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 10:36:51 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 10:36:51 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 10:36:51 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 10:36:51 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 10:36:51 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 60
ERROR - 2025-05-19 10:36:51 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 91
ERROR - 2025-05-19 10:36:51 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 109
ERROR - 2025-05-19 10:36:51 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 127
ERROR - 2025-05-19 10:36:51 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 149
ERROR - 2025-05-19 10:36:51 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 167
ERROR - 2025-05-19 10:36:51 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 185
ERROR - 2025-05-19 10:36:51 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 205
ERROR - 2025-05-19 10:36:51 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 231
ERROR - 2025-05-19 10:36:51 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 255
ERROR - 2025-05-19 10:36:51 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 10:36:51 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 10:36:51 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 298
ERROR - 2025-05-19 10:36:51 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 324
ERROR - 2025-05-19 10:36:51 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 342
ERROR - 2025-05-19 10:36:51 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 344
ERROR - 2025-05-19 10:36:51 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 384
ERROR - 2025-05-19 10:36:51 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 398
ERROR - 2025-05-19 10:36:51 --> Severity: Warning --> Undefined property: stdClass::$viceprincipalname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 643
ERROR - 2025-05-19 10:36:51 --> Severity: Warning --> Undefined property: stdClass::$clerkname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 672
ERROR - 2025-05-19 10:40:15 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 10:40:15 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 10:40:15 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 10:40:15 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 10:40:15 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 10:40:15 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 60
ERROR - 2025-05-19 10:40:15 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 91
ERROR - 2025-05-19 10:40:15 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 109
ERROR - 2025-05-19 10:40:15 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 127
ERROR - 2025-05-19 10:40:15 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 149
ERROR - 2025-05-19 10:40:15 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 167
ERROR - 2025-05-19 10:40:15 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 185
ERROR - 2025-05-19 10:40:15 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 205
ERROR - 2025-05-19 10:40:15 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 231
ERROR - 2025-05-19 10:40:15 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 255
ERROR - 2025-05-19 10:40:15 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 10:40:15 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 10:40:15 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 298
ERROR - 2025-05-19 10:40:15 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 324
ERROR - 2025-05-19 10:40:15 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 342
ERROR - 2025-05-19 10:40:15 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 344
ERROR - 2025-05-19 10:40:15 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 384
ERROR - 2025-05-19 10:40:15 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 398
ERROR - 2025-05-19 10:40:15 --> Severity: Warning --> Undefined property: stdClass::$viceprincipalname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 643
ERROR - 2025-05-19 10:40:15 --> Severity: Warning --> Undefined property: stdClass::$clerkname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 672
ERROR - 2025-05-19 10:40:16 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 10:40:16 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 10:40:16 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 10:40:16 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 10:40:16 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 10:40:16 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 60
ERROR - 2025-05-19 10:40:16 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 91
ERROR - 2025-05-19 10:40:16 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 109
ERROR - 2025-05-19 10:40:16 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 127
ERROR - 2025-05-19 10:40:16 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 149
ERROR - 2025-05-19 10:40:16 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 167
ERROR - 2025-05-19 10:40:16 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 185
ERROR - 2025-05-19 10:40:16 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 205
ERROR - 2025-05-19 10:40:16 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 231
ERROR - 2025-05-19 10:40:16 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 255
ERROR - 2025-05-19 10:40:16 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 10:40:16 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 10:40:16 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 298
ERROR - 2025-05-19 10:40:16 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 324
ERROR - 2025-05-19 10:40:16 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 342
ERROR - 2025-05-19 10:40:16 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 344
ERROR - 2025-05-19 10:40:16 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 384
ERROR - 2025-05-19 10:40:16 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 398
ERROR - 2025-05-19 10:40:16 --> Severity: Warning --> Undefined property: stdClass::$viceprincipalname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 643
ERROR - 2025-05-19 10:40:16 --> Severity: Warning --> Undefined property: stdClass::$clerkname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 672
ERROR - 2025-05-19 10:40:30 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 10:40:30 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 10:40:30 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 10:40:30 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 10:40:30 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 10:40:30 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 60
ERROR - 2025-05-19 10:40:30 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 91
ERROR - 2025-05-19 10:40:30 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 109
ERROR - 2025-05-19 10:40:30 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 127
ERROR - 2025-05-19 10:40:30 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 149
ERROR - 2025-05-19 10:40:30 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 167
ERROR - 2025-05-19 10:40:30 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 185
ERROR - 2025-05-19 10:40:30 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 205
ERROR - 2025-05-19 10:40:30 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 231
ERROR - 2025-05-19 10:40:30 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 255
ERROR - 2025-05-19 10:40:30 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 10:40:30 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 10:40:30 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 298
ERROR - 2025-05-19 10:40:30 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 324
ERROR - 2025-05-19 10:40:30 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 342
ERROR - 2025-05-19 10:40:30 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 344
ERROR - 2025-05-19 10:40:30 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 384
ERROR - 2025-05-19 10:40:30 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 398
ERROR - 2025-05-19 10:40:30 --> Severity: Warning --> Undefined property: stdClass::$viceprincipalname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 643
ERROR - 2025-05-19 10:40:30 --> Severity: Warning --> Undefined property: stdClass::$clerkname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 672
ERROR - 2025-05-19 10:40:31 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 10:40:31 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 10:40:31 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 10:40:31 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 10:40:31 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 10:40:31 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 60
ERROR - 2025-05-19 10:40:31 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 91
ERROR - 2025-05-19 10:40:31 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 109
ERROR - 2025-05-19 10:40:31 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 127
ERROR - 2025-05-19 10:40:31 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 149
ERROR - 2025-05-19 10:40:31 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 167
ERROR - 2025-05-19 10:40:31 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 185
ERROR - 2025-05-19 10:40:31 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 205
ERROR - 2025-05-19 10:40:31 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 231
ERROR - 2025-05-19 10:40:31 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 255
ERROR - 2025-05-19 10:40:31 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 10:40:31 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 10:40:31 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 298
ERROR - 2025-05-19 10:40:31 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 324
ERROR - 2025-05-19 10:40:31 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 342
ERROR - 2025-05-19 10:40:31 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 344
ERROR - 2025-05-19 10:40:31 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 384
ERROR - 2025-05-19 10:40:31 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 398
ERROR - 2025-05-19 10:40:31 --> Severity: Warning --> Undefined property: stdClass::$viceprincipalname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 643
ERROR - 2025-05-19 10:40:31 --> Severity: Warning --> Undefined property: stdClass::$clerkname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 672
ERROR - 2025-05-19 10:43:11 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 10:43:11 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 10:43:11 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 10:43:11 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 10:43:11 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 10:43:11 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 60
ERROR - 2025-05-19 10:43:11 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 91
ERROR - 2025-05-19 10:43:11 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 109
ERROR - 2025-05-19 10:43:11 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 127
ERROR - 2025-05-19 10:43:11 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 149
ERROR - 2025-05-19 10:43:11 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 167
ERROR - 2025-05-19 10:43:11 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 185
ERROR - 2025-05-19 10:43:11 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 205
ERROR - 2025-05-19 10:43:11 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 231
ERROR - 2025-05-19 10:43:11 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 255
ERROR - 2025-05-19 10:43:11 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 10:43:11 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 10:43:11 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 298
ERROR - 2025-05-19 10:43:11 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 324
ERROR - 2025-05-19 10:43:11 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 342
ERROR - 2025-05-19 10:43:11 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 344
ERROR - 2025-05-19 10:43:11 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 384
ERROR - 2025-05-19 10:43:11 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 398
ERROR - 2025-05-19 10:43:11 --> Severity: Warning --> Undefined property: stdClass::$viceprincipalname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 632
ERROR - 2025-05-19 10:43:11 --> Severity: Warning --> Undefined property: stdClass::$clerkname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 661
ERROR - 2025-05-19 10:44:00 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 10:44:00 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 10:44:00 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 10:44:00 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 10:44:00 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 10:44:02 --> Severity: Warning --> Undefined variable $event_for /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Calendar.php 267
ERROR - 2025-05-19 10:44:43 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 10:44:43 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 10:44:43 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 10:44:43 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 10:44:43 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 10:44:43 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 60
ERROR - 2025-05-19 10:44:43 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 91
ERROR - 2025-05-19 10:44:43 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 109
ERROR - 2025-05-19 10:44:43 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 127
ERROR - 2025-05-19 10:44:43 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 149
ERROR - 2025-05-19 10:44:43 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 167
ERROR - 2025-05-19 10:44:43 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 185
ERROR - 2025-05-19 10:44:43 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 205
ERROR - 2025-05-19 10:44:43 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 231
ERROR - 2025-05-19 10:44:43 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 255
ERROR - 2025-05-19 10:44:43 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 10:44:43 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 10:44:43 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 298
ERROR - 2025-05-19 10:44:43 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 324
ERROR - 2025-05-19 10:44:43 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 342
ERROR - 2025-05-19 10:44:43 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 344
ERROR - 2025-05-19 10:44:43 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 384
ERROR - 2025-05-19 10:44:43 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 398
ERROR - 2025-05-19 10:44:43 --> Severity: Warning --> Undefined property: stdClass::$viceprincipalname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 643
ERROR - 2025-05-19 10:44:43 --> Severity: Warning --> Undefined property: stdClass::$clerkname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 672
ERROR - 2025-05-19 10:44:45 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 10:44:45 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 10:44:45 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 10:44:45 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 10:44:45 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 10:44:45 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 60
ERROR - 2025-05-19 10:44:45 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 91
ERROR - 2025-05-19 10:44:45 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 109
ERROR - 2025-05-19 10:44:45 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 127
ERROR - 2025-05-19 10:44:45 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 149
ERROR - 2025-05-19 10:44:45 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 167
ERROR - 2025-05-19 10:44:45 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 185
ERROR - 2025-05-19 10:44:45 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 205
ERROR - 2025-05-19 10:44:45 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 231
ERROR - 2025-05-19 10:44:45 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 255
ERROR - 2025-05-19 10:44:45 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 10:44:45 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 10:44:45 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 298
ERROR - 2025-05-19 10:44:45 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 324
ERROR - 2025-05-19 10:44:45 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 342
ERROR - 2025-05-19 10:44:45 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 344
ERROR - 2025-05-19 10:44:45 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 384
ERROR - 2025-05-19 10:44:45 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 398
ERROR - 2025-05-19 10:44:45 --> Severity: Warning --> Undefined property: stdClass::$viceprincipalname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 643
ERROR - 2025-05-19 10:44:45 --> Severity: Warning --> Undefined property: stdClass::$clerkname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 672
ERROR - 2025-05-19 10:45:00 --> Severity: Warning --> Undefined variable $post /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/Schsettings.php 304
ERROR - 2025-05-19 10:46:06 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 10:46:06 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 10:46:06 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 10:46:06 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 10:46:06 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 10:46:06 --> Could not find the language line "edit_print_logo"
ERROR - 2025-05-19 10:46:06 --> Could not find the language line "edit_print_logo"
ERROR - 2025-05-19 10:46:06 --> Severity: Warning --> Undefined property: stdClass::$certificate_logo /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/logo.php 62
ERROR - 2025-05-19 10:46:26 --> Severity: Warning --> move_uploaded_file(https://finalschool710.dolittletech.co.in/./uploads/school_content/logo/1747651586-1480124593682b0c02e0b6b!1.jpg): Failed to open stream: HTTP wrapper does not support writeable connections /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-05-19 10:46:26 --> Severity: Warning --> move_uploaded_file(): Unable to move &quot;/tmp/php9qyAAP&quot; to &quot;https://finalschool710.dolittletech.co.in/./uploads/school_content/logo/1747651586-1480124593682b0c02e0b6b!1.jpg&quot; /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-05-19 10:46:27 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 10:46:27 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 10:46:27 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 10:46:27 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 10:46:27 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 10:46:27 --> Could not find the language line "edit_print_logo"
ERROR - 2025-05-19 10:46:27 --> Could not find the language line "edit_print_logo"
ERROR - 2025-05-19 10:46:27 --> Severity: Warning --> Undefined property: stdClass::$certificate_logo /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/logo.php 62
ERROR - 2025-05-19 10:46:40 --> Severity: Warning --> move_uploaded_file(https://finalschool710.dolittletech.co.in/./uploads/school_content/logo/1747651600-577239688682b0c101852d!1.jpg): Failed to open stream: HTTP wrapper does not support writeable connections /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-05-19 10:46:40 --> Severity: Warning --> move_uploaded_file(): Unable to move &quot;/tmp/phpcXdJ78&quot; to &quot;https://finalschool710.dolittletech.co.in/./uploads/school_content/logo/1747651600-577239688682b0c101852d!1.jpg&quot; /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-05-19 10:46:40 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 10:46:40 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 10:46:40 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 10:46:40 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 10:46:40 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 10:46:40 --> Could not find the language line "edit_print_logo"
ERROR - 2025-05-19 10:46:40 --> Could not find the language line "edit_print_logo"
ERROR - 2025-05-19 10:46:40 --> Severity: Warning --> Undefined property: stdClass::$certificate_logo /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/logo.php 62
ERROR - 2025-05-19 10:46:50 --> Severity: Warning --> move_uploaded_file(https://finalschool710.dolittletech.co.in/./uploads/school_content/admin_logo/1747651610-1026384053682b0c1aad25d!1.jpg): Failed to open stream: HTTP wrapper does not support writeable connections /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-05-19 10:46:50 --> Severity: Warning --> move_uploaded_file(): Unable to move &quot;/tmp/phpTt0n7h&quot; to &quot;https://finalschool710.dolittletech.co.in/./uploads/school_content/admin_logo/1747651610-1026384053682b0c1aad25d!1.jpg&quot; /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-05-19 10:46:51 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 10:46:51 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 10:46:51 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 10:46:51 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 10:46:51 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 10:46:51 --> Could not find the language line "edit_print_logo"
ERROR - 2025-05-19 10:46:51 --> Could not find the language line "edit_print_logo"
ERROR - 2025-05-19 10:46:51 --> Severity: Warning --> Undefined property: stdClass::$certificate_logo /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/logo.php 62
ERROR - 2025-05-19 10:47:05 --> Severity: Warning --> move_uploaded_file(https://finalschool710.dolittletech.co.in/./uploads/school_content/logo/app_logo//1747651625-2067016972682b0c29d02ee!1.jpg): Failed to open stream: HTTP wrapper does not support writeable connections /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-05-19 10:47:05 --> Severity: Warning --> move_uploaded_file(): Unable to move &quot;/tmp/phpUAOEjX&quot; to &quot;https://finalschool710.dolittletech.co.in/./uploads/school_content/logo/app_logo//1747651625-2067016972682b0c29d02ee!1.jpg&quot; /home/sexgaaop/finalschool710.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-05-19 10:47:06 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 10:47:06 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 10:47:06 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 10:47:06 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 10:47:06 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 10:47:06 --> Could not find the language line "edit_print_logo"
ERROR - 2025-05-19 10:47:06 --> Could not find the language line "edit_print_logo"
ERROR - 2025-05-19 10:47:06 --> Severity: Warning --> Undefined property: stdClass::$certificate_logo /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/logo.php 62
ERROR - 2025-05-19 10:47:15 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 10:47:15 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 10:47:15 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 10:47:15 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 10:47:15 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 10:47:15 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 60
ERROR - 2025-05-19 10:47:15 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 91
ERROR - 2025-05-19 10:47:15 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 109
ERROR - 2025-05-19 10:47:15 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 127
ERROR - 2025-05-19 10:47:15 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 149
ERROR - 2025-05-19 10:47:15 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 167
ERROR - 2025-05-19 10:47:15 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 185
ERROR - 2025-05-19 10:47:15 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 205
ERROR - 2025-05-19 10:47:15 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 231
ERROR - 2025-05-19 10:47:15 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 255
ERROR - 2025-05-19 10:47:15 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 10:47:15 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 10:47:15 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 298
ERROR - 2025-05-19 10:47:15 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 324
ERROR - 2025-05-19 10:47:15 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 342
ERROR - 2025-05-19 10:47:15 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 344
ERROR - 2025-05-19 10:47:15 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 384
ERROR - 2025-05-19 10:47:15 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 398
ERROR - 2025-05-19 10:47:15 --> Severity: Warning --> Undefined property: stdClass::$viceprincipalname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 643
ERROR - 2025-05-19 10:47:15 --> Severity: Warning --> Undefined property: stdClass::$clerkname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 672
ERROR - 2025-05-19 10:47:16 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 10:47:16 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 10:47:16 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 10:47:16 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 10:47:16 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 10:47:16 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 60
ERROR - 2025-05-19 10:47:16 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 91
ERROR - 2025-05-19 10:47:16 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 109
ERROR - 2025-05-19 10:47:16 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 127
ERROR - 2025-05-19 10:47:16 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 149
ERROR - 2025-05-19 10:47:16 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 167
ERROR - 2025-05-19 10:47:16 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 185
ERROR - 2025-05-19 10:47:16 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 205
ERROR - 2025-05-19 10:47:16 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 231
ERROR - 2025-05-19 10:47:16 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 255
ERROR - 2025-05-19 10:47:16 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 10:47:16 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 10:47:16 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 298
ERROR - 2025-05-19 10:47:16 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 324
ERROR - 2025-05-19 10:47:16 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 342
ERROR - 2025-05-19 10:47:16 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 344
ERROR - 2025-05-19 10:47:16 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 384
ERROR - 2025-05-19 10:47:16 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 398
ERROR - 2025-05-19 10:47:16 --> Severity: Warning --> Undefined property: stdClass::$viceprincipalname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 643
ERROR - 2025-05-19 10:47:16 --> Severity: Warning --> Undefined property: stdClass::$clerkname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 672
ERROR - 2025-05-19 10:52:42 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 10:52:42 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 10:52:42 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 10:52:42 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 10:52:42 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 10:52:42 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 60
ERROR - 2025-05-19 10:52:42 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 91
ERROR - 2025-05-19 10:52:42 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 109
ERROR - 2025-05-19 10:52:42 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 127
ERROR - 2025-05-19 10:52:42 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 149
ERROR - 2025-05-19 10:52:42 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 167
ERROR - 2025-05-19 10:52:42 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 185
ERROR - 2025-05-19 10:52:42 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 205
ERROR - 2025-05-19 10:52:42 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 231
ERROR - 2025-05-19 10:52:42 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 255
ERROR - 2025-05-19 10:52:42 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 10:52:42 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 10:52:42 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 298
ERROR - 2025-05-19 10:52:42 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 324
ERROR - 2025-05-19 10:52:42 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 342
ERROR - 2025-05-19 10:52:42 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 344
ERROR - 2025-05-19 10:52:42 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 384
ERROR - 2025-05-19 10:52:42 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 398
ERROR - 2025-05-19 10:52:42 --> Severity: Warning --> Undefined property: stdClass::$viceprincipalname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 643
ERROR - 2025-05-19 10:52:42 --> Severity: Warning --> Undefined property: stdClass::$clerkname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 672
ERROR - 2025-05-19 10:52:43 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 10:52:43 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 10:52:43 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 10:52:43 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 10:52:43 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 10:52:43 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 60
ERROR - 2025-05-19 10:52:43 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 91
ERROR - 2025-05-19 10:52:43 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 109
ERROR - 2025-05-19 10:52:43 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 127
ERROR - 2025-05-19 10:52:43 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 149
ERROR - 2025-05-19 10:52:43 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 167
ERROR - 2025-05-19 10:52:43 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 185
ERROR - 2025-05-19 10:52:43 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 205
ERROR - 2025-05-19 10:52:43 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 231
ERROR - 2025-05-19 10:52:43 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 255
ERROR - 2025-05-19 10:52:43 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 10:52:43 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 10:52:43 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 298
ERROR - 2025-05-19 10:52:43 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 324
ERROR - 2025-05-19 10:52:43 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 342
ERROR - 2025-05-19 10:52:43 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 344
ERROR - 2025-05-19 10:52:43 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 384
ERROR - 2025-05-19 10:52:43 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 398
ERROR - 2025-05-19 10:52:43 --> Severity: Warning --> Undefined property: stdClass::$viceprincipalname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 643
ERROR - 2025-05-19 10:52:43 --> Severity: Warning --> Undefined property: stdClass::$clerkname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 672
ERROR - 2025-05-19 10:53:53 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 10:53:53 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 10:53:53 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 10:53:53 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 10:53:53 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 10:53:53 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 60
ERROR - 2025-05-19 10:53:53 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 91
ERROR - 2025-05-19 10:53:53 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 109
ERROR - 2025-05-19 10:53:53 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 127
ERROR - 2025-05-19 10:53:53 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 149
ERROR - 2025-05-19 10:53:53 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 167
ERROR - 2025-05-19 10:53:53 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 185
ERROR - 2025-05-19 10:53:53 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 205
ERROR - 2025-05-19 10:53:53 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 231
ERROR - 2025-05-19 10:53:53 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 255
ERROR - 2025-05-19 10:53:53 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 10:53:53 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 10:53:53 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 298
ERROR - 2025-05-19 10:53:53 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 324
ERROR - 2025-05-19 10:53:53 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 342
ERROR - 2025-05-19 10:53:53 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 344
ERROR - 2025-05-19 10:53:53 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 384
ERROR - 2025-05-19 10:53:53 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 398
ERROR - 2025-05-19 10:53:53 --> Severity: Warning --> Undefined property: stdClass::$viceprincipalname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 643
ERROR - 2025-05-19 10:53:53 --> Severity: Warning --> Undefined property: stdClass::$clerkname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 672
ERROR - 2025-05-19 10:53:54 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 10:53:54 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 10:53:54 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 10:53:54 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 10:53:54 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 10:53:54 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 60
ERROR - 2025-05-19 10:53:54 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 91
ERROR - 2025-05-19 10:53:54 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 109
ERROR - 2025-05-19 10:53:54 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 127
ERROR - 2025-05-19 10:53:54 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 149
ERROR - 2025-05-19 10:53:54 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 167
ERROR - 2025-05-19 10:53:54 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 185
ERROR - 2025-05-19 10:53:54 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 205
ERROR - 2025-05-19 10:53:54 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 231
ERROR - 2025-05-19 10:53:54 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 255
ERROR - 2025-05-19 10:53:54 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 10:53:54 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 10:53:54 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 298
ERROR - 2025-05-19 10:53:54 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 324
ERROR - 2025-05-19 10:53:54 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 342
ERROR - 2025-05-19 10:53:54 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 344
ERROR - 2025-05-19 10:53:54 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 384
ERROR - 2025-05-19 10:53:54 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 398
ERROR - 2025-05-19 10:53:54 --> Severity: Warning --> Undefined property: stdClass::$viceprincipalname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 643
ERROR - 2025-05-19 10:53:54 --> Severity: Warning --> Undefined property: stdClass::$clerkname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 672
ERROR - 2025-05-19 10:54:15 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 10:54:15 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 10:54:15 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 10:54:15 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 10:54:15 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 10:54:15 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 60
ERROR - 2025-05-19 10:54:15 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 91
ERROR - 2025-05-19 10:54:15 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 109
ERROR - 2025-05-19 10:54:15 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 127
ERROR - 2025-05-19 10:54:15 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 149
ERROR - 2025-05-19 10:54:15 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 167
ERROR - 2025-05-19 10:54:15 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 185
ERROR - 2025-05-19 10:54:15 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 205
ERROR - 2025-05-19 10:54:15 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 231
ERROR - 2025-05-19 10:54:15 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 255
ERROR - 2025-05-19 10:54:15 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 10:54:15 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 10:54:15 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 298
ERROR - 2025-05-19 10:54:15 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 324
ERROR - 2025-05-19 10:54:15 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 342
ERROR - 2025-05-19 10:54:15 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 344
ERROR - 2025-05-19 10:54:15 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 384
ERROR - 2025-05-19 10:54:15 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 398
ERROR - 2025-05-19 10:54:15 --> Severity: Warning --> Undefined property: stdClass::$viceprincipalname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 643
ERROR - 2025-05-19 10:54:15 --> Severity: Warning --> Undefined property: stdClass::$clerkname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 672
ERROR - 2025-05-19 10:54:16 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 10:54:16 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 10:54:17 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 10:54:17 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 10:54:17 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 10:54:17 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 60
ERROR - 2025-05-19 10:54:17 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 91
ERROR - 2025-05-19 10:54:17 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 109
ERROR - 2025-05-19 10:54:17 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 127
ERROR - 2025-05-19 10:54:17 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 149
ERROR - 2025-05-19 10:54:17 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 167
ERROR - 2025-05-19 10:54:17 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 185
ERROR - 2025-05-19 10:54:17 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 205
ERROR - 2025-05-19 10:54:17 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 231
ERROR - 2025-05-19 10:54:17 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 255
ERROR - 2025-05-19 10:54:17 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 10:54:17 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 10:54:17 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 298
ERROR - 2025-05-19 10:54:17 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 324
ERROR - 2025-05-19 10:54:17 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 342
ERROR - 2025-05-19 10:54:17 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 344
ERROR - 2025-05-19 10:54:17 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 384
ERROR - 2025-05-19 10:54:17 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 398
ERROR - 2025-05-19 10:54:17 --> Severity: Warning --> Undefined property: stdClass::$viceprincipalname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 643
ERROR - 2025-05-19 10:54:17 --> Severity: Warning --> Undefined property: stdClass::$clerkname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 672
ERROR - 2025-05-19 10:57:41 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 10:57:41 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 10:57:41 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 10:57:41 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 10:57:41 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 10:57:41 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 60
ERROR - 2025-05-19 10:57:41 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 91
ERROR - 2025-05-19 10:57:41 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 109
ERROR - 2025-05-19 10:57:41 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 127
ERROR - 2025-05-19 10:57:41 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 149
ERROR - 2025-05-19 10:57:41 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 167
ERROR - 2025-05-19 10:57:41 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 185
ERROR - 2025-05-19 10:57:41 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 205
ERROR - 2025-05-19 10:57:41 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 231
ERROR - 2025-05-19 10:57:41 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 255
ERROR - 2025-05-19 10:57:41 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 10:57:41 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 10:57:41 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 298
ERROR - 2025-05-19 10:57:41 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 324
ERROR - 2025-05-19 10:57:41 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 342
ERROR - 2025-05-19 10:57:41 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 344
ERROR - 2025-05-19 10:57:41 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 384
ERROR - 2025-05-19 10:57:41 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 398
ERROR - 2025-05-19 10:57:41 --> Severity: Warning --> Undefined property: stdClass::$viceprincipalname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 643
ERROR - 2025-05-19 10:57:41 --> Severity: Warning --> Undefined property: stdClass::$clerkname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 672
ERROR - 2025-05-19 10:57:42 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 10:57:42 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 10:57:42 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 10:57:42 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 10:57:42 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 10:57:42 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 60
ERROR - 2025-05-19 10:57:42 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 91
ERROR - 2025-05-19 10:57:42 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 109
ERROR - 2025-05-19 10:57:42 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 127
ERROR - 2025-05-19 10:57:42 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 149
ERROR - 2025-05-19 10:57:42 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 167
ERROR - 2025-05-19 10:57:42 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 185
ERROR - 2025-05-19 10:57:42 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 205
ERROR - 2025-05-19 10:57:42 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 231
ERROR - 2025-05-19 10:57:42 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 255
ERROR - 2025-05-19 10:57:42 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 10:57:42 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 10:57:42 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 298
ERROR - 2025-05-19 10:57:42 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 324
ERROR - 2025-05-19 10:57:42 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 342
ERROR - 2025-05-19 10:57:42 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 344
ERROR - 2025-05-19 10:57:42 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 384
ERROR - 2025-05-19 10:57:42 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 398
ERROR - 2025-05-19 10:57:42 --> Severity: Warning --> Undefined property: stdClass::$viceprincipalname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 643
ERROR - 2025-05-19 10:57:42 --> Severity: Warning --> Undefined property: stdClass::$clerkname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 672
ERROR - 2025-05-19 10:59:24 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 10:59:24 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 10:59:25 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 10:59:25 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 10:59:25 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 10:59:25 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 60
ERROR - 2025-05-19 10:59:25 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 91
ERROR - 2025-05-19 10:59:25 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 109
ERROR - 2025-05-19 10:59:25 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 127
ERROR - 2025-05-19 10:59:25 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 149
ERROR - 2025-05-19 10:59:25 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 167
ERROR - 2025-05-19 10:59:25 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 185
ERROR - 2025-05-19 10:59:25 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 205
ERROR - 2025-05-19 10:59:25 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 231
ERROR - 2025-05-19 10:59:25 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 255
ERROR - 2025-05-19 10:59:25 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 10:59:25 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 10:59:25 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 298
ERROR - 2025-05-19 10:59:25 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 324
ERROR - 2025-05-19 10:59:25 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 342
ERROR - 2025-05-19 10:59:25 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 344
ERROR - 2025-05-19 10:59:25 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 384
ERROR - 2025-05-19 10:59:25 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 398
ERROR - 2025-05-19 10:59:25 --> Severity: error --> Exception: Call to undefined function asset() /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 620
ERROR - 2025-05-19 10:59:47 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 10:59:47 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 10:59:47 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 10:59:47 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 10:59:47 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 10:59:47 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 60
ERROR - 2025-05-19 10:59:47 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 91
ERROR - 2025-05-19 10:59:47 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 109
ERROR - 2025-05-19 10:59:47 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 127
ERROR - 2025-05-19 10:59:47 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 149
ERROR - 2025-05-19 10:59:47 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 167
ERROR - 2025-05-19 10:59:47 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 185
ERROR - 2025-05-19 10:59:47 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 205
ERROR - 2025-05-19 10:59:47 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 231
ERROR - 2025-05-19 10:59:47 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 255
ERROR - 2025-05-19 10:59:47 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 10:59:47 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 10:59:47 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 298
ERROR - 2025-05-19 10:59:47 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 324
ERROR - 2025-05-19 10:59:47 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 342
ERROR - 2025-05-19 10:59:47 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 344
ERROR - 2025-05-19 10:59:47 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 384
ERROR - 2025-05-19 10:59:47 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 398
ERROR - 2025-05-19 10:59:47 --> Severity: Warning --> Undefined property: stdClass::$viceprincipalname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 643
ERROR - 2025-05-19 10:59:47 --> Severity: Warning --> Undefined property: stdClass::$clerkname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 672
ERROR - 2025-05-19 10:59:49 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 10:59:49 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 10:59:49 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 10:59:49 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 10:59:49 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 10:59:49 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 60
ERROR - 2025-05-19 10:59:49 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 91
ERROR - 2025-05-19 10:59:49 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 109
ERROR - 2025-05-19 10:59:49 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 127
ERROR - 2025-05-19 10:59:49 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 149
ERROR - 2025-05-19 10:59:49 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 167
ERROR - 2025-05-19 10:59:49 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 185
ERROR - 2025-05-19 10:59:49 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 205
ERROR - 2025-05-19 10:59:49 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 231
ERROR - 2025-05-19 10:59:49 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 255
ERROR - 2025-05-19 10:59:49 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 10:59:49 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 10:59:49 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 298
ERROR - 2025-05-19 10:59:49 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 324
ERROR - 2025-05-19 10:59:49 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 342
ERROR - 2025-05-19 10:59:49 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 344
ERROR - 2025-05-19 10:59:49 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 384
ERROR - 2025-05-19 10:59:49 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 398
ERROR - 2025-05-19 10:59:49 --> Severity: Warning --> Undefined property: stdClass::$viceprincipalname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 643
ERROR - 2025-05-19 10:59:49 --> Severity: Warning --> Undefined property: stdClass::$clerkname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 672
ERROR - 2025-05-19 11:00:25 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 11:00:25 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 11:00:25 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:00:25 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 11:00:25 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:00:25 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 60
ERROR - 2025-05-19 11:00:25 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 91
ERROR - 2025-05-19 11:00:25 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 109
ERROR - 2025-05-19 11:00:25 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 127
ERROR - 2025-05-19 11:00:25 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 149
ERROR - 2025-05-19 11:00:25 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 167
ERROR - 2025-05-19 11:00:25 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 185
ERROR - 2025-05-19 11:00:25 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 205
ERROR - 2025-05-19 11:00:25 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 231
ERROR - 2025-05-19 11:00:25 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 255
ERROR - 2025-05-19 11:00:25 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 11:00:25 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 11:00:25 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 298
ERROR - 2025-05-19 11:00:25 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 324
ERROR - 2025-05-19 11:00:25 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 342
ERROR - 2025-05-19 11:00:25 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 344
ERROR - 2025-05-19 11:00:25 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 384
ERROR - 2025-05-19 11:00:25 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 398
ERROR - 2025-05-19 11:00:25 --> Severity: error --> Exception: Call to undefined function asset() /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 620
ERROR - 2025-05-19 11:01:45 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 11:01:45 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 11:01:45 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:01:45 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 11:01:45 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:01:45 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 60
ERROR - 2025-05-19 11:01:45 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 91
ERROR - 2025-05-19 11:01:45 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 109
ERROR - 2025-05-19 11:01:45 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 127
ERROR - 2025-05-19 11:01:45 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 149
ERROR - 2025-05-19 11:01:45 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 167
ERROR - 2025-05-19 11:01:45 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 185
ERROR - 2025-05-19 11:01:45 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 205
ERROR - 2025-05-19 11:01:45 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 231
ERROR - 2025-05-19 11:01:45 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 255
ERROR - 2025-05-19 11:01:45 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 11:01:45 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 11:01:45 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 298
ERROR - 2025-05-19 11:01:45 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 324
ERROR - 2025-05-19 11:01:45 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 342
ERROR - 2025-05-19 11:01:45 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 344
ERROR - 2025-05-19 11:01:45 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 384
ERROR - 2025-05-19 11:01:45 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 398
ERROR - 2025-05-19 11:01:45 --> Severity: Warning --> Undefined property: stdClass::$viceprincipalname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 643
ERROR - 2025-05-19 11:01:45 --> Severity: Warning --> Undefined property: stdClass::$clerkname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 672
ERROR - 2025-05-19 11:02:41 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 11:02:41 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 11:02:41 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:02:41 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 11:02:41 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:02:41 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 60
ERROR - 2025-05-19 11:02:41 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 91
ERROR - 2025-05-19 11:02:41 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 109
ERROR - 2025-05-19 11:02:41 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 127
ERROR - 2025-05-19 11:02:41 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 149
ERROR - 2025-05-19 11:02:41 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 167
ERROR - 2025-05-19 11:02:41 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 185
ERROR - 2025-05-19 11:02:41 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 205
ERROR - 2025-05-19 11:02:41 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 231
ERROR - 2025-05-19 11:02:41 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 255
ERROR - 2025-05-19 11:02:41 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 11:02:41 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 11:02:41 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 298
ERROR - 2025-05-19 11:02:41 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 324
ERROR - 2025-05-19 11:02:41 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 342
ERROR - 2025-05-19 11:02:41 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 344
ERROR - 2025-05-19 11:02:41 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 384
ERROR - 2025-05-19 11:02:41 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 398
ERROR - 2025-05-19 11:02:41 --> Severity: Warning --> Undefined property: stdClass::$viceprincipalname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 643
ERROR - 2025-05-19 11:02:41 --> Severity: Warning --> Undefined property: stdClass::$clerkname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 672
ERROR - 2025-05-19 11:05:27 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 11:05:27 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 11:05:27 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:05:27 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 11:05:27 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:05:27 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 60
ERROR - 2025-05-19 11:05:27 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 91
ERROR - 2025-05-19 11:05:27 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 109
ERROR - 2025-05-19 11:05:27 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 127
ERROR - 2025-05-19 11:05:27 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 149
ERROR - 2025-05-19 11:05:27 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 167
ERROR - 2025-05-19 11:05:27 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 185
ERROR - 2025-05-19 11:05:27 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 205
ERROR - 2025-05-19 11:05:27 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 231
ERROR - 2025-05-19 11:05:27 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 255
ERROR - 2025-05-19 11:05:27 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 11:05:27 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 11:05:27 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 298
ERROR - 2025-05-19 11:05:27 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 324
ERROR - 2025-05-19 11:05:27 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 342
ERROR - 2025-05-19 11:05:27 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 344
ERROR - 2025-05-19 11:05:27 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 384
ERROR - 2025-05-19 11:05:27 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 398
ERROR - 2025-05-19 11:05:27 --> Severity: Warning --> Undefined property: stdClass::$viceprincipalname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 643
ERROR - 2025-05-19 11:05:27 --> Severity: Warning --> Undefined property: stdClass::$clerkname /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 672
ERROR - 2025-05-19 11:06:50 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 11:06:50 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 11:06:50 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:06:50 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 11:06:50 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:06:50 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 60
ERROR - 2025-05-19 11:06:50 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 91
ERROR - 2025-05-19 11:06:50 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 109
ERROR - 2025-05-19 11:06:50 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 127
ERROR - 2025-05-19 11:06:50 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 149
ERROR - 2025-05-19 11:06:50 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 167
ERROR - 2025-05-19 11:06:50 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 185
ERROR - 2025-05-19 11:06:50 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 205
ERROR - 2025-05-19 11:06:50 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 231
ERROR - 2025-05-19 11:06:50 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 255
ERROR - 2025-05-19 11:06:50 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 11:06:50 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 11:06:50 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 298
ERROR - 2025-05-19 11:06:50 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 324
ERROR - 2025-05-19 11:06:50 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 342
ERROR - 2025-05-19 11:06:50 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 344
ERROR - 2025-05-19 11:06:50 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 384
ERROR - 2025-05-19 11:06:50 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 398
ERROR - 2025-05-19 11:14:38 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 11:14:38 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 11:14:38 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:14:38 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 11:14:38 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:14:38 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 60
ERROR - 2025-05-19 11:14:38 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 91
ERROR - 2025-05-19 11:14:38 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 109
ERROR - 2025-05-19 11:14:38 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 127
ERROR - 2025-05-19 11:14:38 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 149
ERROR - 2025-05-19 11:14:38 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 167
ERROR - 2025-05-19 11:14:38 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 185
ERROR - 2025-05-19 11:14:38 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 205
ERROR - 2025-05-19 11:14:38 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 231
ERROR - 2025-05-19 11:14:38 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 255
ERROR - 2025-05-19 11:14:38 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 11:14:38 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 11:14:38 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 298
ERROR - 2025-05-19 11:14:38 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 324
ERROR - 2025-05-19 11:14:38 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 342
ERROR - 2025-05-19 11:14:38 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 344
ERROR - 2025-05-19 11:14:38 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 384
ERROR - 2025-05-19 11:14:38 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 398
ERROR - 2025-05-19 11:14:39 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 11:14:39 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 11:14:39 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:14:39 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 11:14:39 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:14:40 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 11:14:41 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 11:14:41 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:14:41 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 11:14:41 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:14:41 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 60
ERROR - 2025-05-19 11:14:41 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 91
ERROR - 2025-05-19 11:14:41 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 109
ERROR - 2025-05-19 11:14:41 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 127
ERROR - 2025-05-19 11:14:41 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 149
ERROR - 2025-05-19 11:14:41 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 167
ERROR - 2025-05-19 11:14:41 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 185
ERROR - 2025-05-19 11:14:41 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 205
ERROR - 2025-05-19 11:14:41 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 231
ERROR - 2025-05-19 11:14:41 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 255
ERROR - 2025-05-19 11:14:41 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 11:14:41 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 11:14:41 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 298
ERROR - 2025-05-19 11:14:41 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 324
ERROR - 2025-05-19 11:14:41 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 342
ERROR - 2025-05-19 11:14:41 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 344
ERROR - 2025-05-19 11:14:41 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 384
ERROR - 2025-05-19 11:14:41 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 398
ERROR - 2025-05-19 11:15:33 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 11:15:33 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 11:15:33 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:15:33 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 11:15:33 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:15:33 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 60
ERROR - 2025-05-19 11:15:33 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 91
ERROR - 2025-05-19 11:15:33 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 109
ERROR - 2025-05-19 11:15:33 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 127
ERROR - 2025-05-19 11:15:33 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 149
ERROR - 2025-05-19 11:15:33 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 167
ERROR - 2025-05-19 11:15:33 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 185
ERROR - 2025-05-19 11:15:33 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 205
ERROR - 2025-05-19 11:15:33 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 231
ERROR - 2025-05-19 11:15:33 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 255
ERROR - 2025-05-19 11:15:33 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 11:15:33 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 11:15:33 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 298
ERROR - 2025-05-19 11:15:33 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 324
ERROR - 2025-05-19 11:15:33 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 342
ERROR - 2025-05-19 11:15:33 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 344
ERROR - 2025-05-19 11:15:33 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 384
ERROR - 2025-05-19 11:15:33 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 398
ERROR - 2025-05-19 11:15:34 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 11:15:34 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 11:15:34 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:15:34 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 11:15:34 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:15:34 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 60
ERROR - 2025-05-19 11:15:34 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 91
ERROR - 2025-05-19 11:15:34 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 109
ERROR - 2025-05-19 11:15:34 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 127
ERROR - 2025-05-19 11:15:34 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 149
ERROR - 2025-05-19 11:15:34 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 167
ERROR - 2025-05-19 11:15:34 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 185
ERROR - 2025-05-19 11:15:34 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 205
ERROR - 2025-05-19 11:15:34 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 231
ERROR - 2025-05-19 11:15:34 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 255
ERROR - 2025-05-19 11:15:34 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 11:15:34 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 11:15:34 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 298
ERROR - 2025-05-19 11:15:34 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 324
ERROR - 2025-05-19 11:15:34 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 342
ERROR - 2025-05-19 11:15:34 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 344
ERROR - 2025-05-19 11:15:34 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 384
ERROR - 2025-05-19 11:15:34 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 398
ERROR - 2025-05-19 11:15:45 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 11:15:45 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 11:15:45 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:15:45 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 11:15:45 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:15:45 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 60
ERROR - 2025-05-19 11:15:45 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 91
ERROR - 2025-05-19 11:15:45 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 109
ERROR - 2025-05-19 11:15:45 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 127
ERROR - 2025-05-19 11:15:45 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 149
ERROR - 2025-05-19 11:15:45 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 167
ERROR - 2025-05-19 11:15:45 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 185
ERROR - 2025-05-19 11:15:45 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 205
ERROR - 2025-05-19 11:15:45 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 231
ERROR - 2025-05-19 11:15:45 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 255
ERROR - 2025-05-19 11:15:45 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 11:15:45 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 11:15:45 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 298
ERROR - 2025-05-19 11:15:45 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 324
ERROR - 2025-05-19 11:15:45 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 342
ERROR - 2025-05-19 11:15:45 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 344
ERROR - 2025-05-19 11:15:45 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 384
ERROR - 2025-05-19 11:15:45 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 398
ERROR - 2025-05-19 11:15:46 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 11:15:46 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 11:15:46 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:15:46 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 11:15:46 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:15:46 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 60
ERROR - 2025-05-19 11:15:46 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 91
ERROR - 2025-05-19 11:15:46 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 109
ERROR - 2025-05-19 11:15:46 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 127
ERROR - 2025-05-19 11:15:46 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 149
ERROR - 2025-05-19 11:15:46 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 167
ERROR - 2025-05-19 11:15:46 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 185
ERROR - 2025-05-19 11:15:46 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 205
ERROR - 2025-05-19 11:15:46 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 231
ERROR - 2025-05-19 11:15:46 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 255
ERROR - 2025-05-19 11:15:46 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 11:15:46 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 11:15:46 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 298
ERROR - 2025-05-19 11:15:46 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 324
ERROR - 2025-05-19 11:15:46 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 342
ERROR - 2025-05-19 11:15:46 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 344
ERROR - 2025-05-19 11:15:46 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 384
ERROR - 2025-05-19 11:15:46 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 398
ERROR - 2025-05-19 11:16:58 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 11:16:58 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 11:16:58 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:16:58 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 11:16:59 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:16:59 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 60
ERROR - 2025-05-19 11:16:59 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 91
ERROR - 2025-05-19 11:16:59 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 109
ERROR - 2025-05-19 11:16:59 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 127
ERROR - 2025-05-19 11:16:59 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 149
ERROR - 2025-05-19 11:16:59 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 167
ERROR - 2025-05-19 11:16:59 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 185
ERROR - 2025-05-19 11:16:59 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 205
ERROR - 2025-05-19 11:16:59 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 231
ERROR - 2025-05-19 11:16:59 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 255
ERROR - 2025-05-19 11:16:59 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 11:16:59 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 11:16:59 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 298
ERROR - 2025-05-19 11:16:59 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 324
ERROR - 2025-05-19 11:16:59 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 342
ERROR - 2025-05-19 11:16:59 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 344
ERROR - 2025-05-19 11:16:59 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 384
ERROR - 2025-05-19 11:16:59 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 398
ERROR - 2025-05-19 11:16:59 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 11:16:59 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 11:16:59 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:16:59 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 11:17:00 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:17:00 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 60
ERROR - 2025-05-19 11:17:00 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 91
ERROR - 2025-05-19 11:17:00 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 109
ERROR - 2025-05-19 11:17:00 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 127
ERROR - 2025-05-19 11:17:00 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 149
ERROR - 2025-05-19 11:17:00 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 167
ERROR - 2025-05-19 11:17:00 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 185
ERROR - 2025-05-19 11:17:00 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 205
ERROR - 2025-05-19 11:17:00 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 231
ERROR - 2025-05-19 11:17:00 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 255
ERROR - 2025-05-19 11:17:00 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 11:17:00 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 11:17:00 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 298
ERROR - 2025-05-19 11:17:00 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 324
ERROR - 2025-05-19 11:17:00 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 342
ERROR - 2025-05-19 11:17:00 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 344
ERROR - 2025-05-19 11:17:00 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 384
ERROR - 2025-05-19 11:17:00 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 398
ERROR - 2025-05-19 11:17:55 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 11:17:55 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 11:17:55 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:17:55 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 11:17:55 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:17:55 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 60
ERROR - 2025-05-19 11:17:55 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 91
ERROR - 2025-05-19 11:17:55 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 109
ERROR - 2025-05-19 11:17:55 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 127
ERROR - 2025-05-19 11:17:55 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 149
ERROR - 2025-05-19 11:17:55 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 167
ERROR - 2025-05-19 11:17:55 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 185
ERROR - 2025-05-19 11:17:55 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 205
ERROR - 2025-05-19 11:17:55 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 231
ERROR - 2025-05-19 11:17:55 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 255
ERROR - 2025-05-19 11:17:55 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 11:17:55 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 11:17:55 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 298
ERROR - 2025-05-19 11:17:55 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 324
ERROR - 2025-05-19 11:17:55 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 342
ERROR - 2025-05-19 11:17:55 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 344
ERROR - 2025-05-19 11:17:55 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 384
ERROR - 2025-05-19 11:17:55 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 398
ERROR - 2025-05-19 11:17:57 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 11:17:57 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 11:17:57 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:17:57 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 11:17:57 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:17:57 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 60
ERROR - 2025-05-19 11:17:57 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 91
ERROR - 2025-05-19 11:17:57 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 109
ERROR - 2025-05-19 11:17:57 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 127
ERROR - 2025-05-19 11:17:57 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 149
ERROR - 2025-05-19 11:17:57 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 167
ERROR - 2025-05-19 11:17:57 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 185
ERROR - 2025-05-19 11:17:57 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 205
ERROR - 2025-05-19 11:17:57 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 231
ERROR - 2025-05-19 11:17:57 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 255
ERROR - 2025-05-19 11:17:57 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 11:17:57 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 11:17:57 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 298
ERROR - 2025-05-19 11:17:57 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 324
ERROR - 2025-05-19 11:17:57 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 342
ERROR - 2025-05-19 11:17:57 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 344
ERROR - 2025-05-19 11:17:57 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 384
ERROR - 2025-05-19 11:17:57 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 398
ERROR - 2025-05-19 11:18:24 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 11:18:24 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 11:18:24 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:18:24 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 11:18:24 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:18:24 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 60
ERROR - 2025-05-19 11:18:24 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 91
ERROR - 2025-05-19 11:18:24 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 109
ERROR - 2025-05-19 11:18:24 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 127
ERROR - 2025-05-19 11:18:24 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 149
ERROR - 2025-05-19 11:18:24 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 167
ERROR - 2025-05-19 11:18:24 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 185
ERROR - 2025-05-19 11:18:24 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 205
ERROR - 2025-05-19 11:18:24 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 231
ERROR - 2025-05-19 11:18:24 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 255
ERROR - 2025-05-19 11:18:24 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 11:18:24 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 11:18:24 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 298
ERROR - 2025-05-19 11:18:24 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 324
ERROR - 2025-05-19 11:18:24 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 342
ERROR - 2025-05-19 11:18:24 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 344
ERROR - 2025-05-19 11:18:24 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 384
ERROR - 2025-05-19 11:18:24 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 398
ERROR - 2025-05-19 11:18:25 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 11:18:25 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 11:18:25 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:18:25 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 11:18:25 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:18:25 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 60
ERROR - 2025-05-19 11:18:25 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 91
ERROR - 2025-05-19 11:18:25 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 109
ERROR - 2025-05-19 11:18:25 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 127
ERROR - 2025-05-19 11:18:25 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 149
ERROR - 2025-05-19 11:18:25 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 167
ERROR - 2025-05-19 11:18:25 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 185
ERROR - 2025-05-19 11:18:25 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 205
ERROR - 2025-05-19 11:18:25 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 231
ERROR - 2025-05-19 11:18:25 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 255
ERROR - 2025-05-19 11:18:25 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 11:18:25 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 11:18:25 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 298
ERROR - 2025-05-19 11:18:25 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 324
ERROR - 2025-05-19 11:18:25 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 342
ERROR - 2025-05-19 11:18:25 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 344
ERROR - 2025-05-19 11:18:25 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 384
ERROR - 2025-05-19 11:18:25 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 398
ERROR - 2025-05-19 11:19:02 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 11:19:02 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 11:19:02 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:19:02 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 11:19:02 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:19:02 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 60
ERROR - 2025-05-19 11:19:02 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 91
ERROR - 2025-05-19 11:19:02 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 109
ERROR - 2025-05-19 11:19:02 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 127
ERROR - 2025-05-19 11:19:02 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 149
ERROR - 2025-05-19 11:19:02 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 167
ERROR - 2025-05-19 11:19:02 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 185
ERROR - 2025-05-19 11:19:02 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 205
ERROR - 2025-05-19 11:19:02 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 231
ERROR - 2025-05-19 11:19:02 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 255
ERROR - 2025-05-19 11:19:02 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 11:19:02 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 11:19:02 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 298
ERROR - 2025-05-19 11:19:02 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 324
ERROR - 2025-05-19 11:19:02 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 342
ERROR - 2025-05-19 11:19:02 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 344
ERROR - 2025-05-19 11:19:02 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 384
ERROR - 2025-05-19 11:19:02 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 398
ERROR - 2025-05-19 11:19:03 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 11:19:03 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 11:19:03 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:19:03 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 11:19:03 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:19:03 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 60
ERROR - 2025-05-19 11:19:03 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 91
ERROR - 2025-05-19 11:19:03 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 109
ERROR - 2025-05-19 11:19:03 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 127
ERROR - 2025-05-19 11:19:03 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 149
ERROR - 2025-05-19 11:19:03 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 167
ERROR - 2025-05-19 11:19:03 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 185
ERROR - 2025-05-19 11:19:03 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 205
ERROR - 2025-05-19 11:19:03 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 231
ERROR - 2025-05-19 11:19:03 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 255
ERROR - 2025-05-19 11:19:03 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 11:19:03 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 11:19:03 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 298
ERROR - 2025-05-19 11:19:03 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 324
ERROR - 2025-05-19 11:19:03 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 342
ERROR - 2025-05-19 11:19:03 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 344
ERROR - 2025-05-19 11:19:03 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 384
ERROR - 2025-05-19 11:19:03 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 398
ERROR - 2025-05-19 11:19:45 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 11:19:45 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 11:19:45 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:19:45 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 11:19:46 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:19:46 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 60
ERROR - 2025-05-19 11:19:46 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 91
ERROR - 2025-05-19 11:19:46 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 109
ERROR - 2025-05-19 11:19:46 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 127
ERROR - 2025-05-19 11:19:46 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 149
ERROR - 2025-05-19 11:19:46 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 167
ERROR - 2025-05-19 11:19:46 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 185
ERROR - 2025-05-19 11:19:46 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 205
ERROR - 2025-05-19 11:19:46 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 231
ERROR - 2025-05-19 11:19:46 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 255
ERROR - 2025-05-19 11:19:46 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 11:19:46 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 11:19:46 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 298
ERROR - 2025-05-19 11:19:46 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 324
ERROR - 2025-05-19 11:19:46 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 342
ERROR - 2025-05-19 11:19:46 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 344
ERROR - 2025-05-19 11:19:46 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 384
ERROR - 2025-05-19 11:19:46 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 398
ERROR - 2025-05-19 11:19:47 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 11:19:47 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 11:19:47 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:19:47 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 11:19:47 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:19:47 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 60
ERROR - 2025-05-19 11:19:47 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 91
ERROR - 2025-05-19 11:19:47 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 109
ERROR - 2025-05-19 11:19:47 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 127
ERROR - 2025-05-19 11:19:47 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 149
ERROR - 2025-05-19 11:19:47 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 167
ERROR - 2025-05-19 11:19:47 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 185
ERROR - 2025-05-19 11:19:47 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 205
ERROR - 2025-05-19 11:19:47 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 231
ERROR - 2025-05-19 11:19:47 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 255
ERROR - 2025-05-19 11:19:47 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 11:19:47 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 11:19:47 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 298
ERROR - 2025-05-19 11:19:47 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 324
ERROR - 2025-05-19 11:19:47 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 342
ERROR - 2025-05-19 11:19:47 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 344
ERROR - 2025-05-19 11:19:47 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 384
ERROR - 2025-05-19 11:19:47 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 398
ERROR - 2025-05-19 11:19:55 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 11:19:55 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 11:19:55 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:19:55 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 11:19:55 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:19:55 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 60
ERROR - 2025-05-19 11:19:55 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 91
ERROR - 2025-05-19 11:19:55 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 109
ERROR - 2025-05-19 11:19:55 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 127
ERROR - 2025-05-19 11:19:55 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 149
ERROR - 2025-05-19 11:19:55 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 167
ERROR - 2025-05-19 11:19:55 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 185
ERROR - 2025-05-19 11:19:55 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 205
ERROR - 2025-05-19 11:19:55 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 231
ERROR - 2025-05-19 11:19:55 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 255
ERROR - 2025-05-19 11:19:55 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 11:19:55 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 11:19:55 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 298
ERROR - 2025-05-19 11:19:55 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 324
ERROR - 2025-05-19 11:19:55 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 342
ERROR - 2025-05-19 11:19:55 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 344
ERROR - 2025-05-19 11:19:55 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 384
ERROR - 2025-05-19 11:19:55 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 398
ERROR - 2025-05-19 11:20:30 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 11:20:30 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 11:20:30 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:20:30 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 11:20:30 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:20:30 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 60
ERROR - 2025-05-19 11:20:30 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 91
ERROR - 2025-05-19 11:20:30 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 109
ERROR - 2025-05-19 11:20:30 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 127
ERROR - 2025-05-19 11:20:30 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 149
ERROR - 2025-05-19 11:20:30 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 167
ERROR - 2025-05-19 11:20:30 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 185
ERROR - 2025-05-19 11:20:30 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 205
ERROR - 2025-05-19 11:20:30 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 231
ERROR - 2025-05-19 11:20:30 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 255
ERROR - 2025-05-19 11:20:30 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 11:20:30 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 11:20:30 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 298
ERROR - 2025-05-19 11:20:30 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 324
ERROR - 2025-05-19 11:20:30 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 342
ERROR - 2025-05-19 11:20:30 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 344
ERROR - 2025-05-19 11:20:30 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 384
ERROR - 2025-05-19 11:20:30 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 398
ERROR - 2025-05-19 11:22:00 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 11:22:00 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 11:22:00 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:22:00 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 11:22:00 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:22:00 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 60
ERROR - 2025-05-19 11:22:00 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 91
ERROR - 2025-05-19 11:22:00 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 109
ERROR - 2025-05-19 11:22:00 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 127
ERROR - 2025-05-19 11:22:00 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 149
ERROR - 2025-05-19 11:22:00 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 167
ERROR - 2025-05-19 11:22:00 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 185
ERROR - 2025-05-19 11:22:00 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 205
ERROR - 2025-05-19 11:22:00 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 231
ERROR - 2025-05-19 11:22:00 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 255
ERROR - 2025-05-19 11:22:00 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 11:22:00 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 11:22:00 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 298
ERROR - 2025-05-19 11:22:00 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 324
ERROR - 2025-05-19 11:22:00 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 342
ERROR - 2025-05-19 11:22:00 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 344
ERROR - 2025-05-19 11:22:00 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 384
ERROR - 2025-05-19 11:22:00 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 398
ERROR - 2025-05-19 11:22:07 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 11:22:07 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 11:22:07 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:22:07 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 11:22:07 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:22:07 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 60
ERROR - 2025-05-19 11:22:07 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 91
ERROR - 2025-05-19 11:22:07 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 109
ERROR - 2025-05-19 11:22:07 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 127
ERROR - 2025-05-19 11:22:07 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 149
ERROR - 2025-05-19 11:22:07 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 167
ERROR - 2025-05-19 11:22:07 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 185
ERROR - 2025-05-19 11:22:07 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 205
ERROR - 2025-05-19 11:22:07 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 231
ERROR - 2025-05-19 11:22:07 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 255
ERROR - 2025-05-19 11:22:07 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 11:22:07 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 11:22:07 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 298
ERROR - 2025-05-19 11:22:07 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 324
ERROR - 2025-05-19 11:22:07 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 342
ERROR - 2025-05-19 11:22:07 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 344
ERROR - 2025-05-19 11:22:07 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 384
ERROR - 2025-05-19 11:22:07 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 398
ERROR - 2025-05-19 11:39:32 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 11:39:32 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 11:39:32 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:39:32 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 11:39:33 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:39:33 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 60
ERROR - 2025-05-19 11:39:33 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 91
ERROR - 2025-05-19 11:39:33 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 109
ERROR - 2025-05-19 11:39:33 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 127
ERROR - 2025-05-19 11:39:33 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 149
ERROR - 2025-05-19 11:39:33 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 167
ERROR - 2025-05-19 11:39:33 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 185
ERROR - 2025-05-19 11:39:33 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 205
ERROR - 2025-05-19 11:39:33 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 231
ERROR - 2025-05-19 11:39:33 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 255
ERROR - 2025-05-19 11:39:33 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 11:39:33 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 11:39:33 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 298
ERROR - 2025-05-19 11:39:33 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 324
ERROR - 2025-05-19 11:39:33 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 342
ERROR - 2025-05-19 11:39:33 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 344
ERROR - 2025-05-19 11:39:33 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 384
ERROR - 2025-05-19 11:39:33 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 398
ERROR - 2025-05-19 11:39:48 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 11:39:48 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 11:39:48 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:39:48 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 11:39:48 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:39:48 --> Severity: Warning --> Undefined property: stdClass::$sch_society_name /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 60
ERROR - 2025-05-19 11:39:48 --> Severity: Warning --> Undefined property: stdClass::$sch_name_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 91
ERROR - 2025-05-19 11:39:48 --> Severity: Warning --> Undefined property: stdClass::$sch_name_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 109
ERROR - 2025-05-19 11:39:48 --> Severity: Warning --> Undefined property: stdClass::$sch_name_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 127
ERROR - 2025-05-19 11:39:48 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_primary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 149
ERROR - 2025-05-19 11:39:48 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 167
ERROR - 2025-05-19 11:39:48 --> Severity: Warning --> Undefined property: stdClass::$sch_udise_high_secondary /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 185
ERROR - 2025-05-19 11:39:48 --> Severity: Warning --> Undefined property: stdClass::$est_year /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 205
ERROR - 2025-05-19 11:39:48 --> Severity: Warning --> Undefined property: stdClass::$sch_city /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 231
ERROR - 2025-05-19 11:39:48 --> Severity: Warning --> Undefined property: stdClass::$sch_state /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 255
ERROR - 2025-05-19 11:39:48 --> Severity: Warning --> Undefined variable $states /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 11:39:48 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 257
ERROR - 2025-05-19 11:39:48 --> Severity: Warning --> Undefined property: stdClass::$alt_email_id /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 298
ERROR - 2025-05-19 11:39:48 --> Severity: Warning --> Undefined property: stdClass::$alt_phone_no /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 324
ERROR - 2025-05-19 11:39:48 --> Severity: Warning --> Undefined property: stdClass::$sch_medium /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 342
ERROR - 2025-05-19 11:39:48 --> Severity: Warning --> Undefined property: stdClass::$sch_board /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 344
ERROR - 2025-05-19 11:39:48 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 384
ERROR - 2025-05-19 11:39:48 --> Severity: Warning --> Undefined property: stdClass::$sch_sunday_leave /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/setting/settingList.php 398
ERROR - 2025-05-19 11:40:16 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 11:40:16 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 11:40:16 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:40:16 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 11:40:16 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:40:16 --> Could not find the language line "class1"
ERROR - 2025-05-19 11:40:25 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 11:40:25 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 11:40:25 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:40:25 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 11:40:25 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:40:29 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 11:40:29 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 11:40:29 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:40:29 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 11:40:29 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:45:55 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 11:45:55 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 11:45:55 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:45:55 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 11:45:55 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:46:03 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 11:46:03 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 11:46:03 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:46:03 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 11:46:03 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:48:02 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 11:48:02 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 11:48:02 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:48:02 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 11:48:02 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:48:23 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 11:48:23 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 11:48:23 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 11:48:23 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 11:48:23 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 12:34:22 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 12:34:22 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 12:34:22 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 12:34:22 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 12:34:22 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 12:36:18 --> Severity: error --> Exception: Too few arguments to function Exampattern::edit_classwise_subject_mark(), 0 passed in /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/CodeIgniter.php on line 533 and exactly 1 expected /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Exampattern.php 2625
ERROR - 2025-05-19 12:36:27 --> Severity: error --> Exception: Too few arguments to function Exampattern::edit_classwise_subject_mark(), 0 passed in /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/CodeIgniter.php on line 533 and exactly 1 expected /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Exampattern.php 2625
ERROR - 2025-05-19 12:36:33 --> Severity: error --> Exception: Too few arguments to function Exampattern::edit_classwise_subject_mark(), 0 passed in /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/CodeIgniter.php on line 533 and exactly 1 expected /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Exampattern.php 2625
ERROR - 2025-05-19 12:36:47 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 12:36:47 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 12:36:47 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 12:36:47 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 12:36:47 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 12:36:53 --> Severity: error --> Exception: Too few arguments to function Exampattern::edit_classwise_subject_mark(), 0 passed in /home/sexgaaop/finalschool710.dolittletech.co.in/system/core/CodeIgniter.php on line 533 and exactly 1 expected /home/sexgaaop/finalschool710.dolittletech.co.in/application/controllers/admin/Exampattern.php 2625
ERROR - 2025-05-19 12:37:00 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 12:37:00 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 12:37:00 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 12:37:00 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 12:37:00 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 13:36:27 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 13:36:27 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 13:36:27 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 13:36:27 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 13:36:27 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 13:38:10 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 13:38:10 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 13:38:11 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 13:38:11 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 13:38:11 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 13:59:24 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 13:59:24 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 13:59:24 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 13:59:24 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 13:59:24 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 13:59:30 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 234
ERROR - 2025-05-19 13:59:30 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/header.php 309
ERROR - 2025-05-19 13:59:30 --> Could not find the language line "certificatecountlist"
ERROR - 2025-05-19 13:59:30 --> Severity: Warning --> Undefined array key 1 /home/sexgaaop/finalschool710.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-05-19 13:59:30 --> Could not find the language line "certificatecountlist"
