<?php
include("koneksi.php");

$penimbang_id = md5(time() . mt_rand(1, 1000000));
$penimbang_nama = $_POST['penimbang_nama'];
$penimbang_tgl_lahir = $_POST['penimbang_tgl_lahir'];
$penimbang_jns_kelamin = $_POST['penimbang_jns_kelamin'];
$penimbang_tinggi = $_POST['penimbang_tinggi'];
$role = $_POST['role']; // 1=admin, 2=penimbang
// $tinggi_is_active = $_POST['tinggi_is_active'];

if (isset($_POST['tinggi_is_active'])) {
    $tinggi_is_active = 'y';
} else {
    $tinggi_is_active = 'n';
}

$login_id = md5(time() . mt_rand(1, 1000000));
$login_nama = $_POST['login_nama'];
$login_password = md5($_POST['login_password']);

$sql = "SELECT * FROM user_login 
        WHERE login_nama = '$login_nama'";
$penimbang = query($sql);
if (count($penimbang) > 0) {
    echo "gagal";
} else {

    $query = "INSERT INTO `penimbang`(`penimbang_id`, `penimbang_nama`, `penimbang_tgl_lahir`, `penimbang_jns_kelamin`, `penimbang_tinggi`, `tinggi_is_active`) 
                    VALUES ('$penimbang_id','$penimbang_nama','$penimbang_tgl_lahir','$penimbang_jns_kelamin','$penimbang_tinggi','$tinggi_is_active')";
    mysqli_query($conn, $query) or die('query GAGAL!' . mysqli_error($conn));

    $query = "INSERT INTO `user_login`(`login_id`, `login_nama`, `login_password`, `login_role`, `id_penimbang`, `nama_pengguna`)
                    VALUES ('$login_id','$login_nama','$login_password','$role','$penimbang_id','$penimbang_nama')";
    mysqli_query($conn, $query) or die('query GAGAL!' . mysqli_error($conn));

    session_start();

    $_SESSION['akun_nama'] = $penimbang_nama;
    $_SESSION['login_nama'] = $login_nama;
    $_SESSION['login_id'] = $login_id;
    $_SESSION['penimbang_id'] = $penimbang_id;
    $_SESSION['jenis_kel'] = $penimbang_jns_kelamin;

    echo "berhasil";
}
