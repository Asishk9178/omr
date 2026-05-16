<?php
require_once('config.php');
session_start();

// Redirect logic
if(isset($_SESSION['user-details'])){ header("Location: question.html"); exit(); }
if(isset($_SESSION['admin'])){ header("Location: admin_panel.php"); exit(); }

$error_message = "";
$constant_admin_user = "ASISH BOSS";
$constant_admin_pass = "AK45";

if(isset($_POST['login_btn'])){
    $username_input = trim($_POST['username']);
    $password_input = $_POST['password']; 
    $role           = $_POST['role'];

    if($role === "admin"){
        if($username_input === $constant_admin_user && $password_input === $constant_admin_pass){
            $_SESSION['admin'] = true;
            $_SESSION['admin_username'] = $constant_admin_user;
            header("Location: admin_panel.php");
            exit();
        } else { $error_message = "Invalid Admin credentials."; }
    } else {
        $hashed_pass = sha1($password_input);
        $stmt = $db->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$username_input]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if($row && $row['password'] === $hashed_pass){
            $_SESSION['user-details'] = true;
            $_SESSION['user_id'] = $row['id'];
            header("Location: question.html");
            exit();
        } else { $error_message = "Invalid Student credentials."; }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduQuiz | Assessment Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #4e54c8;
            --secondary-color: #8f94fb;
            --dark-bg: #1a1a2e;
        }

        body {
            background: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            overflow-x: hidden;
        }

        /* Modern Navbar */
        .navbar {
            background: white;
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
            padding: 8px 0; /* Slightly tighter padding for better logo fit */
        }
        
        .navbar-brand {
            font-weight: 800;
            color: var(--primary-color) !important;
            font-size: 26px;
            display: flex;
            align-items: center;
            gap: 15px; /* Space between logo and text */
            padding-left: 0;
        }
        
        /* Fixed Logo Size and Position */
        .brand-logo {
            height: 60px; /* Increased size for better visibility */
            width: auto;
            border-radius: 4px;
            object-fit: contain;
        }

        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            min-height: 90vh;
            display: flex;
            align-items: center;
            color: white;
            padding: 60px 0;
        }

        .hero-text h1 {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 20px;
        }

        .hero-text p {
            font-size: 1.2rem;
            opacity: 0.9;
            margin-bottom: 30px;
        }

        .login-card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            color: #333;
        }

        .login-card h2 {
            font-weight: 700;
            color: var(--dark-bg);
            text-align: center;
            margin-bottom: 25px;
        }

        .form-control, .form-select {
            border-radius: 10px;
            padding: 12px 15px;
            border: 1px solid #ddd;
            margin-bottom: 15px;
        }

        .btn-login {
            background: var(--primary-color);
            color: white;
            border: none;
            padding: 12px;
            border-radius: 10px;
            width: 100%;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s;
        }

        .btn-login:hover {
            background: var(--dark-bg);
            transform: translateY(-2px);
            color: white;
        }

        .signup-text {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
            color: #666;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        .feature-item i {
            font-size: 24px;
            color: #fff;
            background: rgba(255,255,255,0.2);
            padding: 10px;
            border-radius: 10px;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid px-4"> <a class="navbar-brand" href="#">
                <img src="https://assets.unlayer.com/projects/0/1778884981631-1000121227.jpg" alt="Logo" class="brand-logo">
                <span>EDUQUIZ</span>
            </a>
            <div class="ms-auto">
                <span class="text-muted d-none d-md-inline fw-semibold">Support: help@eduquiz.com</span>
            </div>
        </div>
    </nav>

    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7 hero-text mb-5 mb-lg-0">
                    <h1>Master Your Skills With Real-Time Exams</h1>
                    <p>Access our high-performance OMR testing system. Track your progress, get instant feedback, and achieve your academic goals.</p>
                    
                    <div class="features-grid mt-5">
                        <div class="feature-item">
                            <i class="fas fa-check-circle"></i>
                            <span>Instant automated scoring and result analytics.</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-shield-alt"></i>
                            <span>Secure student-admin role management.</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-clock"></i>
                            <span>Timed assessments for real-world preparation.</span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5 col-md-8 mx-auto">
                    <div class="login-card">
                        <h2>Login Portal</h2>
                        
                        <?php if($error_message): ?>
                            <div class="alert alert-danger py-2" role="alert">
                                <i class="fas fa-exclamation-circle me-2"></i> <?php echo htmlspecialchars($error_message); ?>
                            </div>
                        <?php endif; ?>

                        <form action="index.php" method="post">
                            <div class="mb-3">
                                <label class="form-label text-muted small fw-bold">Access Level</label>
                                <select class="form-select" name="role" required>
                                    <option value="student">Student Portal</option>
                                    <option value="admin">Administrator</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label text-muted small fw-bold">Username or Email</label>
                                <input class="form-control" type="text" name="username" 
                                       placeholder="example@mail.com" required
                                       value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
                            </div>

                            <div class="mb-3">
                                <label class="form-label text-muted small fw-bold">Password</label>
                                <input class="form-control" type="password" name="password" 
                                       placeholder="••••••••" required>
                            </div>

                            <button class="btn btn-login shadow-sm" type="submit" name="login_btn">
                                SIGN IN <i class="fas fa-arrow-right ms-2"></i>
                            </button>

                            <div class="signup-text">
                                Not registered yet? <a href="registration.php" class="text-primary fw-bold text-decoration-none">Create Student Account</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="py-4 text-center border-top bg-white">
        <div class="container">
            <p class="text-muted small mb-0">&copy; 2026 EduQuiz Management System. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>