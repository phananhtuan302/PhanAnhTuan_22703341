<table border 1>
    <tr>
        <th>ID</th>
        <th>Ma NS</th>
        <th>Lop</th>
        <th>Ho</th>
        <th>Ten</th>
        <th>Ngay sinh</th>
        <th>Ten khoa</th>
    </tr>
    
    <?php
        function docJSON($url) {
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 5);

            $res = curl_exec($ch);
            return json_decode($res);
        }

        $data = docJSON("http://localhost/22703341_PhanAnhTuan/PhanAnhTuan_taoapi/xem.php");

        foreach($data as $row) {
            echo "<tr>";
            echo "<td>".$row->idgv."</td>";
            echo "<td>".$row->mans."</td>";
            echo "<td>".$row->lop."</td>";
            echo "<td>".$row->ho."</td>";
            echo "<td>".$row->ten."</td>";
            echo "<td>".$row->ngaysinh."</td>";
            echo "<td>".$row->tenkhoa."</td>";
            echo "</tr>";
        }
    ?>
</table>
