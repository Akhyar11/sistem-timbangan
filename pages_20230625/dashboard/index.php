
<!doctype html>
<html lang="en">
    <head>
        <!-- Required meta tags -->
        <!-- <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"> -->

        <!-- Bootstrap CSS -->
        <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous"> -->

        <title>Dashboard</title>
        <?php include_once '../layouts/head.php'?>
        <style>
            .stats-icon {
  align-items: center;
  background-color: #000;
  border-radius: 0.5rem;
  display: flex;
  float: right;
  height: 3rem;
  justify-content: center;
  width: 3rem;
}
.stats-icon i {
  color: #fff;
  font-size: 1.7rem;
}
.stats-icon.purple {
  background-color: #9694ff;
}
.stats-icon.blue {
  background-color: #57caeb;
}
.stats-icon.red {
  background-color: #ff7976;
}
.stats-icon.green {
  background-color: #5ddab4;
}
@media (max-width: 767px) {
  .stats-icon {
    float: left;
    margin-bottom: 0.4rem;
  }
}
        </style>
    </head>
    <body>
    <?php
        $halaman = "Dashboard";

        $timbangan = query("SELECT *, DATE(timbangan_when_create) as date, TIME(timbangan_when_create) as time FROM timbangan 
                            WHERE id_penimbang = '$penimbang_id' ORDER BY timbangan_when_create desc LIMIT 10");
        $user = query("SELECT count(login_id) as tot FROM user_login");
        $userAll = $user[0]['tot'];
        $user = query("SELECT count(login_id) as tot FROM user_login where login_role = '1'");
        $userAdm = $user[0]['tot'];
        $user = query("SELECT count(login_id) as tot FROM user_login where login_role = '2'");
        $userUsr = $user[0]['tot'];
        $no = 1;
    ?>
    <?php include_once '../layouts/sidebar.php';?>

        <div class="main-content container-fluid">
            <div class="page-title">
                <div class="row">
                    <div class="col-12 col-md-6 order-md-1 order-last">
                        <h3>Dashboard</h3>
                        <p></p>
                    </div>
                    <!-- <div class="col-12 col-md-6 order-md-2 order-first">
                        <nav aria-label="breadcrumb" class='breadcrumb-header'>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="../dashboard/">Dashboard</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Master Jenis Hewan</li>
                            </ol>
                        </nav>
                    </div> -->
                </div>
            </div>

            <section class="section">
                <?php if($login_role == '2') :?>
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Grafik Penimbangan</h4>
                            </div>
                            <div class="card-body">
                                <canvas id="line-chart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h4 class="card-title">Penimbangan Terakhir</h4>
                                <div class="d-flex ">
                                    <i data-feather="download"></i>
                                </div>
                            </div>
                            <div class="card-body pb-5">
                                <div class="table-responsive">
                                    <table class="table" id="">
                                        <thead>
                                            <tr>
                                                <th>Tanggal</th>
                                                <th>Waktu</th>
                                                <th>Tinggi Badan</th>
                                                <th>Berat Badan</th>
                                                <th>Nilai IMT</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                                $labelDate = [];
                                                $labelTinggiBadan = [];
                                                $labelBeratBadan = [];
                                                $labelIdealBawah = [];
                                                $labelIdealAtas = [];
                                                for ($i=count($timbangan)-1; $i >= 0 ; $i--) { 
                                                    $labelDate[] = $timbangan[$i]['date'];
                                                    $labelTinggiBadan[] = $timbangan[$i]['timbangan_tinggi'];
                                                    $labelBeratBadan[] = $timbangan[$i]['timbangan_berat'];
                                                    $labelIdealBawah[] = $timbangan[$i]['timbangan_berat_ideal_bawah'];
                                                    $labelIdealAtas[] = $timbangan[$i]['timbangan_berat_ideal_atas'];
                                                }
                                              
                                                foreach ($timbangan as $key => $value) : 
                                                ?>
                                                <tr>
                                                    <td><?= $value['date'] ?></td>
                                                    <td><?= $value['time'] ?></td>
                                                    <td><?= number_format($value['timbangan_berat'], 2) ." Kg" ?></td>
                                                    <td><?= number_format($value['timbangan_tinggi'], 2) ." Cm" ?></td>
                                                    <td><?= number_format($value['timbangan_imt'], 2) ?></td>
                                                    <td>
                                                        <?php
                                                           $bmi = query("SELECT * FROM bmi order by bmi_batas_bawah ASC");
                                                        
                                                           if(count($bmi) > 0){
                                                               foreach ($bmi as $key2 => $value2) :
                                                                   if ($value2['kode'] == 's' && $value['timbangan_imt'] <= $value2['bmi_batas_atas']) {
                                                                       $badge = $value2['badge'];
                                                                   } elseif ($value2['kode'] != 's' && $value2['kode'] != 'e' && $value['timbangan_imt'] >= $value2['bmi_batas_bawah'] && $value['timbangan_imt'] <= $value2['bmi_batas_atas']) {
                                                                       $badge = $value2['badge'];
                                                                   } elseif ($value2['kode'] == 'e' && $value['timbangan_imt'] >= $value2['bmi_batas_bawah']) {
                                                                       $badge = $value2['badge'];
                                                                   }
                                                               endforeach; 
                                                           }
                                                       
                                                        ?>
                                                        <span class="badge <?= $badge ?>"><?= $value['timbangan_keterangan'] ?></span>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php elseif($login_role == '1') :?>
            <div class="row">
                <div class="col-6 col-lg-4 col-md-6">
                    <div class="card">
                        <div class="card-body px-4 py-4-5">
                            <div class="row">
                                <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start ">
                                    <div class="stats-icon purple">
                                    <!-- <i class="fa-solid fa-calendar-days"></i> -->
                                        <i class="fa-solid mb-2 fa-users"></i>
                                    </div>
                                </div>
                                <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                    <h6 class="text-muted font-semibold">Total Akun</h6>
                                    <h6 class="font-extrabold mb-0"><?= $userAll ?></h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-4 col-md-6">
                    <div class="card">
                        <div class="card-body px-4 py-4-5">
                            <div class="row">
                                <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start ">
                                    <div class="stats-icon red">
                                        <i class="fa-solid mb-2 fa-users-gear"></i>
                                    </div>
                                </div>
                                <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                    <h6 class="text-muted font-semibold">Total Admin</h6>
                                    <h6 class="font-extrabold mb-0"><?= $userAdm?></h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-4 col-md-6">
                    <div class="card">
                        <div class="card-body px-4 py-4-5">
                            <div class="row">
                                <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start ">
                                    <div class="stats-icon blue">
                                        <i class="fa-solid mb-2 fa-users-line"></i>
                                    </div>
                                </div>
                                <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                    <h6 class="text-muted font-semibold">Total User</h6>
                                    <h6 class="font-extrabold mb-0"><?= $userUsr?></h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
                <?php endif;?>
            </section>
<script>
new Chart(document.getElementById("line-chart"), {
    type: 'line',
    data: {
        labels: <?=json_encode($labelDate)?>,
        // labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul"],
        datasets: [{
            label: 'Tinggi Badan (cm)',
            data: <?=json_encode($labelTinggiBadan)?>,
            backgroundColor: "rgba(6, 190, 225, .6)",
            borderWidth: 3,
            borderColor: 'rgba(6, 190, 225, 1)',
            pointBorderWidth: 0,
            // pointBorderColor: 'transparent',
            pointRadius: 3,
            // pointBackgroundColor: 'transparent',
            pointHoverBackgroundColor: 'rgba(6, 190, 225, 1)',
        }, {
            label: 'Berat Badan (kg)',
            data: <?=json_encode($labelBeratBadan)?>,
            backgroundColor: "rgba(253, 183, 90,.6)",
            borderWidth: 3,
            borderColor: 'rgba(253, 183, 90,1)',
            pointBorderWidth: 0,
            // pointBorderColor: 'transparent',
            pointRadius: 3,
            // pointBackgroundColor: 'transparent',
            pointHoverBackgroundColor: 'rgba(253, 183, 90,1)',
        }, {
            label: 'Berat Ideal Batas Atas (kg)',
            data: <?=json_encode($labelIdealAtas)?>,
            backgroundColor: "rgba(23, 104, 172, .6)",
            borderWidth: 3,
            borderColor: 'rgba(23, 104, 172, 1)',
            pointBorderWidth: 0,
            // pointBorderColor: 'transparent',
            pointRadius: 3,
            // pointBackgroundColor: 'transparent',
            pointHoverBackgroundColor: 'rgba(23, 104, 172, 1)',
        }, {
            label: 'Berat Ideal Batas Bawah (kg)',
            data: <?=json_encode($labelIdealBawah)?>,
            backgroundColor: "rgba(23, 104, 172, .6)",
            borderWidth: 3,
            borderColor: 'rgba(23, 104, 172, 1)',
            pointBorderWidth: 0,
            // pointBorderColor: 'transparent',
            pointRadius: 3,
            // pointBackgroundColor: 'transparent',
            pointHoverBackgroundColor: 'rgba(23, 104, 172, 1)',
        }]
    },
    options: {
        responsive: true,
        layout: {
            padding: {
                top: 10,
            },
        },
        interaction: {
            mode: 'index',
            intersect: false,
        },
        stacked: false,
        tooltips: {
            intersect: false,
            titleFontFamily: 'Helvetica',
            titleMarginBottom: 10,
            xPadding: 10,
            yPadding: 10,
            cornerRadius: 3,
        },
        legend: {
            display: true,
        },
        scales: {
            yAxes: [
                {
                    gridLines: {
                        display: true,
                        drawBorder: true,
                    },
                    ticks: {
                        display: true,
                    },
                },
            ],
            xAxes: [
                {
                    gridLines: {
                        drawBorder: false,
                        display: false,
                    },
                    ticks: {
                        display: false,
                    },
                },
            ],
        },
        
    }
});

</script>
            

        </div>
    
    
   
    
    <?php include_once '../layouts/footer.php';?>

</body>
</html>



    





