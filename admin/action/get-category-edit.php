<?php
    $cn = new mysqli("localhost","root","","db_property");
    $cn->set_charset("utf8");
    $id = $_POST['id'];
    $sql = "SELECT * FROM tbl_category WHERE id=$id";
    $rs = $cn->query($sql);
    $row = $rs->fetch_array();
    $data['name']=$row[1];
    $data['img']=$row[2];
    $data['od']=$row[3];
    $data['status']=$row[5];
    $data['lang']=$row[6];
    $data['detail']=$row[7];
    
    echo json_encode($data);
?>