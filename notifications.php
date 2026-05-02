session_start();
include "includes/db.php";

$user_id = $_SESSION['user_id'];

$noti = $conn->query("
SELECT * FROM notifications 
WHERE user_id='$user_id'
ORDER BY created_at DESC
");
?>

<h2>Notifications</h2>

<?php while($n = $noti->fetch_assoc()){ ?>
    <p style="background:rgba(255,255,255,0.1); padding:10px; margin:10px;">
        <?= $n['message'] ?>
    </p>
<?php } ?>