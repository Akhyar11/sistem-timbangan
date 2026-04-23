
<!doctype html>
<html lang="en">
    <head>
        <!-- Required meta tags -->
        <!-- <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"> -->

        <!-- Bootstrap CSS -->
        <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous"> -->

        <title>Akun</title>
        <?php include_once '../layouts/head.php'?>
    </head>
    <body>
    <?php
        $halaman = "Akun";
        $penimbang_id = $_GET['id'];
        $tgl_awal = (isset($_POST['tgl_awal'])) ? $_POST['tgl_awal'] : date('Y-m-01');
        $tgl_akhir = (isset($_POST['tgl_akhir'])) ? $_POST['tgl_akhir'] : date('Y-m-t');

        if (isset($_POST['cetak'])) {
            echo '<script type="text/javascript">
            window.open("cetak.php?penimbang='.$penimbang_id.'&tgl_awal='.$tgl_awal.'&tgl_akhir='.$tgl_akhir.'","_blank")            
              </script>';
        }

        $sql = "SELECT *, DATE(timbangan_when_create) as date, TIME(timbangan_when_create) as time FROM timbangan_dup 
                WHERE id_penimbang = '$penimbang_id' and DATE(timbangan_when_create) >= '$tgl_awal' and DATE(timbangan_when_create) <= '$tgl_akhir'";
        $sql .= " ORDER BY timbangan_when_create desc ";
        // $sql .= " LIMIT 10 ";
        $timbangan = query($sql);
