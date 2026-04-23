<?php
// Include file koneksi database dan fungsi yang diperlukan
include_once '../../koneksi.php'; // Sesuaikan dengan path file koneksi database Anda
// include_once '../layouts/head.php'; // Jika diperlukan untuk session atau fungsi lainnya

// Pastikan session dimulai untuk mendapatkan penimbang_id
session_start();

// Ambil parameter dari URL
$tgl_awal = isset($_GET['tgl_awal']) ? $_GET['tgl_awal'] : date('Y-m-01');
$tgl_akhir = isset($_GET['tgl_akhir']) ? $_GET['tgl_akhir'] : date('Y-m-t');

// Pastikan penimbang_id tersedia (sesuaikan dengan cara Anda menyimpan session)
$penimbang_id = $_SESSION['penimbang_id'] ?? ''; // Sesuaikan dengan nama session variable Anda

if (empty($penimbang_id)) {
    die('Error: Penimbang ID tidak ditemukan dalam session.');
}

// Query untuk mengambil data timbangan
$sql = "SELECT 
            timbangan_when_create,
            timbangan_berat,
            timbangan_tinggi,
            timbangan_imt,
            timbangan_keterangan,
            timbangan_summary,
            DATE(timbangan_when_create) as tanggal,
            TIME(timbangan_when_create) as waktu
        FROM timbangan 
        WHERE id_penimbang = '$penimbang_id' 
        AND DATE(timbangan_when_create) >= '$tgl_awal' 
        AND DATE(timbangan_when_create) <= '$tgl_akhir'
        ORDER BY timbangan_when_create DESC";

$result = query($sql); // Menggunakan fungsi query yang sudah ada

// Ambil data penimbang untuk informasi header
$penimbang = query("SELECT * FROM penimbang WHERE penimbang_id = '$penimbang_id'");
$nama_penimbang = $penimbang[0]['penimbang_nama'] ?? 'Tidak Diketahui';

// Set header untuk download Excel
$filename = "Riwayat_Penimbangan_" . date('Y-m-d_H-i-s') . ".xls";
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
        th, td {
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
        <h2>RIWAYAT PENIMBANGAN</h2>
        <h3><?= htmlspecialchars($nama_penimbang) ?></h3>
    </div>
    
    <div class="info">
        <p><strong>Periode:</strong> <?= date('d/m/Y', strtotime($tgl_awal)) ?> - <?= date('d/m/Y', strtotime($tgl_akhir)) ?></p>
        <p><strong>Tanggal Cetak:</strong> <?= date('d/m/Y H:i:s') ?></p>
        <p><strong>Total Data:</strong> <?= count($result) ?> record</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Waktu</th>
                <th>Berat Badan (Kg)</th>
                <th>Tinggi Badan (Cm)</th>
                <th>BMI</th>
                <th>Keterangan</th>
                <th>Summary</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            if (count($result) == 0): 
            ?>
                <tr>
                    <td colspan="7" style="text-align: center;">Tidak ada data dalam periode yang dipilih</td>
                </tr>
            <?php 
            else:
                $no = 1;
                foreach ($result as $row): 
            ?>
                <tr>
                    <td><?= $no ?></td>
                    <td><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
                    <td><?= $row['waktu'] ?></td>
                    <td><?= number_format($row['timbangan_berat'], 2) ?></td>
                    <td><?= number_format($row['timbangan_tinggi'], 2) ?></td>
                    <td><?= number_format($row['timbangan_imt'], 2) ?></td>
                    <td><?= htmlspecialchars($row['timbangan_keterangan']) ?></td>
                    <td><?= htmlspecialchars($row['timbangan_summary']) ?></td>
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
        ?>
        <table style="width: 50%; margin-top: 10px;">
            <tr>
                <td><strong>Rata-rata Berat Badan:</strong></td>
                <td><?= number_format($avg_berat, 2) ?> Kg</td>
            </tr>
            <tr>
                <td><strong>Rata-rata Tinggi Badan:</strong></td>
                <td><?= number_format($avg_tinggi, 2) ?> Cm</td>
            </tr>
            <tr>
                <td><strong>Rata-rata IMT:</strong></td>
                <td><?= number_format($avg_imt, 2) ?></td>
            </tr>
            <tr>
                <td><strong>Berat Maksimal:</strong></td>
                <td><?= number_format($max_berat, 2) ?> Kg</td>
            </tr>
            <tr>
                <td><strong>Berat Minimal:</strong></td>
                <td><?= number_format($min_berat, 2) ?> Kg</td>
            </tr>
        </table>
    <?php endif; ?>

    <div style="margin-top: 30px; font-size: 10px; color: #666;">
        <p><em>Laporan ini digenerate secara otomatis pada <?= date('d/m/Y H:i:s') ?></em></p>
    </div>

</body>
</html>