<?php
include_once 'crud.php';

class crudBroadcast extends crud
{
    // private $wablas_api_url = "https://tegal.wablas.com/";
    private $wablas_api_key = "Lm7SLGzMiQbIKLOMu9zqlLjb4BacaTpIv0OYv446FXnPdWBmU1iXlrX"; // Ganti dengan API Key Wablas Anda
    private $wablas_secret_key = "BtqnPFRT"; // Ganti dengan secret key

    public function __construct()
    {
        parent::__construct();
    }

    public function kirimBroadcast($id_periode, $pesan_diterima, $pesan_tidak_diterima)
    {
        try {
            // Ambil data penerima berdasarkan periode
            $sql = "SELECT sa.*, hr.ranking, hr.nilai_V
                    FROM saw_hasil_ranking hr
                    JOIN saw_alternatif sa ON hr.id_alternatif = sa.id_alternatif
                    WHERE sa.id_periode = '$id_periode'
                    ORDER BY hr.ranking ASC";
            
            $penerima = $this->getData($sql);
            
            // Simpan log broadcast
            $id_broadcast = $this->simpanLogBroadcast(array(
                'id_periode' => $id_periode,
                'pesan_diterima' => $pesan_diterima,
                'pesan_tidak_diterima' => $pesan_tidak_diterima,
                'total_penerima' => count($penerima),
                'dikirim_oleh' => $_SESSION['ses_saw_id'],
                'tanggal_kirim' => date('Y-m-d H:i:s')
            ));
            
            $success_count = 0;
            $error_count = 0;
            $log_messages = array();
            
            // Kirim pesan ke setiap penerima
            foreach ($penerima as $data) {
                $no_wa = $this->formatNomorWA($data['no_whatsapp']);
                
                if(!empty($no_wa)) {
                    $status = ($data['ranking'] <= 10) ? 'diterima' : 'tidak_diterima'; // Contoh threshold
                    $pesan = $this->formatPesan($data, $status == 'diterima' ? $pesan_diterima : $pesan_tidak_diterima);
                    
                    // Kirim via Wablas API
                    $result = $this->kirimWhatsAppWablas($no_wa, $pesan);
                    
                    // Simpan detail pengiriman
                    $this->simpanDetailBroadcast($id_broadcast, $data['id_alternatif'], $status, $pesan, $no_wa, $result['status']);
                    
                    if ($result['status'] === 'success') {
                        $success_count++;
                        $log_messages[] = "Berhasil dikirim ke {$data['alternatif']} ({$no_wa})";
                    } else {
                        $error_count++;
                        $log_messages[] = "Gagal dikirim ke {$data['alternatif']} ({$no_wa}): " . $result['message'];
                    }
                    
                    // Delay untuk menghindari rate limit (0.5 detik antara pesan)
                    usleep(500000);
                } else {
                    $log_messages[] = "Skip: {$data['alternatif']} - No WhatsApp tidak valid";
                    $error_count++;
                }
            }
            
            // Update log broadcast dengan hasil
            $this->updateLogBroadcast($id_broadcast, $success_count, $error_count);
            
            return array(
                'success' => true,
                'success_count' => $success_count,
                'error_count' => $error_count,
                'log' => $log_messages
            );
            
        } catch (Exception $e) {
            error_log("Error broadcast: " . $e->getMessage());
            return array(
                'success' => false,
                'message' => $e->getMessage(),
                'success_count' => 0,
                'error_count' => count($penerima),
                'log' => array("Error: " . $e->getMessage())
            );
        }
    }

    /**
     * Kirim pesan single via Wablas API
     */
    // public function kirimWhatsAppWablas($phone, $message)
    // {
    //     $url = "https://tegal.wablas.com/api/send-message"; // URL lengkap
        
    //     $data = [
    //         'phone' => $phone,
    //         'message' => $message
    //     ];
        
    //     $headers = [
    //         'Authorization: ' . $this->wablas_api_key,
    //         'Content-Type: application/json'
    //     ];
        
    //     $ch = curl_init();
    //     curl_setopt($ch, CURLOPT_URL, $url);
    //     curl_setopt($ch, CURLOPT_POST, true);
    //     curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    //     curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    //     curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    //     curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    //     curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        
    //     $response = curl_exec($ch);
    //     $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    //     $curl_error = curl_error($ch);
    //     curl_close($ch);
        
    //     if ($curl_error) {
    //         return [
    //             'status' => 'error',
    //             'message' => 'CURL Error: ' . $curl_error,
    //             'http_code' => $http_code
    //         ];
    //     }
        
    //     $response_data = json_decode($response, true);
        
    //     // Debug response (optional)
    //     error_log("Wablas Response: " . print_r($response_data, true));
        
    //     return [
    //         'status' => ($http_code == 200 && isset($response_data['status']) && $response_data['status'] == 'success') ? 'success' : 'error',
    //         'message' => $response_data['message'] ?? 'Unknown error',
    //         'http_code' => $http_code,
    //         'response' => $response_data
    //     ];
    // }

