<?php
// Tentukan path absolut folder tempat file ini berada
$dir = __DIR__;
$file = $dir . '/data.csv'; // File data.csv akan berada di folder yang sama

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. Ambil data (TETAP SAMA)
    $tanggal = date('Y-m-d H:i:s');
    $nama = filter_input(INPUT_POST, 'nama', FILTER_SANITIZE_STRING) ?? '';
    $media_sosial = filter_input(INPUT_POST, 'media_sosial', FILTER_SANITIZE_STRING) ?? '';
    $jenis_kelamin = filter_input(INPUT_POST, 'jenis_kelamin', FILTER_SANITIZE_STRING) ?? '';
    $saran = filter_input(INPUT_POST, 'saran', FILTER_SANITIZE_STRING) ?? '';
    
    // 2. Data array dan delimiter (TETAP SAMA)
    $data_array = [
        $tanggal,
        $nama,
        $media_sosial,
        $jenis_kelamin,
        $saran
    ];
    $delimiter = ';';
    $enclosure = '"';
    
    // 3. Buka file CSV dengan penanganan error yang lebih ketat
    
    // Gunakan error_reporting(E_ALL) untuk melihat error file permission jika ada
    error_reporting(E_ALL); 
    
    // Coba buka file. Jika gagal, $handle akan FALSE.
    $handle = @fopen($file, 'a'); 
    
    if ($handle) {
        // Tulis header jika file kosong (atau tidak ada)
        if (!file_exists($file) || filesize($file) == 0) {
            $header = ['Waktu', 'Nama', 'Media Sosial', 'Jenis Kelamin', 'Saran/Pesan'];
            fputcsv($handle, $header, $delimiter, $enclosure); 
        }
        
        // Tulis data baru
        fputcsv($handle, $data_array, $delimiter, $enclosure);
        
        fclose($handle);
        
        // Jika sukses, redirect
        header("Location: index.php?status=sukses#contact-form-section");
        exit();

    } else {
        // Tampilkan error jika fopen gagal (biasanya karena permission)
        // Gunakan variabel global $php_errormsg jika error_reporting diaktifkan
        $error_message = error_get_last();
        
        // Debugging Mode: Jika gagal, tampilkan error dan exit tanpa redirect
        echo "<h1>❌ GAGAL MENULIS KE FILE</h1>";
        echo "<p>Coba cek error log PHP atau pastikan izin folder/file adalah **775** atau **777**.</p>";
        if ($error_message) {
             echo "<h2>Detail Error:</h2>";
             echo "<pre>";
             print_r($error_message);
             echo "</pre>";
        }
        exit();
    }

} else {
    header("Location: index.php");
    exit();
}
?>