<!doctype html>
<html lang="en">

<head>
    <title>Data BMI</title>
    <?php include_once '../layouts/head.php' ?>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
</head>

<body>
    <?php
    $halaman = "BMI";
    $sql_where = [];

    // Filter berdasarkan multiple user IDs
    if (isset($_POST['user_ids']) && !empty($_POST['user_ids'])) {
        $user_ids = $_POST['user_ids'];
        if (is_array($user_ids)) {
            $user_ids_str = implode(',', array_map('intval', $user_ids));
            $sql_where[] = " t.id_penimbang IN ($user_ids_str)";
        }
    }

    // Filter berdasarkan nama penimbang
    if (isset($_POST['penimbang_nama']) && $_POST['penimbang_nama'] != '') {
        $penimbang_nama = strtoupper($_POST['penimbang_nama']);
        $sql_where[] = " UPPER(p.penimbang_nama) LIKE '%$penimbang_nama%'";
    }

    // Filter berdasarkan tanggal
    $tgl_awal = (isset($_POST['tgl_awal'])) ? $_POST['tgl_awal'] : date('Y-m-01');
    $tgl_akhir = (isset($_POST['tgl_akhir'])) ? $_POST['tgl_akhir'] : date('Y-m-t');
    $sql_where[] = " DATE(t.timbangan_when_create) >= '$tgl_awal'";
    $sql_where[] = " DATE(t.timbangan_when_create) <= '$tgl_akhir'";

    // Limit
    if (isset($_POST['limit']) && $_POST['limit'] != '') {
        $limit = $_POST['limit'];
        $sql_limit = " LIMIT $limit";
    }

    // Handle Excel export
    if (isset($_POST['cetak_excel'])) {
        // Include PHPSpreadsheet or similar library
        header('Location: cetak_excel.php?' . http_build_query([
            'user_ids' => isset($_POST['user_ids']) ? implode(',', $_POST['user_ids']) : '',
            'tgl_awal' => $tgl_awal,
            'tgl_akhir' => $tgl_akhir,
            'penimbang_nama' => isset($_POST['penimbang_nama']) ? $_POST['penimbang_nama'] : ''
        ]));
        exit;
    }

    // Query untuk mengambil data timbangan dengan informasi penimbang
    $sql = "SELECT t.*, p.penimbang_nama, p.penimbang_jns_kelamin, p.penimbang_tgl_lahir,
                        DATE(t.timbangan_when_create) as date, TIME(t.timbangan_when_create) as time,
                        TIMESTAMPDIFF(YEAR, p.penimbang_tgl_lahir, t.timbangan_when_create) as umur_tahun,
                        TIMESTAMPDIFF(MONTH, p.penimbang_tgl_lahir, t.timbangan_when_create) % 12 as umur_bulan
                FROM timbangan t 
                JOIN penimbang p ON t.id_penimbang = p.penimbang_id";

    if ($sql_where) $sql .= " WHERE " . implode(' AND ', $sql_where);
    $sql .= " ORDER BY t.timbangan_when_create DESC";
    if (isset($sql_limit)) $sql .= $sql_limit;

    $timbangan = query($sql);

    // Ambil semua penimbang untuk dropdown
    $penimbang_list = query("SELECT penimbang_id, penimbang_nama FROM penimbang ORDER BY penimbang_nama");

    // Load WHO thresholds for BMI calculation
    $whoThresholds = json_decode(file_get_contents('../dashboard/whoThresholds.json'), true);

    // Function to calculate BMI status
    function getBMIStatus($bmi)
    {
        // Cek jika BMI tidak valid, misal null atau 0
        if ($bmi === null || $bmi <= 0) {
            return ['status' => 'Unknown', 'badge' => 'bg-secondary'];
        }
    
        // Ambil nilai ambang batas dari proposal
        $severe_thinness = 17.0;
        $mild_thinness = 18.5;
        $normal_overweight = 25.0;
        $mild_overweight = 27.0;
    
        if ($bmi < $severe_thinness) {
            return ['status' => 'Kekurangan BB Tingkat Berat', 'badge' => 'bg-danger'];
        } elseif ($bmi >= $severe_thinness && $bmi < $mild_thinness) {
            return ['status' => 'Kekurangan BB Tingkat Ringan', 'badge' => 'bg-warning'];
        } elseif ($bmi >= $mild_thinness && $bmi <= $normal_overweight) {
            return ['status' => 'Normal', 'badge' => 'bg-success'];
        } elseif ($bmi > $normal_overweight && $bmi <= $mild_overweight) {
            return ['status' => 'Kelebihan BB Tingkat Ringan', 'badge' => 'bg-warning'];
        } else { // Jika BMI > 27.0
            return ['status' => 'Obesitas', 'badge' => 'bg-danger'];
        }
    }
    ?>

    <?php include_once '../layouts/sidebar.php'; ?>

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
                        </div>
                        <div class="card-body pb-5">
                            <form class="form mb-4" method="post">
                                <div class="row">
                                    <div class="col-md-3 col-12">
                                        <div class="form-group">
                                            <label for="user_ids">Pilih Penimbang</label>
                                            <select class="form-select" name="user_ids[]" id="user_ids" multiple>
                                                <?php foreach ($penimbang_list as $penimbang): ?>
                                                    <option value="<?= $penimbang['penimbang_id'] ?>"
                                                        <?= (isset($_POST['user_ids']) && in_array($penimbang['penimbang_id'], $_POST['user_ids'])) ? 'selected' : '' ?>>
                                                        <?= $penimbang['penimbang_nama'] ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-12">
                                        <div class="form-group">
                                            <label for="penimbang_nama">Nama Penimbang</label>
                                            <input type="text" id="penimbang_nama" value="<?= (isset($_POST['penimbang_nama'])) ? $_POST['penimbang_nama'] : '' ?>" class="form-control" name="penimbang_nama">
                                        </div>
                                    </div>
                                    <div class="col-md-2 col-12">
                                        <div class="form-group">
                                            <label for="tgl_awal">Tanggal Awal</label>
                                            <input type="date" id="tgl_awal" class="form-control" name="tgl_awal" value="<?= $tgl_awal ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-2 col-12">
                                        <div class="form-group">
                                            <label for="tgl_akhir">Tanggal Akhir</label>
                                            <input type="date" id="tgl_akhir" class="form-control" name="tgl_akhir" value="<?= $tgl_akhir ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-2 col-12">
                                        <div class="form-group">
                                            <label for="limit">Limit</label>
                                            <input type="number" min="0" id="limit" value="<?= (isset($_POST['limit'])) ? $_POST['limit'] : '' ?>" class="form-control" name="limit">
                                        </div>
                                    </div>

                                    <div class="col-12 d-flex justify-content-end">
                                        <button type="submit" name="cari" class="btn btn-primary me-1 mb-1">Cari</button>
                                        <button type="submit" name="cetak_excel" class="btn btn-success me-1 mb-1">Export Excel</button>
                                    </div>
                                </div>
                            </form>

                            <div class="table-responsive">
                                <table id="table_bmi" class="table">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama Penimbang</th>
                                            <th>Tanggal</th>
                                            <th>Waktu</th>
                                            <th>Umur</th>
                                            <th>Berat (Kg)</th>
                                            <th>Tinggi (Cm)</th>
                                            <th>BMI</th>
                                            <th>Status</th>
                                            <th>Detail</th>
                                            <th>Hapus</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if (count($timbangan) == 0) :
                                        ?>
                                            <tr>
                                                <td colspan="11" class="text-center">Data tidak ditemukan.</td>
                                            </tr>
                                        <?php
                                        endif;
                                        $no = 1;
                                        foreach ($timbangan as $key => $value) :
                                            $bmi = $value['timbangan_imt'];
                                            $age_months = ($value['umur_tahun'] * 12) + $value['umur_bulan'];
                                            $bmi_status = getBMIStatus($bmi);
                                        ?>
                                            <tr>
                                                <td><?= $no++ ?></td>
                                                <td><?= $value['penimbang_nama'] ?></td>
                                                <td><?= $value['date'] ?></td>
                                                <td><?= $value['time'] ?></td>
                                                <td><?= $value['umur_tahun'] ?> tahun <?= $value['umur_bulan'] ?> bulan</td>
                                                <td><?= number_format($value['timbangan_berat'], 2) ?></td>
                                                <td><?= number_format($value['timbangan_tinggi'], 2) ?></td>
                                                <td><?= number_format($bmi, 2) ?></td>
                                                <td><span class="badge <?= $bmi_status['badge'] ?>"><?= $bmi_status['status'] ?></span></td>
                                                <td>
                                                    <button type="button" data-bs-toggle="modal" data-bs-target="#detail-modal-<?= $key ?>" class="btn">
                                                        <i class="fa-solid fa-magnifying-glass text-info"></i>
                                                    </button>
                                                </td>
                                                <td>
                                                    <button type="button" data-bs-toggle="modal" data-bs-target="#delete-modal-<?= $key ?>" class="btn">
                                                        <i class="fa-solid fa-trash text-danger"></i>
                                                    </button>
                                                </td>
                                            </tr>

                                            <div class="modal fade" id="detail-modal-<?= $key ?>" tabindex="-1">
                                                <div class="modal-dialog modal-lg">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title">Detail BMI - <?= $value['penimbang_nama'] ?></h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <p><strong>Nama:</strong> <?= $value['penimbang_nama'] ?></p>
                                                                    <p><strong>Tanggal:</strong> <?= $value['date'] ?> <?= $value['time'] ?></p>
                                                                    <p><strong>Umur:</strong> <?= $value['umur_tahun'] ?> tahun <?= $value['umur_bulan'] ?> bulan</p>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <p><strong>Berat Badan:</strong> <?= number_format($value['timbangan_berat'], 2) ?> Kg</p>
                                                                    <p><strong>Tinggi Badan:</strong> <?= number_format($value['timbangan_tinggi'], 2) ?> Cm</p>
                                                                    <p><strong>BMI:</strong> <?= number_format($bmi, 2) ?></p>
                                                                    <p><strong>Status:</strong> <span class="badge <?= $bmi_status['badge'] ?>"><?= $bmi_status['status'] ?></span></p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="modal fade" id="delete-modal-<?= $key ?>" tabindex="-1">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title">Hapus Data</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <p>Yakin menghapus data penimbangan ini?</p>
                                                            <p><strong>Nama:</strong> <?= $value['penimbang_nama'] ?></p>
                                                            <p><strong>Tanggal:</strong> <?= $value['date'] ?></p>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                            <button type="button" onclick="hapusTimbangan('<?= $value['timbangan_id'] ?>')" class="btn btn-danger" data-bs-dismiss="modal">Hapus</button>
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

    <?php include_once '../layouts/footer.php'; ?>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        function hapusTimbangan(id) {
            $.ajax({
                type: 'POST',
                url: 'hapus_timbangan.php',
                data: {
                    id: id
                },
                success: function(isi) {
                    Swal.fire({
                        icon: "success",
                        title: "Berhasil Dihapus",
                    });
                    // Reload halaman untuk melihat data terbaru
                    location.reload();
                }
            });
        }

        // Inisialisasi multiple select
        $(document).ready(function() {
            // Mengambil semua opsi yang ada saat halaman dimuat
            var allOptions = $('#user_ids option').clone();

            $('#user_ids').select2({
                placeholder: 'Pilih penimbang...',
                allowClear: true
            });

            // Mendengarkan event perubahan pada Select2
            $('#user_ids').on('change', function() {
                var selectedValues = $(this).val();

                // Menghapus semua opsi saat ini
                $(this).find('option').remove();

                // Menambahkan kembali opsi yang belum dipilih ke dropdown
                allOptions.each(function() {
                    if ($.inArray($(this).val(), selectedValues) === -1) {
                        $('#user_ids').append($(this));
                    }
                });

                // Menambahkan kembali opsi yang sudah dipilih ke bagian atas dropdown (opsional, untuk menjaga urutan)
                allOptions.each(function() {
                    if ($.inArray($(this).val(), selectedValues) > -1) {
                        $('#user_ids').append($(this));
                    }
                });

                // Mengatur ulang tampilan Select2
                $('#user_ids').select2('destroy').select2({
                    placeholder: 'Pilih penimbang...',
                    allowClear: true
                });
            });
        });
    </script>
</body>

</html>