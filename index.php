<?php
session_start();
include "includes/db.php";

        


if (isset($_POST['login'])) {

    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    // ✅ USE PREPARED STATEMENT (SECURITY FIX)
    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {

        $user = $result->fetch_assoc();

        // ✅ VERIFY PASSWORD
        if (password_verify($password, $user['password'])) {

            // 🔴 BLOCK IF ACCOUNT IS INACTIVE
            if ($user['status'] == 'inactive') {
                $error = "Your account has been deactivated by the manager.";
            } else {

                // ✅ CREATE SESSION
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['specialization'] = $user['specialization'];

                // ✅ REDIRECT BASED ON ROLE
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
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Task System Login</title>

<style>
@import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@400;600;700&family=Inter:wght@300;400;600&display=swap');

* {
    margin:0;
    padding:0;
    box-sizing:border-box;
}

/* BACKGROUND */
body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:#0a0f2c;
    overflow:hidden;
    font-family: 'Inter', sans-serif;
}

/* GRID ANIMATION */
body::before{
    content:"";
    position:absolute;
    width:200%;
    height:200%;
    background:
        linear-gradient(rgba(255,255,255,0.05) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,0.05) 1px, transparent 1px);
    background-size:50px 50px;
    animation: move 20s linear infinite;
}

@keyframes move{
    0%{transform:translate(0,0);}
    100%{transform:translate(-50px,-50px);}
}

/* TOP TITLE */
.top-title{
    position:absolute;
    top:20px;
    width:100%;
    text-align:center;
    color:#00e5ff;
    font-size:26px;
    font-family:'Orbitron', sans-serif;
    letter-spacing:3px;
    font-weight:700;
}

/* MAIN CONTAINER */
.container{
    width:90%;
    height:80%;
    display:flex;
    justify-content:space-between;
    align-items:center;
    position:relative;
    z-index:1;
}

/* LEFT SIDE */
.left{
    width:50%;
    color:white;
}

.left h1{
    font-size:44px;
    font-family:'Orbitron', sans-serif;
    letter-spacing:2px;
}

.left p{
    margin-top:15px;
    color:#aaa;
    font-size:18px;
}

/* LOGIN BOX */
.box{
    width:380px;
    background:rgba(255,255,255,0.08);
    backdrop-filter:blur(12px);
    padding:40px;
    border-radius:15px;
    box-shadow:0 0 25px rgba(0,255,255,0.3);
    color:white;
}

/* LOGIN TITLE */
.box h2{
    font-size:28px;
    font-family:'Orbitron', sans-serif;
    margin-bottom:20px;
    text-align:center;
}

/* INPUTS */
input{
    width:100%;
    padding:14px;
    margin:12px 0;
    border:none;
    border-radius:8px;
    outline:none;
    background:rgba(255,255,255,0.1);
    color:white;
    font-size:16px;
}
select{
    width:100%;
    padding:14px;
    margin:12px 0;
    border:none;
    border-radius:8px;
    outline:none;
    background:rgba(255,255,255,0.1);
    color:black;
    font-size:16px;
}


input::placeholder {
    color: #aaa;
}

/* ERROR MESSAGE */
.error {
    background: rgba(255,0,0,0.2);
    border: 1px solid rgba(255,0,0,0.3);
    padding: 10px;
    border-radius: 8px;
    margin: 12px 0;
    color: #ff6b6b;
    text-align: center;
}

/* BUTTON */
button{
    width:100%;
    padding:14px;
    border:none;
    border-radius:8px;
    background:#00e5ff;
    color:black;
    font-weight:bold;
    font-size:16px;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    background:#00bcd4;
    transform:scale(1.03);
}

/* LINK */
a{
    color:#00e5ff;
    font-size:14px;
    display:block;
    margin-top:12px;
    text-align:center;
    text-decoration: none;
}

a:hover {
    text-decoration: underline;
}

/* FLOATING NODES */
.node{
    position:absolute;
    width:10px;
    height:10px;
    background:#00e5ff;
    border-radius:50%;
    box-shadow:0 0 10px #00e5ff;
    animation: float 6s infinite ease-in-out;
}

@keyframes float{
    0%{transform:translateY(0);}
    50%{transform:translateY(-30px);}
    100%{transform:translateY(0);}
}

/* MODAL */
.modal {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.8);
}

.modal-content {
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(12px);
    margin: 10% auto;
    padding: 30px;
    border-radius: 15px;
    width: 90%;
    max-width: 400px;
    color: white;
    box-shadow: 0 0 25px rgba(0,255,255,0.3);
}

.close {
    color: #00e5ff;
    float: right;
    font-size: 28px;
    font-weight: bold;
    cursor: pointer;
}

.close:hover {
    color: white;
}
</style>

</head>

<body>

<div class="top-title">
    INABANGA COLLEGE OF ARTS AND SCIENCES (ICAS)
</div>

<div class="node" style="top:20%; left:10%;"></div>
<div class="node" style="top:70%; left:20%;"></div>
<div class="node" style="top:40%; left:80%;"></div>
<div class="node" style="top:60%; left:60%;"></div>

<div class="container">

    <div class="left">
        <h1>TASK MANAGEMENT SYSTEM (TWS)</h1>
        <p>Advanced Task Management System with real-time workflow and assignment tracking.</p>
    </div>

    <div class="box">

        <h2>Login</h2>

        <?php if (isset($error)): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="index.php">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button name="login">Login</button>
        </form>

        <a href="#" onclick="openModal()">Create Account</a>

    </div>

</div>

<!-- REGISTER MODAL (UNCHANGED) -->
<div id="registerModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">&times;</span>
        <h2 style="font-family:'Orbitron', sans-serif; text-align:center; margin-bottom:20px;">Create Account</h2>
        <form autocomplete="off" method="POST" action="register.php">
            <input type="text" name="full_name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>

            <select name="role" required>
                <option value="">Select Role</option>
                <option value="manager">Manager</option>
                <option value="employee">Employee</option>
            </select>
            <input type="text" name="specialization" placeholder="Specialization (for employees)">

            <button type="submit" name="register">Register</button>
        </form>
    </div>
</div>
            

<script>
function openModal() {
    document.getElementById('registerModal').style.display = 'block';
}

function closeModal() {
    document.getElementById('registerModal').style.display = 'none';
}

window.onclick = function(event) {
    var modal = document.getElementById('registerModal');
    if (event.target == modal) {
        modal.style.display = 'none';
    }
}
</script>

</body>
</html>