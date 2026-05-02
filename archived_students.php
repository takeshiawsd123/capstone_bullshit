<?php
session_start();

/* SECURITY CHECK */
if (!isset($_SESSION['user_id'])) {
    header("Location: index.html");
    exit();
}

$conn = mysqli_connect("localhost", "root", "", "edu_game");

/* FETCH ARCHIVED STUDENTS ONLY */
$query = "SELECT * FROM students WHERE status = 'archived' ORDER BY last_name ASC";
$result = mysqli_query($conn, $query);
$total_archived = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sparked | Archived Students</title>
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        :root {
            --sidebar-bg: #2d2d32;
            --main-bg: #f4f7fe;
            --accent-color: #4e73df;
            --card-shadow: 0 4px 20px rgba(0,0,0,0.05);
        }

        body { background: var(--main-bg); font-family: 'Segoe UI', sans-serif; }
        
        /* SIDEBAR STYLE (Matching your Admin Dashboard) */
        .sidebar { 
            width: 260px; min-height: 100vh; background: var(--sidebar-bg); color: #fff; padding: 20px; position: fixed; 
        }
        .sidebar-logo { width: 70px; display: block; margin: 0 auto 15px; }
        .sidebar h4 { color: #fff; font-weight: 700; text-align: center; font-size: 1.1rem; margin-bottom: 30px; }
        .sidebar .nav-link {
            color: #adb5bd; padding: 12px 15px; border-radius: 8px; margin-bottom: 5px; display: flex; align-items: center; text-decoration: none; transition: 0.3s;
        }
        .sidebar .nav-link i { margin-right: 12px; font-size: 1.1rem; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: rgba(255,255,255,0.1); color: #fff; }
        .sidebar .nav-section { text-transform: uppercase; font-size: 0.75rem; letter-spacing: 1px; color: #6c757d; margin: 20px 0 10px 15px; font-weight: bold; }

        /* MAIN CONTENT AREA */
        .main-content { margin-left: 260px; width: calc(100% - 260px); }
        .navbar { background: #fff !important; padding: 15px 30px; border-bottom: 1px solid #eee; }

        .card { border: none; border-radius: 15px; box-shadow: var(--card-shadow); margin-bottom: 20px; background: #fff; }
        .table thead th { background: #f8f9fa; border: none; color: #888; font-size: 0.85rem; text-transform: uppercase; padding: 15px; }
        .table tbody td { padding: 15px; vertical-align: middle; border-bottom: 1px solid #f1f1f1; }

        .btn-restore { background: #1cc88a; color: white; border-radius: 8px; font-weight: 600; border: none; padding: 5px 15px; }
        .btn-restore:hover { background: #17a673; color: white; }
    </style>
</head>
<body>

<div class="d-flex">
    <!-- SIDEBAR -->
    <div class="sidebar">
        <img src="bg1.png" alt="Logo" class="sidebar-logo">
        <h4>San Lorenzo Ruiz<br>Diocesan Academy</h4>
        
        <div class="nav-section">Main Menu</div>
        <a class="nav-link" href="choice.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
        <a class="nav-link" href="choice.php"><i class="bi bi-person-video3"></i> Students</a>
        <a class="nav-link" href="teacher.php"><i class="bi bi-person-badge"></i> Teachers</a>
        
        <div class="nav-section">Campaigns</div>
        <a class="nav-link active" href="archived_students.php"><i class="bi bi-archive"></i> Archives</a>
        <a class="nav-link" href="settings.php"><i class="bi bi-gear"></i> Settings</a>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main-content">
        <nav class="navbar d-flex justify-content-between align-items-center">
            <div class="text-muted small">Student Management > <strong>Archive Vault</strong></div>
            <button class="btn btn-sm btn-outline-danger" onclick="location.href='logout.php'">Logout</button>
        </nav>

        <div class="container-fluid p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="fw-bold mb-0">Archived Student Records</h3>
                    <p class="text-muted">These records are hidden from the active dashboard and reports.</p>
                </div>
                <a href="choice.php" class="btn btn-light border px-4 shadow-sm" style="border-radius: 10px;">
                    <i class="bi bi-arrow-left me-2"></i>Back to Dashboard
                </a>
            </div>

            <div class="row">
                <!-- TABLE SECTION -->
                <div class="col-lg-9">
                    <div class="card p-4">
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Full Name</th>
                                        <th>Score</th>
                                        <th>Assessment</th>
                                        <th>Grade & Section</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if($total_archived > 0): ?>
                                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                                        <tr>
                                            <td>
                                                <div class="fw-bold text-dark">
                                                    <?php echo htmlspecialchars($row['first_name'] . " " . $row['middle_initial'] . ". " . $row['last_name']); ?>
                                                </div>
                                                <small class="text-muted">ID: #<?php echo $row['id']; ?></small>
                                            </td>
                                            <td><span class="badge bg-light text-primary border"><?php echo $row['score']; ?></span></td>
                                            <td><?php echo htmlspecialchars($row['assessment_type']); ?></td>
                                            <td>Grade <?php echo htmlspecialchars($row['grade_level'] . " - " . $row['section']); ?></td>
                                            <td class="text-end">
                                                <a href="restore_student.php?id=<?php echo $row['id']; ?>" class="btn btn-restore btn-sm me-1 shadow-sm">
                                                    <i class="bi bi-arrow-counterclockwise me-1"></i> Restore
                                                </a>
                                                <a href="delete_student.php?id=<?php echo $row['id']; ?>" 
                                                   class="btn btn-outline-danger btn-sm border-0"
                                                   onclick="return confirm('Are you sure you want to PERMANENTLY delete this student? This cannot be undone.')">
                                                    <i class="bi bi-trash3"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="5" class="text-center py-5">
                                                <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                                                <p class="mt-3 text-muted">No archived student records found.</p>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- INFO PANEL -->
                <div class="col-lg-3">
                    <div class="card p-4 text-center text-white border-0 shadow" style="background: linear-gradient(135deg, #f6c23e, #f4b619);">
                        <h6 class="text-uppercase small fw-bold opacity-75">Archived Total</h6>
                        <div class="display-4 fw-bold my-2"><?php echo $total_archived; ?></div>
                        <p class="small mb-0">Students in storage</p>
                    </div>
                    
                    <div class="card p-3 border-0 bg-white">
                        <div class="d-flex align-items-center text-warning mb-2">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            <span class="fw-bold small">Archive Note</span>
                        </div>
                        <p class="small text-muted mb-0">
                            Archived students do not appear in the classroom charts or performance averages. 
                            Restoring them will immediately re-include them in active reporting.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>