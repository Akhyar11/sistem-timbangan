<?php
    // Fungsi untuk memuat file .env
    function loadEnv($path) {
        if (!file_exists($path)) {
            return;
        }
        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            if (strpos(trim($line), '#') === 0) {
                continue;
            }
            list($name, $value) = explode('=', $line, 2);
            $name = trim($name);
            $value = trim($value);
            
            if (!array_key_exists($name, $_SERVER) && !array_key_exists($name, $_ENV)) {
                putenv(sprintf('%s=%s', $name, $value));
                $_ENV[$name] = $value;
                $_SERVER[$name] = $value;
            }
        }
    }

    loadEnv(__DIR__ . '/.env');

    $db_host = $_ENV['DB_HOST'] ?? 'localhost';
    $db_user = $_ENV['DB_USER'] ?? 'teknonu1_sistem-timbangan';
    $db_pass = $_ENV['DB_PASS'] ?? 'sistem-timbangan';
    $db_name = $_ENV['DB_NAME'] ?? 'teknonu1_sistem-timbangan';

    $conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name) or die ('koneksi ke database GAGAL!');

    function query($query){
        global $conn;
        $result = mysqli_query($conn, $query) or die ('query GAGAL!'.mysqli_error($conn));
    echo mysqli_error($conn);
        $rows = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row; 
        }
    
        return $rows;
    }
    
    function hitungUmur($tanggalLahir, $pembanding) {
        $tanggalLahir = new DateTime($tanggalLahir);
        $tanggalSekarang = new DateTime($pembanding);
        $selisih = $tanggalSekarang->diff($tanggalLahir);
        return $selisih->y . " tahun, " . $selisih->m . " bulan, ". $selisih->d . " hari";
    }
    
    function bulan($tanggalLahir, $pembanding) {
        $tanggalLahir = new DateTime($tanggalLahir);
        $tanggalSekarang = new DateTime($pembanding);
        $selisih = $tanggalSekarang->diff($tanggalLahir);
        $tahun = $selisih->y * 12;
        $bulan = $selisih->m + $tahun;
        return $bulan;
    }
    
    // Fungsi untuk menentukan status berat badan
    function getWeightStatus($weight, $age, $whoThresholds, $gender)
    {
        // TAMBAHKAN PENGECEKAN INI
        // Cek apakah data untuk usia ini tersedia sebelum melanjutkan.
        if (!isset($whoThresholds[$gender]['weight']['upper3'][$age])) {
            return 'Usia di Luar Jangkauan'; // Atau '-' atau pesan lain
        }

        // Kode Anda yang sudah ada
        if ($weight > $whoThresholds[$gender]['weight']['upper3'][$age]) {
            return 'Obese';
        } elseif ($weight > $whoThresholds[$gender]['weight']['upper2'][$age]) {
            return 'Overweight';
        } elseif ($weight >= $whoThresholds[$gender]['weight']['lower2'][$age]) {
            return 'Normal';
        } elseif ($weight >= $whoThresholds[$gender]['weight']['lower3'][$age]) {
            return 'Moderately Underweight';
        } else {
            return 'Severely Underweight';
        }
    }

    // Fungsi untuk menentukan status tinggi badan
    function getHeightStatus($height, $age, $whoThresholds, $gender)
    {
        // TAMBAHKAN PENGECEKAN INI
        if (!isset($whoThresholds[$gender]['height']['upper3'][$age])) {
            return 'Usia di Luar Jangkauan';
        }

        // Kode Anda yang sudah ada
        if ($height > $whoThresholds[$gender]['height']['upper3'][$age]) {
            return 'Excessively Tall';
        } elseif ($height > $whoThresholds[$gender]['height']['upper2'][$age]) {
            return 'Tall for Age';
        } elseif ($height >= $whoThresholds[$gender]['height']['lower2'][$age]) {
            return 'Normal';
        } elseif ($height >= $whoThresholds[$gender]['height']['lower3'][$age]) {
            return 'Moderately Stunted';
        } else {
            return 'Severely Stunted';
        }
    }
?>