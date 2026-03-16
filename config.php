<?php

define('DB_PATH', __DIR__ . '/../data.db');
define('UPLOAD_DIR', __DIR__ . '/../upload/');

define('CORS_HEADERS', [
    'Content-Type' => 'application/json; charset=utf-8',
    'Access-Control-Allow-Origin' => '*',
    'Access-Control-Allow-Methods' => 'GET, POST, OPTIONS',
    'Access-Control-Allow-Headers' => 'Content-Type',
]);

define('ALLOWED_DISABILITY_TYPES', ['肢体', '视力', '听力', '言语', '智力', '精神']);
define('ALLOWED_DISABILITY_LEVELS', ['一级', '二级', '三级', '四级']);
define('ALLOWED_STATUSES', ['待面试', '已通过', '未通过']);
