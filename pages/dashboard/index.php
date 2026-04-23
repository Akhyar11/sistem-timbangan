<?php
require_once '../layouts/head.php';
?>
<!doctype html>
<html lang="en">

<head>
    <title>Dashboard</title>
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

        .bmi-zone {
            border-radius: 4px;
            padding: 5px 10px;
            font-size: 12px;
            font-weight: bold;
            text-align: center;
            color: white;
        }
        
        .bmi-severe-underweight { background-color: #dc3545; }
        .bmi-mild-underweight { background-color: #fd7e14; }
        .bmi-normal { background-color: #28a745; }
        .bmi-mild-overweight { background-color: #ffc107; color: #000; }
        .bmi-obesity { background-color: #6f42c1; }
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
    $penimbang_ = $penimbang[0];

    $whoThresholds = json_decode(file_get_contents('whoThresholds.json'), true);

    // Tentukan jenis kelamin
    $kelamin = $penimbang[0]['penimbang_jns_kelamin'] === '1' ? 'boys' : 'girls';

    // Function untuk mendapatkan kategori BMI
    function getBMICategory($bmi) {
        if ($bmi < 17.0) {
            return "Kekurangan berat badan tingkat berat";
        } elseif ($bmi >= 17.0 && $bmi <= 18.4) {
            return "Kekurangan berat badan tingkat ringan";
        } elseif ($bmi >= 18.5 && $bmi <= 25.0) {
            return "Normal";
        } elseif ($bmi >= 25.1 && $bmi <= 27.0) {
            return "Kelebihan berat badan tingkat ringan";
        } elseif ($bmi > 27.0) {
            return "Kelebihan berat badan tingkat berat (Obesitas)";
        }
        return "Tidak terklasifikasi";
    }

    // Function untuk mendapatkan CSS class berdasarkan kategori BMI
    function getBMIClass($bmi) {
        if ($bmi < 17.0) {
            return "bmi-severe-underweight";
        } elseif ($bmi >= 17.0 && $bmi <= 18.4) {
            return "bmi-mild-underweight";
        } elseif ($bmi >= 18.5 && $bmi <= 25.0) {
            return "bmi-normal";
        } elseif ($bmi >= 25.1 && $bmi <= 27.0) {
            return "bmi-mild-overweight";
        } elseif ($bmi > 27.0) {
            return "bmi-obesity";
        }
        return "";
    }
    ?>
    <?php include_once '../layouts/sidebar.php'; ?>

    <div class="main-content container-fluid">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Dashboard</h3>
                    <p></p>
                </div>
            </div>
        </div>

        <section class="section">
            <?php if ($login_role == '2') : ?>
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Grafik BMI (Body Mass Index)</h4>
                                <small class="text-muted">Berdasarkan Standar Indonesia</small>
                            </div>
                            <div class="card-body">
                                <div style="height: 400px; width: 100%; position: relative;">
                                    <canvas id="line-chart-bmi"></canvas>
                                </div>
                                
                                <!-- BMI Legend -->
                                <div class="mt-3">
                                    <h6>Kategori BMI:</h6>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <span class="bmi-zone bmi-severe-underweight">< 17.0 - Kekurangan BB Tingkat Berat</span>
                                            <span class="bmi-zone bmi-mild-underweight">17.0 - 18.4 - Kekurangan BB Tingkat Ringan</span>
                                            <span class="bmi-zone bmi-normal">18.5 - 25.0 - Normal</span>
                                            <span class="bmi-zone bmi-mild-overweight">25.1 - 27.0 - Kelebihan BB Tingkat Ringan</span>
                                            <span class="bmi-zone bmi-obesity">> 27.0 - Obesitas</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Summary Data BMI</h4>
                                <!-- <small class="text-muted"></small> -->
                            </div>
                            <div class="card-body" id="summary">                              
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
                                                <th>Usia</th>
                                                <th>Berat Badan</th>
                                                <!-- <th>Status Berat Badan</th> -->
                                                <th>Tinggi Badan</th>
                                                <!-- <th>Status Tinggi Badan</th> -->
                                                <th>BMI</th>
                                                <th>Status BMI</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $labelDate = [];
                                            $labelTinggiBadan = [];
                                            $labelBeratBadan = [];
                                            $labelIdealBawah = [];
                                            $labelIdealAtas = [];
                                            $labelBMI = [];
                                            $bmi_data = [];
                                            
                                            
                                            for ($i = count($timbangan) - 1; $i >= 0; $i--) {
                                                $labelDate[] = $timbangan[$i]['date'];
                                                $labelTinggiBadan[] = $timbangan[$i]['timbangan_tinggi'];
                                                $labelBeratBadan[] = $timbangan[$i]['timbangan_berat'];
                                                $labelIdealBawah[] = $timbangan[$i]['timbangan_berat_ideal_bawah'];
                                                $labelIdealAtas[] = $timbangan[$i]['timbangan_berat_ideal_atas'];
                                                $labelBMI[] = $timbangan[$i]['timbangan_imt'];
                                            }

                                            $i = 1;

                                            foreach ($timbangan as $key => $value) :
                                                $bulan = bulan($penimbang[0]['penimbang_tgl_lahir'], $value['date']);
                                                $bobot[$bulan] = $value['timbangan_berat'];
                                                $tinggi[$bulan] = $value['timbangan_tinggi'];
                                                $bmi_data[$i++] = $value['timbangan_imt'];
                                                
                                                $value['weight_status'] = getWeightStatus($value['timbangan_berat'], $bulan, $whoThresholds, $kelamin);
                                                $value['height_status'] = getHeightStatus($value['timbangan_tinggi'], $bulan, $whoThresholds, $kelamin);
                                                $value['bmi_category'] = getBMICategory($value['timbangan_imt']);
                                                $value['bmi_class'] = getBMIClass($value['timbangan_imt']);
                                            ?>
                                                <tr>
                                                    <td><?= $value['date'] . " " . $value['time'] ?></td>
                                                    <td><?= hitungUmur($penimbang[0]['penimbang_tgl_lahir'], $value['date']) ?></td>
                                                    <td><?= number_format($value['timbangan_berat'], 2) . " Kg" ?></td>
                                                    <!-- <td><?= $value['weight_status'] ?></td> -->
                                                    <td><?= number_format($value['timbangan_tinggi'], 2) . " Cm" ?></td>
                                                    <!-- <td><?= $value['height_status'] ?></td> -->
                                                    <td><?= number_format($value['timbangan_imt'], 2) ?></td>
                                                    <td>
                                                        <span class="bmi-zone <?= $value['bmi_class'] ?>"><?= $value['bmi_category'] ?></span>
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


    </div>

    <script>
        // Memuat data WHO dari JSON menggunakan PHP
        const whoThresholds = <?= json_encode(json_decode(file_get_contents('whoThresholds.json'), true)); ?>;
        const kelamin = <?= $penimbang[0]['penimbang_jns_kelamin'] === '1' ? '"boys"' : '"girls"' ?>;
        const bobot = <?= json_encode($bobot ?? []) ?>;
        const tinggi = <?= json_encode($tinggi ?? []) ?>;
        const bmi_data = <?= json_encode($bmi_data ?? []) ?>;
        const summaryDecode = <?= json_encode($penimbang[0]['summary'] ?? []) ?>;
        const summaryEncode = JSON.parse(summaryDecode)
        const summary = JSON.parse(summaryEncode.summary)

        const urgencyColors = {
            low: "bg-success",
            moderate: "bg-warning",
            high: "bg-danger",
            critical: "bg-dark"
        };

        function renderSummary(summary) {
            const container = document.getElementById('summary');
            if (!container || !summary) return;

            const urgency = summary.health_advice?.urgency_level || "low";
            const badgeClass = urgencyColors[urgency] || "bg-secondary";

            container.innerHTML = `
                <p><strong>📄 Ringkasan Umum:</strong> ${escapeHtml(summary.summary || "-")}</p>

                <p><strong>📌 Info Penting:</strong></p>
                <ul>
                    ${summary.important_info?.map(info => `<li>${escapeHtml(info)}</li>`).join("") || "<li>-</li>"}
                </ul>

                <p><strong>💡 Pesan Utama:</strong> ${escapeHtml(summary.health_advice?.message || "-")}</p>

                <p><strong>✅ Rekomendasi:</strong></p>
                <ul>
                    ${summary.health_advice?.recommendations?.map(r => `<li>${escapeHtml(r)}</li>`).join("") || "<li>-</li>"}
                </ul>

                <p><strong>⚠️ Tingkat Urgensi:</strong> 
                    <span class="badge ${badgeClass}">${urgency.toUpperCase()}</span>
                </p>

                <p><strong>⚠️ Faktor Risiko:</strong></p>
                <ul>
                    ${summary.health_advice?.risk_factors?.map(r => `<li>${escapeHtml(r)}</li>`).join("") || "<li>-</li>"}
                </ul>
            `;
        }

        // Fungsi untuk mencegah XSS
        function escapeHtml(str) {
            return String(str)
                .replace(/&/g, "&amp;")
                .replace(/</g, "&lt;")
                .replace(/>/g, "&gt;")
                .replace(/"/g, "&quot;")
                .replace(/'/g, "&#039;");
        }

        // Panggil fungsi render
        renderSummary(summary);


        // Fungsi untuk membuat grafik BMI
        function createBMIChart(chartId, labels, datasets, title) {
            const canvas = document.getElementById(chartId);
            canvas.style.height = '400px';
            canvas.height = 400;
            
            new Chart(canvas, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: datasets
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    layout: {
                        padding: 20
                    },
                    scales: {
                        x: {
                            title: {
                                display: true,
                                text: 'Periode Pengukuran',
                                font: {
                                    size: 12
                                }
                            }
                        },
                        y: {
                            title: {
                                display: true,
                                text: title,
                                font: {
                                    size: 12
                                }
                            },
                            beginAtZero: false,
                            min: 15,
                            max: 35
                        }
                    },
                    plugins: {
                        legend: {
                            position: 'top',
                            labels: {
                                font: {
                                    size: 11
                                }
                            }
                        },
                        tooltip: {
                            enabled: true,
                            mode: 'index',
                            intersect: false
                        }
                    },
                    interaction: {
                        mode: 'nearest',
                        axis: 'x',
                        intersect: false
                    }
                }
            });
        }

        // for(let i = 0; i<100; i++) {
            
        // }

        // Ambil data untuk grafik BMI
        const bmiLabels = Object.keys(bmi_data); // Tanggal atau periode pengukuran

        // Data untuk BMI Chart
        const bmiDatasets = [
            {
                label: 'BMI 27.0 (Batas Obesitas)',
                type: 'line',
                data: Array(bmiLabels.length + 10).fill(27.0),
                borderColor: 'rgba(111, 66, 193, 1)',
                borderDash: [5, 5],
                fill: false,
                pointRadius: 0,
                spanGaps: true
            },
            {
                label: 'BMI 25.0 (Batas Normal Atas)',
                type: 'line',
                data: Array(bmiLabels.length + 10).fill(25.0),
                borderColor: 'rgba(40, 167, 69, 1)',
                borderDash: [5, 5],
                fill: false,
                pointRadius: 0,
                spanGaps: true
            },
            {
                label: 'BMI 18.5 (Batas Normal Bawah)',
                type: 'line',
                data: Array(bmiLabels.length + 10).fill(18.5),
                borderColor: 'rgba(40, 167, 69, 1)',
                borderDash: [5, 5],
                fill: false,
                pointRadius: 0,
                spanGaps: true
            },
            {
                label: 'BMI 17.0 (Batas Kurus)',
                type: 'line',
                data: Array(bmiLabels.length + 10).fill(17.0),
                borderColor: 'rgba(253, 126, 20, 1)',
                borderDash: [5, 5],
                fill: false,
                pointRadius: 0,
                spanGaps: true
            },
            {
                label: 'Data BMI',
                type: 'line',
                data: Object.values(bmi_data),
                borderColor: 'rgba(13, 110, 253, 1)',
                fill: false,
                pointRadius: 5,
                pointBackgroundColor: 'rgba(13, 110, 253, 1)',
                tension: 0.4,
                spanGaps: true
            }
        ];



        // Buat grafik BMI saja
        createBMIChart('line-chart-bmi', bmiLabels, bmiDatasets, 'BMI (Body Mass Index)');
    </script>

    <?php include_once '../layouts/footer.php'; ?>

</body>

</html>