<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2025-06-26 08:38:04 --> Could not find the language line "student_fee1"
ERROR - 2025-06-26 10:03:17 --> Severity: Warning --> array_map(): Expected parameter 2 to be an array, string given /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Subjectgroup_model.php 379
ERROR - 2025-06-26 10:03:17 --> Severity: Warning --> implode(): Invalid arguments passed /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Subjectgroup_model.php 380
ERROR - 2025-06-26 10:03:17 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ')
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
            class_sections.class_id = '23' 
            AND class_sections.section_id IN ()
            AND subject_groups.session_id = '28' 
             
        ORDER BY subject_groups.id DESC
        
ERROR - 2025-06-26 10:03:24 --> Severity: Warning --> array_map(): Expected parameter 2 to be an array, string given /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Subjectgroup_model.php 379
ERROR - 2025-06-26 10:03:24 --> Severity: Warning --> implode(): Invalid arguments passed /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Subjectgroup_model.php 380
ERROR - 2025-06-26 10:03:24 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ')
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
            class_sections.class_id = '23' 
            AND class_sections.section_id IN ()
            AND subject_groups.session_id = '28' 
             
        ORDER BY subject_groups.id DESC
        
ERROR - 2025-06-26 10:11:14 --> Query error: Unknown column 'Array' in 'WHERE' - Invalid query: SELECT subject_groups.name, subject_group_class_sections.* from subject_group_class_sections INNER JOIN class_sections on class_sections.id=subject_group_class_sections.class_section_id INNER JOIN subject_groups on subject_groups.id=subject_group_class_sections.subject_group_id WHERE class_sections.class_id='23' and class_sections.section_id=Array and subject_groups.session_id='28'  ORDER by subject_groups.id DESC
ERROR - 2025-06-26 10:11:35 --> Query error: Unknown column 'Array' in 'WHERE' - Invalid query: SELECT subject_groups.name, subject_group_class_sections.* from subject_group_class_sections INNER JOIN class_sections on class_sections.id=subject_group_class_sections.class_section_id INNER JOIN subject_groups on subject_groups.id=subject_group_class_sections.subject_group_id WHERE class_sections.class_id='23' and class_sections.section_id=Array and subject_groups.session_id='28'  ORDER by subject_groups.id DESC
ERROR - 2025-06-26 10:12:00 --> Query error: Unknown column 'Array' in 'WHERE' - Invalid query: SELECT subject_groups.name, subject_group_class_sections.* from subject_group_class_sections INNER JOIN class_sections on class_sections.id=subject_group_class_sections.class_section_id INNER JOIN subject_groups on subject_groups.id=subject_group_class_sections.subject_group_id WHERE class_sections.class_id='23' and class_sections.section_id=Array and subject_groups.session_id='28'  ORDER by subject_groups.id DESC
ERROR - 2025-06-26 10:13:11 --> Query error: Unknown column 'Array' in 'WHERE' - Invalid query: SELECT subject_groups.name, subject_group_class_sections.* from subject_group_class_sections INNER JOIN class_sections on class_sections.id=subject_group_class_sections.class_section_id INNER JOIN subject_groups on subject_groups.id=subject_group_class_sections.subject_group_id WHERE class_sections.class_id='37' and class_sections.section_id=Array and subject_groups.session_id='28'  ORDER by subject_groups.id DESC
ERROR - 2025-06-26 10:13:24 --> Query error: Unknown column 'Array' in 'WHERE' - Invalid query: SELECT subject_groups.name, subject_group_class_sections.* from subject_group_class_sections INNER JOIN class_sections on class_sections.id=subject_group_class_sections.class_section_id INNER JOIN subject_groups on subject_groups.id=subject_group_class_sections.subject_group_id WHERE class_sections.class_id='37' and class_sections.section_id=Array and subject_groups.session_id='28'  ORDER by subject_groups.id DESC
ERROR - 2025-06-26 10:13:25 --> Severity: Warning --> array_map(): Expected parameter 2 to be an array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Subjectgroup_model.php 379
ERROR - 2025-06-26 10:13:25 --> Severity: Warning --> implode(): Invalid arguments passed /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Subjectgroup_model.php 380
ERROR - 2025-06-26 10:13:25 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ')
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
            class_sections.class_id = NULL 
            AND class_sections.section_id IN ()
            AND subject_groups.session_id = '28' 
             
        ORDER BY subject_groups.id DESC
        
ERROR - 2025-06-26 10:14:03 --> Query error: Unknown column 'Array' in 'WHERE' - Invalid query: SELECT subject_groups.name, subject_group_class_sections.* from subject_group_class_sections INNER JOIN class_sections on class_sections.id=subject_group_class_sections.class_section_id INNER JOIN subject_groups on subject_groups.id=subject_group_class_sections.subject_group_id WHERE class_sections.class_id='37' and class_sections.section_id=Array and subject_groups.session_id='28'  ORDER by subject_groups.id DESC
ERROR - 2025-06-26 10:16:16 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 10:18:34 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 10:20:10 --> Query error: Unknown column 'Array' in 'WHERE' - Invalid query: SELECT subject_groups.name, subject_group_class_sections.* 
            FROM subject_group_class_sections 
            INNER JOIN class_sections ON class_sections.id = subject_group_class_sections.class_section_id 
            INNER JOIN subject_groups ON subject_groups.id = subject_group_class_sections.subject_group_id 
            WHERE class_sections.class_id = '23' 
            AND class_sections.section_id = Array 
            AND subject_groups.session_id = '28' 
            ORDER BY subject_groups.id DESC
