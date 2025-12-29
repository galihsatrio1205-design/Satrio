<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require 'config.php';

if (isset($_SESSION["id"])) {
    header("Location: form.php");
    exit;
}

if (isset($_POST["submit"])) {
    $usernameemail = mysqli_real_escape_string($conn, $_POST["usernameemail"]);
    $password = $_POST["password"];

    $query  = "SELECT * FROM tb_user 
               WHERE username = '$usernameemail' 
               OR email = '$usernameemail'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        if ($password === $row["password"]) {
            $_SESSION["id"]   = $row["id"];
            $_SESSION["name"] = $row["name"];
            header("Location: form.php");
            exit;
        } else {
            echo "<script>alert('Password salah');</script>";
        }
    } else {
        echo "<script>alert('User belum terdaftar');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>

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

/* FORM CARD */
.form-container {
    background: var(--glass);
    backdrop-filter: blur(14px);
    padding: 38px 48px;
    border-radius: 24px;
    width: 100%;
    max-width: 420px;
    box-shadow: var(--shadow-soft);
    transition: .45s cubic-bezier(.4,0,.2,1);
}

.form-container:hover {
    transform: translateY(-14px);
    box-shadow: var(--shadow-strong);
}

/* HEADING */
h1 {
    text-align: center;
    margin-bottom: 28px;
    font-size: 26px;
    color: #0f766e;
}

/* INPUT */
label {
    display: block;
    margin-bottom: 6px;
    font-weight: 600;
    font-size: 14px;
    color: #065f46;
}

input {
    width: 100%;
    padding: 13px 15px;
    margin-bottom: 18px;
    border-radius: 12px;
    border: 1px solid rgba(0,0,0,.15);
    background: rgba(255,255,255,.95);
    transition: .25s ease;
}

input:focus {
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

/* REGISTER LINK */
.register-link {
    text-align: center;
    margin-top: 15px;
}

.register-link a {
    color: #0f766e;
    font-weight: 600;
    text-decoration: none;
}

.register-link a:hover {
    text-decoration: underline;
}

/* FOOTER */
.footer {
    position: fixed;
    bottom: 16px;
    left: 50%;
    transform: translateX(-50%);
    background: rgba(255,255,255,.8);
    backdrop-filter: blur(10px);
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

<div class="form-container">
    <h1>Login</h1>

    <form method="post">
        <label>Username atau Email</label>
        <input type="text" name="usernameemail" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit" name="submit" class="btn-submit">Login</button>
    </form>

    <div class="register-link">
        Belum punya akun? <a href="registration.php">Registrasi</a>
    </div>
</div>

<div class="footer">
    © 2025 Galih Satrio | A12.2024.0730
</div>

</body>
</html>
