<?php
include "koneksi.php";

// ======== KONFIGURASI TELEGRAM =========
$bot_token = "8224765641:AAHuYAmJwuc3LQ91ayoB_3GB3eG8DMwS8LI";
$chat_id   = "8087801779"; // chat ID kamu (Ocid)
$threshold = 60; // ⚙️ Ambang batas kebisingan sesuai ESP (lebih sensitif)
// ======================================

// Ambil data dari ESP8266 (POST)
if (isset($_POST['noise_level'])) {
    $noise = intval($_POST['noise_level']);

    // Simpan ke database
    $query = "INSERT INTO tb_noise (noise_level, waktu) VALUES ('$noise', NOW())";
    if (mysqli_query($koneksi, $query)) {

        // Jika melebihi batas, kirim notifikasi Telegram
        if ($noise > $threshold) {
            $message = "🚨 *PERINGATAN KEBISINGAN TINGGI!*\n" .
                       "Tingkat kebisingan: *{$noise} dB*\n" .
                       "Waktu: " . date('Y-m-d H:i:s');

            $url = "https://api.telegram.org/bot$bot_token/sendMessage";
            $data = [
                'chat_id' => $chat_id,
                'text' => $message,
                'parse_mode' => 'Markdown'
            ];

            // Kirim ke Telegram menggunakan POST
            $options = [
                'http' => [
                    'method'  => 'POST',
                    'header'  => "Content-Type:application/x-www-form-urlencoded\r\n",
                    'content' => http_build_query($data),
                ]
            ];
            $context  = stream_context_create($options);
            file_get_contents($url, false, $context);
        }

        echo "✅ Data berhasil disimpan.";
    } else {
        echo "❌ Gagal menyimpan data: " . mysqli_error($koneksi);
    }

} else {
    echo "⚠️ Tidak ada data yang dikirim.";
}
?>
