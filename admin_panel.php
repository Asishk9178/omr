<?php
require_once('config.php');
session_start();

// Block access if not admin
if(!isset($_SESSION['admin']) || $_SESSION['admin'] !== true){
    header("Location: admin_login.php");
    exit();
}

// Fetch all users
$users_stmt = $db->query("SELECT * FROM users ORDER BY id ASC");
$users = $users_stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch all quiz results with user details
$results_stmt = $db->query("
    SELECT qr.*, u.firstname, u.lastname, u.email, u.phonenumber
    FROM quiz_results qr
    JOIN users u ON qr.user_id = u.id
    ORDER BY qr.attempt_date DESC
");
$results = $results_stmt->fetchAll(PDO::FETCH_ASSOC);

// Stats
$total_users   = count($users);
$total_exams   = count($results);
$avg_score     = $total_exams > 0 ? round(array_sum(array_column($results, 'score')) / $total_exams, 1) : 0;
$perfect_score = count(array_filter($results, fn($r) => $r['score'] == $r['total']));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel | Quiz System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"/>
    <style>
        body {
            background: #f0f2f5;
            font-family: Arial, sans-serif;
        }
        .navbar {
            background: linear-gradient(135deg, #1a1a2e, #0f3460);
            padding: 15px 30px;
        }
        .navbar-brand {
            color: white !important;
            font-size: 22px;
            font-weight: bold;
        }
        .navbar-text {
            color: #aaa !important;
            font-size: 14px;
        }
        .logout-btn {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
        }
        .logout-btn:hover {
            background: #c0392b;
            color: white;
        }
        .stat-card {
            border-radius: 15px;
            padding: 25px;
            color: white;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.15);
        }
        .stat-card h2 {
            font-size: 42px;
            font-weight: bold;
            margin: 0;
        }
        .stat-card p {
            margin: 5px 0 0 0;
            font-size: 15px;
            opacity: 0.9;
        }
        .card-blue   { background: linear-gradient(135deg, #1a73e8, #0d47a1); }
        .card-green  { background: linear-gradient(135deg, #27ae60, #1e8449); }
        .card-orange { background: linear-gradient(135deg, #e67e22, #ca6f1e); }
        .card-purple { background: linear-gradient(135deg, #8e44ad, #6c3483); }
        .section-title {
            font-size: 20px;
            font-weight: bold;
            color: #1a1a2e;
            margin: 30px 0 15px 0;
            border-left: 4px solid #1a73e8;
            padding-left: 12px;
        }
        .table-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.08);
            overflow: hidden;
        }
        table thead {
            background: #1a1a2e;
            color: white;
        }
        table thead th {
            padding: 14px;
            font-weight: 500;
            border: none;
        }
        table tbody td {
            padding: 12px 14px;
            vertical-align: middle;
        }
        table tbody tr:hover {
            background: #f8f9ff;
        }
        .badge-score {
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
        }
        .score-high   { background: #d4edda; color: #155724; }
        .score-medium { background: #fff3cd; color: #856404; }
        .score-low    { background: #f8d7da; color: #721c24; }
        .search-box {
            border-radius: 10px;
            padding: 10px 15px;
            border: 1px solid #ddd;
            width: 250px;
        }
        .no-results {
            text-align: center;
            padding: 40px;
            color: gray;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar d-flex justify-content-between align-items-center">
    <span class="navbar-brand">🎓 Quiz Admin Panel</span>
    <div class="d-flex align-items-center gap-3">
        <span class="navbar-text">👤 <?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
        <a href="admin_logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
</nav>

<div class="container-fluid px-4 py-4">

    <!-- Stats Row -->
    <div class="row g-3 mb-2">
        <div class="col-md-3">
            <div class="stat-card card-blue">
                <h2><?php echo $total_users; ?></h2>
                <p><i class="fas fa-users"></i> Total Registered Users</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card card-green">
                <h2><?php echo $total_exams; ?></h2>
                <p><i class="fas fa-file-alt"></i> Total Exams Taken</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card card-orange">
                <h2><?php echo $avg_score; ?></h2>
                <p><i class="fas fa-chart-bar"></i> Average Score</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card card-purple">
                <h2><?php echo $perfect_score; ?></h2>
                <p><i class="fas fa-trophy"></i> Perfect Scores</p>
            </div>
        </div>
    </div>

    <!-- Exam Results Table -->
    <div class="section-title">📋 Exam Results</div>
    <div class="table-card mb-4">
        <div class="p-3 d-flex justify-content-between align-items-center border-bottom">
            <span style="color:gray; font-size:14px;">Showing all exam attempts</span>
            <input class="search-box" type="text" id="searchResults" placeholder="🔍 Search by name or email...">
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="resultsTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Student Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Subject</th>
                        <th>Score</th>
                        <th>Result</th>
                        <th>Date & Time</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($results) > 0): ?>
                        <?php foreach($results as $i => $r): ?>
                            <?php
                                $pct = ($r['score'] / $r['total']) * 100;
                                if($pct >= 80)      { $badge = 'score-high';   $label = 'Excellent'; }
                                elseif($pct >= 50)  { $badge = 'score-medium'; $label = 'Average'; }
                                else                { $badge = 'score-low';    $label = 'Poor'; }
                            ?>
                            <tr>
                                <td><?php echo $i+1; ?></td>
                                <td><b><?php echo htmlspecialchars($r['firstname'] . ' ' . $r['lastname']); ?></b></td>
                                <td><?php echo htmlspecialchars($r['email']); ?></td>
                                <td><?php echo htmlspecialchars($r['phonenumber']); ?></td>
                                <td><?php echo htmlspecialchars($r['subject']); ?></td>
                                <td><span class="badge-score <?php echo $badge; ?>"><?php echo $r['score'] . ' / ' . $r['total']; ?></span></td>
                                <td><span class="badge-score <?php echo $badge; ?>"><?php echo $label; ?></span></td>
                                <td><?php echo date('d M Y, h:i A', strtotime($r['attempt_date'])); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="no-results">
                                <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                No exam results yet. Students haven't taken any quiz.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Registered Users Table -->
    <div class="section-title">👥 Registered Users</div>
    <div class="table-card mb-4">
        <div class="p-3 d-flex justify-content-between align-items-center border-bottom">
            <span style="color:gray; font-size:14px;">All registered students</span>
            <input class="search-box" type="text" id="searchUsers" placeholder="🔍 Search by name or email...">
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="usersTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Exams Taken</th>
                        <th>Best Score</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($users as $i => $u): ?>
                        <?php
                            // Count exams and best score for this user
                            $user_results = array_filter($results, fn($r) => $r['user_id'] == $u['id']);
                            $exams_taken  = count($user_results);
                            $best_score   = $exams_taken > 0 ? max(array_column(array_values($user_results), 'score')) : '-';
                            $total_q      = $exams_taken > 0 ? $user_results[array_key_first($user_results)]['total'] : '-';
                        ?>
                        <tr>
                            <td><?php echo $i+1; ?></td>
                            <td><?php echo htmlspecialchars($u['firstname']); ?></td>
                            <td><?php echo htmlspecialchars($u['lastname']); ?></td>
                            <td><?php echo htmlspecialchars($u['email']); ?></td>
                            <td><?php echo htmlspecialchars($u['phonenumber']); ?></td>
                            <td>
                                <?php if($exams_taken > 0): ?>
                                    <span class="badge bg-primary"><?php echo $exams_taken; ?> attempt(s)</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Not taken</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($best_score !== '-'): ?>
                                    <b><?php echo $best_score . ' / ' . $total_q; ?></b>
                                <?php else: ?>
                                    <span style="color:gray;">—</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<script>
// Search for results table
document.getElementById('searchResults').addEventListener('keyup', function(){
    let val = this.value.toLowerCase();
    document.querySelectorAll('#resultsTable tbody tr').forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(val) ? '' : 'none';
    });
});

// Search for users table
document.getElementById('searchUsers').addEventListener('keyup', function(){
    let val = this.value.toLowerCase();
    document.querySelectorAll('#usersTable tbody tr').forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(val) ? '' : 'none';
    });
});
</script>

</body>
</html>