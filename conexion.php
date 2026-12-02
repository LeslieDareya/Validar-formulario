<?php

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $mysqli = new mysqli(
        "localhost",
        "leslie",
        "9G(6bd-I74VWt6h)rY",
        "leslie_leslie_"
    );

    $mysqli->set_charset("utf8mb4");

} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    die("No se pudo conectar a la base de datos.");
}