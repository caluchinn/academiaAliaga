<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
function conectar(): mysqli {
    $con = new mysqli(
        getenv('MYSQLHOST'),
        getenv('MYSQLUSER'),
        getenv('MYSQLPASSWORD'),
        getenv('MYSQLDATABASE'),
        (int) (getenv('MYSQLPORT') ?: 3306)
    );
    $con->set_charset('utf8mb4');
    return $con;
}
