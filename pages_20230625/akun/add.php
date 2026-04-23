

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
        // $penimbang_id = $_GET['id'];

        // $penimbang = query("SELECT * FROM penimbang a
        //                     LEFT JOIN user_login b ON a.penimbang_id = b.id_penimbang
        //                     WHERE penimbang_id = '$penimbang_id' ");
        // $sql = "SELECT * FROM user_login 
        //         WHERE id_penimbang = '$penimbang_id'";
        // $penimbang_login = query($sql);
        // $no = 1;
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
                    <div class="col-md-12 col-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h4 class="card-title">Data Admin</h4>
                                <!-- <div class="d-flex ">
                                    <i data-feather="download"></i>
                                </div> -->
                            </div>
                            <div class="card-body pb-5">
                                <form id="formPenimbang" class="form mb-4">
                                   
                                    <div class="row">
                                        <div class="col-md-6 col-12">
                                            <div class="form-group">
                                                <label for="penimbang_nama">Nama Akun</label>
                                                <input type="text" required id="penimbang_nama" class="form-control" name="penimbang_nama">
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-12">
                                            <div class="form-group">
                                                <label for="login_nama">Nama User Login</label>
                                                <input type="text" required id="login_nama" class="form-control" name="login_nama">
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-12">
                                            <div class="form-group">
                                                <label for="penimbang_tgl_lahir">Tanggal Lahir</label>
                                                <input type="date" required id="penimbang_tgl_lahir" class="form-control" name="penimbang_tgl_lahir">
                                            </div>
                                        </div>
                                                                               <div class="col-md-6 col-12">
                                            <div class="form-group">
                                                <label for="penimbang_jns_kelamin">Jenis Kelamin</label>
                                                <select class="form-select" required id="penimbang_jns_kelamin" name="penimbang_jns_kelamin">
                                                    <option value='1' >Laki - laki</option>
                                                    <option value='2' >Perempuan</option>
                                                </select>
                                            </div>
                                        </div>
                                    
                                    </div>
                            </div>
                            <hr>
                            <div class="card-header">
                                <h4 class="card-title">Ubah Password</h4>
                            </div>
                                <div class="card-body">
                                        <div class="form-body">
                                            <div class="row">
                                                <div class="col-md-6 col-12">
                                                    <div class="form-group">
                                                        <label for="login_password">Password Baru</label>
                                                        <input type="password" required id="login_password"  class="form-control" name="login_password">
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
				url: 'add_penimbang.php',
				data: $('#formPenimbang').serialize(),
				success:function(isi) {
                    alert(isi);
                    if (isi == 'berhasil') {
                        Swal.fire({
                            icon: "success",
                            title: "Berhasil Disimpan",
                        });
                        location.href = 'index.php'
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
    
    });

</script>

    





