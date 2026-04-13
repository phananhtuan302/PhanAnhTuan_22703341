<?php
require_once 'mysql.php';
header("Content-Type: application/json;charset:UTF-8");

$mans = $_REQUEST['mans'];
$hodem = $_REQUEST['hodem'];
$ten = $_REQUEST['ten'];
$ngaysinh = $_REQUEST['ngaysinh'];
$ho = $_REQUEST['ho'];

$p = new mysql();
echo json_encode($p->res("
INSERT INTO `giangvien` (`idgv`, `mans`, `ten`, `ngaysinh`, `idkhoa`, `ho`) VALUES (NULL, '$mans', '$ten', 
'$ngaysinh', '3', '$ho');
"));
?>