    public function kirimWhatsAppWablas($phone, $message)
    {
        $url = "https://tegal.wablas.com/api/v2/send-message";

        // V2 expects {"data": [ { phone, message, ... }, ... ] }
        $payload = [
            'data' => [
                [
                    'phone'   => $phone,
                    'message' => $message
                ]
            ]
        ];

        // Authorization for V2 = token.secret_key (dot-separated)
        $authHeader = $this->wablas_api_key . '.' . $this->wablas_secret_key;

        $headers = [
            'Authorization: ' . $authHeader,
            'Content-Type: application/json'
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 15);

        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curl_error = curl_error($ch);
        curl_close($ch);

        if ($curl_error) {
            error_log("Wablas CURL error: " . $curl_error);
            return [
                'status' => 'error',
                'message' => 'CURL Error: ' . $curl_error,
                'http_code' => $http_code
            ];
        }

        $response_data = json_decode($response, true);
        error_log("Wablas Response (v2): " . print_r($response_data, true));

        // Wablas v2 usually returns status true/false; adjust check accordingly
        $is_success = ($http_code == 200 && isset($response_data['status']) && ($response_data['status'] === true || $response_data['status'] === 'success'));

        return [
            'status' => $is_success ? 'success' : 'error',
            'message' => $response_data['message'] ?? ($response_data['error'] ?? 'Unknown error'),
            'http_code' => $http_code,
            'response' => $response_data
        ];
    }



    private function formatPesan($data, $template)
    {
        $placeholders = array(
            '{nama}' => $data['alternatif'],
            '{nik}' => $data['nik'],
            '{ranking}' => $data['ranking'],
            '{nilai}' => number_format($data['nilai_V'], 4),
            '{no_wa}' => $data['no_whatsapp'] ?? ''
        );
        
        return str_replace(array_keys($placeholders), array_values($placeholders), $template);
    }

    private function formatNomorWA($nomor)
    {
        if(empty($nomor)) return null;
        
        // Hilangkan karakter non-digit
        $nomor = preg_replace('/[^0-9]/', '', $nomor);
        
        // Jika diawali 0, ganti dengan 62
        if(substr($nomor, 0, 1) === '0') {
            $nomor = '62' . substr($nomor, 1);
        }
        
        // Pastikan sudah dalam format 62
        if(substr($nomor, 0, 2) !== '62') {
            $nomor = '62' . $nomor;
        }
        
        return $nomor;
    }

    private function simpanLogBroadcast($data)
    {
        $sql = "INSERT INTO saw_broadcast_log 
                (id_periode, pesan_diterima, pesan_tidak_diterima, total_penerima, dikirim_oleh, tanggal_kirim)
                VALUES (
                    '{$data['id_periode']}',
                    '{$this->escape_string($data['pesan_diterima'])}',
                    '{$this->escape_string($data['pesan_tidak_diterima'])}',
                    '{$data['total_penerima']}',
                    '{$data['dikirim_oleh']}',
                    '{$data['tanggal_kirim']}'
                )";
        
        $this->execute($sql);
        return $this->connection->insert_id; // Use $this->connection instead of $this->conn
    }

    // Tambahkan method untuk test koneksi
    public function testKoneksiWablasTegal()
    {
        $test_url = "https://tegal.wablas.com";
        
        // Test DNS resolution
        $ip = gethostbyname('tegal.wablas.com');
        if ($ip === 'tegal.wablas.com') {
            return [
                'status' => 'error',
                'message' => 'DNS Resolution failed - Cannot resolve tegal.wablas.com'
            ];
        }
        
        // Test HTTP connection
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $test_url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_NOBODY, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        
        $result = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);
        
        return [
            'status' => $error ? 'error' : 'success',
            'message' => $error ? 'CURL Error: ' . $error : 'Connected successfully',
            'http_code' => $http_code,
            'resolved_ip' => $ip
        ];
    }

    private function updateLogBroadcast($id_broadcast, $success_count, $error_count)
    {
        $sql = "UPDATE saw_broadcast_log 
                SET berhasil_dikirim = '$success_count', gagal_dikirim = '$error_count'
                WHERE id_broadcast = '$id_broadcast'";
        
        return $this->execute($sql);
    }

    private function simpanDetailBroadcast($id_broadcast, $id_alternatif, $status, $pesan, $nomor_wa, $status_kirim)
    {
        $sql = "INSERT INTO saw_broadcast_detail 
                (id_broadcast, id_alternatif, `status`, pesan, nomor_wa, status_kirim, tanggal_kirim)
                VALUES (
                    '$id_broadcast',
                    '$id_alternatif',
                    '$status',
                    '{$this->escape_string($pesan)}',
                    '$nomor_wa',
                    '$status_kirim',
                    NOW()
                )";
        
        return $this->execute($sql);
    }

    public function getHistoryBroadcast()
    {
        $sql = "SELECT bl.*, p.nama_periode, u.nama as pengirim
                FROM saw_broadcast_log bl
                JOIN saw_periode p ON bl.id_periode = p.id_periode
                JOIN saw_pengguna u ON bl.dikirim_oleh = u.id_pengguna
                ORDER BY bl.tanggal_kirim DESC";
        
        return $this->getData($sql);
    }
}