ERROR - 2025-06-26 10:20:17 --> Query error: Unknown column 'Array' in 'WHERE' - Invalid query: SELECT subject_groups.name, subject_group_class_sections.* 
            FROM subject_group_class_sections 
            INNER JOIN class_sections ON class_sections.id = subject_group_class_sections.class_section_id 
            INNER JOIN subject_groups ON subject_groups.id = subject_group_class_sections.subject_group_id 
            WHERE class_sections.class_id = '23' 
            AND class_sections.section_id = Array 
            AND subject_groups.session_id = '28' 
            ORDER BY subject_groups.id DESC
ERROR - 2025-06-26 10:20:27 --> Query error: Unknown column 'Array' in 'WHERE' - Invalid query: SELECT subject_groups.name, subject_group_class_sections.* 
            FROM subject_group_class_sections 
            INNER JOIN class_sections ON class_sections.id = subject_group_class_sections.class_section_id 
            INNER JOIN subject_groups ON subject_groups.id = subject_group_class_sections.subject_group_id 
            WHERE class_sections.class_id = '23' 
            AND class_sections.section_id = Array 
            AND subject_groups.session_id = '28' 
            ORDER BY subject_groups.id DESC
ERROR - 2025-06-26 10:20:35 --> Severity: Warning --> array_map(): Expected parameter 2 to be an array, string given /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Subjectgroup_model.php 379
ERROR - 2025-06-26 10:20:35 --> Severity: Warning --> implode(): Invalid arguments passed /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Subjectgroup_model.php 380
ERROR - 2025-06-26 10:20:35 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ')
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
            class_sections.class_id = '23' 
            AND class_sections.section_id IN ()
            AND subject_groups.session_id = '28' 
             
        ORDER BY subject_groups.id DESC
        
ERROR - 2025-06-26 10:20:48 --> Severity: Warning --> array_map(): Expected parameter 2 to be an array, string given /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Subjectgroup_model.php 379
ERROR - 2025-06-26 10:20:48 --> Severity: Warning --> implode(): Invalid arguments passed /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Subjectgroup_model.php 380
ERROR - 2025-06-26 10:20:48 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ')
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
            class_sections.class_id = '25' 
            AND class_sections.section_id IN ()
            AND subject_groups.session_id = '28' 
             
        ORDER BY subject_groups.id DESC
        
ERROR - 2025-06-26 10:20:58 --> Query error: Unknown column 'Array' in 'WHERE' - Invalid query: SELECT subject_groups.name, subject_group_class_sections.* 
            FROM subject_group_class_sections 
            INNER JOIN class_sections ON class_sections.id = subject_group_class_sections.class_section_id 
            INNER JOIN subject_groups ON subject_groups.id = subject_group_class_sections.subject_group_id 
            WHERE class_sections.class_id = '25' 
            AND class_sections.section_id = Array 
            AND subject_groups.session_id = '28' 
            ORDER BY subject_groups.id DESC
ERROR - 2025-06-26 10:21:22 --> Query error: Unknown column 'Array' in 'WHERE' - Invalid query: SELECT subject_groups.name, subject_group_class_sections.* 
            FROM subject_group_class_sections 
            INNER JOIN class_sections ON class_sections.id = subject_group_class_sections.class_section_id 
            INNER JOIN subject_groups ON subject_groups.id = subject_group_class_sections.subject_group_id 
            WHERE class_sections.class_id = '25' 
            AND class_sections.section_id = Array 
            AND subject_groups.session_id = '28' 
            ORDER BY subject_groups.id DESC
ERROR - 2025-06-26 10:21:26 --> Query error: Unknown column 'Array' in 'WHERE' - Invalid query: SELECT subject_groups.name, subject_group_class_sections.* 
            FROM subject_group_class_sections 
            INNER JOIN class_sections ON class_sections.id = subject_group_class_sections.class_section_id 
            INNER JOIN subject_groups ON subject_groups.id = subject_group_class_sections.subject_group_id 
            WHERE class_sections.class_id = '25' 
            AND class_sections.section_id = Array 
            AND subject_groups.session_id = '28' 
            ORDER BY subject_groups.id DESC
ERROR - 2025-06-26 10:24:51 --> Query error: Unknown column 'Array' in 'WHERE' - Invalid query: SELECT subject_groups.name, subject_group_class_sections.* 
            FROM subject_group_class_sections 
            INNER JOIN class_sections ON class_sections.id = subject_group_class_sections.class_section_id 
            INNER JOIN subject_groups ON subject_groups.id = subject_group_class_sections.subject_group_id 
            WHERE class_sections.class_id = '23' 
            AND class_sections.section_id = Array 
            AND subject_groups.session_id = '28' 
            ORDER BY subject_groups.id DESC
ERROR - 2025-06-26 10:25:02 --> Query error: Unknown column 'Array' in 'WHERE' - Invalid query: SELECT subject_groups.name, subject_group_class_sections.* 
            FROM subject_group_class_sections 
            INNER JOIN class_sections ON class_sections.id = subject_group_class_sections.class_section_id 
            INNER JOIN subject_groups ON subject_groups.id = subject_group_class_sections.subject_group_id 
            WHERE class_sections.class_id = '23' 
            AND class_sections.section_id = Array 
            AND subject_groups.session_id = '28' 
            ORDER BY subject_groups.id DESC
