<?php 
include("../../koneksi.php");

    $timbangan_id = $_POST['id'];

    $query = "DELETE FROM timbangan WHERE `timbangan_id`='$timbangan_id'";
    // echo $query;
    mysqli_query($conn, $query) or die ('query GAGAL!'.mysqli_error($conn));
 
?>