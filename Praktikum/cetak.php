<?php
$conn = mysqli_connect("localhost", "root", "", "form_kontak_tugaspwd");
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$sql = "SELECT * FROM mhs ORDER BY NIM ASC";
$qry = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Mahasiswa</title>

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
    padding: 40px 20px;
}

.container {
    width: 100%;
    max-width: 1200px;
    background: var(--glass);
    backdrop-filter: blur(15px);
    padding: 40px;
    border-radius: 20px;
    box-shadow: var(--shadow-soft);
    transition: 0.4s ease;
}

.container:hover {
    transform: translateY(-6px);
    box-shadow: var(--shadow-strong);
}

h2 {
    text-align: center;
    color: var(--primary);
    margin-bottom: 30px;
    font-size: 28px;
}

table {
    width: 100%;
    border-collapse: collapse;
    border-radius: 14px;
    overflow: hidden;
    background: rgba(255,255,255,0.95);
    box-shadow: 0 10px 30px rgba(0,0,0,.1);
}

thead {
    background: linear-gradient(135deg, #66bb6a, #1b5e20);
    color: white;
}

th, td {
    padding: 14px 12px;
    font-size: 14px;
}

th {
    text-transform: uppercase;
    font-size: 12px;
}

tbody tr {
    transition: 0.25s ease;
}

tbody tr:hover {
    background: #e8f5e9;
    transform: scale(1.01);
}

.btn-edit {
    padding: 7px 16px;
    border-radius: 30px;
    background: linear-gradient(135deg, #66bb6a, #1b5e20);
    color: #fff;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    box-shadow: 0 8px 20px rgba(27,94,32,.45);
    transition: 0.3s ease;
}

.btn-edit:hover {
    transform: translateY(-2px);
    box-shadow: 0 14px 35px rgba(27,94,32,.65);
}

/* HAMBURGER */
.hamburger {
    position: fixed;
    top: 25px;
    right: 25px;
    width: 35px;
    height: 25px;
    cursor: pointer;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.hamburger span {
    height: 4px;
    background: var(--primary);
    border-radius: 3px;
    transition: 0.3s ease;
}

.hamburger.active span:nth-child(1) {
    transform: rotate(45deg) translate(6px, 6px);
}
.hamburger.active span:nth-child(2) {
    opacity: 0;
}
.hamburger.active span:nth-child(3) {
    transform: rotate(-45deg) translate(6px, -6px);
}

.nav-menu {
    position: fixed;
    top: 70px;
    right: 25px;
    background: var(--glass);
    padding: 10px 20px;
    border-radius: 10px;
    box-shadow: var(--shadow-soft);
    display: none;
    flex-direction: column;
}

.nav-menu a {
    text-decoration: none;
    color: var(--primary);
    font-weight: 600;
    margin: 8px 0;
}

.nav-menu a:hover {
    color: #e53935;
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

<div class="container">
    <h2>Contact Form Data Mahasiswa</h2>

    <div class="hamburger" id="hamburger" onclick="toggleMenu()">
        <span></span>
        <span></span>
        <span></span>
    </div>

    <div class="nav-menu" id="navMenu">
        <a href="logout.php">Logout</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>NIM</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Telepon</th>
                <th>Pesan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($data = mysqli_fetch_assoc($qry)) { ?>
            <tr>
                <td><?= htmlspecialchars($data['NIM']); ?></td>
                <td><?= htmlspecialchars($data['Nama']); ?></td>
                <td><?= htmlspecialchars($data['Email']); ?></td>
                <td><?= htmlspecialchars($data['Telepon']); ?></td>
                <td><?= htmlspecialchars($data['Pesan']); ?></td>
                <td>
                    <a class="btn-edit" href="formedit.php?id=<?= $data['id']; ?>">Edit</a>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>

<div class="footer">
    © 2025 Galih Satrio | A12.2024.07230
</div>

<script>
function toggleMenu() {
    const menu = document.getElementById("navMenu");
    const hamburger = document.getElementById("hamburger");
    menu.style.display = menu.style.display === "flex" ? "none" : "flex";
    hamburger.classList.toggle("active");
}
</script>

</body>
</html>
