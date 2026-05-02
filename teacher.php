<?php
session_start();

// Database connection
$conn = mysqli_connect("localhost", "root", "", "edu_game");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Search functionality
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : "";

// Query para kunin ang lahat ng active teachers
$query = "SELECT * FROM teachers 
          WHERE (first_name LIKE '%$search%' OR last_name LIKE '%$search%' OR subject LIKE '%$search%') 
          AND (status = 'active' OR status IS NULL)
          ORDER BY last_name ASC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student View - Meet Your Teachers</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-color: #2d2d32;
            --accent-color: #ff5e5e;
            --bg-light: #f4f7fe;
        }

        body {
            background-color: var(--bg-light);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .header-section {
            background: var(--primary-color);
            color: white;
            padding: 40px 0;
            margin-bottom: 30px;
            border-radius: 0 0 30px 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .teacher-card {
            border: none;
            border-radius: 20px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            overflow: hidden;
            background: #fff;
        }

        .teacher-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        .teacher-icon {
            font-size: 3rem;
            color: var(--accent-color);
            background: #fff5f5;
            width: 80px;
            height: 80px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            margin: 20px auto;
        }

        .subject-badge {
            background-color: var(--bg-light);
            color: var(--primary-color);
            font-weight: 600;
            border-radius: 10px;
            padding: 5px 15px;
        }

        .search-container {
            max-width: 500px;
            margin: -30px auto 30px;
        }

        .search-input {
            border-radius: 15px;
            padding: 15px 25px;
            border: none;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        .btn-back {
            color: white;
            text-decoration: none;
            font-size: 0.9rem;
            opacity: 0.8;
            transition: 0.3s;
        }

        .btn-back:hover { opacity: 1; color: var(--accent-color); }
    </style>
</head>
<body>

    <!-- Header -->
    <div class="header-section text-center">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <a href="choice.php" class="btn-back"><i class="bi bi-arrow-left"></i> Back to Dashboard</a>
            </div>
            <h1 class="fw-bold">Meet Your Teachers</h1>
            <p class="opacity-75">San Lorenzo Ruiz Diocesan Academy Faculty</p>
        </div>
    </div>

    <div class="container">
        <!-- Search Bar -->
        <div class="search-container">
            <form method="GET" action="">
                <div class="input-group">
                    <input type="text" name="search" class="form-control search-input" placeholder="Search by name or subject..." value="<?php echo htmlspecialchars($search); ?>">
                    <button class="btn btn-danger" type="submit" style="border-radius: 0 15px 15px 0;">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </form>
        </div>

        <!-- Teachers Grid -->
        <div class="row g-4 mb-5">
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card teacher-card h-100 text-center p-3">
                            <div class="teacher-icon">
                                <i class="bi bi-person-badge"></i>
                            </div>
                            <div class="card-body">
                                <h5 class="fw-bold mb-1"><?php echo htmlspecialchars($row['first_name'] . ' ' . $row['last_name']); ?></h5>
                                <div class="mb-3">
                                    <span class="subject-badge"><?php echo htmlspecialchars($row['subject']); ?></span>
                                </div>
                                
                                <hr class="my-3 opacity-25">
                                
                                <div class="row text-muted small">
                                    <div class="col-6 border-end">
                                        <div class="fw-bold text-dark">Grade</div>
                                        <?php echo htmlspecialchars($row['grade_level']); ?>
                                    </div>
                                    <div class="col-6">
                                        <div class="fw-bold text-dark">Section</div>
                                        <?php echo htmlspecialchars($row['section']); ?>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer bg-transparent border-0 pb-3">
                                <button class="btn btn-outline-dark btn-sm w-100" style="border-radius: 10px;">
                                    <i class="bi bi-envelope-at me-2"></i>View Schedule
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <i class="bi bi-search fs-1 text-muted"></i>
                    <p class="mt-3 text-muted">No teachers found matching your search.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>