<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2025-08-17 00:55:18 --> Query error: Unknown column 'NULL' in 'where clause' - Invalid query: SELECT `online_courses`.*, `course_category`.`category_name`
FROM `online_courses`
LEFT JOIN `course_category` ON `course_category`.`id` = `online_courses`.`category_id`
WHERE `online_courses`.`front_side_visibility` = 'yes'
AND `online_courses`.`price` between `NULL` and NULL
AND `online_courses`.`status` = 1
AND `online_courses`.`free_course` = 0
