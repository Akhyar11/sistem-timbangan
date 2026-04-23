<?php 
include("../../koneksi.php");

    $bmi_id = $_POST['bmi_id'];
    $bmi_nama = $_POST['bmi_nama'];
    $badge = $_POST['badge'];
    $bmi_batas_bawah = $_POST['bmi_batas_bawah'];
    $bmi_batas_atas = $_POST['bmi_batas_atas'];
    $timbangan_kondisi = $_POST['timbangan_kondisi'];
    $risiko = $_POST['risiko'];
    $saran = $_POST['saran'];

        $query = "UPDATE `bmi` SET 
                    `bmi_nama`='$bmi_nama', 
                    `badge`='$badge',
                    `bmi_batas_bawah`='$bmi_batas_bawah',
                    `bmi_batas_atas`='$bmi_batas_atas',
                    `timbangan_kondisi`='$timbangan_kondisi',
                    `risiko`='$risiko',
                    `saran`='$saran'
                WHERE `bmi_id`='$bmi_id'";
        mysqli_query($conn, $query) or die ('query GAGAL!'.mysqli_error($conn));
      

        echo "berhasil";

    
 
?>