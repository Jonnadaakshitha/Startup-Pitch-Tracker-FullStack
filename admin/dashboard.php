<?php
session_start();
include '../includes/db.php';

// Security check
if ($_SESSION['role'] !== 'admin') { 
    header("Location: ../login.php"); 
    exit(); 
}

// Analytics Queries
$total_users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM users"))['count'];
$total_pitches = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM pitches"))['count'];

// Industry Breakdown for Analytics
$industries = mysqli_query($conn, "SELECT industry, COUNT(*) as count FROM pitches GROUP BY industry");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel | Analytics</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white">
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Admin Command Center</h1>
        <a href="../logout.php" class="btn btn-outline-danger">Logout</a>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card bg-primary text-white shadow">
                <div class="card-body">
                    <h5>Total Founders</h5>
                    <h2 class="display-4"><?php echo $total_users; ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-success text-white shadow">
                <div class="card-body">
                    <h5>Global Pitches</h5>
                    <h2 class="display-4"><?php echo $total_pitches; ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-info text-dark shadow">
                <div class="card-body">
                    <h5>Top Industry</h5>
                    <ul class="list-unstyled mb-0">
                        <?php while($ind = mysqli_fetch_assoc($industries)): ?>
                            <li><strong><?php echo $ind['industry']; ?>:</strong> <?php echo $ind['count']; ?></li>
                        <?php endwhile; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>