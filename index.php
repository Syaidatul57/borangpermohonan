
<?php
session_start();

$nama = $_COOKIE['nama_pemohon'] ?? '';
?>

<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Borang Permohonan Pelajar</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #edf3eb;
            font-family: Arial, sans-serif;
            color: #354b3d;
        }

        .form-card {
            max-width: 650px;
            margin: 50px auto;
            background: white;
            padding: 35px;
            border-radius: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }

        .header {
            background: #52765c;
            color: white;
            padding: 25px;
            border-radius: 15px;
            text-align: center;
            margin-bottom: 25px;
        }

        .form-control, .form-select {
            border-radius: 10px;
            padding: 11px;
        }

        .btn-submit {
            background: #52765c;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 10px;
            width: 100%;
        }

        .btn-submit:hover {
            background: #385b43;
            color: white;
        }

        label {
            font-weight: bold;
            margin-bottom: 7px;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="form-card">

        <div class="header">
            <h2>Borang Permohonan</h2>
            <p class="mb-0">Aktiviti Pelajar</p>
        </div>

        <?php if (isset($_SESSION['mesej'])): ?>
            <div class="alert alert-info">
                <?= htmlspecialchars($_SESSION['mesej']) ?>
            </div>
            <?php unset($_SESSION['mesej']); ?>
        <?php endif; ?>

        <form action="proses.php" method="POST">

            <div class="mb-3">
                <label>Nama Penuh</label>
                <input type="text" name="nama"
                class="form-control"
                value="<?= htmlspecialchars($nama) ?>"
                placeholder="Masukkan nama penuh" required>
            </div>

            <div class="mb-3">
                <label>Nombor Matrik</label>
                <input type="text" name="matrik"
                class="form-control"
                placeholder="Contoh: 15DDT24F1001" required>
            </div>

            <div class="mb-3">
                <label>Kelas</label>
                <input type="text" name="kelas"
                class="form-control"
                placeholder="Masukkan kelas" required>
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email"
                class="form-control"
                placeholder="nama@email.com" required>
            </div>

            <div class="mb-3">
                <label>Nama Aktiviti</label>
                <select name="aktiviti" class="form-select" required>
                    <option value="">-- Pilih Aktiviti --</option>
                    <option value="Sukan">Sukan</option>
                    <option value="Kebudayaan">Kebudayaan</option>
                    <option value="Kesukarelawanan">Kesukarelawanan</option>
                    <option value="Akademik">Akademik</option>
                </select>
            </div>

            <div class="mb-4">
                <label>Sebab Permohonan</label>
                <textarea name="sebab"
                class="form-control"
                rows="4"
                placeholder="Nyatakan sebab permohonan anda..."
                required></textarea>
            </div>

            <button type="submit" class="btn-submit">
                Hantar Permohonan
            </button>

        </form>

        <p class="text-center mt-4 text-muted small">
            Sistem Permohonan Aktiviti Pelajar
        </p>

    </div>
</div>

</body>
</html>

