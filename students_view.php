<?php
include "db.php"; 

// 1. LOGIC PARA SA PAG-SAVE NG NEW STUDENT (Dito na sa file na ito para madali)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['enroll_student'])) {
    $first_name = mysqli_real_escape_string($conn, $_POST['first_name']);
    $last_name = mysqli_real_escape_string($conn, $_POST['last_name']);
    $grade_level = mysqli_real_escape_string($conn, $_POST['grade_level']);
    $section = mysqli_real_escape_string($conn, $_POST['section']);
    $guardian_contact = mysqli_real_escape_string($conn, $_POST['guardian_contact']);

    $insert_sql = "INSERT INTO students (first_name, last_name, grade_level, section, guardian_contact) 
                   VALUES ('$first_name', '$last_name', '$grade_level', '$section', '$guardian_contact')";
    
    if (mysqli_query($conn, $insert_sql)) {
        echo "<script>alert('Student Enrolled Successfully!'); window.location.href='student_view.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

// 2. Query para makuha ang lahat ng students para sa table
$sql = "SELECT * FROM students ORDER BY grade_level ASC, last_name ASC"; 
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SLDZA | Student Registry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root {
            --sidebar-bg: #2d2d32;
            --main-bg: #f4f7fe;
            --accent-red: #ff5e5e;
            --card-shadow: 0 4px 20px rgba(0,0,0,0.05);
        }

        body { 
            background-color: var(--main-bg); 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
        }
        
        .sidebar {
            width: 260px; 
            height: 100vh; 
            background: var(--sidebar-bg);
            color: white; 
            position: fixed; 
            padding: 20px;
        }

        .sidebar-logo {
            width: 70px;
            height: auto;
            margin: 0 auto 15px auto;
            display: block;
        }

        .sidebar h4 {
            font-weight: 700;
            font-size: 1.1rem;
            text-align: center;
            line-height: 1.4;
            margin-bottom: 30px;
        }

        .sidebar .nav-link { 
            color: #adb5bd; 
            padding: 12px 15px;
            margin-bottom: 5px; 
            border-radius: 8px; 
            display: flex;
            align-items: center;
            text-decoration: none;
            transition: 0.3s;
        }
        
        .sidebar .nav-link i { margin-right: 12px; font-size: 1.1rem; }

        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background: rgba(255,255,255,0.1);
            color: white;
        }

        .main-content { margin-left: 260px; padding: 0; width: calc(100% - 260px); }

        .top-navbar {
            background: white;
            padding: 15px 30px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .breadcrumb-text { color: #888; font-size: 0.9rem; }

        .table-card {
            background: white; 
            border-radius: 15px; 
            padding: 25px;
            box-shadow: var(--card-shadow);
            margin: 30px;
            border: none;
        }

        .table thead th {
            background: #f8f9fa;
            color: #888;
            font-size: 0.85rem;
            text-transform: uppercase;
            padding: 15px;
            border: none;
        }

        .table tbody td { 
            padding: 15px; 
            vertical-align: middle; 
            border-bottom: 1px solid #f1f1f1; 
        }

        .badge-grade {
            background-color: #f0f2f5;
            color: var(--sidebar-bg);
            font-weight: 700;
            padding: 5px 12px;
            border-radius: 6px;
            font-size: 0.85rem;
        }

        .btn-add {
            background: var(--accent-red);
            color: white;
            border-radius: 10px;
            padding: 10px 25px;
            border: none;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-add:hover { background: #e04f4f; color: white; }

        /* Modal styling */
        .modal-content { border-radius: 15px; border: none; }
        .modal-header { background: #f8f9fa; border-radius: 15px 15px 0 0; }
        .form-control { border-radius: 8px; padding: 10px; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="text-center">
            <img src="bg1.png" alt="Logo" class="sidebar-logo">
            <h4>San Lorenzo Ruiz<br>Diocesan Academy</h4>
        </div>
        <hr style="border-color: rgba(255,255,255,0.1);">
        
        <nav class="nav flex-column">
            <a href="admin.php" class="nav-link"><i class="bi bi-speedometer2"></i> Dashboard</a>
            <a href="student_view.php" class="nav-link active"><i class="bi bi-people"></i> Students</a>
            <a href="teacher_view_admin.php" class="nav-link"><i class="bi bi-person-badge"></i> Teachers</a>
            <a href="archived_students.php" class="nav-link"><i class="bi bi-archive"></i> Archives</a>
            <a href="logout.php" class="nav-link text-danger mt-5"><i class="bi bi-box-arrow-left"></i> Logout</a>
        </nav>
    </div>

    <div class="main-content">
        <div class="top-navbar">
            <div class="breadcrumb-text">
                Student Management &gt; <strong>Registry</strong>
            </div>
            <div class="d-flex align-items-center">
                <div class="me-3 fw-bold text-dark">Admin User</div>
                <button class="btn btn-sm btn-outline-danger" onclick="location.href='logout.php'">Logout</button>
            </div>
        </div>

        <div class="container-fluid p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="fw-bold mb-0">Student Overview</h3>
                    <p class="text-muted">Managing Elementary Records (Grades 1-6)</p>
                </div>
                <!-- BUTTON NA NAG-OOPEN NG MODAL -->
                <button class="btn-add shadow-sm" data-bs-toggle="modal" data-bs-target="#enrollModal">
                    <i class="bi bi-person-plus-fill me-2"></i> Enroll New Students
                </button>
            </div>

            <div class="table-card">
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>LRN / ID</th>
                                <th>Student Name</th>
                                <th>Grade Level</th>
                                <th>Section</th>
                                <th>Guardian Contact</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = mysqli_fetch_assoc($result)) { ?>
                            <tr>
                                <td class="text-muted font-monospace fw-bold"><?php echo $row['id']; ?></td>
                                <td>
                                    <div class="fw-bold text-dark">
                                        <?php echo htmlspecialchars($row['last_name'] . ", " . $row['first_name']); ?>
                                    </div>
                                </td>
                                <td><span class="badge-grade">Grade <?php echo $row['grade_level']; ?></span></td>
                                <td><span class="badge bg-light text-dark border"><?php echo htmlspecialchars($row['section'] ?? 'A'); ?></span></td>
                                <td class="text-muted small"><?php echo htmlspecialchars($row['guardian_contact'] ?? 'N/A'); ?></td>
                                <td class="text-end">
                                    <a href="edit_student.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-primary border-0">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <a href="delete_student.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger border-0" onclick="return confirm('Remove student record?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL PARA SA PAG-ADD NG NEW STUDENT -->
    <div class="modal fade" id="enrollModal" tabindex="-1" aria-labelledby="enrollModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="enrollModalLabel">Enroll New Student</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="student_view.php" method="POST">
                    <div class="modal-body p-4">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold">First Name</label>
                                <input type="text" name="first_name" class="form-control" placeholder="Juan" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold">Last Name</label>
                                <input type="text" name="last_name" class="form-control" placeholder="Dela Cruz" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold">Grade Level</label>
                                <select name="grade_level" class="form-select" required>
                                    <option value="1">Grade 1</option>
                                    <option value="2">Grade 2</option>
                                    <option value="3">Grade 3</option>
                                    <option value="4">Grade 4</option>
                                    <option value="5">Grade 5</option>
                                    <option value="6">Grade 6</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold">Section</label>
                                <input type="text" name="section" class="form-control" placeholder="St. James" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Guardian Contact Number</label>
                            <input type="text" name="guardian_contact" class="form-control" placeholder="09123456789" required>
                        </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="enroll_student" class="btn-add">Save Enrollment</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>