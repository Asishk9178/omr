<?php
require_once('config.php');
session_start();

// If admin already logged in, go to panel
if(isset($_SESSION['admin']) && $_SESSION['admin'] === true){
    header("Location: admin_panel.php");
    exit();
}

$error = "";

if(isset($_POST['admin_login'])){
    $username = trim($_POST['username']);
    $password = sha1($_POST['password']);

    $stmt = $db->prepare("SELECT * FROM admin WHERE username = ? LIMIT 1");
    $stmt->execute([$username]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if($admin && $admin['password'] === $password){
        $_SESSION['admin'] = true;
        $_SESSION['admin_username'] = $admin['username'];
        header("Location: admin_panel.php");
        exit();
    } else {
        $error = "Invalid username or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #1a1a2e, #16213e, #0f3460);
            font-family: Arial, sans-serif;
        }
        .admin-box {
            width: 420px;
            background: white;
            padding: 45px;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.4);
        }
        .admin-box h1 {
            text-align: center;
            font-weight: bold;
            color: #1a1a2e;
            margin-bottom: 5px;
        }
        .subtitle {
            text-align: center;
            color: gray;
            margin-bottom: 25px;
            font-size: 14px;
        }
        .admin-badge {
            display: block;
            text-align: center;
            background: #1a1a2e;
            color: white;
            padding: 6px 20px;
            border-radius: 20px;
            font-size: 12px;
            width: fit-content;
            margin: 0 auto 20px auto;
            letter-spacing: 2px;
        }
        .form-control {
            border-radius: 12px;
            padding: 12px;
            margin-bottom: 15px;
        }
        .btn-admin {
            width: 100%;
            border-radius: 12px;
            padding: 12px;
            font-weight: bold;
            font-size: 16px;
            background: #1a1a2e;
            border: none;
            color: white;
        }
        .btn-admin:hover {
            background: #0f3460;
            color: white;
        }
    </style>
</head>
<body>
<div class="admin-box">
    <span class="admin-badge">🔒 ADMIN ONLY</span>
    <h1>Admin Login</h1>
    <p class="subtitle">Quiz Management Panel</p>

    <?php if($error): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form action="admin_login.php" method="post">
        <input class="form-control" type="text" name="username"
               placeholder="Admin Username" required
               value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">

        <input class="form-control" type="password" name="password"
               placeholder="Admin Password" required>

        <button class="btn btn-admin" type="submit" name="admin_login">
            Login to Panel
        </button>
    </form>

    <div style="text-align:center; margin-top:15px;">
        <a href="index.php" style="color:gray; font-size:13px;">← Back to Student Login</a>
    </div>
</div>
</body>
</html>