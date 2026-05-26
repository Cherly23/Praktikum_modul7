<?php

// Ambil data POST (pakai ?? agar tidak error jika kosong)
$nama   = $_POST["nama"] ?? "";
$tempat = $_POST["tempat"] ?? "";
$tgl    = $_POST["tgl"] ?? "";
$jk     = $_POST["jk"] ?? "";
$agama  = $_POST["agama"] ?? "";
$alamat = $_POST["alamat"] ?? "";

$hobi = [];
if (isset($_POST['hobi1'])) $hobi[] = $_POST['hobi1'];
if (isset($_POST['hobi2'])) $hobi[] = $_POST['hobi2'];
if (isset($_POST['hobi3'])) $hobi[] = $_POST['hobi3'];
if (isset($_POST['hobi4'])) $hobi[] = $_POST['hobi4'];

// Upload file
$dir = "image/";
if (!is_dir($dir)) {
    mkdir($dir, 0777, true);
}

$upload = "";

if (isset($_FILES['file']) && is_uploaded_file($_FILES['file']['tmp_name'])) {
    $filename = basename($_FILES['file']['name']);
    $upload = $dir . $filename;

    $kirim = move_uploaded_file($_FILES['file']['tmp_name'], $upload);
    if ($kirim) {
        echo "File berhasil diupload <br>$upload<br><br>";
    } else {
        echo "File gagal diupload <br>";
        $upload = "";
    }
} else {
    // Kalau user tidak memilih file, jangan langsung error
    // echo "Tidak ada file yang diupload<br>";
}

echo "Nama          : " . $nama . "<br>";
echo "Tempat Lahir  : " . $tempat . "<br>";
echo "Tgl Lahir     : " . $tgl . "<br>";
echo "Jenis Kelamin : " . $jk . "<br>";
echo "Agama         : " . $agama . "<br>";
echo "Alamat        : " . $alamat . "<br>";
echo "Hobi          : <br>";

if (count($hobi) === 0) {
    echo "- (tidak ada)<br>";
} else {
    foreach ($hobi as $item) {
        echo "-" . htmlspecialchars($item) . "<br>";
    }
}

if ($upload !== "") {
    echo "<br><img src='$upload' width='200px'>";
}

?>
