
<?php

require_once __DIR__ . '/../config/fonnte.php';

/**
 * Function untuk mengirim WhatsApp melalui Fonnte.
 *
 * @param string $nomor Nomor WhatsApp tujuan.
 * @param string $pesan Isi pesan WhatsApp.
 * @return array Hasil pengiriman.
 */
function kirimWhatsApp($nomor, $pesan)
{
    global $fonnte_token, $fonnte_url;

    // Periksa konfigurasi
    if (
        empty($fonnte_token) ||
        $fonnte_token === 'MASUKKAN_API_TOKEN_FONNTE_DI_SINI'
    ) {
        return [
            'success' => false,
            'response' => 'API Token belum dikonfigurasi.'
        ];
    }

    // Periksa ekstensi cURL
    if (!function_exists('curl_init')) {
        return [
            'success' => false,
            'response' => 'Ekstensi cURL PHP belum aktif.'
        ];
    }

    // Normalisasi nomor
    $nomor = preg_replace('/[^0-9]/', '', $nomor);

    if (!preg_match('/^62[0-9]{8,13}$/', $nomor)) {
        return [
            'success' => false,
            'response' => 'Nomor WhatsApp tidak valid.'
        ];
    }

    // Data yang dikirim ke Fonnte
    $data = [
        'target' => $nomor,
        'message' => $pesan,
        'countryCode' => '0'
    ];

    // Membuat HTTP POST Request
    $curl = curl_init();

    curl_setopt_array($curl, [
        CURLOPT_URL => $fonnte_url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $data,
        CURLOPT_HTTPHEADER => [
            'Authorization: ' . $fonnte_token
        ],
        CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_TIMEOUT => 30
    ]);

    // Menjalankan request
    $response = curl_exec($curl);

    $error = curl_error($curl);
    $http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);


    // Jika terjadi kesalahan koneksi
    if ($response === false) {
        return [
            'success' => false,
            'response' => $error
        ];
    }

    // Mengubah response JSON menjadi array
    $hasil = json_decode($response, true);

    // Memeriksa hasil dari Fonnte
    if (
        $http_code >= 200 &&
        $http_code < 300 &&
        is_array($hasil) &&
        ($hasil['status'] ?? false) === true
    ) {
        return [
            'success' => true,
            'response' => $response
        ];
    }

    return [
        'success' => false,
        'response' => $response
    ];
}
