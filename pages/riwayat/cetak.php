<!doctype html>
<html lang="en">

<head>
    <title>Riwayat</title>
    <?php include_once '../layouts/head.php' ?>
    <style>
        @media print {
            body {
                margin: 0;
            }
        }

        #content {
            width: 100%;
        }

        @media print {
            #content {
                overflow: auto;
            }
        }

        @media print and (orientation: landscape) {

            table#table_timbangan td:last-child,
            table#table_timbangan th:last-child {
                display: table-cell;
            }
        }

        /* Gaya untuk mode cetak potret */
        @media print and (orientation: portrait) {

            table#table_timbangan td:last-child,
            table#table_timbangan th:last-child {
                display: none;
            }
        }
    </style>
</head>

<body>
    <?php
    $halaman = "Riwayat";
    $tgl_awal = (isset($_GET['tgl_awal'])) ? $_GET['tgl_awal'] : date('Y-m-01');
    $tgl_akhir = (isset($_GET['tgl_akhir'])) ? $_GET['tgl_akhir'] : date('Y-m-t');

    $penimbang = query("SELECT * FROM penimbang WHERE penimbang_id = '$penimbang_id'");
    $sql = "SELECT *, DATE(timbangan_when_create) as date, TIME(timbangan_when_create) as time FROM timbangan 
                WHERE id_penimbang = '$penimbang_id' and DATE(timbangan_when_create) >= '$tgl_awal' and DATE(timbangan_when_create) <= '$tgl_akhir'";
    $sql .= " ORDER BY timbangan_when_create desc ";
    // $sql .= " LIMIT 10 ";
    $timbangan = query($sql);
    $no = 1;
    $whoThresholds = json_decode(file_get_contents('../dashboard/whoThresholds.json'), true);
    // Tentukan jenis kelamin
    $kelamin = $penimbang[0]['penimbang_jns_kelamin'] === '1' ? 'boys' : 'girls';
    ?>

    <div class="main-content container-fluid">


        <section class="section">
            <div class="row mb-4">
                <div class="col-md-12">
                    <div class="">
                        <div class=" align-items-center">
                            <h4 class="text-center">Riwayat Penimbangan</h4>
                            <!-- <div class="d-flex ">
                                    <i data-feather="download"></i>
                                </div> -->
                        </div>
                        <div class=" pb-5">


                            <div class="table-responsive" id="content">
                                <table style="width: 100%" id="table_timbangan" class="table" id="">
                                    <thead>
                                        <tr>
                                            <th>Tanggal</th>
                                            <th>Usia</th>
                                            <th>Berat Badan</th>
                                            <th>Status Berat Badan</th>
                                            <th>Tinggi Badan</th>
                                            <th>Status Tinggi Badan</th>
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
                                            $bulan = bulan($penimbang[0]['penimbang_tgl_lahir'], $value['date']);
                                            $bobot[$bulan] = $value['timbangan_berat'];
                                            $tinggi[$bulan] = $value['timbangan_tinggi'];
                                            $value['weight_status'] = getWeightStatus($value['timbangan_berat'], $bulan, $whoThresholds, $kelamin);
                                            $value['height_status'] = getHeightStatus($value['timbangan_tinggi'], $bulan, $whoThresholds, $kelamin);
                                        ?>
                                            <tr>
                                                <td><?= $value['date'] . " " . $value['time'] ?></td>
                                                <td><?= hitungUmur($penimbang[0]['penimbang_tgl_lahir'], $value['date']) ?></td>
                                                <td><?= number_format($value['timbangan_berat'], 2) . " Kg" ?></td>
                                                <!--<td><?= number_format($value['timbangan_imt'], 2) ?></td>-->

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
                                                <td><?= $value['weight_status'] ?></td>

                                                <td><?= number_format($value['timbangan_tinggi'], 2) . " Cm" ?></td>
                                                <td><?= $value['height_status'] ?></td>

                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>


    </div>
</body>

</html>




<script>
    var content = document.getElementById("content");
    content.style.width = "100%"; // Atur lebar elemen ke 100% halaman
    content.style.overflow = "hidden"; // Sembunyikan konten yang melebihi ukuran elemen
    window.print();
</script>