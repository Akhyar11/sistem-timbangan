
<!doctype html>
<html lang="en">
    <head>
        <!-- Required meta tags -->
        <!-- <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"> -->

        <!-- Bootstrap CSS -->
        <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous"> -->

        <title>Data BMI</title>
        <?php include_once '../layouts/head.php'?>
    </head>
    <body>
    <?php
        $halaman = "BMI";
        $sql_where = [];
        // if (isset($_POST['login_role']) && $_POST['login_role'] != '--') {
        //     $login_role = $_POST['login_role'];
        //     $sql_where[] = " login_role = '$login_role'";
        // } 
        if (isset($_POST['bmi_nama']) && $_POST['bmi_nama'] != '') {
            $bmi_nama = strtoupper($_POST['bmi_nama']);
            $sql_where[] = " UPPER(bmi_nama) LIKE '%$bmi_nama%'";
        } 
        // if (isset($_POST['login_nama']) && $_POST['login_nama'] != '') {
        //     $login_nama = strtoupper($_POST['login_nama']);
        //     $sql_where[] = " UPPER(login_nama) LIKE '%$login_nama%'";
        // } 
        if (isset($_POST['limit']) && $_POST['limit'] != '') {
            $limit = $_POST['limit'];
            $sql_limit = " limit $limit";
        } 

        $sql = "SELECT * FROM bmi ";
        if ($sql_where) $sql .= " WHERE ".implode('and', $sql_where);
        $sql .= " ORDER BY bmi_batas_bawah ASC ";
        if (isset($_POST['limit']) && $_POST['limit'] != '') $sql .= $sql_limit;

        // echo $sql;
        $bmi = query($sql);
    ?>
    <?php include_once '../layouts/sidebar.php';?>
    <?php?>

        <div class="main-content container-fluid">
            <div class="page-title">
                <div class="row">
                    <div class="col-12 col-md-6 order-md-1 order-last">
                        <h3>Data BMI</h3>
                        <p></p>
                    </div>
                </div>
            </div>

            <section class="section">
                <div class="row mb-4">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h4 class="card-title">Data BMI Penimbangan</h4>
                                <!-- <div class="d-flex ">
                                    <i data-feather="download"></i>
                                </div> -->
                            </div>
                            <div class="card-body pb-5">
                                <form class="form mb-4" method="post">
                                    <div class="row">
                                        <!-- <div class="col-md-3 col-12">
                                            <div class="form-group">
                                                <label for="login_role">Jenis Pengguna</label>
                                                <select class="form-select" name="login_role" id="login_role">
                                                    <option <?= (isset($_POST['login_role']) == '--') ? 'selected' : ''?> value="--"> Pilih semua </option>
                                                    <option <?= (isset($_POST['login_role']) == '1') ? 'selected' : ''?> value="1"> Admin </option>
                                                    <option <?= (isset($_POST['login_role']) == '2') ? 'selected' : ''?> value="2"> User </option>
                                                </select>
                                            </div>
                                        </div> -->
                                        <div class="col-md-4 col-12">
                                            <div class="form-group">
                                                <label for="bmi_nama">Nama</label>
                                                <input type="text" id="bmi_nama" value="<?= (isset($_POST['bmi_nama']))?$_POST['bmi_nama']: ''?>" class="form-control" name="nama_pengguna">
                                            </div>
                                        </div>
                                        <!-- <div class="col-md-4 col-12">
                                            <div class="form-group">
                                                <label for="login_nama">Nama Login</label>
                                                <input type="text" id="login_nama" value="<?= (isset($_POST['login_nama']))?$_POST['login_nama']: ''?>" class="form-control" name="nama_pengguna">
                                            </div>
                                        </div> -->
                                        <div class="col-md-1 col-12">
                                            <div class="form-group">
                                                <label for="limit">Limit</label>
                                                <input type="number" min="0" id="limit" value="<?= (isset($_POST['limit'])) ? $_POST['limit']:'' ?>" class="form-control" name="limit">
                                            </div>
                                        </div>
                                    
                                        <div class="col-12 d-flex justify-content-end">
                                            <button type="submit" name="cari" class="btn btn-primary me-1 mb-1">Cari</button>
                                            <a href="add.php" class="btn btn-info me-1 mb-1">Tambah</a>
                                            <!-- <button type="reset" class="btn btn-success me-1 mb-1">Cetak</button> -->
                                        </div>
                                    </div>
                                </form>
                                
                                <div class="table-responsive">
                                    <table id="table_bmi" class="table" id="">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Nama</th>
                                                <th>Batas Bawah</th>
                                                <th>Batas Atas</th>
                                                <th>Warna Status</th>
                                                <th>Detail</th>
                                                <th>Edit</th>
                                                <th>Hapus</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                                if (count($bmi) == 0) :
                                            ?>
                                                <tr>
                                                    <td colspan="6" class="text-center">Data tidak ditemukan.</td>
                                                </tr>
                                            <?php 
                                                endif;
                                                $no = 1;
                                                foreach ($bmi as $key => $value) : 
                                                ?>
                                                <tr>
                                                    <td><?= $no++ ?></td>
                                                    <td><?= $value['bmi_nama'] ?></td>
                                                    <td><?= $value['bmi_batas_bawah'] ?></td>
                                                    <td><?= $value['bmi_batas_atas'] ?></td>
                                                    <td><span class="badge <?= $value['badge'] ?>">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span></td>
                                                
                                                    <td>
                                                        <button type="submit" name="cari" data-bs-toggle="modal" data-bs-target="#border-less<?=$key?>" class="btn"><i class="fa-solid fa-magnifying-glass text-info"></i></button>
                                                    </td>
                                                    <td>
                                                        <a href="edit.php?id=<?=$value['bmi_id']?>" class="btn"><i class="fa-solid fa-pen-to-square text-warning"></i></a>
                                                        <!-- <button type="submit" name="cari" data-bs-toggle="modal" data-bs-target="#border-less<?=$key?>" class="btn"><i class="fa-solid fa-pen-to-square text-warning"></i></button> -->
                                                    </td>
                                                    <td>
                                                        <?php if($value['kode'] != ('s' || 'n' ||'e')) : ?>
                                                            <button type="submit" name="del" data-bs-toggle="modal" data-bs-target="#border-del<?=$key?>" class="btn"><i class="fa-solid fa-trash text-danger"></i></button>
                                                        <?php else : ?>
                                                            &nbsp; 
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>

                                                  <!--BorderLess Modal Modal -->
                                                <div class="modal fade text-left modal-borderless" id="border-less<?=$key?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel1"
                                                    aria-hidden="true">
                                                    <div class="modal-dialog modal-dialog-scrollable" role="document">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title">BMI <span style="color: #5a8dee;"><?= $value['bmi_nama']?></span></h5>
                                                                <button type="button" class="close rounded-pill" data-bs-dismiss="modal" aria-label="Close">
                                                                    <i data-feather="x"></i>
                                                                </button>
                                                            </div>
                                                            <div class="modal-body">
                                                               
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
                                                                <?php

                                                                 $pecah_kondisi = explode("\r", $value['timbangan_kondisi']);
                                                                 $pecah_risiko = explode("\r", $value['risiko']);
                                                                 $pecah_saran = explode("\r", $value['saran']);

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
                                                                
                                                                ?>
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
                                                                    <button type="submit" id="btn_bmi_hapus" onclick=" hapusBMI('<?=$value['bmi_id']?>')" class="btn btn-danger ml-1" data-bs-dismiss="modal">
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
    function hapusBMI(id){
        $.ajax({
			type: 'POST',
			url: 'hapus_bmi.php',
			data: {id: id},
			success:function(isi) {
                Swal.fire({
                    icon: "success",
                    title: "Berhasil Dihapus",
                });
                $( "#table_bmi" ).load( "index.php #table_bmi" );
			}
        });
    }


</script>

    





