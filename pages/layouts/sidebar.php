    <?php


        // session_start();
        // $usr_name = $_SESSION['nama_user'];
        // $jabatan = $_SESSION['level'];
        // $id_user_login = $_SESSION['id_user'];
        
        // // require '../layouts/fungsi_moduxl.php';

        // // CEK ID USER LOGIN
        // if(!isset($id_user_login)){
        //     header("location:../layouts/error-403.php");
        //     exit();
        // }
        
        // CEK LEVEL USER LOGIN
        // $nama_modul = "..".$_SERVER["REQUEST_URI"];
        // $nama_modul = "..".substr($_SERVER["REQUEST_URI"],13);
        // $cek_akses = query_cek_akses("SELECT * FROM user_role JOIN modul ON user_role.id_modul=modul.id WHERE id_jabatan='$jabatan' ORDER BY urutan ASC");
  
        // // CEK AKSES
        // $i = 1;
        // foreach ($cek_akses as $accessed) {
        //     $accessed =  substr($accessed,2);
        //     if (strpos($nama_modul, $accessed)) {
        //         $i *= 0;
        //     } else {
        //         $i *= 1;
        //     }
        // }
        // if ($i == 1) {
        //     header("location:../layouts/error-403.php");
        //     exit();
        // } 
// ob_start();
    ?>
    
    <div id="app">
        <div id="sidebar" class='active'>
            <div class="sidebar-wrapper active">
                <div class="sidebar-header">
                    <img  src="../assets/images/favicon_2.png" alt="" srcset="">
                </div>
                <div class="sidebar-menu">
                    <ul class="menu">
                        <li class="sidebar-item <?= ($halaman == 'Dashboard') ? 'active' : '' ?> ">
                            <a href="../dashboard/" class='sidebar-link'>
                                <i class="fa-solid fa-house" width="20"></i>
                                <span>Dashboard</span>
                            </a>
                        </li>
                        <?php 
                         if($login_role == '1' && $halaman == 'Riwayat'){
                            header("location: ../dashboard/");
                         exit();
                        }

                        if($login_role == '2' && ($halaman == 'BMI' || $halaman == 'Akun')) {
                                $halaman = 'Dashboard';
                                echo "<script>location.href = '../dashboard/'</script>";
                                exit();
                            }
                            ?>
                        <?php if($login_role == '2') : ?>
                            <li class="sidebar-item <?= ($halaman == 'Riwayat') ? 'active' : '' ?> ">
                                <a href="../riwayat/" class='sidebar-link'>
                                <i class="fa-solid fa-window-restore" width="20"></i>
                                <span>Riwayat</span>
                            </a>
                        </li>
                        <?php endif;?>
                        <?php if($login_role == '1') : ?>    
                        <li class="sidebar-item <?= ($halaman == 'Akun') ? 'active' : '' ?> ">
                            <a href="../akun/" class='sidebar-link'>
                                <i class="fa-solid fa-user" width="20"></i>
                                <span>Akun</span>
                            </a>
                        </li>
                        <li class="sidebar-item <?= ($halaman == 'BMI') ? 'active' : '' ?> ">
                            <a href="../bmi/" class='sidebar-link'>
                                <i class="fa-solid fa-table" width="20"></i>
                                <span>Data BMI</span>
                            </a>
                        </li>
                        <?php endif;?>

                        <li class="sidebar-item <?= ($halaman == 'BMI Intelligent') ? 'active' : '' ?> ">
                            <a href="../bmi-intelligent/" class='sidebar-link'>
                                <i class="fa-solid fa-table" width="20"></i>
                                <span>BMI Intelligent</span>
                            </a>
                        </li>

                        <li class="sidebar-item <?= ($halaman == 'Setting') ? 'active' : '' ?> ">
                            <a href="../setting/" class='sidebar-link'>
                                <i class="fa-solid fa-gear" width="20"></i>
                                <span>Setting</span>
                            </a>
                        </li>

                        <li class="sidebar-item ">
                            <a href="../../logout.php" class='sidebar-link'>
                                <i class="fa-solid fa-right-from-bracket" width="20"></i>
                                <span>Log out</span>
                            </a>
                        </li> 




                    </ul>
                </div>
                <button class="sidebar-toggler btn x"><i data-feather="x"></i></button>
            </div>
        </div>
        <div id="main">
            <nav class="navbar navbar-header navbar-expand navbar-light">
                <a class="sidebar-toggler" href="#"><span class="navbar-toggler-icon"></span></a>
                <button class="btn navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                    aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav d-flex align-items-center navbar-light ms-auto">
                        <li class="dropdown">
                            <a href="#" data-bs-toggle="dropdown"
                                class="nav-link dropdown-toggle nav-link-lg nav-link-user">
                                <div class="avatar me-1">
                                    
                                    <img src=<?= ($jenis_kel=='1')? "../assets/images/avatar/1.jpg" : "../assets/images/avatar/2.jpg" ?> alt="Foto Profil" srcset="">
                                </div>
                                <!-- <div class="d-none d-md-block d-lg-inline-block">Hi, <?=$usr_name?></div> -->
                                <div class="d-none d-md-block d-lg-inline-block">Hi, <?= $akun_nama ?></div>
                            </a>
                            <div class="dropdown-menu dropdown-menu-end">
                                <a class="dropdown-item" href="../akun/"><i data-feather="user"></i> Account</a>
                                <!-- <a class="dropdown-item" href="#"><i data-feather="settings"></i> Settings</a> -->
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="../../logout.php"><i data-feather="log-out"></i> Log out</a>
                            </div>
                        </li>
                    </ul>
                </div>
            </nav>

            
            
            