<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2025-11-05 03:05:22 --> Query error: Unknown column 'NULL' in 'where clause' - Invalid query: SELECT `online_courses`.*, `course_category`.`category_name`
FROM `online_courses`
LEFT JOIN `course_category` ON `course_category`.`id` = `online_courses`.`category_id`
WHERE `online_courses`.`front_side_visibility` = 'yes'
AND `online_courses`.`price` between `NULL` and NULL
AND `online_courses`.`status` = 1
AND `online_courses`.`free_course` = 0
ERROR - 2025-11-05 00:06:04 --> Severity: error --> Exception: Too many connections /home4/dolit1vj/waleschoollatur.com/application/config/database.php 33
ERROR - 2025-11-05 16:58:04 --> Severity: error --> Exception: Too many connections /home4/dolit1vj/waleschoollatur.com/application/config/database.php 33
