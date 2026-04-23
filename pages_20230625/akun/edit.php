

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

        $penimbang = query("SELECT * FROM penimbang a
                            LEFT JOIN user_login b ON a.penimbang_id = b.id_penimbang
                            WHERE penimbang_id = '$penimbang_id' ");
        $sql = "SELECT * FROM user_login 
                WHERE id_penimbang = '$penimbang_id'";
        $penimbang_login = query($sql);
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
                <div class="row mb-4">
                    <div class="<?= ($penimbang_login[0]['login_role'] == '2')? 'col-md-8' : 'col-md-12'?> col-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h4 class="card-title">Data <?= ($penimbang_login[0]['login_role'] == '2')? 'Penimbang' : 'Admin'?>  <?=$penimbang_login[0]['nama_pengguna']?></h4>
                                <!-- <div class="d-flex ">
                                    <i data-feather="download"></i>
                                </div> -->
                            </div>
                            <div class="card-body pb-5">
                                <form id="formPenimbang" class="form mb-4">
                                    <input type="hidden" id="penimbang_id" value="<?= $penimbang[0]['penimbang_id'] ?>" class="form-control" name="penimbang_id">
                                    <input type="hidden" id="login_id" value="<?= $penimbang[0]['login_id'] ?>" class="form-control" name="login_id">
                                    <div class="row">
                                        <div class="col-md-6 col-12">
                                            <div class="form-group">
                                                <label for="penimbang_nama">Nama Akun</label>
                                                <input type="text" required id="penimbang_nama" value="<?= $penimbang[0]['penimbang_nama'] ?>" class="form-control" name="penimbang_nama">
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-12">
                                            <div class="form-group">
                                                <label for="login_nama">Nama User Login</label>
                                                <input type="text" required id="login_nama" value="<?= $penimbang[0]['login_nama'] ?>" class="form-control" name="login_nama">
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-12">
                                            <div class="form-group">
                                                <label for="penimbang_tgl_lahir">Tanggal Lahir</label>
                                                <input type="date" required id="penimbang_tgl_lahir" value="<?= $penimbang[0]['penimbang_tgl_lahir'] ?>" class="form-control" name="penimbang_tgl_lahir">
                                            </div>
                                        </div>
                                        <?php
                                            $tanggal_lahir = $penimbang[0]['penimbang_tgl_lahir'];
                                            $birthDate = new DateTime($tanggal_lahir);
                                            $today = new DateTime("today");
                                            $umur_tahun = $today->diff($birthDate)->y;
                                            $umur_bulan = $today->diff($birthDate)->m;
                                            $umur_hari = $today->diff($birthDate)->d;
                                        ?>
                                        <div class="col-md-6 col-12">
                                            <div class="form-group">
                                                <label for="umur">Umur</label>
                                                <input type="text" readonly id="umur" value="<?= $umur_tahun.' th '. $umur_bulan.' bl '. $umur_hari.' hr '?>" class="form-control" name="umur">
                                            </div>
                                        </div>
                                        <?php if($penimbang_login[0]['login_role'] == '2') : ?>
                                        <div class="col-md-6 col-12">
                                            <div class="form-group">
                                                <label for="penimbang_tinggi">Tinggi badan <span style="text-transform: none;">(cm)</span></label>
                                                <input type="text" id="penimbang_tinggi" value="<?= $penimbang[0]['penimbang_tinggi'] ?>" class="form-control" name="penimbang_tinggi">
                                                <div class="form-check mt-1">
                                                    <div class="checkbox">
                                                        <input type="checkbox" name="tinggi_is_active" value ="y" id="checkbox-tinggi_is_active" class="form-check-input" <?= ($penimbang[0]['tinggi_is_active'] == 'y') ? 'checked' : ''?>>
                                                        <label for="checkbox-tinggi_is_active"><span style="text-transform: none;">Jadikan default!</span></label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <?php endif; ?>
                                        <div class="col-md-6 col-12">
                                            <div class="form-group">
                                                <label for="penimbang_jns_kelamin">Jenis Kelamin</label>
                                                <select class="form-select" required id="penimbang_jns_kelamin" name="penimbang_jns_kelamin">
                                                    <option value='1' <?= ( $penimbang[0]['penimbang_jns_kelamin'] == '1')? 'selected': '' ?>>Laki - laki</option>
                                                    <option value='2' <?= ( $penimbang[0]['penimbang_jns_kelamin'] == '2')? 'selected': '' ?>>Perempuan</option>
                                                </select>
                                            </div>
                                        </div>
                                    
                                        <div class="col-12 d-flex justify-content-end">
                                            <button type="submit" class="btn btn-primary me-1 mb-1">Simpan</button>
                                            <button type="reset" onclick=" location.href = 'index.php'"  class="btn btn-light-secondary me-1 mb-1">Batal</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <hr>
                            <div class="card-header">
                                <h4 class="card-title">Ubah Password</h4>
                            </div>
                                <div class="card-body">
                                    <form class="form form-vertical" id="formPw">
                                        <input type="hidden" id="login_id" value="<?= $penimbang[0]['login_id'] ?>" class="form-control" name="login_id">
                                        <div class="form-body">
                                            <div class="row">
                                                <div class="col-md-6 col-12">
                                                    <div class="form-group">
                                                        <label for="password_baru">Password Baru</label>
                                                        <input type="password" required id="password_baru"  class="form-control" name="password_baru">
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-12">
                                                    <div class="form-group">
                                                        <label for="ulang_password">Ulang Password Baru</label>
                                                        <input type="password" required id="ulang_password" class="form-control" name="ulang_password">
                                                    </div>
                                                </div>
                                                
                                                <div class="col-12 d-flex justify-content-end">
                                                    <button type="submit" class="btn btn-primary me-1 mb-1">Simpan</button>
                                                    <button type="reset" onclick=" location.href = 'index.php'" class="btn btn-light-secondary me-1 mb-1">Batal</button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                        </div>
                    </div>
                    
                    <?php if($penimbang_login[0]['login_role'] == '2') : ?>
                    <div class="col-md-4 col-12">
                        <div class="card">
                            <div class="card-header" id="html-content-holder">
                                <center>
                                    <h4 class="card-title">QR Code</h4>
                                    <p>Digunakan untuk menyimpan data saat pengukuran berat dan tinggi badan</p>
                                </center>
                                <div class="row">
                                    <div class="col-12">
                                        <center>
                                            <img src="https://chart.googleapis.com/chart?cht=qr&chl=<?=$penimbang[0]['penimbang_id']?>&chs=160x160&chld=L|0" id="qrcode" class=" img-responsive" />
                                        </center>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <form class="form form-vertical">
                                    <div class="form-body">
                                        <div class="row">
                                            <div class="col-12 d-flex justify-content-end">
                                            <input type="button" class="btn btn-primary me-1 mb-1" value="Download" id="btn_convert" >
                                                <!-- <button type="submit" id="btn_convert" class="btn btn-primary me-1 mb-1">Download</button> -->
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </section>
            

        </div>
    
    
   
    
    <?php include_once '../layouts/footer.php';?>

</body>
</html>

<script>
    $(document).ready(function(){
        $("#formPenimbang").on("submit", function (e) {
			e.preventDefault();			
            $.ajax({
				type: 'POST',
				url: 'simpan_penimbang.php',
				data: $('#formPenimbang').serialize(),
				success:function(isi) {
                    if (isi == 'berhasil') {
                        Swal.fire({
                            icon: "success",
                            title: "Berhasil Disimpan",
                        });
                        location.href = 'index.php';
                    } else {
                        Swal.fire({
                            icon: "error",
                            title: "Gagal Disimpan",
                            text: 'Nama user login sudah terdaftar',
                        });
                    }
				}
            });
		});
       
        $("#formPw").on("submit", function (e) {
			e.preventDefault();			
            $.ajax({
				type: 'POST',
				url: 'simpan_password.php',
				data: $('#formPw').serialize(),
				success:function(isi) {
                    if (isi == 'gagal') {
                        Swal.fire({
                            icon: "error",
                            title: "Password baru tidak sama!",
                        });
                    } else {
                        Swal.fire({
                            icon: "success",
                            title: "Berhasil Disimpan",
                        });
                        location.href = 'index.php'
                    }
				}
            });
		});

        document.getElementById("btn_convert").addEventListener("click", function() {
            html2canvas(document.getElementById("html-content-holder"),{
                allowTaint: true,
                useCORS: true
            }).then(function (canvas) {
                var anchorTag = document.createElement("a");
                document.body.appendChild(anchorTag);
                // document.getElementById("previewImg").appendChild(canvas);
                anchorTag.download = "QR Code.jpg";
                anchorTag.href = canvas.toDataURL();
                anchorTag.target = '_blank';
                anchorTag.click();
            });
        });
    });

</script>

    





