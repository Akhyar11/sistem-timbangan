<?php 
include("koneksi.php");
$act = $_POST['act'];
if ($act == 'login_nama') {
    $login_nama = $_POST['login_nama'];
    $data_jadwal = query("SELECT * FROM user_login WHERE login_nama = '".$login_nama."'");

    // $jml=mysqli_num_rows($data_jadwal);
    
    if(count($data_jadwal) > 0){
       echo 'ada';
    }else{
        echo 'none';
    }
} else if ($act == 'email_cek') {
    $email = $_POST['email'];
    $data_jadwal = query("SELECT * FROM tabel_approve WHERE email = '".$email."'");

    // $jml=mysqli_num_rows($data_jadwal);
    // print_r($data_jadwal);
    if(count($data_jadwal) > 0){
        $data = array(
            "act" => "ada",
            "nama" => $data_jadwal[0]['nama'],
            "email" => $data_jadwal[0]['email'],
            "no_Wa" => $data_jadwal[0]['no_wa'],
            "kode" => $data_jadwal[0]['kode_pendaftaran'],
        );
    }else{
        $data = array(
            "act" => "none",
            "nama" => "",
            "email" => "",
            "no_Wa" => "",
            "kode" => "",
        );
    }
    echo json_encode($data);
} 
 
?>