ERROR - 2025-06-26 10:35:35 --> Severity: Warning --> array_map(): Expected parameter 2 to be an array, string given /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Subjectgroup_model.php 379
ERROR - 2025-06-26 10:35:35 --> Severity: Warning --> implode(): Invalid arguments passed /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Subjectgroup_model.php 380
ERROR - 2025-06-26 10:35:35 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ')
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
            class_sections.class_id = '25' 
            AND class_sections.section_id IN ()
            AND subject_groups.session_id = '28' 
             
        ORDER BY subject_groups.id DESC
        
ERROR - 2025-06-26 10:42:33 --> Query error: Unknown column 'subject_group_subject_id' in 'INSERT INTO' - Invalid query: INSERT INTO `topic` (`lesson_id`, `name`, `session_id`, `subject_group_subject_id`, `complete_date`) VALUES ('1540', 'test by devloper', '28', '69', NULL)
ERROR - 2025-06-26 10:47:06 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 10:47:12 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 10:47:22 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 10:47:30 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 10:48:32 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 10:48:36 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 10:48:42 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 10:48:52 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 10:49:24 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 10:49:33 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 10:49:38 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 10:49:38 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 10:49:52 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 10:50:33 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 10:50:50 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 10:50:51 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 10:51:17 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 10:51:19 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 10:51:26 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 10:51:26 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 10:51:36 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 10:51:40 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 10:52:13 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 10:52:16 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 10:52:17 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 10:52:26 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 10:52:37 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 10:52:40 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 10:53:35 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 10:55:07 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 10:56:11 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 10:56:20 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 10:56:38 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 10:56:44 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 10:56:46 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 10:57:00 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 10:58:07 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 10:58:33 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 10:58:55 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 11:01:46 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 11:01:52 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 11:03:48 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 11:06:37 --> Severity: Warning --> array_map(): Expected parameter 2 to be an array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Subjectgroup_model.php 379
ERROR - 2025-06-26 11:06:37 --> Severity: Warning --> implode(): Invalid arguments passed /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Subjectgroup_model.php 380
ERROR - 2025-06-26 11:06:37 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ')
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
            class_sections.class_id = '23' 
            AND class_sections.section_id IN ()
            AND subject_groups.session_id = '28' 
             
        ORDER BY subject_groups.id DESC
        
ERROR - 2025-06-26 11:06:41 --> Severity: Warning --> array_map(): Expected parameter 2 to be an array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Subjectgroup_model.php 379
ERROR - 2025-06-26 11:06:41 --> Severity: Warning --> implode(): Invalid arguments passed /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Subjectgroup_model.php 380
ERROR - 2025-06-26 11:06:41 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ')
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
            class_sections.class_id = '23' 
            AND class_sections.section_id IN ()
            AND subject_groups.session_id = '28' 
             
        ORDER BY subject_groups.id DESC
        
ERROR - 2025-06-26 11:07:09 --> Severity: Warning --> array_map(): Expected parameter 2 to be an array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Subjectgroup_model.php 379
ERROR - 2025-06-26 11:07:09 --> Severity: Warning --> implode(): Invalid arguments passed /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Subjectgroup_model.php 380
ERROR - 2025-06-26 11:07:09 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ')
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
            class_sections.class_id = '23' 
            AND class_sections.section_id IN ()
            AND subject_groups.session_id = '28' 
             
        ORDER BY subject_groups.id DESC
        
ERROR - 2025-06-26 11:08:20 --> Severity: Warning --> array_map(): Expected parameter 2 to be an array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Subjectgroup_model.php 379
ERROR - 2025-06-26 11:08:20 --> Severity: Warning --> implode(): Invalid arguments passed /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Subjectgroup_model.php 380
ERROR - 2025-06-26 11:08:20 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ')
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
            class_sections.class_id = '23' 
            AND class_sections.section_id IN ()
            AND subject_groups.session_id = '28' 
             
        ORDER BY subject_groups.id DESC
        
ERROR - 2025-06-26 11:08:25 --> Severity: Warning --> array_map(): Expected parameter 2 to be an array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Subjectgroup_model.php 379
ERROR - 2025-06-26 11:08:25 --> Severity: Warning --> implode(): Invalid arguments passed /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Subjectgroup_model.php 380
ERROR - 2025-06-26 11:08:25 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ')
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
            class_sections.class_id = NULL 
            AND class_sections.section_id IN ()
            AND subject_groups.session_id = '28' 
             
        ORDER BY subject_groups.id DESC
        
ERROR - 2025-06-26 11:10:26 --> Severity: Warning --> array_map(): Expected parameter 2 to be an array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Subjectgroup_model.php 379
ERROR - 2025-06-26 11:10:26 --> Severity: Warning --> implode(): Invalid arguments passed /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Subjectgroup_model.php 380
ERROR - 2025-06-26 11:10:26 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ')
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
            class_sections.class_id = '23' 
            AND class_sections.section_id IN ()
            AND subject_groups.session_id = '28' 
             
        ORDER BY subject_groups.id DESC
        
ERROR - 2025-06-26 11:10:26 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 11:10:33 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 11:10:45 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 11:11:09 --> Severity: Warning --> array_map(): Expected parameter 2 to be an array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Subjectgroup_model.php 379
ERROR - 2025-06-26 11:11:09 --> Severity: Warning --> implode(): Invalid arguments passed /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Subjectgroup_model.php 380
ERROR - 2025-06-26 11:11:09 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ')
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
            class_sections.class_id = '25' 
            AND class_sections.section_id IN ()
            AND subject_groups.session_id = '28' 
             
        ORDER BY subject_groups.id DESC
        
