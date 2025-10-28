<?php
include('../../admin/action/db/db.php');
$db = new Db;
$tbl = "tbl_category";
$lang = $_POST['lang'];
$rowCount = $db->countData($tbl, "id>0");
$postData = $db->getData($tbl, "*", "status=1 && lang = '$lang'", "id", "0", "10");
$data = array();
if ($postData != '0') {
    foreach ($postData as $val) {
        $myImg = $val[2];
        $myImg = explode(" ", $myImg);
        $data[] = array(
            "id" => $val[0],
            "name" => $val[1],
            "img" => $myImg[0],
            "detail" => $val[7],
            "total" => $rowCount
        );
    }
}
echo json_encode($data);
