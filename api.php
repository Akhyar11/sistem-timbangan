<?php
    include("koneksi.php");
    date_default_timezone_set('Asia/Jakarta');

    $apiUrl = $_ENV['API_URL'] ?? "https://muhammad-akhyar-backend-ta.vercel.app/api/iot/summary";

    // Check if penimbang_id is set in GET request
    if (!empty($_GET['penimbang_id'])) {
        $penimbang_id = trim($_GET['penimbang_id']);
        $timbangan_berat = $_GET['timbangan_berat'];
        $timbangan_tinggi = $_GET['timbangan_tinggi'];
    } else {
        echo "Forbidden Access: No Parameter Found";
        return false;
    }

    $data_penimbang = query("SELECT * FROM penimbang WHERE penimbang_id = '" . $penimbang_id . "'");
    if (count($data_penimbang) == 0) {
        echo 'Pengguna Tidak Ditemukan';
        return false;
    }

    // echo "Nama: " . $data_penimbang[0]['penimbang_nama'] . "<br>";

    // Hitung BMI
    if ($data_penimbang[0]['tinggi_is_active'] == 'y') {
        $timbangan_tinggi = $data_penimbang[0]['penimbang_tinggi'];
    }
    $timbangan_imt = $timbangan_berat / pow($timbangan_tinggi / 100, 2);

    // Kategori BMI
    function getBMICategory($bmi) {
        if ($bmi < 17.0) return "Kekurangan berat badan tingkat berat";
        elseif ($bmi >= 17.0 && $bmi <= 18.4) return "Kekurangan berat badan tingkat ringan";
        elseif ($bmi >= 18.5 && $bmi <= 25.0) return "Normal";
        elseif ($bmi >= 25.1 && $bmi <= 27.0) return "Kelebihan berat badan tingkat ringan";
        else return "Kelebihan berat badan tingkat berat (Obesitas)";
    }

    $timbangan_keterangan = getBMICategory($timbangan_imt);

    // Hitung berat ideal
    $tinggi_meter = $timbangan_tinggi * 0.01;
    $timbangan_berat_ideal_bawah = 18.5 * pow($tinggi_meter, 2);
    $timbangan_berat_ideal_atas = 25.0 * pow($tinggi_meter, 2);

    // ID dan timestamp
    $timbangan_id = md5(time() . mt_rand(1, 1000000));
    $timbangan_when_create = date('Y-m-d H:i:s');

    // STEP 1: Simpan ke timbangan & timbangan_dup (dengan query terpisah untuk menghindari error)
    $insertTimbangan = "INSERT INTO timbangan (
        timbangan_id, timbangan_berat, timbangan_tinggi, timbangan_berat_ideal_bawah,
        timbangan_berat_ideal_atas, timbangan_imt, timbangan_keterangan,
        timbangan_when_create, id_penimbang
    ) VALUES (
        '$timbangan_id','$timbangan_berat','$timbangan_tinggi','$timbangan_berat_ideal_bawah',
        '$timbangan_berat_ideal_atas','$timbangan_imt','$timbangan_keterangan',
        '$timbangan_when_create','$penimbang_id'
    )";

    // Query terpisah untuk timbangan_dup (sesuaikan dengan struktur tabel yang sebenarnya)
    $insertTimbanganDup = "INSERT INTO timbangan_dup (
        timbangan_id, timbangan_berat, timbangan_tinggi, timbangan_berat_ideal_bawah,
        timbangan_berat_ideal_atas, timbangan_imt, timbangan_keterangan,
        timbangan_when_create, id_penimbang
    ) VALUES (
        '$timbangan_id','$timbangan_berat','$timbangan_tinggi','$timbangan_berat_ideal_bawah',
        '$timbangan_berat_ideal_atas','$timbangan_imt','$timbangan_keterangan',
        '$timbangan_when_create','$penimbang_id'
    )";

    // Eksekusi query dengan error handling yang lebih baik
    $success1 = mysqli_query($conn, $insertTimbangan);
    if (!$success1) {
        // echo "❌ Gagal menyimpan ke tabel timbangan: " . mysqli_error($conn);
        echo "Gagal menyimpan data";
        return false;
    }

    $success2 = mysqli_query($conn, $insertTimbanganDup);
    if (!$success2) {
        // echo "❌ Gagal menyimpan ke tabel timbangan_dup: " . mysqli_error($conn);
        // echo "<br>🔍 Query yang gagal: " . $insertTimbanganDup;
        // Jika timbangan_dup gagal, kita tetap lanjut karena data utama sudah tersimpan
        echo "<br>⚠️ Data utama sudah tersimpan, melanjutkan proses...";
    }

    // STEP 2: Ambil 10 histori terakhir untuk dijadikan prompt
    $history = query("SELECT * FROM timbangan WHERE id_penimbang = '$penimbang_id' ORDER BY timbangan_when_create DESC LIMIT 10");

    $status = [
        "under" => "Kekurangan berat badan",
        "normal" => "Berat badan normal",
        "over" => "Kelebihan berat badan",
        "obese" => "Obesitas"
    ];

    function statusBmi($bmi) {
        if ($bmi < 17.0) return "under";
        if ($bmi < 18.5) return "under";
        if ($bmi <= 25.0) return "normal";
        if ($bmi <= 27.0) return "over";
        return "obese";
    }

    $prompt = "Kamu adalah asisten kesehatan berbasis AI yang ahli dalam menganalisis indeks massa tubuh (BMI) dan memberikan saran kesehatan yang sesuai. Berikut adalah data pengguna:\n\n";
    $prompt .= "Tanggal Lahir: {$data_penimbang[0]['penimbang_tgl_lahir']}\n";
    $prompt .= "Jenis Kelamin: " . ($data_penimbang[0]['penimbang_jns_kelamin'] == 'l' ? "Laki-Laki" : "Perempuan") . "\n";
    $prompt .= "Hari Sekarang: " . date("Y-m-d H:i:s") . "\n\n";

    foreach ($history as $row) {
        $prompt .= "Tanggal: {$row['timbangan_when_create']}\n";
        $prompt .= "Tinggi badan: {$row['timbangan_tinggi']} cm\n";
        $prompt .= "Berat badan: {$row['timbangan_berat']} kg\n";
        $prompt .= "BMI: " . number_format($row['timbangan_imt'], 2) . "\n";
        $prompt .= "Status: " . ($status[statusBmi($row['timbangan_imt'])] ?? "Tidak diketahui") . "\n\n";
    }

    $prompt .= "Gunakan Bahasa Indonesia dalam memberikan response.";

    // STEP 3: Kirim prompt ke API AI
    $ch = curl_init($apiUrl);
    $payload = json_encode(["promnt" => $prompt]);

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'Content-Length: ' . strlen($payload)
        ],
        CURLOPT_POSTFIELDS => $payload
    ]);

    $response = curl_exec($ch);
    if (curl_errno($ch)) {
        // echo "Gagal request ke AI server: " . curl_error($ch);
        echo "Gagal request ke AI server";
        return false;
    }
    curl_close($ch);

    // echo "<br><strong>Respon AI:</strong><br>";
    // echo nl2br(htmlspecialchars($response));

    $escapedSummary = mysqli_real_escape_string($conn, $response);

    // STEP 4: Update summary ke semua tempat
    $updatePenimbang = "UPDATE penimbang SET summary = '$escapedSummary' WHERE penimbang_id = '$penimbang_id'";
    $updateTimbangan = "UPDATE timbangan SET timbangan_summary = '$escapedSummary' WHERE timbangan_id = '$timbangan_id'";
    
    // Update timbangan_dup hanya jika insert sebelumnya berhasil
    $updateTimbanganDup = "UPDATE timbangan_dup SET timbangan_summary = '$escapedSummary' WHERE timbangan_id = '$timbangan_id'";

    $updateResults = [];
    $updateResults[] = mysqli_query($conn, $updatePenimbang);
    $updateResults[] = mysqli_query($conn, $updateTimbangan);
    
    // Cek apakah data ada di timbangan_dup sebelum update
    $dupCheck = query("SELECT timbangan_id FROM timbangan_dup WHERE timbangan_id = '$timbangan_id'");
    if (count($dupCheck) > 0) {
        $updateResults[] = mysqli_query($conn, $updateTimbanganDup);
    }

    if (in_array(false, $updateResults)) {
        echo "Gagal menyimpan summary";
        // echo "<br>❌ Gagal menyimpan summary: " . mysqli_error($conn);
    } else {
        echo "Summary berhasil disimpan ke semua tabel.";
    }
?>