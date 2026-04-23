<?php 
include("koneksi.php");
date_default_timezone_set('Asia/Jakarta');
// header('location:pages/dashboard/index.php');

// http://localhost/pengukur_berat/api.php?penimbang_id=b73e23a35ca80285e5cd6e1d3dd3c3be&timbangan_berat=56&timbangan_tinggi=157
// http://localhost/pengukur_berat/api.php?penimbang_id=7b323fe9dfbe312472d0cc7822deb66e&timbangan_berat=44&timbangan_tinggi=157

// if(!empty($_POST['penimbang_id'])){
// $penimbang_id = trim($_POST['penimbang_id']);
$penimbang_id = trim($_GET['penimbang_id']);
// };
// $penimbang_id = '7b323fe9dfbe312472d0cc7822deb66e';
$data_penimbang = query("SELECT * FROM penimbang WHERE penimbang_id = '".$penimbang_id."'");

if(count($data_penimbang) > 0){
     $berhasil = 'y';
// header("Location: api2.php?penimbang_id={$_POST['penimbang_id']}&timbangan_berat={$_POST['timbangan_berat']}&timbangan_tinggi={$_POST['timbangan_tinggi']}");
header("Location: api2.php?penimbang_id={$_GET['penimbang_id']}&timbangan_berat={$_GET['timbangan_berat']}&timbangan_tinggi={$_GET['timbangan_tinggi']}");

}else{
     $berhasil = 'n';
 }
 
 if ($berhasil != 'n'){
// echo "Berhasil\nnama: ".$data_penimbang[0]['penimbang_nama'];
// echo $data_penimbang[0]['penimbang_nama'].", data tercatat.";
echo $data_penimbang[0]['penimbang_nama'];
 } else {
    //  echo 'Gagal, coba beberapa saat lagi.';
     echo 'Gagal.';
     
 }
// print_r($data_penimbang);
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