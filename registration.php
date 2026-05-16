<?php
require_once('config.php');

$success_message = "";
$error_message   = "";

if(isset($_POST['create'])){

    $firstname   = trim($_POST['firstname']);
    $lastname    = trim($_POST['lastname']);
    $email       = trim($_POST['email']);
    $phonenumber = trim($_POST['phonenumber']);
    $password    = $_POST['password'];

    // Server-side validation
    if(empty($firstname) || empty($lastname) || empty($email) || empty($phonenumber) || empty($password)){
        $error_message = "All fields are required.";
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $error_message = "Invalid email format.";
    } elseif(strlen($password) < 6){
        $error_message = "Password must be at least 6 characters.";
    } else {
        // Check for duplicate email
        $check = $db->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
        $check->execute([$email]);
        if($check->fetch()){
            $error_message = "An account with this email already exists.";
        } else {
            $hashed_password = sha1($password);
            $sql    = "INSERT INTO users (firstname, lastname, email, phonenumber, password) VALUES(?,?,?,?,?)";
            $stmt   = $db->prepare($sql);
            $result = $stmt->execute([$firstname, $lastname, $email, $phonenumber, $hashed_password]);

            if($result){
                $success_message = "Account created successfully! Redirecting to login...";
            } else {
                $error_message = "Something went wrong. Please try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sign Up | PHP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body{
            margin:0;
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background: linear-gradient(135deg,#667eea,#764ba2);
            font-family: Arial, sans-serif;
        }
        .signup-box{
            width:450px;
            background:white;
            padding:40px;
            border-radius:20px;
            box-shadow:0 10px 30px rgba(0,0,0,0.2);
        }
        h1{ text-align:center; font-weight:bold; }
        .subtitle{ text-align:center; color:gray; margin-bottom:25px; }
        .form-control{ margin-bottom:15px; border-radius:12px; padding:12px; }
        .btn-signup{ width:100%; border-radius:12px; padding:12px; font-weight:bold; }
        .signin-link{ text-align:center; margin-top:20px; }
    </style>
</head>
<body>
<div class="signup-box">

    <h1>Sign Up</h1>
    <p class="subtitle">Create your new account</p>

    <?php if($error_message): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error_message); ?></div>
    <?php endif; ?>

    <?php if($success_message): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success_message); ?></div>
        <script>setTimeout(function(){ window.location.href='index.php'; }, 2000);</script>
    <?php endif; ?>

    <form action="registration.php" method="post">

        <input class="form-control" type="text" name="firstname" placeholder="First Name"
               value="<?php echo isset($_POST['firstname']) ? htmlspecialchars($_POST['firstname']) : ''; ?>" required>

        <input class="form-control" type="text" name="lastname" placeholder="Last Name"
               value="<?php echo isset($_POST['lastname']) ? htmlspecialchars($_POST['lastname']) : ''; ?>" required>

        <input class="form-control" type="email" name="email" placeholder="Email Address"
               value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>

        <input class="form-control" type="text" name="phonenumber" placeholder="Phone Number"
               value="<?php echo isset($_POST['phonenumber']) ? htmlspecialchars($_POST['phonenumber']) : ''; ?>" required>

        <input class="form-control" type="password" name="password" placeholder="Create Password (min 6 chars)" required>

        <input class="btn btn-primary btn-signup" type="submit" name="create" value="Create Account">

        <div class="signin-link">
            Already have an account? <a href="index.php">Sign In</a>
        </div>

    </form>
</div>
</body>
</html>