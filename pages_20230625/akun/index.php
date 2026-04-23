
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
        $sql_where = [];
        if (isset($_POST['login_role']) && $_POST['login_role'] != '--') {
            $login_role = $_POST['login_role'];
            $sql_where[] = " login_role = '$login_role'";
        } 
        if (isset($_POST['nama_pengguna']) && $_POST['nama_pengguna'] != '') {
            $nama_pengguna = strtoupper($_POST['nama_pengguna']);
            $sql_where[] = " UPPER(nama_pengguna) LIKE '%$nama_pengguna%'";
        } 
        if (isset($_POST['login_nama']) && $_POST['login_nama'] != '') {
            $login_nama = strtoupper($_POST['login_nama']);
            $sql_where[] = " UPPER(login_nama) LIKE '%$login_nama%'";
        } 
        if (isset($_POST['limit']) && $_POST['limit'] != '') {
            $limit = $_POST['limit'];
            $sql_limit = " limit $limit";
        } 

        $sql = "SELECT * FROM user_login a
                LEFT JOIN penimbang b ON a.id_penimbang = b.penimbang_id";
        if ($sql_where) $sql .= " WHERE ".implode('and', $sql_where);
        $sql .= " ORDER BY nama_pengguna ASC ";
        if (isset($_POST['limit']) && $_POST['limit'] != '') $sql .= $sql_limit;

        // echo $sql;
        $akun = query($sql);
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
                                <h4 class="card-title">Akun Penimbangan</h4>
                                <!-- <div class="d-flex ">
                                    <i data-feather="download"></i>
                                </div> -->
                            </div>
                            <div class="card-body pb-5">
                                <form class="form mb-4" method="post">
                                    <div class="row">
                                        <div class="col-md-3 col-12">
                                            <div class="form-group">
                                                <label for="login_role">Jenis Pengguna</label>
                                                <select class="form-select" name="login_role" id="login_role">
                                                    <option <?= (isset($_POST['login_role']) == '--') ? 'selected' : ''?> value="--"> Pilih semua </option>
                                                    <option <?= (isset($_POST['login_role']) == '1') ? 'selected' : ''?> value="1"> Admin </option>
                                                    <option <?= (isset($_POST['login_role']) == '2') ? 'selected' : ''?> value="2"> User </option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-12">
                                            <div class="form-group">
                                                <label for="nama_pengguna">Nama Pengguna</label>
                                                <input type="text" id="nama_pengguna" value="<?= (isset($_POST['nama_pengguna']))?$_POST['nama_pengguna']: ''?>" class="form-control" name="nama_pengguna">
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-12">
                                            <div class="form-group">
                                                <label for="login_nama">Nama Login</label>
                                                <input type="text" id="login_nama" value="<?= (isset($_POST['login_nama']))?$_POST['login_nama']: ''?>" class="form-control" name="nama_pengguna">
                                            </div>
                                        </div>
                                        <div class="col-md-1 col-12">
                                            <div class="form-group">
                                                <label for="limit">Limit</label>
                                                <input type="number" min="0" id="limit" value="<?= (isset($_POST['limit'])) ? $_POST['limit']:'' ?>" class="form-control" name="limit">
                                            </div>
                                        </div>
                                    
                                        <div class="col-12 d-flex justify-content-end">
                                            <button type="submit" name="cari" class="btn btn-primary me-1 mb-1">Cari</button>
                                            <a href="add.php" class="btn btn-info me-1 mb-1">Tambah Admin</a>
                                            <!-- <button type="reset" class="btn btn-success me-1 mb-1">Cetak</button> -->
                                        </div>
                                    </div>
                                </form>
                                
                                <div class="table-responsive">
                                    <table id="table_akun" class="table" id="">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Nama Pengguna</th>
                                                <th>Nama Login</th>
                                                <th>Jenis Pengguna</th>
                                                <th>Riwayat</th>
                                                <th>Edit</th>
                                                <th>Hapus</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                                if (count($akun) == 0) :
                                            ?>
                                                <tr>
                                                    <td colspan="6" class="text-center">Data tidak ditemukan.</td>
                                                </tr>
                                            <?php 
                                                endif;
                                                $no = 1;
                                                foreach ($akun as $key => $value) : 
                                                ?>
                                                <tr>
                                                    <td><?= $no++ ?></td>
                                                    <td><?= $value['nama_pengguna'] ?></td>
                                                    <td><?= $value['login_nama'] ?></td>
                                                    <td><?= ($value['login_role'] == '1') ? 'Admin' : 'User'?></td>
                                                
                                                    <td>
                                                        <?php if ($value['login_role'] == '1') :?>
                                                            &nbsp;
                                                        <?php else :?>
                                                            <!-- <button type="submit" name="cari" data-bs-toggle="modal" data-bs-target="#border-less<?=$key?>" class="btn"><i class="fa-solid fa-magnifying-glass text-info"></i></button> -->
                                                            <a href="detail.php?id=<?=$value['penimbang_id']?>" class="btn"><i class="fa-solid fa-magnifying-glass text-info"></i></a>
                                                        <?php endif;?>
                                                    </td>
                                                    <td>
                                                        <a href="edit.php?id=<?=$value['penimbang_id']?>" class="btn"><i class="fa-solid fa-pen-to-square text-warning"></i></a>
                                                        <!-- <button type="submit" name="cari" data-bs-toggle="modal" data-bs-target="#border-less<?=$key?>" class="btn"><i class="fa-solid fa-pen-to-square text-warning"></i></button> -->
                                                    </td>
                                                    <td>
                                                        <button type="submit" name="del" data-bs-toggle="modal" data-bs-target="#border-del<?=$key?>" class="btn"><i class="fa-solid fa-trash text-danger"></i></button>
                                                    </td>
                                                </tr>

                                                  <!--BorderLess Modal Modal -->
                                                <!-- <div class="modal fade text-left modal-borderless" id="border-less<?=$key?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel1"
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
                                                </div> -->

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
                                                                    <button type="submit" id="btn_login_hapus" onclick=" hapusTimbangan('<?=$value['login_id']?>')" class="btn btn-danger ml-1" data-bs-dismiss="modal">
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
			url: 'hapus_akun.php',
			data: {id: id},
			success:function(isi) {
                Swal.fire({
                    icon: "success",
                    title: "Berhasil Dihapus",
                });
                $( "#table_akun" ).load( "index.php #table_akun" );
			}
        });
    }
    $(document).ready(function(){
       
        $("#btn_login_hapus").on("submit", function (e) {
            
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

    





