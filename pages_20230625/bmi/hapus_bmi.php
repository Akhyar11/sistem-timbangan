<?php 
include("../../koneksi.php");

    $bmi_id = $_POST['id'];

    $query = "DELETE FROM bmi WHERE `bmi_id`='$bmi_id'";
    // echo $query;    
    mysqli_query($conn, $query) or die ('query GAGAL!'.mysqli_error($conn));
 
?>