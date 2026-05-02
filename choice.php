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

/* PAGINATION SETTINGS */
$limit = 5;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$start = ($page - 1) * $limit;

/* SEARCH - Clean Input */
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : "";

/* SORT - Validation to prevent SQL Injection */
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'default';
$allowedSorts = [
    'name_asc' => "last_name ASC, first_name ASC",
    'name_desc' => "last_name DESC, first_name DESC",
    'default' => "id ASC"
];
$orderBy = isset($allowedSorts[$sort]) ? $allowedSorts[$sort] : $allowedSorts['default'];

/* TOTAL ROWS (Active Only) */
$total_query = "SELECT COUNT(*) as total FROM students 
                WHERE (first_name LIKE '%$search%' OR last_name LIKE '%$search%') 
                AND status = 'active'";
$total_result = mysqli_query($conn, $total_query);
$total_records = mysqli_fetch_assoc($total_result)['total'];
$total_pages = ceil($total_records / $limit);

/* MAIN QUERY (Students) */
$query = "SELECT * FROM students 
          WHERE (first_name LIKE '%$search%' OR last_name LIKE '%$search%') 
          AND status = 'active'
          ORDER BY $orderBy LIMIT $start, $limit";
$result = mysqli_query($conn, $query);

/* NEW: TEACHER SCHEDULES QUERY */
// Ina-assume ko na may 'teachers' table ka na may columns na: first_name, last_name, subject, schedule_day, schedule_time
$teacherSchedQuery = "SELECT first_name, last_name, subject, section, grade_level FROM teachers WHERE status = 'active' LIMIT 5";
$teacherSchedResult = mysqli_query($conn, $teacherSchedQuery);

/* CHART DATA */
$chartQuery = "SELECT 
SUM(CASE WHEN score BETWEEN 0 AND 70 THEN 1 ELSE 0 END) AS range1,
SUM(CASE WHEN score BETWEEN 71 AND 80 THEN 1 ELSE 0 END) AS range2,
SUM(CASE WHEN score BETWEEN 81 AND 90 THEN 1 ELSE 0 END) AS range3,
SUM(CASE WHEN score BETWEEN 91 AND 95 THEN 1 ELSE 0 END) AS range4,
SUM(CASE WHEN score BETWEEN 96 AND 100 THEN 1 ELSE 0 END) AS range5
FROM students WHERE status = 'active'";
$chartResult = mysqli_query($conn, $chartQuery);
$chartData = mysqli_fetch_assoc($chartResult);