// echo $sql;
        $sql = "SELECT * FROM penimbang 
                WHERE penimbang_id = '$penimbang_id'";
        $penimbang = query($sql);
        $no = 1;
    ?>
    <?php include_once '../layouts/sidebar.php';?>

        <div class="main-content container-fluid">
            <div class="page-title">
                <div class="row">
                    <div class="col-12 col-md-6 order-md-1 order-last">
                        <h3>Akun</h3>
                        <p></p>
                    </div>
                </div>
            </div>

            <section class="section">
                <div class="row mb-4">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h4 class="card-title">Riwayat Penimbangan <?=$penimbang[0]['penimbang_nama']?></h4>
                                <!-- <div class="d-flex ">
                                    <i data-feather="download"></i>
                                </div> -->
                            </div>
                            <div class="card-body pb-5">
                                <form class="form mb-4" method="post">
                                    <div class="row">
                                        <div class="col-md-6 col-12">
                                            <div class="form-group">
                                                <label for="tgl_awal">Periode Awal</label>
                                                <input type="date" id="tgl_awal" class="form-control" placeholder="Periode Awal"
                                                    name="tgl_awal" value="<?= (isset($_POST['tgl_awal'])) ? $_POST['tgl_awal'] : date('Y-m-01') ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-12">
                                            <div class="form-group">
                                                <label for="tgl_akhir">Periode Akhir</label>
                                                <input type="date" id="tgl_akhir" class="form-control" placeholder="Periode Akhir"
                                                    name="tgl_akhir" value="<?= (isset($_POST['tgl_akhir'])) ? $_POST['tgl_akhir'] : date('Y-m-t') ?>">
                                            </div>
                                        </div>
                                    
                                        <div class="col-12 d-flex justify-content-end">
                                            <button type="submit" name="cari" class="btn btn-primary me-1 mb-1">Cari</button>
                                            <button type="submit" name="cetak" class="btn btn-success me-1 mb-1">Cetak</button>
                                            <a href="index.php" class="btn btn-light me-1 mb-1">Kembali</a>
                                        </div>
                                    </div>
                                </form>
                                
                                <div class="table-responsive">
                                    <table id="table_timbangan" class="table" id="">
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
                                                    <td>
                                                        <button type="submit" name="cari" data-bs-toggle="modal" data-bs-target="#border-less<?=$key?>" class="btn"><i class="fa-solid fa-magnifying-glass text-info"></i></button>
                                                    </td>
                                              
                                                </tr>

                                                  <!--BorderLess Modal Modal -->
                                                <div class="modal fade text-left modal-borderless" id="border-less<?=$key?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel1"
                                                    aria-hidden="true">
                                                    <div class="modal-dialog modal-dialog-scrollable" role="document">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title">BMI anda <span style="color: #5a8dee;"><?= number_format($value['timbangan_imt'], 2)?></span></h5>
                                                                <button type="button" class="close rounded-pill" data-bs-dismiss="modal" aria-label="Close">
                                                                    <i data-feather="x"></i>
                                                                </button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <p><?= $value['timbangan_keterangan']?></p>
                                                                <p><?= $value['rentang']?></p>
                                                                <ul class="nav nav-tabs" id="myTab" role="tablist">
                                                                    <li class="nav-item" role="presentation">
                                                                        <a class="nav-link active" id="kondisi-tab" data-bs-toggle="tab" href="#kondisi<?=$key?>"
                                                                            role="tab" aria-controls="kondisi" aria-selected="true">Kondisi</a>
                                                                    </li>
                                                                    <li class="nav-item" role="presentation">
                                                                        <a class="nav-link" id="risiko-tab" data-bs-toggle="tab" href="#risiko<?=$key?>"
                                                                            role="tab" aria-controls="risiko" aria-selected="false">Risiko</a>
                                                                    </li>
                                                                    <li class="nav-item" role="presentation">
                                                                        <a class="nav-link" id="saran-tab" data-bs-toggle="tab" href="#saran<?=$key?>"
                                                                            role="tab" aria-controls="saran" aria-selected="false">Saran</a>
                                                                    </li>
                                                                </ul>
                                                                <div class="tab-content" id="myTabContent">
                                                                    <div class="tab-pane fade show active" id="kondisi<?=$key?>" role="tabpanel"
                                                                        aria-labelledby="kondisi-tab">
                                                                        <p class='my-2'><?= $value['kondisi'] ?></p>
                                                                    </div>
                                                                    <div class="tab-pane fade" id="risiko<?=$key?>" role="tabpanel"
                                                                        aria-labelledby="risiko-tab">
                                                                        <p class='my-2'><?= $value['risiko'] ?></p>
                                                                    </div>
                                                                    <div class="tab-pane fade" id="saran<?=$key?>" role="tabpanel"
                                                                        aria-labelledby="saran-tab">
                                                                        <p class="mt-2"><?= $value['saran'] ?></p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-light-primary"
                                                                    data-bs-dismiss="modal">
                                                                    <i class="bx bx-x d-block d-sm-none"></i>
                                                                    <span class="d-none d-sm-block">Close</span>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="modal fade text-left modal-borderless" id="border-del<?=$key?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel1"
                                                    aria-hidden="true">
                                                    <div class="modal-dialog modal-dialog-scrollable" role="document">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title">Hapus</h5>
                                                                <button type="button" class="close rounded-pill" data-bs-dismiss="modal" aria-label="Close">
                                                                    <i data-feather="x"></i>
                                                                </button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <p>Yakin menghapus data ini permanen?</p>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-light-primary"
                                                                    data-bs-dismiss="modal">
                                                                    <i class="bx bx-x d-block d-sm-none"></i>
                                                                    <span class="d-none d-sm-block">Cancel</span>
                                                                </button>
                                                                <!-- <form id="formHapus" class="form mb-4"> -->
                                                                    <input type="hidden" id="timbangan_id" value="<?= $value['timbangan_id'] ?>" class="form-control" name="timbangan_id[<?=$key?>]">
                                                                    <button type="submit" id="btn_timbangan_hapus" onclick=" hapusTimbangan('<?=$value['timbangan_id']?>')" class="btn btn-danger ml-1" data-bs-dismiss="modal">
                                                                        <i class="bx bx-check d-block d-sm-none"></i>
                                                                        <span class="d-none d-sm-block">Hapus</span>
                                                                    </button>
                                                                <!-- </form> -->
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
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
    
    
   
    
    <?php include_once '../layouts/footer.php';?>

</body>
</html>

<script>
    function hapusTimbangan(id){
        $.ajax({
			type: 'POST',
			url: 'hapus_timbangan.php',
			data: {id: id},
			success:function(isi) {
                Swal.fire({
                    icon: "success",
                    title: "Berhasil Dihapus",
                });
                $( "#table_timbangan" ).load( "index.php #table_timbangan" );
			}
        });
    }
    $(document).ready(function(){
       
        $("#btn_timbangan_hapus").on("submit", function (e) {
            
			e.preventDefault();		
            console.log(this.value)	;
            console.log($('#formHapus').serialize())	;
            // $.ajax({
			// 	type: 'POST',
			// 	url: 'simpan_penimbang.php',
			// 	data: $('#formPenimbang').serialize(),
			// 	success:function(isi) {
            //         Swal.fire({
            //             icon: "success",
            //             title: "Berhasil Disimpan",
            //         });
			// 	}
            // });
		});
       
     
    });

</script>

    





