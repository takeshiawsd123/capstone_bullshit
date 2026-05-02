<?php
session_start();

/* SECURITY CHECK & CACHE PREVENTION */
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

if (!isset($_SESSION['user_id'])) {
    header("Location: index.html");
    exit();
}

$conn = mysqli_connect("localhost", "root", "", "edu_game");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

/* GET CURRENT FILE NAME FOR DYNAMIC SIDEBAR */
$current_page = basename($_SERVER['PHP_SELF']);

/* FETCH ARCHIVED TEACHERS ONLY */
$query = "SELECT * FROM teachers WHERE status = 'archived' ORDER BY last_name ASC";
$result = mysqli_query($conn, $query);
$total_archived = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Archived Teachers</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root {
            --sidebar-bg: #2d2d32;
            --main-bg: #f4f7fe;
            --accent-red: #ff5e5e;
            --card-shadow: 0 4px 20px rgba(0,0,0,0.05);
        }

        body { background: var(--main-bg); font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        
        /* SIDEBAR STYLING */
        .sidebar { 
            width: 260px; 
            min-height: 100vh; 
            background: var(--sidebar-bg); 
            color: #fff;
            padding: 20px;
            position: fixed;
            z-index: 100;
        }
        .sidebar-logo {
            width: 70px;
            height: auto;
            margin-bottom: 15px;
            display: block;
            margin-left: auto;
            margin-right: auto;
        }
        .sidebar h4 { 
            color: #fff; 
            font-weight: 700; 
            margin-bottom: 30px; 
            text-align: center; 
            font-size: 1.1rem;
            line-height: 1.4;
        }
        .sidebar .nav-link {
            color: #adb5bd;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 5px;
            display: flex;
            align-items: center;
            text-decoration: none;
            transition: 0.3s;
        }
        .sidebar .nav-link i { margin-right: 12px; font-size: 1.1rem; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background: rgba(255,255,255,0.1);
            color: #fff;
        }
        .sidebar .nav-link.active {
            border-left: 4px solid #fff;
        }
        .sidebar .nav-section {
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 1px;
            color: #6c757d;
            margin: 20px 0 10px 15px;
            font-weight: bold;
        }

        /* MAIN CONTENT AREA */
        .main-content { margin-left: 260px; width: calc(100% - 260px); }
        
        .navbar { 
            background: #fff !important; 
            padding: 15px 30px; 
            border-bottom: 1px solid #eee;
        }

        .breadcrumb-text { color: #888; font-size: 0.9rem; }

        /* CARD STYLING */
        .card { 
            border: none; 
            border-radius: 15px; 
            box-shadow: var(--card-shadow); 
            margin-bottom: 20px;
        }
        .table-card { padding: 20px; background: #fff; }
        
        .table thead th {
            background: #f8f9fa;
            border: none;
            color: #888;
            font-size: 0.85rem;
            text-transform: uppercase;
            padding: 15px;
        }
        .table tbody td { padding: 15px; vertical-align: middle; border-bottom: 1px solid #f1f1f1; }

        .btn-logout { background: var(--accent-red); color: white; border-radius: 8px; padding: 5px 20px; border: none; }
        .btn-restore { background: #1cc88a; color: white; border-radius: 8px; font-weight: 600; transition: 0.3s; }
        .btn-restore:hover { background: #16a06e; color: white; }
    </style>
</head>
<body>

<div class="d-flex">
    <!-- SIDEBAR -->
    <div class="sidebar">
        <img src="bg1.png" alt="School Logo" class="sidebar-logo">
        <h4>San Lorenzo Ruiz<br>Diocesan Academy</h4>
        
        <div class="nav-section">Main Menu</div>
        <!-- Dashboard link points to admin.php -->
        <a class="nav-link <?php echo ($current_page == 'admin.php') ? 'active' : ''; ?>" href="admin.php">
            <i class="bi bi-speedometer2"></i> Dashboard 
        </a>
        <a class="nav-link <?php echo ($current_page == 'students_view.php') ? 'active' : ''; ?>" href="students_view.php">
            <i class="bi bi-person-video3"></i> Students
        </a>
        <a class="nav-link <?php echo ($current_page == 'teacher_view_admin.php') ? 'active' : ''; ?>" href="teacher_view_admin.php">
            <i class="bi bi-person-badge"></i> Teachers
        </a>
        
        <div class="nav-section">Campaigns</div>
        <!-- Archive link stays active for archived_teachers.php or archived_students.php -->
        <a class="nav-link <?php echo ($current_page == 'archived_teachers.php' || $current_page == 'archived_students.php') ? 'active' : ''; ?>" href="archived_teachers.php">
            <i class="bi bi-archive"></i> Archives
        </a>
        <a class="nav-link <?php echo ($current_page == 'settings_admin.php') ? 'active' : ''; ?>" href="settings_admin.php">
            <i class="bi bi-gear"></i> Settings
        </a>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main-content">
        <nav class="navbar d-flex justify-content-between align-items-center">
            <div class="breadcrumb-text">
                Archive Vault > <strong>Archived Teachers</strong>
            </div>
            <div class="d-flex align-items-center">
                <div class="me-3 fw-bold text-dark">Admin User</div>
                <button class="btn-logout" onclick="location.href='logout.php'">Logout</button>
            </div>
        </nav>

        <div class="container-fluid p-4">
            <!-- Header section -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="fw-bold mb-0">Teacher Archives</h3>
                    <p class="text-muted">Restore teachers back to the active list or view history.</p>
                </div>
                <a href="admin.php" class="btn btn-light shadow-sm border" style="border-radius: 10px;">
                    <i class="bi bi-arrow-left me-2"></i>Back to Dashboard
                </a>
            </div>

            <div class="row">
                <!-- Main Table Section -->
                <div class="col-lg-9">
                    <div class="card table-card">
                        <h5 class="fw-bold mb-4">Archived Records</h5>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Subject</th>
                                        <th>Grade</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if($total_archived > 0): ?>
                                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                                        <tr>
                                            <td>
                                                <div class="fw-bold text-dark"><?php echo htmlspecialchars($row['first_name'] . " " . $row['last_name']); ?></div>
                                                <small class="text-muted">Teacher ID: #<?php echo $row['id']; ?></small>
                                            </td>
                                            <td><span class="badge bg-light text-dark border"><?php echo htmlspecialchars($row['subject']); ?></span></td>
                                            <td><strong>Grade <?php echo htmlspecialchars($row['grade_level']); ?></strong></td>
                                            <td class="text-end">
                                                <a href="restore_teacher.php?id=<?php echo $row['id']; ?>" 
                                                   class="btn btn-sm btn-restore px-3 shadow-sm"
                                                   onclick="return confirm('Restore this teacher to active status?')">
                                                     <i class="bi bi-arrow-counterclockwise me-1"></i> Restore
                                                </a>
                                            </td>
                                        </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="4" class="text-center text-muted py-5">
                                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                                No archived records found.
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Info Panel -->
                <div class="col-lg-3">
                    <div class="card p-4 text-center border-0" style="background: linear-gradient(135deg, #f6c23e, #f4b619); color: #fff;">
                        <h6 class="text-uppercase small fw-bold" style="opacity: 0.9;">Total Archived</h6>
                        <div class="display-4 fw-bold my-2"><?php echo $total_archived; ?></div>
                        <p class="small mb-0" style="opacity: 0.9;">These records are currently hidden from your main dashboard.</p>
                    </div>
                    
                    <div class="card p-3 mt-3 shadow-sm">
                        <div class="d-flex align-items-center">
                            <div class="p-3 bg-light rounded-circle me-3">
                                <i class="bi bi-info-circle text-primary"></i>
                            </div>
                            <div>
                                <h6 class="mb-0 fw-bold">Restore Policy</h6>
                                <small class="text-muted">Restoring will move the data back to active lists.</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>