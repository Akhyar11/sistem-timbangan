
<?php
if (isset($_SESSION['login_id'])) {
    header("location:pages/dashboard/index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign up - Sistem Pengukur Berat Ideal</title>
    <link rel="stylesheet" href="pages/assets/css/bootstrap.css">

    <link rel="shortcut icon" href="pages/assets/images/favicon.png" type="image/x-icon">
    <link rel="stylesheet" href="pages/assets/css/app.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

    <link rel="stylesheet" href="pages/assets/vendors/sweetalert2/sweetalert2.min.css">
    <script src="pages/assets/vendors/sweetalert2/sweetalert2.min.js"></script>

</head>

<body>
    <div id="auth">

        <div class="container">
            <div class="row">
                <div class="col-md-7 col-sm-12 mx-auto">
                    <div class="card pt-4">
                        <div class="card-body">
                            <div class="text-center mb-5">
                                <img src="pages/assets/images/favicon.png" height="48" class='mb-4'>
                                <h3>Sign Up</h3>
                                <p>Please fill the form to register.</p>
                            </div>
                            <form id="formReg">
                                <div class="row">
                                    <div class="col-md-6 col-12">
                                        <div class="form-group">
                                            <label for="penimbang_nama">Nama Akun *</label>
                                            <input type="text" required id="penimbang_nama" class="form-control" name="penimbang_nama">
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-12">
                                        <div class="form-group">
                                            <label for="penimbang_jns_kelamin">Jenis Kelamin *</label>
                                            <select name="penimbang_jns_kelamin" required id="penimbang_jns_kelamin" class="form-select">
                                                <option value="1">Laki - Laki</option>
                                                <option value="2">Perempuan</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-12">
                                        <div class="form-group">
                                            <label for="role">Role *</label>
                                            <select name="role" required id="role" class="form-select">
                                                <option value="2">User</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-12">
                                        <div class="form-group">
                                            <label for="penimbang_tgl_lahir">Tanggal Lahir *</label>
                                            <input type="date" required id="penimbang_tgl_lahir" class="form-control" name="penimbang_tgl_lahir">
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-12">
                                        <div class="form-group">
                                            <label for="penimbang_tinggi">Tinggi badan <span style="text-transform: none;">(cm)</span></label>
                                            <input type="text" id="penimbang_tinggi" class="form-control" name="penimbang_tinggi">
                                            <div class="form-check mt-1">
                                                <div class="checkbox">
                                                    <input type="checkbox" name="tinggi_is_active" value="y" id="checkbox-tinggi_is_active" class="form-check-input">
                                                    <label for="checkbox-tinggi_is_active"><span style="text-transform: none;">Jadikan default!</span></label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <hr>
                                    <!-- <div class="col-md-6 col-12">
                                        &nbsp;
                                    </div> -->
                                    <div class="col-md-6 col-12">
                                        <div class="form-group">
                                            <label for="login_nama">Nama User Login *</label>
                                            <input type="text" required id="login_nama" class="form-control" name="login_nama">
                                            <p id="login_nama_alert" style="color:#dc3545">Nama telah terdaftar! silahkan mendaftar dengan nama yang lain.</p>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-12">
                                        <div class="form-group">
                                            <label for="login_password">Password *</label>
                                            <input type="password" required id="login_password" class="form-control" name="login_password">
                                        </div>
                                    </div>
                                </diV>

                                <a href="index.php">Have an account? Login</a>
                                <div class="clearfix">
                                    <button type="submit" id="submit" class="btn btn-primary float-end">Submit</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <script src="pages/assets/js/feather-icons/feather.min.js"></script>
    <script src="pages/assets/js/app.js"></script>

    <script src="pages/assets/js/main.js"></script>
</body>

</html>

<script>
    $(document).ready(function() {
        $("#login_nama_alert").css("display", "none");
        $("#login_nama").change(function() {
            var login_nama = $("#login_nama").val();
            $.ajax({
                type: 'POST',
                url: 'get_data.php',
                data: {
                    act: 'login_nama',
                    login_nama: login_nama,
                },
                success: function(response) {
                    if (response == 'none') {
                        $("#login_nama_alert").css("display", "none");
                        $("#submit").prop('disabled', false);
                    } else {
                        $("#login_nama_alert").css("display", "block");
                        $("#submit").prop('disabled', true);
                    }
                }
            });
        });
        $("#formReg").on("submit", function(e) {
            e.preventDefault();
            $.ajax({
                type: 'POST',
                url: 'simpan_registrasi.php',
                data: $('#formReg').serialize(),
                success: function(isi) {
                    if (isi == 'berhasil') {
                        Swal.fire({
                            icon: "success",
                            title: "Berhasil Registrasi",
                        });
                        window.location = 'index.php';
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