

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
        $bmi_id = $_GET['id'];

        $penimbang = query("SELECT * FROM bmi a
                            WHERE bmi_id = '$bmi_id' ");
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
                        <h3>Data BMI</h3>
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
                                <h4 class="card-title">Data BMI</h4>
                                <!-- <div class="d-flex ">
                                    <i data-feather="download"></i>
                                </div> -->
                            </div>
                            <div class="card-body pb-5">
                                <form id="formBMI" class="form mb-4">
                                   
                                    <div class="row">
                                        <div class="col-md-6 col-12">
                                            <div class="form-group">
                                                <label for="bmi_nama">Nama</label>
                                                <input type="hidden" value="<?=$penimbang[0]['bmi_id']?>" name="bmi_id" class="form-control" >
                                                <input type="text" value="<?=$penimbang[0]['bmi_nama']?>" required id="bmi_nama" class="form-control" name="bmi_nama">
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-12">
                                            <div class="form-group">
                                                <label for="badge">Warna Status</label>
                                                <select class="form-select" required id="badge" name="badge">
                                                    <option value='' > Pilih Data</option>
                                                    <option <?=($penimbang[0]['badge'] = 'bg-primary' )? 'selected' : ''?> class="p-1 badge bg-primary" value='bg-primary' >primary</option>
                                                    <option <?=($penimbang[0]['badge'] = 'bg-secondary' )? 'selected' : ''?> class="p-1 badge bg-secondary" value='bg-secondary' >secondary</option>
                                                    <option <?=($penimbang[0]['badge'] = 'bg-success' )? 'selected' : ''?> class="p-1 badge bg-success" value='bg-success' >success</option>
                                                    <option <?=($penimbang[0]['badge'] = 'bg-danger' )? 'selected' : ''?> class="p-1 badge bg-danger" value='bg-danger' >danger</option>
                                                    <option <?=($penimbang[0]['badge'] = 'bg-warning' )? 'selected' : ''?> class="p-1 badge bg-warning" value='bg-warning' >warning</option>
                                                    <option <?=($penimbang[0]['badge'] = 'bg-info' )? 'selected' : ''?> class="p-1 badge bg-info" value='bg-info' >info</option>
                                                    <option <?=($penimbang[0]['badge'] = 'bg-light' )? 'selected' : ''?> class="p-1 badge bg-light" value='bg-light' >light</option>
                                                    <option <?=($penimbang[0]['badge'] = 'bg-dark' )? 'selected' : ''?> class="p-1 badge bg-dark" value='bg-dark' >dark</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-12">
                                            <div class="form-group">
                                                <label for="bmi_batas_bawah">Batas Bawah</label>
                                                <input type="text" value="<?=$penimbang[0]['bmi_batas_bawah']?>" required id="bmi_batas_bawah" class="form-control" name="bmi_batas_bawah">
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-12">
                                            <div class="form-group">
                                                <label for="bmi_batas_atas">Batas Atas</label>
                                                <input type="text" value="<?=$penimbang[0]['bmi_batas_atas']?>" required id="bmi_batas_atas" class="form-control" name="bmi_batas_atas">
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-12">
                                            <div class="form-group">
                                                <label for="timbangan_kondisi">Kondisi</label>
                                                <textarea class="form-control" required name="timbangan_kondisi" id="timbangan_kondisi" rows="3" style="height: 124px;"><?=$penimbang[0]['timbangan_kondisi']?></textarea>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-12">
                                            <div class="form-group">
                                                <label for="risiko">Risiko</label>
                                                <textarea class="form-control" required name="risiko" id="risiko" rows="3" style="height: 124px;"><?=$penimbang[0]['risiko']?></textarea>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-12">
                                            <div class="form-group">
                                                <label for="saran">Saran</label>
                                                <textarea class="form-control" required name="saran" id="saran" rows="3" style="height: 124px;"><?=$penimbang[0]['saran']?></textarea>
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
        $("#formBMI").on("submit", function (e) {
			e.preventDefault();			
            $.ajax({
				type: 'POST',
				url: 'simpan_bmi.php',
				data: $('#formBMI').serialize(),
				success:function(isi) {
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
                        });
                    }
				}
            });
		});
    
    });

</script>

    





