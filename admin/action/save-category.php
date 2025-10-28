<?php
include('db/db.php');
$db = new Db;
$name = trim($_POST['txt-name']);
$name = $db->realStr($name);
$od = $_POST['txt-od'];
$name_link = 'namd_link';
$status = $_POST['txt-status'];
$img = $_POST['txt-photo'];
$lang = $_POST['txt-lang'];
$detail = trim($_POST['txt-detail']);
$detail = $db->realStr($detail);
$editId = $_POST['txt-edit-id'];
$list_img = '';
foreach ($img as $photo) {
    if ($photo != '') {
        $list_img .= $photo . " ";
    }
}
$list_img = trim($list_img);
$editId = $_POST['txt-edit-id'];
$msg['img'] = $list_img;
$msg['edit'] = false;
//Check Duplicate Value
if (($db->dplData("tbl_category", "name", "name = '$name' && id != '$editId'")) == true) {
    $msg['dpl'] = true;
} else {
    if ($editId == 0) {
        $db->saveData("tbl_category", "null,'$name','$list_img','$od','$name_link','$status','$lang','$detail'");
        $msg['id'] = $db->lastId;
    } else {
        $db->updData("tbl_category", "name='$name',img='$list_img',od='$od'
            ,name_link='$name_link',status='$status',lang='$lang',detail='$detail'", "id = '$editId'");
        $msg['edit'] = true;
    }
    $msg['dpl'] = false;
}
echo json_encode($msg);
