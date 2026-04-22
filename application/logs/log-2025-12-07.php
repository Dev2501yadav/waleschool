<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2025-12-07 05:53:12 --> Could not find the language line "cart"
ERROR - 2025-12-07 06:39:12 --> Severity: Warning --> Trying to access array offset on value of type null /home4/dolit1vj/waleschoollatur.com/application/controllers/Checkout.php 89
ERROR - 2025-12-07 06:39:12 --> Severity: Warning --> Trying to access array offset on value of type null /home4/dolit1vj/waleschoollatur.com/application/controllers/Checkout.php 94
ERROR - 2025-12-07 06:46:57 --> Severity: Warning --> Trying to access array offset on value of type null /home4/dolit1vj/waleschoollatur.com/application/controllers/Checkout.php 36
ERROR - 2025-12-07 18:36:38 --> Query error: Unknown column 'NULL' in 'where clause' - Invalid query: SELECT `online_courses`.*, `course_category`.`category_name`
FROM `online_courses`
LEFT JOIN `course_category` ON `course_category`.`id` = `online_courses`.`category_id`
WHERE `online_courses`.`front_side_visibility` = 'yes'
AND `online_courses`.`price` between `NULL` and NULL
AND `online_courses`.`status` = 1
AND `online_courses`.`free_course` = 0
ERROR - 2025-12-07 17:19:48 --> Could not find the language line "cart"
