<?php 
include("koneksi.php");
date_default_timezone_set('Asia/Jakarta');
error_reporting(1);
// header('location:pages/dashboard/index.php');

// http://localhost/pengukur_berat/api.php?penimbang_id=b73e23a35ca80285e5cd6e1d3dd3c3be&timbangan_berat=56&timbangan_tinggi=157
// http://localhost/pengukur_berat/api.php?penimbang_id=7b323fe9dfbe312472d0cc7822deb66e&timbangan_berat=44&timbangan_tinggi=157

// if(!empty($_GET['penimbang_id'])){
$penimbang_id = trim($_GET['penimbang_id']);
// };
// $penimbang_id = '7b323fe9dfbe312472d0cc7822deb66e';
$data_penimbang = query("SELECT * FROM penimbang WHERE penimbang_id = '".$penimbang_id."'");

if(count($data_penimbang) > 0){
     $berhasil = 'y';

    $timbangan_berat = $_GET['timbangan_berat']; // kg
    if ($data_penimbang[0]['tinggi_is_active'] == 'y') {
        $timbangan_tinggi = $data_penimbang[0]['penimbang_tinggi']; // cm
    } else {
        $timbangan_tinggi = $_GET['timbangan_tinggi'];  // cm
        // $timbangan_tinggi = 174; // cm
    }
    $timbangan_imt = $timbangan_berat / (($timbangan_tinggi*0.01)*($timbangan_tinggi*0.01));

    $bmi = query("SELECT * FROM bmi order by bmi_batas_bawah ASC");
    $bmi_netral = query("SELECT * FROM bmi WHERE kode = 'n'");
    // $elseIf_bmi = query("SELECT * FROM bmi WHERE bmi_batas_bawah != '0' and bmi_batas_atas != '0' order by urut ASC");
    // $else_bmi = query("SELECT * FROM bmi WHERE bmi_batas_atas != '0' order by urut ASC");


    if(count($bmi) > 0){
        foreach ($bmi as $key => $value) :
            if ($value['kode'] == 's' && $timbangan_imt <= $value['bmi_batas_atas']) {
                $timbangan_keterangan = $value['bmi_nama'];
            } elseif ($value['kode'] != 's' && $value['kode'] != 'e' && $timbangan_imt >= $value['bmi_batas_bawah'] && $timbangan_imt <= $value['bmi_batas_atas']) {
                $timbangan_keterangan = $value['bmi_nama'];
            } elseif ($value['kode'] == 'e' && $timbangan_imt >= $value['bmi_batas_bawah']) {
                $timbangan_keterangan = $value['bmi_nama'];
            }
        endforeach; 
    }

    $tanggal_lahir = $data_penimbang[0]['penimbang_tgl_lahir'];
    $jenis_kelamin = $data_penimbang[0]['penimbang_jns_kelamin'];
    $birthDate = new DateTime($tanggal_lahir);
	$today = new DateTime("today");
	$umur = $today->diff($birthDate)->y;

    $timbangan_berat_ideal_bawah = $bmi_netral[0]['bmi_batas_bawah']*($timbangan_tinggi*0.01)*($timbangan_tinggi*0.01);
    $timbangan_berat_ideal_atas = $bmi_netral[0]['bmi_batas_atas']*($timbangan_tinggi*0.01)*($timbangan_tinggi*0.01);
    
    // // Rumus BBI untuk anak umur dibawah 12 tahun
    // if ($umur < 20) {
    //     $timbangan_berat_ideal = ($timbangan_tinggi-100)-0.1*($timbangan_tinggi-100);
    // } 
    // // Rumus BBI untuk anak umur diatas 12 tahun
    // else {
    //     // Rumus standart Brocca Pria
    //     if ($jenis_kelamin == '1') {
    //         $timbangan_berat_ideal = ($timbangan_tinggi-100)-0.1*($timbangan_tinggi-100);
    //     } 
    //     // Rumus standart Brocca Wanita
    //     else {
    //         $timbangan_berat_ideal = ($timbangan_tinggi-100)-0.15*($timbangan_tinggi-100);
    //     }
    // }

    $timbangan_id = md5(time() . mt_rand(1,1000000));
    $timbangan_when_create = date('Y-m-d H:i:s');
    $query = "INSERT INTO `timbangan`(`timbangan_id`, `timbangan_berat`, `timbangan_tinggi`, `timbangan_berat_ideal_bawah`,`timbangan_berat_ideal_atas`, `timbangan_imt`, `timbangan_keterangan`, `timbangan_when_create`, `id_penimbang`) 
            VALUES ('$timbangan_id','$timbangan_berat','$timbangan_tinggi','$timbangan_berat_ideal_bawah','$timbangan_berat_ideal_atas','$timbangan_imt','$timbangan_keterangan','$timbangan_when_create','$penimbang_id')";
    mysqli_query($conn, $query) or die ('query GAGAL!'.mysqli_error($conn));
    $query = "INSERT INTO `timbangan_dup`(`timbangan_id`, `timbangan_berat`, `timbangan_tinggi`, `timbangan_berat_ideal_bawah`,`timbangan_berat_ideal_atas`, `timbangan_imt`, `timbangan_keterangan`, `timbangan_when_create`, `id_penimbang`) 
            VALUES ('$timbangan_id','$timbangan_berat','$timbangan_tinggi','$timbangan_berat_ideal_bawah','$timbangan_berat_ideal_atas','$timbangan_imt','$timbangan_keterangan','$timbangan_when_create','$penimbang_id')";
    mysqli_query($conn, $query) or die ('query GAGAL!'.mysqli_error($conn));
}else{
     $berhasil = 'n';
 }
 
 if ($berhasil != 'n'){
     echo 'berhasil';
 } else {
     echo 'gagal';
     
 }

    // $penimbang_id = md5(time() . mt_rand(1,1000000));
    // $penimbang_nama = $_POST['penimbang_nama'];
    // $penimbang_tgl_lahir = $_POST['penimbang_tgl_lahir'];
    // $penimbang_jns_kelamin = $_POST['penimbang_jns_kelamin'];

    // $login_id = md5(time() . mt_rand(1,1000000));
    // $login_nama = $_POST['login_nama'];
    // $login_password = md5($_POST['login_password']);

    // $query = "INSERT INTO `penimbang`(`penimbang_id`, `penimbang_nama`, `penimbang_tgl_lahir`, `penimbang_jns_kelamin`) 
    //             VALUES ('$penimbang_id','$penimbang_nama','$penimbang_tgl_lahir','$penimbang_jns_kelamin')";
    // mysqli_query($conn, $query) or die ('query GAGAL!'.mysqli_error($conn));
    
    // $query = "INSERT INTO `user_login`(`login_id`, `login_nama`, `login_password`, `login_role`, `id_penimbang`)
    //             VALUES ('$login_id','$login_nama','$login_password','2','$penimbang_id')";
    // mysqli_query($conn, $query) or die ('query GAGAL!'.mysqli_error($conn));

    // session_start();
  
    // $_SESSION['akun_nama'] = $penimbang_nama;
    // $_SESSION['login_nama'] = $login_nama;
    // $_SESSION['login_id'] = $login_id;
    // $_SESSION['penimbang_id'] = $penimbang_id;
    // $_SESSION['jenis_kel'] = $penimbang_jns_kelamin;
 
?>