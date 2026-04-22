<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2025-06-18 09:52:55 --> Could not find the language line "student_fee"
ERROR - 2025-06-18 09:52:56 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-18 09:55:45 --> Could not find the language line "student_fee"
ERROR - 2025-06-18 09:55:45 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-18 10:18:09 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/setting/settingList.php 314
ERROR - 2025-06-18 10:18:10 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/setting/settingList.php 314
ERROR - 2025-06-18 04:57:14 --> Query error: Table 'testfinal.sch_settings' doesn't exist - Invalid query: SELECT `sch_settings`.`lastname`, `sch_settings`.`certificate_logo`, `sch_settings`.`middlename`, `sch_settings`.`id`, `sch_settings`.`lang_id`, `sch_settings`.`languages`, `sch_settings`.`class_teacher`, `sch_settings`.`cron_secret_key`, `sch_settings`.`timezone`, `sch_settings`.`superadmin_restriction`, `sch_settings`.`student_timeline`, `sch_settings`.`name`, `sch_settings`.`email`, `sch_settings`.`biometric`, `sch_settings`.`biometric_device`, `sch_settings`.`time_format`, `sch_settings`.`phone`, `languages`.`language`, `sch_settings`.`attendence_type`, `sch_settings`.`address`, `sch_settings`.`dise_code`, `sch_settings`.`date_format`, `sch_settings`.`currency`, `sch_settings`.`currency_place`, `sch_settings`.`start_month`, `sch_settings`.`start_week`, `sch_settings`.`session_id`, `sch_settings`.`fee_due_days`, `sch_settings`.`image`, `sch_settings`.`theme`, `sessions`.`session`, `sch_settings`.`online_admission`, `sch_settings`.`is_duplicate_fees_invoice`, `sch_settings`.`is_student_house`, `sch_settings`.`is_blood_group`, `sch_settings`.`admin_logo`, `sch_settings`.`admin_small_logo`, `sch_settings`.`mobile_api_url`, `sch_settings`.`app_primary_color_code`, `sch_settings`.`app_secondary_color_code`, `sch_settings`.`app_logo`, `sch_settings`.`student_profile_edit`, `sch_settings`.`staff_barcode`, `sch_settings`.`student_barcode`, `languages`.`is_rtl`, `sch_settings`.`student_panel_login`, `sch_settings`.`parent_panel_login`, `sch_settings`.`currency_format`, `sch_settings`.`exam_result`, `sch_settings`.`base_url`, `sch_settings`.`folder_path`, `currencies`.`symbol` as `currency_symbol`, `currencies`.`base_price`, `currencies`.`short_name` as `currency`, `sch_settings`.`online_admission_application_form`, `currencies`.`id` as `currency_id`, `sch_settings`.`admin_login_page_background`, `sch_settings`.`user_login_page_background`, `sch_settings`.`low_attendance_limit`, `sch_settings`.`saas_key`, `sch_settings`.`front_side_whatsapp`, `sch_settings`.`front_side_whatsapp_mobile`, `sch_settings`.`front_side_whatsapp_from`, `sch_settings`.`front_side_whatsapp_to`, `sch_settings`.`admin_panel_whatsapp`, `sch_settings`.`admin_panel_whatsapp_mobile`, `sch_settings`.`admin_panel_whatsapp_from`, `sch_settings`.`admin_panel_whatsapp_to`, `sch_settings`.`student_panel_whatsapp`, `sch_settings`.`student_panel_whatsapp_mobile`, `sch_settings`.`student_panel_whatsapp_from`, `sch_settings`.`student_panel_whatsapp_to`, `sch_settings`.`sch_name_secondary`, `sch_settings`.`sch_recog_secondary`, `sch_settings`.`sch_udise_secondary`
FROM `sch_settings`
JOIN `sessions` ON `sessions`.`id` = `sch_settings`.`session_id`
JOIN `languages` ON `languages`.`id` = `sch_settings`.`lang_id`
JOIN `currencies` ON `currencies`.`id` = `sch_settings`.`currency`
ORDER BY `sch_settings`.`id`
ERROR - 2025-06-18 04:57:18 --> Query error: Table 'testfinal.sch_settings' doesn't exist - Invalid query: SELECT `sch_settings`.`lastname`, `sch_settings`.`certificate_logo`, `sch_settings`.`middlename`, `sch_settings`.`id`, `sch_settings`.`lang_id`, `sch_settings`.`languages`, `sch_settings`.`class_teacher`, `sch_settings`.`cron_secret_key`, `sch_settings`.`timezone`, `sch_settings`.`superadmin_restriction`, `sch_settings`.`student_timeline`, `sch_settings`.`name`, `sch_settings`.`email`, `sch_settings`.`biometric`, `sch_settings`.`biometric_device`, `sch_settings`.`time_format`, `sch_settings`.`phone`, `languages`.`language`, `sch_settings`.`attendence_type`, `sch_settings`.`address`, `sch_settings`.`dise_code`, `sch_settings`.`date_format`, `sch_settings`.`currency`, `sch_settings`.`currency_place`, `sch_settings`.`start_month`, `sch_settings`.`start_week`, `sch_settings`.`session_id`, `sch_settings`.`fee_due_days`, `sch_settings`.`image`, `sch_settings`.`theme`, `sessions`.`session`, `sch_settings`.`online_admission`, `sch_settings`.`is_duplicate_fees_invoice`, `sch_settings`.`is_student_house`, `sch_settings`.`is_blood_group`, `sch_settings`.`admin_logo`, `sch_settings`.`admin_small_logo`, `sch_settings`.`mobile_api_url`, `sch_settings`.`app_primary_color_code`, `sch_settings`.`app_secondary_color_code`, `sch_settings`.`app_logo`, `sch_settings`.`student_profile_edit`, `sch_settings`.`staff_barcode`, `sch_settings`.`student_barcode`, `languages`.`is_rtl`, `sch_settings`.`student_panel_login`, `sch_settings`.`parent_panel_login`, `sch_settings`.`currency_format`, `sch_settings`.`exam_result`, `sch_settings`.`base_url`, `sch_settings`.`folder_path`, `currencies`.`symbol` as `currency_symbol`, `currencies`.`base_price`, `currencies`.`short_name` as `currency`, `sch_settings`.`online_admission_application_form`, `currencies`.`id` as `currency_id`, `sch_settings`.`admin_login_page_background`, `sch_settings`.`user_login_page_background`, `sch_settings`.`low_attendance_limit`, `sch_settings`.`saas_key`, `sch_settings`.`front_side_whatsapp`, `sch_settings`.`front_side_whatsapp_mobile`, `sch_settings`.`front_side_whatsapp_from`, `sch_settings`.`front_side_whatsapp_to`, `sch_settings`.`admin_panel_whatsapp`, `sch_settings`.`admin_panel_whatsapp_mobile`, `sch_settings`.`admin_panel_whatsapp_from`, `sch_settings`.`admin_panel_whatsapp_to`, `sch_settings`.`student_panel_whatsapp`, `sch_settings`.`student_panel_whatsapp_mobile`, `sch_settings`.`student_panel_whatsapp_from`, `sch_settings`.`student_panel_whatsapp_to`, `sch_settings`.`sch_name_secondary`, `sch_settings`.`sch_recog_secondary`, `sch_settings`.`sch_udise_secondary`
FROM `sch_settings`
JOIN `sessions` ON `sessions`.`id` = `sch_settings`.`session_id`
JOIN `languages` ON `languages`.`id` = `sch_settings`.`lang_id`
JOIN `currencies` ON `currencies`.`id` = `sch_settings`.`currency`
ORDER BY `sch_settings`.`id`
ERROR - 2025-06-18 04:57:28 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 136
ERROR - 2025-06-18 04:57:28 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 143
ERROR - 2025-06-18 04:57:28 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 136
ERROR - 2025-06-18 04:57:28 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 143
ERROR - 2025-06-18 04:57:28 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 136
ERROR - 2025-06-18 04:57:28 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 143
ERROR - 2025-06-18 04:57:28 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/core/MY_Controller.php 42
ERROR - 2025-06-18 04:57:28 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 136
ERROR - 2025-06-18 04:57:28 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 143
ERROR - 2025-06-18 04:57:28 --> Could not find the language line "username"
ERROR - 2025-06-18 04:57:28 --> Could not find the language line "password"
ERROR - 2025-06-18 04:57:29 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 136
ERROR - 2025-06-18 04:57:29 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 143
ERROR - 2025-06-18 04:57:29 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 136
ERROR - 2025-06-18 04:57:29 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 143
ERROR - 2025-06-18 04:57:29 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 136
ERROR - 2025-06-18 04:57:29 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 143
ERROR - 2025-06-18 04:57:29 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/core/MY_Controller.php 42
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "single_choice"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "multiple_choice"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "true_false"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "descriptive"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "low"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "medium"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "high"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "true"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "false"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "sms"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "mobile_app"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "basic_system"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "school_grade_system"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "coll_grade_system"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "gpa_grading_system"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "average_passing"
ERROR - 2025-06-18 04:57:29 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 136
ERROR - 2025-06-18 04:57:29 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 143
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "january"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "toggle_navigation"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "search_by_student_name"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "currency"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "language"
ERROR - 2025-06-18 04:57:29 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/admin/language/languageSwitcher.php 17
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "calendar"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "task"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "today_you_have"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "pending_task"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "view_all"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "chat"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "my_profile"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "profile"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "change_password"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "password"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "logout"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "search_by_student_name"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "current_session"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "quick_links"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "academics"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "class_timetable"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "teachers_timetable"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "assign_class_teacher"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "promote_students"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "subject_group"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "subjects"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "class"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "sections"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "alumni"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "manage_alumini"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "events"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "formalstudent"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "annual_calendar"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "annual_calendar"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "holiday_type"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "attendance"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "student_attendance"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "approve_leave"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "attendance_by_date"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "behaviour_records"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "setting"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "cbse_exam"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "setting"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "certificate"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "student_certificate"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "generate_certificate"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "student_id_card"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "generate_id_card"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "staff_id_card"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "generate_staff_id_card"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "genralCertificate"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "communicate"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "notice_board"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "send_email"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "send_sms"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "email_sms_log"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "schedule_email_sms_log"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "login_credentials_send"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "email_template"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "sms_template"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "download_center"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "upload_content"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "content_share_list"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "content_type"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "video_tutorial"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "examinations"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "exam_group"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "exam_schedule"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "exam_result"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "design_admit_card"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "print_admit_card"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "design_marksheet"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "print_marksheet"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "marks_grade"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "marks_division"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "expenses"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "add_expense"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "search_expense"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "expense_head"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "fees_collection"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "collect_fees"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "offline_bank_payments"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "search_fees_payment"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "search_due_fees"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "fees_master"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "fees_group"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "fees_type"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "fees_discount"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "fees_carry_forward"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "fees_reminder"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "front_cms"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "event"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "gallery"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "news"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "media_manager"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "pages"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "menus"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "banner_images"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "front_office"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "admission_enquiry"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "visitor_book"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "phone_call_log"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "postal_dispatch"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "postal_receive"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "complain"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "setup_front_office"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "gmeet_live_classes"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "setting"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "homework"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "add_homework"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "hostel"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "hostel_rooms"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "room_type"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "hostel"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "human_resource"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "staff_directory"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "staff_attendance"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "payroll"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "approve_leave_request"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "apply_leave"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "leave_type"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "teachers_rating"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "department"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "designation"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "disabled_staff"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "income"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "add_income"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "search_income"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "income_head"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "inventory"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "issue_item"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "add_item_stock"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "add_item"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "item_category"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "item_store"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "item_supplier"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "lesson_plan"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "copy_old_lesson"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "manage_lesson_plan"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "manage_syllabus_status"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "lesson"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "topic"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "library"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "book_list"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "issue_return"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "add_student"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "add_staff_member"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "multi_branch"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "overview"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "report"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "setting"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "online_course"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "online_course_question_bank"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "setting"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "online_examinations"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "online_exam"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "question_bank"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "qr_code_attendance"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "setting"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "reports"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "student_information"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "certificatecountlist"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "finance"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "attendance"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "examinations"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "online_examinations"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "lesson_plan"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "human_resource"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "homework"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "library"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "inventory"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "transport"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "hostel"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "alumni"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "user_log"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "audit_trail_report"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "student_cv"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "build_cv"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "download_cv"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "student_information"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "student_details"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "student_admission"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "online_admission"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "disabled_students"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "multi_class_student"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "bulk_delete"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "student_categories"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "student_house"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "disable_reason"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "studentidcards"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "system_setting"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "general_setting"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "session_setting"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "notification_setting"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "sms_setting"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "email_setting"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "payment_methods"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "print_headerfooter"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "front_cms_setting"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "certificatesetting"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "backup_restore"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "currency"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "users"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "custom_fields"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "system_fields"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "student_profile_update"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "online_admission"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "sidebar_menu"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "transport"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "fees_master"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "pickup_point"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "routes"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "vehicles"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "assign_vehicle"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "route_pickup_point"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "student_transport_fees"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "two_factor_authentication"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "setup_two_fa"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "setting"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "session_copy"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "front_office"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "admission_enquiry"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "visitor_book"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "phone_call_log"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "postal_dispatch"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "postal_receive"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "gatepass"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "complain"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "setup_front_office"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "student_information"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "student_details"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "student_admission"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "online_admission"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "disabled_students"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "multi_class_student"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "bulk_delete"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "student_categories"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "student_house"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "disable_reason"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "studentidcards"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "genaralRegister"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "fees_collection"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "collect_fees"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "offline_bank_payments"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "search_fees_payment"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "search_due_fees"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "fees_master"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "quick_fees"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "fees_group"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "fees_type"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "fees_discount"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "fees_carry_forward"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "fees_reminder"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "FeesRevertrequest"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "online_course"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "online_course"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "offline_payment"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "course_category"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "online_course_question_bank"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "online_course_report"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "setting"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "behaviour_records"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "assign_incident"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "incidents"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "reports"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "setting"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "two_factor_authentication"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "setup_two_fa"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "setting"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "multi_branch"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "overview"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "report"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "setting"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "academics"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "class_timetable"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "teachers_timetable"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "assign_class_teacher"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "assignteacher"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "promote_students"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "subject_group"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "subjects"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "class"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "sections"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "gmeet_live_classes"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "live_class"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "live_meeting"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "live_class_report"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "setting"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "live_meeting_report"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "income"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "add_income"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "search_income"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "income_head"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "expenses"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "add_expense"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "search_expense"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "expense_head"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "cbse_exam"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "exam"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "exam_schedule"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "print_marksheet"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "exam_grade"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "assign_observation"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "observation"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "observation_parameter"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "assessment"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "term"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "template"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "reports"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "setting"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "examinations"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "exam_group"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "exam_schedule"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "exam_result"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "design_admit_card"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "print_admit_card"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "design_marksheet"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "print_marksheet"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "marks_grade"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "marks_division"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "attendance"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "student_attendance"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "approve_leave"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "attendance_by_date"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "hostelattendance"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "qr_code_attendance"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "attendance"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "setting"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "online_examinations"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "online_exam"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "question_bank"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "lesson_plan"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "copy_old_lesson"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "manage_lesson_plan"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "manage_syllabus_status"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "lesson"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "topic"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "annual_calendar"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "annual_calendar"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "holiday_type"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "human_resource"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "staff_directory"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "staff_attendance"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "payroll"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "approve_leave_request"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "apply_leave"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "leave_type"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "teachers_rating"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "department"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "designation"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "disabled_staff"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "communicate"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "notice_board"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "send_email"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "send_sms"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "email_sms_log"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "schedule_email_sms_log"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "login_credentials_send"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "email_template"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "sms_template"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "download_center"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "upload_content"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "content_share_list"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "content_type"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "video_tutorial"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "homework"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "add_homework"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "daily_assignment"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "library"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "book_list"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "issue_return"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "add_student"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "add_staff_member"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "inventory"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "issue_item"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "add_item_stock"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "add_item"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "item_category"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "item_store"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "item_supplier"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "transport"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "fees_master"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "pickup_point"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "routes"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "vehicles"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "assign_vehicle"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "route_pickup_point"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "student_transport_fees"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "student_cv"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "build_cv"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "download_cv"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "hostel"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "hostel_rooms"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "room_type"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "hostel"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "certificate"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "student_certificate"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "generate_certificate"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "student_id_card"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "generate_id_card"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "staff_id_card"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "generate_staff_id_card"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "genralCertificate"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "entrycertificate"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "front_cms"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "event"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "gallery"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "news"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "media_manager"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "pages"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "menus"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "banner_images"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "alumni"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "manage_alumini"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "events"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "formalstudent"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "reports"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "student_information"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "certificatecountlist"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "finance"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "attendance"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "examinations"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "online_examinations"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "lesson_plan"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "human_resource"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "homework"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "library"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "inventory"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "transport"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "hostel"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "alumni"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "user_log"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "audit_trail_report"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "system_setting"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "general_setting"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "session_setting"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "notification_setting"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "sms_setting"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "email_setting"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "payment_methods"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "print_headerfooter"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "thermal_print"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "front_cms_setting"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "certificatesetting"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "roles_permissions"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "backup_restore"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "languages"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "currency"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "users"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "addons"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "modules"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "custom_fields"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "captcha_setting"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "system_fields"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "student_profile_update"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "online_admission"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "file_types"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "sidebar_menu"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "system_update"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "changeLog"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "status_change_successfully"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "fees_awaiting_payment"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "staff_approved_leave"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "student_approved_leave"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "converted_leads"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "staff_present_today"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "student_present_today"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "fees_collection_expenses_for"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "june"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "income"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "june"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "fees_collection_expenses_for_session"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "expense"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "june"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "fees_overview"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "unpaid"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "partial"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "paid"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "enquiry_overview"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "active"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "won"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "passive"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "lost"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "dead"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "library_overview"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "due_for_return"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "returned"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "issued_out_of"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "available_out_of"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "student_today_attendance"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "present"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "late"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "absent"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "half_day"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "monthly_fees_collection"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "monthly_expenses"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "student"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "student_head_count"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "add_new_event"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "event_title"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "description"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "event_from"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "event_to"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "event_color"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "event_type"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "public"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "private"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "all"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "protected"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "save"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "edit_event"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "event_title"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "description"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "event_from"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "event_to"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "event_color"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "event_type"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "public"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "private"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "all"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "protected"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "save"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "delete"
ERROR - 2025-06-18 04:57:29 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 136
ERROR - 2025-06-18 04:57:29 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 143
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "current_session"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "please_wait"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "save"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "switch_branch"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "are_you_sure_want_to_delete"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "delete_message"
ERROR - 2025-06-18 04:57:29 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/core/MY_Controller.php 280
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "thanks_for_contacting_us"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "enter_your_name"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "enter_your_email"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "enter_subject"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "enter_description"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "thank_you_for_your_complain"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "enter_your_name"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "enter_your_email"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "enter_contact_number"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "enter_description"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "basic_system"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "school_grade_system"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "coll_grade_system"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "gpa_grading_system"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "average_passing"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "single_choice"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "multiple_choice"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "true_false"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "descriptive"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "low"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "medium"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "high"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "true"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "false"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "sms"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "mobile_app"
ERROR - 2025-06-18 04:57:29 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 136
ERROR - 2025-06-18 04:57:29 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 143
ERROR - 2025-06-18 04:57:29 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 136
ERROR - 2025-06-18 04:57:29 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 143
ERROR - 2025-06-18 04:57:29 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 136
ERROR - 2025-06-18 04:57:29 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 143
ERROR - 2025-06-18 04:57:29 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/core/MY_Controller.php 280
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "thanks_for_contacting_us"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "enter_your_name"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "enter_your_email"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "enter_subject"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "enter_description"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "thank_you_for_your_complain"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "enter_your_name"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "enter_your_email"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "enter_contact_number"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "enter_description"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "basic_system"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "school_grade_system"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "coll_grade_system"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "gpa_grading_system"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "average_passing"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "single_choice"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "multiple_choice"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "true_false"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "descriptive"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "low"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "medium"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "high"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "true"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "false"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "sms"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "mobile_app"
ERROR - 2025-06-18 04:57:29 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 136
ERROR - 2025-06-18 04:57:29 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 143
ERROR - 2025-06-18 04:57:29 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 136
ERROR - 2025-06-18 04:57:29 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 143
ERROR - 2025-06-18 04:57:29 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 136
ERROR - 2025-06-18 04:57:29 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 143
ERROR - 2025-06-18 04:57:29 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/core/MY_Controller.php 280
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "thanks_for_contacting_us"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "enter_your_name"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "enter_your_email"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "enter_subject"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "enter_description"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "thank_you_for_your_complain"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "enter_your_name"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "enter_your_email"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "enter_contact_number"
ERROR - 2025-06-18 04:57:29 --> Could not find the language line "enter_description"
ERROR - 2025-06-18 04:57:30 --> Could not find the language line "basic_system"
ERROR - 2025-06-18 04:57:30 --> Could not find the language line "school_grade_system"
ERROR - 2025-06-18 04:57:30 --> Could not find the language line "coll_grade_system"
ERROR - 2025-06-18 04:57:30 --> Could not find the language line "gpa_grading_system"
ERROR - 2025-06-18 04:57:30 --> Could not find the language line "average_passing"
ERROR - 2025-06-18 04:57:30 --> Could not find the language line "single_choice"
ERROR - 2025-06-18 04:57:30 --> Could not find the language line "multiple_choice"
ERROR - 2025-06-18 04:57:30 --> Could not find the language line "true_false"
ERROR - 2025-06-18 04:57:30 --> Could not find the language line "descriptive"
ERROR - 2025-06-18 04:57:30 --> Could not find the language line "low"
ERROR - 2025-06-18 04:57:30 --> Could not find the language line "medium"
ERROR - 2025-06-18 04:57:30 --> Could not find the language line "high"
ERROR - 2025-06-18 04:57:30 --> Could not find the language line "true"
ERROR - 2025-06-18 04:57:30 --> Could not find the language line "false"
ERROR - 2025-06-18 04:57:30 --> Could not find the language line "sms"
ERROR - 2025-06-18 04:57:30 --> Could not find the language line "mobile_app"
ERROR - 2025-06-18 04:57:30 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 136
ERROR - 2025-06-18 04:57:30 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 143
ERROR - 2025-06-18 04:57:30 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 136
ERROR - 2025-06-18 04:57:30 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 143
ERROR - 2025-06-18 04:57:30 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 136
ERROR - 2025-06-18 04:57:30 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 143
ERROR - 2025-06-18 04:57:30 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 136
ERROR - 2025-06-18 04:57:30 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 143
ERROR - 2025-06-18 04:57:30 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 136
ERROR - 2025-06-18 04:57:30 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 143
ERROR - 2025-06-18 04:57:30 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 136
ERROR - 2025-06-18 04:57:30 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 143
ERROR - 2025-06-18 04:57:30 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/core/MY_Controller.php 42
ERROR - 2025-06-18 04:57:30 --> Could not find the language line "single_choice"
ERROR - 2025-06-18 04:57:30 --> Could not find the language line "multiple_choice"
ERROR - 2025-06-18 04:57:30 --> Could not find the language line "true_false"
ERROR - 2025-06-18 04:57:30 --> Could not find the language line "descriptive"
ERROR - 2025-06-18 04:57:30 --> Could not find the language line "low"
ERROR - 2025-06-18 04:57:30 --> Could not find the language line "medium"
ERROR - 2025-06-18 04:57:30 --> Could not find the language line "high"
ERROR - 2025-06-18 04:57:30 --> Could not find the language line "true"
ERROR - 2025-06-18 04:57:30 --> Could not find the language line "false"
ERROR - 2025-06-18 04:57:30 --> Could not find the language line "sms"
ERROR - 2025-06-18 04:57:30 --> Could not find the language line "mobile_app"
ERROR - 2025-06-18 04:57:30 --> Could not find the language line "basic_system"
ERROR - 2025-06-18 04:57:30 --> Could not find the language line "school_grade_system"
ERROR - 2025-06-18 04:57:30 --> Could not find the language line "coll_grade_system"
ERROR - 2025-06-18 04:57:30 --> Could not find the language line "gpa_grading_system"
ERROR - 2025-06-18 04:57:30 --> Could not find the language line "average_passing"
ERROR - 2025-06-18 04:57:30 --> Could not find the language line "holiday"
ERROR - 2025-06-18 04:57:30 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/core/MY_Controller.php 280
ERROR - 2025-06-18 04:57:30 --> Could not find the language line "thanks_for_contacting_us"
ERROR - 2025-06-18 04:57:30 --> Could not find the language line "enter_your_name"
ERROR - 2025-06-18 04:57:30 --> Could not find the language line "enter_your_email"
ERROR - 2025-06-18 04:57:30 --> Could not find the language line "enter_subject"
ERROR - 2025-06-18 04:57:30 --> Could not find the language line "enter_description"
ERROR - 2025-06-18 04:57:30 --> Could not find the language line "thank_you_for_your_complain"
ERROR - 2025-06-18 04:57:30 --> Could not find the language line "enter_your_name"
ERROR - 2025-06-18 04:57:30 --> Could not find the language line "enter_your_email"
ERROR - 2025-06-18 04:57:30 --> Could not find the language line "enter_contact_number"
ERROR - 2025-06-18 04:57:30 --> Could not find the language line "enter_description"
ERROR - 2025-06-18 04:57:30 --> Could not find the language line "basic_system"
ERROR - 2025-06-18 04:57:30 --> Could not find the language line "school_grade_system"
ERROR - 2025-06-18 04:57:30 --> Could not find the language line "coll_grade_system"
ERROR - 2025-06-18 04:57:30 --> Could not find the language line "gpa_grading_system"
ERROR - 2025-06-18 04:57:30 --> Could not find the language line "average_passing"
ERROR - 2025-06-18 04:57:30 --> Could not find the language line "single_choice"
ERROR - 2025-06-18 04:57:30 --> Could not find the language line "multiple_choice"
ERROR - 2025-06-18 04:57:30 --> Could not find the language line "true_false"
ERROR - 2025-06-18 04:57:30 --> Could not find the language line "descriptive"
ERROR - 2025-06-18 04:57:30 --> Could not find the language line "low"
ERROR - 2025-06-18 04:57:30 --> Could not find the language line "medium"
ERROR - 2025-06-18 04:57:30 --> Could not find the language line "high"
ERROR - 2025-06-18 04:57:30 --> Could not find the language line "true"
ERROR - 2025-06-18 04:57:30 --> Could not find the language line "false"
ERROR - 2025-06-18 04:57:30 --> Could not find the language line "sms"
ERROR - 2025-06-18 04:57:30 --> Could not find the language line "mobile_app"
ERROR - 2025-06-18 04:57:30 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 136
ERROR - 2025-06-18 04:57:30 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 143
ERROR - 2025-06-18 04:57:30 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 136
ERROR - 2025-06-18 04:57:30 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 143
ERROR - 2025-06-18 04:57:30 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 136
ERROR - 2025-06-18 04:57:30 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 143
ERROR - 2025-06-18 04:57:35 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 137
ERROR - 2025-06-18 04:57:35 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 144
ERROR - 2025-06-18 04:57:35 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 137
ERROR - 2025-06-18 04:57:35 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 144
ERROR - 2025-06-18 04:57:35 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 137
ERROR - 2025-06-18 04:57:35 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 144
ERROR - 2025-06-18 04:57:35 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 137
ERROR - 2025-06-18 04:57:35 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 144
ERROR - 2025-06-18 04:57:35 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/admin/language/languageSwitcher.php 17
ERROR - 2025-06-18 04:57:35 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 137
ERROR - 2025-06-18 04:57:35 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 144
ERROR - 2025-06-18 04:57:36 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/core/MY_Controller.php 280
ERROR - 2025-06-18 04:57:36 --> Could not find the language line "thanks_for_contacting_us"
ERROR - 2025-06-18 04:57:36 --> Could not find the language line "enter_your_name"
ERROR - 2025-06-18 04:57:36 --> Could not find the language line "enter_your_email"
ERROR - 2025-06-18 04:57:36 --> Could not find the language line "enter_subject"
ERROR - 2025-06-18 04:57:36 --> Could not find the language line "enter_description"
ERROR - 2025-06-18 04:57:36 --> Could not find the language line "thank_you_for_your_complain"
ERROR - 2025-06-18 04:57:36 --> Could not find the language line "enter_your_name"
ERROR - 2025-06-18 04:57:36 --> Could not find the language line "enter_your_email"
ERROR - 2025-06-18 04:57:36 --> Could not find the language line "enter_contact_number"
ERROR - 2025-06-18 04:57:36 --> Could not find the language line "enter_description"
ERROR - 2025-06-18 04:57:36 --> Could not find the language line "basic_system"
ERROR - 2025-06-18 04:57:36 --> Could not find the language line "school_grade_system"
ERROR - 2025-06-18 04:57:36 --> Could not find the language line "coll_grade_system"
ERROR - 2025-06-18 04:57:36 --> Could not find the language line "gpa_grading_system"
ERROR - 2025-06-18 04:57:36 --> Could not find the language line "average_passing"
ERROR - 2025-06-18 04:57:36 --> Could not find the language line "single_choice"
ERROR - 2025-06-18 04:57:36 --> Could not find the language line "multiple_choice"
ERROR - 2025-06-18 04:57:36 --> Could not find the language line "true_false"
ERROR - 2025-06-18 04:57:36 --> Could not find the language line "descriptive"
ERROR - 2025-06-18 04:57:36 --> Could not find the language line "low"
ERROR - 2025-06-18 04:57:36 --> Could not find the language line "medium"
ERROR - 2025-06-18 04:57:36 --> Could not find the language line "high"
ERROR - 2025-06-18 04:57:36 --> Could not find the language line "true"
ERROR - 2025-06-18 04:57:36 --> Could not find the language line "false"
ERROR - 2025-06-18 04:57:36 --> Could not find the language line "sms"
ERROR - 2025-06-18 04:57:36 --> Could not find the language line "mobile_app"
ERROR - 2025-06-18 04:57:36 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 137
ERROR - 2025-06-18 04:57:36 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 144
ERROR - 2025-06-18 04:57:36 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 137
ERROR - 2025-06-18 04:57:36 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 144
ERROR - 2025-06-18 04:57:36 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 137
ERROR - 2025-06-18 04:57:36 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 144
ERROR - 2025-06-18 04:57:36 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/core/MY_Controller.php 280
ERROR - 2025-06-18 04:57:36 --> Could not find the language line "thanks_for_contacting_us"
ERROR - 2025-06-18 04:57:36 --> Could not find the language line "enter_your_name"
ERROR - 2025-06-18 04:57:36 --> Could not find the language line "enter_your_email"
ERROR - 2025-06-18 04:57:36 --> Could not find the language line "enter_subject"
ERROR - 2025-06-18 04:57:36 --> Could not find the language line "enter_description"
ERROR - 2025-06-18 04:57:36 --> Could not find the language line "thank_you_for_your_complain"
ERROR - 2025-06-18 04:57:36 --> Could not find the language line "enter_your_name"
ERROR - 2025-06-18 04:57:36 --> Could not find the language line "enter_your_email"
ERROR - 2025-06-18 04:57:36 --> Could not find the language line "enter_contact_number"
ERROR - 2025-06-18 04:57:36 --> Could not find the language line "enter_description"
ERROR - 2025-06-18 04:57:36 --> Could not find the language line "basic_system"
ERROR - 2025-06-18 04:57:36 --> Could not find the language line "school_grade_system"
ERROR - 2025-06-18 04:57:36 --> Could not find the language line "coll_grade_system"
ERROR - 2025-06-18 04:57:36 --> Could not find the language line "gpa_grading_system"
ERROR - 2025-06-18 04:57:36 --> Could not find the language line "average_passing"
ERROR - 2025-06-18 04:57:36 --> Could not find the language line "single_choice"
ERROR - 2025-06-18 04:57:36 --> Could not find the language line "multiple_choice"
ERROR - 2025-06-18 04:57:36 --> Could not find the language line "true_false"
ERROR - 2025-06-18 04:57:36 --> Could not find the language line "descriptive"
ERROR - 2025-06-18 04:57:36 --> Could not find the language line "low"
ERROR - 2025-06-18 04:57:36 --> Could not find the language line "medium"
ERROR - 2025-06-18 04:57:36 --> Could not find the language line "high"
ERROR - 2025-06-18 04:57:36 --> Could not find the language line "true"
ERROR - 2025-06-18 04:57:36 --> Could not find the language line "false"
ERROR - 2025-06-18 04:57:36 --> Could not find the language line "sms"
ERROR - 2025-06-18 04:57:36 --> Could not find the language line "mobile_app"
ERROR - 2025-06-18 04:57:36 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 137
ERROR - 2025-06-18 04:57:36 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 144
ERROR - 2025-06-18 04:57:36 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 137
ERROR - 2025-06-18 04:57:36 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 144
ERROR - 2025-06-18 04:57:36 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 137
ERROR - 2025-06-18 04:57:36 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 144
ERROR - 2025-06-18 04:57:36 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 137
ERROR - 2025-06-18 04:57:36 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 144
ERROR - 2025-06-18 04:57:36 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 137
ERROR - 2025-06-18 04:57:36 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 144
ERROR - 2025-06-18 04:57:36 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 137
ERROR - 2025-06-18 04:57:36 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 144
ERROR - 2025-06-18 04:57:36 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 137
ERROR - 2025-06-18 04:57:36 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 144
ERROR - 2025-06-18 04:57:36 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/admin/language/languageSwitcher.php 17
ERROR - 2025-06-18 04:57:36 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 137
ERROR - 2025-06-18 04:57:36 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 144
ERROR - 2025-06-18 04:57:37 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/core/MY_Controller.php 280
ERROR - 2025-06-18 04:57:37 --> Could not find the language line "thanks_for_contacting_us"
ERROR - 2025-06-18 04:57:37 --> Could not find the language line "enter_your_name"
ERROR - 2025-06-18 04:57:37 --> Could not find the language line "enter_your_email"
ERROR - 2025-06-18 04:57:37 --> Could not find the language line "enter_subject"
ERROR - 2025-06-18 04:57:37 --> Could not find the language line "enter_description"
ERROR - 2025-06-18 04:57:37 --> Could not find the language line "thank_you_for_your_complain"
ERROR - 2025-06-18 04:57:37 --> Could not find the language line "enter_your_name"
ERROR - 2025-06-18 04:57:37 --> Could not find the language line "enter_your_email"
ERROR - 2025-06-18 04:57:37 --> Could not find the language line "enter_contact_number"
ERROR - 2025-06-18 04:57:37 --> Could not find the language line "enter_description"
ERROR - 2025-06-18 04:57:37 --> Could not find the language line "basic_system"
ERROR - 2025-06-18 04:57:37 --> Could not find the language line "school_grade_system"
ERROR - 2025-06-18 04:57:37 --> Could not find the language line "coll_grade_system"
ERROR - 2025-06-18 04:57:37 --> Could not find the language line "gpa_grading_system"
ERROR - 2025-06-18 04:57:37 --> Could not find the language line "average_passing"
ERROR - 2025-06-18 04:57:37 --> Could not find the language line "single_choice"
ERROR - 2025-06-18 04:57:37 --> Could not find the language line "multiple_choice"
ERROR - 2025-06-18 04:57:37 --> Could not find the language line "true_false"
ERROR - 2025-06-18 04:57:37 --> Could not find the language line "descriptive"
ERROR - 2025-06-18 04:57:37 --> Could not find the language line "low"
ERROR - 2025-06-18 04:57:37 --> Could not find the language line "medium"
ERROR - 2025-06-18 04:57:37 --> Could not find the language line "high"
ERROR - 2025-06-18 04:57:37 --> Could not find the language line "true"
ERROR - 2025-06-18 04:57:37 --> Could not find the language line "false"
ERROR - 2025-06-18 04:57:37 --> Could not find the language line "sms"
ERROR - 2025-06-18 04:57:37 --> Could not find the language line "mobile_app"
ERROR - 2025-06-18 04:57:37 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 137
ERROR - 2025-06-18 04:57:37 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 144
ERROR - 2025-06-18 04:57:37 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 137
ERROR - 2025-06-18 04:57:37 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 144
ERROR - 2025-06-18 04:57:37 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 137
ERROR - 2025-06-18 04:57:37 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 144
ERROR - 2025-06-18 04:57:57 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/core/MY_Controller.php 280
ERROR - 2025-06-18 04:57:57 --> Could not find the language line "thanks_for_contacting_us"
ERROR - 2025-06-18 04:57:57 --> Could not find the language line "enter_your_name"
ERROR - 2025-06-18 04:57:57 --> Could not find the language line "enter_your_email"
ERROR - 2025-06-18 04:57:57 --> Could not find the language line "enter_subject"
ERROR - 2025-06-18 04:57:57 --> Could not find the language line "enter_description"
ERROR - 2025-06-18 04:57:57 --> Could not find the language line "thank_you_for_your_complain"
ERROR - 2025-06-18 04:57:57 --> Could not find the language line "enter_your_name"
ERROR - 2025-06-18 04:57:57 --> Could not find the language line "enter_your_email"
ERROR - 2025-06-18 04:57:57 --> Could not find the language line "enter_contact_number"
ERROR - 2025-06-18 04:57:57 --> Could not find the language line "enter_description"
ERROR - 2025-06-18 04:57:57 --> Could not find the language line "basic_system"
ERROR - 2025-06-18 04:57:57 --> Could not find the language line "school_grade_system"
ERROR - 2025-06-18 04:57:57 --> Could not find the language line "coll_grade_system"
ERROR - 2025-06-18 04:57:57 --> Could not find the language line "gpa_grading_system"
ERROR - 2025-06-18 04:57:57 --> Could not find the language line "average_passing"
ERROR - 2025-06-18 04:57:57 --> Could not find the language line "single_choice"
ERROR - 2025-06-18 04:57:57 --> Could not find the language line "multiple_choice"
ERROR - 2025-06-18 04:57:57 --> Could not find the language line "true_false"
ERROR - 2025-06-18 04:57:57 --> Could not find the language line "descriptive"
ERROR - 2025-06-18 04:57:57 --> Could not find the language line "low"
ERROR - 2025-06-18 04:57:57 --> Could not find the language line "medium"
ERROR - 2025-06-18 04:57:57 --> Could not find the language line "high"
ERROR - 2025-06-18 04:57:57 --> Could not find the language line "true"
ERROR - 2025-06-18 04:57:57 --> Could not find the language line "false"
ERROR - 2025-06-18 04:57:57 --> Could not find the language line "sms"
ERROR - 2025-06-18 04:57:57 --> Could not find the language line "mobile_app"
ERROR - 2025-06-18 04:57:57 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 137
ERROR - 2025-06-18 04:57:57 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 144
ERROR - 2025-06-18 04:57:57 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 137
ERROR - 2025-06-18 04:57:57 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 144
ERROR - 2025-06-18 04:57:57 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 137
ERROR - 2025-06-18 04:57:57 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 144
ERROR - 2025-06-18 04:57:58 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 137
ERROR - 2025-06-18 04:57:58 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 144
ERROR - 2025-06-18 04:57:58 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 137
ERROR - 2025-06-18 04:57:58 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 144
ERROR - 2025-06-18 04:57:58 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 137
ERROR - 2025-06-18 04:57:58 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 144
ERROR - 2025-06-18 04:58:43 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 137
ERROR - 2025-06-18 04:58:43 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 144
ERROR - 2025-06-18 04:58:43 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 137
ERROR - 2025-06-18 04:58:43 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 144
ERROR - 2025-06-18 04:58:43 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 137
ERROR - 2025-06-18 04:58:43 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 144
ERROR - 2025-06-18 04:58:52 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 137
ERROR - 2025-06-18 04:58:52 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 144
ERROR - 2025-06-18 04:58:52 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 137
ERROR - 2025-06-18 04:58:52 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 144
ERROR - 2025-06-18 04:58:52 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 137
ERROR - 2025-06-18 04:58:52 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 144
ERROR - 2025-06-18 04:59:20 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 137
ERROR - 2025-06-18 04:59:20 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 144
ERROR - 2025-06-18 04:59:20 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 137
ERROR - 2025-06-18 04:59:20 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 144
ERROR - 2025-06-18 04:59:20 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 137
ERROR - 2025-06-18 04:59:20 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 144
ERROR - 2025-06-18 04:59:25 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 137
ERROR - 2025-06-18 04:59:25 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 144
ERROR - 2025-06-18 04:59:25 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 137
ERROR - 2025-06-18 04:59:25 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 144
ERROR - 2025-06-18 04:59:25 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 137
ERROR - 2025-06-18 04:59:25 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 144
ERROR - 2025-06-18 04:59:29 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 137
ERROR - 2025-06-18 04:59:29 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 144
ERROR - 2025-06-18 04:59:29 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 137
ERROR - 2025-06-18 04:59:29 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 144
ERROR - 2025-06-18 04:59:29 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 137
ERROR - 2025-06-18 04:59:29 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 144
ERROR - 2025-06-18 04:59:29 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 137
ERROR - 2025-06-18 04:59:29 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 144
ERROR - 2025-06-18 04:59:29 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/admin/language/languageSwitcher.php 17
ERROR - 2025-06-18 04:59:29 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 137
ERROR - 2025-06-18 04:59:29 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 144
ERROR - 2025-06-18 04:59:30 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/core/MY_Controller.php 280
ERROR - 2025-06-18 04:59:30 --> Could not find the language line "thanks_for_contacting_us"
ERROR - 2025-06-18 04:59:30 --> Could not find the language line "enter_your_name"
ERROR - 2025-06-18 04:59:30 --> Could not find the language line "enter_your_email"
ERROR - 2025-06-18 04:59:30 --> Could not find the language line "enter_subject"
ERROR - 2025-06-18 04:59:30 --> Could not find the language line "enter_description"
ERROR - 2025-06-18 04:59:30 --> Could not find the language line "thank_you_for_your_complain"
ERROR - 2025-06-18 04:59:30 --> Could not find the language line "enter_your_name"
ERROR - 2025-06-18 04:59:30 --> Could not find the language line "enter_your_email"
ERROR - 2025-06-18 04:59:30 --> Could not find the language line "enter_contact_number"
ERROR - 2025-06-18 04:59:30 --> Could not find the language line "enter_description"
ERROR - 2025-06-18 04:59:30 --> Could not find the language line "basic_system"
ERROR - 2025-06-18 04:59:30 --> Could not find the language line "school_grade_system"
ERROR - 2025-06-18 04:59:30 --> Could not find the language line "coll_grade_system"
ERROR - 2025-06-18 04:59:30 --> Could not find the language line "gpa_grading_system"
ERROR - 2025-06-18 04:59:30 --> Could not find the language line "average_passing"
ERROR - 2025-06-18 04:59:30 --> Could not find the language line "single_choice"
ERROR - 2025-06-18 04:59:30 --> Could not find the language line "multiple_choice"
ERROR - 2025-06-18 04:59:30 --> Could not find the language line "true_false"
ERROR - 2025-06-18 04:59:30 --> Could not find the language line "descriptive"
ERROR - 2025-06-18 04:59:30 --> Could not find the language line "low"
ERROR - 2025-06-18 04:59:30 --> Could not find the language line "medium"
ERROR - 2025-06-18 04:59:30 --> Could not find the language line "high"
ERROR - 2025-06-18 04:59:30 --> Could not find the language line "true"
ERROR - 2025-06-18 04:59:30 --> Could not find the language line "false"
ERROR - 2025-06-18 04:59:30 --> Could not find the language line "sms"
ERROR - 2025-06-18 04:59:30 --> Could not find the language line "mobile_app"
ERROR - 2025-06-18 04:59:30 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 137
ERROR - 2025-06-18 04:59:30 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 144
ERROR - 2025-06-18 04:59:30 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 137
ERROR - 2025-06-18 04:59:30 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 144
ERROR - 2025-06-18 04:59:30 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 137
ERROR - 2025-06-18 04:59:30 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 144
ERROR - 2025-06-18 04:59:30 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/core/MY_Controller.php 280
ERROR - 2025-06-18 04:59:30 --> Could not find the language line "thanks_for_contacting_us"
ERROR - 2025-06-18 04:59:30 --> Could not find the language line "enter_your_name"
ERROR - 2025-06-18 04:59:30 --> Could not find the language line "enter_your_email"
ERROR - 2025-06-18 04:59:30 --> Could not find the language line "enter_subject"
ERROR - 2025-06-18 04:59:30 --> Could not find the language line "enter_description"
ERROR - 2025-06-18 04:59:30 --> Could not find the language line "thank_you_for_your_complain"
ERROR - 2025-06-18 04:59:30 --> Could not find the language line "enter_your_name"
ERROR - 2025-06-18 04:59:30 --> Could not find the language line "enter_your_email"
ERROR - 2025-06-18 04:59:30 --> Could not find the language line "enter_contact_number"
ERROR - 2025-06-18 04:59:30 --> Could not find the language line "enter_description"
ERROR - 2025-06-18 04:59:30 --> Could not find the language line "basic_system"
ERROR - 2025-06-18 04:59:30 --> Could not find the language line "school_grade_system"
ERROR - 2025-06-18 04:59:30 --> Could not find the language line "coll_grade_system"
ERROR - 2025-06-18 04:59:30 --> Could not find the language line "gpa_grading_system"
ERROR - 2025-06-18 04:59:30 --> Could not find the language line "average_passing"
ERROR - 2025-06-18 04:59:30 --> Could not find the language line "single_choice"
ERROR - 2025-06-18 04:59:30 --> Could not find the language line "multiple_choice"
ERROR - 2025-06-18 04:59:30 --> Could not find the language line "true_false"
ERROR - 2025-06-18 04:59:30 --> Could not find the language line "descriptive"
ERROR - 2025-06-18 04:59:30 --> Could not find the language line "low"
ERROR - 2025-06-18 04:59:30 --> Could not find the language line "medium"
ERROR - 2025-06-18 04:59:30 --> Could not find the language line "high"
ERROR - 2025-06-18 04:59:30 --> Could not find the language line "true"
ERROR - 2025-06-18 04:59:30 --> Could not find the language line "false"
ERROR - 2025-06-18 04:59:30 --> Could not find the language line "sms"
ERROR - 2025-06-18 04:59:30 --> Could not find the language line "mobile_app"
ERROR - 2025-06-18 04:59:30 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 137
ERROR - 2025-06-18 04:59:30 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 144
ERROR - 2025-06-18 04:59:30 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 137
ERROR - 2025-06-18 04:59:30 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 144
ERROR - 2025-06-18 04:59:30 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 137
ERROR - 2025-06-18 04:59:30 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 144
ERROR - 2025-06-18 04:59:30 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 137
ERROR - 2025-06-18 04:59:30 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 144
ERROR - 2025-06-18 04:59:30 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 137
ERROR - 2025-06-18 04:59:30 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 144
ERROR - 2025-06-18 04:59:31 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 137
ERROR - 2025-06-18 04:59:31 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 144
ERROR - 2025-06-18 04:59:31 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 137
ERROR - 2025-06-18 04:59:31 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 144
ERROR - 2025-06-18 04:59:31 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/admin/language/languageSwitcher.php 17
ERROR - 2025-06-18 04:59:31 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 137
ERROR - 2025-06-18 04:59:31 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 144
ERROR - 2025-06-18 04:59:31 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/core/MY_Controller.php 280
ERROR - 2025-06-18 04:59:31 --> Could not find the language line "thanks_for_contacting_us"
ERROR - 2025-06-18 04:59:31 --> Could not find the language line "enter_your_name"
ERROR - 2025-06-18 04:59:31 --> Could not find the language line "enter_your_email"
ERROR - 2025-06-18 04:59:31 --> Could not find the language line "enter_subject"
ERROR - 2025-06-18 04:59:31 --> Could not find the language line "enter_description"
ERROR - 2025-06-18 04:59:31 --> Could not find the language line "thank_you_for_your_complain"
ERROR - 2025-06-18 04:59:31 --> Could not find the language line "enter_your_name"
ERROR - 2025-06-18 04:59:31 --> Could not find the language line "enter_your_email"
ERROR - 2025-06-18 04:59:31 --> Could not find the language line "enter_contact_number"
ERROR - 2025-06-18 04:59:31 --> Could not find the language line "enter_description"
ERROR - 2025-06-18 04:59:31 --> Could not find the language line "basic_system"
ERROR - 2025-06-18 04:59:31 --> Could not find the language line "school_grade_system"
ERROR - 2025-06-18 04:59:31 --> Could not find the language line "coll_grade_system"
ERROR - 2025-06-18 04:59:31 --> Could not find the language line "gpa_grading_system"
ERROR - 2025-06-18 04:59:31 --> Could not find the language line "average_passing"
ERROR - 2025-06-18 04:59:31 --> Could not find the language line "single_choice"
ERROR - 2025-06-18 04:59:31 --> Could not find the language line "multiple_choice"
ERROR - 2025-06-18 04:59:31 --> Could not find the language line "true_false"
ERROR - 2025-06-18 04:59:31 --> Could not find the language line "descriptive"
ERROR - 2025-06-18 04:59:31 --> Could not find the language line "low"
ERROR - 2025-06-18 04:59:31 --> Could not find the language line "medium"
ERROR - 2025-06-18 04:59:31 --> Could not find the language line "high"
ERROR - 2025-06-18 04:59:31 --> Could not find the language line "true"
ERROR - 2025-06-18 04:59:31 --> Could not find the language line "false"
ERROR - 2025-06-18 04:59:31 --> Could not find the language line "sms"
ERROR - 2025-06-18 04:59:31 --> Could not find the language line "mobile_app"
ERROR - 2025-06-18 04:59:31 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 137
ERROR - 2025-06-18 04:59:31 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 144
ERROR - 2025-06-18 04:59:31 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 137
ERROR - 2025-06-18 04:59:31 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 144
ERROR - 2025-06-18 04:59:31 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 137
ERROR - 2025-06-18 04:59:31 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 144
ERROR - 2025-06-18 05:00:18 --> Query error: Table 'testfinal.sch_settings' doesn't exist - Invalid query: SELECT `sch_settings`.`lastname`, `sch_settings`.`certificate_logo`, `sch_settings`.`middlename`, `sch_settings`.`id`, `sch_settings`.`lang_id`, `sch_settings`.`languages`, `sch_settings`.`class_teacher`, `sch_settings`.`cron_secret_key`, `sch_settings`.`timezone`, `sch_settings`.`superadmin_restriction`, `sch_settings`.`student_timeline`, `sch_settings`.`name`, `sch_settings`.`email`, `sch_settings`.`biometric`, `sch_settings`.`biometric_device`, `sch_settings`.`time_format`, `sch_settings`.`phone`, `languages`.`language`, `sch_settings`.`attendence_type`, `sch_settings`.`address`, `sch_settings`.`dise_code`, `sch_settings`.`date_format`, `sch_settings`.`currency`, `sch_settings`.`currency_place`, `sch_settings`.`start_month`, `sch_settings`.`start_week`, `sch_settings`.`session_id`, `sch_settings`.`fee_due_days`, `sch_settings`.`image`, `sch_settings`.`theme`, `sessions`.`session`, `sch_settings`.`online_admission`, `sch_settings`.`is_duplicate_fees_invoice`, `sch_settings`.`is_student_house`, `sch_settings`.`is_blood_group`, `sch_settings`.`admin_logo`, `sch_settings`.`admin_small_logo`, `sch_settings`.`mobile_api_url`, `sch_settings`.`app_primary_color_code`, `sch_settings`.`app_secondary_color_code`, `sch_settings`.`app_logo`, `sch_settings`.`student_profile_edit`, `sch_settings`.`staff_barcode`, `sch_settings`.`student_barcode`, `languages`.`is_rtl`, `sch_settings`.`student_panel_login`, `sch_settings`.`parent_panel_login`, `sch_settings`.`currency_format`, `sch_settings`.`exam_result`, `sch_settings`.`base_url`, `sch_settings`.`folder_path`, `currencies`.`symbol` as `currency_symbol`, `currencies`.`base_price`, `currencies`.`short_name` as `currency`, `sch_settings`.`online_admission_application_form`, `currencies`.`id` as `currency_id`, `sch_settings`.`admin_login_page_background`, `sch_settings`.`user_login_page_background`, `sch_settings`.`low_attendance_limit`, `sch_settings`.`saas_key`, `sch_settings`.`front_side_whatsapp`, `sch_settings`.`front_side_whatsapp_mobile`, `sch_settings`.`front_side_whatsapp_from`, `sch_settings`.`front_side_whatsapp_to`, `sch_settings`.`admin_panel_whatsapp`, `sch_settings`.`admin_panel_whatsapp_mobile`, `sch_settings`.`admin_panel_whatsapp_from`, `sch_settings`.`admin_panel_whatsapp_to`, `sch_settings`.`student_panel_whatsapp`, `sch_settings`.`student_panel_whatsapp_mobile`, `sch_settings`.`student_panel_whatsapp_from`, `sch_settings`.`student_panel_whatsapp_to`, `sch_settings`.`sch_name_secondary`, `sch_settings`.`sch_recog_secondary`, `sch_settings`.`sch_udise_secondary`
FROM `sch_settings`
JOIN `sessions` ON `sessions`.`id` = `sch_settings`.`session_id`
JOIN `languages` ON `languages`.`id` = `sch_settings`.`lang_id`
JOIN `currencies` ON `currencies`.`id` = `sch_settings`.`currency`
ORDER BY `sch_settings`.`id`
ERROR - 2025-06-18 05:00:20 --> Query error: Table 'testfinal.sch_settings' doesn't exist - Invalid query: SELECT `sch_settings`.`lastname`, `sch_settings`.`certificate_logo`, `sch_settings`.`middlename`, `sch_settings`.`id`, `sch_settings`.`lang_id`, `sch_settings`.`languages`, `sch_settings`.`class_teacher`, `sch_settings`.`cron_secret_key`, `sch_settings`.`timezone`, `sch_settings`.`superadmin_restriction`, `sch_settings`.`student_timeline`, `sch_settings`.`name`, `sch_settings`.`email`, `sch_settings`.`biometric`, `sch_settings`.`biometric_device`, `sch_settings`.`time_format`, `sch_settings`.`phone`, `languages`.`language`, `sch_settings`.`attendence_type`, `sch_settings`.`address`, `sch_settings`.`dise_code`, `sch_settings`.`date_format`, `sch_settings`.`currency`, `sch_settings`.`currency_place`, `sch_settings`.`start_month`, `sch_settings`.`start_week`, `sch_settings`.`session_id`, `sch_settings`.`fee_due_days`, `sch_settings`.`image`, `sch_settings`.`theme`, `sessions`.`session`, `sch_settings`.`online_admission`, `sch_settings`.`is_duplicate_fees_invoice`, `sch_settings`.`is_student_house`, `sch_settings`.`is_blood_group`, `sch_settings`.`admin_logo`, `sch_settings`.`admin_small_logo`, `sch_settings`.`mobile_api_url`, `sch_settings`.`app_primary_color_code`, `sch_settings`.`app_secondary_color_code`, `sch_settings`.`app_logo`, `sch_settings`.`student_profile_edit`, `sch_settings`.`staff_barcode`, `sch_settings`.`student_barcode`, `languages`.`is_rtl`, `sch_settings`.`student_panel_login`, `sch_settings`.`parent_panel_login`, `sch_settings`.`currency_format`, `sch_settings`.`exam_result`, `sch_settings`.`base_url`, `sch_settings`.`folder_path`, `currencies`.`symbol` as `currency_symbol`, `currencies`.`base_price`, `currencies`.`short_name` as `currency`, `sch_settings`.`online_admission_application_form`, `currencies`.`id` as `currency_id`, `sch_settings`.`admin_login_page_background`, `sch_settings`.`user_login_page_background`, `sch_settings`.`low_attendance_limit`, `sch_settings`.`saas_key`, `sch_settings`.`front_side_whatsapp`, `sch_settings`.`front_side_whatsapp_mobile`, `sch_settings`.`front_side_whatsapp_from`, `sch_settings`.`front_side_whatsapp_to`, `sch_settings`.`admin_panel_whatsapp`, `sch_settings`.`admin_panel_whatsapp_mobile`, `sch_settings`.`admin_panel_whatsapp_from`, `sch_settings`.`admin_panel_whatsapp_to`, `sch_settings`.`student_panel_whatsapp`, `sch_settings`.`student_panel_whatsapp_mobile`, `sch_settings`.`student_panel_whatsapp_from`, `sch_settings`.`student_panel_whatsapp_to`, `sch_settings`.`sch_name_secondary`, `sch_settings`.`sch_recog_secondary`, `sch_settings`.`sch_udise_secondary`
FROM `sch_settings`
JOIN `sessions` ON `sessions`.`id` = `sch_settings`.`session_id`
JOIN `languages` ON `languages`.`id` = `sch_settings`.`lang_id`
JOIN `currencies` ON `currencies`.`id` = `sch_settings`.`currency`
ORDER BY `sch_settings`.`id`
ERROR - 2025-06-18 05:00:30 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 136
ERROR - 2025-06-18 05:00:30 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 143
ERROR - 2025-06-18 05:00:30 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 136
ERROR - 2025-06-18 05:00:30 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 143
ERROR - 2025-06-18 05:00:30 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 136
ERROR - 2025-06-18 05:00:30 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 143
ERROR - 2025-06-18 05:00:30 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 136
ERROR - 2025-06-18 05:00:30 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 143
ERROR - 2025-06-18 05:00:30 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/admin/language/languageSwitcher.php 17
ERROR - 2025-06-18 05:00:30 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/setting/settingList.php 314
ERROR - 2025-06-18 05:00:30 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 136
ERROR - 2025-06-18 05:00:30 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 143
ERROR - 2025-06-18 05:00:31 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/core/MY_Controller.php 280
ERROR - 2025-06-18 05:00:31 --> Could not find the language line "thanks_for_contacting_us"
ERROR - 2025-06-18 05:00:31 --> Could not find the language line "enter_your_name"
ERROR - 2025-06-18 05:00:31 --> Could not find the language line "enter_your_email"
ERROR - 2025-06-18 05:00:31 --> Could not find the language line "enter_subject"
ERROR - 2025-06-18 05:00:31 --> Could not find the language line "enter_description"
ERROR - 2025-06-18 05:00:31 --> Could not find the language line "thank_you_for_your_complain"
ERROR - 2025-06-18 05:00:31 --> Could not find the language line "enter_your_name"
ERROR - 2025-06-18 05:00:31 --> Could not find the language line "enter_your_email"
ERROR - 2025-06-18 05:00:31 --> Could not find the language line "enter_contact_number"
ERROR - 2025-06-18 05:00:31 --> Could not find the language line "enter_description"
ERROR - 2025-06-18 05:00:31 --> Could not find the language line "basic_system"
ERROR - 2025-06-18 05:00:31 --> Could not find the language line "school_grade_system"
ERROR - 2025-06-18 05:00:31 --> Could not find the language line "coll_grade_system"
ERROR - 2025-06-18 05:00:31 --> Could not find the language line "gpa_grading_system"
ERROR - 2025-06-18 05:00:31 --> Could not find the language line "average_passing"
ERROR - 2025-06-18 05:00:31 --> Could not find the language line "single_choice"
ERROR - 2025-06-18 05:00:31 --> Could not find the language line "multiple_choice"
ERROR - 2025-06-18 05:00:31 --> Could not find the language line "true_false"
ERROR - 2025-06-18 05:00:31 --> Could not find the language line "descriptive"
ERROR - 2025-06-18 05:00:31 --> Could not find the language line "low"
ERROR - 2025-06-18 05:00:31 --> Could not find the language line "medium"
ERROR - 2025-06-18 05:00:31 --> Could not find the language line "high"
ERROR - 2025-06-18 05:00:31 --> Could not find the language line "true"
ERROR - 2025-06-18 05:00:31 --> Could not find the language line "false"
ERROR - 2025-06-18 05:00:31 --> Could not find the language line "sms"
ERROR - 2025-06-18 05:00:31 --> Could not find the language line "mobile_app"
ERROR - 2025-06-18 05:00:31 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 136
ERROR - 2025-06-18 05:00:31 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 143
ERROR - 2025-06-18 05:00:31 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 136
ERROR - 2025-06-18 05:00:31 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 143
ERROR - 2025-06-18 05:00:31 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 136
ERROR - 2025-06-18 05:00:31 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 143
ERROR - 2025-06-18 05:00:31 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/core/MY_Controller.php 280
ERROR - 2025-06-18 05:00:31 --> Could not find the language line "thanks_for_contacting_us"
ERROR - 2025-06-18 05:00:31 --> Could not find the language line "enter_your_name"
ERROR - 2025-06-18 05:00:31 --> Could not find the language line "enter_your_email"
ERROR - 2025-06-18 05:00:31 --> Could not find the language line "enter_subject"
ERROR - 2025-06-18 05:00:31 --> Could not find the language line "enter_description"
ERROR - 2025-06-18 05:00:31 --> Could not find the language line "thank_you_for_your_complain"
ERROR - 2025-06-18 05:00:31 --> Could not find the language line "enter_your_name"
ERROR - 2025-06-18 05:00:31 --> Could not find the language line "enter_your_email"
ERROR - 2025-06-18 05:00:31 --> Could not find the language line "enter_contact_number"
ERROR - 2025-06-18 05:00:31 --> Could not find the language line "enter_description"
ERROR - 2025-06-18 05:00:31 --> Could not find the language line "basic_system"
ERROR - 2025-06-18 05:00:31 --> Could not find the language line "school_grade_system"
ERROR - 2025-06-18 05:00:31 --> Could not find the language line "coll_grade_system"
ERROR - 2025-06-18 05:00:31 --> Could not find the language line "gpa_grading_system"
ERROR - 2025-06-18 05:00:31 --> Could not find the language line "average_passing"
ERROR - 2025-06-18 05:00:31 --> Could not find the language line "single_choice"
ERROR - 2025-06-18 05:00:31 --> Could not find the language line "multiple_choice"
ERROR - 2025-06-18 05:00:31 --> Could not find the language line "true_false"
ERROR - 2025-06-18 05:00:31 --> Could not find the language line "descriptive"
ERROR - 2025-06-18 05:00:31 --> Could not find the language line "low"
ERROR - 2025-06-18 05:00:31 --> Could not find the language line "medium"
ERROR - 2025-06-18 05:00:31 --> Could not find the language line "high"
ERROR - 2025-06-18 05:00:31 --> Could not find the language line "true"
ERROR - 2025-06-18 05:00:31 --> Could not find the language line "false"
ERROR - 2025-06-18 05:00:31 --> Could not find the language line "sms"
ERROR - 2025-06-18 05:00:31 --> Could not find the language line "mobile_app"
ERROR - 2025-06-18 05:00:31 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 136
ERROR - 2025-06-18 05:00:31 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 143
ERROR - 2025-06-18 05:00:31 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 136
ERROR - 2025-06-18 05:00:31 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 143
ERROR - 2025-06-18 05:00:31 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 136
ERROR - 2025-06-18 05:00:31 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 143
ERROR - 2025-06-18 05:00:31 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 136
ERROR - 2025-06-18 05:00:31 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 143
ERROR - 2025-06-18 05:00:31 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 136
ERROR - 2025-06-18 05:00:31 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 143
ERROR - 2025-06-18 05:00:31 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 136
ERROR - 2025-06-18 05:00:31 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 143
ERROR - 2025-06-18 05:00:31 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 136
ERROR - 2025-06-18 05:00:31 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 143
ERROR - 2025-06-18 05:00:31 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/admin/language/languageSwitcher.php 17
ERROR - 2025-06-18 05:00:31 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/setting/settingList.php 314
ERROR - 2025-06-18 05:00:31 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 136
ERROR - 2025-06-18 05:00:31 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 143
ERROR - 2025-06-18 05:00:32 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/core/MY_Controller.php 280
ERROR - 2025-06-18 05:00:32 --> Could not find the language line "thanks_for_contacting_us"
ERROR - 2025-06-18 05:00:32 --> Could not find the language line "enter_your_name"
ERROR - 2025-06-18 05:00:32 --> Could not find the language line "enter_your_email"
ERROR - 2025-06-18 05:00:32 --> Could not find the language line "enter_subject"
ERROR - 2025-06-18 05:00:32 --> Could not find the language line "enter_description"
ERROR - 2025-06-18 05:00:32 --> Could not find the language line "thank_you_for_your_complain"
ERROR - 2025-06-18 05:00:32 --> Could not find the language line "enter_your_name"
ERROR - 2025-06-18 05:00:32 --> Could not find the language line "enter_your_email"
ERROR - 2025-06-18 05:00:32 --> Could not find the language line "enter_contact_number"
ERROR - 2025-06-18 05:00:32 --> Could not find the language line "enter_description"
ERROR - 2025-06-18 05:00:32 --> Could not find the language line "basic_system"
ERROR - 2025-06-18 05:00:32 --> Could not find the language line "school_grade_system"
ERROR - 2025-06-18 05:00:32 --> Could not find the language line "coll_grade_system"
ERROR - 2025-06-18 05:00:32 --> Could not find the language line "gpa_grading_system"
ERROR - 2025-06-18 05:00:32 --> Could not find the language line "average_passing"
ERROR - 2025-06-18 05:00:32 --> Could not find the language line "single_choice"
ERROR - 2025-06-18 05:00:32 --> Could not find the language line "multiple_choice"
ERROR - 2025-06-18 05:00:32 --> Could not find the language line "true_false"
ERROR - 2025-06-18 05:00:32 --> Could not find the language line "descriptive"
ERROR - 2025-06-18 05:00:32 --> Could not find the language line "low"
ERROR - 2025-06-18 05:00:32 --> Could not find the language line "medium"
ERROR - 2025-06-18 05:00:32 --> Could not find the language line "high"
ERROR - 2025-06-18 05:00:32 --> Could not find the language line "true"
ERROR - 2025-06-18 05:00:32 --> Could not find the language line "false"
ERROR - 2025-06-18 05:00:32 --> Could not find the language line "sms"
ERROR - 2025-06-18 05:00:32 --> Could not find the language line "mobile_app"
ERROR - 2025-06-18 05:00:32 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 136
ERROR - 2025-06-18 05:00:32 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 143
ERROR - 2025-06-18 05:00:32 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 136
ERROR - 2025-06-18 05:00:32 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 143
ERROR - 2025-06-18 05:00:32 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 136
ERROR - 2025-06-18 05:00:32 --> Severity: Warning --> Creating default object from empty value /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Setting_model.php 143
ERROR - 2025-06-18 10:31:16 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/setting/settingList.php 314
ERROR - 2025-06-18 10:31:17 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/setting/settingList.php 314
ERROR - 2025-06-18 10:31:21 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/setting/settingList.php 314
ERROR - 2025-06-18 10:31:22 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/setting/settingList.php 314
ERROR - 2025-06-18 10:31:23 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/core/MY_Controller.php 42
ERROR - 2025-06-18 10:31:24 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/core/MY_Controller.php 42
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "single_choice"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "multiple_choice"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "true_false"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "descriptive"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "low"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "medium"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "high"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "true"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "false"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "sms"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "mobile_app"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "basic_system"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "school_grade_system"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "coll_grade_system"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "gpa_grading_system"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "average_passing"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "june"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "july"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "august"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "september"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "october"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "november"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "december"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "january"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "february"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "march"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "april"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "may"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "toggle_navigation"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "search_by_student_name"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "currency"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "language"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "calendar"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "task"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "today_you_have"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "pending_task"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "view_all"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "chat"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "my_profile"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "profile"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "change_password"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "password"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "logout"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "search_by_student_name"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "current_session"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "quick_links"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "academics"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "class_timetable"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "teachers_timetable"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "assign_class_teacher"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "promote_students"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "subject_group"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "subjects"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "class"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "sections"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "alumni"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "manage_alumini"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "events"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "formalstudent"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "annual_calendar"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "annual_calendar"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "holiday_type"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "attendance"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "student_attendance"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "approve_leave"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "attendance_by_date"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "behaviour_records"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "setting"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "cbse_exam"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "setting"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "certificate"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "student_certificate"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "generate_certificate"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "student_id_card"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "generate_id_card"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "staff_id_card"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "generate_staff_id_card"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "genralCertificate"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "communicate"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "notice_board"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "send_email"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "send_sms"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "email_sms_log"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "schedule_email_sms_log"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "login_credentials_send"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "email_template"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "sms_template"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "download_center"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "upload_content"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "content_share_list"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "content_type"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "video_tutorial"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "examinations"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "exam_group"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "exam_schedule"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "exam_result"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "design_admit_card"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "print_admit_card"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "design_marksheet"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "print_marksheet"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "marks_grade"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "marks_division"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "expenses"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "add_expense"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "search_expense"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "expense_head"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "fees_collection"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "collect_fees"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "offline_bank_payments"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "search_fees_payment"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "search_due_fees"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "fees_master"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "fees_group"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "fees_type"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "fees_discount"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "fees_carry_forward"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "fees_reminder"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "front_cms"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "event"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "gallery"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "news"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "media_manager"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "pages"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "menus"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "banner_images"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "front_office"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "admission_enquiry"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "visitor_book"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "phone_call_log"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "postal_dispatch"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "postal_receive"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "complain"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "setup_front_office"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "gmeet_live_classes"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "setting"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "homework"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "add_homework"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "hostel"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "hostel_rooms"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "room_type"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "hostel"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "human_resource"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "staff_directory"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "staff_attendance"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "payroll"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "approve_leave_request"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "apply_leave"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "leave_type"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "teachers_rating"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "department"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "designation"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "disabled_staff"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "income"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "add_income"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "search_income"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "income_head"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "inventory"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "issue_item"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "add_item_stock"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "add_item"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "item_category"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "item_store"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "item_supplier"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "lesson_plan"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "copy_old_lesson"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "manage_lesson_plan"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "manage_syllabus_status"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "lesson"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "topic"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "library"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "book_list"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "issue_return"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "add_student"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "add_staff_member"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "multi_branch"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "overview"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "report"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "setting"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "online_course"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "online_course_question_bank"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "setting"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "online_examinations"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "online_exam"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "question_bank"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "qr_code_attendance"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "setting"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "reports"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "student_information"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "certificatecountlist"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "finance"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "attendance"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "examinations"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "online_examinations"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "lesson_plan"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "human_resource"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "homework"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "library"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "inventory"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "transport"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "hostel"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "alumni"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "user_log"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "audit_trail_report"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "student_cv"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "build_cv"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "download_cv"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "student_information"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "student_details"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "student_admission"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "online_admission"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "disabled_students"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "multi_class_student"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "bulk_delete"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "student_categories"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "student_house"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "disable_reason"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "studentidcards"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "system_setting"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "general_setting"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "session_setting"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "notification_setting"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "sms_setting"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "email_setting"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "payment_methods"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "print_headerfooter"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "front_cms_setting"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "certificatesetting"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "backup_restore"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "currency"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "users"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "custom_fields"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "system_fields"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "student_profile_update"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "online_admission"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "sidebar_menu"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "transport"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "fees_master"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "pickup_point"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "routes"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "vehicles"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "assign_vehicle"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "route_pickup_point"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "student_transport_fees"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "two_factor_authentication"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "setup_two_fa"
ERROR - 2025-06-18 10:31:24 --> Could not find the language line "setting"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "session_copy"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "front_office"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "admission_enquiry"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "visitor_book"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "phone_call_log"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "postal_dispatch"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "postal_receive"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "gatepass"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "complain"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "setup_front_office"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "student_information"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "student_details"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "student_admission"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "online_admission"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "disabled_students"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "multi_class_student"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "bulk_delete"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "student_categories"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "student_house"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "disable_reason"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "studentidcards"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "genaralRegister"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "fees_collection"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "collect_fees"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "offline_bank_payments"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "search_fees_payment"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "search_due_fees"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "fees_master"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "quick_fees"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "fees_group"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "fees_type"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "fees_discount"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "fees_carry_forward"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "fees_reminder"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "FeesRevertrequest"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "online_course"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "online_course"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "offline_payment"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "course_category"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "online_course_question_bank"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "online_course_report"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "setting"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "behaviour_records"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "assign_incident"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "incidents"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "reports"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "setting"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "two_factor_authentication"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "setup_two_fa"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "setting"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "multi_branch"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "overview"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "report"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "setting"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "academics"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "class_timetable"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "teachers_timetable"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "assign_class_teacher"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "assignteacher"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "promote_students"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "subject_group"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "subjects"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "class"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "sections"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "gmeet_live_classes"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "live_class"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "live_meeting"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "live_class_report"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "setting"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "live_meeting_report"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "income"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "add_income"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "search_income"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "income_head"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "expenses"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "add_expense"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "search_expense"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "expense_head"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "cbse_exam"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "exam"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "exam_schedule"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "print_marksheet"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "exam_grade"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "assign_observation"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "observation"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "observation_parameter"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "assessment"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "term"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "template"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "reports"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "setting"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "examinations"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "exam_group"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "exam_schedule"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "exam_result"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "design_admit_card"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "print_admit_card"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "design_marksheet"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "print_marksheet"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "marks_grade"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "marks_division"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "attendance"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "student_attendance"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "approve_leave"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "attendance_by_date"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "hostelattendance"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "qr_code_attendance"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "attendance"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "setting"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "online_examinations"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "online_exam"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "question_bank"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "lesson_plan"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "copy_old_lesson"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "manage_lesson_plan"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "manage_syllabus_status"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "lesson"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "topic"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "annual_calendar"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "annual_calendar"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "holiday_type"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "human_resource"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "staff_directory"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "staff_attendance"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "payroll"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "approve_leave_request"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "apply_leave"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "leave_type"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "teachers_rating"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "department"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "designation"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "disabled_staff"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "communicate"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "notice_board"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "send_email"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "send_sms"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "email_sms_log"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "schedule_email_sms_log"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "login_credentials_send"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "email_template"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "sms_template"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "download_center"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "upload_content"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "content_share_list"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "content_type"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "video_tutorial"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "homework"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "add_homework"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "daily_assignment"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "library"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "book_list"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "issue_return"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "add_student"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "add_staff_member"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "inventory"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "issue_item"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "add_item_stock"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "add_item"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "item_category"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "item_store"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "item_supplier"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "transport"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "fees_master"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "pickup_point"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "routes"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "vehicles"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "assign_vehicle"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "route_pickup_point"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "student_transport_fees"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "student_cv"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "build_cv"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "download_cv"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "hostel"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "hostel_rooms"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "room_type"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "hostel"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "certificate"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "student_certificate"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "generate_certificate"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "student_id_card"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "generate_id_card"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "staff_id_card"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "generate_staff_id_card"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "genralCertificate"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "entrycertificate"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "front_cms"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "event"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "gallery"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "news"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "media_manager"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "pages"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "menus"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "banner_images"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "alumni"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "manage_alumini"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "events"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "formalstudent"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "reports"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "student_information"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "certificatecountlist"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "finance"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "attendance"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "examinations"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "online_examinations"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "lesson_plan"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "human_resource"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "homework"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "library"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "inventory"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "transport"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "hostel"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "alumni"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "user_log"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "audit_trail_report"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "system_setting"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "general_setting"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "session_setting"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "notification_setting"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "sms_setting"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "email_setting"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "payment_methods"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "print_headerfooter"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "thermal_print"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "front_cms_setting"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "certificatesetting"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "roles_permissions"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "backup_restore"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "languages"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "currency"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "users"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "addons"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "modules"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "custom_fields"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "captcha_setting"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "system_fields"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "student_profile_update"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "online_admission"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "file_types"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "sidebar_menu"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "system_update"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "changeLog"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "status_change_successfully"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "fees_awaiting_payment"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "staff_approved_leave"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "student_approved_leave"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "converted_leads"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "staff_present_today"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "student_present_today"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "fees_collection_expenses_for"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "june"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "income"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "june"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "fees_collection_expenses_for_session"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "expense"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "june"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "fees_overview"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "unpaid"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "partial"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "paid"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "enquiry_overview"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "active"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "won"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "passive"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "lost"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "dead"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "library_overview"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "due_for_return"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "returned"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "issued_out_of"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "available_out_of"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "student_today_attendance"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "present"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "late"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "absent"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "half_day"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "monthly_fees_collection"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "monthly_expenses"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "student"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "student_head_count"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "add_new_event"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "event_title"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "description"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "event_from"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "event_to"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "event_color"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "event_type"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "public"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "private"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "all"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "protected"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "save"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "edit_event"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "event_title"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "description"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "event_from"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "event_to"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "event_color"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "event_type"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "public"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "private"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "all"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "protected"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "save"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "delete"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "current_session"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "please_wait"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "save"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "switch_branch"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "are_you_sure_want_to_delete"
ERROR - 2025-06-18 10:31:25 --> Could not find the language line "delete_message"
ERROR - 2025-06-18 10:31:26 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/core/MY_Controller.php 42
ERROR - 2025-06-18 10:31:26 --> Could not find the language line "single_choice"
ERROR - 2025-06-18 10:31:26 --> Could not find the language line "multiple_choice"
ERROR - 2025-06-18 10:31:26 --> Could not find the language line "true_false"
ERROR - 2025-06-18 10:31:26 --> Could not find the language line "descriptive"
ERROR - 2025-06-18 10:31:26 --> Could not find the language line "low"
ERROR - 2025-06-18 10:31:26 --> Could not find the language line "medium"
ERROR - 2025-06-18 10:31:26 --> Could not find the language line "high"
ERROR - 2025-06-18 10:31:26 --> Could not find the language line "true"
ERROR - 2025-06-18 10:31:26 --> Could not find the language line "false"
ERROR - 2025-06-18 10:31:26 --> Could not find the language line "sms"
ERROR - 2025-06-18 10:31:26 --> Could not find the language line "mobile_app"
ERROR - 2025-06-18 10:31:26 --> Could not find the language line "basic_system"
ERROR - 2025-06-18 10:31:26 --> Could not find the language line "school_grade_system"
ERROR - 2025-06-18 10:31:26 --> Could not find the language line "coll_grade_system"
ERROR - 2025-06-18 10:31:26 --> Could not find the language line "gpa_grading_system"
ERROR - 2025-06-18 10:31:26 --> Could not find the language line "average_passing"
ERROR - 2025-06-18 10:31:26 --> Could not find the language line "holiday"
ERROR - 2025-06-18 10:31:34 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/setting/settingList.php 314
ERROR - 2025-06-18 10:31:35 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/setting/settingList.php 314
ERROR - 2025-06-18 10:32:01 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/setting/settingList.php 314
ERROR - 2025-06-18 10:32:02 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/setting/settingList.php 314
ERROR - 2025-06-18 10:34:05 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 10:34:15 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 10:34:46 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 10:34:56 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 10:36:02 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/setting/settingList.php 314
ERROR - 2025-06-18 10:36:03 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/setting/settingList.php 314
ERROR - 2025-06-18 10:38:23 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 10:42:06 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 10:43:42 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 10:43:48 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 10:44:28 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 10:44:41 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 10:45:54 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 10:46:00 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 10:46:01 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 10:46:09 --> Severity: Warning --> move_uploaded_file(https://testbwale.dolittletech.co.in/uploads/student_documents/1341/1750223769-71702784768524b9992c33!001.jpg): failed to open stream: HTTP wrapper does not support writeable connections /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-06-18 10:46:09 --> Severity: Warning --> move_uploaded_file(): Unable to move '/tmp/phpsW3Maq' to 'https://testbwale.dolittletech.co.in/uploads/student_documents/1341/1750223769-71702784768524b9992c33!001.jpg' /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-06-18 10:46:09 --> Severity: Warning --> move_uploaded_file(https://testbwale.dolittletech.co.in/uploads/student_documents/1341/1750223769-92437406968524b9993cde!002.jpg): failed to open stream: HTTP wrapper does not support writeable connections /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-06-18 10:46:09 --> Severity: Warning --> move_uploaded_file(): Unable to move '/tmp/phpVzWRlU' to 'https://testbwale.dolittletech.co.in/uploads/student_documents/1341/1750223769-92437406968524b9993cde!002.jpg' /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-06-18 10:46:09 --> Severity: Warning --> move_uploaded_file(https://testbwale.dolittletech.co.in/uploads/student_documents/1341/1750223769-178186662668524b9994025!003.jpg): failed to open stream: HTTP wrapper does not support writeable connections /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-06-18 10:46:09 --> Severity: Warning --> move_uploaded_file(): Unable to move '/tmp/phpO7loID' to 'https://testbwale.dolittletech.co.in/uploads/student_documents/1341/1750223769-178186662668524b9994025!003.jpg' /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-06-18 10:46:09 --> Severity: Warning --> move_uploaded_file(https://testbwale.dolittletech.co.in/uploads/student_documents/1341/1750223769-101084777868524b99942bc!004.jpg): failed to open stream: HTTP wrapper does not support writeable connections /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-06-18 10:46:09 --> Severity: Warning --> move_uploaded_file(): Unable to move '/tmp/phpRNWVYb' to 'https://testbwale.dolittletech.co.in/uploads/student_documents/1341/1750223769-101084777868524b99942bc!004.jpg' /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-06-18 10:46:17 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 10:46:31 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 10:46:41 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 10:47:05 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 10:47:14 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 10:47:26 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 10:48:13 --> Could not find the language line "student_fee"
ERROR - 2025-06-18 10:48:14 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-18 10:48:54 --> Could not find the language line "student_fee"
ERROR - 2025-06-18 10:48:54 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-18 10:49:08 --> Could not find the language line "student_fee"
ERROR - 2025-06-18 10:49:08 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-18 10:49:12 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 10:51:07 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 10:51:31 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 10:51:55 --> Could not find the language line "student_fee"
ERROR - 2025-06-18 10:51:56 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-18 10:52:40 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 10:52:51 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 10:53:53 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 10:54:19 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 10:55:57 --> Could not find the language line "student_fee"
ERROR - 2025-06-18 10:55:57 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-18 10:56:17 --> Could not find the language line "student_fee"
ERROR - 2025-06-18 10:56:17 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-18 10:57:21 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 10:57:48 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 10:58:03 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 10:58:55 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 10:59:23 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 11:04:09 --> Could not find the language line "student_fee"
ERROR - 2025-06-18 11:04:09 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-18 11:04:59 --> Could not find the language line "student_fee"
ERROR - 2025-06-18 11:04:59 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-18 11:05:32 --> Could not find the language line "student_fee"
ERROR - 2025-06-18 11:05:33 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-18 11:08:58 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 11:09:14 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 11:10:53 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 11:11:00 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 11:11:45 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 11:11:52 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 11:12:04 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 11:14:05 --> Could not find the language line "student_fee"
ERROR - 2025-06-18 11:14:06 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-18 11:14:11 --> Could not find the language line "edit_print_logo"
ERROR - 2025-06-18 11:14:11 --> Could not find the language line "edit_print_logo"
ERROR - 2025-06-18 11:14:43 --> Could not find the language line "student_fee"
ERROR - 2025-06-18 11:14:44 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-18 11:15:29 --> Could not find the language line "student_fee"
ERROR - 2025-06-18 11:15:29 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-18 11:15:34 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 11:15:35 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 11:15:36 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 11:15:36 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 11:15:46 --> Could not find the language line "edit_print_logo"
ERROR - 2025-06-18 11:15:46 --> Could not find the language line "edit_print_logo"
ERROR - 2025-06-18 11:15:46 --> Could not find the language line "edit_print_logo"
ERROR - 2025-06-18 11:15:46 --> Could not find the language line "edit_print_logo"
ERROR - 2025-06-18 11:16:15 --> Could not find the language line "edit_print_logo"
ERROR - 2025-06-18 11:16:15 --> Could not find the language line "edit_print_logo"
ERROR - 2025-06-18 11:16:15 --> Could not find the language line "edit_print_logo"
ERROR - 2025-06-18 11:16:15 --> Could not find the language line "edit_print_logo"
ERROR - 2025-06-18 11:16:29 --> Severity: Warning --> move_uploaded_file(https://testbwale.dolittletech.co.in/./uploads/school_content/login_image/1750225589-271420297685252b544849!1 (3).jpg): failed to open stream: HTTP wrapper does not support writeable connections /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-06-18 11:16:29 --> Severity: Warning --> move_uploaded_file(): Unable to move '/tmp/phpARZGWg' to 'https://testbwale.dolittletech.co.in/./uploads/school_content/login_image/1750225589-271420297685252b544849!1 (3).jpg' /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-06-18 11:16:29 --> Could not find the language line "edit_print_logo"
ERROR - 2025-06-18 11:16:29 --> Could not find the language line "edit_print_logo"
ERROR - 2025-06-18 11:16:29 --> Could not find the language line "edit_print_logo"
ERROR - 2025-06-18 11:16:29 --> Could not find the language line "edit_print_logo"
ERROR - 2025-06-18 11:16:37 --> Could not find the language line "edit_print_logo"
ERROR - 2025-06-18 11:16:37 --> Could not find the language line "edit_print_logo"
ERROR - 2025-06-18 11:16:37 --> Could not find the language line "edit_print_logo"
ERROR - 2025-06-18 11:16:37 --> Could not find the language line "edit_print_logo"
ERROR - 2025-06-18 11:17:54 --> Could not find the language line "edit_print_logo"
ERROR - 2025-06-18 11:17:54 --> Could not find the language line "edit_print_logo"
ERROR - 2025-06-18 11:17:54 --> Could not find the language line "edit_print_logo"
ERROR - 2025-06-18 11:17:54 --> Could not find the language line "edit_print_logo"
ERROR - 2025-06-18 11:18:20 --> Could not find the language line "edit_print_logo"
ERROR - 2025-06-18 11:18:20 --> Could not find the language line "edit_print_logo"
ERROR - 2025-06-18 11:18:20 --> Could not find the language line "edit_print_logo"
ERROR - 2025-06-18 11:18:20 --> Could not find the language line "edit_print_logo"
ERROR - 2025-06-18 11:18:23 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/core/MY_Controller.php 42
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "single_choice"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "multiple_choice"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "true_false"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "descriptive"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "low"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "medium"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "high"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "true"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "false"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "sms"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "mobile_app"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "basic_system"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "school_grade_system"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "coll_grade_system"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "gpa_grading_system"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "average_passing"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "june"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "july"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "august"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "september"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "october"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "november"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "december"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "january"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "february"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "march"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "april"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "may"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "toggle_navigation"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "search_by_student_name"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "currency"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "language"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "calendar"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "task"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "today_you_have"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "pending_task"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "view_all"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "chat"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "my_profile"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "profile"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "change_password"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "password"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "logout"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "search_by_student_name"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "current_session"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "quick_links"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "academics"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "class_timetable"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "teachers_timetable"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "assign_class_teacher"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "promote_students"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "subject_group"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "subjects"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "class"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "sections"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "alumni"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "manage_alumini"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "events"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "formalstudent"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "annual_calendar"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "annual_calendar"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "holiday_type"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "attendance"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "student_attendance"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "approve_leave"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "attendance_by_date"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "behaviour_records"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "setting"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "cbse_exam"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "setting"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "certificate"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "student_certificate"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "generate_certificate"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "student_id_card"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "generate_id_card"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "staff_id_card"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "generate_staff_id_card"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "genralCertificate"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "communicate"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "notice_board"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "send_email"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "send_sms"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "email_sms_log"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "schedule_email_sms_log"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "login_credentials_send"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "email_template"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "sms_template"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "download_center"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "upload_content"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "content_share_list"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "content_type"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "video_tutorial"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "examinations"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "exam_group"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "exam_schedule"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "exam_result"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "design_admit_card"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "print_admit_card"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "design_marksheet"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "print_marksheet"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "marks_grade"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "marks_division"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "expenses"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "add_expense"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "search_expense"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "expense_head"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "fees_collection"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "collect_fees"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "offline_bank_payments"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "search_fees_payment"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "search_due_fees"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "fees_master"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "fees_group"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "fees_type"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "fees_discount"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "fees_carry_forward"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "fees_reminder"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "front_cms"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "event"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "gallery"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "news"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "media_manager"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "pages"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "menus"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "banner_images"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "front_office"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "admission_enquiry"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "visitor_book"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "phone_call_log"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "postal_dispatch"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "postal_receive"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "complain"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "setup_front_office"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "gmeet_live_classes"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "setting"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "homework"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "add_homework"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "hostel"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "hostel_rooms"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "room_type"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "hostel"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "human_resource"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "staff_directory"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "staff_attendance"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "payroll"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "approve_leave_request"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "apply_leave"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "leave_type"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "teachers_rating"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "department"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "designation"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "disabled_staff"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "income"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "add_income"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "search_income"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "income_head"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "inventory"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "issue_item"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "add_item_stock"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "add_item"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "item_category"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "item_store"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "item_supplier"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "lesson_plan"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "copy_old_lesson"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "manage_lesson_plan"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "manage_syllabus_status"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "lesson"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "topic"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "library"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "book_list"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "issue_return"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "add_student"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "add_staff_member"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "multi_branch"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "overview"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "report"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "setting"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "online_course"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "online_course_question_bank"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "setting"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "online_examinations"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "online_exam"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "question_bank"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "qr_code_attendance"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "setting"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "reports"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "student_information"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "certificatecountlist"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "finance"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "attendance"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "examinations"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "online_examinations"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "lesson_plan"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "human_resource"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "homework"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "library"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "inventory"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "transport"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "hostel"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "alumni"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "user_log"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "audit_trail_report"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "student_cv"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "build_cv"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "download_cv"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "student_information"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "student_details"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "student_admission"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "online_admission"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "disabled_students"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "multi_class_student"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "bulk_delete"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "student_categories"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "student_house"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "disable_reason"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "studentidcards"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "system_setting"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "general_setting"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "session_setting"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "notification_setting"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "sms_setting"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "email_setting"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "payment_methods"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "print_headerfooter"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "front_cms_setting"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "certificatesetting"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "backup_restore"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "currency"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "users"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "custom_fields"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "system_fields"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "student_profile_update"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "online_admission"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "sidebar_menu"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "transport"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "fees_master"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "pickup_point"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "routes"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "vehicles"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "assign_vehicle"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "route_pickup_point"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "student_transport_fees"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "two_factor_authentication"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "setup_two_fa"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "setting"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "session_copy"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "front_office"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "admission_enquiry"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "visitor_book"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "phone_call_log"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "postal_dispatch"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "postal_receive"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "gatepass"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "complain"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "setup_front_office"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "student_information"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "student_details"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "student_admission"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "online_admission"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "disabled_students"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "multi_class_student"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "bulk_delete"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "student_categories"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "student_house"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "disable_reason"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "studentidcards"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "genaralRegister"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "fees_collection"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "collect_fees"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "offline_bank_payments"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "search_fees_payment"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "search_due_fees"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "fees_master"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "quick_fees"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "fees_group"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "fees_type"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "fees_discount"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "fees_carry_forward"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "fees_reminder"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "FeesRevertrequest"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "online_course"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "online_course"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "offline_payment"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "course_category"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "online_course_question_bank"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "online_course_report"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "setting"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "behaviour_records"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "assign_incident"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "incidents"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "reports"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "setting"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "two_factor_authentication"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "setup_two_fa"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "setting"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "multi_branch"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "overview"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "report"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "setting"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "academics"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "class_timetable"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "teachers_timetable"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "assign_class_teacher"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "assignteacher"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "promote_students"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "subject_group"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "subjects"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "class"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "sections"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "gmeet_live_classes"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "live_class"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "live_meeting"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "live_class_report"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "setting"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "live_meeting_report"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "income"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "add_income"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "search_income"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "income_head"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "expenses"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "add_expense"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "search_expense"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "expense_head"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "cbse_exam"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "exam"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "exam_schedule"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "print_marksheet"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "exam_grade"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "assign_observation"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "observation"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "observation_parameter"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "assessment"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "term"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "template"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "reports"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "setting"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "examinations"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "exam_group"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "exam_schedule"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "exam_result"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "design_admit_card"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "print_admit_card"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "design_marksheet"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "print_marksheet"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "marks_grade"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "marks_division"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "attendance"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "student_attendance"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "approve_leave"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "attendance_by_date"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "hostelattendance"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "qr_code_attendance"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "attendance"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "setting"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "online_examinations"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "online_exam"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "question_bank"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "lesson_plan"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "copy_old_lesson"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "manage_lesson_plan"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "manage_syllabus_status"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "lesson"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "topic"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "annual_calendar"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "annual_calendar"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "holiday_type"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "human_resource"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "staff_directory"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "staff_attendance"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "payroll"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "approve_leave_request"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "apply_leave"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "leave_type"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "teachers_rating"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "department"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "designation"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "disabled_staff"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "communicate"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "notice_board"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "send_email"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "send_sms"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "email_sms_log"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "schedule_email_sms_log"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "login_credentials_send"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "email_template"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "sms_template"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "download_center"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "upload_content"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "content_share_list"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "content_type"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "video_tutorial"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "homework"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "add_homework"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "daily_assignment"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "library"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "book_list"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "issue_return"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "add_student"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "add_staff_member"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "inventory"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "issue_item"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "add_item_stock"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "add_item"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "item_category"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "item_store"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "item_supplier"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "transport"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "fees_master"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "pickup_point"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "routes"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "vehicles"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "assign_vehicle"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "route_pickup_point"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "student_transport_fees"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "student_cv"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "build_cv"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "download_cv"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "hostel"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "hostel_rooms"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "room_type"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "hostel"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "certificate"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "student_certificate"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "generate_certificate"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "student_id_card"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "generate_id_card"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "staff_id_card"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "generate_staff_id_card"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "genralCertificate"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "entrycertificate"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "front_cms"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "event"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "gallery"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "news"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "media_manager"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "pages"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "menus"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "banner_images"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "alumni"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "manage_alumini"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "events"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "formalstudent"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "reports"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "student_information"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "certificatecountlist"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "finance"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "attendance"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "examinations"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "online_examinations"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "lesson_plan"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "human_resource"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "homework"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "library"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "inventory"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "transport"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "hostel"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "alumni"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "user_log"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "audit_trail_report"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "system_setting"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "general_setting"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "session_setting"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "notification_setting"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "sms_setting"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "email_setting"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "payment_methods"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "print_headerfooter"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "thermal_print"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "front_cms_setting"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "certificatesetting"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "roles_permissions"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "backup_restore"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "languages"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "currency"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "users"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "addons"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "modules"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "custom_fields"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "captcha_setting"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "system_fields"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "student_profile_update"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "online_admission"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "file_types"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "sidebar_menu"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "system_update"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "changeLog"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "status_change_successfully"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "fees_awaiting_payment"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "staff_approved_leave"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "student_approved_leave"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "converted_leads"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "staff_present_today"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "student_present_today"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "fees_collection_expenses_for"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "june"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "income"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "june"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "fees_collection_expenses_for_session"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "expense"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "june"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "fees_overview"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "unpaid"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "partial"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "paid"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "enquiry_overview"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "active"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "won"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "passive"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "lost"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "dead"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "library_overview"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "due_for_return"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "returned"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "issued_out_of"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "available_out_of"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "student_today_attendance"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "present"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "late"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "absent"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "half_day"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "monthly_fees_collection"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "monthly_expenses"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "student"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "student_head_count"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "add_new_event"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "event_title"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "description"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "event_from"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "event_to"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "event_color"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "event_type"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "public"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "private"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "all"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "protected"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "save"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "edit_event"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "event_title"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "description"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "event_from"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "event_to"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "event_color"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "event_type"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "public"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "private"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "all"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "protected"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "save"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "delete"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "current_session"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "please_wait"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "save"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "switch_branch"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "are_you_sure_want_to_delete"
ERROR - 2025-06-18 11:18:23 --> Could not find the language line "delete_message"
ERROR - 2025-06-18 11:18:24 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/core/MY_Controller.php 42
ERROR - 2025-06-18 11:18:24 --> Could not find the language line "single_choice"
ERROR - 2025-06-18 11:18:24 --> Could not find the language line "multiple_choice"
ERROR - 2025-06-18 11:18:24 --> Could not find the language line "true_false"
ERROR - 2025-06-18 11:18:24 --> Could not find the language line "descriptive"
ERROR - 2025-06-18 11:18:24 --> Could not find the language line "low"
ERROR - 2025-06-18 11:18:24 --> Could not find the language line "medium"
ERROR - 2025-06-18 11:18:24 --> Could not find the language line "high"
ERROR - 2025-06-18 11:18:24 --> Could not find the language line "true"
ERROR - 2025-06-18 11:18:24 --> Could not find the language line "false"
ERROR - 2025-06-18 11:18:24 --> Could not find the language line "sms"
ERROR - 2025-06-18 11:18:24 --> Could not find the language line "mobile_app"
ERROR - 2025-06-18 11:18:24 --> Could not find the language line "basic_system"
ERROR - 2025-06-18 11:18:24 --> Could not find the language line "school_grade_system"
ERROR - 2025-06-18 11:18:24 --> Could not find the language line "coll_grade_system"
ERROR - 2025-06-18 11:18:24 --> Could not find the language line "gpa_grading_system"
ERROR - 2025-06-18 11:18:24 --> Could not find the language line "average_passing"
ERROR - 2025-06-18 11:18:24 --> Could not find the language line "holiday"
ERROR - 2025-06-18 11:18:34 --> Severity: Warning --> move_uploaded_file(https://testbwale.dolittletech.co.in/./uploads/school_content/login_image/1750225714-1251777370685253325abf0!WhatsApp Image 2025-06-17 at 2.30.36 PM.jpeg): failed to open stream: HTTP wrapper does not support writeable connections /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-06-18 11:18:34 --> Severity: Warning --> move_uploaded_file(): Unable to move '/tmp/phpFltZxn' to 'https://testbwale.dolittletech.co.in/./uploads/school_content/login_image/1750225714-1251777370685253325abf0!WhatsApp Image 2025-06-17 at 2.30.36 PM.jpeg' /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-06-18 11:18:34 --> Could not find the language line "edit_print_logo"
ERROR - 2025-06-18 11:18:34 --> Could not find the language line "edit_print_logo"
ERROR - 2025-06-18 11:18:34 --> Could not find the language line "edit_print_logo"
ERROR - 2025-06-18 11:18:34 --> Could not find the language line "edit_print_logo"
ERROR - 2025-06-18 11:19:20 --> Severity: Warning --> move_uploaded_file(https://testbwale.dolittletech.co.in/./uploads/school_content/login_image/1750225760-13960119406852536081366!WhatsApp Image 2025-06-17 at 2.30.36 PM.jpeg): failed to open stream: HTTP wrapper does not support writeable connections /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-06-18 11:19:20 --> Severity: Warning --> move_uploaded_file(): Unable to move '/tmp/phpzqp6JZ' to 'https://testbwale.dolittletech.co.in/./uploads/school_content/login_image/1750225760-13960119406852536081366!WhatsApp Image 2025-06-17 at 2.30.36 PM.jpeg' /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-06-18 11:19:21 --> Could not find the language line "edit_print_logo"
ERROR - 2025-06-18 11:19:21 --> Could not find the language line "edit_print_logo"
ERROR - 2025-06-18 11:19:21 --> Could not find the language line "edit_print_logo"
ERROR - 2025-06-18 11:19:21 --> Could not find the language line "edit_print_logo"
ERROR - 2025-06-18 11:19:32 --> Could not find the language line "edit_print_logo"
ERROR - 2025-06-18 11:19:32 --> Could not find the language line "edit_print_logo"
ERROR - 2025-06-18 11:19:32 --> Could not find the language line "edit_print_logo"
ERROR - 2025-06-18 11:19:32 --> Could not find the language line "edit_print_logo"
ERROR - 2025-06-18 11:19:55 --> Could not find the language line "edit_print_logo"
ERROR - 2025-06-18 11:19:55 --> Could not find the language line "edit_print_logo"
ERROR - 2025-06-18 11:19:55 --> Could not find the language line "edit_print_logo"
ERROR - 2025-06-18 11:19:55 --> Could not find the language line "edit_print_logo"
ERROR - 2025-06-18 11:23:50 --> Severity: Warning --> Invalid argument supplied for foreach() /home/sexgaaop/testbwale.dolittletech.co.in/application/core/MY_Controller.php 42
ERROR - 2025-06-18 11:23:50 --> Could not find the language line "single_choice"
ERROR - 2025-06-18 11:23:50 --> Could not find the language line "multiple_choice"
ERROR - 2025-06-18 11:23:50 --> Could not find the language line "true_false"
ERROR - 2025-06-18 11:23:50 --> Could not find the language line "descriptive"
ERROR - 2025-06-18 11:23:50 --> Could not find the language line "low"
ERROR - 2025-06-18 11:23:50 --> Could not find the language line "medium"
ERROR - 2025-06-18 11:23:50 --> Could not find the language line "high"
ERROR - 2025-06-18 11:23:50 --> Could not find the language line "true"
ERROR - 2025-06-18 11:23:50 --> Could not find the language line "false"
ERROR - 2025-06-18 11:23:50 --> Could not find the language line "sms"
ERROR - 2025-06-18 11:23:50 --> Could not find the language line "mobile_app"
ERROR - 2025-06-18 11:26:13 --> Could not find the language line "edit_print_logo"
ERROR - 2025-06-18 11:26:13 --> Could not find the language line "edit_print_logo"
ERROR - 2025-06-18 11:26:13 --> Could not find the language line "edit_print_logo"
ERROR - 2025-06-18 11:26:13 --> Could not find the language line "edit_print_logo"
ERROR - 2025-06-18 11:26:31 --> Severity: Warning --> move_uploaded_file(https://testbwale.dolittletech.co.in/./uploads/school_content/login_image/1750226191-7381130796852550f43f5d!WhatsApp Image 2025-06-17 at 2.30.36 PM.jpeg): failed to open stream: HTTP wrapper does not support writeable connections /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-06-18 11:26:31 --> Severity: Warning --> move_uploaded_file(): Unable to move '/tmp/php5RkJuG' to 'https://testbwale.dolittletech.co.in/./uploads/school_content/login_image/1750226191-7381130796852550f43f5d!WhatsApp Image 2025-06-17 at 2.30.36 PM.jpeg' /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-06-18 11:26:31 --> Could not find the language line "edit_print_logo"
ERROR - 2025-06-18 11:26:31 --> Could not find the language line "edit_print_logo"
ERROR - 2025-06-18 11:26:31 --> Could not find the language line "edit_print_logo"
ERROR - 2025-06-18 11:26:31 --> Could not find the language line "edit_print_logo"
ERROR - 2025-06-18 11:29:05 --> Could not find the language line "edit_print_logo"
ERROR - 2025-06-18 11:29:05 --> Could not find the language line "edit_print_logo"
ERROR - 2025-06-18 11:29:05 --> Could not find the language line "edit_print_logo"
ERROR - 2025-06-18 11:29:05 --> Could not find the language line "edit_print_logo"
ERROR - 2025-06-18 11:30:14 --> Severity: Warning --> move_uploaded_file(https://testbwale.dolittletech.co.in/./uploads/staff_images/1750226414-1002795276685255eef0f2a!1 (3).jpg): failed to open stream: HTTP wrapper does not support writeable connections /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-06-18 11:30:14 --> Severity: Warning --> move_uploaded_file(): Unable to move '/tmp/phpeCowxI' to 'https://testbwale.dolittletech.co.in/./uploads/staff_images/1750226414-1002795276685255eef0f2a!1 (3).jpg' /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-06-18 11:30:15 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 11:30:15 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 11:30:15 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 11:30:15 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 11:30:15 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 11:30:15 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 11:30:15 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 11:30:15 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 11:30:15 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 11:30:15 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 11:30:15 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 11:30:15 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 11:30:15 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 11:30:15 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 11:30:15 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 11:30:15 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 11:30:15 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 11:30:15 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 11:30:15 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 11:30:15 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 11:30:15 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 11:30:15 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 11:30:15 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 11:30:15 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 11:30:15 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 11:30:15 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 11:30:15 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 11:30:15 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 11:30:15 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 11:30:15 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 11:30:15 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 11:30:15 --> Severity: error --> Exception: syntax error, unexpected '|', expecting variable (T_VARIABLE) /home/sexgaaop/testbwale.dolittletech.co.in/application/third_party/omnipay/vendor/chillerlan/php-settings-container/src/SettingsContainerAbstract.php 26
ERROR - 2025-06-18 11:30:23 --> Could not find the language line "edit_print_logo"
ERROR - 2025-06-18 11:30:23 --> Could not find the language line "edit_print_logo"
ERROR - 2025-06-18 11:30:23 --> Could not find the language line "edit_print_logo"
ERROR - 2025-06-18 11:30:23 --> Could not find the language line "edit_print_logo"
ERROR - 2025-06-18 11:31:59 --> Severity: Warning --> move_uploaded_file(https://testbwale.dolittletech.co.in/uploads/student_documents/1344/1750226519-114472240568525657678f0!005.jpg): failed to open stream: HTTP wrapper does not support writeable connections /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-06-18 11:31:59 --> Severity: Warning --> move_uploaded_file(): Unable to move '/tmp/php3RPNeN' to 'https://testbwale.dolittletech.co.in/uploads/student_documents/1344/1750226519-114472240568525657678f0!005.jpg' /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-06-18 11:31:59 --> Severity: Warning --> move_uploaded_file(https://testbwale.dolittletech.co.in/uploads/student_documents/1344/1750226519-5279340306852565768a1e!006.jpg): failed to open stream: HTTP wrapper does not support writeable connections /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-06-18 11:31:59 --> Severity: Warning --> move_uploaded_file(): Unable to move '/tmp/phpvj3Ngc' to 'https://testbwale.dolittletech.co.in/uploads/student_documents/1344/1750226519-5279340306852565768a1e!006.jpg' /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-06-18 11:31:59 --> Severity: Warning --> move_uploaded_file(https://testbwale.dolittletech.co.in/uploads/student_documents/1344/1750226519-20118802806852565768cf6!007.jpg): failed to open stream: HTTP wrapper does not support writeable connections /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-06-18 11:31:59 --> Severity: Warning --> move_uploaded_file(): Unable to move '/tmp/php2uupCW' to 'https://testbwale.dolittletech.co.in/uploads/student_documents/1344/1750226519-20118802806852565768cf6!007.jpg' /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-06-18 11:49:05 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 11:49:15 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 11:49:34 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 11:50:53 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 11:51:03 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 11:53:24 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 11:53:28 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 11:54:45 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 11:54:54 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 12:03:21 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 12:03:52 --> Query error: Unknown column 'staff_attendance.out_time' in 'SELECT' - Invalid query: select  staff_attendance.out_time,staff_attendance.in_time,staff_attendance.staff_attendance_type_id,staff_attendance.created_at as attendence_dt,staff_attendance.biometric_attendence,staff_attendance.qrcode_attendance,staff_attendance.user_agent,staff_attendance.biometric_device_data,staff_attendance.remark,staff.name,staff.surname,staff.employee_id,staff.contact_no,staff.email,roles.name as user_type,roles.id as role_id,IFNULL(staff_attendance.date, 'xxx') as date, IFNULL(staff_attendance.id, 0) as id, staff.id as staff_id ,staff_attendance_type.type as `att_type`,staff_attendance_type.key_value as `key`,staff_attendance_type.long_lang_name,staff_attendance_type.long_name_style from staff left join staff_roles on (staff.id = staff_roles.staff_id) left join roles on (roles.id = staff_roles.role_id) left join staff_attendance on (staff.id = staff_attendance.staff_id) and staff_attendance.date = '2025-06-18' left join staff_attendance_type on staff_attendance_type.id = staff_attendance.staff_attendance_type_id where roles.name = 'Teacher' and staff.is_active = 1 
ERROR - 2025-06-18 12:04:04 --> Query error: Unknown column 'staff_attendance.out_time' in 'SELECT' - Invalid query: select  staff_attendance.out_time,staff_attendance.in_time,staff_attendance.staff_attendance_type_id,staff_attendance.created_at as attendence_dt,staff_attendance.biometric_attendence,staff_attendance.qrcode_attendance,staff_attendance.user_agent,staff_attendance.biometric_device_data,staff_attendance.remark,staff.name,staff.surname,staff.employee_id,staff.contact_no,staff.email,roles.name as user_type,roles.id as role_id,IFNULL(staff_attendance.date, 'xxx') as date, IFNULL(staff_attendance.id, 0) as id, staff.id as staff_id ,staff_attendance_type.type as `att_type`,staff_attendance_type.key_value as `key`,staff_attendance_type.long_lang_name,staff_attendance_type.long_name_style from staff left join staff_roles on (staff.id = staff_roles.staff_id) left join roles on (roles.id = staff_roles.role_id) left join staff_attendance on (staff.id = staff_attendance.staff_id) and staff_attendance.date = '2025-06-18' left join staff_attendance_type on staff_attendance_type.id = staff_attendance.staff_attendance_type_id where roles.name = 'Teacher' and staff.is_active = 1 
ERROR - 2025-06-18 12:04:33 --> Query error: Unknown column 'staff_attendance.out_time' in 'SELECT' - Invalid query: select  staff_attendance.out_time,staff_attendance.in_time,staff_attendance.staff_attendance_type_id,staff_attendance.created_at as attendence_dt,staff_attendance.biometric_attendence,staff_attendance.qrcode_attendance,staff_attendance.user_agent,staff_attendance.biometric_device_data,staff_attendance.remark,staff.name,staff.surname,staff.employee_id,staff.contact_no,staff.email,roles.name as user_type,roles.id as role_id,IFNULL(staff_attendance.date, 'xxx') as date, IFNULL(staff_attendance.id, 0) as id, staff.id as staff_id ,staff_attendance_type.type as `att_type`,staff_attendance_type.key_value as `key`,staff_attendance_type.long_lang_name,staff_attendance_type.long_name_style from staff left join staff_roles on (staff.id = staff_roles.staff_id) left join roles on (roles.id = staff_roles.role_id) left join staff_attendance on (staff.id = staff_attendance.staff_id) and staff_attendance.date = '2025-06-18' left join staff_attendance_type on staff_attendance_type.id = staff_attendance.staff_attendance_type_id where roles.name = 'Teacher' and staff.is_active = 1 
ERROR - 2025-06-18 12:06:56 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 12:07:55 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 12:09:49 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 12:10:35 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 12:10:35 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 12:10:35 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 12:10:35 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 12:10:35 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 12:10:35 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 12:10:35 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 12:10:35 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 12:10:35 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 12:10:35 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 12:10:35 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 12:10:35 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 12:10:35 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 12:10:35 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 12:10:35 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 12:10:35 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 12:10:35 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 12:10:35 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 12:10:35 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 12:10:35 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 12:10:35 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 12:10:35 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 12:10:35 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 12:10:35 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 12:10:35 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 12:10:35 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 12:10:35 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 12:10:35 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 12:10:35 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 12:10:35 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 12:10:35 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 12:10:35 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 12:10:35 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 12:10:35 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 12:10:35 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 12:10:35 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 12:10:35 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 12:10:35 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 12:10:35 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 12:10:35 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 12:10:35 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 12:10:35 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 12:10:35 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 12:10:35 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 12:10:35 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 12:10:35 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 12:10:35 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 12:10:35 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 12:10:35 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 12:10:35 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 12:10:35 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 12:10:35 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 12:10:35 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 12:10:35 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 12:15:43 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 12:15:58 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 12:19:12 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 12:19:20 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 12:22:00 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-18 12:22:31 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'limit 1' at line 1 - Invalid query: select * from student_session where session_id = 27 AND student_id =  limit 1
ERROR - 2025-06-18 12:22:59 --> Severity: Warning --> move_uploaded_file(https://testbwale.dolittletech.co.in/uploads/student_documents/1346/1750229579-17964497176852624b13fb3!010.jpg): failed to open stream: HTTP wrapper does not support writeable connections /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-06-18 12:22:59 --> Severity: Warning --> move_uploaded_file(): Unable to move '/tmp/phplKnnIa' to 'https://testbwale.dolittletech.co.in/uploads/student_documents/1346/1750229579-17964497176852624b13fb3!010.jpg' /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-06-18 12:22:59 --> Severity: Warning --> move_uploaded_file(https://testbwale.dolittletech.co.in/uploads/student_documents/1346/1750229579-12355212666852624b14d28!011.jpg): failed to open stream: HTTP wrapper does not support writeable connections /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-06-18 12:22:59 --> Severity: Warning --> move_uploaded_file(): Unable to move '/tmp/phpIMz2DS' to 'https://testbwale.dolittletech.co.in/uploads/student_documents/1346/1750229579-12355212666852624b14d28!011.jpg' /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-06-18 12:22:59 --> Severity: Warning --> move_uploaded_file(https://testbwale.dolittletech.co.in/uploads/student_documents/1346/1750229579-17251941786852624b14f82!012.jpg): failed to open stream: HTTP wrapper does not support writeable connections /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-06-18 12:22:59 --> Severity: Warning --> move_uploaded_file(): Unable to move '/tmp/phpkyb86y' to 'https://testbwale.dolittletech.co.in/uploads/student_documents/1346/1750229579-17251941786852624b14f82!012.jpg' /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-06-18 12:22:59 --> Severity: Warning --> move_uploaded_file(https://testbwale.dolittletech.co.in/uploads/student_documents/1346/1750229579-6225218346852624b15144!013.jpg): failed to open stream: HTTP wrapper does not support writeable connections /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-06-18 12:22:59 --> Severity: Warning --> move_uploaded_file(): Unable to move '/tmp/php1wrybQ' to 'https://testbwale.dolittletech.co.in/uploads/student_documents/1346/1750229579-6225218346852624b15144!013.jpg' /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-06-18 12:31:10 --> Query error: Unknown column 'Array' in 'WHERE' - Invalid query: SELECT subject_groups.name, subject_group_class_sections.* from subject_group_class_sections INNER JOIN class_sections on class_sections.id=subject_group_class_sections.class_section_id INNER JOIN subject_groups on subject_groups.id=subject_group_class_sections.subject_group_id WHERE class_sections.class_id='39' and class_sections.section_id=Array and subject_groups.session_id='28'  ORDER by subject_groups.id DESC
ERROR - 2025-06-18 12:31:34 --> Query error: Unknown column 'Array' in 'WHERE' - Invalid query: SELECT subject_groups.name, subject_group_class_sections.* from subject_group_class_sections INNER JOIN class_sections on class_sections.id=subject_group_class_sections.class_section_id INNER JOIN subject_groups on subject_groups.id=subject_group_class_sections.subject_group_id WHERE class_sections.class_id='23' and class_sections.section_id=Array and subject_groups.session_id='28'  ORDER by subject_groups.id DESC
ERROR - 2025-06-18 12:31:35 --> Query error: Unknown column 'Array' in 'WHERE' - Invalid query: SELECT subject_groups.name, subject_group_class_sections.* from subject_group_class_sections INNER JOIN class_sections on class_sections.id=subject_group_class_sections.class_section_id INNER JOIN subject_groups on subject_groups.id=subject_group_class_sections.subject_group_id WHERE class_sections.class_id='38' and class_sections.section_id=Array and subject_groups.session_id='28'  ORDER by subject_groups.id DESC
ERROR - 2025-06-18 12:31:45 --> Query error: Unknown column 'Array' in 'WHERE' - Invalid query: SELECT subject_groups.name, subject_group_class_sections.* from subject_group_class_sections INNER JOIN class_sections on class_sections.id=subject_group_class_sections.class_section_id INNER JOIN subject_groups on subject_groups.id=subject_group_class_sections.subject_group_id WHERE class_sections.class_id='38' and class_sections.section_id=Array and subject_groups.session_id='28'  ORDER by subject_groups.id DESC
ERROR - 2025-06-18 12:31:51 --> Query error: Unknown column 'Array' in 'WHERE' - Invalid query: SELECT subject_groups.name, subject_group_class_sections.* from subject_group_class_sections INNER JOIN class_sections on class_sections.id=subject_group_class_sections.class_section_id INNER JOIN subject_groups on subject_groups.id=subject_group_class_sections.subject_group_id WHERE class_sections.class_id='23' and class_sections.section_id=Array and subject_groups.session_id='28'  ORDER by subject_groups.id DESC
ERROR - 2025-06-18 12:31:59 --> Query error: Unknown column 'Array' in 'WHERE' - Invalid query: SELECT subject_groups.name, subject_group_class_sections.* from subject_group_class_sections INNER JOIN class_sections on class_sections.id=subject_group_class_sections.class_section_id INNER JOIN subject_groups on subject_groups.id=subject_group_class_sections.subject_group_id WHERE class_sections.class_id='39' and class_sections.section_id=Array and subject_groups.session_id='28'  ORDER by subject_groups.id DESC
ERROR - 2025-06-18 12:32:02 --> Query error: Unknown column 'Array' in 'WHERE' - Invalid query: SELECT subject_groups.name, subject_group_class_sections.* from subject_group_class_sections INNER JOIN class_sections on class_sections.id=subject_group_class_sections.class_section_id INNER JOIN subject_groups on subject_groups.id=subject_group_class_sections.subject_group_id WHERE class_sections.class_id='38' and class_sections.section_id=Array and subject_groups.session_id='28'  ORDER by subject_groups.id DESC
ERROR - 2025-06-18 12:32:36 --> Query error: Unknown column 'Array' in 'WHERE' - Invalid query: SELECT subject_groups.name, subject_group_class_sections.* from subject_group_class_sections INNER JOIN class_sections on class_sections.id=subject_group_class_sections.class_section_id INNER JOIN subject_groups on subject_groups.id=subject_group_class_sections.subject_group_id WHERE class_sections.class_id='38' and class_sections.section_id=Array and subject_groups.session_id='28'  ORDER by subject_groups.id DESC
ERROR - 2025-06-18 12:33:32 --> Query error: Unknown column 'Array' in 'WHERE' - Invalid query: SELECT subject_groups.name, subject_group_class_sections.* from subject_group_class_sections INNER JOIN class_sections on class_sections.id=subject_group_class_sections.class_section_id INNER JOIN subject_groups on subject_groups.id=subject_group_class_sections.subject_group_id WHERE class_sections.class_id='38' and class_sections.section_id=Array and subject_groups.session_id='28'  ORDER by subject_groups.id DESC
ERROR - 2025-06-18 12:38:28 --> Severity: Warning --> array_map(): Expected parameter 2 to be an array, string given /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Subjectgroup_model.php 379
ERROR - 2025-06-18 12:38:28 --> Severity: Warning --> implode(): Invalid arguments passed /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Subjectgroup_model.php 380
ERROR - 2025-06-18 12:38:28 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ')
            AND subject_groups.session_id = '28' 
             
        ORD...' at line 12 - Invalid query: 
        SELECT 
            DISTINCT subject_groups.id AS subject_group_id,
            subject_groups.name
        FROM 
            subject_group_class_sections 
        INNER JOIN 
            class_sections ON class_sections.id = subject_group_class_sections.class_section_id 
        INNER JOIN 
            subject_groups ON subject_groups.id = subject_group_class_sections.subject_group_id 
        WHERE 
            class_sections.class_id = '39' 
            AND class_sections.section_id IN ()
            AND subject_groups.session_id = '28' 
             
        ORDER BY subject_groups.id DESC
        
ERROR - 2025-06-18 12:40:17 --> Severity: Warning --> array_map(): Expected parameter 2 to be an array, string given /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Subjectgroup_model.php 379
ERROR - 2025-06-18 12:40:17 --> Severity: Warning --> implode(): Invalid arguments passed /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Subjectgroup_model.php 380
ERROR - 2025-06-18 12:40:17 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ')
            AND subject_groups.session_id = '28' 
             
        ORD...' at line 12 - Invalid query: 
        SELECT 
            DISTINCT subject_groups.id AS subject_group_id,
            subject_groups.name
        FROM 
            subject_group_class_sections 
        INNER JOIN 
            class_sections ON class_sections.id = subject_group_class_sections.class_section_id 
        INNER JOIN 
            subject_groups ON subject_groups.id = subject_group_class_sections.subject_group_id 
        WHERE 
            class_sections.class_id = '38' 
            AND class_sections.section_id IN ()
            AND subject_groups.session_id = '28' 
             
        ORDER BY subject_groups.id DESC
        
ERROR - 2025-06-18 12:40:24 --> Severity: Warning --> array_map(): Expected parameter 2 to be an array, string given /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Subjectgroup_model.php 379
ERROR - 2025-06-18 12:40:24 --> Severity: Warning --> implode(): Invalid arguments passed /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Subjectgroup_model.php 380
ERROR - 2025-06-18 12:40:24 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ')
            AND subject_groups.session_id = '28' 
             
        ORD...' at line 12 - Invalid query: 
        SELECT 
            DISTINCT subject_groups.id AS subject_group_id,
            subject_groups.name
        FROM 
            subject_group_class_sections 
        INNER JOIN 
            class_sections ON class_sections.id = subject_group_class_sections.class_section_id 
        INNER JOIN 
            subject_groups ON subject_groups.id = subject_group_class_sections.subject_group_id 
        WHERE 
            class_sections.class_id = '41' 
            AND class_sections.section_id IN ()
            AND subject_groups.session_id = '28' 
             
        ORDER BY subject_groups.id DESC
        
ERROR - 2025-06-18 12:43:15 --> Severity: Warning --> move_uploaded_file(https://testbwale.dolittletech.co.in/uploads/student_documents/1347/1750230795-18263184956852670bd6b70!014.jpg): failed to open stream: HTTP wrapper does not support writeable connections /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-06-18 12:43:15 --> Severity: Warning --> move_uploaded_file(): Unable to move '/tmp/php5OPgyT' to 'https://testbwale.dolittletech.co.in/uploads/student_documents/1347/1750230795-18263184956852670bd6b70!014.jpg' /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-06-18 12:43:15 --> Severity: Warning --> move_uploaded_file(https://testbwale.dolittletech.co.in/uploads/student_documents/1347/1750230795-14125162856852670bd9504!015.jpg): failed to open stream: HTTP wrapper does not support writeable connections /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-06-18 12:43:15 --> Severity: Warning --> move_uploaded_file(): Unable to move '/tmp/phpDnTUKS' to 'https://testbwale.dolittletech.co.in/uploads/student_documents/1347/1750230795-14125162856852670bd9504!015.jpg' /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-06-18 12:43:15 --> Severity: Warning --> move_uploaded_file(https://testbwale.dolittletech.co.in/uploads/student_documents/1347/1750230795-12537698656852670bd9818!016.jpg): failed to open stream: HTTP wrapper does not support writeable connections /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-06-18 12:43:15 --> Severity: Warning --> move_uploaded_file(): Unable to move '/tmp/phpEAHKfR' to 'https://testbwale.dolittletech.co.in/uploads/student_documents/1347/1750230795-12537698656852670bd9818!016.jpg' /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-06-18 12:43:15 --> Severity: Warning --> move_uploaded_file(https://testbwale.dolittletech.co.in/uploads/student_documents/1347/1750230795-1720666136852670bd9b29!017.jpg): failed to open stream: HTTP wrapper does not support writeable connections /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-06-18 12:43:15 --> Severity: Warning --> move_uploaded_file(): Unable to move '/tmp/phpYVZxZY' to 'https://testbwale.dolittletech.co.in/uploads/student_documents/1347/1750230795-1720666136852670bd9b29!017.jpg' /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-06-18 12:52:20 --> Severity: Warning --> array_map(): Expected parameter 2 to be an array, string given /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Subjectgroup_model.php 379
ERROR - 2025-06-18 12:52:20 --> Severity: Warning --> implode(): Invalid arguments passed /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Subjectgroup_model.php 380
ERROR - 2025-06-18 12:52:20 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ')
            AND subject_groups.session_id = '28' 
             
        ORD...' at line 12 - Invalid query: 
        SELECT 
            DISTINCT subject_groups.id AS subject_group_id,
            subject_groups.name
        FROM 
            subject_group_class_sections 
        INNER JOIN 
            class_sections ON class_sections.id = subject_group_class_sections.class_section_id 
        INNER JOIN 
            subject_groups ON subject_groups.id = subject_group_class_sections.subject_group_id 
        WHERE 
            class_sections.class_id = '39' 
            AND class_sections.section_id IN ()
            AND subject_groups.session_id = '28' 
             
        ORDER BY subject_groups.id DESC
        
ERROR - 2025-06-18 12:53:54 --> Severity: Warning --> array_map(): Expected parameter 2 to be an array, string given /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Subjectgroup_model.php 379
ERROR - 2025-06-18 12:53:54 --> Severity: Warning --> implode(): Invalid arguments passed /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Subjectgroup_model.php 380
ERROR - 2025-06-18 12:53:54 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ')
            AND subject_groups.session_id = '28' 
             
        ORD...' at line 12 - Invalid query: 
        SELECT 
            DISTINCT subject_groups.id AS subject_group_id,
            subject_groups.name
        FROM 
            subject_group_class_sections 
        INNER JOIN 
            class_sections ON class_sections.id = subject_group_class_sections.class_section_id 
        INNER JOIN 
            subject_groups ON subject_groups.id = subject_group_class_sections.subject_group_id 
        WHERE 
            class_sections.class_id = '39' 
            AND class_sections.section_id IN ()
            AND subject_groups.session_id = '28' 
             
        ORDER BY subject_groups.id DESC
        
ERROR - 2025-06-18 12:56:04 --> Severity: Warning --> move_uploaded_file(https://testbwale.dolittletech.co.in/uploads/student_documents/1348/1750231564-206454369068526a0c26155!018.jpg): failed to open stream: HTTP wrapper does not support writeable connections /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-06-18 12:56:04 --> Severity: Warning --> move_uploaded_file(): Unable to move '/tmp/phpyZ9VBy' to 'https://testbwale.dolittletech.co.in/uploads/student_documents/1348/1750231564-206454369068526a0c26155!018.jpg' /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-06-18 12:56:04 --> Severity: Warning --> move_uploaded_file(https://testbwale.dolittletech.co.in/uploads/student_documents/1348/1750231564-154039783868526a0c2728c!019.jpg): failed to open stream: HTTP wrapper does not support writeable connections /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-06-18 12:56:04 --> Severity: Warning --> move_uploaded_file(): Unable to move '/tmp/phpSLpF16' to 'https://testbwale.dolittletech.co.in/uploads/student_documents/1348/1750231564-154039783868526a0c2728c!019.jpg' /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-06-18 12:56:04 --> Severity: Warning --> move_uploaded_file(https://testbwale.dolittletech.co.in/uploads/student_documents/1348/1750231564-61349416868526a0c2755b!020.jpg): failed to open stream: HTTP wrapper does not support writeable connections /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-06-18 12:56:04 --> Severity: Warning --> move_uploaded_file(): Unable to move '/tmp/phpOkUChg' to 'https://testbwale.dolittletech.co.in/uploads/student_documents/1348/1750231564-61349416868526a0c2755b!020.jpg' /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-06-18 12:56:04 --> Severity: Warning --> move_uploaded_file(https://testbwale.dolittletech.co.in/uploads/student_documents/1348/1750231564-27181305668526a0c27775!021.jpg): failed to open stream: HTTP wrapper does not support writeable connections /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-06-18 12:56:04 --> Severity: Warning --> move_uploaded_file(): Unable to move '/tmp/phpWM1ewy' to 'https://testbwale.dolittletech.co.in/uploads/student_documents/1348/1750231564-27181305668526a0c27775!021.jpg' /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-06-18 12:58:04 --> Could not find the language line "student_fee"
ERROR - 2025-06-18 12:58:04 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-18 12:58:27 --> Could not find the language line "student_fee"
ERROR - 2025-06-18 12:58:27 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-18 12:59:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 12:59:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 12:59:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 12:59:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 12:59:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 12:59:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 12:59:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 12:59:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 12:59:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 12:59:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 12:59:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 12:59:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 12:59:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 12:59:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 12:59:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 12:59:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 12:59:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 12:59:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 12:59:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 12:59:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 12:59:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 12:59:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 12:59:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 12:59:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 12:59:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 12:59:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 12:59:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 12:59:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 12:59:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 12:59:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 12:59:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 12:59:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 12:59:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 12:59:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 12:59:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 12:59:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 12:59:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 12:59:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 12:59:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 12:59:49 --> Severity: error --> Exception: syntax error, unexpected '|', expecting variable (T_VARIABLE) /home/sexgaaop/testbwale.dolittletech.co.in/application/third_party/omnipay/vendor/chillerlan/php-settings-container/src/SettingsContainerAbstract.php 26
ERROR - 2025-06-18 13:00:36 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:36 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:36 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:36 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:36 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:36 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:36 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:36 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:36 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:36 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:36 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:36 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:36 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:36 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:36 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:36 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:36 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:36 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:36 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:36 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:36 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:36 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:36 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:36 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:36 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:36 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:36 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:36 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:36 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:36 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:36 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:36 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:36 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:36 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:36 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:36 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:36 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:36 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:36 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:36 --> Severity: error --> Exception: syntax error, unexpected '|', expecting variable (T_VARIABLE) /home/sexgaaop/testbwale.dolittletech.co.in/application/third_party/omnipay/vendor/chillerlan/php-settings-container/src/SettingsContainerAbstract.php 26
ERROR - 2025-06-18 13:00:40 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:40 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:40 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:40 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:40 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:40 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:40 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:40 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:40 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:40 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:40 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:40 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:40 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:40 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:40 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:40 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:40 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:40 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:40 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:40 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:40 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:40 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:40 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:40 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:40 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:40 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:40 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:40 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:40 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:40 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:40 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:40 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:40 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:40 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:40 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:40 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:40 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:40 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:40 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:40 --> Severity: error --> Exception: syntax error, unexpected '|', expecting variable (T_VARIABLE) /home/sexgaaop/testbwale.dolittletech.co.in/application/third_party/omnipay/vendor/chillerlan/php-settings-container/src/SettingsContainerAbstract.php 26
ERROR - 2025-06-18 13:00:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:48 --> Severity: error --> Exception: syntax error, unexpected '|', expecting variable (T_VARIABLE) /home/sexgaaop/testbwale.dolittletech.co.in/application/third_party/omnipay/vendor/chillerlan/php-settings-container/src/SettingsContainerAbstract.php 26
ERROR - 2025-06-18 13:00:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 13:00:51 --> Severity: error --> Exception: syntax error, unexpected '|', expecting variable (T_VARIABLE) /home/sexgaaop/testbwale.dolittletech.co.in/application/third_party/omnipay/vendor/chillerlan/php-settings-container/src/SettingsContainerAbstract.php 26
ERROR - 2025-06-18 13:00:55 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-18 13:00:59 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-18 13:01:03 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-18 13:01:07 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-18 13:01:45 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 13:01:45 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 13:03:37 --> Could not find the language line "student_fee"
ERROR - 2025-06-18 13:03:38 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-18 13:03:50 --> Could not find the language line "student_fee"
ERROR - 2025-06-18 13:03:50 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-18 13:04:12 --> Could not find the language line "student_fee"
ERROR - 2025-06-18 13:04:13 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-18 13:09:09 --> Could not find the language line "student_fee"
ERROR - 2025-06-18 13:09:09 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-18 13:12:00 --> Could not find the language line "student_fee"
ERROR - 2025-06-18 13:12:00 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-18 13:12:23 --> Could not find the language line "student_fee"
ERROR - 2025-06-18 13:12:23 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-18 13:13:12 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 13:13:22 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 13:13:57 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 13:14:02 --> Could not find the language line "student_fee"
ERROR - 2025-06-18 13:14:02 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-18 13:14:38 --> Could not find the language line "student_fee"
ERROR - 2025-06-18 13:14:39 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-18 13:15:13 --> Could not find the language line "student_fee"
ERROR - 2025-06-18 13:15:13 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-18 13:16:46 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 13:17:12 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 13:17:44 --> Could not find the language line "student_fee"
ERROR - 2025-06-18 13:17:44 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-18 13:18:02 --> Could not find the language line "student_fee"
ERROR - 2025-06-18 13:18:03 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-18 13:18:27 --> Could not find the language line "student_fee"
ERROR - 2025-06-18 13:18:27 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-18 13:18:32 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 13:18:32 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 13:20:15 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 13:20:15 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 13:20:45 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 13:20:45 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 13:22:54 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 13:22:54 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 13:23:30 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 13:23:30 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 13:23:43 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 13:23:43 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 13:26:11 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 13:26:11 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 13:26:34 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 13:26:34 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 13:26:47 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 13:26:47 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 13:27:10 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 13:27:10 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 13:28:59 --> Could not find the language line "staff_details"
ERROR - 2025-06-18 13:33:04 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 13:33:17 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 13:34:22 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 13:34:33 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 14:00:27 --> Severity: Warning --> array_map(): Expected parameter 2 to be an array, string given /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Subjectgroup_model.php 379
ERROR - 2025-06-18 14:00:27 --> Severity: Warning --> implode(): Invalid arguments passed /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Subjectgroup_model.php 380
ERROR - 2025-06-18 14:00:27 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ')
            AND subject_groups.session_id = '28' 
             
        ORD...' at line 12 - Invalid query: 
        SELECT 
            DISTINCT subject_groups.id AS subject_group_id,
            subject_groups.name
        FROM 
            subject_group_class_sections 
        INNER JOIN 
            class_sections ON class_sections.id = subject_group_class_sections.class_section_id 
        INNER JOIN 
            subject_groups ON subject_groups.id = subject_group_class_sections.subject_group_id 
        WHERE 
            class_sections.class_id = '40' 
            AND class_sections.section_id IN ()
            AND subject_groups.session_id = '28' 
             
        ORDER BY subject_groups.id DESC
        
ERROR - 2025-06-18 14:08:34 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 14:08:34 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 14:09:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:09:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:09:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:09:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:09:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:09:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:09:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:09:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:09:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:09:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:09:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:09:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:09:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:09:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:09:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:09:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:09:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:09:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:09:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:09:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:09:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:09:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:09:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:09:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:09:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:09:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:09:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:09:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:09:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:09:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:09:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:09:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:09:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:09:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:09:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:09:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:09:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:09:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:09:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:09:46 --> Severity: error --> Exception: syntax error, unexpected '|', expecting variable (T_VARIABLE) /home/sexgaaop/testbwale.dolittletech.co.in/application/third_party/omnipay/vendor/chillerlan/php-settings-container/src/SettingsContainerAbstract.php 26
ERROR - 2025-06-18 14:11:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:11:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:11:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:11:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:11:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:11:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:11:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:11:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:11:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:11:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:11:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:11:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:11:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:11:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:11:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:11:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:11:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:11:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:11:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:11:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:11:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:11:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:11:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:11:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:11:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:11:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:11:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:11:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:11:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:11:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:11:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:11:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:11:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:11:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:11:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:11:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:11:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:11:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:11:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:11:43 --> Severity: error --> Exception: syntax error, unexpected '|', expecting variable (T_VARIABLE) /home/sexgaaop/testbwale.dolittletech.co.in/application/third_party/omnipay/vendor/chillerlan/php-settings-container/src/SettingsContainerAbstract.php 26
ERROR - 2025-06-18 14:12:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:07 --> Severity: error --> Exception: syntax error, unexpected '|', expecting variable (T_VARIABLE) /home/sexgaaop/testbwale.dolittletech.co.in/application/third_party/omnipay/vendor/chillerlan/php-settings-container/src/SettingsContainerAbstract.php 26
ERROR - 2025-06-18 14:12:38 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:38 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:38 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:38 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:38 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:38 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:38 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:38 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:38 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:38 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:38 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:38 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:38 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:38 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:38 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:38 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:38 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:38 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:38 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:38 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:38 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:38 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:38 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:38 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:38 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:38 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:38 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:38 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:38 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:38 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:38 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:38 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:38 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:38 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:38 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:38 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:38 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:38 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:38 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:38 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:38 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:38 --> Severity: error --> Exception: syntax error, unexpected '|', expecting variable (T_VARIABLE) /home/sexgaaop/testbwale.dolittletech.co.in/application/third_party/omnipay/vendor/chillerlan/php-settings-container/src/SettingsContainerAbstract.php 26
ERROR - 2025-06-18 14:12:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:12:53 --> Severity: error --> Exception: syntax error, unexpected '|', expecting variable (T_VARIABLE) /home/sexgaaop/testbwale.dolittletech.co.in/application/third_party/omnipay/vendor/chillerlan/php-settings-container/src/SettingsContainerAbstract.php 26
ERROR - 2025-06-18 14:13:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:06 --> Severity: error --> Exception: syntax error, unexpected '|', expecting variable (T_VARIABLE) /home/sexgaaop/testbwale.dolittletech.co.in/application/third_party/omnipay/vendor/chillerlan/php-settings-container/src/SettingsContainerAbstract.php 26
ERROR - 2025-06-18 14:13:19 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:19 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:19 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:19 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:19 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:19 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:19 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:19 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:19 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:19 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:19 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:19 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:19 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:19 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:19 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:19 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:19 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:19 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:19 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:19 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:19 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:19 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:19 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:19 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:19 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:19 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:19 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:19 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:19 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:19 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:19 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:19 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:19 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:19 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:19 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:19 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:19 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:19 --> Severity: error --> Exception: syntax error, unexpected '|', expecting variable (T_VARIABLE) /home/sexgaaop/testbwale.dolittletech.co.in/application/third_party/omnipay/vendor/chillerlan/php-settings-container/src/SettingsContainerAbstract.php 26
ERROR - 2025-06-18 14:13:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:32 --> Severity: error --> Exception: syntax error, unexpected '|', expecting variable (T_VARIABLE) /home/sexgaaop/testbwale.dolittletech.co.in/application/third_party/omnipay/vendor/chillerlan/php-settings-container/src/SettingsContainerAbstract.php 26
ERROR - 2025-06-18 14:13:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:13:46 --> Severity: error --> Exception: syntax error, unexpected '|', expecting variable (T_VARIABLE) /home/sexgaaop/testbwale.dolittletech.co.in/application/third_party/omnipay/vendor/chillerlan/php-settings-container/src/SettingsContainerAbstract.php 26
ERROR - 2025-06-18 14:14:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:02 --> Severity: error --> Exception: syntax error, unexpected '|', expecting variable (T_VARIABLE) /home/sexgaaop/testbwale.dolittletech.co.in/application/third_party/omnipay/vendor/chillerlan/php-settings-container/src/SettingsContainerAbstract.php 26
ERROR - 2025-06-18 14:14:06 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 14:14:06 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 14:14:26 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:26 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:26 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:26 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:26 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:26 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:26 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:26 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:26 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:26 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:26 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:26 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:26 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:26 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:26 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:26 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:26 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:26 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:26 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:26 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:26 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:26 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:26 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:26 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:26 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:26 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:26 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:26 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:26 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:26 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:26 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:26 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:26 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:26 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:26 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:26 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:26 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:26 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:26 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:26 --> Severity: error --> Exception: syntax error, unexpected '|', expecting variable (T_VARIABLE) /home/sexgaaop/testbwale.dolittletech.co.in/application/third_party/omnipay/vendor/chillerlan/php-settings-container/src/SettingsContainerAbstract.php 26
ERROR - 2025-06-18 14:14:54 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:54 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:54 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:54 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:54 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:54 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:54 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:54 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:54 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:54 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:54 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:54 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:54 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:54 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:54 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:54 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:54 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:54 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:54 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:54 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:54 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:54 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:54 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:54 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:54 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:54 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:54 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:54 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:54 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:54 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:54 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:54 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:54 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:54 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:54 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:54 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:54 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:54 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:54 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:14:54 --> Severity: error --> Exception: syntax error, unexpected '|', expecting variable (T_VARIABLE) /home/sexgaaop/testbwale.dolittletech.co.in/application/third_party/omnipay/vendor/chillerlan/php-settings-container/src/SettingsContainerAbstract.php 26
ERROR - 2025-06-18 14:15:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:07 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:07 --> Severity: error --> Exception: syntax error, unexpected '|', expecting variable (T_VARIABLE) /home/sexgaaop/testbwale.dolittletech.co.in/application/third_party/omnipay/vendor/chillerlan/php-settings-container/src/SettingsContainerAbstract.php 26
ERROR - 2025-06-18 14:15:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:35 --> Severity: error --> Exception: syntax error, unexpected '|', expecting variable (T_VARIABLE) /home/sexgaaop/testbwale.dolittletech.co.in/application/third_party/omnipay/vendor/chillerlan/php-settings-container/src/SettingsContainerAbstract.php 26
ERROR - 2025-06-18 14:15:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:49 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:15:49 --> Severity: error --> Exception: syntax error, unexpected '|', expecting variable (T_VARIABLE) /home/sexgaaop/testbwale.dolittletech.co.in/application/third_party/omnipay/vendor/chillerlan/php-settings-container/src/SettingsContainerAbstract.php 26
ERROR - 2025-06-18 14:16:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:03 --> Severity: error --> Exception: syntax error, unexpected '|', expecting variable (T_VARIABLE) /home/sexgaaop/testbwale.dolittletech.co.in/application/third_party/omnipay/vendor/chillerlan/php-settings-container/src/SettingsContainerAbstract.php 26
ERROR - 2025-06-18 14:16:23 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:23 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:23 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:23 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:23 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:23 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:23 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:23 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:23 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:23 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:23 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:23 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:23 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:23 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:23 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:23 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:23 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:23 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:23 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:23 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:23 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:23 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:23 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:23 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:23 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:23 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:23 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:23 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:23 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:23 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:23 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:23 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:23 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:23 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:23 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:23 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:23 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:16:23 --> Severity: error --> Exception: syntax error, unexpected '|', expecting variable (T_VARIABLE) /home/sexgaaop/testbwale.dolittletech.co.in/application/third_party/omnipay/vendor/chillerlan/php-settings-container/src/SettingsContainerAbstract.php 26
ERROR - 2025-06-18 14:17:41 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:17:41 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:17:41 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:17:41 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:17:41 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:17:41 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:17:41 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:17:41 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:17:41 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:17:41 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:17:41 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:17:41 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:17:41 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:17:41 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:17:41 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:17:41 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:17:41 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:17:41 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:17:41 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:17:41 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:17:41 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:17:41 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:17:41 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:17:41 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:17:41 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:17:41 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:17:41 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:17:41 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:17:41 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:17:41 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:17:41 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:17:41 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:17:41 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:17:41 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:17:41 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:17:41 --> Severity: error --> Exception: syntax error, unexpected '|', expecting variable (T_VARIABLE) /home/sexgaaop/testbwale.dolittletech.co.in/application/third_party/omnipay/vendor/chillerlan/php-settings-container/src/SettingsContainerAbstract.php 26
ERROR - 2025-06-18 14:18:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:22 --> Severity: error --> Exception: syntax error, unexpected '|', expecting variable (T_VARIABLE) /home/sexgaaop/testbwale.dolittletech.co.in/application/third_party/omnipay/vendor/chillerlan/php-settings-container/src/SettingsContainerAbstract.php 26
ERROR - 2025-06-18 14:18:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:35 --> Severity: error --> Exception: syntax error, unexpected '|', expecting variable (T_VARIABLE) /home/sexgaaop/testbwale.dolittletech.co.in/application/third_party/omnipay/vendor/chillerlan/php-settings-container/src/SettingsContainerAbstract.php 26
ERROR - 2025-06-18 14:18:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:18:47 --> Severity: error --> Exception: syntax error, unexpected '|', expecting variable (T_VARIABLE) /home/sexgaaop/testbwale.dolittletech.co.in/application/third_party/omnipay/vendor/chillerlan/php-settings-container/src/SettingsContainerAbstract.php 26
ERROR - 2025-06-18 14:19:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:02 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:02 --> Severity: error --> Exception: syntax error, unexpected '|', expecting variable (T_VARIABLE) /home/sexgaaop/testbwale.dolittletech.co.in/application/third_party/omnipay/vendor/chillerlan/php-settings-container/src/SettingsContainerAbstract.php 26
ERROR - 2025-06-18 14:19:15 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:15 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:15 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:15 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:15 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:15 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:15 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:15 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:15 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:15 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:15 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:15 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:15 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:15 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:15 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:15 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:15 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:15 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:15 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:15 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:15 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:15 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:15 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:15 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:15 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:15 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:15 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:15 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:15 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:15 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:15 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:15 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:15 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:15 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:15 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:15 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:15 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:15 --> Severity: error --> Exception: syntax error, unexpected '|', expecting variable (T_VARIABLE) /home/sexgaaop/testbwale.dolittletech.co.in/application/third_party/omnipay/vendor/chillerlan/php-settings-container/src/SettingsContainerAbstract.php 26
ERROR - 2025-06-18 14:19:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:33 --> Severity: error --> Exception: syntax error, unexpected '|', expecting variable (T_VARIABLE) /home/sexgaaop/testbwale.dolittletech.co.in/application/third_party/omnipay/vendor/chillerlan/php-settings-container/src/SettingsContainerAbstract.php 26
ERROR - 2025-06-18 14:19:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:19:48 --> Severity: error --> Exception: syntax error, unexpected '|', expecting variable (T_VARIABLE) /home/sexgaaop/testbwale.dolittletech.co.in/application/third_party/omnipay/vendor/chillerlan/php-settings-container/src/SettingsContainerAbstract.php 26
ERROR - 2025-06-18 14:20:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:00 --> Severity: error --> Exception: syntax error, unexpected '|', expecting variable (T_VARIABLE) /home/sexgaaop/testbwale.dolittletech.co.in/application/third_party/omnipay/vendor/chillerlan/php-settings-container/src/SettingsContainerAbstract.php 26
ERROR - 2025-06-18 14:20:14 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:14 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:14 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:14 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:14 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:14 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:14 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:14 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:14 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:14 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:14 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:14 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:14 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:14 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:14 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:14 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:14 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:14 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:14 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:14 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:14 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:14 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:14 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:14 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:14 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:14 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:14 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:14 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:14 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:14 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:14 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:14 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:14 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:14 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:14 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:14 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:14 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:14 --> Severity: error --> Exception: syntax error, unexpected '|', expecting variable (T_VARIABLE) /home/sexgaaop/testbwale.dolittletech.co.in/application/third_party/omnipay/vendor/chillerlan/php-settings-container/src/SettingsContainerAbstract.php 26
ERROR - 2025-06-18 14:20:27 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:27 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:27 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:27 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:27 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:27 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:27 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:27 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:27 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:27 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:27 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:27 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:27 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:27 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:27 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:27 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:27 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:27 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:27 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:27 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:27 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:27 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:27 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:27 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:27 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:27 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:27 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:27 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:27 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:27 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:27 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:27 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:27 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:27 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:27 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:27 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:27 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:27 --> Severity: error --> Exception: syntax error, unexpected '|', expecting variable (T_VARIABLE) /home/sexgaaop/testbwale.dolittletech.co.in/application/third_party/omnipay/vendor/chillerlan/php-settings-container/src/SettingsContainerAbstract.php 26
ERROR - 2025-06-18 14:20:39 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:39 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:39 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:39 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:39 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:39 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:39 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:39 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:39 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:39 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:39 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:39 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:39 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:39 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:39 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:39 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:39 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:39 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:39 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:39 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:39 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:39 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:39 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:39 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:39 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:39 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:39 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:39 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:39 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:39 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:39 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:39 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:39 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:39 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:39 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:39 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:39 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:39 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:39 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:39 --> Severity: error --> Exception: syntax error, unexpected '|', expecting variable (T_VARIABLE) /home/sexgaaop/testbwale.dolittletech.co.in/application/third_party/omnipay/vendor/chillerlan/php-settings-container/src/SettingsContainerAbstract.php 26
ERROR - 2025-06-18 14:20:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:51 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:20:51 --> Severity: error --> Exception: syntax error, unexpected '|', expecting variable (T_VARIABLE) /home/sexgaaop/testbwale.dolittletech.co.in/application/third_party/omnipay/vendor/chillerlan/php-settings-container/src/SettingsContainerAbstract.php 26
ERROR - 2025-06-18 14:21:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:06 --> Severity: error --> Exception: syntax error, unexpected '|', expecting variable (T_VARIABLE) /home/sexgaaop/testbwale.dolittletech.co.in/application/third_party/omnipay/vendor/chillerlan/php-settings-container/src/SettingsContainerAbstract.php 26
ERROR - 2025-06-18 14:21:21 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:21 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:21 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:21 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:21 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:21 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:21 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:21 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:21 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:21 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:21 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:21 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:21 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:21 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:21 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:21 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:21 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:21 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:21 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:21 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:21 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:21 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:21 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:21 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:21 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:21 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:21 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:21 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:21 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:21 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:21 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:21 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:21 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:21 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:21 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:21 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:21 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:21 --> Severity: error --> Exception: syntax error, unexpected '|', expecting variable (T_VARIABLE) /home/sexgaaop/testbwale.dolittletech.co.in/application/third_party/omnipay/vendor/chillerlan/php-settings-container/src/SettingsContainerAbstract.php 26
ERROR - 2025-06-18 14:21:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:32 --> Severity: error --> Exception: syntax error, unexpected '|', expecting variable (T_VARIABLE) /home/sexgaaop/testbwale.dolittletech.co.in/application/third_party/omnipay/vendor/chillerlan/php-settings-container/src/SettingsContainerAbstract.php 26
ERROR - 2025-06-18 14:21:44 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:44 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:44 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:44 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:44 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:44 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:44 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:44 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:44 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:44 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:44 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:44 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:44 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:44 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:44 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:44 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:44 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:44 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:44 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:44 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:44 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:44 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:44 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:44 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:44 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:44 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:44 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:44 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:44 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:44 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:44 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:44 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:44 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:44 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:44 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:21:44 --> Severity: error --> Exception: syntax error, unexpected '|', expecting variable (T_VARIABLE) /home/sexgaaop/testbwale.dolittletech.co.in/application/third_party/omnipay/vendor/chillerlan/php-settings-container/src/SettingsContainerAbstract.php 26
ERROR - 2025-06-18 14:22:10 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:10 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:10 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:10 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:10 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:10 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:10 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:10 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:10 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:10 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:10 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:10 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:10 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:10 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:10 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:10 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:10 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:10 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:10 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:10 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:10 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:10 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:10 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:10 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:10 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:10 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:10 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:10 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:10 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:10 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:10 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:10 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:10 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:10 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:10 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:10 --> Severity: error --> Exception: syntax error, unexpected '|', expecting variable (T_VARIABLE) /home/sexgaaop/testbwale.dolittletech.co.in/application/third_party/omnipay/vendor/chillerlan/php-settings-container/src/SettingsContainerAbstract.php 26
ERROR - 2025-06-18 14:22:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:32 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:32 --> Severity: error --> Exception: syntax error, unexpected '|', expecting variable (T_VARIABLE) /home/sexgaaop/testbwale.dolittletech.co.in/application/third_party/omnipay/vendor/chillerlan/php-settings-container/src/SettingsContainerAbstract.php 26
ERROR - 2025-06-18 14:22:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:22:46 --> Severity: error --> Exception: syntax error, unexpected '|', expecting variable (T_VARIABLE) /home/sexgaaop/testbwale.dolittletech.co.in/application/third_party/omnipay/vendor/chillerlan/php-settings-container/src/SettingsContainerAbstract.php 26
ERROR - 2025-06-18 14:23:20 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:20 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:20 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:20 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:20 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:20 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:20 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:20 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:20 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:20 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:20 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:20 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:20 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:20 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:20 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:20 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:20 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:20 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:20 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:20 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:20 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:20 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:20 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:20 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:20 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:20 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:20 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:20 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:20 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:20 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:20 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:20 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:20 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:20 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:20 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:20 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:20 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:20 --> Severity: error --> Exception: syntax error, unexpected '|', expecting variable (T_VARIABLE) /home/sexgaaop/testbwale.dolittletech.co.in/application/third_party/omnipay/vendor/chillerlan/php-settings-container/src/SettingsContainerAbstract.php 26
ERROR - 2025-06-18 14:23:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:35 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:23:35 --> Severity: error --> Exception: syntax error, unexpected '|', expecting variable (T_VARIABLE) /home/sexgaaop/testbwale.dolittletech.co.in/application/third_party/omnipay/vendor/chillerlan/php-settings-container/src/SettingsContainerAbstract.php 26
ERROR - 2025-06-18 14:33:24 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:24 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:24 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:24 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:24 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:24 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:24 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:24 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:24 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:24 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:24 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:24 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:24 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:24 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:24 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:24 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:24 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:24 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:24 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:24 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:24 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:24 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:24 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:24 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:24 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:24 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:24 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:24 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:24 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:24 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:24 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:24 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:24 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:24 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:24 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:24 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:24 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:24 --> Severity: error --> Exception: syntax error, unexpected '|', expecting variable (T_VARIABLE) /home/sexgaaop/testbwale.dolittletech.co.in/application/third_party/omnipay/vendor/chillerlan/php-settings-container/src/SettingsContainerAbstract.php 26
ERROR - 2025-06-18 14:33:42 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:42 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:42 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:42 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:42 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:42 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:42 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:42 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:42 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:42 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:42 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:42 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:42 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:42 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:42 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:42 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:42 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:42 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:42 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:42 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:42 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:42 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:42 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:42 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:42 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:42 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:42 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:42 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:42 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:42 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:42 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:42 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:42 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:42 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:42 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:42 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:42 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:42 --> Severity: error --> Exception: syntax error, unexpected '|', expecting variable (T_VARIABLE) /home/sexgaaop/testbwale.dolittletech.co.in/application/third_party/omnipay/vendor/chillerlan/php-settings-container/src/SettingsContainerAbstract.php 26
ERROR - 2025-06-18 14:33:57 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:57 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:57 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:57 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:57 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:57 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:57 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:57 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:57 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:57 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:57 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:57 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:57 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:57 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:57 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:57 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:57 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:57 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:57 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:57 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:57 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:57 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:57 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:57 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:57 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:57 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:57 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:57 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:57 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:57 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:57 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:57 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:57 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:57 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:57 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:57 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:57 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:33:57 --> Severity: error --> Exception: syntax error, unexpected '|', expecting variable (T_VARIABLE) /home/sexgaaop/testbwale.dolittletech.co.in/application/third_party/omnipay/vendor/chillerlan/php-settings-container/src/SettingsContainerAbstract.php 26
ERROR - 2025-06-18 14:34:12 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:34:12 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:34:12 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:34:12 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:34:12 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:34:12 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:34:12 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:34:12 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:34:12 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:34:12 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:34:12 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:34:12 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:34:12 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:34:12 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:34:12 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:34:12 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:34:12 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:34:12 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:34:12 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:34:12 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:34:12 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:34:12 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:34:12 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:34:12 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:34:12 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:34:12 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:34:12 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:34:12 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:34:12 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:34:12 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:34:12 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:34:12 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:34:12 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:34:12 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:34:12 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:34:12 --> Severity: error --> Exception: syntax error, unexpected '|', expecting variable (T_VARIABLE) /home/sexgaaop/testbwale.dolittletech.co.in/application/third_party/omnipay/vendor/chillerlan/php-settings-container/src/SettingsContainerAbstract.php 26
ERROR - 2025-06-18 14:35:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:33 --> Severity: error --> Exception: syntax error, unexpected '|', expecting variable (T_VARIABLE) /home/sexgaaop/testbwale.dolittletech.co.in/application/third_party/omnipay/vendor/chillerlan/php-settings-container/src/SettingsContainerAbstract.php 26
ERROR - 2025-06-18 14:35:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:47 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:35:47 --> Severity: error --> Exception: syntax error, unexpected '|', expecting variable (T_VARIABLE) /home/sexgaaop/testbwale.dolittletech.co.in/application/third_party/omnipay/vendor/chillerlan/php-settings-container/src/SettingsContainerAbstract.php 26
ERROR - 2025-06-18 14:36:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:00 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:00 --> Severity: error --> Exception: syntax error, unexpected '|', expecting variable (T_VARIABLE) /home/sexgaaop/testbwale.dolittletech.co.in/application/third_party/omnipay/vendor/chillerlan/php-settings-container/src/SettingsContainerAbstract.php 26
ERROR - 2025-06-18 14:36:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:17 --> Severity: error --> Exception: syntax error, unexpected '|', expecting variable (T_VARIABLE) /home/sexgaaop/testbwale.dolittletech.co.in/application/third_party/omnipay/vendor/chillerlan/php-settings-container/src/SettingsContainerAbstract.php 26
ERROR - 2025-06-18 14:36:31 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:31 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:31 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:31 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:31 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:31 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:31 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:31 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:31 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:31 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:31 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:31 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:31 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:31 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:31 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:31 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:31 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:31 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:31 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:31 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:31 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:31 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:31 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:31 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:31 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:31 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:31 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:31 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:31 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:31 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:31 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:31 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:31 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:31 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:31 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:31 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:31 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:31 --> Severity: error --> Exception: syntax error, unexpected '|', expecting variable (T_VARIABLE) /home/sexgaaop/testbwale.dolittletech.co.in/application/third_party/omnipay/vendor/chillerlan/php-settings-container/src/SettingsContainerAbstract.php 26
ERROR - 2025-06-18 14:36:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:43 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:43 --> Severity: error --> Exception: syntax error, unexpected '|', expecting variable (T_VARIABLE) /home/sexgaaop/testbwale.dolittletech.co.in/application/third_party/omnipay/vendor/chillerlan/php-settings-container/src/SettingsContainerAbstract.php 26
ERROR - 2025-06-18 14:36:43 --> Severity: Warning --> move_uploaded_file(https://testbwale.dolittletech.co.in/uploads/student_documents/1350/1750237603-23782109685281a3e437d!027.jpg): failed to open stream: HTTP wrapper does not support writeable connections /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-06-18 14:36:43 --> Severity: Warning --> move_uploaded_file(): Unable to move '/tmp/phpnUUMXl' to 'https://testbwale.dolittletech.co.in/uploads/student_documents/1350/1750237603-23782109685281a3e437d!027.jpg' /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-06-18 14:36:43 --> Severity: Warning --> move_uploaded_file(https://testbwale.dolittletech.co.in/uploads/student_documents/1350/1750237603-1838271840685281a3e64e2!028.jpg): failed to open stream: HTTP wrapper does not support writeable connections /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-06-18 14:36:43 --> Severity: Warning --> move_uploaded_file(): Unable to move '/tmp/php5znwI8' to 'https://testbwale.dolittletech.co.in/uploads/student_documents/1350/1750237603-1838271840685281a3e64e2!028.jpg' /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-06-18 14:36:43 --> Severity: Warning --> move_uploaded_file(https://testbwale.dolittletech.co.in/uploads/student_documents/1350/1750237603-154244554685281a3e6836!029.jpg): failed to open stream: HTTP wrapper does not support writeable connections /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-06-18 14:36:43 --> Severity: Warning --> move_uploaded_file(): Unable to move '/tmp/phpRrDVGS' to 'https://testbwale.dolittletech.co.in/uploads/student_documents/1350/1750237603-154244554685281a3e6836!029.jpg' /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-06-18 14:36:43 --> Severity: Warning --> move_uploaded_file(https://testbwale.dolittletech.co.in/uploads/student_documents/1350/1750237603-1868176815685281a3e6a9f!030.jpg): failed to open stream: HTTP wrapper does not support writeable connections /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-06-18 14:36:43 --> Severity: Warning --> move_uploaded_file(): Unable to move '/tmp/phpX33Dvq' to 'https://testbwale.dolittletech.co.in/uploads/student_documents/1350/1750237603-1868176815685281a3e6a9f!030.jpg' /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-06-18 14:36:55 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:55 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:55 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:55 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:55 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:55 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:55 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:55 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:55 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:55 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:55 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:55 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:55 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:55 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:55 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:55 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:55 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:55 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:55 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:55 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:55 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:55 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:55 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:55 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:55 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:55 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:55 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:55 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:55 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:55 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:55 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:55 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:55 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:55 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:55 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:36:55 --> Severity: error --> Exception: syntax error, unexpected '|', expecting variable (T_VARIABLE) /home/sexgaaop/testbwale.dolittletech.co.in/application/third_party/omnipay/vendor/chillerlan/php-settings-container/src/SettingsContainerAbstract.php 26
ERROR - 2025-06-18 14:37:08 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:08 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:08 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:08 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:08 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:08 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:08 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:08 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:08 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:08 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:08 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:08 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:08 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:08 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:08 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:08 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:08 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:08 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:08 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:08 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:08 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:08 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:08 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:08 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:08 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:08 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:08 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:08 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:08 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:08 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:08 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:08 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:08 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:08 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:08 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:08 --> Severity: error --> Exception: syntax error, unexpected '|', expecting variable (T_VARIABLE) /home/sexgaaop/testbwale.dolittletech.co.in/application/third_party/omnipay/vendor/chillerlan/php-settings-container/src/SettingsContainerAbstract.php 26
ERROR - 2025-06-18 14:37:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:22 --> Severity: error --> Exception: syntax error, unexpected '|', expecting variable (T_VARIABLE) /home/sexgaaop/testbwale.dolittletech.co.in/application/third_party/omnipay/vendor/chillerlan/php-settings-container/src/SettingsContainerAbstract.php 26
ERROR - 2025-06-18 14:37:37 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:37 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:37 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:37 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:37 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:37 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:37 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:37 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:37 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:37 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:37 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:37 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:37 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:37 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:37 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:37 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:37 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:37 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:37 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:37 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:37 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:37 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:37 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:37 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:37 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:37 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:37 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:37 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:37 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:37 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:37 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:37 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:37 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:37 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:37 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:37 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:37 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:37 --> Severity: error --> Exception: syntax error, unexpected '|', expecting variable (T_VARIABLE) /home/sexgaaop/testbwale.dolittletech.co.in/application/third_party/omnipay/vendor/chillerlan/php-settings-container/src/SettingsContainerAbstract.php 26
ERROR - 2025-06-18 14:37:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:53 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:37:53 --> Severity: error --> Exception: syntax error, unexpected '|', expecting variable (T_VARIABLE) /home/sexgaaop/testbwale.dolittletech.co.in/application/third_party/omnipay/vendor/chillerlan/php-settings-container/src/SettingsContainerAbstract.php 26
ERROR - 2025-06-18 14:38:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:06 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:06 --> Severity: error --> Exception: syntax error, unexpected '|', expecting variable (T_VARIABLE) /home/sexgaaop/testbwale.dolittletech.co.in/application/third_party/omnipay/vendor/chillerlan/php-settings-container/src/SettingsContainerAbstract.php 26
ERROR - 2025-06-18 14:38:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:22 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:22 --> Severity: error --> Exception: syntax error, unexpected '|', expecting variable (T_VARIABLE) /home/sexgaaop/testbwale.dolittletech.co.in/application/third_party/omnipay/vendor/chillerlan/php-settings-container/src/SettingsContainerAbstract.php 26
ERROR - 2025-06-18 14:38:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:33 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:33 --> Severity: error --> Exception: syntax error, unexpected '|', expecting variable (T_VARIABLE) /home/sexgaaop/testbwale.dolittletech.co.in/application/third_party/omnipay/vendor/chillerlan/php-settings-container/src/SettingsContainerAbstract.php 26
ERROR - 2025-06-18 14:38:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:48 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:38:48 --> Severity: error --> Exception: syntax error, unexpected '|', expecting variable (T_VARIABLE) /home/sexgaaop/testbwale.dolittletech.co.in/application/third_party/omnipay/vendor/chillerlan/php-settings-container/src/SettingsContainerAbstract.php 26
ERROR - 2025-06-18 14:39:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:03 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:03 --> Severity: error --> Exception: syntax error, unexpected '|', expecting variable (T_VARIABLE) /home/sexgaaop/testbwale.dolittletech.co.in/application/third_party/omnipay/vendor/chillerlan/php-settings-container/src/SettingsContainerAbstract.php 26
ERROR - 2025-06-18 14:39:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:17 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:17 --> Severity: error --> Exception: syntax error, unexpected '|', expecting variable (T_VARIABLE) /home/sexgaaop/testbwale.dolittletech.co.in/application/third_party/omnipay/vendor/chillerlan/php-settings-container/src/SettingsContainerAbstract.php 26
ERROR - 2025-06-18 14:39:30 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:30 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:30 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:30 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:30 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:30 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:30 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:30 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:30 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:30 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:30 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:30 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:30 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:30 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:30 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:30 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:30 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:30 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:30 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:30 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:30 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:30 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:30 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:30 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:30 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:30 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:30 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:30 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:30 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:30 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:30 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:30 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:30 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:30 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:30 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:30 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:30 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:30 --> Severity: error --> Exception: syntax error, unexpected '|', expecting variable (T_VARIABLE) /home/sexgaaop/testbwale.dolittletech.co.in/application/third_party/omnipay/vendor/chillerlan/php-settings-container/src/SettingsContainerAbstract.php 26
ERROR - 2025-06-18 14:39:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:46 --> Severity: Warning --> imagefilledpolygon() expects exactly 4 parameters, 3 given /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Zend/Barcode/Renderer/Image.php 377
ERROR - 2025-06-18 14:39:46 --> Severity: error --> Exception: syntax error, unexpected '|', expecting variable (T_VARIABLE) /home/sexgaaop/testbwale.dolittletech.co.in/application/third_party/omnipay/vendor/chillerlan/php-settings-container/src/SettingsContainerAbstract.php 26
ERROR - 2025-06-18 14:40:34 --> Severity: Warning --> array_map(): Expected parameter 2 to be an array, string given /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Subjectgroup_model.php 379
ERROR - 2025-06-18 14:40:34 --> Severity: Warning --> implode(): Invalid arguments passed /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Subjectgroup_model.php 380
ERROR - 2025-06-18 14:40:34 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ')
            AND subject_groups.session_id = '28' 
             
        ORD...' at line 12 - Invalid query: 
        SELECT 
            DISTINCT subject_groups.id AS subject_group_id,
            subject_groups.name
        FROM 
            subject_group_class_sections 
        INNER JOIN 
            class_sections ON class_sections.id = subject_group_class_sections.class_section_id 
        INNER JOIN 
            subject_groups ON subject_groups.id = subject_group_class_sections.subject_group_id 
        WHERE 
            class_sections.class_id = '40' 
            AND class_sections.section_id IN ()
            AND subject_groups.session_id = '28' 
             
        ORDER BY subject_groups.id DESC
        
ERROR - 2025-06-18 14:42:59 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 14:42:59 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 14:42:59 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 14:42:59 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 14:42:59 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 14:42:59 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 14:42:59 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 14:42:59 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 14:42:59 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 14:42:59 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 14:42:59 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 14:42:59 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 14:42:59 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 14:42:59 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 14:42:59 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 14:42:59 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 14:42:59 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 14:42:59 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 14:42:59 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 14:42:59 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 14:42:59 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 14:42:59 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 14:42:59 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 14:42:59 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 14:42:59 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 14:42:59 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 14:42:59 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 14:42:59 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 14:42:59 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 14:42:59 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 14:42:59 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 14:42:59 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 14:42:59 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 14:42:59 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 14:42:59 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 14:42:59 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 14:42:59 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 14:42:59 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 14:42:59 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 14:42:59 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 14:42:59 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 14:42:59 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 14:42:59 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 14:42:59 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 14:42:59 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 14:42:59 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 14:42:59 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 14:42:59 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 14:42:59 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 14:42:59 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 14:42:59 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 14:42:59 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 14:42:59 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 14:42:59 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 14:42:59 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 14:43:15 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 14:43:37 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 14:43:46 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 14:44:18 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 14:44:23 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 14:46:25 --> Severity: Warning --> array_map(): Expected parameter 2 to be an array, string given /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Subjectgroup_model.php 379
ERROR - 2025-06-18 14:46:25 --> Severity: Warning --> implode(): Invalid arguments passed /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Subjectgroup_model.php 380
ERROR - 2025-06-18 14:46:25 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ')
            AND subject_groups.session_id = '28' 
             
        ORD...' at line 12 - Invalid query: 
        SELECT 
            DISTINCT subject_groups.id AS subject_group_id,
            subject_groups.name
        FROM 
            subject_group_class_sections 
        INNER JOIN 
            class_sections ON class_sections.id = subject_group_class_sections.class_section_id 
        INNER JOIN 
            subject_groups ON subject_groups.id = subject_group_class_sections.subject_group_id 
        WHERE 
            class_sections.class_id = '24' 
            AND class_sections.section_id IN ()
            AND subject_groups.session_id = '28' 
             
        ORDER BY subject_groups.id DESC
        
ERROR - 2025-06-18 14:47:25 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 14:47:28 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 14:48:14 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 14:48:25 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 14:49:09 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 14:50:28 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 14:50:35 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 14:57:11 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 14:57:29 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 14:58:49 --> Severity: Warning --> move_uploaded_file(https://testbwale.dolittletech.co.in/uploads/student_documents/1352/1750238929-704377893685286d13bea7!035.jpg): failed to open stream: HTTP wrapper does not support writeable connections /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-06-18 14:58:49 --> Severity: Warning --> move_uploaded_file(): Unable to move '/tmp/phpHoKqTA' to 'https://testbwale.dolittletech.co.in/uploads/student_documents/1352/1750238929-704377893685286d13bea7!035.jpg' /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-06-18 14:58:49 --> Severity: Warning --> move_uploaded_file(https://testbwale.dolittletech.co.in/uploads/student_documents/1352/1750238929-325922561685286d13c3ac!036.jpg): failed to open stream: HTTP wrapper does not support writeable connections /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-06-18 14:58:49 --> Severity: Warning --> move_uploaded_file(): Unable to move '/tmp/phpMpNnCy' to 'https://testbwale.dolittletech.co.in/uploads/student_documents/1352/1750238929-325922561685286d13c3ac!036.jpg' /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-06-18 15:07:08 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-18 15:07:12 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-18 15:13:54 --> Severity: Warning --> move_uploaded_file(https://testbwale.dolittletech.co.in/uploads/student_documents/1354/1750239834-24374026068528a5a3597d!037.jpg): failed to open stream: HTTP wrapper does not support writeable connections /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-06-18 15:13:54 --> Severity: Warning --> move_uploaded_file(): Unable to move '/tmp/phpHcoWft' to 'https://testbwale.dolittletech.co.in/uploads/student_documents/1354/1750239834-24374026068528a5a3597d!037.jpg' /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-06-18 15:13:54 --> Severity: Warning --> move_uploaded_file(https://testbwale.dolittletech.co.in/uploads/student_documents/1354/1750239834-92905953668528a5a35f5e!038.jpg): failed to open stream: HTTP wrapper does not support writeable connections /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-06-18 15:13:54 --> Severity: Warning --> move_uploaded_file(): Unable to move '/tmp/phpl8ZmiP' to 'https://testbwale.dolittletech.co.in/uploads/student_documents/1354/1750239834-92905953668528a5a35f5e!038.jpg' /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-06-18 15:13:54 --> Severity: Warning --> move_uploaded_file(https://testbwale.dolittletech.co.in/uploads/student_documents/1354/1750239834-109705283568528a5a36411!039.jpg): failed to open stream: HTTP wrapper does not support writeable connections /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-06-18 15:13:54 --> Severity: Warning --> move_uploaded_file(): Unable to move '/tmp/phpjsOif5' to 'https://testbwale.dolittletech.co.in/uploads/student_documents/1354/1750239834-109705283568528a5a36411!039.jpg' /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-06-18 15:16:44 --> Could not find the language line "student_fee"
ERROR - 2025-06-18 15:16:44 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-18 15:16:59 --> Could not find the language line "student_fee"
ERROR - 2025-06-18 15:17:00 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-18 15:22:11 --> Severity: Warning --> array_map(): Expected parameter 2 to be an array, string given /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Subjectgroup_model.php 379
ERROR - 2025-06-18 15:22:11 --> Severity: Warning --> implode(): Invalid arguments passed /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Subjectgroup_model.php 380
ERROR - 2025-06-18 15:22:11 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ')
            AND subject_groups.session_id = '28' 
             
        ORD...' at line 12 - Invalid query: 
        SELECT 
            DISTINCT subject_groups.id AS subject_group_id,
            subject_groups.name
        FROM 
            subject_group_class_sections 
        INNER JOIN 
            class_sections ON class_sections.id = subject_group_class_sections.class_section_id 
        INNER JOIN 
            subject_groups ON subject_groups.id = subject_group_class_sections.subject_group_id 
        WHERE 
            class_sections.class_id = '39' 
            AND class_sections.section_id IN ()
            AND subject_groups.session_id = '28' 
             
        ORDER BY subject_groups.id DESC
        
ERROR - 2025-06-18 15:22:44 --> Could not find the language line "student_fee"
ERROR - 2025-06-18 15:22:44 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-18 15:23:14 --> Could not find the language line "student_fee"
ERROR - 2025-06-18 15:23:14 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-18 15:24:22 --> Could not find the language line "student_fee"
ERROR - 2025-06-18 15:24:23 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-18 15:24:38 --> Severity: Warning --> array_map(): Expected parameter 2 to be an array, string given /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Subjectgroup_model.php 379
ERROR - 2025-06-18 15:24:38 --> Severity: Warning --> implode(): Invalid arguments passed /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Subjectgroup_model.php 380
ERROR - 2025-06-18 15:24:38 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ')
            AND subject_groups.session_id = '28' 
             
        ORD...' at line 12 - Invalid query: 
        SELECT 
            DISTINCT subject_groups.id AS subject_group_id,
            subject_groups.name
        FROM 
            subject_group_class_sections 
        INNER JOIN 
            class_sections ON class_sections.id = subject_group_class_sections.class_section_id 
        INNER JOIN 
            subject_groups ON subject_groups.id = subject_group_class_sections.subject_group_id 
        WHERE 
            class_sections.class_id = '40' 
            AND class_sections.section_id IN ()
            AND subject_groups.session_id = '28' 
             
        ORDER BY subject_groups.id DESC
        
ERROR - 2025-06-18 15:27:09 --> Could not find the language line "student_fee"
ERROR - 2025-06-18 15:27:10 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-18 15:27:23 --> Could not find the language line "student_fee"
ERROR - 2025-06-18 15:27:23 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-18 15:27:46 --> Could not find the language line "student_fee"
ERROR - 2025-06-18 15:27:46 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-18 15:29:59 --> Could not find the language line "student_fee"
ERROR - 2025-06-18 15:29:59 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-18 15:30:10 --> Could not find the language line "student_fee"
ERROR - 2025-06-18 15:30:12 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-18 15:30:39 --> Could not find the language line "student_fee"
ERROR - 2025-06-18 15:30:39 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-18 15:33:58 --> Could not find the language line "student_fee"
ERROR - 2025-06-18 15:33:59 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-18 15:34:17 --> Could not find the language line "student_fee"
ERROR - 2025-06-18 15:34:18 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-18 15:34:43 --> Could not find the language line "student_fee"
ERROR - 2025-06-18 15:34:44 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-18 15:37:09 --> Could not find the language line "student_fee"
ERROR - 2025-06-18 15:37:09 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-18 15:37:46 --> Could not find the language line "student_fee"
ERROR - 2025-06-18 15:37:46 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-18 15:38:09 --> Could not find the language line "student_fee"
ERROR - 2025-06-18 15:38:10 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-18 15:48:10 --> Severity: Warning --> file_get_contents(https://testbwale.dolittletech.co.in/uploads/student_documents/1335/): failed to open stream: HTTP request failed! HTTP/1.0 404 Not Found
 /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 43
ERROR - 2025-06-18 15:48:35 --> Severity: Warning --> file_get_contents(https://testbwale.dolittletech.co.in/uploads/student_documents/1335/): failed to open stream: HTTP request failed! HTTP/1.0 404 Not Found
 /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 43
ERROR - 2025-06-18 15:49:30 --> Severity: Warning --> file_get_contents(https://testbwale.dolittletech.co.in/uploads/student_documents/1335/): failed to open stream: HTTP request failed! HTTP/1.0 404 Not Found
 /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 43
ERROR - 2025-06-18 15:55:40 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 15:55:49 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:03:55 --> Could not find the language line "student_fee"
ERROR - 2025-06-18 16:03:56 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-18 16:06:43 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:13:59 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 16:14:43 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 16:14:53 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 16:15:17 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 16:17:01 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-18 16:17:01 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-18 16:17:01 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-18 16:17:01 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-06-18 16:17:01 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-18 16:17:01 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-18 16:17:01 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-18 16:17:01 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-18 16:17:01 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-18 16:17:14 --> Query error: Unknown column 'staff_attendance.out_time' in 'SELECT' - Invalid query: select  staff_attendance.out_time,staff_attendance.in_time,staff_attendance.staff_attendance_type_id,staff_attendance.created_at as attendence_dt,staff_attendance.biometric_attendence,staff_attendance.qrcode_attendance,staff_attendance.user_agent,staff_attendance.biometric_device_data,staff_attendance.remark,staff.name,staff.surname,staff.employee_id,staff.contact_no,staff.email,roles.name as user_type,roles.id as role_id,IFNULL(staff_attendance.date, 'xxx') as date, IFNULL(staff_attendance.id, 0) as id, staff.id as staff_id ,staff_attendance_type.type as `att_type`,staff_attendance_type.key_value as `key`,staff_attendance_type.long_lang_name,staff_attendance_type.long_name_style from staff left join staff_roles on (staff.id = staff_roles.staff_id) left join roles on (roles.id = staff_roles.role_id) left join staff_attendance on (staff.id = staff_attendance.staff_id) and staff_attendance.date = '2025-06-18' left join staff_attendance_type on staff_attendance_type.id = staff_attendance.staff_attendance_type_id where roles.name = 'Teacher' and staff.is_active = 1 
ERROR - 2025-06-18 16:17:53 --> Query error: Unknown column 'staff_attendance.in_time' in 'SELECT' - Invalid query: select  staff_attendance.out_time,staff_attendance.in_time,staff_attendance.staff_attendance_type_id,staff_attendance.created_at as attendence_dt,staff_attendance.biometric_attendence,staff_attendance.qrcode_attendance,staff_attendance.user_agent,staff_attendance.biometric_device_data,staff_attendance.remark,staff.name,staff.surname,staff.employee_id,staff.contact_no,staff.email,roles.name as user_type,roles.id as role_id,IFNULL(staff_attendance.date, 'xxx') as date, IFNULL(staff_attendance.id, 0) as id, staff.id as staff_id ,staff_attendance_type.type as `att_type`,staff_attendance_type.key_value as `key`,staff_attendance_type.long_lang_name,staff_attendance_type.long_name_style from staff left join staff_roles on (staff.id = staff_roles.staff_id) left join roles on (roles.id = staff_roles.role_id) left join staff_attendance on (staff.id = staff_attendance.staff_id) and staff_attendance.date = '2025-06-18' left join staff_attendance_type on staff_attendance_type.id = staff_attendance.staff_attendance_type_id where roles.name = 'Teacher' and staff.is_active = 1 
ERROR - 2025-06-18 16:18:19 --> Query error: Unknown column 'staff_attendance.biometric_attendence' in 'SELECT' - Invalid query: select  staff_attendance.out_time,staff_attendance.in_time,staff_attendance.staff_attendance_type_id,staff_attendance.created_at as attendence_dt,staff_attendance.biometric_attendence,staff_attendance.qrcode_attendance,staff_attendance.user_agent,staff_attendance.biometric_device_data,staff_attendance.remark,staff.name,staff.surname,staff.employee_id,staff.contact_no,staff.email,roles.name as user_type,roles.id as role_id,IFNULL(staff_attendance.date, 'xxx') as date, IFNULL(staff_attendance.id, 0) as id, staff.id as staff_id ,staff_attendance_type.type as `att_type`,staff_attendance_type.key_value as `key`,staff_attendance_type.long_lang_name,staff_attendance_type.long_name_style from staff left join staff_roles on (staff.id = staff_roles.staff_id) left join roles on (roles.id = staff_roles.role_id) left join staff_attendance on (staff.id = staff_attendance.staff_id) and staff_attendance.date = '2025-06-18' left join staff_attendance_type on staff_attendance_type.id = staff_attendance.staff_attendance_type_id where roles.name = 'Teacher' and staff.is_active = 1 
ERROR - 2025-06-18 16:18:45 --> Query error: Unknown column 'staff_attendance.qrcode_attendance' in 'SELECT' - Invalid query: select  staff_attendance.out_time,staff_attendance.in_time,staff_attendance.staff_attendance_type_id,staff_attendance.created_at as attendence_dt,staff_attendance.biometric_attendence,staff_attendance.qrcode_attendance,staff_attendance.user_agent,staff_attendance.biometric_device_data,staff_attendance.remark,staff.name,staff.surname,staff.employee_id,staff.contact_no,staff.email,roles.name as user_type,roles.id as role_id,IFNULL(staff_attendance.date, 'xxx') as date, IFNULL(staff_attendance.id, 0) as id, staff.id as staff_id ,staff_attendance_type.type as `att_type`,staff_attendance_type.key_value as `key`,staff_attendance_type.long_lang_name,staff_attendance_type.long_name_style from staff left join staff_roles on (staff.id = staff_roles.staff_id) left join roles on (roles.id = staff_roles.role_id) left join staff_attendance on (staff.id = staff_attendance.staff_id) and staff_attendance.date = '2025-06-18' left join staff_attendance_type on staff_attendance_type.id = staff_attendance.staff_attendance_type_id where roles.name = 'Teacher' and staff.is_active = 1 
ERROR - 2025-06-18 16:19:07 --> Query error: Unknown column 'staff_attendance.user_agent' in 'SELECT' - Invalid query: select  staff_attendance.out_time,staff_attendance.in_time,staff_attendance.staff_attendance_type_id,staff_attendance.created_at as attendence_dt,staff_attendance.biometric_attendence,staff_attendance.qrcode_attendance,staff_attendance.user_agent,staff_attendance.biometric_device_data,staff_attendance.remark,staff.name,staff.surname,staff.employee_id,staff.contact_no,staff.email,roles.name as user_type,roles.id as role_id,IFNULL(staff_attendance.date, 'xxx') as date, IFNULL(staff_attendance.id, 0) as id, staff.id as staff_id ,staff_attendance_type.type as `att_type`,staff_attendance_type.key_value as `key`,staff_attendance_type.long_lang_name,staff_attendance_type.long_name_style from staff left join staff_roles on (staff.id = staff_roles.staff_id) left join roles on (roles.id = staff_roles.role_id) left join staff_attendance on (staff.id = staff_attendance.staff_id) and staff_attendance.date = '2025-06-18' left join staff_attendance_type on staff_attendance_type.id = staff_attendance.staff_attendance_type_id where roles.name = 'Teacher' and staff.is_active = 1 
ERROR - 2025-06-18 16:19:27 --> Query error: Unknown column 'staff_attendance.biometric_device_data' in 'SELECT' - Invalid query: select  staff_attendance.out_time,staff_attendance.in_time,staff_attendance.staff_attendance_type_id,staff_attendance.created_at as attendence_dt,staff_attendance.biometric_attendence,staff_attendance.qrcode_attendance,staff_attendance.user_agent,staff_attendance.biometric_device_data,staff_attendance.remark,staff.name,staff.surname,staff.employee_id,staff.contact_no,staff.email,roles.name as user_type,roles.id as role_id,IFNULL(staff_attendance.date, 'xxx') as date, IFNULL(staff_attendance.id, 0) as id, staff.id as staff_id ,staff_attendance_type.type as `att_type`,staff_attendance_type.key_value as `key`,staff_attendance_type.long_lang_name,staff_attendance_type.long_name_style from staff left join staff_roles on (staff.id = staff_roles.staff_id) left join roles on (roles.id = staff_roles.role_id) left join staff_attendance on (staff.id = staff_attendance.staff_id) and staff_attendance.date = '2025-06-18' left join staff_attendance_type on staff_attendance_type.id = staff_attendance.staff_attendance_type_id where roles.name = 'Teacher' and staff.is_active = 1 
ERROR - 2025-06-18 16:19:53 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-18 16:19:53 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-18 16:19:53 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-18 16:19:53 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-06-18 16:19:53 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-18 16:19:53 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-18 16:19:53 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-18 16:19:53 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-18 16:19:53 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-18 16:19:53 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:19:53 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:19:53 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:19:53 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:19:53 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:19:53 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:19:53 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:19:53 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:19:53 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:19:53 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:19:53 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:19:53 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:19:53 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:19:53 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:19:53 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:19:53 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:19:53 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:19:53 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:19:53 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:19:53 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:19:53 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:19:53 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:19:53 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:19:53 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:19:53 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:19:53 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:19:53 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:19:53 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:19:53 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:19:53 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:19:53 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:19:53 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:19:53 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:19:53 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:19:53 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:19:53 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:19:53 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:19:53 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:19:53 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:19:53 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:19:53 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:19:53 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:19:53 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:19:53 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:19:53 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:19:53 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:19:53 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:19:53 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:19:53 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:19:53 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:19:53 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:19:53 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:19:53 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:19:53 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:20:24 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-18 16:20:24 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-18 16:20:24 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-18 16:20:24 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-06-18 16:20:24 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-18 16:20:24 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-18 16:20:24 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-18 16:20:24 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-18 16:20:24 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-18 16:20:24 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:20:24 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:20:24 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:20:24 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:20:24 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:20:24 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:20:24 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:20:24 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:20:24 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:20:24 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:20:24 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:20:24 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:20:24 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:20:24 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:20:24 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:20:24 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:20:24 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:20:24 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:20:24 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:20:24 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:20:24 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:20:24 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:20:24 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:20:24 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:20:24 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:20:24 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:20:24 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:20:24 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:20:24 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:20:24 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:20:24 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:20:24 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:20:24 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:20:24 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:20:24 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:20:24 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:20:24 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:20:24 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:20:24 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:20:24 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:20:24 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:20:24 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:20:24 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:20:24 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:20:24 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:20:24 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:20:24 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:20:24 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:20:24 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:20:24 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:20:24 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:20:24 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:20:24 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:20:24 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:20:29 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-18 16:20:29 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-18 16:20:29 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-18 16:20:29 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-06-18 16:20:29 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-18 16:20:30 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-18 16:20:30 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-18 16:20:30 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-18 16:20:30 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-18 16:22:39 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:26:42 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:27:03 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-18 16:27:03 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-18 16:27:03 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-18 16:27:03 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-06-18 16:27:03 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-18 16:27:03 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-18 16:27:03 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-18 16:27:03 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-18 16:27:03 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-18 16:27:13 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-18 16:27:13 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-18 16:27:13 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-18 16:27:13 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-06-18 16:27:13 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-18 16:27:13 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-18 16:27:13 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-18 16:27:13 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-18 16:27:13 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-18 16:27:13 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:27:13 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:27:13 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:27:13 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:27:13 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:27:13 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:27:13 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:27:13 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:27:13 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:27:13 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:27:13 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:27:13 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:27:13 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:27:13 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:27:13 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:27:13 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:27:13 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:27:13 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:27:13 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:27:13 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:27:13 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:27:13 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:27:13 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:27:13 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:27:13 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:27:13 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:27:13 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:27:13 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:27:13 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:27:13 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:27:13 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:27:13 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:27:13 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:27:13 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:27:13 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:27:13 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:27:13 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:27:13 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:27:13 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:27:13 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:27:13 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:27:13 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:27:13 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:27:13 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:27:13 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:27:13 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:27:13 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:27:13 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:27:13 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:27:13 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:27:13 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:27:13 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:27:13 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 16:27:13 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-18 17:11:18 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 17:11:26 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 17:13:21 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 17:15:54 --> Could not find the language line "parentidcards"
ERROR - 2025-06-18 17:15:54 --> Could not find the language line "parentidcards"
ERROR - 2025-06-18 17:15:54 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 17:15:55 --> Could not find the language line "parentidcards"
ERROR - 2025-06-18 17:16:03 --> Could not find the language line "parentidcards"
ERROR - 2025-06-18 17:16:03 --> Could not find the language line "parentidcards"
ERROR - 2025-06-18 17:16:03 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 17:16:50 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 17:16:54 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 17:19:56 --> Could not find the language line "by_date1"
ERROR - 2025-06-18 18:07:37 --> Severity: Warning --> array_map(): Expected parameter 2 to be an array, string given /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Subjectgroup_model.php 379
ERROR - 2025-06-18 18:07:37 --> Severity: Warning --> implode(): Invalid arguments passed /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Subjectgroup_model.php 380
ERROR - 2025-06-18 18:07:37 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ')
            AND subject_groups.session_id = '28' 
             
        ORD...' at line 12 - Invalid query: 
        SELECT 
            DISTINCT subject_groups.id AS subject_group_id,
            subject_groups.name
        FROM 
            subject_group_class_sections 
        INNER JOIN 
            class_sections ON class_sections.id = subject_group_class_sections.class_section_id 
        INNER JOIN 
            subject_groups ON subject_groups.id = subject_group_class_sections.subject_group_id 
        WHERE 
            class_sections.class_id = '37' 
            AND class_sections.section_id IN ()
            AND subject_groups.session_id = '28' 
             
        ORDER BY subject_groups.id DESC
        
ERROR - 2025-06-18 18:40:40 --> Severity: Warning --> array_map(): Expected parameter 2 to be an array, string given /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Subjectgroup_model.php 379
ERROR - 2025-06-18 18:40:40 --> Severity: Warning --> implode(): Invalid arguments passed /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Subjectgroup_model.php 380
ERROR - 2025-06-18 18:40:40 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ')
            AND subject_groups.session_id = '28' 
             
        ORD...' at line 12 - Invalid query: 
        SELECT 
            DISTINCT subject_groups.id AS subject_group_id,
            subject_groups.name
        FROM 
            subject_group_class_sections 
        INNER JOIN 
            class_sections ON class_sections.id = subject_group_class_sections.class_section_id 
        INNER JOIN 
            subject_groups ON subject_groups.id = subject_group_class_sections.subject_group_id 
        WHERE 
            class_sections.class_id = '34' 
            AND class_sections.section_id IN ()
            AND subject_groups.session_id = '28' 
             
        ORDER BY subject_groups.id DESC
        
ERROR - 2025-06-18 21:13:37 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-18 21:13:37 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-18 21:13:38 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-18 21:13:38 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
