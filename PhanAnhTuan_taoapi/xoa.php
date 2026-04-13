<?php
require_once 'mysql.php';
header("Content-Type: application/json;charset:UTF-8");

$mans = $_REQUEST['mans'];

$p = new mysql();
echo json_encode($p->res("
DELETE FROM `giangvien` WHERE `giangvien`.`mans` = '$mans' LIMIT 1;
"));
?>