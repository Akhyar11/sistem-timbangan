<?php 
    $conn = mysqli_connect('localhost', 'teknonu1_sistem-timbangan', 'sistem-timbangan', 'teknonu1_sistem-timbangan') or die ('koneksi ke database GAGAL!');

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