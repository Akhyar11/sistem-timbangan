<?php 
// session_save_path(__DIR__ . '/sessions'); // if use windows

session_start();
require 'koneksi.php';

if(isset($_SESSION['login_id'])){   
  header("location:pages/dashboard/index.php");
  exit();
}    

$notice = 'n';
   

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign in - Sistem Pengukur Berat Ideal</title>
    <link rel="stylesheet" href="pages/assets/css/bootstrap.css">

    <link rel="shortcut icon" href="pages/assets/images/favicon.png" type="image/x-icon">
    <link rel="stylesheet" href="pages/assets/css/app.css">

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<link rel="stylesheet" href="pages/assets/vendors/sweetalert2/sweetalert2.min.css">
<script src="pages/assets/vendors/sweetalert2/sweetalert2.min.js"></script>
</head>
<body>
<?php
if($_SERVER["REQUEST_METHOD"]=="POST"){
    // $remember = $_POST['remember'];    
    $akun_usr_login = $_POST['akun_usr_login'];    
    $akun_pw = md5($_POST['akun_pw']);
  
    $terdaftar = query("SELECT * FROM user_login a
                      LEFT JOIN penimbang b ON a.id_penimbang = b.penimbang_id
                      WHERE login_nama = '$akun_usr_login' AND login_password = '$akun_pw'");
  
      if (count($terdaftar) >= 1) {
          $login_role = $terdaftar[0]['login_role'];
              session_start();
  
              $_SESSION['akun_nama'] = $terdaftar[0]['penimbang_nama'];
              $_SESSION['login_nama'] = $terdaftar[0]['login_nama'];
              $_SESSION['login_id'] = $terdaftar[0]['login_id'];
              $_SESSION['penimbang_id'] = $terdaftar[0]['penimbang_id'];
              $_SESSION['jenis_kel'] = $terdaftar[0]['penimbang_jns_kelamin'];
              $_SESSION['login_role'] = $terdaftar[0]['login_role'];

              echo '<script> Swal.fire({
                  icon: "success",
                  title: "Berhasil Login.",
              });</script>';
            if ($login_role == '2') {
              header("location: pages/dashboard/index.php");
            } else {
              header("location: pages/dashboard/index.php");
            
          }
        //   else {
        //       echo "<script> Swal.fire({
        //           icon: 'error',
        //           title: 'User login atau password yang anda masukkan salah!',
        //       })</script>";
        //   }
      } else {
          echo "<script> Swal.fire({
              icon: 'error',
              title: 'User login atau password yang anda masukkan salah!',
          })</script>";
      }
  }   

?>
    <div id="auth">

        <div class="container">
            <div class="row">
                <div class="col-md-5 col-sm-12 mx-auto">
                    <div class="card pt-4">
                        <div class="card-body">
                            <div class="text-center mb-5">
                                <img src="pages/assets/images/favicon.png" height="48" class='mb-4'>
                                <h3>Sign In</h3>
                                <p>Please sign in to continue to Sistem Pengukur Berat Ideal.</p>
                            </div>
                            <form action="" method="POST">
                                <div class="form-group position-relative has-icon-left">
                                    <label for="username">Username</label>
                                    <div class="position-relative">
                                        <input type="text" name="akun_usr_login" class="form-control" id="username">
                                        <div class="form-control-icon">
                                            <i data-feather="user"></i>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group position-relative has-icon-left">
                                    <div class="clearfix">
                                        <label for="password">Password</label>
                                    </div>
                                    <div class="position-relative">
                                        <input type="password" name="akun_pw" class="form-control" id="password">
                                        <div class="form-control-icon">
                                            <i data-feather="lock"></i>
                                        </div>
                                    </div>
                                </div>

                                <div class='form-check clearfix my-4'>
                                    <div class="float-end">
                                        <a href="registrasi.php">Don't have an account?</a>
                                    </div>
                                </div>
                                <div class="clearfix">
                                    <button class="btn btn-primary float-end">Submit</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <script src="pages/assets/js/feather-icons/feather.min.js"></script>
    <script src="pages/assets/js/app.js"></script>

    <script src="pages/assets/js/main.js"></script>
</body>

</html>