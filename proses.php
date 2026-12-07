
<?php
session_start();

// Sambungan MySQL
$conn = new mysqli("localhost", "root", "", "db_aktiviti");

if ($conn->connect_error) {
    die("Sambungan database gagal: " . $conn->connect_error);
}

// Ambil data daripada borang
$nama = trim($_POST['nama'] ?? '');
$matrik = trim($_POST['matrik'] ?? '');
$kelas = trim($_POST['kelas'] ?? '');
$email = trim($_POST['email'] ?? '');
$aktiviti = trim($_POST['aktiviti'] ?? '');
$sebab = trim($_POST['sebab'] ?? '');

// Semak maklumat
if (
    $nama == '' || $matrik == '' ||
    $kelas == '' || $email == '' ||
    $aktiviti == '' || $sebab == ''
) {
    $_SESSION['mesej'] = "Sila lengkapkan semua maklumat.";
    header("Location: index.php");
    exit();
}

// Cookies
setcookie("nama_pemohon", $nama, time() + (86400 * 7), "/");

// Simpan ke MySQL
$stmt = $conn->prepare(
    "INSERT INTO permohonan
    (nama, matrik, kelas, email, aktiviti, sebab)
    VALUES (?, ?, ?, ?, ?, ?)"
);

$stmt->bind_param(
    "ssssss",
    $nama, $matrik, $kelas, $email, $aktiviti, $sebab
);

if ($stmt->execute()) {
    $_SESSION['mesej'] = "Permohonan berjaya dihantar!";
} else {
    $_SESSION['mesej'] = "Permohonan gagal dihantar!";
}

$stmt->close();
$conn->close();

header("Location: index.php");
exit();
?>

