<?php
// Application configuration. Edit DB_* values to match your local MySQL (XAMPP defaults below).
define('DB_HOST', getenv('CFP_DB_HOST') ?: '127.0.0.1');
define('DB_PORT', getenv('CFP_DB_PORT') ?: '3306');
define('DB_NAME', getenv('CFP_DB_NAME') ?: 'course_feedback');
define('DB_USER', getenv('CFP_DB_USER') ?: 'root');
define('DB_PASS', getenv('CFP_DB_PASS') !== false ? getenv('CFP_DB_PASS') : '');

define('APP_NAME', 'Course Feedback Portal');
