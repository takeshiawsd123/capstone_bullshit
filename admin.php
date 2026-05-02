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

/* PAGINATION */
$limit = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$start = ($page - 1) * $limit;

/* SEARCH */
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : "";

/* SORT */
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'default';
switch ($sort) {
    case 'name_asc': $orderBy = "last_name ASC, first_name ASC"; break;
    case 'name_desc': $orderBy = "last_name DESC, first_name DESC"; break;
    case 'grade_high': $orderBy = "grade_level DESC"; break;
    case 'grade_low': $orderBy = "grade_level ASC"; break;
    default: $orderBy = "id ASC";
}

/* TOTAL ROWS (Only Active) */
$total_query = "SELECT COUNT(*) as total FROM teachers 
                WHERE (first_name LIKE '%$search%' OR last_name LIKE '%$search%') 
                AND (status = 'active' OR status IS NULL)";
$total_result = mysqli_query($conn, $total_query);
$total_records = mysqli_fetch_assoc($total_result)['total'];
$total_pages = ceil($total_records / $limit);

/* MAIN QUERY */
$query = "SELECT * FROM teachers 
          WHERE (first_name LIKE '%$search%' OR last_name LIKE '%$search%') 
          AND (status = 'active' OR status IS NULL)
          ORDER BY $orderBy LIMIT $start, $limit";
$result = mysqli_query($conn, $query);

