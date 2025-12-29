<?php
$conn = mysqli_connect("localhost", "root", "", "form_kontak_tugaspwd");
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

if (isset($_POST['update'])) {
    $id       = $_POST['id'];
    $nim      = $_POST['fnim'];
    $nama     = $_POST['fnama'];
    $email    = $_POST['femail'];
    $telepon  = $_POST['ftelepon'];
    $pesan    = $_POST['fpesan'];

    $sql = "UPDATE mhs SET
                NIM='$nim',
                Nama='$nama',
                Email='$email',
                Telepon='$telepon',
                Pesan='$pesan'
            WHERE id='$id'";

    if (mysqli_query($conn, $sql)) {
        header("Location: cetak.php");
        exit;
    } else {
        echo "Gagal update data: " . mysqli_error($conn);
    }
}

$id = $_GET['id'];
$sql = "SELECT * FROM mhs WHERE id='$id'";
$qry = mysqli_query($conn, $sql);
$data = mysqli_fetch_assoc($qry);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Data Mahasiswa</title>

<style>
:root {
    --primary: #1b5e20;
    --secondary: #43a047;
    --glass: rgba(255,255,255,0.85);
    --shadow-soft: 0 20px 50px rgba(0,0,0,.25);
    --shadow-strong: 0 35px 80px rgba(0,0,0,.35);
}

* {
    box-sizing: border-box;
    font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
}

body {
    margin: 0;
    min-height: 100vh;
    background:
        radial-gradient(circle at top left, #66bb6a, transparent 45%),
        radial-gradient(circle at bottom right, #a5d6a7, transparent 40%),
        linear-gradient(135deg, var(--primary), var(--secondary));
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px;
}

.form-container {
    background: var(--glass);
    backdrop-filter: blur(12px);
    padding: 36px 45px;
    border-radius: 22px;
    width: 100%;
    max-width: 480px;
    box-shadow: var(--shadow-soft);
    transition: .45s cubic-bezier(.4,0,.2,1);
}

.form-container:hover {
    transform: translateY(-8px);
    box-shadow: var(--shadow-strong);
}

h1 {
    text-align: center;
    margin-bottom: 26px;
    color: var(--primary);
    font-size: 26px;
}

label {
    display: block;
    font-weight: 600;
    margin-bottom: 6px;
    color: #333;
    font-size: 14px;
}

input, textarea {
    width: 100%;
    padding: 12px 14px;
    margin-bottom: 18px;
    border-radius: 10px;
    border: 1px solid rgba(0,0,0,.15);
    font-size: 14px;
    background: rgba(255,255,255,.95);
    transition: .25s ease;
}

textarea {
    min-height: 110px;
    resize: vertical;
}

input:focus, textarea:focus {
    outline: none;
    border-color: var(--secondary);
    box-shadow: 0 0 0 4px rgba(67,160,71,.25);
}

.btn-submit {
    width: 100%;
    padding: 14px;
    border: none;
    border-radius: 40px;
    background: linear-gradient(135deg, #66bb6a, #1b5e20);
    color: white;
    font-size: 16px;
    font-weight: 700;
    cursor: pointer;
    box-shadow: 0 12px 30px rgba(27,94,32,.45);
    transition: .35s ease;
}

.btn-submit:hover {
    transform: translateY(-4px);
    box-shadow: 0 20px 45px rgba(27,94,32,.6);
}

.btn-cancel {
    display: block;
    margin-top: 14px;
    text-align: center;
    color: var(--primary);
    font-weight: 600;
    text-decoration: none;
}

.btn-cancel:hover {
    text-decoration: underline;
}

/* FOOTER */
.footer {
    position: fixed;
    bottom: 16px;
    left: 50%;
    transform: translateX(-50%);
    background: rgba(255,255,255,.75);
    backdrop-filter: blur(10px);
    padding: 10px 22px;
    border-radius: 30px;
    font-size: 13px;
    font-weight: 600;
    color: var(--primary);
    box-shadow: 0 10px 25px rgba(0,0,0,.25);
}
</style>
</head>

<body>

<div class="form-container">
    <h1>Edit Data Mahasiswa</h1>

    <form method="post">
        <input type="hidden" name="id" value="<?= $data['id']; ?>">

        <label>NIM</label>
        <input type="text" name="fnim" value="<?= htmlspecialchars($data['NIM']); ?>" required>

        <label>Nama</label>
        <input type="text" name="fnama" value="<?= htmlspecialchars($data['Nama']); ?>" required>

        <label>Email</label>
        <input type="email" name="femail" value="<?= htmlspecialchars($data['Email']); ?>" required>

        <label>Telepon</label>
        <input type="text" name="ftelepon" value="<?= htmlspecialchars($data['Telepon']); ?>" required>

        <label>Pesan</label>
        <textarea name="fpesan" required><?= htmlspecialchars($data['Pesan']); ?></textarea>

        <button type="submit" name="update" class="btn-submit">Update Data</button>
        <a href="cetak.php" class="btn-cancel">Batal</a>
    </form>
</div>

<div class="footer">
    © 2025 Galih Satrio | A12.2024.07230
</div>

</body>
</html>