ERROR - 2025-06-26 11:11:50 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 11:12:27 --> Severity: Warning --> array_map(): Expected parameter 2 to be an array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Subjectgroup_model.php 379
ERROR - 2025-06-26 11:12:27 --> Severity: Warning --> implode(): Invalid arguments passed /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Subjectgroup_model.php 380
ERROR - 2025-06-26 11:12:27 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ')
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
            class_sections.class_id = NULL 
            AND class_sections.section_id IN ()
            AND subject_groups.session_id = '28' 
             
        ORDER BY subject_groups.id DESC
        
ERROR - 2025-06-26 11:13:52 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 11:13:52 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 11:13:52 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 11:13:52 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-06-26 11:13:52 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 11:13:52 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 11:13:52 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 11:13:52 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 11:13:52 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 11:13:52 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 11:13:52 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 11:13:58 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 11:13:58 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 11:13:58 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 11:13:58 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-06-26 11:13:58 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 11:13:58 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 11:13:58 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 11:13:58 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 11:13:58 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 11:13:58 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 11:13:58 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 11:13:58 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 11:13:58 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 11:13:58 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 11:13:58 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 11:13:58 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 11:13:58 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 11:13:58 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 11:13:58 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 11:13:58 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 11:13:58 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 11:13:58 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 11:13:58 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 11:13:58 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 11:13:58 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 11:13:58 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 11:13:58 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 11:13:58 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 11:13:58 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 11:13:58 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 11:13:58 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 11:13:58 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 11:13:58 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 11:13:58 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 11:13:58 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 11:13:58 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 11:13:58 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 11:13:58 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 11:13:58 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 11:13:58 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 11:13:58 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 11:13:58 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 11:13:58 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 11:13:58 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 11:13:58 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 11:13:58 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 11:13:58 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 11:13:58 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 11:13:58 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 11:13:58 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 11:13:58 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 11:13:58 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 11:13:58 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 11:13:58 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 11:13:58 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 11:14:07 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 11:14:34 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 11:14:34 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 11:14:34 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 11:14:34 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-06-26 11:14:34 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 11:14:34 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 11:14:34 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 11:14:34 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 11:14:34 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 11:14:34 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 11:14:34 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 11:14:39 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 11:14:39 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 11:14:39 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 11:14:39 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-06-26 11:14:39 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 11:14:39 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 11:14:39 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 11:14:39 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 11:14:39 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 11:14:39 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 11:14:39 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 11:14:39 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 11:14:39 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 11:14:39 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 11:14:39 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 11:14:39 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 11:14:39 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 11:14:39 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 11:14:39 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 11:14:39 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 11:14:39 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 11:14:39 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 11:14:46 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 11:14:46 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 11:14:46 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 11:14:46 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-06-26 11:14:46 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 11:14:46 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 11:14:46 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 11:14:46 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 11:14:46 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 11:14:46 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 11:14:46 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 11:14:57 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 11:14:57 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 11:14:57 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 11:14:57 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-06-26 11:14:57 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 11:14:57 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 11:14:57 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 11:14:57 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 11:14:57 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 11:14:57 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 11:14:57 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 11:14:57 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 11:14:57 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 11:14:57 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 11:14:57 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 11:14:57 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 11:14:57 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 11:14:57 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 11:14:57 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 11:14:57 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 11:14:57 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 11:14:57 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 11:15:29 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 11:15:37 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 11:21:26 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 11:22:08 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 11:22:38 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 11:22:46 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 11:22:51 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 11:23:24 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 11:23:36 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 11:24:11 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 11:24:57 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 11:25:07 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 11:26:50 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 11:26:50 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 11:26:50 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 11:26:50 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-06-26 11:26:50 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 11:26:50 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 11:26:50 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 11:26:50 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 11:26:50 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 11:26:50 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 11:26:50 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 11:28:00 --> Could not find the language line "student_fee"
ERROR - 2025-06-26 11:28:01 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-26 11:28:43 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 11:28:54 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 11:29:44 --> Could not find the language line "student_fee"
ERROR - 2025-06-26 11:29:45 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-26 11:30:53 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 11:30:54 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 11:31:01 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 11:31:11 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 11:31:46 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 11:32:46 --> Could not find the language line "student_fee"
ERROR - 2025-06-26 11:32:47 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-26 11:33:52 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 11:33:57 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 11:34:05 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 11:34:07 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 11:34:13 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 11:34:14 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 11:34:15 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 11:34:18 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 11:34:32 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 11:34:35 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 11:35:02 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 11:35:16 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 11:35:25 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 11:35:37 --> Could not find the language line "student_fee"
ERROR - 2025-06-26 11:35:37 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-26 11:36:25 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 11:36:36 --> Could not find the language line "student_fee"
ERROR - 2025-06-26 11:36:37 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-26 11:37:20 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 11:37:39 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 11:37:51 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 11:38:28 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 11:38:50 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 11:39:32 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 11:40:08 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 11:40:44 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 11:42:42 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 11:42:56 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 11:44:42 --> Severity: Warning --> array_map(): Expected parameter 2 to be an array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Subjectgroup_model.php 379
ERROR - 2025-06-26 11:44:42 --> Severity: Warning --> implode(): Invalid arguments passed /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Subjectgroup_model.php 380
ERROR - 2025-06-26 11:44:42 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ')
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
            class_sections.class_id = NULL 
            AND class_sections.section_id IN ()
            AND subject_groups.session_id = '28' 
             
        ORDER BY subject_groups.id DESC
        
