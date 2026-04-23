<?php
// Include file koneksi database dan fungsi yang diperlukan
include_once '../../koneksi.php';
// Pastikan session dimulai
session_start();

// Ambil parameter dari URL
$user_ids_str = $_GET['user_ids'] ?? '';
$tgl_awal = isset($_GET['tgl_awal']) ? $_GET['tgl_awal'] : date('Y-m-01');
$tgl_akhir = isset($_GET['tgl_akhir']) ? $_GET['tgl_akhir'] : date('Y-m-t');
$penimbang_nama = $_GET['penimbang_nama'] ?? '';

// Build query conditions
$sql_where = [];

if (!empty($user_ids_str)) {
    $user_ids = explode(',', $user_ids_str);
    $user_ids = array_filter(array_map('intval', $user_ids));
    if (!empty($user_ids)) {
        $user_ids_str = implode(',', $user_ids);
        $sql_where[] = " t.id_penimbang IN ($user_ids_str)";
    }
}

if (!empty($penimbang_nama)) {
    $penimbang_nama_clean = strtoupper($penimbang_nama);
    $sql_where[] = " UPPER(p.penimbang_nama) LIKE '%$penimbang_nama_clean%'";
}

$sql_where[] = " DATE(t.timbangan_when_create) >= '$tgl_awal'";
$sql_where[] = " DATE(t.timbangan_when_create) <= '$tgl_akhir'";

// Query untuk mengambil data timbangan
$sql = "SELECT t.*, p.penimbang_nama, p.penimbang_jns_kelamin, p.penimbang_tgl_lahir,
               DATE(t.timbangan_when_create) as tanggal, TIME(t.timbangan_when_create) as waktu,
               TIMESTAMPDIFF(YEAR, p.penimbang_tgl_lahir, t.timbangan_when_create) as umur_tahun,
               TIMESTAMPDIFF(MONTH, p.penimbang_tgl_lahir, t.timbangan_when_create) % 12 as umur_bulan
        FROM timbangan t 
        JOIN penimbang p ON t.id_penimbang = p.penimbang_id";

if ($sql_where) $sql .= " WHERE " . implode(' AND ', $sql_where);
$sql .= " ORDER BY t.timbangan_when_create DESC";

$result = query($sql);

// Load WHO thresholds for BMI calculation
$whoThresholds = json_decode(file_get_contents('../dashboard/whoThresholds.json'), true);

// Function to calculate BMI status
function getBMIStatus($bmi, $age_months, $gender, $whoThresholds)
{
    $kelamin = $gender === '1' ? 'boys' : 'girls';

    if (!isset($whoThresholds[$kelamin])) return 'Unknown';

    $closest_age = null;
    $min_diff = PHP_INT_MAX;

    foreach ($whoThresholds[$kelamin] as $age => $thresholds) {
        $diff = abs($age - $age_months);
        if ($diff < $min_diff) {
            $min_diff = $diff;
            $closest_age = $age;
        }
    }

    if ($closest_age === null) return 'Unknown';

    $thresholds = $whoThresholds[$kelamin][$closest_age];

    if ($bmi < $thresholds['severe_thinness']) {
        return 'Severely Thin';
    } elseif ($bmi < $thresholds['thinness']) {
        return 'Thin';
    } elseif ($bmi < $thresholds['overweight']) {
        return 'Normal';
    } elseif ($bmi < $thresholds['obesity']) {
        return 'Overweight';
    } else {
        return 'Obese';
    }
}

// Set header untuk download Excel
$filename = "Data_BMI_" . date('Y-m-d_H-i-s') . ".xls";
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=\"$filename\"");
header("Pragma: no-cache");
header("Expires: 0");

// Mulai output Excel
echo '<?xml version="1.0" encoding="UTF-8"?>';
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .info {
            margin-bottom: 15px;
        }
    </style>
</head>

