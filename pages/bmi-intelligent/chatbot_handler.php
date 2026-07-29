<?php
// File: chatbot_handler.php
// Simpan di folder yang sama dengan halaman chatbot (misalnya: /dashboard/ atau /pages/)

session_start();
require_once '../../koneksi.php'; // File yang berisi $conn dan function query()

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);

if (!$input || !isset($input['message'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing message field']);
    exit;
}

$message = trim($input['message']);
$penimbang_id = $_SESSION['penimbang_id'] ?? null;

if (!$penimbang_id) {
    http_response_code(401);
    echo json_encode(['error' => 'User not authenticated']);
    exit;
}

// Check if message starts with /bmi command
$includeBMIData = false;
$originalMessage = $message;
$cleanMessage = $message;

if (strpos(strtolower($message), '/bmi') === 0) {
    $includeBMIData = true;
    $cleanMessage = trim(substr($message, 4)); // Remove /bmi from message
    
    if (empty($cleanMessage)) {
        $cleanMessage = "Berikan analisis kondisi BMI saya berdasarkan data terbaru dan berikan saran kesehatan yang sesuai.";
    }
}

try {
    $requestMessage = $cleanMessage;
    
    // If /bmi command is used, include BMI data in the message
    if ($includeBMIData) {
        // Get penimbang data menggunakan function query()
        $penimbang_query = "SELECT * FROM penimbang WHERE penimbang_id = '" . mysqli_real_escape_string($conn, $penimbang_id) . "'";
        $penimbang_result = query($penimbang_query);
        
        if (!empty($penimbang_result)) {
            $penimbang_data = $penimbang_result[0]; // Ambil data pertama
            
            // Get latest 10 BMI records from timbangan_dub table menggunakan function query()
            $timbangan_query = "SELECT *, 
                                       DATE(timbangan_when_create) as date, 
                                       TIME(timbangan_when_create) as time 
                                FROM timbangan_dub 
                                WHERE id_penimbang = '" . mysqli_real_escape_string($conn, $penimbang_id) . "' 
                                ORDER BY timbangan_when_create DESC 
                                LIMIT 10";
            $timbangan_records = query($timbangan_query);
            
            // Prepare BMI data context
            $bmiContext = "\n\n=== CONTEXT: DATA BMI PENIMBANG ===\n";
            $bmiContext .= "Nama: " . $penimbang_data['penimbang_nama'] . "\n";
            $bmiContext .= "Jenis Kelamin: " . ($penimbang_data['penimbang_jns_kelamin'] === '1' ? 'Laki-laki' : 'Perempuan') . "\n";
            $bmiContext .= "Tanggal Lahir: " . $penimbang_data['penimbang_tgl_lahir'] . "\n";
            $bmiContext .= "Umur Saat Ini: " . hitungUmur($penimbang_data['penimbang_tgl_lahir'], date('Y-m-d')) . " tahun\n\n";
            
            $bmiContext .= "RIWAYAT PENIMBANGAN (10 Data Terakhir):\n";
            
            if (!empty($timbangan_records)) {
                foreach ($timbangan_records as $index => $data) {
                    $umur_saat_timbang = hitungUmur($penimbang_data['penimbang_tgl_lahir'], $data['date']);
                    $bmiCategory = getBMICategory($data['timbangan_imt']);
                    
                    $bmiContext .= ($index + 1) . ". Tanggal: " . $data['date'] . " " . $data['time'] . "\n";
                    $bmiContext .= "   Umur saat ditimbang: " . $umur_saat_timbang . " tahun\n";
                    $bmiContext .= "   Berat Badan: " . number_format($data['timbangan_berat'], 2) . " kg\n";
                    $bmiContext .= "   Tinggi Badan: " . number_format($data['timbangan_tinggi'], 2) . " cm\n";
                    $bmiContext .= "   BMI: " . number_format($data['timbangan_imt'], 2) . "\n";
                    $bmiContext .= "   Kategori BMI: " . $bmiCategory . "\n";
                    $bmiContext .= "   Range Berat Ideal: " . number_format($data['timbangan_berat_ideal_bawah'], 2) . " - " . number_format($data['timbangan_berat_ideal_atas'], 2) . " kg\n\n";
                }
            } else {
                $bmiContext .= "Belum ada data penimbangan tersimpan.\n\n";
            }
            
            $bmiContext .= "=== AKHIR CONTEXT DATA BMI ===\n\n";
            
            // Combine BMI context with user question
            $requestMessage = $bmiContext . "PERTANYAAN PENGGUNA: " . $cleanMessage;
        }
    }
    
    // Make request to external API
    $apiResponse = callExternalSummaryAPI($requestMessage);
    
    if ($apiResponse === false) {
        throw new Exception('Failed to get response from AI service');
    }
    
    // Save conversation to database
    $saveResult = saveConversationToDB($penimbang_id, $originalMessage, $apiResponse);
    
    echo json_encode([
        'success' => true,
        'response' => $apiResponse,
        'used_bmi_data' => $includeBMIData,
        'original_message' => $originalMessage,
        'conversation_saved' => $saveResult
    ]);
    
} catch (Exception $e) {
    error_log('Chatbot Handler Error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'error' => 'Terjadi kesalahan saat memproses pesan Anda. Silakan coba lagi.',
        'debug_message' => $e->getMessage() // Hapus ini di production
    ]);
}

// Function to get BMI category based on Indonesian standards
function getBMICategory($bmi) {
    if ($bmi < 17.0) {
        return "Kekurangan berat badan tingkat berat";
    } elseif ($bmi >= 17.0 && $bmi <= 18.4) {
        return "Kekurangan berat badan tingkat ringan";
    } elseif ($bmi >= 18.5 && $bmi <= 25.0) {
        return "Normal";
    } elseif ($bmi >= 25.1 && $bmi <= 27.0) {
        return "Kelebihan berat badan tingkat ringan";
    } elseif ($bmi > 27.0) {
        return "Kelebihan berat badan tingkat berat (Obesitas)";
    }
    return "Tidak terklasifikasi";
}

// Function to call external API /api/summary
function callExternalSummaryAPI($message) {
    // Ganti dengan URL server external Anda
    $apiUrl = $_ENV['API_CHATBOT_URL'] ?? 'https://muhammad-akhyar-backend-ta.vercel.app/api/summary'; // UPDATE THIS URL
    
    $postData = json_encode([
        'message' => $message
    ]);
    
    $context = stream_context_create([
        'http' => [
            'method' => 'POST',
            'header' => [
                'Content-Type: application/json',
                'Accept: application/json',
                'User-Agent: BMI-Intelligent-Bot/1.0'
            ],
            'content' => $postData,
            'timeout' => 30
        ]
    ]);
    
    $response = @file_get_contents($apiUrl, false, $context);
    
    if ($response === false) {
        $error = error_get_last();
        error_log('API Request failed: ' . ($error['message'] ?? 'Unknown error'));
        return false;
    }
    
    $responseData = json_decode($response, true);
    
    if (json_last_error() !== JSON_ERROR_NONE) {
        error_log('Invalid JSON response from API: ' . json_last_error_msg());
        return false;
    }
    
    // Adjust this based on your external API response structure
    // Common response structures:
    if (isset($responseData['summary'])) {
        return $responseData['summary'];
    } else {
        // Fallback jika format response berubah
        error_log('Unexpected API response format: ' . json_encode($responseData));
        return 'Maaf, format response dari AI service tidak dapat diproses. Silakan coba lagi.';
    }
}

// Function to save conversation to database menggunakan mysqli
function saveConversationToDB($penimbang_id, $user_message, $ai_response) {
    global $conn;
    
    try {
        // Escape data untuk keamanan
        $penimbang_id = mysqli_real_escape_string($conn, $penimbang_id);
        $user_message = mysqli_real_escape_string($conn, $user_message);
        $ai_response = mysqli_real_escape_string($conn, $ai_response);
        
        $query = "INSERT INTO conversation (penimbang_id, penimbang_message, ai_response, created_at) VALUES ('$penimbang_id', '$user_message', '$ai_response', NOW())";
        
        $result = mysqli_query($conn, $query);
        
        if (!$result) {
            error_log('Failed to save conversation: ' . mysqli_error($conn));
            return false;
        }
        
        return true;
        
    } catch (Exception $e) {
        error_log('Failed to save conversation: ' . $e->getMessage());
        return false;
    }
}
?>