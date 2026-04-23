<?php 
include("../../koneksi.php");

    $login_id = $_POST['login_id'];
    $password_baru = md5($_POST['password_baru']);
    $ulang_password = md5($_POST['ulang_password']);

    if ($password_baru != $ulang_password) {
        echo 'gagal';
    } else {
        $query = "UPDATE `user_login` SET `login_password`='$password_baru' WHERE `login_id`='$login_id'";
        mysqli_query($conn, $query) or die ('query GAGAL!'.mysqli_error($conn));
    }
?>