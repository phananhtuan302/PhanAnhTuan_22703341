<?php
require_once 'mysql.php';
header("Content-Type: application/json;charset:UTF-8");

$p = new mysql();
echo json_encode($p->tbl("SELECT idgv,mans,lop,ho,ten,ngaysinh,tenkhoa FROM `giangvien` join khoa on khoa.idkhoa = giangvien.idkhoa"));
?>