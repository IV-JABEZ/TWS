<?php
session_start();
include "includes/db.php";

if (isset($_POST['login'])) {

    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {

        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {

            if ($user['status'] == 'inactive') {
                $error = "Your account has been deactivated by the manager.";
            } else {
                $_SESSION['user_id']        = $user['user_id'];
                $_SESSION['full_name']      = $user['full_name'];
                $_SESSION['role']           = $user['role'];
                $_SESSION['specialization'] = $user['specialization'];

                if ($user['role'] == 'manager') {
                    header("Location: manager/manager_dashboard.php");
                } else {
                    header("Location: employee/employee_dashboard.php");
                }
                exit();
            }

        } else {
            $error = "Invalid password!";
        }

    } else {
        $error = "Email not found!";
    }
}

// ── PULL SESSION DATA FOR REGISTER MODAL ──────────────────────────
$password_errors  = $_SESSION['password_errors']  ?? [];
$register_error   = $_SESSION['register_error']   ?? "";
$register_success = $_SESSION['register_success'] ?? "";
$old_input        = $_SESSION['old_input']         ?? [];

unset(
    $_SESSION['password_errors'],
    $_SESSION['register_error'],
    $_SESSION['register_success'],
    $_SESSION['old_input']
);

$open_modal = (!empty($password_errors) || !empty($register_error)) ? "true" : "false";
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ICAS — Task Management System</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
@import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap');

* { margin:0; padding:0; box-sizing:border-box; }

/* =========================
   BASE
========================= */
body {
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    background: #080d24;
    overflow: hidden;
    font-family: 'Inter', sans-serif;
    position: relative;
}

/* GRID BACKGROUND */
body::before {
    content: "";
    position: fixed;
    inset: 0;
    background:
        linear-gradient(rgba(0,229,255,0.04) 1px, transparent 1px),
        linear-gradient(90deg, rgba(0,229,255,0.04) 1px, transparent 1px);
    background-size: 55px 55px;
    animation: gridMove 25s linear infinite;
    z-index: 0;
}

@keyframes gridMove {
    0%   { transform: translate(0, 0); }
    100% { transform: translate(-55px, -55px); }
}

/* GLOW ORBS */
body::after {
    content: "";
    position: fixed;
    width: 600px;
    height: 600px;
    background: radial-gradient(circle, rgba(0,229,255,0.06) 0%, transparent 70%);
    top: -100px;
    right: -100px;
    z-index: 0;
    pointer-events: none;
}

/* =========================
   TOP BAR
========================= */
.top-bar {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    padding: 14px 40px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: rgba(8,13,36,0.8);
    backdrop-filter: blur(12px);
    border-bottom: 1px solid rgba(0,229,255,0.08);
    z-index: 10;
}

.top-bar-logo {
    font-family: 'Orbitron', sans-serif;
    color: #00e5ff;
    font-size: 14px;
    letter-spacing: 2px;
    font-weight: 700;
}

.top-bar-right {
    font-size: 12px;
    color: rgba(255,255,255,0.3);
    letter-spacing: 1px;
}

/* =========================
   MAIN CONTAINER
========================= */
.container {
    width: 100%;
    max-width: 1100px;
    padding: 0 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 60px;
    position: relative;
    z-index: 1;
}

/* =========================
   LEFT SIDE
========================= */
.left {
    flex: 1;
    color: white;
}

.left-tag {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(0,229,255,0.08);
    border: 1px solid rgba(0,229,255,0.2);
    color: #00e5ff;
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 1px;
    text-transform: uppercase;
    margin-bottom: 20px;
}

.left h1 {
    font-family: 'Orbitron', sans-serif;
    font-size: 36px;
    line-height: 1.3;
    letter-spacing: 1px;
    color: white;
    margin-bottom: 16px;
}

.left h1 span {
    color: #00e5ff;
}

.left p {
    color: rgba(255,255,255,0.45);
    font-size: 15px;
    line-height: 1.8;
    max-width: 420px;
    margin-bottom: 32px;
}

