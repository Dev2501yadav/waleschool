<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2025-04-30 18:53:13 --> Severity: Warning --> Undefined property: stdClass::$is_rtl C:\xmapp8\htdocs\finalSchool\application\controllers\Gauthenticate.php 192
ERROR - 2025-04-30 18:53:13 --> Severity: Warning --> Undefined property: stdClass::$currency C:\xmapp8\htdocs\finalSchool\application\controllers\Gauthenticate.php 213
ERROR - 2025-04-30 18:53:13 --> Severity: Warning --> Undefined property: stdClass::$base_price C:\xmapp8\htdocs\finalSchool\application\controllers\Gauthenticate.php 214
ERROR - 2025-04-30 18:53:13 --> Severity: Warning --> Undefined property: stdClass::$symbol C:\xmapp8\htdocs\finalSchool\application\controllers\Gauthenticate.php 216
ERROR - 2025-04-30 18:53:13 --> Severity: Warning --> Undefined property: stdClass::$symbol C:\xmapp8\htdocs\finalSchool\application\controllers\Gauthenticate.php 216
ERROR - 2025-04-30 18:53:15 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" C:\xmapp8\htdocs\finalSchool\application\views\layout\header.php 234
ERROR - 2025-04-30 18:53:15 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" C:\xmapp8\htdocs\finalSchool\application\views\layout\header.php 309
ERROR - 2025-04-30 18:53:42 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" C:\xmapp8\htdocs\finalSchool\application\views\layout\header.php 234
ERROR - 2025-04-30 18:53:42 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" C:\xmapp8\htdocs\finalSchool\application\views\layout\header.php 309
ERROR - 2025-04-30 18:53:43 --> Could not find the language line "by_date1"
ERROR - 2025-04-30 18:53:43 --> Severity: Warning --> Undefined variable $count C:\xmapp8\htdocs\finalSchool\application\views\admin\stuattendence\attendenceList.php 164
ERROR - 2025-04-30 18:53:43 --> Severity: Warning --> Undefined variable $student_class_section_setting C:\xmapp8\htdocs\finalSchool\application\views\admin\stuattendence\attendenceList.php 560
ERROR - 2025-04-30 18:53:52 --> Severity: Warning --> Array to string conversion C:\xmapp8\htdocs\finalSchool\application\models\Stuattendence_model.php 189
ERROR - 2025-04-30 18:53:52 --> Query error: Unknown column 'Array' in 'where clause' - Invalid query: select student_sessions.in_time,student_sessions.out_time,student_sessions.attendence_id,student_sessions.attendence_dt,students.firstname,students.middlename,students.lastname,student_sessions.date,student_sessions.remark,student_sessions.biometric_attendence,student_sessions.qrcode_attendance,student_sessions.biometric_device_data,student_sessions.user_agent,students.roll_no,students.admission_no,students.id as std_id,students.lastname,student_sessions.attendence_type_id,student_sessions.id as student_session_id, attendence_type.type as `att_type`,attendence_type.key_value as `key`,attendence_type.long_lang_name,attendence_type.long_name_style from students,(SELECT student_attendences.in_time,student_attendences.out_time,
        student_session.id,student_session.student_id , IFNULL(student_attendences.date, 'xxx') as date, IFNULL(student_attendences.created_at, 'xxx') as attendence_dt,
        student_attendences.remark,student_attendences.biometric_attendence,student_attendences.user_agent,student_attendences.biometric_device_data,student_attendences.qrcode_attendance, IFNULL(student_attendences.id, 0) as attendence_id,student_attendences.attendence_type_id FROM `student_session` LEFT JOIN student_attendences ON student_attendences.student_session_id=student_session.id  and student_attendences.date='2025-04-30' where  student_session.session_id='19' and student_session.class_id='1' and student_session.section_id=Array) as student_sessions   LEFT JOIN attendence_type ON attendence_type.id=student_sessions.attendence_type_id where student_sessions.student_id = students.id and students.is_active = 'yes' ORDER BY students.admission_no asc