ERROR - 2025-06-26 11:44:49 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 11:44:54 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 11:44:54 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 11:46:29 --> Severity: Warning --> array_map(): Expected parameter 2 to be an array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Subjectgroup_model.php 379
ERROR - 2025-06-26 11:46:29 --> Severity: Warning --> implode(): Invalid arguments passed /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Subjectgroup_model.php 380
ERROR - 2025-06-26 11:46:29 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ')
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
            class_sections.class_id = NULL 
            AND class_sections.section_id IN ()
            AND subject_groups.session_id = '28' 
             
        ORDER BY subject_groups.id DESC
        
ERROR - 2025-06-26 11:50:28 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 11:52:39 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 11:54:06 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:55:17 --> Severity: Warning --> in_array() expects parameter 2 to be array, null given /home/sexgaaop/testbwale.dolittletech.co.in/application/controllers/admin/Lessonplan.php 846
ERROR - 2025-06-26 11:57:29 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 11:58:09 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 11:58:43 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 11:59:59 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 12:05:20 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 12:09:19 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 12:10:22 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 12:13:25 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 12:13:25 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 12:27:32 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 12:27:39 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 12:28:30 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-26 12:30:01 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 12:31:09 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 12:32:31 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 12:33:30 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 12:34:32 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 12:36:39 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 12:37:06 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 12:37:18 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 12:37:28 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 12:38:23 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 12:38:37 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 12:39:06 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 12:39:14 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 12:39:28 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 12:39:34 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 12:43:49 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 12:44:37 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 12:44:58 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-26 12:46:05 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-26 12:47:46 --> Severity: error --> Exception: Data has already been sent to output (/home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/mpdf/src/Mpdf.php at line 9593), unable to output PDF file /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/mpdf/src/Mpdf.php 9567
ERROR - 2025-06-26 12:47:46 --> Severity: Warning --> Cannot modify header information - headers already sent by (output started at /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/mpdf/src/Mpdf.php:9593) /home/sexgaaop/testbwale.dolittletech.co.in/system/core/Common.php 571
ERROR - 2025-06-26 12:47:48 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 12:50:23 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 12:51:14 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 12:53:56 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-26 12:54:17 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 12:54:27 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 12:54:29 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 12:54:36 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 12:54:53 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 12:54:59 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 12:59:19 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 12:59:27 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 13:01:37 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 13:01:47 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 13:02:22 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:02:24 --> Severity: Warning --> array_map(): Expected parameter 2 to be an array, string given /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Subjectgroup_model.php 379
ERROR - 2025-06-26 13:02:24 --> Severity: Warning --> implode(): Invalid arguments passed /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Subjectgroup_model.php 380
ERROR - 2025-06-26 13:02:24 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ')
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
            class_sections.class_id = '43' 
            AND class_sections.section_id IN ()
            AND subject_groups.session_id = '28' 
             
        ORDER BY subject_groups.id DESC
        
ERROR - 2025-06-26 13:02:56 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 13:02:56 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 13:02:56 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 13:02:56 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-06-26 13:02:56 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 13:02:56 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 13:02:56 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 13:02:56 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 13:02:56 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 13:02:56 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 13:02:56 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 13:03:16 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 13:03:16 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 13:03:16 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 13:03:16 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-06-26 13:03:16 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 13:03:16 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 13:03:16 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 13:03:16 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 13:03:16 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 13:03:16 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 13:03:16 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 13:03:16 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:03:16 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:03:16 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:03:16 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:03:16 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:03:16 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:03:16 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:03:16 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:03:16 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:03:16 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:03:16 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:03:16 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:03:16 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:03:16 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:03:16 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:03:16 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:03:16 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:03:16 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:03:16 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:03:16 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:03:16 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:03:16 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:03:16 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:03:16 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:03:16 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:03:16 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:03:16 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:03:16 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:03:16 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:03:16 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:03:16 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:03:16 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:03:16 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:03:16 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:03:16 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:03:16 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:03:16 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:03:16 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:03:16 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:03:16 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:03:16 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:03:16 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:03:16 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:03:16 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:03:16 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:03:16 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:03:16 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:03:16 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:03:16 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:03:16 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:03:16 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:03:16 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:03:16 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:03:16 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:03:16 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:03:16 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:03:16 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:03:16 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:03:16 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:03:16 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:03:16 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:03:16 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:05:44 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 13:05:44 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 13:05:44 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 13:05:44 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-06-26 13:05:44 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 13:05:44 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 13:05:44 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 13:05:44 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 13:05:44 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 13:05:44 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 13:05:44 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 13:05:51 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 13:05:51 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 13:05:51 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 13:05:51 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-06-26 13:05:51 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 13:05:51 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 13:05:52 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 13:05:52 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 13:05:52 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 13:05:52 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 13:05:52 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 13:05:52 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:05:52 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:05:52 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:05:52 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:05:52 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:05:52 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:05:52 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:05:52 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:05:52 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:05:52 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:05:52 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:05:52 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:05:52 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:05:52 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:05:52 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:05:52 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:05:52 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:05:52 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:05:52 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:05:52 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:05:52 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:05:52 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:05:52 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:05:52 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:05:52 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:05:52 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:05:52 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:05:52 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:05:52 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:05:52 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:05:52 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:05:52 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:05:52 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:05:52 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:05:52 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:05:52 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:05:52 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:05:52 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:05:52 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:05:52 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:05:52 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:05:52 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:05:52 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:05:52 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:05:52 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:05:52 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:05:52 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:05:52 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:05:52 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:05:52 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:05:52 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:05:52 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:05:52 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:05:52 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:05:52 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:05:52 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:05:52 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:05:52 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:05:52 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:05:52 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:05:52 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:05:52 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:07:34 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 13:07:34 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 13:07:34 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 13:07:34 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-06-26 13:07:34 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 13:07:34 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 13:07:34 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 13:07:34 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 13:07:34 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 13:07:34 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 13:07:34 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 13:07:56 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 13:07:56 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 13:07:56 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 13:07:56 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-06-26 13:07:56 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 13:07:56 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 13:07:56 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 13:07:56 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 13:07:56 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 13:07:56 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 13:07:56 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 13:07:56 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:07:56 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:07:56 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:07:56 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:07:56 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:07:56 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:07:56 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:07:56 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:07:56 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:07:56 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:07:56 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:07:56 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:07:56 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:07:56 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:07:56 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:07:56 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:07:56 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:07:56 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:07:56 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:07:56 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:07:56 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:07:56 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:07:56 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:07:56 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:07:56 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:07:56 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:07:56 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:07:56 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:07:56 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:07:56 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:07:56 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:07:56 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:07:56 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:07:56 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:07:56 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:07:56 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:07:56 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:07:56 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:07:56 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:07:56 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:07:56 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:07:56 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:07:56 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:07:56 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:07:56 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:07:56 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:07:56 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:07:56 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:07:56 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:07:56 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:07:56 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:07:56 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:07:56 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:07:56 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:07:56 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:07:56 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:07:56 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:07:56 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:07:56 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:07:56 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:07:56 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:07:56 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 13:12:43 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 13:14:15 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 13:19:33 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 13:20:24 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 13:21:03 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 13:21:09 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 13:21:15 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 13:21:29 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 13:21:40 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 13:22:08 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 13:22:22 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 13:22:59 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 13:23:12 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 13:23:41 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 13:24:27 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 13:24:44 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 13:24:48 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 13:27:20 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 13:28:27 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 13:48:53 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 14:00:21 --> Could not find the language line "student_fee"
ERROR - 2025-06-26 14:00:23 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-26 14:02:18 --> Could not find the language line "student_fee"
ERROR - 2025-06-26 14:02:18 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-26 14:02:59 --> Severity: Warning --> array_map(): Expected parameter 2 to be an array, string given /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Subjectgroup_model.php 379
ERROR - 2025-06-26 14:02:59 --> Severity: Warning --> implode(): Invalid arguments passed /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Subjectgroup_model.php 380
ERROR - 2025-06-26 14:02:59 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ')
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
        
