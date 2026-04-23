<?php 
include("../../koneksi.php");

    $login_id = $_POST['id'];

    $query = "DELETE FROM user_login WHERE `login_id`='$login_id'";
    // echo $query;    
    mysqli_query($conn, $query) or die ('query GAGAL!'.mysqli_error($conn));
 
?>