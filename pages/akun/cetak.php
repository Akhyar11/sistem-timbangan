
<!doctype html>
<html lang="en">
    <head>
        <!-- Required meta tags -->
        <!-- <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"> -->

        <!-- Bootstrap CSS -->
        <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous"> -->

        <title>Riwayat</title>
        <?php include_once '../layouts/head.php'?>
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
        $penimbang_id = $_GET['penimbang'];
        $tgl_awal = (isset($_GET['tgl_awal'])) ? $_GET['tgl_awal'] : date('Y-m-01');
        $tgl_akhir = (isset($_GET['tgl_akhir'])) ? $_GET['tgl_akhir'] : date('Y-m-t');
       
        $sql = "SELECT *, DATE(timbangan_when_create) as date, TIME(timbangan_when_create) as time FROM timbangan 
                WHERE id_penimbang = '$penimbang_id' and DATE(timbangan_when_create) >= '$tgl_awal' and DATE(timbangan_when_create) <= '$tgl_akhir'";
        $sql .= " ORDER BY timbangan_when_create desc ";
        // $sql .= " LIMIT 10 ";
        $timbangan = query($sql);

        $sql = "SELECT * FROM penimbang 
        WHERE penimbang_id = '$penimbang_id'";
$penimbang = query($sql);

        $no = 1;
    ?>
    
        <div class="main-content container-fluid" >
        

            <section class="section">
                <div class="row mb-4">
                    <div class="col-md-12">
                        <div class="">
                            <div class=" align-items-center">
                                <h4 class="text-center">Riwayat Penimbangan <?=$penimbang[0]['penimbang_nama']?></h4>
                                <!-- <div class="d-flex ">
                                    <i data-feather="download"></i>
                                </div> -->
                            </div>
                            <div class=" pb-5" >
                               
                                
                                <div class="table-responsive" id="content">
                                    <table style="width: 100%" id="table_timbangan" class="table" id="">
                                        <thead>
                                            <tr>
                                                <th>Tanggal</th>
                                                <th>Waktu</th>
                                                <th>Tinggi Badan</th>
                                                <th>Berat Badan</th>
                                                <th>Nilai IMT</th>
                                                <th>Status</th>
                                                <th>Detail</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                                if (count($timbangan) == 0) :
                                            ?>
                                                <tr>
                                                    <td colspan="7" class="text-center">Data tidak ditemukan.</td>
                                                </tr>
                                            <?php 
                                                endif;
                                                foreach ($timbangan as $key => $value) : 
                                                    $timbangan_berat = $value['timbangan_berat'];
                                                ?>
                                                <tr>
                                                    <td style="vertical-align: top;"><?= $value['date'] ?></td>
                                                    <td style="vertical-align: top;"><?= $value['time'] ?></td>
                                                    <td style="vertical-align: top;"><?= number_format($value['timbangan_berat'], 2) ." Kg" ?></td>
                                                    <td style="vertical-align: top;"><?= number_format($value['timbangan_tinggi'], 2) ." Cm" ?></td>
                                                    <td style="vertical-align: top;"><?= number_format($value['timbangan_imt'], 2) ?></td>
                                                    <td style="vertical-align: top;">
                                                        <?php
                                                           $bmi = query("SELECT * FROM bmi order by bmi_batas_bawah ASC");
                                                        
                                                           if(count($bmi) > 0){
                                                               foreach ($bmi as $key2 => $value2) :
                                                                   if ($value2['kode'] == 's' && $value['timbangan_imt'] <= $value2['bmi_batas_atas']) {
                                                                       $badge = $value2['badge'];
                                                                       $kondisi = $value2['timbangan_kondisi'];
                                                                       $risiko = $value2['risiko'];
                                                                       $saran = $value2['saran'];
                                                                       $value['rentang'] = " <= ".$value2['bmi_batas_atas'];
                                                                    } elseif ($value2['kode'] != 's' && $value2['kode'] != 'e' && $value['timbangan_imt'] >= $value2['bmi_batas_bawah'] && $value['timbangan_imt'] <= $value2['bmi_batas_atas']) {
                                                                        $badge = $value2['badge'];
                                                                        $kondisi = $value2['timbangan_kondisi'];
                                                                        $risiko = $value2['risiko'];
                                                                        $saran = $value2['saran'];
                                                                        $value['rentang'] = $value2['bmi_batas_bawah']." - ".$value2['bmi_batas_atas'];
                                                                    } elseif ($value2['kode'] == 'e' && $value['timbangan_imt'] >= $value2['bmi_batas_bawah']) {
                                                                        $badge = $value2['badge'];
                                                                        $kondisi = $value2['timbangan_kondisi'];
                                                                        $risiko = $value2['risiko'];
                                                                        $saran = $value2['saran'];
                                                                        $value['rentang'] = " >= ".$value2['bmi_batas_bawah'];
                                                                   }

                                                                    // memecah string input berdasarkan karakter '\r\n\r\n'
                                                                    $pecah_kondisi = explode("\r", $kondisi);
                                                                    $pecah_risiko = explode("\r", $risiko);
                                                                    $pecah_saran = explode("\r", $saran);
                                                                    
                                                                    // string kosong inisialisasi
                                                                    $value['kondisi'] = "";
                                                                    $value['risiko'] = "";
                                                                    $value['saran'] = "";
                                                                    
                                                                    // untuk setiap substring hasil pecah_risikoan, sisipkan <p> di awal dan </p> di akhir
                                                                    // lalu menggabungnya menjadi satu string utuh $value['text']
                                                                    for ($i=0; $i<=count($pecah_kondisi)-1; $i++){
                                                                        $part = str_replace($pecah_kondisi[$i], "<p class='mb-2'>".$pecah_kondisi[$i]."</p>", $pecah_kondisi[$i]);
                                                                        $value['kondisi'] .= $part;
                                                                    }
                                                                    for ($i=0; $i<=count($pecah_risiko)-1; $i++){
                                                                        $part = str_replace($pecah_risiko[$i], "<p class='mb-2'>".$pecah_risiko[$i]."</p>", $pecah_risiko[$i]);
                                                                        $value['risiko'] .= $part;
                                                                    }
                                                                    for ($i=0; $i<=count($pecah_saran)-1; $i++){
                                                                        $part = str_replace($pecah_saran[$i], "<p class='mb-2'>".$pecah_saran[$i]."</p>", $pecah_saran[$i]);
                                                                        $value['saran'] .= $part;
                                                                    }
                                                               endforeach; 
                                                           }
                                                       
                                                        ?>
                                                        <span class="badge <?= $badge ?>"><?= $value['timbangan_keterangan'] ?></span>
                                                    </td>
                                                    <td style="vertical-align: top; font-size: 11px;">
                                                        Kondisi:
                                                        <br>
                                                        <?= $value['kondisi'] ?>
                                                        
                                                        <br>
                                                        Risiko:
                                                        <br>
                                                        <?= $value['risiko'] ?>
                                                        
                                                        <br>
                                                        Saran:
                                                        <br>
                                                        <?= $value['saran'] ?>
                                                        
                                                        <br>
                                                    </td>
                                                   
                 
                                                </tr>

                                                  <!--BorderLess Modal Modal -->
                                             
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




