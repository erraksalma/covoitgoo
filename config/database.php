<?php 

$host = "127.0.0.1";
$username = "covoitgo_app";
$password = "salma12345";
$db = "covoitgoo";
$port = 3308;

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $con = mysqli_connect($host, $username, $password, $db, $port);
    mysqli_set_charset($con, "utf8mb4");

} catch (mysqli_sql_exception $e) {
    error_log($e->getMessage());

    http_response_code(503);
    exit("connexion a db impossible");
}