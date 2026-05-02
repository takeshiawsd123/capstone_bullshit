<?php
session_start();

/* SECURITY */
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

/* GET STUDENT ID (adjust if needed) */
$student_id = $_SESSION['user_id'];

/* GET ALL ACTIVE ASSESSMENTS */
$assessmentsQuery = "
SELECT a.*,
       (SELECT COUNT(*) FROM assessment_questions aq WHERE aq.assessment_id = a.id) AS total_questions
FROM assessments a
ORDER BY a.created_at DESC
";
$assessments = mysqli_query($conn, $assessmentsQuery);

/* GET SUBMISSIONS (to check if student already answered) */
$submissionQuery = "SELECT * FROM submissions WHERE student_id = '$student_id'";
$submissionResult = mysqli_query($conn, $submissionQuery);

$submitted = [];
while ($row = mysqli_fetch_assoc($submissionResult)) {
    $submitted[$row['room_id']] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
body {
    background: #f4f7fe;
    font-family: 'Segoe UI', sans-serif;
}

.sidebar {
    width: 250px;
    min-height: 100vh;
    background: #272424;
    color: white;
    position: fixed;
    padding: 20px;
}

.sidebar a {
    display: block;
    color: #ccc;
    padding: 10px;
    text-decoration: none;
    border-radius: 8px;
}

.sidebar a:hover {
    background: rgba(255,255,255,0.1);
    color: white;
}

.main {
    margin-left: 250px;
    padding: 20px;
}

.card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.05);
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h4 class="text-center mb-4">Student Panel</h4>
    <a href="student.php"><i class="bi bi-house"></i> Dashboard</a>
    <a href="#"><i class="bi bi-journal-text"></i> My Scores</a>
    <a href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<!-- MAIN -->
<div class="main">

    <h3 class="fw-bold">Available Assessments</h3>
    <p class="text-muted">Quizzes, Activities, Assignments, Exams</p>

    <div class="row g-3">

        <?php if (mysqli_num_rows($assessments) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($assessments)): ?>

                <?php
                    $aid = $row['id'];
                    $type = strtoupper($row['type']);

                    $isSubmitted = isset($submitted[$aid]);
                ?>

                <div class="col-md-4">
                    <div class="card p-3">

                        <h5 class="fw-bold">
                            <?php echo htmlspecialchars($row['title']); ?>
                        </h5>

                        <span class="badge bg-primary mb-2">
                            <?php echo $type; ?>
                        </span>

                        <p class="mb-1">
                            Room: <?php echo htmlspecialchars($row['room_code']); ?>
                        </p>

                        <p class="mb-1">
                            Questions: <?php echo $row['total_questions']; ?>
                        </p>

                        <?php if (!empty($row['due_date'])): ?>
                            <p class="mb-3">
                                Due: <?php echo $row['due_date']; ?>
                            </p>
                        <?php endif; ?>

                        <?php if ($isSubmitted): ?>
                            <button class="btn btn-success w-100" disabled>
                                Submitted (Score: <?php echo $submitted[$aid]['score']; ?>)
                            </button>
                        <?php else: ?>
                            <a href="take_assessment.php?id=<?php echo $aid; ?>"
                               class="btn btn-primary w-100">
                                Start <?php echo $type; ?>
                            </a>
                        <?php endif; ?>

                    </div>
                </div>

            <?php endwhile; ?>
        <?php else: ?>

            <div class="col-12">
                <div class="alert alert-info text-center">
                    No assessments available.
                </div>
            </div>

        <?php endif; ?>

    </div>

</div>

</body>
</html>