/* FEATURE PILLS */
.features {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

.feature-pill {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: rgba(255,255,255,0.04);
    border: 1px solid rgba(255,255,255,0.08);
    color: rgba(255,255,255,0.5);
    padding: 7px 14px;
    border-radius: 20px;
    font-size: 12px;
    transition: all 0.2s;
}

.feature-pill i {
    color: #00e5ff;
    font-size: 11px;
}

.feature-pill:hover {
    border-color: rgba(0,229,255,0.25);
    color: rgba(255,255,255,0.8);
    background: rgba(0,229,255,0.05);
}

/* =========================
   LOGIN BOX
========================= */
.box {
    width: 400px;
    flex-shrink: 0;
    background: rgba(255,255,255,0.04);
    backdrop-filter: blur(20px);
    padding: 40px;
    border-radius: 20px;
    border: 1px solid rgba(0,229,255,0.12);
    box-shadow:
        0 0 40px rgba(0,0,0,0.4),
        inset 0 1px 0 rgba(255,255,255,0.05);
    color: white;
}

/* BOX HEADER */
.box-header {
    text-align: center;
    margin-bottom: 28px;
}

.box-icon {
    width: 52px;
    height: 52px;
    border-radius: 14px;
    background: rgba(0,229,255,0.12);
    border: 1px solid rgba(0,229,255,0.25);
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 14px;
    font-size: 20px;
    color: #00e5ff;
}

.box h2 {
    font-family: 'Orbitron', sans-serif;
    font-size: 20px;
    color: white;
    margin-bottom: 4px;
    letter-spacing: 1px;
}

.box-subtitle {
    font-size: 12px;
    color: rgba(255,255,255,0.3);
}

/* DIVIDER */
.box-divider {
    height: 1px;
    background: rgba(0,229,255,0.08);
    margin: 0 0 24px;
}

/* ERROR / SUCCESS */
.alert-box {
    padding: 11px 14px;
    border-radius: 10px;
    margin-bottom: 16px;
    font-size: 13px;
    display: flex;
    align-items: center;
    gap: 9px;
}

.alert-error {
    background: rgba(255,71,87,0.1);
    border: 1px solid rgba(255,71,87,0.25);
    color: #ff6b6b;
}

.alert-success {
    background: rgba(0,230,118,0.1);
    border: 1px solid rgba(0,230,118,0.25);
    color: #00e676;
}

/* FORM FIELDS */
.field-group {
    margin-bottom: 14px;
}

.field-label {
    font-size: 11px;
    color: rgba(255,255,255,0.4);
    text-transform: uppercase;
    letter-spacing: 0.8px;
    margin-bottom: 6px;
    display: flex;
    align-items: center;
    gap: 6px;
}

.field-label i { color: rgba(0,229,255,0.5); font-size: 11px; }

.field-input {
    width: 100%;
    padding: 12px 14px;
    border-radius: 10px;
    border: 1px solid rgba(0,229,255,0.15);
    background: rgba(255,255,255,0.05);
    color: white;
    font-size: 14px;
    font-family: 'Inter', sans-serif;
    outline: none;
    transition: all 0.2s;
    box-sizing: border-box;
}

.field-input:focus {
    border-color: #00e5ff;
    background: rgba(0,229,255,0.06);
    box-shadow: 0 0 12px rgba(0,229,255,0.12);
}

.field-input::placeholder { color: rgba(255,255,255,0.2); }

/* LOGIN BUTTON */
.login-btn {
    width: 100%;
    padding: 13px;
    border: none;
    border-radius: 10px;
    background: linear-gradient(135deg, #00e5ff, #0072ff);
    color: black;
    font-weight: 700;
    font-size: 14px;
    cursor: pointer;
    letter-spacing: 0.5px;
    transition: all 0.2s;
    box-shadow: 0 4px 20px rgba(0,229,255,0.2);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    margin-top: 6px;
}

.login-btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 28px rgba(0,229,255,0.35);
}

.login-btn:active { transform: translateY(0); }

/* CREATE ACCOUNT LINK */
.create-link {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    margin-top: 18px;
    color: rgba(255,255,255,0.35);
    font-size: 13px;
    text-decoration: none;
}

.create-link a {
    color: #00e5ff;
    font-weight: 600;
    font-size: 13px;
    text-decoration: none;
    display: inline;
    margin: 0;
    transition: opacity 0.2s;
}

.create-link a:hover { opacity: 0.75; text-decoration: underline; }

/* =========================
   FLOATING NODES
========================= */
.node {
    position: fixed;
    width: 8px;
    height: 8px;
    background: #00e5ff;
    border-radius: 50%;
    box-shadow: 0 0 12px rgba(0,229,255,0.6);
    animation: floatNode 6s ease-in-out infinite;
    z-index: 0;
}

@keyframes floatNode {
    0%, 100% { transform: translateY(0); }
    50%       { transform: translateY(-28px); }
}

/* =========================
   REGISTER MODAL
========================= */
.modal {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 1000;
    background: rgba(0,0,0,0.82);
    backdrop-filter: blur(4px);
    overflow-y: auto;
    align-items: center;
    justify-content: center;
}

.modal.open { display: flex; }

.modal-card {
    background: rgba(10,15,44,0.97);
    border: 1px solid rgba(0,229,255,0.15);
    border-radius: 20px;
    padding: 36px;
    width: 90%;
    max-width: 440px;
    color: white;
    box-shadow: 0 20px 60px rgba(0,0,0,0.6);
    position: relative;
    margin: auto;
}

.modal-header {
    text-align: center;
    margin-bottom: 24px;
}

.modal-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    background: rgba(0,229,255,0.1);
    border: 1px solid rgba(0,229,255,0.2);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    color: #00e5ff;
    margin: 0 auto 12px;
}

