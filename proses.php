
<?php
session_start();

// Sambungan database MySQL
$conn = new mysqli("localhost", "root", "", "db_aktiviti");

// Semak sambungan database
if ($conn->connect_error) {
    die("Sambungan database gagal: " . $conn->connect_error);
}

// Pastikan borang dihantar menggunakan POST
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: index.php");
    exit();
}

// Ambil maklumat daripada borang
$nama = trim($_POST['nama'] ?? '');
$matrik = trim($_POST['matrik'] ?? '');
$kelas = trim($_POST['kelas'] ?? '');
$email = trim($_POST['email'] ?? '');
$aktiviti = trim($_POST['aktiviti'] ?? '');
$sebab = trim($_POST['sebab'] ?? '');

// Semak ruangan kosong
if (
    $nama == '' || $matrik == '' ||
    $kelas == '' || $email == '' ||
    $aktiviti == '' || $sebab == ''
) {
    $_SESSION['mesej'] = "Sila lengkapkan semua ruangan!";
    $_SESSION['jenis'] = "danger";

    header("Location: index.php");
    exit();
}

// Masukkan data ke dalam MySQL
$stmt = $conn->prepare(
    "INSERT INTO permohonan
    (nama, matrik, kelas, email, aktiviti, sebab)
    VALUES (?, ?, ?, ?, ?, ?)"
);

$stmt->bind_param(
    "ssssss",
    $nama,
    $matrik,
    $kelas,
    $email,
    $aktiviti,
    $sebab
);

// Semak proses penyimpanan
if ($stmt->execute()) {

    // Simpan nama dalam Cookies selama 7 hari
    setcookie(
        "nama_pemohon",
        $nama,
        time() + (7 * 24 * 60 * 60),
        "/"
    );

    // Simpan maklumat dalam Session
    $_SESSION['pemohon'] = [
        'nama' => $nama,
        'matrik' => $matrik,
        'kelas' => $kelas,
        'email' => $email,
        'aktiviti' => $aktiviti,
        'sebab' => $sebab
    ];

    $_SESSION['mesej'] = "Permohonan Berjaya!";
    $_SESSION['jenis'] = "success";

} else {

    $_SESSION['mesej'] = "Permohonan gagal dihantar. Sila cuba lagi.";
    $_SESSION['jenis'] = "danger";

}

// Kembali ke index.php
$stmt->close();
$conn->close();

header("Location: index.php");
exit();

?>

