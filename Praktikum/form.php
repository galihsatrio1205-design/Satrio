<?php
session_start();
require 'config.php';

if (!isset($_SESSION["id"])) {
    header("Location: login.php");
    exit;
}

$userName = $_SESSION["name"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Form Mahasiswa</title>

<style>
:root {
    --primary: #0f9b8e;
    --secondary: #1abc9c;
    --accent: #2ecc71;
    --glass: rgba(255,255,255,0.88);
    --shadow-soft: 0 20px 45px rgba(0,0,0,.18);
    --shadow-strong: 0 30px 70px rgba(0,0,0,.28);
}

* {
    box-sizing: border-box;
    font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
}

body {
    margin: 0;
    min-height: 100vh;
    background:
        radial-gradient(circle at top left, #2ecc71, transparent 45%),
        radial-gradient(circle at bottom right, #1abc9c, transparent 45%),
        linear-gradient(135deg, #0f9b8e, #1abc9c);
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px;
}

/* FORM */
.form-container {
    background: var(--glass);
    backdrop-filter: blur(14px);
    padding: 38px 48px;
    border-radius: 24px;
    width: 100%;
    max-width: 540px;
    box-shadow: var(--shadow-soft);
    transition: .45s cubic-bezier(.4,0,.2,1);
}

.form-container:hover {
    transform: translateY(-14px);
    box-shadow: var(--shadow-strong);
}

/* HEADINGS */
h2.welcome {
    text-align: center;
    color: #065f46;
    margin-bottom: 10px;
}

h1 {
    text-align: center;
    color: #0f766e;
    margin-bottom: 30px;
}

/* INPUT */
label {
    font-weight: 600;
    color: #065f46;
    font-size: 14px;
}

input, textarea, select {
    width: 100%;
    padding: 13px 15px;
    margin-bottom: 18px;
    border-radius: 12px;
    border: 1px solid rgba(0,0,0,.15);
    background: rgba(255,255,255,.95);
    transition: .25s ease;
}

textarea {
    min-height: 120px;
    resize: vertical;
}

input:focus, textarea:focus, select:focus {
    outline: none;
    border-color: var(--accent);
    box-shadow: 0 0 0 4px rgba(46,204,113,.25);
}

/* BUTTON */
.btn-submit {
    width: 100%;
    padding: 15px;
    border: none;
    border-radius: 50px;
    background: linear-gradient(135deg, #2ecc71, #0f9b8e);
    color: white;
    font-size: 16px;
    font-weight: 700;
    cursor: pointer;
    box-shadow: 0 14px 35px rgba(15,155,142,.45);
    transition: .35s ease;
}

.btn-submit:hover {
    transform: translateY(-5px);
    box-shadow: 0 22px 50px rgba(15,155,142,.6);
}

/* HAMBURGER */
.hamburger {
    position: fixed;
    top: 25px;
    right: 25px;
    width: 36px;
    height: 26px;
    cursor: pointer;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.hamburger span {
    height: 4px;
    background: #ecfdf5;
    border-radius: 3px;
    transition: .3s;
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

/* MENU */
.nav-menu {
    position: fixed;
    top: 70px;
    right: 25px;
    background: var(--glass);
    padding: 12px 22px;
    border-radius: 14px;
    box-shadow: var(--shadow-soft);
    display: none;
    flex-direction: column;
}

.nav-menu a {
    color: #0f766e;
    font-weight: 600;
    text-decoration: none;
    margin: 8px 0;
}

.nav-menu a:hover {
    color: #e74c3c;
}

/* FOOTER */
.footer {
    position: fixed;
    bottom: 16px;
    left: 50%;
    transform: translateX(-50%);
    background: rgba(255,255,255,.8);
    padding: 10px 22px;
    border-radius: 30px;
    font-size: 13px;
    font-weight: 600;
    color: #0f766e;
    box-shadow: 0 10px 25px rgba(0,0,0,.25);
}
</style>
</head>

<body>

<div class="hamburger" id="hamburger" onclick="toggleMenu()">
    <span></span><span></span><span></span>
</div>

<div class="nav-menu" id="navMenu">
    <a href="logout.php">Logout</a>
</div>

<div class="form-container">
    <h2 class="welcome">Welcome, <?= htmlspecialchars($userName); ?> 👋</h2>
    <h1>Contact Form Mahasiswa</h1>

    <form action="simpan.php" method="post">
        <label>NIM</label>
        <input type="text" name="fnim" required>

        <label>Nama</label>
        <input type="text" name="fnama" required>

        <label>Email</label>
        <input type="email" name="femail" required>

        <label>Negara</label>
        <select id="country" onchange="setCode()" required>
            <option value="">Pilih Negara</option>
            <option value="+62">🇮🇩 Indonesia (+62)</option>
            <option value="+60">🇲🇾 Malaysia (+60)</option>
            <option value="+65">🇸🇬 Singapura (+65)</option>
            <option value="+1">🇺🇸 Amerika (+1)</option>
        </select>

        <label>Telepon</label>
        <input type="text" id="telepon" name="ftelepon" required>

        <label>Pesan</label>
        <textarea name="fpesan" required></textarea>

        <button class="btn-submit">Kirim</button>
    </form>
</div>

<div class="footer">
    © 2025 Galih Satrio | A12.2024.07230
</div>

<script>
function setCode() {
    const c = document.getElementById("country");
    const t = document.getElementById("telepon");
    if(c.value !== "") {
        t.value = c.value + " ";
        t.focus();
    }
}

function toggleMenu() {
    document.getElementById("navMenu").style.display =
        document.getElementById("navMenu").style.display === "flex" ? "none" : "flex";
    document.getElementById("hamburger").classList.toggle("active");
}
</script>

</body>
</html>
