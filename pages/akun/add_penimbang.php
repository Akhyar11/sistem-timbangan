<?php 
    include("../../koneksi.php");

    $penimbang_id = md5(time() . mt_rand(1,1000000));
    $penimbang_nama = $_POST['penimbang_nama'];
    $penimbang_tgl_lahir = $_POST['penimbang_tgl_lahir'];
    $penimbang_jns_kelamin = $_POST['penimbang_jns_kelamin'];
    // $tinggi_is_active = $_POST['tinggi_is_active'];


    $login_id = md5(time() . mt_rand(1,1000000));
    $login_nama = $_POST['login_nama'];
    $login_password = md5($_POST['login_password']);

    $sql = "SELECT * FROM user_login 
        WHERE login_nama = '$login_nama'";
    $penimbang = query($sql);
    if (count($penimbang) > 0){
        echo "gagal";
    } else {

        $query = "INSERT INTO `penimbang`(`penimbang_id`, `penimbang_nama`, `penimbang_tgl_lahir`, `penimbang_jns_kelamin`) 
                    VALUES ('$penimbang_id','$penimbang_nama','$penimbang_tgl_lahir','$penimbang_jns_kelamin')";
        mysqli_query($conn, $query) or die ('query GAGAL!'.mysqli_error($conn));
        
        $query = "INSERT INTO `user_login`(`login_id`, `login_nama`, `login_password`, `login_role`, `id_penimbang`, `nama_pengguna`)
                    VALUES ('$login_id','$login_nama','$login_password','1','$penimbang_id','$penimbang_nama')";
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