ERROR - 2025-06-26 14:04:37 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 14:06:39 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 14:06:59 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 14:07:06 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 14:07:08 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 14:07:21 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 14:07:29 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 14:08:05 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 14:09:02 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 14:09:05 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 14:09:16 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 14:09:28 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 14:09:35 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 14:09:46 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 14:10:07 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 14:10:50 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 14:11:34 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 14:13:43 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 14:17:00 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 14:20:47 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 14:22:22 --> Severity: Warning --> array_map(): Expected parameter 2 to be an array, string given /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Subjectgroup_model.php 379
ERROR - 2025-06-26 14:22:22 --> Severity: Warning --> implode(): Invalid arguments passed /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Subjectgroup_model.php 380
ERROR - 2025-06-26 14:22:22 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ')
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
        
ERROR - 2025-06-26 14:27:22 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 14:29:51 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 14:30:29 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 14:30:31 --> Severity: Warning --> array_map(): Expected parameter 2 to be an array, string given /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Subjectgroup_model.php 379
ERROR - 2025-06-26 14:30:31 --> Severity: Warning --> implode(): Invalid arguments passed /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Subjectgroup_model.php 380
ERROR - 2025-06-26 14:30:31 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ')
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
        
ERROR - 2025-06-26 14:31:01 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 14:31:16 --> Could not find the language line "sr_no"
ERROR - 2025-06-26 14:31:33 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 14:32:22 --> Severity: Warning --> array_map(): Expected parameter 2 to be an array, string given /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Subjectgroup_model.php 379
ERROR - 2025-06-26 14:32:22 --> Severity: Warning --> implode(): Invalid arguments passed /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Subjectgroup_model.php 380
ERROR - 2025-06-26 14:32:22 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ')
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
        
ERROR - 2025-06-26 14:32:29 --> Severity: Warning --> array_map(): Expected parameter 2 to be an array, string given /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Subjectgroup_model.php 379
ERROR - 2025-06-26 14:32:29 --> Severity: Warning --> implode(): Invalid arguments passed /home/sexgaaop/testbwale.dolittletech.co.in/application/models/Subjectgroup_model.php 380
ERROR - 2025-06-26 14:32:29 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near ')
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
        