ERROR - 2025-04-30 18:57:00 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" C:\xmapp8\htdocs\finalSchool\application\views\layout\header.php 234
ERROR - 2025-04-30 18:57:00 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" C:\xmapp8\htdocs\finalSchool\application\views\layout\header.php 309
ERROR - 2025-04-30 18:57:00 --> Could not find the language line "by_date1"
ERROR - 2025-04-30 18:57:00 --> Severity: Warning --> Undefined variable $count C:\xmapp8\htdocs\finalSchool\application\views\admin\stuattendence\attendenceList.php 164
ERROR - 2025-04-30 18:57:00 --> Severity: Warning --> Undefined variable $student_class_section_setting C:\xmapp8\htdocs\finalSchool\application\views\admin\stuattendence\attendenceList.php 560
ERROR - 2025-04-30 18:58:32 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" C:\xmapp8\htdocs\finalSchool\application\views\layout\header.php 234
ERROR - 2025-04-30 18:58:32 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" C:\xmapp8\htdocs\finalSchool\application\views\layout\header.php 309
ERROR - 2025-04-30 18:58:32 --> Could not find the language line "by_date1"
ERROR - 2025-04-30 18:58:32 --> Severity: Warning --> Undefined variable $count C:\xmapp8\htdocs\finalSchool\application\views\admin\stuattendence\attendenceList.php 164
ERROR - 2025-04-30 18:58:32 --> Severity: Warning --> Undefined variable $student_class_section_setting C:\xmapp8\htdocs\finalSchool\application\views\admin\stuattendence\attendenceList.php 560
ERROR - 2025-04-30 18:58:45 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" C:\xmapp8\htdocs\finalSchool\application\views\layout\header.php 234
ERROR - 2025-04-30 18:58:45 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" C:\xmapp8\htdocs\finalSchool\application\views\layout\header.php 309
ERROR - 2025-04-30 18:58:45 --> Could not find the language line "by_date1"
ERROR - 2025-04-30 18:58:45 --> Severity: Warning --> Undefined variable $count C:\xmapp8\htdocs\finalSchool\application\views\admin\stuattendence\attendenceList.php 164
ERROR - 2025-04-30 18:59:22 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" C:\xmapp8\htdocs\finalSchool\application\views\layout\header.php 234
ERROR - 2025-04-30 18:59:22 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" C:\xmapp8\htdocs\finalSchool\application\views\layout\header.php 309
ERROR - 2025-04-30 18:59:22 --> Could not find the language line "by_date1"
ERROR - 2025-04-30 18:59:22 --> Severity: Warning --> Undefined variable $count C:\xmapp8\htdocs\finalSchool\application\views\admin\stuattendence\attendenceList.php 164
ERROR - 2025-04-30 19:01:11 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" C:\xmapp8\htdocs\finalSchool\application\views\layout\header.php 234
ERROR - 2025-04-30 19:01:11 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" C:\xmapp8\htdocs\finalSchool\application\views\layout\header.php 309
ERROR - 2025-04-30 19:01:11 --> Could not find the language line "by_date1"
ERROR - 2025-04-30 19:01:11 --> Severity: Warning --> Undefined variable $count C:\xmapp8\htdocs\finalSchool\application\views\admin\stuattendence\attendenceList.php 164
ERROR - 2025-04-30 19:02:03 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" C:\xmapp8\htdocs\finalSchool\application\views\layout\header.php 234
ERROR - 2025-04-30 19:02:03 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" C:\xmapp8\htdocs\finalSchool\application\views\layout\header.php 309
ERROR - 2025-04-30 19:03:32 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" C:\xmapp8\htdocs\finalSchool\application\views\layout\header.php 234
ERROR - 2025-04-30 19:03:32 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" C:\xmapp8\htdocs\finalSchool\application\views\layout\header.php 309
ERROR - 2025-04-30 19:03:32 --> Could not find the language line "by_date1"
ERROR - 2025-04-30 19:03:32 --> Severity: Warning --> Undefined variable $count C:\xmapp8\htdocs\finalSchool\application\views\admin\stuattendence\attendenceList_grid.php 253
ERROR - 2025-04-30 19:03:41 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" C:\xmapp8\htdocs\finalSchool\application\views\layout\header.php 234
ERROR - 2025-04-30 19:03:41 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" C:\xmapp8\htdocs\finalSchool\application\views\layout\header.php 309
ERROR - 2025-04-30 19:03:41 --> Could not find the language line "by_date1"
ERROR - 2025-04-30 19:03:41 --> Severity: Warning --> Undefined variable $count C:\xmapp8\htdocs\finalSchool\application\views\admin\stuattendence\attendenceList.php 164
ERROR - 2025-04-30 19:03:47 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" C:\xmapp8\htdocs\finalSchool\application\views\layout\header.php 234
ERROR - 2025-04-30 19:03:47 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" C:\xmapp8\htdocs\finalSchool\application\views\layout\header.php 309
ERROR - 2025-04-30 19:03:47 --> Could not find the language line "by_date1"
ERROR - 2025-04-30 19:03:47 --> Severity: Warning --> Undefined variable $count C:\xmapp8\htdocs\finalSchool\application\views\admin\stuattendence\attendenceList_grid.php 253
ERROR - 2025-04-30 19:04:25 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" C:\xmapp8\htdocs\finalSchool\application\views\layout\header.php 234
ERROR - 2025-04-30 19:04:25 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" C:\xmapp8\htdocs\finalSchool\application\views\layout\header.php 309
ERROR - 2025-04-30 19:04:25 --> Could not find the language line "by_date1"
ERROR - 2025-04-30 19:04:25 --> Severity: Warning --> Undefined variable $count C:\xmapp8\htdocs\finalSchool\application\views\admin\stuattendence\attendenceList.php 164
ERROR - 2025-04-30 19:05:20 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" C:\xmapp8\htdocs\finalSchool\application\views\layout\header.php 234
ERROR - 2025-04-30 19:05:20 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" C:\xmapp8\htdocs\finalSchool\application\views\layout\header.php 309
ERROR - 2025-04-30 19:05:20 --> Could not find the language line "by_date1"
ERROR - 2025-04-30 19:05:20 --> Severity: Warning --> Undefined variable $count C:\xmapp8\htdocs\finalSchool\application\views\admin\stuattendence\attendenceList_grid.php 253
ERROR - 2025-04-30 19:05:29 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" C:\xmapp8\htdocs\finalSchool\application\views\layout\header.php 234
ERROR - 2025-04-30 19:05:29 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" C:\xmapp8\htdocs\finalSchool\application\views\layout\header.php 309
ERROR - 2025-04-30 19:05:29 --> Could not find the language line "by_date1"
ERROR - 2025-04-30 19:05:29 --> Severity: Warning --> Undefined variable $count C:\xmapp8\htdocs\finalSchool\application\views\admin\stuattendence\attendenceList_grid.php 253
ERROR - 2025-04-30 19:05:52 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" C:\xmapp8\htdocs\finalSchool\application\views\layout\header.php 234
ERROR - 2025-04-30 19:05:52 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" C:\xmapp8\htdocs\finalSchool\application\views\layout\header.php 309
ERROR - 2025-04-30 19:05:53 --> Could not find the language line "by_date1"
ERROR - 2025-04-30 19:05:53 --> Severity: Warning --> Undefined variable $count C:\xmapp8\htdocs\finalSchool\application\views\admin\stuattendence\attendenceList.php 164
ERROR - 2025-04-30 19:05:53 --> Severity: Warning --> Undefined variable $student_class_section_setting C:\xmapp8\htdocs\finalSchool\application\views\admin\stuattendence\attendenceList.php 560
ERROR - 2025-04-30 19:06:03 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" C:\xmapp8\htdocs\finalSchool\application\views\layout\header.php 234
ERROR - 2025-04-30 19:06:03 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" C:\xmapp8\htdocs\finalSchool\application\views\layout\header.php 309
ERROR - 2025-04-30 19:06:04 --> Could not find the language line "by_date1"
ERROR - 2025-04-30 19:06:04 --> Severity: Warning --> Undefined variable $count C:\xmapp8\htdocs\finalSchool\application\views\admin\stuattendence\attendenceList.php 164
ERROR - 2025-04-30 19:06:11 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" C:\xmapp8\htdocs\finalSchool\application\views\layout\header.php 234
ERROR - 2025-04-30 19:06:11 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" C:\xmapp8\htdocs\finalSchool\application\views\layout\header.php 309
ERROR - 2025-04-30 19:06:11 --> Could not find the language line "by_date1"
ERROR - 2025-04-30 19:06:11 --> Severity: Warning --> Undefined variable $count C:\xmapp8\htdocs\finalSchool\application\views\admin\stuattendence\attendenceList.php 164
ERROR - 2025-04-30 19:06:11 --> Severity: Warning --> Undefined variable $student_class_section_setting C:\xmapp8\htdocs\finalSchool\application\views\admin\stuattendence\attendenceList.php 560
ERROR - 2025-04-30 19:06:16 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" C:\xmapp8\htdocs\finalSchool\application\views\layout\header.php 234
ERROR - 2025-04-30 19:06:16 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" C:\xmapp8\htdocs\finalSchool\application\views\layout\header.php 309
ERROR - 2025-04-30 19:06:16 --> Could not find the language line "by_date1"
ERROR - 2025-04-30 19:06:16 --> Severity: Warning --> Undefined variable $count C:\xmapp8\htdocs\finalSchool\application\views\admin\stuattendence\attendenceList_grid.php 253
ERROR - 2025-04-30 19:06:33 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" C:\xmapp8\htdocs\finalSchool\application\views\layout\header.php 234
ERROR - 2025-04-30 19:06:33 --> Severity: Warning --> Undefined array key "admin_panel_whatsapp" C:\xmapp8\htdocs\finalSchool\application\views\layout\header.php 309
ERROR - 2025-04-30 19:06:34 --> Could not find the language line "by_date1"
ERROR - 2025-04-30 19:06:34 --> Severity: Warning --> Undefined variable $count C:\xmapp8\htdocs\finalSchool\application\views\admin\stuattendence\attendenceList_grid.php 253
