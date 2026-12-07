
<?php
session_start();

// Ambil mesej daripada Session
$mesej = $_SESSION['mesej'] ?? "";
$jenis = $_SESSION['jenis'] ?? "";

// Ambil maklumat pemohon
$pemohon = $_SESSION['pemohon'] ?? null;

// Padam Session selepas dipaparkan
unset($_SESSION['mesej']);
unset($_SESSION['jenis']);
unset($_SESSION['pemohon']);

// Ambil nama daripada Cookies
$nama_cookie = $_COOKIE['nama_pemohon'] ?? "";
?>

<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Borang Permohonan</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #eaf2e5;
            font-family: Arial, sans-serif;
        }

        .container-box {
            max-width: 650px;
            margin: 50px auto;
            padding: 30px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        h2 {
            color: #456b45;
            text-align: center;
            margin-bottom: 25px;
        }

        h5 {
            color: #456b45;
        }

        .btn-submit {
            background-color: #557c55;
            color: white;
        }

        .btn-submit:hover {
            background-color: #3e613e;
            color: white;
        }
    </style>
</head>

<body>

<div class="container-box">

    <h2>Borang Permohonan</h2>

    <!-- Paparan mesej -->
    <?php if (!empty($mesej)) { ?>

        <div class="alert alert-<?php echo htmlspecialchars($jenis); ?>">
            <h5><?php echo htmlspecialchars($mesej); ?></h5>
            <?php if ($pemohon) { ?>
                Data anda telah berjaya disimpan ke dalam sistem.
            <?php } ?>
        </div>

        <!-- Paparan maklumat pemohon -->
        <?php if ($pemohon) { ?>

            <h5 class="mb-3">Maklumat Pemohon</h5>

            <table class="table table-bordered">
                <tr>
                    <th>Nama</th>
                    <td><?php echo htmlspecialchars($pemohon['nama']); ?></td>
                </tr>

                <tr>
                    <th>No. Matrik</th>
                    <td><?php echo htmlspecialchars($pemohon['matrik']); ?></td>
                </tr>

                <tr>
                    <th>Kelas</th>
                    <td><?php echo htmlspecialchars($pemohon['kelas']); ?></td>
                </tr>

                <tr>
                    <th>Email</th>
                    <td><?php echo htmlspecialchars($pemohon['email']); ?></td>
                </tr>

                <tr>
                    <th>Nama Aktiviti</th>
                    <td><?php echo htmlspecialchars($pemohon['aktiviti']); ?></td>
                </tr>

                <tr>
                    <th>Sebab Permohonan</th>
                    <td><?php echo htmlspecialchars($pemohon['sebab']); ?></td>
                </tr>
            </table>

        <?php } ?>

    <?php } ?>

    <!-- Borang permohonan -->
    <form action="proses.php" method="POST">

        <div class="mb-3">
            <label class="form-label">Nama Penuh</label>
            <input type="text" name="nama" class="form-control"
            value="<?php echo htmlspecialchars($nama_cookie); ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">No. Matrik</label>
            <input type="text" name="matrik" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Kelas</label>
            <input type="text" name="kelas" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Nama Aktiviti</label>
            <input type="text" name="aktiviti" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Sebab Permohonan</label>
            <textarea name="sebab" class="form-control" rows="4" required></textarea>
        </div>

        <button type="submit" class="btn btn-submit w-100">
            Hantar Permohonan
        </button>

    </form>

</div>

</body>
</html>

