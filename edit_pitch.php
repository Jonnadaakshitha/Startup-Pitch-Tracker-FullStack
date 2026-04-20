<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// 1. Fetch the data so the form is "pre-filled"
$stmt = mysqli_prepare($conn, "SELECT * FROM pitches WHERE id = ? AND user_id = ?");
mysqli_stmt_bind_param($stmt, "ii", $id, $user_id);
mysqli_stmt_execute($stmt);
$pitch = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

// 2. Handle the Update
if (isset($_POST['update_pitch'])) {
    $name = $_POST['startup_name'];
    $industry = $_POST['industry'];
    $goal = $_POST['funding_goal'];

    $update = mysqli_prepare($conn, "UPDATE pitches SET startup_name=?, industry=?, funding_goal=? WHERE id=? AND user_id=?");
    mysqli_stmt_bind_param($update, "sssii", $name, $industry, $goal, $id, $user_id);
    mysqli_stmt_execute($update);
    header("Location: dashboard.php?msg=updated");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Startup | Task 4</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center" style="height: 100vh;">
    <div class="card mx-auto shadow" style="max-width: 450px; width: 100%;">
        <div class="card-body p-4">
            <h3 class="mb-4">Update Pitch</h3>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Startup Name</label>
                    <input type="text" name="startup_name" class="form-control" value="<?php echo $pitch['startup_name']; ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Industry</label>
                    <input type="text" name="industry" class="form-control" value="<?php echo $pitch['industry']; ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Funding Goal</label>
                    <input type="text" name="funding_goal" class="form-control" value="<?php echo $pitch['funding_goal']; ?>">
                </div>
                <button type="submit" name="update_pitch" class="btn btn-primary w-100">Save Changes</button>
                <a href="dashboard.php" class="btn btn-link w-100 mt-2">Cancel</a>
            </form>
        </div>
    </div>
</body>
</html>