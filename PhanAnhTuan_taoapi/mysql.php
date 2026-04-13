<?php
class mysql {
    public function connect() {
        $conn = mysqli_connect("localhost", "root", "", "gkgit");
        return $conn;
    }

    public function tbl($sql) {
        $conn = $this->connect();
        $tbl = mysqli_query($conn, $sql);

        $data = array();
        while ($row = mysqli_fetch_assoc($tbl)) {
            $data[] = $row;
        }
        return $data;
    }

    public function res($sql) {
        $conn = $this->connect();
        $res = mysqli_query($conn, $sql);

        if ($res) {
            return true;
        } else {
            return false;
        }

    }
}
?>