<body>
    <div class="header">
        <h2>LAPORAN DATA BMI</h2>
        <h3>Multi Penimbang</h3>
    </div>

    <div class="info">
        <p><strong>Periode:</strong> <?= date('d/m/Y', strtotime($tgl_awal)) ?> - <?= date('d/m/Y', strtotime($tgl_akhir)) ?></p>
        <?php if (!empty($penimbang_nama)): ?>
            <p><strong>Filter Nama:</strong> <?= htmlspecialchars($penimbang_nama) ?></p>
        <?php endif; ?>
        <p><strong>Tanggal Cetak:</strong> <?= date('d/m/Y H:i:s') ?></p>
        <p><strong>Total Data:</strong> <?= count($result) ?> record</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Penimbang</th>
                <th>Jenis Kelamin</th>
                <th>Tanggal</th>
                <th>Waktu</th>
                <th>Umur (Tahun)</th>
                <th>Umur (Bulan)</th>
                <th>Berat Badan (Kg)</th>
                <th>Tinggi Badan (Cm)</th>
                <th>BMI</th>
                <th>Status BMI</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (count($result) == 0):
            ?>
                <tr>
                    <td colspan="11" style="text-align: center;">Tidak ada data dalam periode yang dipilih</td>
                </tr>
                <?php
            else:
                $no = 1;
                foreach ($result as $row):
                    $bmi = $row['timbangan_imt'];
                    $age_months = ($row['umur_tahun'] * 12) + $row['umur_bulan'];
                    $bmi_status = getBMIStatus($bmi, $age_months, $row['penimbang_jns_kelamin'], $whoThresholds);
                    $jenis_kelamin = $row['penimbang_jns_kelamin'] === '1' ? 'Laki-laki' : 'Perempuan';
                ?>
                    <tr>
                        <td><?= $no ?></td>
                        <td><?= htmlspecialchars($row['penimbang_nama']) ?></td>
                        <td><?= $jenis_kelamin ?></td>
                        <td><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
                        <td><?= $row['waktu'] ?></td>
                        <td><?= $row['umur_tahun'] ?></td>
                        <td><?= $row['umur_bulan'] ?></td>
                        <td><?= number_format($row['timbangan_berat'], 2) ?></td>
                        <td><?= number_format($row['timbangan_tinggi'], 2) ?></td>
                        <td><?= number_format($bmi, 2) ?></td>
                        <td><?= htmlspecialchars($bmi_status) ?></td>
                    </tr>
            <?php
                    $no++;
                endforeach;
            endif;
            ?>
        </tbody>
    </table>

    <?php if (count($result) > 0): ?>
        <div style="margin-top: 20px;">
            <h4>Ringkasan Statistik:</h4>
            <?php
            // Hitung statistik sederhana
            $total_berat = array_sum(array_column($result, 'timbangan_berat'));
            $total_tinggi = array_sum(array_column($result, 'timbangan_tinggi'));
            $total_imt = array_sum(array_column($result, 'timbangan_imt'));
            $count = count($result);

            $avg_berat = $total_berat / $count;
            $avg_tinggi = $total_tinggi / $count;
            $avg_imt = $total_imt / $count;

            $max_berat = max(array_column($result, 'timbangan_berat'));
            $min_berat = min(array_column($result, 'timbangan_berat'));
            $max_tinggi = max(array_column($result, 'timbangan_tinggi'));
            $min_tinggi = min(array_column($result, 'timbangan_tinggi'));
            $max_imt = max(array_column($result, 'timbangan_imt'));
            $min_imt = min(array_column($result, 'timbangan_imt'));

            // Hitung distribusi status BMI
            $status_count = [];
            foreach ($result as $row) {
                $bmi = $row['timbangan_imt'];
                $age_months = ($row['umur_tahun'] * 12) + $row['umur_bulan'];
                $status = getBMIStatus($bmi, $age_months, $row['penimbang_jns_kelamin'], $whoThresholds);
                $status_count[$status] = ($status_count[$status] ?? 0) + 1;
            }
            ?>
            <table style="width: 60%; margin-top: 10px;">
                <tr>
                    <td><strong>Total Penimbang:</strong></td>
                    <td><?= count(array_unique(array_column($result, 'id_penimbang'))) ?> orang</td>
                </tr>
                <tr>
                    <td><strong>Rata-rata Berat Badan:</strong></td>
                    <td><?= number_format($avg_berat, 2) ?> Kg</td>
                </tr>
                <tr>
                    <td><strong>Rata-rata Tinggi Badan:</strong></td>
                    <td><?= number_format($avg_tinggi, 2) ?> Cm</td>
                </tr>
                <tr>
                    <td><strong>Rata-rata BMI:</strong></td>
                    <td><?= number_format($avg_imt, 2) ?></td>
                </tr>
                <tr>
                    <td><strong>Berat (Min - Max):</strong></td>
                    <td><?= number_format($min_berat, 2) ?> - <?= number_format($max_berat, 2) ?> Kg</td>
                </tr>
                <tr>
                    <td><strong>Tinggi (Min - Max):</strong></td>
                    <td><?= number_format($min_tinggi, 2) ?> - <?= number_format($max_tinggi, 2) ?> Cm</td>
                </tr>
                <tr>
                    <td><strong>BMI (Min - Max):</strong></td>
                    <td><?= number_format($min_imt, 2) ?> - <?= number_format($max_imt, 2) ?></td>
                </tr>
            </table>

            <h4 style="margin-top: 20px;">Distribusi Status BMI:</h4>
            <table style="width: 40%; margin-top: 10px;">
                <?php foreach ($status_count as $status => $count): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($status) ?>:</strong></td>
                        <td><?= $count ?> orang (<?= number_format(($count / count($result)) * 100, 1) ?>%)</td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>

        <div style="margin-top: 30px; font-size: 10px; color: #666;">
            <p><em>Laporan ini digenerate secara otomatis pada <?= date('d/m/Y H:i:s') ?></em></p>
        </div>

</body>

</html>