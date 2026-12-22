<?php

$dbhost = getenv('DB_HOST');
$dbuser = getenv('DB_USER');
$dbpass = getenv('DB_PASSWORD');
$dbname = getenv('DB_NAME');

if ($dbhost === false || $dbhost === '' || $dbuser === false || $dbname === false || $dbname === '') {
    error_log('Database configuration is incomplete.');
    exit('Database configuration is incomplete.');
}

$dbpass = $dbpass === false ? '' : $dbpass;

mysqli_report(MYSQLI_REPORT_OFF);
$connect = mysqli_connect($dbhost, $dbuser, $dbpass, $dbname);

if ($connect === false) {
    error_log('Database connection failed: ' . mysqli_connect_error());
    exit('Database connection failed.');
}
