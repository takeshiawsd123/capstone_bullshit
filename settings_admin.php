<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.html");
    exit();
}

$conn = mysqli_connect("localhost", "root", "", "edu_game");
$user_id = $_SESSION['user_id'];

// Halimbawa ng pagkuha ng data ng admin
// Siguraduhin na may 'users' table ka o kung ano man ang gamit mo para sa login
$admin_query = "SELECT * FROM users WHERE id = '$user_id' LIMIT 1";
$admin_res = mysqli_query($conn, $admin_query);
$admin = mysqli_fetch_assoc($admin_res);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Settings</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root {
            --sidebar-bg: #2d2d32;
            --main-bg: #f4f7fe;
            --accent-red: #ff5e5e;
            --card-shadow: 0 4px 20px rgba(0,0,0,0.05);
            --transition: all 0.3s ease;
        }

        /* DARK MODE VARIABLES */
        [data-bs-theme="dark"] {
            --main-bg: #1a1a1d;
            --sidebar-bg: #000000;
        }

        body { background: var(--main-bg); font-family: 'Segoe UI', sans-serif; transition: var(--transition); }
        
        /* SIDEBAR STYLES (Consistency) */
        .sidebar { width: 260px; min-height: 100vh; background: var(--sidebar-bg); color: #fff; padding: 20px; position: fixed; }
        .sidebar-logo { width: 70px; display: block; margin: 0 auto 15px; }
        .sidebar h4 { font-weight: 700; text-align: center; font-size: 1.1rem; margin-bottom: 30px; }
        .sidebar .nav-link { color: #adb5bd; padding: 12px 15px; border-radius: 8px; margin-bottom: 5px; display: flex; align-items: center; text-decoration: none; transition: 0.3s; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: rgba(255,255,255,0.1); color: #fff; }
        .sidebar .nav-section { text-transform: uppercase; font-size: 0.75rem; color: #6c757d; margin: 20px 0 10px 15px; font-weight: bold; }

        .main-content { margin-left: 260px; width: calc(100% - 260px); }
        .navbar { background: #fff !important; padding: 15px 30px; border-bottom: 1px solid #eee; }

        /* SETTINGS CARDS */
        .card { border: none; border-radius: 15px; box-shadow: var(--card-shadow); margin-bottom: 25px; }
        .settings-header { border-bottom: 1px solid #f1f1f1; padding: 20px; background: #fff; border-radius: 15px 15px 0 0; }
        .settings-body { padding: 20px; background: #fff; border-radius: 0 0 15px 15px; }
        
        .icon-box { width: 45px; height: 45px; border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-right: 15px; font-size: 1.2rem; }
        .bg-light-red { background: #ffebeb; color: var(--accent-red); }
        .bg-light-blue { background: #e7f0ff; color: #4e73df; }
        .bg-light-green { background: #e6fffa; color: #1cc88a; }

        .form-control, .form-select { border-radius: 10px; padding: 10px 15px; background: #f8f9fa; border: 1px solid #eee; }
        .form-control:focus { background: #fff; box-shadow: 0 0 0 0.25 cereal rgba(255, 94, 94, 0.1); border-color: var(--accent-red); }

        .btn-save { background: var(--sidebar-bg); color: white; border-radius: 10px; padding: 10px 30px; font-weight: 600; border: none; }
        .btn-save:hover { background: #000; color: #fff; }

        /* Switch Styling */
        .form-check-input:checked { background-color: var(--accent-red); border-color: var(--accent-red); }
    </style>
</head>
<body data-bs-theme="light">

<div class="d-flex">
    <!-- SIDEBAR -->
    <div class="sidebar">
        <img src="bg1.png" alt="School Logo" class="sidebar-logo">
        <h4>San Lorenzo Ruiz<br>Diocesan Academy</h4>
        
        <div class="nav-section">Main Menu</div>
        <a class="nav-link" href="admin.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
        <a class="nav-link" href=""><i class="bi bi-person-video3"></i> Students</a>
        <a class="nav-link" href="teacher_view_admin1.php"><i class="bi bi-person-badge"></i> Teachers</a>
        
        <div class="nav-section">Campaigns</div>
        <a class="nav-link" href="archived_teachers.php"><i class="bi bi-archive"></i> Archives</a>
        <a class="nav-link active" href="#"><i class="bi bi-gear"></i> Settings</a>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main-content">
        <nav class="navbar d-flex justify-content-between align-items-center">
            <div class="text-muted small">System &gt; <strong>Settings</strong></div>
            <button class="btn btn-outline-danger btn-sm px-4" onclick="location.href='logout.php'" style="border-radius: 8px;">Logout</button>
        </nav>

        <div class="container-fluid p-4">
            <div class="mb-4">
                <h3 class="fw-bold mb-0">Settings</h3>
                <p class="text-muted">Configure your account and system preferences.</p>
            </div>

            <div class="row">
                <!-- LEFT COLUMN: Account & Security -->
                <div class="col-lg-8">
                    
                    <!-- Profile Settings -->
                    <div class="card shadow-sm">
                        <div class="settings-header d-flex align-items-center">
                            <div class="icon-box bg-light-blue"><i class="bi bi-person-circle"></i></div>
                            <h5 class="fw-bold m-0">Admin Profile</h5>
                        </div>
                        <div class="settings-body">
                            <form action="update_admin.php" method="POST">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label small text-muted fw-bold">Full Name</label>
                                        <input type="text" class="form-control" name="name" value="Administrator">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small text-muted fw-bold">Username</label>
                                        <input type="text" class="form-control" name="username" value="<?php echo htmlspecialchars($admin['username'] ?? 'admin_main'); ?>">
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-label small text-muted fw-bold">Email Address</label>
                                        <input type="email" class="form-control" name="email" placeholder="admin@slrda.edu.ph">
                                    </div>
                                    <div class="col-12 mt-4">
                                        <button type="submit" class="btn btn-save">Update Profile</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Security / Change Password -->
                    <div class="card shadow-sm">
                        <div class="settings-header d-flex align-items-center">
                            <div class="icon-box bg-light-red"><i class="bi bi-shield-lock"></i></div>
                            <h5 class="fw-bold m-0">Security</h5>
                        </div>
                        <div class="settings-body">
                            <form action="change_pass.php" method="POST">
                                <div class="row g-3">
                                    <div class="col-md-12">
                                        <label class="form-label small text-muted fw-bold">Current Password</label>
                                        <input type="password" class="form-control" name="curr_pass">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small text-muted fw-bold">New Password</label>
                                        <input type="password" class="form-control" name="new_pass">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small text-muted fw-bold">Confirm New Password</label>
                                        <input type="password" class="form-control" name="conf_pass">
                                    </div>
                                    <div class="col-12 mt-4 text-end">
                                        <button type="submit" class="btn btn-outline-dark px-4" style="border-radius: 10px;">Change Password</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                </div>

                <!-- RIGHT COLUMN: Preferences & Info -->
                <div class="col-lg-4">
                    
                    <!-- Appearance -->
                    <div class="card shadow-sm">
                        <div class="settings-header d-flex align-items-center">
                            <div class="icon-box bg-light-green"><i class="bi bi-display"></i></div>
                            <h5 class="fw-bold m-0">Appearance</h5>
                        </div>
                        <div class="settings-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <p class="mb-0 fw-bold">Dark Mode</p>
                                    <small class="text-muted">Reduce eye strain at night</small>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input fs-4" type="checkbox" id="darkModeToggle">
                                </div>
                            </div>
                            <hr>
                            <div class="mb-3">
                                <label class="form-label small text-muted fw-bold">Sidebar Theme</label>
                                <select class="form-select">
                                    <option selected>Midnight (Default)</option>
                                    <option>Ocean Blue</option>
                                    <option>Forest Green</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    

                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // DARK MODE LOGIC
    const darkModeToggle = document.getElementById('darkModeToggle');
    const html = document.documentElement;

    // Check saved preference
    if (localStorage.getItem('theme') === 'dark') {
        html.setAttribute('data-bs-theme', 'dark');
        darkModeToggle.checked = true;
    }

    darkModeToggle.addEventListener('change', () => {
        if (darkModeToggle.checked) {
            html.setAttribute('data-bs-theme', 'dark');
            localStorage.setItem('theme', 'dark');
        } else {
            html.setAttribute('data-bs-theme', 'light');
            localStorage.setItem('theme', 'light');
        }
    });
</script>

</body>
</html>