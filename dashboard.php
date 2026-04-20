<?php
session_start();
include 'includes/db.php';

// Security: Redirect to login if session is not active
if (!isset($_SESSION['user_id'])) { 
    header("Location: login.php"); 
    exit(); 
}

$user_id = $_SESSION['user_id'];
$success_msg = "";

// 1. CREATE: Logic to add a new pitch
if (isset($_POST['add_pitch'])) {
    $name = $_POST['startup_name'];
    $industry = $_POST['industry'];
    $goal = $_POST['funding_goal'];

    $stmt = mysqli_prepare($conn, "INSERT INTO pitches (user_id, startup_name, industry, funding_goal) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "isss", $user_id, $name, $industry, $goal);
    if(mysqli_stmt_execute($stmt)) {
        $success_msg = "Startup pitch registered successfully!";
    }
}

// 2. SEARCH & FILTER LOGIC (The "Advanced" Part)
$search = $_GET['search'] ?? '';
$filter_industry = $_GET['industry'] ?? '';

// Start building the query
$query = "SELECT * FROM pitches WHERE user_id = $user_id";

// If user searched for something
if (!empty($search)) {
    $safe_search = mysqli_real_escape_string($conn, $search);
    $query .= " AND startup_name LIKE '%$safe_search%'";
}

// If user filtered by industry
if (!empty($filter_industry)) {
    $safe_industry = mysqli_real_escape_string($conn, $filter_industry);
    $query .= " AND industry = '$safe_industry'";
}

$query .= " ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Founder Dashboard | Startup Tracker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .navbar { background: #2c3e50; }
        .card { border-radius: 12px; border: none; }
        .table thead { background: #f8f9fa; }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-dark mb-4 shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="dashboard.php">🚀 Founder Hub</a>
        <div class="d-flex align-items-center">
            <span class="text-white me-3">Welcome, <strong><?php echo $_SESSION['username']; ?></strong></span>
            <a href="profile.php" class="btn btn-outline-light btn-sm me-2">Profile</a>
            <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>My Startup Portfolio</h2>
        <button class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#addPitchModal">+ New Pitch</button>
    </div>

    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <form method="GET" class="row g-2">
                <div class="col-md-7">
                    <input type="text" name="search" class="form-control" placeholder="Search by Startup Name..." value="<?php echo htmlspecialchars($search); ?>">
                </div>
                <div class="col-md-3">
                    <select name="industry" class="form-select">
                        <option value="">All Industries</option>
                        <option value="Fintech" <?php if($filter_industry == 'Fintech') echo 'selected'; ?>>Fintech</option>
                        <option value="Edtech" <?php if($filter_industry == 'Edtech') echo 'selected'; ?>>Edtech</option>
                        <option value="SaaS" <?php if($filter_industry == 'SaaS') echo 'selected'; ?>>SaaS</option>
                        <option value="Healthcare" <?php if($filter_industry == 'Healthcare') echo 'selected'; ?>>Healthcare</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-dark w-100">Apply Filters</button>
                </div>
            </form>
        </div>
    </div>

    <?php if($success_msg): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?php echo $success_msg; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Startup Name</th>
                        <th>Industry</th>
                        <th>Funding Goal</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($result) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td class="ps-4"><strong><?php echo htmlspecialchars($row['startup_name']); ?></strong></td>
                            <td><?php echo htmlspecialchars($row['industry']); ?></td>
                            <td><?php echo htmlspecialchars($row['funding_goal']); ?></td>
                            <td><span class="badge bg-info text-dark"><?php echo $row['pitch_status']; ?></span></td>
                            <td class="text-end pe-4">
                                <a href="edit_pitch.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-warning">Edit</a>
                                <a href="delete_pitch.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this pitch permanently?')">Delete</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">No startups found matching your criteria.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="addPitchModal" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" method="POST">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold">Register Startup Pitch</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Startup Name</label>
                    <input type="text" name="startup_name" class="form-control" placeholder="e.g. Karo Pitch" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Industry</label>
                    <select name="industry" class="form-select">
                        <option value="Fintech">Fintech</option>
                        <option value="Edtech">Edtech</option>
                        <option value="SaaS">SaaS</option>
                        <option value="Healthcare">Healthcare</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Funding Goal (INR)</label>
                    <input type="text" name="funding_goal" class="form-control" placeholder="e.g. 50,00,000">
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="submit" name="add_pitch" class="btn btn-primary w-100">Save Startup Profile</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<style>
    body { background-color: #f4f7f6; }
    .navbar { background: #1a1a2e !important; } /* Deep professional blue */
    .card { border: none; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
    .btn-primary { background-color: #4e73df; border: none; }
</style>
</body>

</html>