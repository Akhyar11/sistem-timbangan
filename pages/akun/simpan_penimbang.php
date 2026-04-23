<?php 
include("../../koneksi.php");

    $penimbang_id = $_POST['penimbang_id'];
    $penimbang_nama = $_POST['penimbang_nama'];
    $penimbang_tgl_lahir = $_POST['penimbang_tgl_lahir'];
    $penimbang_jns_kelamin = $_POST['penimbang_jns_kelamin'];
    // $tinggi_is_active = $_POST['tinggi_is_active'];

    if (isset($_POST['penimbang_tinggi'])) {
        $penimbang_tinggi = $_POST['penimbang_tinggi'];
    } else {
        $penimbang_tinggi = 0;
    }

    if (isset($_POST['tinggi_is_active'])) {
        $tinggi_is_active = 'y';
    } else {
        $tinggi_is_active = 'n';
    }

    $login_id = $_POST['login_id'];
    $login_nama = $_POST['login_nama'];

    $sql = "SELECT * FROM user_login 
        WHERE login_nama = '$login_nama'";
    $penimbang = query($sql);
    if (count($penimbang) > 0 && $penimbang[0]['id_penimbang']!=$penimbang_id){
        echo "gagal";
    } else {
        $query = "UPDATE `user_login` SET `login_nama`='$login_nama', `nama_pengguna`='$penimbang_nama' WHERE `login_id`='$login_id'";
        mysqli_query($conn, $query) or die ('query GAGAL!'.mysqli_error($conn));
      
        $query = "UPDATE `penimbang` SET `penimbang_nama`='$penimbang_nama',`penimbang_tgl_lahir`='$penimbang_tgl_lahir',`penimbang_jns_kelamin`='$penimbang_jns_kelamin' 
                    ,`penimbang_tinggi`='$penimbang_tinggi' ,`tinggi_is_active`='$tinggi_is_active' 
                    WHERE `penimbang_id`='$penimbang_id'";
        mysqli_query($conn, $query) or die ('query GAGAL!'.mysqli_error($conn));
    
        session_start();
      
        $_SESSION['akun_nama'] = $penimbang_nama;
        $_SESSION['login_nama'] = $login_nama;
        $_SESSION['login_id'] = $login_id;
        $_SESSION['penimbang_id'] = $penimbang_id;
        $_SESSION['jenis_kel'] = $penimbang_jns_kelamin;

        echo "berhasil";

    }
 
?>