ERROR - 2025-06-26 14:36:51 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 14:37:36 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 14:39:05 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'limit 1' at line 1 - Invalid query: select * from student_session where session_id = 27 AND student_id =  limit 1
ERROR - 2025-06-26 14:48:35 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 14:55:13 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 14:55:25 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 14:56:21 --> Severity: error --> Exception: Data has already been sent to output (/home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/mpdf/src/Mpdf.php at line 9593), unable to output PDF file /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/mpdf/src/Mpdf.php 9567
ERROR - 2025-06-26 14:56:21 --> Severity: Warning --> Cannot modify header information - headers already sent by (output started at /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/mpdf/src/Mpdf.php:9593) /home/sexgaaop/testbwale.dolittletech.co.in/system/core/Common.php 571
ERROR - 2025-06-26 14:57:09 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 14:57:22 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 15:15:42 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-26 15:20:49 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'limit 1' at line 1 - Invalid query: select * from student_session where session_id = 27 AND student_id =  limit 1
ERROR - 2025-06-26 15:27:13 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 15:30:09 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 15:35:30 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 15:36:52 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 15:36:53 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 15:37:27 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 15:37:47 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 15:38:42 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 15:38:50 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 15:38:51 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 15:50:26 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 15:50:38 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 16:07:07 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 16:08:26 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 16:48:38 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-26 16:50:10 --> Severity: Warning --> move_uploaded_file(https://testbwale.dolittletech.co.in/./uploads/staff_documents/40/1750936810-1592351426685d2ceac8622!half day leave application087.jpg): failed to open stream: HTTP wrapper does not support writeable connections /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-06-26 16:50:10 --> Severity: Warning --> move_uploaded_file(): Unable to move '/tmp/phpqe0nEM' to 'https://testbwale.dolittletech.co.in/./uploads/staff_documents/40/1750936810-1592351426685d2ceac8622!half day leave application087.jpg' /home/sexgaaop/testbwale.dolittletech.co.in/application/libraries/Media_storage.php 27
ERROR - 2025-06-26 16:50:10 --> Query error: Column 'document_file' cannot be null - Invalid query: INSERT INTO `staff_leave_request` (`staff_id`, `date`, `leave_days`, `leave_type_id`, `leave_from`, `leave_to`, `employee_remark`, `status`, `admin_remark`, `applied_by`, `document_file`) VALUES ('40', '2025-06-23', 1, '1', '2025-06-23', '2025-06-23', 'Halfday for Personal Work', 'pending', '', '40', NULL)
ERROR - 2025-06-26 17:29:28 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 17:29:43 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 17:30:42 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 17:31:02 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 17:31:26 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 17:31:47 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 17:32:22 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 17:32:38 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 17:32:59 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 17:33:15 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 17:33:30 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 17:33:51 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 17:34:01 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 17:34:14 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 17:34:35 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 17:34:53 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 17:35:23 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 17:35:38 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 17:35:50 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 17:36:04 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 17:36:21 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 17:36:37 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 17:36:53 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 17:37:12 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 17:37:12 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 17:37:35 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 17:37:44 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 17:37:54 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 17:38:30 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 17:38:42 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 17:38:44 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 18:14:24 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 18:14:41 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 18:16:27 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 18:16:44 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 18:17:27 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 18:17:42 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 18:18:35 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 18:18:37 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 20:23:03 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 20:30:16 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 20:40:19 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 21:39:34 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 21:39:34 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 21:39:34 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 21:39:34 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-06-26 21:39:34 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 21:39:34 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 21:39:34 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 21:39:34 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 21:39:34 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 21:39:34 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 21:39:34 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 21:39:38 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 21:39:38 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 21:39:38 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 21:39:38 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-06-26 21:39:38 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 21:39:38 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 21:39:38 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 21:39:38 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 21:39:38 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 21:39:38 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 21:39:38 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 21:39:38 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 21:39:38 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 21:39:38 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 21:39:38 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 21:39:38 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 21:39:38 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 21:39:38 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 21:39:38 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 21:39:38 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 21:39:38 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 21:39:38 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 21:39:38 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 21:39:38 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 21:39:38 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 21:39:38 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 21:39:38 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 21:39:38 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 21:39:38 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 21:39:38 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 21:39:38 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 21:39:38 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 21:39:38 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 21:39:38 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 21:39:38 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 21:39:38 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 21:39:38 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 21:39:38 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 21:39:38 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 21:39:38 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 21:39:38 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 21:39:38 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 21:39:38 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 21:39:38 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 21:39:38 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 21:39:38 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 21:39:38 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 21:39:38 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 21:39:38 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 21:39:38 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 21:39:38 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 21:39:38 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 21:39:38 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 21:39:38 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 21:39:38 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 21:39:38 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 21:39:38 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 21:39:38 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 21:39:38 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 21:39:38 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 21:39:38 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 21:39:38 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 21:39:38 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 21:39:38 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 21:39:38 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 21:39:38 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 21:39:38 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 21:39:38 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 21:39:38 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 21:39:38 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 21:39:38 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 21:39:38 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 21:39:38 --> Could not find the language line "half_day_second_shift"
ERROR - 2025-06-26 21:39:45 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 21:39:45 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 21:39:45 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 21:39:45 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 30
ERROR - 2025-06-26 21:39:45 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 21:39:45 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/top_sidemenu.php 69
ERROR - 2025-06-26 21:39:45 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 21:39:45 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 21:39:45 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 21:39:45 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 21:39:45 --> Severity: Notice --> Undefined offset: 1 /home/sexgaaop/testbwale.dolittletech.co.in/application/views/layout/sidebar.php 176
ERROR - 2025-06-26 21:41:50 --> Could not find the language line "staff_details"
ERROR - 2025-06-26 22:02:16 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 22:03:07 --> Could not find the language line "assignteacher"
ERROR - 2025-06-26 22:03:07 --> Could not find the language line "formalstudent"
ERROR - 2025-06-26 22:03:07 --> Could not find the language line "hostelattendance"
ERROR - 2025-06-26 22:03:07 --> Could not find the language line "genralCertificate"
ERROR - 2025-06-26 22:03:07 --> Could not find the language line "entrycertificate"
ERROR - 2025-06-26 22:03:07 --> Could not find the language line "FeesRevertrequest"
ERROR - 2025-06-26 22:03:07 --> Could not find the language line "gatepass"
ERROR - 2025-06-26 22:03:07 --> Could not find the language line "certificatecountlist"
ERROR - 2025-06-26 22:03:07 --> Could not find the language line "session_copy"
ERROR - 2025-06-26 22:03:07 --> Could not find the language line "studentidcards"
ERROR - 2025-06-26 22:03:07 --> Could not find the language line "genaralRegister"
ERROR - 2025-06-26 22:03:07 --> Could not find the language line "parentidcards"
ERROR - 2025-06-26 22:03:07 --> Could not find the language line "certificatesetting"
ERROR - 2025-06-26 22:03:07 --> Could not find the language line "changeLog"
ERROR - 2025-06-26 22:03:07 --> Could not find the language line "gatepass"
ERROR - 2025-06-26 22:03:07 --> Could not find the language line "studentidcards"
ERROR - 2025-06-26 22:03:07 --> Could not find the language line "genaralRegister"
ERROR - 2025-06-26 22:03:07 --> Could not find the language line "parentidcards"
ERROR - 2025-06-26 22:03:07 --> Could not find the language line "FeesRevertrequest"
ERROR - 2025-06-26 22:03:07 --> Could not find the language line "assignteacher"
ERROR - 2025-06-26 22:03:07 --> Could not find the language line "hostelattendance"
ERROR - 2025-06-26 22:03:07 --> Could not find the language line "session_copy"
ERROR - 2025-06-26 22:03:07 --> Could not find the language line "genralCertificate"
ERROR - 2025-06-26 22:03:07 --> Could not find the language line "entrycertificate"
ERROR - 2025-06-26 22:03:07 --> Could not find the language line "formalstudent"
ERROR - 2025-06-26 22:03:07 --> Could not find the language line "certificatecountlist"
ERROR - 2025-06-26 22:03:07 --> Could not find the language line "certificatesetting"
ERROR - 2025-06-26 22:03:07 --> Could not find the language line "changeLog"
ERROR - 2025-06-26 22:03:18 --> Could not find the language line "assignteacher"
ERROR - 2025-06-26 22:03:18 --> Could not find the language line "formalstudent"
ERROR - 2025-06-26 22:03:18 --> Could not find the language line "hostelattendance"
ERROR - 2025-06-26 22:03:18 --> Could not find the language line "genralCertificate"
ERROR - 2025-06-26 22:03:18 --> Could not find the language line "entrycertificate"
ERROR - 2025-06-26 22:03:18 --> Could not find the language line "FeesRevertrequest"
ERROR - 2025-06-26 22:03:18 --> Could not find the language line "gatepass"
ERROR - 2025-06-26 22:03:18 --> Could not find the language line "certificatecountlist"
ERROR - 2025-06-26 22:03:18 --> Could not find the language line "session_copy"
ERROR - 2025-06-26 22:03:18 --> Could not find the language line "studentidcards"
ERROR - 2025-06-26 22:03:18 --> Could not find the language line "genaralRegister"
ERROR - 2025-06-26 22:03:18 --> Could not find the language line "parentidcards"
ERROR - 2025-06-26 22:03:18 --> Could not find the language line "certificatesetting"
ERROR - 2025-06-26 22:03:18 --> Could not find the language line "changeLog"
ERROR - 2025-06-26 22:03:18 --> Could not find the language line "gatepass"
ERROR - 2025-06-26 22:03:18 --> Could not find the language line "studentidcards"
ERROR - 2025-06-26 22:03:18 --> Could not find the language line "genaralRegister"
ERROR - 2025-06-26 22:03:18 --> Could not find the language line "parentidcards"
ERROR - 2025-06-26 22:03:18 --> Could not find the language line "FeesRevertrequest"
ERROR - 2025-06-26 22:03:18 --> Could not find the language line "assignteacher"
ERROR - 2025-06-26 22:03:18 --> Could not find the language line "hostelattendance"
ERROR - 2025-06-26 22:03:18 --> Could not find the language line "session_copy"
ERROR - 2025-06-26 22:03:18 --> Could not find the language line "genralCertificate"
ERROR - 2025-06-26 22:03:18 --> Could not find the language line "entrycertificate"
ERROR - 2025-06-26 22:03:18 --> Could not find the language line "formalstudent"
ERROR - 2025-06-26 22:03:18 --> Could not find the language line "certificatecountlist"
ERROR - 2025-06-26 22:03:18 --> Could not find the language line "certificatesetting"
ERROR - 2025-06-26 22:03:18 --> Could not find the language line "changeLog"
ERROR - 2025-06-26 22:05:58 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 22:10:07 --> Could not find the language line "father_pic"
ERROR - 2025-06-26 22:10:07 --> Could not find the language line "father_pic"
ERROR - 2025-06-26 22:10:07 --> Could not find the language line "mother_pic"
ERROR - 2025-06-26 22:10:07 --> Could not find the language line "mother_pic"
ERROR - 2025-06-26 22:10:07 --> Could not find the language line "guardian_pic"
ERROR - 2025-06-26 22:10:07 --> Could not find the language line "guardian_pic"
ERROR - 2025-06-26 22:14:45 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 22:14:51 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 22:15:10 --> Could not find the language line "class1"
ERROR - 2025-06-26 22:16:05 --> Could not find the language line "student_fee"
ERROR - 2025-06-26 22:16:06 --> Severity: error --> Exception: Call to undefined function getReasonOfEnquiry() /home/sexgaaop/testbwale.dolittletech.co.in/application/views/themes/tps/layout.php 271
ERROR - 2025-06-26 22:23:39 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 22:23:46 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 22:23:52 --> Could not find the language line "by_date1"
ERROR - 2025-06-26 22:25:19 --> Could not find the language line "lacture_video"
ERROR - 2025-06-26 22:29:59 --> Could not find the language line "class1"
