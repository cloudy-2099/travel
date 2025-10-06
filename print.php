<!-- Initial State-->
<?php

require 'vendor/autoload.php';

// variable baru untuk membuat file dengan template yang telah disediakan
$templateProcessor = new \PhpOffice\PhpWord\TemplateProcessor('Data.docx');

// Memasukan Value dari form hidden sebelumnya
// M=engubah value menjadi huruf besar semua / uppercase
$templateProcessor->setValues([
    'nama' => ucwords($_POST['nama']),
    'nomor' => ucwords($_POST['nomor']),
    'hp' => ucwords($_POST['hp']),
    'tempatwisata' => ucwords($_POST['tempatwisata']),
    'tgl' => ucwords($_POST['tgl']),
    'dewasa' => ucwords($_POST['dewasa']),
    'anak' => ucwords($_POST['anak']),
    'harga' => ucwords($_POST['harga']),
    'total' => ucwords($_POST['total'])
]);

// Save ke Word

header('Content-Description: File Transfer');
header('Content-Disposition: attachment; filename="Data.docx"');
header('Content-Type: application/vnd.ms-word');

// Menghapus buffer tipe data seperti string , integer dsb
ob_clean();
$templateProcessor->saveAs('php://output');
exit;
?>

<!-- Final State -->
<!-- Author : C L O U D Y / Rizky Wahyudi -->