$c1 = $chartData['range1'] ?? 0;
$c2 = $chartData['range2'] ?? 0;
$c3 = $chartData['range3'] ?? 0;
$c4 = $chartData['range4'] ?? 0;
$c5 = $chartData['range5'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Students & Schedules</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root {
            --sidebar-bg: #272424;
            --main-bg: #f4f7fe;
            --accent-color: #4e73df;
            --card-shadow: 0 4px 20px rgba(0,0,0,0.05);
        }

        body { background: var(--main-bg); font-family: 'Segoe UI', sans-serif; }
        
        .sidebar { 
            width: 260px; min-height: 100vh; background: var(--sidebar-bg); color: #fff; padding: 20px; position: fixed; z-index: 100;
        }
        .sidebar-logo { width: 70px; display: block; margin: 0 auto 15px; }
        .sidebar h4 { color: #fff; font-weight: 700; text-align: center; font-size: 1.1rem; margin-bottom: 30px; }
        .sidebar .nav-link {
            color: #adb5bd; padding: 12px 15px; border-radius: 8px; margin-bottom: 5px; display: flex; align-items: center; text-decoration: none; transition: 0.3s;
        }
        .sidebar .nav-link i { margin-right: 12px; font-size: 1.1rem; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: rgba(255,255,255,0.1); color: #fff; }
        .sidebar .nav-link.active { border-left: 4px solid #fff; }
        .sidebar .nav-section { text-transform: uppercase; font-size: 0.75rem; letter-spacing: 1px; color: #6c757d; margin: 20px 0 10px 15px; font-weight: bold; }

        .main-content { margin-left: 260px; width: calc(100% - 260px); min-height: 100vh; }
        .navbar { background: #fff !important; padding: 15px 30px; border-bottom: 1px solid #eee; sticky: top; }
        .search-bar { background: #f4f7fe; border: 1px solid #ddd; border-radius: 10px; padding: 10px 20px; width: 300px; }

        .card { border: none; border-radius: 15px; box-shadow: var(--card-shadow); margin-bottom: 20px; background: #fff; overflow: hidden; }
        .card-header-custom { background: #fff; border-bottom: 1px solid #f1f1f1; padding: 20px; }
        
        .table thead th { background: #f8f9fa; border: none; color: #888; font-size: 0.85rem; text-transform: uppercase; padding: 15px; }
        .table tbody td { padding: 15px; vertical-align: middle; border-bottom: 1px solid #f1f1f1; }

        .btn-add { background: #1cc88a; color: white; border-radius: 10px; padding: 10px 25px; border: none; font-weight: 600; transition: 0.3s; }
        .btn-add:hover { background: #17a673; transform: translateY(-2px); color: white; }
        
        .badge-sched { background: #eef2ff; color: #4e73df; font-weight: 600; padding: 5px 12px; border-radius: 6px; font-size: 0.75rem; }
        
        .pagination .page-link { border: none; margin: 0 5px; border-radius: 8px !important; color: #333; }
        .pagination .page-item.active .page-link { background: var(--sidebar-bg); color: #fff; }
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
        <a class="nav-link active" href="#"><i class="bi bi-person-video3"></i> Students</a>
        <a class="nav-link" href="teacher.php"><i class="bi bi-person-badge"></i> Teachers</a>
        
        <div class="nav-section">Campaigns</div>
        <a class="nav-link" href="archived_students.php"><i class="bi bi-archive"></i> Archives</a>
        <a class="nav-link" href="settings.php"><i class="bi bi-gear"></i> Settings</a>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main-content">
        <nav class="navbar d-flex justify-content-between align-items-center">
            <div class="text-muted small">Academic Management > <strong>Student & Faculty Portal</strong></div>
            <div class="d-flex align-items-center">
                <form method="GET" class="me-4">
                    <input type="hidden" name="sort" value="<?php echo htmlspecialchars($sort); ?>">
                    <div class="position-relative">
                        <i class="bi bi-search position-absolute" style="left: 15px; top: 12px; color: #aaa;"></i>
                        <input class="search-bar ps-5" name="search" placeholder="Search Students..." value="<?php echo htmlspecialchars($search); ?>">
                    </div>
                </form>
                <button class="btn btn-sm btn-outline-danger px-3" style="border-radius: 8px;" onclick="location.href='logout.php'"><i class="bi bi-box-arrow-right me-1"></i> Logout</button>
            </div>
        </nav>

        <div class="container-fluid p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="fw-bold mb-0">Student & Schedule Overview</h3>
                    <p class="text-muted">Manage student records and monitor teacher deployments.</p>
                </div>
                <button class="btn-add shadow-sm" onclick="new bootstrap.Modal(document.getElementById('addModal')).show();"><i class="bi bi-plus-lg me-1"></i> Add Student</button>
            </div>

            <div class="row">
                <!-- LEFT COLUMN: STUDENT LIST -->
                <div class="col-lg-8">
                    <div class="card mb-4">
                        <div class="card-header-custom d-flex justify-content-between align-items-center">
                            <h5 class="fw-bold m-0"><i class="bi bi-table me-2 text-primary"></i>Student List</h5>
                            <form method="GET" class="d-flex align-items-center">
                                <input type="hidden" name="search" value="<?php echo htmlspecialchars($search); ?>">
                                <select name="sort" class="form-select form-select-sm w-auto" onchange="this.form.submit()" style="border-radius: 8px;">
                                    <option value="default" <?php if($sort == 'default') echo 'selected'; ?>>Sort by: Default</option>
                                    <option value="name_asc" <?php if($sort == 'name_asc') echo 'selected'; ?>>Name A-Z</option>
                                    <option value="name_desc" <?php if($sort == 'name_desc') echo 'selected'; ?>>Name Z-A</option>
                                </select>
                            </form>
                        </div>
                        <div class="table-responsive">
                            <table class="table mb-0">
                                <thead>
                                    <tr>
                                        <th>Student Name</th>
                                        <th>Grade & Section</th>
                                        <th class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(mysqli_num_rows($result) > 0) { ?>
                                        <?php while($row = mysqli_fetch_assoc($result)) { 
                                            $fullName = htmlspecialchars($row['first_name'] . ' ' . $row['last_name']);
                                        ?>
                                        <tr>
                                            <td>
                                                <div class="fw-bold text-dark"><?php echo $fullName; ?></div>
                                                <small class="text-muted"><?php echo htmlspecialchars($row['assessment_type']); ?></small>
                                            </td>
                                            <td>
                                                <span class="badge bg-light text-dark border">Grade <?php echo htmlspecialchars($row['grade_level']); ?></span>
                                                <span class="ms-1 text-muted small"><?php echo htmlspecialchars($row['section']); ?></span>
                                            </td>
                                            <td class="text-center">
                                                <button class="btn btn-sm btn-light text-primary me-1" title="Edit" onclick="openEditModal(
                                                    '<?php echo $row['id']; ?>', 
                                                    '<?php echo addslashes($row['first_name']); ?>', 
                                                    '<?php echo addslashes($row['middle_initial']); ?>', 
                                                    '<?php echo addslashes($row['last_name']); ?>', 
                                                    '<?php echo $row['score']; ?>', 
                                                    '<?php echo addslashes($row['assessment_type']); ?>', 
                                                    '<?php echo addslashes($row['grade_level']); ?>', 
                                                    '<?php echo addslashes($row['section']); ?>'
                                                )"><i class="bi bi-pencil-square"></i></button>
                                                
                                                <button class="btn btn-sm btn-light text-warning" title="Archive"
                                                    onclick="confirmArchive('<?php echo $row['id']; ?>', '<?php echo addslashes($fullName); ?>')">
                                                    <i class="bi bi-archive"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        <?php } ?>
                                    <?php } else { ?>
                                        <tr><td colspan="3" class="text-center py-5 text-muted">No students found.</td></tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="card-footer bg-white border-0 py-3">
                            <nav class="d-flex justify-content-center">
                                <ul class="pagination pagination-sm m-0">
                                    <?php if ($page > 1): ?>
                                        <li class="page-item"><a class="page-link" href="?page=1&search=<?php echo urlencode($search); ?>&sort=<?php echo $sort; ?>">First</a></li>
                                    <?php endif; ?>
                                    <?php for ($i = max(1, $page-2); $i <= min($total_pages, $page+2); $i++): ?>
                                        <li class="page-item <?php echo ($i == $page) ? 'active' : ''; ?>">
                                            <a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&sort=<?php echo $sort; ?>"><?php echo $i; ?></a>
                                        </li>
                                    <?php endfor; ?>
                                    <?php if ($page < $total_pages): ?>
                                        <li class="page-item"><a class="page-link" href="?page=<?php echo $total_pages; ?>&search=<?php echo urlencode($search); ?>&sort=<?php echo $sort; ?>">Last</a></li>
                                    <?php endif; ?>
                                </ul>
                            </nav>
                        </div>
                    </div>

                    <!-- NEW: TEACHER SCHEDULES SECTION -->
                    <div class="card">
                        <div class="card-header-custom">
                            <h5 class="fw-bold m-0 text-dark"><i class="bi bi-calendar-check me-2 text-success"></i>Faculty Assignments</h5>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-sm align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Teacher</th>
                                        <th>Subject</th>
                                        <th>Section/Grade</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(mysqli_num_rows($teacherSchedResult) > 0) { 
                                        while($tRow = mysqli_fetch_assoc($teacherSchedResult)) { ?>
                                        <tr>
                                            <td class="fw-bold px-3"><?php echo "Mr./Ms. " . htmlspecialchars($tRow['last_name']); ?></td>
                                            <td><span class="badge-sched"><?php echo htmlspecialchars($tRow['subject']); ?></span></td>
                                            <td class="small text-muted">Grade <?php echo htmlspecialchars($tRow['grade_level'] . " - " . $tRow['section']); ?></td>
                                        </tr>
                                    <?php } } else { ?>
                                        <tr><td colspan="3" class="text-center py-3">No teacher schedules available.</td></tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="card-footer bg-white border-0 text-center py-2">
                             <a href="teacher.php" class="small text-decoration-none fw-bold">View All Schedules →</a>
                        </div>
                    </div>
                </div>

                <!-- RIGHT COLUMN: ANALYTICS -->
                <div class="col-lg-4">
                    <div class="card p-4 text-center">
                        <h5 class="fw-bold mb-4">Score Distribution</h5>
                        <div class="position-relative mb-4">
                            <canvas id="scoreChart" style="max-height: 250px;"></canvas>
                        </div>
                        <hr class="my-4">
                        <div class="row">
                            <div class="col-6 border-end">
                                <div class="h3 fw-bold text-primary mb-0"><?php echo $total_records; ?></div>
                                <small class="text-muted text-uppercase" style="font-size: 0.65rem;">Active Students</small>
                            </div>
                            <div class="col-6">
                                <div class="h3 fw-bold text-success mb-0"><?php echo mysqli_num_rows($teacherSchedResult); ?></div>
                                <small class="text-muted text-uppercase" style="font-size: 0.65rem;">Teachers Listed</small>
                            </div>
                        </div>
                    </div>
                    
                    <!-- INFO CARD -->
                    <div class="card p-3 bg-primary text-white border-0">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-info-circle-fill display-6 me-3 opacity-50"></i>
                            <div>
                                <div class="fw-bold">Admin Tip</div>
                                <small>You can update scores directly in the Edit Modal to refresh distribution charts.</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODALS -->
<!-- ADD MODAL -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius: 20px;">
            <form method="POST" action="add_student.php">
                <div class="modal-header border-0 p-4 pb-0">
                    <h5 class="fw-bold">Enroll New Student</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="small fw-bold text-muted">Personal Information</label>
                        <input type="text" name="first_name" class="form-control mb-2" placeholder="First Name" required style="border-radius:10px; background:#f8f9fa;">
                        <input type="text" name="middle_initial" class="form-control mb-2" placeholder="Middle Initial" style="border-radius:10px; background:#f8f9fa;">
                        <input type="text" name="last_name" class="form-control mb-2" placeholder="Last Name" required style="border-radius:10px; background:#f8f9fa;">
                    </div>
                    <div class="mb-3">
                        <label class="small fw-bold text-muted">Academic Placement</label>
                        <div class="row g-2">
                            <div class="col-12"><input type="text" name="assessment_type" class="form-control mb-2" placeholder="Assessment Type (e.g. Quiz 1)" style="border-radius:10px; background:#f8f9fa;"></div>
                            <div class="col-6"><input type="text" name="grade_level" class="form-control mb-2" placeholder="Grade Level" style="border-radius:10px; background:#f8f9fa;"></div>
                            <div class="col-6"><input type="text" name="section" class="form-control mb-2" placeholder="Section Name" style="border-radius:10px; background:#f8f9fa;"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="submit" class="btn btn-add w-100 py-2">Confirm Enrollment</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- EDIT MODAL -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius: 20px;">
            <form method="POST" action="update_student.php">
                <div class="modal-header border-0 p-4 pb-0">
                    <h5 class="fw-bold">Update Student Record</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="row g-2">
                        <div class="col-md-5">
                            <label class="small text-muted mb-1">First Name</label>
                            <input type="text" name="first_name" id="edit_first_name" class="form-control mb-3" style="border-radius:10px; background:#f8f9fa;">
                        </div>
                        <div class="col-md-2">
                            <label class="small text-muted mb-1">M.I.</label>
                            <input type="text" name="middle_initial" id="edit_middle_initial" class="form-control mb-3" style="border-radius:10px; background:#f8f9fa;">
                        </div>
                        <div class="col-md-5">
                            <label class="small text-muted mb-1">Last Name</label>
                            <input type="text" name="last_name" id="edit_last_name" class="form-control mb-3" style="border-radius:10px; background:#f8f9fa;">
                        </div>
                    </div>
                    <div class="row g-2">
                        <div class="col-6">
                            <label class="small text-muted mb-1">Score</label>
                            <input type="number" name="score" id="edit_score" class="form-control mb-3" style="border-radius:10px; background:#f8f9fa;">
                        </div>
                        <div class="col-6">
                            <label class="small text-muted mb-1">Assessment</label>
                            <input type="text" name="assessment_type" id="edit_assessment" class="form-control mb-3" style="border-radius:10px; background:#f8f9fa;">
                        </div>
                    </div>
                    <div class="row g-2">
                        <div class="col-6">
                            <label class="small text-muted mb-1">Grade</label>
                            <input type="text" name="grade_level" id="edit_grade" class="form-control mb-3" style="border-radius:10px; background:#f8f9fa;">
                        </div>
                        <div class="col-6">
                            <label class="small text-muted mb-1">Section</label>
                            <input type="text" name="section" id="edit_section" class="form-control mb-3" style="border-radius:10px; background:#f8f9fa;">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="submit" class="btn btn-primary w-100 shadow-sm" style="border-radius: 10px; padding: 12px; font-weight: 600;">Apply Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>


<!-- ARCHIVE CONFIRMATION MODAL -->
<div class="modal fade" id="archiveModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius: 20px;">
            <div class="modal-header border-0">
                <h5 class="fw-bold">Archive student?</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center p-4">
                <i class="bi bi-exclamation-triangle-fill text-warning" style="font-size: 3.5rem;"></i>
                <p class="mt-3 fs-5">Move <strong id="archiveStudentName" class="text-dark"></strong> to archives?</p>
                <p class="text-muted small">You can restore this record later from the Archives section.</p>
            </div>
            <div class="modal-footer border-0 p-4 pt-0 d-flex justify-content-center gap-2">
                <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal" style="border-radius: 10px;">Cancel</button>
                <a id="confirmArchiveBtn" href="#" class="btn btn-warning px-4" style="border-radius: 10px;">Yes, Archive</a>
            </div>
        </div>
    </div>
</div>

<!-- SCRIPTS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
function openEditModal(id, first, middle, last, score, assessment, grade, section) {
    document.getElementById("edit_id").value = id;
    document.getElementById("edit_first_name").value = first;
    document.getElementById("edit_middle_initial").value = middle;
    document.getElementById("edit_last_name").value = last;
    document.getElementById("edit_score").value = score;
    document.getElementById("edit_assessment").value = assessment;
    document.getElementById("edit_grade").value = grade;
    document.getElementById("edit_section").value = section;
    new bootstrap.Modal(document.getElementById('editModal')).show();
}

function confirmArchive(id, name) {
    document.getElementById("archiveStudentName").innerText = name;
    document.getElementById("confirmArchiveBtn").href = "archive_student.php?id=" + id;
    new bootstrap.Modal(document.getElementById('archiveModal')).show();
}

const dataValues = [<?php echo "$c1, $c2, $c3, $c4, $c5"; ?>];
const total = dataValues.reduce((a, b) => a + b, 0);

new Chart(document.getElementById('scoreChart'), {
    type: 'doughnut',
    data: {
        labels: ['1-70','71-80','81-90','91-95','96-100'],
        datasets: [{
            data: dataValues,
            backgroundColor: ['#ff5e5e', '#f6c23e', '#4e73df', '#36b9cc', '#1cc88a'],
            borderWidth: 0,
            hoverOffset: 15
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { 
                position: 'bottom', 
                labels: { 
                    usePointStyle: true,
                    padding: 20,
                    font: { size: 11 }
                } 
            },
            datalabels: {
                color: '#fff',
                font: { weight: 'bold', size: 10 },
                formatter: (val) => total === 0 ? "0%" : (val / total * 100).toFixed(1) + "%"
            }
        },
        cutout: '70%'
    },
    plugins: [ChartDataLabels]
});
</script>
</body>
</html>