.modal-header h2 {
    font-family: 'Orbitron', sans-serif;
    font-size: 17px;
    color: white;
    letter-spacing: 1px;
    margin-bottom: 4px;
}

.modal-header p {
    font-size: 12px;
    color: rgba(255,255,255,0.3);
}

.modal-divider {
    height: 1px;
    background: rgba(0,229,255,0.08);
    margin: 0 0 22px;
}

/* MODAL CLOSE */
.modal-close {
    position: absolute;
    top: 16px; right: 20px;
    font-size: 22px;
    cursor: pointer;
    color: rgba(0,229,255,0.5);
    background: none;
    border: none;
    line-height: 1;
    transition: color 0.2s;
    padding: 0;
    width: auto;
}

.modal-close:hover { color: #00e5ff; }

/* MODAL INPUTS */
.modal-field { margin-bottom: 14px; }

.modal-label {
    font-size: 11px;
    color: rgba(255,255,255,0.4);
    text-transform: uppercase;
    letter-spacing: 0.8px;
    margin-bottom: 6px;
    display: flex;
    align-items: center;
    gap: 6px;
}

.modal-label i { color: rgba(0,229,255,0.5); font-size: 11px; }

.modal-input {
    width: 100%;
    padding: 11px 13px;
    border-radius: 9px;
    border: 1px solid rgba(0,229,255,0.15);
    background: rgba(255,255,255,0.05);
    color: white;
    font-size: 13px;
    font-family: 'Inter', sans-serif;
    outline: none;
    transition: all 0.2s;
    box-sizing: border-box;
}

.modal-input:focus {
    border-color: #00e5ff;
    background: rgba(0,229,255,0.06);
    box-shadow: 0 0 10px rgba(0,229,255,0.12);
}

.modal-input::placeholder { color: rgba(255,255,255,0.2); }

.modal-input.input-error { border-color: rgba(255,82,82,0.6); }

.modal-select {
    width: 100%;
    padding: 11px 13px;
    border-radius: 9px;
    border: 1px solid rgba(0,229,255,0.15);
    background: rgba(255,255,255,0.05);
    color: white;
    font-size: 13px;
    font-family: 'Inter', sans-serif;
    outline: none;
    transition: all 0.2s;
    box-sizing: border-box;
    cursor: pointer;
}

.modal-select option { background: #0a0f2c; color: white; }

.modal-select:focus {
    border-color: #00e5ff;
    background: rgba(0,229,255,0.06);
}

/* PASSWORD ERROR BOX */
.password-error-box {
    background: rgba(255,82,82,0.08);
    border: 1px solid rgba(255,82,82,0.3);
    border-radius: 8px;
    padding: 10px 14px;
    margin-top: 6px;
}

.password-error-box p {
    color: #ff5252;
    font-size: 11px;
    font-weight: 600;
    margin-bottom: 5px;
    display: flex;
    align-items: center;
    gap: 5px;
}

.password-error-box ul {
    margin: 0;
    padding-left: 16px;
}

.password-error-box ul li {
    color: #ff8a80;
    font-size: 11px;
    line-height: 1.8;
}

/* PASSWORD HINT */
.password-hint {
    font-size: 11px;
    color: rgba(255,255,255,0.25);
    margin-top: 5px;
    padding-left: 2px;
    line-height: 1.6;
    display: flex;
    align-items: flex-start;
    gap: 5px;
}

.password-hint i { margin-top: 2px; color: rgba(0,229,255,0.3); }

/* REGISTER BUTTON */
.register-btn {
    width: 100%;
    padding: 13px;
    border: none;
    border-radius: 10px;
    background: linear-gradient(135deg, #00e5ff, #0072ff);
    color: black;
    font-weight: 700;
    font-size: 14px;
    cursor: pointer;
    letter-spacing: 0.5px;
    transition: all 0.2s;
    box-shadow: 0 4px 20px rgba(0,229,255,0.15);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    margin-top: 6px;
}

.register-btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 28px rgba(0,229,255,0.3);
}

/* =========================
   BOTTOM BAR
========================= */
.bottom-bar {
    position: fixed;
    bottom: 0; left: 0; right: 0;
    padding: 12px 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    font-size: 11px;
    color: rgba(255,255,255,0.15);
    border-top: 1px solid rgba(255,255,255,0.04);
    z-index: 10;
}
</style>
</head>

<body>

<!-- TOP BAR -->
<div class="top-bar">
    <div class="top-bar-logo">
        ⚡ TASK WAVE SYSTEM
    </div>
    <div class="top-bar-right">
        ICAS &nbsp;·&nbsp; INABANGA COLLEGE OF ARTS AND SCIENCES
    </div>
</div>

<!-- FLOATING NODES -->
<div class="node" style="top:22%; left:8%;  animation-delay:0s;"></div>
<div class="node" style="top:68%; left:18%; animation-delay:1s;"></div>
<div class="node" style="top:35%; left:78%; animation-delay:2s;"></div>
<div class="node" style="top:72%; left:65%; animation-delay:3s;"></div>
<div class="node" style="top:15%; left:55%; animation-delay:1.5s;"></div>
<div class="node" style="top:55%; left:40%; animation-delay:0.5s;"></div>

<!-- MAIN CONTAINER -->
<div class="container">

    <!-- LEFT — HERO -->
    <div class="left">

        <div class="left-tag">
            <i class="fa-solid fa-bolt"></i>
            Task Management System
        </div>

        <h1>
            Manage Tasks<br>
            with <span>Precision</span>
        </h1>

        <p>
            A powerful platform for managers and employees to assign,
            track, and complete tasks with real-time workflow visibility.
        </p>

        <div class="features">
            <div class="feature-pill">
                <i class="fa-solid fa-circle-check"></i> Task Assignment
            </div>
            <div class="feature-pill">
                <i class="fa-solid fa-chart-line"></i> Progress Tracking
            </div>
            <div class="feature-pill">
                <i class="fa-solid fa-flag"></i> Priority Levels
            </div>
            <div class="feature-pill">
                <i class="fa-solid fa-users"></i> Team Management
            </div>
            <div class="feature-pill">
                <i class="fa-solid fa-paperclip"></i> File Attachments
            </div>
        </div>

    </div>

    <!-- RIGHT — LOGIN BOX -->
    <div class="box">

        <div class="box-header">
            <div class="box-icon">
                <i class="fa-solid fa-lock"></i>
            </div>
            <h2>Welcome Back</h2>
            <p class="box-subtitle">Sign in to your account</p>
        </div>

        <div class="box-divider"></div>

        <?php if (isset($error)): ?>
            <div class="alert-box alert-error">
                <i class="fa-solid fa-circle-xmark"></i>
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($register_success)): ?>
            <div class="alert-box alert-success">
                <i class="fa-solid fa-circle-check"></i>
                <?= htmlspecialchars($register_success) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="index.php">

            <div class="field-group">
                <div class="field-label">
                    <i class="fa-solid fa-envelope"></i> Email Address
                </div>
                <input class="field-input" type="email" name="email"
                       placeholder="Enter your email" required>
            </div>

            <div class="field-group">
                <div class="field-label">
                    <i class="fa-solid fa-lock"></i> Password
                </div>
                <input class="field-input" type="password" name="password"
                       placeholder="Enter your password" required>
            </div>

            <button type="submit" name="login" class="login-btn">
                <i class="fa-solid fa-right-to-bracket"></i>
                Sign In
            </button>

        </form>

        <div class="create-link">
            Don't have an account?
            <a href="#" onclick="openModal()">Create Account</a>
        </div>

    </div>

</div>

<!-- REGISTER MODAL -->
<div id="registerModal" class="modal">
    <div class="modal-card">

        <button class="modal-close" onclick="closeModal()">&times;</button>

        <div class="modal-header">
            <div class="modal-icon">
                <i class="fa-solid fa-user-plus"></i>
            </div>
            <h2>Create Account</h2>
            <p>Fill in your details to get started</p>
        </div>

        <div class="modal-divider"></div>

        <?php if (!empty($register_error)): ?>
            <div class="alert-box alert-error" style="margin-bottom:16px;">
                <i class="fa-solid fa-circle-xmark"></i>
                <?= htmlspecialchars($register_error) ?>
            </div>
        <?php endif; ?>

        <form autocomplete="off" method="POST" action="register.php">

            <!-- FULL NAME -->
            <div class="modal-field">
                <div class="modal-label">
                    <i class="fa-solid fa-user"></i> Full Name
                </div>
                <input class="modal-input" type="text" name="full_name"
                       placeholder="Enter your full name" required
                       value="<?= htmlspecialchars($old_input['full_name'] ?? '') ?>">
            </div>

            <!-- EMAIL -->
            <div class="modal-field">
                <div class="modal-label">
                    <i class="fa-solid fa-envelope"></i> Email Address
                </div>
                <input class="modal-input" type="email" name="email"
                       placeholder="Enter your email" required
                       value="<?= htmlspecialchars($old_input['email'] ?? '') ?>">
            </div>

            <!-- PASSWORD -->
            <div class="modal-field">
                <div class="modal-label">
                    <i class="fa-solid fa-lock"></i> Password
                </div>
                <input class="modal-input <?= !empty($password_errors) ? 'input-error' : '' ?>"
                       type="password" name="password"
                       placeholder="Create a strong password" required>

                <?php if (!empty($password_errors)): ?>
                    <div class="password-error-box">
                        <p><i class="fa-solid fa-triangle-exclamation"></i> Password must include:</p>
                        <ul>
                            <?php foreach ($password_errors as $err): ?>
                                <li><?= htmlspecialchars($err) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php else: ?>
                    <div class="password-hint">
                        <i class="fa-solid fa-circle-info"></i>
                        8+ chars, uppercase, lowercase, number & special character.
                    </div>
                <?php endif; ?>
            </div>

            <!-- ROLE -->
            <div class="modal-field">
                <div class="modal-label">
                    <i class="fa-solid fa-id-badge"></i> Role
                </div>
                <select class="modal-select" name="role" required>
                    <option value="">— Select your role —</option>
                    <option value="manager"
                        <?= ($old_input['role'] ?? '') == 'manager'  ? 'selected' : '' ?>>
                        Manager
                    </option>
                    <option value="employee"
                        <?= ($old_input['role'] ?? '') == 'employee' ? 'selected' : '' ?>>
                        Employee
                    </option>
                </select>
            </div>

            <!-- SPECIALIZATION -->
            <div class="modal-field">
                <div class="modal-label">
                    <i class="fa-solid fa-star"></i> Specialization
                    <span style="color:rgba(255,255,255,0.2); font-weight:400;
                                 text-transform:none; letter-spacing:0;">(optional)</span>
                </div>
                <input class="modal-input" type="text" name="specialization"
                       placeholder="e.g. Web Developer, Designer..."
                       value="<?= htmlspecialchars($old_input['specialization'] ?? '') ?>">
            </div>

            <button type="submit" name="register" class="register-btn">
                <i class="fa-solid fa-user-plus"></i>
                Create Account
            </button>

        </form>

    </div>
</div>

<!-- BOTTOM BAR -->
<div class="bottom-bar">
    <i class="fa-solid fa-shield-halved" style="color:rgba(0,229,255,0.3);"></i>
    &copy; <?= date('Y') ?> Inabanga College of Arts and Sciences — Task Wave System
</div>

<script>
var openOnLoad = <?= $open_modal ?>;

function openModal() {
    var modal = document.getElementById('registerModal');
    modal.classList.add('open');
}

function closeModal() {
    var modal = document.getElementById('registerModal');
    modal.classList.remove('open');
}

window.onclick = function(event) {
    var modal = document.getElementById('registerModal');
    if (event.target == modal) closeModal();
}

if (openOnLoad) openModal();
</script>

</body>
</html>