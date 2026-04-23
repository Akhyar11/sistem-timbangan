<?php 
    include("../../koneksi.php");

    $bmi_id = md5(time() . mt_rand(1,1000000));
    $bmi_nama = $_POST['bmi_nama'];
    $badge = $_POST['badge'];
    $bmi_batas_bawah = $_POST['bmi_batas_bawah'];
    $bmi_batas_atas = $_POST['bmi_batas_atas'];
    $timbangan_kondisi = $_POST['timbangan_kondisi'];
    $risiko = $_POST['risiko'];
    $saran = $_POST['saran'];
    // $tinggi_is_active = $_POST['tinggi_is_active'];

        $query = "INSERT INTO `bmi`(`bmi_id`, `bmi_nama`, `badge`, `bmi_batas_bawah`, `bmi_batas_atas`, `timbangan_kondisi`, `risiko`, `saran`) 
                    VALUES ('$bmi_id','$bmi_nama','$badge','$bmi_batas_bawah', '$bmi_batas_atas','$timbangan_kondisi','$risiko','$saran')";
        mysqli_query($conn, $query) or die ('query GAGAL!'.mysqli_error($conn));
        
      

        echo "berhasil";

    
 
?>