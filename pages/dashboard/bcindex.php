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
    <?php include_once '../layouts/head.php' ?>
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
    $penimbang = query("SELECT * FROM penimbang WHERE penimbang_id = '$penimbang_id'");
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
    <?php include_once '../layouts/sidebar.php'; ?>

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
            <?php if ($login_role == '2') : ?>
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Grafik Berat Badan</h4>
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
                                <h4 class="card-title">Data Penimbangan Terakhir</h4>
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
                                                <th>Usia</th>
                                                <th>Waktu</th>
                                                <th>Berat Badan</th>
                                                <th>Status</th>
                                                <th>Tinggi Badan</th>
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
                                            for ($i = count($timbangan) - 1; $i >= 0; $i--) {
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
                                                    <td><?= hitungUmur($penimbang[0]['penimbang_tgl_lahir'], $value['date']) ?></td>
                                                    <td><?= $value['time'] ?></td>
                                                    <td><?= number_format($value['timbangan_berat'], 2) . " Kg" ?></td>
                                                    <!--<td><?= number_format($value['timbangan_imt'], 2) ?></td>-->
                                                    <td>
                                                        <?php
                                                        $bmi = query("SELECT * FROM bmi order by bmi_batas_bawah ASC");

                                                        if (count($bmi) > 0) {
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

                                                    <td><?= number_format($value['timbangan_tinggi'], 2) . " Cm" ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php elseif ($login_role == '1') : ?>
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
                                        <h6 class="font-extrabold mb-0"><?= $userAdm ?></h6>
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
                                        <h6 class="font-extrabold mb-0"><?= $userUsr ?></h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </section>
        <script>
        // Data untuk grafik (dari growthData dan whoThresholds)
        const growthData = {
            "boys": {
                "weight": {
                    24: 12.2, 25: 12.3, 26: 12.5, 27: 12.7, 28: 12.9, 29: 13.1, 30: 13.3, 31: 13.5, 32: 13.7,
                    33: 13.9, 34: 14.1, 35: 14.3, 36: 14.5, 37: 14.7, 38: 14.9, 39: 15.1, 40: 15.3, 41: 15.5, 42: 15.7,
                    43: 15.9, 44: 16.1, 45: 16.3, 46: 16.5, 47: 16.7, 48: 16.9, 49: 17.1, 50: 17.3, 51: 17.5, 52: 17.7,
                    53: 17.9, 54: 18.1, 55: 18.3, 56: 18.5, 57: 18.7, 58: 18.9, 59: 19.1, 60: 19.3
                },
                "height": {
                    24: 86.8, 25: 87.4, 26: 88.0, 27: 88.6, 28: 89.2, 29: 89.8, 30: 90.4, 31: 91.0, 32: 91.6,
                    33: 92.2, 34: 92.8, 35: 93.4, 36: 94.0, 37: 94.6, 38: 95.2, 39: 95.8, 40: 96.4, 41: 97.0, 42: 97.6,
                    43: 98.2, 44: 98.8, 45: 99.4, 46: 100.0, 47: 100.6, 48: 101.2, 49: 101.8, 50: 102.4, 51: 103.0,
                    52: 103.6, 53: 104.2, 54: 104.8, 55: 105.4, 56: 106.0, 57: 106.6, 58: 107.2, 59: 107.8, 60: 108.4
                }
            },
            "girls": {
                "weight": {
                    24: 11.5, 25: 11.6, 26: 11.8, 27: 12.0, 28: 12.2, 29: 12.4, 30: 12.6, 31: 12.8, 32: 13.0,
                    33: 13.2, 34: 13.4, 35: 13.6, 36: 13.8, 37: 14.0, 38: 14.2, 39: 14.4, 40: 14.6, 41: 14.8, 42: 15.0,
                    43: 15.2, 44: 15.4, 45: 15.6, 46: 15.8, 47: 16.0, 48: 16.2, 49: 16.4, 50: 16.6, 51: 16.8, 52: 17.0,
                    53: 17.2, 54: 17.4, 55: 17.6, 56: 17.8, 57: 18.0, 58: 18.2, 59: 18.4, 60: 18.6
                },
                "height": {
                    24: 85.1, 25: 85.7, 26: 86.3, 27: 86.9, 28: 87.5, 29: 88.1, 30: 88.7, 31: 89.3, 32: 89.9,
                    33: 90.5, 34: 91.1, 35: 91.7, 36: 92.3, 37: 92.9, 38: 93.5, 39: 94.1, 40: 94.7, 41: 95.3, 42: 95.9,
                    43: 96.5, 44: 97.1, 45: 97.7, 46: 98.3, 47: 98.9, 48: 99.5, 49: 100.1, 50: 100.7, 51: 101.3,
                    52: 101.9, 53: 102.5, 54: 103.1, 55: 103.7, 56: 104.3, 57: 104.9, 58: 105.5, 59: 106.1, 60: 106.7
                }
            }
        };

        const whoThresholds = {
            "boys": {
                "weight": {
                    "upper2": {
                        24: 13.0, 25: 13.1, 26: 13.3, 27: 13.5, 28: 13.7, 29: 13.9, 30: 14.1, 31: 14.3, 32: 14.5,
                        33: 14.7, 34: 14.9, 35: 15.1, 36: 15.3, 37: 15.5, 38: 15.7, 39: 15.9, 40: 16.1, 41: 16.3, 42: 16.5,
                        43: 16.7, 44: 16.9, 45: 17.1, 46: 17.3, 47: 17.5, 48: 17.7, 49: 17.9, 50: 18.1, 51: 18.3, 52: 18.5,
                        53: 18.7, 54: 18.9, 55: 19.1, 56: 19.3, 57: 19.5, 58: 19.7, 59: 19.9, 60: 20.1
                    },
                    "upper3": {
                        24: 13.2, 25: 13.3, 26: 13.5, 27: 13.7, 28: 13.9, 29: 14.1, 30: 14.3, 31: 14.5, 32: 14.7,
                        33: 14.9, 34: 15.1, 35: 15.3, 36: 15.5, 37: 15.7, 38: 15.9, 39: 16.1, 40: 16.3, 41: 16.5, 42: 16.7,
                        43: 16.9, 44: 17.1, 45: 17.3, 46: 17.5, 47: 17.7, 48: 17.9, 49: 18.1, 50: 18.3, 51: 18.5, 52: 18.7,
                        53: 18.9, 54: 19.1, 55: 19.3, 56: 19.5, 57: 19.7, 58: 19.9, 59: 20.1, 60: 20.3
                    },
                    "lower2": {
                        24: 11.5, 25: 11.6, 26: 11.8, 27: 12.0, 28: 12.2, 29: 12.4, 30: 12.6, 31: 12.8, 32: 13.0,
                        33: 13.2, 34: 13.4, 35: 13.6, 36: 13.8, 37: 14.0, 38: 14.2, 39: 14.4, 40: 14.6, 41: 14.8, 42: 15.0,
                        43: 15.2, 44: 15.4, 45: 15.6, 46: 15.8, 47: 16.0, 48: 16.2, 49: 16.4, 50: 16.6, 51: 16.8, 52: 17.0,
                        53: 17.2, 54: 17.4, 55: 17.6, 56: 17.8, 57: 18.0, 58: 18.2, 59: 18.4, 60: 18.6
                    },
                    "lower3": {
                        24: 11.0, 25: 11.1, 26: 11.3, 27: 11.5, 28: 11.7, 29: 11.9, 30: 12.1, 31: 12.3, 32: 12.5,
                        33: 12.7, 34: 12.9, 35: 13.1, 36: 13.3, 37: 13.5, 38: 13.7, 39: 13.9, 40: 14.1, 41: 14.3, 42: 14.5,
                        43: 14.7, 44: 14.9, 45: 15.1, 46: 15.3, 47: 15.5, 48: 15.7, 49: 15.9, 50: 16.1, 51: 16.3, 52: 16.5,
                        53: 16.7, 54: 16.9, 55: 17.1, 56: 17.3, 57: 17.5, 58: 17.7, 59: 17.9, 60: 18.1
                    }
                }
            },
            // Data thresholds for girls can be added in a similar way
        };

        // Pilih data sesuai jenis kelamin (contoh: boys)
        const selectedGender = <?= $penimbang[0]['penimbang_jns_kelamin'] == '1'? 'boys' : 'girls' ?>;

        const weightData = growthData[selectedGender].weight;
        const ageLabels = Object.keys(weightData); // Usia (umur) sebagai label
        const weightValues = Object.values(weightData); // Nilai berat badan

        const upper2Data = whoThresholds[selectedGender].weight.upper2;
        const upper3Data = whoThresholds[selectedGender].weight.upper3;
        const lower2Data = whoThresholds[selectedGender].weight.lower2;
        const lower3Data = whoThresholds[selectedGender].weight.lower3;

        // Membuat grafik dengan data yang sudah disiapkan
        new Chart(document.getElementById("line-chart"), {
            type: 'line',
            data: {
                labels: ageLabels, // Usia sebagai label di sumbu X
                datasets: [{
                    label: 'Berat Badan (kg)',
                    data: weightValues, // Data berat badan
                    borderWidth: 1,
                    borderColor: 'rgba(253, 183, 90,1)',
                    borderDash: [5, 10], // Garis putus-putus
                    pointRadius: 3,
                    pointHoverBackgroundColor: 'rgba(253, 183, 90,1)',
                }, {
                    label: 'Ambang Batas Atas 2 SD',
                    data: upper2Data,
                    borderColor: 'rgba(255, 99, 132, 1)',
                    borderDash: [5, 10], // Garis putus-putus
                    borderWidth: 1,
                    fill: false, // Jangan isi area di bawah garis
                }, {
                    label: 'Ambang Batas Atas 3 SD',
                    data: upper3Data,
                    borderColor: 'rgba(75, 192, 192, 1)',
                    borderDash: [5, 10], // Garis putus-putus
                    borderWidth: 1,
                    fill: false, // Jangan isi area di bawah garis
                }, {
                    label: 'Ambang Batas Bawah 2 SD',
                    data: lower2Data,
                    borderColor: 'rgba(75, 192, 75, 1)',
                    borderDash: [5, 10], // Garis putus-putus
                    borderWidth: 1,
                    fill: false, // Jangan isi area di bawah garis
                }, {
                    label: 'Ambang Batas Bawah 3 SD',
                    data: lower3Data,
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderDash: [5, 10], // Garis putus-putus
                    borderWidth: 1,
                    fill: false, // Jangan isi area di bawah garis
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
                    yAxes: [{
                        gridLines: {
                            display: true,
                            drawBorder: true,
                        },
                        ticks: {
                            display: true,
                        },
                    }],
                    xAxes: [{
                        gridLines: {
                            drawBorder: false,
                            display: false,
                        },
                        ticks: {
                            display: true,
                        },
                    }],
                },
            }
        });
    </script>


    </div>




    <?php include_once '../layouts/footer.php'; ?>

</body>

</html>