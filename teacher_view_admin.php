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
$limit = 6; // Ginawang 6 para pantay sa 3-column grid
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$start = ($page - 1) * $limit;

/* SEARCH & FILTERS */
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : "";
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'default';

switch ($sort) {
    case 'name_asc': $orderBy = "last_name ASC, first_name ASC"; break;
    case 'name_desc': $orderBy = "last_name DESC, first_name DESC"; break;
    case 'grade_high': $orderBy = "grade_level DESC"; break;
    case 'grade_low': $orderBy = "grade_level ASC"; break;
    default: $orderBy = "id ASC";
}

/* TOTAL ROWS */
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
$chartQuery = "SELECT grade_level, COUNT(*) as count FROM teachers WHERE (status = 'active' OR status IS NULL) GROUP BY grade_level ORDER BY grade_level ASC";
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
    <title>SLDZA | Admin Portal</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --brand-primary: #6366f1;
            --brand-dark: #0f172a;
            --brand-light: #f8fafc;
            --sidebar-width: 280px;
        }

        body { 
            background-color: var(--brand-light); 
            font-family: 'Outfit', sans-serif;
            overflow-x: hidden;
        }

        /* --- SIDEBAR --- */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--brand-dark);
            position: fixed;
            left: 0;
            top: 0;
            padding: 2rem 1.5rem;
            color: white;
            z-index: 1000;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 3rem;
            padding: 0 0.5rem;
        }

        .sidebar-brand img { width: 42px; border-radius: 8px; }

        .nav-group-label {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: #64748b;
            margin: 2rem 0 1rem 0.5rem;
            font-weight: 700;
        }

        .nav-item-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0.85rem 1rem;
            color: #94a3b8;
            text-decoration: none;
            border-radius: 12px;
            transition: 0.3s;
            margin-bottom: 0.25rem;
        }

        .nav-item-link:hover { background: rgba(255,255,255,0.05); color: white; }
        .nav-item-link.active { background: var(--brand-primary); color: white; box-shadow: 0 10px 15px -3px rgba(99, 102, 241, 0.4); }

        /* --- CONTENT AREA --- */
        .main-wrapper { margin-left: var(--sidebar-width); padding: 2rem 3rem; }

        .header-card {
            background: linear-gradient(135deg, #6366f1 0%, #4338ca 100%);
            border-radius: 24px;
            padding: 2.5rem;
            color: white;
            margin-bottom: 2.5rem;
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1);
        }

        /* --- TEACHER GRID CARDS --- */
        .teacher-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            padding: 1.5rem;
            transition: 0.3s;
            position: relative;
            height: 100%;
        }

        .teacher-card:hover { transform: translateY(-5px); box-shadow: 0 20px 25px -5px rgba(0,0,0,0.05); border-color: var(--brand-primary); }

        .teacher-avatar {
            width: 56px;
            height: 56px;
            background: #f1f5f9;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: var(--brand-primary);
            font-size: 1.25rem;
            margin-bottom: 1rem;
        }

        .subject-pill {
            background: #eef2ff;
            color: #4338ca;
            padding: 4px 12px;
            border-radius: 8px;
            font-size: 0.75rem;
            font-weight: 600;
            display: inline-block;
            margin-bottom: 0.5rem;
        }

        /* --- FORM ELEMENTS --- */
        .search-container {
            background: white;
            border-radius: 16px;
            padding: 0.5rem 1rem;
            display: flex;
            align-items: center;
            border: 1px solid #e2e8f0;
            width: 100%;
            max-width: 400px;
        }

        .search-container input { border: none; outline: none; width: 100%; padding: 0.5rem; font-size: 0.9rem; }

        .action-btn {
            background: var(--brand-primary);
            border: none;
            padding: 0.8rem 1.5rem;
            border-radius: 14px;
            color: white;
            font-weight: 600;
            transition: 0.3s;
        }

        .action-btn:hover { background: #4f46e5; transform: scale(1.02); }

        .btn-edit {
            position: absolute;
            top: 1.5rem;
            right: 1.5rem;
            color: #94a3b8;
            transition: 0.2s;
        }
        .btn-edit:hover { color: var(--brand-primary); }
    </style>
</head>
<body>

<aside class="sidebar">
    <div class="sidebar-brand">
        <img src="bg1.png" alt="Logo">
        <div>
            <div class="fw-bold">SLDZA Portal</div>
            <div style="font-size: 0.7rem; color: #64748b;">Academic Management</div>
        </div>
    </div>

    <div class="nav-group-label">Overview</div>
    <a href="admin.php" class="nav-item-link active"><i class="bi bi-speedometer2"></i> Dashboard</a>
    
    <div class="nav-group-label">Records</div>
    <a href="students_view.php" class="nav-item-link"><i class="bi bi-mortarboard"></i> Student List</a>
    <a href="teacher_view_admin.php" class="nav-item-link"><i class="bi bi-person-badge"></i> Faculty Registry</a>
    
    <div class="nav-group-label">Settings</div>
    <a href="archived_teachers.php" class="nav-item-link"><i class="bi bi-archive"></i> Archive Vault</a>
    <a href="settings_admin.php" class="nav-item-link"><i class="bi bi-sliders2-vertical"></i> System Settings</a>

    <div style="position: absolute; bottom: 2rem; width: calc(100% - 3rem);">
        <button onclick="confirmLogout()" class="nav-item-link border-0 w-100 bg-transparent text-danger">
            <i class="bi bi-box-arrow-left"></i> Sign Out
        </button>
    </div>
</aside>

<main class="main-wrapper">
    <header class="d-flex justify-content-between align-items-center mb-5">
        <div class="search-container">
            <i class="bi bi-search text-muted"></i>
            <form method="GET" class="w-100">
                <input type="text" name="search" placeholder="Search teacher or subject..." value="<?php echo htmlspecialchars($search); ?>">
            </form>
        </div>
        <div class="d-flex align-items-center gap-3">
            <div class="text-end">
                <div class="fw-bold">Admin User</div>
                <div class="text-muted small">Super Admin</div>
            </div>
            <div style="width: 45px; height: 45px; background: #e2e8f0; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                <i class="bi bi-person-fill"></i>
            </div>
        </div>
    </header>

    <div class="header-card">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="fw-bold mb-2">Faculty Management</h1>
                <p class="opacity-75 mb-0">You have a total of <strong><?php echo $total_records; ?></strong> active teachers currently in the system[cite: 1, 2].</p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <button class="action-btn bg-white text-primary" onclick="new bootstrap.Modal(document.getElementById('addModal')).show();">
                    <i class="bi bi-person-plus-fill me-2"></i> Register Teacher
                </button>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- TEACHER CARDS -->
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold mb-0">Active Teachers</h4>
                <form method="GET">
                    <select name="sort" class="form-select form-select-sm border-0 bg-white shadow-sm" onchange="this.form.submit()" style="border-radius: 10px; padding: 0.5rem 1rem;">
                        <option value="default" <?php if($sort == 'default') echo 'selected'; ?>>Sort: Default</option>
                        <option value="name_asc" <?php if($sort == 'name_asc') echo 'selected'; ?>>Name A-Z</option>
                        <option value="grade_high" <?php if($sort == 'grade_high') echo 'selected'; ?>>Grade Level</option>
                    </select>
                </form>
            </div>

            <div class="row g-4">
                <?php while($row = mysqli_fetch_assoc($result)) { ?>
                <div class="col-md-6">
                    <div class="teacher-card">
                        <button class="btn btn-link btn-edit p-0" onclick="openEditModal('<?php echo $row['id']; ?>','<?php echo addslashes($row['first_name']); ?>','<?php echo addslashes($row['middle_name']); ?>','<?php echo addslashes($row['last_name']); ?>','<?php echo addslashes($row['subject']); ?>','<?php echo addslashes($row['grade_level']); ?>','<?php echo addslashes($row['section']); ?>')">
                            <i class="bi bi-pencil-square"></i>
                        </button>
                        <div class="teacher-avatar">
                            <?php echo substr($row['first_name'], 0, 1) . substr($row['last_name'], 0, 1); ?>
                        </div>
                        <span class="subject-pill"><?php echo htmlspecialchars($row['subject']); ?></span>
                        <h5 class="fw-bold mb-1"><?php echo htmlspecialchars($row['first_name'] . ' ' . $row['last_name']); ?></h5>
                        <div class="text-muted small mb-3">ID Number: #<?php echo str_pad($row['id'], 4, '0', STR_PAD_LEFT); ?></div>
                        
                        <div class="p-3 bg-light rounded-3 d-flex justify-content-around text-center">
                            <div>
                                <div class="fw-bold" style="color: var(--brand-primary);">Grade <?php echo htmlspecialchars($row['grade_level']); ?></div>
                                <div class="text-muted small" style="font-size: 0.65rem;">LEVEL</div>
                            </div>
                            <div style="width: 1px; background: #e2e8f0;"></div>
                            <div>
                                <div class="fw-bold"><?php echo htmlspecialchars($row['section']); ?></div>
                                <div class="text-muted small" style="font-size: 0.65rem;">SECTION</div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>

            <!-- PAGINATION -->
            <div class="mt-5 d-flex justify-content-center">
                <nav>
                    <ul class="pagination pagination-sm gap-2">
                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <li class="page-item <?php echo ($i == $page) ? 'active' : ''; ?>">
                                <a class="page-link border-0 rounded-3 shadow-sm px-3" href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>"><?php echo $i; ?></a>
                            </li>
                        <?php endfor; ?>
                    </ul>
                </nav>
            </div>
        </div>

        <!-- STATISTICS SIDEBAR -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm p-4" style="border-radius: 24px;">
                <h5 class="fw-bold mb-4">Grade Distribution</h5>
                <div style="height: 250px;">
                    <canvas id="teacherChart"></canvas>
                </div>
                <hr class="my-4 opacity-50">
                <div class="d-flex align-items-center gap-3">
                    <div style="width: 48px; height: 48px; background: #f0fdf4; color: #166534; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <div>
                        <div class="fw-bold">Database Secure</div>
                        <div class="text-muted small">All systems operational</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- MODAL ADD TEACHER -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 28px;">
            <form method="POST" action="add_teacher.php">
                <div class="modal-header border-0 p-4 pb-0">
                    <h5 class="fw-bold">Register New Teacher</h5>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6"><input type="text" name="first_name" class="form-control bg-light border-0 py-3" placeholder="First Name" required></div>
                        <div class="col-md-6"><input type="text" name="middle_name" class="form-control bg-light border-0 py-3" placeholder="Middle Name"></div>
                        <div class="col-12"><input type="text" name="last_name" class="form-control bg-light border-0 py-3" placeholder="Last Name" required></div>
                        <div class="col-12"><input type="text" name="subject" class="form-control bg-light border-0 py-3" placeholder="Primary Subject" required></div>
                        <div class="col-md-6"><input type="number" name="grade_level" class="form-control bg-light border-0 py-3" placeholder="Grade Level" required></div>
                        <div class="col-md-6"><input type="text" name="section" class="form-control bg-light border-0 py-3" placeholder="Assigned Section" required></div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="submit" class="action-btn w-100 py-3">Finalize Registration</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// CHART LOGIC[cite: 2]
new Chart(document.getElementById('teacherChart'), {
    type: 'doughnut',
    data: {
        labels: <?php echo json_encode($labels); ?>,
        datasets: [{
            data: <?php echo json_encode($counts); ?>,
            backgroundColor: ['#6366f1', '#10b981', '#f59e0b', '#ef4444', '#a855f7'],
            borderWidth: 0,
            hoverOffset: 15
        }]
    },
    options: { 
        plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, padding: 20, font: { family: 'Outfit', size: 12 } } } },
        cutout: '85%'
    }
});

function confirmLogout() {
    Swal.fire({
        title: 'Sign Out?',
        text: "Make sure all changes are finalized before leaving.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#6366f1',
        confirmButtonText: 'Yes, Logout',
        borderRadius: '24px'
    }).then((result) => {
        if (result.isConfirmed) window.location.href = 'logout.php';
    });
}
</script>
</body>
</html>