/* CHART DATA */
$chartQuery = "SELECT grade_level, COUNT(*) as count FROM teachers GROUP BY grade_level";
$chartRes = mysqli_query($conn, $chartQuery);
$labels = []; $counts = [];
while($cRow = mysqli_fetch_assoc($chartRes)) {
    $labels[] = "Grade " . $cRow['grade_level'];
    $counts[] = $cRow['count'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Admin - Teachers</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    
    <style>
        :root {
            --sidebar-bg: #2d2d32;
            --main-bg: #f4f7fe;
            --accent-red: #ff5e5e;
            --card-shadow: 0 4px 20px rgba(0,0,0,0.05);
        }

        body { background: var(--main-bg); font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        
        .sidebar { 
            width: 260px; 
            min-height: 100vh; 
            background: var(--sidebar-bg); 
            color: #fff;
            padding: 20px;
            position: fixed;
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
        .sidebar .nav-section {
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 1px;
            color: #6c757d;
            margin: 20px 0 10px 15px;
            font-weight: bold;
        }

        .main-content { margin-left: 260px; width: calc(100% - 260px); }
        
        .navbar { 
            background: #fff !important; 
            padding: 15px 30px; 
            border-bottom: 1px solid #eee;
        }
        .search-bar {
            background: #f4f7fe;
            border: none;
            border-radius: 10px;
            padding: 10px 20px;
            width: 300px;
        }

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
        .btn-add { background: var(--accent-red); color: white; border-radius: 10px; padding: 10px 25px; border: none; font-weight: 600; }
        .btn-add:hover { background: #e04f4f; color: white; }

        .pagination .page-link { border: none; margin: 0 5px; border-radius: 8px !important; color: #333; }
        .pagination .page-item.active .page-link { background: var(--sidebar-bg); color: #fff; }

        .breadcrumb-text { color: #888; font-size: 0.9rem; }
    </style>
</head>
<body>
    
<div class="d-flex">
    <!-- SIDEBAR -->
    <div class="sidebar">
        <!-- Logo and School Name -->
        <div class="text-center">
            <img src="bg1.png" alt="School Logo" class="sidebar-logo">
            <h4>San Lorenzo Ruiz<br>Diocesan Academy</h4>
        </div>
        
        <hr style="border-color: rgba(255,255,255,0.1);">

        <div class="nav-section">Main Menu</div>
        <!-- Active link is Dashboard since this is admin.php -->
        <a class="nav-link active" href="admin.php">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        
        <!-- Students link - (Lagyan mo ng href kung may students.php ka na) -->
        <a class="nav-link" href="students_view.php">
            <i class="bi bi-people"></i> Students
        </a>
        
        <!-- Teachers link - Leading to the main view -->
        <a class="nav-link" href="teacher_view_admin.php">
            <i class="bi bi-person-badge"></i> Teachers
        </a>
        
        <div class="nav-section">Data Management</div>
        <!-- Archives link for teachers/students -->
        <a class="nav-link" href="archived_teachers.php">
            <i class="bi bi-archive"></i> Archives
        </a>
        
        <!-- Settings link -->
        <a class="nav-link" href="settings_admin.php">
            <i class="bi bi-gear"></i> Settings
        </a>

        <div class="mt-auto pt-4">
            <div class="nav-section">Account</div>
            <a class="nav-link text-danger" href="logout.php">
                <i class="bi bi-box-arrow-left"></i> Logout
            </a>
        </div>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main-content">
        <nav class="navbar d-flex justify-content-between align-items-center">
            <div class="breadcrumb-text">
                Teacher Management &gt; <strong>Dashboard</strong>
            </div>
            <div class="d-flex align-items-center">
                <form method="GET" class="me-4">
                    <input class="search-bar" name="search" placeholder="Search Teachers..." value="<?php echo htmlspecialchars($search); ?>">
                </form>
                <div class="me-3 fw-bold text-dark">Admin User</div>
                <button class="btn-logout" onclick="location.href='logout.php'">Logout</button>
            </div>
        </nav>

        <div class="container-fluid p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="fw-bold mb-0">Teacher Overview</h3>
                    <p class="text-muted">Manage your teaching staff and grade distribution.</p>
                </div>
                <button class="btn-add shadow-sm" onclick="new bootstrap.Modal(document.getElementById('addModal')).show();">+ Add New Teacher</button>
            </div>

            <div class="row">
                <div class="col-lg-8">
                    <div class="card table-card">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="fw-bold m-0">Teachers List</h5>
                            <form method="GET" class="d-flex align-items-center">
                                <input type="hidden" name="search" value="<?php echo htmlspecialchars($search); ?>">
                                <span class="text-muted me-2" style="font-size: 0.8rem;">Sort by:</span>
                                <select name="sort" class="form-select form-select-sm w-auto" onchange="this.form.submit()" style="border-radius: 8px;">
                                    <option value="default" <?php if($sort == 'default') echo 'selected'; ?>>Default</option>
                                    <option value="name_asc" <?php if($sort == 'name_asc') echo 'selected'; ?>>Name A-Z</option>
                                    <option value="name_desc" <?php if($sort == 'name_desc') echo 'selected'; ?>>Name Z-A</option>
                                    <option value="grade_high" <?php if($sort == 'grade_high') echo 'selected'; ?>>Grade High</option>
                                    <option value="grade_low" <?php if($sort == 'grade_low') echo 'selected'; ?>>Grade Low</option>
                                </select>
                            </form>
                        </div>
                        
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Subject</th>
                                        <th>Grade</th>
                                        <th>Section</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($row = mysqli_fetch_assoc($result)) { ?>
                                    <tr>
                                        <td>
                                            <div class="fw-bold text-dark"><?php echo htmlspecialchars($row['first_name'] . ' ' . $row['last_name']); ?></div>
                                            <small class="text-muted"><?php echo htmlspecialchars($row['middle_name']); ?></small>
                                        </td>
                                        <td><span class="badge bg-light text-dark border"><?php echo htmlspecialchars($row['subject']); ?></span></td>
                                        <td><strong> <?php echo htmlspecialchars($row['grade_level']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($row['section']); ?></td>
                                        <td class="text-end">
                                            <button class="btn btn-sm btn-outline-primary border-0" onclick="openEditModal(
                                                '<?php echo $row['id']; ?>', 
                                                '<?php echo addslashes($row['first_name']); ?>', 
                                                '<?php echo addslashes($row['middle_name']); ?>', 
                                                '<?php echo addslashes($row['last_name']); ?>', 
                                                '<?php echo addslashes($row['subject']); ?>', 
                                                '<?php echo addslashes($row['grade_level']); ?>', 
                                                '<?php echo addslashes($row['section']); ?>'
                                            )"><i class="bi bi-pencil-square"></i></button>
                                            
                                            <button class="btn btn-sm btn-outline-warning border-0" 
                                                    onclick="confirmArchive('<?php echo $row['id']; ?>', '<?php echo addslashes($row['first_name'] . ' ' . $row['last_name']); ?>')">
                                                <i class="bi bi-archive"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>

                        <nav class="d-flex justify-content-center mt-3">
                            <ul class="pagination">
                                <?php if ($page > 1): ?>
                                    <li class="page-item"><a class="page-link" href="?page=1&search=<?php echo urlencode($search); ?>&sort=<?php echo $sort; ?>">First</a></li>
                                <?php endif; ?>
                                <?php for ($i = max(1, $page-2); $i <= min($total_pages, $page+2); $i++): ?>
                                    <li class="page-item <?php echo ($i == $page) ? 'active' : ''; ?>">
                                        <a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&sort=<?php echo $sort; ?>"><?php echo $i; ?></a>
                                    </li>
                                <?php endfor; ?>
                            </ul>
                        </nav>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card p-4">
                        <h5 class="fw-bold mb-4 text-center">Grade Distribution</h5>
                        <canvas id="teacherChart" style="max-height: 250px;"></canvas>
                        <hr>
                        <div class="text-center">
                            <div class="display-6 fw-bold"><?php echo $total_records; ?></div>
                            <small class="text-muted text-uppercase tracking-wider">Total Active Teachers</small>
                        </div>
                    </div>
                    
                    <div class="card p-3 bg-primary text-white border-0 shadow" style="background: linear-gradient(45deg, #4e73df, #224abe) !important;">
                        <div class="d-flex align-items-center">
                            <div class="ms-2">
                                <h6 class="mb-0">System Status</h6>
                                <small style="opacity: 0.8;">All systems operational</small>
                            </div>
                            <i class="bi bi-check-circle-fill ms-auto fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ADD MODAL -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow" style="border-radius: 20px;">
            <form method="POST" action="add_teacher.php">
                <div class="modal-header border-0">
                    <h5 class="fw-bold">Add New Teacher</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-2">
                        <div class="col-md-6"><input type="text" name="first_name" class="form-control mb-3" placeholder="First Name" required style="border-radius: 10px; background: #f8f9fa;"></div>
                        <div class="col-md-6"><input type="text" name="middle_name" class="form-control mb-3" placeholder="Middle Name" style="border-radius: 10px; background: #f8f9fa;"></div>
                    </div>
                    <input type="text" name="last_name" class="form-control mb-3" placeholder="Last Name" required style="border-radius: 10px; background: #f8f9fa;">
                    <input type="text" name="subject" class="form-control mb-3" placeholder="Subject" required style="border-radius: 10px; background: #f8f9fa;">
                    <div class="row g-2">
                        <div class="col-md-6"><input type="text" name="grade_level" class="form-control mb-3" placeholder="Grade Level" required style="border-radius: 10px; background: #f8f9fa;"></div>
                        <div class="col-md-6"><input type="text" name="section" class="form-control mb-3" placeholder="Section" required style="border-radius: 10px; background: #f8f9fa;"></div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="submit" class="btn btn-add w-100">Save Teacher Information</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- EDIT MODAL -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow" style="border-radius: 20px;">
            <form method="POST" action="update_teacher.php">
                <div class="modal-header border-0">
                    <h5 class="fw-bold">Edit Teacher Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="row g-2">
                        <div class="col-md-6">
                            <label class="small text-muted mb-1">First Name</label>
                            <input type="text" name="first_name" id="edit_first_name" class="form-control mb-3" style="border-radius: 10px; background: #f8f9fa;">
                        </div>
                        <div class="col-md-6">
                            <label class="small text-muted mb-1">Middle Name</label>
                            <input type="text" name="middle_name" id="edit_middle_name" class="form-control mb-3" style="border-radius: 10px; background: #f8f9fa;">
                        </div>
                    </div>
                    <label class="small text-muted mb-1">Last Name</label>
                    <input type="text" name="last_name" id="edit_last_name" class="form-control mb-3" style="border-radius: 10px; background: #f8f9fa;">
                    <label class="small text-muted mb-1">Subject</label>
                    <input type="text" name="subject" id="edit_subject" class="form-control mb-3" style="border-radius: 10px; background: #f8f9fa;">
                    <div class="row g-2">
                        <div class="col-md-6">
                            <label class="small text-muted mb-1">Grade Level</label>
                            <input type="text" name="grade_level" id="edit_grade_level" class="form-control mb-3" style="border-radius: 10px; background: #f8f9fa;">
                        </div>
                        <div class="col-md-6">
                            <label class="small text-muted mb-1">Section</label>
                            <input type="text" name="section" id="edit_section" class="form-control mb-3" style="border-radius: 10px; background: #f8f9fa;">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="submit" class="btn btn-primary w-100" style="border-radius: 10px; padding: 10px;">Update Teacher Record</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- SCRIPTS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// CHART LOGIC
new Chart(document.getElementById('teacherChart'), {
    type: 'doughnut',
    data: {
        labels: <?php echo json_encode($labels); ?>,
        datasets: [{
            data: <?php echo json_encode($counts); ?>,
            backgroundColor: ['#ff5e5e', '#4e73df', '#1cc88a', '#f6c23e', '#36b9cc'],
            borderWidth: 0,
            hoverOffset: 10
        }]
    },
    options: { 
        plugins: { 
            legend: { 
                position: 'bottom',
                labels: { usePointStyle: true, padding: 20 } 
            } 
        },
        cutout: '70%'
    }
});

// EDIT MODAL LOGIC
function openEditModal(id, first, middle, last, subject, grade, section) {
    document.getElementById("edit_id").value = id;
    document.getElementById("edit_first_name").value = first;
    document.getElementById("edit_middle_name").value = middle;
    document.getElementById("edit_last_name").value = last;
    document.getElementById("edit_subject").value = subject;
    document.getElementById("edit_grade_level").value = grade;
    document.getElementById("edit_section").value = section;

    var myModal = new bootstrap.Modal(document.getElementById('editModal'));
    myModal.show();
}

// MODERN ARCHIVE ALERT (SweetAlert2)
function confirmArchive(id, name) {
    Swal.fire({
        title: 'Archive Teacher?',
        html: "Are you sure you want to archive <br><b>" + name + "</b>?<br><small class='text-danger'>They will be moved to the Archive Vault.</small>",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ff5e5e',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, Archive Teacher',
        cancelButtonText: 'Cancel',
        border: 'none',
        borderRadius: '20px'
    }).then((result) => {
        if (result.isConfirmed) {
            // Redirect sa archive logic
            window.location.href = "archive_teacher.php?id=" + id;
        }
    });
}

// Check for success or error messages in URL (Optional but useful for SweetAlert notifications)
const urlParams = new URLSearchParams(window.location.search);
if (urlParams.has('success')) {
    Swal.fire({
        title: 'Success!',
        text: 'Action completed successfully.',
        icon: 'success',
        confirmButtonColor: '#2d2d32'
    });
} else if (urlParams.has('error')) {
    Swal.fire({
        title: 'Oops...',
        text: 'Something went wrong!',
        icon: 'error',
        confirmButtonColor: '#2d2d32'
    });
}
</script>
</body>
</html>